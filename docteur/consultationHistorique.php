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

// Récupérer tous les patients du médecin pour le filtre
$patients = getPatientsByMedecin($id_medecin);

// Gestion filtre
$filtre_patient = $_GET['id_patient'] ?? '';
$filtre_date = $_GET['date'] ?? '';

// Requête dynamique selon filtres
$sql = "
    SELECT c.*, p.nom AS nom_patient, s.nom_service
    FROM consultations c
    INNER JOIN patients p ON p.id_patient = c.id_patient
    LEFT JOIN services s ON s.id_service = c.id_service
    WHERE c.id_medecin = ?
";
$params = [$id_medecin];

if ($filtre_patient) {
    $sql .= " AND c.id_patient = ?";
    $params[] = $filtre_patient;
}

if ($filtre_date) {
    $sql .= " AND DATE(c.date_consultation) = ?";
    $params[] = $filtre_date;
}

$sql .= " ORDER BY c.date_consultation DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$consultations = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Historique des consultations - Clinique</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div id="main-wrapper">

<?php include 'partials/entete.php'; ?>
<?php include 'partials/sidebar.php'; ?>

<div class="content-body">
<div class="container-fluid mt-4">

<h3>Historique des consultations</h3>

<!-- Formulaire filtre -->
<form method="get" class="row g-3 mt-3 mb-4">
    <div class="col-md-4">
        <label>Patient</label>
        <select name="id_patient" class="form-select">
            <option value="">-- Tous les patients --</option>
            <?php foreach($patients as $p): ?>
                <option value="<?= $p['id_patient'] ?>" <?= ($filtre_patient == $p['id_patient']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($p['nom'].' | '.$p['numero_carnet']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-3">
        <label>Date</label>
        <input type="date" name="date" value="<?= htmlspecialchars($filtre_date) ?>" class="form-control">
    </div>
    <div class="col-md-2 align-self-end">
        <button type="submit" class="btn btn-primary w-100">Filtrer</button>
    </div>
    <div class="col-md-2 align-self-end">
        <a href="consultationHistorique.php" class="btn btn-secondary w-100">Réinitialiser</a>
    </div>
</form>

<?php if($consultations): ?>
<table class="table table-bordered table-striped">
<thead class="table-dark">
<tr>
<th>#</th>
<th>Date / Heure</th>
<th>Patient</th>
<th>Motif</th>
<th>Service</th>
<th>Actions</th>
</tr>
</thead>
<tbody>
<?php foreach($consultations as $i => $c): ?>
<tr>
<td><?= $i+1 ?></td>
<td><?= date('d/m/Y H:i', strtotime($c['date_consultation'])) ?></td>
<td><?= htmlspecialchars($c['nom_patient']) ?></td>
<td><?= htmlspecialchars($c['motif']) ?></td>
<td><?= htmlspecialchars($c['nom_service'] ?? '-') ?></td>
<td>
<a href="nouvelleOrdonnance.php?id_consultation=<?= $c['id_consultation'] ?>" class="btn btn-sm btn-success">Ordonnance</a>
<a href="examens.php?id_consultation=<?= $c['id_consultation'] ?>" class="btn btn-sm btn-primary">Examens</a>
</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
<?php else: ?>
<div class="alert alert-info">Aucune consultation trouvée.</div>
<?php endif; ?>

</div>
</div>

<?php include 'partials/footer.php'; ?>
</div>

<script src="vendor/global/global.min.js"></script>
<script src="assets/js/deznav-init.js"></script>
<script src="assets/js/custom.min.js"></script>
</body>
</html>
