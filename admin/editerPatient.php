<?php
require_once 'config/traitement.php';

// Vérifier l'id
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: patients.php');
    exit;
}

$id_patient = $_GET['id'];
$error = "";
$success = "";

// Récupérer le patient
$stmt = bdd()->prepare("SELECT * FROM patients WHERE id_patient = ?");
$stmt->execute([$id_patient]);
$patient = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$patient) {
    header('Location: patients.php');
    exit;
}

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nom = $_POST['nom'] ?? '';
    $date_naissanece = $_POST['date_naissanece'] ?? '';
    $telephone = $_POST['telephone'] ?? '';
    $email = $_POST['email'] ?? '';
    $adresse = $_POST['adresse'] ?? '';
    $num_carnet = $_POST['num_carnet'] ?? '';
    $matricule_patient = $_POST['matricule_patient'] ?? '';

    if (
        empty($nom) || empty($date_naissanece) || empty($telephone) ||
        empty($email) || empty($adresse) || empty($num_carnet) || empty($matricule_patient)
    ) {
        $error = "Tous les champs sont obligatoires";
    } else {
        updatePatient(
            $id_patient,
            $nom,
            $date_naissanece,
            $telephone,
            $email,
            $adresse,
            $num_carnet,
            $matricule_patient
        );

        $success = "Patient modifié avec succès !";

        // Recharger les données
        $stmt->execute([$id_patient]);
        $patient = $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Medico - Éditer Patient</title>

    <link rel="icon" type="image/png" sizes="16x16" href="images/favicon.png">
    <link rel="stylesheet" href="vendor/bootstrap-select/dist/css/bootstrap-select.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
<div id="main-wrapper">

    <?php require_once 'partials/entete.php'; ?>
    <?php require_once 'partials/sidebar.php'; ?>

    <div class="content-body">
        <div class="container-fluid">

            <div class="row page-titles mx-0">
                <div class="col-sm-6 p-md-0">
                    <div class="welcome-text">
                        <h4>Éditer Patient</h4>
                    </div>
                </div>
                <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="#">Patient</a></li>
                        <li class="breadcrumb-item active">Éditer</li>
                    </ol>
                </div>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-danger"><?= $error ?></div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success"><?= $success ?></div>
            <?php endif; ?>

            <div class="row">
                <div class="col-xl-12 col-xxl-12 col-sm-12">
                    <div class="card">
                        <div class="card-body">
                            <form method="post">

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Nom</label>
                                        <input type="text" class="form-control" name="nom"
                                               value="<?= htmlspecialchars($patient['nom']) ?>">
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Date de naissance</label>
                                        <input type="date" class="form-control" name="date_naissanece"
                                               value="<?= $patient['date_naissanece'] ?>">
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Téléphone</label>
                                        <input type="text" class="form-control" name="telephone"
                                               value="<?= htmlspecialchars($patient['telephone']) ?>">
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Email</label>
                                        <input type="email" class="form-control" name="email"
                                               value="<?= htmlspecialchars($patient['email']) ?>">
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Adresse</label>
                                        <input type="text" class="form-control" name="adresse"
                                               value="<?= htmlspecialchars($patient['adresse']) ?>">
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Numéro de carnet</label>
                                        <input type="text" class="form-control" name="num_carnet"
                                               value="<?= htmlspecialchars($patient['num_carnet']) ?>">
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Matricule patient</label>
                                        <input type="text" class="form-control" name="matricule_patient"
                                               value="<?= htmlspecialchars($patient['matircule_patient']) ?>">
                                    </div>
                                </div>

                                <div class="mt-3">
                                    <button type="submit" class="btn btn-primary">Mettre à jour</button>
                                    <a href="listePatient.php" class="btn btn-secondary">Retour</a>
                                </div>

                            </form>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <div class="footer">
        <div class="copyright">
            <p>Copyright © DexignZone 2020</p>
        </div>
    </div>

</div>

<script src="vendor/global/global.min.js"></script>
<script src="assets/js/deznav-init.js"></script>
<script src="vendor/bootstrap-select/dist/js/bootstrap-select.min.js"></script>
<script src="assets/js/custom.min.js"></script>

</body>
</html>
