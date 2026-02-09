<?php

$dbHost = "127.0.0.1";
$dbUser = "curso";
$dbPass = "curso";
$dbName = "curso_php";

try {

    $pdo = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "Conectado vía PDO correctamente";

}
catch (PDOException $e) {
    echo "Error de conexión: " . $e->getMessage();
}

/*
 Diferencia con mysqli:
 PDO permite conectar con múltiples bases de datos (MySQL, PostgreSQL, SQLite, etc.),
 mientras que mysqli solo conecta con MySQL. */

?>