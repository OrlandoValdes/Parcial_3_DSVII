<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nuevo Perfil Laboral</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>
<body>
<?php include __DIR__ . '/../layout/navbar.php'; ?>
<div class="container mt-4">

    <h2>Registrar Perfil Laboral</h2>

    <form method="POST"
          action="index.php?action=storePerfil">

        <div class="row">

            <div class="col-md-6 mb-3">

                <label>Colaborador</label>

                <select
                    name="colaborador_id"
                    class="form-select"
                    required>

                    <?php foreach($colaboradores as $c): ?>

                    <option value="<?= $c['id'] ?>">

                        <?= $c['nombre'] ?>
                        <?= $c['apellido'] ?>

                    </option>

                    <?php endforeach; ?>

                </select>

            </div>

            <div class="col-md-6 mb-3">

                <label>Ocupación</label>

                <select
                    name="ocupacion_id"
                    class="form-select"
                    required>

                    <?php foreach($ocupaciones as $o): ?>

                    <option value="<?= $o['id'] ?>">
                        <?= $o['nombre'] ?>
                    </option>

                    <?php endforeach; ?>

                </select>

            </div>

            <div class="col-md-6 mb-3">

                <label>Tipo de Planilla</label>

                <select
                    name="tipo_planilla_id"
                    class="form-select"
                    required>

                    <?php foreach($tiposPlanilla as $t): ?>

                    <option value="<?= $t['id'] ?>">
                        <?= $t['nombre'] ?>
                    </option>

                    <?php endforeach; ?>

                </select>

            </div>

            <div class="col-md-6 mb-3">

                <label>Salario</label>

                <input type="number"
                       step="0.01"
                       min="0"
                       name="salario"
                       class="form-control"
                       required>

            </div>

            <div class="col-md-6 mb-3">

                <label>Fecha Inicio</label>

                <input type="date"
                       name="fecha_inicio"
                       class="form-control"
                       required>

            </div>

            <div class="col-md-6 mb-3">

                <label>Fecha Fin</label>

                <input type="date"
                       name="fecha_fin"
                       class="form-control">

                <small class="text-muted">
                    Dejar vacío si el colaborador sigue activo.
                </small>

            </div>

        </div>

        <button class="btn btn-primary">
            Guardar Perfil
        </button>

        <a href="index.php?action=perfiles"
           class="btn btn-secondary">
            Cancelar
        </a>

    </form>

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
