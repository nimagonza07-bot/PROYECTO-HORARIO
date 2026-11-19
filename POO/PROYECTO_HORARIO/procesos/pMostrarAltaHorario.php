<?php
//Muestra el formulario para añadir un tramo
include '../controladores/cHorario.php';
$controlador = new cHorario();
$datos = $controlador->alta();
include $controlador->vista;
?>