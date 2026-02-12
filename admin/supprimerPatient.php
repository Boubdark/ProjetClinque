<?php
require_once 'config/traitement.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: listePatient.php');
    exit;
}

$id_medecin = intval($_GET['id']);

// 🔥 ICI le bouton déclenche la fonction
supprimerPatient($id_patient);

// retour à la liste
header('Location: listePatient.php?success=1');
exit;
