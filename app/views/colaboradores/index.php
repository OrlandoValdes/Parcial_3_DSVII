<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Colaboradores</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>
<body>
<?php include __DIR__ . '/../layout/navbar.php'; ?>
<div class="container mt-4">

    <div class="d-flex justify-content-between mb-3">
        <h2>Listado de Colaboradores</h2>

        <a href="index.php?action=createColaborador"
           class="btn btn-success">
            Nuevo Colaborador
        </a>
    </div>

    <table class="table table-bordered table-hover">

        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Identidad</th>
                <th>Nombre</th>
                <th>Edad</th>
                <th>Sexo</th>
                <th>Nacionalidad</th>
                <th>Ruta</th>
                <th>Correo</th>
                <th>Celular</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>

        <?php foreach($colaboradores as $c): ?>

            <tr>

                <td><?= $c['id'] ?></td>

                <td><?= $c['identidad'] ?></td>

                <td>
                    <?= $c['nombre'] ?>
                    <?= $c['apellido'] ?>
                </td>

                <td><?= $c['edad'] ?></td>

                <td><?= $c['sexo'] ?></td>

                <td><?= $c['nacionalidad'] ?></td>

                <td><?= $c['ruta'] ?></td>

                <td><?= $c['correo'] ?></td>

                <td><?= $c['celular'] ?></td>

                <td>

                    <a href="index.php?action=editColaborador&id=<?= $c['id'] ?>"
                       class="btn btn-warning btn-sm">
                        Editar
                    </a>

                    <a href="index.php?action=deleteColaborador&id=<?= $c['id'] ?>"
                       class="btn btn-danger btn-sm"
                       onclick="return confirm('¿Eliminar colaborador?')">
                        Eliminar
                    </a>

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