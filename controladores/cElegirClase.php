<?php
require_once __DIR__ . '/../modelos/mCursos.php';

$mCurs = new mCurso();
$listaCursos = $mCurs->obtenerTodos();
?>