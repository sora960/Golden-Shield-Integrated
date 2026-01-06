<?php
require_once 'config/database.php';
require_once 'includes/auth-check.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $url = $_POST['url'] ?? '';
    
    if (empty($url)) {
        echo json_encode(['success' => false, 'message' => 'URL is required']);
        exit;
    }

    // Extract the hostname (e.g., www.google.com)
    $domain = parse_url($url, PHP_URL_HOST) ?: $url;

    try {
        $pdo->beginTransaction();

        // We insert BOTH the full URL and the Domain for maximum coverage
        $stmt = $pdo->prepare("INSERT IGNORE INTO whitelist (url) VALUES (?)");
        
        // 1. Specific URL
        $stmt->execute([$url]); 
        
        // 2. Base Domain (Crucial for search engines)
        $stmt->execute([$domain]); 

        $pdo->commit();
        echo json_encode(['success' => true, 'message' => 'Site and Domain are now trusted.']);
    } catch (Exception $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}