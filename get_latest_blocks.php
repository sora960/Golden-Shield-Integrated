<?php
require_once 'config/database.php';
header('Content-Type: application/json');

/**
 * Smart System Pulse - Version 2.2
 * Filters out items if the exact URL OR the base domain is whitelisted.
 */
$query = "SELECT a.id, a.action, a.url, a.category, a.details, a.timestamp 
          FROM activity_logs a 
          LEFT JOIN shield_whitelist w_url 
            ON a.url COLLATE utf8mb4_unicode_ci = w_url.url COLLATE utf8mb4_unicode_ci
          WHERE a.action COLLATE utf8mb4_unicode_ci IN ('Blocked', 'Request') 
          AND a.action COLLATE utf8mb4_unicode_ci != 'Dismissed'
          AND w_url.url IS NULL 
          AND NOT EXISTS (
              SELECT 1 FROM shield_whitelist w_dom 
              WHERE (CASE 
                WHEN a.url COLLATE utf8mb4_unicode_ci LIKE 'http%' THEN 
                    SUBSTRING_INDEX(SUBSTRING_INDEX(SUBSTRING_INDEX(a.url COLLATE utf8mb4_unicode_ci, '/', 3), '://', -1), '/', 1)
                ELSE a.url COLLATE utf8mb4_unicode_ci
              END) = w_dom.url COLLATE utf8mb4_unicode_ci
          )
          ORDER BY a.id DESC LIMIT 8";

try {
    $stmt = $pdo->query($query);
    $activities = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($activities as &$item) {
        $item['time_formatted'] = date('H:i', strtotime($item['timestamp']));
        
        switch($item['action']) {
            case 'Blocked':
                $item['icon'] = 'fa-shield-virus';
                $item['color'] = 'danger';
                break;
            case 'Request':
                $item['icon'] = 'fa-paper-plane';
                $item['color'] = 'primary';
                break;
            default:
                $item['icon'] = 'fa-stream';
                $item['color'] = 'secondary';
        }
    }
    echo json_encode($activities);
} catch (PDOException $e) {
    // Log error for debugging but return empty array to frontend
    error_log("Notification Sync Error: " . $e->getMessage());
    echo json_encode([]);
}