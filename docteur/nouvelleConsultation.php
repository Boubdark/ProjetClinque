<?php
session_start();
require_once 'config/traitement.php';

// Vérification médecin
if (!isset($_SESSION['infoUser']) || $_SESSION['infoUser']['role'] !== 'medecin') {
    header('Location: ../index.php');
    exit;
}

$id_medecin = $_SESSION['infoUser']['id'];
$pdo = bdd();

// Récupérer patients et services
$patients = getPatientsByMedecin($id_medecin);
$services = $pdo->query("SELECT * FROM services")->fetchAll(PDO::FETCH_ASSOC);

$message = '';

// Enregistrement de la consultation
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_patient = $_POST['id_patient'] ?? null;
    $id_service = $_POST['id_service'] ?? null;
    $motif = $_POST['motif'] ?? '';
    $montant_service = $_POST['montant_service'] ?? 0;

    if ($id_patient && $id_service && !empty($motif)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO consultations (id_patient, id_medecin, id_service, date_consultation, motif, montant, statut_paiement)
                                   VALUES (?, ?, ?, NOW(), ?, ?, 0)");
            $stmt->execute([$id_patient, $id_medecin, $id_service, $motif, $montant_service]);
            $message = "<div class='alert alert-success'>Consultation enregistrée avec succès !</div>";
        } catch (PDOException $e) {
            $message = "<div class='alert alert-danger'>Erreur : " . $e->getMessage() . "</div>";
        }
    } else {
        $message = "<div class='alert alert-warning'>Veuillez sélectionner un patient, un service et saisir le motif.</div>";
    }
}

// Consultations du jour pour affichage
$consultationsDuJour = getConsultationsDuJour($id_medecin);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Nouvelle Consultation - Clinique</title>
    <link rel="stylesheet" href="vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="vendor/bootstrap-select/dist/css/bootstrap-select.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div id="main-wrapper">

    <?php include __DIR__ . '/partials/entete.php'; ?>
    <?php include __DIR__ . '/partials/sidebar.php'; ?>

    <div class="content-body">
        <div class="container-fluid">

            <!-- Titre & Breadcrumb -->
            <div class="row page-titles mx-0 mb-4">
                <div class="col-sm-6 p-md-0">
                    <div class="welcome-text">
                        <h4>Nouvelle Consultation</h4>
                    </div>
                </div>
                <div class="col-sm-6 p-md-0 justify-content-sm-end d-flex align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
                        <li class="breadcrumb-item active">Nouvelle Consultation</li>
                    </ol>
                </div>
            </div>

            <!-- Message -->
            <?= $message ?>

            <!-- Formulaire Consultation -->
            <div class="row justify-content-center">
                <div class="col-xl-8 col-lg-10 col-md-12">
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">Enregistrer une consultation</h5>
                        </div>
                        <div class="card-body">
                            <form method="POST">

                                <!-- Patient -->
                                <div class="form-group mb-3">
                                    <label>Patient <span class="text-danger">*</span></label>
                                    <select name="id_patient" class="form-control selectpicker" data-live-search="true" required>
                                        <option value="">-- Sélectionnez un patient --</option>
                                        <?php foreach ($patients as $p): ?>
                                            <option value="<?= $p['id_patient'] ?>">
                                                <?= htmlspecialchars($p['nom'].' | '.$p['numero_carnet'].' | '.$p['telephone']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <!-- Service -->
                                <div class="form-group mb-3">
                                    <label>Service <span class="text-danger">*</span></label>
                                    <select id="serviceSelect" name="id_service" class="form-control" required>
                                        <option value="">-- Sélectionnez un service --</option>
                                        <?php foreach ($services as $s): ?>
                                            <option value="<?= $s['id_service'] ?>" data-montant="<?= $s['montant'] ?>">
                                                <?= htmlspecialchars($s['nom_service']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <!-- Montant affiché automatiquement -->
                                <div class="form-group mb-3">
                                    <label>Montant</label>
                                    <input type="text" id="montantService" class="form-control" readonly>
                                </div>

                                <!-- Champ caché pour envoyer le montant au serveur -->
                                <input type="hidden" name="montant_service" id="montantServiceHidden">

                                <!-- Motif -->
                                <div class="form-group mb-3">
                                    <label>Motif de consultation <span class="text-danger">*</span></label>
                                    <textarea name="motif" class="form-control" rows="4" required></textarea>
                                </div>

                                <button type="submit" class="btn btn-primary">Enregistrer la consultation</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Consultations du jour -->
            <div class="row mt-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header bg-info text-white">
                            <h5 class="mb-0">Consultations du jour</h5>
                        </div>
                        <div class="card-body">
                            <?php if ($consultationsDuJour): ?>
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Patient</th>
                                            <th>Service</th>
                                            <th>Montant</th>
                                            <th>Motif</th>
                                            <th>Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($consultationsDuJour as $c): ?>
                                            <tr>
                                                <td><?= htmlspecialchars($c['nom_patient']) ?></td>
                                                <td><?= htmlspecialchars($c['nom_service']) ?></td>
                                                <td><?= htmlspecialchars($c['montant']) ?></td>
                                                <td><?= htmlspecialchars($c['motif']) ?></td>
                                                <td><?= htmlspecialchars($c['date_consultation']) ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            <?php else: ?>
                                <p>Aucune consultation pour aujourd'hui.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <?php include __DIR__ . '/partials/footer.php'; ?>

</div>

<script src="vendor/global/global.min.js"></script>
<script src="vendor/bootstrap-select/dist/js/bootstrap-select.min.js"></script>
<script src="assets/js/deznav-init.js"></script>
<script src="assets/js/custom.min.js"></script>

<!-- Script JS pour montant automatique -->
<script>
document.getElementById('serviceSelect').addEventListener('change', function() {
    const montant = this.options[this.selectedIndex].getAttribute('data-montant') || '';
    document.getElementById('montantService').value = montant;       // affichage
    document.getElementById('montantServiceHidden').value = montant; // envoi au serveur
});
</script>

</body>
</html>
