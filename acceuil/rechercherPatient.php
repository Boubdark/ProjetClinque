<?php
session_start();
require 'config/traitement.php';

// Vérifier si l'utilisateur est connecté (accueil ou autre)
if (!isset($_SESSION['infoUser'])) {
    header('Location: ../login.php');
    exit;
}

// Récupérer les critères de recherche
$nom = $_GET['nom'] ?? '';
$service = $_GET['service'] ?? '';

// Récupérer la liste des services
$services = getServices();

// Rechercher les patients
$patients = rechercherPatients($nom, $service);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Rechercher un patient - Clinique</title>

    <link rel="stylesheet" href="vendor/bootstrap-select/dist/css/bootstrap-select.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
<div id="main-wrapper">

    <?php require_once 'partials/entete.php'; ?>
    <?php require_once 'partials/sidebar.php'; ?>

    <div class="content-body">
        <div class="container-fluid">

            <!-- Titre -->
            <div class="row page-titles mx-0">
                <div class="col-sm-6 p-md-0">
                    <div class="welcome-text">
                        <h4>Rechercher un patient</h4>
                        <p class="mb-0">Recherche par nom et service</p>
                    </div>
                </div>
                <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item active">Recherche patient</li>
                    </ol>
                </div>
            </div>

            <!-- Formulaire de recherche -->
            <div class="row mb-4">
                <div class="col-xl-12 col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <form method="GET" action="">
                                <div class="form-row align-items-center">
                                    <div class="col-sm-5 my-1">
                                        <input type="text"
                                               name="nom"
                                               class="form-control"
                                               placeholder="Nom du patient"
                                               value="<?= htmlspecialchars($nom) ?>">
                                    </div>

                                    <div class="col-sm-5 my-1">
                                        <select name="service" class="form-control">
                                            <option value="">Tous les services</option>
                                            <?php foreach ($services as $s): ?>
                                                <option value="<?= $s['id_service']; ?>"
                                                    <?= ($service == $s['id_service']) ? 'selected' : ''; ?>>
                                                    <?= htmlspecialchars($s['nom_service']); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>

                                    <div class="col-sm-2 my-1">
                                        <button type="submit" class="btn btn-primary btn-block">
                                            Rechercher
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Résultats -->
            <div class="row">
                <?php if (!empty($patients)): ?>
                    <?php foreach ($patients as $p): ?>
                        <div class="col-xl-4 col-lg-4 col-md-6 mb-3">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title">
                                        <?= htmlspecialchars($p['nom']); ?>
                                    </h5>

                                    <p class="card-text">
                                        <strong>Date de naissance :</strong>
                                        <?= htmlspecialchars($p['date_naissance']); ?><br>

                                        <strong>Téléphone :</strong>
                                        <?= htmlspecialchars($p['telephone']); ?><br>

                                        <strong>Email :</strong>
                                        <?= htmlspecialchars($p['email']); ?><br>

                                        <strong>Adresse :</strong>
                                        <?= htmlspecialchars($p['adresse']); ?><br>

                                        <strong>Numéro carnet :</strong>
                                        <?= htmlspecialchars($p['numero_carnet']); ?><br>

                                        <strong>Service :</strong>
                                        <?= htmlspecialchars($p['nom_service'] ?? 'Non défini'); ?>
                                    </p>

                                    <a href="fiche_patient.php?id=<?= $p['id_patient']; ?>"
                                       class="btn btn-primary btn-block">
                                        Voir la fiche patient
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12">
                        <p class="text-center text-muted">
                            Aucun patient trouvé pour ces critères.
                        </p>
                    </div>
                <?php endif; ?>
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
