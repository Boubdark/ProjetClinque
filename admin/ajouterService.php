<?php

session_start();
require_once 'config/traitement.php';

// Vérifier si l'utilisateur est connecté et admin
if (!isset($_SESSION['infoUser']) || $_SESSION['infoUser']['role'] !== 'admin') {
    header('Location: ../index.php');
    exit;
}

$error = "";
$success = "";

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nom_service = trim($_POST['nom_service'] ?? '');
  $montant = trim($_POST['montant'] ?? '');



    if (empty($nom_service) || empty($montant)) {
        $error = "tous les champs sont obligatoire.";
    } elseif (ServiceExist($nom_service)) {
        $error = "Ce service existe déjà.";
    } else {
        if (ajouterService($nom_service,$montant)) {
            $success = "Service ajouté avec succès !";
        } else {
            $error = "Erreur lors de l'ajout du service. Veuillez réessayer.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter Service</title>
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
                        <h4>Ajouter un Service</h4>
                    </div>
                </div>
                <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="AdminDashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item active"><a href="ajouterService.php">Ajouter Service</a></li>
                    </ol>
                </div>
            </div>

            <!-- Messages -->
            <?php if($error): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <?php if($success): ?>
                <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
            <?php endif; ?>

            <!-- Formulaire -->
            <div class="row">
                <div class="col-xl-6 col-xxl-6 col-sm-12">
                    <div class="card">
                        <div class="card-body">
                            <form method="post">
                                <div class="form-group">
                                    <label>Nom du service</label>
                                    <input type="text" name="nom_service" class="form-control" >
                                </div>
                                <div class="form-group">
                                    <label>Montant du service</label>
                                    <input type="text" name="montant" class="form-control" >
                                </div>
                                <div class="mt-3">
                                    <button type="submit" class="btn btn-primary">Ajouter</button>
                                    <a href="AdminDashboard.php" class="btn btn-secondary">Retour</a>
                                </div>
                            </form>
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
