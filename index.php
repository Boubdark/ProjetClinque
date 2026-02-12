<?php
session_start();
require 'config/traitement.php';

$errors = '';
if(isset($_POST['submit'])){
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if(empty($email) || empty($password)){
        $errors = "Tous les champs sont obligatoires";
    } else {
        $user = connexion($email, $password);

        if($user === false){
            $errors = "Email ou mot de passe incorrect";
        } elseif ($user['statut'] !== 'actif') {
            // Utilisateur bloqué
            $errors = "Votre compte est bloqué. Veuillez contacter l'administrateur.";
        } else {
            // Stocke la session
            $_SESSION['infoUser'] = [
                'id' => $user['id'],
                'nom' => $user['nom'],
                'email' => $user['email'],
                'role' => strtolower($user['role']), // minuscule
                // Récupération directe de l'id_service depuis users
                'id_service' => $user['id_service'] ?? null
            ];

            // Redirection selon rôle
            switch(strtolower($user['role'])){
                case 'admin':
                    header("Location: /ProjetClinique/admin/AdminDashboard.php");
                    break;
                case 'medecin':
                    header("Location: /ProjetClinique/docteur/doctorDashboard.php");
                    break;
                case 'acceuil':
                    header("Location: /ProjetClinique/acceuil/index.php");
                    break;
                case 'caissier':
                    header("Location: /ProjetClinique/caissier/index.php");
                    break;
                default:
                    $errors = "Rôle inconnu";
            }
            exit;
        }
    }
}



?>



<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>MediCo. - Connexion</title>
    <link rel="icon" href="images/favicon.ico" type="image/x-icon" />
    <link rel="stylesheet" type="text/css" href="assets/css/plugins.css">
    <link rel="stylesheet" type="text/css" href="assets/css/style.min.css">
    <link rel="stylesheet" type="text/css" href="assets/plugins/scroll/scrollbar.css">
    <link class="skin" rel="stylesheet" type="text/css" href="assets/css/skin/skin-1.css">
    <link rel="stylesheet" type="text/css" href="assets/css/templete.min.css">
</head>
<body id="bg" class="no-boxed">
<div class="page-wrapers">
    <div class="page-content dez-login p-t50 overlay-black-dark bg-img-fix" style="background-image:url(images/background/bg3.jpg);">
        <div class="login-form relative z-index3 ">
            <div class="tab-content nav">
                <div id="login" class="tab-pane active text-center">
                    <form class="p-a30 dez-form m-t100" method="post">
                        <div>
                            <?php if (!empty($errors)) : ?>
                                <div class="alert alert-danger"><?= htmlspecialchars($errors) ?></div>
                            <?php endif; ?>
                        </div>

                        <h3 class="form-title m-t0">Connexion</h3>
                        <div class="dez-separator-outer m-b5">
                            <div class="dez-separator bg-primary style-liner"></div>
                        </div>
                        <p>Entrer votre email et mot de passe</p>

                        <div class="form-group">
                            <input name="email" class="form-control" placeholder="Email" type="email" required/>
                        </div>
                        <div class="form-group">
                            <input name="password" class="form-control" placeholder="Mot de passe" type="password" required/>
                        </div>
                        <div class="form-group text-left">
                            <button class="site-button dz-xs-flex" name="submit">Se connecter</button>
                        </div>

                        <div class="form-group text-left pass-check">
                            <label>
                                <input id="check1" type="checkbox">
                                <label for="check1">Se souvenir de moi</label>
                            </label>
                            <a data-toggle="tab" href="#forgot-password" class="m-l15">
                                <i class="fa fa-unlock-alt"></i> Mot de passe oublié
                            </a> 
                        </div>
                    </form>
                </div>
            </div>
        </div>  
    </div>
</div>

<script src="assets/js/jquery.min.js"></script>
<script src="assets/plugins/bootstrap/js/popper.min.js"></script>
<script src="assets/plugins/bootstrap/js/bootstrap.min.js"></script>
<script src="assets/plugins/bootstrap-select/bootstrap-select.min.js"></script>
<script src="assets/plugins/bootstrap-touchspin/jquery.bootstrap-touchspin.js"></script>
<script src="assets/plugins/magnific-popup/magnific-popup.js"></script>
<script src="assets/plugins/counter/waypoints-min.js"></script>
<script src="assets/plugins/counter/counterup.min.js"></script>
<script src="assets/plugins/imagesloaded/imagesloaded.js"></script>
<script src="assets/plugins/masonry/masonry-3.1.4.js"></script>
<script src="assets/plugins/masonry/masonry.filter.js"></script>
<script src="assets/plugins/owl-carousel/owl.carousel.js"></script>
<script src="assets/js/custom.min.js"></script>
<script src="assets/js/dz.carousel.min.js"></script>
<script src="assets/js/dz.ajax.js"></script>
<script src="assets/plugins/switcher/js/switcher.min.js"></script>
</body>
</html>
