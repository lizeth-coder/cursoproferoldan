<?php

// Funciones con valor de retorno
function calcularProducto($a, $b)
{
    return $a * $b;
}

$resultado = calcularProducto(7, 7);

if ($resultado < 100) {
    echo "$resultado - El valor es bajo";
}
?>