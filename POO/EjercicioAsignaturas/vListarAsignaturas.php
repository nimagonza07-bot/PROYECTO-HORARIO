<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lista de Asignaturas</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
    <h1>Mis Asignaturas</h1>
    <table border="1" cellpadding="3">
        <tr>
            <th>ID</th>
            <th>Abreviatura</th>
            <th>Nombre</th>
            <th>Color</th>
            <th>Editar</th>
            <th>Borrar</th>
        </tr>
        <?php
        foreach ($listaAsig as $fila) {
            echo "<tr>";
            echo "<td>" . $fila['id'] . "</td>";
            echo "<td>" . $fila['abreviatura'] . "</td>";
            echo "<td>" . $fila['nombre'] . "</td>";
            echo '<td style="background-color: ' . $fila['color_hex'] . ';">' . $fila['color_hex'] . '</td>';
            echo '<td><a href="cAsignaturas.php?action=editar&id=' . $fila['id'] . '">EDITAR</a></td>';
            echo '<td><a href="cAsignaturas.php?action=confirmarBorrar&id='.$fila['id'].'">BORRAR</a></td>';
            echo "</tr>";
        }
        ?>
    </table>
    <br>
    <a href="anadir.html">Añadir nueva asignatura</a>
</body>
</html>