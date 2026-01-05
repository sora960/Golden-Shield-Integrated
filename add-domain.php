<?php
require_once 'config/database.php';
require_once 'includes/auth-check.php';
require_once 'includes/pihole-api.php';

$successCount = 0;
$errorMessages = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $domainsInput = trim($_POST['domains']);
    
    if (!empty($domainsInput)) {
        // Split input by new lines, commas, or semicolons
        $domainArray = preg_split('/[\n\r,;]+/', $domainsInput);
        
        foreach ($domainArray as $domain) {
            $domain = trim($domain);
            
            // Skip empty lines
            if (empty($domain)) {
                continue;
            }
            
            // Remove http:// or https:// if present
            $domain = preg_replace('/^https?:\/\//', '', $domain);
            
            // Remove any trailing slashes
            $domain = rtrim($domain, '/');
            
            // Validate domain format
            if (!preg_match('/^([a-z0-9]+(-[a-z0-9]+)*\.)+[a-z]{2,}$/i', $domain)) {
                $errorMessages[] = "Invalid domain format: " . htmlspecialchars($domain);
                continue;
            }
            
            // Add to Pi-hole
            $result = blockDomain($domain);
            
            if ($result['success']) {
                // Add to database
                $stmt = $pdo->prepare("INSERT INTO domains (domain_name, added_by) VALUES (?, ?)");
                $stmt->execute([$domain, $user['id']]);
                
                // Log activity
                $stmt = $pdo->prepare("INSERT INTO activity_logs (user_id, action, details) VALUES (?, ?, ?)");
                $stmt->execute([$user['id'], 'add_domain', "Added domain: " . $domain]);
                
                $successCount++;
            } else {
                $errorMessages[] = "Failed to add domain " . htmlspecialchars($domain) . ": " . $result['message'];
            }
        }
        
        if ($successCount > 0) {
            $_SESSION['message'] = "Successfully added $successCount domain(s).";
            if (!empty($errorMessages)) {
                $_SESSION['message'] .= " " . count($errorMessages) . " domain(s) failed.";
            }
            // Store errors in session to display on redirect
            $_SESSION['domain_errors'] = $errorMessages;
            header("Location: deny-list.php");
            exit();
        } else {
            $error = "Failed to add any domains. " . implode(" ", $errorMessages);
        }
    } else {
        $error = "Please enter at least one domain name";
    }
}
?>

<?php include 'includes/header.php'; ?>

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <h1 class="h2">Add Domains to Blocklist</h1>
            
            <?php if (isset($error)): ?>
                <div class="alert alert-danger mt-3"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php 
            // Display any errors from previous submission
            if (isset($_SESSION['domain_errors']) && !empty($_SESSION['domain_errors'])): 
            ?>
                <div class="alert alert-warning mt-3">
                    <h5>Some domains could not be added:</h5>
                    <ul class="mb-0">
                        <?php foreach ($_SESSION['domain_errors'] as $errorMsg): ?>
                            <li><?php echo $errorMsg; ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <?php unset($_SESSION['domain_errors']); ?>
            <?php endif; ?>
            
            <div class="card mt-4">
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label for="domains" class="form-label">Domain Names</label>
                            <textarea class="form-control" id="domains" name="domains" 
                                      rows="6" placeholder="example.com&#10;example.org&#10;ads.example.net" 
                                      required></textarea>
                            <div class="form-text">
                                Enter domains to block (one per line, or separated by commas/semicolons).<br>
                                Domains should be without http:// or https://
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary">Add Domains</button>
                        <a href="deny-list.php" class="btn btn-secondary">Cancel</a>
                    </form>
                </div>
            </div>
            
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="mb-0">Domain Format Examples</h5>
                </div>
                <div class="card-body">
                    <p>Valid domain formats:</p>
                    <pre class="bg-light p-3">example.com
subdomain.example.org
ads.example.net</pre>
                    
                    <p>You can also paste multiple domains separated by commas, semicolons, or new lines:</p>
                    <pre class="bg-light p-3">example.com, example.org; example.net
ads.example.com
tracking.example.org</pre>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>