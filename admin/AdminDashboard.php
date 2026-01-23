<?php
// Pour l'instant, données statiques pour éviter les erreurs de base de données
$patients = 50;
$factures = 25;
$revenu = '12 500 €';
$rendezvous = 10;
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Dashboard Clinique</title>
    <link rel="icon" type="image/png" sizes="16x16" href="images/favicon.png">
    
    <!-- CSS Medico -->
    <link rel="stylesheet" href="vendor/bootstrap-select/dist/css/bootstrap-select.min.css">
    <link rel="stylesheet" href="vendor/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="vendor/simple-line-icons/css/simple-line-icons.css">
    <link rel="stylesheet" href="vendor/materialdesignicons/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
<div id="main-wrapper">

    <!-- Entête -->
    <?php require_once 'partials/entete.php'; ?>

    <!-- Sidebar -->
    <?php require_once 'partials/sidebar.php'; ?>

    <!-- Contenu -->
    <div class="content-body">
        <div class="container-fluid">

            <!-- Statistiques principales -->
            <div class="row">
                <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6">
                    <div class="widget-stat card">
                        <div class="card-body">
                            <div class="media ai-icon">
                                <span class="mr-3"><i class="fa fa-user fa-2x"></i></span>
                                <div class="media-body">
                                    <p class="mb-1">Patients</p>
                                    <h4 class="mb-0"><?= $patients ?></h4>
                                    <span class="badge badge-primary">+5%</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6">
                    <div class="widget-stat card">
                        <div class="card-body">
                            <div class="media ai-icon">
                                <span class="mr-3"><i class="fa fa-file-text fa-2x"></i></span>
                                <div class="media-body">
                                    <p class="mb-1">Factures</p>
                                    <h4 class="mb-0"><?= $factures ?></h4>
                                    <span class="badge badge-warning">+2%</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6">
                    <div class="widget-stat card">
                        <div class="card-body">
                            <div class="media ai-icon">
                                <span class="mr-3"><i class="fa fa-dollar fa-2x"></i></span>
                                <div class="media-body">
                                    <p class="mb-1">Revenu</p>
                                    <h4 class="mb-0"><?= $revenu ?></h4>
                                    <span class="badge badge-success">+8%</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6">
                    <div class="widget-stat card">
                        <div class="card-body">
                            <div class="media ai-icon">
                                <span class="mr-3"><i class="fa fa-calendar fa-2x"></i></span>
                                <div class="media-body">
                                    <p class="mb-1">Rendez-vous</p>
                                    <h4 class="mb-0"><?= $rendezvous ?></h4>
                                    <span class="badge badge-danger">-1%</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Profil médecin et activité visiteurs -->
            <div class="row mt-4">
                <!-- Profil médecin -->
                <div class="col-xl-4 col-lg-4 col-md-12 col-sm-12">
                    <div class="card">
                        <div class="card-body text-center">
                            <img src="images/profile/profile.png" width="100" class="img-fluid rounded-circle" alt="">
                            <h3 class="mt-3 mb-1">Dr. Deangelo Sena</h3>
                            <p class="text-muted">Médecin senior</p>
                            <a class="btn btn-outline-primary mt-2" href="#">Suivre</a>
                        </div>
                        <div class="card-footer text-center">
                            <div class="row">
                                <div class="col-4 border-right">
                                    <h5 class="mb-0">150</h5><small>Followers</small>
                                </div>
                                <div class="col-4 border-right">
                                    <h5 class="mb-0">140</h5><small>Consultations</small>
                                </div>
                                <div class="col-4">
                                    <h5 class="mb-0">45</h5><small>Évaluations</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Activité visiteurs -->
                <div class="col-xl-8 col-lg-8 col-md-12 col-sm-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Activité des visiteurs</h4>
                        </div>
                        <div class="card-body">
                            <canvas id="activityChart"></canvas>
                        </div>
                    </div>
                </div>
                <!-- Après la section Activité visiteurs, dans content-body -->
<div class="row mt-4">

    <!-- Liste des docteurs -->
    <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12">
        <div class="card">
            <div class="card-header">
                <h4>Liste des docteurs</h4>
            </div>
            <ul class="list-group list-group-flush">
                <li class="list-group-item">Dr. James Logan - Dentiste</li>
                <li class="list-group-item">Dr. Muhammad Clay - Médecin généraliste</li>
                <li class="list-group-item">Dr. Jacob Tucker - Dentiste</li>
                <li class="list-group-item">Dr. Harry Parker - Médecin généraliste</li>
            </ul>
        </div>
    </div>

    <!-- Derniers paiements -->
    <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12">
        <div class="card">
            <div class="card-header"><h4>Derniers paiements</h4></div>
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Patient</th>
                            <th>Date</th>
                            <th>Montant</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr><td>John Doe</td><td>23/01/2026</td><td>120 €</td><td>Payé</td></tr>
                        <tr><td>Anna Smith</td><td>22/01/2026</td><td>250 €</td><td>En attente</td></tr>
                        <tr><td>Mark Lee</td><td>21/01/2026</td><td>180 €</td><td>Payé</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<!-- Rendez-vous du jour -->
<div class="row mt-4">
    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
        <div class="card">
            <div class="card-header">
                <h4>Rendez-vous du jour</h4>
            </div>
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    <li class="list-group-item">08:30 - John Doe - Consultation générale</li>
                    <li class="list-group-item">09:00 - Anna Smith - Suivi pédiatrie</li>
                    <li class="list-group-item">10:15 - Mark Lee - Dentiste</li>
                    <li class="list-group-item">11:00 - Sarah Parker - Consultation générale</li>
                </ul>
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
            <p>© 2026 Clinique. Tous droits réservés.</p>
        </div>
    </div>

</div>

<!-- Scripts -->
<script src="vendor/global/global.min.js"></script>
<script src="vendor/bootstrap-select/dist/js/bootstrap-select.min.js"></script>
<script src="assets/js/deznav-init.js"></script>
<script src="assets/js/custom.min.js"></script>
<script src="vendor/chart.js/Chart.bundle.min.js"></script>

<script>
const ctx = document.getElementById('activityChart').getContext('2d');
const activityChart = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi'],
        datasets: [{
            label: 'Visites',
            data: [5, 8, 6, 10, 4],
            backgroundColor: 'rgba(54, 162, 235, 0.6)',
            borderColor: 'rgba(54, 162, 235, 1)',
            borderWidth: 1
        }]
    },
    options: { scales: { y: { beginAtZero: true } }, responsive: true }
});
</script>

</body>
</html>
