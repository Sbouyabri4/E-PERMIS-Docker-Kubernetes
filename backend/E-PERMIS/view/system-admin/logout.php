<?php
/**
 * Déconnexion sécurisée pour l'interface admin
 * Détruit la session admin et redirige vers la page de login
 */

// Inclure la configuration des chemins
require_once(__DIR__ . "/../../config/paths.php");

// Démarrer la session admin avec le bon nom
session_name("ADMIN_SESSION");
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Détruire toutes les données de session admin
$_SESSION = array();

// Supprimer le cookie de session admin
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie("ADMIN_SESSION", "", time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Détruire la session admin
session_destroy();

// Rediriger vers la page de login admin
header("Location: " . url("/public/index.php?logout=success"));
exit();
?>
