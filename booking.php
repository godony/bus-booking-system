<?php
// Start session
session_start();

// Set error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Helper function for safe htmlspecialchars
function safeHtml($value) {
    if ($value === null || $value === '') {
        return '';
    }
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

// Check if user is logged in (redirect if not)
$isLoggedIn = isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
if (!$isLoggedIn) {
    $_SESSION['error_message'] = 'Please login to book a ticket.';
    header('Location: login.php');
    exit;
}

$userId = $_SESSION['user_id'] ?? 1;
$userName = $_SESSION['user_name'] ?? 'User';
$userEmail = $_SESSION['user_email'] ?? 'user@example.com';

// Get bus ID from URL
$busId = isset($_GET['bus_id']) ? intval($_GET['bus_id']) : 0;

// Sample bus data (in real app, this would come from database)
$busData = [
    1 => [
        'id' => 1,
        'name' => 'Global Coaches',
        'operator' => 'Global Travels Ltd',
        'from' => 'Kampala',
        'to' => 'Mbarara',
        'departure_date' => date('Y-m-d', strtotime('+1 day')),
        'departure_time' => '07:00 AM',
        'arrival_time' => '11:30 AM',
        'duration' => '4h 30m',
        'price' => 35000,
        'total_seats' => 40,
        'seats_available' => 12,
        'bus_type' => 'AC Standard',
        'rating' => 4.5,
        'amenities' => ['WiFi', 'AC', 'TV', 'Water', 'Charging Ports'],
        'image' => '🚌',
        'description' => 'Comfortable AC bus with professional drivers. Regular maintenance and safety checks.',
        'contact' => '+256 700 123456'
    ],
    2 => [
        'id' => 2,
        'name' => 'YY Coaches',
        'operator' => 'YY Travels Ltd',
        'from' => 'Kampala',
        'to' => 'Lira',
        'departure_date' => date('Y-m-d', strtotime('+1 day')),
        'departure_time' => '07:30 AM',
        'arrival_time' => '02:00 PM',
        'duration' => '6h 30m',
        'price' => 38000,
        'total_seats' => 35,
        'seats_available' => 8,
        'bus_type' => 'AC Standard',
        'rating' => 4.3,
        'amenities' => ['WiFi', 'AC', 'TV', 'Snacks'],
        'image' => '🚍',
        'description' => 'Reliable bus service with excellent customer care. Regular schedules and comfortable seats.',
        'contact' => '+256 700 123457'
    ],
    3 => [
        'id' => 3,
        'name' => 'Global Coaches',
        'operator' => 'Global Travels Ltd',
        'from' => 'Kampala',
        'to' => 'Nairobi',
        'departure_date' => date('Y-m-d', strtotime('+2 days')),
        'departure_time' => '06:30 AM',
        'arrival_time' => '06:00 PM',
        'duration' => '11h 30m',
        'price' => 115000,
        'total_seats' => 45,
        'seats_available' => 3,
        'bus_type' => 'AC Luxury',
        'rating' => 4.8,
        'amenities' => ['WiFi', 'AC', 'TV', 'Meal', 'Blanket', 'Charging Ports'],
        'image' => '🌟',
        'description' => 'Luxury cross-border service with premium amenities. Perfect for international travel.',
        'contact' => '+256 700 123456'
    ],
    4 => [
        'id' => 4,
        'name' => 'Link Bus Services',
        'operator' => 'Link Travels Ltd',
        'from' => 'Kampala',
        'to' => 'Fort Portal',
        'departure_date' => date('Y-m-d', strtotime('+1 day')),
        'departure_time' => '07:15 AM',
        'arrival_time' => '01:45 PM',
        'duration' => '6h 30m',
        'price' => 32000,
        'total_seats' => 30,
        'seats_available' => 15,
        'bus_type' => 'Standard',
        'rating' => 4.1,
        'amenities' => ['AC', 'TV', 'Water'],
        'image' => '🔄',
        'description' => 'Affordable and reliable bus service with daily departures. Comfortable seating.',
        'contact' => '+256 700 123458'
    ]
];

// Check if bus exists
if (!isset($busData[$busId])) {
    $_SESSION['error_message'] = 'Bus not found. Please search again.';
    header('Location: search.php');
    exit;
}

$bus = $busData[$busId];

// Simulate booked seats (in real app, these come from database)
$bookedSeats = [2, 5, 8, 12, 15, 18, 22, 25, 28];
$selectedSeats = [];

// Handle booking steps
$step = isset($_GET['step']) ? intval($_GET['step']) : 1;
$errorMessage = '';
$successMessage = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = isset($_POST['action']) ? $_POST['action'] : '';
    
    // Step 1: Select Seats
    if ($action === 'select_seats') {
        $selectedSeats = isset($_POST['seats']) ? $_POST['seats'] : [];
        $selectedSeats = array_filter($selectedSeats, function($seat) use ($bus) {
            return $seat >= 1 && $seat <= $bus['total_seats'];
        });
        
        if (empty($selectedSeats)) {
            $errorMessage = 'Please select at least one seat.';
        } elseif (count($selectedSeats) > $bus['seats_available']) {
            $errorMessage = 'Selected seats exceed available seats.';
        } else {
            $_SESSION['selected_seats'] = $selectedSeats;
            header('Location: booking.php?bus_id=' . $busId . '&step=2');
            exit;
        }
    }
    
    // Step 2: Passenger Details
    if ($action === 'passenger_details') {
        $passengerNames = isset($_POST['passenger_name']) ? $_POST['passenger_name'] : [];
        $passengerAges = isset($_POST['passenger_age']) ? $_POST['passenger_age'] : [];
        $passengerGenders = isset($_POST['passenger_gender']) ? $_POST['passenger_gender'] : [];
        
        $valid = true;
        $passengers = [];
        
        for ($i = 0; $i < count($passengerNames); $i++) {
            if (empty(trim($passengerNames[$i])) || empty($passengerAges[$i]) || empty($passengerGenders[$i])) {
                $valid = false;
                break;
            }
            $passengers[] = [
                'name' => safeHtml(trim($passengerNames[$i])),
                'age' => intval($passengerAges[$i]),
                'gender' => safeHtml($passengerGenders[$i])
            ];
        }
        
        if (!$valid || empty($passengers)) {
            $errorMessage = 'Please fill in all passenger details correctly.';
        } else {
            $_SESSION['passenger_details'] = $passengers;
            $_SESSION['total_passengers'] = count($passengers);
            $_SESSION['total_amount'] = count($passengers) * $bus['price'];
            header('Location: booking.php?bus_id=' . $busId . '&step=3');
            exit;
        }
    }
    
    // Step 3: Confirm Booking
    if ($action === 'confirm_booking') {
        $selectedSeats = $_SESSION['selected_seats'] ?? [];
        $passengers = $_SESSION['passenger_details'] ?? [];
        $totalAmount = $_SESSION['total_amount'] ?? 0;
        
        if (empty($selectedSeats) || empty($passengers)) {
            $errorMessage = 'Booking data missing. Please start over.';
        } else {
            // Generate booking reference
            $bookingRef = 'BK' . date('Ymd') . strtoupper(substr(uniqid(), -6));
            
            // In real app, save to database here
            $_SESSION['booking_reference'] = $bookingRef;
            $_SESSION['booking_confirmed'] = true;
            
            header('Location: booking.php?bus_id=' . $busId . '&step=4');
            exit;
        }
    }
    
    // Step 4: Print or Download
    if ($action === 'print_ticket') {
        // Just redirect to confirmation page
        header('Location: booking.php?bus_id=' . $busId . '&step=4');
        exit;
    }
}

// Get session data for steps 2-4
$selectedSeats = $_SESSION['selected_seats'] ?? [];
$passengerDetails = $_SESSION['passenger_details'] ?? [];
$totalAmount = $_SESSION['total_amount'] ?? 0;
$bookingReference = $_SESSION['booking_reference'] ?? '';
$bookingConfirmed = $_SESSION['booking_confirmed'] ?? false;

// Calculate seat count
$seatCount = count($selectedSeats);
$totalPassengers = $_SESSION['total_passengers'] ?? $seatCount;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Ticket - <?php echo safeHtml($bus['name']); ?></title>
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
            line-height: 1.6;
        }

        .container {
            max-width: 1200px;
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
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0;
            flex-wrap: wrap;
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

        .nav-user i {
            font-size: 18px;
            color: #e67e22;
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
            color: inherit;
        }

        .alert .close-btn:hover {
            opacity: 1;
        }

        /* Booking Steps */
        .steps {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
            background: white;
            padding: 20px 30px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
            flex-wrap: wrap;
            gap: 10px;
        }

        .step {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #95a5a6;
            position: relative;
        }

        .step.active {
            color: #2c3e50;
        }

        .step.completed {
            color: #27ae60;
        }

        .step-number {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: #ecf0f1;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 14px;
        }

        .step.active .step-number {
            background: #e67e22;
            color: white;
        }

        .step.completed .step-number {
            background: #27ae60;
            color: white;
        }

        .step-label {
            font-size: 14px;
            font-weight: 500;
        }

        /* Booking Container */
        .booking-container {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 25px;
        }

        .main-content {
            background: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
        }

        .sidebar {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
            height: fit-content;
            position: sticky;
            top: 90px;
        }

        /* Step 1: Seat Selection */
        .seat-grid {
            display: grid;
            grid-template-columns: repeat(8, 1fr);
            gap: 10px;
            margin: 20px 0;
        }

        .seat {
            aspect-ratio: 1;
            border: 2px solid #bdc3c7;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            background: white;
            color: #2c3e50;
            user-select: none;
        }

        .seat:hover:not(.booked) {
            transform: scale(1.05);
        }

        .seat.available {
            border-color: #27ae60;
        }

        .seat.available:hover {
            background: #27ae60;
            color: white;
        }

        .seat.selected {
            background: #e67e22;
            border-color: #e67e22;
            color: white;
            transform: scale(1.05);
        }

        .seat.booked {
            background: #ecf0f1;
            border-color: #bdc3c7;
            color: #95a5a6;
            cursor: not-allowed;
        }

        .seat-legend {
            display: flex;
            gap: 20px;
            margin: 15px 0;
            flex-wrap: wrap;
        }

        .seat-legend-item {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
        }

        .seat-legend-item .seat-box {
            width: 25px;
            height: 25px;
            border-radius: 4px;
            border: 2px solid #bdc3c7;
        }

        .seat-legend-item .seat-box.available {
            border-color: #27ae60;
        }

        .seat-legend-item .seat-box.selected {
            background: #e67e22;
            border-color: #e67e22;
        }

        .seat-legend-item .seat-box.booked {
            background: #ecf0f1;
            border-color: #bdc3c7;
        }

        /* Forms */
        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 5px;
            font-size: 14px;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 10px 12px;
            border: 2px solid #e1e5ea;
            border-radius: 8px;
            font-size: 14px;
            transition: border-color 0.3s;
        }

        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #e67e22;
        }

        .passenger-form {
            border: 1px solid #ecf0f1;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .passenger-form h4 {
            color: #2c3e50;
            margin-bottom: 15px;
        }

        .passenger-form .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        /* Buttons */
        .btn {
            padding: 12px 30px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }

        .btn-primary {
            background: #e67e22;
            color: white;
        }

        .btn-primary:hover {
            background: #d35400;
            transform: translateY(-2px);
        }

        .btn-success {
            background: #27ae60;
            color: white;
        }

        .btn-success:hover {
            background: #229954;
            transform: translateY(-2px);
        }

        .btn-danger {
            background: #e74c3c;
            color: white;
        }

        .btn-danger:hover {
            background: #c0392b;
            transform: translateY(-2px);
        }

        .btn-secondary {
            background: #95a5a6;
            color: white;
        }

        .btn-secondary:hover {
            background: #7f8c8d;
        }

        .btn-block {
            width: 100%;
        }

        .btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        .btn-group {
            display: flex;
            gap: 15px;
            margin-top: 20px;
            flex-wrap: wrap;
        }

        /* Sidebar */
        .sidebar h3 {
            color: #2c3e50;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #ecf0f1;
        }

        .trip-detail {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #ecf0f1;
            font-size: 14px;
        }

        .trip-detail .label {
            color: #7f8c8d;
        }

        .trip-detail .value {
            font-weight: 500;
            color: #2c3e50;
        }

        .selected-seats-display {
            display: flex;
            flex-wrap: wrap;
            gap: 5px;
            margin: 10px 0;
        }

        .selected-seat-badge {
            padding: 4px 10px;
            background: #e67e22;
            color: white;
            border-radius: 15px;
            font-size: 12px;
            font-weight: 600;
        }

        .total-amount {
            font-size: 24px;
            font-weight: 700;
            color: #2c3e50;
            text-align: right;
            padding: 15px 0;
            border-top: 2px solid #ecf0f1;
            margin-top: 15px;
        }

        .total-amount .currency {
            font-size: 18px;
            color: #7f8c8d;
        }

        .amenities-list {
            display: flex;
            flex-wrap: wrap;
            gap: 5px;
            margin-top: 10px;
        }

        .amenity-tag {
            background: #ebf5fb;
            padding: 3px 10px;
            border-radius: 15px;
            font-size: 12px;
            color: #2c3e50;
        }

        /* Step 4: Confirmation */
        .confirmation-card {
            text-align: center;
            padding: 20px;
        }

        .confirmation-card .icon {
            font-size: 80px;
            margin-bottom: 15px;
        }

        .confirmation-card h2 {
            color: #27ae60;
            margin-bottom: 10px;
        }

        .confirmation-details {
            text-align: left;
            margin: 20px 0;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 8px;
        }

        .confirmation-details .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #ecf0f1;
        }

        .confirmation-details .detail-row:last-child {
            border-bottom: none;
        }

        .confirmation-details .label {
            color: #7f8c8d;
        }

        .confirmation-details .value {
            font-weight: 600;
            color: #2c3e50;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .booking-container {
                grid-template-columns: 1fr;
            }

            .sidebar {
                position: static;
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

            .seat-grid {
                grid-template-columns: repeat(6, 1fr);
            }

            .passenger-form .form-row {
                grid-template-columns: 1fr;
            }

            .steps {
                flex-direction: column;
                align-items: flex-start;
            }

            .btn-group {
                flex-direction: column;
            }

            .btn-group .btn {
                width: 100%;
            }
        }

        @media (max-width: 480px) {
            .seat-grid {
                grid-template-columns: repeat(4, 1fr);
            }

            .container {
                padding: 10px;
            }

            .main-content {
                padding: 15px;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav>
        <div class="nav-container">
            <a href="/bus-booking-system/index.php" class="nav-brand">
                <i class="fas fa-bus"></i> Bus Booking
            </a>
            
            <div class="mobile-toggle" onclick="toggleMenu()">
                <i class="fas fa-bars"></i>
            </div>

            <div class="nav-links" id="navLinks">
                <a href="/bus-booking-system/index.php"><i class="fas fa-home"></i> Home</a>
                <a href="/bus-booking-system/search.php"><i class="fas fa-search"></i> Search</a>
                <a href="/bus-booking-system/bookings.php"><i class="fas fa-ticket-alt"></i> Bookings</a>
                <a href="/bus-booking-system/offers.php"><i class="fas fa-gift"></i> Offers</a>
                <?php if ($isLoggedIn): ?>
                    <a href="/bus-booking-system/dashboard.php"><i class="fas fa-user"></i> Dashboard</a>
                    <a href="/bus-booking-system/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
                <?php else: ?>
                    <a href="/bus-booking-system/login.php"><i class="fas fa-sign-in-alt"></i> Login</a>
                    <a href="/bus-booking-system/register.php"><i class="fas fa-user-plus"></i> Register</a>
                <?php endif; ?>
            </div>

            <div class="nav-user">
                <i class="fas fa-user-circle"></i>
                <span><?php echo safeHtml($userName); ?></span>
            </div>
        </div>
    </nav>

    <div class="container">
        <!-- Error/Success Messages -->
        <?php if ($errorMessage): ?>
            <div class="alert alert-error">
                <?php echo safeHtml($errorMessage); ?>
                <button class="close-btn" onclick="this.parentElement.style.display='none'">&times;</button>
            </div>
        <?php endif; ?>

        <?php if ($successMessage): ?>
            <div class="alert alert-success">
                <?php echo safeHtml($successMessage); ?>
                <button class="close-btn" onclick="this.parentElement.style.display='none'">&times;</button>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['success_message'])): ?>
            <div class="alert alert-success">
                <?php echo safeHtml($_SESSION['success_message']); ?>
                <button class="close-btn" onclick="this.parentElement.style.display='none'">&times;</button>
            </div>
            <?php unset($_SESSION['success_message']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['error_message'])): ?>
            <div class="alert alert-error">
                <?php echo safeHtml($_SESSION['error_message']); ?>
                <button class="close-btn" onclick="this.parentElement.style.display='none'">&times;</button>
            </div>
            <?php unset($_SESSION['error_message']); ?>
        <?php endif; ?>

        <!-- Booking Steps -->
        <div class="steps">
            <div class="step <?php echo $step >= 1 ? ($step > 1 ? 'completed' : 'active') : ''; ?>">
                <span class="step-number"><?php echo $step > 1 ? '✓' : '1'; ?></span>
                <span class="step-label">Select Seats</span>
            </div>
            <div class="step <?php echo $step >= 2 ? ($step > 2 ? 'completed' : 'active') : ''; ?>">
                <span class="step-number"><?php echo $step > 2 ? '✓' : '2'; ?></span>
                <span class="step-label">Passenger Details</span>
            </div>
            <div class="step <?php echo $step >= 3 ? ($step > 3 ? 'completed' : 'active') : ''; ?>">
                <span class="step-number"><?php echo $step > 3 ? '✓' : '3'; ?></span>
                <span class="step-label">Confirm Booking</span>
            </div>
            <div class="step <?php echo $step == 4 ? 'completed' : ''; ?>">
                <span class="step-number">4</span>
                <span class="step-label">Confirmation</span>
            </div>
        </div>

        <!-- Booking Container -->
        <div class="booking-container">
            <!-- Main Content -->
            <div class="main-content">
                <?php if ($step == 4 && $bookingConfirmed): ?>
                    <!-- Step 4: Confirmation -->
                    <div class="confirmation-card">
                        <div class="icon">✅</div>
                        <h2>Booking Confirmed!</h2>
                        <p style="color: #7f8c8d; margin-bottom: 20px;">
                            Your ticket has been booked successfully. Check your email for confirmation.
                        </p>
                        
                        <div class="confirmation-details">
                            <div class="detail-row">
                                <span class="label">Booking Reference</span>
                                <span class="value"><?php echo $bookingReference; ?></span>
                            </div>
                            <div class="detail-row">
                                <span class="label">Bus</span>
                                <span class="value"><?php echo safeHtml($bus['name']); ?></span>
                            </div>
                            <div class="detail-row">
                                <span class="label">Route</span>
                                <span class="value"><?php echo safeHtml($bus['from']); ?> → <?php echo safeHtml($bus['to']); ?></span>
                            </div>
                            <div class="detail-row">
                                <span class="label">Departure</span>
                                <span class="value"><?php echo $bus['departure_time']; ?> on <?php echo date('M d, Y', strtotime($bus['departure_date'])); ?></span>
                            </div>
                            <div class="detail-row">
                                <span class="label">Seats</span>
                                <span class="value"><?php echo implode(', ', $selectedSeats); ?></span>
                            </div>
                            <div class="detail-row">
                                <span class="label">Passengers</span>
                                <span class="value"><?php echo $totalPassengers; ?></span>
                            </div>
                            <div class="detail-row">
                                <span class="label">Total Amount</span>
                                <span class="value">UGX <?php echo number_format($totalAmount); ?></span>
                            </div>
                            <div class="detail-row">
                                <span class="label">Booking Date</span>
                                <span class="value"><?php echo date('M d, Y h:i A'); ?></span>
                            </div>
                        </div>
                        
                        <div class="btn-group" style="justify-content: center;">
                            <button onclick="window.print()" class="btn btn-success">
                                <i class="fas fa-print"></i> Print Ticket
                            </button>
                            <a href="/bus-booking-system/index.php" class="btn btn-primary">
                                <i class="fas fa-home"></i> Home
                            </a>
                            <a href="/bus-booking-system/search.php" class="btn btn-secondary">
                                <i class="fas fa-search"></i> Book Another
                            </a>
                        </div>
                    </div>

                <?php elseif ($step == 3): ?>
                    <!-- Step 3: Confirm Booking -->
                    <div>
                        <h2 style="color: #2c3e50; margin-bottom: 20px;">Confirm Booking</h2>
                        <p style="color: #7f8c8d; margin-bottom: 20px;">
                            Please review your booking details before confirming.
                        </p>

                        <div style="margin-bottom: 20px;">
                            <h4 style="color: #2c3e50; margin-bottom: 10px;">Trip Details</h4>
                            <div style="background: #f8f9fa; padding: 15px; border-radius: 8px;">
                                <p><strong>Bus:</strong> <?php echo safeHtml($bus['name']); ?></p>
                                <p><strong>Route:</strong> <?php echo safeHtml($bus['from']); ?> → <?php echo safeHtml($bus['to']); ?></p>
                                <p><strong>Departure:</strong> <?php echo $bus['departure_time']; ?> on <?php echo date('M d, Y', strtotime($bus['departure_date'])); ?></p>
                                <p><strong>Seats:</strong> <?php echo implode(', ', $selectedSeats); ?></p>
                            </div>
                        </div>

                        <div style="margin-bottom: 20px;">
                            <h4 style="color: #2c3e50; margin-bottom: 10px;">Passenger Details</h4>
                            <?php foreach ($passengerDetails as $index => $passenger): ?>
                                <div style="background: #f8f9fa; padding: 10px 15px; border-radius: 8px; margin-bottom: 5px;">
                                    <strong>Passenger <?php echo $index + 1; ?>:</strong>
                                    <?php echo safeHtml($passenger['name']); ?>
                                    (<?php echo $passenger['age']; ?> years, <?php echo ucfirst($passenger['gender']); ?>)
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <div style="background: #f8f9fa; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                            <div style="display: flex; justify-content: space-between; font-size: 18px;">
                                <strong>Total Amount:</strong>
                                <strong style="color: #e67e22;">UGX <?php echo number_format($totalAmount); ?></strong>
                            </div>
                        </div>

                        <form method="POST">
                            <input type="hidden" name="action" value="confirm_booking">
                            <div class="btn-group">
                                <a href="booking.php?bus_id=<?php echo $busId; ?>&step=2" class="btn btn-secondary">← Back</a>
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-check-circle"></i> Confirm Booking
                                </button>
                            </div>
                        </form>
                    </div>

                <?php elseif ($step == 2): ?>
                    <!-- Step 2: Passenger Details -->
                    <div>
                        <h2 style="color: #2c3e50; margin-bottom: 20px;">Passenger Details</h2>
                        <p style="color: #7f8c8d; margin-bottom: 15px;">
                            Please enter details for <?php echo count($selectedSeats); ?> passenger(s).
                        </p>
                        
                        <form method="POST">
                            <input type="hidden" name="action" value="passenger_details">
                            
                            <?php for ($i = 0; $i < count($selectedSeats); $i++): ?>
                                <div class="passenger-form">
                                    <h4>Passenger <?php echo $i + 1; ?></h4>
                                    <div class="form-row">
                                        <div class="form-group">
                                            <label for="passenger_name_<?php echo $i; ?>">Full Name *</label>
                                            <input type="text" id="passenger_name_<?php echo $i; ?>" 
                                                   name="passenger_name[]" 
                                                   placeholder="Enter passenger name"
                                                   required>
                                        </div>
                                        <div class="form-group">
                                            <label for="passenger_age_<?php echo $i; ?>">Age *</label>
                                            <input type="number" id="passenger_age_<?php echo $i; ?>" 
                                                   name="passenger_age[]" 
                                                   min="1" max="120"
                                                   placeholder="Age"
                                                   required>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="passenger_gender_<?php echo $i; ?>">Gender *</label>
                                        <select id="passenger_gender_<?php echo $i; ?>" name="passenger_gender[]" required>
                                            <option value="">Select Gender</option>
                                            <option value="male">Male</option>
                                            <option value="female">Female</option>
                                            <option value="other">Other</option>
                                        </select>
                                    </div>
                                </div>
                            <?php endfor; ?>
                            
                            <div class="btn-group">
                                <a href="booking.php?bus_id=<?php echo $busId; ?>" class="btn btn-secondary">← Back</a>
                                <button type="submit" class="btn btn-primary">
                                    Continue to Confirm →
                                </button>
                            </div>
                        </form>
                    </div>

                <?php else: ?>
                    <!-- Step 1: Select Seats -->
                    <div>
                        <h2 style="color: #2c3e50; margin-bottom: 10px;">Select Your Seats</h2>
                        <p style="color: #7f8c8d; margin-bottom: 15px;">
                            Bus: <strong><?php echo safeHtml($bus['name']); ?></strong> | 
                            Available: <strong style="color: #27ae60;"><?php echo $bus['seats_available']; ?></strong> seats
                        </p>
                        
                        <div class="seat-legend">
                            <div class="seat-legend-item">
                                <span class="seat-box available"></span>
                                Available
                            </div>
                            <div class="seat-legend-item">
                                <span class="seat-box selected"></span>
                                Selected
                            </div>
                            <div class="seat-legend-item">
                                <span class="seat-box booked"></span>
                                Booked
                            </div>
                        </div>
                        
                        <form method="POST" id="seatForm">
                            <input type="hidden" name="action" value="select_seats">
                            <div class="seat-grid">
                                <?php for ($i = 1; $i <= $bus['total_seats']; $i++): 
                                    $isBooked = in_array($i, $bookedSeats);
                                    $isSelected = in_array($i, $selectedSeats);
                                ?>
                                    <div class="seat <?php 
                                        echo $isBooked ? 'booked' : 'available';
                                        echo $isSelected ? ' selected' : '';
                                    ?>" onclick="toggleSeat(this, <?php echo $i; ?>)">
                                        <?php echo $i; ?>
                                        <input type="checkbox" name="seats[]" value="<?php echo $i; ?>" 
                                               <?php echo $isSelected ? 'checked' : ''; ?>
                                               <?php echo $isBooked ? 'disabled' : ''; ?>
                                               style="display: none;">
                                    </div>
                                <?php endfor; ?>
                            </div>
                            
                            <div id="selectedCount" style="margin: 15px 0; font-weight: 500;">
                                Selected: <span id="countDisplay"><?php echo count($selectedSeats); ?></span> seats
                            </div>
                            
                            <button type="submit" class="btn btn-primary btn-block" 
                                    id="continueBtn" <?php echo count($selectedSeats) == 0 ? 'disabled' : ''; ?>>
                                Continue to Passenger Details →
                            </button>
                        </form>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Sidebar -->
            <div class="sidebar">
                <h3>📋 Booking Summary</h3>
                
                <div class="trip-detail">
                    <span class="label">Bus</span>
                    <span class="value"><?php echo safeHtml($bus['name']); ?></span>
                </div>
                <div class="trip-detail">
                    <span class="label">Operator</span>
                    <span class="value"><?php echo safeHtml($bus['operator']); ?></span>
                </div>
                <div class="trip-detail">
                    <span class="label">Route</span>
                    <span class="value"><?php echo safeHtml($bus['from']); ?> → <?php echo safeHtml($bus['to']); ?></span>
                </div>
                <div class="trip-detail">
                    <span class="label">Departure</span>
                    <span class="value"><?php echo $bus['departure_time']; ?></span>
                </div>
                <div class="trip-detail">
                    <span class="label">Date</span>
                    <span class="value"><?php echo date('M d, Y', strtotime($bus['departure_date'])); ?></span>
                </div>
                <div class="trip-detail">
                    <span class="label">Bus Type</span>
                    <span class="value"><?php echo $bus['bus_type']; ?></span>
                </div>
                
                <?php if (!empty($selectedSeats)): ?>
                    <div class="trip-detail">
                        <span class="label">Selected Seats</span>
                        <span class="value">
                            <div class="selected-seats-display">
                                <?php foreach ($selectedSeats as $seat): ?>
                                    <span class="selected-seat-badge"><?php echo $seat; ?></span>
                                <?php endforeach; ?>
                            </div>
                        </span>
                    </div>
                    <div class="trip-detail">
                        <span class="label">Passengers</span>
                        <span class="value"><?php echo count($selectedSeats); ?></span>
                    </div>
                <?php endif; ?>
                
                <?php if ($step >= 3 && $totalAmount > 0): ?>
                    <div class="total-amount">
                        Total: <span class="currency">UGX</span> <?php echo number_format($totalAmount); ?>
                    </div>
                <?php elseif ($step == 1 || $step == 2): ?>
                    <div class="total-amount" style="font-size: 18px;">
                        Price: <span class="currency">UGX</span> <?php echo number_format($bus['price']); ?> / seat
                    </div>
                <?php endif; ?>
                
                <div style="margin-top: 15px; padding-top: 15px; border-top: 1px solid #ecf0f1;">
                    <h4 style="font-size: 14px; color: #7f8c8d; margin-bottom: 10px;">Amenities</h4>
                    <div class="amenities-list">
                        <?php foreach ($bus['amenities'] as $amenity): ?>
                            <span class="amenity-tag">
                                <i class="fas fa-check-circle" style="color: #27ae60;"></i>
                                <?php echo $amenity; ?>
                            </span>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div style="margin-top: 15px; padding-top: 15px; border-top: 1px solid #ecf0f1;">
                    <p style="font-size: 12px; color: #7f8c8d;">
                        <i class="fas fa-phone"></i> <?php echo $bus['contact']; ?>
                    </p>
                    <p style="font-size: 12px; color: #7f8c8d; margin-top: 5px;">
                        <i class="fas fa-star" style="color: #f39c12;"></i> Rating: <?php echo $bus['rating']; ?>/5
                    </p>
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

        // Close mobile menu on link click
        document.querySelectorAll('#navLinks a').forEach(link => {
            link.addEventListener('click', () => {
                document.getElementById('navLinks').classList.remove('open');
            });
        });

        // Seat selection
        function toggleSeat(element, seatNumber) {
            const checkbox = element.querySelector('input[type="checkbox"]');
            if (checkbox.disabled) return;
            
            checkbox.checked = !checkbox.checked;
            if (checkbox.checked) {
                element.classList.add('selected');
                element.classList.remove('available');
            } else {
                element.classList.remove('selected');
                element.classList.add('available');
            }
            
            updateCount();
        }
        
        function updateCount() {
            const checkboxes = document.querySelectorAll('input[name="seats[]"]:checked');
            const count = checkboxes.length;
            const countDisplay = document.getElementById('countDisplay');
            const continueBtn = document.getElementById('continueBtn');
            
            if (countDisplay) {
                countDisplay.textContent = count;
            }
            
            if (continueBtn) {
                continueBtn.disabled = count === 0;
            }
        }

        // Auto-close alerts after 5 seconds
        setTimeout(() => {
            document.querySelectorAll('.alert').forEach(alert => {
                setTimeout(() => {
                    alert.style.display = 'none';
                }, 5000);
            });
        }, 1000);

        // Initialize count on page load
        document.addEventListener('DOMContentLoaded', function() {
            updateCount();
        });
    </script>
</body>
</html>