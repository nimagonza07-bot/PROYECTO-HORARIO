<?php
$idClase = $datos['idClase'];
$textos  = $datos['textos'];

$horas = array('8:15-9:10', '9:10-10:05', '10:05-11:00', '11:30-12:25', '12:25-13:20', '13:20-14:15', '14:15-15:00');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión Horaria</title>
    <link rel="stylesheet" href="estilos/estilo.css">
</head>
<body>
    <div class="header-bar-horario">
        <div class="titulo-header">
            GESTION HORARIA 26/27
        </div>
        <div class="menu-header">
            <a href="index.php?controlador=cCursos&metodo=listar" class="btn-nav">CLASES</a>
            <a href="index.php?controlador=cProfesores&metodo=listar" class="btn-nav">PROFESORES</a>
            <a href="index.php?controlador=cAsignaturas&metodo=listar" class="btn-nav">ASIGNATURAS</a>
        </div>
    </div>

    <div class="contenedor-principal-horario">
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
                    if (isset($textos[$dia][$hora]))
                    {
                        echo $textos[$dia][$hora];
                    }
                    echo '</td>';
                }

                echo '</tr>';
            }
            ?>
        </table>

        <div class="contenedor-btn-tramo">
           <a href="index.php?controlador=cHorario&metodo=editar&clase=<?php echo $idClase; ?>" class="btn-tramo">EDITAR HORARIO</a>
        </div>
    </div>
</body>
</html>