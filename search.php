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

// Check if user is logged in
$isLoggedIn = isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
$userName = 'Guest';

if ($isLoggedIn && isset($_SESSION['user_name'])) {
    $userName = $_SESSION['user_name'];
} elseif (isset($_SESSION['user_name'])) {
    $userName = $_SESSION['user_name'];
}

// Get flash messages
$successMessage = isset($_SESSION['success_message']) ? $_SESSION['success_message'] : null;
$errorMessage = isset($_SESSION['error_message']) ? $_SESSION['error_message'] : null;

if (isset($_SESSION['success_message'])) {
    unset($_SESSION['success_message']);
}
if (isset($_SESSION['error_message'])) {
    unset($_SESSION['error_message']);
}

// Bus data (Ugandan buses - Global, YY, etc.)
$allBuses = [
    [
        'id' => 1,
        'name' => 'Global Coaches',
        'operator' => 'Global Travels Ltd',
        'from' => 'Kampala',
        'to' => 'Mbarara',
        'departure_time' => '07:00 AM',
        'arrival_time' => '11:30 AM',
        'duration' => '4h 30m',
        'price' => 35000,
        'seats_available' => 12,
        'bus_type' => 'AC Standard',
        'rating' => 4.5,
        'amenities' => ['WiFi', 'AC', 'TV', 'Water']
    ],
    [
        'id' => 2,
        'name' => 'YY Coaches',
        'operator' => 'YY Travels Ltd',
        'from' => 'Kampala',
        'to' => 'Lira',
        'departure_time' => '07:30 AM',
        'arrival_time' => '02:00 PM',
        'duration' => '6h 30m',
        'price' => 38000,
        'seats_available' => 8,
        'bus_type' => 'AC Standard',
        'rating' => 4.3,
        'amenities' => ['WiFi', 'AC', 'TV', 'Snacks']
    ],
    [
        'id' => 3,
        'name' => 'Global Coaches',
        'operator' => 'Global Travels Ltd',
        'from' => 'Kampala',
        'to' => 'Nairobi',
        'departure_time' => '06:30 AM',
        'arrival_time' => '06:00 PM',
        'duration' => '11h 30m',
        'price' => 115000,
        'seats_available' => 3,
        'bus_type' => 'AC Luxury',
        'rating' => 4.8,
        'amenities' => ['WiFi', 'AC', 'TV', 'Meal', 'Blanket']
    ],
    [
        'id' => 4,
        'name' => 'Link Bus Services',
        'operator' => 'Link Travels Ltd',
        'from' => 'Kampala',
        'to' => 'Fort Portal',
        'departure_time' => '07:15 AM',
        'arrival_time' => '01:45 PM',
        'duration' => '6h 30m',
        'price' => 32000,
        'seats_available' => 15,
        'bus_type' => 'Standard',
        'rating' => 4.1,
        'amenities' => ['AC', 'TV', 'Water']
    ],
    [
        'id' => 5,
        'name' => 'Global Coaches',
        'operator' => 'Global Travels Ltd',
        'from' => 'Kampala',
        'to' => 'Juba',
        'departure_time' => '05:55 AM',
        'arrival_time' => '06:30 PM',
        'duration' => '12h 35m',
        'price' => 120000,
        'seats_available' => 6,
        'bus_type' => 'AC Standard',
        'rating' => 4.6,
        'amenities' => ['WiFi', 'AC', 'TV', 'Meal', 'Border Crossing']
    ],
    [
        'id' => 6,
        'name' => 'YY Coaches',
        'operator' => 'YY Travels Ltd',
        'from' => 'Kampala',
        'to' => 'Mbale',
        'departure_time' => '06:00 AM',
        'arrival_time' => '11:00 AM',
        'duration' => '5h 0m',
        'price' => 30000,
        'seats_available' => 10,
        'bus_type' => 'AC Standard',
        'rating' => 4.2,
        'amenities' => ['AC', 'TV']
    ],
    [
        'id' => 7,
        'name' => 'Gaaga Coaches',
        'operator' => 'Gaaga Travels Ltd',
        'from' => 'Kampala',
        'to' => 'Gulu',
        'departure_time' => '08:00 AM',
        'arrival_time' => '03:00 PM',
        'duration' => '7h 0m',
        'price' => 40000,
        'seats_available' => 5,
        'bus_type' => 'AC Standard',
        'rating' => 4.0,
        'amenities' => ['AC', 'TV']
    ],
    [
        'id' => 8,
        'name' => 'Gateway Bus',
        'operator' => 'Gateway Travels Ltd',
        'from' => 'Kampala',
        'to' => 'Jinja',
        'departure_time' => '09:30 AM',
        'arrival_time' => '11:30 AM',
        'duration' => '2h 0m',
        'price' => 15000,
        'seats_available' => 20,
        'bus_type' => 'Standard',
        'rating' => 3.9,
        'amenities' => ['AC']
    ]
];

// Handle search
$searchResults = [];
$searchPerformed = false;
$fromLocation = isset($_GET['from']) ? trim($_GET['from']) : '';
$toLocation = isset($_GET['to']) ? trim($_GET['to']) : '';
$searchDate = isset($_GET['date']) ? trim($_GET['date']) : '';

if (!empty($fromLocation) || !empty($toLocation)) {
    $searchPerformed = true;
    foreach ($allBuses as $bus) {
        $matchFrom = empty($fromLocation) || stripos($bus['from'], $fromLocation) !== false;
        $matchTo = empty($toLocation) || stripos($bus['to'], $toLocation) !== false;
        if ($matchFrom && $matchTo) {
            $searchResults[] = $bus;
        }
    }
}

// If no search performed, show all buses
if (!$searchPerformed) {
    $searchResults = $allBuses;
}

// Popular routes
$popularRoutes = [
    ['from' => 'Kampala', 'to' => 'Mbarara'],
    ['from' => 'Kampala', 'to' => 'Lira'],
    ['from' => 'Kampala', 'to' => 'Nairobi'],
    ['from' => 'Kampala', 'to' => 'Gulu'],
    ['from' => 'Kampala', 'to' => 'Jinja']
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Buses - Bus Booking System</title>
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

        .nav-brand:hover {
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

        /* Search Section */
        .search-section {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
            margin-bottom: 30px;
        }

        .search-section h2 {
            color: #2c3e50;
            margin-bottom: 20px;
            font-size: 24px;
        }

        .search-form {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr auto;
            gap: 15px;
            align-items: end;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-group label {
            font-size: 14px;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 5px;
        }

        .form-group input,
        .form-group select {
            padding: 10px 12px;
            border: 2px solid #e1e5ea;
            border-radius: 8px;
            font-size: 14px;
            transition: border-color 0.3s;
            background: #fafafa;
        }

        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #e67e22;
            background: white;
        }

        .btn-search {
            padding: 12px 30px;
            background: #e67e22;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-search:hover {
            background: #d35400;
            transform: translateY(-2px);
        }

        .btn-search i {
            margin-right: 8px;
        }

        /* Popular Routes */
        .popular-routes {
            background: white;
            padding: 20px 30px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
            margin-bottom: 30px;
        }

        .popular-routes h3 {
            color: #2c3e50;
            margin-bottom: 15px;
            font-size: 18px;
        }

        .route-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .route-tag {
            padding: 8px 16px;
            background: #f8f9fa;
            color: #2c3e50;
            border-radius: 20px;
            text-decoration: none;
            font-size: 14px;
            transition: all 0.3s;
            border: 1px solid #e1e5ea;
            cursor: pointer;
        }

        .route-tag:hover {
            background: #e67e22;
            color: white;
            border-color: #e67e22;
            transform: translateY(-2px);
        }

        .route-tag i {
            margin-right: 5px;
        }

        /* Results Header */
        .results-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 10px;
        }

        .results-header h2 {
            color: #2c3e50;
            font-size: 22px;
        }

        .results-header h2 span {
            background: #e67e22;
            color: white;
            padding: 2px 12px;
            border-radius: 20px;
            font-size: 14px;
            margin-left: 10px;
        }

        /* Bus Cards */
        .bus-grid {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .bus-card {
            background: white;
            border-radius: 12px;
            padding: 20px 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
            border: 1px solid #ecf0f1;
            transition: all 0.3s;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .bus-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            border-color: #e67e22;
        }

        .bus-info {
            flex: 2;
            min-width: 250px;
        }

        .bus-name {
            font-size: 18px;
            font-weight: 700;
            color: #2c3e50;
        }

        .bus-name .operator {
            font-size: 14px;
            font-weight: 400;
            color: #7f8c8d;
        }

        .bus-route {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 5px 0;
            flex-wrap: wrap;
        }

        .bus-route .route-text {
            font-weight: 500;
            color: #2c3e50;
        }

        .bus-route .arrow {
            color: #e67e22;
        }

        .bus-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            font-size: 13px;
            color: #7f8c8d;
        }

        .bus-meta i {
            margin-right: 4px;
            color: #e67e22;
        }

        .bus-meta .amenity {
            background: #f8f9fa;
            padding: 2px 10px;
            border-radius: 12px;
            font-size: 12px;
        }

        .bus-actions {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 8px;
            min-width: 150px;
        }

        .bus-price {
            font-size: 22px;
            font-weight: 700;
            color: #2c3e50;
        }

        .bus-price small {
            font-size: 14px;
            font-weight: 400;
            color: #7f8c8d;
        }

        .bus-seats {
            font-size: 13px;
            color: #7f8c8d;
        }

        .bus-seats .available {
            color: #27ae60;
            font-weight: 600;
        }

        .bus-seats .sold-out {
            color: #e74c3c;
            font-weight: 600;
        }

        .btn-book {
            padding: 8px 20px;
            background: #e67e22;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }

        .btn-book:hover {
            background: #d35400;
            transform: scale(1.02);
        }

        .btn-book:disabled {
            background: #95a5a6;
            cursor: not-allowed;
        }

        .btn-book i {
            margin-right: 5px;
        }

        .rating {
            color: #f39c12;
            font-size: 14px;
        }

        /* No Results */
        .no-results {
            text-align: center;
            padding: 60px 20px;
            background: white;
            border-radius: 12px;
        }

        .no-results .icon {
            font-size: 60px;
            margin-bottom: 15px;
            opacity: 0.5;
        }

        .no-results h3 {
            color: #2c3e50;
            margin-bottom: 10px;
        }

        .no-results p {
            color: #7f8c8d;
        }

        /* Footer */
        footer {
            background: #2c3e50;
            color: white;
            padding: 30px 0;
            margin-top: 40px;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 30px;
        }

        .footer-content h4 {
            margin-bottom: 10px;
            color: #e67e22;
        }

        .footer-content p,
        .footer-content a {
            color: #bdc3c7;
            text-decoration: none;
            font-size: 14px;
            display: block;
            margin: 5px 0;
        }

        .footer-content a:hover {
            color: white;
        }

        .footer-bottom {
            text-align: center;
            padding-top: 20px;
            margin-top: 20px;
            border-top: 1px solid #34495e;
            color: #bdc3c7;
            font-size: 14px;
        }

        /* Responsive */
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

            .search-form {
                grid-template-columns: 1fr 1fr;
            }

            .btn-search {
                grid-column: span 2;
            }

            .bus-card {
                flex-direction: column;
                align-items: stretch;
            }

            .bus-actions {
                align-items: stretch;
            }

            .btn-book {
                text-align: center;
            }

            .footer-content {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 480px) {
            .search-form {
                grid-template-columns: 1fr;
            }

            .btn-search {
                grid-column: span 1;
            }

            .container {
                padding: 10px;
            }

            .search-section {
                padding: 20px;
            }

            .popular-routes {
                padding: 15px 20px;
            }

            .footer-content {
                grid-template-columns: 1fr;
            }

            .bus-meta {
                gap: 8px;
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
                <a href="/bus-booking-system/search.php" class="active"><i class="fas fa-search"></i> Search</a>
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
        <!-- Alert Messages -->
        <?php if ($successMessage): ?>
            <div class="alert alert-success">
                <?php echo safeHtml($successMessage); ?>
                <button class="close-btn" onclick="this.parentElement.style.display='none'">&times;</button>
            </div>
        <?php endif; ?>
        
        <?php if ($errorMessage): ?>
            <div class="alert alert-error">
                <?php echo safeHtml($errorMessage); ?>
                <button class="close-btn" onclick="this.parentElement.style.display='none'">&times;</button>
            </div>
        <?php endif; ?>

        <!-- Search Section -->
        <div class="search-section">
            <h2><i class="fas fa-search" style="color: #e67e22;"></i> Search Buses</h2>
            <form method="GET" action="/bus-booking-system/search.php" class="search-form">
                <div class="form-group">
                    <label for="from"><i class="fas fa-map-pin"></i> From</label>
                    <input type="text" id="from" name="from" 
                           placeholder="Departure City" 
                           value="<?php echo safeHtml($fromLocation); ?>">
                </div>
                
                <div class="form-group">
                    <label for="to"><i class="fas fa-flag-checkered"></i> To</label>
                    <input type="text" id="to" name="to" 
                           placeholder="Destination City" 
                           value="<?php echo safeHtml($toLocation); ?>">
                </div>
                
                <div class="form-group">
                    <label for="date"><i class="fas fa-calendar-alt"></i> Travel Date</label>
                    <input type="date" id="date" name="date" 
                           value="<?php echo safeHtml($searchDate); ?>"
                           min="<?php echo date('Y-m-d'); ?>">
                </div>
                
                <button type="submit" class="btn-search">
                    <i class="fas fa-search"></i> Search
                </button>
            </form>
        </div>

        <!-- Popular Routes -->
        <div class="popular-routes">
            <h3><i class="fas fa-fire" style="color: #e67e22;"></i> Popular Routes</h3>
            <div class="route-tags">
                <?php foreach ($popularRoutes as $route): ?>
                    <a href="/bus-booking-system/search.php?from=<?php echo urlencode($route['from']); ?>&to=<?php echo urlencode($route['to']); ?>" 
                       class="route-tag">
                        <i class="fas fa-arrow-right"></i>
                        <?php echo $route['from']; ?> → <?php echo $route['to']; ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Results -->
        <div class="results-header">
            <h2>
                <i class="fas fa-bus" style="color: #e67e22;"></i> 
                Available Buses 
                <span><?php echo count($searchResults); ?></span>
            </h2>
            <?php if ($searchPerformed): ?>
                <p style="color: #7f8c8d; font-size: 14px;">
                    <i class="fas fa-info-circle"></i> 
                    Showing results for: <?php echo safeHtml($fromLocation); ?> → <?php echo safeHtml($toLocation); ?>
                </p>
            <?php endif; ?>
        </div>

        <!-- Bus Grid -->
        <div class="bus-grid">
            <?php if (empty($searchResults)): ?>
                <div class="no-results">
                    <div class="icon">🚫</div>
                    <h3>No Buses Found</h3>
                    <p>We couldn't find any buses matching your search criteria.</p>
                    <p style="margin-top: 10px; font-size: 14px; color: #7f8c8d;">
                        Try adjusting your search or check popular routes above.
                    </p>
                    <a href="/bus-booking-system/search.php" class="btn-book" style="margin-top: 15px; display: inline-block;">
                        <i class="fas fa-redo"></i> Reset Search
                    </a>
                </div>
            <?php else: ?>
                <?php foreach ($searchResults as $bus): ?>
                    <div class="bus-card">
                        <div class="bus-info">
                            <div class="bus-name">
                                <?php echo safeHtml($bus['name']); ?>
                                <span class="operator">(<?php echo safeHtml($bus['operator']); ?>)</span>
                                <span class="rating">
                                    <i class="fas fa-star"></i> <?php echo $bus['rating']; ?>
                                </span>
                            </div>
                            <div class="bus-route">
                                <span class="route-text">
                                    <i class="fas fa-map-pin" style="color: #e67e22;"></i>
                                    <?php echo safeHtml($bus['from']); ?>
                                </span>
                                <span class="arrow">→</span>
                                <span class="route-text">
                                    <i class="fas fa-flag-checkered" style="color: #e67e22;"></i>
                                    <?php echo safeHtml($bus['to']); ?>
                                </span>
                            </div>
                            <div class="bus-meta">
                                <span><i class="fas fa-clock"></i> <?php echo $bus['departure_time']; ?></span>
                                <span><i class="fas fa-hourglass-half"></i> <?php echo $bus['duration']; ?></span>
                                <span><i class="fas fa-chair"></i> <?php echo $bus['bus_type']; ?></span>
                                <?php foreach ($bus['amenities'] as $amenity): ?>
                                    <span class="amenity"><?php echo $amenity; ?></span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <div class="bus-actions">
                            <div class="bus-price">
                                UGX <?php echo number_format($bus['price']); ?>
                                <small>/ seat</small>
                            </div>
                            <div class="bus-seats">
                                <?php if ($bus['seats_available'] > 0): ?>
                                    <span class="available">✓ <?php echo $bus['seats_available']; ?> seats left</span>
                                <?php else: ?>
                                    <span class="sold-out">✗ Sold Out</span>
                                <?php endif; ?>
                            </div>
                            <?php if ($bus['seats_available'] > 0): ?>
                                <a href="/bus-booking-system/booking.php?bus_id=<?php echo $bus['id']; ?>" class="btn-book">
                                    <i class="fas fa-ticket-alt"></i> Book Now
                                </a>
                            <?php else: ?>
                                <button class="btn-book" disabled>
                                    <i class="fas fa-times-circle"></i> Sold Out
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div>
                    <h4>🚌 Bus Booking</h4>
                    <p>Your trusted platform for bus ticket booking across Uganda. Book with Global, YY, and more.</p>
                </div>
                <div>
                    <h4>Quick Links</h4>
                    <a href="/bus-booking-system/index.php">Home</a>
                    <a href="/bus-booking-system/search.php">Search Buses</a>
                    <a href="/bus-booking-system/bookings.php">My Bookings</a>
                    <a href="/bus-booking-system/offers.php">Offers & Promotions</a>
                    <a href="/bus-booking-system/dashboard.php">Dashboard</a>
                </div>
                <div>
                    <h4>Support</h4>
                    <a href="/bus-booking-system/help.php">Help Center</a>
                    <a href="/bus-booking-system/contact.php">Contact Us</a>
                    <a href="/bus-booking-system/faq.php">FAQ</a>
                    <a href="/bus-booking-system/terms.php">Terms & Conditions</a>
                </div>
                <div>
                    <h4>Contact</h4>
                    <p><i class="fas fa-phone"></i> +256 700 123456</p>
                    <p><i class="fas fa-envelope"></i> info@busbooking.com</p>
                    <p><i class="fas fa-map-marker-alt"></i> Kampala, Uganda</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> Bus Booking System. All rights reserved.</p>
            </div>
        </div>
    </footer>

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

        // Auto-close alerts after 5 seconds
        setTimeout(() => {
            document.querySelectorAll('.alert').forEach(alert => {
                setTimeout(() => {
                    alert.style.display = 'none';
                }, 5000);
            });
        }, 1000);

        // Set default date if not set
        document.addEventListener('DOMContentLoaded', function() {
            const dateInput = document.getElementById('date');
            if (!dateInput.value) {
                const today = new Date();
                const dd = String(today.getDate()).padStart(2, '0');
                const mm = String(today.getMonth() + 1).padStart(2, '0');
                const yyyy = today.getFullYear();
                dateInput.value = yyyy + '-' + mm + '-' + dd;
            }
        });
    </script>
</body>
</html>