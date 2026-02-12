<?php
require_once 'config/traitement.php';

// Récupérer tous les patients
$patients = bdd()->query("SELECT * FROM patients ORDER BY id_patient DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>BM_CONNECT- Liste des Patients</title>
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

    <div class="content-body">
        <div class="container-fluid">

            <!-- Titre & Breadcrumb -->
            <div class="row page-titles mx-0">
                <div class="col-sm-6 p-md-0">
                    <div class="welcome-text">
                        <h4>Liste des Patients</h4>
                    </div>
                </div>
                <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="javascript:void(0)">Patient</a></li>
                        <li class="breadcrumb-item active"><a href="javascript:void(0)">Liste</a></li>
                    </ol>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                           

                            <div class="table-responsive">
                                <table class="table table-bordered table-striped">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>Nom et Prénom</th>
                                            <th>Date de naissance</th>
                                            <th>Téléphone</th>
                                            <th>Email</th>
                                            <th>Adresse</th>
                                            <th>Numéro de carnet</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if(count($patients) > 0): ?>
                                            <?php foreach($patients as $patient): ?>
                                                <tr>
                                                    <td><?= htmlspecialchars($patient['nom']) ?></td>
                                                    <td><?= htmlspecialchars($patient['date_naissance']) ?></td>
                                                    <td><?= htmlspecialchars($patient['telephone']) ?></td>
                                                    <td><?= htmlspecialchars($patient['email']) ?></td>
                                                    <td><?= htmlspecialchars($patient['adresse']) ?></td>
                                                    <td><?= htmlspecialchars($patient['numero_carnet']) ?></td>
                                                    <td>
                                                        <a href="editerPatient.php?id=<?= $patient['id_patient'] ?>" class="btn btn-warning btn-sm">Éditer</a>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <tr>
                                                <td colspan="8" class="text-center">Aucun patient trouvé</td>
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
