<?php
if (session_status() === PHP_SESSION_NONE) { session_name("ADMIN_SESSION"); session_start(); }
require_once(__DIR__ . '/../../config/paths.php');
require_once(__DIR__ . '/../../config/db_conn.php');

if (!isset($_SESSION['admin_user_role']) || $_SESSION['admin_user_role'] !== 'System Admin') {
    header('Location: ' . url('/public/index.php'));
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . url('/view/system-admin/renewals-view.php?error=requete_invalide'));
    exit();
}

$licence_no = trim($_POST['licence_no'] ?? '');
$new_expiry = trim($_POST['new_expiry'] ?? '');

$errors = [];
if (!preg_match('/^[0-9]{2}\/[0-9]{6}$/', $licence_no)) {
    $errors[] = 'Numéro de permis invalide (12/345678)';
}
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $new_expiry)) {
    $errors[] = 'Date invalide (yyyy-mm-dd)';
}
if ($errors) {
    header('Location: ' . url('/view/system-admin/renewals-view.php?error=' . urlencode(implode(', ', $errors))));
    exit();
}

require_once(__DIR__ . '/../../config/db_conn.php');
// La connexion à la base de données est déjà établie dans db_conn.php
if (!$con) {
    header('Location: ' . url('/view/system-admin/renewals-view.php?error=' . urlencode('Connexion BD: Connexion non établie')));
    exit();
}

try {
    mysqli_begin_transaction($con);

    // Upsert dans licence_expiry
    $select = mysqli_prepare($con, 'SELECT 1 FROM licence_expiry WHERE licence_no = ?');
    mysqli_stmt_bind_param($select, 's', $licence_no);
    mysqli_stmt_execute($select);
    $exists = mysqli_stmt_get_result($select);

    if ($exists && mysqli_num_rows($exists) > 0) {
        $stmt = mysqli_prepare($con, 'UPDATE licence_expiry SET expiry_date = ? WHERE licence_no = ?');
        mysqli_stmt_bind_param($stmt, 'ss', $new_expiry, $licence_no);
    } else {
        $stmt = mysqli_prepare($con, 'INSERT INTO licence_expiry (licence_no, expiry_date) VALUES (?, ?)');
        mysqli_stmt_bind_param($stmt, 'ss', $licence_no, $new_expiry);
    }

    if (!mysqli_stmt_execute($stmt)) {
        throw new Exception('Erreur MAJ expiration: ' . mysqli_error($con));
    }
    mysqli_stmt_close($stmt);

    mysqli_commit($con);
    mysqli_close($con);

    header('Location: ' . url('/view/system-admin/renewals-view.php?success=' . urlencode('Renouvellement effectué pour ' . $licence_no)));
} catch (Exception $e) {
    mysqli_rollback($con);
    mysqli_close($con);
    header('Location: ' . url('/view/system-admin/renewals-view.php?error=' . urlencode($e->getMessage())));
}
?>

<?php
session_name("ADMIN_SESSION"); session_start();
require_once(__DIR__ . '/../../config/db_conn.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $licence_no = isset($_POST['licence_no']) ? trim($_POST['licence_no']) : '';
    $new_expiry = isset($_POST['new_expiry']) ? trim($_POST['new_expiry']) : '';

    // Ici on suppose qu'une table licence_expiry (licence_no, expiry_date) existe
    // Si elle n'existe pas encore, on pourrait stocker cela dans une nouvelle table à créer plus tard.
    if ($licence_no !== '' && $new_expiry !== '') {
        // Upsert naïf dans une table fictive licence_expiry
        mysqli_query($con, "CREATE TABLE IF NOT EXISTS licence_expiry (licence_no VARCHAR(50) PRIMARY KEY, expiry_date DATE NOT NULL)");

        $stmt = mysqli_prepare($con, "INSERT INTO licence_expiry (licence_no, expiry_date) VALUES (?, ?) ON DUPLICATE KEY UPDATE expiry_date = VALUES(expiry_date)");
        mysqli_stmt_bind_param($stmt, 'ss', $licence_no, $new_expiry);
        mysqli_stmt_execute($stmt);
    }
}

header('Location: /Permis/E-PERMIS/view/system-admin/renewals-view.php');
exit();
?>


