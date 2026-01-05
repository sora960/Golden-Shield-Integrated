<?php
// auto-cleanup.php
function performAutoSessionCleanup() {
    require_once 'config/database.php';
    require_once 'pi-hole.api.php';
    
    // Perform cleanup with user agent exception
    $filters = [
        'skip_non_na_user_agents' => true
    ];
    
    $result = deleteAllPiHoleSessions($filters);
    
    // Optional: Return or log the result
    return $result;
}

// Execute the cleanup
performAutoSessionCleanup();
?>