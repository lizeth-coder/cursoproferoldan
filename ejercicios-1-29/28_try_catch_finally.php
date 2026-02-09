<?php
// Manejo de Excepciones
try {
    throw new Exception("Excepción de prueba");
}
catch (Exception $e) {
    echo "Error manejado: " . $e->getMessage();
}
?>