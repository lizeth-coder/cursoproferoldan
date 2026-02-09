<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario Integrado</title>
</head>

<body>

    <h1>Datos de Participante</h1>

    <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST">
        <input type="text" name="participante" placeholder="Participante:">
        <input type="text" name="curso" placeholder="Curso:">
        <br>
        <button type="submit" name="submit">Enviar</button>
    </form>

    <?php

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $participante = $_POST['participante'];
    $curso = $_POST['curso'];

    if (empty($participante)) {
        echo "El participante es requerido";
    }
    else {
        echo "<br>Participante: $participante";
    }

    if (empty($curso)) {
        echo "<br>El curso es requerido";
    }
    else {
        echo "<br>Curso: $curso";
    }
}
?>

</body>

</html>