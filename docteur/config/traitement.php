<?php
// traitement.php
// =========================
// Configuration et fonctions pour BM_CONNECT
// =========================

ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/bdd.php'; // Connexion PDO

/* =========================
   UTILITAIRES
========================= */
function genererNumeroOrdonnanceParID($id) {
    $annee = date('Y');
    $numero = str_pad($id, 4, '0', STR_PAD_LEFT); // Format 0001
    return "ORD-$annee-$numero";
}

/* =========================
   PATIENTS
========================= */
function getPatientsDuJour($id_medecin) {
    $pdo = bdd();
    $today = date('Y-m-d');
    $stmt = $pdo->prepare("
        SELECT p.* 
        FROM patients p
        INNER JOIN consultations c ON p.id_patient = c.id_patient
        WHERE c.id_medecin = ? AND DATE(c.date_consultation) = ?
        ORDER BY p.nom ASC
    ");
    $stmt->execute([$id_medecin, $today]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getAllPatients() {
    try {
        $pdo = bdd();
        $stmt = $pdo->query("SELECT * FROM patients ORDER BY nom ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        echo "Erreur getAllPatients : " . $e->getMessage();
        return [];
    }
}

function getPatientById($id_patient) {
    $pdo = bdd();
    $stmt = $pdo->prepare("SELECT * FROM patients WHERE id_patient = ?");
    $stmt->execute([$id_patient]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function getPatientsByMedecin($id_medecin) {
    $pdo = bdd();
    $stmt = $pdo->prepare("SELECT id_service FROM medecins WHERE id_medecin = ?");
    $stmt->execute([$id_medecin]);
    $service = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$service || empty($service['id_service'])) return [];
    $id_service = $service['id_service'];

    $stmt2 = $pdo->prepare("SELECT * FROM patients WHERE id_service = ? ORDER BY nom ASC");
    $stmt2->execute([$id_service]);
    return $stmt2->fetchAll(PDO::FETCH_ASSOC);
}

/* =========================
   CONSULTATIONS
========================= */
function getConsultationsByPatient($id_patient) {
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
}

function getConsultationById($id_consultation) {
    $pdo = bdd();
    $stmt = $pdo->prepare("
        SELECT c.*, p.nom AS nom_patient, p.prenom AS prenom_patient
        FROM consultations c
        JOIN patients p ON c.id_patient = p.id_patient
        WHERE c.id_consultation = ?
    ");
    $stmt->execute([$id_consultation]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function getConsultationsDuJour($id_medecin) {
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
}

/* =========================
   SERVICES
========================= */
function getAllServices() {
    $pdo = bdd();
    $stmt = $pdo->query("SELECT * FROM services ORDER BY nom_service ASC");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getService($id_service) {
    $pdo = bdd();
    $stmt = $pdo->prepare("SELECT * FROM services WHERE id_service = ?");
    $stmt->execute([$id_service]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

/* =========================
   ORDONNANCES
========================= */
function creerOrdonnance($id_consultation, $prescription) {
    $pdo = bdd();

    $stmt = $pdo->prepare("
        INSERT INTO ordonnances (id_consultation, prescription, date_creation)
        VALUES (?, ?, NOW())
    ");
    $stmt->execute([$id_consultation, $prescription]);

    $id_ordonnance = $pdo->lastInsertId();
    $numero_ordonnance = genererNumeroOrdonnanceParID($id_ordonnance);

    $update = $pdo->prepare("UPDATE ordonnances SET numero_ordonnance = ? WHERE id_ordonnance = ?");
    $update->execute([$numero_ordonnance, $id_ordonnance]);

    return ['id_ordonnance' => $id_ordonnance, 'numero_ordonnance' => $numero_ordonnance];
}

function ajouterMedicaments($id_ordonnance, $noms, $doses, $frequences, $durees) {
    $pdo = bdd();

    $stmt = $pdo->prepare("
        INSERT INTO medicaments_ordonnance 
        (id_ordonnance, nom_medicament, dose, frequence, duree)
        VALUES (?, ?, ?, ?, ?)
    ");

    for ($i = 0; $i < count($noms); $i++) {
        if (trim($noms[$i]) === '') continue; // ignorer les lignes vides

        $stmt->execute([
            $id_ordonnance,
            $noms[$i],
            $doses[$i] ?? null,
            $frequences[$i] ?? null,
            $durees[$i] ?? null
        ]);
    }

    return true;
}


/* =========================
   PAIEMENTS
========================= */
function ajouterPaiementConsultation($id_consultation, $montant, $mode_paiement) {
    $pdo = bdd();

    $stmt = $pdo->prepare("SELECT id_patient FROM consultations WHERE id_consultation = ?");
    $stmt->execute([$id_consultation]);
    $id_patient = $stmt->fetchColumn();

    if (!$id_patient) {
        throw new Exception("Patient introuvable pour cette consultation.");
    }

    $stmt = $pdo->prepare("
        INSERT INTO paiements (id_patient, id_consultation, montant, mode_paiement, date_paiement)
        VALUES (?, ?, ?, ?, NOW())
    ");
    $stmt->execute([$id_patient, $id_consultation, $montant, $mode_paiement]);
}

function setConsultationPayee($id_consultation) {
    $pdo = bdd();
    $stmt = $pdo->prepare("UPDATE consultations SET statut_paiement = 1 WHERE id_consultation = ?");
    $stmt->execute([$id_consultation]);
    return true;
}

/* =========================
   RECHERCHE
========================= */
function rechercherPatientsByService($id_service, $nom = '') {
    $pdo = bdd();
    $sql = "SELECT * FROM patients WHERE id_service = ?";
    $params = [$id_service];

    if (!empty($nom)) {
        $sql .= " AND nom LIKE ?";
        $params[] = "%$nom%";
    }

    $sql .= " ORDER BY nom ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/* =========================
   GESTION AJAX : ORDONNANCE
========================= */
if (isset($_POST['save_ordonnance'])) {
    header('Content-Type: application/json');

    try {
        $id_consultation = $_POST['id_consultation'] ?? null;
        $prescription = $_POST['prescription'] ?? null;

        if (!$id_consultation || !$prescription) {
            echo json_encode(['status' => 'error', 'message' => 'Champs obligatoires manquants']);
            exit;
        }

        $ordonnance = creerOrdonnance($id_consultation, $prescription);

        if (!$ordonnance) {
            echo json_encode(['status' => 'error', 'message' => 'Erreur création ordonnance']);
            exit;
        }

        if (!empty($_POST['nom_medicament'])) {
            ajouterMedicaments(
                $ordonnance['id_ordonnance'],
                $_POST['nom_medicament'],
                $_POST['dose'],
                $_POST['frequence'],
                $_POST['duree']
            );
        }

        echo json_encode(['status' => 'success', 'message' => 'Ordonnance enregistrée avec succès']);
        exit;

    } catch (Exception $e) {
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
        exit;
    }
}

/* =========================
   GESTION AJAX : CHARGER CONSULTATIONS
========================= */
if (isset($_POST['ajax']) && $_POST['ajax'] == '1') {
    $id_patient = $_POST['id_patient'] ?? null;
    if (!$id_patient) {
        echo '<option value="">-- Aucun patient sélectionné --</option>';
        exit;
    }

    $consultations = getConsultationsByPatient($id_patient);

    foreach ($consultations as $c) {
        echo '<option value="' . $c['id_consultation'] . '">';
        echo htmlspecialchars($c['date_consultation'] . ' | ' . $c['motif']);
        echo '</option>';
    }
    exit;
}

?>
