
<?php 

    require 'config/traitement.php';
    extract($_POST); 
    $errors="";
    if(isset($submit)) {
        if(empty($nom) || empty($email) || empty($password)  || empty($telephone)) {
            $errors="Tous les champs sont obligatoires";
        }

        else {
                if(EmailExist($email)==true)  {
                
                        $errors="Cet email existe déjà";
                  }

            else {
                inscription($nom,$email,$telephone,$password);
                 header('location:login.php');

            }
        }



    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="keywords" content="" />
	<meta name="author" content="" />
	<meta name="robots" content="" />
	<meta name="description" content="" />
	<meta property="og:title" content="MediCo. - Doctor HTML Template" />
	<meta property="og:description" content="" />
	<meta property="og:image" content="" />
	<meta name="format-detection" content="telephone=no">
	
	<!-- FAVICONS ICON -->
	<link rel="icon" href="images/favicon.ico" type="image/x-icon" />
	<link rel="shortcut icon" type="image/x-icon" href="images/favicon.png" />
	
	<!-- PAGE TITLE HERE -->
	<title>MediCo. - Doctor HTML Template</title>
	
	<!-- MOBILE SPECIFIC -->
	<meta name="viewport" content="width=device-width, initial-scale=1">
	
	<!--[if lt IE 9]>
	<script src="js/html5shiv.min.js"></script>
	<script src="js/respond.min.js"></script>
	<![endif]-->
	
	<!-- STYLESHEETS -->
	<link rel="stylesheet" type="text/css" href="assets/css/plugins.css">
	<link rel="stylesheet" type="text/css" href="assets/css/style.min.css">
	<link rel="stylesheet" type="text/css" href="assets/plugins/scroll/scrollbar.css">
	<link class="skin" rel="stylesheet" type="text/css" href="assets/css/skin/skin-1.css">
	<link rel="stylesheet" type="text/css" href="assets/css/templete.min.css">
</head>
<body id="bg" class="no-boxed">
<div class="page-wrapers">
    <!-- Content -->
    <div class="page-content dez-login p-t50 overlay-black-dark bg-img-fix" style="background-image:url(images/background/bg3.jpg);">
        <div class="login-form relative z-index3 ">
            <div class="tab-content nav">
                <div id="login" class="tab-pane active text-center">
                    <form class="p-a30 dez-form  m-t100" method="post">
                        <div>
                        <?php 
                            if(!empty($errors)) {
                                echo '<div class="alert alert-danger">
                                        '. $errors.'
                                    </div>';
                            }
                        ?>
   
                        </div>
                        <h3 class="form-title m-t0">Inscription</h3>
                        <div class="dez-separator-outer m-b5">
                            <div class="dez-separator bg-primary style-liner"></div>
                        </div>
                        <p>Entrer vos details personnel : </p>
                        <div class="form-group">
                            <input name="nom"  class="form-control" placeholder="Nom Complet" type="text"/>
                        </div>
                        <div class="form-group">
                            <input name="email"  class="form-control " placeholder="Email" type="email"/>
                        </div>
                        <div class="form-group">
                            <input name="telephone"  class="form-control " placeholder="Téléphone" type="text" />
                        </div>
                        <div class="form-group">
                            <input name="password"  class="form-control " placeholder="Mot de passe" type="password" />
                        </div>
                        <div class="form-group text-left "> <a class="site-button outline gray" data-toggle="tab" href="#login">Retour</a>
                            <button class="site-button pull-right" name ="submit">Soumettre</button>
                        </div>
                        
                    </form>
                </div>
            </div>
        </div>  
    </div>
    <!-- Content END-->
</div>
<!-- JavaScript  files ========================================= -->
<script src="assets/js/jquery.min.js"></script><!-- JQUERY.MIN JS -->
<script src="assets/plugins/bootstrap/js/popper.min.js"></script><!-- BOOTSTRAP.MIN JS -->
<script src="assets/plugins/bootstrap/js/bootstrap.min.js"></script><!-- BOOTSTRAP.MIN JS -->
<script src="assets/plugins/bootstrap-select/bootstrap-select.min.js"></script><!-- FORM JS -->
<script src="assets/plugins/bootstrap-touchspin/jquery.bootstrap-touchspin.js"></script><!-- FORM JS -->
<script src="assets/plugins/magnific-popup/magnific-popup.js"></script><!-- MAGNIFIC POPUP JS -->
<script src="assets/plugins/counter/waypoints-min.js"></script><!-- WAYPOINTS JS -->
<script src="assets/plugins/counter/counterup.min.js"></script><!-- COUNTERUP JS -->
<script src="assets/plugins/imagesloaded/imagesloaded.js"></script><!-- IMAGESLOADED -->
<script src="assets/plugins/masonry/masonry-3.1.4.js"></script><!-- MASONRY -->
<script src="assets/plugins/masonry/masonry.filter.js"></script><!-- MASONRY -->
<script src="assets/plugins/owl-carousel/owl.carousel.js"></script><!-- OWL SLIDER -->
<script src="assets/js/custom.min.js"></script><!-- CUSTOM FUCTIONS  -->
<script src="assets/js/dz.carousel.min.js"></script><!-- SORTCODE FUCTIONS  -->
<script src="assets/js/dz.ajax.js"></script><!-- CONTACT JS  -->
<script src="assets/plugins/switcher/js/switcher.min.js"></script><!-- SWITCHER JS  -->
</body>
</html>
