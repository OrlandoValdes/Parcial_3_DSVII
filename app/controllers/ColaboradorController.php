<?php

require_once __DIR__ . '/../models/Colaborador.php';
require_once __DIR__ . '/../helpers/Validator.php';
require_once __DIR__ . '/../helpers/Sanitizer.php';

class ColaboradorController
{
    private $model;

    public function __construct()
    {
        $this->model = new Colaborador();
    }

    public function index()
    {
        $colaboradores = $this->model->getAll();

        require_once __DIR__ .
            '/../views/colaboradores/index.php';
    }

    public function create() { 
        require_once __DIR__ . '/../models/Nacionalidad.php'; 
        require_once __DIR__ . '/../models/Ruta.php'; 
        $nacionalidades = (new Nacionalidad())->getAll(); 
        $rutas = (new Ruta())->getAll(); 
        require_once __DIR__ . '/../views/colaboradores/create.php'; 
    }

    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php");
            exit;
        }

        $identidad = Sanitizer::text($_POST['identidad']);
        $nombre = Sanitizer::titleCase($_POST['nombre']);
        $apellido = Sanitizer::titleCase($_POST['apellido']);
        $edad = intval($_POST['edad']);
        $tipoSangre = Sanitizer::text($_POST['tipo_sangre']);
        $sexo = Sanitizer::text($_POST['sexo']);
        $nacionalidad = intval($_POST['nacionalidad_id']);
        $ruta = intval($_POST['ruta_id']);
        $correo = Sanitizer::email($_POST['correo']);
        $celular = Sanitizer::text($_POST['celular']);

        $errores = [];

        if (!Validator::required($identidad))
            $errores[] = "La identidad es obligatoria";

        if (!Validator::required($nombre))
            $errores[] = "El nombre es obligatorio";

        if (!Validator::required($apellido))
            $errores[] = "El apellido es obligatorio";

        if (!Validator::positiveNumber($edad))
            $errores[] = "Edad inválida";

        if (!Validator::email($correo))
            $errores[] = "Correo inválido";

        if (!empty($errores)) {
            $_SESSION['errores'] = $errores;
            header("Location: index.php?action=createColaborador");
            exit;
        }

        $this->model->insert([
            'identidad' => $identidad,
            'nombre' => $nombre,
            'apellido' => $apellido,
            'edad' => $edad,
            'tipo_sangre' => $tipoSangre,
            'sexo' => $sexo,
            'nacionalidad_id' => $nacionalidad,
            'ruta_id' => $ruta,
            'correo' => $correo,
            'celular' => $celular
        ]);

        header("Location: index.php?action=colaboradores");
        exit;
    }

    public function edit($id)
    {
        $colaborador = $this->model->find($id);

        require_once __DIR__ .
            '/../views/colaboradores/edit.php';
    }

    public function update($id)
    {
        $this->model->update($id, $_POST);

        header("Location: index.php?action=colaboradores");
        exit;
    }

    public function delete($id)
    {
        $this->model->delete($id);

        header("Location: index.php?action=colaboradores");
        exit;
    }
}