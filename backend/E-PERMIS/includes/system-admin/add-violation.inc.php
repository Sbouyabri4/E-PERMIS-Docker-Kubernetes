<?php
require_once '../../config/paths.php';
require_once '../../config/db_conn.php';

// La connexion à la base de données est déjà établie dans db_conn.php
// Vérifier que la connexion est valide
if (!$con) {
    error_log("Erreur connexion DB: Connexion non établie");
    header("location: " . url('/view/system-admin/violations-view.php?error=Erreur de connexion à la base de données'));
    exit;
}

try {
    // Validation des données
    $licence_no = trim($_POST['licence_no']);
    $violation = trim($_POST['violation_type']);
    $amount = floatval($_POST['amount']);
    $points = intval($_POST['points']);
    $driver_name = trim($_POST['driver_name']);
    $driver_email = trim($_POST['driver_email']);
    $vehicle_no = trim($_POST['vehicle_no']);
    $location = trim($_POST['location']);
    $officer_id = trim($_POST['officer_id']);

    // Validation du format du numéro de permis
    if (!preg_match('/^\d{2}\/\d{6}$/', $licence_no)) {
        throw new Exception("Format de numéro de permis invalide. Utilisez le format 00/000000");
    }

    // Validation du format du numéro de véhicule
    if (!preg_match('/^\d{5}-[A-Z]-\d{1,2}$/', $vehicle_no)) {
        throw new Exception("Format de numéro de véhicule invalide. Utilisez le format 12345-A-(1-99)");
    }

    // Validation de l'email
    if (!filter_var($driver_email, FILTER_VALIDATE_EMAIL)) {
        throw new Exception("Format d'email invalide");
    }

    // Validation des montants et points
    if ($amount <= 0 || $points <= 0) {
        throw new Exception("Le montant et les points doivent être positifs");
    }

    // Vérifier que l'officier existe
    $sql = "SELECT user_id FROM user_login WHERE user_id = ? AND user_role = 'Police Officer'";
    $stmt = mysqli_stmt_init($con);
    if (mysqli_stmt_prepare($stmt, $sql)) {
        mysqli_stmt_bind_param($stmt, "s", $officer_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        if (mysqli_num_rows($result) == 0) {
            // Si l'officier n'existe pas, utiliser l'ID 1 par défaut
            $officer_id = "1";
        }
    }
    mysqli_stmt_close($stmt);

    // Commencer une transaction
    mysqli_begin_transaction($con);

    // Upsert du conducteur
    $sql = "INSERT INTO driver (nic, licence_no, name, email, address, mobile_no, point_balance, licence_status, register_status, added_by) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?) 
            ON DUPLICATE KEY UPDATE name = VALUES(name), email = VALUES(email), address = VALUES(address), mobile_no = VALUES(mobile_no)";
    $stmt = mysqli_stmt_init($con);
    if (!mysqli_stmt_prepare($stmt, $sql)) {
        throw new Exception("Erreur de préparation de la requête conducteur: " . mysqli_error($con));
    }
    
    // Valeurs par défaut pour les champs obligatoires
    $nic = "NIC" . time(); // Générer un NIC temporaire
    $address = "Adresse non fournie";
    $mobile_no = "0000000000";
    $point_balance = 30; // Points par défaut
    $licence_status = 1; // Actif
    $register_status = 1; // Enregistré
    $added_by = "ADMIN";
    
    mysqli_stmt_bind_param($stmt, "ssssssiiis", $nic, $licence_no, $driver_name, $driver_email, $address, $mobile_no, $point_balance, $licence_status, $register_status, $added_by);
    if (!mysqli_stmt_execute($stmt)) {
        throw new Exception("Erreur lors de l'ajout/mise à jour du conducteur: " . mysqli_stmt_error($stmt) . " | SQL: " . $sql);
    }
    mysqli_stmt_close($stmt);

    // Insérer l'infraction
    $sql = "INSERT INTO fine (licence_no, violation, amount, points, vehicle_no, location, officer_id, violation_date, message, court_name, payment_status) VALUES (?, ?, ?, ?, ?, ?, ?, NOW(), ?, ?, ?)";
    $stmt = mysqli_stmt_init($con);
    if (!mysqli_stmt_prepare($stmt, $sql)) {
        throw new Exception("Erreur de préparation de la requête infraction: " . mysqli_error($con));
    }
    
    // Valeurs par défaut pour les champs obligatoires
    $message = "Infraction enregistrée automatiquement";
    $court_name = "Tribunal de première instance";
    $payment_status = 0; // Non payé
    
    mysqli_stmt_bind_param($stmt, "sssssssssi", $licence_no, $violation, $amount, $points, $vehicle_no, $location, $officer_id, $message, $court_name, $payment_status);
    if (!mysqli_stmt_execute($stmt)) {
        throw new Exception("Erreur lors de l'ajout de l'infraction: " . mysqli_stmt_error($stmt));
    }
    
    $fine_id = mysqli_insert_id($con);
    mysqli_stmt_close($stmt);

    // Mettre à jour les points du conducteur
    $sql = "UPDATE driver SET point_balance = point_balance - ? WHERE licence_no = ?";
    $stmt = mysqli_stmt_init($con);
    if (!mysqli_stmt_prepare($stmt, $sql)) {
        throw new Exception("Erreur de préparation de la requête points");
    }
    mysqli_stmt_bind_param($stmt, "is", $points, $licence_no);
    if (!mysqli_stmt_execute($stmt)) {
        throw new Exception("Erreur lors de la mise à jour des points");
    }
    mysqli_stmt_close($stmt);

    // Valider la transaction
    mysqli_commit($con);
    
    // SYNCHRONISATION AUTOMATIQUE VERS UPRIGHT
    error_log("🔄 Début synchronisation auto pour infraction ID: $fine_id");
    
    // Récupérer l'infraction de la table fine
    $sql = "SELECT * FROM fine WHERE fine_id = ?";
    $stmt = mysqli_stmt_init($con);
    if (mysqli_stmt_prepare($stmt, $sql)) {
        mysqli_stmt_bind_param($stmt, "i", $fine_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $violation = mysqli_fetch_assoc($result);
        
        if ($violation) {
            error_log("✅ Infraction trouvée: " . $violation['violation'] . " (Licence: " . $violation['licence_no'] . ")");
            
            // Trouver le citoyen correspondant
            $sql = "SELECT * FROM citizen_profile WHERE licence_number = ?";
            $stmt = mysqli_stmt_init($con);
            if (mysqli_stmt_prepare($stmt, $sql)) {
                mysqli_stmt_bind_param($stmt, "s", $violation['licence_no']);
                mysqli_stmt_execute($stmt);
                $result = mysqli_stmt_get_result($stmt);
                $citizen = mysqli_fetch_assoc($result);
                
                if ($citizen) {
                    error_log("✅ Citoyen trouvé: " . $citizen['full_name'] . " (ID: " . $citizen['citizen_id'] . ")");
                    
                    // Vérifier si l'infraction existe déjà
                    $sql = "SELECT * FROM citizen_violations WHERE citizen_id = ? AND licence_number = ? AND violation_type = ? AND violation_date = ?";
                    $stmt = mysqli_stmt_init($con);
                    if (mysqli_stmt_prepare($stmt, $sql)) {
                        mysqli_stmt_bind_param($stmt, "ssss", $citizen['citizen_id'], $violation['licence_no'], $violation['violation'], $violation['violation_date']);
                        mysqli_stmt_execute($stmt);
                        $result = mysqli_stmt_get_result($stmt);
                        
                        if (mysqli_num_rows($result) == 0) {
                            error_log("🔄 Insertion de l'infraction dans citizen_violations...");
                            
                            // Insérer l'infraction dans citizen_violations
                            $violation_id = 'VIO' . time() . rand(1000, 9999);
                            $sql = "INSERT INTO citizen_violations (violation_id, citizen_id, licence_number, violation_type, fine_amount, points_deducted, location, officer_name, violation_date, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
                            $stmt = mysqli_stmt_init($con);
                            if (mysqli_stmt_prepare($stmt, $sql)) {
                                $status = 'Pending';
                                $officer_name = 'Officier Admin';
                                mysqli_stmt_bind_param($stmt, "ssssisssss", $violation_id, $citizen['citizen_id'], $violation['licence_no'], $violation['violation'], $violation['amount'], $violation['points'], $violation['location'], $officer_name, $violation['violation_date'], $status);
                                
                                if (mysqli_stmt_execute($stmt)) {
                                    error_log("✅ Infraction synchronisée avec ID: $violation_id");
                                    
                                    // Mettre à jour les points du citoyen (max 30, pas de valeurs négatives)
                                    $points_to_deduct = (int)$violation['points'];
                                    $current_points = (int)$citizen['points_remaining'];
                                    $new_points = max(0, min(30, $current_points - $points_to_deduct));
                                    
                                    $sql = "UPDATE citizen_profile SET points_remaining = ? WHERE citizen_id = ?";
                                    $stmt = mysqli_stmt_init($con);
                                    if (mysqli_stmt_prepare($stmt, $sql)) {
                                        mysqli_stmt_bind_param($stmt, "is", $new_points, $citizen['citizen_id']);
                                        if (mysqli_stmt_execute($stmt)) {
                                            error_log("✅ Points mis à jour: " . $current_points . " → " . $new_points . " (déduction: " . $points_to_deduct . ")");
                                            
                                            // Synchroniser avec la table driver
                                            $sql2 = "UPDATE driver SET point_balance = ? WHERE licence_no = ?";
                                            $stmt2 = mysqli_stmt_init($con);
                                            if (mysqli_stmt_prepare($stmt2, $sql2)) {
                                                mysqli_stmt_bind_param($stmt2, "is", $new_points, $violation['licence_no']);
                                                mysqli_stmt_execute($stmt2);
                                                mysqli_stmt_close($stmt2);
                                                error_log("✅ Points synchronisés dans driver: " . $new_points);
                                                
                                                // Envoyer notification email à l'utilisateur
                                                require_once '../../../upright/includes/email-notifications.inc.php';
                                                
                                                $violationDetails = "
                                                    <strong>Type d'infraction :</strong> " . htmlspecialchars($violation['violation']) . "<br>
                                                    <strong>Montant de l'amende :</strong> " . number_format($violation['amount'], 2) . " MAD<br>
                                                    <strong>Points déduits :</strong> " . $violation['points'] . "<br>
                                                    <strong>Lieu :</strong> " . htmlspecialchars($violation['location']) . "<br>
                                                    <strong>Date :</strong> " . date('d/m/Y H:i', strtotime($violation['violation_date'])) . "<br>
                                                    <strong>Points restants :</strong> " . $new_points . "/30
                                                ";
                                                
                                                $emailSent = sendViolationNotification($citizen['email'], $citizen['full_name'], $violationDetails);
                                                logNotification('violation', $citizen['email'], $emailSent, "Infraction: " . $violation['violation']);
                                                
                                                if ($emailSent) {
                                                    error_log("✅ Notification email envoyée à: " . $citizen['email']);
                                                } else {
                                                    error_log("❌ Échec envoi notification email à: " . $citizen['email']);
                                                }
                                            }
                                        } else {
                                            error_log("❌ Erreur mise à jour points: " . mysqli_error($con));
                                        }
                                    }
                                } else {
                                    error_log("❌ Erreur insertion infraction: " . mysqli_error($con));
                                }
                            } else {
                                error_log("❌ Erreur préparation insertion: " . mysqli_error($con));
                            }
                        } else {
                            error_log("ℹ️ Infraction déjà synchronisée");
                        }
                    } else {
                        error_log("❌ Erreur vérification doublon: " . mysqli_error($con));
                    }
                } else {
                    error_log("❌ Aucun citoyen trouvé pour la licence: " . $violation['licence_no']);
                }
            } else {
                error_log("❌ Erreur requête citoyen: " . mysqli_error($con));
            }
        } else {
            error_log("❌ Infraction non trouvée avec ID: $fine_id");
        }
    } else {
        error_log("❌ Erreur requête infraction: " . mysqli_error($con));
    }
    
    // Redirection vers la page des violations
    header("location: " . url('/view/system-admin/violations-view.php?success=Infraction ajoutée avec succès'));
    exit;

} catch (Exception $e) {
    // Annuler la transaction en cas d'erreur
    if (isset($con)) {
        mysqli_rollback($con);
        mysqli_close($con);
    }
    
    error_log("Erreur ajout infraction: " . $e->getMessage());
    header("location: " . url('/view/system-admin/violations-view.php?error=' . urlencode($e->getMessage())));
}
?>