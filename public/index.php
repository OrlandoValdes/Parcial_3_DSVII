<?php

session_start();

/*
|--------------------------------------------------------------------------
| CONTROLADORES
|--------------------------------------------------------------------------
*/

require_once '../app/controllers/ColaboradorController.php';
require_once '../app/controllers/PerfilLaboralController.php';
require_once '../app/controllers/ReporteController.php';

/*
|--------------------------------------------------------------------------
| ACCIÓN
|--------------------------------------------------------------------------
*/

$action = $_GET['action'] ?? 'home';

/*
|--------------------------------------------------------------------------
| ROUTER
|--------------------------------------------------------------------------
*/

switch ($action)
{

    /*
    |--------------------------------------------------------------------------
    | HOME
    |--------------------------------------------------------------------------
    */

    case 'home':
        ?>

        <!DOCTYPE html>
        <html lang="es">
        <head>
            <meta charset="UTF-8">
            <title>Parcial RRHH</title>

            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
                  rel="stylesheet">
            
        </head>
        <body>

        <div class="container mt-5">

            <div class="card shadow">

                <div class="card-header bg-dark text-white">
                    <h3>Sistema de Recursos Humanos</h3>
                </div>

                <div class="card-body">

                    <p>
                        Bienvenido al sistema de gestión de colaboradores.
                    </p>

                    <div class="d-flex gap-2">

                        <a href="index.php?action=colaboradores"
                           class="btn btn-primary">

                            Colaboradores

                        </a>

                        <a href="index.php?action=perfiles"
                           class="btn btn-secondary">

                            Perfiles Laborales

                        </a>

                        <a href="index.php?action=reportes"
                           class="btn btn-success">

                            Reportes

                        </a>

                    </div>

                </div>

            </div>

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

        <?php
    break;


    /*
    |--------------------------------------------------------------------------
    | COLABORADORES
    |--------------------------------------------------------------------------
    */

    case 'colaboradores':

        (new ColaboradorController())
            ->index();

    break;

    case 'createColaborador':

        (new ColaboradorController())
            ->create();

    break;

    case 'storeColaborador':

        (new ColaboradorController())
            ->store();

    break;

    case 'editColaborador':

        (new ColaboradorController())
            ->edit($_GET['id']);

    break;

    case 'updateColaborador':

        (new ColaboradorController())
            ->update($_GET['id']);

    break;

    case 'deleteColaborador':

        (new ColaboradorController())
            ->delete($_GET['id']);

    break;


    /*
    |--------------------------------------------------------------------------
    | PERFILES LABORALES
    |--------------------------------------------------------------------------
    */

    case 'perfiles':

        (new PerfilLaboralController())
            ->index();

    break;

    case 'createPerfil':

        (new PerfilLaboralController())
            ->create();

    break;

    case 'storePerfil':

        (new PerfilLaboralController())
            ->store();

    break;

    case 'bajaPerfil':

        (new PerfilLaboralController())
            ->baja($_GET['id']);

    break;


    /*
    |--------------------------------------------------------------------------
    | REPORTES
    |--------------------------------------------------------------------------
    */

    case 'reportes':

        (new ReporteController())
            ->index();

    break;

    case 'exportExcel':

        (new ReporteController())
            ->exportExcel();

    break;


    /*
    |--------------------------------------------------------------------------
    | ERROR
    |--------------------------------------------------------------------------
    */

    default:

        echo "<h2>404 - Acción no encontrada</h2>";

    break;
}