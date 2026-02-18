<?php
session_start();
require_once 'config/traitement.php';

// Limiter l'accès aux caissiers
if (!isset($_SESSION['infoUser']) || $_SESSION['infoUser']['role'] !== 'caissier') {
    header('Location: ../index.php');
    exit;
}

$pdo = bdd();

// Récupérer tous les paiements avec infos patient et consultation
$stmt = $pdo->prepare("
    SELECT pay.id_paiement, pa.nom AS nom_patient, pa.numero_carnet,
           c.id_consultation, c.date_consultation, c.montant AS montant_consultation,
           pay.montant AS montant_paye, pay.mode_paiement, pay.date_paiement,
           s.nom_service
    FROM paiements pay
    INNER JOIN patients pa ON pa.id_patient = pay.id_patient
    LEFT JOIN consultations c ON c.id_patient = pa.id_patient
    LEFT JOIN services s ON s.id_service = c.id_service
    ORDER BY pay.date_paiement DESC
");
$stmt->execute();
$encaissements = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>BM_CONNECT - Historique des Encaissements</title>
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

            <div class="row page-titles mx-0 mb-3">
                <div class="col-sm-6">
                    <h4>Historique des Encaissements</h4>
                </div>
                <div class="col-sm-6 text-end">
                    <span class="badge bg-info fs-6"><?= count($encaissements) ?> paiement(s) enregistré(s)</span>
                </div>
            </div>

            <div class="card">
                <div class="card-body">

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>#Paiement</th>
                                    <th>Patient</th>
                                    <th>Numéro Carnet</th>
                                    <th>Consultation</th>
                                    <th>Service</th>
                                    <th>Montant Consultation</th>
                                    <th>Montant Payé</th>
                                    <th>Mode Paiement</th>
                                    <th>Date Paiement</th>
                                  
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (count($encaissements) > 0): ?>
                                    <?php foreach ($encaissements as $e): ?>
                                        <tr>
                                            <td><?= $e['id_paiement'] ?></td>
                                            <td><?= htmlspecialchars($e['nom_patient']) ?></td>
                                            <td><?= htmlspecialchars($e['numero_carnet']) ?></td>
                                            <td><?= $e['id_consultation'] ?? '—' ?></td>
                                            <td><?= htmlspecialchars($e['nom_service'] ?? '—') ?></td>
                                            <td><?= number_format($e['montant_consultation'] ?? 0, 2, ',', ' ') ?> GNF</td>
                                            <td><?= number_format($e['montant_paye'], 2, ',', ' ') ?> GNF</td>
                                            <td><?= htmlspecialchars($e['mode_paiement']) ?></td>
                                            <td><?= date('d/m/Y H:i', strtotime($e['date_paiement'])) ?></td>
                                           
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="10" class="text-center">
                                            Aucun paiement enregistré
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
