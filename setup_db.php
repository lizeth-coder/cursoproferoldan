<?php
$db_host = "127.0.0.1";
$db_user = "curso";
$db_pass = "curso";

// Conexión inicial sin base de datos
$conn = new mysqli($db_host, $db_user, $db_pass);

if ($conn->connect_error) {
    die("Fallo la conexión inicial: " . $conn->connect_error);
}

// Crear BD
$sql = "CREATE DATABASE IF NOT EXISTS curso_php";
if ($conn->query($sql) === TRUE) {
    echo "Base de datos creada exitosamente<br>";
}
else {
    echo "Error creando base de datos: " . $conn->error . "<br>";
}

// Seleccionar BD
$conn->select_db("curso_php");

// Crear tabla
$sql = "CREATE TABLE IF NOT EXISTS t_usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL
)";

if ($conn->query($sql) === TRUE) {
    echo "Tabla t_usuarios creada exitosamente<br>";
}
else {
    echo "Error creando tabla: " . $conn->error . "<br>";
}

$conn->close();
?>