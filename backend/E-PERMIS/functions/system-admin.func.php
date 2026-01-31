<?php
// System Admin Functions - Cleaned Version
// Only functions needed for: Violations, Renewals, Points

require_once(__DIR__ . '/../config/paths.php');

// Pagination DataTable
function getTotalRecords($con, $table, $search_column = "", $search_term = "")
{
    $sql = "SELECT COUNT(*) as total FROM $table";
    $params = [];
    $types = "";
    
    if (!empty($search_column) && !empty($search_term)) {
        $sql .= " WHERE $search_column LIKE ?";
        $params[] = "%$search_term%";
        $types .= "s";
    }
    
    $stmt = mysqli_prepare($con, $sql);
    if (!empty($params)) {
        mysqli_stmt_bind_param($stmt, $types, ...$params);
    }
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);
    return (int)$row['total'];
}

// View all records with pagination and search
function viewAll($conn, $table, $page, $limit, $search_column = "", $search_term = "", $order_column = "id")
{
    $offset = ($page - 1) * $limit;
    $sql = "SELECT * FROM $table";
    $params = [];
    $types = "";
    
    if (!empty($search_column) && !empty($search_term)) {
        $sql .= " WHERE $search_column LIKE ?";
        $params[] = "%$search_term%";
        $types .= "s";
    }
    
    $sql .= " ORDER BY $order_column DESC LIMIT ? OFFSET ?";
    $params[] = $limit;
    $params[] = $offset;
    $types .= "ii";
    
    $stmt = mysqli_prepare($conn, $sql);
    if (!empty($params)) {
        mysqli_stmt_bind_param($stmt, $types, ...$params);
    }
    mysqli_stmt_execute($stmt);
    return mysqli_stmt_get_result($stmt);
}

// Fine management functions
function addFine($con, $licence_no, $violation, $amount, $points, $vehicle_no, $officer_id, $location)
{
    $sql = "INSERT INTO fine (licence_no, violation, amount, points, vehicle_no, officer_id, location, violation_date) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())";
    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, "ssdisis", $licence_no, $violation, $amount, $points, $vehicle_no, $officer_id, $location);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    header("location: " . url('/view/system-admin/violations-view.php?error=none'));
    exit();
}

function updateDriverPoints($con, $licence_no, $new_points)
{
    // S'assurer que les points sont dans la plage valide (0-30)
    $new_points = max(0, min(30, (int)$new_points));
    
    // Mettre à jour la table driver
    $sql = "UPDATE driver SET point_balance = ? WHERE licence_no = ?";
    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, "is", $new_points, $licence_no);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    
    // Synchroniser avec citizen_profile
    $sql2 = "UPDATE citizen_profile SET points_remaining = ? WHERE licence_number = ?";
    $stmt2 = mysqli_prepare($con, $sql2);
    mysqli_stmt_bind_param($stmt2, "is", $new_points, $licence_no);
    mysqli_stmt_execute($stmt2);
    mysqli_stmt_close($stmt2);
    
    header("location: " . url('/view/system-admin/points-view.php?error=updated'));
    exit();
}

function updateLicenceExpiry($con, $licence_no, $new_expiry)
{
    // Create table if not exists
    $create_sql = "CREATE TABLE IF NOT EXISTS licence_expiry (
        id INT AUTO_INCREMENT PRIMARY KEY,
        licence_no VARCHAR(50) NOT NULL,
        expiry_date DATE NOT NULL,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )";
    mysqli_query($con, $create_sql);
    
    // Insert or update
    $sql = "INSERT INTO licence_expiry (licence_no, expiry_date) VALUES (?, ?) 
            ON DUPLICATE KEY UPDATE expiry_date = VALUES(expiry_date)";
    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, "ss", $licence_no, $new_expiry);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    header("location: " . url('/view/system-admin/renewals-view.php?error=updated'));
    exit();
}
?>