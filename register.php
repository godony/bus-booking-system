<?php
// Start session
session_start();

// Include database connection from config file
require_once 'config/database.php';

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit();
}

$error = '';
$success = '';
$formData = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $formData = [
        'full_name' => trim($_POST['full_name'] ?? ''),
        'username' => trim($_POST['username'] ?? ''),
        'email' => trim($_POST['email'] ?? ''),
        'phone' => trim($_POST['phone'] ?? ''),
        'password' => $_POST['password'] ?? '',
        'confirm_password' => $_POST['confirm_password'] ?? '',
        'role' => $_POST['role'] ?? 'customer'
    ];
    
    // Validation
    $errors = [];
    
    // Validate full name
    if (empty($formData['full_name'])) {
        $errors[] = 'Full name is required.';
    } elseif (strlen($formData['full_name']) < 3) {
        $errors[] = 'Full name must be at least 3 characters.';
    }
    
    // Validate username
    if (empty($formData['username'])) {
        $errors[] = 'Username is required.';
    } elseif (strlen($formData['username']) < 3) {
        $errors[] = 'Username must be at least 3 characters.';
    } elseif (!preg_match('/^[a-zA-Z0-9_]+$/', $formData['username'])) {
        $errors[] = 'Username can only contain letters, numbers, and underscores.';
    }
    
    // Validate email
    if (empty($formData['email'])) {
        $errors[] = 'Email is required.';
    } elseif (!filter_var($formData['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }
    
    // Validate phone (optional)
    if (!empty($formData['phone']) && !preg_match('/^[0-9+\-\s()]+$/', $formData['phone'])) {
        $errors[] = 'Please enter a valid phone number.';
    }
    
    // Validate password
    if (empty($formData['password'])) {
        $errors[] = 'Password is required.';
    } elseif (strlen($formData['password']) < 8) {
        $errors[] = 'Password must be at least 8 characters.';
    } elseif (!preg_match('/[A-Z]/', $formData['password'])) {
        $errors[] = 'Password must contain at least one uppercase letter.';
    } elseif (!preg_match('/[a-z]/', $formData['password'])) {
        $errors[] = 'Password must contain at least one lowercase letter.';
    } elseif (!preg_match('/[0-9]/', $formData['password'])) {
        $errors[] = 'Password must contain at least one number.';
    }
    
    // Validate confirm password
    if ($formData['password'] !== $formData['confirm_password']) {
        $errors[] = 'Passwords do not match.';
    }
    
    // Validate role
    if (!in_array($formData['role'], ['admin', 'agent', 'customer'])) {
        $errors[] = 'Invalid role selected.';
    }
    
    // Check if no validation errors
    if (empty($errors)) {
        try {
            // Check if username already exists
            $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
            $stmt->execute([$formData['username']]);
            if ($stmt->rowCount() > 0) {
                $errors[] = 'Username already taken. Please choose another.';
            }
            
            // Check if email already exists
            $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$formData['email']]);
            if ($stmt->rowCount() > 0) {
                $errors[] = 'Email already registered. Please use another email or login.';
            }
            
            // If still no errors, insert new user
            if (empty($errors)) {
                // Hash password
                $password_hash = password_hash($formData['password'], PASSWORD_DEFAULT);
                
                // Insert user
                $stmt = $conn->prepare("
                    INSERT INTO users (
                        username, 
                        email, 
                        password_hash, 
                        full_name, 
                        phone, 
                        role, 
                        status, 
                        email_verified,
                        membership_level,
                        loyalty_points,
                        created_at
                    ) VALUES (?, ?, ?, ?, ?, ?, 'active', FALSE, 'bronze', 0, NOW())
                ");
                
                $stmt->execute([
                    $formData['username'],
                    $formData['email'],
                    $password_hash,
                    $formData['full_name'],
                    $formData['phone'],
                    $formData['role']
                ]);
                
                $success = 'Registration successful! Redirecting to login...';
                $formData = [];
                
                // Redirect to login after 2 seconds
                header("Refresh: 2; url=login.php");
            }
        } catch (PDOException $e) {
            $errors[] = 'Database error: ' . $e->getMessage();
        }
    }
    
    // Set error message
    if (!empty($errors)) {
        $error = implode('<br>', $errors);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Bus Booking System</title>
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
        
        .register-container {
            width: 100%;
            max-width: 520px;
        }
        
        .register-card {
            background: white;
            border-radius: 20px;
            padding: 40px 35px;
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
        
        .register-header {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .register-header .logo {
            font-size: 48px;
            margin-bottom: 10px;
        }
        
        .register-header h2 {
            color: #333;
            font-weight: 700;
            font-size: 28px;
            margin-bottom: 5px;
        }
        
        .register-header p {
            color: #888;
            font-size: 14px;
            margin: 0;
        }
        
        .form-group {
            margin-bottom: 18px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 6px;
            color: #555;
            font-weight: 600;
            font-size: 14px;
        }
        
        .form-group .form-control {
            width: 100%;
            padding: 10px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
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
        
        .input-group {
            position: relative;
        }
        
        .input-group .input-icon {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #aaa;
            z-index: 10;
        }
        
        .input-group .form-control {
            padding-left: 40px;
        }
        
        .toggle-password {
            position: absolute;
            right: 12px;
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
        
        .requirements {
            font-size: 12px;
            color: #666;
            margin-top: 5px;
        }
        
        .requirements ul {
            padding-left: 20px;
            margin-bottom: 0;
            list-style: none;
        }
        
        .requirements ul li {
            margin-bottom: 2px;
            padding-left: 20px;
            position: relative;
        }
        
        .requirements ul li::before {
            content: '✗';
            position: absolute;
            left: 0;
            color: #dc3545;
        }
        
        .requirements ul li.valid::before {
            content: '✓';
            color: #28a745;
        }
        
        .requirements ul li.invalid::before {
            content: '✗';
            color: #dc3545;
        }
        
        .password-strength {
            height: 4px;
            margin-top: 8px;
            border-radius: 2px;
            transition: all 0.3s;
            background: #e0e0e0;
        }
        
        .password-strength.weak {
            background: #dc3545;
            width: 25%;
        }
        
        .password-strength.medium {
            background: #ffc107;
            width: 50%;
        }
        
        .password-strength.strong {
            background: #28a745;
            width: 75%;
        }
        
        .password-strength.very-strong {
            background: #17a2b8;
            width: 100%;
        }
        
        .btn-register {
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
        }
        
        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
        }
        
        .btn-register:active {
            transform: translateY(0);
        }
        
        .btn-register:disabled {
            opacity: 0.7;
            cursor: not-allowed;
            transform: none;
        }
        
        .login-link {
            text-align: center;
            margin-top: 20px;
            color: #888;
            font-size: 14px;
        }
        
        .login-link a {
            color: #667eea;
            text-decoration: none;
            font-weight: 700;
            transition: color 0.3s;
        }
        
        .login-link a:hover {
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
        
        .form-text {
            font-size: 12px;
            color: #888;
            margin-top: 4px;
        }
        
        .role-select {
            cursor: pointer;
        }
        
        @media (max-width: 480px) {
            .register-card {
                padding: 30px 20px;
            }
            
            .register-header h2 {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>
    <div class="register-container">
        <div class="register-card">
            <!-- Header -->
            <div class="register-header">
                <div class="logo">🚌</div>
                <h2>Create Account</h2>
                <p>Join us and start booking your bus tickets</p>
            </div>
            
            <!-- Error Messages -->
            <?php if ($error): ?>
                <div class="alert alert-danger" role="alert">
                    <span>⚠️</span>
                    <?php echo $error; ?>
                    <button type="button" class="close-btn" onclick="this.parentElement.remove()">×</button>
                </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success" role="alert">
                    <span>✅</span>
                    <?php echo $success; ?>
                    <button type="button" class="close-btn" onclick="this.parentElement.remove()">×</button>
                </div>
            <?php endif; ?>
            
            <!-- Registration Form -->
            <form method="POST" action="" id="registerForm" novalidate>
                <!-- Full Name -->
                <div class="form-group">
                    <label for="full_name">Full Name <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-icon"><i class="fas fa-user"></i></span>
                        <input 
                            type="text" 
                            class="form-control" 
                            id="full_name" 
                            name="full_name" 
                            value="<?php echo htmlspecialchars($formData['full_name'] ?? ''); ?>"
                            placeholder="Enter your full name" 
                            required
                            autofocus
                        >
                    </div>
                </div>
                
                <!-- Username -->
                <div class="form-group">
                    <label for="username">Username <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-icon"><i class="fas fa-user-tag"></i></span>
                        <input 
                            type="text" 
                            class="form-control" 
                            id="username" 
                            name="username" 
                            value="<?php echo htmlspecialchars($formData['username'] ?? ''); ?>"
                            placeholder="Choose a username" 
                            required
                        >
                    </div>
                    <small class="form-text">Only letters, numbers, and underscores allowed.</small>
                </div>
                
                <!-- Email -->
                <div class="form-group">
                    <label for="email">Email Address <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-icon"><i class="fas fa-envelope"></i></span>
                        <input 
                            type="email" 
                            class="form-control" 
                            id="email" 
                            name="email" 
                            value="<?php echo htmlspecialchars($formData['email'] ?? ''); ?>"
                            placeholder="Enter your email address" 
                            required
                        >
                    </div>
                </div>
                
                <!-- Phone -->
                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <div class="input-group">
                        <span class="input-icon"><i class="fas fa-phone"></i></span>
                        <input 
                            type="tel" 
                            class="form-control" 
                            id="phone" 
                            name="phone" 
                            value="<?php echo htmlspecialchars($formData['phone'] ?? ''); ?>"
                            placeholder="Enter your phone number (optional)"
                        >
                    </div>
                </div>
                
                <!-- Role -->
                <div class="form-group">
                    <label for="role">Register as <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-icon"><i class="fas fa-user-cog"></i></span>
                        <select class="form-control role-select" id="role" name="role" required>
                            <option value="customer" <?php echo ($formData['role'] ?? '') === 'customer' ? 'selected' : ''; ?>>Customer</option>
                            <option value="agent" <?php echo ($formData['role'] ?? '') === 'agent' ? 'selected' : ''; ?>>Agent</option>
                            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                            <option value="admin" <?php echo ($formData['role'] ?? '') === 'admin' ? 'selected' : ''; ?>>Admin</option>
                            <?php endif; ?>
                        </select>
                    </div>
                    <small class="form-text">Choose your account type. Admin registration is restricted.</small>
                </div>
                
                <!-- Password -->
                <div class="form-group">
                    <label for="password">Password <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-icon"><i class="fas fa-lock"></i></span>
                        <input 
                            type="password" 
                            class="form-control" 
                            id="password" 
                            name="password" 
                            placeholder="Create a password (min 8 characters)" 
                            required
                            minlength="8"
                        >
                        <button type="button" class="toggle-password" id="togglePassword">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    
                    <!-- Password Strength -->
                    <div class="password-strength" id="passwordStrength"></div>
                    
                    <!-- Requirements -->
                    <div class="requirements">
                        <ul>
                            <li id="lengthReq" class="invalid">At least 8 characters</li>
                            <li id="upperReq" class="invalid">At least one uppercase letter</li>
                            <li id="lowerReq" class="invalid">At least one lowercase letter</li>
                            <li id="numberReq" class="invalid">At least one number</li>
                        </ul>
                    </div>
                </div>
                
                <!-- Confirm Password -->
                <div class="form-group">
                    <label for="confirm_password">Confirm Password <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-icon"><i class="fas fa-check-circle"></i></span>
                        <input 
                            type="password" 
                            class="form-control" 
                            id="confirm_password" 
                            name="confirm_password" 
                            placeholder="Confirm your password" 
                            required
                        >
                    </div>
                </div>
                
                <!-- Register Button -->
                <button type="submit" class="btn-register" id="registerBtn">
                    <i class="fas fa-user-plus"></i> Create Account
                </button>
            </form>
            
            <!-- Login Link -->
            <div class="login-link">
                Already have an account? <a href="login.php">Login here</a>
            </div>
            
            <!-- Footer -->
            <div style="text-align: center; margin-top: 20px; color: #aaa; font-size: 12px;">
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
        
        // Password strength checker
        document.getElementById('password').addEventListener('input', function() {
            const password = this.value;
            const strength = document.getElementById('passwordStrength');
            
            // Check requirements
            const length = password.length >= 8;
            const upper = /[A-Z]/.test(password);
            const lower = /[a-z]/.test(password);
            const number = /[0-9]/.test(password);
            
            // Update requirement list
            document.getElementById('lengthReq').className = length ? 'valid' : 'invalid';
            document.getElementById('upperReq').className = upper ? 'valid' : 'invalid';
            document.getElementById('lowerReq').className = lower ? 'valid' : 'invalid';
            document.getElementById('numberReq').className = number ? 'valid' : 'invalid';
            
            // Update strength meter
            const satisfied = [length, upper, lower, number].filter(Boolean).length;
            
            strength.className = 'password-strength';
            if (password.length === 0) {
                strength.style.width = '0';
                strength.style.background = '#e0e0e0';
            } else if (satisfied <= 1) {
                strength.classList.add('weak');
            } else if (satisfied <= 2) {
                strength.classList.add('medium');
            } else if (satisfied <= 3) {
                strength.classList.add('strong');
            } else {
                strength.classList.add('very-strong');
            }
        });
        
        // Confirm password validation
        document.getElementById('confirm_password').addEventListener('input', function() {
            const password = document.getElementById('password').value;
            const confirm = this.value;
            
            if (confirm.length > 0 && password !== confirm) {
                this.classList.add('error');
                this.classList.remove('success');
            } else if (confirm.length > 0 && password === confirm) {
                this.classList.remove('error');
                this.classList.add('success');
            } else {
                this.classList.remove('error');
                this.classList.remove('success');
            }
        });
        
        // Form validation
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            const password = document.getElementById('password').value;
            const confirm = document.getElementById('confirm_password').value;
            
            // Check if passwords match
            if (password !== confirm) {
                e.preventDefault();
                alert('Passwords do not match!');
                document.getElementById('confirm_password').focus();
                return false;
            }
            
            // Check password strength
            const length = password.length >= 8;
            const upper = /[A-Z]/.test(password);
            const lower = /[a-z]/.test(password);
            const number = /[0-9]/.test(password);
            
            if (!length || !upper || !lower || !number) {
                e.preventDefault();
                alert('Please ensure your password meets all requirements.');
                document.getElementById('password').focus();
                return false;
            }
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
    </script>
</body>
</html>