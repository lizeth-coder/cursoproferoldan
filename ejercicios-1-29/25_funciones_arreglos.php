<?php
// Funciones útiles para arrays
$participantes = ["Juan", "Pedro", "Ana"];

// Contar elementos
$total = count($participantes);
echo "Total participantes: $total";

$valores = [1, 2, 3, 4, 5];
// Contar números
$cantidadValores = count($valores);
echo "Hay $cantidadValores números";
echo "<hr>";

//ordenar numeros
// Ordenar
sort($valores);
print_r($valores);
echo "<hr>";
// Agregar al final (push)
array_push($valores, 6);
print_r($valores);
echo "<hr>";
// Agregar al inicio (unshift)
array_unshift($valores, 0);
print_r($valores);
echo "<hr>";
// Eliminar el último (pop)
array_pop($valores);
print_r($valores);
echo "<hr>";
// Eliminar el primero (shift)
array_shift($valores);
print_r($valores);
echo "<hr>";
?>