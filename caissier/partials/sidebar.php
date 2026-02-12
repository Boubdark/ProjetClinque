<?php


?>

<div class="deznav">
    <div class="deznav-scroll">

        <ul class="metismenu" id="menu">

            <!-- DASHBOARD -->
            <li>
                <a href="dashboard_caissier.php" aria-expanded="false">
                    <i class="flaticon-025-dashboard"></i>
                    <span class="nav-text">Dashboard</span>
                </a>
            </li>

            <!-- CAISSE -->
            <li>
                <a class="has-arrow" href="javascript:void(0)" aria-expanded="false">
                    <i class="flaticon-072-printer"></i>
                    <span class="nav-text">Caisse</span>
                </a>
                <ul aria-expanded="false">
                    <li>
                        <a href="patients_a_encaisser.php">
                            Patients à encaisser
                        </a>
                    </li>
                </ul>
            </li>

            <!-- HISTORIQUE -->
            <li>
                <a href="historique_paiements.php" aria-expanded="false">
                    <i class="flaticon-044-file"></i>
                    <span class="nav-text">Historique paiements</span>
                </a>
            </li>

            <!-- RECUS -->
            <li>
                <a href="recus.php" aria-expanded="false">
                    <i class="flaticon-043-receipt"></i>
                    <span class="nav-text">Reçus</span>
                </a>
            </li>

            <!-- DECONNEXION -->
            <li>
                <a href="../logout.php" aria-expanded="false">
                    <i class="flaticon-071-power"></i>
                    <span class="nav-text">Déconnexion</span>
                </a>
            </li>

        </ul>

    </div>
</div>
