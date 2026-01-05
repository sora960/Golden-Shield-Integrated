<?php
require_once 'config/database.php';
require_once 'includes/auth-check.php';
require_once 'includes/pihole-api.php';

// Handle domain deletion
if (isset($_GET['delete'])) {
    $domain_id = $_GET['delete'];
    
    // Get domain info before deletion
    $stmt = $pdo->prepare("SELECT * FROM domains WHERE id = ?");
    $stmt->execute([$domain_id]);
    $domain = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($domain) {
        // Delete from database
        $stmt = $pdo->prepare("DELETE FROM domains WHERE id = ?");
        $stmt->execute([$domain_id]);
        
        // Log activity
        $stmt = $pdo->prepare("INSERT INTO activity_logs (user_id, action, details) VALUES (?, ?, ?)");
        $stmt->execute([$user['id'], 'delete_domain', "Deleted domain: " . $domain['domain_name']]);
        
        $_SESSION['message'] = "Domain deleted successfully";
    }
}

// Get all domains
$stmt = $pdo->query("
    SELECT d.*, u.username 
    FROM domains d 
    JOIN users u ON d.added_by = u.id 
    ORDER BY d.created_at DESC
");
$domains = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php include 'includes/header.php'; ?>

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h1 class="h2">Manage Domains</h1>
                <a href="add-domain.php" class="btn btn-primary">Add Domain</a>
            </div>
            
            <?php if (isset($_SESSION['message'])): ?>
                <div class="alert alert-success mt-3"><?php echo $_SESSION['message']; unset($_SESSION['message']); ?></div>
            <?php endif; ?>
            
            <div class="card mt-4">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Domain</th>
                                    <th>Added By</th>
                                    <th>Status</th>
                                    <th>Date Added</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($domains as $domain): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($domain['domain_name']); ?></td>
                                    <td><?php echo htmlspecialchars($domain['username']); ?></td>
                                    <td>
                                        <span class="badge bg-<?php echo $domain['status'] == 'active' ? 'success' : 'secondary'; ?>">
                                            <?php echo ucfirst($domain['status']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('M j, Y g:i A', strtotime($domain['created_at'])); ?></td>
                                    <td>
                                        <a href="domains.php?delete=<?php echo $domain['id']; ?>" 
                                           class="btn btn-sm btn-danger" 
                                           onclick="return confirm('Are you sure you want to delete this domain?')">
                                            Delete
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
    </div>
</div>

<?php include 'includes/footer.php'; ?>