<?php
require_once 'config/database.php';

// Log activity if user was logged in
if (isset($_SESSION['user_id'])) {
    $stmt = $pdo->prepare("INSERT INTO activity_logs (user_id, action) VALUES (?, ?)");
    $stmt->execute([$_SESSION['user_id'], 'logout']);
}

session_destroy();
header("Location: login.php");
exit();
?>