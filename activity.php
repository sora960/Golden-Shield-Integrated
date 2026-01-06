<?php
require_once 'config/database.php';
require_once 'includes/auth-check.php';

// Get recent activity
$stmt = $pdo->prepare("
    SELECT a.*, u.username 
    FROM activity_logs a 
    JOIN users u ON a.user_id = u.id 
    ORDER BY a.timestamp DESC 
    LIMIT 50
");
$stmt->execute();
$recent_activity = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get activity stats
$stmt = $pdo->query("SELECT COUNT(*) as total_activities FROM activity_logs");
$total_activities = $stmt->fetch(PDO::FETCH_ASSOC)['total_activities'];

$stmt = $pdo->query("SELECT COUNT(DISTINCT user_id) as active_users FROM activity_logs WHERE timestamp >= DATE_SUB(NOW(), INTERVAL 7 DAY)");
$active_users = $stmt->fetch(PDO::FETCH_ASSOC)['active_users'];

// Get today's additions based on timestamp
$stmt = $pdo->prepare("
    SELECT COUNT(*) as additions_today 
    FROM activity_logs 
    WHERE DATE(timestamp) = CURDATE()
");
$stmt->execute();
$additions_today = $stmt->fetch(PDO::FETCH_ASSOC)['additions_today'];


?>

<?php include 'includes/header.php'; ?>

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h2"><i class="fas fa-history me-2 text-purple"></i>Activity Logs</h1>
                <a href="dashboard.php" class="btn btn-outline-primary">
                    <i class="fas fa-arrow-left me-1"></i> Back to Dashboard
                </a>
            </div>
        </div>
    </div>
    
    <div class="row mt-4">
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card stats-card">
                <div class="card-body">
                    <div class="card-icon">
                        <i class="fas fa-list-alt text-purple"></i>
                    </div>
                    <h5 class="card-title">Total Activities</h5>
                    <p class="display-4"><?php echo $total_activities; ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card stats-card">
                <div class="card-body">
                    <div class="card-icon">
                        <i class="fas fa-user-clock text-purple"></i>
                    </div>
                    <h5 class="card-title">Active Users (7 days)</h5>
                    <p class="display-4"><?php echo $active_users; ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card stats-card">
                <div class="card-body">
                    <div class="card-icon">
                        <i class="fas fa-plus-circle text-purple"></i>
                    </div>
                    <h5 class="card-title">Additions Activity Today</h5>
                    <p class="display-4"><?php echo $additions_today; ?></p>

                </div>
            </div>
        </div>
    </div>
    
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0"><i class="fas fa-stream me-2 text-purple"></i>Recent Activity</h5>
                    <div class="d-flex">
                        <input type="text" id="activitySearch" class="form-control form-control-sm me-2" placeholder="Search activities...">
                        <select id="activityFilter" class="form-select form-select-sm">
                            <option value="">All Actions</option>
                            <option value="Blocked">Shield Blocks</option> 
                            <option value="Whitelisted">Whitelisting</option>
                            <option value="Allowed">Bypassed/Allowed</option>
                            <option value="Manual Block">Admin Manual Block</option>
                            <option value="login">User Login</option>
                            <option value="logout">User Signout</option>
                        </select>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover" id="activityTable">
                            <thead>
                                <tr>
                                    <th>User</th>
                                    <th>Action</th>
                                    <th>Details</th>
                                    <th>Time</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recent_activity as $activity): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-sm bg-primary rounded-circle d-flex align-items-center justify-content-center me-2">
                                                <i class="fas fa-user text-white"></i>
                                            </div>
                                            <?php echo htmlspecialchars($activity['username']); ?>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge 
                                        <?php 
                                        switch($activity['action']) {
                                            case 'Blocked': echo 'bg-danger'; break;
                                            case 'Whitelisted': echo 'bg-success'; break;
                                            case 'Allowed': echo 'bg-info'; break;
                                            case 'login': echo 'bg-primary'; break;
                                            case 'logout': echo 'bg-secondary'; break;
                                            case 'delete': echo 'bg-dark'; break;
                                            default: echo 'bg-secondary';
                                        }
                                        ?>
                                    ">
                                        <?php echo htmlspecialchars($activity['action']); ?>
                                    </span>
                                    </td>
                                    <td><?php echo htmlspecialchars($activity['details'] ?? '-'); ?></td>
                                    <td><?php echo date('M j, Y g:i A', strtotime($activity['timestamp'])); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <div>Showing <?php echo count($recent_activity); ?> of <?php echo $total_activities; ?> records</div>
                        <button class="btn btn-sm btn-outline-purple">Load More <i class="fas fa-chevron-down ms-1"></i></button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Simple search and filter functionality
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('activitySearch');
    const filterSelect = document.getElementById('activityFilter');
    const table = document.getElementById('activityTable');
    const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');
    
    function filterActivities() {
        const searchText = searchInput.value.toLowerCase();
        const filterValue = filterSelect.value.toLowerCase();
        
        for (let i = 0; i < rows.length; i++) {
            const cells = rows[i].getElementsByTagName('td');
            const actionCell = cells[1].textContent.toLowerCase();
            const detailsCell = cells[2].textContent.toLowerCase();
            const userCell = cells[0].textContent.toLowerCase();
            
            const matchesSearch = userCell.includes(searchText) || 
                                 actionCell.includes(searchText) || 
                                 detailsCell.includes(searchText);
            
            const matchesFilter = filterValue === '' || actionCell.includes(filterValue);
            
            if (matchesSearch && matchesFilter) {
                rows[i].style.display = '';
            } else {
                rows[i].style.display = 'none';
            }
        }
    }
    
    searchInput.addEventListener('keyup', filterActivities);
    filterSelect.addEventListener('change', filterActivities);
});
</script>

<?php include 'includes/footer.php'; ?>