<?php
//Modifica un profesor y muestra el listado
require_once '../controladores/cProfesores.php';
$controlador = new cProfesores();
$datos = $controlador->modificar();
require_once $controlador->vista;
?>