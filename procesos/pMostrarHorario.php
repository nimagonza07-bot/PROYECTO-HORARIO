<?php
//Muestra el horario de una clase
include '../controladores/cHorario.php';
$controlador = new cHorario();
$datos = $controlador->ver();
include $controlador->vista;
?>