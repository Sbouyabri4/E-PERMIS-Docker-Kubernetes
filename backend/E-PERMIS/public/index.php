<?php
// Inclure la configuration des chemins et sessions
require_once(__DIR__ . '/../config/paths.php');
require_once(__DIR__ . '/../config/secure_session.php');
require_once(__DIR__ . '/../config/db_conn.php');

// Vérifier si l'admin est connecté avec sécurité
if (isAdminLoggedIn()) {
    header('Location: ' . url('/view/system-admin/sa-home.php'));
    exit();
}

// Traitement du formulaire
if (isset($_POST["submit"])) {
    $email = $_POST["email"];
    $password = $_POST["password"];
    
    if (empty($email) || empty($password)) {
        $error = "Veuillez remplir tous les champs";
    } else {
        // Vérifier l'utilisateur
        $sql = "SELECT * FROM user_login WHERE email = ?";
        $stmt = mysqli_stmt_init($con);
        if (mysqli_stmt_prepare($stmt, $sql)) {
            mysqli_stmt_bind_param($stmt, "s", $email);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            
            if ($row = mysqli_fetch_assoc($result)) {
                if (password_verify($password, $row["password"])) {
                    // Connexion réussie - Configuration sécurisée
                    $_SESSION["admin_user_id"] = $row["user_id"];
                    $_SESSION["admin_email"] = $row["email"];
                    $_SESSION["admin_user_role"] = $row["user_role"];
                    $_SESSION["admin_last_activity"] = time(); // Timestamp de connexion
                    
                    // Redirection selon le rôle
                    switch ($row["user_role"]) {
                        case "System Admin":
                            header("location: " . url('/view/system-admin/sa-home.php'));
                            break;
                        case "Police Officer":
                            header("location: " . url('/view/police-officer/po-home.php'));
                            break;
                        // Removed unused roles: Police Station Admin, RMV Admin
                        default:
                            $error = "Rôle non reconnu";
                    }
                    exit();
                } else {
                    $error = "Mot de passe incorrect";
                }
            } else {
                $error = "Email non trouvé";
            }
        } else {
            $error = "Erreur de base de données";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>E-Permis</title>
    <base href="/api/">
    <link rel="stylesheet/less" type="text/css" href="less/main.less" />
    <script type="text/javascript" src="js/less.js"></script>
</head>
<body>
    <nav class="nav-login">
        <div class="logo">
            <a href="#">
                <img src="img/Epermis_Logo.png" alt="E-Permis" style="height: 100px;">
            </a>
        </div>
    </nav>

    <div class="content content-login">
        <div class="container container-login">
            <h1 class="heading">Login</h1><br>
            <form method="post" action="">
                <label>Email</label>
                <input type="text" placeholder="Enter your email" name="email" id="email" required>
                <label>Password</label>
                <input type="password" placeholder="Enter your password" name="password" id="password" required>
                
                <?php if (isset($error)): ?>
                    <p style="color: red; font-weight: bold;"><?php echo $error; ?></p>
                <?php endif; ?>
                
                <?php if (isset($_GET['logout']) && $_GET['logout'] === 'success'): ?>
                    <p style="color: green; font-weight: bold;">Déconnexion réussie. Vous avez été déconnecté avec succès.</p>
                <?php endif; ?>
                
                <button class="btn btn-primary" type="submit" name="submit">LOGIN</button>
            </form>
        </div>
    </div>
</body>
</html>