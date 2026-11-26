<?php $profesor = $datos; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Profesor</title>
    <link rel="stylesheet" href="estilos/estilo.css">
</head>
<body>
    <div class="header-bar-centrado">
        <h1 class="titulo-centrado">EDITAR PROFESOR</h1>
    </div>

    <div class="contenedor-formulario">
        <form action="index.php?controlador=cProfesores&metodo=modificar" method="POST">
            <input type="hidden" name="idProfesor" value="<?php echo $profesor['idProfesor']; ?>">
            <div class="grupo-input">
                <input type="text" name="nombre" value="<?php echo $profesor['nombre']; ?>" required>
            </div>
            <div class="grupo-input">
                <input type="email" name="email" value="<?php echo $profesor['email']; ?>" required>
            </div>
            <input type="submit" name="modificarProfesor" value="GUARDAR" class="btn-registrar">
        </form>
    </div>
</body>
</html>