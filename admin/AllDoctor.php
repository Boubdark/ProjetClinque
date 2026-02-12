<?php
session_start();
require_once 'config/traitement.php';



// Récupération des médecins avec leur service
$medecins = bdd()->query("
    SELECT 
        m.id_medecin,
        m.nom,
        m.telephone,
        m.email,
        m.date_naissance,
        m.genre,
        m.profile,
        s.nom_service
    FROM medecins m
    LEFT JOIN services s ON m.id_service = s.id_service
")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>BM_CONNECT - Liste des Docteurs</title>
    <link rel="icon" type="image/png" sizes="16x16" href="images/logo.png">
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
                <div class="col-sm-6">
                    <h4>Liste des Docteurs</h4>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <a href="ajouterDocteur.php" class="btn btn-primary mb-3">
                        Ajouter un Docteur
                    </a>

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Photo</th>
                                    <th>Nom</th>
                                    <th>Service</th>
                                    <th>Email</th>
                                    <th>Téléphone</th>
                                    <th>Date naissance</th>
                                    <th>Genre</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>

                                <?php if (count($medecins) > 0): ?>
                                    <?php foreach ($medecins as $medecin): ?>
                                        <tr>
                                            <td>
                                                <?php if (!empty($medecin['profile']) && file_exists('uploads/'.$medecin['profile'])): ?>
                                                    <img src="uploads/<?= htmlspecialchars($medecin['profile']) ?>" width="50">
                                                <?php else: ?>
                                                    <img src="assets/images/default-avatar.png" width="50">
                                                <?php endif; ?>
                                            </td>

                                            <td><?= htmlspecialchars($medecin['nom']) ?></td>
                                            <td><?= htmlspecialchars($medecin['nom_service'] ?? '—') ?></td>
                                            <td><?= htmlspecialchars($medecin['email']) ?></td>
                                            <td><?= htmlspecialchars($medecin['telephone']) ?></td>
                                            <td><?= htmlspecialchars($medecin['date_naissance']) ?></td>
                                            <td><?= htmlspecialchars($medecin['genre']) ?></td>

                                            <td>
                                                <a href="editerDocteur.php?id=<?= $medecin['id_medecin'] ?>"
                                                   class="btn btn-sm btn-warning">
                                                   Éditer
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="8" class="text-center">
                                            Aucun médecin trouvé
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

</div>

<script src="vendor/global/global.min.js"></script>
<script src="assets/js/deznav-init.js"></script>
<script src="vendor/bootstrap-select/dist/js/bootstrap-select.min.js"></script>
<script src="assets/js/custom.min.js"></script>
</body>
</html>
