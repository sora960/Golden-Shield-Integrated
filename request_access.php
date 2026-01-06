<?php
require_once 'config/database.php';
$domain = $_GET['domain'] ?? 'Unknown';

$sql = "INSERT INTO activity_logs (user_id, action, url, category, details) 
        VALUES (1, 'Request', ?, 'Access Request', 'User clicked Ask for Permission')";
$stmt = $pdo->prepare($sql);
$stmt->execute([$domain]);
?>