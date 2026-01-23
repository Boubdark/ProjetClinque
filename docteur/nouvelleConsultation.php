<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Nouvelle Consultation - Clinique</title>
    <link rel="icon" type="image/png" sizes="16x16" href="images/favicon.png">
    <link rel="stylesheet" href="vendor/bootstrap-select/dist/css/bootstrap-select.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <div id="main-wrapper">
        <!-- Header -->
        <div class="header">
            <div class="header-content">
                <nav class="navbar navbar-expand">
                    <div class="collapse navbar-collapse justify-content-between">
                        <div class="header-left">
                            <div class="search_bar dropdown">
                                <span class="search_icon p-3 c-pointer" data-toggle="dropdown">
                                    <i class="mdi mdi-magnify"></i>
                                </span>
                                <div class="dropdown-menu p-0 m-0">
                                    <form>
                                        <input class="form-control" type="search" placeholder="Search" aria-label="Search">
                                    </form>
                                </div>
                            </div>
                        </div>
                        <ul class="navbar-nav header-right">
                            <li class="nav-item dropdown header-profile">
                                <a class="nav-link" href="#" role="button" data-toggle="dropdown">
                                    <img src="images/profile/pic1.jpg" width="20" alt=""/>
                                </a>
                                <div class="dropdown-menu dropdown-menu-right">
                                    <a href="app-profile.html" class="dropdown-item ai-icon">Profile</a>
                                    <a href="page-login.html" class="dropdown-item ai-icon">Logout</a>
                                </div>
                            </li>
                        </ul>
                    </div>
                </nav>
            </div>
        </div>

        <?php require_once 'partials/entete.php'; ?>
        <?php require_once 'partials/sidebar.php'; ?>

        <!-- Content body start -->
        <div class="content-body">
            <div class="container-fluid">
                <div class="row page-titles mx-0">
                    <div class="col-sm-6 p-md-0">
                        <div class="welcome-text">
                            <h4>Nouvelle Consultation</h4>
                        </div>
                    </div>
                    <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="javascript:void(0)">Dashboard</a></li>
                            <li class="breadcrumb-item active"><a href="javascript:void(0)">Nouvelle Consultation</a></li>
                        </ol>
                    </div>
                </div>

                <div class="row justify-content-center">
                    <div class="col-xl-8 col-lg-10 col-md-12">
                        <div class="card">
                            <div class="card-header bg-primary text-white">
                                <h4 class="mb-0">Formulaire de consultation</h4>
                            </div>
                            <div class="card-body">
                                <form action="traiter_consultation.php" method="POST">
                                    <div class="form-group">
                                        <label>Patient</label>
                                        <select name="patient" class="form-control" required>
                                            <option value="">-- Sélectionnez un patient --</option>
                                            <option value="1">Alexander</option>
                                            <option value="2">Elizabeth</option>
                                            <option value="3">Amelia</option>
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label>Date de consultation</label>
                                        <input type="date" name="date_consultation" class="form-control" required>
                                    </div>

                                    <div class="form-group">
                                        <label>Service</label>
                                        <select name="service" class="form-control" required>
                                            <option value="">-- Sélectionnez un service --</option>
                                            <option value="medecine">Médecine Générale</option>
                                            <option value="pediatrie">Pédiatrie</option>
                                            <option value="gynecologie">Gynécologie</option>
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label>Motif de consultation</label>
                                        <textarea name="motif" class="form-control" rows="3" placeholder="Décrire le motif..." required></textarea>
                                    </div>

                                    <div class="form-group">
                                        <label>Observations</label>
                                        <textarea name="observations" class="form-control" rows="3" placeholder="Observations du médecin"></textarea>
                                    </div>

                                    <div class="text-center mt-4">
                                        <button type="submit" class="btn btn-primary btn-lg btn-block">
                                            Enregistrer la consultation
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
        <!-- Content body end -->

        <!-- Footer -->
        <div class="footer">
            <div class="copyright">
                <p>Copyright © Designed & Developed by <a href="#" target="_blank">DexignZone</a> 2026</p>
            </div>
        </div>

    </div>
    <!-- Main wrapper end -->

    <!-- Scripts -->
    <script src="vendor/global/global.min.js"></script>
    <script src="assets/js/deznav-init.js"></script>
    <script src="vendor/bootstrap-select/dist/js/bootstrap-select.min.js"></script>
    <script src="assets/js/custom.min.js"></script>
</body>
</html>
