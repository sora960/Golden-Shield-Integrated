<?php
// Debug function to log API requests
function logApiRequest($endpoint, $method, $payload = null, $response = null, $httpCode = null) {
    $log = date('Y-m-d H:i:s') . " | $method $endpoint | HTTP: $httpCode";
    if ($payload) {
        $log .= " | Payload: " . json_encode($payload);
    }
    if ($response) {
        $log .= " | Response: " . (is_string($response) ? $response : json_encode($response));
    }
    $log .= "\n";
    
    file_put_contents('api_debug.log', $log, FILE_APPEND);
}

// Global variable to store the API session
$piHoleSession = null;

// Function to get or create a Pi-hole API session
function getPiHoleSession() {
    global $piHoleSession;
    
    // If we have a valid session, return it
    if ($piHoleSession && isset($piHoleSession['token']) && isset($piHoleSession['cookieFile'])) {
        // Check if session is still valid (you might need to implement session validation)
        return $piHoleSession;
    }
    
    // Create a new session
    $cookieFile = tempnam(sys_get_temp_dir(), 'pihole_cookies');
    
    // Authenticate
    $authEndpoint = PIHOLE_API_BASE . "/auth";
    $ch = curl_init($authEndpoint);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(["password" => PIHOLE_PASSWORD]));
    curl_setopt($ch, CURLOPT_COOKIEJAR, $cookieFile);
    curl_setopt($ch, CURLOPT_COOKIEFILE, $cookieFile);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    logApiRequest($authEndpoint, "POST", ["password" => "***"], $response, $httpCode);
    
    if ($httpCode === 200) {
        $data = json_decode($response, true);
        if (isset($data['session']['csrf'])) {
            $piHoleSession = [
                'token' => $data['session']['csrf'],
                'cookieFile' => $cookieFile,
                'created' => time()
            ];
            return $piHoleSession;
        }
    }
    
    // Cleanup on failure
    if (file_exists($cookieFile)) {
        unlink($cookieFile);
    }
    
    return null;
}

// Function to cleanup API session
function cleanupPiHoleSession() {
    global $piHoleSession;
    
    if ($piHoleSession && isset($piHoleSession['cookieFile']) && file_exists($piHoleSession['cookieFile'])) {
        unlink($piHoleSession['cookieFile']);
    }
    
    $piHoleSession = null;
}

// Register shutdown function to cleanup session
register_shutdown_function('cleanupPiHoleSession');

function blockDomain($domain) {
    $session = getPiHoleSession();
    if (!$session) {
        return ["success" => false, "message" => "Failed to authenticate with Pi-hole"];
    }

    // Use the domain directly without regex conversion
    $endpoint = PIHOLE_API_BASE . "/domains/deny/regex";

    $headers = [
        "Content-Type: application/json",
        "X-CSRF-Token: " . $session['token']
    ];

    $ch = curl_init($endpoint);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_COOKIEJAR, $session['cookieFile']);
    curl_setopt($ch, CURLOPT_COOKIEFILE, $session['cookieFile']);
    
    // Use the domain directly (exact match)
    $payload = ["domain" => $domain];
    
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
    
    $result = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($httpCode === 200 || $httpCode === 201) {
        return ["success" => true, "message" => "Domain blocked successfully"];
    } else {
        // If failed, cleanup session and try again
        cleanupPiHoleSession();
        $session = getPiHoleSession();
        
        if (!$session) {
            return ["success" => false, "message" => "Failed to reauthenticate with Pi-hole"];
        }
        
        // Retry the request
        $ch = curl_init($endpoint);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_COOKIEJAR, $session['cookieFile']);
        curl_setopt($ch, CURLOPT_COOKIEFILE, $session['cookieFile']);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
        
        $result = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($httpCode === 200 || $httpCode === 201) {
            return ["success" => true, "message" => "Domain blocked successfully"];
        } else {
            return ["success" => false, "message" => "Failed to block domain. HTTP Code: " . $httpCode . " Response: " . $result];
        }
    }
}

// Function to get the deny list from Pi-hole
function getDenyList() {
    $session = getPiHoleSession();
    if (!$session) {
        return ["success" => false, "message" => "Failed to authenticate with Pi-hole"];
    }

    // Get the deny list
    $endpoint = PIHOLE_API_BASE . "/domains/deny";
    $headers = [
        "Content-Type: application/json",
        "X-CSRF-Token: " . $session['token']
    ];

    $ch = curl_init($endpoint);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPGET, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_COOKIEJAR, $session['cookieFile']);
    curl_setopt($ch, CURLOPT_COOKIEFILE, $session['cookieFile']);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    logApiRequest($endpoint, "GET", null, $response, $httpCode);

    if ($httpCode === 200) {
        $data = json_decode($response, true);
        if (isset($data['domains']) && is_array($data['domains'])) {
            // Extract just the domain strings from the response
            $denyList = array_map(function($item) {
                return $item['domain'];
            }, $data['domains']);
            
            return ["success" => true, "data" => $denyList];
        }
    } else {
        // If failed, cleanup session and try again
        cleanupPiHoleSession();
        $session = getPiHoleSession();
        
        if (!$session) {
            return ["success" => false, "message" => "Failed to reauthenticate with Pi-hole"];
        }
        
        // Retry the request
        $ch = curl_init($endpoint);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPGET, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_COOKIEJAR, $session['cookieFile']);
        curl_setopt($ch, CURLOPT_COOKIEFILE, $session['cookieFile']);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($httpCode === 200) {
            $data = json_decode($response, true);
            if (isset($data['domains']) && is_array($data['domains'])) {
                $denyList = array_map(function($item) {
                    return $item['domain'];
                }, $data['domains']);
                
                return ["success" => true, "data" => $denyList];
            }
        }
    }
    
    return ["success" => false, "message" => "Failed to retrieve deny list. HTTP Code: " . $httpCode . " Response: " . $response];
}

// Function to remove a domain from the deny list
function removeFromDenyList($domain) {
    $session = getPiHoleSession();
    if (!$session) {
        return ["success" => false, "message" => "Failed to authenticate with Pi-hole"];
    }

    // Since we're adding domains as exact matches, we'll always use "exact" kind
    $kind = "regex";
    $cleanDomain = $domain; // Use the domain directly

    // Use the correct endpoint format: DELETE /domains/deny/{kind}/{domain}
    $deleteEndpoint = PIHOLE_API_BASE . "/domains/deny/" . $kind . "/" . rawurlencode($cleanDomain);

    $headers = [
        "Content-Type: application/json",
        "X-CSRF-Token: " . $session['token']
    ];

    $ch = curl_init($deleteEndpoint);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "DELETE");
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_COOKIEJAR, $session['cookieFile']);
    curl_setopt($ch, CURLOPT_COOKIEFILE, $session['cookieFile']);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    logApiRequest($deleteEndpoint, "DELETE", ["type" => "deny", "kind" => $kind, "domain" => $cleanDomain], $response, $httpCode);

    if ($httpCode === 204 || $httpCode === 200) {
        return ["success" => true, "message" => "Domain removed successfully"];
    } else {
        // If failed, cleanup session and try again
        cleanupPiHoleSession();
        $session = getPiHoleSession();
        
        if (!$session) {
            return ["success" => false, "message" => "Failed to reauthenticate with Pi-hole"];
        }
        
        // Retry the request
        $ch = curl_init($deleteEndpoint);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "DELETE");
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_COOKIEJAR, $session['cookieFile']);
        curl_setopt($ch, CURLOPT_COOKIEFILE, $session['cookieFile']);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($httpCode === 204 || $httpCode === 200) {
            return ["success" => true, "message" => "Domain removed successfully"];
        } else {
            return ["success" => false, "message" => "Failed to remove domain. HTTP Code: " . $httpCode . " Response: " . $response];
        }
    }
}

// Function to get Pi-hole history data (v6 API)
function getPiHoleHistory() {
    $session = getPiHoleSession();
    if (!$session) {
        return ["success" => false, "message" => "Failed to authenticate with Pi-hole"];
    }

    $endpoint = PIHOLE_API_BASE . "/history";
    $headers = [
        "Content-Type: application/json",
        "X-CSRF-Token: " . $session['token'],
        "Accept: application/json"
    ];

    $ch = curl_init($endpoint);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPGET, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_COOKIEJAR, $session['cookieFile']);
    curl_setopt($ch, CURLOPT_COOKIEFILE, $session['cookieFile']);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    logApiRequest($endpoint, "GET", null, $response, $httpCode);

    if ($httpCode === 200) {
        $data = json_decode($response, true);
        return ["success" => true, "data" => $data];
    } else {
        // If failed, cleanup session and try again
        cleanupPiHoleSession();
        $session = getPiHoleSession();
        
        if (!$session) {
            return ["success" => false, "message" => "Failed to reauthenticate with Pi-hole"];
        }
        
        // Retry the request
        $ch = curl_init($endpoint);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPGET, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_COOKIEJAR, $session['cookieFile']);
        curl_setopt($ch, CURLOPT_COOKIEFILE, $session['cookieFile']);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($httpCode === 200) {
            $data = json_decode($response, true);
            return ["success" => true, "data" => $data];
        }
    }
    
    return ["success" => false, "message" => "Failed to retrieve Pi-hole history. HTTP Code: " . $httpCode . " Response: " . $response];
}

// Function to get Pi-hole status
function getPiHoleStatus() {
    $session = getPiHoleSession();
    if (!$session) {
        return ["success" => false, "message" => "Failed to authenticate with Pi-hole"];
    }

    $endpoint = PIHOLE_API_BASE . "/status";
    $headers = [
        "Content-Type: application/json",
        "X-CSRF-Token: " . $session['token'],
        "Accept: application/json"
    ];

    $ch = curl_init($endpoint);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPGET, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_COOKIEJAR, $session['cookieFile']);
    curl_setopt($ch, CURLOPT_COOKIEFILE, $session['cookieFile']);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    logApiRequest($endpoint, "GET", null, $response, $httpCode);

    if ($httpCode === 200) {
        $data = json_decode($response, true);
        return ["success" => true, "status" => $data['status']];
    } else {
        // If failed, cleanup session and try again
        cleanupPiHoleSession();
        $session = getPiHoleSession();
        
        if (!$session) {
            return ["success" => false, "message" => "Failed to reauthenticate with Pi-hole"];
        }
        
        // Retry the request
        $ch = curl_init($endpoint);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPGET, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_COOKIEJAR, $session['cookieFile']);
        curl_setopt($ch, CURLOPT_COOKIEFILE, $session['cookieFile']);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($httpCode === 200) {
            $data = json_decode($response, true);
            return ["success" => true, "status" => $data['status']];
        }
    }
    
    return ["success" => false, "message" => "Failed to retrieve Pi-hole status. HTTP Code: " . $httpCode];
}

// Function to get all active sessions
function getPiHoleSessions() {
    $session = getPiHoleSession();
    if (!$session) {
        return ["success" => false, "message" => "Failed to authenticate with Pi-hole"];
    }

    $endpoint = PIHOLE_API_BASE . "/auth/sessions";
    $headers = [
        "Content-Type: application/json",
        "X-CSRF-Token: " . $session['token'],
        "Accept: application/json"
    ];

    $ch = curl_init($endpoint);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPGET, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_COOKIEJAR, $session['cookieFile']);
    curl_setopt($ch, CURLOPT_COOKIEFILE, $session['cookieFile']);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    logApiRequest($endpoint, "GET", null, $response, $httpCode);

    if ($httpCode === 200) {
        $data = json_decode($response, true);
        return ["success" => true, "data" => $data['sessions'] ?? []];
    }
    
    return ["success" => false, "message" => "Failed to retrieve sessions. HTTP Code: " . $httpCode];
}

// Function to delete a session by ID
function deletePiHoleSession($sessionId) {
    $session = getPiHoleSession();
    if (!$session) {
        return ["success" => false, "message" => "Failed to authenticate with Pi-hole"];
    }

    $endpoint = PIHOLE_API_BASE . "/auth/session/" . urlencode($sessionId);
    $headers = [
        "Content-Type: application/json",
        "X-CSRF-Token: " . $session['token'],
        "Accept: application/json"
    ];

    $ch = curl_init($endpoint);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "DELETE");
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_COOKIEJAR, $session['cookieFile']);
    curl_setopt($ch, CURLOPT_COOKIEFILE, $session['cookieFile']);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    logApiRequest($endpoint, "DELETE", ["session_id" => $sessionId], $response, $httpCode);

    if ($httpCode === 204) {
        return ["success" => true, "message" => "Session deleted successfully"];
    }
    
    return ["success" => false, "message" => "Failed to delete session. HTTP Code: " . $httpCode];
}

// Function to get current session information
function getCurrentPiHoleSession() {
    global $piHoleSession;
    
    if (!$piHoleSession) {
        return ["success" => false, "message" => "No active session"];
    }
    
    // This is a simplified representation - you might need to adjust based on actual API
    return [
        "success" => true,
        "data" => [
            "id" => session_id(),
            "created" => $piHoleSession['created'],
            "expires" => $piHoleSession['created'] + (60 * 60) // 1 hour expiration
        ]
    ];
}

// Function to delete all sessions
function deleteAllPiHoleSessions() {
    $session = getPiHoleSession();
    if (!$session) {
        return ["success" => false, "message" => "Failed to authenticate with Pi-hole"];
    }

    // First get all sessions
    $sessionsResponse = getPiHoleSessions();
    if (!$sessionsResponse['success']) {
        return $sessionsResponse;
    }

    $deletedCount = 0;
    $skippedCount = 0;
    $errors = [];

    // Delete each session individually, but skip those with non-N/A user agents
    foreach ($sessionsResponse['data'] as $sessionData) {
        $userAgent = $sessionData['user_agent'] ?? 'N/A';
        
        // Skip deletion if user agent is not "N/A"
        if ($userAgent !== 'N/A') {
            $skippedCount++;
            continue;
        }
        
        $result = deletePiHoleSession($sessionData['id']);
        if ($result['success']) {
            $deletedCount++;
        } else {
            $errors[] = "Session {$sessionData['id']}: {$result['message']}";
        }
    }

    if (empty($errors)) {
        $message = "Deleted {$deletedCount} sessions successfully";
        if ($skippedCount > 0) {
            $message .= ", skipped {$skippedCount} sessions with non-N/A user agents";
        }
        return ["success" => true, "message" => $message];
    } else {
        $message = "Deleted {$deletedCount} sessions, skipped {$skippedCount}, but encountered errors: " . implode("; ", $errors);
        return ["success" => false, "message" => $message];
    }
}

// Function to get all queries from Pi-hole
function getAllQueries($limit = 20000) {
    $session = getPiHoleSession();
    if (!$session) {
        return ["success" => false, "message" => "Failed to authenticate with Pi-hole"];
    }

    $endpoint = PIHOLE_API_BASE . "/queries?length=" . $limit;
    $headers = [
        "Content-Type: application/json",
        "X-CSRF-Token: " . $session['token'],
        "Accept: application/json"
    ];

    $ch = curl_init($endpoint);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPGET, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_COOKIEJAR, $session['cookieFile']);
    curl_setopt($ch, CURLOPT_COOKIEFILE, $session['cookieFile']);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    logApiRequest($endpoint, "GET", null, $response, $httpCode);

    if ($httpCode === 200) {
        $data = json_decode($response, true);
        return ["success" => true, "data" => $data];
    } else {
        // If failed, cleanup session and try again
        cleanupPiHoleSession();
        $session = getPiHoleSession();
        
        if (!$session) {
            return ["success" => false, "message" => "Failed to reauthenticate with Pi-hole"];
        }
        
        // Retry the request
        $ch = curl_init($endpoint);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPGET, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_COOKIEJAR, $session['cookieFile']);
        curl_setopt($ch, CURLOPT_COOKIEFILE, $session['cookieFile']);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($httpCode === 200) {
            $data = json_decode($response, true);
            return ["success" => true, "data" => $data];
        }
    }
    
    return ["success" => false, "message" => "Failed to retrieve queries. HTTP Code: " . $httpCode . " Response: " . $response];
}
?>