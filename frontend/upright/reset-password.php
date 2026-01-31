<?php
session_start();

// Configuration DB
require_once(__DIR__ . '/../E-PERMIS/config/db_conn.php');

$message = '';
$error = '';
$token_valid = false;
$user_info = null;

// Vérifier le token
$token = $_GET['token'] ?? '';

if (empty($token)) {
    $error = "Token de réinitialisation manquant ou invalide.";
} else {
    // Vérifier si le token existe et est valide
    $sql = "SELECT prt.*, cp.full_name, cp.email 
            FROM password_reset_tokens prt 
            JOIN citizen_profile cp ON prt.licence_no = cp.licence_number 
            WHERE prt.token = ? AND prt.used = FALSE AND prt.expires_at > NOW()";
    
    $stmt = mysqli_stmt_init($con);
    if (mysqli_stmt_prepare($stmt, $sql)) {
        mysqli_stmt_bind_param($stmt, "s", $token);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $user_info = mysqli_fetch_assoc($result);
        
        if ($user_info) {
            $token_valid = true;
        } else {
            $error = "Token de réinitialisation invalide ou expiré. Veuillez faire une nouvelle demande.";
        }
    } else {
        $error = "Erreur de base de données. Veuillez réessayer.";
    }
}

// Traitement du formulaire de réinitialisation
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $token_valid) {
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    if (empty($new_password) || empty($confirm_password)) {
        $error = "Veuillez remplir tous les champs.";
    } elseif (strlen($new_password) < 6) {
        $error = "Le mot de passe doit contenir au moins 6 caractères.";
    } elseif ($new_password !== $confirm_password) {
        $error = "Les mots de passe ne correspondent pas.";
    } else {
        // Mettre à jour le mot de passe dans citizen_auth
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        
        // D'abord, récupérer le citizen_id à partir du licence_number
        $get_citizen_id_sql = "SELECT citizen_id FROM citizen_profile WHERE licence_number = ?";
        $get_citizen_id_stmt = mysqli_stmt_init($con);
        
        if (mysqli_stmt_prepare($get_citizen_id_stmt, $get_citizen_id_sql)) {
            mysqli_stmt_bind_param($get_citizen_id_stmt, "s", $user_info['licence_no']);
            mysqli_stmt_execute($get_citizen_id_stmt);
            $citizen_id_result = mysqli_stmt_get_result($get_citizen_id_stmt);
            $citizen_id_row = mysqli_fetch_assoc($citizen_id_result);
            
            if ($citizen_id_row) {
                $citizen_id = $citizen_id_row['citizen_id'];
                
                // Maintenant mettre à jour le mot de passe dans citizen_auth
                $update_sql = "UPDATE citizen_auth SET password = ? WHERE citizen_id = ?";
                $update_stmt = mysqli_stmt_init($con);
                
                if (mysqli_stmt_prepare($update_stmt, $update_sql)) {
                    mysqli_stmt_bind_param($update_stmt, "ss", $hashed_password, $citizen_id);
            
                    if (mysqli_stmt_execute($update_stmt)) {
                        // Marquer le token comme utilisé
                        $mark_used_sql = "UPDATE password_reset_tokens SET used = TRUE WHERE token = ?";
                        $mark_used_stmt = mysqli_stmt_init($con);
                        
                        if (mysqli_stmt_prepare($mark_used_stmt, $mark_used_sql)) {
                            mysqli_stmt_bind_param($mark_used_stmt, "s", $token);
                            mysqli_stmt_execute($mark_used_stmt);
                        }
                        
                        $message = "Votre mot de passe a été réinitialisé avec succès ! Vous pouvez maintenant vous connecter.";
                        $token_valid = false; // Empêcher l'affichage du formulaire
                    } else {
                        $error = "Erreur lors de la mise à jour du mot de passe. Veuillez réessayer.";
                    }
                } else {
                    $error = "Erreur de base de données lors de la mise à jour du mot de passe.";
                }
            } else {
                $error = "Impossible de trouver l'ID du citoyen. Veuillez réessayer.";
            }
        } else {
            $error = "Erreur de base de données lors de la récupération de l'ID du citoyen.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réinitialiser le mot de passe - E-Permis</title>
    <link rel="icon" type="image/png" href="https://simo.numerethic.com/E-PERMIS/public/img/Epermis_Logo.png">
    <link href="https://fonts.googleapis.com/css2?family=Kumbh+Sans&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="templatemo_555_upright/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="templatemo_555_upright/css/bootstrap.min.css">
    <link rel="stylesheet" href="templatemo_555_upright/css/templatemo-upright.css">
    
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Kumbh Sans', sans-serif;
        }
        
        .reset-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            padding: 40px;
            max-width: 500px;
            width: 90%;
            text-align: center;
        }
        
        .reset-icon {
            font-size: 4rem;
            color: #667eea;
            margin-bottom: 20px;
        }
        
        .form-control {
            border-radius: 10px;
            border: 2px solid #e9ecef;
            padding: 15px;
            font-size: 16px;
            transition: all 0.3s ease;
        }
        
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        
        .btn-reset {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 10px;
            padding: 15px 30px;
            color: white;
            font-weight: 600;
            font-size: 16px;
            transition: all 0.3s ease;
            width: 100%;
        }
        
        .btn-reset:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
            color: white;
        }
        
        .alert {
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 20px;
            border: none;
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
            border-left: 4px solid #28a745;
        }
        
        .alert-danger {
            background: #f8d7da;
            color: #721c24;
            border-left: 4px solid #dc3545;
        }
        
        .back-to-login {
            margin-top: 20px;
        }
        
        .back-to-login a {
            color: #667eea;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease;
        }
        
        .back-to-login a:hover {
            color: #764ba2;
            text-decoration: underline;
        }
        
        .user-info {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 20px;
            text-align: left;
        }
        
        .password-strength {
            margin-top: 5px;
            font-size: 12px;
        }
        
        .strength-weak { color: #dc3545; }
        .strength-medium { color: #ffc107; }
        .strength-strong { color: #28a745; }
    </style>
</head>
<body>
    <div class="reset-container">
        <div class="reset-icon">
            <i class="fas fa-lock"></i>
        </div>
        
        <h2 class="mb-4">Réinitialiser le mot de passe</h2>
        
        <?php if ($message): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle me-2"></i>
                <?php echo $message; ?>
            </div>
            <div class="back-to-login">
                <a href="login.php">
                    <i class="fas fa-sign-in-alt me-2"></i>
                    Se connecter
                </a>
            </div>
        <?php elseif ($error): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <?php echo $error; ?>
            </div>
            <div class="back-to-login">
                <a href="forgot-password.php">
                    <i class="fas fa-arrow-left me-2"></i>
                    Nouvelle demande
                </a>
            </div>
        <?php elseif ($token_valid && $user_info): ?>
            <div class="user-info">
                <h6><i class="fas fa-user me-2"></i>Informations du compte</h6>
                <p class="mb-1"><strong>Nom :</strong> <?php echo htmlspecialchars($user_info['full_name']); ?></p>
                <p class="mb-0"><strong>Email :</strong> <?php echo htmlspecialchars($user_info['email']); ?></p>
            </div>
            
            <form method="POST" action="">
                <div class="form-group mb-4">
                    <label for="new_password" class="form-label text-start d-block">
                        <i class="fas fa-key me-2"></i>Nouveau mot de passe
                    </label>
                    <input type="password" 
                           class="form-control" 
                           id="new_password" 
                           name="new_password" 
                           placeholder="Saisissez votre nouveau mot de passe"
                           minlength="6"
                           required>
                    <div class="password-strength" id="password-strength"></div>
                </div>
                
                <div class="form-group mb-4">
                    <label for="confirm_password" class="form-label text-start d-block">
                        <i class="fas fa-key me-2"></i>Confirmer le mot de passe
                    </label>
                    <input type="password" 
                           class="form-control" 
                           id="confirm_password" 
                           name="confirm_password" 
                           placeholder="Confirmez votre nouveau mot de passe"
                           minlength="6"
                           required>
                </div>
                
                <button type="submit" class="btn btn-reset">
                    <i class="fas fa-save me-2"></i>
                    Réinitialiser le mot de passe
                </button>
            </form>
            
            <div class="back-to-login">
                <a href="login.php">
                    <i class="fas fa-arrow-left me-2"></i>
                    Retour à la connexion
                </a>
            </div>
        <?php endif; ?>
    </div>
    
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="templatemo_555_upright/js/bootstrap.min.js"></script>
    
    <script>
        // Vérification de la force du mot de passe
        document.getElementById('new_password').addEventListener('input', function() {
            const password = this.value;
            const strengthDiv = document.getElementById('password-strength');
            
            if (password.length === 0) {
                strengthDiv.innerHTML = '';
                return;
            }
            
            let strength = 0;
            let strengthText = '';
            
            if (password.length >= 6) strength++;
            if (password.length >= 8) strength++;
            if (/[A-Z]/.test(password)) strength++;
            if (/[a-z]/.test(password)) strength++;
            if (/[0-9]/.test(password)) strength++;
            if (/[^A-Za-z0-9]/.test(password)) strength++;
            
            if (strength < 3) {
                strengthText = '<span class="strength-weak">Faible</span>';
            } else if (strength < 5) {
                strengthText = '<span class="strength-medium">Moyen</span>';
            } else {
                strengthText = '<span class="strength-strong">Fort</span>';
            }
            
            strengthDiv.innerHTML = 'Force du mot de passe: ' + strengthText;
        });
        
        // Vérification de la correspondance des mots de passe
        document.getElementById('confirm_password').addEventListener('input', function() {
            const password = document.getElementById('new_password').value;
            const confirmPassword = this.value;
            
            if (confirmPassword.length > 0) {
                if (password === confirmPassword) {
                    this.style.borderColor = '#28a745';
                } else {
                    this.style.borderColor = '#dc3545';
                }
            } else {
                this.style.borderColor = '#e9ecef';
            }
        });
    </script>
</body>
</html>
