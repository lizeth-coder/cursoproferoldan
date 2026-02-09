<?php
// DO WHILE
// Do While: Ejecuta al menos una vez

$opcion = "s";

do {
    echo "¿Desea continuar? (s/n) <br>";
    // Simulación de cambio de condición
    $opcion = "n";
} while ($opcion == "s");

echo "Ciclo terminado";
?>