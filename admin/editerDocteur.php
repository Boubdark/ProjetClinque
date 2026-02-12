<?php
require_once 'config/traitement.php';

// Récupération des services pour le select
$services = bdd()->query("SELECT id_service, nom_service FROM services");

$error = "";
$success = "";

// Vérifie qu'un id est fourni
$id = $_GET['id'] ?? null;
if(!$id) {
    die("ID du médecin manquant.");
}

// Récupère le médecin
$stmt = bdd()->prepare("SELECT * FROM medecins WHERE id_medecin = ?");
$stmt->execute([$id]);
$medecin = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$medecin) {
    die("Médecin non trouvé.");
}

// Traitement du formulaire
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'] ?? '';
    $telephone = $_POST['telephone'] ?? '';
    $email = $_POST['email'] ?? '';
    $service_id = $_POST['service_id'] ?? '';
    $date_naissance = $_POST['date_naissance'] ?? '';
    $genre = $_POST['genre'] ?? '';
    $mot_de_passe = $_POST['mot_de_passe'] ?? '';

    if(empty($nom) || empty($telephone) || empty($email) || empty($service_id) || empty($date_naissance) || empty($genre)) {
        $error = "Tous les champs sauf mot de passe et photo sont obligatoires.";
    } else {
        // Gestion de l'image
        if(isset($_FILES['profile']) && $_FILES['profile']['error'] === 0) {
            $img = time().'_'.basename($_FILES['profile']['name']);
            $upload_dir = 'uploads/';
            if(!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
            move_uploaded_file($_FILES['profile']['tmp_name'], $upload_dir.$img);
        } else {
            $img = $medecin['image']; // conserve l'ancienne image
        }

        // Hash mot de passe si fourni, sinon garde l'ancien
        $password_hache = $medecin['mot_de_passe'];
        if(!empty($mot_de_passe)) {
            $password_hache = password_hash($mot_de_passe, PASSWORD_DEFAULT);
        }

        // Update dans la base
        $stmt = bdd()->prepare("UPDATE medecins SET nom=?, telephone=?, email=?, id_service=?, image=?, date_naissance=?, genre=?, mot_de_passe=? WHERE id_medecin=?");
        $stmt->execute([$nom, $telephone, $email, $service_id, $img, $date_naissance, $genre, $password_hache, $id]);

        $success = "Médecin modifié avec succès !";

        // Recharge les données
        $stmt = bdd()->prepare("SELECT * FROM medecins WHERE id_medecin = ?");
        $stmt->execute([$id]);
        $medecin = $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>BM_CONNECT - Modifier Docteur</title>
    <link rel="icon" type="image/png" sizes="16x16" href="images/logo.png">
    <link rel="stylesheet" href="vendor/bootstrap-select/dist/css/bootstrap-select.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div id="main-wrapper">

    <!-- Entête -->
    <?php require_once 'partials/entete.php'; ?>

    <!-- Sidebar -->
    <?php require_once 'partials/sidebar.php'; ?>

    <div class="content-body">
        <div class="container-fluid">

            <div class="row page-titles mx-0">
                <div class="col-sm-6 p-md-0">
                    <div class="welcome-text">
                        <h4>Modifier Docteur</h4>
                    </div>
                </div>
            </div>

            <!-- Messages -->
            <?php if($error): ?>
                <div class="alert alert-danger"><?= $error ?></div>
            <?php endif; ?>
            <?php if($success): ?>
                <div class="alert alert-success"><?= $success ?></div>
            <?php endif; ?>

            <div class="row">
                <div class="col-xl-12 col-xxl-12 col-sm-12">
                    <div class="card">
                        <div class="card-body">
                            <form action="" method="post" enctype="multipart/form-data">

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Nom</label>
                                        <input type="text" class="form-control" name="nom" value="<?= htmlspecialchars($medecin['nom']) ?>">
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Date de naissance</label>
                                        <input type="date" class="form-control" name="date_naissance" value="<?= htmlspecialchars($medecin['date_naissance']) ?>">
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Genre</label>
                                        <select class="form-control" name="genre">
                                            <option value="Masculin" <?= $medecin['genre'] === 'Masculin' ? 'selected' : '' ?>>Masculin</option>
                                            <option value="Feminin" <?= $medecin['genre'] === 'Feminin' ? 'selected' : '' ?>>Feminin</option>
                                        </select>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Service</label>
                                        <select class="form-control" name="service_id">
                                            <?php while($service = $services->fetch(PDO::FETCH_ASSOC)): ?>
                                                <option value="<?= $service['id_service'] ?>" <?= $service['id_service'] == $medecin['id_service'] ? 'selected' : '' ?>>
                                                    <?= htmlspecialchars($service['nom_service']) ?>
                                                </option>
                                            <?php endwhile; ?>
                                        </select>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Photo actuelle</label><br>
                                        <?php if($medecin['profile'] && file_exists('uploads/'.$medecin['profile'])): ?>
                                            <img src="uploads/<?= $medecin['profile'] ?>" alt="Photo" width="80">
                                        <?php else: ?>
                                            <img src="assets/images/default-avatar.png" alt="Pas de photo" width="80">
                                        <?php endif; ?>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Changer la photo</label>
                                        <input type="file" class="form-control" name="profile">
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Email</label>
                                        <input type="email" class="form-control" name="email" value="<?= htmlspecialchars($medecin['email']) ?>">
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Téléphone</label>
                                        <input type="text" class="form-control" name="telephone" value="<?= htmlspecialchars($medecin['telephone']) ?>">
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Mot de passe (laisser vide pour conserver l'actuel)</label>
                                        <input type="password" class="form-control" name="mot_de_passe">
                                    </div>
                                </div>

                                <div class="mt-3">
                                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                                    <a href="AllDoctor.php" class="btn btn-secondary">Retour</a>
                                </div>

                            </form>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Footer -->
    <div class="footer">
        <div class="copyright">
            <p>Copyright © Designed & Developed by <a href="#" target="_blank">DexignZone</a> 2020</p>
        </div>
    </div>

</div>

<script src="vendor/global/global.min.js"></script>
<script src="assets/js/deznav-init.js"></script>
<script src="vendor/bootstrap-select/dist/js/bootstrap-select.min.js"></script>
<script src="assets/js/custom.min.js"></script>

</body>
</html>
