<?php
// Iterar arreglo asociativo
$datosUsuario = [
    "nombre" => "Desarrollador",
    "sitio" => "dev.local"
];

foreach ($datosUsuario as $clave => $valor) {
    echo "$clave: $valor <br>";
}
?>