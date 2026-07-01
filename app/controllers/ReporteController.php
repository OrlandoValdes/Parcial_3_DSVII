<?php

require_once __DIR__ . '/../models/PerfilLaboral.php';
require_once __DIR__ . '/../helpers/Signature.php';

class ReporteController
{
    private $model;

    public function __construct()
    {
        $this->model = new PerfilLaboral();
    }

    public function index()
    {
        $reporte = $this->model->reporteGeneral();

        require_once __DIR__ .
            '/../views/reportes/index.php';
    }

    public function exportExcel()
{
    $datos = $this->model->reporteGeneral();

    // Encabezados para descarga de archivo CSV
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=reporte_rrhh.csv');

    // Abrir salida directa al navegador
    $output = fopen('php://output', 'w');

    // Encabezados del archivo CSV
    fputcsv($output, [
        'Colaborador',
        'Cargo',
        'Salario',
        'Estado',
        'Integridad'
    ]);

    foreach ($datos as $item) {

        // Validación de integridad (tu lógica ya existente)
        $firmaCalculada = Signature::generate(
            $item['salario'],
            $item['colaborador_id'],
            $item['tipo_planilla_id'],
            $item['ocupacion_id'],
            $item['fecha_inicio']
        );

        $integridad = ($firmaCalculada === $item['firma_hash'])
            ? 'VALIDO'
            : 'ALTERADO';

        // Escribir fila en CSV
        fputcsv($output, [
            $item['nombre'] . ' ' . $item['apellido'],
            $item['ocupacion'],
            $item['salario'],
            $item['empleado_activo'] ? 'Activo' : 'Inactivo',
            $integridad
        ]);
    }

    fclose($output);
    exit;
}

}