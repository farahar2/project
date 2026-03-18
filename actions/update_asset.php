<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $serial_number = trim($_POST['serial_number']);
    $device_name = trim($_POST['device_name']);
    $price = $_POST['price'];
    $status = $_POST['status'];
    $category_id = $_POST['category_id'];

    $sql = "UPDATE assets 
            SET serial_number = ?, 
                device_name = ?, 
                price = ?, 
                status = ?, 
                category_id = ?
            WHERE id = ?";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$serial_number, $device_name, $price, $status, $category_id, $id]);
}

header("Location: ../dashboard.php");
exit;
?>