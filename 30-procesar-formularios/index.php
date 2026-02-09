<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario de Registro</title>
</head>

<body>
    <form action="recibir.php" method="get">
        <label for="usuario_nombre">Nombre Completo:</label>
        <br>
        <input type="text" name="usuario_nombre" id="usuario_nombre">
        <br>
        <label for="usuario_edad">Edad Actual:</label>
        <br>
        <input type="text" name="usuario_edad" id="usuario_edad">
        <br>
        <button type="submit">Enviar</button>
    </form>

</body>

</html>