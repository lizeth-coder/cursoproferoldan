<?php

$host = "127.0.0.1";
$user = "curso";
$pass = "curso";
$db = "curso_php";

$mysqli = mysqli_connect($host, $user, $pass, $db);

if (mysqli_connect_errno()) {
    echo "Error de conexión a la base de datos";
    exit();
}

echo "Conectado correctamente";

?>