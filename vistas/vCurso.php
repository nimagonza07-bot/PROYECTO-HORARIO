<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lista de Clases</title>
    <link rel="stylesheet" href="estilos/estilo.css">
</head>
<body>

    <div class="header-bar">
        <h1>CLASES</h1>
    </div>

    <div class="contenedor-tabla">
        <form action="controladores/cCurso.php" method="POST">
            <input type="hidden" name="vista" value="alta">
            <input type="submit" value="AÑADIR CLASE" class="btn-registrar">
        </form>

        <table class="tabla-datos">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>CLASE</th>
                    <th>TURNO</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if(is_array($listaCursos) && isset($listaCursos))
                    {
                        foreach ($listaCursos as $curso) {
                            echo '<tr>';
                            echo '<td>' . $curso['idClase'] . '</td>';
                            echo '<td>' . $curso['nombre'] . '</td>';
                            echo '<td>' . $curso['turno'] . '</td>';
                            echo '</tr>';
                        }
                    }
                
                ?>
            </tbody>
        </table>
    </div>

</body>
</html>