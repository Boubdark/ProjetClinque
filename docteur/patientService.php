<?php
// ================= SESSION =================
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require 'config/traitement.php';

// Vérifier si le médecin est connecté
if (!isset($_SESSION['infoUser']) || strtolower($_SESSION['infoUser']['role']) !== 'medecin') {
    header('Location: ../index.php');
    exit;
}

// ================= SERVICE MEDECIN =================
$id_service = $_SESSION['infoUser']['id_service'] ?? null;

if (!$id_service) {
    die("Service du médecin non défini.");
}

// ================= RECHERCHE =================
$nom = $_GET['nom'] ?? '';

// Fonction recherche par service
$patients = rechercherPatientsByService($id_service, $nom);
?>

<!DOCTYPE html>

<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Patients de mon service - Clinique</title>

```
<link rel="icon" type="image/png" sizes="16x16" href="images/favicon.png">
<link rel="stylesheet" href="vendor/bootstrap-select/dist/css/bootstrap-select.min.css">
<link rel="stylesheet" href="assets/css/style.css">
```

</head>

<body>
<div id="main-wrapper">

```
<!-- Header -->
<?php require_once 'partials/entete.php'; ?>
<?php require_once 'partials/sidebar.php'; ?>

<!-- CONTENU -->
<div class="content-body">
    <div class="container-fluid">

        <!-- TITRE -->
        <div class="row page-titles mx-0">
            <div class="col-sm-6 p-md-0">
                <div class="welcome-text">
                    <h4>Patients de mon service</h4>
                </div>
            </div>

            <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="doctorDashboard.php">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item active">
                        Patients
                    </li>
                </ol>
            </div>
        </div>

        <!-- ================= RECHERCHE ================= -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">

                        <form method="GET">
                            <div class="input-group">

                                <input type="text"
                                       name="nom"
                                       class="form-control"
                                       placeholder="Rechercher un patient par nom..."
                                       value="<?= htmlspecialchars($nom) ?>">

                                <button class="btn btn-primary">
                                    Rechercher
                                </button>

                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>

        <!-- ================= TABLEAU ================= -->
        <div class="row">
            <div class="col-12">
                <div class="card">

                    <div class="card-header">
                        <h4 class="card-title">
                            Liste des patients
                        </h4>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">

                            <table class="table table-striped table-bordered">

                                <thead>
                                    <tr>
                                        <th>Nom</th>
                                        <th>Prénom</th>
                                        <th>Date de naissance</th>
                                        <th>Téléphone</th>
                                        <th>Email</th>
                                        <th>Adresse</th>
                                        <th>Numéro carnet</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <?php if (!empty($patients)): ?>

                                        <?php foreach ($patients as $p): ?>
                                            <tr>
                                                <td><?= htmlspecialchars($p['nom']) ?></td>
                                                <td><?= htmlspecialchars($p['prenom'] ?? '') ?></td>
                                                <td><?= htmlspecialchars($p['date_naissance'] ?? '') ?></td>
                                                <td><?= htmlspecialchars($p['telephone'] ?? '') ?></td>
                                                <td><?= htmlspecialchars($p['email'] ?? '') ?></td>
                                                <td><?= htmlspecialchars($p['adresse'] ?? '') ?></td>
                                                <td><?= htmlspecialchars($p['numero_carnet'] ?? '') ?></td>
                                            </tr>
                                        <?php endforeach; ?>

                                    <?php else: ?>

                                        <tr>
                                            <td colspan="7" class="text-center">
                                                Aucun patient trouvé dans votre service
                                            </td>
                                        </tr>

                                    <?php endif; ?>
                                </tbody>

                            </table>

                        </div>
                    </div>

                </div>
            </div>
        </div>
        <!-- FIN TABLEAU -->

    </div>
</div>

<!-- FOOTER -->
<div class="footer">
    <div class="copyright">
        <p>
            Copyright © Designed & Developed by
            <a href="#" target="_blank">DexignZone</a> 2026
        </p>
    </div>
</div>
```

</div>

<!-- SCRIPTS -->

<script src="vendor/global/global.min.js"></script>

<script src="assets/js/deznav-init.js"></script>

<script src="vendor/bootstrap-select/dist/js/bootstrap-select.min.js"></script>

<script src="assets/js/custom.min.js"></script>

</body>
</html>
