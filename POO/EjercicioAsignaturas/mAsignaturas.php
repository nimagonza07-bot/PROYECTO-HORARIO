<?php
require_once 'configdblocal.php';
class asignatura
{
    function listarAsignaturas($conexion) {
        $sql = "SELECT id, abreviatura, nombre, color_hex FROM asignaturas";        
        $resultado = $conexion->query($sql);
        $asignaturas = [];
        while($fila=$resultado->fetch_array()) {
            $asignaturas[] = $fila; 
        }
        return $asignaturas; // Devolvemos el array lleno
    }
    
    function añadirAsignatura($conexion, $abreviatura, $nombre, $colorHex) {
        $sql = "INSERT INTO asignaturas (abreviatura, nombre, color_hex) VALUES ('$abreviatura', '$nombre', '$colorHex')";
        $conexion->query($sql);
    }
    function obtenerAsignaturaPorId($conexion, $id) {
        $sql = "SELECT id, abreviatura, nombre, color_hex FROM asignaturas WHERE id = $id";
        $resultado = $conexion->query($sql);
        return $resultado->fetch_array();
    }
    
    function modificarAsignatura($conexion, $id, $abreviatura, $nombre, $colorHex) {
        $sql = "UPDATE asignaturas 
                SET abreviatura = '$abreviatura', nombre = '$nombre', color_hex = '$colorHex' 
                WHERE id = $id";
        $conexion->query($sql);
    }
    function borrarAsignatura($conexion, $id) 
    {
        $sql = "DELETE FROM asignaturas WHERE id = $id";
        $conexion->query($sql);
    }
};
?>