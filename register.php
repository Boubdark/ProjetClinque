<?php
session_start();
require 'config/traitement.php';
$errors = "";

// Vérifier que l'utilisateur est admin
if (!isset($_SESSION['infoUser']) || $_SESSION['infoUser']['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

if (isset($_POST['submit'])) {
    $nom = trim($_POST['nom']);
    $email = trim($_POST['email']);
    $telephone = trim($_POST['telephone']);
    $password = trim($_POST['password']);
    $role = $_POST['role'] ?? 'medecin'; // par défaut médecin

    if (empty($nom) || empty($email) || empty($telephone) || empty($password)) {
        $errors = "Tous les champs sont obligatoires";
    } else {
        $pdo = bdd();

        // Limiter le nombre d'admins
        if ($role === 'admin') {
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE role = 'admin'");
            $stmt->execute();
            $nbAdmin = $stmt->fetchColumn();
            if ($nbAdmin >= 2) {
                $errors = "Impossible de créer un autre compte admin (limite atteinte)";
            }
        }

        // Vérifier si l'email existe déjà
        if (empty($errors) && EmailExist($email)) {
            $errors = "Cet email existe déjà";
        }

        // Ajouter l'utilisateur
        if (empty($errors)) {
            ajouterUser($nom, $email, $telephone, $password, $role);
            header('Location: admin/AdminDashboard.php'); // Redirection vers le dashboard admin
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Créer un utilisateur - MediCo</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="assets/css/style.min.css">
</head>
<body>
<div class="page-wrapers">
    <div class="page-content dez-login p-t50">
        <div class="login-form relative z-index3">
            <div class="tab-content nav">
                <div id="register" class="tab-pane active text-center">
                    <form class="p-a30 dez-form m-t100" method="post">
                        <h3 class="form-title m-t0">Créer un utilisateur</h3>
                        <div style="margin-bottom: 10px;">
                            <?php if(!empty($errors)) {
                                echo '<div class="alert alert-danger">'. $errors .'</div>';
                            } ?>
                        </div>

                        <div class="form-group">
                            <input name="nom" class="form-control" placeholder="Nom Complet" type="text" value="<?= htmlspecialchars($_POST['nom'] ?? '') ?>" required/>
                        </div>
                        <div class="form-group">
                            <input name="email" class="form-control" placeholder="Email" type="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required/>
                        </div>
                        <div class="form-group">
                            <input name="telephone" class="form-control" placeholder="Téléphone" type="text" value="<?= htmlspecialchars($_POST['telephone'] ?? '') ?>" required/>
                        </div>
                        <div class="form-group">
                            <input name="password" class="form-control" placeholder="Mot de passe" type="password" required/>
                        </div>
                        <div class="form-group">
                            <select name="role" class="form-control" required>
                                <option value="medecin" <?= (($_POST['role'] ?? '') === 'medecin') ? 'selected' : '' ?>>Médecin</option>
                                <option value="admin" <?= (($_POST['role'] ?? '') === 'admin') ? 'selected' : '' ?>>Admin</option>
                            </select>
                        </div>

                        <div class="form-group text-left">
                            <a class="site-button outline gray" href="admin/AdminDashboard.php">Retour</a>
                            <button class="site-button pull-right" name="submit">Créer</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>  
    </div>
</div>
</body>
</html>
