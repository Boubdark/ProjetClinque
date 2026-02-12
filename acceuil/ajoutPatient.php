<?php
session_start();
require_once 'config/traitement.php';

// Limiter l'accès aux utilisateurs "acceuil"
if (!isset($_SESSION['infoUser']) || $_SESSION['infoUser']['role'] !== 'acceuil') {
    header('Location: ../index.php');
    exit;
}

$error = "";
$success = "";

// Fonction pour générer un numéro de carnet unique séquentiel
function genererNumeroCarnet() {
    $pdo = bdd();
    $prefix = "C-";

    // Récupérer le dernier numéro de carnet ajouté
    $stmt = $pdo->query("SELECT numero_carnet FROM patients ORDER BY id_patient DESC LIMIT 1");
    $dernier = $stmt->fetchColumn();

    if ($dernier) {
        $num = intval(substr($dernier, 2)) + 1; // extraire le nombre et incrémenter
    } else {
        $num = 1; // Premier patient
    }

    // Toujours 5 chiffres
    $numero = $prefix . str_pad($num, 5, '0', STR_PAD_LEFT);
    return $numero;
}

// Récupérer les services pour le select
$services = getServices();

// Filtrer les services valides (éviter le service "non défini")
$services = array_filter($services, function($service) {
    return !empty($service['id_service']) && !empty($service['nom_service']);
});

// Traitement du formulaire
if (isset($_POST['submit'])) {
    $nom = trim($_POST['nom'] ?? '');
    $telephone = trim($_POST['telephone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $date_naissance = $_POST['date_naissance'] ?? '';
    $genre = $_POST['genre'] ?? '';
    $adresse = $_POST['adresse'] ?? '';
    $id_service = $_POST['id_service'] ?? '';

    if (empty($nom) || empty($telephone) || empty($email) || empty($date_naissance) || empty($genre) || empty($adresse) || empty($id_service)) {
        $error = "Tous les champs sont obligatoires";
    } else {
        $numero_carnet = genererNumeroCarnet();
        ajoutPatient($nom, $email, $telephone, $genre, $date_naissance, $adresse, $id_service, $numero_carnet);
        $success = "Patient ajouté avec succès ! Numéro de carnet : $numero_carnet";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter Patient</title>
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
                        <h4>Ajouter Patient</h4>
                    </div>
                </div>
                <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.php">Accueil</a></li>
                        <li class="breadcrumb-item active"><a href="javascript:void(0)">Ajouter Patient</a></li>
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
                            <form action="" method="post">

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Nom et Prénom</label>
                                        <input type="text" class="form-control" name="nom">
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Date de naissance</label>
                                        <input type="date" class="form-control" name="date_naissance">
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Genre</label>
                                        <select class="form-control" name="genre">
                                            <option value="">-- Sélectionnez --</option>
                                            <option value="Masculin">Masculin</option>
                                            <option value="Feminin">Feminin</option>
                                        </select>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Email</label>
                                        <input type="email" class="form-control" name="email">
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Téléphone</label>
                                        <input type="text" class="form-control" name="telephone">
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Adresse</label>
                                        <input type="text" class="form-control" name="adresse">
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Service</label>
                                        <select class="form-control" name="id_service">
                                            <option value="">-- Sélectionnez --</option>
                                            <?php foreach($services as $service): ?>
                                                <option value="<?= $service['id_service'] ?>">
                                                    <?= htmlspecialchars($service['nom_service']) ?> 
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="mt-3">
                                    <button type="submit" class="btn btn-primary" name="submit">Enregistrer</button>
                                    <a href="index.php" class="btn btn-secondary">Retour</a>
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

<script src="vendor/global/global.min.js"></script>
<script src="assets/js/deznav-init.js"></script>
<script src="vendor/bootstrap-select/dist/js/bootstrap-select.min.js"></script>
<script src="assets/js/custom.min.js"></script>

</body>
</html>
