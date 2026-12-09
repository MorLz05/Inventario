<?php
$idSolicitud = bin2hex(random_bytes(8)); 
$inicioSolicitud = microtime(true);      

function registrarEtapa(string $id, string $etapa, float $inicio): void {
    $tiempoMs = round((microtime(true) - $inicio) * 1000, 2);
    $mensaje = date('c')
        . " | solicitud=$id"
        . " | etapa=$etapa"
        . " | transcurrido_ms=$tiempoMs"
        . PHP_EOL;
    error_log(
        $mensaje,
        3,
        __DIR__ . '/logs/eventos.log' 
    );
}-

require_once __DIR__ . '/config/conexion.php';
require_once __DIR__ . '/src/validaciones.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

registrarEtapa($idSolicitud, 'recepcion', $inicioSolicitud);

//Obtener los datos del formulario
$nombre = $_POST['nombre'] ?? '';
$cantidad = $_POST['cantidad'] ?? '';
$precio   = $_POST['precio']   ?? ''; 

if (!is_string($nombre) || !is_string($cantidad) || !is_string($precio)) {
    header('Location: index.php?estado=incompleto');
    exit;
}

$nombre   = trim($nombre);
$cantidad = trim($cantidad);
$precio   = trim($precio);

if ($nombre === '' || $cantidad === '' || $precio === '') {
    header('Location: index.php?estado=incompleto');
    exit;
}

// Validar el nombre del producto
if (!validarNombreProducto($nombre)) {
    header('Location: index.php?estado=nombre_invalido');
    exit;
}

// Validar la cantidad
if (!validarCantidadProducto($cantidad)) {
    // LOG DE WARNING (Paso 2: Rechazados)
    $mensaje = date('c')
        . " | solicitud=$idSolicitud | WARNING | Registro rechazado: cantidad invalida"
        . PHP_EOL;
    error_log($mensaje, 3, __DIR__ . '/logs/eventos.log');

    header('Location: index.php?estado=cantidad_invalida');
    exit;
}

if (!is_numeric($precio) || (float)$precio < 0) {
    header('Location: index.php?estado=precio_invalido');
    exit;
}

// Traza: Validación correcta 
registrarEtapa($idSolicitud, 'validacion_correcta', $inicioSolicitud);

// Guardar en la base de datos
$sentencia = $conexion->prepare(
    'INSERT INTO productos (nombre, cantidad, precio)
     VALUES (:nombre, :cantidad, :precio)'
);

// Traza: Inicio de inserción en MySQL 
registrarEtapa($idSolicitud, 'inicio_insercion', $inicioSolicitud);

$sentencia->execute([
    'nombre'   => $nombre,
    'cantidad' => (int) $cantidad,
    'precio'   => (float) $precio
]);

// LOG DE INFO 
$mensaje = date('c')
    . " | solicitud=$idSolicitud | INFO | Producto registrado correctamente"
    . PHP_EOL;
error_log($mensaje, 3, __DIR__ . '/logs/eventos.log');

// Traza: Envío de redirección 
registrarEtapa($idSolicitud, 'envio_redireccion', $inicioSolicitud);

// Regresar al formulario
header('Location: index.php?estado=guardado');
exit;