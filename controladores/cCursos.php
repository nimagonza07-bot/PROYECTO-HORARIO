<?php
require_once __DIR__ . '/../modelos/mCursos.php'; //Sin el __dir__ no me funciona

class cCursos
{
    public $vista;

    public function listar()
    {
        $mCurs = new mCurso();
        $this->vista = 'vistas/elegirClase.php';
        return $mCurs->obtenerTodos();
    }

    public function guardar()
    {
        if (isset($_POST['guardarCurso']))
        {
            $mCurs = new mCurso();
            $mCurs->insertarCurso($_POST['nombre']);
        }
        return $this->listar();
    }
    public function alta()
    {
        $this->vista = 'vistas/vAltaClase.html';
        return null;
    }
}
?>