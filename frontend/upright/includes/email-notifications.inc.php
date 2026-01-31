<?php
/**
 * Fonctions de notification par email pour E-Permis
 * Utilise la même logique que les formulaires de contact
 */

/**
 * Envoie une notification de nouvelle infraction à l'utilisateur
 */
function sendViolationNotification($userEmail, $userName, $violationDetails) {
    $today = date("Y-m-d H:i:s");
    
    // Template HTML pour notification d'infraction
    $message = "
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset='UTF-8'>
        <title>Nouvelle infraction - E-Permis</title>
    </head>
    <body style='font-family: Arial, sans-serif; background-color: #f5f5f5; margin: 0; padding: 20px;'>
        <div style='max-width: 600px; margin: 0 auto; background-color: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);'>
            
            <!-- Logo -->
            <div style='text-align: center; margin-bottom: 30px;'>
                <img src='https://simo.numerethic.com/E-PERMIS/public/img/Epermis_Logo.png' alt='E-Permis Logo' style='height: 80px; width: auto; display: block; margin: 0 auto;'>
            </div>
            
            <!-- Titre -->
            <h1 style='color: #333; text-align: center; margin-bottom: 30px; font-size: 24px;'>⚠️ Nouvelle infraction enregistrée</h1>
            
            <!-- Contenu -->
            <div style='background-color: #fff3cd; padding: 20px; border-radius: 8px; border-left: 4px solid #ffc107;'>
                <p style='margin: 0 0 15px 0; color: #856404;'><strong>👋 Bonjour $userName,</strong></p>
                <p style='margin: 0 0 15px 0; color: #856404;'>Vous avez reçu une nouvelle infraction sur votre permis de conduire.</p>
                <p style='margin: 0 0 15px 0; color: #856404;'><strong>📅 Date :</strong> $today</p>
                <p style='margin: 0 0 15px 0; color: #856404;'><strong>📋 Détails :</strong></p>
                <div style='background-color: white; padding: 15px; border-radius: 5px; margin-top: 10px; border: 1px solid #ffc107;'>
                    $violationDetails
                </div>
                <p style='margin: 15px 0 0 0; color: #856404;'><strong>🔍 Veuillez consulter notre plateforme pour plus de détails.</strong></p>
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
    
    // En-têtes
    $headers = "MIME-Version: 1.0\r\n";
    $headers .= "Content-type: text/html; charset=UTF-8\r\n";
    $headers .= "From: E-Permis Notifications <noreply@numerethic.com>\r\n";
    $headers .= "Reply-To: noreply@numerethic.com\r\n";
    $headers .= "Return-Path: noreply@numerethic.com\r\n";
    $headers .= "X-Mailer: PHP/" . phpversion() . "\r\n";
    $headers .= "X-Priority: 3\r\n";
    $headers .= "X-MSMail-Priority: Normal\r\n";
    
    $subject = "[E-Permis] ⚠️ Nouvelle infraction enregistrée";
    
    return mail($userEmail, $subject, $message, $headers);
}

/**
 * Envoie une notification de demande de renouvellement à l'admin
 */
function sendRenewalRequestNotification($adminEmail, $userName, $userEmail, $renewalReason) {
    $today = date("Y-m-d H:i:s");
    
    // Template HTML pour notification de demande de renouvellement
    $message = "
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset='UTF-8'>
        <title>Nouvelle demande de renouvellement - E-Permis</title>
    </head>
    <body style='font-family: Arial, sans-serif; background-color: #f5f5f5; margin: 0; padding: 20px;'>
        <div style='max-width: 600px; margin: 0 auto; background-color: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);'>
            
            <!-- Logo -->
            <div style='text-align: center; margin-bottom: 30px;'>
                <img src='https://simo.numerethic.com/E-PERMIS/public/img/Epermis_Logo.png' alt='E-Permis Logo' style='height: 80px; width: auto; display: block; margin: 0 auto;'>
            </div>
            
            <!-- Titre -->
            <h1 style='color: #333; text-align: center; margin-bottom: 30px; font-size: 24px;'>🔄 Nouvelle demande de renouvellement</h1>
            
            <!-- Contenu -->
            <div style='background-color: #d1ecf1; padding: 20px; border-radius: 8px; border-left: 4px solid #17a2b8;'>
                <p style='margin: 0 0 15px 0; color: #0c5460;'><strong>👤 Utilisateur :</strong> $userName</p>
                <p style='margin: 0 0 15px 0; color: #0c5460;'><strong>📧 Email :</strong> $userEmail</p>
                <p style='margin: 0 0 15px 0; color: #0c5460;'><strong>📅 Date de demande :</strong> $today</p>
                <p style='margin: 0 0 15px 0; color: #0c5460;'><strong>📋 Raison :</strong> $renewalReason</p>
                <p style='margin: 15px 0 0 0; color: #0c5460;'><strong>🔍 Veuillez vérifier le tableau des demandes de renouvellement pour traiter cette demande.</strong></p>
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
    
    // En-têtes
    $headers = "MIME-Version: 1.0\r\n";
    $headers .= "Content-type: text/html; charset=UTF-8\r\n";
    $headers .= "From: E-Permis Notifications <noreply@numerethic.com>\r\n";
    $headers .= "Reply-To: noreply@numerethic.com\r\n";
    $headers .= "Return-Path: noreply@numerethic.com\r\n";
    $headers .= "X-Mailer: PHP/" . phpversion() . "\r\n";
    $headers .= "X-Priority: 3\r\n";
    $headers .= "X-MSMail-Priority: Normal\r\n";
    
    $subject = "[E-Permis] 🔄 Nouvelle demande de renouvellement - $userName";
    
    return mail($adminEmail, $subject, $message, $headers);
}

/**
 * Envoie une notification de réponse de renouvellement à l'utilisateur
 */
function sendRenewalResponseNotification($userEmail, $userName, $status, $adminComments = '') {
    $today = date("Y-m-d H:i:s");
    
    // Définir les couleurs selon le statut
    $statusColor = ($status === 'approved') ? '#d4edda' : '#f8d7da';
    $borderColor = ($status === 'approved') ? '#28a745' : '#dc3545';
    $textColor = ($status === 'approved') ? '#155724' : '#721c24';
    $statusText = ($status === 'approved') ? '✅ Approuvée' : '❌ Rejetée';
    $statusEmoji = ($status === 'approved') ? '🎉' : '😞';
    
    // Template HTML pour notification de réponse de renouvellement
    $message = "
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset='UTF-8'>
        <title>Réponse à votre demande de renouvellement - E-Permis</title>
    </head>
    <body style='font-family: Arial, sans-serif; background-color: #f5f5f5; margin: 0; padding: 20px;'>
        <div style='max-width: 600px; margin: 0 auto; background-color: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);'>
            
            <!-- Logo -->
            <div style='text-align: center; margin-bottom: 30px;'>
                <img src='https://simo.numerethic.com/E-PERMIS/public/img/Epermis_Logo.png' alt='E-Permis Logo' style='height: 80px; width: auto; display: block; margin: 0 auto;'>
            </div>
            
            <!-- Titre -->
            <h1 style='color: #333; text-align: center; margin-bottom: 30px; font-size: 24px;'>$statusEmoji Réponse à votre demande de renouvellement</h1>
            
            <!-- Contenu -->
            <div style='background-color: $statusColor; padding: 20px; border-radius: 8px; border-left: 4px solid $borderColor;'>
                <p style='margin: 0 0 15px 0; color: $textColor;'><strong>👋 Bonjour $userName,</strong></p>
                <p style='margin: 0 0 15px 0; color: $textColor;'>Votre demande de renouvellement de permis de conduire a été traitée.</p>
                <p style='margin: 0 0 15px 0; color: $textColor;'><strong>📅 Date de traitement :</strong> $today</p>
                <p style='margin: 0 0 15px 0; color: $textColor;'><strong>📋 Statut :</strong> $statusText</p>";
    
    if (!empty($adminComments)) {
        $message .= "
                <p style='margin: 0 0 15px 0; color: $textColor;'><strong>💬 Commentaires :</strong></p>
                <div style='background-color: white; padding: 15px; border-radius: 5px; margin-top: 10px; border: 1px solid $borderColor;'>
                    $adminComments
                </div>";
    }
    
    $message .= "
                <p style='margin: 15px 0 0 0; color: $textColor;'><strong>🔍 Veuillez visiter notre site pour voir les résultats détaillés de votre demande.</strong></p>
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
    
    // En-têtes
    $headers = "MIME-Version: 1.0\r\n";
    $headers .= "Content-type: text/html; charset=UTF-8\r\n";
    $headers .= "From: E-Permis Notifications <noreply@numerethic.com>\r\n";
    $headers .= "Reply-To: noreply@numerethic.com\r\n";
    $headers .= "Return-Path: noreply@numerethic.com\r\n";
    $headers .= "X-Mailer: PHP/" . phpversion() . "\r\n";
    $headers .= "X-Priority: 3\r\n";
    $headers .= "X-MSMail-Priority: Normal\r\n";
    
    $statusSubject = ($status === 'approved') ? 'Approuvée' : 'Rejetée';
    $subject = "[E-Permis] $statusEmoji Demande de renouvellement $statusSubject - $userName";
    
    return mail($userEmail, $subject, $message, $headers);
}

/**
 * Log des notifications pour debug
 */
function logNotification($type, $recipient, $success, $details = '') {
    $logEntry = [
        'date' => date('Y-m-d H:i:s'),
        'type' => $type,
        'recipient' => $recipient,
        'success' => $success,
        'details' => $details
    ];
    
    $logFile = 'email_logs/notifications_log_' . date('Y-m-d') . '.log';
    if (!file_exists('email_logs')) {
        mkdir('email_logs', 0755, true);
    }
    file_put_contents($logFile, json_encode($logEntry) . "\n", FILE_APPEND | LOCK_EX);
}
?>
