<?php
require_once __DIR__ . '/../modelos/mHorario.php';
require_once __DIR__ . '/../modelos/mAsignatura.php';
require_once __DIR__ . '/../modelos/mProfesores.php';

class cHorario
{
    public $vista;

    public function ver()
    {
        
        $idClase = 1;
        if (isset($_POST['clase']))
        {
            $idClase = $_POST['clase'];
        }
        else if (isset($_GET['clase']))
        {
            $idClase = $_GET['clase'];
        }
        return $this->cargarVer($idClase);
    }

    public function editar()
    {
        $idClase = 1;
            if (isset($_POST['clase']))
            {
                $idClase = $_POST['clase'];
            }
            else if (isset($_GET['clase']))
            {
                $idClase = $_GET['clase'];
            }

        $mHorario = new mHorario();
        $mAsig = new mAsignatura();
        $mProf = new mProfesores();

        $this->vista = 'vistas/vEditarHorario.php';
        return array(
            'idClase'          => $idClase,
            'listaAsignaturas' => $mAsig->obtenerTodas(),
            'listaProfesores'  => $mProf->obtenerTodos(),
            'asignaturas'      => $mHorario->obtenerAsignaturas($idClase),
            'profesores'       => $mHorario->obtenerProfesores($idClase)
        );
    }

    public function guardar()
    {
        $idClase = 1;

        if (isset($_POST['guardarHorario']) && !empty($_POST['idClase']))
        {
            $mHorario = new mHorario();
            $idClase = $_POST['idClase'];
            $mHorario->guardarSemana($idClase, $_POST['asignatura'], $_POST['profesor']);
        }

        return $this->cargarVer($idClase);
    }

    private function cargarVer($idClase)
    {
        $mHorario = new mHorario();

        $this->vista = 'vistas/vHorario.php';
        return array(
            'idClase' => $idClase,
            'textos'  => $mHorario->obtenerTextos($idClase)
        );
    }
    
}
?>