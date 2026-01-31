<?php
/**
 * Déconnexion sécurisée pour l'interface utilisateur
 * Détruit la session utilisateur et redirige vers la page d'accueil
 */

// Démarrer la session utilisateur avec le bon nom
session_name('FRONTEND_SESSION');
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Détruire toutes les données de session utilisateur
$_SESSION = array();

// Supprimer le cookie de session utilisateur
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie("FRONTEND_SESSION", "", time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Détruire la session utilisateur
session_destroy();

// Rediriger vers la page d'accueil
header("Location: index.php?logout=success");
exit();
?>