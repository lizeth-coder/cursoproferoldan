<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro Escolar</title>
</head>

<body>
    <form action="recibir.php" method="post">
        <label for="alumno">Alumno:</label>
        <br>
        <input type="text" name="alumno" id="alumno" required>
        <br>
        <label for="asignatura">Materia cursada:</label>
        <br>
        <input type="text" name="asignatura" id="asignatura" required>
        <br>
        <button type="submit">Enviar</button>
    </form>
</body>

</html>