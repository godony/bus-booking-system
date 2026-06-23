<?php
// buses.php - Buses Management Page with Live Data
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

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Handle CRUD Operations
$message = '';
$messageType = '';

// Add Bus
if (isset($_POST['add_bus'])) {
    $bus_number = $_POST['bus_number'];
    $capacity = $_POST['capacity'];
    $status = $_POST['status'];
    $bus_type = $_POST['bus_type'];
    $amenities = isset($_POST['amenities']) ? implode(', ', $_POST['amenities']) : '';
    
    try {
        $query = "INSERT INTO buses (bus_number, capacity, status, bus_type, amenities) 
                  VALUES (:bus_number, :capacity, :status, :bus_type, :amenities)";
        $stmt = $conn->prepare($query);
        $stmt->execute([
            ':bus_number' => $bus_number,
            ':capacity' => $capacity,
            ':status' => $status,
            ':bus_type' => $bus_type,
            ':amenities' => $amenities
        ]);
        $message = "Bus added successfully!";
        $messageType = "success";
    } catch(PDOException $e) {
        $message = "Error adding bus: " . $e->getMessage();
        $messageType = "error";
    }
}

// Update Bus
if (isset($_POST['update_bus'])) {
    $id = $_POST['bus_id'];
    $bus_number = $_POST['bus_number'];
    $capacity = $_POST['capacity'];
    $status = $_POST['status'];
    $bus_type = $_POST['bus_type'];
    $amenities = isset($_POST['amenities']) ? implode(', ', $_POST['amenities']) : '';
    
    try {
        $query = "UPDATE buses SET 
                  bus_number = :bus_number, 
                  capacity = :capacity, 
                  status = :status,
                  bus_type = :bus_type,
                  amenities = :amenities
                  WHERE id = :id";
        $stmt = $conn->prepare($query);
        $stmt->execute([
            ':bus_number' => $bus_number,
            ':capacity' => $capacity,
            ':status' => $status,
            ':bus_type' => $bus_type,
            ':amenities' => $amenities,
            ':id' => $id
        ]);
        $message = "Bus updated successfully!";
        $messageType = "success";
    } catch(PDOException $e) {
        $message = "Error updating bus: " . $e->getMessage();
        $messageType = "error";
    }
}

// Delete Bus
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    try {
        // Check if bus has bookings
        $check = $conn->prepare("SELECT COUNT(*) as count FROM bookings WHERE bus_id = :id");
        $check->execute([':id' => $id]);
        $result = $check->fetch(PDO::FETCH_ASSOC);
        
        if ($result['count'] > 0) {
            $message = "Cannot delete bus with existing bookings!";
            $messageType = "error";
        } else {
            $stmt = $conn->prepare("DELETE FROM buses WHERE id = :id");
            $stmt->execute([':id' => $id]);
            $message = "Bus deleted successfully!";
            $messageType = "success";
        }
    } catch(PDOException $e) {
        $message = "Error deleting bus: " . $e->getMessage();
        $messageType = "error";
    }
}

// Toggle Bus Status
if (isset($_GET['toggle'])) {
    $id = $_GET['toggle'];
    try {
        $stmt = $conn->prepare("SELECT status FROM buses WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $current = $stmt->fetch(PDO::FETCH_ASSOC);
        $newStatus = ($current['status'] == 'active') ? 'inactive' : 'active';
        
        $update = $conn->prepare("UPDATE buses SET status = :status WHERE id = :id");
        $update->execute([':status' => $newStatus, ':id' => $id]);
        $message = "Bus status updated successfully!";
        $messageType = "success";
    } catch(PDOException $e) {
        $message = "Error updating status: " . $e->getMessage();
        $messageType = "error";
    }
}

// Fetch all buses with additional stats
function getBusesData($conn) {
    try {
        $query = "SELECT b.*, 
                  (SELECT COUNT(*) FROM bookings WHERE bus_id = b.id) as total_bookings,
                  (SELECT COALESCE(SUM(seats_booked), 0) FROM bookings WHERE bus_id = b.id) as total_passengers,
                  (SELECT COALESCE(SUM(total_amount), 0) FROM bookings WHERE bus_id = b.id AND status != 'cancelled') as total_revenue
                  FROM buses b
                  ORDER BY b.id DESC";
        $stmt = $conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch(PDOException $e) {
        return [];
    }
}

// Get single bus for editing
function getBusById($conn, $id) {
    try {
        $stmt = $conn->prepare("SELECT * FROM buses WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    } catch(PDOException $e) {
        return null;
    }
}

$buses = getBusesData($conn);

// Get bus for editing if edit parameter exists
$editBus = null;
if (isset($_GET['edit'])) {
    $editBus = getBusById($conn, $_GET['edit']);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buses Management - Bus Booking System</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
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

        /* Navigation */
        .top-nav {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .nav-brand {
            display: flex;
            align-items: center;
            gap: 1rem;
            color: white;
            text-decoration: none;
        }

        .nav-brand h1 {
            font-size: 1.5rem;
            font-weight: 600;
        }

        .nav-brand i {
            font-size: 2rem;
        }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 1.5rem;
            color: white;
        }

        .nav-user {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            cursor: pointer;
        }

        .back-btn {
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            background: rgba(255,255,255,0.2);
            border-radius: 8px;
            transition: background 0.2s;
        }

        .back-btn:hover {
            background: rgba(255,255,255,0.3);
        }

        /* Main Container */
        .container {
            max-width: 1440px;
            margin: 0 auto;
            padding: 1.5rem;
        }

        /* Page Header */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .page-header h2 {
            font-size: 1.75rem;
            font-weight: 700;
        }

        .page-header .subtitle {
            color: #6b7280;
            font-size: 0.875rem;
            margin-top: 0.25rem;
        }

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
            transition: transform 0.2s;
        }

        .stat-card:hover {
            transform: translateY(-2px);
        }

        .stat-card .stat-label {
            color: #6b7280;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            font-weight: 600;
        }

        .stat-card .stat-value {
            font-size: 1.75rem;
            font-weight: 700;
            margin-top: 0.25rem;
        }

        .stat-card .stat-icon {
            float: right;
            font-size: 2rem;
            opacity: 0.3;
        }

        /* Buttons */
        .btn-primary {
            background: #667eea;
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: background 0.2s;
            text-decoration: none;
            font-family: inherit;
        }

        .btn-primary:hover {
            background: #5a67d8;
        }

        .btn-secondary {
            background: #e5e7eb;
            color: #1a1a2e;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 500;
            transition: background 0.2s;
            text-decoration: none;
            font-family: inherit;
        }

        .btn-secondary:hover {
            background: #d1d5db;
        }

        .btn-success {
            background: #10b981;
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 500;
            transition: background 0.2s;
            font-size: 0.875rem;
        }

        .btn-success:hover {
            background: #059669;
        }

        .btn-danger {
            background: #ef4444;
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 500;
            transition: background 0.2s;
            font-size: 0.875rem;
        }

        .btn-danger:hover {
            background: #dc2626;
        }

        .btn-warning {
            background: #f59e0b;
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 500;
            transition: background 0.2s;
            font-size: 0.875rem;
        }

        .btn-warning:hover {
            background: #d97706;
        }

        .btn-sm {
            padding: 0.25rem 0.75rem;
            font-size: 0.75rem;
        }

        /* Table */
        .table-container {
            background: white;
            border-radius: 16px;
            padding: 1.5rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
            overflow-x: auto;
        }

        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .table-header .filters {
            display: flex;
            gap: 0.75rem;
            align-items: center;
            flex-wrap: wrap;
        }

        .table-header input,
        .table-header select {
            padding: 0.5rem 1rem;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            font-family: inherit;
            font-size: 0.875rem;
            background: white;
        }

        .table-header input:focus,
        .table-header select:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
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
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        td {
            padding: 0.75rem 0.5rem;
            border-bottom: 1px solid #f3f4f6;
            color: #1a1a2e;
            font-size: 0.875rem;
            vertical-align: middle;
        }

        tr:hover td {
            background: #f9fafb;
        }

        .status-badge {
            display: inline-flex;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .status-badge.active {
            background: #d1fae5;
            color: #065f46;
        }

        .status-badge.inactive {
            background: #fecaca;
            color: #991b1b;
        }

        .status-badge.maintenance {
            background: #fed7aa;
            color: #92400e;
        }

        .action-buttons {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .action-btn {
            padding: 0.25rem 0.5rem;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            transition: all 0.2s;
            font-size: 0.875rem;
        }

        .action-btn.edit {
            background: #dbeafe;
            color: #2563eb;
        }

        .action-btn.edit:hover {
            background: #bfdbfe;
        }

        .action-btn.delete {
            background: #fecaca;
            color: #dc2626;
        }

        .action-btn.delete:hover {
            background: #fca5a5;
        }

        .action-btn.toggle {
            background: #e5e7eb;
            color: #6b7280;
        }

        .action-btn.toggle:hover {
            background: #d1d5db;
        }

        .action-btn.toggle.active {
            background: #d1fae5;
            color: #065f46;
        }

        .action-btn.toggle.inactive {
            background: #fecaca;
            color: #991b1b;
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
            justify-content: center;
            align-items: center;
        }

        .modal.active {
            display: flex;
        }

        .modal-content {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            max-width: 600px;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
            animation: slideIn 0.3s ease;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .modal-header h2 {
            font-size: 1.25rem;
            font-weight: 600;
        }

        .modal-close {
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: #6b7280;
            transition: color 0.2s;
        }

        .modal-close:hover {
            color: #1a1a2e;
        }

        .form-group {
            margin-bottom: 1.25rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            font-size: 0.875rem;
            color: #374151;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            font-family: inherit;
            font-size: 0.875rem;
            transition: border-color 0.2s;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .form-group .checkbox-group {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            margin-top: 0.5rem;
        }

        .form-group .checkbox-group label {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-weight: 400;
            cursor: pointer;
        }

        .form-group .checkbox-group input[type="checkbox"] {
            width: auto;
            width: 18px;
            height: 18px;
            cursor: pointer;
        }

        .modal-footer {
            display: flex;
            gap: 0.75rem;
            justify-content: flex-end;
            margin-top: 1.5rem;
        }

        /* Alert Messages */
        .alert {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .alert.success {
            background: #d1fae5;
            color: #065f46;
            border-left: 4px solid #10b981;
        }

        .alert.error {
            background: #fecaca;
            color: #991b1b;
            border-left: 4px solid #ef4444;
        }

        .alert i {
            font-size: 1.25rem;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            color: #6b7280;
        }

        .empty-state i {
            font-size: 4rem;
            opacity: 0.3;
            margin-bottom: 1rem;
        }

        .empty-state h3 {
            font-size: 1.25rem;
            color: #1a1a2e;
            margin-bottom: 0.5rem;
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
        .notification.info { border-left-color: #667eea; }

        .notification i {
            font-size: 1.25rem;
        }

        .notification.success i { color: #10b981; }
        .notification.error i { color: #ef4444; }
        .notification.warning i { color: #f59e0b; }
        .notification.info i { color: #667eea; }

        .notification span {
            color: #1a1a2e;
            font-size: 0.875rem;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .top-nav {
                flex-direction: column;
                gap: 1rem;
                padding: 1rem;
            }

            .nav-right {
                width: 100%;
                justify-content: space-between;
                flex-wrap: wrap;
            }

            .page-header {
                flex-direction: column;
                align-items: stretch;
            }

            .stats-grid {
                grid-template-columns: 1fr 1fr;
            }

            .table-header {
                flex-direction: column;
                align-items: stretch;
            }

            .table-header .filters {
                flex-direction: column;
            }

            .action-buttons {
                flex-direction: column;
            }

            .modal-content {
                padding: 1.5rem;
            }
        }

        @keyframes slideIn {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        @keyframes slideOut {
            from {
                transform: translateX(0);
                opacity: 1;
            }
            to {
                transform: translateX(100%);
                opacity: 0;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="top-nav">
        <a href="dashboard.php" class="nav-brand">
            <i class="fas fa-bus"></i>
            <h1>Bus Management</h1>
        </a>
        <div class="nav-right">
            <a href="dashboard.php" class="back-btn">
                <i class="fas fa-arrow-left"></i>
                Back to Dashboard
            </a>
            <div class="nav-user" onclick="window.location.href='profile.php'">
                <span><?php echo htmlspecialchars($_SESSION['username'] ?? 'Admin'); ?></span>
                <i class="fas fa-user-circle" style="font-size: 2rem;"></i>
            </div>
        </div>
    </nav>

    <div class="container">
        <!-- Page Header -->
        <div class="page-header">
            <div>
                <h2><i class="fas fa-bus" style="color: #667eea;"></i> Buses Management</h2>
                <div class="subtitle">Manage all buses in the system</div>
            </div>
            <button class="btn-primary" onclick="openModal('addBusModal')">
                <i class="fas fa-plus"></i>
                Add New Bus
            </button>
        </div>

        <!-- Stats -->
        <?php
        $totalBuses = count($buses);
        $activeBuses = count(array_filter($buses, function($b) { return $b['status'] == 'active'; }));
        $totalCapacity = array_sum(array_column($buses, 'capacity'));
        $totalRevenue = array_sum(array_column($buses, 'total_revenue'));
        ?>
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-bus"></i></div>
                <div class="stat-label">Total Buses</div>
                <div class="stat-value"><?php echo $totalBuses; ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-check-circle" style="color: #10b981;"></i></div>
                <div class="stat-label">Active Buses</div>
                <div class="stat-value"><?php echo $activeBuses; ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-users"></i></div>
                <div class="stat-label">Total Capacity</div>
                <div class="stat-value"><?php echo $totalCapacity; ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-dollar-sign" style="color: #10b981;"></i></div>
                <div class="stat-label">Total Revenue</div>
                <div class="stat-value">$<?php echo number_format($totalRevenue, 2); ?></div>
            </div>
        </div>

        <!-- Alert Messages -->
        <?php if ($message): ?>
        <div class="alert <?php echo $messageType; ?>">
            <i class="fas fa-<?php echo $messageType == 'success' ? 'check-circle' : 'exclamation-circle'; ?>"></i>
            <?php echo htmlspecialchars($message); ?>
        </div>
        <?php endif; ?>

        <!-- Buses Table -->
        <div class="table-container">
            <div class="table-header">
                <h3><i class="fas fa-list-ul" style="color: #667eea;"></i> All Buses</h3>
                <div class="filters">
                    <input type="text" placeholder="Search buses..." id="searchInput" onkeyup="if(event.key==='Enter') filterTable()">
                    <select id="statusFilter" onchange="filterTable()">
                        <option value="all">All Status</option>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                    <button class="btn-primary btn-sm" onclick="filterTable()">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </div>

            <?php if (empty($buses)): ?>
                <div class="empty-state">
                    <i class="fas fa-bus"></i>
                    <h3>No buses found</h3>
                    <p>Click "Add New Bus" to get started.</p>
                </div>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Bus Number</th>
                            <th>Type</th>
                            <th>Capacity</th>
                            <th>Status</th>
                            <th>Bookings</th>
                            <th>Passengers</th>
                            <th>Revenue</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="busesTableBody">
                        <?php foreach ($buses as $bus): ?>
                        <tr>
                            <td><strong>#<?php echo str_pad($bus['id'], 4, '0', STR_PAD_LEFT); ?></strong></td>
                            <td><strong><?php echo htmlspecialchars($bus['bus_number']); ?></strong></td>
                            <td><?php echo htmlspecialchars($bus['bus_type'] ?? 'Standard'); ?></td>
                            <td><?php echo $bus['capacity']; ?> seats</td>
                            <td>
                                <span class="status-badge <?php echo $bus['status']; ?>">
                                    <?php echo ucfirst($bus['status']); ?>
                                </span>
                            </td>
                            <td><?php echo $bus['total_bookings'] ?? 0; ?></td>
                            <td><?php echo $bus['total_passengers'] ?? 0; ?></td>
                            <td>$<?php echo number_format($bus['total_revenue'] ?? 0, 2); ?></td>
                            <td>
                                <div class="action-buttons">
                                    <button class="action-btn edit" onclick="editBus(<?php echo $bus['id']; ?>)">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="action-btn toggle <?php echo $bus['status']; ?>" onclick="toggleBus(<?php echo $bus['id']; ?>)">
                                        <i class="fas fa-<?php echo $bus['status'] == 'active' ? 'pause' : 'play'; ?>"></i>
                                    </button>
                                    <button class="action-btn delete" onclick="deleteBus(<?php echo $bus['id']; ?>, '<?php echo htmlspecialchars($bus['bus_number']); ?>')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>

            <div style="margin-top: 1rem; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
                <span style="color: #6b7280; font-size: 0.875rem;">Showing <?php echo count($buses); ?> buses</span>
                <div>
                    <button class="btn-secondary btn-sm" onclick="exportBuses()">
                        <i class="fas fa-file-export"></i> Export
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Bus Modal -->
    <div class="modal" id="addBusModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2><i class="fas fa-plus-circle" style="color: #667eea;"></i> Add New Bus</h2>
                <button class="modal-close" onclick="closeModal('addBusModal')">&times;</button>
            </div>
            <form method="POST" onsubmit="return validateBusForm(event)">
                <div class="form-group">
                    <label>Bus Number *</label>
                    <input type="text" name="bus_number" placeholder="e.g., BUS-001" required>
                </div>
                <div class="form-group">
                    <label>Bus Type *</label>
                    <select name="bus_type" required>
                        <option value="Standard">Standard</option>
                        <option value="Luxury">Luxury</option>
                        <option value="Mini Bus">Mini Bus</option>
                        <option value="Double Decker">Double Decker</option>
                        <option value="Electric">Electric</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Capacity (seats) *</label>
                    <input type="number" name="capacity" min="10" max="100" value="40" required>
                </div>
                <div class="form-group">
                    <label>Status *</label>
                    <select name="status" required>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                        <option value="maintenance">Maintenance</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Amenities</label>
                    <div class="checkbox-group">
                        <label><input type="checkbox" name="amenities[]" value="AC"> AC</label>
                        <label><input type="checkbox" name="amenities[]" value="WiFi"> WiFi</label>
                        <label><input type="checkbox" name="amenities[]" value="TV"> TV</label>
                        <label><input type="checkbox" name="amenities[]" value="Charging Ports"> Charging Ports</label>
                        <label><input type="checkbox" name="amenities[]" value="Reclining Seats"> Reclining Seats</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-secondary" onclick="closeModal('addBusModal')">Cancel</button>
                    <button type="submit" name="add_bus" class="btn-primary">Add Bus</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Bus Modal -->
    <div class="modal" id="editBusModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2><i class="fas fa-edit" style="color: #667eea;"></i> Edit Bus</h2>
                <button class="modal-close" onclick="closeModal('editBusModal')">&times;</button>
            </div>
            <form method="POST" onsubmit="return validateBusForm(event)">
                <input type="hidden" name="bus_id" id="edit_bus_id">
                <div class="form-group">
                    <label>Bus Number *</label>
                    <input type="text" name="bus_number" id="edit_bus_number" required>
                </div>
                <div class="form-group">
                    <label>Bus Type *</label>
                    <select name="bus_type" id="edit_bus_type" required>
                        <option value="Standard">Standard</option>
                        <option value="Luxury">Luxury</option>
                        <option value="Mini Bus">Mini Bus</option>
                        <option value="Double Decker">Double Decker</option>
                        <option value="Electric">Electric</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Capacity (seats) *</label>
                    <input type="number" name="capacity" id="edit_capacity" min="10" max="100" required>
                </div>
                <div class="form-group">
                    <label>Status *</label>
                    <select name="status" id="edit_status" required>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                        <option value="maintenance">Maintenance</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Amenities</label>
                    <div class="checkbox-group" id="edit_amenities">
                        <label><input type="checkbox" name="amenities[]" value="AC"> AC</label>
                        <label><input type="checkbox" name="amenities[]" value="WiFi"> WiFi</label>
                        <label><input type="checkbox" name="amenities[]" value="TV"> TV</label>
                        <label><input type="checkbox" name="amenities[]" value="Charging Ports"> Charging Ports</label>
                        <label><input type="checkbox" name="amenities[]" value="Reclining Seats"> Reclining Seats</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-secondary" onclick="closeModal('editBusModal')">Cancel</button>
                    <button type="submit" name="update_bus" class="btn-primary">Update Bus</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal" id="deleteModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2><i class="fas fa-exclamation-triangle" style="color: #ef4444;"></i> Confirm Delete</h2>
                <button class="modal-close" onclick="closeModal('deleteModal')">&times;</button>
            </div>
            <p style="margin-bottom: 1.5rem; color: #6b7280;">
                Are you sure you want to delete bus <strong id="deleteBusName"></strong>? This action cannot be undone.
            </p>
            <div class="modal-footer">
                <button type="button" class="btn-secondary" onclick="closeModal('deleteModal')">Cancel</button>
                <a href="#" id="deleteLink" class="btn-danger">Delete Bus</a>
            </div>
        </div>
    </div>

    <!-- Notification Container -->
    <div id="notificationContainer"></div>

    <script>
        // Modal Functions
        function openModal(modalId) {
            document.getElementById(modalId).classList.add('active');
        }

        function closeModal(modalId) {
            document.getElementById(modalId).classList.remove('active');
        }

        // Close modal on outside click
        window.onclick = function(event) {
            if (event.target.classList.contains('modal')) {
                event.target.classList.remove('active');
            }
        }

        // Edit Bus
        function editBus(id) {
            // Fetch bus data via AJAX
            fetch('get_bus.php?id=' + id)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        document.getElementById('edit_bus_id').value = data.bus.id;
                        document.getElementById('edit_bus_number').value = data.bus.bus_number;
                        document.getElementById('edit_bus_type').value = data.bus.bus_type || 'Standard';
                        document.getElementById('edit_capacity').value = data.bus.capacity;
                        document.getElementById('edit_status').value = data.bus.status;
                        
                        // Handle amenities
                        var amenities = data.bus.amenities ? data.bus.amenities.split(', ') : [];
                        var checkboxes = document.querySelectorAll('#edit_amenities input[type="checkbox"]');
                        checkboxes.forEach(function(cb) {
                            cb.checked = amenities.includes(cb.value);
                        });
                        
                        openModal('editBusModal');
                    } else {
                        showNotification('Error loading bus data', 'error');
                    }
                })
                .catch(error => {
                    showNotification('Error: ' + error, 'error');
                });
        }

        // Toggle Bus Status
        function toggleBus(id) {
            if (confirm('Are you sure you want to toggle the status of this bus?')) {
                window.location.href = 'buses.php?toggle=' + id;
            }
        }

        // Delete Bus
        function deleteBus(id, name) {
            document.getElementById('deleteBusName').textContent = name;
            document.getElementById('deleteLink').href = 'buses.php?delete=' + id;
            openModal('deleteModal');
        }

        // Filter Table
        function filterTable() {
            var status = document.getElementById('statusFilter').value;
            var search = document.getElementById('searchInput').value.toLowerCase();
            var rows = document.querySelectorAll('#busesTableBody tr');
            var visibleCount = 0;
            
            rows.forEach(function(row) {
                var rowStatus = row.querySelector('.status-badge')?.textContent.toLowerCase() || '';
                var rowText = row.textContent.toLowerCase();
                
                var show = true;
                if (status !== 'all' && !rowStatus.includes(status)) {
                    show = false;
                }
                if (search && !rowText.includes(search)) {
                    show = false;
                }
                
                row.style.display = show ? '' : 'none';
                if (show) visibleCount++;
            });
            
            showNotification('Showing ' + visibleCount + ' of ' + rows.length + ' buses', 'info');
        }

        // Validate Bus Form
        function validateBusForm(event) {
            var busNumber = event.target.querySelector('input[name="bus_number"]');
            var capacity = event.target.querySelector('input[name="capacity"]');
            
            if (!busNumber.value.trim()) {
                showNotification('Please enter a bus number', 'error');
                return false;
            }
            
            if (parseInt(capacity.value) < 10 || parseInt(capacity.value) > 100) {
                showNotification('Capacity must be between 10 and 100', 'error');
                return false;
            }
            
            return true;
        }

        // Export Buses
        function exportBuses() {
            showNotification('Generating export report...', 'info');
            setTimeout(function() {
                showNotification('Export completed successfully! 📊', 'success');
                window.location.href = 'export_buses.php';
            }, 1000);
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
            
            var colors = {
                success: '#10b981',
                info: '#667eea',
                warning: '#f59e0b',
                error: '#ef4444'
            };
            
            var icons = {
                success: 'fa-check-circle',
                info: 'fa-info-circle',
                warning: 'fa-exclamation-triangle',
                error: 'fa-times-circle'
            };
            
            var notification = document.createElement('div');
            notification.className = 'notification ' + type;
            notification.style.borderLeftColor = colors[type] || colors.info;
            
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

        // Auto-refresh (optional - every 60 seconds)
        setInterval(function() {
            // Refresh the page to show updated data
            // window.location.reload();
        }, 60000);
    </script>
</body>
</html>