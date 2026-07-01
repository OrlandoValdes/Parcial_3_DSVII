<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Perfiles Laborales</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>
<body>
<?php include __DIR__ . '/../layout/navbar.php'; ?>
<div class="container mt-4">

    <div class="d-flex justify-content-between mb-3">

        <h2>Historial Laboral</h2>

        <a href="index.php?action=createPerfil"
           class="btn btn-success">
            Nuevo Perfil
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
            <th>Inicio</th>
            <th>Fin</th>
            <th>Cargo Activo</th>
            <th>Empleado Activo</th>
            <th>Acciones</th>
        </tr>

        </thead>

        <tbody>

        <?php foreach($perfiles as $p): ?>

        <tr>

            <td><?= $p['id'] ?></td>

            <td>
                <?= $p['nombre'] ?>
                <?= $p['apellido'] ?>
            </td>

            <td><?= $p['ocupacion'] ?></td>

            <td><?= $p['tipo_planilla'] ?></td>

            <td>$<?= number_format($p['salario'],2) ?></td>

            <td><?= $p['fecha_inicio'] ?></td>

            <td><?= $p['fecha_fin'] ?? '-' ?></td>

            <td>

                <?php if($p['cargo_activo']): ?>

                    <span class="badge bg-success">
                        Sí
                    </span>

                <?php else: ?>

                    <span class="badge bg-danger">
                        No
                    </span>

                <?php endif; ?>

            </td>

            <td>

                <?php if($p['empleado_activo']): ?>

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

                <?php if($p['empleado_activo']): ?>

                <button
                    class="btn btn-danger btn-sm"
                    data-bs-toggle="modal"
                    data-bs-target="#modal<?= $p['id'] ?>">
                    Dar de Baja
                </button>

                <?php endif; ?>

            </td>

        </tr>

        <div class="modal fade"
             id="modal<?= $p['id'] ?>">

            <div class="modal-dialog">

                <div class="modal-content">

                    <form method="POST"
                          action="index.php?action=bajaPerfil&id=<?= $p['id'] ?>">

                        <div class="modal-header">

                            <h5 class="modal-title">
                                Motivo de Baja
                            </h5>

                        </div>

                        <div class="modal-body">

                            <textarea
                                name="motivo_baja"
                                class="form-control"
                                required></textarea>

                        </div>

                        <div class="modal-footer">

                            <button class="btn btn-danger">
                                Confirmar
                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

        <?php endforeach; ?>

        </tbody>

    </table>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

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