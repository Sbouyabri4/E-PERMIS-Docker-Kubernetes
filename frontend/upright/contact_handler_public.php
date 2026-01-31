<?php
// Définir le type de contenu JSON dès le début
header('Content-Type: application/json');

// Démarrer une session spécifique pour l'interface utilisateur
session_name('FRONTEND_SESSION');
session_start();

// Ce handler accepte les utilisateurs non connectés (visiteurs)

// DEBUG: Vérifier si le script s'exécute
error_log("CONTACT_PUBLIC: Script exécuté - " . date('Y-m-d H:i:s'));

// Vérifie que la requête est bien de type POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    error_log("CONTACT_PUBLIC: Requête POST reçue");

// Vérifie que les champs nécessaires sont présents
if (!isset($_POST['name'], $_POST['email'], $_POST['message'])) {
    echo json_encode([
        'success' => false,
        'message' => 'Erreur : Champs obligatoires manquants.'
    ]);
    exit();
}

// Préparation des variables
$contactEmail = 'bouyabri04@gmail.com';
$replyToEmail = 'bouyabri04@gmail.com';
$today = date("Y-m-d H:i:s");
$name = htmlspecialchars($_POST['name']);
$email = htmlspecialchars($_POST['email']);
$objet = htmlspecialchars($_POST['inquiry'] ?? 'Sans sujet');
$msg = nl2br(htmlspecialchars($_POST['message']));

// Template HTML simplifiée (compatible avec le serveur)
$message = "
<!DOCTYPE html>
<html>
<head>
    <meta charset='UTF-8'>
    <title>Nouveau message de contact - E-Permis</title>
</head>
<body style='font-family: Arial, sans-serif; background-color: #f5f5f5; margin: 0; padding: 20px;'>
    <div style='max-width: 600px; margin: 0 auto; background-color: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);'>
        
        <!-- Logo -->
        <div style='text-align: center; margin-bottom: 30px;'>
            <img src='https://simo.numerethic.com/E-PERMIS/public/img/Epermis_Logo.png' alt='E-Permis Logo' style='height: 80px; width: auto; display: block; margin: 0 auto;'>
        </div>
        
        <!-- Titre -->
        <h1 style='color: #333; text-align: center; margin-bottom: 30px; font-size: 24px;'>Nouveau message de contact</h1>
        
        <!-- Contenu -->
        <div style='background-color: #f8f9fa; padding: 20px; border-radius: 8px; border-left: 4px solid #0055FF;'>
            <p style='margin: 0 0 15px 0; color: #666;'><strong>📅 Date :</strong> $today</p>
            <p style='margin: 0 0 15px 0; color: #666;'><strong>👤 Expéditeur :</strong> $name ($email)</p>
            <p style='margin: 0 0 15px 0; color: #666;'><strong>📋 Sujet :</strong> <strong style='color: #333;'>$objet</strong></p>
            <p style='margin: 0 0 10px 0; color: #666;'><strong>💬 Message :</strong></p>
            <div style='background-color: white; padding: 15px; border-radius: 5px; margin-top: 10px;'>
                $msg
            </div>
        </div>
        
        <!-- Footer -->
        <div style='text-align: center; margin-top: 30px; padding-top: 20px; border-top: 1px solid #eee; color: #999; font-size: 12px;'>
            <p>E-Permis - Plateforme de gestion des permis de conduire</p>
            <p>© 2025 E-Permis. Tous droits réservés</p>
        </div>
        
    </div>
</body>
</html>
";

// Pas d'encodage nécessaire - le message est déjà en UTF-8

// En-têtes - Anti-spam optimisés
$headers = "MIME-Version: 1.0\r\n";
$headers .= "Content-type: text/html; charset=UTF-8\r\n";
$headers .= "From: E-Permis Contact <noreply@numerethic.com>\r\n";
$headers .= "Reply-To: $email\r\n";
$headers .= "Return-Path: noreply@numerethic.com\r\n";
$headers .= "X-Mailer: PHP/" . phpversion() . "\r\n";
$headers .= "X-Priority: 3\r\n";
$headers .= "X-MSMail-Priority: Normal\r\n";

// Sauvegarder l'email dans un fichier pour les tests
$log_file = 'email_logs/contact_public_' . date('Y-m-d_H-i-s') . '.html';
if (!file_exists('email_logs')) {
    mkdir('email_logs', 0755, true);
}
file_put_contents($log_file, $message);

// Envoi - Template HTML simplifiée
$to = $contactEmail;
$subject = "[E-Permis] Nouveau message: " . $objet;
$mailing = mail($to, $subject, $message, $headers);

// Log de l'opération
$logEntry = [
    'date' => date('Y-m-d H:i:s'),
    'name' => $name,
    'email' => $email,
    'subject' => $objet,
    'message' => $msg,
    'mail_sent' => $mailing,
    'log_file' => $log_file,
    'server' => $_SERVER['SERVER_NAME'] ?? 'unknown'
];

$logFile = 'email_logs/contact_public_log_' . date('Y-m-d') . '.log';
file_put_contents($logFile, json_encode($logEntry) . "\n", FILE_APPEND | LOCK_EX);

// Retourner une réponse JSON
if (!$mailing) {
    echo json_encode([
        'success' => false,
        'message' => 'Erreur : Message non envoyé. Veuillez contacter un administrateur!'
    ]);
} else {
    echo json_encode([
        'success' => true,
        'message' => 'Message envoyé. Merci!'
    ]);
}

} else {
// Si ce n'est pas une requête POST, on affiche une erreur
http_response_code(403); // Code HTTP interdit
echo 'Accès non autorisé ou méthode invalide.';
}
?>