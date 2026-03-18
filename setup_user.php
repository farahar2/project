<?php
require_once 'config/db.php';

$username = 'admin';
$password = 'admin123';

$hashed_password = password_hash($password, PASSWORD_DEFAULT);

$sql = "INSERT INTO users (username, password) VALUES (?, ?)";
$stmt = $pdo->prepare($sql);
$stmt->execute([$username, $hashed_password]);

echo "<h2>User created successfully!</h2>";
echo "<p>Username: <strong>admin</strong></p>";
echo "<p>Password: <strong>admin123</strong></p>";
echo "<br><p style='color:red;'><strong>DELETE THIS FILE NOW!</strong></p>";
?>