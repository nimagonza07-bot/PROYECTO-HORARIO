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
    <title>Borrar Asignatura</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
    <h1>Borrar Asignatura</h1>
    <p>¿Seguro que quieres borrar esta asignatura?</p>
    <p><?=$nombre?></p>
    <br>
    <form action="cAsignaturas.php" method="POST">
        <input type="hidden" name="idBorrar" value="<?=$id?>">
        <input type="submit" value="Si borrar">
    </form>
    <br>
    <a href="cAsignaturas.php">Cancelar y Volver</a>
</body>
</html>