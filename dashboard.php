<?php
// Start session
session_start();

// Set error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Include database configuration
// require_once 'config/database.php';

// Check if user is logged in
$isLoggedIn = isset($_SESSION['user_id']);
if (!$isLoggedIn) {
    $_SESSION['error_message'] = 'Please login to access your dashboard.';
    header('Location: login.php');
    exit;
}

$userId = $_SESSION['user_id'] ?? 1;
$userName = $_SESSION['user_name'] ?? 'User';
$userEmail = $_SESSION['user_email'] ?? 'user@example.com';

// Sample data - In production, this would come from database
$dashboardData = [
    'user' => [
        'id' => $userId,
        'name' => $userName,
        'email' => $userEmail,
        'phone' => '+256 700 123456',
        'member_since' => '2024-01-15',
        'profile_picture' => 'https://ui-avatars.com/api/?name=' . urlencode($userName) . '&background=3498db&color=fff&size=120'
    ],
    'stats' => [
        'total_bookings' => 24,
        'upcoming_trips' => 3,
        'completed_trips' => 19,
        'cancelled_trips' => 2,
        'total_spent' => 1250000,
        'loyalty_points' => 2450,
        'membership_tier' => 'Gold',
        'saved_passengers' => 5
    ],
    'upcoming_bookings' => [
        [
            'id' => 1,
            'reference' => 'BK20240620D9E4F',
            'bus_name' => 'Global Coaches',
            'from' => 'Kampala',
            'to' => 'Mbarara',
            'departure_date' => '2024-06-20',
            'departure_time' => '07:00 AM',
            'seats' => [12, 13],
            'passengers' => 2,
            'total_amount' => 70000,
            'status' => 'confirmed',
            'bus_type' => 'AC Standard'
        ],
        [
            'id' => 2,
            'reference' => 'BK20240625F3G6H',
            'bus_name' => 'YY Coaches',
            'from' => 'Kampala',
            'to' => 'Lira',
            'departure_date' => '2024-06-25',
            'departure_time' => '07:30 AM',
            'seats' => [5, 6, 7],
            'passengers' => 3,
            'total_amount' => 114000,
            'status' => 'confirmed',
            'bus_type' => 'AC Standard'
        ],
        [
            'id' => 3,
            'reference' => 'BK20240701C2F8A',
            'bus_name' => 'Global Coaches',
            'from' => 'Kampala',
            'to' => 'Nairobi',
            'departure_date' => '2024-07-01',
            'departure_time' => '06:30 AM',
            'seats' => [22],
            'passengers' => 1,
            'total_amount' => 115000,
            'status' => 'pending',
            'bus_type' => 'AC Standard'
        ]
    ],
    'recent_activity' => [
        [
            'action' => 'Booking Confirmed',
            'details' => 'Global Coaches - Kampala to Mbarara',
            'date' => '2024-06-18 14:30:00',
            'status' => 'success',
            'icon' => '✅'
        ],
        [
            'action' => 'Loyalty Points Earned',
            'details' => 'Earned 500 points from recent booking',
            'date' => '2024-06-17 10:15:00',
            'status' => 'success',
            'icon' => '⭐'
        ],
        [
            'action' => 'Booking Cancelled',
            'details' => 'Cancelled - Kampala to Jinja',
            'date' => '2024-06-16 09:00:00',
            'status' => 'error',
            'icon' => '❌'
        ],
        [
            'action' => 'Profile Updated',
            'details' => 'Updated phone number and email',
            'date' => '2024-06-15 16:45:00',
            'status' => 'info',
            'icon' => '✏️'
        ],
        [
            'action' => 'New Offer Redeemed',
            'details' => 'Used EARLY20 discount on booking',
            'date' => '2024-06-14 11:20:00',
            'status' => 'success',
            'icon' => '🎁'
        ]
    ],
    'popular_routes' => [
        ['from' => 'Kampala', 'to' => 'Mbarara', 'count' => 45],
        ['from' => 'Kampala', 'to' => 'Lira', 'count' => 32],
        ['from' => 'Kampala', 'to' => 'Nairobi', 'count' => 28],
        ['from' => 'Kampala', 'to' => 'Gulu', 'count' => 21],
        ['from' => 'Kampala', 'to' => 'Kabale', 'count' => 18]
    ],
    'saved_passengers' => [
        ['name' => 'John Smith', 'age' => 35, 'gender' => 'Male'],
        ['name' => 'Sarah Johnson', 'age' => 28, 'gender' => 'Female'],
        ['name' => 'Michael Brown', 'age' => 42, 'gender' => 'Male'],
        ['name' => 'Alice Namutebi', 'age' => 31, 'gender' => 'Female'],
        ['name' => 'David Muwonge', 'age' => 27, 'gender' => 'Male']
    ]
];

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = isset($_POST['action']) ? $_POST['action'] : '';
    
    if ($action === 'update_profile') {
        $name = isset($_POST['name']) ? htmlspecialchars(trim($_POST['name'])) : '';
        $email = isset($_POST['email']) ? htmlspecialchars(trim($_POST['email'])) : '';
        $phone = isset($_POST['phone']) ? htmlspecialchars(trim($_POST['phone'])) : '';
        
        $_SESSION['user_name'] = $name;
        $_SESSION['user_email'] = $email;
        $_SESSION['success_message'] = 'Profile updated successfully!';
        header('Location: dashboard.php');
        exit;
    }
    
    if ($action === 'cancel_booking') {
        $bookingId = isset($_POST['booking_id']) ? intval($_POST['booking_id']) : 0;
        $_SESSION['success_message'] = 'Booking cancelled successfully.';
        header('Location: dashboard.php');
        exit;
    }
}

// Get current date
$currentDate = date('Y-m-d');
$currentTime = date('H:i:s');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Bus Booking System</title>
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

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px;
        }

        /* Navigation */
        nav {
            background: #2c3e50;
            padding: 0 20px;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .nav-container {
            max-width: 1400px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0;
        }

        .nav-brand {
            color: white;
            font-size: 24px;
            font-weight: 700;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .nav-brand i {
            color: #e67e22;
        }

        .nav-links {
            display: flex;
            gap: 5px;
            align-items: center;
            flex-wrap: wrap;
        }

        .nav-links a {
            color: #bdc3c7;
            text-decoration: none;
            padding: 8px 16px;
            border-radius: 6px;
            transition: all 0.3s;
            font-size: 14px;
            font-weight: 500;
        }

        .nav-links a:hover {
            background: #34495e;
            color: white;
        }

        .nav-links a.active {
            background: #e67e22;
            color: white;
        }

        .nav-links a i {
            margin-right: 6px;
        }

        .nav-user {
            color: white;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 5px 15px;
            background: rgba(255,255,255,0.1);
            border-radius: 30px;
        }

        .nav-user img {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            border: 2px solid #e67e22;
        }

        .mobile-toggle {
            display: none;
            color: white;
            font-size: 24px;
            cursor: pointer;
        }

        /* Alert Messages */
        .alert {
            padding: 15px 20px;
            border-radius: 8px;
            margin: 20px 0;
            border: 1px solid transparent;
            display: flex;
            justify-content: space-between;
            align-items: center;
            animation: slideDown 0.5s ease;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border-color: #c3e6cb;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border-color: #f5c6cb;
        }

        .alert-info {
            background: #d1ecf1;
            color: #0c5460;
            border-color: #bee5eb;
        }

        .alert .close-btn {
            cursor: pointer;
            font-size: 24px;
            opacity: 0.5;
            transition: opacity 0.3s;
            background: none;
            border: none;
        }

        .alert .close-btn:hover {
            opacity: 1;
        }

        /* Dashboard Grid */
        .dashboard-grid {
            display: grid;
            grid-template-columns: 280px 1fr;
            gap: 25px;
            margin-top: 20px;
        }

        /* Sidebar */
        .sidebar {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
            height: fit-content;
            position: sticky;
            top: 90px;
        }

        .profile-card {
            text-align: center;
            padding-bottom: 20px;
            border-bottom: 1px solid #ecf0f1;
        }

        .profile-card img {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            border: 4px solid #e67e22;
            margin-bottom: 10px;
        }

        .profile-card .name {
            font-size: 18px;
            font-weight: 600;
            color: #2c3e50;
        }

        .profile-card .email {
            font-size: 14px;
            color: #7f8c8d;
        }

        .profile-card .tier {
            display: inline-block;
            margin-top: 8px;
            padding: 4px 16px;
            background: linear-gradient(135deg, #f39c12, #e67e22);
            color: white;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .sidebar-stats {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            padding: 15px 0;
            border-bottom: 1px solid #ecf0f1;
        }

        .stat-item {
            text-align: center;
            padding: 10px;
            background: #f8f9fa;
            border-radius: 8px;
        }

        .stat-item .number {
            font-size: 20px;
            font-weight: 700;
            color: #2c3e50;
        }

        .stat-item .label {
            font-size: 11px;
            color: #7f8c8d;
            text-transform: uppercase;
        }

        .sidebar-menu {
            list-style: none;
            padding-top: 15px;
        }

        .sidebar-menu li {
            padding: 10px 15px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 12px;
            color: #2c3e50;
            margin-bottom: 2px;
        }

        .sidebar-menu li:hover {
            background: #ebf5fb;
        }

        .sidebar-menu li.active {
            background: #e67e22;
            color: white;
        }

        .sidebar-menu li i {
            width: 20px;
        }

        /* Main Content */
        .main-content {
            display: flex;
            flex-direction: column;
            gap: 25px;
        }

        /* Quick Stats */
        .quick-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
        }

        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
            transition: transform 0.3s;
            border-left: 4px solid #3498db;
        }

        .stat-card:hover {
            transform: translateY(-3px);
        }

        .stat-card .stat-number {
            font-size: 28px;
            font-weight: 700;
            color: #2c3e50;
        }

        .stat-card .stat-label {
            font-size: 14px;
            color: #7f8c8d;
        }

        .stat-card .stat-icon {
            float: right;
            font-size: 32px;
            opacity: 0.2;
        }

        .stat-card.primary { border-left-color: #3498db; }
        .stat-card.success { border-left-color: #27ae60; }
        .stat-card.warning { border-left-color: #f39c12; }
        .stat-card.danger { border-left-color: #e74c3c; }
        .stat-card.info { border-left-color: #1abc9c; }
        .stat-card.purple { border-left-color: #9b59b6; }

        /* Card */
        .card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 10px;
        }

        .card-header h3 {
            color: #2c3e50;
            font-size: 18px;
        }

        .card-header .view-all {
            color: #3498db;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
        }

        .card-header .view-all:hover {
            text-decoration: underline;
        }

        /* Upcoming Bookings */
        .booking-item {
            padding: 15px;
            border: 1px solid #ecf0f1;
            border-radius: 8px;
            margin-bottom: 10px;
            transition: all 0.3s;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        .booking-item:hover {
            border-color: #3498db;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .booking-info .route {
            font-weight: 600;
            color: #2c3e50;
        }

        .booking-info .details {
            font-size: 13px;
            color: #7f8c8d;
        }

        .booking-info .reference {
            font-size: 12px;
            color: #95a5a6;
        }

        .booking-status-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .booking-status-badge.confirmed {
            background: #d4edda;
            color: #155724;
        }

        .booking-status-badge.pending {
            background: #fff3cd;
            color: #856404;
        }

        .booking-status-badge.cancelled {
            background: #f8d7da;
            color: #721c24;
        }

        .booking-actions .btn {
            padding: 4px 12px;
            border: none;
            border-radius: 6px;
            font-size: 12px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-primary { background: #3498db; color: white; }
        .btn-danger { background: #e74c3c; color: white; }
        .btn-success { background: #27ae60; color: white; }
        .btn-warning { background: #f39c12; color: white; }
        .btn-sm { padding: 4px 10px; font-size: 12px; }

        .btn:hover {
            opacity: 0.8;
            transform: scale(0.98);
        }

        /* Activity Feed */
        .activity-item {
            display: flex;
            gap: 15px;
            padding: 12px 0;
            border-bottom: 1px solid #f0f2f5;
        }

        .activity-item:last-child {
            border-bottom: none;
        }

        .activity-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #f8f9fa;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }

        .activity-content {
            flex: 1;
        }

        .activity-content .action {
            font-weight: 600;
            color: #2c3e50;
        }

        .activity-content .details {
            font-size: 14px;
            color: #7f8c8d;
        }

        .activity-content .time {
            font-size: 12px;
            color: #95a5a6;
        }

        .activity-status.success { color: #27ae60; }
        .activity-status.error { color: #e74c3c; }
        .activity-status.info { color: #3498db; }

        /* Popular Routes */
        .route-item {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #f0f2f5;
        }

        .route-item:last-child {
            border-bottom: none;
        }

        .route-item .route {
            font-weight: 500;
            color: #2c3e50;
        }

        .route-item .count {
            color: #7f8c8d;
            font-size: 14px;
        }

        /* Saved Passengers */
        .passenger-tag {
            display: inline-block;
            padding: 6px 14px;
            background: #ebf5fb;
            border-radius: 20px;
            margin: 4px;
            font-size: 13px;
            color: #2c3e50;
        }

        .passenger-tag i {
            margin-right: 5px;
            color: #3498db;
        }

        /* Grid layout for content */
        .content-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 25px;
        }

        /* Welcome Banner */
        .welcome-banner {
            background: linear-gradient(135deg, #e67e22, #f39c12);
            color: white;
            padding: 25px 30px;
            border-radius: 12px;
            margin-bottom: 25px;
        }

        .welcome-banner h2 {
            font-size: 24px;
            margin-bottom: 5px;
        }

        .welcome-banner p {
            opacity: 0.9;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .dashboard-grid {
                grid-template-columns: 1fr;
            }

            .sidebar {
                position: static;
                display: grid;
                grid-template-columns: auto 1fr;
                gap: 20px;
                align-items: start;
            }

            .content-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .nav-links {
                display: none;
                width: 100%;
                flex-direction: column;
                padding: 15px 0;
            }

            .nav-links.open {
                display: flex;
            }

            .mobile-toggle {
                display: block;
            }

            .nav-container {
                flex-wrap: wrap;
            }

            .nav-user {
                margin-left: auto;
            }

            .sidebar {
                grid-template-columns: 1fr;
                text-align: center;
            }

            .quick-stats {
                grid-template-columns: 1fr 1fr;
            }

            .booking-item {
                flex-direction: column;
                align-items: stretch;
            }

            .booking-actions {
                display: flex;
                gap: 8px;
                justify-content: center;
            }

            .stat-card .stat-number {
                font-size: 22px;
            }

            .welcome-banner h2 {
                font-size: 20px;
            }
        }

        @media (max-width: 480px) {
            .quick-stats {
                grid-template-columns: 1fr;
            }

            .container {
                padding: 10px;
            }

            .nav-brand {
                font-size: 20px;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav>
        <div class="nav-container">
            <a href="index.php" class="nav-brand">
                <i class="fas fa-bus"></i> Bus Booking
            </a>
            
            <div class="mobile-toggle" onclick="toggleMenu()">
                <i class="fas fa-bars"></i>
            </div>

            <div class="nav-links" id="navLinks">
                <a href="index.php"><i class="fas fa-home"></i> Home</a>
                <a href="search.php"><i class="fas fa-search"></i> Search</a>
                <a href="bookings.php"><i class="fas fa-ticket-alt"></i> Bookings</a>
                <a href="offers.php"><i class="fas fa-gift"></i> Offers</a>
                <a href="dashboard.php" class="active"><i class="fas fa-user"></i> Dashboard</a>
                <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>

            <div class="nav-user">
                <img src="<?php echo $dashboardData['user']['profile_picture']; ?>" alt="Profile">
                <span><?php echo htmlspecialchars($dashboardData['user']['name']); ?></span>
            </div>
        </div>
    </nav>

    <div class="container">
        <!-- Alert Messages -->
        <?php if (isset($_SESSION['success_message'])): ?>
            <div class="alert alert-success">
                <?php 
                echo htmlspecialchars($_SESSION['success_message']);
                unset($_SESSION['success_message']);
                ?>
                <button class="close-btn" onclick="this.parentElement.style.display='none'">&times;</button>
            </div>
        <?php endif; ?>
        
        <?php if (isset($_SESSION['error_message'])): ?>
            <div class="alert alert-error">
                <?php 
                echo htmlspecialchars($_SESSION['error_message']);
                unset($_SESSION['error_message']);
                ?>
                <button class="close-btn" onclick="this.parentElement.style.display='none'">&times;</button>
            </div>
        <?php endif; ?>

        <!-- Welcome Banner -->
        <div class="welcome-banner">
            <h2>👋 Welcome back, <?php echo htmlspecialchars($dashboardData['user']['name']); ?>!</h2>
            <p>Here's what's happening with your bus bookings today. <strong><?php echo date('l, F j, Y'); ?></strong></p>
        </div>

        <!-- Dashboard Grid -->
        <div class="dashboard-grid">
            <!-- Sidebar -->
            <div class="sidebar">
                <div class="profile-card">
                    <img src="<?php echo $dashboardData['user']['profile_picture']; ?>" alt="Profile">
                    <div class="name"><?php echo htmlspecialchars($dashboardData['user']['name']); ?></div>
                    <div class="email"><?php echo htmlspecialchars($dashboardData['user']['email']); ?></div>
                    <div class="tier">🏆 <?php echo $dashboardData['stats']['membership_tier']; ?> Member</div>
                </div>

                <div class="sidebar-stats">
                    <div class="stat-item">
                        <div class="number"><?php echo $dashboardData['stats']['loyalty_points']; ?></div>
                        <div class="label">Points</div>
                    </div>
                    <div class="stat-item">
                        <div class="number"><?php echo $dashboardData['stats']['saved_passengers']; ?></div>
                        <div class="label">Passengers</div>
                    </div>
                </div>

                <ul class="sidebar-menu">
                    <li class="active"><i class="fas fa-home"></i> Dashboard</li>
                    <li onclick="window.location.href='search.php'"><i class="fas fa-search"></i> Search Buses</li>
                    <li onclick="window.location.href='bookings.php'"><i class="fas fa-ticket-alt"></i> My Bookings</li>
                    <li onclick="window.location.href='offers.php'"><i class="fas fa-gift"></i> Offers</li>
                    <li onclick="window.location.href='passengers.php'"><i class="fas fa-users"></i> Saved Passengers</li>
                    <li onclick="window.location.href='profile.php'"><i class="fas fa-user-edit"></i> Edit Profile</li>
                </ul>
            </div>

            <!-- Main Content -->
            <div class="main-content">
                <!-- Quick Stats -->
                <div class="quick-stats">
                    <div class="stat-card primary">
                        <span class="stat-icon"><i class="fas fa-ticket-alt"></i></span>
                        <div class="stat-number"><?php echo $dashboardData['stats']['total_bookings']; ?></div>
                        <div class="stat-label">Total Bookings</div>
                    </div>
                    <div class="stat-card success">
                        <span class="stat-icon"><i class="fas fa-bus"></i></span>
                        <div class="stat-number"><?php echo $dashboardData['stats']['upcoming_trips']; ?></div>
                        <div class="stat-label">Upcoming Trips</div>
                    </div>
                    <div class="stat-card warning">
                        <span class="stat-icon"><i class="fas fa-coins"></i></span>
                        <div class="stat-number">UGX <?php echo number_format($dashboardData['stats']['total_spent']); ?></div>
                        <div class="stat-label">Total Spent</div>
                    </div>
                    <div class="stat-card info">
                        <span class="stat-icon"><i class="fas fa-check-circle"></i></span>
                        <div class="stat-number"><?php echo $dashboardData['stats']['completed_trips']; ?></div>
                        <div class="stat-label">Completed Trips</div>
                    </div>
                </div>

                <!-- Content Grid -->
                <div class="content-grid">
                    <!-- Left Column -->
                    <div>
                        <!-- Upcoming Bookings -->
                        <div class="card">
                            <div class="card-header">
                                <h3>🚀 Upcoming Trips</h3>
                                <a href="bookings.php" class="view-all">View All →</a>
                            </div>
                            <?php if (empty($dashboardData['upcoming_bookings'])): ?>
                                <p style="color: #7f8c8d; text-align: center; padding: 20px 0;">
                                    No upcoming trips. <a href="search.php" style="color: #3498db;">Book now!</a>
                                </p>
                            <?php else: ?>
                                <?php foreach ($dashboardData['upcoming_bookings'] as $booking): ?>
                                    <div class="booking-item">
                                        <div class="booking-info">
                                            <div class="route">
                                                <i class="fas fa-arrow-right" style="color: #e67e22;"></i>
                                                <?php echo htmlspecialchars($booking['from']); ?> → <?php echo htmlspecialchars($booking['to']); ?>
                                            </div>
                                            <div class="details">
                                                <?php echo htmlspecialchars($booking['bus_name']); ?> • 
                                                <?php echo $booking['passengers']; ?> passenger(s) • 
                                                Seats: <?php echo implode(', ', $booking['seats']); ?>
                                            </div>
                                            <div class="reference">
                                                <?php echo $booking['departure_date']; ?> at <?php echo $booking['departure_time']; ?> • 
                                                Ref: <?php echo $booking['reference']; ?>
                                            </div>
                                        </div>
                                        <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                                            <span class="booking-status-badge <?php echo $booking['status']; ?>">
                                                <?php echo $booking['status']; ?>
                                            </span>
                                            <span style="font-weight: 600; color: #2c3e50;">
                                                UGX <?php echo number_format($booking['total_amount']); ?>
                                            </span>
                                            <form method="POST" style="display: inline;">
                                                <input type="hidden" name="action" value="cancel_booking">
                                                <input type="hidden" name="booking_id" value="<?php echo $booking['id']; ?>">
                                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Cancel this booking?')">
                                                    <i class="fas fa-times"></i> Cancel
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>

                        <!-- Activity Feed -->
                        <div class="card" style="margin-top: 20px;">
                            <div class="card-header">
                                <h3>📋 Recent Activity</h3>
                            </div>
                            <?php foreach ($dashboardData['recent_activity'] as $activity): ?>
                                <div class="activity-item">
                                    <div class="activity-icon">
                                        <?php echo $activity['icon']; ?>
                                    </div>
                                    <div class="activity-content">
                                        <div class="action"><?php echo $activity['action']; ?></div>
                                        <div class="details"><?php echo $activity['details']; ?></div>
                                        <div class="time">
                                            <?php echo date('M d, Y h:i A', strtotime($activity['date'])); ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Right Column -->
                    <div>
                        <!-- Popular Routes -->
                        <div class="card">
                            <div class="card-header">
                                <h3>🔥 Popular Routes</h3>
                            </div>
                            <?php foreach ($dashboardData['popular_routes'] as $route): ?>
                                <div class="route-item">
                                    <span class="route">
                                        <i class="fas fa-arrow-right" style="color: #e67e22;"></i>
                                        <?php echo htmlspecialchars($route['from']); ?> → <?php echo htmlspecialchars($route['to']); ?>
                                    </span>
                                    <span class="count"><?php echo $route['count']; ?> bookings</span>
                                </div>
                            <?php endforeach; ?>
                            <div style="margin-top: 15px; text-align: center;">
                                <a href="search.php" class="btn btn-primary btn-sm">Search Now</a>
                            </div>
                        </div>

                        <!-- Saved Passengers -->
                        <div class="card" style="margin-top: 20px;">
                            <div class="card-header">
                                <h3>👥 Saved Passengers</h3>
                                <a href="passengers.php" class="view-all">Manage →</a>
                            </div>
                            <div>
                                <?php foreach ($dashboardData['saved_passengers'] as $passenger): ?>
                                    <span class="passenger-tag">
                                        <i class="fas fa-user"></i>
                                        <?php echo htmlspecialchars($passenger['name']); ?>
                                        (<?php echo $passenger['age']; ?>, <?php echo $passenger['gender']; ?>)
                                    </span>
                                <?php endforeach; ?>
                            </div>
                            <div style="margin-top: 15px;">
                                <button class="btn btn-success btn-sm" onclick="alert('Add passenger form would open here')">
                                    <i class="fas fa-plus"></i> Add Passenger
                                </button>
                            </div>
                        </div>

                        <!-- Quick Actions -->
                        <div class="card" style="margin-top: 20px;">
                            <div class="card-header">
                                <h3>⚡ Quick Actions</h3>
                            </div>
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                                <a href="search.php" class="btn btn-primary" style="text-align: center; padding: 12px; text-decoration: none;">
                                    <i class="fas fa-search"></i><br>Search Buses
                                </a>
                                <a href="bookings.php" class="btn btn-success" style="text-align: center; padding: 12px; text-decoration: none;">
                                    <i class="fas fa-ticket-alt"></i><br>My Bookings
                                </a>
                                <a href="offers.php" class="btn btn-warning" style="text-align: center; padding: 12px; text-decoration: none;">
                                    <i class="fas fa-gift"></i><br>View Offers
                                </a>
                                <a href="profile.php" class="btn btn-info" style="text-align: center; padding: 12px; text-decoration: none;">
                                    <i class="fas fa-user-edit"></i><br>Edit Profile
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Mobile menu toggle
        function toggleMenu() {
            const navLinks = document.getElementById('navLinks');
            navLinks.classList.toggle('open');
        }

        // Close menu on link click (mobile)
        document.querySelectorAll('#navLinks a').forEach(link => {
            link.addEventListener('click', () => {
                document.getElementById('navLinks').classList.remove('open');
            });
        });

        // Auto-close alerts after 5 seconds
        setTimeout(() => {
            document.querySelectorAll('.alert').forEach(alert => {
                setTimeout(() => {
                    alert.style.display = 'none';
                }, 5000);
            });
        }, 1000);

        // Live date/time update
        function updateTime() {
            const now = new Date();
            const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
            const dateStr = now.toLocaleDateString('en-US', options);
            const timeStr = now.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit' });
            // Update welcome banner time if needed
        }
        setInterval(updateTime, 60000);
        updateTime();
    </script>
</body>
</html>