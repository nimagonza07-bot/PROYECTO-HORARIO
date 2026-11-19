<?php
//Pide confirmación antes de borrar un profesor
include '../controladores/cProfesores.php';
$controlador = new cProfesores();
$datos = $controlador->confirmarBorrar();
include $controlador->vista;
?>