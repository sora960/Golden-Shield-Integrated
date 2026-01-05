<?php
// === CONFIG ===
$apiBase = "http://192.168.1.218/api"; // Your Pi-hole URL
$password = "dQWQFvUm/YXyIgi5WXuncgpLnImJOSKvb3y4S2FNnb8=";   // Pi-hole web password

// Create a persistent cookie file
$cookieFile = tempnam(sys_get_temp_dir(), 'cookies');

// === 1. Authenticate ===
// Try different authentication endpoints
$authEndpoints = [
    "$apiBase/auth",
    "$apiBase/login",
    "http://192.168.1.218/admin/api.php/auth"
];

$authSuccess = false;
$token = null;
$sid = null;

foreach ($authEndpoints as $authEndpoint) {
    echo "Trying auth endpoint: $authEndpoint\n";
    
    $ch = curl_init($authEndpoint);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(["password" => $password]));
    // Enable cookie handling
    curl_setopt($ch, CURLOPT_COOKIEJAR, $cookieFile);
    curl_setopt($ch, CURLOPT_COOKIEFILE, $cookieFile);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    echo "Auth response ($httpCode): $response\n";
    
    if ($httpCode === 200) {
        $data = json_decode($response, true);
        
        // Check different possible response formats
        if (isset($data['session']['sid']) && isset($data['session']['csrf'])) {
            $sid = $data['session']['sid'];
            $token = $data['session']['csrf'];
            $authSuccess = true;
            break;
        } elseif (isset($data['token'])) {
            $token = $data['token'];
            $authSuccess = true;
            break;
        } elseif (isset($data['status']) && $data['status'] === 'success') {
            $authSuccess = true;
            // Some APIs just set a session cookie without returning a token
            break;
        }
    }
}

if (!$authSuccess) {
    die("❌ All authentication attempts failed\n");
}

echo "✅ Auth Success!\n";
if ($token) {
    echo "Token: $token\n";
}
if ($sid) {
    echo "Session ID: $sid\n";
}

$domain_txt = "spj.science.org";
// Escape dots
$escaped = str_replace('.', '\.', $domain_txt);
// Build regex
$domain = "(\.|^)" . $escaped . "$";



// Try different endpoint formats
$endpoints = [
    "$apiBase/domains/deny/regex",
    "$apiBase/domains/regex/deny",
    "$apiBase/domains/deny",
    "$apiBase/domains"
];

$headers = [
    "Content-Type: application/json"
];

if ($token) {
    $headers[] = "X-CSRF-Token: $token";
}

$success = false;
foreach ($endpoints as $endpoint) {
    echo "\nTrying endpoint: $endpoint\n";
    
    $ch = curl_init($endpoint);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    // Use the same cookie file
    curl_setopt($ch, CURLOPT_COOKIEJAR, $cookieFile);
    curl_setopt($ch, CURLOPT_COOKIEFILE, $cookieFile);
    
    // Try different payload formats
    $payloads = [
        ["domain" => $domain],
        ["address" => $domain],
        ["name" => $domain]
    ];
    
    foreach ($payloads as $payload) {
        echo "Trying payload: " . json_encode($payload) . "\n";
        
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
        
        $result = curl_exec($ch);
        if (curl_errno($ch)) {
            echo 'Curl error: ' . curl_error($ch) . "\n";
        }
        
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        echo "Response ($httpCode): $result\n";
        
        if ($httpCode === 201 || $httpCode === 200) {
            $success = true;
            echo "✅ Domain '$domain' blocked successfully!\n";
            break 2; // Break out of both loops
        }
    }
    
    curl_close($ch);
}

// Clean up
unlink($cookieFile);

if (!$success) {
    echo "❌ Failed to block domain with all endpoints tried\n";
    
    // Let's try to discover the correct API structure
    echo "\n--- API Discovery ---\n";
    $discoverCh = curl_init("$apiBase/");
    curl_setopt($discoverCh, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($discoverCh, CURLOPT_COOKIEJAR, $cookieFile);
    curl_setopt($discoverCh, CURLOPT_COOKIEFILE, $cookieFile);
    $discoverResponse = curl_exec($discoverCh);
    curl_close($discoverCh);
    
    echo "API root response: $discoverResponse\n";
}