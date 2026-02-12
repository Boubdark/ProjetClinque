<?php
require_once 'bdd.php'; // connexion PDO

// -------------------- FONCTIONS MEDECINS --------------------

// Ajouter un médecin
function ajouterMedecin($nom, $telephone, $email, $service_id, $img, $date_naissance, $genre, $mot_de_passe) {
    $pdo = bdd();

    // Hasher le mot de passe UNE SEULE FOIS ici
    $password_hache = password_hash($mot_de_passe, PASSWORD_DEFAULT);

    // Insertion dans la table medecins
    $stmt = $pdo->prepare("
        INSERT INTO medecins 
        (nom, telephone, email, id_service, profile, date_naissance, genre, password) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->execute([$nom, $telephone, $email, $service_id, $img, $date_naissance, $genre, $password_hache]);

    // Ajouter le médecin comme utilisateur
    $stmt2 = $pdo->prepare("
        INSERT INTO users 
        (nom, email, telephone, password, role,id_service) 
        VALUES (?, ?, ?, ?,?, 'medecin')
    ");
    $stmt2->execute([$nom, $email, $telephone, $password_hache]);
}

// Vérifier si l’email d’un médecin existe déjà
function EmailExistMedecin($email) {
    $pdo = bdd();
    $stmt = $pdo->prepare("SELECT id_medecin FROM medecins WHERE email = ?");
    $stmt->execute([$email]);
    return $stmt->rowCount() > 0;
}

// -------------------- FONCTION CONNEXION --------------------
function connexion($email, $mot_de_passe) {
    $pdo = bdd();

    // Récupérer l'utilisateur par email
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
    $stmt->execute([$email]);
    $utilisateur = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$utilisateur) return false; // email introuvable

    // Vérifier le mot de passe
    if (password_verify($mot_de_passe, $utilisateur['password'])) {
        return $utilisateur; // connexion réussie
    }

    return false; // mot de passe incorrect
}

// -------------------- FONCTIONS PATIENTS --------------------

// Ajouter un patient
function ajouterPatient($nom, $date_naissanece, $telephone, $email, $adresse, $num_carnet, $matircule_patient) {
    $pdo = bdd();
    $stmt = $pdo->prepare("
        INSERT INTO patients 
        (id_patient, nom, date_naissanece, telephone, email, adresse, num_carnet, matircule_patient)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->execute([NULL, $nom, $date_naissanece, $telephone, $email, $adresse, $num_carnet, $matircule_patient]);
}

// Mettre à jour un patient
function updatePatient($id_patient, $nom, $date_naissanece, $telephone, $email, $adresse, $num_carnet, $matricule_patient) {
    $pdo = bdd();
    $sql = "UPDATE patients SET
                nom = ?,
                date_naissanece = ?,
                telephone = ?,
                email = ?,
                adresse = ?,
                num_carnet = ?,
                matircule_patient = ?
            WHERE id_patient = ?";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$nom, $date_naissanece, $telephone, $email, $adresse, $num_carnet, $matricule_patient, $id_patient]);
}

// -------------------- FONCTIONS SERVICES --------------------

// Vérifie si le service existe déjà
function ServiceExist($nom_service) {
    $pdo = bdd();
    $stmt = $pdo->prepare("SELECT id_service FROM services WHERE nom_service = ?");
    $stmt->execute([$nom_service]);
    return $stmt->rowCount() > 0;
}

// Ajouter un service
function ajouterService($nom_service) {
    $pdo = bdd();
    $stmt = $pdo->prepare("INSERT INTO services(nom_service) VALUES (?)");
    return $stmt->execute([$nom_service]);
}


// Ajouter Un  utilisateurs 

function ajoutUser($nom,$email,$telephone,$password,$role) {
    $pdo=bdd();

    // Hasher le mot de passe UNE SEULE FOIS ici
    $mot_de_passe = password_hash($password, PASSWORD_DEFAULT);

    $ajout = $pdo->prepare("INSERT INTO users(nom,email,telephone,password,role) VALUES (?,?,?,?,?)");
    return $ajout->execute([$nom,$email,$telephone,$mot_de_passe,$role]);
}

function bloquerUser($id, $motif){
    $pdo = bdd(); // connexion PDO

    $stmt = $pdo->prepare("
        UPDATE users 
        SET statut ='inactif', motif_blocage = ?
        WHERE id = ?
    ");

    return $stmt->execute([$motif, $id]);
}

function debloquerUser($id){
    $pdo = bdd(); // connexion PDO

    $stmt = $pdo->prepare("
        UPDATE users 
        SET statut = 'actif', motif_blocage = NULL
        WHERE id = ?
    ");

    return $stmt->execute([$id]);
}





