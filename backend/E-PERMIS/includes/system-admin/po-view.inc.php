<?php
// Liste des Police Officers avec pagination et recherche
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once(__DIR__ . '/../../config/db_conn.php');
require_once(__DIR__ . '/../../functions/system-admin.func.php');

$table = 'police_officer';

// Entrées GET
$page = isset($_GET['page']) && ctype_digit($_GET['page']) ? (int) $_GET['page'] : 1;
if ($page < 1) { $page = 1; }
$limit = 10;

$search_term = isset($_GET['search']) ? trim($_GET['search']) : '';
$search_column = isset($_GET['column']) ? trim($_GET['column']) : '';

// Totaux pour la pagination
$total_rows = getTotalRecords($con, $table, $search_column, $search_term);
$total_pages = max(1, (int)ceil($total_rows / $limit));
if ($page > $total_pages) { $page = $total_pages; }

// Récupération des données
// La table police_officer n'a pas de colonne 'id'; on ordonne par 'officer_id'
$result = viewAll($con, $table, $page, $limit, $search_column, $search_term, 'officer_id');


