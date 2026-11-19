<?php
//Muestra el listado de clases
require_once '../controladores/cCursos.php';
$controlador = new cCursos();
$datos = $controlador->listar();
require_once $controlador->vista;
?>