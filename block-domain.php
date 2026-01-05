<?php
require_once 'config/database.php';
require_once 'includes/auth-check.php';
require_once 'includes/pihole-api.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['domain']) && !empty($_POST['domain'])) {
        $domain = trim($_POST['domain']);
        $result = blockDomain($domain);
        echo json_encode($result);
    } else {
        echo json_encode(["success" => false, "message" => "No domain specified"]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Invalid request method"]);
}