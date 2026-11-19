<?php
require_once __DIR__ . '/../configdb.php';

class mHorario extends ConfigDB
{
    public function obtenerTextos($idClase)
    {
        $sql = "SELECT h.dia, h.hora, a.siglas, p.nombre
                FROM horario h
                INNER JOIN asignatura a ON h.asignatura = a.idAsignatura
                LEFT JOIN profesores p ON h.profesor = p.idProfesor
                WHERE h.clase = '$idClase'";
        $resultado = $this->conexion->query($sql);
        $datos = array();

        while ($fila = $resultado->fetch_assoc())
        {
            $texto = $fila['siglas'];
            if ($fila['nombre'] != "")
            {
                $texto = $texto . ' - ' . $fila['nombre'];
            }
            $datos[$fila['dia']][$fila['hora']] = $texto;
        }

        return $datos;
    }

    public function obtenerAsignaturas($idClase)
    {
        $sql = "SELECT dia, hora, asignatura FROM horario WHERE clase = '$idClase'";
        $resultado = $this->conexion->query($sql);
        $datos = array();

        while ($fila = $resultado->fetch_assoc())
        {
            $datos[$fila['dia']][$fila['hora']] = $fila['asignatura'];
        }

        return $datos;
    }

    public function obtenerProfesores($idClase)
    {
        $sql = "SELECT dia, hora, profesor FROM horario WHERE clase = '$idClase'";
        $resultado = $this->conexion->query($sql);
        $datos = array();

        while ($fila = $resultado->fetch_assoc())
        {
            $datos[$fila['dia']][$fila['hora']] = $fila['profesor'];
        }

        return $datos;
    }

    public function borrarPorClase($idClase)
    {
        $sql = "DELETE FROM horario WHERE clase = '$idClase'";
        return $this->conexion->query($sql);
    }

    public function insertarTramo($idAsignatura, $idProfesor, $idClase, $dia, $hora)
    {
        $profesor = "NULL";
        if ($idProfesor != "")
        {
            $profesor = "'$idProfesor'";
        }

        $sql = "INSERT INTO horario (dia, hora, clase, profesor, asignatura)
                VALUES ('$dia', '$hora', '$idClase', $profesor, '$idAsignatura')";
        return $this->conexion->query($sql);
    }

    public function guardarSemana($idClase, $asignaturas, $profesores)
    {
        $this->conexion->query("BEGIN");

        $this->borrarPorClase($idClase);

        foreach ($asignaturas as $dia => $horas)
        {
            foreach ($horas as $hora => $idAsignatura)
            {
                if ($idAsignatura != "")
                {
                    $this->insertarTramo($idAsignatura, $profesores[$dia][$hora], $idClase, $dia, $hora);
                }
            }
        }

        $this->conexion->query("COMMIT");
    }
}
?>