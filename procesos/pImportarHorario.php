<?php
//Guarda el horario de la clase y lo muestra
include '../controladores/cHorario.php';
$controlador = new cHorario();
$datos = $controlador->guardar();
include $controlador->vista;
?>