<?php
session_start();
require_once 'config/database.php'; 
header('Content-Type: application/json');

try {
    // Select the specific new columns
    $stmt = $pdo->prepare("SELECT id, url, category, timestamp 
                           FROM activity_logs 
                           WHERE action = 'Blocked' 
                           AND timestamp > DATE_SUB(NOW(), INTERVAL 1 MINUTE)
                           ORDER BY id DESC LIMIT 1");
    $stmt->execute();
    $alert = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($alert) {
        $last_seen_id = $_SESSION['last_alert_id'] ?? 0;

        if ($alert['id'] > $last_seen_id) {
            $_SESSION['last_alert_id'] = $alert['id'];
            
            echo json_encode([
                'new_alert' => true,
                'category' => $alert['category'], // Now pulling from the category column
                'url' => $alert['url'],           // Now pulling from the url column
                'time' => date('H:i:s', strtotime($alert['timestamp']))
            ]);
            exit;
        }
    }
    echo json_encode(['new_alert' => false]);
} catch (PDOException $e) {
    echo json_encode(['error' => $e->getMessage()]);
}