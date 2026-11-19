<?php
$id = $datosAsignatura['id'];
$abreviatura = $datosAsignatura['abreviatura'];
$nombre = $datosAsignatura['nombre'];
$colorHex = $datosAsignatura['color_hex'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Modificar Asignatura</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
    <h1>Modificar Asignatura</h1>
    <form action="cAsignaturas.php" method="POST"> 
        <input type="hidden" name="id" value="<?=$id?>">
        <label>Abreviatura:</label><br>
        <input type="text" name="abreviatura" value="<?=$abreviatura?>" required><br><br>
        <label>Nombre de la Asignatura:</label><br>
        <input type="text" name="nombre" value="<?=$nombre?>" required><br><br>
        <label>Color de la Asignatura:</label><br>
        <input type="color" name="color_hex" value="<?=$colorHex?>" required><br><br>
        <input type="submit" value="Guardar cambios">   
    </form>
    <br>
    <a href="cAsignaturas.php">Cancelar y Volver</a>
</body>
</html>