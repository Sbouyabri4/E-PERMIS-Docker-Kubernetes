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
    $new_expiry_date = trim($_POST['new_expiry']);
    $pickup_date = trim($_POST['pickup_date'] ?? '');
    
    if (empty($licence_no) || empty($pickup_date)) {
        header("location: " . url('/view/system-admin/renewals-view.php?error=missing_data'));
        exit();
    }
    
    // Si la nouvelle date est vide, garder la date d'expiration actuelle (pas de renouvellement)
    if (empty($new_expiry_date)) {
        // Récupérer la date d'expiration actuelle
        $sql_current = "SELECT current_expiry_date FROM driver WHERE licence_no = ?";
        $stmt_current = mysqli_stmt_init($con);
        if (mysqli_stmt_prepare($stmt_current, $sql_current)) {
            mysqli_stmt_bind_param($stmt_current, "s", $licence_no);
            mysqli_stmt_execute($stmt_current);
            $result_current = mysqli_stmt_get_result($stmt_current);
            $row_current = mysqli_fetch_assoc($result_current);
            
            if ($row_current && $row_current['current_expiry_date']) {
                $new_expiry_date = $row_current['current_expiry_date']; // Garder la même date
            } else {
                // Fallback si pas de date d'expiration
                $new_expiry_date = date('Y-m-d'); // Date actuelle
            }
        }
    }
    
    try {
        // Démarrer une transaction
        mysqli_begin_transaction($con);
        
        // Mettre à jour le statut de renouvellement
        $sql = "UPDATE driver SET 
                renewal_status = 'approved',
                renewal_approved_date = NOW(),
                renewal_approved_by = ?,
                new_expiry_date = ?,
                pickup_date = ?
                WHERE licence_no = ?";
        
        $stmt = mysqli_stmt_init($con);
        if (!mysqli_stmt_prepare($stmt, $sql)) {
            throw new Exception("Erreur de préparation de la requête");
        }
        
        mysqli_stmt_bind_param($stmt, "ssss", $_SESSION['admin_user_id'], $new_expiry_date, $pickup_date, $licence_no);
        
        if (!mysqli_stmt_execute($stmt)) {
            throw new Exception("Erreur lors de l'approbation: " . mysqli_stmt_error($stmt));
        }
        
        // Mettre à jour la date d'expiration dans licence_expiry
        $sql2 = "UPDATE licence_expiry SET expiry_date = ? WHERE licence_no = ?";
        $stmt2 = mysqli_stmt_init($con);
        
        if (!mysqli_stmt_prepare($stmt2, $sql2)) {
            throw new Exception("Erreur de préparation de la requête licence_expiry");
        }
        
        mysqli_stmt_bind_param($stmt2, "ss", $new_expiry_date, $licence_no);
        
        if (!mysqli_stmt_execute($stmt2)) {
            // Si la ligne n'existe pas, l'insérer
            $sql3 = "INSERT INTO licence_expiry (licence_no, expiry_date) VALUES (?, ?)";
            $stmt3 = mysqli_stmt_init($con);
            
            if (mysqli_stmt_prepare($stmt3, $sql3)) {
                mysqli_stmt_bind_param($stmt3, "ss", $licence_no, $new_expiry_date);
                mysqli_stmt_execute($stmt3);
            }
        }
        
        // Mettre à jour aussi citizen_profile si elle existe
        $sql_citizen = "UPDATE citizen_profile SET 
                       renewal_status = 'approved',
                       renewal_approved_date = NOW(),
                       renewal_approved_by = ?,
                       new_expiry_date = ?
                       WHERE licence_number = ?";
        
        $stmt_citizen = mysqli_stmt_init($con);
        if (mysqli_stmt_prepare($stmt_citizen, $sql_citizen)) {
            mysqli_stmt_bind_param($stmt_citizen, "sss", $_SESSION['admin_user_id'], $new_expiry_date, $licence_no);
            mysqli_stmt_execute($stmt_citizen);
        }
        
        // Mettre à jour aussi citizen_profile par citizen_id si licence_number ne fonctionne pas
        $sql_citizen2 = "UPDATE citizen_profile SET 
                        renewal_status = 'approved',
                        renewal_approved_date = NOW(),
                        renewal_approved_by = ?,
                        new_expiry_date = ?
                        WHERE citizen_id = (SELECT licence_no FROM driver WHERE licence_no = ? LIMIT 1)";
        
        $stmt_citizen2 = mysqli_stmt_init($con);
        if (mysqli_stmt_prepare($stmt_citizen2, $sql_citizen2)) {
            mysqli_stmt_bind_param($stmt_citizen2, "sss", $_SESSION['admin_user_id'], $new_expiry_date, $licence_no);
            mysqli_stmt_execute($stmt_citizen2);
        }
        
        // Valider la transaction
        mysqli_commit($con);
        
        // Envoyer notification email à l'utilisateur
        require_once '../../../upright/includes/email-notifications.inc.php';
        
        // Récupérer les informations de l'utilisateur
        $sql_user = "SELECT d.name, d.email FROM driver d WHERE d.licence_no = ?";
        $stmt_user = mysqli_stmt_init($con);
        if (mysqli_stmt_prepare($stmt_user, $sql_user)) {
            mysqli_stmt_bind_param($stmt_user, "s", $licence_no);
            mysqli_stmt_execute($stmt_user);
            $result_user = mysqli_stmt_get_result($stmt_user);
            
            if ($user = mysqli_fetch_assoc($result_user)) {
                $emailSent = sendRenewalResponseNotification($user['email'], $user['full_name'], 'approved', 'Votre demande de renouvellement a été approuvée avec succès.');
                logNotification('renewal_response', $user['email'], $emailSent, "Approbation pour: " . $user['full_name']);
                
                if ($emailSent) {
                    error_log("✅ Notification approbation renouvellement envoyée à: " . $user['email']);
                } else {
                    error_log("❌ Échec envoi notification approbation renouvellement à: " . $user['email']);
                }
            }
        }
        
        header("location: " . url('/view/system-admin/renewals-view.php?success=renewal_approved'));
        exit();
        
    } catch (Exception $e) {
        // Annuler la transaction en cas d'erreur
        mysqli_rollback($con);
        error_log("Erreur renouvellement: " . $e->getMessage());
        header("location: " . url('/view/system-admin/renewals-view.php?error=' . urlencode($e->getMessage())));
        exit();
    }
} else {
    header("location: " . url('/view/system-admin/renewals-view.php?error=invalid_method'));
    exit();
}

?>
