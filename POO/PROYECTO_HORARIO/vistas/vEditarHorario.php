<?php
$idClase          = $datos['idClase'];
$listaAsignaturas = $datos['listaAsignaturas'];
$listaProfesores  = $datos['listaProfesores'];
$asignaturas      = $datos['asignaturas'];
$profesores       = $datos['profesores'];

$horas = array('8:15-9:10', '9:10-10:05', '10:05-11:00', '11:30-12:25', '12:25-13:20', '13:20-14:15', '14:15-15:00');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Horario</title>
    <link rel="stylesheet" href="estilos/estilo.css">
</head>
<body>
    <div class="header-bar-horario">
        <div class="titulo-header">
            EDITAR HORARIO
        </div>
    </div>

    <div class="contenedor-principal-horario">
        <form action="index.php?controlador=cHorario&metodo=guardar" method="POST">
            <input type="hidden" name="idClase" value="<?php echo $idClase; ?>">

            <table class="tabla-horario">
                <tr class="fila-cabecera-dias">
                    <th>HORAS</th>
                    <th>LUNES</th>
                    <th>MARTES</th>
                    <th>MIERCOLES</th>
                    <th>JUEVES</th>
                    <th>VIERNES</th>
                </tr>

                <?php
                for ($hora = 1; $hora <= 7; $hora++)
                {
                    echo '<tr>';
                    echo '<td class="col-hora">' . $horas[$hora - 1] . '</td>';

                    for ($dia = 1; $dia <= 5; $dia++)
                    {
                        echo '<td>';

                        echo '<select name="asignatura[' . $dia . '][' . $hora . ']" class="select-celda">';
                        echo '<option value="">LIBRE</option>';
                        foreach ($listaAsignaturas as $asig)
                        {
                            echo '<option value="' . $asig['idAsignatura'] . '"';
                            if (isset($asignaturas[$dia][$hora]) && $asignaturas[$dia][$hora] == $asig['idAsignatura'])
                            {
                                echo ' selected';
                            }
                            echo '>' . $asig['siglas'] . '</option>';
                        }
                        echo '</select>';

                        echo '<select name="profesor[' . $dia . '][' . $hora . ']" class="select-celda">';
                        echo '<option value="">PROFESOR</option>';
                        foreach ($listaProfesores as $prof)
                        {
                            echo '<option value="' . $prof['idProfesor'] . '"';
                            if (isset($profesores[$dia][$hora]) && $profesores[$dia][$hora] == $prof['idProfesor'])
                            {
                                echo ' selected';
                            }
                            echo '>' . $prof['nombre'] . '</option>';
                        }
                        echo '</select>';

                        echo '</td>';
                    }

                    echo '</tr>';
                }
                ?>
            </table>

            <div class="contenedor-btn-tramo">
                <input type="submit" name="guardarHorario" value="GUARDAR HORARIO" class="btn-importar-pill">
                <a href="index.php?controlador=cHorario&metodo=ver&clase=<?php echo $idClase; ?>" class="btn-tramo">CANCELAR</a>
            </div>
        </form>
    </div>
</body>
</html>