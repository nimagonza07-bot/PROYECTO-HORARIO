<?php
//Borra un profesor y muestra el listado
require_once '../controladores/cProfesores.php';
$controlador = new cProfesores();
$datos = $controlador->borrar();
require_once $controlador->vista;
?>