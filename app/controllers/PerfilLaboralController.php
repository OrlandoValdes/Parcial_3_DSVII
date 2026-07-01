<?php

require_once __DIR__ . '/../models/PerfilLaboral.php';
require_once __DIR__ . '/../helpers/Validator.php';
require_once __DIR__ . '/../helpers/Sanitizer.php';
require_once __DIR__ . '/../helpers/Signature.php';

class PerfilLaboralController
{
    private $model;

    public function __construct()
    {
        $this->model = new PerfilLaboral();
    }

    public function index()
    {
        $perfiles = $this->model->getAll();

        require_once __DIR__ .
            '/../views/perfiles/index.php';
    }

    
public function create()
{
    require_once __DIR__ . '/../models/Colaborador.php';
    require_once __DIR__ . '/../models/Ocupacion.php';
    require_once __DIR__ . '/../models/TipoPlanilla.php';

    $colaboradores = (new Colaborador())->getAll();

    $ocupaciones = (new Ocupacion())->getAll();

    $tiposPlanilla = (new TipoPlanilla())->getAll();

    require_once __DIR__ .
        '/../views/perfiles/create.php';
}

    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location:index.php");
            exit;
        }

        $colaboradorId = intval($_POST['colaborador_id']);
        $ocupacionId = intval($_POST['ocupacion_id']);
        $tipoPlanillaId = intval($_POST['tipo_planilla_id']);
        $salario = floatval($_POST['salario']);
        $fechaInicio = $_POST['fecha_inicio'];
        $fechaFin = !empty($_POST['fecha_fin'])
            ? $_POST['fecha_fin']
            : null;

        if (!Validator::positiveNumber($salario)) {
            die("Salario inválido");
        }

        /*
         * Desactivar cargos anteriores
         */
        $this->model->desactivarCargosAnteriores(
            $colaboradorId
        );

        /*
         * Firma digital
         */
        $firma = Signature::generate(
            $salario,
            $colaboradorId,
            $tipoPlanillaId,
            $ocupacionId,
            $fechaInicio
        );

        $this->model->insert([
            'colaborador_id' => $colaboradorId,
            'ocupacion_id' => $ocupacionId,
            'tipo_planilla_id' => $tipoPlanillaId,
            'salario' => $salario,
            'fecha_inicio' => $fechaInicio,
            'fecha_fin' => $fechaFin,
            'cargo_activo' => 1,
            'empleado_activo' => 1,
            'motivo_baja' => null,
            'firma_hash' => $firma
        ]);

        header("Location:index.php?action=perfiles");
        exit;
    }

    public function baja($id)
    {
        $motivo = Sanitizer::text(
            $_POST['motivo_baja']
        );

        $this->model->darDeBaja(
            $id,
            $motivo
        );

        header("Location:index.php?action=perfiles");
        exit;
    }
}