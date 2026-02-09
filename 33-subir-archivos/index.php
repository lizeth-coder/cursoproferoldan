<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carga de Documentos</title>
</head>

<body>

    <h1>Carga de documentos al servidor</h1>

    <form action="subir.php" method="POST" enctype="multipart/form-data">
        <input type="file" name="documento">
        <br>
        <button type="submit">Enviar</button>
    </form>

</body>

</html>