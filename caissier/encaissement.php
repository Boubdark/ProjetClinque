<?php
session_start();
require_once 'config/traitement.php';

if (!isset($_SESSION['infoUser'])) {
    header('Location: index.php');
    exit;
}

$errors = '';
$success = '';

if (!isset($_GET['id_consultation'])) {
    die("Consultation non spécifiée.");
}

$id_consultation = intval($_GET['id_consultation']);
$consultation = getConsultationById($id_consultation);

if (!$consultation) {
    die("Consultation introuvable.");
}

if (isset($_POST['submit'])) {
    $montant = floatval($_POST['montant']);
    $mode_paiement = $_POST['mode_paiement'] ?? '';

    if ($montant > 0 && !empty($mode_paiement)) {
        // Ajouter le paiement
        $idPaiement = ajouterPaiement($consultation['id_patient'], $montant, $mode_paiement);

        // Marquer la consultation comme payée
        setConsultationPayee($id_consultation);

        $success = "Paiement enregistré avec succès pour " . htmlspecialchars($consultation['nom_patient']);
    } else {
        $errors = "Veuillez renseigner le montant et le mode de paiement.";
    }
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Encaisser Patient</title>
    <link rel="stylesheet" href="vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="container mt-5">
    <h2>Encaisser Patient</h2>

    <?php if ($errors): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($errors) ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <div class="card">
        <div class="card-body">
            <form method="post">
                <div class="mb-3">
                    <label class="form-label">Patient</label>
                    <input type="text" class="form-control" 
                           value="<?= htmlspecialchars($consultation['nom_patient'].' '.$consultation['prenom_patient']) ?>" disabled>
                </div>

                <div class="mb-3">
                    <label class="form-label">Montant à payer (€)</label>
                    <input type="number" step="0.01" class="form-control" name="montant" 
                           value="<?= htmlspecialchars($consultation['montant']) ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Mode de paiement</label>
                    <select class="form-select" name="mode_paiement" required>
                        <option value="">-- Sélectionnez --</option>
                        <option value="Espèces">Espèces</option>
                        <option value="Carte">Carte bancaire</option>
                        <option value="Chèque">Chèque</option>
                    </select>
                </div>

                <button type="submit" name="submit" class="btn btn-primary">Encaisser</button>
                <a href="patients_a_encaisser.php" class="btn btn-secondary">Retour</a>
            </form>
        </div>
    </div>
</div>

<script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
