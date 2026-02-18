<?php
require_once 'bdd.php'; // connexion PDO

// ================== FONCTIONS MEDECINS ==================

function ajouterMedecin($nom, $telephone, $email, $service_id, $img, $date_naissance, $genre, $mot_de_passe)
{
    $pdo = bdd();

    try {
        $pdo->beginTransaction();

        // 🔐 Hash du mot de passe (une seule fois)
        $password_hache = password_hash($mot_de_passe, PASSWORD_DEFAULT);

        // 1️⃣ Insertion dans users
        $stmtUser = $pdo->prepare("
            INSERT INTO users (nom, email, telephone, password, role, id_service)
            VALUES (?, ?, ?, ?, 'medecin', ?)
        ");
        $stmtUser->execute([$nom, $email, $telephone, $password_hache, $service_id]);

        // Récupérer l'ID user créé
        $id_user = $pdo->lastInsertId();

        // 2️⃣ Insertion dans medecins
        $stmtMed = $pdo->prepare("
            INSERT INTO medecins 
            (nom, telephone, email, id_service, profile, date_naissance, genre, password, id_user)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmtMed->execute([$nom, $telephone, $email, $service_id, $img, $date_naissance, $genre, $password_hache, $id_user]);

        $pdo->commit();

        return true;

    } catch (Exception $e) {
        $pdo->rollBack();
        die("Erreur lors de l'ajout du médecin : " . $e->getMessage());
    }
}

// Vérifier si l’email existe déjà
function EmailExistMedecin($email)
{
    $pdo = bdd();
    $stmt = $pdo->prepare("SELECT id_medecin FROM medecins WHERE email = ?");
    $stmt->execute([$email]);
    return $stmt->rowCount() > 0;
}

// ================== FONCTION CONNEXION ==================

function connexion($email, $mot_de_passe)
{
    $pdo = bdd();
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
    $stmt->execute([$email]);
    $utilisateur = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$utilisateur) return false;

    if (password_verify($mot_de_passe, $utilisateur['password'])) {
        return $utilisateur;
    }

    return false;
}

// ================== FONCTIONS PATIENTS ==================

function ajouterPatient($nom, $date_naissance, $telephone, $email, $adresse, $num_carnet, $matricule_patient)
{
    $pdo = bdd();
    $stmt = $pdo->prepare("
        INSERT INTO patients 
        (nom, date_naissance, telephone, email, adresse, num_carnet, matricule_patient)
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");
    return $stmt->execute([$nom, $date_naissance, $telephone, $email, $adresse, $num_carnet, $matricule_patient]);
}

function updatePatient($id_patient, $nom, $date_naissance, $telephone, $email, $adresse, $num_carnet, $matricule_patient)
{
    $pdo = bdd();
    $stmt = $pdo->prepare("
        UPDATE patients SET
            nom = ?,
            date_naissance = ?,
            telephone = ?,
            email = ?,
            adresse = ?,
            num_carnet = ?,
            matricule_patient = ?
        WHERE id_patient = ?
    ");
    return $stmt->execute([$nom, $date_naissance, $telephone, $email, $adresse, $num_carnet, $matricule_patient, $id_patient]);
}

// ================== FONCTIONS SERVICES ==================

function ServiceExist($nom_service)
{
    $pdo = bdd();
    $stmt = $pdo->prepare("SELECT id_service FROM services WHERE nom_service = ?");
    $stmt->execute([$nom_service]);
    return $stmt->rowCount() > 0;
}

function ajouterService($nom_service,$montant)
{
    $pdo = bdd();
    $stmt = $pdo->prepare("INSERT INTO services (nom_service,montant) VALUES (?,?)");
    return $stmt->execute([$nom_service,$montant]);
}

// ================== FONCTIONS UTILISATEURS ==================

function ajoutUser($nom, $email, $telephone, $password, $role)
{
    $pdo = bdd();
    $stmt = $pdo->prepare("
        INSERT INTO users (nom, email, telephone, password, role)
        VALUES (?, ?, ?, ?, ?)
    ");
    return $stmt->execute([$nom, $email, $telephone, $password, $role]);
}

function bloquerUser($id, $motif)
{
    $pdo = bdd();
    $stmt = $pdo->prepare("
        UPDATE users 
        SET statut = 'inactif', motif_blocage = ?
        WHERE id = ?
    ");
    return $stmt->execute([$motif, $id]);
}

function debloquerUser($id)
{
    $pdo = bdd();
    $stmt = $pdo->prepare("
        UPDATE users 
        SET statut = 'actif', motif_blocage = NULL
        WHERE id = ?
    ");
    return $stmt->execute([$id]);
}
?>
