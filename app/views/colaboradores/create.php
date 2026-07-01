<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Colaborador</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>
<body>
<?php include __DIR__ . '/../layout/navbar.php'; ?>
<div class="container mt-4">

    <h2>Registrar Colaborador</h2>

    <form method="POST"
          action="index.php?action=storeColaborador">

        <div class="row">

            <div class="col-md-6 mb-3">
                <label>Identidad</label>
                <input type="text"
                       name="identidad"
                       class="form-control"
                       required>
            </div>

            <div class="col-md-6 mb-3">
                <label>Nombre</label>
                <input type="text"
                       name="nombre"
                       class="form-control"
                       required>
            </div>

            <div class="col-md-6 mb-3">
                <label>Apellido</label>
                <input type="text"
                       name="apellido"
                       class="form-control"
                       required>
            </div>

            <div class="col-md-6 mb-3">
                <label>Edad</label>
                <input type="number"
                       name="edad"
                       class="form-control"
                       required>
            </div>

            <div class="col-md-6 mb-3">
                <label>Tipo de Sangre</label>

                <select name="tipo_sangre"
                        class="form-select"
                        required>

                    <option>A+</option>
                    <option>A-</option>
                    <option>B+</option>
                    <option>B-</option>
                    <option>AB+</option>
                    <option>AB-</option>
                    <option>O+</option>
                    <option>O-</option>

                </select>
            </div>

            <div class="col-md-6 mb-3">
                <label>Sexo</label>

                <select name="sexo"
                        class="form-select"
                        required>

                    <option value="Masculino">Masculino</option>
                    <option value="Femenino">Femenino</option>
                    <option value="Otro">Otro</option>

                </select>
            </div>

            <div class="col-md-6 mb-3">
                <label>Nacionalidad</label>

                <select name="nacionalidad_id"
                        class="form-select">

                    <?php foreach($nacionalidades as $n): ?>

<option value="<?= $n['id'] ?>">
    <?= $n['nombre'] ?>
</option>

<?php endforeach; ?>

                </select>
            </div>

            <div class="col-md-6 mb-3">
                <label>Ruta</label>

                <select name="ruta_id"
                        class="form-select">

                    <?php foreach($rutas as $r): ?>

<option value="<?= $r['id'] ?>">
    <?= $r['nombre'] ?>
</option>

<?php endforeach; ?>

                </select>
            </div>

            <div class="col-md-6 mb-3">
                <label>Correo</label>

                <input type="email"
                       name="correo"
                       class="form-control"
                       required>
            </div>

            <div class="col-md-6 mb-3">
                <label>Celular</label>

                <input type="text"
                       name="celular"
                       class="form-control"
                       required>
            </div>

        </div>

        <button class="btn btn-primary">
            Guardar
        </button>

        <a href="index.php?action=colaboradores"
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