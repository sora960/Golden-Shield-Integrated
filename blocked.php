<?php 
// 1. Load the core configurations first to prevent "Undefined constant" errors
require_once 'config/database.php'; 
// If your constants are in a different file (like config/config.php), add it here too:
// require_once 'config/config.php'; 

include 'includes/header.php'; 
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 text-center">
            <div class="mb-4">
                <i class="fas fa-shield-alt fa-7x text-danger"></i>
            </div>

            <h1 class="display-4 fw-bold text-dark">ACCESS RESTRICTED</h1>
            <p class="lead text-muted mb-4">The <strong>Senior Guard</strong> system has blocked this connection to protect your network.</p>

            <div class="card shadow-sm border-0 bg-light mb-4">
                <div class="card-body py-4">
                    <div class="row text-start justify-content-center">
                        <div class="col-sm-5">
                            <p class="mb-0 text-uppercase small fw-bold text-muted">Attempted Domain</p>
                            <p class="h5 text-truncate"><?php echo htmlspecialchars($_GET['domain'] ?? 'Unknown Site'); ?></p>
                        </div>
                        <div class="col-sm-1 d-none d-sm-block border-end"></div>
                        <div class="col-sm-5 mt-3 mt-sm-0">
                            <p class="mb-0 text-uppercase small fw-bold text-muted">Violation Category</p>
                            <span class="badge bg-danger rounded-pill px-3"><?php echo htmlspecialchars($_GET['category'] ?? 'Content Policy'); ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-grid gap-2 d-sm-flex justify-content-sm-center">
                <a href="index.php" class="btn btn-primary btn-lg px-4 gap-3">
                    <i class="fas fa-home me-2"></i>Dashboard
                </a>
                <button onclick="window.history.back()" class="btn btn-outline-secondary btn-lg px-4">
                    Go Back
                </button>
            </div>

            <p class="mt-5 text-muted small">
                Request ID: <span class="font-monospace"><?php echo bin2hex(random_bytes(4)); ?></span> | 
                Timestamp: <?php echo date('Y-m-d H:i:s'); ?>
            </p>
        </div>
    </div>
</div>

<style>
    body {
        background-color: #f8f9fa;
        background-image: radial-gradient(#dee2e6 1px, transparent 1px);
        background-size: 20px 20px;
    }
    .fa-shield-alt {
        filter: drop-shadow(0 0 10px rgba(220, 53, 69, 0.2));
    }
</style>

<?php include 'includes/footer.php'; ?>