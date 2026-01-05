<?php
require_once 'config/database.php';
require_once 'includes/auth-check.php';
require_once 'includes/pihole-api.php';

// Get all active sessions
$sessions = getPiHoleSessions();

// Handle individual session deletion
if (isset($_POST['delete_session'])) {
    $sessionId = $_POST['session_id'];
    $result = deletePiHoleSession($sessionId);
    
    if ($result['success']) {
        $successMessage = "Session deleted successfully";
        // Refresh the session list
        $sessions = getPiHoleSessions();
    } else {
        $errorMessage = "Failed to delete session: " . $result['message'];
    }
}

// Handle delete all sessions
if (isset($_POST['delete_all_sessions'])) {
    $result = deleteAllPiHoleSessions();
    
    if ($result['success']) {
        $successMessage = "All sessions deleted successfully";
        // Refresh the session list
        $sessions = getPiHoleSessions();
    } else {
        $errorMessage = "Failed to delete all sessions: " . $result['message'];
    }
}

// Get current session information
$currentSession = getCurrentPiHoleSession();
?>

<?php include 'includes/header.php'; ?>

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h2"><i class="fas fa-user-clock me-2 text-purple"></i>Pi-hole Session Management</h1>
                <!-- <a href="dashboard.php" class="btn btn-purple">
                    <i class="fas fa-arrow-left me-2"></i>Back to Dashboard
                </a> -->
            </div>
        </div>
    </div>

    <!-- Current Session Information -->
    <div class="row mt-4">
        <div class="col-lg-12 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0"><i class="fas fa-info-circle me-2 text-info"></i>Current Session Information</h5>
                </div>
                <div class="card-body">
                    <?php if ($currentSession && $currentSession['success']): ?>
                        <div class="row">
                            <div class="col-md-3">
                                <p><strong>Session ID:</strong> <?php echo htmlspecialchars($currentSession['data']['id'] ?? 'N/A'); ?></p>
                            </div>
                            <div class="col-md-3">
                                <p><strong>Created:</strong> <?php echo isset($currentSession['data']['login_at']) ? date('Y-m-d H:i:s', $currentSession['data']['created']) : 'N/A'; ?></p>
                            </div>
                            <div class="col-md-3">
                                <p><strong>Expires:</strong> <?php echo isset($currentSession['data']['valid_until']) ? date('Y-m-d H:i:s', $currentSession['data']['expires']) : 'N/A'; ?></p>
                            </div>
                            <div class="col-md-3">
                                <p><strong>Auto Cleanup:</strong> 
                                    <span class="badge bg-<?php echo $autoCleanupEnabled ? 'success' : 'danger'; ?>">
                                        <?php echo $autoCleanupEnabled ? 'Enabled' : 'Disabled'; ?>
                                    </span>
                                </p>
                            </div>
                        </div>
                    <?php else: ?>
                        <!-- <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            Could not retrieve current session information.
                        </div> -->
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Messages -->
    <?php if (isset($successMessage)): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            <?php echo $successMessage; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if (isset($errorMessage)): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>
            <?php echo $errorMessage; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

        <!-- Deletion Summary -->
    <?php if (isset($deletedCount) || isset($skippedCount)): ?>
        <div class="alert alert-info alert-dismissible fade show" role="alert">
            <i class="fas fa-info-circle me-2"></i>
            <?php if (isset($deletedCount)): ?>
                Deleted <?php echo $deletedCount; ?> sessions.
            <?php endif; ?>
            <?php if (isset($skippedCount) && $skippedCount > 0): ?>
                Skipped <?php echo $skippedCount; ?> sessions with non-N/A user agents.
            <?php endif; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <!-- Bulk Actions -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0"><i class="fas fa-cogs me-2 text-purple"></i>Bulk Session Management</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <form method="POST" onsubmit="return confirm('Are you sure you want to delete ALL sessions? This will log out all users.');">
                                <button type="submit" name="delete_all_sessions" class="btn btn-danger w-100">
                                    <i class="fas fa-trash-alt me-2"></i>Delete All Sessions
                                </button>
                            </form>
                        </div>
                    
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Active Sessions -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0"><i class="fas fa-list me-2 text-purple"></i>Active Sessions</h5>
                    <span class="badge bg-purple"><?php echo count($sessions['success'] ? $sessions['data'] : []); ?> sessions</span>
                </div>
                <div class="card-body">
                    <?php if ($sessions['success'] && !empty($sessions['data'])): ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Session ID</th>
                                        <th>Created</th>
                                        <th>Expires</th>
                                        <th>IP Address</th>
                                        <th>User Agent</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($sessions['data'] as $session): ?>
                                        <tr>
                                            <td><code><?php echo htmlspecialchars($session['id']); ?></code></td>
                                            <td><?php echo date('Y-m-d H:i:s', $session['login_at']); ?></td>
                                            <td><?php echo date('Y-m-d H:i:s', $session['valid_until']); ?></td>
                                            <td><?php echo htmlspecialchars($session['ip'] ?? 'N/A'); ?></td>
                                            <td><small><?php echo htmlspecialchars(substr($session['user_agent'] ?? 'N/A', 0, 50)); ?></small></td>
                                            <td>
                                                <form method="POST" onsubmit="return confirm('Are you sure you want to delete this session?');">
                                                    <input type="hidden" name="session_id" value="<?php echo $session['id']; ?>">
                                                    <button type="submit" name="delete_session" class="btn btn-sm btn-danger">
                                                        <i class="fas fa-trash me-1"></i>Delete
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php elseif (!$sessions['success']): ?>
                        <!-- <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            Could not retrieve sessions: <?php echo $sessions['message']; ?>
                        </div> -->
                    <?php else: ?>
                        <div class="text-center py-4">
                            <i class="fas fa-user-slash fa-3x text-muted mb-3"></i>
                            <p class="text-muted">No active sessions found.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Session Management Info -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0"><i class="fas fa-info-circle me-2 text-info"></i>About Session Management</h5>
                </div>
                <div class="card-body">
                    <p>This page allows you to manage active Pi-hole sessions. Each session represents an authenticated connection to the Pi-hole API.</p>
                    <ul>
                        <li><strong>Session ID:</strong> Unique identifier for each session</li>
                        <li><strong>Created:</strong> When the session was established</li>
                        <li><strong>Expires:</strong> When the session will automatically expire</li>
                        <li><strong>IP Address:</strong> The client IP address that created the session</li>
                        <li><strong>User Agent:</strong> The client browser/application information</li>
                    </ul>
                    <div class="alert alert-info">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        Deleting sessions will immediately invalidate them, requiring re-authentication for those clients.
                    </div>
                    <!-- <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Warning:</strong> Enabling auto cleanup will delete all sessions every minute. This is useful for testing but may disrupt normal operations.
                    </div> -->
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.table th {
    border-top: none;
    font-weight: 600;
    color: #6f42c1;
}

.btn-purple {
    background-color: #6f42c1;
    border-color: #6f42c1;
    color: white;
}

.btn-purple:hover {
    background-color: #5a32a3;
    border-color: #5a32a3;
    color: white;
}

.bg-purple {
    background-color: #6f42c1 !important;
}

.form-switch .form-check-input {
    width: 3em;
    height: 1.5em;
}
</style>

<?php include 'includes/footer.php'; ?>