<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require_once 'config/traitement.php';

// Vérifier si l'utilisateur est connecté et admin
if (!isset($_SESSION['infoUser']) || $_SESSION['infoUser']['role'] !== 'acceuil') {
    header('Location: ../index.php');
    exit;
}

// Récupérer tous les services
$services = bdd()->query("SELECT id_service, nom_service, montant FROM services")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des Services</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="vendor/bootstrap-select/dist/css/bootstrap-select.min.css">
</head>
<body>
<div id="main-wrapper">

    <!-- Topbar -->
    <?php require_once 'partials/entete.php'; ?>

    <!-- Sidebar -->
    <?php require_once 'partials/sidebar.php'; ?>

    <!-- Contenu principal -->
    <div class="content-body">
        <div class="container-fluid">

            <div class="row page-titles mx-0">
                <div class="col-sm-6 p-md-0">
                    <div class="welcome-text">
                        <h4>Liste des Services</h4>
                    </div>
                </div>
                <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="AdminDashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item active"><a href="listeService.php">Services</a></li>
                    </ol>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <a href="ajouterService.php" class="btn btn-primary mb-3">Ajouter un Service</a>

                            <div class="table-responsive">
                                <table class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Nom du Service</th>
                                            <th>Montant du Service</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if(count($services) > 0): ?>
                                            <?php foreach($services as $service): ?>
                                                <tr>
                                                    <td><?= $service['id_service'] ?></td>
                                                    <td><?= htmlspecialchars($service['nom_service']) ?></td>
                                                    <td><?= htmlspecialchars($service['montant']) ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <tr>
                                                <td colspan="2" class="text-center">Aucun service trouvé</td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>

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
