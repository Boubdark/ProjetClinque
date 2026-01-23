<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Activité du Service - Clinique</title>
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
                            <h4>Activité du Service</h4>
                        </div>
                    </div>
                    <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="javascript:void(0)">Dashboard</a></li>
                            <li class="breadcrumb-item active"><a href="javascript:void(0)">Activité du Service</a></li>
                        </ol>
                    </div>
                </div>

                <!-- Tableau des activités -->
                <div class="row">
                    <div class="col-xl-12">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title mb-4">Résumé des activités</h4>
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered">
                                        <thead>
                                            <tr>
                                                <th>Date & Heure</th>
                                                <th>Patient</th>
                                                <th>Action</th>
                                                <th>Réalisé par</th>
                                                <th>Statut</th>
                                                <th>Détails</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>22/01/2026 09:00</td>
                                                <td>Alexander</td>
                                                <td>Consultation</td>
                                                <td>Dr. Martin</td>
                                                <td><span class="badge badge-success">Terminé</span></td>
                                                <td><button class="btn btn-primary btn-sm">Voir</button></td>
                                            </tr>
                                            <tr>
                                                <td>22/01/2026 09:30</td>
                                                <td>Elizabeth</td>
                                                <td>Prise de sang</td>
                                                <td>Infirmière Anna</td>
                                                <td><span class="badge badge-warning">En cours</span></td>
                                                <td><button class="btn btn-primary btn-sm">Voir</button></td>
                                            </tr>
                                            <tr>
                                                <td>22/01/2026 10:00</td>
                                                <td>Amelia</td>
                                                <td>Ordonnance</td>
                                                <td>Dr. Robin</td>
                                                <td><span class="badge badge-success">Terminé</span></td>
                                                <td><button class="btn btn-primary btn-sm">Voir</button></td>
                                            </tr>
                                            <tr>
                                                <td>22/01/2026 10:30</td>
                                                <td>Sebastian</td>
                                                <td>Échographie</td>
                                                <td>Dr. Martin</td>
                                                <td><span class="badge badge-warning">En attente</span></td>
                                                <td><button class="btn btn-primary btn-sm">Voir</button></td>
                                            </tr>
                                            <!-- Ajoutez d'autres activités ici -->
                                        </tbody>
                                    </table>
                                </div>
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
