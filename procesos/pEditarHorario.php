<?php
//Muestra el horario de una clase para editarlo
include '../controladores/cHorario.php';
$controlador = new cHorario();
$datos = $controlador->editar();
include $controlador->vista;
?>