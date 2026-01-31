<?php
// Démarrer une session spécifique pour l'interface utilisateur
session_name('FRONTEND_SESSION');
session_start();

// Vérifier si l'utilisateur est connecté côté frontend
if (!isset($_SESSION['front_citizen_id']) || !isset($_SESSION['front_user_role'])) {
    header('Location: login.php');
    exit();
}

// Configuration DB
require_once(__DIR__ . '/../E-PERMIS/config/db_conn.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $citizen_id = $_SESSION['front_citizen_id'];
    $licence_no = trim($_POST['numPermis']);
    $reason = trim($_POST['reason']);
    $current_expiry = trim($_POST['current_expiry']);
    
    if (empty($licence_no) || empty($reason) || empty($current_expiry)) {
        header('Location: index_private.php?error=missing_data');
        exit();
    }
    
    try {
        // Commencer une transaction
        mysqli_begin_transaction($con);
        
        // Vérifier le statut actuel et permettre une nouvelle demande si le permis a expiré
        $sql_check = "SELECT renewal_status, new_expiry_date FROM citizen_profile WHERE citizen_id = ?";
        $stmt_check = mysqli_stmt_init($con);
        
        if (mysqli_stmt_prepare($stmt_check, $sql_check)) {
            mysqli_stmt_bind_param($stmt_check, "s", $citizen_id);
            mysqli_stmt_execute($stmt_check);
            $result_check = mysqli_stmt_get_result($stmt_check);
            $existing = mysqli_fetch_assoc($result_check);
            
            if ($existing) {
                $current_status = $existing['renewal_status'];
                $expiry_date = $existing['new_expiry_date'];
                
                // Si une demande est en cours, empêcher une nouvelle demande
                if ($current_status == 'requested') {
                    header('Location: index_private.php?error=request_already_exists');
                    exit();
                }
                
                // Si le permis a été approuvé, permettre une nouvelle demande
                // (pas de vérification d'expiration nécessaire)
            }
        }
        
        // Vérifier si le conducteur existe dans la table driver
        $sql_check_driver = "SELECT licence_no FROM driver WHERE licence_no = ?";
        $stmt_check_driver = mysqli_stmt_init($con);
        if (mysqli_stmt_prepare($stmt_check_driver, $sql_check_driver)) {
            mysqli_stmt_bind_param($stmt_check_driver, "s", $licence_no);
            mysqli_stmt_execute($stmt_check_driver);
            $result_check_driver = mysqli_stmt_get_result($stmt_check_driver);
            $driver_exists = mysqli_fetch_assoc($result_check_driver);
            
            if (!$driver_exists) {
                // Le conducteur n'existe pas, le créer d'abord
                $sql_create_driver = "INSERT INTO driver 
                (nic, licence_no, name, email, address, mobile_no, point_balance, licence_status, register_status, added_by, renewal_requested, renewal_status, renewal_request_date, current_expiry_date, renewal_reason) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), ?, ?)";

                $stmt_create_driver = mysqli_stmt_init($con);

                if (mysqli_stmt_prepare($stmt_create_driver, $sql_create_driver)) {
                    // Valeurs par défaut
                    $nic = "NIC" . time();
                    $name = "Nom non fourni";
                    $email = "email@nonfourni.com";
                    $address = "Adresse non fournie";
                    $mobile_no = "0000000000";
                    $point_balance = 30;
                    $licence_status = 1;
                    $register_status = 1;
                    $added_by = "USER";

                    // Valeurs pour les colonnes 'enum' qui doivent être passées par référence
                    $renewal_requested = 'yes'; // Doit être 'yes' ou 'no'
                    $renewal_status = 'requested'; // Doit être 'none', 'requested', 'approved', ou 'rejected'
                    $current_expiry = date('Y-m-d', strtotime("+1 year")); // Date d'expiration dans 1 an
                    $renewal_reason = "Non précisé"; // Raison pour le renouvellement
                   
                    // Liaison des paramètres (assure-toi que les types correspondent correctement ==> ssssssiiisssss pour nos 14 params)
                    mysqli_stmt_bind_param($stmt_create_driver, "ssssssiiisssss", 
                    $nic, $licence_no, $name, $email, $address, $mobile_no, 
                    $point_balance, $licence_status, $register_status, $added_by, 
                    $renewal_requested, $renewal_status, $current_expiry, $renewal_reason);  
                                        
                    if (!mysqli_stmt_execute($stmt_create_driver)) {
                        throw new Exception("Erreur lors de la création du conducteur: " . mysqli_stmt_error($stmt_create_driver));
                    }
                } else {
                    throw new Exception("Erreur de préparation de la création du conducteur");
                }
            } else {
                // Le conducteur existe, mettre à jour
                $sql = "UPDATE driver SET 
                        renewal_requested = 'yes',
                        renewal_status = 'requested',
                        renewal_request_date = NOW(),
                        current_expiry_date = ?,
                        renewal_reason = ?
                        WHERE licence_no = ?";
                
                $stmt = mysqli_stmt_init($con);
                if (!mysqli_stmt_prepare($stmt, $sql)) {
                    throw new Exception("Erreur de préparation de la requête");
                }
                
                mysqli_stmt_bind_param($stmt, "sss", $current_expiry, $reason, $licence_no);
                
                if (!mysqli_stmt_execute($stmt)) {
                    throw new Exception("Erreur lors de la soumission: " . mysqli_stmt_error($stmt));
                }
            }
        } else {
            throw new Exception("Erreur de préparation de la vérification du conducteur");
        }
        
        // Mettre à jour aussi citizen_profile si elle existe
        $sql_citizen = "UPDATE citizen_profile SET 
                       renewal_requested = 'yes',
                       renewal_status = 'requested',
                       renewal_request_date = NOW()
                       WHERE citizen_id = ?";
        
        $stmt_citizen = mysqli_stmt_init($con);
        if (mysqli_stmt_prepare($stmt_citizen, $sql_citizen)) {
            mysqli_stmt_bind_param($stmt_citizen, "s", $citizen_id);
            mysqli_stmt_execute($stmt_citizen);
        }
        
        // Enregistrer la date d'expiration actuelle dans licence_expiry
        $sql_expiry = "INSERT INTO licence_expiry (licence_no, expiry_date) VALUES (?, ?) 
                       ON DUPLICATE KEY UPDATE expiry_date = VALUES(expiry_date)";
        
        $stmt_expiry = mysqli_stmt_init($con);
        if (mysqli_stmt_prepare($stmt_expiry, $sql_expiry)) {
            mysqli_stmt_bind_param($stmt_expiry, "ss", $licence_no, $current_expiry);
            mysqli_stmt_execute($stmt_expiry);
        }
        
        // Récupérer les informations du conducteur pour l'email
        // D'abord essayer de récupérer depuis citizen_profile (informations réelles)
        $sql_citizen_info = "SELECT full_name, email FROM citizen_profile WHERE licence_number = ?";
        $stmt_citizen_info = mysqli_stmt_init($con);
        if (mysqli_stmt_prepare($stmt_citizen_info, $sql_citizen_info)) {
            mysqli_stmt_bind_param($stmt_citizen_info, "s", $licence_no);
            mysqli_stmt_execute($stmt_citizen_info);
            $result_citizen_info = mysqli_stmt_get_result($stmt_citizen_info);
            $citizen_info = mysqli_fetch_assoc($result_citizen_info);
            
            if ($citizen_info) {
                $full_name = $citizen_info['full_name'];
                $email = $citizen_info['email'];
                
                // Mettre à jour les informations dans la table driver
                $sql_update_driver_info = "UPDATE driver SET name = ?, email = ? WHERE licence_no = ?";
                $stmt_update_driver_info = mysqli_stmt_init($con);
                if (mysqli_stmt_prepare($stmt_update_driver_info, $sql_update_driver_info)) {
                    mysqli_stmt_bind_param($stmt_update_driver_info, "sss", $full_name, $email, $licence_no);
                    mysqli_stmt_execute($stmt_update_driver_info);
                }
            } else {
                // Fallback: récupérer depuis driver
                $sql_driver = "SELECT name, email FROM driver WHERE licence_no = ?";
                $stmt_driver = mysqli_stmt_init($con);
                if (mysqli_stmt_prepare($stmt_driver, $sql_driver)) {
                    mysqli_stmt_bind_param($stmt_driver, "s", $licence_no);
                    mysqli_stmt_execute($stmt_driver);
                    $result_driver = mysqli_stmt_get_result($stmt_driver);
                    $driver_info = mysqli_fetch_assoc($result_driver);
                    
                    if ($driver_info) {
                        $full_name = $driver_info['name'];
                        $email = $driver_info['email'];
                    } else {
                        $full_name = "Utilisateur inconnu";
                        $email = "email@inconnu.com";
                    }
                } else {
                    $full_name = "Utilisateur inconnu";
                    $email = "email@inconnu.com";
                }
            }
            
            if ($full_name && $email) {
                
                // Envoyer notification email à l'admin
                require_once 'includes/email-notifications.inc.php';
                
                $adminEmail = 'bouyabri04@gmail.com';
                $renewalReasonText = '';
                switch($reason) {
                    case 'expiration':
                        $renewalReasonText = 'Expiration du permis';
                        break;
                    case 'loss':
                        $renewalReasonText = 'Perte du permis';
                        break;
                    case 'theft':
                        $renewalReasonText = 'Vol du permis';
                        break;
                    case 'damage':
                        $renewalReasonText = 'Dommage du permis';
                        break;
                    default:
                        $renewalReasonText = $reason;
                }
                
                $emailSent = sendRenewalRequestNotification($adminEmail, $full_name, $email, $renewalReasonText);
                logNotification('renewal_request', $adminEmail, $emailSent, "Demande de: " . $full_name);
                
                if ($emailSent) {
                    error_log("✅ Notification demande renouvellement envoyée à l'admin");
                } else {
                    error_log("❌ Échec envoi notification demande renouvellement à l'admin");
                }
            } else {
                error_log("❌ Informations conducteur non trouvées pour licence: " . $licence_no);
            }
        } else {
            error_log("❌ Erreur requête informations conducteur: " . mysqli_error($con));
        }
        
        // Valider la transaction
        mysqli_commit($con);
        
        header('Location: index_private.php?success=renewal_requested');
        exit();
        
    } catch (Exception $e) {
        // Annuler la transaction en cas d'erreur
        mysqli_rollback($con);
        error_log("Erreur demande renouvellement: " . $e->getMessage());
        header('Location: index_private.php?error=' . urlencode($e->getMessage()));
        exit();
    }
} else {
    header('Location: index_private.php?error=invalid_method');
    exit();
}
?>
