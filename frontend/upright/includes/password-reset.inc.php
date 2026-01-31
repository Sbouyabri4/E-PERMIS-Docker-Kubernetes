<?php
/**
 * Fonctions pour la réinitialisation de mot de passe
 * Ce fichier contient les fonctions utilitaires pour gérer la réinitialisation
 */


/**
 * Envoie un email de réinitialisation de mot de passe
 * @param string $email Email du destinataire
 * @param string $full_name Nom complet du destinataire
 * @param string $reset_link Lien de réinitialisation
 * @return bool True si l'email a été envoyé avec succès
 */
function sendPasswordResetEmail($email, $full_name, $reset_link) {
    // Pour l'instant, on simule l'envoi d'email
    // En production, remplacer par un vrai service SMTP
    
    $subject = "Réinitialisation de votre mot de passe - E-Permis";
    
    $message = '
    <!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
    <html xmlns="http://www.w3.org/1999/xhtml" xmlns:v="urn:schemas-microsoft-com:vml" xmlns:o="urn:schemas-microsoft-com:office:office" lang="fr">
    <head>
    <title>Réinitialisation de mot de passe - E-Permis</title>
    <meta charset="UTF-8" />
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <!--[if !mso]>-->
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <!--<![endif]-->
    <meta name="x-apple-disable-message-reformatting" content="" />
    <meta content="target-densitydpi=device-dpi" name="viewport" />
    <meta content="true" name="HandheldFriendly" />
    <meta content="width=device-width" name="viewport" />
    <meta name="format-detection" content="telephone=no, date=no, address=no, email=no, url=no" />
    <style type="text/css">
    table {
    border-collapse: separate;
    table-layout: fixed;
    mso-table-lspace: 0pt;
    mso-table-rspace: 0pt
    }
    table td {
    border-collapse: collapse
    }
    .ExternalClass {
    width: 100%
    }
    .ExternalClass,
    .ExternalClass p,
    .ExternalClass span,
    .ExternalClass font,
    .ExternalClass td,
    .ExternalClass div {
    line-height: 100%
    }
    body, a, li, p, h1, h2, h3 {
    -ms-text-size-adjust: 100%;
    -webkit-text-size-adjust: 100%;
    }
    html {
    -webkit-text-size-adjust: none !important
    }
    body {
    min-width: 100%;
    Margin: 0px;
    padding: 0px;
    }
    body, #innerTable {
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale
    }
    #innerTable img+div {
    display: none;
    display: none !important
    }
    img {
    Margin: 0;
    padding: 0;
    -ms-interpolation-mode: bicubic
    }
    h1, h2, h3, p, a {
    line-height: inherit;
    overflow-wrap: normal;
    white-space: normal;
    word-break: break-word
    }
    a {
    text-decoration: none
    }
    h1, h2, h3, p {
    min-width: 100%!important;
    width: 100%!important;
    max-width: 100%!important;
    display: inline-block!important;
    border: 0;
    padding: 0;
    margin: 0
    }
    a[x-apple-data-detectors] {
    color: inherit !important;
    text-decoration: none !important;
    font-size: inherit !important;
    font-family: inherit !important;
    font-weight: inherit !important;
    line-height: inherit !important
    }
    u + #body a {
    color: inherit;
    text-decoration: none;
    font-size: inherit;
    font-family: inherit;
    font-weight: inherit;
    line-height: inherit;
    }
    a[href^="mailto"],
    a[href^="tel"],
    a[href^="sms"] {
    color: inherit;
    text-decoration: none
    }
    </style>
    <style type="text/css">
    @media (min-width: 481px) {
    .hd { display: none!important }
    }
    </style>
    <style type="text/css">
    @media (max-width: 480px) {
    .hm { display: none!important }
    }
    </style>
    <style type="text/css">
    @media (max-width: 480px) {
    .t34,.t56{text-align:left!important}.t33,.t55{vertical-align:top!important;width:600px!important}
    }
    </style>
    <!--[if !mso]>-->
    <link href="https://fonts.googleapis.com/css2?family=Fira+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" type="text/css" />
    <!--<![endif]-->
    <!--[if mso]>
    <xml>
    <o:OfficeDocumentSettings>
    <o:AllowPNG/>
    <o:PixelsPerInch>96</o:PixelsPerInch>
    </o:OfficeDocumentSettings>
    </xml>
    <![endif]-->
    </head>
    <body id="body" class="t66" style="min-width:100%;Margin:0px;padding:0px;background-color:#F0F0F0;"><div class="t65" style="background-color:#F0F0F0;"><table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" align="center"><tr><td class="t64" style="font-size:0;line-height:0;mso-line-height-rule:exactly;background-color:#F0F0F0;" valign="top" align="center">
    <!--[if mso]>
    <v:background xmlns:v="urn:schemas-microsoft-com:vml" fill="true" stroke="false">
    <v:fill color="#F0F0F0"/>
    </v:background>
    <![endif]-->
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" align="center" id="innerTable"><tr><td align="center">
    <table class="t41" role="presentation" cellpadding="0" cellspacing="0" style="Margin-left:auto;Margin-right:auto;"><tr><td width="600" class="t40" style="width:600px;">
    <table class="t39" role="presentation" cellpadding="0" cellspacing="0" width="100%" style="width:100%;"><tr><td class="t38" style="background-color:#FFFFFF;"><div class="t37" style="width:100%;text-align:left;"><div class="t36" style="display:inline-block;"><table class="t35" role="presentation" cellpadding="0" cellspacing="0" align="left" valign="top">
    <tr class="t34"><td></td><td class="t33" width="600" valign="top">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" class="t32" style="width:100%;"><tr><td class="t31" style="background-color:transparent;"><table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="width:100% !important;"><tr><td><div class="t1" style="mso-line-height-rule:exactly;mso-line-height-alt:125px;line-height:125px;font-size:1px;display:block;">&nbsp;&nbsp;</div></td></tr><tr><td align="center">
    <table class="t5" role="presentation" cellpadding="0" cellspacing="0" style="Margin-left:auto;Margin-right:auto;"><tr><td width="80" class="t4" style="width:80px;">
    <table class="t3" role="presentation" cellpadding="0" cellspacing="0" width="100%" style="width:100%;"><tr><td class="t2"><div style="font-size:0px;"><img class="t0" style="display:block;border:0;height:auto;width:100%;Margin:0;max-width:100%;" width="80" height="80" alt="E-Permis Logo" src="https://simo.numerethic.com/E-PERMIS/public/img/Epermis_Logo.png"/></div></td></tr></table>
    </td></tr></table>
    </td></tr><tr><td><div class="t7" style="mso-line-height-rule:exactly;mso-line-height-alt:55px;line-height:55px;font-size:1px;display:block;">&nbsp;&nbsp;</div></td></tr><tr><td align="center">
    <table class="t11" role="presentation" cellpadding="0" cellspacing="0" style="Margin-left:auto;Margin-right:auto;"><tr><td width="315" class="t10" style="width:315px;">
    <table class="t9" role="presentation" cellpadding="0" cellspacing="0" width="100%" style="width:100%;"><tr><td class="t8"><h1 class="t6" style="margin:0;Margin:0;font-family:Fira Sans,BlinkMacSystemFont,Segoe UI,Helvetica Neue,Arial,sans-serif;line-height:52px;font-weight:700;font-style:normal;font-size:48px;text-decoration:none;text-transform:none;direction:ltr;color:#000000;text-align:center;mso-line-height-rule:exactly;mso-text-raise:1px;">Mot de passe oublié ?</h1></td></tr></table>
    </td></tr></table>
    </td></tr><tr><td><div class="t12" style="mso-line-height-rule:exactly;mso-line-height-alt:30px;line-height:30px;font-size:1px;display:block;">&nbsp;&nbsp;</div></td></tr><tr><td align="center">
    <table class="t17" role="presentation" cellpadding="0" cellspacing="0" style="Margin-left:auto;Margin-right:auto;"><tr><td width="350" class="t16" style="width:350px;">
    <table class="t15" role="presentation" cellpadding="0" cellspacing="0" width="100%" style="width:100%;"><tr><td class="t14"><p class="t13" style="margin:0;Margin:0;font-family:Fira Sans,BlinkMacSystemFont,Segoe UI,Helvetica Neue,Arial,sans-serif;line-height:30px;font-weight:500;font-style:normal;font-size:20px;text-decoration:none;text-transform:none;direction:ltr;color:#666666;text-align:center;mso-line-height-rule:exactly;mso-text-raise:3px;">Bonjour ' . htmlspecialchars($full_name) . ',<br/>Pour réinitialiser votre mot de passe, cliquez sur le bouton ci-dessous. Le lien expirera dans 1 heure.</p></td></tr></table>
    </td></tr></table>
    </td></tr><tr><td><div class="t19" style="mso-line-height-rule:exactly;mso-line-height-alt:40px;line-height:40px;font-size:1px;display:block;">&nbsp;&nbsp;</div></td></tr><tr><td align="center">
    <table class="t23" role="presentation" cellpadding="0" cellspacing="0" style="Margin-left:auto;Margin-right:auto;"><tr><td width="308" class="t22" style="width:308px;">
    <table class="t21" role="presentation" cellpadding="0" cellspacing="0" width="100%" style="width:100%;"><tr><td class="t20" style="overflow:hidden;background-color:#0055FF;text-align:center;line-height:58px;mso-line-height-rule:exactly;mso-text-raise:11px;border-radius:14px 14px 14px 14px;"><a class="t18" href="' . $reset_link . '" style="display:block;margin:0;Margin:0;font-family:Fira Sans,BlinkMacSystemFont,Segoe UI,Helvetica Neue,Arial,sans-serif;line-height:58px;font-weight:600;font-style:normal;font-size:21px;text-decoration:none;direction:ltr;color:#FFFFFF;text-align:center;mso-line-height-rule:exactly;mso-text-raise:11px;" target="_blank">Réinitialiser le mot de passe</a></td></tr></table>
    </td></tr></table>
    </td></tr><tr><td><div class="t24" style="mso-line-height-rule:exactly;mso-line-height-alt:60px;line-height:60px;font-size:1px;display:block;">&nbsp;&nbsp;</div></td></tr><tr><td align="center">
    <table class="t29" role="presentation" cellpadding="0" cellspacing="0" style="Margin-left:auto;Margin-right:auto;"><tr><td width="350" class="t28" style="width:350px;">
    <table class="t27" role="presentation" cellpadding="0" cellspacing="0" width="100%" style="width:100%;"><tr><td class="t26"><p class="t25" style="margin:0;Margin:0;font-family:Fira Sans,BlinkMacSystemFont,Segoe UI,Helvetica Neue,Arial,sans-serif;line-height:25px;font-weight:400;font-style:normal;font-size:16px;text-decoration:none;text-transform:none;direction:ltr;color:#BBBBBB;text-align:center;mso-line-height-rule:exactly;mso-text-raise:3px;">Si vous ne souhaitez pas changer votre mot de passe ou n\'avez pas demandé de réinitialisation, vous pouvez ignorer ou supprimer cet email.</p></td></tr></table>
    </td></tr></table>
    </td></tr><tr><td><div class="t30" style="mso-line-height-rule:exactly;mso-line-height-alt:125px;line-height:125px;font-size:1px;display:block;">&nbsp;&nbsp;</div></td></tr></table></td></tr></table>
    </td>
    <td></td></tr>
    </table></div></div></td></tr></table>
    </td></tr></table>
    </td></tr><tr><td align="center">
    <table class="t63" role="presentation" cellpadding="0" cellspacing="0" style="Margin-left:auto;Margin-right:auto;"><tr><td width="600" class="t62" style="width:600px;">
    <table class="t61" role="presentation" cellpadding="0" cellspacing="0" width="100%;"><tr><td class="t60" style="background-color:transparent;"><div class="t59" style="width:100%;text-align:left;"><div class="t58" style="display:inline-block;"><table class="t57" role="presentation" cellpadding="0" cellspacing="0" align="left" valign="top">
    <tr class="t56"><td></td><td class="t55" width="600" valign="top">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" class="t54" style="width:100%;"><tr><td class="t53" style="background-color:transparent;padding:40px 0 40px 0;"><table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="width:100% !important;"><tr><td align="center">
    <table class="t46" role="presentation" cellpadding="0" cellspacing="0" style="Margin-left:auto;Margin-right:auto;"><tr><td width="350" class="t45" style="width:350px;">
    <table class="t44" role="presentation" cellpadding="0" cellspacing="0" width="100%" style="width:100%;"><tr><td class="t43"><p class="t42" style="margin:0;Margin:0;font-family:Fira Sans,BlinkMacSystemFont,Segoe UI,Helvetica Neue,Arial,sans-serif;line-height:19px;font-weight:400;font-style:normal;font-size:12px;text-decoration:none;text-transform:none;direction:ltr;color:#BBBBBB;text-align:center;mso-line-height-rule:exactly;mso-text-raise:2px;">E-Permis est une plateforme de gestion des permis de conduire qui permet aux citoyens de consulter leurs infractions et gérer leurs points.</p></td></tr></table>
    </td></tr></table>
    </td></tr><tr><td><div class="t47" style="mso-line-height-rule:exactly;mso-line-height-alt:20px;line-height:20px;font-size:1px;display:block;">&nbsp;&nbsp;</div></td></tr><tr><td align="center">
    <table class="t52" role="presentation" cellpadding="0" cellspacing="0" style="Margin-left:auto;Margin-right:auto;"><tr><td width="350" class="t51" style="width:350px;">
    <table class="t50" role="presentation" cellpadding="0" cellspacing="0" width="100%" style="width:100%;"><tr><td class="t49"><p class="t48" style="margin:0;Margin:0;font-family:Fira Sans,BlinkMacSystemFont,Segoe UI,Helvetica Neue,Arial,sans-serif;line-height:19px;font-weight:400;font-style:normal;font-size:12px;text-decoration:none;text-transform:none;direction:ltr;color:#BBBBBB;text-align:center;mso-line-height-rule:exactly;mso-text-raise:2px;">© 2025 E-Permis. Tous droits réservés</p></td></tr></table>
    </td></tr></table>
    </td></tr></table></td></tr></table>
    </td>
    <td></td></tr>
    </table></div></div></td></tr></table>
    </td></tr></table>
    </td></tr></table></td></tr></table></div><div class="gmail-fix" style="display: none; white-space: nowrap; font: 15px courier; line-height: 0;">&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;</div></body>
    </html>
    ';
    
    
    // Utiliser la même logique que le formulaire de contact
    $adminEmail = 'bouyabri04@gmail.com';
    $replyToEmail = $email;
    
    // Pas d'encodage nécessaire - le message est déjà en UTF-8
    
    // En-têtes
    $emailHeaders = "MIME-Version: 1.0\r\n";
    $emailHeaders .= "Content-type: text/html; charset=UTF-8\r\n";
    $emailHeaders .= "From: E-Permis <noreply@e-permis.ma>\r\n";
    $emailHeaders .= "Reply-To: $replyToEmail\r\n";
    $emailHeaders .= "X-Priority: 3\r\n";
    
    // Envoi de l'email
    $mailSent = mail($email, $subject, $message, $emailHeaders);
    
    // Sauvegarder l'email dans un fichier pour les tests (même en local)
    $log_file = 'email_logs/password_reset_' . date('Y-m-d_H-i-s') . '.html';
    if (!file_exists('email_logs')) {
        mkdir('email_logs', 0755, true);
    }
    file_put_contents($log_file, $message);
    
    // Log de l'opération
    $logEntry = [
        'date' => date('Y-m-d H:i:s'),
        'email' => $email,
        'full_name' => $full_name,
        'reset_link' => $reset_link,
        'mail_sent' => $mailSent,
        'log_file' => $log_file
    ];
    
    $logFile = 'email_logs/password_reset_log_' . date('Y-m-d') . '.log';
    file_put_contents($logFile, json_encode($logEntry) . "\n", FILE_APPEND | LOCK_EX);
    
    return $mailSent;
}

/**
 * Vérifie si on est en mode développement local
 * @return bool
 */
function isLocalDevelopment() {
    return in_array($_SERVER['HTTP_HOST'], ['localhost', '127.0.0.1', '::1']) || 
           strpos($_SERVER['HTTP_HOST'], '.local') !== false ||
           strpos($_SERVER['HTTP_HOST'], 'xampp') !== false;
}


/**
 * Nettoie les anciens tokens expirés
 * @param mysqli $con Connexion à la base de données
 * @return int Nombre de tokens supprimés
 */
function cleanupExpiredTokens($con) {
    $sql = "DELETE FROM password_reset_tokens WHERE expires_at < NOW() OR used = TRUE";
    $result = mysqli_query($con, $sql);
    return mysqli_affected_rows($con);
}

/**
 * Génère un token sécurisé
 * @return string
 */
function generateSecureToken() {
    return bin2hex(random_bytes(32));
}

/**
 * Valide un token de réinitialisation
 * @param mysqli $con Connexion à la base de données
 * @param string $token Token à valider
 * @return array|false Informations de l'utilisateur ou false si invalide
 */
function validateResetToken($con, $token) {
    $sql = "SELECT prt.*, cp.full_name, cp.email 
            FROM password_reset_tokens prt 
            JOIN citizen_profile cp ON prt.licence_no = cp.licence_number 
            WHERE prt.token = ? AND prt.used = FALSE AND prt.expires_at > NOW()";
    
    $stmt = mysqli_stmt_init($con);
    if (mysqli_stmt_prepare($stmt, $sql)) {
        mysqli_stmt_bind_param($stmt, "s", $token);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        return mysqli_fetch_assoc($result);
    }
    return false;
}
?>

