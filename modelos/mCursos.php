<?php
require_once __DIR__ . '/../configdb.php';

class mCurso extends ConfigDB
{
    public function obtenerTodos()
    {
        $sql = "SELECT idCurso, nombre FROM curso";
        $resultado = $this->conexion->query($sql);
        $datos = array();

        if ($resultado) {
            while ($fila = $resultado->fetch_assoc()) {
                $datos[] = $fila;
            }
        }

        return $datos;
    }

    public function obtenerPorId($idClase)
    {
        $sql = "SELECT idCurso AS idClase, nombre FROM curso WHERE idCurso = '$idClase'";
        $resultado = $this->conexion->query($sql);
        return $resultado->fetch_assoc();
    }

    public function insertarCurso($nombre)
    {
        $sql = "INSERT INTO curso (nombre) VALUES ('$nombre')";
        return $this->conexion->query($sql);
    }
    public function borrarCurso($idClase)
    {
        $sql = "DELETE FROM curso WHERE idCurso = '$idClase'";
        return $this->conexion->query($sql);
    }
}
?>