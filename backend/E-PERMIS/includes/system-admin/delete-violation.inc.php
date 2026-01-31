<?php
// Backend pour supprimer une infraction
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

if ($fine_id < 1) {
    header('Location: ' . url('/view/system-admin/violations-view.php?error=ID_infraction_invalide'));
    exit();
}

require_once(__DIR__ . '/../../config/db_conn.php');
if (!$con) {
    header('Location: ' . url('/view/system-admin/violations-view.php?error=' . urlencode('Connexion BD: ' . mysqli_connect_error())));
    exit();
}

try {
    mysqli_begin_transaction($con);

    // Récupérer les données de l'infraction avant suppression
    $get_data = mysqli_prepare($con, 'SELECT licence_no, points FROM fine WHERE fine_id = ?');
    mysqli_stmt_bind_param($get_data, 'i', $fine_id);
    mysqli_stmt_execute($get_data);
    $result = mysqli_stmt_get_result($get_data);
    
    if (!$result || mysqli_num_rows($result) === 0) {
        throw new Exception('Infraction non trouvée');
    }
    
    $data = mysqli_fetch_assoc($result);
    $licence_no = $data['licence_no'];
    $points = intval($data['points']);
    mysqli_stmt_close($get_data);

    // Supprimer l'infraction
    $delete = mysqli_prepare($con, 'DELETE FROM fine WHERE fine_id = ?');
    mysqli_stmt_bind_param($delete, 'i', $fine_id);
    
    if (!mysqli_stmt_execute($delete)) {
        throw new Exception('Erreur suppression infraction: ' . mysqli_error($con));
    }
    mysqli_stmt_close($delete);

    // Restaurer les points du conducteur
    $restore = mysqli_prepare($con, 'UPDATE driver SET point_balance = LEAST(12, point_balance + ?) WHERE licence_no = ?');
    mysqli_stmt_bind_param($restore, 'is', $points, $licence_no);
    mysqli_stmt_execute($restore);
    mysqli_stmt_close($restore);

    mysqli_commit($con);
    mysqli_close($con);

    header('Location: ' . url('/view/system-admin/violations-view.php?success=' . urlencode('Infraction supprimée avec succès. Points restaurés.')));
} catch (Exception $e) {
    mysqli_rollback($con);
    mysqli_close($con);
    header('Location: ' . url('/view/system-admin/violations-view.php?error=' . urlencode($e->getMessage())));
}
?>


