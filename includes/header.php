<?php
/**
 * Golden Shield - Reverted Stable Version with Integrated GuardMonitor
 */
require_once 'pihole-api.php';

if (!isset($_SESSION['session_cleanup_done'])) {
    $cleanupResult = deleteAllPiHoleSessions();
    $_SESSION['session_cleanup_done'] = true;
    if (!$cleanupResult['success']) {
        error_log("Auto session cleanup failed: " . $cleanupResult['message']);
    }
}

$username = htmlspecialchars($user['username']);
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
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="css/style.css" rel="stylesheet">
    <style>
/* Default PC Styling */
    .dropdown-menu-security { 
        width: 350px; 
        border-radius: 12px; 
        box-shadow: 0 10px 30px rgba(0,0,0,0.2); 
        border: 1px solid rgba(0,0,0,0.1);
        /* This ensures it stays ATTACHED to the bell */
        position: absolute !important; 
        margin-top: 10px !important;
        z-index: 1050; 
    }

    /* 📱 MOBILE FIX: Prevents "detaching" and "expanding" */
    @media (max-width: 575.98px) {
        /* Make the menu slightly narrower to fit small screens without detaching */
        .dropdown-menu-security {
            width: 280px; 
            right: -50px !important; /* Adjust this so it doesn't go off-screen */
            left: auto !important;
        }
        
        /* Ensure the navbar doesn't grow when the menu opens */
        .navbar-collapse {
            position: relative;
        }
    }

    .notif-scroll { 
        max-height: 350px; 
        overflow-y: auto; 
    }

    /* Keep the notification badge looking sharp */
    #notif-count { 
        font-size: 0.65rem; 
        font-weight: bold;
        top: 5px !important;
        right: 5px !important;
    }
    
    </style>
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
                    <li class="nav-item">
                        <a class="nav-link" href="deny-list.php"><i class="fas fa-ban me-1"></i> Blocked List</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="keyword-shield.php">
                            <i class="fas fa-shield-alt text-warning me-1"></i> Keyword Shield
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="whitelist.php"><i class="fas fa-check-circle me-1"></i> Whitelist</a>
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
                <?php endif; ?>
                </ul>

                <ul class="navbar-nav align-items-center">
                    <?php if ($user['role'] == 'admin' || $user['role'] == 'moderator'): ?>
                    <li class="nav-item dropdown me-3">
                        <a class="nav-link position-relative" href="#" id="secNotif" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-bell fa-lg"></i>
                            <span id="notif-count" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="display:none;">0</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end dropdown-menu-security py-0 mt-2 shadow border-0" aria-labelledby="secNotif">
                            <li class="dropdown-header bg-dark text-white py-2 rounded-top">Recent System Activity</li>
                            <div id="notif-items" class="notif-scroll">
                                <li class="p-4 text-center text-muted small">Synchronizing logs...</li>
                            </div>
                            <li><hr class="dropdown-divider m-0"></li>
                            <li><a class="dropdown-item text-center small text-primary py-2" href="activity.php">View All Activity Logs</a></li>
                        </ul>
                    </li>
                    <?php endif; ?>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user-circle me-1"></i> <?php echo $username; ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0">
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
                            <a class="nav-link" href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="deny-list.php"><i class="fas fa-shield-alt"></i> Blocked Domains</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="keyword-shield.php"><i class="fas fa-key text-warning"></i> Keyword Shield</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="whitelist.php"><i class="fas fa-check-circle"></i> Trusted Whitelist</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="admin_announcements.php"><i class="fas fa-flag"></i> Announcement Management</a>
                        </li>
                    <?php endif; ?>

                    <?php if ($user['role'] == 'admin'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="analytics.php"><i class="fas fa-chart-area"></i> Analytics</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="activity.php"><i class="fas fa-history"></i> Activity Logs</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="seniors.php"><i class="fas fa-person-cane"></i> Seniors Account</a>
                        </li>
                    <?php endif; ?>

                    <?php if ($user['role'] == 'super-admin'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="users.php"><i class="fas fa-user-friends"></i> Dashboard</a>
                        </li>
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

<script>
let lastKnownId = 0;

function pollAlerts() {
    fetch('get_latest_blocks.php')
        .then(res => res.json())
        .then(data => {
            const badge = document.getElementById('notif-count');
            const list = document.getElementById('notif-items');
            
            // This ensures the red badge goes to 0 as soon as the items are Dismissed or Whitelisted
            const pendingActions = data.filter(i => i.action === 'Blocked' || i.action === 'Request').length;
            if (pendingActions > 0) {
                badge.innerText = pendingActions;
                badge.style.display = 'block';
            } else {
                badge.style.display = 'none';
            }

            if (data && data.length > 0) {
                // Render ALL activity types (Mirroring activity.php)
                list.innerHTML = data.map(i => {
                // Determine where to go when clicking the notification item
                let targetUrl = 'activity.php';
                if (i.action === 'Request' || i.action === 'Blocked') {
                    targetUrl = `whitelist.php?search=${encodeURIComponent(i.url)}`;
                }
                
                
               return `
                <li class="p-3 border-bottom small" style="list-style:none; cursor:pointer;" onclick="window.location.href='${targetUrl}'">
                            <div class="d-flex align-items-start">
                                <div class="me-3 mt-1 text-center" style="width: 20px;">
                                    <i class="fas ${i.icon} text-${i.color} fa-lg"></i>
                                </div>
                                <div class="flex-grow-1 overflow-hidden">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <span class="badge bg-${i.color} p-1" style="font-size: 0.6rem;">${i.action}</span>
                                        <span class="text-muted" style="font-size: 0.65rem;">${i.time_formatted}</span>
                                    </div>
                                    <div class="text-truncate fw-bold text-dark">${i.url ? i.url : i.details}</div>
                                    ${i.action === 'Blocked' || i.action === 'Request' ? `
                                        <div class="mt-1 text-primary small fw-bold">⚡ Click to Manage</div>
                                    ` : ''}
                                </div>
                            </div>
                        </li>
                    `;
                }).join('');

                // Toast only for NEW critical blocks
                const currentLatestId = data[0].id;
                if (lastKnownId !== 0 && currentLatestId > lastKnownId && data[0].action === 'Blocked') {
                    Swal.fire({ toast: true, position: 'top-end', icon: 'error', title: 'Security Alert: Blocked Content', showConfirmButton: false, timer: 3000 });
                }
                lastKnownId = currentLatestId;
            } else {
                list.innerHTML = '<li class="p-4 text-center text-muted small">No recent activity logs.</li>';
            }
        }).catch(e => console.error("Sync Error"));
}
document.addEventListener('DOMContentLoaded', () => { pollAlerts(); setInterval(pollAlerts, 5000); });
</script>