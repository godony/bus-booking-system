<?php
// Start session
session_start();

// Include database connection
require_once 'config/database.php';

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    // Redirect based on role
    if ($_SESSION['role'] === 'admin') {
        header('Location: admin/dashboard.php');
    } else {
        header('Location: dashboard.php');
    }
    exit();
}

$error = '';
$success = '';
$username = '';

// Check if there's a success message from registration
if (isset($_SESSION['registration_success'])) {
    $success = $_SESSION['registration_success'];
    unset($_SESSION['registration_success']);
}

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $remember = isset($_POST['remember']);
    
    // Validate input
    if (empty($username) || empty($password)) {
        $error = 'Please enter both username/email and password.';
    } else {
        try {
            // Check if user exists with username or email
            $stmt = $conn->prepare("
                SELECT id, username, email, password_hash, full_name, role, status, 
                       email_verified, loyalty_points, membership_level, last_login
                FROM users 
                WHERE username = ? OR email = ?
            ");
            $stmt->execute([$username, $username]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($user) {
                // Verify password
                if (password_verify($password, $user['password_hash'])) {
                    // Check account status
                    if ($user['status'] === 'suspended') {
                        $error = 'Your account has been suspended. Please contact support.';
                    } elseif ($user['status'] === 'inactive') {
                        $error = 'Your account is inactive. Please verify your email or contact support.';
                    } elseif ($user['status'] === 'active') {
                        // Check if email is verified (optional - you can skip this)
                        if ($user['email_verified'] == 0) {
                            // Allow login but show a warning
                            $warning = 'Please verify your email address for full access.';
                        }
                        
                        // Set session variables
                        $_SESSION['user_id'] = $user['id'];
                        $_SESSION['username'] = $user['username'];
                        $_SESSION['full_name'] = $user['full_name'];
                        $_SESSION['role'] = $user['role'];
                        $_SESSION['email'] = $user['email'];
                        $_SESSION['loyalty_points'] = $user['loyalty_points'] ?? 0;
                        $_SESSION['membership_level'] = $user['membership_level'] ?? 'bronze';
                        $_SESSION['login_time'] = time();
                        
                        // Update last login
                        try {
                            $updateStmt = $conn->prepare("
                                UPDATE users 
                                SET last_login = NOW() 
                                WHERE id = ?
                            ");
                            $updateStmt->execute([$user['id']]);
                        } catch (PDOException $e) {
                            // Column might not exist, ignore
                        }
                        
                        // Handle "Remember Me" functionality
                        if ($remember) {
                            // Generate a random token
                            $token = bin2hex(random_bytes(32));
                            $hashed_token = password_hash($token, PASSWORD_DEFAULT);
                            
                            // Store token in database
                            try {
                                $tokenStmt = $conn->prepare("
                                    UPDATE users 
                                    SET remember_token = ? 
                                    WHERE id = ?
                                ");
                                $tokenStmt->execute([$hashed_token, $user['id']]);
                                
                                // Set cookie for 30 days
                                setcookie('remember_token', $token, time() + (86400 * 30), '/', '', false, true);
                                setcookie('remember_user', $user['id'], time() + (86400 * 30), '/', '', false, true);
                            } catch (PDOException $e) {
                                // Token storage failed, ignore
                            }
                        }
                        
                        // Redirect based on role
                        if ($user['role'] === 'admin') {
                            header('Location: admin/dashboard.php');
                        } elseif ($user['role'] === 'agent') {
                            header('Location: agent/dashboard.php');
                        } else {
                            header('Location: dashboard.php');
                        }
                        exit();
                    } else {
                        $error = 'Invalid account status. Please contact support.';
                    }
                } else {
                    // Invalid password - log failed attempt
                    $error = 'Invalid username/email or password.';
                    
                    // Optional: Log failed login attempts
                    try {
                        $logStmt = $conn->prepare("
                            INSERT INTO audit_logs (user_id, action, table_name, record_id, ip_address, user_agent) 
                            VALUES (?, 'login_failed', 'users', ?, ?, ?)
                        ");
                        $logStmt->execute([
                            $user['id'],
                            $user['id'],
                            $_SERVER['REMOTE_ADDR'] ?? 'unknown',
                            $_SERVER['HTTP_USER_AGENT'] ?? 'unknown'
                        ]);
                    } catch (PDOException $e) {
                        // Logging failed, ignore
                    }
                }
            } else {
                $error = 'Invalid username/email or password.';
            }
        } catch (PDOException $e) {
            $error = 'Database error: ' . $e->getMessage();
        }
    }
}

// Check for remember me cookie
if (empty($_SESSION['user_id']) && isset($_COOKIE['remember_token']) && isset($_COOKIE['remember_user'])) {
    try {
        $userId = $_COOKIE['remember_user'];
        $token = $_COOKIE['remember_token'];
        
        $stmt = $conn->prepare("
            SELECT id, username, email, full_name, role, status, remember_token 
            FROM users 
            WHERE id = ? AND status = 'active'
        ");
        $stmt->execute([$userId]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user && !empty($user['remember_token'])) {
            if (password_verify($token, $user['remember_token'])) {
                // Log the user in
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['full_name'] = $user['full_name'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['login_time'] = time();
                
                // Redirect
                if ($user['role'] === 'admin') {
                    header('Location: admin/dashboard.php');
                } else {
                    header('Location: dashboard.php');
                }
                exit();
            }
        }
    } catch (PDOException $e) {
        // Cookie authentication failed, ignore
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Bus Booking System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .login-container {
            width: 100%;
            max-width: 420px;
        }
        
        .login-card {
            background: white;
            border-radius: 20px;
            padding: 45px 40px 40px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            animation: slideUp 0.5s ease;
        }
        
        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .login-header {
            text-align: center;
            margin-bottom: 35px;
        }
        
        .login-header .logo {
            font-size: 48px;
            margin-bottom: 10px;
        }
        
        .login-header h2 {
            color: #333;
            font-weight: 700;
            font-size: 28px;
            margin-bottom: 5px;
        }
        
        .login-header p {
            color: #888;
            font-size: 14px;
            margin: 0;
        }
        
        .form-group {
            margin-bottom: 20px;
            position: relative;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #555;
            font-weight: 600;
            font-size: 14px;
        }
        
        .form-group .input-group {
            position: relative;
        }
        
        .form-group .input-group .input-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #aaa;
            z-index: 10;
        }
        
        .form-group .form-control {
            width: 100%;
            padding: 12px 15px 12px 45px;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            font-size: 14px;
            transition: all 0.3s;
            background: #f8f9fa;
        }
        
        .form-group .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.15);
            background: white;
            outline: none;
        }
        
        .form-group .form-control.error {
            border-color: #dc3545;
        }
        
        .form-group .form-control.success {
            border-color: #28a745;
        }
        
        .toggle-password {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #aaa;
            cursor: pointer;
            z-index: 10;
            padding: 5px;
        }
        
        .toggle-password:hover {
            color: #667eea;
        }
        
        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }
        
        .form-options .remember-me {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #555;
            font-size: 14px;
            cursor: pointer;
        }
        
        .form-options .remember-me input[type="checkbox"] {
            width: 18px;
            height: 18px;
            accent-color: #667eea;
            cursor: pointer;
        }
        
        .form-options .forgot-link {
            color: #667eea;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: color 0.3s;
        }
        
        .form-options .forgot-link:hover {
            color: #5a67d8;
            text-decoration: underline;
        }
        
        .btn-login {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
            position: relative;
            overflow: hidden;
        }
        
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
        }
        
        .btn-login:active {
            transform: translateY(0);
        }
        
        .btn-login:disabled {
            opacity: 0.7;
            cursor: not-allowed;
            transform: none;
        }
        
        .btn-login .spinner {
            display: none;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255,255,255,0.3);
            border-top: 3px solid white;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
            margin: 0 auto;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        
        .btn-login.loading .spinner {
            display: inline-block;
        }
        
        .btn-login.loading .btn-text {
            display: none;
        }
        
        .register-link {
            text-align: center;
            margin-top: 20px;
            color: #888;
            font-size: 14px;
        }
        
        .register-link a {
            color: #667eea;
            text-decoration: none;
            font-weight: 700;
            transition: color 0.3s;
        }
        
        .register-link a:hover {
            color: #5a67d8;
            text-decoration: underline;
        }
        
        .alert {
            border-radius: 12px;
            padding: 12px 15px;
            margin-bottom: 20px;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 10px;
            animation: slideDown 0.3s ease;
        }
        
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .alert-danger {
            background: #fde8e8;
            border: 1px solid #f5c6c6;
            color: #721c24;
        }
        
        .alert-success {
            background: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
        }
        
        .alert-warning {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            color: #856404;
        }
        
        .alert .alert-icon {
            font-size: 20px;
        }
        
        .alert .close-btn {
            margin-left: auto;
            background: none;
            border: none;
            font-size: 20px;
            cursor: pointer;
            color: inherit;
            opacity: 0.7;
        }
        
        .alert .close-btn:hover {
            opacity: 1;
        }
        
        .social-login {
            margin-top: 25px;
            text-align: center;
        }
        
        .social-login .divider {
            display: flex;
            align-items: center;
            color: #aaa;
            font-size: 13px;
            margin-bottom: 15px;
        }
        
        .social-login .divider::before,
        .social-login .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #e0e0e0;
        }
        
        .social-login .divider::before {
            margin-right: 15px;
        }
        
        .social-login .divider::after {
            margin-left: 15px;
        }
        
        .social-buttons {
            display: flex;
            gap: 10px;
            justify-content: center;
        }
        
        .social-btn {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            border: 2px solid #e0e0e0;
            background: white;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }
        
        .social-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .social-btn.facebook:hover {
            border-color: #1877f2;
            color: #1877f2;
        }
        
        .social-btn.google:hover {
            border-color: #ea4335;
            color: #ea4335;
        }
        
        .social-btn.twitter:hover {
            border-color: #1da1f2;
            color: #1da1f2;
        }
        
        .login-footer {
            text-align: center;
            margin-top: 25px;
            color: #aaa;
            font-size: 12px;
        }
        
        /* Responsive */
        @media (max-width: 480px) {
            .login-card {
                padding: 30px 20px;
            }
            
            .login-header h2 {
                font-size: 24px;
            }
            
            .form-options {
                flex-direction: column;
                gap: 10px;
                align-items: flex-start;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <!-- Header -->
            <div class="login-header">
                <div class="logo">🚌</div>
                <h2>Welcome Back!</h2>
                <p>Sign in to continue to your dashboard</p>
            </div>
            
            <!-- Error Messages -->
            <?php if ($error): ?>
                <div class="alert alert-danger" role="alert">
                    <span class="alert-icon">⚠️</span>
                    <?php echo htmlspecialchars($error); ?>
                    <button type="button" class="close-btn" onclick="this.parentElement.remove()">×</button>
                </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success" role="alert">
                    <span class="alert-icon">✅</span>
                    <?php echo htmlspecialchars($success); ?>
                    <button type="button" class="close-btn" onclick="this.parentElement.remove()">×</button>
                </div>
            <?php endif; ?>
            
            <?php if (isset($warning)): ?>
                <div class="alert alert-warning" role="alert">
                    <span class="alert-icon">⚠️</span>
                    <?php echo htmlspecialchars($warning); ?>
                    <button type="button" class="close-btn" onclick="this.parentElement.remove()">×</button>
                </div>
            <?php endif; ?>
            
            <!-- Login Form -->
            <form method="POST" action="" id="loginForm" novalidate>
                <!-- Username/Email -->
                <div class="form-group">
                    <label for="username">Username or Email</label>
                    <div class="input-group">
                        <span class="input-icon"><i class="fas fa-user"></i></span>
                        <input 
                            type="text" 
                            class="form-control" 
                            id="username" 
                            name="username" 
                            value="<?php echo htmlspecialchars($username); ?>"
                            placeholder="Enter your username or email" 
                            required
                            autofocus
                        >
                    </div>
                </div>
                
                <!-- Password -->
                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-group">
                        <span class="input-icon"><i class="fas fa-lock"></i></span>
                        <input 
                            type="password" 
                            class="form-control" 
                            id="password" 
                            name="password" 
                            placeholder="Enter your password" 
                            required
                            minlength="8"
                        >
                        <button type="button" class="toggle-password" id="togglePassword">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>
                
                <!-- Options -->
                <div class="form-options">
                    <label class="remember-me">
                        <input type="checkbox" name="remember" id="remember" <?php echo isset($_POST['remember']) ? 'checked' : ''; ?>>
                        <span>Remember me</span>
                    </label>
                    <a href="forgot-password.php" class="forgot-link">Forgot Password?</a>
                </div>
                
                <!-- Login Button -->
                <button type="submit" class="btn-login" id="loginBtn">
                    <span class="btn-text"><i class="fas fa-sign-in-alt"></i> Sign In</span>
                    <span class="spinner"></span>
                </button>
            </form>
            
            <!-- Register Link -->
            <div class="register-link">
                Don't have an account? <a href="register.php">Create one now</a>
            </div>
            
            <!-- Social Login (Optional) -->
            <div class="social-login">
                <div class="divider">or continue with</div>
                <div class="social-buttons">
                    <button class="social-btn facebook" onclick="alert('Facebook login coming soon!')">
                        <i class="fab fa-facebook-f"></i>
                    </button>
                    <button class="social-btn google" onclick="alert('Google login coming soon!')">
                        <i class="fab fa-google"></i>
                    </button>
                    <button class="social-btn twitter" onclick="alert('Twitter login coming soon!')">
                        <i class="fab fa-twitter"></i>
                    </button>
                </div>
            </div>
            
            <!-- Footer -->
            <div class="login-footer">
                &copy; <?php echo date('Y'); ?> Bus Booking System. All rights reserved.
            </div>
        </div>
    </div>
    
    <script>
        // Toggle password visibility
        document.getElementById('togglePassword').addEventListener('click', function() {
            const password = document.getElementById('password');
            const icon = this.querySelector('i');
            
            if (password.type === 'password') {
                password.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                password.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        });
        
        // Form validation and loading state
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const username = document.getElementById('username').value.trim();
            const password = document.getElementById('password').value;
            const loginBtn = document.getElementById('loginBtn');
            
            // Basic validation
            if (!username || !password) {
                e.preventDefault();
                alert('Please enter both username/email and password.');
                return false;
            }
            
            // Show loading state
            loginBtn.classList.add('loading');
            loginBtn.disabled = true;
            
            // Re-enable after 5 seconds if form doesn't submit (fallback)
            setTimeout(function() {
                loginBtn.classList.remove('loading');
                loginBtn.disabled = false;
            }, 5000);
        });
        
        // Auto-dismiss alerts after 5 seconds
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                setTimeout(function() {
                    alert.style.opacity = '0';
                    alert.style.transition = 'opacity 0.5s';
                    setTimeout(function() {
                        alert.remove();
                    }, 500);
                }, 3000);
            });
        }, 1000);
        
        // Input field focus effects
        document.querySelectorAll('.form-control').forEach(function(input) {
            input.addEventListener('focus', function() {
                this.parentElement.parentElement.querySelector('label').style.color = '#667eea';
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.parentElement.querySelector('label').style.color = '#555';
            });
        });
        
        // Enter key to submit form
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                const form = document.getElementById('loginForm');
                if (form) {
                    form.submit();
                }
            }
        });
    </script>
</body>
</html>