<?php
session_start();
require 'config/traitement.php';

// Vérifier connexion
if (!isset($_SESSION['infoUser'])) {
    header('Location: ../login.php');
    exit;
}

// (plus tard ces valeurs viendront de la BDD)
$patients_attente = 8;
$montant_jour = 250000;
$factures_payees = 15;
$factures_impayees = 4;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Dashboard Caissier - Clinique</title>

    <link rel="stylesheet" href="vendor/bootstrap-select/dist/css/bootstrap-select.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
<div id="main-wrapper">

    <?php require_once 'partials/entete.php'; ?>
    <?php require_once 'partials/sidebar.php'; ?>

    <div class="content-body">
        <div class="container-fluid">

            <!-- TITRE -->
            <div class="row page-titles mx-0">
                <div class="col-sm-6 p-md-0">
                    <div class="welcome-text">
                        <h4>Dashboard Caissier</h4>
                        <p class="mb-0">Gestion des paiements</p>
                    </div>
                </div>
                <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="dashboard_caissier.php">Dashboard</a></li>
                        <li class="breadcrumb-item active">Caisse</li>
                    </ol>
                </div>
            </div>

            <!-- CARTES STATISTIQUES -->
            <div class="row">
                <div class="col-xl-3 col-lg-6 col-sm-6">
                    <div class="card">
                        <div class="card-body">
                            <h5>Patients en attente</h5>
                            <h2><?= $patients_attente ?></h2>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-lg-6 col-sm-6">
                    <div class="card">
                        <div class="card-body">
                            <h5>Montant du jour</h5>
                            <h2><?= number_format($montant_jour,0,' ',' ') ?> GNF</h2>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-lg-6 col-sm-6">
                    <div class="card">
                        <div class="card-body">
                            <h5>Factures payées</h5>
                            <h2><?= $factures_payees ?></h2>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-lg-6 col-sm-6">
                    <div class="card">
                        <div class="card-body">
                            <h5>Factures impayées</h5>
                            <h2><?= $factures_impayees ?></h2>
                        </div>
                    </div>
                </div>
            </div>

            <!-- LISTE DES PATIENTS À ENCAISSER -->
            <div class="row mt-4">
                <div class="col-xl-12 col-lg-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Patients à encaisser</h4>
                        </div>
                        <div class="card-body">
                            <p class="text-muted">
                                Les patients dont la consultation est validée apparaissent ici.
                            </p>

                            <div class="table-responsive">
                                <table class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>Patient</th>
                                            <th>Service</th>
                                            <th>Montant</th>
                                            <th>Statut</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>Mamadou Diallo</td>
                                            <td>Cardiologie</td>
                                            <td>50 000 GNF</td>
                                            <td>
                                                <span class="badge badge-warning">
                                                    Non payé
                                                </span>
                                            </td>
                                            <td>
                                                <a href="encaisser.php?id=1"
                                                   class="btn btn-primary btn-sm">
                                                    Encaisser
                                                </a>
                                            </td>
                                        </tr>
                                        <!-- Données dynamiques plus tard -->
                                    </tbody>
                                </table>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <div class="footer">
        <p class="text-center">Copyright © 2026 Clinique</p>
    </div>

</div>

<script src="vendor/global/global.min.js"></script>
<script src="vendor/bootstrap-select/dist/js/bootstrap-select.min.js"></script>
<script src="assets/js/deznav-init.js"></script>
<script src="assets/js/custom.min.js"></script>
</body>
</html>
    