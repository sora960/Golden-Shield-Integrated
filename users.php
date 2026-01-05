<?php
require_once 'config/database.php';
require_once 'includes/auth-check.php';

// Only allow logged accounts
if (!isset($user['role'])) {
    header("Location: dashboard.php");
    exit();
}

// Get total senior accounts
$stmt = $pdo->query("SELECT COUNT(*) AS total_seniors FROM senior_citizens");
$total_seniors = $stmt->fetch(PDO::FETCH_ASSOC)['total_seniors'];

// Get total blocked sites
$stmt = $pdo->query("SELECT COUNT(*) AS total_domains FROM domains");
$total_domains = $stmt->fetch(PDO::FETCH_ASSOC)['total_domains'];


// Handle user actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_user'])) {
        $username = trim($_POST['username']);
        $email = trim($_POST['email']);
        $password = $_POST['password'];
        $role = $_POST['role'];
        
        $stmt = $pdo->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
        $stmt->execute([$username, $email, $password, $role]);
        
        // Log activity
        $stmt = $pdo->prepare("INSERT INTO activity_logs (user_id, action, details) VALUES (?, ?, ?)");
        $stmt->execute([$user['id'], 'add_user', "Added user: " . $username]);
        
        $_SESSION['message'] = "User added successfully";
    } elseif (isset($_POST['delete_user'])) {
        $user_id = $_POST['user_id'];
        
        // Can't delete yourself
        if ($user_id != $user['id']) {
            $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
            $stmt->execute([$user_id]);
            
            // Log activity
            $stmt = $pdo->prepare("INSERT INTO activity_logs (user_id, action, details) VALUES (?, ?, ?)");
            $stmt->execute([$user['id'], 'delete_user', "Deleted user ID: " . $user_id]);
            
            $_SESSION['message'] = "User deleted successfully";
        } else {
            $error = "You cannot delete your own account";
        }
    }
}

// Get all users
$stmt = $pdo->query("SELECT * FROM users WHERE role != 'super-admin' ORDER BY created_at DESC");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php include 'includes/header.php'; ?>

<div class="container-fluid py-4">
    <div class="row mb-4">
    <!-- Total Senior Accounts -->
    <div class="col-md-6">
        <div class="card text-white bg-primary shadow">
            <div class="card-body d-flex align-items-center">
                <i class="fas fa-user-graduate fa-3x me-3"></i>
                <div>
                    <h5 class="card-title mb-1 text-white">Total Senior Accounts</h5>
                    <h3 class="mb-0"><?php echo $total_seniors; ?></h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Blocked Sites -->
    <div class="col-md-6">
        <div class="card text-white bg-danger shadow">
            <div class="card-body d-flex align-items-center">
                <i class="fas fa-ban fa-3x me-3"></i>
                <div>
                    <h5 class="card-title mb-1 text-white">Total Blocked Sites</h5>
                    <h3 class="mb-0"><?php echo $total_domains; ?></h3>
                </div>
            </div>
        </div>
    </div>
</div>

    <div class="row">
        <div class="col-12">
            <h1 class="h2">User Management</h1>
            
            <?php if (isset($_SESSION['message'])): ?>
                <!-- <div class="alert alert-success mt-3"><?php echo $_SESSION['message']; unset($_SESSION['message']); ?></div> -->
            <?php endif; ?>
            
            <?php if (isset($error)): ?>
                <div class="alert alert-danger mt-3"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <div class="row mt-4">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title">Add New User</h5>
                        </div>
                        <div class="card-body">
                            <form method="POST">
                                <div class="mb-3">
                                    <label for="username" class="form-label">Username</label>
                                    <input type="text" class="form-control" id="username" name="username" required>
                                </div>
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="email" name="email" required>
                                </div>
                                <div class="mb-3">
                                    <label for="password" class="form-label">Password</label>
                                    <input type="password" class="form-control" id="password" name="password" required>
                                </div>
                                <div class="mb-3">
                                    <label for="role" class="form-label">Role</label>
                                    <select class="form-select" id="role" name="role">
                                        <!-- <option value="moderator">Moderator</option> -->
                                        <option value="admin">Admin</option>
                                    </select>
                                </div>
                                <button type="submit" name="add_user" class="btn btn-primary">Add User</button>
                            </form>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title">Existing Users</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Username</th>
                                            <th>Email</th>
                                            <th>Role</th>
                                            <th>Created</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($users as $u): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($u['username']); ?></td>
                                            <td><?php echo htmlspecialchars($u['email']); ?></td>
                                            <td>
                                                <span class="badge bg-<?php echo $u['role'] == 'admin' ? 'primary' : 'secondary'; ?>">
                                                    <?php echo ucfirst($u['role']); ?>
                                                </span>
                                            </td>
                                            <td><?php echo date('M j, Y', strtotime($u['created_at'])); ?></td>
                                            <td>
                                                <?php if ($u['id'] != $user['id']): ?>
                                                <form method="POST" class="d-inline">
                                                    <input type="hidden" name="user_id" value="<?php echo $u['id']; ?>">
                                                    <button type="submit" name="delete_user" class="btn btn-sm btn-danger" 
                                                            onclick="return confirm('Are you sure you want to delete this user?')">
                                                        Delete
                                                    </button>
                                                </form>
                                                <?php endif; ?>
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
    </div>
</div>

<?php include 'includes/footer.php'; ?>