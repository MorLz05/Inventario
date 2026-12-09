
<?php

function validarNombreProducto(string $nombre): bool
{
    $nombre = trim($nombre);

    return mb_strlen($nombre, 'UTF-8') >= 3
        && mb_strlen($nombre, 'UTF-8') <= 50;
}

function validarCantidadProducto($cantidad): bool
{
    if (!is_int($cantidad) && !is_string($cantidad)) {
        return false;
    }

    return filter_var(
        $cantidad,
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1]]
    ) !== false;
}

function validarPrecioProducto($precio): bool
{
    // Debe ser numérico (acepta int o string numérico)
    if (!is_numeric($precio)) {
        return false;
    }

    $valor = (float) $precio;

    // No puede ser negativo
    if ($valor < 0) {
        return false;
    }

    // Máximo 2 decimales (consistente con DECIMAL(10,2))
    $decimales = strlen(substr(strrchr((string) $precio, '.'), 1));
    if (strpos((string) $precio, '.') !== false && $decimales > 2) {
        return false;
    }

    return true;
}