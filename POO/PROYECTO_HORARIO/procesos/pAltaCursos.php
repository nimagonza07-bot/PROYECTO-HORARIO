<?php
//Guarda una clase nueva y muestra el listado
 require_once '../controladores/cCursos.php';
$controlador = new cCursos();
$datos = $controlador->guardar();
require_once $controlador->vista;
?>