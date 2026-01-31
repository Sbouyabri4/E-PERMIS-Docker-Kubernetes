<?php


// Démarrer une session spécifique pour l'interface utilisateur
session_name('FRONTEND_SESSION');
session_start();

// Vérifier si l'utilisateur est déjà connecté
if (isset($_SESSION['front_citizen_id']) && isset($_SESSION['front_user_role'])) {
    header('Location: index_private.php');
    exit();
}

// Configuration DB - Même base que E-FINE

require_once __DIR__ . '/../E-PERMIS/config/db_conn.php';

// require_once(__DIR__ . '/../E-PERMIS/config/db_conn.php');

$error = "";
$success = "";

// Traitement du formulaire d'inscription
if (isset($_POST["submit"])) {
    $email = $_POST["email"];
    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];
    $full_name = $_POST["full_name"];
    $phone = $_POST["phone"];
    $licence_number = strtoupper(trim($_POST["licence_number"]));
    
    // Validations
    if (empty($email) || empty($password) || empty($full_name) || empty($licence_number)) {
        $error = "Veuillez remplir tous les champs obligatoires";
    } elseif ($password !== $confirm_password) {
        $error = "Les mots de passe ne correspondent pas";
    } elseif (strlen($password) < 6) {
        $error = "Le mot de passe doit contenir au moins 6 caractères";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Adresse email invalide";
    } elseif (!preg_match('/^\d{2}\/\d{6}$/', $licence_number)) {
        $error = "Le numéro de permis doit être au format 2 chiffres / 6 chiffres (ex: 12/345678)";
    } else {
        // Vérifier si l'email existe déjà dans la table citoyens
        $sql = "SELECT email FROM citizen_auth WHERE email = ?";
        $stmt = mysqli_stmt_init($con);
        if (mysqli_stmt_prepare($stmt, $sql)) {
            mysqli_stmt_bind_param($stmt, "s", $email);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            
            if (mysqli_fetch_assoc($result)) {
                $error = "Cette adresse email est déjà utilisée";
            } else {
                // Vérifier si le numéro de permis existe déjà
                $sql2 = "SELECT licence_number FROM citizen_profile WHERE licence_number = ?";
                $stmt2 = mysqli_stmt_init($con);
                if (mysqli_stmt_prepare($stmt2, $sql2)) {
                    mysqli_stmt_bind_param($stmt2, "s", $licence_number);
                    mysqli_stmt_execute($stmt2);
                    $result2 = mysqli_stmt_get_result($stmt2);
                    
                    if (mysqli_fetch_assoc($result2)) {
                        $error = "Ce numéro de permis est déjà utilisé";
                    } else {
                        // Générer un ID citoyen unique
                        $citizen_id = 'CIT' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
                        
                        // Insérer dans citizen_auth
                        $sql = "INSERT INTO citizen_auth (citizen_id, email, password, role, status, created_at) VALUES (?, ?, ?, 'Citoyen', 'Actif', NOW())";
                        $stmt = mysqli_stmt_init($con);
                        if (mysqli_stmt_prepare($stmt, $sql)) {
                            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                            mysqli_stmt_bind_param($stmt, "sss", $citizen_id, $email, $hashedPassword);
                            
                            if (mysqli_stmt_execute($stmt)) {
                                // Ajouter le profil dans citizen_profile
                                $sql3 = "INSERT INTO citizen_profile (citizen_id, licence_number, full_name, email, phone, points_remaining, status, created_at) VALUES (?, ?, ?, ?, ?, ?, 'Valide', NOW())";
                                $stmt3 = mysqli_stmt_init($con);
                                if (mysqli_stmt_prepare($stmt3, $sql3)) {
                                    $points_remaining = 30; // 30 points au lieu de 12
                                    mysqli_stmt_bind_param($stmt3, "sssssi", $citizen_id, $licence_number, $full_name, $email, $phone, $points_remaining);
                                    mysqli_stmt_execute($stmt3);
                                }
                                
                                // SYNCHRONISER LES INFRACTIONS EXISTANTES
                                $sql_sync = "SELECT * FROM fine WHERE licence_no = ? ORDER BY violation_date DESC";
                                $stmt_sync = mysqli_stmt_init($con);
                                if (mysqli_stmt_prepare($stmt_sync, $sql_sync)) {
                                    mysqli_stmt_bind_param($stmt_sync, "s", $licence_number);
                                    mysqli_stmt_execute($stmt_sync);
                                    $result_sync = mysqli_stmt_get_result($stmt_sync);
                                    
                                    $total_points_deducted = 0;
                                    $violations_synced = 0;
                                    
                                    while ($violation = mysqli_fetch_assoc($result_sync)) {
                                        // Vérifier si l'infraction existe déjà dans citizen_violations
                                        $check_sql = "SELECT * FROM citizen_violations WHERE citizen_id = ? AND licence_number = ? AND violation_type = ? AND violation_date = ?";
                                        $check_stmt = mysqli_stmt_init($con);
                                        
                                        if (mysqli_stmt_prepare($check_stmt, $check_sql)) {
                                            mysqli_stmt_bind_param($check_stmt, "ssss", $citizen_id, $licence_number, $violation['violation'], $violation['violation_date']);
                                            mysqli_stmt_execute($check_stmt);
                                            $check_result = mysqli_stmt_get_result($check_stmt);
                                            
                                            if (mysqli_num_rows($check_result) == 0) {
                                                // L'infraction n'existe pas encore, l'ajouter
                                                $violation_id = 'VIO' . str_pad(rand(1, 99999), 5, '0', STR_PAD_LEFT);
                                                $insert_violation_sql = "INSERT INTO citizen_violations (violation_id, citizen_id, licence_number, violation_type, fine_amount, points_deducted, location, officer_name, violation_date, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
                                                $insert_violation_stmt = mysqli_stmt_init($con);
                                                
                                                if (mysqli_stmt_prepare($insert_violation_stmt, $insert_violation_sql)) {
                                                    $status = 'Pending';
                                                    $officer_name = 'Officier Admin';
                                                    mysqli_stmt_bind_param($insert_violation_stmt, "ssssisssss", $violation_id, $citizen_id, $licence_number, $violation['violation'], $violation['amount'], $violation['points'], $violation['location'], $officer_name, $violation['violation_date'], $status);
                                                    
                                                    if (mysqli_stmt_execute($insert_violation_stmt)) {
                                                        $total_points_deducted += (int)$violation['points'];
                                                        $violations_synced++;
                                                    }
                                                }
                                            }
                                        }
                                    }
                                    
                                    // Mettre à jour les points du citoyen en fonction des infractions synchronisées
                                    $final_points = max(0, min(30, 30 - $total_points_deducted));
                                    
                                    $update_points_sql = "UPDATE citizen_profile SET points_remaining = ? WHERE citizen_id = ?";
                                    $update_points_stmt = mysqli_stmt_init($con);
                                    if (mysqli_stmt_prepare($update_points_stmt, $update_points_sql)) {
                                        mysqli_stmt_bind_param($update_points_stmt, "is", $final_points, $citizen_id);
                                        mysqli_stmt_execute($update_points_stmt);
                                    }
                                    
                                    // Créer l'entrée dans l'historique des points
                                    $sql4 = "INSERT INTO citizen_points_history (history_id, citizen_id, licence_number, transaction_type, points_change, points_before, points_after, reason, transaction_date) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())";
                                    $stmt4 = mysqli_stmt_init($con);
                                    if (mysqli_stmt_prepare($stmt4, $sql4)) {
                                        $history_id = 'H' . time() . rand(100, 999);
                                        $transaction_type = $violations_synced > 0 ? 'Account_Creation_With_Violations' : 'Account_Creation';
                                        $points_change = -$total_points_deducted;
                                        $points_before = 30;
                                        $points_after = $final_points;
                                        $reason = $violations_synced > 0 ? "Initialisation du compte avec $violations_synced infraction(s) synchronisée(s)" : 'Initialisation du compte';
                                        mysqli_stmt_bind_param($stmt4, "ssssiiis", $history_id, $citizen_id, $licence_number, $transaction_type, $points_change, $points_before, $points_after, $reason);
                                        mysqli_stmt_execute($stmt4);
                                    }
                                }
                                
                                $success = "Compte créé avec succès ! Redirection vers votre espace personnel...";
                                // Connecter automatiquement l'utilisateur et rediriger
                                $_SESSION["front_citizen_id"] = $citizen_id;
                                $_SESSION["front_email"] = $email;
                                $_SESSION["front_user_role"] = "Citoyen";
                                
                                // Rediriger vers la version privée d'Upright
                                header("location: index_private.php");
                                exit();
                            } else {
                                $error = "Erreur lors de la création du compte";
                            }
                        } else {
                            $error = "Erreur de base de données";
                        }
                    }
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - E-Permis</title>
    <link rel="icon" type="image/png" href="https://simo.numerethic.com/E-PERMIS/public/img/Epermis_Logo.png">
    <link href="https://fonts.googleapis.com/css2?family=Kumbh+Sans&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="templatemo_555_upright/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="templatemo_555_upright/css/bootstrap.min.css">
    <link rel="stylesheet" href="templatemo_555_upright/css/templatemo-upright.css">
    
    <style>
        .register-container {
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .register-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            padding: 40px;
            width: 100%;
            max-width: 450px;
            text-align: center;
        }
        
        .register-logo {
            margin-bottom: 30px;
        }
        
        .register-logo h1 {
            color: #333;
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 10px;
        }
        
        .register-logo p {
            color: #666;
            font-size: 1.1rem;
        }
        
        .form-group {
            margin-bottom: 20px;
            text-align: left;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 500;
        }
        
        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e1e5e9;
            border-radius: 10px;
            font-size: 16px;
            transition: all 0.3s ease;
        }
        
        .form-control:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        .btn-register {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
        }
        
        .error-message {
            background: #fee;
            color: #c33;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 1px solid #fcc;
        }
        
        .success-message {
            background: #efe;
            color: #363;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 1px solid #cfc;
        }
        
        .login-link {
            margin-top: 20px;
            color: #666;
        }
        
        .login-link a {
            color: #667eea;
            text-decoration: none;
            font-weight: 500;
        }
        
        .login-link a:hover {
            text-decoration: underline;
        }
        
        .form-row {
            display: flex;
            gap: 15px;
        }
        
        .form-row .form-group {
            flex: 1;
        }
    </style>
</head>
<body>
    <div class="register-container">
        <div class="register-card">
            <div class="register-logo">
                <h1>E-Permis</h1>
                <p>Créez votre compte personnel</p>
            </div>
            
            <?php if (!empty($error)): ?>
                <div class="error-message">
                    <i class="fas fa-exclamation-triangle"></i> <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>
            
            <?php if (!empty($success)): ?>
                <div class="success-message">
                    <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>
            
            <form method="post" action="">
                <div class="form-group">
                    <label for="full_name">
                        <i class="fas fa-user"></i> Nom complet *
                    </label>
                    <input type="text" id="full_name" name="full_name" class="form-control" 
                           placeholder="Votre nom complet" required>
                </div>
                
                <div class="form-group">
                    <label for="licence_number">
                        <i class="fas fa-id-card"></i> Numéro de Permis *
                    </label>
                    <input type="text" id="licence_number" name="licence_number" class="form-control" 
                           placeholder="Ex: 00/000000" required>
                    <small class="form-text text-muted">Format: 2 chiffres / 6 chiffres (ex: 12/345678)</small>
                </div>
                
                <div class="form-group">
                    <label for="email">
                        <i class="fas fa-envelope"></i> Adresse Email *
                    </label>
                    <input type="email" id="email" name="email" class="form-control" 
                           placeholder="votre@email.com" required>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="password">
                            <i class="fas fa-lock"></i> Mot de passe *
                        </label>
                        <input type="password" id="password" name="password" class="form-control" 
                               placeholder="Min. 6 caractères" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="confirm_password">
                            <i class="fas fa-lock"></i> Confirmer *
                        </label>
                        <input type="password" id="confirm_password" name="confirm_password" class="form-control" 
                               placeholder="Répéter le mot de passe" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="phone">
                        <i class="fas fa-phone"></i> Téléphone
                    </label>
                    <input type="tel" id="phone" name="phone" class="form-control" 
                           placeholder="+212 6XX XXX XXX">
                </div>
                
                <button type="submit" name="submit" class="btn-register">
                    <i class="fas fa-user-plus"></i> Créer mon compte
                </button>
            </form>
            
            <div class="login-link">
                <p>Vous avez déjà un compte ? <a href="login.php">Se connecter</a></p>
            </div>
        </div>
    </div>
</body>
</html>
