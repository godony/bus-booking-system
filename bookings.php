<?php
// Start session
session_start();

// Set error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Include database configuration
// require_once 'config/database.php';

// Check if user is logged in (redirect if not)
$isLoggedIn = isset($_SESSION['user_id']);
if (!$isLoggedIn) {
    $_SESSION['error_message'] = 'Please login to book a ticket.';
    header('Location: login.php');
    exit;
}

$userName = $_SESSION['user_name'] ?? 'User';
$userId = $_SESSION['user_id'] ?? 1; // Default for demo

// Sample bus data (in real app, this would come from database)
$busData = [
    1 => [
        'id' => 1,
        'bus_name' => 'Green Line Express',
        'operator' => 'Green Travels',
        'from' => 'New York',
        'to' => 'Boston',
        'departure' => '08:00 AM',
        'arrival' => '11:30 AM',
        'duration' => '3h 30m',
        'price' => 45.00,
        'total_seats' => 40,
        'seats_available' => 12,
        'bus_type' => 'AC Sleeper',
        'rating' => 4.5,
        'amenities' => ['WiFi', 'AC', 'TV', 'Water', 'Blanket']
    ],
    2 => [
        'id' => 2,
        'bus_name' => 'Blue Line Shuttle',
        'operator' => 'Blue Travels',
        'from' => 'New York',
        'to' => 'Washington DC',
        'departure' => '09:30 AM',
        'arrival' => '02:00 PM',
        'duration' => '4h 30m',
        'price' => 55.00,
        'total_seats' => 35,
        'seats_available' => 8,
        'bus_type' => 'AC Seater',
        'rating' => 4.2,
        'amenities' => ['WiFi', 'AC', 'TV']
    ],
    3 => [
        'id' => 3,
        'bus_name' => 'Red Line Express',
        'operator' => 'Red Travels',
        'from' => 'New York',
        'to' => 'Philadelphia',
        'departure' => '10:00 AM',
        'arrival' => '12:30 PM',
        'duration' => '2h 30m',
        'price' => 35.00,
        'total_seats' => 30,
        'seats_available' => 5,
        'bus_type' => 'Non-AC Seater',
        'rating' => 3.8,
        'amenities' => ['TV', 'Water']
    ],
    4 => [
        'id' => 4,
        'bus_name' => 'Silver Line Express',
        'operator' => 'Silver Travels',
        'from' => 'New York',
        'to' => 'Chicago',
        'departure' => '06:00 AM',
        'arrival' => '12:00 PM',
        'duration' => '6h 0m',
        'price' => 75.00,
        'total_seats' => 45,
        'seats_available' => 3,
        'bus_type' => 'AC Sleeper',
        'rating' => 4.8,
        'amenities' => ['WiFi', 'AC', 'TV', 'Water', 'Blanket', 'Meal']
    ]
];

// Initialize booking variables
$busId = isset($_GET['bus_id']) ? intval($_GET['bus_id']) : 0;
$bus = isset($busData[$busId]) ? $busData[$busId] : null;
$selectedSeats = [];
$passengerDetails = [];
$bookingStep = 1; // 1: Select Seats, 2: Passenger Details, 3: Payment, 4: Confirmation
$totalAmount = 0;
$bookingReference = '';

// Handle booking process
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = isset($_POST['action']) ? $_POST['action'] : '';
    
    // Step 1: Select Seats
    if ($action === 'select_seats') {
        $selectedSeats = isset($_POST['seats']) ? $_POST['seats'] : [];
        $selectedSeats = array_filter($selectedSeats, function($seat) use ($bus) {
            return $seat >= 1 && $seat <= $bus['total_seats'];
        });
        
        if (empty($selectedSeats)) {
            $_SESSION['error_message'] = 'Please select at least one seat.';
        } elseif (count($selectedSeats) > $bus['seats_available']) {
            $_SESSION['error_message'] = 'Selected seats exceed available seats.';
        } else {
            $_SESSION['selected_seats'] = $selectedSeats;
            $_SESSION['booking_step'] = 2;
            $_SESSION['total_seats'] = count($selectedSeats);
            $bookingStep = 2;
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
                'name' => htmlspecialchars(trim($passengerNames[$i])),
                'age' => intval($passengerAges[$i]),
                'gender' => htmlspecialchars($passengerGenders[$i])
            ];
        }
        
        if (!$valid || empty($passengers)) {
            $_SESSION['error_message'] = 'Please fill in all passenger details correctly.';
        } else {
            $_SESSION['passenger_details'] = $passengers;
            $_SESSION['booking_step'] = 3;
            $bookingStep = 3;
            
            // Calculate total amount
            $totalAmount = count($passengers) * $bus['price'];
            $_SESSION['total_amount'] = $totalAmount;
        }
    }
    
    // Step 3: Payment
    if ($action === 'process_payment') {
        $paymentMethod = isset($_POST['payment_method']) ? $_POST['payment_method'] : '';
        $cardNumber = isset($_POST['card_number']) ? trim($_POST['card_number']) : '';
        $cardExpiry = isset($_POST['card_expiry']) ? trim($_POST['card_expiry']) : '';
        $cardCvv = isset($_POST['card_cvv']) ? trim($_POST['card_cvv']) : '';
        
        if (empty($paymentMethod)) {
            $_SESSION['error_message'] = 'Please select a payment method.';
        } elseif ($paymentMethod === 'card' && (empty($cardNumber) || empty($cardExpiry) || empty($cardCvv))) {
            $_SESSION['error_message'] = 'Please fill in all card details.';
        } else {
            // Generate booking reference
            $bookingReference = 'BK' . date('Ymd') . strtoupper(substr(uniqid(), -6));
            
            // In real app, save booking to database
            $bookingData = [
                'reference' => $bookingReference,
                'bus_id' => $bus['id'],
                'bus_name' => $bus['bus_name'],
                'from' => $bus['from'],
                'to' => $bus['to'],
                'departure' => $bus['departure'],
                'date' => date('Y-m-d'),
                'seats' => $_SESSION['selected_seats'],
                'passengers' => $_SESSION['passenger_details'],
                'total_amount' => $_SESSION['total_amount'],
                'payment_method' => $paymentMethod,
                'booking_date' => date('Y-m-d H:i:s'),
                'user_id' => $userId,
                'status' => 'confirmed'
            ];
            
            // Store in session for demo
            $_SESSION['current_booking'] = $bookingData;
            
            // Update seats available (in real app, update database)
            $bus['seats_available'] -= count($_SESSION['selected_seats']);
            
            $_SESSION['booking_step'] = 4;
            $_SESSION['success_message'] = 'Booking confirmed successfully!';
            $bookingStep = 4;
        }
    }
    
    // Step 4: Reset (Book another)
    if ($action === 'reset_booking') {
        unset($_SESSION['selected_seats']);
        unset($_SESSION['passenger_details']);
        unset($_SESSION['total_amount']);
        unset($_SESSION['booking_step']);
        unset($_SESSION['current_booking']);
        header('Location: search.php');
        exit;
    }
}

// Get current session data
$selectedSeats = $_SESSION['selected_seats'] ?? [];
$passengerDetails = $_SESSION['passenger_details'] ?? [];
$totalAmount = $_SESSION['total_amount'] ?? 0;
$bookingStep = $_SESSION['booking_step'] ?? 1;
$currentBooking = $_SESSION['current_booking'] ?? null;

// If no bus selected, redirect
if (!$bus && $bookingStep != 4) {
    $_SESSION['error_message'] = 'No bus selected. Please search for a bus first.';
    header('Location: search.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Ticket - Bus Booking System</title>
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
        
        /* Header */
        header {
            background: #2c3e50;
            color: white;
            padding: 20px 0;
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
            font-size: 28px;
        }
        
        nav ul {
            list-style: none;
            display: flex;
            gap: 20px;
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
        
        /* Progress Bar */
        .progress-bar {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
            background: white;
            padding: 20px 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
            flex-wrap: wrap;
            gap: 10px;
        }
        
        .progress-step {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #95a5a6;
            position: relative;
        }
        
        .progress-step.active {
            color: #2c3e50;
        }
        
        .progress-step.completed {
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
        
        .progress-step.active .step-number {
            background: #3498db;
            color: white;
        }
        
        .progress-step.completed .step-number {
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
            gap: 30px;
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
            top: 20px;
        }
        
        /* Seat Selection */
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
            background: #3498db;
            border-color: #3498db;
            color: white;
            transform: scale(1.05);
        }
        
        .seat.booked {
            background: #ecf0f1;
            border-color: #bdc3c7;
            color: #95a5a6;
            cursor: not-allowed;
        }
        
        .seat.women {
            border-color: #e91e63;
        }
        
        .seat.women.selected {
            background: #e91e63;
            border-color: #e91e63;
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
            background: #3498db;
            border-color: #3498db;
        }
        
        .seat-legend-item .seat-box.booked {
            background: #ecf0f1;
            border-color: #bdc3c7;
        }
        
        .seat-legend-item .seat-box.women {
            border-color: #e91e63;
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
            border-color: #3498db;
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
        
        /* Payment Section */
        .payment-options {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
            margin: 20px 0;
        }
        
        .payment-option {
            padding: 15px;
            border: 2px solid #e1e5ea;
            border-radius: 8px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .payment-option:hover {
            border-color: #3498db;
        }
        
        .payment-option.selected {
            border-color: #3498db;
            background: #ebf5fb;
        }
        
        .payment-option input[type="radio"] {
            display: none;
        }
        
        .payment-option .icon {
            font-size: 30px;
            display: block;
            margin-bottom: 5px;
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
            background: #3498db;
            color: white;
        }
        
        .btn-primary:hover {
            background: #2980b9;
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
        
        .btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }
        
        .btn-block {
            width: 100%;
        }
        
        .btn-group {
            display: flex;
            gap: 15px;
            margin-top: 20px;
            flex-wrap: wrap;
        }
        
        /* Confirmation */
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
            background: #3498db;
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
        
        /* Responsive */
        @media (max-width: 768px) {
            header .container {
                flex-direction: column;
                gap: 15px;
            }
            
            nav ul {
                flex-wrap: wrap;
                justify-content: center;
            }
            
            .booking-container {
                grid-template-columns: 1fr;
            }
            
            .sidebar {
                position: static;
            }
            
            .seat-grid {
                grid-template-columns: repeat(6, 1fr);
            }
            
            .progress-bar {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .passenger-form .form-row {
                grid-template-columns: 1fr;
            }
            
            .payment-options {
                grid-template-columns: 1fr 1fr;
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
            
            .payment-options {
                grid-template-columns: 1fr;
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
                    <li><a href="profile.php">Profile</a></li>
                    <li><a href="logout.php">Logout</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <div class="container">
        <!-- Display Messages -->
        <?php if (isset($_SESSION['success_message'])): ?>
            <div class="alert alert-success">
                <?php 
                echo htmlspecialchars($_SESSION['success_message']);
                unset($_SESSION['success_message']);
                ?>
            </div>
        <?php endif; ?>
        
        <?php if (isset($_SESSION['error_message'])): ?>
            <div class="alert alert-error">
                <?php 
                echo htmlspecialchars($_SESSION['error_message']);
                unset($_SESSION['error_message']);
                ?>
            </div>
        <?php endif; ?>

        <!-- Progress Bar -->
        <div class="progress-bar">
            <div class="progress-step <?php echo $bookingStep >= 1 ? 'completed' : ''; ?>">
                <span class="step-number">1</span>
                <span class="step-label">Select Seats</span>
            </div>
            <div class="progress-step <?php echo $bookingStep == 2 ? 'active' : ($bookingStep > 2 ? 'completed' : ''); ?>">
                <span class="step-number">2</span>
                <span class="step-label">Passenger Details</span>
            </div>
            <div class="progress-step <?php echo $bookingStep == 3 ? 'active' : ($bookingStep > 3 ? 'completed' : ''); ?>">
                <span class="step-number">3</span>
                <span class="step-label">Payment</span>
            </div>
            <div class="progress-step <?php echo $bookingStep == 4 ? 'completed' : ''; ?>">
                <span class="step-number">4</span>
                <span class="step-label">Confirmation</span>
            </div>
        </div>

        <!-- Booking Container -->
        <div class="booking-container">
            <!-- Main Content -->
            <div class="main-content">
                <?php if ($bookingStep == 4 && $currentBooking): ?>
                    <!-- Step 4: Confirmation -->
                    <div class="confirmation-card">
                        <div class="icon">✅</div>
                        <h2>Booking Confirmed!</h2>
                        <p style="color: #7f8c8d; margin-bottom: 20px;">
                            Your ticket has been booked successfully.
                        </p>
                        
                        <div class="confirmation-details">
                            <div class="detail-row">
                                <span class="label">Booking Reference</span>
                                <span class="value"><?php echo $currentBooking['reference']; ?></span>
                            </div>
                            <div class="detail-row">
                                <span class="label">Bus</span>
                                <span class="value"><?php echo htmlspecialchars($currentBooking['bus_name']); ?></span>
                            </div>
                            <div class="detail-row">
                                <span class="label">Route</span>
                                <span class="value"><?php echo htmlspecialchars($currentBooking['from']); ?> → <?php echo htmlspecialchars($currentBooking['to']); ?></span>
                            </div>
                            <div class="detail-row">
                                <span class="label">Departure</span>
                                <span class="value"><?php echo htmlspecialchars($currentBooking['departure']); ?> on <?php echo date('M d, Y', strtotime($currentBooking['date'])); ?></span>
                            </div>
                            <div class="detail-row">
                                <span class="label">Seats</span>
                                <span class="value"><?php echo implode(', ', $currentBooking['seats']); ?></span>
                            </div>
                            <div class="detail-row">
                                <span class="label">Passengers</span>
                                <span class="value"><?php echo count($currentBooking['passengers']); ?></span>
                            </div>
                            <div class="detail-row">
                                <span class="label">Total Amount</span>
                                <span class="value">$<?php echo number_format($currentBooking['total_amount'], 2); ?></span>
                            </div>
                            <div class="detail-row">
                                <span class="label">Payment Method</span>
                                <span class="value"><?php echo ucfirst($currentBooking['payment_method']); ?></span>
                            </div>
                            <div class="detail-row">
                                <span class="label">Booking Date</span>
                                <span class="value"><?php echo date('M d, Y h:i A', strtotime($currentBooking['booking_date'])); ?></span>
                            </div>
                        </div>
                        
                        <div class="btn-group" style="justify-content: center;">
                            <a href="ticket.php?reference=<?php echo $currentBooking['reference']; ?>" class="btn btn-success">📄 Download Ticket</a>
                            <form method="POST" style="display: inline;">
                                <input type="hidden" name="action" value="reset_booking">
                                <button type="submit" class="btn btn-primary">🔍 Book Another</button>
                            </form>
                        </div>
                    </div>
                
                <?php elseif ($bookingStep == 1): ?>
                    <!-- Step 1: Select Seats -->
                    <div>
                        <h2 style="color: #2c3e50; margin-bottom: 20px;">Select Your Seats</h2>
                        <p style="color: #7f8c8d; margin-bottom: 15px;">
                            Bus: <strong><?php echo htmlspecialchars($bus['bus_name']); ?></strong> | 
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
                        
                        <form method="POST">
                            <input type="hidden" name="action" value="select_seats">
                            <div class="seat-grid">
                                <?php 
                                // Generate seats (simulate some booked seats for demo)
                                $bookedSeats = [2, 5, 8, 12, 15, 18, 22, 25, 28, 32, 35, 38];
                                for ($i = 1; $i <= $bus['total_seats']; $i++): 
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
                                    <?php echo count($selectedSeats) == 0 ? 'disabled' : ''; ?>>
                                Continue to Passenger Details →
                            </button>
                        </form>
                    </div>
                
                <?php elseif ($bookingStep == 2): ?>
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
                                                   value="<?php echo isset($passengerDetails[$i]['name']) ? htmlspecialchars($passengerDetails[$i]['name']) : ''; ?>"
                                                   required>
                                        </div>
                                        <div class="form-group">
                                            <label for="passenger_age_<?php echo $i; ?>">Age *</label>
                                            <input type="number" id="passenger_age_<?php echo $i; ?>" 
                                                   name="passenger_age[]" 
                                                   min="1" max="120"
                                                   value="<?php echo isset($passengerDetails[$i]['age']) ? $passengerDetails[$i]['age'] : ''; ?>"
                                                   required>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="passenger_gender_<?php echo $i; ?>">Gender *</label>
                                        <select id="passenger_gender_<?php echo $i; ?>" name="passenger_gender[]" required>
                                            <option value="">Select Gender</option>
                                            <option value="male" <?php echo isset($passengerDetails[$i]['gender']) && $passengerDetails[$i]['gender'] == 'male' ? 'selected' : ''; ?>>Male</option>
                                            <option value="female" <?php echo isset($passengerDetails[$i]['gender']) && $passengerDetails[$i]['gender'] == 'female' ? 'selected' : ''; ?>>Female</option>
                                            <option value="other" <?php echo isset($passengerDetails[$i]['gender']) && $passengerDetails[$i]['gender'] == 'other' ? 'selected' : ''; ?>>Other</option>
                                        </select>
                                    </div>
                                </div>
                            <?php endfor; ?>
                            
                            <div class="btn-group">
                                <a href="booking.php?bus_id=<?php echo $bus['id']; ?>" class="btn btn-secondary">← Back</a>
                                <button type="submit" class="btn btn-primary">Continue to Payment →</button>
                            </div>
                        </form>
                    </div>
                
                <?php elseif ($bookingStep == 3): ?>
                    <!-- Step 3: Payment -->
                    <div>
                        <h2 style="color: #2c3e50; margin-bottom: 20px;">Payment</h2>
                        <p style="color: #7f8c8d; margin-bottom: 15px;">
                            Complete your booking by making payment.
                        </p>
                        
                        <form method="POST" id="paymentForm">
                            <input type="hidden" name="action" value="process_payment">
                            
                            <div class="form-group">
                                <label>Payment Method *</label>
                                <div class="payment-options">
                                    <label class="payment-option selected" onclick="selectPayment(this, 'card')">
                                        <input type="radio" name="payment_method" value="card" checked>
                                        <span class="icon">💳</span>
                                        Credit/Debit Card
                                    </label>
                                    <label class="payment-option" onclick="selectPayment(this, 'paypal')">
                                        <input type="radio" name="payment_method" value="paypal">
                                        <span class="icon">💰</span>
                                        PayPal
                                    </label>
                                    <label class="payment-option" onclick="selectPayment(this, 'bank')">
                                        <input type="radio" name="payment_method" value="bank">
                                        <span class="icon">🏦</span>
                                        Bank Transfer
                                    </label>
                                </div>
                            </div>
                            
                            <div id="cardDetails">
                                <div class="form-group">
                                    <label for="card_number">Card Number *</label>
                                    <input type="text" id="card_number" name="card_number" 
                                           placeholder="1234 5678 9012 3456" maxlength="19"
                                           oninput="formatCardNumber(this)">
                                </div>
                                <div class="form-row" style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                                    <div class="form-group">
                                        <label for="card_expiry">Expiry Date *</label>
                                        <input type="text" id="card_expiry" name="card_expiry" 
                                               placeholder="MM/YY" maxlength="5"
                                               oninput="formatExpiry(this)">
                                    </div>
                                    <div class="form-group">
                                        <label for="card_cvv">CVV *</label>
                                        <input type="password" id="card_cvv" name="card_cvv" 
                                               placeholder="***" maxlength="4">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="btn-group">
                                <a href="booking.php?bus_id=<?php echo $bus['id']; ?>" class="btn btn-secondary">← Back</a>
                                <button type="submit" class="btn btn-success" onclick="return validatePayment()">
                                    💳 Pay $<?php echo number_format($totalAmount, 2); ?>
                                </button>
                            </div>
                        </form>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Sidebar -->
            <div class="sidebar">
                <h3>📋 Booking Summary</h3>
                
                <?php if ($bookingStep != 4): ?>
                    <div class="trip-detail">
                        <span class="label">Bus</span>
                        <span class="value"><?php echo htmlspecialchars($bus['bus_name']); ?></span>
                    </div>
                    <div class="trip-detail">
                        <span class="label">Route</span>
                        <span class="value"><?php echo htmlspecialchars($bus['from']); ?> → <?php echo htmlspecialchars($bus['to']); ?></span>
                    </div>
                    <div class="trip-detail">
                        <span class="label">Departure</span>
                        <span class="value"><?php echo $bus['departure']; ?></span>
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
                    
                    <?php if ($totalAmount > 0): ?>
                        <div class="total-amount">
                            Total: <span class="currency">$</span><?php echo number_format($totalAmount, 2); ?>
                        </div>
                    <?php elseif (!empty($selectedSeats)): ?>
                        <div class="total-amount" style="font-size: 18px;">
                            Price: <span class="currency">$</span><?php echo number_format($bus['price'], 2); ?> / seat
                        </div>
                    <?php endif; ?>
                    
                    <div style="margin-top: 15px; padding-top: 15px; border-top: 1px solid #ecf0f1;">
                        <h4 style="font-size: 14px; color: #7f8c8d; margin-bottom: 10px;">Amenities</h4>
                        <div style="display: flex; flex-wrap: wrap; gap: 5px;">
                            <?php foreach ($bus['amenities'] as $amenity): ?>
                                <span style="background: #ebf5fb; padding: 3px 10px; border-radius: 15px; font-size: 12px; color: #2c3e50;">
                                    <?php echo $amenity; ?>
                                </span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php else: ?>
                    <?php if ($currentBooking): ?>
                        <div style="text-align: center; padding: 20px 0;">
                            <div style="font-size: 60px; margin-bottom: 10px;">✅</div>
                            <h3 style="color: #27ae60;">Booking Confirmed</h3>
                            <p style="color: #7f8c8d; font-size: 14px; margin-top: 5px;">
                                Reference: <?php echo $currentBooking['reference']; ?>
                            </p>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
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
            document.getElementById('countDisplay').textContent = count;
            
            const continueBtn = document.querySelector('button[type="submit"]');
            if (continueBtn) {
                continueBtn.disabled = count === 0;
            }
        }
        
        // Payment selection
        function selectPayment(element, method) {
            document.querySelectorAll('.payment-option').forEach(opt => {
                opt.classList.remove('selected');
            });
            element.classList.add('selected');
            element.querySelector('input[type="radio"]').checked = true;
            
            // Show/hide card details
            const cardDetails = document.getElementById('cardDetails');
            if (method === 'card') {
                cardDetails.style.display = 'block';
            } else {
                cardDetails.style.display = 'none';
            }
        }
        
        // Format card number
        function formatCardNumber(input) {
            let value = input.value.replace(/\D/g, '');
            if (value.length > 16) value = value.slice(0, 16);
            value = value.replace(/(.{4})/g, '$1 ').trim();
            input.value = value;
        }
        
        // Format expiry date
        function formatExpiry(input) {
            let value = input.value.replace(/\D/g, '');
            if (value.length > 4) value = value.slice(0, 4);
            if (value.length > 2) {
                value = value.slice(0, 2) + '/' + value.slice(2);
            }
            input.value = value;
        }
        
        // Validate payment
        function validatePayment() {
            const method = document.querySelector('input[name="payment_method"]:checked');
            if (!method) {
                alert('Please select a payment method.');
                return false;
            }
            
            if (method.value === 'card') {
                const cardNumber = document.getElementById('card_number').value.replace(/\s/g, '');
                const expiry = document.getElementById('card_expiry').value;
                const cvv = document.getElementById('card_cvv').value;
                
                if (cardNumber.length < 16) {
                    alert('Please enter a valid card number.');
                    return false;
                }
                if (expiry.length < 5) {
                    alert('Please enter a valid expiry date (MM/YY).');
                    return false;
                }
                if (cvv.length < 3) {
                    alert('Please enter a valid CVV.');
                    return false;
                }
            }
            
            return confirm('Confirm payment of $<?php echo number_format($totalAmount, 2); ?>?');
        }
        
        // Initialize count on page load
        document.addEventListener('DOMContentLoaded', function() {
            updateCount();
        });
    </script>
</body>
</html>