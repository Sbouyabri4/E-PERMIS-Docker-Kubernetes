<?php
/**
 * Configuration de sessions sécurisées pour l'admin
 * - Sessions courtes (30 minutes)
 * - Expiration à la fermeture du navigateur
 * - Sécurité renforcée
 */

// Inclure la configuration des chemins
require_once(__DIR__ . '/paths.php');

// Configuration des sessions sécurisées (seulement si pas de session active)
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_lifetime', 0); // Expire à la fermeture du navigateur
    ini_set('session.gc_maxlifetime', 1800); // 30 minutes maximum
    ini_set('session.cookie_secure', 0); // 0 pour localhost, 1 pour HTTPS
    ini_set('session.cookie_httponly', 1); // Protection XSS
    ini_set('session.use_strict_mode', 1); // Mode strict
    ini_set('session.cookie_samesite', 'Strict'); // Protection CSRF
}

// Démarrer une session spécifique pour l'interface admin
if (session_status() === PHP_SESSION_NONE) {
    session_name('ADMIN_SESSION');
    session_start();
}

/*
// Vérifier si la session admin a expiré
if (isset($_SESSION['admin_last_activity']) && (time() - $_SESSION['admin_last_activity'] > 1800)) {
    // Session expirée - détruire et rediriger
    session_unset();
    session_destroy();
    header('Location: ' . url('/public/index.php?error=session_expired'));
    exit();
}
    */

// Mettre à jour le timestamp de dernière activité admin
$_SESSION['admin_last_activity'] = time();

// Fonction pour vérifier si l'admin est connecté
function isAdminLoggedIn() {
    return isset($_SESSION['admin_user_id']) && 
           isset($_SESSION['admin_user_role']) && 
           in_array($_SESSION['admin_user_role'], ['System Admin', 'Police Officer', 'RMV Admin', 'Police Station Admin']) &&
           isset($_SESSION['admin_last_activity']) &&
           (time() - $_SESSION['admin_last_activity'] <= 1800);
}

// Fonction pour forcer la déconnexion
function forceLogout() {
    session_unset();
    session_destroy();
    header('Location: ' . url('/public/index.php?error=forced_logout'));
    exit();
}
?>

