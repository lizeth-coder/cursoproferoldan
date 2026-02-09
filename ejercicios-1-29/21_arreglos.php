<?php

// Sintaxis clásica (array)
$listaFrutas = array("plátano", "manzana", "uvas");

echo "<pre>";
var_dump($listaFrutas);
echo "</pre>";
echo "<hr>";

// Sintaxis corta []
$tonos = ["carmesí", "negro", "blanco"];
echo "<pre>";
var_dump($tonos);
echo "</pre>";
echo "<hr>";

// Agregar elemento
$tonos[] = "gris";

// Acceder a índice
echo $tonos[1];

var_dump($tonos);
?>