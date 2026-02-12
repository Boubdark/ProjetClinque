

<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Dashboard Docteur - BM_CONNECT</title>
    <link rel="icon" type="image/png" sizes="16x16" href="images/logo.png">
    <link rel="stylesheet" href="vendor/jqvmap/css/jqvmap.min.css">
	<link rel="stylesheet" href="vendor/chartist/css/chartist.min.css">
	<link rel="stylesheet" href= "vendor/bootstrap-select/dist/css/bootstrap-select.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

        <?php require_once 'partials/entete.php'; ?>
        <!-- Sidebar -->
        <?php require_once 'partials/sidebar.php'; ?>

        <!-- Content body -->
        <div class="content-body">
            <div class="container-fluid">
                <div class="row">
					<!-- Patients -->
					<div class="col-xl-3 col-lg-3 col-md-6">
						<div class="widget-stat card">
							<div class="card-body">
								<div class="media ai-icon">
									<span class="mr-3">
										<svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-user">
											<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
											<circle cx="12" cy="7" r="4"></circle>
										</svg>
									</span>
									<div class="media-body">
										<p class="mb-1">Patients Aujourd'hui</p>
										<h4 class="mb-0">120</h4>
										<span class="badge badge-primary">+5%</span>
									</div>
								</div>
							</div>
						</div>
                    </div>

                    <!-- Rendez-vous -->
                    <div class="col-xl-3 col-lg-3 col-md-6">
                        <div class="widget-stat card">
							<div class="card-body">
								<div class="media ai-icon">
									<span class="mr-3">
										<svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-calendar">
											<rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
											<line x1="16" y1="2" x2="16" y2="6"></line>
											<line x1="8" y1="2" x2="8" y2="6"></line>
											<line x1="3" y1="10" x2="21" y2="10"></line>
										</svg>
									</span>
									<div class="media-body">
										<p class="mb-1">Rendez-vous</p>
										<h4 class="mb-0">15</h4>
										<span class="badge badge-warning">-2%</span>
									</div>
								</div>
							</div>
						</div>
                    </div>

                    <!-- Revenus -->
                    

                    <!-- Urgences -->
                    <div class="col-xl-3 col-lg-3 col-md-6">
                        <div class="widget-stat card">
							<div class="card-body">
								<div class="media ai-icon">
									<span class="mr-3">
										<svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-activity">
											<polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline>
										</svg>
									</span>
									<div class="media-body">
										<p class="mb-1">Urgences / Hospitalisations</p>
										<h4 class="mb-0">3</h4>
										<span class="badge badge-success">+1%</span>
									</div>
								</div>
							</div>
						</div>
                    </div>
                </div>

                <!-- Profil + Graphiques -->
                <div class="row">
					<!-- Profil médecin -->
					<div class="col-xl-4 col-lg-4 col-md-12">
						<div class="card">
                            <div class="card-body">
                                <div class="text-center">
                                    <div class="profile-photo">
										<img src="images/profile/profile.png" width="100" class="img-fluid rounded-circle" alt="">
									</div>
                                    <h3 class="mt-4 mb-1">Dr. CONDE BOUBACAR</h3>
                                    <p class="text-muted">CHIRURGIE</p>
									<a class="btn btn-outline-primary btn-rounded mt-3 pl-5 pr-5" href="javascript:void()">Voir Planning</a>
                                </div>
                            </div>
                            <div class="card-footer pt-0 pb-0 text-center">
                                <div class="row">
									<div class="col-4 pt-3 pb-3 border-right">
										<h3 class="mb-1">150</h3><span>Patients</span>
									</div>
									<div class="col-4 pt-3 pb-3 border-right">
										<h3 class="mb-1">15</h3><span>Consultations</span>
									</div>
									<div class="col-4 pt-3 pb-3">
										<h3 class="mb-1">45</h3><span>Notes</span>
                                    </div>
                                </div>
                            </div>
                        </div>
					</div>

					<!-- Graphiques patients -->
					<div class="col-xl-8 col-lg-8 col-md-12">
                        <div id="patient-activity" class="card">
                            <div class="card-header">
                                <h4 class="card-title">Activités Patients</h4>
                                <div class="card-action">
                                    <ul class="nav nav-tabs" role="tablist">
                                        <li class="nav-item"><a class="nav-link active" data-toggle="tab" href="#day" role="tab">Day</a></li>
                                        <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#week" role="tab">Week</a></li>
                                        <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#month" role="tab">Month</a></li>
                                        <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#year" role="tab">Year</a></li>
                                    </ul>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="tab-content mt-5">
                                    <div class="tab-pane fade show active" id="day" role="tabpanel">
                                        <canvas id="activityChart" class="chartjs"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Timeline + Patients -->
                <div class="row">
					
					<!-- Patients -->
					<div class="col-xl-8 col-lg-8 col-md-12">
						<div class="card">
                            <div class="card-header"><h4 class="card-title">Mes Patients</h4></div>
                            <div class="card-body">
                                <ul class="list-group list-group-flush">
									<li class="list-group-item d-flex align-items-center">
										<img class="rounded-sm" alt="image" width="50" src="images/avatar/1.jpg">
										<div class="col pr-1 ml-2">
											<h5 class="mb-1">DIALLO FATOUMATA</h5>
											<small class="d-block">CHIRURGIE</small>
										</div>
									</li>
									<li class="list-group-item d-flex align-items-center">
										<img class="rounded-sm" alt="image" width="50" src="images/avatar/2.jpg">
										<div class="col pr-1 ml-2">
											<h5 class="mb-1">Ousmane Diallo</h5>
											<small class="d-block">CHIRURGIE</small>
										</div>
									</li>
								</ul>
                            </div>
                        </div>
					</div>
				</div>

                <!-- Tableau rendez-vous récents -->
                <div class="row">
					<div class="col-xl-12 col-lg-12 col-md-12">
                        <div class="card">
                            <div class="card-header"><h4 class="card-title">Rendez-vous récents</h4></div>
                            <div class="card-body">
                                <div class="table-responsive recentOrderTable">
                                    <table class="table verticle-middle table-responsive-md">
                                        <thead>
                                            <tr>
                                                <th scope="col">Patient</th>
                                                <th scope="col">Heure</th>
                                                <th scope="col">Statut</th>
                                                <th scope="col">Notes</th>
                                                <th scope="col"></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>Mr. Bobby</td>
                                                <td>09:00</td>
                                                <td><span class="badge badge-primary">Checkin</span></td>
                                                <td>Contrôle général</td>
                                                <td>
                                                    <div class="dropdown custom-dropdown mb-0">
                                                        <div data-toggle="dropdown"><i class="fa fa-ellipsis-v"></i></div>
                                                        <div class="dropdown-menu dropdown-menu-right">
                                                            <a class="dropdown-item" href="#">Détails</a>
                                                            <a class="dropdown-item text-danger" href="#">Annuler</a>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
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
                <p>Copyright © Designed & Developed by <a href="#" target="_blank">DexignZone</a> 2026</p>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <!-- Scripts -->
<script src="vendor/global/global.min.js"></script>

<script src="vendor/perfect-scrollbar/perfect-scrollbar.min.js"></script>

<script src="vendor/bootstrap-select/dist/js/bootstrap-select.min.js"></script>

<script src="assets/js/deznav-init.js"></script>

<script src="assets/js/custom.min.js"></script>

<script src="vendor/chart.js/Chart.bundle.min.js"></script>

</body>
</html>
