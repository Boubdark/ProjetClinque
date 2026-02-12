<?php
session_start();
require_once 'config/traitement.php';

// Vérifier que l'utilisateur est connecté et caissier
if (!isset($_SESSION['infoUser']) || $_SESSION['infoUser']['role'] !== 'caissier') {
    header('Location: ../index.php');
    exit;
}

// Vérifier la présence de l'ID de consultation
if (!isset($_GET['id_consultation'])) {
    die("ID de consultation manquant !");
}

$id_consultation = intval($_GET['id_consultation']);

// Récupérer la consultation avec les infos patient
$consultation = getConsultationWithPatient($id_consultation);

if (!$consultation) {
    die("Consultation introuvable !");
}

// Récupérer le dernier paiement associé à cette consultation (basé sur id_patient et montant)
$pdo = bdd();
$stmt = $pdo->prepare("
    SELECT * FROM paiements 
    WHERE id_patient = ? 
    ORDER BY date_paiement DESC 
    LIMIT 1
");
$stmt->execute([$consultation['id_patient']]);
$dernierPaiement = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$dernierPaiement) {
    die("Paiement introuvable !");
}

// Formatage de la date
$datePaiement = date('d/m/Y H:i', strtotime($dernierPaiement['date_paiement']));
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Reçu de Paiement</title>
<style>
body {
    font-family: Arial, sans-serif;
    max-width: 400px;
    margin: 20px auto;
    border: 1px solid #ccc;
    padding: 15px;
}
.header {
    text-align: center;
    margin-bottom: 20px;
}
.header img {
    max-width: 100px;
    margin-bottom: 10px;
}
h2 {
    margin: 0;
    font-size: 1.2rem;
}
.table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
}
.table th, .table td {
    text-align: left;
    padding: 5px;
    border-bottom: 1px dashed #ccc;
}
.footer {
    text-align: center;
    margin-top: 20px;
    font-size: 0.9rem;
}
.btn-print {
    margin-top: 10px;
    display: block;
    width: 100%;
    padding: 8px;
    background: #007bff;
    color: #fff;
    border: none;
    cursor: pointer;
}
</style>
</head>
<body>

<div class="header">
    <img src="assets/images/logo.png" alt="Logo Clinique">
    <h2>Clinique Exemple</h2>
    <p>Reçu de Paiement</p>
</div>

<table class="table">
    <tr>
        <th>Patient :</th>
        <td><?= htmlspecialchars($consultation['nom_patient']) ?></td>
    </tr>
    <tr>
        <th>Numéro Carnet :</th>
        <td><?= htmlspecialchars($consultation['numero_carnet']) ?></td>
    </tr>
    <tr>
        <th>Montant :</th>
        <td><?= number_format($dernierPaiement['montant'], 2, ',', ' ') ?> €</td>
    </tr>
    <tr>
        <th>Mode de paiement :</th>
        <td><?= htmlspecialchars($dernierPaiement['mode_paiement']) ?></td>
    </tr>
    <tr>
        <th>Date :</th>
        <td><?= $datePaiement ?></td>
    </tr>
</table>

<div class="footer">
    <p>Merci pour votre paiement !</p>
</div>

<button class="btn-print" onclick="window.print()">Imprimer le reçu</button>

</body>
</html>
