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

// Récupérer tous les patients du médecin
$patients = getPatientsByMedecin($id_medecin);

// Ajouter examen
$success_msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajouter_examen'])) {
    $id_consultation = $_POST['id_consultation'];
    $nom_examen = $_POST['nom_examen'];

    $stmt = $pdo->prepare("INSERT INTO examens (id_consultation, nom_examen) VALUES (?, ?)");
    if ($stmt->execute([$id_consultation, $nom_examen])) {
        $success_msg = "Examen ajouté avec succès !";
    }
}

// AJAX : récupérer consultations pour un patient
if (isset($_POST['ajax']) && $_POST['ajax'] == '1' && isset($_POST['id_patient'])) {
    $id_patient = $_POST['id_patient'];
    $stmt = $pdo->prepare("SELECT id_consultation, date_consultation, motif FROM consultations WHERE id_patient = ? ORDER BY date_consultation DESC");
    $stmt->execute([$id_patient]);
    $consultations = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($consultations as $c) {
        echo '<option value="'.htmlspecialchars($c['id_consultation']).'">'.htmlspecialchars($c['date_consultation'].' | '.$c['motif']).'</option>';
    }
    exit;
}

// Si patient sélectionné, récupérer examens
$examen_list = [];
if (isset($_GET['id_patient']) && !empty($_GET['id_patient'])) {
    $id_patient = $_GET['id_patient'];
    $stmt = $pdo->prepare("
        SELECT e.*, c.date_consultation
        FROM examens e
        INNER JOIN consultations c ON c.id_consultation = e.id_consultation
        WHERE c.id_patient = ?
        ORDER BY c.date_consultation DESC, e.date_examen DESC
    ");
    $stmt->execute([$id_patient]);
    $examen_list = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<title>Dossier Patient - Clinique</title>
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
                    <h4>Dossier Patient</h4>
                </div>
            </div>

            <!-- Message succès -->
            <?php if($success_msg): ?>
            <div class="alert alert-success"><?= $success_msg ?></div>
            <?php endif; ?>

            <!-- Sélection du patient -->
            <form method="get" class="mb-4">
                <div class="row g-2">
                    <div class="col-md-6">
                        <select name="id_patient" id="id_patient" class="form-select" required>
                            <option value="">-- Sélectionnez un patient --</option>
                            <?php foreach ($patients as $p): ?>
                                <option value="<?= $p['id_patient'] ?>" <?= (isset($_GET['id_patient']) && $_GET['id_patient']==$p['id_patient'])?'selected':'' ?>>
                                    <?= htmlspecialchars($p['nom'].' | '.$p['numero_carnet'].' | '.$p['telephone']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary">Afficher</button>
                    </div>
                </div>
            </form>

            <?php if(isset($_GET['id_patient']) && !empty($_GET['id_patient'])): ?>

            <!-- Ajouter un nouvel examen -->
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">Ajouter un examen</div>
                <div class="card-body">
                    <form method="post">
                        <div class="row g-2 align-items-end">
                            <div class="col-md-4">
                                <label>Consultation</label>
                                <select name="id_consultation" id="id_consultation" class="form-select" required>
                                    <option value="">-- Sélectionnez consultation --</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label>Nom de l'examen</label>
                                <input type="text" name="nom_examen" class="form-control" required>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" name="ajouter_examen" class="btn btn-success">Ajouter</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Liste des examens -->
            <div class="card">
                <div class="card-header">Examens & Résultats</div>
                <div class="card-body table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Date Consultation</th>
                                <th>Nom Examen</th>
                                <th>Date Examen</th>
                                <th>Statut</th>
                                <th>Résultat</th>
                                <th>Fichier</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if($examen_list): ?>
                                <?php foreach($examen_list as $e): ?>
                                <tr>
                                    <td><?= htmlspecialchars($e['date_consultation']) ?></td>
                                    <td><?= htmlspecialchars($e['nom_examen']) ?></td>
                                    <td><?= htmlspecialchars($e['date_examen']) ?></td>
                                    <td><?= htmlspecialchars($e['statut']) ?></td>
                                    <td><?= nl2br(htmlspecialchars($e['resultat'])) ?></td>
                                    <td>
                                        <?php if($e['fichier_resultat']): ?>
                                            <a href="uploads/<?= htmlspecialchars($e['fichier_resultat']) ?>" target="_blank">Télécharger</a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="6">Aucun examen trouvé pour ce patient.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <?php endif; ?>

        </div>
    </div>

    <?php include __DIR__ . '/partials/footer.php'; ?>
</div>

<script src="vendor/global/global.min.js"></script>
<script src="assets/js/deznav-init.js"></script>
<script src="assets/js/custom.min.js"></script>

<script>
document.getElementById('id_patient')?.addEventListener('change', function(){
    let id_patient = this.value;
    let select = document.getElementById('id_consultation');
    if(!id_patient) return;
    select.innerHTML = '<option>Chargement...</option>';

    fetch("", {
        method: "POST",
        headers: {"Content-Type": "application/x-www-form-urlencoded"},
        body: "ajax=1&id_patient=" + id_patient
    })
    .then(r => r.text())
    .then(data => {
        select.innerHTML = '<option value="">-- Sélectionnez consultation --</option>' + data;
    });
});
</script>

</body>
</html>
