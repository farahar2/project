<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

require_once 'config/db.php';

// Edit mode check
$edit_mode = false;
$edit_asset = null;

if (isset($_GET['edit'])) {
    $edit_mode = true;
    $edit_id = $_GET['edit'];

    $sql = "SELECT * FROM assets WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$edit_id]);
    $edit_asset = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$edit_asset) {
        $edit_mode = false;
    }
}

// Search check
$search = '';
if (isset($_GET['search'])) {
    $search = trim($_GET['search']);
}

// Fetch assets
if ($search !== '') {
    $sql = "SELECT 
                assets.id,
                assets.serial_number,
                assets.device_name,
                assets.price,
                assets.status,
                categories.name AS category_name
            FROM assets 
            INNER JOIN categories ON assets.category_id = categories.id
            WHERE assets.device_name LIKE ? 
               OR assets.serial_number LIKE ?";
    $stmt = $pdo->prepare($sql);
    $search_term = '%' . $search . '%';
    $stmt->execute([$search_term, $search_term]);
} else {
    $sql = "SELECT 
                assets.id,
                assets.serial_number,
                assets.device_name,
                assets.price,
                assets.status,
                categories.name AS category_name
            FROM assets 
            INNER JOIN categories ON assets.category_id = categories.id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
}

$assets = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch categories
$sql_categories = "SELECT * FROM categories";
$stmt_categories = $pdo->prepare($sql_categories);
$stmt_categories->execute();
$categories = $stmt_categories->fetchAll(PDO::FETCH_ASSOC);

// Financial summary
$sql_summary = "SELECT 
                    COUNT(*) AS total_assets,
                    SUM(price) AS total_value
                FROM assets";
$stmt_summary = $pdo->prepare($sql_summary);
$stmt_summary->execute();
$summary = $stmt_summary->fetch(PDO::FETCH_ASSOC);

// Status counts
$sql_status = "SELECT status, COUNT(*) AS count FROM assets GROUP BY status";
$stmt_status = $pdo->prepare($sql_status);
$stmt_status->execute();
$status_counts = $stmt_status->fetchAll(PDO::FETCH_ASSOC);

$status_summary = [
    'Deployed' => 0,
    'Available' => 0,
    'Under Repair' => 0
];
foreach ($status_counts as $sc) {
    $status_summary[$sc['status']] = $sc['count'];
}

require 'views/dashboard.php';
?>