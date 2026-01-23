<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Nouvelle Ordonnance - Clinique</title>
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
                            <h4>Nouvelle Ordonnance</h4>
                        </div>
                    </div>
                    <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="javascript:void(0)">Dashboard</a></li>
                            <li class="breadcrumb-item active"><a href="javascript:void(0)">Ordonnance</a></li>
                        </ol>
                    </div>
                </div>

                <!-- Formulaire ordonnance -->
                <div class="row">
                    <div class="col-xl-8 offset-xl-2">
                        <div class="card p-4">
                            <h4 class="mb-4 text-primary">Rédiger Ordonnance</h4>

                            <!-- Patient -->
                            <div class="form-group mb-3">
                                <label>Patient</label>
                                <select class="form-control">
                                    <option>Alexander - 32 ans - Homme</option>
                                    <option>Elizabeth - 43 ans - Femme</option>
                                    <option>Amelia - 52 ans - Femme</option>
                                </select>
                            </div>

                            <!-- Médicaments dynamiques -->
                            <div id="medications-section" class="mb-3">
                                <div class="medication-row mb-2 d-flex gap-2">
                                    <input type="text" class="form-control" placeholder="Nom du médicament">
                                    <input type="text" class="form-control" placeholder="Dosage">
                                    <input type="text" class="form-control" placeholder="Fréquence">
                                    <input type="text" class="form-control" placeholder="Durée">
                                    <button type="button" class="btn btn-danger btn-sm remove-med">X</button>
                                </div>
                            </div>

                            <button type="button" class="btn btn-success mb-3" id="add-med">Ajouter Médicament</button>

                            <!-- Instructions -->
                            <div class="form-group mb-3">
                                <label>Instructions / Notes</label>
                                <textarea class="form-control" rows="3" placeholder="Ex: Prendre après repas, boire beaucoup d'eau..."></textarea>
                            </div>

                            <button class="btn btn-primary btn-lg btn-block">Enregistrer Ordonnance</button>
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

    <script>
        const addBtn = document.getElementById('add-med');
        const medSection = document.getElementById('medications-section');

        addBtn.addEventListener('click', () => {
            const newRow = document.createElement('div');
            newRow.classList.add('medication-row', 'mb-2', 'd-flex', 'gap-2');
            newRow.innerHTML = `
                <input type="text" class="form-control" placeholder="Nom du médicament">
                <input type="text" class="form-control" placeholder="Dosage">
                <input type="text" class="form-control" placeholder="Fréquence">
                <input type="text" class="form-control" placeholder="Durée">
                <button type="button" class="btn btn-danger btn-sm remove-med">X</button>
            `;
            medSection.appendChild(newRow);

            newRow.querySelector('.remove-med').addEventListener('click', () => {
                newRow.remove();
            });
        });

        document.querySelectorAll('.remove-med').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.target.parentElement.remove();
            });
        });
    </script>

</body>
</html>
