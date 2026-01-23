<?php 

    require 'config/bdd.php';

    // Stocker les informations d'un utilisateur dans la base de donnée à l'inscription
    function inscription($nom,$email,$telephone,$password) {
        $pdo=bdd();
        $insertion=$pdo->PREPARE("INSERT INTO users(nom,email,telephone,password) VALUES (?,?,?,?)");
        $insertion->execute(array($nom,$email,$telephone,sha1($password))); 

        return true;
    }

    // Vérifier si l'email existe
    function EmailExist($email)
    {
        $pdo=bdd();
        $resul=$pdo->PREPARE("SELECT id FROM users WHERE email=?");
        $resul->execute(array($email));
        if ($resul->rowCount()<=0) {
            return false;
        }
        else {
            return true;
        }
    }

   function connexion($email, $password){
    $pdo = bdd();

    $stmt = $pdo->prepare(
        "SELECT * FROM users WHERE email = ? AND password = ? LIMIT 1"
    );
    $stmt->execute([
        $email,
        sha1($password)
    ]);

    return $stmt->fetch(PDO::FETCH_ASSOC);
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


