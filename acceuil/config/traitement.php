<?php
require_once 'bdd.php'; // Connexion PDO

// Récupérer tous les services
function getServices() {
    $pdo = bdd();
    $stmt = $pdo->query("SELECT * FROM services ORDER BY nom_service ASC");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


// Fonction pour ajouter un patient
function ajoutPatient($nom,$email,$telephone,$genre,$date_naissance,$adresse,$id_service,$numero_carnet){
    $pdo = bdd();
    $stmt = $pdo->prepare("INSERT INTO patients 
        (nom,email,telephone,genre,date_naissance,adresse,id_service,numero_carnet)
        VALUES (?,?,?,?,?,?,?,?)");
    return $stmt->execute([$nom,$email,$telephone,$genre,$date_naissance,$adresse,$id_service,$numero_carnet]);
}
function rechercherPatients($nom, $service)
{
    $pdo = bdd();

    $sql = "
        SELECT p.*, s.nom_service
        FROM patients p
        LEFT JOIN services s ON p.id_service = s.id_service
        WHERE 1
    ";

    $params = [];

    if (!empty($nom)) {
        $sql .= " AND p.nom LIKE ?";
        $params[] = "%$nom%";
    }

    if (!empty($service)) {
        $sql .= " AND p.id_service = ?";
        $params[] = $service;
    }

    $sql .= " ORDER BY p.nom ASC";

    $req = $pdo->prepare($sql);
    $req->execute($params);

    return $req->fetchAll();
}

