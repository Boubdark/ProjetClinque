<?php
session_start();
require_once __DIR__ . '/config/traitement.php';

// Vérification médecin
if (!isset($_SESSION['infoUser']) || $_SESSION['infoUser']['role'] !== 'medecin') {
    header('Location: ../index.php');
    exit;
}

$id_medecin = $_SESSION['infoUser']['id'];
$pdo = bdd();

// Date du jour
$aujourdhui = date('Y-m-d');

// Récupérer toutes les consultations du jour pour ce médecin
$stmt = $pdo->prepare("
    SELECT c.id_consultation, c.date_consultation, c.motif, 
           p.nom AS patient_nom, p.numero_carnet, p.telephone
    FROM consultations c
    INNER JOIN patients p ON p.id_patient = c.id_patient
    INNER JOIN medecins m ON m.id_service = p.id_service
    WHERE m.id_medecin = ? AND DATE(c.date_consultation) = ?
    ORDER BY c.date_consultation ASC
");
$stmt->execute([$id_medecin, $aujourdhui]);
$consultations = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<title>Consultations du jour - Clinique</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div id="main-wrapper">

    <!-- Topbar / Header -->
    <?php include __DIR__ . '/partials/entete.php'; ?>

    <!-- Sidebar -->
    <?php include __DIR__ . '/partials/sidebar.php'; ?>

    <!-- Content Body -->
    <div class="content-body">
        <div class="container-fluid">

            <div class="row page-titles mx-0 mb-4">
                <div class="col-sm-6">
                    <h4>Consultations du <?= date('d/m/Y') ?></h4>
                </div>
                <div class="col-sm-6 text-end">
                    <button class="btn btn-success" onclick="imprimerConsultations()">Imprimer</button>
                </div>
            </div>

            <div class="card">
                <div class="card-header">Liste des consultations</div>
                <div class="card-body table-responsive">
                    <table class="table table-bordered table-striped" id="tableConsultations">
                        <thead>
                            <tr>
                                <th>Heure</th>
                                <th>Patient</th>
                                <th>Numéro carnet</th>
                                <th>Téléphone</th>
                                <th>Motif</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if($consultations): ?>
                                <?php foreach($consultations as $c): ?>
                                    <tr>
                                        <td><?= date('H:i', strtotime($c['date_consultation'])) ?></td>
                                        <td><?= htmlspecialchars($c['patient_nom']) ?></td>
                                        <td><?= htmlspecialchars($c['numero_carnet']) ?></td>
                                        <td><?= htmlspecialchars($c['telephone']) ?></td>
                                        <td><?= htmlspecialchars($c['motif']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center">Aucune consultation aujourd'hui.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

    <?php include __DIR__ . '/partials/footer.php'; ?>

</div>

<script src="vendor/global/global.min.js"></script>
<script src="assets/js/deznav-init.js"></script>
<script src="assets/js/custom.min.js"></script>

<script>
function imprimerConsultations() {
    let tableHTML = document.getElementById('tableConsultations').outerHTML;
    let medecinNom = "<?= htmlspecialchars($_SESSION['infoUser']['nom']) ?>";

    let printWindow = window.open('', '', 'width=900,height=700');
    printWindow.document.write(`
    <html>
    <head>
    <title>Consultations du jour</title>
    <style>
        body { font-family: Arial; margin: 40px; }
        .header { text-align: center; margin-bottom: 30px; }
        .logo { height: 80px; }
        h2 { margin: 5px 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        table, th, td { border: 1px solid #000; }
        th, td { padding: 8px; text-align: left; }
        .footer { margin-top: 50px; text-align: right; }
    </style>
    </head>
    <body>
        <div class="header">
            <img src="images/logo.png" class="logo"><br>
            <h2>BM_CONNECT</h2>
        </div>
        <div class="section"><strong>Médecin :</strong> ${medecinNom}</div>
        <div class="section"><strong>Date :</strong> <?= date('d/m/Y') ?></div>
        ${tableHTML}
        <div class="footer">Signature du médecin</div>
    </body>
    </html>
    `);
    printWindow.document.close();
    printWindow.focus();
    setTimeout(() => {
        printWindow.print();
        printWindow.close();
    }, 500);
}
</script>

</body>
</html>
