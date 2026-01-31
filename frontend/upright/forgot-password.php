<?php
session_start();

// Configuration DB
require_once(__DIR__ . '/../E-PERMIS/config/db_conn.php');

// Inclure les fonctions de réinitialisation
require_once 'includes/password-reset.inc.php';

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $licence_no = trim($_POST['licence_no'] ?? '');
    $email = trim($_POST['email'] ?? '');
    
    if (empty($licence_no) || empty($email)) {
        $error = "Veuillez saisir votre numéro de permis et votre adresse email.";
    } else {
        // Vérifier si le numéro de permis ET l'email correspondent
        $sql = "SELECT email, full_name FROM citizen_profile WHERE licence_number = ? AND email = ?";
        $stmt = mysqli_stmt_init($con);
        
        if (mysqli_stmt_prepare($stmt, $sql)) {
            mysqli_stmt_bind_param($stmt, "ss", $licence_no, $email);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            $user = mysqli_fetch_assoc($result);
            
            if ($user) {
                // Générer un token unique
                $token = bin2hex(random_bytes(32));
                $expires_at = date('Y-m-d H:i:s', strtotime('+1 hour'));
                
                // Supprimer les anciens tokens pour ce permis
                $delete_sql = "DELETE FROM password_reset_tokens WHERE licence_no = ?";
                $delete_stmt = mysqli_stmt_init($con);
                if (mysqli_stmt_prepare($delete_stmt, $delete_sql)) {
                    mysqli_stmt_bind_param($delete_stmt, "s", $licence_no);
                    mysqli_stmt_execute($delete_stmt);
                }
                
                // Insérer le nouveau token
                $insert_sql = "INSERT INTO password_reset_tokens (licence_no, email, token, expires_at) VALUES (?, ?, ?, ?)";
                $insert_stmt = mysqli_stmt_init($con);
                
                if (mysqli_stmt_prepare($insert_stmt, $insert_sql)) {
                    mysqli_stmt_bind_param($insert_stmt, "ssss", $licence_no, $user['email'], $token, $expires_at);
                    
                    if (mysqli_stmt_execute($insert_stmt)) {
                        // Générer le lien de réinitialisation
                        $reset_link = "http://" . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']) . "/reset-password.php?token=" . $token;
                        
                        // Envoyer l'email de réinitialisation
                        $email_sent = sendPasswordResetEmail($user['email'], $user['full_name'], $reset_link);
                        
                        if ($email_sent) {
                            $message = "Un lien de réinitialisation a été envoyé à votre adresse email : <strong>" . htmlspecialchars($user['email']) . "</strong><br><br>";
                            $message .= "Vérifiez votre boîte de réception et suivez les instructions pour réinitialiser votre mot de passe.<br><br>";
                            
                            // En mode développement, afficher aussi le lien
                            if (isLocalDevelopment()) {
                                $message .= "<div style='background: #f8f9fa; padding: 15px; border-radius: 8px; margin-top: 15px;'>";
                                $message .= "<strong>Mode développement :</strong><br>";
                                $message .= "Lien de réinitialisation :<br>";
                                $message .= "<a href='" . $reset_link . "' target='_blank' style='color: #007bff; word-break: break-all;'>" . $reset_link . "</a><br>";
                                $message .= "<small style='color: #6c757d;'>Ce lien expire dans 1 heure.</small>";
                                $message .= "</div>";
                            }
                        } else {
                            $error = "Erreur lors de l'envoi de l'email. Veuillez réessayer ou contacter le support.";
                        }
                    } else {
                        $error = "Erreur lors de la génération du token. Veuillez réessayer.";
                    }
                } else {
                    $error = "Erreur de base de données. Veuillez réessayer.";
                }
            } else {
                $error = "Aucun compte trouvé avec ce numéro de permis et cette adresse email. Vérifiez vos informations.";
            }
        } else {
            $error = "Erreur de base de données. Veuillez réessayer.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mot de passe oublié - E-Permis</title>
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
        
        .info-box {
            background: #e3f2fd;
            border: 1px solid #bbdefb;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 20px;
            color: #1565c0;
        }
    </style>
</head>
<body>
    <div class="reset-container">
        <div class="reset-icon">
            <i class="fas fa-key"></i>
        </div>
        
        <h2 class="mb-4">Mot de passe oublié</h2>
        <p class="text-muted mb-4">Saisissez votre numéro de permis et votre adresse email pour recevoir un lien de réinitialisation</p>
        
        <?php if ($message): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle me-2"></i>
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <?php if (!$message): ?>
            <div class="info-box">
                <i class="fas fa-info-circle me-2"></i>
                <strong>Note :</strong> Le système d'envoi d'email sera configuré lors de l'hébergement. 
                Pour l'instant, le lien de réinitialisation sera affiché directement après validation de vos informations.
            </div>
            
            <form method="POST" action="">
                <div class="form-group mb-4">
                    <label for="licence_no" class="form-label text-start d-block">
                        <i class="fas fa-id-card me-2"></i>Numéro de permis
                    </label>
                    <input type="text" 
                           class="form-control" 
                           id="licence_no" 
                           name="licence_no" 
                           placeholder="Ex: 12/345678" 
                           pattern="[0-9]{2}\/[0-9]{6}"
                           value="<?php echo htmlspecialchars($_POST['licence_no'] ?? ''); ?>"
                           required>
                    <small class="form-text text-muted">Format: XX/XXXXXX</small>
                </div>
                
                <div class="form-group mb-4">
                    <label for="email" class="form-label text-start d-block">
                        <i class="fas fa-envelope me-2"></i>Adresse email
                    </label>
                    <input type="email" 
                           class="form-control" 
                           id="email" 
                           name="email" 
                           placeholder="votre@email.com"
                           value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                           required>
                    <small class="form-text text-muted">L'email associé à votre compte</small>
                </div>
                
                <button type="submit" class="btn btn-reset">
                    <i class="fas fa-paper-plane me-2"></i>
                    Envoyer le lien de réinitialisation
                </button>
            </form>
        <?php endif; ?>
        
        <div class="back-to-login">
            <a href="login.php">
                <i class="fas fa-arrow-left me-2"></i>
                Retour à la connexion
            </a>
        </div>
    </div>
    
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="templatemo_555_upright/js/bootstrap.min.js"></script>
</body>
</html>
