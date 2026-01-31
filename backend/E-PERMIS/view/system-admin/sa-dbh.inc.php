<?php
// Démarrer la session admin avec le bon nom
session_name("ADMIN_SESSION");
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Vérification de session robuste
if (!isset($_SESSION["admin_user_id"]) || !isset($_SESSION["admin_user_role"]) || !isset($_SESSION["admin_email"])) {
    // Session invalide, rediriger vers login
    header("Location: ../../public/index.php?error=session_expired");
    exit();
}

// Vérifier que l'utilisateur est bien un System Admin
if ($_SESSION["admin_user_role"] !== "System Admin") {
    header("Location: ../../public/index.php?error=unauthorized");
    exit();
}

require_once(__DIR__ . "/../../config/db_conn.php");
require_once(__DIR__ . "/../../config/paths.php");
require_once(__DIR__ . "/../../functions/main.func.php");
require_once(__DIR__ . "/../../functions/system-admin.func.php");
?>
