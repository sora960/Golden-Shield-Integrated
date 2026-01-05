<?php
require_once 'config/database.php';
require_once 'includes/auth-check.php';
require_once 'includes/pihole-api.php';

$message = '';
$error = '';

// Handle domain removal
if (isset($_GET['remove'])) {
    $domain = urldecode($_GET['remove']);
    
    $result = removeFromDenyList($domain);
    
    if ($result['success']) {
        // Remove from your own domains table as well
        $stmt = $pdo->prepare("DELETE FROM domains WHERE domain_name = ?");
        $stmt->execute([$domain]);

        $message = "Domain removed from deny list and database successfully";
        
        // Log activity
        $stmt = $pdo->prepare("INSERT INTO activity_logs (user_id, action, details) VALUES (?, ?, ?)");
        $stmt->execute([$user['id'], 'remove_domain', "Removed domain from Pi-hole and DB: " . $domain]);
        
        // Refresh the page to show updated list
        header("Location: deny-list.php?message=" . urlencode($message));
        exit();
    } else {
        $error = "Failed to remove domain: " . $result['message'];
    }
}


// Handle messages from redirect
if (isset($_GET['message'])) {
    $message = urldecode($_GET['message']);
}

// Get deny list from Pi-hole
$result = getDenyList();

if ($result['success']) {
    $denyList = $result['data'];
} else {
    $error = "Failed to retrieve deny list: " . $result['message'];
    $denyList = [];
}

// Log activity
$stmt = $pdo->prepare("INSERT INTO activity_logs (user_id, action, details) VALUES (?, ?, ?)");
$stmt->execute([$user['id'], 'view_denylist', "Viewed Pi-hole deny list"]);

// Sort the deny list alphabetically
usort($denyList, function($a, $b) {
    // Handle different response formats
    $aDomain = is_array($a) ? ($a['domain'] ?? $a['name'] ?? $a['address'] ?? '') : $a;
    $bDomain = is_array($b) ? ($b['domain'] ?? $b['name'] ?? $b['address'] ?? '') : $b;
    
    return strcasecmp($aDomain, $bDomain);
});
?>

<?php include 'includes/header.php'; ?>

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h2"><i class="fas fa-ban me-2 text-purple"></i>Domain Blocked List</h1>
                <div>
                    <a href="deny-list.php?refresh=true" class="btn btn-outline-primary me-2">
                        <i class="fas fa-sync-alt me-1"></i> Refresh
                    </a>
                    <a href="add-domain.php" class="btn btn-primary">
                        <i class="fas fa-plus me-1"></i> Add Domain
                    </a>
                </div>
            </div>
            
            <?php if ($message): ?>
                <div class="alert alert-success"><?php echo $message; ?></div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title"><i class="fas fa-list me-2 text-purple"></i>Blocked Domains</h5>
                    <p class="card-subtitle text-muted">Total: <?php echo count($denyList); ?> domains</p>
                    
                    <div class="d-flex mt-3">
                        <input type="text" id="searchInput" class="form-control" placeholder="Search domains...">
                        <button class="btn btn-outline-secondary ms-2" onclick="clearSearch()">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <?php if (!empty($denyList)): ?>
                        <div class="table-responsive">
                            <table class="table table-hover" id="denyListTable">
                                <thead>
                                    <tr>
                                        <th>Domains</th>
                                        <th>Type</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($denyList as $item): 
                                        // Handle different response formats
                                        if (is_array($item)) {
                                            $domain = $item['domain'] ?? $item['name'] ?? $item['address'] ?? '';
                                            $type = isset($item['regex']) && $item['regex'] ? 'Regex' : 'Exact';
                                        } else {
                                            $domain = $item;
                                            $type = 'Unknown';
                                        }
                                        
                                        // Clean up regex patterns for display
                                        if (strpos($domain, '(^|\.)') === 0 && substr($domain, -1) === '$') {
                                            $displayDomain = substr($domain, 5, -1);
                                            $displayDomain = str_replace('\.', '.', $displayDomain);
                                            $type = 'Regex';
                                        } else {
                                            $displayDomain = $domain;
                                            $type = 'Regex';
                                        }
                                    ?>
                                    <tr class="fade-in">
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-sm bg-danger rounded-circle d-flex align-items-center justify-content-center me-2">
                                                    <i class="fas fa-ban text-white"></i>
                                                </div>
                                                <?php echo htmlspecialchars($displayDomain); ?>
                                                <?php if ($displayDomain !== $domain): ?>
                                                    <span class="badge bg-info ms-2" title="Original: <?php echo htmlspecialchars($domain); ?>">Regex</span>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-<?php echo $type === 'Regex' ? 'info' : 'secondary'; ?>">
                                                <?php echo $type; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a href="deny-list.php?remove=<?php echo urlencode($domain); ?>" 
                                               class="btn btn-sm btn-danger" 
                                               onclick="return confirm('Are you sure you want to remove <?php echo htmlspecialchars($displayDomain); ?> from the deny list?')">
                                                <i class="fas fa-trash me-1"></i> Remove
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-5">
                            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                            <h4 class="text-muted">No domains in deny list</h4>
                            <p class="text-muted">Get started by adding domains to block</p>
                            <a href="add-domain.php" class="btn btn-primary mt-2">
                                <i class="fas fa-plus me-1"></i> Add Domain
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- <div class="card mt-4">
                <div class="card-header">
                    <h5 class="card-title"><i class="fas fa-bug me-2 text-purple"></i>Debug Information</h5>
                </div>
                <div class="card-body">
                    <p class="mb-1"><strong>API Base URL:</strong> <code><?php echo PIHOLE_API_BASE; ?></code></p>
                    <p class="mb-1"><strong>Direct API Endpoints:</strong></p>
                    <ul class="mb-1">
                        <li><code>http://192.168.1.218/api/list/deny</code></li>
                        <li><code>http://192.168.1.218/api/domains/deny/(kind)/(domain)</code></li>
                    </ul>
                    <p class="mb-0"><strong>Note:</strong> API requests are being logged to <code>api_debug.log</code> for troubleshooting.</p>
                </div>
            </div> -->
        </div>
    </div>
</div>

<script>
// Add search functionality
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.addEventListener('keyup', function() {
            const filter = this.value.toLowerCase();
            const table = document.getElementById('denyListTable');
            if (table) {
                const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');
                
                for (let i = 0; i < rows.length; i++) {
                    const domain = rows[i].getElementsByTagName('td')[0].textContent.toLowerCase();
                    if (domain.includes(filter)) {
                        rows[i].style.display = '';
                    } else {
                        rows[i].style.display = 'none';
                    }
                }
            }
        });
    }
});

function clearSearch() {
    document.getElementById('searchInput').value = '';
    const table = document.getElementById('denyListTable');
    if (table) {
        const rows = table.getElementsByTagName('tr');
        for (let i = 0; i < rows.length; i++) {
            rows[i].style.display = '';
        }
    }
}
</script>

<?php include 'includes/footer.php'; ?>