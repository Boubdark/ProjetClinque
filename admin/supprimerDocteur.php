<?php
require_once 'config/traitement.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: AllDoctor.php');
    exit;
}

$id_medecin = intval($_GET['id']);

// 🔥 ICI le bouton déclenche la fonction
supprimerMedecin($id_medecin);

// retour à la liste
header('Location: AllDoctor.php?success=1');
exit;
