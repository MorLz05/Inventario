<?php

require_once __DIR__ .'/../src/validaciones.php';

$casosNombre = [
    ["Nombre válido: Teclado", "Teclado", true],
    ["Nombre vacío", "", false],
    ["Nombre con espacios", "   ", false],
    ["Nombre válido: Mouse", "Mouse", true]
];

$casosCantidad = [
    ["Cantidad válida: 10", 10, true],
    ["Cantidad inválida: 0", 0, false],
    ["Cantidad negativa: -5", -5, false],
    ["Cantidad no numérica: 'abc'", "abc", false]
];

$casosPrecio = [
    ["Precio válido: 15.50", 15.50, true],
    ["Precio válido: 0 (gratis)", 0, true],
    ["Precio inválido: 0.001 (más de 2 decimales)", 0.001, false],
    ["Precio negativo: -10.00", -10.00, false],
    ["Precio no numérico: 'abc'", "abc", false]
];

$correctas = 0;
$fallidas = 0;

echo "=== PRUEBAS DE NOMBRE ===\n";
foreach ($casosNombre as [$descripcion, $entrada, $esperado]) {

    $obtenido = validarNombreProducto($entrada);

    if ($obtenido === $esperado) {
        echo " - $descripcion\n";
        $correctas++;
    
    } else {
        echo "FAIL - $descripcion\n";
        echo " Esperado: ". var_export($esperado, true) . "\n";
        echo " Obtenido: ". var_export($obtenido, true) . "\n";
        $fallidas++;
    }
}

echo "\n=== PRUEBAS DE CANTIDAD ===\n";
foreach ($casosCantidad as [$descripcion, $entrada, $esperado]) {

    $obtenido = validarCantidadProducto($entrada);

    if ($obtenido === $esperado) {
        echo " - $descripcion\n";
        $correctas++;
    
    } else {
        echo "FAIL - $descripcion\n";
        echo " Esperado: ". var_export($esperado, true) . "\n";
        echo " Obtenido: ". var_export($obtenido, true) . "\n";
        $fallidas++;
    }
}

echo "\n=== PRUEBAS DE PRECIO ===\n";
foreach ($casosPrecio as [$descripcion, $entrada, $esperado]) {

    $obtenido = validarPrecioProducto($entrada);

    if ($obtenido === $esperado) {
        echo " - $descripcion\n";
        $correctas++;
    
    } else {
        echo "FAIL - $descripcion\n";
        echo " Esperado: ". var_export($esperado, true) . "\n";
        echo " Obtenido: ". var_export($obtenido, true) . "\n";
        $fallidas++;
    }
}

$entradasNombre   = array_map(fn($caso) => var_export($caso[1], true), $casosNombre);
$entradasCantidad = array_map(fn($caso) => var_export($caso[1], true), $casosCantidad);
$entradasPrecio   = array_map(fn($caso) => var_export($caso[1], true), $casosPrecio);

echo "\n---RESUMEN---\n";
echo "Total de nombre: " . count($casosNombre) . "\n";
echo "Total de cantidad: " . count($casosCantidad) . "\n";
echo "Total de precio: " . count($casosPrecio) . "\n";
echo "Correctas: $correctas\n";
echo "Fallidas: $fallidas\n";

echo "\n---DETALLE DE ENTRADAS USADAS---\n";
echo "Entradas de nombre:   [" . implode(', ', $entradasNombre) . "]\n";
echo "Entradas de cantidad: [" . implode(', ', $entradasCantidad) . "]\n";
echo "Entradas de precio:   [" . implode(', ', $entradasPrecio) . "]\n";

exit($fallidas > 0 ? 1 : 0);