<?php
require_once 'config/database.php';
require_once 'includes/auth-check.php';
require_once 'includes/pihole-api.php'; // Include the Pi-hole API functions

// Get stats from your database
$stmt = $pdo->query("SELECT COUNT(*) as total_domains FROM domains");
$total_domains = $stmt->fetch(PDO::FETCH_ASSOC)['total_domains'];

$stmt = $pdo->query("SELECT COUNT(*) as total_users FROM users");
$total_users = $stmt->fetch(PDO::FETCH_ASSOC)['total_users'];

// Get Pi-hole statistics with error handling
$piHoleStats = getPiHoleHistory();
$piHoleData = ($piHoleStats['success'] && isset($piHoleStats['data'])) ? $piHoleStats['data'] : null;

// Calculate today's totals
$todayBlocked = 0;
$todayQueries = 0;
$todayCached = 0;
$todayForwarded = 0;

if ($piHoleData && isset($piHoleData['history']) && is_array($piHoleData['history'])) {
    $today = strtotime('today');
    
    foreach ($piHoleData['history'] as $entry) {
        if (isset($entry['timestamp']) && $entry['timestamp'] >= $today) {
            $todayBlocked += isset($entry['blocked']) ? (int)$entry['blocked'] : 0;
            $todayQueries += isset($entry['total']) ? (int)$entry['total'] : 0;
            $todayCached += isset($entry['cached']) ? (int)$entry['cached'] : 0;
            $todayForwarded += isset($entry['forwarded']) ? (int)$entry['forwarded'] : 0;
        }
    }
}

// Calculate percentage
$adsPercentageToday = $todayQueries > 0 ? ($todayBlocked / $todayQueries) * 100 : 0;

// Get Pi-hole status
$piHoleStatus = getPiHoleStatus();
$status = ($piHoleStatus['success'] && isset($piHoleStatus['status'])) ? $piHoleStatus['status'] : 'unknown';
?>

<?php include 'includes/header.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h2"><i class="fas fa-tachometer-alt me-2 text-purple"></i>Dashboard</h1>
                <span class="badge bg-primary">Last updated: <?php echo date('H:i:s'); ?></span>
            </div>
        </div>
    </div>
    
    <div class="row mt-4">
        <!-- Your existing stats cards -->
        <div class="col-md-6 col-lg-3 mb-4">
            <div class="card stats-card slide-in-left" style="animation-delay: 0.1s">
                <div class="card-body">
                    <div class="card-icon">
                        <i class="fas fa-globe text-purple"></i>
                    </div>
                    <h5 class="card-title">Total Domains</h5>
                    <p class="display-4"><?php echo $total_domains; ?></p>
                    <p class="small"><span class="text-success"><i class="fas fa-arrow-up"></i> Add more domains</span></p>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3 mb-4">
            <div class="card stats-card slide-in-left" style="animation-delay: 0.2s">
                <div class="card-body">
                    <div class="card-icon">
                        <i class="fas fa-users text-purple"></i>
                    </div>
                    <h5 class="card-title">Total Users</h5>
                    <p class="display-4"><?php echo $total_users; ?></p>
                    <p class="small">Active Accounts: <?php echo $total_users; ?></p>
                </div>
            </div>
        </div>
        
        <!-- Pi-hole Stats Cards -->
        <div class="col-md-6 col-lg-3 mb-4">
            <div class="card stats-card slide-in-left" style="animation-delay: 0.3s">
                <div class="card-body">
                    <div class="card-icon">
                        <i class="fas fa-ban text-danger"></i>
                    </div>
                    <h5 class="card-title">Blocked Today</h5>
                    <p class="display-4">
                        <?php echo number_format($todayBlocked); ?>
                    </p>
                    <p class="small">
                        <span class="text-danger">
                            <i class="fas fa-shield-alt"></i> 
                            <?php echo number_format($adsPercentageToday, 1); ?>% of traffic
                        </span>
                    </p>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3 mb-4">
            <div class="card stats-card slide-in-left" style="animation-delay: 0.4s">
                <div class="card-body">
                    <div class="card-icon">
                        <i class="fas fa-server text-info"></i>
                    </div>
                    <h5 class="card-title">DNS Queries</h5>
                    <p class="display-4">
                        <?php echo number_format($todayQueries); ?>
                    </p>
                    <p class="small">
                        Cached: <?php echo number_format($todayCached); ?>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
    <div class="col-lg-6 mb-4">
        <div class="card card-hover">
            <div class="card-body text-center p-5">
                <i class="fas fa-chart-area display-1 text-purple mb-3"></i>
                <h3>Analytics & Reports</h3>
                <p class="text-muted mb-4">View detailed analytics and visualizations of your DNS queries and traffic patterns</p>
                <a href="analytics.php" class="btn btn-lg btn-purple">View Analytics <i class="fas fa-arrow-right ms-2"></i></a>
            </div>
        </div>
    </div>
    
    <div class="col-lg-6 mb-4">
        <div class="card card-hover">
            <div class="card-body text-center p-5">
                <i class="fas fa-history display-1 text-purple mb-3"></i>
                <h3>Activity Logs</h3>
                <p class="text-muted mb-4">Monitor all user activities and system events</p>
                <a href="activity.php" class="btn btn-lg btn-purple">View Activity <i class="fas fa-arrow-right ms-2"></i></a>
            </div>
        </div>
    </div>
</div>
    
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0"><i class="fas fa-tasks me-2 text-purple"></i>Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-3 col-6 mb-3">
                            <a href="add-domain.php" class="btn btn-action">
                                <i class="fas fa-plus-circle fa-2x mb-2"></i>
                                <h6>Add Domain</h6>
                            </a>
                        </div>
                        <div class="col-md-3 col-6 mb-3">
                            <a href="deny-list.php" class="btn btn-action">
                                <i class="fas fa-list fa-2x mb-2"></i>
                                <h6>Manage Domains</h6>
                            </a>
                        </div>
                        <div class="col-md-3 col-6 mb-3">
                            <a href="users.php" class="btn btn-action">
                                <i class="fas fa-user-plus fa-2x mb-2"></i>
                                <h6>Add User</h6>
                            </a>
                        </div>
                        <div class="col-md-3 col-6 mb-3">
                            <a href="whitelist.php" class="btn btn-action">
                                <i class="fas fa-check-circle fa-2x mb-2"></i>
                                <h6>Whitelist</h6>
                            </a>
                        </div>
                        <div class="col-md-3 col-6 mb-3">
                            <a href="settings.php" class="btn btn-action">
                                <i class="fas fa-cog fa-2x mb-2"></i>
                                <h6>Settings</h6>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.card-hover:hover {
    transform: translateY(-5px);
    transition: transform 0.3s ease;
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
}

.btn-action {
    display: block;
    padding: 1.5rem 0.5rem;
    color: #6f42c1;
    text-decoration: none;
    border-radius: 0.5rem;
    border: 1px solid #dee2e6;
    transition: all 0.3s ease;
}

.btn-action:hover {
    background-color: #f8f9fa;
    color: #5a32a3;
    border-color: #6f42c1;
}

.stats-card {
    transition: all 0.3s ease;
}

.stats-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
}
</style>
<script>
// Logic to fulfill Feature 2: Admin Notification System
let lastAlertId = 0; // To prevent duplicate popups

function listenForShieldAlerts() {
    fetch('check_new_alerts.php')
        .then(response => response.json())
        .then(data => {
            if (data.new_alert) {
                Swal.fire({
                    title: '🚨 THREAT DETECTED',
                    html: `<p><b>${data.category}</b></p><p><small>${data.url}</small></p>`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: '✅ Trust this Site',
                    cancelButtonText: 'Dismiss',
                    confirmButtonColor: '#10b981',
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Send the whitelist request
                        const formData = new FormData();
                        formData.append('url', data.url);
                        
                        fetch('whitelist_action.php', {
                            method: 'POST',
                            body: formData
                        })
                        .then(res => res.json())
                        .then(resData => {
                            Swal.fire('Whitelisted!', 'Site has been added to safe list.', 'success');
                        });
                    }
                });
            }
        });
}

// Check for new threats every 5 seconds
setInterval(listenForShieldAlerts, 5000);
</script>

<?php include 'includes/footer.php'; ?>