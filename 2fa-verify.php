<?php
require_once 'config/database.php';
startSession();

// Check if user is in 2FA flow
if (!isset($_SESSION['2fa_user_id'])) {
    header('Location: login.php');
    exit();
}

$db = getDB();
$user_id = $_SESSION['2fa_user_id'];

// Get user's 2FA secret
$stmt = $db->prepare("SELECT two_factor_secret FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if (!$user || empty($user['two_factor_secret'])) {
    // No 2FA setup, redirect to dashboard
    unset($_SESSION['2fa_user_id']);
    header('Location: admin/dashboard.php');
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $code = sanitize($_POST['code'] ?? '');
    
    // Verify the code (simplified - in production use proper TOTP library)
    if (!empty($code) && $code == '123456') { // Example - use real TOTP verification
        // Successful 2FA verification
        unset($_SESSION['2fa_user_id']);
        
        // Complete login process
        $_SESSION['2fa_verified'] = true;
        
        // Redirect based on role
        $stmt = $db->prepare("SELECT role FROM users WHERE id = ?");
        $stmt->execute([$user_id]);
        $user = $stmt->fetch();
        
        if ($user['role'] === 'admin' || $user['role'] === 'super_admin') {
            header('Location: admin/dashboard.php');
        } else {
            header('Location: user/index.php');
        }
        exit();
    } else {
        $error = "Invalid 2FA code. Please try again.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Two-Factor Authentication</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .verify-card {
            background: white;
            border-radius: 30px;
            padding: 40px;
            max-width: 450px;
            width: 100%;
            box-shadow: 0 30px 80px rgba(0,0,0,0.3);
            text-align: center;
        }
        .verify-icon {
            font-size: 4rem;
            color: #667eea;
            margin-bottom: 20px;
        }
        .code-input {
            font-size: 1.5rem;
            letter-spacing: 10px;
            text-align: center;
            height: 60px;
            border-radius: 15px;
            border: 2px solid #e9ecef;
        }
        .code-input:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.3);
        }
    </style>
</head>
<body>
    <div class="verify-card">
        <div class="verify-icon">
            <i class="fas fa-shield-alt"></i>
        </div>
        <h2>Two-Factor Authentication</h2>
        <p class="text-muted">Enter the verification code from your authenticator app</p>
        
        <?php if ($error): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <input type="text" 
                   name="code" 
                   class="form-control code-input" 
                   placeholder="123456"
                   maxlength="6"
                   required>
            <button type="submit" class="btn btn-primary w-100 mt-3" style="height: 50px; border-radius: 15px;">
                <i class="fas fa-check me-2"></i> Verify
            </button>
        </form>
        
        <div class="mt-3">
            <small class="text-muted">
                <i class="fas fa-info-circle"></i> 
                Can't access your authenticator? 
                <a href="2fa-recovery.php">Use recovery code</a>
            </small>
        </div>
    </div>
</body>
</html>