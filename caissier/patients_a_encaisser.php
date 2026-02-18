<?php
session_start();
require_once 'config/traitement.php';
require_once __DIR__ . '/../vendor/fpdf186/fpdf.php'; // FPDF pour le PDF

// Limiter l'accès aux caissiers
if (!isset($_SESSION['infoUser']) || $_SESSION['infoUser']['role'] !== 'caissier') {
    header('Location: ../index.php');
    exit;
}

$pdo = bdd();

// ===== TRAITEMENT AJAX DU PAIEMENT =====
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_consultation'])) {
    header('Content-Type: application/json');

    $id_consultation = intval($_POST['id_consultation']);
    $montant = floatval($_POST['montant']);
    $mode_paiement = $_POST['mode_paiement'] ?? '';

    if ($id_consultation && $montant > 0 && !empty($mode_paiement)) {
        try {
            ajouterPaiementConsultation($id_consultation, $montant, $mode_paiement);

            $stmt = $pdo->prepare("UPDATE consultations SET statut_paiement = 1 WHERE id_consultation = ?");
            $stmt->execute([$id_consultation]);

            echo json_encode([
                'status' => 'success',
                'message' => 'Paiement enregistré avec succès.',
                'id_consultation' => $id_consultation
            ]);
        } catch (Exception $e) {
            echo json_encode([
                'status' => 'error',
                'message' => $e->getMessage()
            ]);
        }
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'Veuillez renseigner le montant et le mode de paiement.'
        ]);
    }
    exit;
}

// ===== RÉCUPÉRER LES PATIENTS NON PAYÉS =====
$stmt = $pdo->prepare("
    SELECT c.id_consultation, p.nom, p.numero_carnet, p.telephone, s.nom_service, c.date_consultation, c.montant
    FROM consultations c
    INNER JOIN patients p ON p.id_patient = c.id_patient
    LEFT JOIN services s ON s.id_service = c.id_service
    WHERE c.statut_paiement = 0
    ORDER BY c.date_consultation ASC
");
$stmt->execute();
$patients = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Patients à Encaisser - Clinique</title>
<link rel="stylesheet" href="assets/css/style.css">
<link rel="stylesheet" href="vendor/bootstrap/css/bootstrap.min.css">
<style>
.table thead th { background-color: #007bff; color: #fff; text-align: center; }
.table tbody td { vertical-align: middle; }
.btn-encaisser { font-size: 0.85rem; padding: 3px 6px; }
</style>
</head>
<body>
<div id="main-wrapper">

    <!-- Entête -->
    <?php require_once 'partials/entete.php'; ?>
    <?php require_once 'partials/sidebar.php'; ?>

    <div class="content-body">
        <div class="container-fluid">

            <div class="row page-titles mx-0 mb-4">
                <div class="col-sm-6"><h4 class="fw-bold">Patients à Encaisser</h4></div>
                <div class="col-sm-6 text-end">
                    <span class="badge bg-info fs-6"><?= count($patients) ?> patient(s) en attente</span>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white fw-bold">Liste des patients</div>
                <div class="card-body table-responsive">
                    <?php if (empty($patients)): ?>
                        <div class="alert alert-info">Aucun patient à encaisser pour le moment.</div>
                    <?php else: ?>
                        <table class="table table-striped table-bordered align-middle">
                            <thead>
                                <tr>
                                    <th>Patient</th>
                                    <th>Numéro Carnet</th>
                                    <th>Téléphone</th>
                                    <th>Service</th>
                                    <th>Date Consultation</th>
                                    <th>Montant (GNF)</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($patients as $p): ?>
                                    <tr id="row-<?= $p['id_consultation'] ?>">
                                        <td><?= htmlspecialchars($p['nom']) ?></td>
                                        <td><?= htmlspecialchars($p['numero_carnet']) ?></td>
                                        <td><?= htmlspecialchars($p['telephone']) ?></td>
                                        <td><?= htmlspecialchars($p['nom_service'] ?? '—') ?></td>
                                        <td><?= date('d/m/Y H:i', strtotime($p['date_consultation'])) ?></td>
                                        <td>
                                            <form class="form-encaissement d-flex gap-1" data-id="<?= $p['id_consultation'] ?>">
                                                <input type="number" name="montant" class="form-control form-control-sm" 
                                                       value="<?= htmlspecialchars($p['montant']) ?>" step="0.01" required>
                                                <select name="mode_paiement" class="form-select form-select-sm" required>
                                                    <option value="">--Mode--</option>
                                                    <option value="Espèces">Espèces</option>
                                                    <option value="Carte">Carte bancaire</option>
                                                    <option value="Chèque">Chèque</option>
                                                </select>
                                                <button type="submit" class="btn btn-success btn-sm btn-encaisser">Encaisser</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </div>

</div>

<script src="vendor/global/global.min.js"></script>
<script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/deznav-init.js"></script>
<script src="assets/js/custom.min.js"></script>

<script>
// AJAX pour encaissement et génération PDF
document.querySelectorAll('.form-encaissement').forEach(form => {
    form.addEventListener('submit', function(e){
        e.preventDefault();
        const id = form.dataset.id;
        const formData = new FormData(form);
        formData.append('id_consultation', id);

        fetch('patients_a_encaisser.php', { method: 'POST', body: formData })
        .then(res => res.json())
        .then(data => {
            if(data.status === 'success'){
                alert(data.message);
                // Ouvre le PDF du reçu
                window.open('reçu_paiement.php?id_consultation=' + id, '_blank');
                // Supprime la ligne du tableau
                document.getElementById('row-' + id).remove();
            } else {
                alert(data.message);
            }
        }).catch(err => console.error(err));
    });
});
</script>

</body>
</html>
