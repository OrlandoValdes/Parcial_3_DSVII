<?php
require_once __DIR__ . '/../../helpers/Signature.php';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte General RRHH</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>
<body>

<?php include __DIR__ . '/../layout/navbar.php'; ?>

<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2>Reporte General de Recursos Humanos</h2>

        <a href="index.php?action=exportExcel"
           class="btn btn-success">
            Exportar a Excel
        </a>

    </div>

    <table class="table table-bordered table-hover">

        <thead class="table-dark">

        <tr>
            <th>ID</th>
            <th>Colaborador</th>
            <th>Cargo</th>
            <th>Planilla</th>
            <th>Salario</th>
            <th>Fecha Inicio</th>
            <th>Fecha Fin</th>
            <th>Estado</th>
            <th>Integridad</th>
            <th>Motivo de Baja</th>
        </tr>

        </thead>

        <tbody>

        <?php foreach($reporte as $r): ?>

        <?php

        $firmaValida = Signature::verify(
            $r['salario'],
            $r['colaborador_id'],
            $r['tipo_planilla_id'],
            $r['ocupacion_id'],
            $r['fecha_inicio'],
            $r['firma_hash']
        );

        ?>

        <tr>

            <td><?= $r['id'] ?></td>

            <td>
                <?= $r['nombre'] ?>
                <?= $r['apellido'] ?>
            </td>

            <td><?= $r['ocupacion'] ?></td>

            <td><?= $r['tipo_planilla'] ?></td>

            <td>
                $<?= number_format($r['salario'],2) ?>
            </td>

            <td>
                <?= $r['fecha_inicio'] ?>
            </td>

            <td>
                <?= $r['fecha_fin'] ?: '-' ?>
            </td>

            <td>

                <?php if($r['empleado_activo']): ?>

                    <span class="badge bg-success">
                        Activo
                    </span>

                <?php else: ?>

                    <span class="badge bg-danger">
                        Inactivo
                    </span>

                <?php endif; ?>

            </td>

            <td>

                <?php if($firmaValida): ?>

                    <span class="badge bg-success">
                        ✔ Íntegro
                    </span>

                <?php else: ?>

                    <span class="badge bg-danger">
                        ✘ Alterado
                    </span>

                <?php endif; ?>

            </td>

            <td>

                <?= !empty($r['motivo_baja'])
                    ? $r['motivo_baja']
                    : '-' ?>

            </td>

        </tr>

        <?php endforeach; ?>

        </tbody>

    </table>

</div>

</body>
<footer style="
    background-color: #1f2937;
    color: #ffffff;
    text-align: center;
    padding: 20px 10px;
    margin-top: 40px;
    width: 100%;
    position: relative;
    bottom: 0;
    font-family: Arial, sans-serif;
">

    <p style="margin: 5px 0; font-size: 14px;">
        © 2026 iTECH Contrataciones. All rights reserved.
    </p>

    <p style="margin: 5px 0; font-size: 13px; color: #cbd5e1;">
        Contacto: soporte@itech.com | Tel: +507 6000-0000
    </p>

</footer>
</html>