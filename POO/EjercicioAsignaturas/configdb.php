<?php
    define('SERVIDOR', '13.1daw.esvirgua.com');
    define('USUARIO', 'user1daw_13');
    define('PASSWORD', 'OOhWU9g&C+dM8)vo'); 
    define('BBDD', 'asignaturas');
    function conectar() {
    $conexion = new mysqli(SERVIDOR, USUARIO, PASSWORD, BBDD);
    $conexion->set_charset("utf8"); 
    return $conexion;
    }
    $conexion =conectar();
?>