<?php
require_once 'config/database.php';
require_once 'includes/auth-check.php';

$message = $_GET['message'] ?? '';
$error = $_GET['error'] ?? '';

// We only pull rows where domain IS NULL to show our RULES, not the LOGS
$stmt = $pdo->query("SELECT * FROM keyword_blocks WHERE domain IS NULL ORDER BY created_at DESC");
$keywordList = $stmt->fetchAll(PDO::FETCH_ASSOC);

include 'includes/header.php'; 
?>

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <h1 class="h2 mb-4"><i class="fas fa-shield-alt me-2 text-warning"></i>Golden Shield: Keyword Rules</h1>
            
            <?php if ($message): ?><div class="alert alert-success"><?php echo htmlspecialchars($message); ?></div><?php endif; ?>

            <div class="card border-warning shadow-sm">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0">Add Automated Threat Rule</h5>
                </div>
                <div class="card-body">
                    <form action="add-keyword.php" method="POST" id="shieldForm">
                        <div class="row g-3">
                            <div class="col-md-5">
                                <input type="text" name="new_keyword" class="form-control" placeholder="Keyword (e.g. poker)" required>
                            </div>
                            <div class="col-md-4">
                                <select name="category" class="form-select">
                                    <option value="Malicious/Unsafe">Malicious/Unsafe</option>
                                    <option value="Scam/Fraud">Scam/Fraud</option>
                                    <option value="Phishing">Fake/Phishing</option>
                                    <option value="Adult Content">Adult Content</option>
                                    <option value="Social Media">Social Media</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <button type="submit" class="btn btn-dark w-100" onclick="document.getElementById('shieldForm').submit();">
                                    Add Rule
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card mt-4 shadow-sm">
                <div class="card-body">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Keyword</th>
                                <th>Category</th>
                                <th>Date Added</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($keywordList as $kw): ?>
                            <tr>
                                <td><span class="badge bg-danger fs-6"><?php echo htmlspecialchars($kw['keyword']); ?></span></td>
                                <td><span class="badge bg-secondary"><?php echo htmlspecialchars($kw['category'] ?? 'General'); ?></span></td>
                                <td class="text-muted small"><?php echo $kw['created_at']; ?></td>
                                <td>
                                    <a href="add-keyword.php?remove=<?php echo $kw['id']; ?>" class="btn btn-sm btn-outline-danger">Remove</a>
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
<?php include 'includes/footer.php'; ?>