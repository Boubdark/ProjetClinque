<?php
session_start();
require 'config/traitement.php';

// Vérifier connexion
if (!isset($_SESSION['infoUser'])) {
    header('Location: ../login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1">

    <title>Dashboard Caissier - Clinique</title>

    <!-- CSS DU THÈME (inchangé) -->
    <link rel="stylesheet" href="vendor/bootstrap-select/dist/css/bootstrap-select.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
<div id="main-wrapper">

    <!-- TOPBAR BLEU -->
    <?php require_once 'partials/entete.php'; ?>

    <!-- SIDEBAR BLEU -->
    <?php require_once 'partials/sidebar.php'; ?>

    <!-- CONTENU -->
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
                        <li class="breadcrumb-item">
                            <a href="dashboard_caissier.php">Dashboard</a>
                        </li>
                        <li class="breadcrumb-item active">
                            Caisse
                        </li>
                    </ol>
                </div>
            </div>

            <!-- CARTES -->
            <div class="row">

                <div class="col-xl-3 col-lg-6 col-sm-6">
                    <div class="card">
                        <div class="card-body">
                            <h5>Patients en attente</h5>
                            <h2>0</h2>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-lg-6 col-sm-6">
                    <div class="card">
                        <div class="card-body">
                            <h5>Montant du jour</h5>
                            <h2>0 GNF</h2>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-lg-6 col-sm-6">
                    <div class="card">
                        <div class="card-body">
                            <h5>Factures payées</h5>
                            <h2>0</h2>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-lg-6 col-sm-6">
                    <div class="card">
                        <div class="card-body">
                            <h5>Factures impayées</h5>
                            <h2>0</h2>
                        </div>
                    </div>
                </div>

            </div>

            <!-- TABLE PATIENTS À ENCAISSER -->
            <div class="row mt-4">
                <div class="col-xl-12 col-lg-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Patients à encaisser</h4>
                        </div>
                        <div class="card-body">

                            <p class="text-muted">
                                Les patients validés par le médecin apparaissent ici.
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
                                            <td colspan="5" class="text-center text-muted">
                                                Aucun patient à encaisser
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- FOOTER -->
    <div class="footer">
        <p class="text-center">© 2026 Clinique</p>
    </div>

</div>

<!-- JS DU THÈME -->
<script src="vendor/global/global.min.js"></script>
<script src="vendor/bootstrap-select/dist/js/bootstrap-select.min.js"></script>
<script src="assets/js/deznav-init.js"></script>
<script src="assets/js/custom.min.js"></script>

</body>
</html>
