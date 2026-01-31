<?php
session_start();
require_once(__DIR__ . '/../../config/db_conn.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $licence_no = isset($_POST['licence_no']) ? trim($_POST['licence_no']) : '';
    $new_points = isset($_POST['new_points']) ? (int) $_POST['new_points'] : null;

    if ($licence_no !== '' && $new_points !== null && $new_points >= 0 && $new_points <= 30) {
        // Mettre à jour la table driver
        $stmt = mysqli_prepare($con, "UPDATE driver SET point_balance = ? WHERE licence_no = ?");
        mysqli_stmt_bind_param($stmt, 'is', $new_points, $licence_no);
        mysqli_stmt_execute($stmt);
        
        // Synchroniser avec citizen_profile si le citoyen existe
        $stmt2 = mysqli_prepare($con, "UPDATE citizen_profile SET points_remaining = ? WHERE licence_number = ?");
        mysqli_stmt_bind_param($stmt2, 'is', $new_points, $licence_no);
        mysqli_stmt_execute($stmt2);
        mysqli_stmt_close($stmt2);
    }
}

header('Location: /Permis/E-PERMIS/view/system-admin/points-view.php');
exit();
?>




