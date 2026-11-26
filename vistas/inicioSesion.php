<?php 
$correo=$_POST['correo'];
$contrasenia=$_POST['pw'];



?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INICIO DE SESION</title>
    <link rel="stylesheet" href="estilos/estilo.css">
</head>
<body>
    <div class="header-bar-centrado">
        <h1 class="titulo-centrado">INICIO SESION</h1>
    </div>
    <div class="contenedor-formulario">
        <form action="#" method="POST">
            <div class="grupo-input">
                <input type="text" name="correo" placeholder="CORREO" required>
            </div>
            <div class="grupo-input">
                <input type="text" name="pw" placeholder="PASSWORD" required>
            </div>
            <input type="submit" name="iniciarSesion" value="ENTRAR" class="btn-registrar">
        </form>
    </div>
</body>
</html>