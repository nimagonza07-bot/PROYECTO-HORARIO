<?php
//Muestra el formulario para editar un profesor
include '../controladores/cProfesores.php';
$controlador = new cProfesores();
$datos = $controlador->editar();
include $controlador->vista;
?>