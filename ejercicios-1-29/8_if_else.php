<?php
// Sentencia IF ELSE
$usuarioLogueado = false;

if ($usuarioLogueado) {
    echo "Acceso concedido";
}
else {
    echo "Acceso denegado";
}
echo "<hr>";

// Operador Ternario
// condicion ? verdadero : falso;
$edadUsuario = 18;
echo($edadUsuario >= 18) ? "Adulto" : "Joven";
?>