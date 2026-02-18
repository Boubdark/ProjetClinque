<?php
require_once 'config/traitement.php';

$error = "";
$success = "";

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Récupération et trim
    $nom = trim($_POST['nom'] ?? '');
    $telephone = trim($_POST['telephone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $role = trim($_POST['role'] ?? '');

    // ----------------- DEBUG -----------------
    error_log("DEBUG nom: [$nom]");
    error_log("DEBUG telephone: [$telephone]");
    error_log("DEBUG email: [$email]");
    error_log("DEBUG password: [$password]");
    error_log("DEBUG role: [$role]");

    // Vérification champs obligatoires
    if (empty($nom) ||  empty($telephone) || empty($email)  || empty($password) || empty($role))  {
        $error = "Tous les champs sont obligatoires";

        // Affichage debug côté page
        $error .= "<br>DEBUG:" .
            "<br>Nom: '$nom'" .
            "<br>Téléphone: '$telephone'" .
            "<br>Email: '$email'" .
            "<br>Password: '$password'" .
            "<br>Role: '$role'";
    } else {
        // 🔐 Hash du mot de passe avant l'insertion
        $password_hache = password_hash($password, PASSWORD_DEFAULT);

        // Appel à la fonction ajoutUser
        $res = ajoutUser($nom, $email, $telephone, $password_hache, $role);

        if ($res) {
            $success = "Utilisateur ajouté avec succès !";
            // Reset des champs
            $_POST = [];
        } else {
            $error = "Erreur lors de l'ajout de l'utilisateur.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>BM-CONNECT - Ajouter Utilisateur</title>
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

    <!-- Contenu principal -->
    <div class="content-body">
        <div class="container-fluid">

            <div class="row page-titles mx-0">
                <div class="col-sm-6 p-md-0">
                    <div class="welcome-text">
                        <h4>Ajouter Utilisateur</h4>
                    </div>
                </div>
                <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="javascript:void(0)">Utilisateurs</a></li>
                        <li class="breadcrumb-item active"><a href="javascript:void(0)">Ajouter</a></li>
                    </ol>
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
                            <form action="" method="post">

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Nom</label>
                                        <input type="text" class="form-control" name="nom" value="<?= htmlspecialchars($_POST['nom'] ?? '') ?>">
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Téléphone</label>
                                        <input type="text" class="form-control" name="telephone" value="<?= htmlspecialchars($_POST['telephone'] ?? '') ?>">
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Email</label>
                                        <input type="email" class="form-control" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Password</label>
                                        <input type="password" class="form-control" name="password">
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Role</label>
                                        <select class="form-control" name="role">
                                            <option value="">-- Sélectionnez --</option>
                                            <option value="admin" <?= (($_POST['role'] ?? '')=='admin')?'selected':'' ?>>Admin</option>
                                            <option value="medecin" <?= (($_POST['role'] ?? '')=='medecin')?'selected':'' ?>>Medecin</option>
                                            <option value="acceuil" <?= (($_POST['role'] ?? '')=='acceuil')?'selected':'' ?>>Accueil</option>
                                            <option value="caissier" <?= (($_POST['role'] ?? '')=='caissier')?'selected':'' ?>>Caissier</option>
                                        </select> 
                                    </div>
                                </div>

                                <div class="mt-3">
                                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                                    <a href="patients.php" class="btn btn-secondary">Retour</a>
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

<!-- Scripts -->
<script src="vendor/global/global.min.js"></script>
<script src="assets/js/deznav-init.js"></script>
<script src="vendor/bootstrap-select/dist/js/bootstrap-select.min.js"></script>
<script src="assets/js/custom.min.js"></script>

</body>
</html>
