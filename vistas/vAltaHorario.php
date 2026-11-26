<?php
$listaAsignaturas = $datos['asignaturas'];
$listaProfesores  = $datos['profesores'];
$listaCursos      = $datos['cursos'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Alta Horario</title>
    <link rel="stylesheet" href="../estilos/estilo.css">
</head>
<body>
    <div class="header-bar-centrado">
        <h1 class="titulo-centrado">ALTA TRAMO</h1>
    </div>

    <div class="contenedor-formulario-alta">
        <form action="pImportarHorario.php" method="POST">

            <div class="grupo-select-alta">
                <select name="idAsignatura" class="select-pill-alta" required>
                    <option value="">ASIGNATURA</option>
                    <?php
                    foreach ($listaAsignaturas as $asig) {
                        echo '<option value="' . $asig['idAsignatura'] . '">' . $asig['nombre'] . ' (' . $asig['siglas'] . ')</option>';
                    }
                    ?>
                </select>
            </div>

            <div class="grupo-select-alta">
                <select name="idProfesor" class="select-pill-alta" required>
                    <option value="">PROFESOR</option>
                    <?php
                    foreach ($listaProfesores as $prof) {
                        echo '<option value="' . $prof['idProfesor'] . '">' . $prof['nombre'] . '</option>';
                    }
                    ?>
                </select>
            </div>

            

            <div class="espaciador-boton-alta"></div>

            <input type="submit" name="guardarHorario" value="IMPORTAR" class="btn-importar-pill">
        </form>
    </div>
</body>
</html>