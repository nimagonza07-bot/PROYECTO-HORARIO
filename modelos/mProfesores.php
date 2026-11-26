<?php
require_once __DIR__ . '/../configdb.php';

class mProfesores extends ConfigDB
{
    public function obtenerTodos()
    {
        $sql = "SELECT * FROM profesores";
        $resultado = $this->conexion->query($sql);
        $datos = array();

        if ($resultado) {
            while ($fila = $resultado->fetch_assoc()) {
                $datos[] = $fila;
            }
        }

        return $datos;
    }

    public function obtenerPorId($idProfesor)
    {
        $sql = "SELECT * FROM profesores WHERE idProfesor = '$idProfesor'";
        $resultado = $this->conexion->query($sql);
        return $resultado->fetch_assoc();
    }

    public function insertarProfesor($nombre, $email)
    {
        $sql = "INSERT INTO profesores (nombre, email) VALUES ('$nombre', '$email')";
        return $this->conexion->query($sql);
    }
    public function modificarProfesor($idProfesor, $nombre, $email)
    {
        $sql = "UPDATE profesores SET nombre = '$nombre', email = '$email' WHERE idProfesor = '$idProfesor'";
        return $this->conexion->query($sql);
    }

    public function borrarProfesor($idProfesor)
    {
        $sql = "DELETE FROM profesores WHERE idProfesor = '$idProfesor'";
        return $this->conexion->query($sql);
    }
}
?>