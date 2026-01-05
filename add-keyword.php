<?php
require_once 'config/database.php';
require_once 'includes/auth-check.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['new_keyword'])) {
    $keyword = trim($_POST['new_keyword']);
    $category = $_POST['category'] ?? 'General';

    if (!empty($keyword)) {
        $stmt = $pdo->prepare("INSERT INTO keyword_blocks (keyword, category, status, created_at) VALUES (?, ?, 'Blocked', NOW())");
        $stmt->execute([$keyword, $category]);
        header("Location: keyword-shield.php?message=Rule+Added+for+" . urlencode($category));
        exit();
    }
}

if (isset($_GET['remove'])) {
    $id = intval($_GET['remove']);
    $pdo->prepare("DELETE FROM keyword_blocks WHERE id = ?")->execute([$id]);
    header("Location: keyword-shield.php?message=Rule+Removed");
    exit();
}

header("Location: keyword-shield.php");