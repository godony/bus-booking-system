<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Include database connection
require_once 'config/database.php';

$user_id = $_SESSION['user_id'];
$success_message = '';
$error_message = '';
$profile_image = '';

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'update_profile') {
        // Get form data
        $full_name = trim($_POST['full_name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $email = trim($_POST['email'] ?? '');
        
        // Validate
        $errors = [];
        
        if (empty($full_name)) {
            $errors[] = 'Full name is required.';
        } elseif (strlen($full_name) < 3) {
            $errors[] = 'Full name must be at least 3 characters.';
        }
        
        if (empty($email)) {
            $errors[] = 'Email is required.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please enter a valid email address.';
        }
        
        if (empty($errors)) {
            try {
                // Check if email already exists for another user
                $stmt = $conn->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
                $stmt->execute([$email, $user_id]);
                if ($stmt->rowCount() > 0) {
                    $errors[] = 'Email already in use by another account.';
                } else {
                    // Update user profile
                    $stmt = $conn->prepare("
                        UPDATE users 
                        SET full_name = ?, phone = ?, email = ?
                        WHERE id = ?
                    ");
                    $stmt->execute([$full_name, $phone, $email, $user_id]);
                    
                    // Update session variables
                    $_SESSION['full_name'] = $full_name;
                    $_SESSION['email'] = $email;
                    
                    $success_message = 'Profile updated successfully!';
                }
            } catch (PDOException $e) {
                $error_message = 'Database error: ' . $e->getMessage();
            }
        } else {
            $error_message = implode('<br>', $errors);
        }
    } elseif ($action === 'change_password') {
        // Change password
        $current_password = $_POST['current_password'] ?? '';
        $new_password = $_POST['new_password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';
        
        $errors = [];
        
        if (empty($current_password)) {
            $errors[] = 'Current password is required.';
        }
        
        if (empty($new_password)) {
            $errors[] = 'New password is required.';
        } elseif (strlen($new_password) < 8) {
            $errors[] = 'New password must be at least 8 characters.';
        } elseif (!preg_match('/[A-Z]/', $new_password)) {
            $errors[] = 'New password must contain at least one uppercase letter.';
        } elseif (!preg_match('/[a-z]/', $new_password)) {
            $errors[] = 'New password must contain at least one lowercase letter.';
        } elseif (!preg_match('/[0-9]/', $new_password)) {
            $errors[] = 'New password must contain at least one number.';
        }
        
        if ($new_password !== $confirm_password) {
            $errors[] = 'New passwords do not match.';
        }
        
        if (empty($errors)) {
            try {
                // Verify current password
                $stmt = $conn->prepare("SELECT password_hash FROM users WHERE id = ?");
                $stmt->execute([$user_id]);
                $user = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if ($user && password_verify($current_password, $user['password_hash'])) {
                    // Update password
                    $new_hash = password_hash($new_password, PASSWORD_DEFAULT);
                    $stmt = $conn->prepare("UPDATE users SET password_hash = ? WHERE id = ?");
                    $stmt->execute([$new_hash, $user_id]);
                    
                    $success_message = 'Password changed successfully!';
                } else {
                    $error_message = 'Current password is incorrect.';
                }
            } catch (PDOException $e) {
                $error_message = 'Database error: ' . $e->getMessage();
            }
        } else {
            $error_message = implode('<br>', $errors);
        }
    } elseif ($action === 'upload_image') {
        // Handle profile image upload
        if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === UPLOAD_ERR_OK) {
            $file = $_FILES['profile_image'];
            $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            $max_size = 5 * 1024 * 1024; // 5MB
            
            if (!in_array($file['type'], $allowed_types)) {
                $error_message = 'Please upload a valid image (JPEG, PNG, GIF, or WEBP).';
            } elseif ($file['size'] > $max_size) {
                $error_message = 'Image size must be less than 5MB.';
            } else {
                // Create uploads directory if it doesn't exist
                $upload_dir = 'uploads/profile/';
                if (!file_exists($upload_dir)) {
                    mkdir($upload_dir, 0777, true);
                }
                
                // Generate unique filename
                $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
                $filename = 'profile_' . $user_id . '_' . time() . '.' . $extension;
                $filepath = $upload_dir . $filename;
                
                if (move_uploaded_file($file['tmp_name'], $filepath)) {
                    // Update database with image path
                    $stmt = $conn->prepare("UPDATE users SET profile_image = ? WHERE id = ?");
                    $stmt->execute([$filepath, $user_id]);
                    
                    $success_message = 'Profile image updated successfully!';
                } else {
                    $error_message = 'Failed to upload image.';
                }
            }
        } else {
            $error_message = 'Please select an image to upload.';
        }
    }
}

// Get user data
try {
    $stmt = $conn->prepare("
        SELECT id, username, email, full_name, phone, role, status, 
               email_verified, loyalty_points, membership_level, 
               last_login, created_at, profile_image
        FROM users 
        WHERE id = ?
    ");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$user) {
        header('Location: logout.php');
        exit();
    }
    
    // Set profile image
    $profile_image = !empty($user['profile_image']) && file_exists($user['profile_image']) 
                    ? $user['profile_image'] 
                    : 'assets/default-avatar.png';
    
    // Get booking stats for the user
    $stmt = $conn->prepare("
        SELECT 
            COUNT(*) as total_bookings,
            SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed_bookings,
            SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END) as cancelled_bookings,
            SUM(total_amount) as total_spent
        FROM bookings 
        WHERE user_id = ?
    ");
    $stmt->execute([$user_id]);
    $booking_stats = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$booking_stats) {
        $booking_stats = [
            'total_bookings' => 0,
            'completed_bookings' => 0,
            'cancelled_bookings' => 0,
            'total_spent' => 0
        ];
    }
    
} catch (PDOException $e) {
    $error_message = 'Database error: ' . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - Bus Booking System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f2f5;
            min-height: 100vh;
        }
        
        /* Navbar */
        .navbar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 12px 0;
            box-shadow: 0 2px 20px rgba(0,0,0,0.1);
        }
        
        .navbar .navbar-brand {
            color: white !important;
            font-weight: 700;
            font-size: 22px;
        }
        
        .navbar .navbar-brand i {
            margin-right: 10px;
        }
        
        .navbar .nav-link {
            color: rgba(255,255,255,0.8) !important;
            transition: all 0.3s;
            font-weight: 500;
        }
        
        .navbar .nav-link:hover {
            color: white !important;
        }
        
        .navbar .nav-link.active {
            color: white !important;
        }
        
        /* Main Content */
        .main-content {
            padding: 30px 0 60px;
        }
        
        .profile-header {
            background: white;
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        
        .profile-avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #667eea;
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.3);
        }
        
        .profile-avatar-placeholder {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 48px;
            color: white;
            border: 4px solid #667eea;
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.3);
        }
        
        .profile-name {
            font-size: 28px;
            font-weight: 700;
            color: #333;
            margin-bottom: 5px;
        }
        
        .profile-username {
            color: #888;
            font-size: 16px;
        }
        
        .membership-badge {
            display: inline-block;
            padding: 4px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .membership-badge.bronze {
            background: #cd7f32;
            color: white;
        }
        
        .membership-badge.silver {
            background: #c0c0c0;
            color: #333;
        }
        
        .membership-badge.gold {
            background: #ffd700;
            color: #333;
        }
        
        .membership-badge.platinum {
            background: #e5e4e2;
            color: #333;
        }
        
        .status-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .status-badge.active {
            background: #e8f5e9;
            color: #28a745;
        }
        
        .status-badge.inactive {
            background: #fff3e0;
            color: #ff9800;
        }
        
        .status-badge.suspended {
            background: #fde8e8;
            color: #dc3545;
        }
        
        /* Profile Cards */
        .profile-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            border: none;
            margin-bottom: 25px;
        }
        
        .profile-card .card-title {
            font-weight: 700;
            color: #333;
            font-size: 18px;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #f0f2f5;
        }
        
        .profile-card .card-title i {
            color: #667eea;
            margin-right: 10px;
        }
        
        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #f0f2f5;
        }
        
        .info-row:last-child {
            border-bottom: none;
        }
        
        .info-row .label {
            color: #888;
            font-weight: 500;
        }
        
        .info-row .value {
            color: #333;
            font-weight: 600;
        }
        
        /* Form Styles */
        .form-control {
            border-radius: 10px;
            padding: 10px 15px;
            border: 2px solid #e0e0e0;
            transition: all 0.3s;
        }
        
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.15);
        }
        
        .form-label {
            font-weight: 600;
            color: #555;
        }
        
        .btn-primary {
            background: #667eea;
            border: none;
            padding: 10px 25px;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .btn-primary:hover {
            background: #5a67d8;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
        }
        
        .btn-success {
            background: #28a745;
            border: none;
            padding: 10px 25px;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .btn-success:hover {
            background: #218838;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3);
        }
        
        .btn-outline-primary {
            border-color: #667eea;
            color: #667eea;
        }
        
        .btn-outline-primary:hover {
            background: #667eea;
            color: white;
        }
        
        /* Stats */
        .stat-box {
            text-align: center;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 10px;
        }
        
        .stat-box .stat-number {
            font-size: 24px;
            font-weight: 700;
            color: #667eea;
        }
        
        .stat-box .stat-label {
            color: #888;
            font-size: 13px;
            margin: 0;
        }
        
        /* Upload button */
        .upload-btn-wrapper {
            position: relative;
            overflow: hidden;
            display: inline-block;
        }
        
        .upload-btn-wrapper input[type=file] {
            position: absolute;
            left: 0;
            top: 0;
            opacity: 0;
            width: 100%;
            height: 100%;
            cursor: pointer;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .profile-avatar, .profile-avatar-placeholder {
                width: 80px;
                height: 80px;
                font-size: 32px;
            }
            
            .profile-name {
                font-size: 22px;
            }
            
            .info-row {
                flex-direction: column;
                gap: 5px;
            }
            
            .stat-box {
                margin-bottom: 10px;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php">
                <i class="fas fa-bus"></i> Bus Booking
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="dashboard.php">
                            <i class="fas fa-home"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            <i class="fas fa-bus"></i> Book Trip
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            <i class="fas fa-ticket-alt"></i> My Bookings
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="profile.php">
                            <i class="fas fa-user"></i> Profile
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    
    <!-- Main Content -->
    <div class="main-content">
        <div class="container">
            <!-- Success/Error Messages -->
            <?php if ($success_message): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle"></i> <?php echo $success_message; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            
            <?php if ($error_message): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $error_message; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            
            <!-- Profile Header -->
            <div class="profile-header">
                <div class="row align-items-center">
                    <div class="col-md-3 text-center text-md-start">
                        <?php if (!empty($user['profile_image']) && file_exists($user['profile_image'])): ?>
                            <img src="<?php echo htmlspecialchars($user['profile_image']); ?>" 
                                 alt="Profile" class="profile-avatar">
                        <?php else: ?>
                            <div class="profile-avatar-placeholder">
                                <?php echo strtoupper(substr($user['full_name'] ?? 'U', 0, 1)); ?>
                            </div>
                        <?php endif; ?>
                        
                        <div class="mt-3">
                            <form method="POST" enctype="multipart/form-data" action="">
                                <input type="hidden" name="action" value="upload_image">
                                <div class="upload-btn-wrapper">
                                    <button class="btn btn-outline-primary btn-sm">
                                        <i class="fas fa-camera"></i> Change Photo
                                    </button>
                                    <input type="file" name="profile_image" accept="image/*" onchange="this.form.submit()">
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="col-md-6 text-center text-md-start">
                        <h1 class="profile-name"><?php echo htmlspecialchars($user['full_name'] ?? 'User'); ?></h1>
                        <p class="profile-username">
                            <i class="fas fa-user-tag"></i> @<?php echo htmlspecialchars($user['username'] ?? ''); ?>
                        </p>
                        <div class="mt-2">
                            <span class="membership-badge <?php echo $user['membership_level'] ?? 'bronze'; ?>">
                                <?php echo ucfirst($user['membership_level'] ?? 'Bronze'); ?>
                            </span>
                            <span class="status-badge <?php echo $user['status'] ?? 'active'; ?>">
                                <?php echo ucfirst($user['status'] ?? 'Active'); ?>
                            </span>
                            <?php if ($user['email_verified']): ?>
                                <span class="badge bg-success">
                                    <i class="fas fa-check-circle"></i> Verified
                                </span>
                            <?php else: ?>
                                <span class="badge bg-warning text-dark">
                                    <i class="fas fa-exclamation-circle"></i> Unverified
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="row">
                            <div class="col-6">
                                <div class="stat-box">
                                    <div class="stat-number"><?php echo $booking_stats['total_bookings'] ?? 0; ?></div>
                                    <p class="stat-label">Bookings</p>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="stat-box">
                                    <div class="stat-number">$<?php echo number_format($booking_stats['total_spent'] ?? 0, 2); ?></div>
                                    <p class="stat-label">Total Spent</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <!-- Left Column - Profile Info -->
                <div class="col-lg-4">
                    <!-- Profile Information -->
                    <div class="profile-card">
                        <h5 class="card-title">
                            <i class="fas fa-info-circle"></i> Personal Information
                        </h5>
                        
                        <div class="info-row">
                            <span class="label">Full Name</span>
                            <span class="value"><?php echo htmlspecialchars($user['full_name'] ?? 'N/A'); ?></span>
                        </div>
                        <div class="info-row">
                            <span class="label">Username</span>
                            <span class="value">@<?php echo htmlspecialchars($user['username'] ?? 'N/A'); ?></span>
                        </div>
                        <div class="info-row">
                            <span class="label">Email</span>
                            <span class="value"><?php echo htmlspecialchars($user['email'] ?? 'N/A'); ?></span>
                        </div>
                        <div class="info-row">
                            <span class="label">Phone</span>
                            <span class="value"><?php echo !empty($user['phone']) ? htmlspecialchars($user['phone']) : 'Not set'; ?></span>
                        </div>
                        <div class="info-row">
                            <span class="label">Role</span>
                            <span class="value">
                                <span class="badge bg-primary"><?php echo ucfirst($user['role'] ?? 'Customer'); ?></span>
                            </span>
                        </div>
                    </div>
                    
                    <!-- Membership Details -->
                    <div class="profile-card">
                        <h5 class="card-title">
                            <i class="fas fa-star"></i> Membership Details
                        </h5>
                        
                        <div class="info-row">
                            <span class="label">Level</span>
                            <span class="value">
                                <span class="membership-badge <?php echo $user['membership_level'] ?? 'bronze'; ?>">
                                    <?php echo ucfirst($user['membership_level'] ?? 'Bronze'); ?>
                                </span>
                            </span>
                        </div>
                        <div class="info-row">
                            <span class="label">Loyalty Points</span>
                            <span class="value">
                                <i class="fas fa-star" style="color: #ffd700;"></i>
                                <?php echo $user['loyalty_points'] ?? 0; ?>
                            </span>
                        </div>
                        <div class="info-row">
                            <span class="label">Member Since</span>
                            <span class="value">
                                <?php echo !empty($user['created_at']) ? date('F d, Y', strtotime($user['created_at'])) : 'N/A'; ?>
                            </span>
                        </div>
                        <div class="info-row">
                            <span class="label">Last Login</span>
                            <span class="value">
                                <?php echo !empty($user['last_login']) ? date('M d, Y h:i A', strtotime($user['last_login'])) : 'First login'; ?>
                            </span>
                        </div>
                    </div>
                </div>
                
                <!-- Right Column - Edit Forms -->
                <div class="col-lg-8">
                    <!-- Edit Profile Form -->
                    <div class="profile-card">
                        <h5 class="card-title">
                            <i class="fas fa-edit"></i> Edit Profile
                        </h5>
                        
                        <form method="POST" action="">
                            <input type="hidden" name="action" value="update_profile">
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="full_name" class="form-label">Full Name</label>
                                    <input type="text" class="form-control" id="full_name" name="full_name" 
                                           value="<?php echo htmlspecialchars($user['full_name'] ?? ''); ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="email" class="form-label">Email Address</label>
                                    <input type="email" class="form-control" id="email" name="email" 
                                           value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="phone" class="form-label">Phone Number</label>
                                <input type="tel" class="form-control" id="phone" name="phone" 
                                       value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>">
                            </div>
                            
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Update Profile
                            </button>
                        </form>
                    </div>
                    
                    <!-- Change Password -->
                    <div class="profile-card">
                        <h5 class="card-title">
                            <i class="fas fa-key"></i> Change Password
                        </h5>
                        
                        <form method="POST" action="">
                            <input type="hidden" name="action" value="change_password">
                            
                            <div class="mb-3">
                                <label for="current_password" class="form-label">Current Password</label>
                                <div class="input-group">
                                    <input type="password" class="form-control" id="current_password" 
                                           name="current_password" required>
                                    <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('current_password')">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="new_password" class="form-label">New Password</label>
                                <div class="input-group">
                                    <input type="password" class="form-control" id="new_password" 
                                           name="new_password" required minlength="8">
                                    <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('new_password')">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                                <small class="text-muted">Minimum 8 characters with at least one uppercase, one lowercase, and one number.</small>
                            </div>
                            <div class="mb-3">
                                <label for="confirm_password" class="form-label">Confirm New Password</label>
                                <div class="input-group">
                                    <input type="password" class="form-control" id="confirm_password" 
                                           name="confirm_password" required>
                                    <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('confirm_password')">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                            </div>
                            
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-lock"></i> Change Password
                            </button>
                        </form>
                    </div>
                    
                    <!-- Account Actions -->
                    <div class="profile-card">
                        <h5 class="card-title">
                            <i class="fas fa-cog"></i> Account Actions
                        </h5>
                        
                        <div class="d-flex flex-wrap gap-2">
                            <a href="#" class="btn btn-outline-primary">
                                <i class="fas fa-bell"></i> Notification Settings
                            </a>
                            <a href="#" class="btn btn-outline-info">
                                <i class="fas fa-download"></i> Download Data
                            </a>
                            <button class="btn btn-outline-danger" onclick="if(confirm('Are you sure you want to delete your account? This action cannot be undone.')) { alert('Account deletion request submitted.'); }">
                                <i class="fas fa-trash"></i> Delete Account
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Footer -->
    <div class="footer" style="background: white; padding: 20px 0; text-align: center; color: #888; font-size: 14px; border-top: 1px solid #e0e0e0; margin-top: 30px;">
        <div class="container">
            <p>
                &copy; <?php echo date('Y'); ?> Bus Booking System. All rights reserved. 
                <span class="mx-2">|</span> 
                <i class="fas fa-user"></i> Profile Management
            </p>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Toggle password visibility
        function togglePassword(fieldId) {
            const field = document.getElementById(fieldId);
            const icon = field.parentElement.querySelector('i');
            
            if (field.type === 'password') {
                field.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                field.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
        
        // Auto-dismiss alerts after 5 seconds
        document.addEventListener('DOMContentLoaded', function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                setTimeout(function() {
                    alert.style.transition = 'opacity 0.5s';
                    alert.style.opacity = '0';
                    setTimeout(function() {
                        alert.remove();
                    }, 500);
                }, 3000);
            });
        });
    </script>
</body>
</html>