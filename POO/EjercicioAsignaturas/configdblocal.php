<?php
    define('SERVIDOR', 'localhost');
    define('USUARIO', 'root');
    define('PASSWORD', ''); 
    define('BBDD', 'asignaturas');
    function conectar() {
    $conexion = new mysqli(SERVIDOR, USUARIO, PASSWORD, BBDD);
    $conexion->set_charset("utf8"); 
    return $conexion;
    }
    $conexion =conectar();
?>