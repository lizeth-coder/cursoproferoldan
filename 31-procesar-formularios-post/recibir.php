<?php
// print_r($_POST);

// Nota: GET envía datos por URL, POST los envía ocultos.

if (isset($_POST['alumno'])) {
    $alumno = $_POST['alumno'];
    $asignatura = $_POST['asignatura'];

    var_dump($_POST);

    echo "Inscripción correcta para: " . $alumno;

}
else {
    echo "No se recibieron datos.";
}
?>