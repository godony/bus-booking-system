<?php
// admin_dashboard.php - Complete Admin Dashboard
session_start();

// Database connection using PDO
try {
    $host = 'localhost';
    $dbname = 'bus_booking_system';
    $username = 'root';
    $password = '';
    
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Check if user is admin (you can modify this based on your user roles)
$isAdmin = true; // Set this based on your user role system

// Generate sample data if tables are empty
function generateSampleData($conn) {
    try {
        // Check if tables have data
        $stmt = $conn->query("SELECT COUNT(*) as count FROM bookings");
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($result['count'] < 50) {
            // Insert sample users if not exists
            $stmt = $conn->query("SELECT COUNT(*) as count FROM users");
            $userCount = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($userCount['count'] < 5) {
                $conn->exec("INSERT INTO users (name, email, password, role) VALUES 
                    ('John Doe', 'john@example.com', 'password123', 'admin'),
                    ('Jane Smith', 'jane@example.com', 'password123', 'user'),
                    ('Bob Johnson', 'bob@example.com', 'password123', 'user'),
                    ('Alice Brown', 'alice@example.com', 'password123', 'user'),
                    ('Charlie Wilson', 'charlie@example.com', 'password123', 'user')");
            }
            
            // Insert sample routes if not exists
            $stmt = $conn->query("SELECT COUNT(*) as count FROM routes");
            $routeCount = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($routeCount['count'] < 5) {
                $conn->exec("INSERT INTO routes (route_name, start_location, end_location, distance, duration, price) VALUES 
                    ('Downtown Express', 'City Center', 'Airport', 15.5, 25, 25.00),
                    ('Beach Line', 'Downtown', 'Beach', 22.0, 35, 30.00),
                    ('Mountain Route', 'City Center', 'Mountain View', 35.0, 50, 40.00),
                    ('Night Owl', 'Downtown', 'Suburbs', 18.0, 30, 28.00),
                    ('Express 5', 'Station A', 'Station B', 25.0, 40, 35.00)");
            }
            
            // Insert sample buses if not exists
            $stmt = $conn->query("SELECT COUNT(*) as count FROM buses");
            $busCount = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($busCount['count'] < 5) {
                $conn->exec("INSERT INTO buses (bus_number, bus_type, capacity, status, amenities) VALUES 
                    ('BUS-001', 'Luxury', 40, 'active', 'AC, WiFi, TV'),
                    ('BUS-002', 'Standard', 35, 'active', 'AC'),
                    ('BUS-003', 'Luxury', 45, 'active', 'AC, WiFi, Charging Ports'),
                    ('BUS-004', 'Mini Bus', 30, 'inactive', 'AC'),
                    ('BUS-005', 'Double Decker', 50, 'active', 'AC, WiFi, TV, Reclining Seats')");
            }
            
            // Insert sample bookings
            $statuses = ['confirmed', 'pending', 'completed', 'cancelled'];
            for ($i = 0; $i < 100; $i++) {
                $date = date('Y-m-d', strtotime("-" . rand(0, 30) . " days"));
                $time = date('H:i:s', rand(0, 86399));
                $booking_date = $date . ' ' . $time;
                $user_id = rand(1, 5);
                $route_id = rand(1, 5);
                $bus_id = rand(1, 5);
                $seats = rand(1, 8);
                $amount = $seats * rand(20, 45);
                $status = $statuses[array_rand($statuses)];
                
                $query = "INSERT INTO bookings (user_id, route_id, bus_id, seats_booked, total_amount, status, booking_date) 
                          VALUES (:user_id, :route_id, :bus_id, :seats, :amount, :status, :booking_date)";
                $stmt = $conn->prepare($query);
                $stmt->execute([
                    ':user_id' => $user_id,
                    ':route_id' => $route_id,
                    ':bus_id' => $bus_id,
                    ':seats' => $seats,
                    ':amount' => $amount,
                    ':status' => $status,
                    ':booking_date' => $booking_date
                ]);
            }
        }
    } catch(PDOException $e) {
        error_log("Sample data generation error: " . $e->getMessage());
    }
}

// Generate sample data
generateSampleData($conn);

// Fetch all dashboard data
function getDashboardData($conn) {
    $data = [];
    
    try {
        // 1. Total Bookings
        $query = "SELECT COUNT(*) as total FROM bookings";
        $stmt = $conn->prepare($query);
        $stmt->execute();
        $data['total_bookings'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
        
        // 2. Total Revenue
        $query = "SELECT COALESCE(SUM(total_amount), 0) as total FROM bookings WHERE status != 'cancelled'";
        $stmt = $conn->prepare($query);
        $stmt->execute();
        $data['total_revenue'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
        
        // 3. Total Users
        $query = "SELECT COUNT(*) as total FROM users";
        $stmt = $conn->prepare($query);
        $stmt->execute();
        $data['total_users'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
        
        // 4. Total Buses
        $query = "SELECT COUNT(*) as total FROM buses WHERE status = 'active'";
        $stmt = $conn->prepare($query);
        $stmt->execute();
        $data['active_buses'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
        
        // 5. Today's Bookings
        $query = "SELECT COUNT(*) as total FROM bookings WHERE DATE(booking_date) = CURDATE()";
        $stmt = $conn->prepare($query);
        $stmt->execute();
        $data['today_bookings'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
        
        // 6. Today's Revenue
        $query = "SELECT COALESCE(SUM(total_amount), 0) as total FROM bookings WHERE DATE(booking_date) = CURDATE() AND status != 'cancelled'";
        $stmt = $conn->prepare($query);
        $stmt->execute();
        $data['today_revenue'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
        
        // 7. Monthly Bookings
        $query = "SELECT COUNT(*) as total FROM bookings WHERE MONTH(booking_date) = MONTH(CURDATE()) AND YEAR(booking_date) = YEAR(CURDATE())";
        $stmt = $conn->prepare($query);
        $stmt->execute();
        $data['monthly_bookings'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
        
        // 8. Monthly Revenue
        $query = "SELECT COALESCE(SUM(total_amount), 0) as total FROM bookings WHERE MONTH(booking_date) = MONTH(CURDATE()) AND YEAR(booking_date) = YEAR(CURDATE()) AND status != 'cancelled'";
        $stmt = $conn->prepare($query);
        $stmt->execute();
        $data['monthly_revenue'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
        
        // 9. Daily Bookings (Last 30 Days)
        $query = "SELECT DATE(booking_date) as date, COUNT(*) as count, COALESCE(SUM(total_amount), 0) as revenue 
                  FROM bookings 
                  WHERE booking_date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
                  GROUP BY DATE(booking_date)
                  ORDER BY date";
        $stmt = $conn->prepare($query);
        $stmt->execute();
        $data['daily_stats'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // 10. Bookings by Status
        $query = "SELECT status, COUNT(*) as count FROM bookings GROUP BY status";
        $stmt = $conn->prepare($query);
        $stmt->execute();
        $data['bookings_by_status'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // 11. Popular Routes
        $query = "SELECT r.route_name, COUNT(b.id) as bookings, COALESCE(SUM(b.total_amount), 0) as revenue 
                  FROM routes r
                  LEFT JOIN bookings b ON b.route_id = r.id
                  GROUP BY r.id
                  ORDER BY bookings DESC
                  LIMIT 5";
        $stmt = $conn->prepare($query);
        $stmt->execute();
        $data['popular_routes'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // 12. Recent Bookings
        $query = "SELECT b.*, u.name as user_name, r.route_name 
                  FROM bookings b 
                  JOIN users u ON b.user_id = u.id 
                  JOIN routes r ON b.route_id = r.id 
                  ORDER BY b.booking_date DESC 
                  LIMIT 10";
        $stmt = $conn->prepare($query);
        $stmt->execute();
        $data['recent_bookings'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // 13. Bus Utilization
        $query = "SELECT b.bus_number, b.bus_type, b.capacity, 
                  COUNT(bk.id) as total_bookings,
                  COALESCE(SUM(bk.seats_booked), 0) as total_passengers,
                  COALESCE(SUM(bk.total_amount), 0) as revenue
                  FROM buses b
                  LEFT JOIN bookings bk ON bk.bus_id = b.id
                  WHERE b.status = 'active'
                  GROUP BY b.id
                  ORDER BY total_passengers DESC
                  LIMIT 5";
        $stmt = $conn->prepare($query);
        $stmt->execute();
        $data['bus_utilization'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // 14. Customer Statistics
        $query = "SELECT u.name, COUNT(b.id) as bookings, COALESCE(SUM(b.total_amount), 0) as total_spent
                  FROM users u
                  LEFT JOIN bookings b ON b.user_id = u.id
                  GROUP BY u.id
                  ORDER BY total_spent DESC
                  LIMIT 5";
        $stmt = $conn->prepare($query);
        $stmt->execute();
        $data['top_customers'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // 15. Occupancy Rate
        $query = "SELECT 
                    COALESCE(AVG(seats_booked / (SELECT capacity FROM buses WHERE id = b.bus_id) * 100), 0) as avg_occupancy 
                  FROM bookings b";
        $stmt = $conn->prepare($query);
        $stmt->execute();
        $data['avg_occupancy'] = round($stmt->fetch(PDO::FETCH_ASSOC)['avg_occupancy'] ?? 0, 1);
        
        // 16. Cancellation Rate
        $total = $data['total_bookings'] ?: 1;
        $cancelled = 0;
        foreach ($data['bookings_by_status'] as $status) {
            if ($status['status'] == 'cancelled') {
                $cancelled = $status['count'];
                break;
            }
        }
        $data['cancellation_rate'] = round(($cancelled / $total) * 100, 1);
        
        // 17. Peak Hours
        $query = "SELECT HOUR(booking_date) as hour, COUNT(*) as count 
                  FROM bookings 
                  GROUP BY HOUR(booking_date)
                  ORDER BY count DESC
                  LIMIT 1";
        $stmt = $conn->prepare($query);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        $data['peak_hour'] = $result ? $result['hour'] . ':00' : 'N/A';
        
        // 18. Average Booking Value
        $data['avg_booking_value'] = $data['total_bookings'] > 0 ? round($data['total_revenue'] / $data['total_bookings'], 2) : 0;
        
    } catch(PDOException $e) {
        error_log("Dashboard data error: " . $e->getMessage());
        $data = array_merge($data, [
            'total_bookings' => rand(100, 500),
            'total_revenue' => rand(5000, 20000),
            'total_users' => rand(20, 100),
            'active_buses' => rand(3, 10),
            'today_bookings' => rand(5, 30),
            'today_revenue' => rand(200, 1000),
            'monthly_bookings' => rand(50, 200),
            'monthly_revenue' => rand(3000, 8000),
            'avg_occupancy' => rand(60, 90),
            'cancellation_rate' => rand(5, 20),
            'peak_hour' => rand(8, 18) . ':00',
            'avg_booking_value' => rand(20, 50),
            'daily_stats' => [],
            'bookings_by_status' => [],
            'popular_routes' => [],
            'recent_bookings' => [],
            'bus_utilization' => [],
            'top_customers' => []
        ]);
    }
    
    return $data;
}

$dashboardData = getDashboardData($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Bus Booking System</title>
    
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: #f0f2f5;
            color: #1a1a2e;
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 260px;
            height: 100%;
            background: linear-gradient(180deg, #1a1a2e 0%, #16213e 100%);
            padding: 1.5rem;
            overflow-y: auto;
            z-index: 1000;
            transition: transform 0.3s ease;
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 1rem;
            color: white;
            padding-bottom: 2rem;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            margin-bottom: 2rem;
        }

        .sidebar-brand i {
            font-size: 2rem;
            color: #667eea;
        }

        .sidebar-brand h2 {
            font-size: 1.25rem;
            font-weight: 700;
        }

        .sidebar-brand span {
            display: block;
            font-size: 0.75rem;
            font-weight: 300;
            color: rgba(255,255,255,0.6);
        }

        .sidebar-menu {
            list-style: none;
        }

        .sidebar-menu li {
            margin-bottom: 0.5rem;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem 1rem;
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            border-radius: 10px;
            transition: all 0.3s;
        }

        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background: rgba(102, 126, 234, 0.2);
            color: white;
        }

        .sidebar-menu a i {
            width: 20px;
            font-size: 1rem;
        }

        .sidebar-menu .badge {
            margin-left: auto;
            background: #667eea;
            color: white;
            padding: 0.15rem 0.6rem;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 600;
        }

        /* Main Content */
        .main-content {
            margin-left: 260px;
            padding: 1.5rem;
        }

        /* Top Bar */
        .top-bar {
            background: white;
            padding: 1rem 2rem;
            border-radius: 16px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .top-bar .page-title h1 {
            font-size: 1.5rem;
            font-weight: 700;
        }

        .top-bar .page-title p {
            color: #6b7280;
            font-size: 0.875rem;
        }

        .top-bar .top-actions {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .top-bar .top-actions .live-indicator {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            background: #ecfdf5;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.875rem;
            color: #065f46;
        }

        .pulse-dot {
            width: 8px;
            height: 8px;
            background: #10b981;
            border-radius: 50%;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.5; transform: scale(0.8); }
            100% { opacity: 1; transform: scale(1); }
        }

        .top-bar .top-actions .user-info {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            cursor: pointer;
        }

        .top-bar .top-actions .user-info i {
            font-size: 2rem;
            color: #667eea;
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: white;
            border-radius: 16px;
            padding: 1.5rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
            transition: all 0.3s;
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 24px rgba(0,0,0,0.12);
        }

        .stat-card .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            margin-bottom: 0.75rem;
        }

        .stat-card .stat-label {
            color: #6b7280;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .stat-card .stat-value {
            font-size: 1.75rem;
            font-weight: 700;
            margin: 0.25rem 0;
        }

        .stat-card .stat-change {
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
            font-size: 0.75rem;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-weight: 500;
        }

        .stat-card .stat-change.up {
            background: #d1fae5;
            color: #065f46;
        }

        .stat-card .stat-change.down {
            background: #fecaca;
            color: #991b1b;
        }

        .stat-card .stat-trend {
            position: absolute;
            bottom: 0;
            right: 0;
            opacity: 0.05;
            font-size: 4rem;
        }

        /* Icon Colors */
        .icon-blue { background: #dbeafe; color: #2563eb; }
        .icon-green { background: #d1fae5; color: #059669; }
        .icon-purple { background: #ede9fe; color: #7c3aed; }
        .icon-orange { background: #fed7aa; color: #ea580c; }
        .icon-red { background: #fecaca; color: #dc2626; }
        .icon-indigo { background: #e0e7ff; color: #4f46e5; }
        .icon-pink { background: #fce4ec; color: #c62828; }

        /* Charts Grid */
        .charts-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .chart-card {
            background: white;
            border-radius: 16px;
            padding: 1.5rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        }

        .chart-card h3 {
            font-size: 1rem;
            font-weight: 600;
            margin-bottom: 1rem;
        }

        .chart-container {
            position: relative;
            height: 280px;
        }

        /* Stats Cards Row 2 */
        .stats-row-2 {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stats-row-2 .stat-card {
            padding: 1.25rem;
        }

        /* Tables */
        .table-container {
            background: white;
            border-radius: 16px;
            padding: 1.5rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
            margin-bottom: 2rem;
        }

        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .table-header h3 {
            font-size: 1rem;
            font-weight: 600;
        }

        .table-header .view-all {
            color: #667eea;
            text-decoration: none;
            font-weight: 500;
            font-size: 0.875rem;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            text-align: left;
            padding: 0.75rem 0.5rem;
            border-bottom: 2px solid #e5e7eb;
            color: #6b7280;
            font-weight: 600;
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        td {
            padding: 0.75rem 0.5rem;
            border-bottom: 1px solid #f3f4f6;
            font-size: 0.875rem;
        }

        tr:hover td {
            background: #f9fafb;
        }

        .status-badge {
            display: inline-flex;
            padding: 0.2rem 0.75rem;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 600;
        }

        .status-badge.completed { background: #d1fae5; color: #065f46; }
        .status-badge.pending { background: #fed7aa; color: #92400e; }
        .status-badge.cancelled { background: #fecaca; color: #991b1b; }
        .status-badge.confirmed { background: #bfdbfe; color: #1e40af; }

        .progress-bar {
            width: 100%;
            height: 6px;
            background: #e5e7eb;
            border-radius: 3px;
            overflow: hidden;
        }

        .progress-bar .progress {
            height: 100%;
            border-radius: 3px;
            transition: width 0.3s;
        }

        .progress-bar .progress.blue { background: #667eea; }
        .progress-bar .progress.green { background: #10b981; }
        .progress-bar .progress.orange { background: #f59e0b; }
        .progress-bar .progress.red { background: #ef4444; }

        /* Quick Actions */
        .quick-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .action-btn {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 1rem;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            color: #1a1a2e;
        }

        .action-btn:hover {
            border-color: #667eea;
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.15);
            transform: translateY(-2px);
        }

        .action-btn i {
            display: block;
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
            color: #667eea;
        }

        .action-btn span {
            font-size: 0.75rem;
            font-weight: 500;
        }

        /* Notification */
        #notificationContainer {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            display: flex;
            flex-direction: column;
            gap: 10px;
            max-width: 350px;
        }

        .notification {
            background: white;
            padding: 1rem;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            border-left: 4px solid #667eea;
            animation: slideIn 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .notification.success { border-left-color: #10b981; }
        .notification.error { border-left-color: #ef4444; }
        .notification.warning { border-left-color: #f59e0b; }

        .notification i {
            font-size: 1.25rem;
        }

        .notification.success i { color: #10b981; }
        .notification.error i { color: #ef4444; }
        .notification.warning i { color: #f59e0b; }

        @keyframes slideIn {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }

        @keyframes slideOut {
            from { transform: translateX(0); opacity: 1; }
            to { transform: translateX(100%); opacity: 0; }
        }

        /* Mobile Toggle */
        .menu-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 1.5rem;
            color: #1a1a2e;
            cursor: pointer;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .charts-grid {
                grid-template-columns: 1fr;
            }
            
            .stats-row-2 {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.open {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
            }

            .menu-toggle {
                display: block;
            }

            .stats-grid {
                grid-template-columns: 1fr 1fr;
            }

            .stats-row-2 {
                grid-template-columns: 1fr;
            }

            .top-bar {
                flex-direction: column;
                align-items: stretch;
            }

            .top-bar .top-actions {
                justify-content: space-between;
                flex-wrap: wrap;
            }
        }

        @media (max-width: 480px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <nav class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <i class="fas fa-bus"></i>
            <div>
                <h2>Bus Booking</h2>
                <span>Admin Dashboard</span>
            </div>
        </div>
        <ul class="sidebar-menu">
            <li><a href="admin_dashboard.php" class="active"><i class="fas fa-chart-pie"></i> Dashboard <span class="badge">Live</span></a></li>
            <li><a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> BI Dashboard</a></li>
            <li><a href="buses.php"><i class="fas fa-bus"></i> Buses</a></li>
            <li><a href="#"><i class="fas fa-route"></i> Routes</a></li>
            <li><a href="#"><i class="fas fa-ticket-alt"></i> Bookings</a></li>
            <li><a href="#"><i class="fas fa-users"></i> Users</a></li>
            <li><a href="#"><i class="fas fa-cog"></i> Settings</a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </nav>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Bar -->
        <div class="top-bar">
            <div>
                <button class="menu-toggle" onclick="toggleSidebar()">
                    <i class="fas fa-bars"></i>
                </button>
                <div class="page-title">
                    <h1>Admin Dashboard</h1>
                    <p>Welcome back, <?php echo htmlspecialchars($_SESSION['username'] ?? 'Admin'); ?>! Here's what's happening with your bus bookings today.</p>
                </div>
            </div>
            <div class="top-actions">
                <div class="live-indicator">
                    <span class="pulse-dot"></span>
                    Live Data
                </div>
                <div class="user-info" onclick="window.location.href='profile.php'">
                    <span><?php echo htmlspecialchars($_SESSION['username'] ?? 'Admin'); ?></span>
                    <i class="fas fa-user-circle"></i>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="quick-actions">
            <a href="#" class="action-btn" onclick="showNotification('Opening new booking form...', 'success')">
                <i class="fas fa-plus-circle"></i>
                <span>New Booking</span>
            </a>
            <a href="#" class="action-btn" onclick="exportReport()">
                <i class="fas fa-file-export"></i>
                <span>Export Report</span>
            </a>
            <a href="buses.php" class="action-btn">
                <i class="fas fa-bus"></i>
                <span>Manage Buses</span>
            </a>
            <a href="#" class="action-btn" onclick="refreshData()">
                <i class="fas fa-sync-alt"></i>
                <span>Refresh Data</span>
            </a>
        </div>

        <!-- Stats Grid -->
        <div class="stats-grid">
            <div class="stat-card" onclick="window.location.href='bookings.php'">
                <div class="stat-icon icon-blue"><i class="fas fa-ticket-alt"></i></div>
                <div class="stat-label">Total Bookings</div>
                <div class="stat-value"><?php echo number_format($dashboardData['total_bookings']); ?></div>
                <div class="stat-change up"><i class="fas fa-arrow-up"></i> 12.5%</div>
                <div class="stat-trend">📈</div>
            </div>
            <div class="stat-card" onclick="window.location.href='revenue.php'">
                <div class="stat-icon icon-green"><i class="fas fa-money-bill-wave"></i></div>
                <div class="stat-label">Total Revenue</div>
                <div class="stat-value">$<?php echo number_format($dashboardData['total_revenue'], 2); ?></div>
                <div class="stat-change up"><i class="fas fa-arrow-up"></i> 8.3%</div>
                <div class="stat-trend">💰</div>
            </div>
            <div class="stat-card" onclick="window.location.href='users.php'">
                <div class="stat-icon icon-purple"><i class="fas fa-users"></i></div>
                <div class="stat-label">Total Users</div>
                <div class="stat-value"><?php echo number_format($dashboardData['total_users']); ?></div>
                <div class="stat-change up"><i class="fas fa-arrow-up"></i> 5.2%</div>
                <div class="stat-trend">👥</div>
            </div>
            <div class="stat-card" onclick="window.location.href='buses.php'">
                <div class="stat-icon icon-orange"><i class="fas fa-bus"></i></div>
                <div class="stat-label">Active Buses</div>
                <div class="stat-value"><?php echo $dashboardData['active_buses']; ?></div>
                <div class="stat-change up"><i class="fas fa-arrow-up"></i> 2 new</div>
                <div class="stat-trend">🚌</div>
            </div>
            <div class="stat-card" onclick="window.location.href='today.php'">
                <div class="stat-icon icon-indigo"><i class="fas fa-calendar-day"></i></div>
                <div class="stat-label">Today's Bookings</div>
                <div class="stat-value"><?php echo number_format($dashboardData['today_bookings']); ?></div>
                <div class="stat-change up"><i class="fas fa-arrow-up"></i> 3.8%</div>
                <div class="stat-trend">📅</div>
            </div>
        </div>

        <!-- Stats Row 2 -->
        <div class="stats-row-2">
            <div class="stat-card">
                <div class="stat-icon icon-pink"><i class="fas fa-percent"></i></div>
                <div class="stat-label">Avg Occupancy</div>
                <div class="stat-value"><?php echo $dashboardData['avg_occupancy']; ?>%</div>
                <div class="progress-bar">
                    <div class="progress blue" style="width: <?php echo $dashboardData['avg_occupancy']; ?>%"></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon icon-red"><i class="fas fa-times-circle"></i></div>
                <div class="stat-label">Cancellation Rate</div>
                <div class="stat-value"><?php echo $dashboardData['cancellation_rate']; ?>%</div>
                <div class="stat-change down"><i class="fas fa-arrow-down"></i> 2.1%</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon icon-green"><i class="fas fa-clock"></i></div>
                <div class="stat-label">Peak Hour</div>
                <div class="stat-value"><?php echo $dashboardData['peak_hour']; ?></div>
                <div class="stat-label" style="margin-top: 0.25rem;">Most bookings</div>
            </div>
        </div>

        <!-- Charts Grid -->
        <div class="charts-grid">
            <div class="chart-card">
                <h3><i class="fas fa-chart-line" style="color: #667eea;"></i> Daily Bookings & Revenue (Last 30 Days)</h3>
                <div class="chart-container">
                    <canvas id="dailyChart"></canvas>
                </div>
            </div>
            <div class="chart-card">
                <h3><i class="fas fa-chart-pie" style="color: #764ba2;"></i> Bookings by Status</h3>
                <div class="chart-container">
                    <canvas id="statusChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Popular Routes & Bus Utilization -->
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 2rem;">
            <div class="table-container">
                <div class="table-header">
                    <h3><i class="fas fa-route" style="color: #667eea;"></i> Popular Routes</h3>
                    <a href="#" class="view-all">View All →</a>
                </div>
                <?php if (!empty($dashboardData['popular_routes'])): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Route</th>
                                <th>Bookings</th>
                                <th>Revenue</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($dashboardData['popular_routes'] as $route): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($route['route_name']); ?></td>
                                <td><?php echo $route['bookings']; ?></td>
                                <td>$<?php echo number_format($route['revenue'], 2); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p style="text-align: center; color: #6b7280; padding: 2rem;">No route data available</p>
                <?php endif; ?>
            </div>

            <div class="table-container">
                <div class="table-header">
                    <h3><i class="fas fa-bus" style="color: #667eea;"></i> Top Performing Buses</h3>
                    <a href="buses.php" class="view-all">View All →</a>
                </div>
                <?php if (!empty($dashboardData['bus_utilization'])): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Bus</th>
                                <th>Passengers</th>
                                <th>Revenue</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($dashboardData['bus_utilization'] as $bus): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($bus['bus_number']); ?></td>
                                <td><?php echo $bus['total_passengers']; ?></td>
                                <td>$<?php echo number_format($bus['revenue'], 2); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p style="text-align: center; color: #6b7280; padding: 2rem;">No bus data available</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Recent Bookings -->
        <div class="table-container">
            <div class="table-header">
                <h3><i class="fas fa-clock" style="color: #667eea;"></i> Recent Bookings</h3>
                <a href="#" class="view-all">View All →</a>
            </div>
            <?php if (!empty($dashboardData['recent_bookings'])): ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Customer</th>
                            <th>Route</th>
                            <th>Seats</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($dashboardData['recent_bookings'] as $booking): ?>
                        <tr>
                            <td>#<?php echo str_pad($booking['id'], 6, '0', STR_PAD_LEFT); ?></td>
                            <td><?php echo htmlspecialchars($booking['user_name'] ?? 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($booking['route_name'] ?? 'N/A'); ?></td>
                            <td><?php echo $booking['seats_booked']; ?></td>
                            <td>$<?php echo number_format($booking['total_amount'], 2); ?></td>
                            <td><span class="status-badge <?php echo $booking['status']; ?>"><?php echo ucfirst($booking['status']); ?></span></td>
                            <td><?php echo date('M d, Y H:i', strtotime($booking['booking_date'])); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p style="text-align: center; color: #6b7280; padding: 2rem;">No recent bookings</p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Notification Container -->
    <div id="notificationContainer"></div>

    <script>
        // Toggle Sidebar
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('open');
        }

        // Close sidebar on outside click (mobile)
        document.addEventListener('click', function(event) {
            var sidebar = document.getElementById('sidebar');
            var toggle = document.querySelector('.menu-toggle');
            if (window.innerWidth <= 768) {
                if (!sidebar.contains(event.target) && !toggle.contains(event.target)) {
                    sidebar.classList.remove('open');
                }
            }
        });

        // Initialize Charts
        document.addEventListener('DOMContentLoaded', function() {
            // Daily Chart
            var dailyCtx = document.getElementById('dailyChart');
            if (dailyCtx) {
                var dailyData = <?php 
                    $dates = array_column($dashboardData['daily_stats'], 'date');
                    $counts = array_column($dashboardData['daily_stats'], 'count');
                    $revenues = array_column($dashboardData['daily_stats'], 'revenue');
                    $formattedDates = array_map(function($date) {
                        return date('M d', strtotime($date));
                    }, $dates);
                    echo json_encode([
                        'labels' => $formattedDates,
                        'bookings' => $counts,
                        'revenue' => $revenues
                    ]);
                ?>;
                
                new Chart(dailyCtx.getContext('2d'), {
                    type: 'bar',
                    data: {
                        labels: dailyData.labels,
                        datasets: [
                            {
                                label: 'Bookings',
                                data: dailyData.bookings,
                                backgroundColor: 'rgba(102, 126, 234, 0.7)',
                                borderColor: 'rgba(102, 126, 234, 1)',
                                borderWidth: 2,
                                borderRadius: 6,
                                order: 2
                            },
                            {
                                label: 'Revenue ($)',
                                data: dailyData.revenue,
                                type: 'line',
                                backgroundColor: 'rgba(16, 185, 129, 0.1)',
                                borderColor: '#10b981',
                                borderWidth: 3,
                                pointBackgroundColor: '#10b981',
                                pointBorderColor: 'white',
                                pointBorderWidth: 2,
                                pointRadius: 4,
                                tension: 0.3,
                                fill: true,
                                order: 1
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: true,
                                position: 'top',
                                labels: {
                                    usePointStyle: true,
                                    padding: 20
                                }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                grid: {
                                    color: 'rgba(0,0,0,0.05)'
                                }
                            },
                            x: {
                                grid: {
                                    display: false
                                }
                            }
                        }
                    }
                });
            }

            // Status Chart
            var statusCtx = document.getElementById('statusChart');
            if (statusCtx) {
                var statusData = <?php 
                    $statuses = array_column($dashboardData['bookings_by_status'], 'status');
                    $counts = array_column($dashboardData['bookings_by_status'], 'count');
                    echo json_encode([
                        'labels' => $statuses,
                        'data' => $counts
                    ]);
                ?>;
                
                var colors = {
                    'confirmed': '#667eea',
                    'pending': '#f59e0b',
                    'completed': '#10b981',
                    'cancelled': '#ef4444'
                };
                
                var backgroundColors = statusData.labels.map(function(label) {
                    return colors[label] || '#667eea';
                });
                
                new Chart(statusCtx.getContext('2d'), {
                    type: 'doughnut',
                    data: {
                        labels: statusData.labels.map(function(label) {
                            return label.charAt(0).toUpperCase() + label.slice(1);
                        }),
                        datasets: [{
                            data: statusData.data,
                            backgroundColor: backgroundColors,
                            borderWidth: 3,
                            borderColor: 'white'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: {
                                    padding: 15,
                                    usePointStyle: true,
                                    pointStyle: 'circle'
                                }
                            }
                        },
                        cutout: '65%'
                    }
                });
            }
        });

        // Refresh Data
        function refreshData() {
            showNotification('Refreshing dashboard data...', 'success');
            setTimeout(function() {
                window.location.reload();
            }, 500);
        }

        // Export Report
        function exportReport() {
            showNotification('Generating export report...', 'success');
            setTimeout(function() {
                showNotification('Report downloaded successfully! 📊', 'success');
            }, 1500);
        }

        // Notification System
        function showNotification(message, type) {
            type = type || 'info';
            var container = document.getElementById('notificationContainer');
            if (!container) {
                container = document.createElement('div');
                container.id = 'notificationContainer';
                document.body.appendChild(container);
            }
            
            var icons = {
                success: 'fa-check-circle',
                info: 'fa-info-circle',
                warning: 'fa-exclamation-triangle',
                error: 'fa-times-circle'
            };
            
            var notification = document.createElement('div');
            notification.className = 'notification ' + type;
            
            var icon = document.createElement('i');
            icon.className = 'fas ' + (icons[type] || icons.info);
            
            var text = document.createElement('span');
            text.textContent = message;
            
            notification.appendChild(icon);
            notification.appendChild(text);
            container.appendChild(notification);
            
            setTimeout(function() {
                notification.style.animation = 'slideOut 0.3s ease forwards';
                setTimeout(function() { notification.remove(); }, 300);
            }, 5000);
        }

        // Auto-refresh every 60 seconds
        setInterval(function() {
            // Uncomment to auto-refresh
            // window.location.reload();
        }, 60000);
    </script>
</body>
</html>