<?php
//Muestra el listado de profesores
require_once '../controladores/cProfesores.php';
$controlador = new cProfesores();
$datos = $controlador->listar();
require_once $controlador->vista;
?>