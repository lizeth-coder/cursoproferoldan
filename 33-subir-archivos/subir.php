<?php

$archivo = $_FILES['documento'];

// var_dump($archivo);

$nombreArchivo = $archivo['name'];
$rutaTemporal = $archivo['tmp_name'];

if (move_uploaded_file($rutaTemporal, 'subidos/' . $nombreArchivo)) {
    echo "<h1>Carga completada exitosamente</h1>";
}
else {
    echo "<h1>Error en la carga del documento</h1>";
}

echo "<br><br> <a href='index.php'>Regresar</a>";

?>