<?php

if (isset($_GET['usuario_nombre'])) {
    $nombreCompleto = $_GET['usuario_nombre'];
    $edadActual = $_GET['usuario_edad'];


    var_dump($_GET);

    echo "Usuario: " . $nombreCompleto . " - Edad: " . $edadActual;
}
else {
    echo "Datos incompletos.";
}
?>