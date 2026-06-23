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
$error_message = '';
$success_message = '';

// Get filter parameters
$status_filter = $_GET['status'] ?? 'all';
$search = $_GET['search'] ?? '';

try {
    // First, check what columns exist in the routes table
    $stmt = $conn->query("SHOW COLUMNS FROM routes");
    $route_columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    // Check if required columns exist
    $has_departure_city = in_array('departure_city', $route_columns);
    $has_arrival_city = in_array('arrival_city', $route_columns);
    $has_departure_time = in_array('departure_time', $route_columns);
    $has_arrival_time = in_array('arrival_time', $route_columns);
    
    // Check if bookings table exists
    $stmt = $conn->query("SHOW TABLES LIKE 'bookings'");
    $bookings_exists = $stmt->rowCount() > 0;
    
    if (!$bookings_exists) {
        $error_message = 'Bookings table not found. Please run database setup.';
        $bookings = [];
    } else {
        // Build the query based on available columns
        $select_fields = "b.*";
        
        // Add route fields if they exist
        if ($has_departure_city) {
            $select_fields .= ", r.departure_city";
        }
        if ($has_arrival_city) {
            $select_fields .= ", r.arrival_city";
        }
        if ($has_departure_time) {
            $select_fields .= ", r.departure_time";
        }
        if ($has_arrival_time) {
            $select_fields .= ", r.arrival_time";
        }
        
        // Add bus fields
        $select_fields .= ", bus.bus_name, bus.bus_number, bus.bus_type";
        
        $query = "
            SELECT $select_fields
            FROM bookings b
            LEFT JOIN routes r ON b.route_id = r.id
            LEFT JOIN buses bus ON b.bus_id = bus.id
            WHERE b.user_id = ?
        ";
        
        $params = [$user_id];
        
        // Add status filter if column exists
        $stmt = $conn->query("SHOW COLUMNS FROM bookings LIKE 'status'");
        $has_status = $stmt->rowCount() > 0;
        
        if ($has_status && $status_filter !== 'all') {
            $query .= " AND b.status = ?";
            $params[] = $status_filter;
        }
        
        // Add search filter
        if (!empty($search)) {
            $query .= " AND (b.booking_reference LIKE ?";
            if ($has_departure_city) {
                $query .= " OR r.departure_city LIKE ?";
            }
            if ($has_arrival_city) {
                $query .= " OR r.arrival_city LIKE ?";
            }
            $query .= ")";
            $search_param = "%$search%";
            $params[] = $search_param;
            if ($has_departure_city) {
                $params[] = $search_param;
            }
            if ($has_arrival_city) {
                $params[] = $search_param;
            }
        }
        
        $query .= " ORDER BY b.booking_date DESC";
        
        $stmt = $conn->prepare($query);
        $stmt->execute($params);
        $bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Set default values for missing columns
        foreach ($bookings as &$booking) {
            if (!$has_departure_city) {
                $booking['departure_city'] = 'N/A';
            }
            if (!$has_arrival_city) {
                $booking['arrival_city'] = 'N/A';
            }
            if (!$has_departure_time) {
                $booking['departure_time'] = 'N/A';
            }
            if (!$has_arrival_time) {
                $booking['arrival_time'] = 'N/A';
            }
        }
    }
    
} catch (PDOException $e) {
    $error_message = 'Database error: ' . $e->getMessage();
    $bookings = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Bookings - Bus Booking System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* General Styles */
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
        
        .page-header {
            background: white;
            border-radius: 15px;
            padding: 25px 30px;
            margin-bottom: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        
        .page-header h2 {
            font-weight: 700;
            color: #333;
            margin: 0;
        }
        
        .page-header h2 i {
            color: #667eea;
            margin-right: 10px;
        }
        
        .filter-section {
            background: white;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        
        .filter-section .form-control {
            border-radius: 10px;
            border: 2px solid #e0e0e0;
            transition: all 0.3s;
        }
        
        .filter-section .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.15);
        }
        
        /* Booking Cards */
        .booking-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            transition: all 0.3s;
            border-left: 4px solid #667eea;
        }
        
        .booking-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        .booking-card .booking-header {
            display: flex;
            justify-content: space-between;
            align-items: start;
            margin-bottom: 15px;
        }
        
        .booking-card .booking-ref {
            font-size: 18px;
            font-weight: 700;
            color: #333;
        }
        
        .booking-card .booking-ref small {
            font-weight: 400;
            color: #888;
            font-size: 14px;
        }
        
        .booking-card .booking-date {
            color: #888;
            font-size: 14px;
        }
        
        .booking-card .route-info {
            display: flex;
            align-items: center;
            gap: 20px;
            padding: 15px 0;
            border-top: 1px solid #f0f0f0;
            border-bottom: 1px solid #f0f0f0;
            margin: 15px 0;
        }
        
        .booking-card .route-info .city {
            font-weight: 600;
            color: #333;
            font-size: 18px;
        }
        
        .booking-card .route-info .time {
            color: #888;
            font-size: 14px;
        }
        
        .booking-card .route-info .arrow {
            color: #667eea;
            font-size: 24px;
        }
        
        .booking-card .booking-details {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }
        
        .booking-card .booking-details .detail-item {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #666;
            font-size: 14px;
        }
        
        .booking-card .booking-details .detail-item i {
            color: #667eea;
            width: 20px;
        }
        
        .status-badge {
            padding: 4px 15px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
        }
        
        .status-badge.confirmed {
            background: #e8f5e9;
            color: #28a745;
        }
        
        .status-badge.pending {
            background: #fff3e0;
            color: #ff9800;
        }
        
        .status-badge.cancelled {
            background: #fde8e8;
            color: #dc3545;
        }
        
        .status-badge.completed {
            background: #e3f2fd;
            color: #1976d2;
        }
        
        .no-bookings {
            text-align: center;
            padding: 60px 20px;
        }
        
        .no-bookings i {
            font-size: 64px;
            color: #ddd;
            margin-bottom: 20px;
        }
        
        .no-bookings h4 {
            color: #333;
            margin-bottom: 10px;
        }
        
        .no-bookings p {
            color: #888;
        }
        
        .btn-view {
            background: #667eea;
            color: white;
            border: none;
            padding: 5px 15px;
            border-radius: 5px;
            font-size: 12px;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-view:hover {
            background: #5a67d8;
            color: white;
        }
        
        .btn-cancel {
            background: #dc3545;
            color: white;
            border: none;
            padding: 5px 15px;
            border-radius: 5px;
            font-size: 12px;
            transition: all 0.3s;
        }
        
        .btn-cancel:hover {
            background: #c82333;
            color: white;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 10px 25px;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
        }
        
        /* Footer */
        .footer {
            background: white;
            padding: 20px 0;
            text-align: center;
            color: #888;
            font-size: 14px;
            border-top: 1px solid #e0e0e0;
            margin-top: 30px;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .booking-card .booking-header {
                flex-direction: column;
                gap: 10px;
            }
            
            .booking-card .route-info {
                flex-direction: column;
                gap: 5px;
                text-align: center;
            }
            
            .booking-card .booking-details {
                justify-content: center;
            }
            
            .filter-section .row > div {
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
                        <a class="nav-link" href="find-buses.php">
                            <i class="fas fa-search"></i> Find Buses
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="my-bookings.php">
                            <i class="fas fa-ticket-alt"></i> My Bookings
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="profile.php">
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
            <!-- Error Messages -->
            <?php if ($error_message): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error_message); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            
            <?php if ($success_message): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($success_message); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            
            <!-- Page Header -->
            <div class="page-header">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <h2><i class="fas fa-ticket-alt"></i> My Bookings</h2>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <a href="find-buses.php" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Book New Trip
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Filter Section -->
            <div class="filter-section">
                <form method="GET" action="">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Filter by Status</label>
                            <select name="status" class="form-control" onchange="this.form.submit()">
                                <option value="all" <?php echo $status_filter === 'all' ? 'selected' : ''; ?>>All Bookings</option>
                                <option value="pending" <?php echo $status_filter === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                <option value="confirmed" <?php echo $status_filter === 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                                <option value="completed" <?php echo $status_filter === 'completed' ? 'selected' : ''; ?>>Completed</option>
                                <option value="cancelled" <?php echo $status_filter === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Search</label>
                            <input type="text" name="search" class="form-control" 
                                   placeholder="Search by booking reference or route..." 
                                   value="<?php echo htmlspecialchars($search); ?>">
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-search"></i> Search
                            </button>
                        </div>
                    </div>
                </form>
            </div>
            
            <!-- Bookings List -->
            <?php if (empty($bookings)): ?>
                <div class="no-bookings">
                    <i class="fas fa-ticket-alt"></i>
                    <h4>No bookings found</h4>
                    <p>You haven't made any bookings yet or no bookings match your filters.</p>
                    <a href="find-buses.php" class="btn btn-primary">
                        <i class="fas fa-bus"></i> Book Your First Trip
                    </a>
                </div>
            <?php else: ?>
                <div class="row">
                    <div class="col-12">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <small class="text-muted">
                                Showing <?php echo count($bookings); ?> booking(s)
                            </small>
                        </div>
                        
                        <?php foreach ($bookings as $booking): ?>
                            <div class="booking-card">
                                <div class="booking-header">
                                    <div>
                                        <div class="booking-ref">
                                            <?php echo htmlspecialchars($booking['booking_reference'] ?? 'N/A'); ?>
                                            <small>| Booked on <?php echo isset($booking['booking_date']) ? date('M d, Y', strtotime($booking['booking_date'])) : 'N/A'; ?></small>
                                        </div>
                                    </div>
                                    <div>
                                        <?php 
                                        $status = $booking['status'] ?? 'pending';
                                        ?>
                                        <span class="status-badge <?php echo $status; ?>">
                                            <?php echo ucfirst($status); ?>
                                        </span>
                                    </div>
                                </div>
                                
                                <div class="route-info">
                                    <div class="text-center">
                                        <div class="city"><?php echo htmlspecialchars($booking['departure_city'] ?? 'N/A'); ?></div>
                                        <div class="time">
                                            <i class="far fa-clock"></i> 
                                            <?php echo isset($booking['departure_time']) && $booking['departure_time'] !== 'N/A' ? date('h:i A', strtotime($booking['departure_time'])) : 'N/A'; ?>
                                        </div>
                                    </div>
                                    <div class="arrow">
                                        <i class="fas fa-arrow-right"></i>
                                    </div>
                                    <div class="text-center">
                                        <div class="city"><?php echo htmlspecialchars($booking['arrival_city'] ?? 'N/A'); ?></div>
                                        <div class="time">
                                            <i class="far fa-clock"></i> 
                                            <?php echo isset($booking['arrival_time']) && $booking['arrival_time'] !== 'N/A' ? date('h:i A', strtotime($booking['arrival_time'])) : 'N/A'; ?>
                                        </div>
                                    </div>
                                    <div class="ms-auto text-muted small">
                                        <i class="fas fa-calendar"></i> 
                                        <?php echo isset($booking['travel_date']) ? date('M d, Y', strtotime($booking['travel_date'])) : 'N/A'; ?>
                                    </div>
                                </div>
                                
                                <div class="booking-details">
                                    <div class="detail-item">
                                        <i class="fas fa-bus"></i>
                                        <?php echo htmlspecialchars($booking['bus_name'] ?? 'Bus'); ?>
                                        (<?php echo htmlspecialchars($booking['bus_number'] ?? 'N/A'); ?>)
                                    </div>
                                    <div class="detail-item">
                                        <i class="fas fa-chair"></i>
                                        <?php echo $booking['seats_booked'] ?? 1; ?> seat(s)
                                    </div>
                                    <div class="detail-item">
                                        <i class="fas fa-money-bill"></i>
                                        $<?php echo number_format($booking['total_amount'] ?? 0, 2); ?>
                                    </div>
                                    <div class="detail-item">
                                        <i class="fas fa-credit-card"></i>
                                        <?php echo ucfirst($booking['payment_status'] ?? 'Pending'); ?>
                                    </div>
                                </div>
                                
                                <div class="mt-3 d-flex gap-2">
                                    <a href="booking-details.php?id=<?php echo $booking['id'] ?? 0; ?>" class="btn-view">
                                        <i class="fas fa-eye"></i> View Details
                                    </a>
                                    <?php if (($booking['status'] ?? '') === 'pending' || ($booking['status'] ?? '') === 'confirmed'): ?>
                                        <button class="btn-cancel" onclick="if(confirm('Are you sure you want to cancel this booking?')) { window.location.href='cancel-booking.php?id=<?php echo $booking['id'] ?? 0; ?>'; }">
                                            <i class="fas fa-times"></i> Cancel
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Footer -->
    <div class="footer">
        <div class="container">
            <p>
                &copy; <?php echo date('Y'); ?> Bus Booking System. All rights reserved. 
                <span class="mx-2">|</span> 
                <i class="fas fa-ticket-alt"></i> Manage Your Bookings
            </p>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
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
                }, 5000);
            });
        });
    </script>
</body>
</html>