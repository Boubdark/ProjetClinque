<?php
session_start();
require_once 'config/traitement.php';

// Vérification admin
if (!isset($_SESSION['infoUser']) || $_SESSION['infoUser']['role'] !== 'admin') {
    header('Location: ../index.php');
    exit;
}

// Récupération services
$services = bdd()->query("SELECT id_service, nom_service FROM services");

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nom = trim($_POST['nom'] ?? '');
    $telephone = trim($_POST['telephone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $service_id = $_POST['service_id'] ?? '';
    $date_naissance = $_POST['date_naissance'] ?? '';
    $genre = $_POST['genre'] ?? ''; 
    $mot_de_passe = trim($_POST['mot_de_passe'] ?? '');

    if (
        empty($nom) ||
        empty($telephone) ||
        empty($email) ||
        empty($service_id) ||
        empty($date_naissance) ||
        empty($genre) || 
        empty($mot_de_passe)
    ) {
        $error = "Tous les champs sont obligatoires";
    }
    elseif (EmailExistMedecin($email)) {
        $error = "Cet email existe déjà";
    }
    else {

        //  Upload image
        $img = null;
        if (isset($_FILES['profile']) && $_FILES['profile']['error'] === 0) {

            $extension = pathinfo($_FILES['profile']['name'], PATHINFO_EXTENSION);
            $img = time() . '_' . uniqid() . '.' . $extension;

            $upload_dir = 'uploads/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }

            move_uploaded_file($_FILES['profile']['tmp_name'], $upload_dir . $img);
        }

        // ✅ Insertion
        ajouterMedecin(
            $nom,
            $telephone,
            $email,
            $service_id,
            $img,
            $date_naissance,
            $genre,
            $mot_de_passe
        );

        $success = "Docteur ajouté avec succès !";
    }
}
?>



<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter Docteur</title>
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

            <div class="row page-titles mx-0">
                <div class="col-sm-6 p-md-0">
                    <div class="welcome-text">
                        <h4>Ajouter Docteur</h4>
                    </div>
                </div>
                <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="javascript:void(0)">Docteur</a></li>
                        <li class="breadcrumb-item active"><a href="javascript:void(0)">Ajouter</a></li>
                    </ol>
                </div>
            </div>

            <!-- Messages -->
            <?php if ($error): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <?php if ($success): ?>
                <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
            <?php endif; ?>

            <div class="row">
                <div class="col-xl-12 col-xxl-12 col-sm-12">
                    <div class="card">
                        <div class="card-body">
                            <form action="" method="post" enctype="multipart/form-data">

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Nom</label>
                                        <input type="text" class="form-control" name="nom" required>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Date de naissance</label>
                                        <input type="date" class="form-control" name="date_naissance" required>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Genre</label>
                                        <select class="form-control" name="genre" required>
                                            <option value="">-- Sélectionnez --</option>
                                            <option value="Masculin">Masculin</option>
                                            <option value="Feminin">Feminin</option>
                                        </select>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Service</label>
                                        <select class="form-control" name="service_id" required>
                                            <option value="">-- Sélectionnez un service --</option>
                                            <?php while ($service = $services->fetch(PDO::FETCH_ASSOC)): ?>
                                                <option value="<?= $service['id_service'] ?>"><?= htmlspecialchars($service['nom_service']) ?></option>
                                            <?php endwhile; ?>
                                        </select>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Image</label>
                                        <input type="file" class="form-control" name="profile">
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Email</label>
                                        <input type="email" class="form-control" name="email" required>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Téléphone</label>
                                        <input type="text" class="form-control" name="telephone" required>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Mot de passe</label>
                                        <input type="password" class="form-control" name="mot_de_passe" required>
                                    </div>
                                </div>

                                <div class="mt-3">
                                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                                    <a href="AllDoctor.php" class="btn btn-secondary">Retour</a>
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
