<?php
require_once 'configdblocal.php';
require_once 'mAsignaturas.php';

$mod = new asignatura();

if (isset($_GET['action'])) {
    
    if ($_GET['action']=='editar'&& isset($_GET['id'])) {
        $id = $_GET['id'];
        $datosAsignatura = $mod->obtenerAsignaturaPorId($conexion, $id);
        require_once 'modificar.php';
        exit();
    }
    else if ($_GET['action']=='confirmarBorrar'&& isset($_GET['id'])) {
        $datosAsignatura = $mod->obtenerAsignaturaPorId($conexion, $_GET['id']);
        require_once 'borrar.php';
        exit();
    }
}

if (isset($_POST['id'])) {
    $id = $_POST['id'];
    $abreviatura = $_POST['abreviatura'];
    $nombre = $_POST['nombre'];
    $colorHex = $_POST['color_hex'];

    $mod->modificarAsignatura($conexion, $id, $abreviatura, $nombre, $colorHex);
    header('Location: cAsignaturas.php');
    exit();
}

if (isset($_POST['idBorrar'])) {
    $mod->borrarAsignatura($conexion, $_POST['idBorrar']);
    header('Location: cAsignaturas.php');
    exit();
}

$listaAsig = $mod->listarAsignaturas($conexion);
require_once 'vListarAsignaturas.php';
?>