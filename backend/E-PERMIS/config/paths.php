<?php
/**
 * Configuration des chemins et URLs pour E-FINE
 * Système de gestion des URLs centralisé
 */

// Configuration de base
// localhost
//  define('BASE_URL', 'http://localhost/Permis/E-PERMIS');

// serveur
define('BASE_URL', 'https://simo.numerethic.com/E-PERMIS');

//------------------------------------------------------------------------------------

define('BASE_PATH', __DIR__ . '/..');

// URLs principales
define('INDEX_URL', BASE_URL . '/public/index.php');
define('LOGIN_URL', BASE_URL . '/public/index.php');
define('LOGOUT_URL', BASE_URL . '/public/logout.php');

// URLs des vues
define('SA_HOME_URL', BASE_URL . '/view/system-admin/sa-home.php');
define('SA_REGISTER_URL', BASE_URL . '/view/system-admin/sa-register.php');
define('PO_HOME_URL', BASE_URL . '/view/police-officer/po-home.php');

// Fonction helper pour générer des URLs
function url($path = '') {
    // Nettoyer le chemin
    $path = ltrim($path, '/');
    
    // Si c'est un chemin relatif, l'ajouter à BASE_URL
    if (strpos($path, 'http') === 0) {
        return $path; // URL absolue
    }
    
    return BASE_URL . '/' . $path;
}

// Fonction helper pour les chemins de fichiers
function path($file_path = '') {
    $file_path = ltrim($file_path, '/');
    return BASE_PATH . '/' . $file_path;
}

// Fonction de redirection sécurisée
function redirect($url) {
    header("Location: $url");
    exit();
}

// Fonction pour vérifier si on est en localhost
function isLocalhost() {
    return (
        $_SERVER['HTTP_HOST'] === 'localhost' || 
        $_SERVER['HTTP_HOST'] === '127.0.0.1' ||
        strpos($_SERVER['HTTP_HOST'], 'localhost') !== false
    );
}

// Configuration des sessions - Gérée dans secure_session.php
?>
