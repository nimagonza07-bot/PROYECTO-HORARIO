<?php $listaProfesores = $datos; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Profesores</title>
    <link rel="stylesheet" href="estilos/estilo.css">
</head>
<body>
    <div class="header-bar-horario">
        <div class="titulo-header">
            PROFESORES
        </div>
        <div class="menu-header">
            <a href="index.php?controlador=cCursos&metodo=listar" class="btn-nav">CLASES</a>
            <a href="index.php?controlador=cAsignaturas&metodo=listar" class="btn-nav">ASIGNATURAS</a>
        </div>
    </div>

    <div class="contenedor-principal-horario">

        <table class="tabla-horario">
            <thead>
                <tr class="fila-cabecera-dias">
                    <th>NOMBRE</th>
                    <th>EMAIL</th>
                    <th>EDITAR</th>
                    <th>BORRAR</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if (isset($listaProfesores)) {
                    foreach ($listaProfesores as $prof) {
                        echo '<tr>';
                        echo '<td>' . $prof['nombre'] . '</td>';
                        echo '<td>' . $prof['email'] . '</td>';
                        echo '<td><a href="index.php?controlador=cProfesores&metodo=editar&id=' . $prof['idProfesor'] . '" title="Editar"><img src="estilos/lapiz.png" alt="Editar"></a></td>';
                        echo '<td><a href="index.php?controlador=cProfesores&metodo=confirmarBorrar&id=' . $prof['idProfesor'] . '" title="Borrar"><img src="estilos/x.png" alt="Borrar"></a></td>';
                        echo '</tr>';
                    }
                }
                ?>
            </tbody>
        </table>

        <div class="contenedor-btn-tramo">
            <a href="index.php?controlador=cProfesores&metodo=alta" class="btn-tramo">AÑADIR PROFESOR</a>
        </div>
    </div>
</body>
</html>