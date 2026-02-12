<?php
require_once 'config/traitement.php';

$error = "";
$success = "";

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nom = $_POST['nom'] ?? '';
    $date_naissanece = $_POST['date_naissanece'] ?? ''; // colonne telle que dans la BDD
    $telephone = $_POST['telephone'] ?? '';
    $email = $_POST['email'] ?? '';
    $adresse = $_POST['adresse'] ?? '';
    $num_carnet = $_POST['num_carnet'] ?? '';
    $matricule_patient = $_POST['matricule_patient'] ?? '';

    if (empty($nom) || empty($date_naissanece) || empty($telephone) || empty($email) || empty($adresse) || empty($num_carnet) || empty($matricule_patient)) {
        $error = "Tous les champs sont obligatoires";
    } else {
        // Appel à la fonction ajouterPatient (à créer dans traitement.php)
        ajouterPatient($nom, $date_naissanece, $telephone, $email, $adresse, $num_carnet, $matricule_patient);
        $success = "Patient ajouté avec succès !";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>BM-CONNECT - Ajouter Patient</title>
    <link rel="icon" type="image/png" sizes="16x16" href="images/logo.png">

    <!-- Bootstrap CSS -->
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
                        <h4>Ajouter Patient</h4>
                    </div>
                </div>
                <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="javascript:void(0)">Patient</a></li>
                        <li class="breadcrumb-item active"><a href="javascript:void(0)">Ajouter</a></li>
                    </ol>
                </div>
            </div>

            <!-- Messages -->
            <?php if($error): ?>
                <div class="alert alert-danger"><?= $error ?></div>
            <?php endif; ?>
            <?php if($success): ?>
                <div class="alert alert-success"><?= $success ?></div>
            <?php endif; ?>

            <div class="row">
                <div class="col-xl-12 col-xxl-12 col-sm-12">
                    <div class="card">
                        <div class="card-body">
                            <form action="" method="post">

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Nom</label>
                                        <input type="text" class="form-control" name="nom">
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Date de naissance</label>
                                        <input type="date" class="form-control" name="date_naissanece">
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Téléphone</label>
                                        <input type="text" class="form-control" name="telephone">
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Email</label>
                                        <input type="email" class="form-control" name="email">
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Adresse</label>
                                        <input type="text" class="form-control" name="adresse">
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Numéro de carnet</label>
                                        <input type="text" class="form-control" name="num_carnet">
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Matricule patient</label>
                                        <input type="text" class="form-control" name="matricule_patient">
                                    </div>
                                </div>

                                <div class="mt-3">
                                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                                    <a href="patients.php" class="btn btn-secondary">Retour</a>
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
            <p>Copyright © Designed & Developed by <a href="#" target="_blank">DexignZone</a> 2020</p>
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
