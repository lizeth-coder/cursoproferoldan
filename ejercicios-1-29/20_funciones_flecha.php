<?php
// Funciones flecha (PHP 7.4+)

$saldoInicial = 10;

$actualizarSaldo = fn($dinero) => $dinero + $saldoInicial;

echo $actualizarSaldo(20); // 30
echo "<br>";

// Ejemplo con array_map
$listaNumeros = [1, 2, 3, 4, 5];

// Elevar al cuadrado
$listaCuadrados = array_map(fn($n) => $n * $n, $listaNumeros);

print_r($listaCuadrados);
?>