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

// Sample passenger data (in real app, this would come from database)
$passengerData = [
    'id' => $userId,
    'name' => $userName,
    'email' => $userEmail,
    'phone' => '+1 (555) 123-4567',
    'member_since' => '2024-01-15',
    'total_bookings' => 12,
    'total_spent' => 485.50,
    'loyalty_points' => 1250,
    'membership_tier' => 'Gold',
    'profile_picture' => 'https://ui-avatars.com/api/?name=' . urlencode($userName) . '&background=3498db&color=fff&size=120'
];

// Sample booking history
$bookingHistory = [
    [
        'id' => 1,
        'reference' => 'BK20240615A7B3C',
        'bus_name' => 'Green Line Express',
        'from' => 'New York',
        'to' => 'Boston',
        'departure_date' => '2024-06-15',
        'departure_time' => '08:00 AM',
        'seats' => [12, 13],
        'passengers' => 2,
        'total_amount' => 90.00,
        'status' => 'completed',
        'payment_method' => 'card',
        'booking_date' => '2024-06-01 10:30:00',
        'rating' => 5
    ],
    [
        'id' => 2,
        'reference' => 'BK20240620D9E4F',
        'bus_name' => 'Blue Line Shuttle',
        'from' => 'New York',
        'to' => 'Washington DC',
        'departure_date' => '2024-06-20',
        'departure_time' => '09:30 AM',
        'seats' => [5, 6, 7],
        'passengers' => 3,
        'total_amount' => 165.00,
        'status' => 'completed',
        'payment_method' => 'paypal',
        'booking_date' => '2024-06-05 14:20:00',
        'rating' => null
    ],
    [
        'id' => 3,
        'reference' => 'BK20240701C2F8A',
        'bus_name' => 'Silver Line Express',
        'from' => 'New York',
        'to' => 'Chicago',
        'departure_date' => '2024-07-01',
        'departure_time' => '06:00 AM',
        'seats' => [22],
        'passengers' => 1,
        'total_amount' => 75.00,
        'status' => 'upcoming',
        'payment_method' => 'card',
        'booking_date' => '2024-06-10 09:15:00',
        'rating' => null
    ],
    [
        'id' => 4,
        'reference' => 'BK20240705E1A2B',
        'bus_name' => 'Red Line Express',
        'from' => 'New York',
        'to' => 'Philadelphia',
        'departure_date' => '2024-07-05',
        'departure_time' => '10:00 AM',
        'seats' => [8, 9],
        'passengers' => 2,
        'total_amount' => 70.00,
        'status' => 'cancelled',
        'payment_method' => 'bank',
        'booking_date' => '2024-06-12 16:45:00',
        'rating' => null
    ],
    [
        'id' => 5,
        'reference' => 'BK20240710F3G6H',
        'bus_name' => 'Golden Line Express',
        'from' => 'New York',
        'to' => 'Boston',
        'departure_date' => '2024-07-10',
        'departure_time' => '02:00 PM',
        'seats' => [15, 16, 17],
        'passengers' => 3,
        'total_amount' => 150.00,
        'status' => 'upcoming',
        'payment_method' => 'card',
        'booking_date' => '2024-06-15 11:00:00',
        'rating' => null
    ]
];

// Sample saved passengers (frequent travelers)
$savedPassengers = [
    [
        'id' => 1,
        'name' => 'John Smith',
        'age' => 35,
        'gender' => 'male',
        'email' => 'john@example.com',
        'phone' => '+1 (555) 111-2222',
        'frequent' => true
    ],
    [
        'id' => 2,
        'name' => 'Sarah Johnson',
        'age' => 28,
        'gender' => 'female',
        'email' => 'sarah@example.com',
        'phone' => '+1 (555) 333-4444',
        'frequent' => true
    ],
    [
        'id' => 3,
        'name' => 'Michael Brown',
        'age' => 42,
        'gender' => 'male',
        'email' => 'michael@example.com',
        'phone' => '+1 (555) 555-6666',
        'frequent' => false
    ]
];

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = isset($_POST['action']) ? $_POST['action'] : '';
    
    // Cancel booking
    if ($action === 'cancel_booking') {
        $bookingId = isset($_POST['booking_id']) ? intval($_POST['booking_id']) : 0;
        // In real app, update database
        $_SESSION['success_message'] = 'Booking cancelled successfully.';
        header('Location: passengers.php');
        exit;
    }
    
    // Update profile
    if ($action === 'update_profile') {
        $name = isset($_POST['name']) ? htmlspecialchars(trim($_POST['name'])) : '';
        $email = isset($_POST['email']) ? htmlspecialchars(trim($_POST['email'])) : '';
        $phone = isset($_POST['phone']) ? htmlspecialchars(trim($_POST['phone'])) : '';
        
        // Update session data
        $_SESSION['user_name'] = $name;
        $_SESSION['user_email'] = $email;
        $_SESSION['success_message'] = 'Profile updated successfully.';
        header('Location: passengers.php');
        exit;
    }
    
    // Add saved passenger
    if ($action === 'add_passenger') {
        $name = isset($_POST['passenger_name']) ? htmlspecialchars(trim($_POST['passenger_name'])) : '';
        $age = isset($_POST['passenger_age']) ? intval($_POST['passenger_age']) : 0;
        $gender = isset($_POST['passenger_gender']) ? htmlspecialchars($_POST['passenger_gender']) : '';
        $email = isset($_POST['passenger_email']) ? htmlspecialchars(trim($_POST['passenger_email'])) : '';
        $phone = isset($_POST['passenger_phone']) ? htmlspecialchars(trim($_POST['passenger_phone'])) : '';
        
        if (!empty($name) && $age > 0 && !empty($gender)) {
            $savedPassengers[] = [
                'id' => count($savedPassengers) + 1,
                'name' => $name,
                'age' => $age,
                'gender' => $gender,
                'email' => $email,
                'phone' => $phone,
                'frequent' => true
            ];
            $_SESSION['success_message'] = 'Passenger added successfully.';
        } else {
            $_SESSION['error_message'] = 'Please fill in all required fields.';
        }
        header('Location: passengers.php');
        exit;
    }
    
    // Remove saved passenger
    if ($action === 'remove_passenger') {
        $passengerId = isset($_POST['passenger_id']) ? intval($_POST['passenger_id']) : 0;
        // In real app, delete from database
        $_SESSION['success_message'] = 'Passenger removed successfully.';
        header('Location: passengers.php');
        exit;
    }
    
    // Submit rating
    if ($action === 'submit_rating') {
        $bookingId = isset($_POST['booking_id']) ? intval($_POST['booking_id']) : 0;
        $rating = isset($_POST['rating']) ? intval($_POST['rating']) : 0;
        $review = isset($_POST['review']) ? htmlspecialchars(trim($_POST['review'])) : '';
        
        if ($rating > 0) {
            // Update booking with rating
            foreach ($bookingHistory as &$booking) {
                if ($booking['id'] === $bookingId) {
                    $booking['rating'] = $rating;
                    break;
                }
            }
            $_SESSION['success_message'] = 'Thank you for your rating!';
        }
        header('Location: passengers.php');
        exit;
    }
}

// Filter bookings
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'all';
$filteredBookings = $bookingHistory;
if ($filter !== 'all') {
    $filteredBookings = array_filter($bookingHistory, function($booking) use ($filter) {
        return $booking['status'] === $filter;
    });
}

// Search bookings
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
if (!empty($search)) {
    $filteredBookings = array_filter($filteredBookings, function($booking) use ($search) {
        return stripos($booking['reference'], $search) !== false ||
               stripos($booking['bus_name'], $search) !== false ||
               stripos($booking['from'], $search) !== false ||
               stripos($booking['to'], $search) !== false;
    });
}

// Pagination
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$perPage = 5;
$totalBookings = count($filteredBookings);
$totalPages = ceil($totalBookings / $perPage);
$offset = ($page - 1) * $perPage;
$paginatedBookings = array_slice($filteredBookings, $offset, $perPage);

// Statistics
$totalBookingsCount = count($bookingHistory);
$completedBookings = count(array_filter($bookingHistory, function($b) { return $b['status'] === 'completed'; }));
$upcomingBookings = count(array_filter($bookingHistory, function($b) { return $b['status'] === 'upcoming'; }));
$cancelledBookings = count(array_filter($bookingHistory, function($b) { return $b['status'] === 'cancelled'; }));
$totalSpent = array_sum(array_column($bookingHistory, 'total_amount'));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Dashboard - Bus Booking System</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f2f5;
            line-height: 1.6;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px;
        }

        /* Header */
        header {
            background: #2c3e50;
            color: white;
            padding: 15px 0;
            margin-bottom: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        header .container {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header h1 a {
            color: white;
            text-decoration: none;
            font-size: 24px;
        }

        nav ul {
            list-style: none;
            display: flex;
            gap: 15px;
        }

        nav ul li a {
            color: white;
            text-decoration: none;
            padding: 8px 15px;
            border-radius: 5px;
            transition: background 0.3s;
        }

        nav ul li a:hover {
            background: #34495e;
        }

        nav ul li a.active {
            background: #3498db;
        }

        /* Alert Messages */
        .alert {
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 1px solid transparent;
            display: flex;
            justify-content: space-between;
            align-items: center;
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
            font-weight: bold;
            font-size: 20px;
            color: inherit;
            opacity: 0.5;
            transition: opacity 0.3s;
        }

        .alert .close-btn:hover {
            opacity: 1;
        }

        /* Dashboard Grid */
        .dashboard-grid {
            display: grid;
            grid-template-columns: 300px 1fr;
            gap: 30px;
        }

        /* Profile Sidebar */
        .profile-sidebar {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
            height: fit-content;
            position: sticky;
            top: 20px;
        }

        .profile-picture {
            text-align: center;
            margin-bottom: 20px;
        }

        .profile-picture img {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            border: 4px solid #3498db;
            object-fit: cover;
        }

        .profile-name {
            text-align: center;
            font-size: 20px;
            font-weight: 600;
            color: #2c3e50;
        }

        .profile-email {
            text-align: center;
            color: #7f8c8d;
            font-size: 14px;
            margin-bottom: 20px;
        }

        .profile-stats {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin: 20px 0;
        }

        .stat-item {
            background: #f8f9fa;
            padding: 12px;
            border-radius: 8px;
            text-align: center;
        }

        .stat-item .number {
            font-size: 20px;
            font-weight: 700;
            color: #2c3e50;
        }

        .stat-item .label {
            font-size: 12px;
            color: #7f8c8d;
            text-transform: uppercase;
        }

        .membership-badge {
            text-align: center;
            padding: 10px;
            background: linear-gradient(135deg, #f39c12, #e67e22);
            border-radius: 8px;
            color: white;
            margin: 15px 0;
        }

        .membership-badge .tier {
            font-size: 18px;
            font-weight: 700;
        }

        .membership-badge .points {
            font-size: 14px;
        }

        .sidebar-menu {
            list-style: none;
            margin-top: 20px;
            border-top: 1px solid #ecf0f1;
            padding-top: 20px;
        }

        .sidebar-menu li {
            padding: 10px 15px;
            border-radius: 8px;
            cursor: pointer;
            transition: background 0.3s;
            display: flex;
            align-items: center;
            gap: 10px;
            color: #2c3e50;
        }

        .sidebar-menu li:hover {
            background: #ebf5fb;
        }

        .sidebar-menu li.active {
            background: #3498db;
            color: white;
        }

        .sidebar-menu li i {
            width: 20px;
        }

        /* Main Content */
        .main-content {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .page-header h2 {
            color: #2c3e50;
            font-size: 24px;
        }

        .page-header .subtitle {
            color: #7f8c8d;
            font-size: 14px;
        }

        /* Quick Stats */
        .quick-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 25px;
        }

        .quick-stat-card {
            background: #f8f9fa;
            padding: 15px 20px;
            border-radius: 8px;
            border-left: 4px solid #3498db;
            transition: transform 0.3s;
        }

        .quick-stat-card:hover {
            transform: translateY(-3px);
        }

        .quick-stat-card .stat-number {
            font-size: 24px;
            font-weight: 700;
            color: #2c3e50;
        }

        .quick-stat-card .stat-label {
            font-size: 13px;
            color: #7f8c8d;
        }

        .quick-stat-card .stat-icon {
            float: right;
            font-size: 30px;
            opacity: 0.3;
        }

        /* Filters */
        .filters {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .filter-btn {
            padding: 8px 20px;
            border: 2px solid #e1e5ea;
            background: white;
            border-radius: 20px;
            cursor: pointer;
            transition: all 0.3s;
            font-size: 14px;
            font-weight: 500;
        }

        .filter-btn:hover {
            border-color: #3498db;
        }

        .filter-btn.active {
            background: #3498db;
            border-color: #3498db;
            color: white;
        }

        .search-box {
            display: flex;
            gap: 10px;
            margin-left: auto;
        }

        .search-box input {
            padding: 8px 15px;
            border: 2px solid #e1e5ea;
            border-radius: 20px;
            font-size: 14px;
            min-width: 200px;
        }

        .search-box input:focus {
            outline: none;
            border-color: #3498db;
        }

        .search-box button {
            padding: 8px 20px;
            background: #3498db;
            color: white;
            border: none;
            border-radius: 20px;
            cursor: pointer;
            transition: background 0.3s;
        }

        .search-box button:hover {
            background: #2980b9;
        }

        /* Booking Cards */
        .booking-card {
            border: 1px solid #ecf0f1;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 15px;
            transition: all 0.3s;
        }

        .booking-card:hover {
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            transform: translateY(-2px);
        }

        .booking-card-header {
            display: flex;
            justify-content: space-between;
            align-items: start;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 15px;
        }

        .booking-reference {
            font-size: 13px;
            color: #7f8c8d;
        }

        .booking-reference strong {
            color: #2c3e50;
        }

        .booking-status {
            padding: 4px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .status-completed {
            background: #d4edda;
            color: #155724;
        }

        .status-upcoming {
            background: #d1ecf1;
            color: #0c5460;
        }

        .status-cancelled {
            background: #f8d7da;
            color: #721c24;
        }

        .booking-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
            margin: 15px 0;
            padding: 15px 0;
            border-top: 1px solid #ecf0f1;
            border-bottom: 1px solid #ecf0f1;
        }

        .detail-item .label {
            font-size: 12px;
            color: #7f8c8d;
            text-transform: uppercase;
        }

        .detail-item .value {
            font-size: 15px;
            font-weight: 500;
            color: #2c3e50;
        }

        .booking-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        .booking-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .btn {
            padding: 6px 15px;
            border: none;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .btn-sm {
            padding: 5px 12px;
            font-size: 12px;
        }

        .btn-primary {
            background: #3498db;
            color: white;
        }

        .btn-primary:hover {
            background: #2980b9;
        }

        .btn-success {
            background: #27ae60;
            color: white;
        }

        .btn-success:hover {
            background: #229954;
        }

        .btn-danger {
            background: #e74c3c;
            color: white;
        }

        .btn-danger:hover {
            background: #c0392b;
        }

        .btn-warning {
            background: #f39c12;
            color: white;
        }

        .btn-warning:hover {
            background: #e67e22;
        }

        .btn-secondary {
            background: #95a5a6;
            color: white;
        }

        .btn-secondary:hover {
            background: #7f8c8d;
        }

        .btn-outline {
            background: transparent;
            border: 2px solid #3498db;
            color: #3498db;
        }

        .btn-outline:hover {
            background: #3498db;
            color: white;
        }

        /* Rating Stars */
        .rating-stars {
            display: inline-flex;
            gap: 3px;
            cursor: pointer;
        }

        .rating-stars .star {
            font-size: 20px;
            color: #bdc3c7;
            transition: color 0.3s;
        }

        .rating-stars .star.active {
            color: #f39c12;
        }

        .rating-stars .star:hover {
            color: #f39c12;
        }

        /* Saved Passengers */
        .passenger-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 15px;
            margin-top: 15px;
        }

        .passenger-card {
            border: 1px solid #ecf0f1;
            border-radius: 8px;
            padding: 15px;
            transition: all 0.3s;
        }

        .passenger-card:hover {
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            transform: translateY(-2px);
        }

        .passenger-card .name {
            font-weight: 600;
            color: #2c3e50;
            font-size: 16px;
        }

        .passenger-card .details {
            font-size: 13px;
            color: #7f8c8d;
            margin: 5px 0;
        }

        .passenger-card .badge {
            display: inline-block;
            padding: 2px 10px;
            background: #ebf5fb;
            color: #3498db;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 600;
        }

        /* Modal */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }

        .modal.active {
            display: flex;
        }

        .modal-content {
            background: white;
            border-radius: 12px;
            padding: 30px;
            max-width: 500px;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .modal-header h3 {
            color: #2c3e50;
        }

        .modal-close {
            cursor: pointer;
            font-size: 24px;
            color: #7f8c8d;
            transition: color 0.3s;
        }

        .modal-close:hover {
            color: #2c3e50;
        }

        .modal .form-group {
            margin-bottom: 15px;
        }

        .modal .form-group label {
            display: block;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 5px;
            font-size: 14px;
        }

        .modal .form-group input,
        .modal .form-group select {
            width: 100%;
            padding: 8px 12px;
            border: 2px solid #e1e5ea;
            border-radius: 6px;
            font-size: 14px;
            transition: border-color 0.3s;
        }

        .modal .form-group input:focus,
        .modal .form-group select:focus {
            outline: none;
            border-color: #3498db;
        }

        /* Pagination */
        .pagination {
            display: flex;
            justify-content: center;
            gap: 5px;
            margin-top: 20px;
        }

        .pagination .page-link {
            padding: 8px 15px;
            border: 1px solid #e1e5ea;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.3s;
            color: #2c3e50;
            text-decoration: none;
        }

        .pagination .page-link:hover {
            background: #3498db;
            color: white;
            border-color: #3498db;
        }

        .pagination .page-link.active {
            background: #3498db;
            color: white;
            border-color: #3498db;
        }

        .pagination .page-link.disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        /* Tabs */
        .tabs {
            display: flex;
            gap: 5px;
            border-bottom: 2px solid #ecf0f1;
            margin-bottom: 20px;
        }

        .tab {
            padding: 10px 20px;
            cursor: pointer;
            border-bottom: 3px solid transparent;
            transition: all 0.3s;
            color: #7f8c8d;
            font-weight: 500;
        }

        .tab:hover {
            color: #2c3e50;
        }

        .tab.active {
            color: #3498db;
            border-bottom-color: #3498db;
        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
        }

        .empty-state .icon {
            font-size: 60px;
            margin-bottom: 15px;
            opacity: 0.5;
        }

        .empty-state h3 {
            color: #2c3e50;
            margin-bottom: 10px;
        }

        .empty-state p {
            color: #7f8c8d;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .dashboard-grid {
                grid-template-columns: 1fr;
            }

            .profile-sidebar {
                position: static;
                display: grid;
                grid-template-columns: auto 1fr;
                gap: 20px;
                align-items: start;
            }

            .profile-picture {
                margin-bottom: 0;
            }

            .profile-stats {
                grid-template-columns: 1fr 1fr 1fr;
            }
        }

        @media (max-width: 768px) {
            header .container {
                flex-direction: column;
                gap: 15px;
            }

            nav ul {
                flex-wrap: wrap;
                justify-content: center;
            }

            .profile-sidebar {
                grid-template-columns: 1fr;
                text-align: center;
            }

            .profile-stats {
                grid-template-columns: 1fr 1fr;
            }

            .booking-details {
                grid-template-columns: 1fr 1fr;
            }

            .filters {
                flex-direction: column;
            }

            .search-box {
                margin-left: 0;
                width: 100%;
            }

            .search-box input {
                flex: 1;
                min-width: auto;
            }

            .page-header {
                flex-direction: column;
                align-items: stretch;
            }

            .booking-footer {
                flex-direction: column;
                align-items: stretch;
            }

            .booking-actions {
                justify-content: center;
            }

            .passenger-grid {
                grid-template-columns: 1fr;
            }

            .quick-stats {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 480px) {
            .profile-stats {
                grid-template-columns: 1fr;
            }

            .quick-stats {
                grid-template-columns: 1fr;
            }

            .booking-details {
                grid-template-columns: 1fr;
            }

            .modal-content {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <h1><a href="index.php">🚌 Bus Booking System</a></h1>
            <nav>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="search.php">Search Buses</a></li>
                    <li><a href="bookings.php">My Bookings</a></li>
                    <li><a href="passengers.php" class="active">Dashboard</a></li>
                    <li><a href="logout.php">Logout</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <div class="container">
        <!-- Alert Messages -->
        <?php if (isset($_SESSION['success_message'])): ?>
            <div class="alert alert-success">
                <?php 
                echo htmlspecialchars($_SESSION['success_message']);
                unset($_SESSION['success_message']);
                ?>
                <span class="close-btn" onclick="this.parentElement.style.display='none'">&times;</span>
            </div>
        <?php endif; ?>
        
        <?php if (isset($_SESSION['error_message'])): ?>
            <div class="alert alert-error">
                <?php 
                echo htmlspecialchars($_SESSION['error_message']);
                unset($_SESSION['error_message']);
                ?>
                <span class="close-btn" onclick="this.parentElement.style.display='none'">&times;</span>
            </div>
        <?php endif; ?>

        <!-- Dashboard Grid -->
        <div class="dashboard-grid">
            <!-- Profile Sidebar -->
            <div class="profile-sidebar">
                <div class="profile-picture">
                    <img src="<?php echo $passengerData['profile_picture']; ?>" alt="Profile Picture">
                </div>
                <div class="profile-name"><?php echo htmlspecialchars($passengerData['name']); ?></div>
                <div class="profile-email"><?php echo htmlspecialchars($passengerData['email']); ?></div>
                
                <div class="membership-badge">
                    <div class="tier">🏆 <?php echo $passengerData['membership_tier']; ?> Member</div>
                    <div class="points">⭐ <?php echo number_format($passengerData['loyalty_points']); ?> Loyalty Points</div>
                </div>
                
                <div class="profile-stats">
                    <div class="stat-item">
                        <div class="number"><?php echo $passengerData['total_bookings']; ?></div>
                        <div class="label">Bookings</div>
                    </div>
                    <div class="stat-item">
                        <div class="number">$<?php echo number_format($passengerData['total_spent'], 2); ?></div>
                        <div class="label">Total Spent</div>
                    </div>
                </div>
                
                <ul class="sidebar-menu">
                    <li class="active" onclick="showTab('bookings')">
                        <i class="fas fa-ticket-alt"></i> My Bookings
                    </li>
                    <li onclick="showTab('profile')">
                        <i class="fas fa-user"></i> Profile
                    </li>
                    <li onclick="showTab('passengers')">
                        <i class="fas fa-users"></i> Saved Passengers
                    </li>
                    <li onclick="showTab('settings')">
                        <i class="fas fa-cog"></i> Settings
                    </li>
                </ul>
            </div>

            <!-- Main Content -->
            <div class="main-content">
                <!-- Tab: Bookings -->
                <div id="tab-bookings" class="tab-content active">
                    <div class="page-header">
                        <div>
                            <h2>