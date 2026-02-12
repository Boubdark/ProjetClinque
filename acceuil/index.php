<?php
session_start();
require_once 'config/traitement.php';



// Récupérer les données dynamiquement (exemples avec fonctions fictives)
// Tu peux créer des fonctions comme getPatientsDuJour(), getRdvDuJour()
$patientsDuJour = 12;
$rdvDuJour = 8;
$nouveauxPatients = 5;
$patientsEnAttente = 3;

$listePatientsDuJour = [
    ['id'=>1, 'nom'=>'Boubacar Condé', 'heure'=>'09:30', 'service'=>'Cardiologie', 'statut'=>'En attente'],
    ['id'=>2, 'nom'=>'Awa Diallo', 'heure'=>'10:00', 'service'=>'Pédiatrie', 'statut'=>'Arrivé'],
];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Accueil</title>
    <link rel="icon" type="image/png" sizes="16x16" href="images/logo.png">
    <link rel="stylesheet" href="vendor/bootstrap-select/dist/css/bootstrap-select.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div id="main-wrapper">

    <!-- Entête -->
    <?php require_once 'partials/entete.php'; ?>

    <!-- Sidebar -->
    <?php require_once 'partials/sidebar.php'; ?>

    <!-- Contenu principal -->
    <div class="content-body">
        <div class="container-fluid">

            <!-- Statistiques rapides -->
            <div class="row">
                <div class="col-xl-3 col-sm-6 mb-3">
                    <div class="card bg-primary text-white">
                        <div class="card-body">
                            <h5>Patients du jour</h5>
                            <h2><?= $patientsDuJour ?></h2>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-sm-6 mb-3">
                    <div class="card bg-success text-white">
                        <div class="card-body">
                            <h5>Rendez-vous du jour</h5>
                            <h2><?= $rdvDuJour ?></h2>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-sm-6 mb-3">
                    <div class="card bg-warning text-dark">
                        <div class="card-body">
                            <h5>Nouveaux patients</h5>
                            <h2><?= $nouveauxPatients ?></h2>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-sm-6 mb-3">
                    <div class="card bg-danger text-white">
                        <div class="card-body">
                            <h5>En attente</h5>
                            <h2><?= $patientsEnAttente ?></h2>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Actions rapides -->
            <div class="row mt-4">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h5>Actions rapides</h5>
                        </div>
                        <div class="card-body d-flex gap-3 flex-wrap">
                            <a href="ajoutPatient.php" class="btn btn-primary">Ajouter un patient</a>
                            <a href="planifierRdv.php" class="btn btn-success">Planifier un rendez-vous</a>
                            <a href="rechercherPatient.php" class="btn btn-warning text-dark">Rechercher un patient</a>
                            <a href="listePatient.php" class="btn btn-info text-white">Liste des patients</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tableau Patients du jour -->
            <div class="row mt-4">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h5>Patients du jour</h5>
                        </div>
                        <div class="card-body table-responsive">
                            <table class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Nom</th>
                                        <th>Heure RDV</th>
                                        <th>Service</th>
                                        <th>Statut</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($listePatientsDuJour as $p): ?>
                                        <tr>
                                            <td><?= $p['id'] ?></td>
                                            <td><?= htmlspecialchars($p['nom']) ?></td>
                                            <td><?= $p['heure'] ?></td>
                                            <td><?= $p['service'] ?></td>
                                            <td><?= $p['statut'] ?></td>
                                            <td>
                                                <a href="#" class="btn btn-sm btn-success">Voir</a>
                                                <a href="#" class="btn btn-sm btn-danger">Annuler</a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Footer -->
    <div class="footer">
        <div class="copyright">
            <p>Copyright © Produit & Développé par <a href="#" target="_blank">GroupDev</a> 2026</p>
        </div>
    </div>

</div>

<!-- Scripts -->
<script src="vendor/global/global.min.js"></script>
<script src="assets/js/deznav-init.js"></script>
<script src="vendor/bootstrap-select/dist/js/bootstrap-select.min.js"></script>
<script src="assets/js/custom.min.js"></script>

</body>
</html>
