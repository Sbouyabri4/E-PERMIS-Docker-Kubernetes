<?php
session_start();

// Empêcher la mise en cache
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-PERMIS</title>
    <link rel="icon" type="image/png" href="https://simo.numerethic.com/E-PERMIS/public/img/Epermis_Logo.png">
    <link href="https://fonts.googleapis.com/css2?family=Kumbh+Sans&display=swap" rel="stylesheet"> <!-- https://fonts.google.com/specimen/Kumbh+Sans -->
    <link rel="stylesheet" href="templatemo_555_upright/fontawesome/css/all.min.css">  <!-- https://fontawesome.com/-->  
    <link rel="stylesheet" href="templatemo_555_upright/css/magnific-popup.css">       <!-- https://dimsemenov.com/plugins/magnific-popup/ -->
    <link rel="stylesheet" href="templatemo_555_upright/css/bootstrap.min.css">        <!-- https://getbootstrap.com/ -->
    <link rel="stylesheet" href="templatemo_555_upright/slick/slick.min.css">          <!-- https://kenwheeler.github.io/slick/ -->
    <link rel="stylesheet" href="templatemo_555_upright/slick/slick-theme.css">
    <link rel="stylesheet" href="templatemo_555_upright/css/templatemo-upright.css">
    <!-- E-PERMIS -->

    <!-- Only one jQuery version -->
    <!--<script src="js/jquery-3.4.1.min.js"></script> --> <!-- Use only this if it works for all plugins -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>

    <!-- jQuery UI (JS + CSS) -->
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>
   
    <script>
        $(document).ready(function() {
            // Initialisation de la boîte de dialogue (avant le clic)
            $("#loginDialog").dialog({
                width: 600,
                autoOpen: false  // L'ouvrir seulement après un événement (comme le clic)
            });

            // Fonction appelée lorsque le bouton est cliqué
            $("#loginDialogBtn1").click(function() { $("#loginDialog").dialog("open"); });
            $("#loginDialogBtn2").click(function() { $("#loginDialog").dialog("open"); });
            $("#loginDialogBtn3").click(function() { $("#loginDialog").dialog("open"); });
        });
    </script>
</head>

<style>
.nav-icon {
    width: 25px!important;
    margin-right: unset!important;
}  
.btn-outline-primary {
    width: 236px;
    padding: 14px;
}
.tm-img-home-container {
    /*width: 300px!important;
    height: 325px!important;*/
}

.tm-gallery img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}
.tm-gallery-item {
    width: 250px;        /* Largeur fixe */
    height: 250px;       /* Hauteur fixe */
    overflow: hidden;    /* Cache ce qui dépasse (utile avec object-fit sur img) */
    position: relative;  /* Pour positionner le figcaption si besoin */
    margin: 10px;        /* Espace entre les figures */
    display: inline-block; /* Pour les aligner côte à côte */
    background: #f9f9f9;  /* Optionnel : couleur de fond */
    border-radius: 8px;   /* Optionnel : coins arrondis */
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1); /* Optionnel : ombre douce */
}
.tm-gallery figure {
    position: relative;
    z-index: 50;
    float: left;
    overflow: hidden;
    margin: 1%;
    min-width: 250px;
    max-width: 250px;
}


</style>


<style>
    .auth-buttons {
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 1000;
        display: flex;
        gap: 10px;
    }
   
    .auth-buttons .btn {
        padding: 8px 16px;
        border-radius: 20px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
    }
   
    .btn-login {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
    }
   
    .btn-login:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        color: white;
    }
   
    .btn-register {
        background: transparent;
        color: #667eea;
        border: 2px solid #667eea;
    }
   
    .btn-register:hover {
        background: #667eea;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
    }
   
    .section-auth {
        background: rgba(255, 255, 255, 0.95);
        padding: 20px;
        border-radius: 15px;
        margin: 20px 0;
        text-align: center;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    }
   
    .section-auth h4 {
        color: #333;
        margin-bottom: 15px;
    }
   
    .section-auth p {
        color: #666;
        margin-bottom: 20px;
    }
   
    .demo-info {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 15px;
        border-radius: 10px;
        margin: 15px 0;
        text-align: center;
        width: 555px;
    }
   
    .demo-info h5 {
        margin-bottom: 10px;
    }
   
    .demo-info .btn {
        background: white;
        color: #667eea;
        border: none;
        padding: 8px 20px;
        border-radius: 20px;
        font-weight: 600;
        margin: 0 5px;
    }
   
    .demo-info .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(255, 255, 255, 0.3);
    }
</style>

<body>  
     <!-- Logout Script -->
    <script>
        function logout() {
            // Clear client-side session data
            localStorage.clear();
            sessionStorage.clear();
            // Redirect to logout.php to destroy server session
            window.location.href = 'logout.php';
        }
        
        // Empêcher le retour en arrière après déconnexion
        window.addEventListener('pageshow', function(event) {
            if (event.persisted) {
                // Page chargée depuis le cache, forcer le rechargement
                window.location.reload();
            }
        });
        
        // Vérifier si on vient d'une déconnexion
        if (window.location.search.includes('logout=success')) {
            // Forcer le rechargement pour s'assurer que la session est détruite
            window.history.replaceState({}, document.title, window.location.pathname);
        }
    </script>

       
    <div id="loginDialog" style="width: auto; display: none;" title="Connexion / Inscription">
        <div class="demo-info">
            <h5><i class="fas fa-star"></i> <u> Plateforme de Gestion des Permis de Conduire </u> <i class="fas fa-star"></i> </h5>
            <p style="color: azure;">Consultez vos infractions, gérez vos points et renouvelez votre permis en toute simplicité.</p>
            <a href="login.php" class="btn">Se connecter</a>
            <a href="register.php" class="btn">Créer un compte</a>
        </div>
    </div>

    <div class="container-fluid">
        <div class="row">
            <!-- Leftside bar -->
            <div id="tm-sidebar" class="tm-sidebar">
                <nav class="tm-nav">
                    <button class="navbar-toggler" type="button" aria-label="Toggle navigation">
                        <i class="fas fa-bars"></i>
                    </button>
                    <div>
                        <div class="tm-brand-box">
                            <h1 class="tm-brand">E-PERMIS</h1>
                        </div>                
                        <ul id="tm-main-nav">
                            <li class="nav-item">                                
                                <a href="#home" class="nav-link current">
                                    <div class="triangle-right"></div>
                                    <i class="fas fa-home nav-icon"></i>
                                    Accueil
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="#infractions" class="nav-link">
                                    <div class="triangle-right"></div>
                                    <i class="fas fa-file-alt nav-icon"></i>
                                    Historique des Infractions
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="#renewal" class="nav-link">
                                    <div class="triangle-right"></div>
                                    <i class="fas fa-sync-alt nav-icon"></i>
                                    Renouvellement des Permis
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="#points" class="nav-link">
                                    <div class="triangle-right"></div>
                                    <i class="fas fa-star nav-icon"></i>
                                    Gestion des Points
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="#contact" class="nav-link">
                                    <div class="triangle-right"></div>
                                    <i class="fas fa-envelope nav-icon"></i>
                                    Contact
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="#about" class="nav-link">
                                    <div class="triangle-right"></div>
                                    <i class="fas fa-info-circle nav-icon"></i>
                                    À Propos
                                </a>
                            </li>
                        </ul>
                    </div>
                </nav>
            </div>
           
            <div class="tm-main">
                <!-- Home section -->
                <div class="tm-section-wrap">
                    <div class="tm-parallax" data-parallax="scroll" data-image-src="https://images.unsplash.com/photo-1449965408869-eaa3f722e40d?fm=jpg&q=60&w=3000&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8ZHJpdmluZ3xlbnwwfHwwfHx8MA%3D%3D"></div>                  
                    <section id="home" class="tm-section">
                        <h2 class="tm-text-primary">Bienvenue sur E-PERMIS</h2>
                        <hr class="mb-5">
                        <div class="row">
                            <div class="col-lg-6 tm-col-home mb-4">
                                <div class="tm-text-container">
                                    <div class="tm-icon-container mb-5 mr-0"><!-- ml-auto -->
                                        <i class="fas fa-car fa-4x tm-text-primary"></i>
                                    </div>                                
                                    <p>
                                        Notre plateforme permet de gérer efficacement les permis de conduire,
                                        de suivre les infractions routières et d'envoyer des notifications personnalisées aux conducteurs.
                                    </p>
                                   
                                    <p>
                                        Elle offre une solution moderne et digitale, adaptée au contexte marocain,
                                        qui vise à réduire la complexité administrative et à améliorer la transparence pour les usagers.
                                    </p>
                                    <p>
                                        L'objectif est de fournir un outil pratique et fiable, permettant à la fois de renforcer la sécurité routière
                                        et d'accompagner les conducteurs dans le suivi quotidien de leurs obligations légales.
                                    </p>
                                   
                                </div>                                
                            </div>
                            <div class="col-lg-6 tm-col-home mb-4">
                                <div class="tm-text-container">
                                    <div class="tm-icon-container mb-5 mr-0"><!-- ml-auto -->
                                        <i class="fas fa-road fa-4x tm-text-primary"></i>
                                    </div>                                
                                    <p>
                                        Adaptée au contexte marocain, avec des exemples réels d'infractions et de gestion de points.
                                    </p>
                               
                                    <p>
                                        L'application vise également à moderniser la relation entre l'administration et les citoyens,
                                        en rendant les démarches plus rapides et plus transparentes.
                                    </p>
                                    <p>
                                        Grâce à cet outil, chaque conducteur peut mieux comprendre l'impact de ses comportements routiers
                                        et adopter une conduite plus responsable et sécurisée.
                                    </p>
                                   
                                    <div class="text-right">
                                        <!-- <a href="#infractions" class="btn btn-primary tm-btn-next" onclick="loginDialogFunction();">Découvrir mes Infractions</a> -->
                                        <button class="btn btn-primary tm-btn-next" id="loginDialogBtn1" onclick="loginDialogFunction()">Découvrir mes Infractions</button>
                                    </div>                                    
                                </div>
                            </div>
                        </div>
                        <hr class="tm-hr-short mb-5">
                        <div class="row tm-row-home">                            
                            <div class="tm-col-home tm-col-home-l">
                                <div class="media mb-4">
                                    <i class="fas fa-exclamation-triangle fa-4x tm-post-icon tm-text-primary"></i>
                                    <div class="media-body">
                                        <a href="#infractions" class="d-block mb-2 tm-text-primary tm-post-link">Infraction Courante</a>  
                                        <p>
                                            Excès de vitesse sur autoroute A1 - 2 points déduits.
                                        </p>
                                    </div>                                    
                                </div>
                                <div class="media mb-4">
                                    <i class="fas fa-sync fa-4x tm-post-icon tm-text-primary"></i>
                                    <div class="media-body">
                                        <a href="#renewal" class="d-block mb-2 tm-text-primary tm-post-link">Renouvellement</a>  
                                        <p>
                                            Renouvelez votre permis en ligne facilement.
                                        </p>
                                    </div>                                    
                                </div>
                                <div class="media mb-4">
                                    <i class="fas fa-star fa-4x tm-post-icon tm-text-primary"></i>
                                    <div class="media-body">
                                        <a href="#points" class="d-block mb-2 tm-text-primary tm-post-link">Points</a>  
                                        <p>
                                            Suivez vos points et évitez les suspensions.
                                        </p>
                                    </div>                                    
                                </div>
                            </div>
                           
                            <div class="tm-col-home mr-0 ml-auto">
                                <div class="tm-img-home-container" style="background-image: url('https://www.shutterstock.com/image-photo/driving-school-courses-banner-template-600nw-2320509049.jpg');"></div>                                
                            </div>
                        </div>
                    </section>
                </div>
                <!-- Infractions section -->
                <div class="tm-section-wrap">
                    <div class="tm-parallax" data-parallax="scroll" data-image-src="https://www.nctriallawyer.com/wp-content/uploads/2021/08/traffic-violations-1.jpg"></div>                  
                    <section id="infractions" class="tm-section">
                        <h2 class="tm-text-primary">Historique des Infractions</h2>
                        <hr class="mb-5">
                        <div class="section-auth">
                            <h4><i class="fas fa-lock"></i> Accès Personnel Requis</h4>
                            <p>Connectez-vous pour consulter votre historique d'infractions personnalisé et voir le détail de vos contraventions.</p>
                            <a href="login.php" class="btn btn-primary">
                                <i class="fas fa-sign-in-alt"></i> Se connecter
                            </a>
                            <a href="register.php" class="btn btn-outline-primary">
                                <i class="fas fa-user-plus"></i> Créer un compte
                            </a>
                        </div>

                        <ul class="tm-gallery-links">
                            <li>
                                <a href="javascript:void(0);" class="active tm-gallery-link" data-filter="*">
                                    <i class="fas fa-layer-group tm-gallery-link-icon"></i>
                                    Toutes
                                </a>
                            </li>
                            <li>
                                <a href="javascript:void(0);" class="tm-gallery-link" data-filter="excès">
                                    <i class="fas fa-tachometer-alt tm-gallery-link-icon"></i>
                                    Excès de vitesse
                                </a>
                            </li>
                            <li>
                                <a href="javascript:void(0);" class="tm-gallery-link" data-filter="feu">
                                    <i class="fas fa-traffic-light tm-gallery-link-icon"></i>
                                    Feu rouge
                                </a>
                            </li>
                            <li>
                                <a href="javascript:void(0);" class="tm-gallery-link" data-filter="stationnement">
                                    <i class="fas fa-parking tm-gallery-link-icon"></i>
                                    Stationnement
                                </a>
                            </li>
                            <li>
                                <a href="javascript:void(0);" class="tm-gallery-link" data-filter="telephone">
                                    <i class="fas fa-phone tm-gallery-link-icon"></i>
                                    Téléphone au volant
                                </a>
                            </li>
                        </ul>

                        <div class="tm-gallery">
                            <figure class="effect-honey tm-gallery-item excès">
                                <img src="https://www.legipermis.com/images/infractions/vitesse-perte-point.jpg" alt="Excès de vitesse"/>
                                <figcaption>
                                    <h2><i>Excès de vitesse</i></h2>
                                    <a href="https://www.legipermis.com/images/infractions/vitesse-perte-point.jpg">Voir plus</a>
                                </figcaption>
                            </figure>
                            <figure class="effect-honey tm-gallery-item feu rouge">
                                <img src="https://www.leparisien.fr/resizer/-OqzJnNlz12YEzR0Ju0PymPJb5w=/932x582/cloudfront-eu-central-1.images.arcpublishing.com/leparisien/VVC7LC2TYRBTHPPIDN4DHOZLDM.jpg" alt="Feu rouge"/>
                                <figcaption>
                                    <h2><i>Non-respect du feu rouge</i></h2>
                                    <a href="https://www.leparisien.fr/resizer/-OqzJnNlz12YEzR0Ju0PymPJb5w=/932x582/cloudfront-eu-central-1.images.arcpublishing.com/leparisien/VVC7LC2TYRBTHPPIDN4DHOZLDM.jpg">Voir plus</a>
                                </figcaption>
                            </figure>  
                            <figure class="effect-honey tm-gallery-item stationnement">
                                <img src="https://media.istockphoto.com/id/894875554/fr/vectoriel/aucun-parking-ne-connectez-vous-barr%C3%A9-du-cercle-rouge-vector.jpg?s=612x612&w=0&k=20&c=A_G_IURFl4QOqKXktzgwbqP9Em1zTd4CjSgJ0L2X8jc=" alt="Stationnement non autorisé"/>
                                <figcaption>
                                    <h2><i>Stationnement non autorisé</i></h2>
                                    <a href="https://media.istockphoto.com/id/894875554/fr/vectoriel/aucun-parking-ne-connectez-vous-barr%C3%A9-du-cercle-rouge-vector.jpg?s=612x612&w=0&k=20&c=A_G_IURFl4QOqKXktzgwbqP9Em1zTd4CjSgJ0L2X8jc=">Voir plus</a>
                                </figcaption>
                            </figure>
                            <figure class="effect-honey tm-gallery-item telephone">
                                <img src="https://cdn.snrtnews.com/sites/default/files/2022/02/04/telephone-volant-1643969821.jpg" alt="Téléphone au volant"/>
                                <figcaption>
                                    <h2><i>Utilisation du téléphone au volant</i></h2>
                                    <a href="https://cdn.snrtnews.com/sites/default/files/2022/02/04/telephone-volant-1643969821.jpg">Voir plus</a>
                                </figcaption>
                            </figure>
                        </div>
                    </section>
                   
                </div>
                <!-- Renewal section -->
                <div class="tm-section-wrap">
                    <div class="tm-parallax" data-parallax="scroll" data-image-src="https://cdn-icons-png.flaticon.com/512/4632/4632596.png"></div>
                    <section id="renewal" class="tm-section">
                        <h2 class="tm-text-primary">Renouvellement des Permis</h2>
                        <hr class="mb-5">
                        <div class="row tm-row-about">
                            <div class="tm-col-about tm-col-about-l">
                                <p class="mb-4">
                                    Renouvelez votre permis en ligne. Vérifiez la date d'expiration et soumettez votre demande.
                                </p>
                                <p class="mb-4">
                                    Procédure simple et rapide pour tous les conducteurs au Maroc.
                                </p>
                                <button class="btn btn-primary tm-btn-next" id="loginDialogBtn2" onclick="loginDialogFunction()">En savoir plus</button>
                            </div>
                            <div class="tm-col-about tm-col-about-r">
                                <img src="https://cdn.prod.website-files.com/5d8548a8185f935ea65fa72a/62fd5dc7dd483b5d96b36bd8_Renouvellement%20Permis%20de%20conduire.jpg" alt="Renouvellement de permis" class="img-fluid mb-5 tm-img-about">
                                <!-- <p>Soumettez votre demande ici.</p> -->
                            </div>
                        </div>
                        <!--<div style="display: none;" class="mt-5">
                            <form class="tm-form">
                                <div class="form-group">
                                    <label for="nonComplet">Nom Complet</label>
                                    <input type="text" id="nonComplet" class="form-control" placeholder="Votre nom complet">
                                </div>
                                <div class="form-group">
                                    <label for="emailPermis">Email</label>
                                    <input type="email" id="emailPermis" class="form-control" placeholder="exemple@mail.com">
                                </div>
                                <div class="form-group">
                                    <label for="numPermis">Numéro de Permis</label>
                                    <input type="text" id="numPermis" class="form-control">
                                </div>
                                <div class="form-group">
                                    <label for="ExpiryDate">Date d'Expiration</label>
                                    <input type="date" id="ExpiryDate" class="form-control">
                                </div>
                               
                                <button type="submit" class="btn btn-primary">Soumettre</button>
                            </form>
                        </div>-->
                    </section>
                </div>
                <!-- Points management section -->
                <div class="tm-section-wrap">
                    <div class="tm-parallax" data-parallax="scroll" data-image-src="https://autotraffictickets.com/wp-content/uploads/2021/05/can-i-drive-in-ny-if-i-have-a-foreign-license.jpg"></div>
                    <section id="points" class="tm-section">
                        <h2 class="tm-text-primary">Gestion des Points</h2>
                        <hr class="mb-5">
                        <div class="row tm-row-about">
                            <div class="tm-col-about tm-col-about-l">
                                <p class="mb-4">
                                    Suivez vos points et évitez les suspensions.
                                </p>
                                <p class="mb-4">
                                    Visualisez les déductions dues aux infractions.

                                    <!-- <hr> -->
                                    <div class="form-group">
                                        <!--
                                            <label for="numPermis">Numéro de Permis</label>
                                            <input type="text" id="numPermis" class="form-control">
                                        -->
                                        <button class="btn btn-primary tm-btn-next" id="loginDialogBtn3" onclick="loginDialogFunction()">En savoir plus</button>
                                    </div>
                                </p>
                            </div>
                            <div class="tm-col-about tm-col-about-r">
                                <img src="https://maroctl.com/wp-content/uploads/2021/02/Permis-de-conduire-a-point.jpg" alt="Gestion des points" class="img-fluid mb-5 tm-img-about">
                                <!--<p>Consultez vos points après connexion.</p>-->
                            </div>
                        </div>
                    </section>
                </div>
                <!-- Contact section -->
                <div class="tm-section-wrap">
                    <div class="tm-parallax" data-parallax="scroll" data-image-src="https://www.txdot.gov/content/dam/images/vehicles/vehicles-on-mopac-banner.png"></div>
                    <div id="contact" class="tm-section">
                        <h2 class="tm-text-primary">Contact</h2>
                        <hr class="mb-5">
                        <div class="row">
                            <div class="col-xl-6 tm-contact-col-l mb-4">
                                <!-- Messages de statut -->
                                <div id="contact-message" class="alert" style="display: none; margin-bottom: 20px;"></div>
                                
                                <form id="contact-form" class="tm-contact-form">
                                    <div class="form-group">
                                        <input type="text" name="name" class="form-control rounded-0" placeholder="Nom" required />
                                    </div>
                                    <div class="form-group">
                                        <input type="email" name="email" class="form-control rounded-0" placeholder="Email" required />
                                    </div>
                                    <div class="form-group">
                                        <select class="form-control" id="contact-select" name="inquiry">
                                            <option value="-">Sujet</option>
                                            <option value="infraction">Infraction</option>
                                            <option value="renewal">Renouvellement</option>
                                            <option value="points">Points</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <textarea rows="8" name="message" class="form-control rounded-0" placeholder="Message" required></textarea>
                                    </div>
                                    <div class="form-group tm-text-right">
                                        <button type="submit" class="btn btn-primary">Envoyer</button>
                                    </div>
                                </form>

                                <script>
                                document.getElementById('contact-form').addEventListener('submit', function(e) {
                                    e.preventDefault();
                                    
                                    const formData = new FormData(this);
                                    const messageDiv = document.getElementById('contact-message');
                                    
                                    // Afficher un message de chargement
                                    messageDiv.innerHTML = '<div class="alert alert-info">Envoi en cours...</div>';
                                    messageDiv.style.display = 'block';
                                    
                                    fetch('contact_handler_public.php', {
                                        method: 'POST',
                                        body: formData
                                    })
                                    .then(response => response.json())
                                    .then(data => {
                                        if (data.success) {
                                            messageDiv.innerHTML = '<div class="alert alert-success">' + data.message + '</div>';
                                            document.getElementById('contact-form').reset();
                                        } else {
                                            messageDiv.innerHTML = '<div class="alert alert-danger">' + data.message + '</div>';
                                        }
                                        messageDiv.style.display = 'block';
                                        
                                        // Faire défiler vers le message
                                        messageDiv.scrollIntoView({ behavior: 'smooth' });
                                    })
                                    .catch(error => {
                                        messageDiv.innerHTML = '<div class="alert alert-danger">Erreur de connexion. Veuillez réessayer.</div>';
                                        messageDiv.style.display = 'block';
                                    });
                                });
                                </script>
                            </div>
                            <div class="col-xl-6 tm-contact-col-r">
                                <div class="mapouter mb-4">
                                    <div class="gmap_canvas">
                                        <iframe width="100%" height="520" id="gmap_canvas" src="https://maps.google.com/maps?q=Morocco+Road+Safety&t=&z=13&ie=UTF8&iwloc=&output=embed" frameborder="0" scrolling="no" marginheight="0" marginwidth="0"></iframe>
                                    </div>
                                </div>
                                <address class="mb-4">
                                    Agence Nationale de la Sécurité Routière,<br>
                                    Rabat, Maroc<br>
                                    Téléphone: +212 537 21 00 00
                                </address>
                                <ul class="tm-contact-social">
                                    <li><a href="https://fb.com/templatemo" class="tm-social-link"><i class="fab fa-facebook"></i></a></li>
                                    <li><a href="https://twitter.com" class="tm-social-link"><i class="fab fa-twitter"></i></a></li>
                                    <li><a href="https://instagram.com" class="tm-social-link"><i class="fab fa-instagram"></i></a></li>
                                    <li><a href="https://youtube.com" class="tm-social-link"><i class="fab fa-youtube"></i></a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- About section -->
                <div class="tm-section-wrap">
                    <div class="tm-parallax" data-parallax="scroll" data-image-src="https://static.vecteezy.com/system/resources/thumbnails/053/216/767/small_2x/car-driving-school-on-test-track-focus-on-traffic-cone-driving-school-photo.jpeg"></div>
                    <section id="about" class="tm-section">
                        <h2 class="tm-text-primary">À Propos</h2>
                        <hr class="mb-5">
                        <div class="row tm-row-about">
                            <div class="tm-col-about tm-col-about-l">
                                <p class="mb-4">
                                    Notre plateforme vise à simplifier la gestion des permis de conduire et des infractions au Maroc.
                                    Elle centralise toutes les informations liées aux conducteurs afin d'éviter les déplacements inutiles.
                                </p>
                                <p class="mb-4">
                                    Grâce à une interface intuitive, les utilisateurs peuvent consulter l'historique de leurs infractions,
                                    suivre leurs points restants et initier des démarches administratives comme le renouvellement du permis.
                                </p>
                                <p class="mb-4">
                                    L'objectif est de moderniser les services liés à la sécurité routière, de réduire la bureaucratie
                                    et de renforcer la transparence vis-à-vis des conducteurs.
                                </p>
                               
                               
                            </div>
                            <div class="tm-col-about tm-col-about-r">
                                <img src="https://maroctl.com/wp-content/uploads/2022/06/recuperation-des-points-du-permis-de-conduire.jpg" alt="À Propos" class="img-fluid mb-5 tm-img-about">
                                <p>
                                    Contactez-nous pour plus d'informations.
                                </p>
                            </div>
                        </div>
                    </section>
                </div>
                <!-- Copyright -->
                <div class="tm-section-wrap tm-copyright row">
                    <div class="col-12">
                        <div class="text-right">
                            Copyright 2025 E-PERMIS
                        </div>
                    </div>
                </div>
            </div> <!-- .tm-main -->                      
        </div> <!-- .row -->
    </div> <!-- .container-fluid -->

    <!-- Plugins -->
    <script src="templatemo_555_upright/js/jquery.singlePageNav.min.js"></script>
    <script src="templatemo_555_upright/js/parallax/parallax.min.js"></script>
    <script src="templatemo_555_upright/js/imagesloaded.pkgd.min.js"></script>
    <script src="templatemo_555_upright/js/isotope.pkgd.min.js"></script>
    <script src="templatemo_555_upright/js/jquery.magnific-popup.min.js"></script>
    <script src="templatemo_555_upright/slick/slick.min.js"></script>
    <script src="templatemo_555_upright/js/templatemo-script.js"></script>

</body>
</html>