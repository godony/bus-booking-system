<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

require_once 'config/database.php';

$user_id = $_SESSION['user_id'];
$search_departure = $_GET['departure'] ?? '';
$search_arrival = $_GET['arrival'] ?? '';
$search_date = $_GET['travel_date'] ?? date('Y-m-d', strtotime('+1 day'));
$search_company = $_GET['company'] ?? 'all';

$buses = [];
$error_message = '';
$success_message = '';

// Get all bus companies for filter
try {
    $stmt = $conn->query("SELECT id, company_name, company_code FROM bus_companies WHERE status = 'active' ORDER BY company_name");
    $companies = $stmt->fetchAll();
} catch (PDOException $e) {
    $companies = [];
}

// Get Ugandan cities
$ugandan_cities = [
    'Kampala', 'Entebbe', 'Jinja', 'Gulu', 'Mbarara', 'Kisoro', 
    'Arua', 'Fort Portal', 'Masaka', 'Soroti', 'Moroto', 'Lira',
    'Mbale', 'Tororo', 'Busia', 'Kapchorwa', 'Kasese', 'Hoima',
    'Kabale', 'Rukungiri', 'Kotido', 'Luwero', 'Mukono', 'Nakuru'
];

// Search for buses
if ($_SERVER['REQUEST_METHOD'] === 'GET' && (!empty($search_departure) || !empty($search_arrival))) {
    try {
        $query = "
            SELECT 
                vs.*,
                r.departure_city,
                r.arrival_city,
                r.departure_time as route_departure_time,
                r.arrival_time as route_arrival_time,
                r.distance_km,
                b.id as bus_id,
                b.bus_name,
                b.bus_number,
                b.bus_type,
                b.capacity,
                b.amenities,
                bc.company_name,
                bc.company_code,
                bc.logo
            FROM vw_available_buses vs
            JOIN routes r ON vs.route_id = r.id
            JOIN buses b ON vs.bus_id = b.id
            JOIN bus_companies bc ON b.company_id = bc.id
            WHERE vs.departure_date = ?
            AND r.status = 'active'
            AND b.status = 'active'
        ";
        
        $params = [$search_date];
        
        if (!empty($search_departure)) {
            $query .= " AND r.departure_city = ?";
            $params[] = $search_departure;
        }
        
        if (!empty($search_arrival)) {
            $query .= " AND r.arrival_city = ?";
            $params[] = $search_arrival;
        }
        
        if ($search_company !== 'all') {
            $query .= " AND bc.id = ?";
            $params[] = $search_company;
        }
        
        $query .= " ORDER BY r.departure_time LIMIT 50";
        
        $stmt = $conn->prepare($query);
        $stmt->execute($params);
        $buses = $stmt->fetchAll();
        
        if (empty($buses)) {
            $error_message = 'No buses found for the selected route. Please try different cities or date.';
        }
        
    } catch (PDOException $e) {
        $error_message = 'Database error: ' . $e->getMessage();
        $buses = [];
    }
}

// Handle booking
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['book_bus'])) {
    $schedule_id = $_POST['schedule_id'] ?? 0;
    $seats = (int)($_POST['seats'] ?? 1);
    
    if ($schedule_id && $seats > 0) {
        try {
            // Get schedule details
            $stmt = $conn->prepare("
                SELECT vs.*, r.price, r.departure_city, r.arrival_city
                FROM vw_available_buses vs
                JOIN routes r ON vs.route_id = r.id
                WHERE vs.schedule_id = ?
            ");
            $stmt->execute([$schedule_id]);
            $schedule = $stmt->fetch();
            
            if (!$schedule) {
                $error_message = 'Schedule not found.';
            } elseif ($seats > $schedule['available_seats']) {
                $error_message = "Only {$schedule['available_seats']} seat(s) available. Please reduce the number of seats.";
            } else {
                // Calculate total amount
                $total_amount = $schedule['price'] * $seats;
                
                // Generate booking reference
                $booking_ref = 'BK-' . date('Y') . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
                
                // Start transaction
                $conn->beginTransaction();
                
                // Insert booking
                $stmt = $conn->prepare("
                    INSERT INTO bookings (
                        booking_reference, 
                        user_id, 
                        schedule_id, 
                        seats_booked, 
                        total_amount, 
                        status, 
                        payment_status
                    ) VALUES (?, ?, ?, ?, ?, 'confirmed', 'pending')
                ");
                $stmt->execute([
                    $booking_ref,
                    $user_id,
                    $schedule_id,
                    $seats,
                    $total_amount
                ]);
                
                $booking_id = $conn->lastInsertId();
                
                // Update available seats
                $stmt = $conn->prepare("
                    UPDATE bus_schedules 
                    SET available_seats = available_seats - ? 
                    WHERE id = ?
                ");
                $stmt->execute([$seats, $schedule_id]);
                
                // Allocate seats
                $seat_letters = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H'];
                $booked = $schedule['capacity'] - $schedule['available_seats'];
                
                for ($i = 0; $i < $seats; $i++) {
                    $row = floor(($booked + $i) / 4);
                    $col = ($booked + $i) % 4;
                    $seat_number = $seat_letters[$row] . ($col + 1);
                    
                    $stmt = $conn->prepare("
                        INSERT INTO seat_allocations (
                            booking_id, 
                            schedule_id, 
                            seat_number, 
                            status
                        ) VALUES (?, ?, ?, 'booked')
                    ");
                    $stmt->execute([$booking_id, $schedule_id, $seat_number]);
                }
                
                $conn->commit();
                
                $success_message = "Booking successful! Your booking reference is: <strong>$booking_ref</strong>";
                
                // Refresh the page to show updated availability
                header("Refresh: 2");
            }
        } catch (Exception $e) {
            $conn->rollBack();
            $error_message = 'Booking failed: ' . $e->getMessage();
        }
    } else {
        $error_message = 'Please select a valid bus and number of seats.';
    }
}

// Get unique cities for dropdown
try {
    $stmt = $conn->query("
        SELECT DISTINCT departure_city as city FROM routes WHERE status = 'active' AND departure_city IS NOT NULL
        UNION 
        SELECT DISTINCT arrival_city as city FROM routes WHERE status = 'active' AND arrival_city IS NOT NULL
        ORDER BY city
    ");
    $cities = $stmt->fetchAll(PDO::FETCH_COLUMN);
    if (empty($cities)) {
        $cities = $ugandan_cities;
    }
} catch (PDOException $e) {
    $cities = $ugandan_cities;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Find Buses - Uganda Bus Booking</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --uganda-green: #006400;
            --uganda-yellow: #FFD700;
            --uganda-red: #D40000;
        }
        
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f2f5;
            min-height: 100vh;
        }
        
        .navbar {
            background: linear-gradient(135deg, var(--uganda-green) 0%, #008000 100%);
            padding: 12px 0;
            box-shadow: 0 2px 20px rgba(0,0,0,0.1);
            border-bottom: 3px solid var(--uganda-yellow);
        }
        
        .navbar .navbar-brand {
            color: var(--uganda-yellow) !important;
            font-weight: 700;
            font-size: 24px;
        }
        
        .navbar .navbar-brand i { margin-right: 10px; }
        .navbar .nav-link {
            color: rgba(255,255,255,0.9) !important;
            transition: all 0.3s;
            font-weight: 500;
        }
        .navbar .nav-link:hover { color: var(--uganda-yellow) !important; }
        .navbar .nav-link.active { color: var(--uganda-yellow) !important; }
        
        .main-content { padding: 30px 0 60px; }
        
        /* Search Section */
        .search-section {
            background: white;
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        
        .search-section h3 {
            font-weight: 700;
            color: #333;
            margin-bottom: 20px;
        }
        .search-section h3 i { color: var(--uganda-green); margin-right: 10px; }
        
        .search-form .form-control {
            border-radius: 10px;
            padding: 10px 15px;
            border: 2px solid #e0e0e0;
            transition: all 0.3s;
        }
        .search-form .form-control:focus {
            border-color: var(--uganda-green);
            box-shadow: 0 0 0 4px rgba(0, 100, 0, 0.15);
        }
        .search-form .form-label { font-weight: 600; color: #555; }
        
        .btn-search {
            background: linear-gradient(135deg, var(--uganda-green) 0%, #008000 100%);
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 10px;
            font-weight: 700;
            transition: all 0.3s;
            width: 100%;
        }
        .btn-search:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0, 100, 0, 0.4);
            color: white;
        }
        
        /* Quick Cities */
        .quick-cities {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 15px;
        }
        .quick-cities .city-btn {
            padding: 6px 16px;
            border-radius: 20px;
            border: 2px solid #e0e0e0;
            background: white;
            color: #555;
            font-size: 12px;
            cursor: pointer;
            transition: all 0.3s;
            font-weight: 600;
        }
        .quick-cities .city-btn:hover {
            border-color: var(--uganda-green);
            color: var(--uganda-green);
            transform: translateY(-2px);
            background: #f0f8f0;
        }
        .quick-cities .city-btn .emoji { margin-right: 5px; }
        
        /* Bus Cards */
        .bus-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            transition: all 0.3s;
            border-left: 5px solid var(--uganda-green);
        }
        .bus-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        .bus-card .company-badge {
            display: inline-block;
            padding: 4px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            background: var(--uganda-green);
            color: white;
            margin-bottom: 8px;
        }
        
        .bus-card .bus-header {
            display: flex;
            justify-content: space-between;
            align-items: start;
            margin-bottom: 15px;
            flex-wrap: wrap;
            gap: 10px;
        }
        
        .bus-card .bus-name {
            font-size: 22px;
            font-weight: 700;
            color: #333;
        }
        .bus-card .bus-name .flag { font-size: 20px; margin-right: 5px; }
        .bus-card .bus-number { color: #888; font-size: 14px; }
        
        .bus-card .bus-type {
            padding: 4px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
        }
        .bus-type.standard { background: #e3f2fd; color: #1976d2; }
        .bus-type.business { background: #f3e5f5; color: #7b1fa2; }
        .bus-type.luxury { background: #fff3e0; color: #e65100; }
        .bus-type.semi-luxury { background: #e8f5e9; color: #2e7d32; }
        
        .bus-card .route-info {
            display: flex;
            align-items: center;
            gap: 20px;
            padding: 15px 0;
            border-top: 1px solid #f0f0f0;
            border-bottom: 1px solid #f0f0f0;
            margin: 15px 0;
            flex-wrap: wrap;
        }
        .bus-card .route-info .city { font-weight: 700; color: #333; font-size: 18px; }
        .bus-card .route-info .time { color: #888; font-size: 14px; }
        .bus-card .route-info .arrow { color: var(--uganda-green); font-size: 24px; }
        
        .bus-card .bus-details {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 15px;
        }
        .bus-card .bus-details .detail-item {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #666;
            font-size: 14px;
        }
        .bus-card .bus-details .detail-item i { color: var(--uganda-green); width: 20px; }
        
        .bus-card .amenities-tag {
            display: inline-block;
            padding: 2px 12px;
            background: #f0f2f5;
            border-radius: 15px;
            font-size: 12px;
            color: #666;
            margin-right: 5px;
            margin-bottom: 5px;
        }
        
        .bus-card .price-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 15px;
            border-top: 1px solid #f0f0f0;
            flex-wrap: wrap;
            gap: 15px;
        }
        .bus-card .price-section .price {
            font-size: 28px;
            font-weight: 700;
            color: var(--uganda-green);
        }
        .bus-card .price-section .price small {
            font-size: 14px;
            font-weight: 400;
            color: #888;
        }
        
        .bus-card .seats-available { font-size: 14px; }
        .bus-card .seats-available span { font-weight: 700; color: #28a745; }
        .bus-card .seats-available .full { color: #dc3545; }
        
        .btn-book {
            background: #28a745;
            color: white;
            border: none;
            padding: 10px 30px;
            border-radius: 8px;
            font-weight: 700;
            transition: all 0.3s;
        }
        .btn-book:hover {
            background: #218838;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3);
            color: white;
        }
        .btn-book:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none !important;
        }
        .btn-book:disabled:hover { background: #28a745; box-shadow: none; }
        
        .seat-input {
            width: 60px;
            padding: 5px 8px;
            border-radius: 5px;
            border: 1px solid #ddd;
            text-align: center;
        }
        .seat-input:focus { border-color: var(--uganda-green); outline: none; }
        
        .no-results {
            text-align: center;
            padding: 60px 20px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .no-results i { font-size: 64px; color: #ddd; margin-bottom: 20px; }
        .no-results h4 { color: #333; margin-bottom: 10px; }
        .no-results p { color: #888; }
        
        .footer {
            background: white;
            padding: 20px 0;
            text-align: center;
            color: #888;
            font-size: 14px;
            border-top: 1px solid #e0e0e0;
            margin-top: 30px;
        }
        .footer .uganda-flag { color: var(--uganda-green); font-weight: 700; }
        .footer .uganda-yellow { color: var(--uganda-yellow); }
        
        /* Company Filter Badges */
        .company-filter {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 15px;
        }
        .company-filter .company-badge {
            padding: 8px 18px;
            border-radius: 25px;
            border: 2px solid #e0e0e0;
            background: white;
            cursor: pointer;
            transition: all 0.3s;
            font-weight: 600;
            font-size: 13px;
        }
        .company-filter .company-badge:hover {
            border-color: var(--uganda-green);
            background: #f0f8f0;
        }
        .company-filter .company-badge.active {
            border-color: var(--uganda-green);
            background: var(--uganda-green);
            color: white;
        }
        
        @media (max-width: 768px) {
            .bus-card .bus-header { flex-direction: column; gap: 10px; }
            .bus-card .route-info { flex-direction: column; gap: 5px; text-align: center; }
            .bus-card .price-section { flex-direction: column; gap: 15px; text-align: center; }
            .bus-card .bus-details { justify-content: center; }
            .search-section { padding: 20px; }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php">
                <i class="fas fa-bus"></i> 🇺🇬 Bus Booking
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="find-buses.php"><i class="fas fa-search"></i> Find Buses</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="my-bookings.php"><i class="fas fa-ticket-alt"></i> My Bookings</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="profile.php"><i class="fas fa-user"></i> Profile</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    
    <!-- Main Content -->
    <div class="main-content">
        <div class="container">
            <!-- Messages -->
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
            
            <!-- Search Section -->
            <div class="search-section">
                <h3><i class="fas fa-search"></i> Find Your Bus in Uganda 🇺🇬</h3>
                
                <!-- Quick City Selection -->
                <div class="quick-cities">
                    <button class="city-btn" onclick="setCity('Kampala', 'Entebbe')"><span class="emoji">🏙️</span> Kampala → Entebbe</button>
                    <button class="city-btn" onclick="setCity('Kampala', 'Jinja')"><span class="emoji">🏙️</span> Kampala → Jinja</button>
                    <button class="city-btn" onclick="setCity('Kampala', 'Gulu')"><span class="emoji">🏙️</span> Kampala → Gulu</button>
                    <button class="city-btn" onclick="setCity('Kampala', 'Mbarara')"><span class="emoji">🏙️</span> Kampala → Mbarara</button>
                    <button class="city-btn" onclick="setCity('Kampala', 'Kisoro')"><span class="emoji">🏙️</span> Kampala → Kisoro</button>
                    <button class="city-btn" onclick="setCity('Kampala', 'Arua')"><span class="emoji">🏙️</span> Kampala → Arua</button>
                    <button class="city-btn" onclick="setCity('Kampala', 'Fort Portal')"><span class="emoji">🏙️</span> Kampala → Fort Portal</button>
                    <button class="city-btn" onclick="setCity('Kampala', 'Masaka')"><span class="emoji">🏙️</span> Kampala → Masaka</button>
                    <button class="city-btn" onclick="setCity('Kampala', 'Soroti')"><span class="emoji">🏙️</span> Kampala → Soroti</button>
                    <button class="city-btn" onclick="setCity('Kampala', 'Lira')"><span class="emoji">🏙️</span> Kampala → Lira</button>
                    <button class="city-btn" onclick="setCity('Kampala', 'Mbale')"><span class="emoji">🏙️</span> Kampala → Mbale</button>
                </div>
                
                <form method="GET" action="" class="search-form mt-3">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label for="departure" class="form-label">
                                <i class="fas fa-map-marker-alt" style="color: #28a745;"></i> From
                            </label>
                            <select class="form-control" id="departure" name="departure">
                                <option value="">Select Departure City</option>
                                <?php foreach ($cities as $city): ?>
                                    <option value="<?php echo htmlspecialchars($city); ?>" 
                                        <?php echo $search_departure === $city ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($city); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="arrival" class="form-label">
                                <i class="fas fa-map-marker-alt" style="color: #dc3545;"></i> To
                            </label>
                            <select class="form-control" id="arrival" name="arrival">
                                <option value="">Select Arrival City</option>
                                <?php foreach ($cities as $city): ?>
                                    <option value="<?php echo htmlspecialchars($city); ?>" 
                                        <?php echo $search_arrival === $city ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($city); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label for="travel_date" class="form-label">
                                <i class="fas fa-calendar"></i> Date
                            </label>
                            <input type="date" class="form-control" id="travel_date" name="travel_date" 
                                   value="<?php echo htmlspecialchars($search_date); ?>"
                                   min="<?php echo date('Y-m-d'); ?>">
                        </div>
                        <div class="col-md-2">
                            <label for="company" class="form-label">
                                <i class="fas fa-building"></i> Company
                            </label>
                            <select class="form-control" id="company" name="company">
                                <option value="all">All Companies</option>
                                <?php foreach ($companies as $company): ?>
                                    <option value="<?php echo $company['id']; ?>" 
                                        <?php echo $search_company == $company['id'] ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($company['company_name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn-search">
                                <i class="fas fa-bus"></i> Search
                            </button>
                        </div>
                    </div>
                </form>
            </div>
            
            <!-- Results -->
            <?php if (!empty($buses)): ?>
                <div class="row">
                    <div class="col-12">
                        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap">
                            <h4><i class="fas fa-bus" style="color: #006400;"></i> Available Buses (<?php echo count($buses); ?>)</h4>
                            <small class="text-muted">
                                <?php if (!empty($search_departure) && !empty($search_arrival)): ?>
                                    🇺🇬 <?php echo htmlspecialchars($search_departure); ?> 
                                    <i class="fas fa-arrow-right"></i> 
                                    <?php echo htmlspecialchars($search_arrival); ?>
                                    <?php if (!empty($search_date)): ?>
                                        on <?php echo date('M d, Y', strtotime($search_date)); ?>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </small>
                        </div>
                        
                        <?php foreach ($buses as $bus): ?>
                            <div class="bus-card">
                                <div class="bus-header">
                                    <div>
                                        <div class="company-badge">
                                            <?php echo getCompanyLogo($bus['company_code']); ?>
                                            <?php echo htmlspecialchars($bus['company_name']); ?>
                                        </div>
                                        <div class="bus-name">
                                            <span class="flag">🚌</span>
                                            <?php echo htmlspecialchars($bus['bus_name'] ?? 'Bus'); ?>
                                            <span class="bus-type <?php echo $bus['bus_type'] ?? 'standard'; ?>">
                                                <i class="fas fa-star"></i> <?php echo ucfirst($bus['bus_type'] ?? 'Standard'); ?>
                                            </span>
                                        </div>
                                        <div class="bus-number">
                                            <i class="fas fa-tag"></i> <?php echo htmlspecialchars($bus['bus_number'] ?? 'N/A'); ?>
                                        </div>
                                    </div>
                                    <div class="seats-available">
                                        <i class="fas fa-chair"></i> Available: 
                                        <span class="<?php echo ($bus['available_seats'] ?? 0) <= 0 ? 'full' : ''; ?>">
                                            <?php echo max(0, $bus['available_seats'] ?? 0); ?>
                                        </span> seats
                                        <?php if (($bus['available_seats'] ?? 0) <= 0): ?>
                                            <span class="badge bg-danger">FULL</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                
                                <div class="route-info">
                                    <div class="text-center">
                                        <div class="city">
                                            <i class="fas fa-map-marker-alt" style="color: #28a745;"></i>
                                            <?php echo htmlspecialchars($bus['departure_city'] ?? 'N/A'); ?>
                                        </div>
                                        <div class="time">
                                            <i class="far fa-clock"></i> 
                                            <?php echo date('h:i A', strtotime($bus['departure_time'] ?? 'now')); ?>
                                        </div>
                                    </div>
                                    <div class="arrow">
                                        <i class="fas fa-long-arrow-alt-right"></i>
                                    </div>
                                    <div class="text-center">
                                        <div class="city">
                                            <i class="fas fa-map-marker-alt" style="color: #dc3545;"></i>
                                            <?php echo htmlspecialchars($bus['arrival_city'] ?? 'N/A'); ?>
                                        </div>
                                        <div class="time">
                                            <i class="far fa-clock"></i> 
                                            <?php echo date('h:i A', strtotime($bus['arrival_time'] ?? 'now')); ?>
                                        </div>
                                    </div>
                                    <div class="ms-auto text-muted small">
                                        <i class="fas fa-road"></i> <?php echo $bus['distance_km'] ?? 'N/A'; ?> km
                                    </div>
                                </div>
                                
                                <div class="bus-details">
                                    <div class="detail-item">
                                        <i class="fas fa-users"></i>
                                        Capacity: <?php echo $bus['capacity'] ?? 40; ?> seats
                                    </div>
                                    <?php if (!empty($bus['amenities'])): ?>
                                        <div class="detail-item">
                                            <i class="fas fa-cog"></i>
                                            <?php 
                                            $amenities = is_array($bus['amenities']) ? $bus['amenities'] : explode(',', $bus['amenities']);
                                            foreach ($amenities as $amenity): 
                                                $amenity = trim($amenity);
                                                if (!empty($amenity)):
                                            ?>
                                                <span class="amenities-tag">
                                                    <i class="fas fa-check-circle" style="color: #28a745;"></i> 
                                                    <?php echo htmlspecialchars($amenity); ?>
                                                </span>
                                            <?php endif; endforeach; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="price-section">
                                    <div>
                                        <div class="price">
                                            <?php echo formatCurrency($bus['price'] ?? 0); ?>
                                            <small>per seat</small>
                                        </div>
                                    </div>
                                    
                                    <form method="POST" action="" style="display: inline;">
                                        <input type="hidden" name="schedule_id" value="<?php echo $bus['schedule_id']; ?>">
                                        <div class="d-flex align-items-center gap-2 flex-wrap">
                                            <div>
                                                <label for="seats_<?php echo $bus['schedule_id']; ?>" class="form-label mb-0 small">Seats</label>
                                                <input type="number" name="seats" id="seats_<?php echo $bus['schedule_id']; ?>" 
                                                       value="1" min="1" 
                                                       max="<?php echo max(0, $bus['available_seats'] ?? 0); ?>" 
                                                       class="seat-input"
                                                       <?php echo ($bus['available_seats'] ?? 0) <= 0 ? 'disabled' : ''; ?>>
                                            </div>
                                            <button type="submit" name="book_bus" class="btn-book" 
                                                    <?php echo ($bus['available_seats'] ?? 0) <= 0 ? 'disabled' : ''; ?>>
                                                <i class="fas fa-ticket-alt"></i> Book Now
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php elseif ($_SERVER['REQUEST_METHOD'] === 'GET' && (isset($_GET['departure']) && !empty($_GET['departure']))): ?>
                <div class="no-results">
                    <i class="fas fa-bus"></i>
                    <h4>No buses found</h4>
                    <p>We couldn't find any buses matching your search criteria.</p>
                    <p class="text-muted">Try adjusting your search or selecting different cities in Uganda.</p>
                    <a href="find-buses.php" class="btn btn-search mt-3">
                        <i class="fas fa-search"></i> New Search
                    </a>
                </div>
            <?php else: ?>
                <div class="no-results">
                    <i class="fas fa-search"></i>
                    <h4>Search for Buses in Uganda 🇺🇬</h4>
                    <p>Select your departure city, arrival city, and travel date to find available buses.</p>
                    <p class="text-muted">We connect major cities across Uganda including Kampala, Entebbe, Jinja, Gulu, Mbarara, and more.</p>
                    <div class="mt-3">
                        <span class="badge bg-success p-2 m-1">🏙️ Kampala → Entebbe</span>
                        <span class="badge bg-success p-2 m-1">🏙️ Kampala → Jinja</span>
                        <span class="badge bg-success p-2 m-1">🏙️ Kampala → Gulu</span>
                        <span class="badge bg-success p-2 m-1">🏙️ Kampala → Mbarara</span>
                        <span class="badge bg-success p-2 m-1">🏙️ Kampala → Kisoro</span>
                        <span class="badge bg-success p-2 m-1">🏙️ Kampala → Arua</span>
                    </div>
                    <div class="mt-2">
                        <span class="badge bg-info p-2 m-1">🚌 Link Bus</span>
                        <span class="badge bg-info p-2 m-1">🌍 Global Bus</span>
                        <span class="badge bg-info p-2 m-1">⭐ YY Bus</span>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Footer -->
    <div class="footer">
        <div class="container">
            <p>
                &copy; <?php echo date('Y'); ?> <span class="uganda-flag">🇺🇬 Uganda Bus Booking System</span>. All rights reserved. 
                <span class="mx-2">|</span> 
                <i class="fas fa-bus"></i> Connecting Uganda 
                <span class="mx-2">|</span>
                <span class="uganda-yellow">✈️</span> Link Bus <span class="mx-1">•</span>
                <span class="uganda-yellow">🌍</span> Global Bus <span class="mx-1">•</span>
                <span class="uganda-yellow">⭐</span> YY Bus
            </p>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Set city for quick selection
        function setCity(departure, arrival) {
            document.getElementById('departure').value = departure;
            document.getElementById('arrival').value = arrival;
            document.querySelector('.btn-search').click();
        }
        
        // Auto-dismiss alerts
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
        
        // Validate seat selection
        document.querySelectorAll('input[name="seats"]').forEach(function(input) {
            input.addEventListener('change', function() {
                const max = parseInt(this.getAttribute('max'));
                const val = parseInt(this.value);
                if (val > max) {
                    this.value = max;
                }
                if (val < 1 || isNaN(val)) {
                    this.value = 1;
                }
            });
        });
    </script>
</body>
</html>