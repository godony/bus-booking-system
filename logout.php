<?php
// Start session
session_start();

// Include database connection
require_once 'config/database.php';

// Get user info before logging out (for logging purposes)
$user_id = $_SESSION['user_id'] ?? null;
$username = $_SESSION['username'] ?? 'Unknown';

// Clear remember me cookies if they exist
if (isset($_COOKIE['remember_token'])) {
    setcookie('remember_token', '', time() - 3600, '/', '', false, true);
    unset($_COOKIE['remember_token']);
}

if (isset($_COOKIE['remember_user'])) {
    setcookie('remember_user', '', time() - 3600, '/', '', false, true);
    unset($_COOKIE['remember_user']);
}

// Clear remember token from database if user is logged in
if ($user_id) {
    try {
        $stmt = $conn->prepare("UPDATE users SET remember_token = NULL WHERE id = ?");
        $stmt->execute([$user_id]);
    } catch (PDOException $e) {
        // Token clearing failed, but we continue with logout
    }
}

// Log the logout activity
if ($user_id) {
    try {
        $stmt = $conn->prepare("
            INSERT INTO audit_logs (user_id, action, table_name, record_id, ip_address, user_agent) 
            VALUES (?, 'logout', 'users', ?, ?, ?)
        ");
        $stmt->execute([
            $user_id,
            $user_id,
            $_SERVER['REMOTE_ADDR'] ?? 'unknown',
            $_SERVER['HTTP_USER_AGENT'] ?? 'unknown'
        ]);
    } catch (PDOException $e) {
        // Logging failed, but we continue with logout
    }
}

// Clear all session variables
$_SESSION = array();

// Destroy the session cookie
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

// Destroy the session
session_destroy();

// Determine if we should redirect immediately or show a message
$redirect_immediate = isset($_GET['redirect']) && $_GET['redirect'] === 'false';

if ($redirect_immediate) {
    header('Location: login.php?logout=success');
    exit();
}

// Show logout confirmation page
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logging Out - Bus Booking System</title>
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
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .logout-container {
            width: 100%;
            max-width: 450px;
            padding: 20px;
        }
        
        .logout-card {
            background: white;
            border-radius: 20px;
            padding: 45px 40px 40px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            text-align: center;
            animation: fadeIn 0.5s ease;
        }
        
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: scale(0.9);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        .logout-icon {
            font-size: 72px;
            color: #667eea;
            margin-bottom: 20px;
            animation: spin 3s linear infinite;
        }
        
        .logout-icon .fa-sign-out-alt {
            animation: none;
        }
        
        .logout-card h2 {
            color: #333;
            font-weight: 700;
            font-size: 28px;
            margin-bottom: 10px;
        }
        
        .logout-card p {
            color: #888;
            font-size: 16px;
            margin-bottom: 25px;
        }
        
        .logout-card .user-info {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 15px;
            margin-bottom: 25px;
        }
        
        .logout-card .user-info .avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 20px;
            margin-bottom: 10px;
        }
        
        .logout-card .user-info .username {
            font-weight: 600;
            color: #333;
            font-size: 18px;
        }
        
        .logout-card .user-info .email {
            color: #888;
            font-size: 14px;
        }
        
        .btn-group {
            display: flex;
            gap: 10px;
            justify-content: center;
        }
        
        .btn-logout {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 12px 35px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 16px;
            transition: all 0.3s;
            cursor: pointer;
        }
        
        .btn-logout:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
            color: white;
        }
        
        .btn-cancel {
            background: #e0e0e0;
            color: #666;
            border: none;
            padding: 12px 35px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 16px;
            transition: all 0.3s;
            text-decoration: none;
        }
        
        .btn-cancel:hover {
            background: #d0d0d0;
            color: #333;
        }
        
        .auto-redirect {
            margin-top: 20px;
            color: #aaa;
            font-size: 14px;
        }
        
        .auto-redirect .countdown {
            font-weight: 700;
            color: #667eea;
            font-size: 18px;
        }
        
        .progress-bar-container {
            width: 100%;
            height: 4px;
            background: #e0e0e0;
            border-radius: 2px;
            margin-top: 15px;
            overflow: hidden;
        }
        
        .progress-bar-container .progress-bar {
            height: 100%;
            background: linear-gradient(90deg, #667eea, #764ba2);
            border-radius: 2px;
            width: 100%;
            animation: progress 5s linear forwards;
        }
        
        @keyframes progress {
            from { width: 100%; }
            to { width: 0%; }
        }
        
        .success-animation {
            margin-bottom: 20px;
        }
        
        .checkmark-circle {
            width: 80px;
            height: 80px;
            position: relative;
            display: inline-block;
            vertical-align: top;
        }
        
        .checkmark-circle .background {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: #28a745;
            position: absolute;
            opacity: 0.1;
        }
        
        .checkmark-circle .checkmark {
            border-radius: 50%;
            display: block;
            stroke-width: 2;
            stroke: #28a745;
            stroke-miterlimit: 10;
            box-shadow: inset 0px 0px 0px #28a745;
            animation: fill .4s ease-in-out .4s forwards, scale .3s ease-in-out .9s both;
        }
        
        .checkmark-circle .checkmark .checkmark__circle {
            stroke-dasharray: 166;
            stroke-dashoffset: 166;
            stroke-width: 2;
            stroke-miterlimit: 10;
            stroke: #28a745;
            fill: none;
            animation: stroke .6s cubic-bezier(0.65, 0, 0.45, 1) forwards;
        }
        
        .checkmark-circle .checkmark .checkmark__check {
            transform-origin: 50% 50%;
            stroke-dasharray: 48;
            stroke-dashoffset: 48;
            animation: stroke .3s cubic-bezier(0.65, 0, 0.45, 1) .8s forwards;
        }
        
        @keyframes stroke {
            100% { stroke-dashoffset: 0; }
        }
        
        @keyframes scale {
            0%, 100% { transform: none; }
            50% { transform: scale3d(1.1, 1.1, 1); }
        }
        
        @keyframes fill {
            100% { box-shadow: inset 0px 0px 0px 30px #28a745; }
        }
        
        @media (max-width: 480px) {
            .logout-card {
                padding: 30px 20px;
            }
            
            .logout-card h2 {
                font-size: 22px;
            }
            
            .btn-group {
                flex-direction: column;
            }
            
            .btn-logout, .btn-cancel {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="logout-container">
        <div class="logout-card">
            <!-- Success Animation -->
            <div class="success-animation">
                <div class="checkmark-circle">
                    <div class="background"></div>
                    <svg class="checkmark" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 52 52">
                        <circle class="checkmark__circle" cx="26" cy="26" r="25" fill="none"/>
                        <path class="checkmark__check" fill="none" d="M14.1 27.2l7.1 7.2 16.7-16.8"/>
                    </svg>
                </div>
            </div>
            
            <h2>Goodbye!</h2>
            <p>You have been successfully logged out of your account.</p>
            
            <div class="user-info">
                <div class="avatar">
                    <?php echo strtoupper(substr($username, 0, 1)); ?>
                </div>
                <div class="username"><?php echo htmlspecialchars($username); ?></div>
                <div class="email">See you soon!</div>
            </div>
            
            <div class="btn-group">
                <a href="login.php" class="btn-logout">
                    <i class="fas fa-sign-in-alt"></i> Login Again
                </a>
                <a href="index.php" class="btn-cancel">
                    <i class="fas fa-home"></i> Home
                </a>
            </div>
            
            <div class="auto-redirect">
                Redirecting to login page in <span class="countdown" id="countdown">5</span> seconds
            </div>
            
            <div class="progress-bar-container">
                <div class="progress-bar"></div>
            </div>
        </div>
    </div>
    
    <script>
        // Auto-redirect countdown
        let seconds = 5;
        const countdownElement = document.getElementById('countdown');
        
        const countdownInterval = setInterval(function() {
            seconds--;
            countdownElement.textContent = seconds;
            
            if (seconds <= 0) {
                clearInterval(countdownInterval);
                window.location.href = 'login.php?logout=success';
            }
        }, 1000);
        
        // Prevent back button from showing cached page
        window.history.pushState(null, null, window.location.href);
        window.addEventListener('popstate', function() {
            window.history.pushState(null, null, window.location.href);
        });
    </script>
</body>
</html>