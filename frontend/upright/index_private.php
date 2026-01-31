<?php
// Démarrer une session spécifique pour l'interface utilisateur
session_name('FRONTEND_SESSION');
session_start();

// (Front) Vérifier si l'utilisateur est connecté côté frontend
if (!isset($_SESSION['front_citizen_id']) || !isset($_SESSION['front_user_role'])) {
    header('Location: login.php');
    exit();
}

// Configuration DB
require_once(__DIR__ . '../../E-PERMIS/config/db_conn.php');

// (Front) Récupérer les informations de l'utilisateur connecté côté frontend
$citizen_id = $_SESSION['front_citizen_id'];
$user_id = $citizen_id; // Alias pour compatibilité
$user_email = $_SESSION['front_email'];
$user_role = $_SESSION['front_user_role'];

// Récupérer les informations du profil citoyen
$citizen_profile = null;
$driver_info = null; // Alias pour compatibilité

// D'abord essayer citizen_profile
$sql = "SELECT * FROM citizen_profile WHERE citizen_id = ?";
$stmt = mysqli_stmt_init($con);
if (mysqli_stmt_prepare($stmt, $sql)) {
    mysqli_stmt_bind_param($stmt, "s", $citizen_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $citizen_profile = mysqli_fetch_assoc($result);
    $driver_info = $citizen_profile; // Alias pour compatibilité
}

// Si pas trouvé dans citizen_profile, chercher dans driver
if (!$citizen_profile) {
    $sql = "SELECT * FROM driver WHERE licence_no = ?";
    $stmt = mysqli_stmt_init($con);
    if (mysqli_stmt_prepare($stmt, $sql)) {
        mysqli_stmt_bind_param($stmt, "s", $citizen_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $citizen_profile = mysqli_fetch_assoc($result);
        $driver_info = $citizen_profile; // Alias pour compatibilité
    }
}

// Récupérer les infractions du citoyen (toutes les infractions pour la pagination)
$violations = [];
$sql = "SELECT violation_date, violation_type, location, points_deducted, fine_amount, status FROM citizen_violations WHERE citizen_id = ? ORDER BY violation_date DESC";
    $stmt = mysqli_stmt_init($con);
    if (mysqli_stmt_prepare($stmt, $sql)) {
    mysqli_stmt_bind_param($stmt, "s", $citizen_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        while ($row = mysqli_fetch_assoc($result)) {
            $violations[] = $row;
    }
}

// Calculer les points (max 30, pas de valeurs négatives)
$remaining_points = $citizen_profile ? max(0, min(30, $citizen_profile['points_remaining'])) : 30;
$total_points = 30;
$deducted_points = $total_points - $remaining_points;
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Permis - Votre Espace Personnel</title>
    <link rel="icon" type="image/png" href="https://simo.numerethic.com/E-PERMIS/public/img/Epermis_Logo.png">
    <link href="https://fonts.googleapis.com/css2?family=Kumbh+Sans&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="templatemo_555_upright/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="templatemo_555_upright/css/magnific-popup.css">
    <link rel="stylesheet" href="templatemo_555_upright/css/bootstrap.min.css">
    <link rel="stylesheet" href="templatemo_555_upright/slick/slick.min.css">
    <link rel="stylesheet" href="templatemo_555_upright/slick/slick-theme.css">
    <link rel="stylesheet" href="templatemo_555_upright/css/templatemo-upright.css">
    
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
    
    /* Images comme dans index.php - couvrir toute la section */
    .tm-parallax {
        background-size: cover !important;
        background-position: center center !important;
        background-repeat: no-repeat !important;
        background-attachment: fixed !important;
    }
    
    /* Surbrillance du menu actif */
    .tm-main-nav .nav-link.active {
        background-color: #007bff !important;
        color: white !important;
        border-radius: 5px;
    }
    
    /* Hover effect pour le menu */
    .tm-main-nav .nav-link:hover {
        background-color: #e9ecef;
        border-radius: 5px;
    }
    </style>
</head>
<body>    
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
                            <h1 class="tm-brand">E-Permis</h1>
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
                                <a href="#about" class="nav-link">
                                    <div class="triangle-right"></div>
                                    <i class="fas fa-info-circle nav-icon"></i>
                                    À Propos
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="#profile" class="nav-link">
                                    <div class="triangle-right"></div>
                                    <i class="fas fa-user nav-icon"></i>
                                    Profil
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
                                <a href="javascript:void(0);" onclick="logout()" class="nav-link">
                                    <div class="triangle-right"></div>
                                    <i class="fas fa-sign-out-alt nav-icon"></i>
                                    Déconnexion
                                </a>
                            </li>
                        </ul>
                    </div>
                    
                    <footer class="mb-3 tm-mt-100">
                        <small style="color: #666;">
                            Connecté en tant que : <strong><?php echo htmlspecialchars($user_role); ?></strong><br>
                            <a href="logout.php" style="color: #667eea;">Se déconnecter</a>
                        </small>
                    </footer>
                </nav>
            </div>
            
            <div class="tm-main">
                <!-- Home section -->
                <div class="tm-section-wrap">
                    <div class="tm-parallax" data-parallax="scroll" data-image-src="https://images.unsplash.com/photo-1449965408869-eaa3f722e40d?fm=jpg&q=60&w=3000&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8ZHJpdmluZ3xlbnwwfHwwfHx8MA%3D%3D"></div>                   
                    <section id="home" class="tm-section">
                        <h2 class="tm-text-primary">Bienvenue, <?php echo $driver_info ? htmlspecialchars($driver_info['full_name']) : 'Utilisateur'; ?> !</h2>
                        <hr class="mb-5">
                        <div class="row">
                            <div class="col-lg-6 tm-col-home mb-4">
                                <div class="tm-text-container">
                                    <div class="tm-icon-container mb-5 mr-0"><!-- ml-auto -->
                                        <i class="fas fa-car fa-4x tm-text-primary"></i>
                                    </div>                                
                                    <p>
                                        Bienvenue, <strong><?php echo htmlspecialchars($citizen_profile['full_name'] ?? 'Utilisateur'); ?></strong> !<br>
                                        Consultez vos infractions, gérez vos points et renouvelez votre permis en toute simplicité.
                                    </p>
                                    <p>
                                        <strong>Informations de votre compte :</strong><br>
                                        • Numéro de permis : <?php echo htmlspecialchars($citizen_profile['licence_number'] ?? 'N/A'); ?><br>
                                        • Email : <?php echo htmlspecialchars($user_email); ?><br>
                                        • Points restants : <span style="color: <?php echo $remaining_points > 15 ? '#28a745' : ($remaining_points > 10 ? '#ffc107' : '#dc3545'); ?>"><?php echo $remaining_points; ?>/30</span>
                                    </p>
                                </div>                                
                            </div>
                            <div class="col-lg-6 tm-col-home mb-4">
                                <div class="tm-text-container">
                                    <div class="tm-icon-container mb-5 mr-0"><!-- ml-auto -->
                                        <i class="fas fa-chart-line fa-4x tm-text-primary"></i>
                                    </div>                                 
                                    <p>
                                        <strong>Résumé de votre activité :</strong><br>
                                        • Total d'infractions : <?php echo count($violations); ?><br>
                                        • Points déduits : <?php echo $deducted_points; ?><br>
                                        • Points restants : <?php echo $remaining_points; ?>
                                    </p>
                                   
                                    <div class="text-right">
                                        <a href="#infractions" class="btn btn-primary tm-btn-next">Voir Mes Infractions</a>
                                    </div>                                    
                                </div>
                            </div>
                        </div>
                        <hr class="tm-hr-short mb-5">
                        <div class="row tm-row-home">                            
                            <div class="tm-col-home tm-col-home-l">
                                <?php if (!empty($violations)): ?>
                                    <div class="media mb-4">
                                        <i class="fas fa-exclamation-triangle fa-4x tm-post-icon tm-text-primary"></i>
                                        <div class="media-body">
                                            <a href="#infractions" class="d-block mb-2 tm-text-primary tm-post-link">Dernière Infraction</a>  
                                            <p>
                                                <?php 
                                                $last_violation = $violations[0];
                                                echo htmlspecialchars($last_violation['violation_type']) . ' - ' . 
                                                     $last_violation['points_deducted'] . ' points déduits';
                                                ?>
                                            </p>
                                        </div>                                    
                                    </div>
                                <?php else: ?>
                                    <div class="media mb-4">
                                        <i class="fas fa-check-circle fa-4x tm-post-icon" style="color: #28a745;"></i>
                                        <div class="media-body">
                                            <a href="#" class="d-block mb-2 tm-text-primary tm-post-link">Aucune Infraction</a>  
                                            <p>
                                                Félicitations ! Vous n'avez aucune infraction enregistrée.
                                            </p>
                                        </div>                                    
                                    </div>
                                <?php endif; ?>
                                
                                <div class="media mb-4">
                                    <i class="fas fa-star fa-4x tm-post-icon tm-text-primary"></i>
                                    <div class="media-body">
                                        <a href="#points" class="d-block mb-2 tm-text-primary tm-post-link">Mes Points</a>  
                                        <p>
                                            Vous avez <?php echo $remaining_points; ?> points sur 30 disponibles.
                                        </p>
                                    </div>                                    
                                </div>
                                
                                <div class="media mb-4">
                                    <i class="fas fa-id-card fa-4x tm-post-icon tm-text-primary"></i>
                                    <div class="media-body">
                                        <a href="#profile" class="d-block mb-2 tm-text-primary tm-post-link">Mon Profil</a>  
                                        <p>
                                            Consultez et mettez à jour vos informations personnelles.
                                        </p>
                                    </div>                                    
                                </div>
                                
                                <div class="media mb-4">
                                    <i class="fas fa-envelope fa-4x tm-post-icon tm-text-primary"></i>
                                    <div class="media-body">
                                        <a href="#contact" class="d-block mb-2 tm-text-primary tm-post-link">Nous Contacter</a>  
                                        <p>
                                            Une question ? Un problème ? Contactez-nous directement.
                                        </p>
                                    </div>                                    
                                </div>
                            </div>
                            <div class="tm-col-home mr-0 ml-auto">
                                <div class="tm-img-home-container" style="background-image: url('https://www.shutterstock.com/image-photo/driving-school-courses-banner-template-600nw-2320509049.jpg'); background-size: cover; background-position: center; background-repeat: no-repeat; width: 300px; height: 325px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);"></div>                                
                            </div>
                        </div>
                    </section>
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
                                </p>
                                <p class="mb-4">
                                    Objectif : Gérer les permis, suivre les infractions et notifier les conducteurs.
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

                <!-- Profile section -->
                <div class="tm-section-wrap">
                    <div class="tm-parallax" data-parallax="scroll" data-image-src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80"></div>
                    <section id="profile" class="tm-section">
                        <h2 class="tm-text-primary">Mon Profil</h2>
                        <hr class="mb-5">
                        <div class="row tm-row-about">
                            <div class="tm-col-about tm-col-about-l">
                                <h4>Informations personnelles</h4>
                                <?php if ($driver_info): ?>
                                    <p><strong>Nom complet :</strong> <?php echo htmlspecialchars($driver_info['full_name']); ?></p>
                                    <p><strong>Numéro de permis :</strong> <?php echo htmlspecialchars($driver_info['licence_number']); ?></p>
                                    <p><strong>Email :</strong> <?php echo htmlspecialchars($driver_info['email']); ?></p>
                                    <p><strong>Téléphone :</strong> <?php echo htmlspecialchars($driver_info['phone'] ?? 'Non renseigné'); ?></p>
                                    <p><strong>Date de création :</strong> <?php echo date('d/m/Y', strtotime($driver_info['created_at'])); ?></p>
                                <?php else: ?>
                                    <p>Informations du profil non disponibles.</p>
                                <?php endif; ?>
                            </div>
                            <div class="tm-col-about tm-col-about-r">
                                <div class="text-center">
                                    <i class="fas fa-user-circle fa-10x text-primary mb-4"></i>
                                    <h5><?php echo $driver_info ? htmlspecialchars($driver_info['full_name']) : 'Utilisateur'; ?></h5>
                                    <p class="text-muted">Membre depuis <?php echo $driver_info ? date('Y', strtotime($driver_info['created_at'])) : '2025'; ?></p>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>

                <!-- Infractions section -->
                <div class="tm-section-wrap">
                    <div class="tm-parallax" data-parallax="scroll" data-image-src="https://www.nctriallawyer.com/wp-content/uploads/2021/08/traffic-violations-1.jpg"></div>                   
                    <section id="infractions" class="tm-section">
                        <h2 class="tm-text-primary">Mes Infractions</h2>
                        <hr class="mb-5">
                        
                        
                        <div class="table-responsive" style="overflow-x: auto; overflow-y: auto; max-height: 400px; border: 1px solid #dee2e6; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                            <table id="violationsTable" class="table table-striped table-hover mb-0" style="min-width: 1000px; width: 100%; border-collapse: collapse; white-space: nowrap;">
                                <thead class="thead-dark" style="position: sticky; top: 0; z-index: 10;">
                                    <tr>
                                        <th style="padding: 12px 8px; background: #343a40; color: white; font-weight: 600; border-bottom: 2px solid #dee2e6; width: 15%; text-align: center;">Date</th>
                                        <th style="padding: 12px 8px; background: #343a40; color: white; font-weight: 600; border-bottom: 2px solid #dee2e6; width: 25%; text-align: center;">Type d'infraction</th>
                                        <th style="padding: 12px 8px; background: #343a40; color: white; font-weight: 600; border-bottom: 2px solid #dee2e6; width: 20%; text-align: center;">Lieu</th>
                                        <th style="padding: 12px 8px; background: #343a40; color: white; font-weight: 600; border-bottom: 2px solid #dee2e6; width: 10%; text-align: center;">Points</th>
                                        <th style="padding: 12px 8px; background: #343a40; color: white; font-weight: 600; border-bottom: 2px solid #dee2e6; width: 15%; text-align: center;">Amende</th>
                                        <th style="padding: 12px 8px; background: #343a40; color: white; font-weight: 600; border-bottom: 2px solid #dee2e6; width: 15%; text-align: center;">Statut</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php if (!empty($violations)): ?>
                                        <?php foreach ($violations as $violation): ?>
                                            <tr style="border-bottom: 1px solid #dee2e6;">
                                                <td style="padding: 10px 8px; font-size: 14px; text-align: center; width: 15%;"><?php echo date('d/m/Y H:i', strtotime($violation['violation_date'])); ?></td>
                                                <td style="padding: 10px 8px; font-size: 14px; font-weight: 500; text-align: center; width: 25%;"><?php echo htmlspecialchars($violation['violation_type']); ?></td>
                                                <td style="padding: 10px 8px; font-size: 14px; text-align: center; width: 20%;"><?php echo htmlspecialchars($violation['location']); ?></td>
                                                <td style="padding: 10px 8px; font-size: 14px; text-align: center; width: 10%;">
                                                    <span class="badge" style="background: #dc3545; color: white; padding: 4px 8px; border-radius: 12px; font-size: 12px; font-weight: 600; display: inline-block;">
                                                        <?php echo $violation['points_deducted']; ?>
                                                    </span>
                                                </td>
                                                <td style="padding: 10px 8px; font-size: 14px; text-align: center; width: 15%;">
                                                    <span class="badge" style="background: #e74c3c; color: white; padding: 4px 8px; border-radius: 12px; font-size: 12px; font-weight: 600; display: inline-block;">
                                                        <?php echo number_format($violation['fine_amount'], 0, ',', ' '); ?> MAD
                                                    </span>
                                                </td>
                                                <td style="padding: 10px 8px; font-size: 14px; text-align: center; width: 15%;">
                                                    <span class="badge" style="padding: 4px 8px; border-radius: 12px; font-size: 12px; font-weight: 600; display: inline-block; background: <?php 
                                                        echo $violation['status'] == 'Pending' ? '#ffc107; color: #212529' : 
                                                            ($violation['status'] == 'Paid' ? '#28a745; color: white' : 
                                                            ($violation['status'] == 'Appealed' ? '#17a2b8; color: white' : '#dc3545; color: white')); 
                                                    ?>">
                                                        <?php echo $violation['status']; ?>
                                                    </span>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="6" style="padding: 40px; text-align: center; color: #6c757d; font-style: italic;">
                                                <i class="fas fa-check-circle" style="font-size: 24px; color: #28a745; margin-bottom: 10px; display: block;"></i>
                                                Aucune infraction enregistrée
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        
                    </section>
                </div>

                <!-- Renewal section -->
                <div class="tm-section-wrap">
                    <div class="tm-parallax" data-parallax="scroll" data-image-src="https://cdn-icons-png.flaticon.com/512/4632/4632596.png"></div>
                    <section id="renewal" class="tm-section">
                        <h2 class="tm-text-primary">Renouvellement des Permis</h2>
                        <hr class="mb-5">
                        
                        <?php
                        // Afficher les messages de succès/erreur pour les renouvellements
                        if (isset($_GET['success'])) {
                            $success_message = $_GET['success'];
                            $display_message = '';
                            
                            switch($success_message) {
                                case 'renewal_requested':
                                    $display_message = 'Votre demande de renouvellement a été soumise avec succès !';
                                    break;
                                default:
                                    $display_message = htmlspecialchars($success_message);
                            }
                            
                            echo '<div class="alert alert-success" style="background: #d4edda; color: #155724; padding: 12px; border-radius: 4px; margin-bottom: 20px; border: 1px solid #c3e6cb;">
                                    <i class="fas fa-check-circle"></i> ' . $display_message . '
                                  </div>';
                        }
                        if (isset($_GET['error'])) {
                            $error_message = $_GET['error'];
                            $display_message = '';
                            
                            switch($error_message) {
                                case 'request_already_exists':
                                    $display_message = 'Une demande de renouvellement est déjà en cours. Veuillez attendre la réponse.';
                                    break;
                                case 'permit_not_expired':
                                    $display_message = 'Votre permis n\'a pas encore expiré. Vous ne pouvez pas faire une nouvelle demande.';
                                    break;
                                case 'missing_data':
                                    $display_message = 'Veuillez remplir tous les champs obligatoires.';
                                    break;
                                case 'invalid_method':
                                    $display_message = 'Méthode de requête invalide.';
                                    break;
                                default:
                                    $display_message = htmlspecialchars($error_message);
                            }
                            
                            echo '<div class="alert alert-danger" style="background: #f8d7da; color: #721c24; padding: 12px; border-radius: 4px; margin-bottom: 20px; border: 1px solid #f5c6cb;">
                                    <i class="fas fa-exclamation-triangle"></i> ' . $display_message . '
                                  </div>';
                        }
                        ?>
                        
                        <?php
                        // Récupérer le statut de renouvellement
                        $renewal_status = $citizen_profile['renewal_status'] ?? 'none';
                        $renewal_requested = $citizen_profile['renewal_requested'] ?? 'no';
                        $new_expiry_date = $citizen_profile['new_expiry_date'] ?? null;
                        $renewal_approved_date = $citizen_profile['renewal_approved_date'] ?? null;
                        
                        // Récupérer la date de déplacement et la raison depuis la table driver
                        $pickup_date = null;
                        $renewal_reason = null;
                        if ($renewal_status == 'approved') {
                            $sql_pickup = "SELECT pickup_date, renewal_reason FROM driver WHERE licence_no = ?";
                            $stmt_pickup = mysqli_stmt_init($con);
                            if (mysqli_stmt_prepare($stmt_pickup, $sql_pickup)) {
                                $licence_number = $citizen_profile['licence_number'] ?? $citizen_id;
                                mysqli_stmt_bind_param($stmt_pickup, "s", $licence_number);
                                mysqli_stmt_execute($stmt_pickup);
                                $result_pickup = mysqli_stmt_get_result($stmt_pickup);
                                $row_pickup = mysqli_fetch_assoc($result_pickup);
                                $pickup_date = $row_pickup['pickup_date'] ?? null;
                                $renewal_reason = $row_pickup['renewal_reason'] ?? null;
                            }
                        }
                        
                        // Logique d'affichage du formulaire
                        $show_renewal_form = false;
                        
                        if ($renewal_status == 'none' || $renewal_status == 'rejected' || $renewal_status == 'approved') {
                            // Le formulaire est toujours visible sauf si une demande est en cours
                            $show_renewal_form = true;
                        }
                        
                        // Vérifier si les messages de succès doivent être affichés (24h seulement)
                        $show_success_message = false;
                        if ($renewal_status == 'approved' && $renewal_approved_date) {
                            $approved_timestamp = strtotime($renewal_approved_date);
                            $current_timestamp = time();
                            $hours_since_approval = ($current_timestamp - $approved_timestamp) / 3600;
                            
                            // Afficher le message seulement pendant 24h
                            if ($hours_since_approval <= 24) {
                                $show_success_message = true;
                            }
                        }
                        ?>
                        
                        <!-- Messages de statut -->
                        <?php if ($renewal_status == 'approved' && $show_success_message): ?>
                            <div class="alert alert-success">
                                <?php if ($renewal_reason == 'expiration'): ?>
                                    <!-- Message pour renouvellement de date d'expiration -->
                                    <h5><i class="fas fa-check-circle"></i> Permis renouvelé avec succès !</h5>
                                    <p><strong>Félicitations !</strong> Votre demande de renouvellement a été approuvée.</p>
                                    <?php if ($new_expiry_date): ?>
                                        <p><strong>Nouvelle date d'expiration :</strong> <?php echo date('d/m/Y', strtotime($new_expiry_date)); ?></p>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <!-- Message pour autres cas (perdu, endommagé, changement d'adresse, autre) -->
                                    <h5><i class="fas fa-check-circle"></i> Demande approuvée avec succès !</h5>
                                    <p><strong>Félicitations !</strong> Votre demande a été approuvée.</p>
                                    <p><strong>Type de demande :</strong> 
                                        <?php
                                        switch($renewal_reason) {
                                            case 'lost':
                                                echo 'Permis perdu/volé';
                                                break;
                                            case 'damaged':
                                                echo 'Permis endommagé';
                                                break;
                                            case 'address_change':
                                                echo 'Changement d\'adresse';
                                                break;
                                            case 'other':
                                                echo 'Autre';
                                                break;
                                            default:
                                                echo 'Renouvellement';
                                                break;
                                        }
                                        ?>
                                    </p>
                                <?php endif; ?>
                                <small class="text-muted">
                                    <i class="fas fa-info-circle"></i> Ce message disparaîtra automatiquement dans 24h
                                </small>
                            </div>
                        <?php elseif ($renewal_status == 'rejected'): ?>
                            <div class="alert alert-danger">
                                <h5><i class="fas fa-times-circle"></i> Demande de renouvellement rejetée</h5>
                                <p>Votre demande de renouvellement a été rejetée. Veuillez contacter l'administration pour plus d'informations.</p>
                            </div>
                        <?php elseif ($renewal_status == 'requested'): ?>
                            <div class="alert alert-warning">
                                <h5><i class="fas fa-clock"></i> Demande en cours de traitement</h5>
                                <p>Votre demande de renouvellement est en cours d'examen par l'administration. Vous serez notifié dès qu'une décision sera prise.</p>
                            </div>
                        <?php endif; ?>
                        
                        <!-- Message de déplacement -->
                        <?php if ($renewal_status == 'approved' && $pickup_date): ?>
                            <div class="alert alert-info">
                                <h5><i class="fas fa-calendar-check"></i> Récupération de votre nouveau permis</h5>
                                <p><strong>Votre nouveau permis est prêt !</strong></p>
                                <p><strong>Date de déplacement :</strong> <?php echo date('d/m/Y', strtotime($pickup_date)); ?></p>
                                <p><strong>Lieu :</strong> Service des Mines - Bureau des Permis de Conduire</p>
                                <p><strong>Heure :</strong> 8h00 - 16h00 (du lundi au vendredi)</p>
                                <small class="text-muted">
                                    <i class="fas fa-exclamation-triangle"></i> N'oubliez pas d'apporter une pièce d'identité valide
                                </small>
                            </div>
                        <?php endif; ?>
                        
                        <div class="row tm-row-about">
                            <div class="tm-col-about tm-col-about-l">
                                <h4>Statut de votre permis</h4>
                                <p><strong>Numéro de permis :</strong> <?php echo htmlspecialchars($citizen_profile['licence_number'] ?? 'N/A'); ?></p>
                                <p><strong>Date d'expiration actuelle :</strong> 
                                    <?php 
                                    $current_expiry = $citizen_profile['expiry_date'] ?? null;
                                    if ($current_expiry) {
                                        echo date('d/m/Y', strtotime($current_expiry));
                                    } else {
                                        // Essayer de récupérer depuis licence_expiry
                                        $sql_expiry = "SELECT expiry_date FROM licence_expiry WHERE licence_no = ?";
                                        $stmt_expiry = mysqli_stmt_init($con);
                                        if (mysqli_stmt_prepare($stmt_expiry, $sql_expiry)) {
                                            $licence_number = $citizen_profile['licence_number'] ?? $citizen_id;
                                            mysqli_stmt_bind_param($stmt_expiry, "s", $licence_number);
                                            mysqli_stmt_execute($stmt_expiry);
                                            $result_expiry = mysqli_stmt_get_result($stmt_expiry);
                                            $expiry_data = mysqli_fetch_assoc($result_expiry);
                                            if ($expiry_data && $expiry_data['expiry_date']) {
                                                echo date('d/m/Y', strtotime($expiry_data['expiry_date']));
                                            } else {
                                                echo 'Non renseignée';
                                            }
                                        } else {
                                            echo 'Non renseignée';
                                        }
                                    }
                                    ?>
                                </p>
                                <p><strong>Statut de renouvellement :</strong> 
                                    <span class="badge badge-<?php 
                                        echo $renewal_status == 'approved' ? 'success' : 
                                            ($renewal_status == 'rejected' ? 'danger' : 
                                            ($renewal_status == 'requested' ? 'warning' : 'secondary')); 
                                    ?>">
                                        <?php 
                                        echo $renewal_status == 'approved' ? 'Approuvé' : 
                                            ($renewal_status == 'rejected' ? 'Rejeté' : 
                                            ($renewal_status == 'requested' ? 'En attente' : 'Aucune demande')); 
                                        ?>
                                    </span>
                                </p>
                            </div>
                            <div class="tm-col-about tm-col-about-r">
                                <img src="https://cdn.prod.website-files.com/5d8548a8185f935ea65fa72a/62fd5dc7dd483b5d96b36bd8_Renouvellement%20Permis%20de%20conduire.jpg" alt="Renouvellement de permis" class="img-fluid mb-5 tm-img-about">
                            </div>
                        </div>
                        
                        <!-- Formulaire de demande (seulement si pas de demande en cours OU si permis expiré après approbation) -->
                        <?php if ($show_renewal_form): ?>
                            <div class="mt-5">
                                <h5><i class="fas fa-edit"></i> Nouvelle demande de renouvellement</h5>
                                <form class="tm-form" method="POST" action="renewal_request.php">
                                    <div class="form-group">
                                        <label for="numPermis">Numéro de Permis</label>
                                        <input type="text" id="numPermis" name="numPermis" class="form-control" value="<?php echo htmlspecialchars($citizen_profile['licence_number'] ?? $citizen_id); ?>" readonly>
                                    </div>
                                    <div class="form-group">
                                        <label for="current_expiry">* Date d'expiration actuelle</label>
                                        <input type="date" id="current_expiry" name="current_expiry" class="form-control" required>
                                        <small class="form-text text-muted">Veuillez indiquer la date d'expiration actuelle de votre permis</small>
                                    </div>
                                    <div class="form-group">
                                        <label for="reason">* Raison du renouvellement</label>
                                        <select id="reason" name="reason" class="form-control" required>
                                            <option value="">Sélectionner une raison</option>
                                            <option value="expiration">Expiration proche</option>
                                            <option value="lost">Permis perdu/volé</option>
                                            <option value="damaged">Permis endommagé</option>
                                            <option value="address_change">Changement d'adresse</option>
                                            <option value="other">Autre</option>
                                        </select>
                                    </div>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-paper-plane"></i> Soumettre la demande
                                    </button>
                                </form>
                            </div>
                        <?php endif; ?>
                    </section>
                </div>

                <!-- Points section -->
                <div class="tm-section-wrap">
                    <div class="tm-parallax" data-parallax="scroll" data-image-src="https://autotraffictickets.com/wp-content/uploads/2021/05/can-i-drive-in-ny-if-i-have-a-foreign-license.jpg"></div>
                    <section id="points" class="tm-section">
                        <h2 class="tm-text-primary">Mes Points</h2>
                        <hr class="mb-5">
                        <div class="row tm-row-about">
                            <div class="tm-col-about tm-col-about-l">
                                <div class="text-center mb-4">
                                    <div class="progress-circle" style="width: 150px; height: 150px; margin: 0 auto; position: relative;">
                                        <svg width="150" height="150">
                                            <circle cx="75" cy="75" r="65" stroke="#e0e0e0" stroke-width="10" fill="none"/>
                                            <circle cx="75" cy="75" r="65" stroke="<?php echo $remaining_points > 15 ? '#28a745' : ($remaining_points > 10 ? '#ffc107' : '#dc3545'); ?>" 
                                                    stroke-width="10" fill="none" 
                                                    stroke-dasharray="<?php echo 2 * M_PI * 65 * ($remaining_points / 30); ?> <?php echo 2 * M_PI * 65; ?>" 
                                                    stroke-dashoffset="0" transform="rotate(-90 75 75)"/>
                                            <text x="75" y="85" text-anchor="middle" font-size="24" font-weight="bold" 
                                                  fill="<?php echo $remaining_points > 15 ? '#28a745' : ($remaining_points > 10 ? '#ffc107' : '#dc3545'); ?>">
                                                <?php echo $remaining_points; ?>/30
                                            </text>
                                        </svg>
                                    </div>
                                </div>
                                <p class="mb-4">
                                    <strong>Points disponibles :</strong> <?php echo $remaining_points; ?> sur 30<br>
                                    <strong>Points déduits :</strong> <?php echo $deducted_points; ?><br>
                                    <strong>Nombre d'infractions :</strong> <?php echo count($violations); ?>
                                </p>
                                <?php if ($remaining_points <= 10): ?>
                                    <div class="alert alert-warning">
                                        <i class="fas fa-exclamation-triangle"></i> 
                                        <strong>Attention !</strong> Vous avez peu de points restants. 
                                        Soyez prudent sur la route pour éviter la suspension de votre permis.
                                    </div>
                                <?php elseif ($remaining_points <= 15): ?>
                                    <div class="alert alert-info">
                                        <i class="fas fa-info-circle"></i> 
                                        <strong>Attention !</strong> Vos points diminuent. 
                                        Respectez le code de la route.
                                    </div>
                                <?php else: ?>
                                    <div class="alert alert-success">
                                        <i class="fas fa-check-circle"></i> 
                                        <strong>Excellent !</strong> Vous avez encore beaucoup de points. 
                                        Continuez ainsi !
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="tm-col-about tm-col-about-r">
                                <img src="https://maroctl.com/wp-content/uploads/2021/02/Permis-de-conduire-a-point.jpg" alt="Gestion des points" class="img-fluid mb-5 tm-img-about">
                                <p>
                                    <strong>Historique des déductions :</strong><br>
                                    <?php if (!empty($violations)): ?>
                                        <?php foreach (array_slice($violations, 0, 3) as $violation): ?>
                                            • <?php echo date('d/m/Y', strtotime($violation['violation_date'])); ?> - 
                                              <?php echo $violation['points_deducted']; ?> points<br>
                                        <?php endforeach; ?>
                                        <?php if (count($violations) > 3): ?>
                                            ... et <?php echo count($violations) - 3; ?> autres infractions
                                        <?php endif; ?>
                                        <br><a href="#infractions" class="tm-text-primary" style="text-decoration: none; font-weight: 600; font-size: 14px; display: inline-block; margin-top: 8px; padding: 6px 12px; border: 1px solid #007bff; border-radius: 20px; transition: all 0.3s ease;" onmouseover="this.style.background='#007bff'; this.style.color='white';" onmouseout="this.style.background='transparent'; this.style.color='#007bff';">
                                            <i class="fas fa-arrow-down"></i> Voir tout l'historique
                                        </a>
                                    <?php else: ?>
                                        Aucune déduction de points
                                    <?php endif; ?>
                                </p>
                            </div>
                        </div>
                    </section>
                </div>

                <!-- Contact section -->
                <div class="tm-section-wrap">
                    <div class="tm-parallax" data-parallax="scroll" data-image-src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80"></div>
                    <section id="contact" class="tm-section">
                        <h2 class="tm-text-primary">Nous Contacter</h2>
                        <hr class="mb-5">
                        
                        <div class="row">
                            <div class="col-lg-8 mx-auto">
                                <div class="card shadow-lg border-0" style="border-radius: 15px; overflow: hidden;">
                                    <div class="card-body p-5">
                                        <div class="text-center mb-4">
                                            <i class="fas fa-envelope fa-3x tm-text-primary mb-3"></i>
                                            <h4 class="card-title">Contactez-nous</h4>
                                            <p class="text-muted">Une question ? Un problème ? N'hésitez pas à nous écrire !</p>
                </div>

                                        <!-- Messages de statut -->
                                        <div id="contact-message" class="alert" style="display: none;"></div>
                                        
                                        <form id="contact-form-private">
                        <div class="row">
                                                <div class="col-md-6 mb-3">
                                                    <label for="name" class="form-label">
                                                        <i class="fas fa-user"></i> Nom complet *
                                                    </label>
                                                    <input type="text" class="form-control" id="name" name="name" 
                                                           value="<?php echo htmlspecialchars($citizen_profile['full_name'] ?? ''); ?>" 
                                                           required style="border-radius: 10px; border: 2px solid #e9ecef; padding: 12px;">
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label for="email" class="form-label">
                                                        <i class="fas fa-envelope"></i> Email *
                                                    </label>
                                                    <input type="email" class="form-control" id="email" name="email" 
                                                           value="<?php echo htmlspecialchars($citizen_profile['email'] ?? ''); ?>" 
                                                           required style="border-radius: 10px; border: 2px solid #e9ecef; padding: 12px;">
                                    </div>
                                    </div>
                                            
                                            <div class="mb-3">
                                                <label for="inquiry" class="form-label">
                                                    <i class="fas fa-tag"></i> Sujet
                                                </label>
                                                <select class="form-control" id="inquiry" name="inquiry" style="border-radius: 10px; border: 2px solid #e9ecef; padding: 12px;">
                                                    <option value="">Sélectionner un sujet...</option>
                                                    <option value="Question sur mes infractions">Question sur mes infractions</option>
                                                    <option value="Problème avec mon compte">Problème avec mon compte</option>
                                                    <option value="Demande de renouvellement">Demande de renouvellement</option>
                                                    <option value="Contestation d'infraction">Contestation d'infraction</option>
                                                    <option value="Question sur les points">Question sur les points</option>
                                                    <option value="Autre">Autre</option>
                                        </select>
                                    </div>
                                            
                                            <div class="mb-4">
                                                <label for="message" class="form-label">
                                                    <i class="fas fa-comment"></i> Message *
                                                </label>
                                                <textarea class="form-control" id="message" name="message" rows="5" 
                                                          placeholder="Décrivez votre question ou problème en détail..." 
                                                          required style="border-radius: 10px; border: 2px solid #e9ecef; padding: 12px; resize: vertical;"></textarea>
                                    </div>
                                            
                                            <div class="text-center">
                                                <button type="submit" class="btn btn-primary btn-lg px-5" 
                                                        style="border-radius: 25px; padding: 12px 30px; font-weight: 600; background: linear-gradient(45deg, #007bff, #0056b3); border: none; box-shadow: 0 4px 15px rgba(0,123,255,0.3);">
                                                    <i class="fas fa-paper-plane me-2"></i> Envoyer le message
                                                </button>
                                    </div>
                                </form>

                                <script>
                                document.getElementById('contact-form-private').addEventListener('submit', function(e) {
                                    e.preventDefault();
                                    
                                    const formData = new FormData(this);
                                    const messageDiv = document.getElementById('contact-message');
                                    
                                    // Afficher un message de chargement
                                    messageDiv.innerHTML = '<div class="alert alert-info">Envoi en cours...</div>';
                                    messageDiv.style.display = 'block';
                                    
                                    fetch('contact_handler.php', {
                                        method: 'POST',
                                        body: formData
                                    })
                                    .then(response => response.json())
                                    .then(data => {
                                        if (data.success) {
                                            messageDiv.innerHTML = '<div class="alert alert-success">' + data.message + '</div>';
                                            document.getElementById('contact-form-private').reset();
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
                            </div>
                        </div>
                    </div>
                    </section>
                </div>

                <!-- Copyright -->
                <div class="tm-section-wrap tm-copyright row">
                    <div class="col-12">
                        <div class="text-right">
                            Copyright 2025 E-Permis - Connecté en tant que <?php echo htmlspecialchars($user_role); ?>
                        </div>
                    </div>
                </div>
            </div> <!-- .tm-main -->                      
        </div> <!-- .row -->
    </div> <!-- .container-fluid -->
    
    <!-- Plugins -->
    <!-- jQuery DOIT être chargé EN PREMIER -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    
    <!-- Puis tous les autres scripts qui dépendent de jQuery -->
    <script src="templatemo_555_upright/js/jquery.singlePageNav.min.js"></script>
    <script src="templatemo_555_upright/js/parallax/parallax.min.js"></script>
    <script src="templatemo_555_upright/js/imagesloaded.pkgd.min.js"></script>
    <script src="templatemo_555_upright/js/isotope.pkgd.min.js"></script>
    <script src="templatemo_555_upright/js/jquery.magnific-popup.min.js"></script>
    <script src="templatemo_555_upright/slick/slick.min.js"></script>
    <script src="templatemo_555_upright/js/templatemo-script.js"></script>
    
    <!-- DataTables CSS et JS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">
    
    <script type="text/javascript" src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>

    <script>
    $(document).ready(function() {
        // Vérifier que le tableau existe et a des colonnes
        if ($('#violationsTable').length && $('#violationsTable thead th').length > 0) {
            // Vérifier s'il y a des données dans le tbody (en excluant la ligne "aucune infraction")
            var hasData = $('#violationsTable tbody tr').length > 0 && 
                         !$('#violationsTable tbody tr td').text().includes('Aucune infraction');
            
            // Initialiser DataTables seulement s'il y a des données
            if (hasData) {
                setTimeout(function() {
                    $('#violationsTable').DataTable({
                "language": {
                    "lengthMenu": "Afficher _MENU_ entrées par page",
                    "zeroRecords": "Aucun enregistrement trouvé",
                    "info": "Affichage de _START_ à _END_ sur _TOTAL_ entrées",
                    "infoEmpty": "Affichage de 0 à 0 sur 0 entrées",
                    "infoFiltered": "(filtré à partir de _MAX_ entrées au total)",
                    "search": "Rechercher:",
                    "paginate": {
                        "first": "Premier",
                        "last": "Dernier",
                        "next": "Suivant",
                        "previous": "Précédent"
                    },
                    "emptyTable": "Aucune infraction enregistrée",
                    "zeroRecords": "Aucune infraction trouvée"
                },
                "responsive": true,
                "pageLength": 10,
                "order": [[ 0, "desc" ]], // Trier par date décroissante
                "columnDefs": [
                    { "orderable": true, "targets": [0, 1, 2, 3, 4, 5] },
                    { "className": "text-center", "targets": [3, 4, 5] }
                ],
                "dom": 'Bfrtip',
                "buttons": [
                    {
                        extend: 'excel',
                        text: '<i class="fas fa-file-excel"></i> Excel',
                        className: 'btn btn-success btn-sm'
                    },
                    {
                        extend: 'pdf',
                        text: '<i class="fas fa-file-pdf"></i> PDF',
                        className: 'btn btn-danger btn-sm'
                    },
                    {
                        extend: 'print',
                        text: '<i class="fas fa-print"></i> Imprimer',
                        className: 'btn btn-info btn-sm'
                    }
                ]
            });
                }, 1000);
            } else {
                console.log('Tableau vide - DataTables non initialisé pour éviter les erreurs');
            }
        } else {
            console.log('Tableau violationsTable non trouvé ou sans colonnes');
        }
        
        // Initialiser l'effet parallax comme dans index.php
        if (typeof $.fn.parallax !== 'undefined') {
            $('.tm-parallax').parallax({
                speed: 0.5
            });
        }
    });
    </script>

    
    <!-- Logout Script -->
    <script>
        function logout() {
            if (confirm('Êtes-vous sûr de vouloir vous déconnecter ?')) {
                // Clear client-side session data
                localStorage.clear();
                sessionStorage.clear();
                // Redirect to logout page
                window.location.href = 'logout.php';
            }
        }
    </script>

    <script>
    // Initialisation complète de la navigation et du parallax
    $(document).ready(function() {
        // 1. Appliquer les images de fond
        $('.tm-parallax').each(function() {
            var imageSrc = $(this).data('image-src');
            if (imageSrc) {
                $(this).css('background-image', 'url(' + imageSrc + ')');
            }
        });
        
        // 2. Initialiser le parallax
        $('.tm-parallax').parallax({
            speed: 0.5
        });
        
        // 3. Initialiser la navigation avec scroll spy
        $("#tm-main-nav").singlePageNav({
            filter: ':not(.external)',
            offset: 80,
            updateHash: true,
            beforeStart: function() {
                // Retirer la classe active de tous les liens
                $('.tm-main-nav .nav-link').removeClass('active');
            },
            onComplete: function() {
                // Ajouter la classe active au lien correspondant
                var currentSection = window.location.hash;
                if (currentSection) {
                    $('.tm-main-nav .nav-link[href="' + currentSection + '"]').addClass('active');
                } else {
                    $('.tm-main-nav .nav-link[href="#home"]').addClass('active');
                }
            }
        });
        
        // 4. Gestion du clic sur les liens du menu
        $('.tm-main-nav .nav-link').click(function(e) {
            e.preventDefault();
            var target = $(this).attr('href');
            if (target && target !== '#') {
                $('html, body').animate({
                    scrollTop: $(target).offset().top - 80
                }, 800);
            }
        });
    });
    </script>


</body>
</html>