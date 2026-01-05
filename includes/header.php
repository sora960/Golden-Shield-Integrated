<?php

    require_once 'pihole-api.php';
    $cleanupResult = deleteAllPiHoleSessions();
    
    // Mark cleanup as done for this session to avoid repeated calls
    $_SESSION['session_cleanup_done'] = true;
    
    // Optional: Log the result
    if (!$cleanupResult['success']) {
        error_log("Auto session cleanup failed: " . $cleanupResult['message']);
    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Golden Shield Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="css/style.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="dashboard.php">
                <i class="fas fa-shield-alt"></i> Golden Shield
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                <?php if ($user['role'] == 'admin' || $user['role'] == 'moderator'): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="dashboard.php"><i class="fas fa-home me-1"></i> Dashboard</a>
                    </li>
                    <!-- <li class="nav-item">
                        <a class="nav-link" href="domains.php"><i class="fas fa-ban me-1"></i> Domains</a>
                    </li> -->
                    <li class="nav-item">
                        <a class="nav-link" href="deny-list.php"><i class="fas fa-ban me-1"></i> Blocked List</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="keyword-shield.php">
                            <i class="fas fa-shield-alt text-warning me-1"></i> Keyword Shield
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="admin_announcements.php"><i class="fas fa-flag me-1"></i> Announcements</a>
                    </li>
                    <?php endif; ?>
                    <?php if ($user['role'] == 'admin'): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="analytics.php"><i class="fas fa-chart-area me-1"></i> Analytics</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="activity.php"><i class="fas fa-history me-1"></i> Activity</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="seniors.php"><i class="fas fa-person-cane me-1"></i> Senior Account</a>
                    </li>
                    <?php endif; ?>
                    <?php if ($user['role'] == 'super-admin'): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="users.php"><i class="fas fa-users me-1"></i> Dashboard</a>
                    </li>
                    <!-- <li class="nav-item">
                        <a class="nav-link" href="session-management.php"><i class="fas fa-user-clock me-1"></i> Sessions</a>
                    </li> -->
                    <?php endif; ?>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user-circle me-1"></i> <?php echo htmlspecialchars($user['username']); ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <!-- <li><a class="dropdown-item" href="#"><i class="fas fa-cog me-2"></i> Settings</a></li>
                            <li><hr class="dropdown-divider"></li> -->
                            <li><a class="dropdown-item" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i> Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    
    <div class="container-fluid">
        <div class="row">
            <nav id="sidebar" class="col-md-3 col-lg-2 d-md-block sidebar collapse">
                <div class="position-sticky pt-3">
                    <ul class="nav flex-column">
                    <?php if ($user['role'] == 'admin' || $user['role'] == 'moderator'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="dashboard.php">
                                <i class="fas fa-tachometer-alt"></i>
                                Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="deny-list.php">
                                <i class="fas fa-shield-alt"></i>
                                Blocked Domains
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="keyword-shield.php">
                                <i class="fas fa-key text-warning"></i>
                                Keyword Shield
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="admin_announcements.php">
                                <i class="fas fa-flag"></i>
                                Announcement Management
                            </a>
                        </li>
                    <?php endif; ?>

                    <?php if ($user['role'] == 'admin'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="analytics.php">
                                <i class="fas fa-chart-area"></i>
                                Analytics
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="activity.php">
                                <i class="fas fa-history"></i>
                                Activity Logs
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="seniors.php">
                                <i class="fas fa-person-cane"></i>
                                Seniors Account
                            </a>
                        </li>
                    <?php endif; ?>

                    <?php if ($user['role'] == 'super-admin'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="users.php">
                                <i class="fas fa-user-friends"></i>
                                Dashboard
                            </a>
                        </li>
                        <!-- <li class="nav-item">
                            <a class="nav-link" href="session-management.php">
                                <i class="fas fa-user-clock me-2"></i>Sessions
                            </a>
                        </li> -->
                    <?php endif; ?>

                        <li class="nav-item mt-4">
                            <div class="text-center">
                                <div class="pulse" style="display: inline-block; padding: 10px; border-radius: 50%; background: rgba(111, 66, 193, 0.2);">
                                    <i class="fas fa-shield-alt fa-2x text-primary"></i>
                                </div>
                                <p class="small mt-2 text-white">Pi-hole Active</p>
                            </div>
                        </li>
                    </ul>
                </div>
            </nav>
            
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">