<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Rechercher un patient - Clinique</title>
    <link rel="icon" type="image/png" sizes="16x16" href="images/favicon.png">
    <link rel="stylesheet" href="vendor/bootstrap-select/dist/css/bootstrap-select.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <div id="main-wrapper">
        <!-- Header -->
        <?php require_once 'partials/entete.php'; ?>
        <?php require_once 'partials/sidebar.php'; ?>

        <!-- Content body start -->
        <div class="content-body">
            <div class="container-fluid">
                
                <!-- Titre et fil d'ariane -->
                <div class="row page-titles mx-0">
                    <div class="col-sm-6 p-md-0">
                        <div class="welcome-text">
                            <h4>Rechercher un patient</h4>
                        </div>
                    </div>
                    <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="javascript:void(0)">Dashboard</a></li>
                            <li class="breadcrumb-item active"><a href="javascript:void(0)">Recherche</a></li>
                        </ol>
                    </div>
                </div>

                <!-- Formulaire de recherche -->
                <div class="row mb-4">
                    <div class="col-xl-12 col-lg-12">
                        <div class="card">
                            <div class="card-body">
                                <form method="GET" action="">
                                    <div class="form-row align-items-center">
                                        <div class="col-sm-4 my-1">
                                            <input type="text" name="nom" class="form-control" placeholder="Nom du patient">
                                        </div>
                                        <div class="col-sm-4 my-1">
                                            <input type="text" name="prenom" class="form-control" placeholder="Prénom du patient">
                                        </div>
                                        <div class="col-sm-2 my-1">
                                            <select name="service" class="form-control">
                                                <option value="">Tous les services</option>
                                                <option value="cardiologie">Cardiologie</option>
                                                <option value="pediatrie">Pédiatrie</option>
                                                <option value="gynecologie">Gynécologie</option>
                                                <!-- Ajouter d'autres services -->
                                            </select>
                                        </div>
                                        <div class="col-sm-2 my-1">
                                            <button type="submit" class="btn btn-primary btn-block">Rechercher</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Résultats de recherche -->
                <div class="row">
                    <?php
                    // Exemple PHP pour récupérer les patients depuis la base
                    // $nom = $_GET['nom'] ?? '';
                    // $prenom = $_GET['prenom'] ?? '';
                    // $service = $_GET['service'] ?? '';

                    // $sql = "SELECT * FROM patients WHERE 1";
                    // if($nom) $sql .= " AND nom LIKE '%$nom%'";
                    // if($prenom) $sql .= " AND prenom LIKE '%$prenom%'";
                    // if($service) $sql .= " AND service='$service'";

                    // $result = $conn->query($sql);
                    // while($patient = $result->fetch_assoc()) {
                    ?>
                        <!-- Exemple de carte patient -->
                        <div class="col-xl-4 col-lg-4 col-md-6">
                            <div class="card">
                               
                            </div>
                        </div>
                    <?php
                    // }
                    ?>
                </div>
            </div>
        </div>
        <!-- Content body end -->

        <div class="footer">
            <div class="copyright">
                <p>Copyright © 2026 Clinique</p>
            </div>
        </div>
    </div>

    <script src="vendor/global/global.min.js"></script>
    <script src="assets/js/deznav-init.js"></script>
    <script src="vendor/bootstrap-select/dist/js/bootstrap-select.min.js"></script>
    <script src="assets/js/custom.min.js"></script>
</body>
</html>
