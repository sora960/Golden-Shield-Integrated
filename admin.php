<?php
session_start();
require_once 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Check if user is admin
if ($_SESSION['user_role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_website'])) {
        $url = trim($_POST['url']);
        $category = trim($_POST['category']);
        
        if (!empty($url)) {
            $stmt = $pdo->prepare("INSERT INTO blocked_websites (url, category) VALUES (?, ?)");
            $stmt->execute([$url, $category]);
            $success = "Website added to blocklist!";
        }
    }
    
    if (isset($_POST['delete_website'])) {
        $id = $_POST['id'];
        $stmt = $pdo->prepare("DELETE FROM blocked_websites WHERE id = ?");
        $stmt->execute([$id]);
        $success = "Website removed from blocklist!";
    }
}

// Get all blocked websites
$stmt = $pdo->query("SELECT * FROM blocked_websites ORDER BY id DESC");
$websites = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get stats for dashboard
$user_count = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'user'")->fetchColumn();
$website_count = $pdo->query("SELECT COUNT(*) FROM blocked_websites")->fetchColumn();
$recent_activity = $pdo->query("SELECT * FROM access_logs ORDER BY timestamp DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NetGuard - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #4361ee;
            --secondary: #3f37c9;
            --success: #4cc9f0;
            --dark: #1e1e2c;
            --light: #f8f9fa;
        }
        
        body {
            background-color: #f5f7fb;
            color: #333;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .navbar-brand {
            font-weight: 700;
            color: var(--primary);
        }
        
        .sidebar {
            background: var(--dark);
            color: white;
            height: calc(100vh - 56px);
            position: fixed;
            width: 240px;
            transition: all 0.3s;
        }
        
        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.8);
            padding: 0.8rem 1rem;
            border-left: 3px solid transparent;
        }
        
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            border-left: 3px solid var(--success);
        }
        
        .sidebar .nav-link i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }
        
        .main-content {
            margin-left: 240px;
            padding: 20px;
        }
        
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            margin-bottom: 24px;
        }
        
        .card-header {
            background-color: white;
            border-bottom: 1px solid #eaeaea;
            font-weight: 600;
            padding: 15px 20px;
            border-radius: 10px 10px 0 0 !important;
        }
        
        .stat-card {
            text-align: center;
            padding: 20px;
        }
        
        .stat-card i {
            font-size: 2rem;
            margin-bottom: 15px;
            color: var(--primary);
        }
        
        .stat-card h2 {
            font-weight: 700;
            color: var(--dark);
        }
        
        .stat-card p {
            color: #6c757d;
            margin: 0;
        }
        
        .btn-primary {
            background-color: var(--primary);
            border-color: var(--primary);
        }
        
        .btn-primary:hover {
            background-color: var(--secondary);
            border-color: var(--secondary);
        }
        
        .table th {
            font-weight: 600;
            color: #495057;
        }
        
        .badge-status {
            padding: 0.4em 0.8em;
            border-radius: 20px;
            font-weight: 500;
        }
        
        .website-list {
            max-height: 300px;
            overflow-y: auto;
        }
        
        @media (max-width: 768px) {
            .sidebar {
                width: 80px;
                text-align: center;
            }
            
            .sidebar .nav-link span {
                display: none;
            }
            
            .sidebar .nav-link i {
                margin-right: 0;
                font-size: 1.2rem;
            }
            
            .main-content {
                margin-left: 80px;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">
                <i class="fas fa-shield-alt me-2"></i>NetGuard
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user-circle me-1"></i> <?php echo $_SESSION['user_name']; ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="#"><i class="fas fa-cog me-2"></i>Settings</a></li>
                            <li><a class="dropdown-item" href="#"><i class="fas fa-bell me-2"></i>Notifications</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-2 p-0 sidebar d-none d-md-block">
                <nav class="nav flex-column py-3">
                    <a class="nav-link active" href="#">
                        <i class="fas fa-home"></i> <span>Dashboard</span>
                    </a>
                    <a class="nav-link" href="#">
                        <i class="fas fa-globe"></i> <span>Website Blocking</span>
                    </a>
                    <a class="nav-link" href="#">
                        <i class="fas fa-users"></i> <span>User Management</span>
                    </a>
                    <a class="nav-link" href="#">
                        <i class="fas fa-network-wired"></i> <span>Network Settings</span>
                    </a>
                    <a class="nav-link" href="#">
                        <i class="fas fa-history"></i> <span>Access Logs</span>
                    </a>
                    <a class="nav-link" href="#">
                        <i class="fas fa-chart-bar"></i> <span>Reports</span>
                    </a>
                    <a class="nav-link" href="#">
                        <i class="fas fa-cog"></i> <span>Settings</span>
                    </a>
                </nav>
            </div>

            <!-- Main Content -->
            <main class="col-md-10 ms-sm-auto main-content">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Dashboard</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <div class="btn-group me-2">
                            <button type="button" class="btn btn-sm btn-outline-secondary">Export</button>
                        </div>
                    </div>
                </div>

                <?php if (isset($success)): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?php echo $success; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php endif; ?>

                <!-- Stats Cards -->
                <div class="row">
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card stat-card">
                            <div class="card-body">
                                <i class="fas fa-users"></i>
                                <h2><?php echo $user_count; ?></h2>
                                <p>Active Users</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card stat-card">
                            <div class="card-body">
                                <i class="fas fa-ban"></i>
                                <h2><?php echo $website_count; ?></h2>
                                <p>Blocked Websites</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card stat-card">
                            <div class="card-body">
                                <i class="fas fa-clock"></i>
                                <h2>342</h2>
                                <p>Blocked Attempts (Today)</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card stat-card">
                            <div class="card-body">
                                <i class="fas fa-network-wired"></i>
                                <h2>1</h2>
                                <p>Managed Network</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Website Blocking Section -->
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h5 class="mb-0">Website Blocking</h5>
                                <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addWebsiteModal">
                                    <i class="fas fa-plus me-1"></i> Add Website
                                </button>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Website URL</th>
                                                <th>Category</th>
                                                <th>Date Added</th>
                                                <th>Status</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($websites as $website): ?>
                                            <tr>
                                                <td><?php echo $website['id']; ?></td>
                                                <td><?php echo htmlspecialchars($website['url']); ?></td>
                                                <td><?php echo htmlspecialchars($website['category']); ?></td>
                                                <td><?php echo $website['created_at']; ?></td>
                                                <td><span class="badge bg-success badge-status">Active</span></td>
                                                <td>
                                                    <form method="POST" style="display: inline;">
                                                        <input type="hidden" name="id" value="<?php echo $website['id']; ?>">
                                                        <button type="submit" name="delete_website" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete this website?')">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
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

                <!-- Recent Activity and User List -->
                <div class="row">
                    <div class="col-lg-6">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">Recent Blocked Attempts</h5>
                            </div>
                            <div class="card-body">
                                <div class="website-list">
                                    <div class="list-group">
                                        <?php foreach ($recent_activity as $activity): ?>
                                        <a href="#" class="list-group-item list-group-item-action">
                                            <div class="d-flex w-100 justify-content-between">
                                                <h6 class="mb-1"><?php echo htmlspecialchars($activity['url']); ?></h6>
                                                <small class="text-muted"><?php echo $activity['timestamp']; ?></small>
                                            </div>
                                            <p class="mb-1">User: <?php echo htmlspecialchars($activity['user_name']); ?> • IP: <?php echo $activity['ip_address']; ?></p>
                                        </a>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">Connected Users</h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-sm">
                                        <thead>
                                            <tr>
                                                <th>User</th>
                                                <th>IP Address</th>
                                                <th>Device</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>John Doe</td>
                                                <td>192.168.1.15</td>
                                                <td>Windows PC</td>
                                                <td><span class="badge bg-success">Online</span></td>
                                            </tr>
                                            <tr>
                                                <td>Sarah Smith</td>
                                                <td>192.168.1.22</td>
                                                <td>Macbook Pro</td>
                                                <td><span class="badge bg-success">Online</span></td>
                                            </tr>
                                            <tr>
                                                <td>Mike Johnson</td>
                                                <td>192.168.1.18</td>
                                                <td>Android Phone</td>
                                                <td><span class="badge bg-success">Online</span></td>
                                            </tr>
                                            <tr>
                                                <td>Alex Brown</td>
                                                <td>192.168.1.33</td>
                                                <td>iPad</td>
                                                <td><span class="badge bg-warning">Idle</span></td>
                                            </tr>
                                            <tr>
                                                <td>Emma Wilson</td>
                                                <td>192.168.1.27</td>
                                                <td>iPhone</td>
                                                <td><span class="badge bg-success">Online</span></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Add Website Modal -->
    <div class="modal fade" id="addWebsiteModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add Website to Block</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="websiteUrl" class="form-label">Website URL</label>
                            <input type="text" class="form-control" id="websiteUrl" name="url" placeholder="example.com" required>
                        </div>
                        <div class="mb-3">
                            <label for="websiteCategory" class="form-label">Category</label>
                            <select class="form-select" id="websiteCategory" name="category">
                                <option value="Social Media">Social Media</option>
                                <option value="Entertainment">Entertainment</option>
                                <option value="Gaming">Gaming</option>
                                <option value="Shopping">Shopping</option>
                                <option value="News">News</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" id="blockSubdomains" checked>
                            <label class="form-check-label" for="blockSubdomains">
                                Block all subdomains
                            </label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="add_website" class="btn btn-primary">Add to Blocklist</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>