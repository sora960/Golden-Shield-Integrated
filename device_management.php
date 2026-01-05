<?php
require_once 'config/database.php';
require_once 'includes/auth-check.php';

// Only allow admins
if ($user['role'] !== 'admin') {
    header("Location: dashboard.php");
    exit();
}

// Function to check if device is online (ping)
function isDeviceOnline($ipAddress) {
    $output = array();
    $result = -1;

    if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
        exec("ping -n 1 -w 1000 " . escapeshellarg($ipAddress), $output, $result);
    } else {
        exec("ping -c 1 -W 1 " . escapeshellarg($ipAddress), $output, $result);
    }

    return $result === 0;
}

// Function to get device type based on ping TTL
function getDeviceTypeByTTL($ipAddress) {
    $ttl = null;
    $output = [];

    if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
        exec("ping -n 1 " . escapeshellarg($ipAddress), $output);
        foreach ($output as $line) {
            if (preg_match('/TTL=(\d+)/i', $line, $matches)) {
                $ttl = (int)$matches[1];
                break;
            }
        }
    } else {
        exec("ping -c 1 " . escapeshellarg($ipAddress), $output);
        foreach ($output as $line) {
            if (preg_match('/ttl=(\d+)/i', $line, $matches)) {
                $ttl = (int)$matches[1];
                break;
            }
        }
    }

    if ($ttl !== null) {
        if ($ttl >= 128) return "Windows PC";
        elseif ($ttl >= 64 && $ttl < 128) return "Android/iOS";
        else return "Other";
    }

    return "Unknown";
}

// Function to get connection duration (mock)
function getConnectionDuration($ipAddress) {
    $hours = rand(1, 8);
    $minutes = rand(0, 59);
    return $hours . "h " . $minutes . "m today";
}

// Get all senior citizens with devices
$stmt = $pdo->query("SELECT id, first_name, last_name, username, ip_address FROM senior_citizens ORDER BY first_name, last_name");
$seniors = $stmt->fetchAll(PDO::FETCH_ASSOC);

$devices = [];
foreach ($seniors as $senior) {
    if (!empty($senior['ip_address'])) {
        $ipAddress = $senior['ip_address'];

        // Get device type using TTL
        $deviceType = getDeviceTypeByTTL($ipAddress);

        // Check if online
        $isOnline = isDeviceOnline($ipAddress);

        // Get connection duration
        $connectionDuration = getConnectionDuration($ipAddress);

        $lastSeen = $isOnline ? "Just now" : "A while ago";

        // Random filter level
        $filterLevels = ['Easy', 'Moderate', 'Hard'];
        $filterLevel = $filterLevels[array_rand($filterLevels)];

        $devices[] = [
            'id' => $senior['id'],
            'device_name' => $senior['first_name'] . "'s Device",
            'senior_user' => $senior['first_name'] . ' ' . $senior['last_name'],
            'type' => $deviceType,
            'status' => $isOnline ? 'Online' : 'Offline',
            'last_seen' => $lastSeen,
            'ip_address' => $ipAddress,
            'filter_level' => $filterLevel,
            'connection_duration' => $connectionDuration
        ];
    }
}


// Handle device actions (block/unblock)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['block_device'])) {
        $deviceId = $_POST['device_id'];
        
        // Get device info for logging
        $deviceInfo = null;
        foreach ($devices as $device) {
            if ($device['id'] == $deviceId) {
                $deviceInfo = $device;
                break;
            }
        }
        
        if ($deviceInfo) {
            // In a real implementation, you would block the device using iptables or similar
            // For now, we'll just log the action
            
            // Log activity
            $stmt = $pdo->prepare("INSERT INTO activity_logs (user_id, action, details) VALUES (?, ?, ?)");
            $stmt->execute([$user['id'], 'block_device', "Blocked device: " . $deviceInfo['device_name'] . " (" . $deviceInfo['ip_address'] . ")"]);
            
            $_SESSION['message'] = "Device blocked successfully";
        }
        
        // Redirect to prevent form resubmission
        header("Location: device_management.php");
        exit();
    }
    
    if (isset($_POST['unblock_device'])) {
        $deviceId = $_POST['device_id'];
        
        // Get device info for logging
        $deviceInfo = null;
        foreach ($devices as $device) {
            if ($device['id'] == $deviceId) {
                $deviceInfo = $device;
                break;
            }
        }
        
        if ($deviceInfo) {
            // In a real implementation, you would unblock the device using iptables or similar
            // For now, we'll just log the action
            
            // Log activity
            $stmt = $pdo->prepare("INSERT INTO activity_logs (user_id, action, details) VALUES (?, ?, ?)");
            $stmt->execute([$user['id'], 'unblock_device', "Unblocked device: " . $deviceInfo['device_name'] . " (" . $deviceInfo['ip_address'] . ")"]);
            
            $_SESSION['message'] = "Device unblocked successfully";
        }
        
        // Redirect to prevent form resubmission
        header("Location: device_management.php");
        exit();
    }
    
    if (isset($_POST['change_filter'])) {
        $deviceId = $_POST['device_id'];
        $filterLevel = $_POST['filter_level'];
        
        // Get device info for logging
        $deviceInfo = null;
        foreach ($devices as $device) {
            if ($device['id'] == $deviceId) {
                $deviceInfo = $device;
                break;
            }
        }
        
        if ($deviceInfo) {
            // In a real implementation, you would change the filter level in your system
            // For now, we'll just log the action
            
            // Log activity
            $stmt = $pdo->prepare("INSERT INTO activity_logs (user_id, action, details) VALUES (?, ?, ?)");
            $stmt->execute([$user['id'], 'change_filter', "Changed filter level for " . $deviceInfo['device_name'] . " to " . $filterLevel]);
            
            $_SESSION['message'] = "Filter level changed successfully";
        }
        
        // Redirect to prevent form resubmission
        header("Location: device_management.php");
        exit();
    }
}
?>

<?php include 'includes/header.php'; ?>

<div class="container-fluid py-4">
    <div class="row mb-4">
        <!-- Total Cards -->
        <div class="col-md-4">
            <div class="card text-white bg-primary">
                <div class="card-body">
                    <h5 class="card-title" style="color: white">Total Devices</h5>
                    <h2><?php echo count($devices); ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-success">
                <div class="card-body">
                    <h5 class="card-title" style="color: white">Online Devices</h5>
                    <h2><?php echo count(array_filter($devices, fn($d) => $d['status'] === 'Online')); ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-danger">
                <div class="card-body">
                    <h5 class="card-title" style="color: white">Offline Devices</h5>
                    <h2><?php echo count(array_filter($devices, fn($d) => $d['status'] === 'Offline')); ?></h2>
                </div>
            </div>
        </div>
    </div>
    
    

    <!-- Device Table -->
    <div class="row">
        <div class="col-12">
            <h1 class="h2">Device Management</h1>

            <?php if (isset($_SESSION['message'])): ?>
                <div class="alert alert-success mt-3"><?php echo $_SESSION['message']; unset($_SESSION['message']); ?></div>
            <?php endif; ?>
            
            <?php if (isset($error)): ?>
                <div class="alert alert-danger mt-3"><?php echo $error; ?></div>
            <?php endif; ?>

            <div class="card mt-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Connected Devices</h5>
                    <span class="badge bg-primary"><?php echo count($devices); ?> devices</span>
                </div>
                <div class="card-body">
                    <?php if (count($devices) > 0): ?>
                        <!-- <div class="mb-3">
                            <input type="text" id="deviceSearch" class="form-control" placeholder="Search devices...">
                        </div> -->

                        <div class="table-responsive">
                            <table id="devicesTable" class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>Device Name</th>
                                        <th>Senior User</th>
                                        <th>Type</th>
                                        <th>Status</th>
                                        <th>Last Seen</th>
                                        <th>IP Address</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($devices as $device): ?>
                                        <tr>
                                            <td>
                                                <div class="fw-bold"><?php echo htmlspecialchars($device['device_name']); ?></div>
                                                <small class="text-muted">ID: <?php echo $device['id']; ?></small>
                                            </td>
                                            <td><?php echo htmlspecialchars($device['senior_user']); ?></td>
                                            <td><span class="badge bg-secondary"><?php echo htmlspecialchars($device['type']); ?></span></td>
                                            <td>
                                                <span class="badge <?php echo $device['status'] === 'Online' ? 'bg-success' : 'bg-danger'; ?>">
                                                    <?php echo htmlspecialchars($device['status']); ?>
                                                </span>
                                            </td>
                                            <td><?php echo htmlspecialchars($device['last_seen']); ?></td>
                                            <td><code><?php echo htmlspecialchars($device['ip_address']); ?></code></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p class="text-muted text-center py-4">No devices found. Make sure senior citizens have IP addresses assigned.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- DataTables JS and CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
$(document).ready(function() {
    var table = $('#devicesTable').DataTable({
        "paging": true,
        "searching": true,
        "ordering": true,
        "info": true
    });

    // Custom search input
    $('#deviceSearch').on('keyup', function() {
        table.search(this.value).draw();
    });

    // Auto-refresh every 30 seconds
    setInterval(function() {
        window.location.reload();
    }, 30000); // 30 seconds
});

</script>


<script>
// JavaScript to handle modal data population
document.addEventListener('DOMContentLoaded', function() {
    // Change filter modal handling
    var changeFilterModal = document.getElementById('changeFilterModal');
    changeFilterModal.addEventListener('show.bs.modal', function (event) {
        var button = event.relatedTarget;
        
        document.getElementById('change_filter_device_id').value = button.getAttribute('data-id');
        document.getElementById('change_filter_device_name').textContent = button.getAttribute('data-name');
        
        // Set the current filter level as selected
        var currentFilter = button.getAttribute('data-current-filter');
        document.getElementById('filter_level').value = currentFilter;
    });
    
    // Block device modal handling
    var blockDeviceModal = document.getElementById('blockDeviceModal');
    blockDeviceModal.addEventListener('show.bs.modal', function (event) {
        var button = event.relatedTarget;
        
        document.getElementById('block_device_id').value = button.getAttribute('data-id');
        document.getElementById('block_device_name').textContent = button.getAttribute('data-name');
    });
    
    // Unblock device modal handling
    var unblockDeviceModal = document.getElementById('unblockDeviceModal');
    unblockDeviceModal.addEventListener('show.bs.modal', function (event) {
        var button = event.relatedTarget;
        
        document.getElementById('unblock_device_id').value = button.getAttribute('data-id');
        document.getElementById('unblock_device_name').textContent = button.getAttribute('data-name');
    });
    
    // Auto-refresh the page every 30 seconds to update device status
    setInterval(function() {
        // You might want to add a visual indicator that the page is refreshing
        window.location.reload();
    }, 30000); // 30 seconds
});
</script>

<?php include 'includes/footer.php'; ?>