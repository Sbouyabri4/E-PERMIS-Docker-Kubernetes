<?php

// Démarrer une session spécifique pour l'interface utilisateur
session_name('FRONTEND_SESSION');
session_start();

// (Front) Vérifier si l'utilisateur est déjà connecté côté frontend
if (isset($_SESSION['front_citizen_id']) && isset($_SESSION['front_user_role'])) {
    // Rediriger vers la page principale
    header('Location: index_private.php');
    exit();
}

// Configuration DB

require_once __DIR__ . '/../E-PERMIS/config/db_conn.php';

// require_once(__DIR__ . '/../E-PERMIS/config/db_conn.php');
// require_once('/var/www/html/E-PERMIS/config/db_conn.php');
// require_once($_SERVER['DOCUMENT_ROOT'].'/E-PERMIS/config/db_conn.php');
$error = "";

// Traitement du formulaire de connexion
if (isset($_POST["submit"])) {
    $email = $_POST["email"];
    $password = $_POST["password"];
    
    if (empty($email) || empty($password)) {
        $error = "Veuillez remplir tous les champs";
    } else {
        // Vérifier l'utilisateur dans la table citoyens
        $sql = "SELECT * FROM citizen_auth WHERE email = ? AND status = 'Actif'";
        $stmt = mysqli_stmt_init($con);
        if (mysqli_stmt_prepare($stmt, $sql)) {
            mysqli_stmt_bind_param($stmt, "s", $email);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            
            if ($row = mysqli_fetch_assoc($result)) {
                if (password_verify($password, $row["password"])) {
                    // (Front) Connexion réussie côté frontend
                    $_SESSION["front_citizen_id"] = $row["citizen_id"];
                    $_SESSION["front_email"] = $row["email"];
                    $_SESSION["front_user_role"] = $row["role"];
                    
                    // Mettre à jour la dernière connexion
                    $update_sql = "UPDATE citizen_auth SET last_login = NOW() WHERE citizen_id = ?";
                    $update_stmt = mysqli_stmt_init($con);
                    if (mysqli_stmt_prepare($update_stmt, $update_sql)) {
                        mysqli_stmt_bind_param($update_stmt, "s", $row["citizen_id"]);
                        mysqli_stmt_execute($update_stmt);
                    }
                    
                    // Redirection vers la page principale privée
                    header("location: index_private.php");
                    exit();
                } else {
                    $error = "Mot de passe incorrect";
                }
            } else {
                $error = "Email non trouvé ou compte inactif";
            }
        } else {
            $error = "Erreur de base de données";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - E-Permis</title>
    <link rel="icon" type="image/png" href="https://simo.numerethic.com/E-PERMIS/public/img/Epermis_Logo.png">
    <link href="https://fonts.googleapis.com/css2?family=Kumbh+Sans&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="templatemo_555_upright/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="templatemo_555_upright/css/bootstrap.min.css">
    <link rel="stylesheet" href="templatemo_555_upright/css/templatemo-upright.css">
    
    <style>
        .login-container {
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .login-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            padding: 40px;
            width: 100%;
            max-width: 400px;
            text-align: center;
        }
        
        .login-logo {
            margin-bottom: 30px;
        }
        
        .login-logo h1 {
            color: #333;
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 10px;
        }
        
        .login-logo p {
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
        
        .btn-login {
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
        
        .btn-login:hover {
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
        
        .register-link {
            margin-top: 20px;
            color: #666;
        }
        
        .register-link a {
            color: #667eea;
            text-decoration: none;
            font-weight: 500;
        }
        
        .register-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="login-logo">
                <h1>E-Permis</h1>
                <p>Connectez-vous à votre espace personnel</p>
            </div>
            
            <?php if (!empty($error)): ?>
                <div class="error-message">
                    <i class="fas fa-exclamation-triangle"></i> <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>
            
            <form method="post" action="">
                <div class="form-group">
                    <label for="email">
                        <i class="fas fa-envelope"></i> Adresse Email
                    </label>
                    <input type="email" id="email" name="email" class="form-control" 
                           placeholder="votre@email.com" required>
                </div>
                
                <div class="form-group">
                    <label for="password">
                        <i class="fas fa-lock"></i> Mot de passe
                    </label>
                    <input type="password" id="password" name="password" class="form-control" 
                           placeholder="Votre mot de passe" required>
                </div>
                
                <button type="submit" name="submit" class="btn-login">
                    <i class="fas fa-sign-in-alt"></i> Se connecter
                </button>
            </form>
            
            <div class="forgot-password-link" style="text-align: center; margin: 15px 0;">
                <a href="forgot-password.php" style="color: #667eea; text-decoration: none; font-size: 14px; font-weight: 500;">
                    <i class="fas fa-key"></i> Mot de passe oublié ?
                </a>
            </div>
            
            <div class="register-link">
                <p>Vous n'avez pas de compte ? <a href="register.php">Créer un compte</a></p>
            </div>
        </div>
    </div>
</body>
</html>
