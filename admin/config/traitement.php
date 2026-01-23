<?php

    require_once 'bdd.php'; // inclut la connexion PDO

// Fonction pour ajouter un médecin
function ajouterMedecin($nom, $telephone, $email, $service_id, $img, $date_naissance, $genre, $mot_de_passe) {
    $pdo = bdd();
    $stmt = $pdo->prepare("INSERT INTO medecins 
        (nom, telephone, email, id_service, image, date_naissance, genre, mot_de_passe) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    
    // Hash du mot de passe pour la sécurité
    $password_hache = password_hash($mot_de_passe, PASSWORD_DEFAULT);

    $stmt->execute([$nom, $telephone, $email, $service_id, $img, $date_naissance, $genre, $password_hache]);
}


// Fonction pour ajouter un patient
function ajouterPatient($nom, $date_naissanece, $telephone, $email, $adresse, $num_carnet, $matircule_patient) {
    // Connexion à la base
    $pdo = bdd();

    // Préparation de la requête
    $stmt = $pdo->prepare("
        INSERT INTO patients 
        (id_patient, nom, date_naissanece, telephone, email, adresse, num_carnet, matircule_patient)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
    ");

    // Exécution avec les valeurs
    // id_paiement = NULL par défaut (pas encore défini)
    $stmt->execute([
        NULL,
        $nom,
        $date_naissanece,
        $telephone,
        $email,
        $adresse,
        $num_carnet,
        $matircule_patient
    ]);
}

// Mettre à jour un patient
function updatePatient(
    $id_patient,
    $nom,
    $date_naissanece,
    $telephone,
    $email,
    $adresse,
    $num_carnet,
    $matricule_patient
) {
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

    return $stmt->execute([
        $nom,
        $date_naissanece,
        $telephone,
        $email,
        $adresse,
        $num_carnet,
        $matricule_patient,
        $id_patient
    ]);
}

function supprimerMedecin($id_medecin) {
    $bdd = bdd();

    // Récupérer l’image pour la supprimer du dossier uploads
    $stmt = $bdd->prepare("SELECT image FROM medecins WHERE id_medecin = ?");
    $stmt->execute([$id_medecin]);
    $medecin = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($medecin && !empty($medecin['image'])) {
        $chemin = __DIR__ . '/../uploads/' . $medecin['image'];
        if (file_exists($chemin)) {
            unlink($chemin); // supprimer le fichier image
        }
    }

    // Supprimer le médecin
    $stmt = $bdd->prepare("DELETE FROM medecins WHERE id_medecin = ?");
    return $stmt->execute([$id_medecin]);
}


