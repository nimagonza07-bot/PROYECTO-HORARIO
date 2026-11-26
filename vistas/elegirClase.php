<?php $listaCursos = $datos; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Alta Horario</title>
    <link rel="stylesheet" href="estilos/estilo.css">
</head>
<body>
    <div class="header-bar-centrado">
        <h1 class="titulo-centrado">ALTA HORARIO</h1>
    </div>

    <div class="contenedor-formulario-clase">
        <form action="index.php?controlador=cHorario&metodo=ver" method="POST">
            <select name="clase" class="select-pill" required>
                <option value="">CLASE</option>
                <?php
                if (isset($listaCursos)) {var_dump($listaCursos[0]);
                    foreach ($listaCursos as $curso) {
                        echo '<option value="' . $curso['idCurso'] . '">' . $curso['nombre'] . '</option>';
                    }
                }
                ?>
            </select>

            <div class="espaciador-boton"></div>

            <input type="submit" value="REDIRIGIR" class="btn-redirigir-pill">
        </form>

        <div class="contenedor-btn-tramo">
            <a href="index.php?controlador=cCursos&metodo=alta" class="btn-tramo">AÑADIR CLASE</a>
        </div>
    </div>
</body>
</html>