<?php
require_once(__DIR__ . '/../config/secure_session.php');

// Détruire toutes les données de session de manière sécurisée
session_unset();
session_destroy();

// Rediriger vers la page de connexion avec un message de succès
header('Location: index.php?logout=success');
exit();
?>

