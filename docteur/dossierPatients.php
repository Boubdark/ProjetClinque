<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Dossier Patient - Clinique</title>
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
                            <h4>Dossier Patient</h4>
                        </div>
                    </div>
                    <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="javascript:void(0)">Dashboard</a></li>
                            <li class="breadcrumb-item active"><a href="javascript:void(0)">Dossier Patient</a></li>
                        </ol>
                    </div>
                </div>

                <!-- Profil du patient -->
                <div class="row">
                    <div class="col-lg-4">
                       

                        <div class="card">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0">Informations complémentaires</h5>
                            </div>
                            
                        </div>
                    </div>

                    <!-- Historique des consultations -->
                    <div class="col-lg-8">
                        <div class="card">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0">Historique des consultations</h5>
                            </div>
                           
                        </div>

                        <!-- Prescriptions -->
                        <div class="card">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0">Prescriptions</h5>
                            </div>
                            <div class="card-body">
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item">
                                        <strong>15/01/2026:</strong> Paracétamol 500mg, 3 fois/jour pendant 5 jours
                                    </li>
                                    <li class="list-group-item">
                                        <strong>20/01/2026:</strong> Vitamines, 1 comprimé/jour pendant 30 jours
                                    </li>
                                    <!-- Autres prescriptions -->
                                </ul>
                            </div>
                        </div>

                        <!-- Observations / Notes -->
                        <div class="card">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0">Observations / Notes</h5>
                            </div>
                            <div class="card-body">
                                <p>Le patient présente une bonne évolution. Contrôle recommandé dans 6 mois pour suivi général.</p>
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
