<!-- Sidebar Accueil -->
<div class="deznav">
    <div class="deznav-scroll">
        <ul class="metismenu" id="menu">

            <li class="nav-label first">Menu Principal</li>

            <!-- Dashboard -->
            <li>
                <a class="ai-icon" href="accueilDashboard.php" aria-expanded="false">
                    <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                        <polyline points="9 22 9 12 15 12 15 22"/>
                    </svg>
                    <span class="nav-text">Dashboard</span>
                </a>
            </li>

            <!-- Patients -->
            <li>
                <a class="has-arrow ai-icon" href="javascript:void(0)" aria-expanded="false">
                    <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                    </svg>
                    <span class="nav-text">Patients</span>
                </a>
                <ul aria-expanded="false">
                    <li><a href="ajoutPatient.php">Ajouter un patient</a></li>
                    <li><a href="listePatient.php">Liste des patients</a></li>
                    <li><a href="patientService.php">Patients par service</a></li>
                    <li><a href="rechercherPatient.php">Rechercher un patient</a></li>
                </ul>
            </li>

            <!-- Rendez-vous -->
            <li>
                <a class="has-arrow ai-icon" href="javascript:void(0)" aria-expanded="false">
                    <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                        <polyline points="14 2 14 8 20 8"/>
                        <line x1="16" y1="13" x2="8" y2="13"/>
                        <line x1="16" y1="17" x2="8" y2="17"/>
                    </svg>
                    <span class="nav-text">Rendez-vous</span>
                </a>
                <ul aria-expanded="false">
                    <li><a href="planifierRdv.php">Planifier un rendez-vous</a></li>
                    <li><a href="listeRdv.php">Liste des rendez-vous</a></li>
                </ul>
            </li>

            <!-- Services -->
            <li>
                <a class="has-arrow ai-icon" href="javascript:void(0)" aria-expanded="false">
                    <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="3" width="18" height="18" rx="2" ry="2"/>
                        <line x1="3" y1="9" x2="21" y2="9"/>
                        <line x1="9" y1="21" x2="9" y2="9"/>
                    </svg>
                    <span class="nav-text">Services</span>
                </a>
                <ul aria-expanded="false">
                    <li><a href="listeService.php">Liste des services</a></li>
                </ul>
            </li>

        </ul>
    </div>
</div>
<!-- End Sidebar -->
