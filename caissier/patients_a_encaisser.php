<?php
session_start();
require_once 'config/traitement.php';

// Limiter l'accès aux caissiers
if (!isset($_SESSION['infoUser']) || $_SESSION['infoUser']['role'] !== 'caissier') {
    header('Location: ../index.php');
    exit;
}

$pdo = bdd();

// Traitement du paiement via AJAX
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_consultation'])) {
    $id_consultation = intval($_POST['id_consultation']);
    $montant = floatval($_POST['montant']);
    $mode_paiement = $_POST['mode_paiement'] ?? '';

    if ($id_consultation && $montant > 0 && !empty($mode_paiement)) {
        try {
            ajouterPaiementConsultation($id_consultation, $montant, $mode_paiement);

            // Marquer la consultation comme payée
            $stmt = $pdo->prepare("UPDATE consultations SET statut_paiement = 1 WHERE id_consultation = ?");
            $stmt->execute([$id_consultation]);

            echo "Paiement enregistré avec succès";
            exit;
        } catch (Exception $e) {
            echo "Erreur : " . $e->getMessage();
            exit;
        }
    } else {
        echo "Veuillez renseigner le montant et le mode de paiement";
        exit;
    }
}

// Récupérer les consultations non payées
$stmt = $pdo->prepare("
    SELECT c.id_consultation, p.nom,  p.numero_carnet, p.telephone, s.nom_service, c.date_consultation, c.montant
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

    <!-- Sidebar -->
    <?php require_once 'partials/sidebar.php'; ?>

    <!-- Contenu principal -->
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
                                    <th>Montant (€)</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($patients as $p): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($p['nom']) ?></td>
                                        <td><?= htmlspecialchars($p['numero_carnet']) ?></td>
                                        <td><?= htmlspecialchars($p['telephone']) ?></td>
                                        <td><?= htmlspecialchars($p['nom_service'] ?? '—') ?></td>
                                        <td><?= date('d/m/Y H:i', strtotime($p['date_consultation'])) ?></td>
                                        <td>
                                            <form method="post" class="d-flex gap-1 form-encaissement" data-consultation="<?= $p['id_consultation'] ?>">
                                                <input type="hidden" name="id_consultation" value="<?= $p['id_consultation'] ?>">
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
// AJAX encaissement + ouverture du reçu
document.querySelectorAll('.form-encaissement').forEach(form => {
    form.addEventListener('submit', function(e) {
        e.preventDefault();

        const formData = new FormData(form);
        const idConsultation = form.dataset.consultation;

        fetch('patients_a_encaisser.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.text())
        .then(data => {
            if(data.includes("Paiement enregistré avec succès")) {
                // Ouvrir le reçu dans un nouvel onglet
                window.open(`recu_paiement.php?id_consultation=${idConsultation}`, '_blank');
                // Rafraîchir la page pour retirer le patient encaisser
                location.reload();
            } else {
                alert("Erreur lors de l'encaissement : " + data);
            }
        })
        .catch(err => alert("Erreur réseau : " + err));
    });
});
</script>

</body>
</html>
