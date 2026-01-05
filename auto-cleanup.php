<?php
// auto-cleanup.php
require_once 'config/database.php';
require_once 'includes/pihole-api.php'; // Corrected the path to your include

function performAutoSessionCleanup() {
    global $pdo; // Use your DB connection if needed
    
    // Check if we are in Mock Mode
    $isMock = (strpos(PIHOLE_API_BASE, 'localhost') !== false || strpos(PIHOLE_API_BASE, '127.0.0.1') !== false);
    
    // Perform the cleanup
    $result = deleteAllPiHoleSessions(['skip_non_na_user_agents' => true]);
    
    // Smart Logging
    if (!$result['success']) {
        if ($isMock) {
            // Silence the error in logs if we know it's just the Mock
            return $result; 
        } else {
            // Alert the Guardian that the Real Pi-hole is disconnected
            error_log("CRITICAL: Auto session cleanup failed. Check Raspberry Pi at " . PIHOLE_API_BASE);
        }
    }
    
    return $result;
}

// Execute the cleanup
performAutoSessionCleanup();
?>