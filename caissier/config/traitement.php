<?php
require_once 'bdd.php'; // Connexion PDO

// =========================
// PATIENTS
// =========================

// Récupérer tous les patients liés à un médecin
function getPatientsByMedecin($id_medecin) {
    try {
        $pdo = bdd();
        $stmt = $pdo->prepare("
            SELECT DISTINCT p.*
            FROM patients p
            INNER JOIN consultations c ON c.id_patient = p.id_patient
            WHERE c.id_medecin = ?
            ORDER BY p.id_patient DESC
        ");
        $stmt->execute([$id_medecin]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        echo "Erreur getPatientsByMedecin : " . $e->getMessage();
        return [];
    }
}

// Récupérer les patients ayant une consultation aujourd'hui pour un médecin
function getPatientsDuJour($id_medecin) {
    try {
        $pdo = bdd();
        $stmt = $pdo->prepare("
            SELECT DISTINCT p.*, c.date_consultation
            FROM patients p
            INNER JOIN consultations c ON c.id_patient = p.id_patient
            WHERE c.id_medecin = ?
              AND DATE(c.date_consultation) = CURDATE()
            ORDER BY c.date_consultation ASC
        ");
        $stmt->execute([$id_medecin]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        echo "Erreur getPatientsDuJour : " . $e->getMessage();
        return [];
    }
}

// Rechercher des patients selon nom et service
function rechercherPatients($nom = '', $service = '') {
    try {
        $pdo = bdd();
        $sql = "SELECT DISTINCT p.*, s.nom_service
                FROM patients p
                LEFT JOIN consultations c ON c.id_patient = p.id_patient
                LEFT JOIN services s ON s.id_service = c.id_service
                WHERE 1";
        $params = [];

        if (!empty($nom)) {
            $sql .= " AND p.nom LIKE ?";
            $params[] = "%$nom%";
        }

        if (!empty($service)) {
            $sql .= " AND s.nom_service = ?";
            $params[] = $service;
        }

        $sql .= " ORDER BY p.nom ASC";

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        echo "Erreur rechercherPatients : " . $e->getMessage();
        return [];
    }
}

// =========================
// CONSULTATIONS
// =========================

// Récupérer toutes les consultations d'un patient
function getConsultationsByPatient($id_patient) {
    try {
        $pdo = bdd();
        $stmt = $pdo->prepare("
            SELECT c.*, s.nom_service
            FROM consultations c
            LEFT JOIN services s ON s.id_service = c.id_service
            WHERE c.id_patient = ?
            ORDER BY c.date_consultation DESC
        ");
        $stmt->execute([$id_patient]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        echo "Erreur getConsultationsByPatient : " . $e->getMessage();
        return [];
    }
}

// Récupérer les consultations du jour pour un médecin
function getConsultationsDuJour($id_medecin) {
    try {
        $pdo = bdd();
        $stmt = $pdo->prepare("
            SELECT c.*, p.nom AS nom_patient, s.nom_service
            FROM consultations c
            INNER JOIN patients p ON p.id_patient = c.id_patient
            LEFT JOIN services s ON s.id_service = c.id_service
            WHERE c.id_medecin = ? 
              AND DATE(c.date_consultation) = CURDATE()
            ORDER BY c.date_consultation ASC
        ");
        $stmt->execute([$id_medecin]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        echo "Erreur getConsultationsDuJour : " . $e->getMessage();
        return [];
    }
}

// =========================
// SERVICES
// =========================

// Récupérer tous les services pour les formulaires
function getServices() {
    try {
        $pdo = bdd();
        $stmt = $pdo->query("SELECT * FROM services ORDER BY nom_service ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        echo "Erreur getServices : " . $e->getMessage();
        return [];
    }
}

// =========================
// CONSULTATIONS
// =========================

// Récupérer une consultation par son ID
function getPatientById($id) {
    $pdo = bdd();
    $stmt = $pdo->prepare("SELECT * FROM patients WHERE id_patient = ?");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function getConsultationById($id_consultation) {
    $pdo = bdd();
    $stmt = $pdo->prepare("
        SELECT c.*, p.nom AS nom_patient, s.nom_service
        FROM consultations c
        INNER JOIN patients p ON p.id_patient = c.id_patient
        LEFT JOIN services s ON s.id_service = c.id_service
        WHERE c.id_consultation = ?
        LIMIT 1
    ");
    $stmt->execute([$id_consultation]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}


function getConsultationWithPatient($id_consultation) {
    $pdo = bdd();
    $stmt = $pdo->prepare("
        SELECT c.id_consultation, c.id_patient, c.montant, c.statut_paiement,
               p.nom AS nom_patient, p.numero_carnet
        FROM consultations c
        INNER JOIN patients p ON p.id_patient = c.id_patient
        WHERE c.id_consultation = ?
        LIMIT 1
    ");
    $stmt->execute([$id_consultation]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// =========================
// PAIEMENTS
// =========================

/**
 * Ajouter un paiement pour une consultation
 */
 
function ajouterPaiementConsultation($id_consultation, $montant, $mode_paiement) {
    $pdo = bdd();

    // Récupérer l'id du patient lié à la consultation
    $stmt = $pdo->prepare("SELECT id_patient FROM consultations WHERE id_consultation = ?");
    $stmt->execute([$id_consultation]);
    $id_patient = $stmt->fetchColumn();

    if (!$id_patient) {
        throw new Exception("Patient introuvable pour cette consultation.");
    }

    // Ajouter le paiement dans la table paiements (sans id_consultation)
    $stmt = $pdo->prepare("
        INSERT INTO paiements (id_patient, montant, mode_paiement, date_paiement)
        VALUES (?, ?, ?, NOW())
    ");
    $stmt->execute([$id_patient, $montant, $mode_paiement]);

    // Marquer la consultation comme payée
    $stmt = $pdo->prepare("UPDATE consultations SET statut_paiement = 1 WHERE id_consultation = ?");
    $stmt->execute([$id_consultation]);
}


