<?php
session_name("ADMIN_SESSION"); session_start();

// Inclure la configuration des chemins
require_once '../../config/paths.php';

// Vérifier si l'utilisateur est connecté en tant qu'admin
if (!isset($_SESSION['admin_user_id']) || $_SESSION['admin_user_role'] !== 'System Admin') {
    header("location: " . url('/view/system-admin/sa-home.php?error=unauthorized'));
    exit();
}

// Inclure la connexion à la base de données
require_once '../../config/db_conn.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $licence_no = trim($_POST['licence_no']);
    
    if (empty($licence_no)) {
        header("location: " . url('/view/system-admin/renewals-view.php?error=missing_data'));
        exit();
    }
    
    try {
        // Mettre à jour le statut de renouvellement
        $sql = "UPDATE driver SET 
                renewal_status = 'rejected',
                renewal_approved_date = NOW(),
                renewal_approved_by = ?
                WHERE licence_no = ?";
        
        $stmt = mysqli_stmt_init($con);
        if (!mysqli_stmt_prepare($stmt, $sql)) {
            throw new Exception("Erreur de préparation de la requête");
        }
        
        mysqli_stmt_bind_param($stmt, "ss", $_SESSION['admin_user_id'], $licence_no);
        
        if (!mysqli_stmt_execute($stmt)) {
            throw new Exception("Erreur lors du rejet: " . mysqli_stmt_error($stmt));
        }
        
        // Mettre à jour aussi citizen_profile si elle existe
        $sql_citizen = "UPDATE citizen_profile SET 
                       renewal_status = 'rejected',
                       renewal_approved_date = NOW(),
                       renewal_approved_by = ?
                       WHERE licence_number = ?";
        
        $stmt_citizen = mysqli_stmt_init($con);
        if (mysqli_stmt_prepare($stmt_citizen, $sql_citizen)) {
            mysqli_stmt_bind_param($stmt_citizen, "ss", $_SESSION['admin_user_id'], $licence_no);
            mysqli_stmt_execute($stmt_citizen);
        }
        
        // Envoyer notification email à l'utilisateur
        require_once '../../../upright/includes/email-notifications.inc.php';
        
        // Récupérer les informations de l'utilisateur
        $sql_user = "SELECT d.full_name, d.email FROM driver d WHERE d.licence_no = ?";
        $stmt_user = mysqli_stmt_init($con);
        if (mysqli_stmt_prepare($stmt_user, $sql_user)) {
            mysqli_stmt_bind_param($stmt_user, "s", $licence_no);
            mysqli_stmt_execute($stmt_user);
            $result_user = mysqli_stmt_get_result($stmt_user);
            
            if ($user = mysqli_fetch_assoc($result_user)) {
                $emailSent = sendRenewalResponseNotification($user['email'], $user['full_name'], 'rejected', 'Votre demande de renouvellement a été rejetée. Veuillez contacter l\'administration pour plus d\'informations.');
                logNotification('renewal_response', $user['email'], $emailSent, "Rejet pour: " . $user['full_name']);
                
                if ($emailSent) {
                    error_log("✅ Notification rejet renouvellement envoyée à: " . $user['email']);
                } else {
                    error_log("❌ Échec envoi notification rejet renouvellement à: " . $user['email']);
                }
            }
        }
        
        header("location: " . url('/view/system-admin/renewals-view.php?success=renewal_rejected'));
        exit();
        
    } catch (Exception $e) {
        error_log("Erreur rejet renouvellement: " . $e->getMessage());
        header("location: " . url('/view/system-admin/renewals-view.php?error=' . urlencode($e->getMessage())));
        exit();
    }
} else {
    header("location: " . url('/view/system-admin/renewals-view.php?error=invalid_method'));
    exit();
}

// Fonction pour construire les URLs
function url($path) {
    return 'http://localhost/Permis/E-PERMIS' . $path;
}
?>
