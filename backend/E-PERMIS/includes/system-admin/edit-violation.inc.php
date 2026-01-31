<?php
// Backend pour modifier une infraction
if (session_status() === PHP_SESSION_NONE) { session_name("ADMIN_SESSION"); session_start(); }
require_once(__DIR__ . '/../../config/paths.php');
require_once(__DIR__ . '/../../config/db_conn.php');

if (!isset($_SESSION['admin_user_role']) || $_SESSION['admin_user_role'] !== 'System Admin') {
    header('Location: ' . url('/public/index.php'));
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . url('/view/system-admin/violations-view.php?error=requete_invalide'));
    exit();
}

$fine_id = intval($_POST['fine_id'] ?? 0);
$driver_name = trim($_POST['driver_name'] ?? '');
$driver_email = trim($_POST['driver_email'] ?? '');
$licence_no = trim($_POST['licence_no'] ?? '');
$violation_type = trim($_POST['violation_type'] ?? '');
$amount = floatval($_POST['amount'] ?? 0);
$points = intval($_POST['points'] ?? 0);
$vehicle_no = trim($_POST['vehicle_no'] ?? '');
$location = trim($_POST['location'] ?? '');
$officer_id = trim($_POST['officer_id'] ?? '');

// Validation
$errors = [];
if ($fine_id < 1) { $errors[] = 'ID infraction invalide'; }
if (empty($driver_name) || strlen($driver_name) < 3) { $errors[] = 'Nom du conducteur invalide'; }
if (empty($driver_email) || !filter_var($driver_email, FILTER_VALIDATE_EMAIL)) { $errors[] = 'Email du conducteur invalide'; }
if (!preg_match('/^[0-9]{2}\/[0-9]{6}$/', $licence_no)) { $errors[] = 'Numéro de permis invalide'; }
if (empty($violation_type)) { $errors[] = 'Type d\'infraction requis'; }
if ($amount < 10 || $amount > 5000) { $errors[] = 'Montant invalide (10-5000 MAD)'; }
if ($points < 1 || $points > 12) { $errors[] = 'Points invalides (1-12)'; }
if (!preg_match('/^[0-9]{5}-[A-Z]-([1-9][0-9]?)$/', $vehicle_no)) { $errors[] = 'Format véhicule invalide'; }
if (empty($location)) { $errors[] = 'Lieu requis'; }
if (!preg_match('/^[0-9]{1,6}$/', $officer_id)) { $errors[] = 'ID agent invalide'; }

if ($errors) {
    header('Location: ' . url('/view/system-admin/violations-view.php?error=' . urlencode(implode(', ', $errors))));
    exit();
}

require_once(__DIR__ . '/../../config/db_conn.php');
if (!$con) {
    header('Location: ' . url('/view/system-admin/violations-view.php?error=' . urlencode('Connexion BD: ' . mysqli_connect_error())));
    exit();
}

try {
    mysqli_begin_transaction($con);

    // Vérifier que l'infraction existe
    $check = mysqli_prepare($con, 'SELECT licence_no, points FROM fine WHERE fine_id = ?');
    mysqli_stmt_bind_param($check, 'i', $fine_id);
    mysqli_stmt_execute($check);
    $result = mysqli_stmt_get_result($check);
    
    if (!$result || mysqli_num_rows($result) === 0) {
        throw new Exception('Infraction non trouvée');
    }
    
    $old_data = mysqli_fetch_assoc($result);
    $old_licence = $old_data['licence_no'];
    $old_points = intval($old_data['points']);
    mysqli_stmt_close($check);

    // Mettre à jour l'infraction
    $update = mysqli_prepare($con, 'UPDATE fine SET licence_no=?, violation=?, amount=?, points=?, vehicle_no=?, officer_id=?, location=? WHERE fine_id=?');
    mysqli_stmt_bind_param($update, 'ssdisssi', $licence_no, $violation_type, $amount, $points, $vehicle_no, $officer_id, $location, $fine_id);
    
    if (!mysqli_stmt_execute($update)) {
        throw new Exception('Erreur mise à jour infraction: ' . mysqli_error($con));
    }
    mysqli_stmt_close($update);

    // Mettre à jour les informations du conducteur
    $update_driver = mysqli_prepare($con, 'UPDATE driver SET name=?, email=? WHERE licence_no=?');
    mysqli_stmt_bind_param($update_driver, 'sss', $driver_name, $driver_email, $licence_no);
    mysqli_stmt_execute($update_driver);
    mysqli_stmt_close($update_driver);

    // Ajuster les points du conducteur (si licence_no a changé)
    if ($old_licence !== $licence_no) {
        // Restaurer les points de l'ancien conducteur
        $restore = mysqli_prepare($con, 'UPDATE driver SET point_balance = point_balance + ? WHERE licence_no = ?');
        mysqli_stmt_bind_param($restore, 'is', $old_points, $old_licence);
        mysqli_stmt_execute($restore);
        mysqli_stmt_close($restore);
        
        // Retirer les points du nouveau conducteur
        $deduct = mysqli_prepare($con, 'UPDATE driver SET point_balance = GREATEST(0, point_balance - ?) WHERE licence_no = ?');
        mysqli_stmt_bind_param($deduct, 'is', $points, $licence_no);
        mysqli_stmt_execute($deduct);
        mysqli_stmt_close($deduct);
    } else {
        // Même conducteur, ajuster la différence de points
        $point_diff = $points - $old_points;
        if ($point_diff !== 0) {
            $adjust = mysqli_prepare($con, 'UPDATE driver SET point_balance = GREATEST(0, point_balance - ?) WHERE licence_no = ?');
            mysqli_stmt_bind_param($adjust, 'is', $point_diff, $licence_no);
            mysqli_stmt_execute($adjust);
            mysqli_stmt_close($adjust);
        }
    }

    mysqli_commit($con);
    mysqli_close($con);

    header('Location: ' . url('/view/system-admin/violations-view.php?success=' . urlencode('Infraction modifiée avec succès')));
} catch (Exception $e) {
    mysqli_rollback($con);
    mysqli_close($con);
    header('Location: ' . url('/view/system-admin/violations-view.php?error=' . urlencode($e->getMessage())));
}
?>
