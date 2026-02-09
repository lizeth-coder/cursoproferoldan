<?php

// Bucle FOR
// Ciclo For

for ($idx = 0; $idx < 10; $idx++) {
    echo $idx;
}

// Tabla de multiplicar
$base = "2";

for ($idx = 1; $idx <= 10; $idx++) {
    $resultado = $base * $idx;
    echo $base . " x " . $idx . " = " . ($base * $idx);
    echo "<br>";

}
?>