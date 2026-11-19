<?php
require_once __DIR__ . '/../modelos/mProfesores.php';

class cProfesores
{
    public $vista;
    public $mensaje = "";

    public function listar()
    {
        $mProf = new mProfesores();
        $this->vista = 'vistas/vProfesores.php';
        return $mProf->obtenerTodos();
    }

    public function editar()
    {
        $mProf = new mProfesores();
        $datos = null;
        if (isset($_GET['id']))
        {
            $datos = $mProf->obtenerPorId($_GET['id']);
        }
        $this->vista = 'vistas/vEditarProfesor.php';
        return $datos;
    }

    public function guardar()
    {
        if (isset($_POST['guardarProfesor']))
        {
            $mProf = new mProfesores();
            $mProf->insertarProfesor($_POST['nombre'], $_POST['email']);
        }
        return $this->listar();
    }

    public function modificar()
    {
        if (isset($_POST['modificarProfesor']))
        {
            $mProf = new mProfesores();
            $mProf->modificarProfesor($_POST['idProfesor'], $_POST['nombre'], $_POST['email']);
        }
        return $this->listar();
    }

    public function borrar()
    {
        if (isset($_GET['id']))
        {
            $mProf = new mProfesores();
            $mProf->borrarProfesor($_GET['id']);
            $this->mensaje = "Profesor borrado correctamente";
        }
        return $this->listar();
    }
    public function confirmarBorrar()
    {
        $mProf = new mProfesores();
        $datos = null;
        if (isset($_GET['id']))
        {
            $datos = $mProf->obtenerPorId($_GET['id']);
            $this->mensaje = "¿Seguro que quieres borrar al profesor " . $datos['nombre'] . "?";
        }
        $this->vista = 'vistas/vConfirmarProfesor.php';
        return $datos;
    }
    public function alta()
    {
        $this->vista = 'vistas/vAltaProfesor.html';
        return null;
    }
}
?>