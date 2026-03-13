<?php
session_start();
include 'db.php';

$error = '';

if (isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    
    if (empty($username) || empty($password)) {
        $error = "Please enter both username and password!";
    } else {
        $user = null;
        $user_role = '';
        
        // First check in users table (admin/superadmin)
        $stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE username = ?");
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($result);
        
        if ($user) {
            $user_role = $user['role'];
            // Check if password is hashed
            $isHashed = strlen($user['password']) === 60 && preg_match('/^\$2y\$/', $user['password']);
            
            $password_valid = false;
            if ($isHashed) {
                $password_valid = password_verify($password, $user['password']);
            } else {
                $password_valid = ($password === $user['password']);
            }
            
            if ($password_valid) {
                // Store franchise_id in session if user has franchise_id
                $_SESSION['franchise_id'] = isset($user['franchise_id']) ? $user['franchise_id'] : null;
                $_SESSION['franchise_name'] = null;
                $_SESSION['user'] = $user;
                
                // Redirect based on role
                if ($user_role === 'franchise') {
                    header('Location: franchise_dashboard.php');
                } else {
                    header('Location: dashboard.php');
                }
                exit();
            }
        }
        
        // If not found in users table, check franchises table
        if (!$user) {
            $stmt2 = mysqli_prepare($conn, "SELECT * FROM franchises WHERE username = ?");
            mysqli_stmt_bind_param($stmt2, "s", $username);
            mysqli_stmt_execute($stmt2);
            $result2 = mysqli_stmt_get_result($stmt2);
            $franchise = mysqli_fetch_assoc($result2);
            
            if ($franchise) {
                // Check password
                $isHashed = strlen($franchise['password_hash']) === 60 && preg_match('/^\$2y\$/', $franchise['password_hash']);
                
                $password_valid = false;
                if ($isHashed) {
                    $password_valid = password_verify($password, $franchise['password_hash']);
                } else {
                    $password_valid = ($password === $franchise['password_hash']);
                }
                
                if ($password_valid) {
                    // Create user session for franchise
                    $_SESSION['user'] = [
                        'id' => $franchise['id'],
                        'username' => $franchise['username'],
                        'role' => 'franchise',
                        'franchise_name' => $franchise['franchise_name']
                    ];
                    $_SESSION['franchise_id'] = $franchise['id'];
                    $_SESSION['franchise_name'] = $franchise['franchise_name'];
                    
                    header('Location: franchise_dashboard.php');
                    exit();
                }
            }
        }
        
        $error = "Invalid username or password!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Drishti Computer Technology Institute</title>
      <!-- favicon -->
    <link rel="icon" href="includes/favicon.ico" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 50%, #06b6d4 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .login-wrapper {
            width: 100%;
            max-width: 420px;
        }
        .login-card {
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            width: 100%;
        }
        .login-header {
            text-align: center;
            margin-bottom: 35px;
        }
        .login-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #1e3a8a, #3b82f6);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
        }
        .login-icon i {
            font-size: 36px;
            color: white;
        }
        .login-header h2 {
            color: #1f2937;
            font-weight: 700;
            margin-bottom: 8px;
        }
        .login-header p {
            color: #6b7280;
            font-size: 14px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-label {
            display: block;
            margin-bottom: 8px;
            color: #374151;
            font-weight: 500;
            font-size: 14px;
        }
        .input-group {
            position: relative;
        }
        .input-group i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
            z-index: 10;
        }
        .form-control {
            width: 100%;
            padding: 14px 14px 14px 45px;
            border-radius: 10px;
            border: 2px solid #e5e7eb;
            font-size: 15px;
            transition: all 0.3s ease;
            background: #f9fafb;
        }
        .form-control:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
            background: white;
        }
        .btn-login {
            background: linear-gradient(135deg, #1e3a8a, #3b82f6);
            color: white;
            padding: 14px;
            border-radius: 10px;
            border: none;
            width: 100%;
            font-weight: 600;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
        }
        .btn-login:hover {
            background: linear-gradient(135deg, #1e40af, #2563eb);
            transform: translateY(-2px);
            box-shadow: 0 10px 25px -5px rgba(59, 130, 246, 0.4);
        }
        .btn-login:active {
            transform: translateY(0);
        }
        .alert {
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 14px;
            display: flex;
            align-items: center;
        }
        .alert-danger {
            background: #fef2f2;
            color: #dc2626;
            border: 1px solid #fecaca;
        }
        .alert-danger i {
            margin-right: 8px;
        }
        .back-link {
            display: block;
            text-align: center;
            margin-top: 25px;
            color: #6b7280;
            text-decoration: none;
            font-size: 14px;
            transition: color 0.3s ease;
        }
        .back-link:hover {
            color: #3b82f6;
        }
        .back-link i {
            margin-right: 5px;
        }
        .login-footer {
            text-align: center;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
        }
        .login-footer small {
            color: #9ca3af;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="login-wrapper">
        <div class="login-card">
            <div class="login-header">
                <div class="login-icon">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <h2>DCTI Admin</h2>
                <p>Drishti Computer Technology Institute</p>
            </div>
            
            <?php if ($error): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i>
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" autocomplete="off">
                <div class="form-group">
                    <label class="form-label">Username</label>
                    <div class="input-group">
                        <i class="fas fa-user"></i>
                        <input type="text" name="username" class="form-control" placeholder="Enter your username" required autocomplete="username">
                    </div>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Password</label>
                    <div class="input-group">
                        <i class="fas fa-lock"></i>
                        <input type="password" name="password" class="form-control" placeholder="Enter your password" required autocomplete="current-password">
                    </div>
                </div>
                
                <button type="submit" name="login" class="btn-login">
                    <i class="fas fa-sign-in-alt me-2"></i>Login to Dashboard
                </button>
            </form>
            
            <a href="index.php" class="back-link">
                <i class="fas fa-arrow-left"></i> Back to Home
            </a>
            
            <div class="login-footer">
                <small>© 2024 DCTI. All rights reserved.</small>
            </div>
        </div>
    </div>
</body>
</html>
