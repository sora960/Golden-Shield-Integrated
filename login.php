<?php 
session_start();
require_once 'config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // 🔹 Check sa users table
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && $password == $user['password']) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        // Log activity
        $stmt = $pdo->prepare("INSERT INTO activity_logs (user_id, action) VALUES (?, ?)");
        $stmt->execute([$user['id'], 'login']);


        if($user['role'] == "super-admin"){
            header("Location: users.php");
        }
        else{
            header("Location: dashboard.php");
        }
        exit();
    } else {
        // 🔹 Kung wala sa users table, check sa senior_citizen table
        $stmt = $pdo->prepare("SELECT * FROM senior_citizens WHERE username = ?");
        $stmt->execute([$username]);
        $senior = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($senior && $password == $senior['password']) {
            $_SESSION['senior_id'] = $senior['id'];
            $_SESSION['username'] = $senior['username'];
            $_SESSION['role'] = "senior";

            header("Location: senior_dashboard.php");
            exit();
        } else {
            $error = "Invalid username or password";
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Pi-hole Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <style>
        .login-container {
            background: url("images/admin-bg3.jpg") no-repeat center center fixed;
            background-size: cover;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        
        .login-container::before {
            content: '';
            position: absolute;
            width: 300%;
            height: 300%;
            background: radial-gradient(circle, rgba(111, 66, 193, 0.1) 0%, transparent 70%);
            animation: rotate 30s infinite linear;
        }
        
        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        
        .login-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 420px;
            z-index: 1;
            overflow: hidden;
            animation: fadeIn 0.8s ease-out, slideUp 0.8s ease-out;
        }
        
        @keyframes slideUp {
            from { transform: translateY(30px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        
        .login-header {
            background: linear-gradient(90deg, var(--primary), var(--secondary));
            padding: 2rem;
            text-align: center;
        }
        
        .login-body {
            padding: 2rem;
        }
        
        .form-control {
            background: white;
            border: 1px solid var(--border);
            color: var(--text);
            padding: 0.75rem 1rem;
            border-radius: 8px;
        }
        
        .form-control:focus {
            background: white;
            border-color: var(--primary);
            box-shadow: 0 0 0 0.25rem rgba(111, 66, 193, 0.25);
            color: var(--text);
        }
        
        .input-group-text {
            background: #f8f9fa;
            border: 1px solid var(--border);
            color: var(--text-muted);
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <div class="pulse" style="display: inline-block; padding: 15px; border-radius: 50%; background: rgba(255, 255, 255, 0.2); margin-bottom: 1rem;">
                    <i class="fas fa-shield-alt fa-2x text-white"></i>
                </div>
                <h2 class="text-white">Golden Shield</h2>
                <p class="text-white-50 mb-0">Secured Login Portal</p>
            </div>
            <div class="login-body">
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>
                <form method="POST">
                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-user"></i></span>
                            <input type="text" class="form-control" id="username" name="username" placeholder="Enter Username" required>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label for="password" class="form-label">Password</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-lock"></i></span>
                            <input type="password" class="form-control" id="password" name="password" placeholder="Enter Password" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 py-2" style="font-size: 1.1rem;">
                        <i class="fas fa-sign-in-alt me-2"></i>Login
                    </button><br><br>
                    <center><a href="index.php"><i class="fas fa-home me-2"></i>Go to Homepage</a></center>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>