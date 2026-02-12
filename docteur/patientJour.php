<?php
session_start();
require 'config/traitement.php'; // Inclure les fonctions

// Vérifier si le docteur est connecté
if (!isset($_SESSION['infoUser'])) {
    header('Location: ../index.php');
    exit;
}

$id_medecin = $_SESSION['infoUser']['id'] ?? null;

// Récupérer tous les patients liés au docteur
$patients = getPatientsByMedecin($id_medecin);

// Récupérer les patients ayant une consultation aujourd'hui
$patients_du_jour = getPatientsDuJour($id_medecin);
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Dashboard Médecin - Clinique</title>
    <link rel="icon" type="image/png" sizes="16x16" href="images/favicon.png">
    <link rel="stylesheet" href="vendor/bootstrap-select/dist/css/bootstrap-select.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<div id="main-wrapper">
    <!-- Header -->
    <div class="header">
        <div class="header-content">
            <nav class="navbar navbar-expand">
                <div class="collapse navbar-collapse justify-content-between">
                    <div class="header-left">
                        <div class="search_bar dropdown">
                            <span class="search_icon p-3 c-pointer" data-toggle="dropdown">
                                <i class="mdi mdi-magnify"></i>
                            </span>
                            <div class="dropdown-menu p-0 m-0">
                                <form>
                                    <input class="form-control" type="search" placeholder="Rechercher" aria-label="Search">
                                </form>
                            </div>
                        </div>
                    </div>
                    <ul class="navbar-nav header-right">
                        <li class="nav-item dropdown header-profile">
                            <a class="nav-link" href="#" role="button" data-toggle="dropdown">
                                <img src="images/profile/pic1.jpg" width="20" alt=""/>
                            </a>
                            <div class="dropdown-menu dropdown-menu-right">
                                <a href="app-profile.html" class="dropdown-item ai-icon">Profile</a>
                                <a href="page-login.html" class="dropdown-item ai-icon">Se deconnecter</a>
                            </div>
                        </li>
                    </ul>
                </div>
            </nav>
        </div>
    </div>

    <?php require_once 'partials/entete.php'; ?>
    <?php require_once 'partials/sidebar.php'; ?>

    <!-- Content body start -->
    <div class="content-body">
        <div class="container-fluid">
            <div class="row page-titles mx-0">
                <div class="col-sm-6 p-md-0">
                    <div class="welcome-text">
                        <h4>Bienvenue, <?= htmlspecialchars($_SESSION['infoUser']['nom']) ?></h4>
                    </div>
                </div>
                <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="javascript:void(0)">Dashboard</a></li>
                        <li class="breadcrumb-item active"><a href="javascript:void(0)">Patients</a></li>
                    </ol>
                </div>
            </div>

            <!-- Patients du jour -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Patients du jour</h4>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Nom</th>
                                            <th>Prénom</th>
                                            <th>Date de naissance</th>
                                            <th>Heure consultation</th>
                                            <th>Téléphone</th>
                                            <th>Email</th>
                                            <th>Adresse</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if(!empty($patients_du_jour)): ?>
                                            <?php foreach($patients_du_jour as $p): ?>
                                                <tr>
                                                    <td><?= htmlspecialchars($p['nom']) ?></td>
                                                    <td><?= htmlspecialchars($p['prenom']) ?></td>
                                                    <td><?= htmlspecialchars($p['date_naissance']) ?></td>
                                                    <td><?= date('H:i', strtotime($p['date_consultation'])) ?></td>
                                                    <td><?= htmlspecialchars($p['telephone']) ?></td>
                                                    <td><?= htmlspecialchars($p['email']) ?></td>
                                                    <td><?= htmlspecialchars($p['adresse']) ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <tr>
                                                <td colspan="7" class="text-center">Aucun patient prévu aujourd'hui</td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tous les patients -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Liste complète des patients</h4>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Nom</th>
                                            <th>Date de naissance</th>
                                            <th>Téléphone</th>
                                            <th>Email</th>
                                            <th>Adresse</th>
                                            <th>Numéro carnet</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if(!empty($patients)): ?>
                                            <?php foreach($patients as $p): ?>
                                                <tr>
                                                    <td><?= htmlspecialchars($p['nom']) ?></td>
                                                    <td><?= htmlspecialchars($p['date_naissance']) ?></td>
                                                    <td><?= htmlspecialchars($p['telephone']) ?></td>
                                                    <td><?= htmlspecialchars($p['email']) ?></td>
                                                    <td><?= htmlspecialchars($p['adresse']) ?></td>
                                                    <td><?= htmlspecialchars($p['numero_carnet']) ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <tr>
                                                <td colspan="7" class="text-center">Aucun patient trouvé</td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Fin tableaux -->
        </div>
    </div>
    <!-- Content body end -->

    <!-- Footer -->
    <div class="footer">
        <div class="copyright">
            <p>Copyright © Designed & Developed by <a href="#" target="_blank">DexignZone</a> 2026</p>
        </div>
    </div>

</div>
<!-- Main wrapper end -->

<!-- Scripts -->
<script src="vendor/global/global.min.js"></script>
<script src="assets/js/deznav-init.js"></script>
<script src="vendor/bootstrap-select/dist/js/bootstrap-select.min.js"></script>
<script src="assets/js/custom.min.js"></script>
</body>
</html>
