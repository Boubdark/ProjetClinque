<?php
require 'bdd.php';

/* ======================
   INSCRIPTION
====================== */
function ajouterUser($nom, $email, $telephone, $mot_de_passe, $role = 'medecin') {
    $pdo = bdd();
    $hash = password_hash($mot_de_passe, PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (nom, email, telephone, password, role)
            VALUES (?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$nom, $email, $telephone, $hash, $role]);
}

function EmailExist($email) {
    $pdo = bdd();
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    return $stmt->rowCount() > 0;
}

/* ======================
   CONNEXION
====================== */
function connexion($email, $mot_de_passe) {
   

    $pdo = bdd();

    // On récupère l'utilisateur et son rôle depuis la table users
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($mot_de_passe, $user['password'])) {
        // Si c'est un médecin, récupérons aussi son id_service depuis la table medecins
        if ($user['role'] === 'medecin') {
            $stmt2 = $pdo->prepare("SELECT id_service, id_medecin, nom FROM medecins WHERE email = ?");
            $stmt2->execute([$email]);
            $medecin = $stmt2->fetch(PDO::FETCH_ASSOC);

            if ($medecin) {
                // On fusionne les infos dans le tableau de retour
                $user['id'] = $medecin['id_medecin'];
                $user['nom'] = $medecin['nom'];
                $user['id_service'] = $medecin['id_service'];
            } else {
                $user['id_service'] = 0; // Pas de service trouvé
            }
        }
        return $user;
    }

    return false;
}




