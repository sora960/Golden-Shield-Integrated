<?php
error_reporting(E_ALL & ~E_DEPRECATED);
ini_set('display_errors', 1);

require_once 'config/database.php';
require_once 'includes/auth-check.php';

// --- LOGIC SECTION ---

// 1. Handle "Clear Recent Blocks" (Dismiss all current blocks from view)
if (isset($_GET['clear_all'])) {
    // NEW: Handles both Blocked and Request actions
    $stmt = $pdo->prepare("UPDATE activity_logs SET action = 'Dismissed' WHERE action IN ('Blocked', 'Request')");
    $stmt->execute();
    header("Location: whitelist.php?msg=cleared");
    exit;
}

// 2. Handle Removal from Whitelist
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM shield_whitelist WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: whitelist.php?msg=removed");
    exit;
}

// 3. Handle "Trust Site" - THE BEST WAY
if (isset($_GET['approve_url'])) {
    $url = $_GET['approve_url'];
    
    // Extract domain (e.g., from 'https://www.google.com/search?q=test' to 'www.google.com')
    $domain = parse_url($url, PHP_URL_HOST) ?: $url;
    
    // We use TWO placeholders (?) because we are sending TWO values ([$url, $domain])
    $stmt = $pdo->prepare("INSERT IGNORE INTO shield_whitelist (url) VALUES (?), (?)");
    $stmt->execute([$url, $domain]);
    
    header("Location: whitelist.php?msg=trusted");
    exit;
}

include 'includes/header.php'; 

// 4. Fetch "Pending Review" (Excluding Dismissed items)
$query = "SELECT DISTINCT a.url, a.category, a.details, a.timestamp 
          FROM activity_logs a
          LEFT JOIN shield_whitelist w ON a.url COLLATE utf8mb4_unicode_ci = w.url
          WHERE a.action = 'Blocked' 
          AND w.url IS NULL
          ORDER BY a.timestamp DESC LIMIT 15";

$pending = $pdo->query($query)->fetchAll(PDO::FETCH_ASSOC);
$trusted = $pdo->query("SELECT * FROM shield_whitelist ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<style>
    /* UI Enhancement: Truncate long URLs */
    .url-truncate {
        max-width: 400px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        display: inline-block;
        vertical-align: middle;
    }
    .font-monospace-small {
        font-family: SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
        font-size: 0.85rem;
    }
</style>

<div class="container-fluid py-4">
    <?php if (isset($_GET['msg'])): ?>
        <div class="alert alert-success alert-dismissible fade show mb-4 border-0 shadow-sm" role="alert">
            <?php 
                if($_GET['msg'] == 'trusted') echo "<strong>Success!</strong> Site whitelisted.";
                if($_GET['msg'] == 'removed') echo "<strong>Removed!</strong> Trust revoked.";
                if($_GET['msg'] == 'cleared') echo "<strong>Cleared!</strong> Recent blocks dismissed.";
            ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-warning text-dark py-3 d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0 font-weight-bold"><i class="fas fa-eye me-2"></i>Review Center</h5>
            <?php if (!empty($pending)): ?>
            <a href="whitelist.php?clear_all=1" class="btn btn-sm btn-outline-dark" onclick="return confirm('Dismiss all current block alerts?')">
                <i class="fas fa-broom me-1"></i> Clear List
            </a>
            <?php endif; ?>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Site Attempted</th>
                            <th>Trigger Word</th>
                            <th>Time</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pending as $row): ?>
                        <tr>
                            <td>
                                <span class="url-truncate font-monospace-small text-primary" title="<?php echo htmlspecialchars($row['url']); ?>">
                                    <?php echo htmlspecialchars($row['url']); ?>
                                </span>
                            </td>
                            <td><span class="badge bg-danger-subtle text-danger border border-danger-subtle"><?php echo htmlspecialchars($row['details']); ?></span></td>
                            <td class="small text-muted"><?php echo date('H:i', strtotime($row['timestamp'])); ?></td>
                            <td class="text-end">
                                <a href="whitelist.php?approve_url=<?php echo urlencode($row['url']); ?>" class="btn btn-sm btn-success shadow-sm">
                                    <i class="fas fa-check-circle me-1"></i> Trust
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (empty($pending)): ?>
                        <tr><td colspan="4" class="text-center py-5 text-muted italic">No recent blocks found to review.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3 border-bottom">
            <h5 class="card-title mb-0 text-primary font-weight-bold"><i class="fas fa-shield-alt me-2"></i>Active Whitelist</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Trusted URL/Domain</th>
                            <th>Date Added</th>
                            <th class="text-end">Management</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($trusted as $site): ?>
                        <tr>
                            <td><span class="url-truncate font-monospace-small"><?php echo htmlspecialchars($site['url']); ?></span></td>
                            <td class="small"><?php echo date('M d, Y', strtotime($site['created_at'])); ?></td>
                            <td class="text-end">
                                <a href="whitelist.php?delete=<?php echo $site['id']; ?>" class="btn btn-link text-danger p-0" onclick="return confirm('Remove trust?')">
                                    <i class="fas fa-trash-alt"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>