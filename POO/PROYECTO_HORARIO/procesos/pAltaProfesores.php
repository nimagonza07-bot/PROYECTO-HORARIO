<?php
//Guarda un profesor nuevo y muestra el listado
require_once '../controladores/cProfesores.php';
$controlador = new cProfesores();
$datos = $controlador->guardar();
require_once $controlador->vista;
?>