<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require_once 'config/traitement.php';

$error = "";
$success = "";

// Vérifier si admin
if (!isset($_SESSION['infoUser']) || $_SESSION['infoUser']['role'] !== 'admin') {
    header('Location: ../index.php');
    exit;
}

// Récupérer tous les utilisateurs
$users = bdd()->query("SELECT * FROM users")->fetchAll(PDO::FETCH_ASSOC);

// Gestion Bloquer / Activer
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_user = $_POST['id_user'] ?? null;
    $action = $_POST['action'] ?? null;
    $motif = $_POST['motif'] ?? '';

    if ($id_user && $action) {
        if ($action === 'bloquer') {
            if (!$motif) {
                $error = "Veuillez préciser le motif du blocage.";
            } else {
                bloquerUser($id_user, $motif);
                $success = "Utilisateur bloqué avec succès !";
            }
        } elseif ($action === 'debloquer') {
            debloquerUser($id_user);
            $success = "Utilisateur activé avec succès !";
        }

        // Recharger la liste après modification
        $users = bdd()->query("SELECT * FROM users")->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des Utilisateurs</title>
    <link rel="stylesheet" href="vendor/bootstrap-select/dist/css/bootstrap-select.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div id="main-wrapper">

    <!-- Topbar -->
    <?php require_once 'partials/entete.php'; ?>

    <!-- Sidebar -->
    <?php require_once 'partials/sidebar.php'; ?>

    <!-- Contenu principal -->
    <div class="content-body">
        <div class="container-fluid">

            <div class="row page-titles mx-0">
                <div class="col-sm-6 p-md-0">
                    <div class="welcome-text">
                        <h4>Liste des Utilisateurs</h4>
                    </div>
                </div>
                <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="AdminDashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item active"><a href="#">Utilisateurs</a></li>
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
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <a href="ajoutUtilisateurs.php" class="btn btn-primary mb-3">Ajouter un Utilisateur</a>

                            <div class="table-responsive">
                                <table class="table table-bordered table-striped">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>Nom</th>
                                            <th>Email</th>
                                            <th>Téléphone</th>
                                            <th>Role</th>
                                            <th>Statut</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if(count($users) > 0): ?>
                                            <?php foreach($users as $user): ?>
                                                <tr>
                                                    <td><?= htmlspecialchars($user['nom']) ?></td>
                                                    <td><?= htmlspecialchars($user['email']) ?></td>
                                                    <td><?= htmlspecialchars($user['telephone']) ?></td>
                                                    <td><?= htmlspecialchars($user['role']) ?></td>
                                                    <td>
                                                        <?php if($user['statut'] === 'actif'): ?>
                                                            <span class="badge bg-success">Actif</span>
                                                        <?php else: ?>
                                                            <span class="badge bg-danger">Bloqué</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <?php if($user['statut'] === 'actif'): ?>
                                                            <!-- Formulaire Bloquer -->
                                                            <form method="post" style="display:inline-block;">
                                                                <input type="hidden" name="id_user" value="<?= $user['id'] ?>">
                                                                <input type="hidden" name="action" value="bloquer">
                                                                <input type="text" name="motif" placeholder="Motif..." class="form-control form-control-sm mb-1" required>
                                                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Voulez-vous vraiment bloquer cet utilisateur ?')">Bloquer</button>
                                                            </form>
                                                        <?php else: ?>
                                                            <!-- Formulaire Activer -->
                                                            <form method="post" style="display:inline-block;">
                                                                <input type="hidden" name="id_user" value="<?= $user['id'] ?>">
                                                                <input type="hidden" name="action" value="debloquer">
                                                                <button type="submit" class="btn btn-success btn-sm" onclick="return confirm('Voulez-vous activer cet utilisateur ?')">Activer</button>
                                                            </form>
                                                        <?php endif; ?>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <tr>
                                                <td colspan="6" class="text-center">Aucun utilisateur trouvé</td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Footer -->
    <div class="footer">
        <div class="copyright">
            <p>Copyright © Produit & Développé par <a href="#" target="_blank">GroupDev</a> 2026</p>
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
