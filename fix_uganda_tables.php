<?php
// fix_uganda_tables.php - Run this once to set up Ugandan bus system

require_once 'config/database.php';

echo "<h2>🇺🇬 Setting Up Uganda Bus Booking System</h2>";

try {
    // Add columns if missing
    echo "Checking tables...<br>";
    
    // Fix buses table
    $stmt = $conn->query("SHOW COLUMNS FROM buses");
    $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    if (!in_array('bus_type', $columns)) {
        $conn->exec("ALTER TABLE buses ADD COLUMN bus_type ENUM('standard', 'business', 'luxury') DEFAULT 'standard'");
        echo "✅ Added bus_type column<br>";
    }
    
    if (!in_array('amenities', $columns)) {
        $conn->exec("ALTER TABLE buses ADD COLUMN amenities TEXT");
        echo "✅ Added amenities column<br>";
    }
    
    // Clear and insert Ugandan bus companies
    echo "Inserting Ugandan bus companies...<br>";
    $conn->exec("TRUNCATE TABLE buses");
    $conn->exec("
        INSERT INTO buses (bus_name, bus_number, capacity, bus_type, amenities) VALUES
        ('Kampala Coach', 'KC-001', 45, 'standard', 'AC, Reclining Seats, WiFi, TV'),
        ('Pearl Express', 'PE-002', 40, 'luxury', 'AC, Reclining Seats, WiFi, TV, Snacks, USB Charging'),
        ('Uganda Bus Service', 'UB-003', 50, 'standard', 'AC, Reclining Seats, WiFi'),
        ('East African Coaches', 'EA-004', 42, 'business', 'AC, Reclining Seats, WiFi, Power Outlets, TV'),
        ('Royal Express', 'RE-005', 38, 'luxury', 'AC, Reclining Seats, WiFi, TV, Meals, USB Charging'),
        ('City Link', 'CL-006', 47, 'standard', 'AC, Reclining Seats, WiFi, TV'),
        ('Trans Uganda', 'TU-007', 44, 'business', 'AC, Reclining Seats, WiFi, Power Outlets, TV'),
        ('Gaba Express', 'GE-008', 40, 'standard', 'AC, Reclining Seats, WiFi'),
        ('Luxury Coaches', 'LC-009', 35, 'luxury', 'AC, Reclining Seats, WiFi, TV, Snacks, USB Charging'),
        ('Mukwano Bus', 'MB-010', 48, 'standard', 'AC, Reclining Seats, WiFi, TV'),
        ('Northern Express', 'NE-011', 42, 'business', 'AC, Reclining Seats, WiFi, TV, Power Outlets'),
        ('Western Coaches', 'WC-012', 45, 'standard', 'AC, Reclining Seats, WiFi, TV'),
        ('Mountain Express', 'ME-013', 38, 'luxury', 'AC, Reclining Seats, WiFi, TV, Snacks, USB Charging')
    ");
    echo "✅ Bus companies inserted<br>";
    
    // Fix routes table
    $stmt = $conn->query("SHOW COLUMNS FROM routes");
    $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    if (!in_array('departure_city', $columns)) {
        $conn->exec("ALTER TABLE routes ADD COLUMN departure_city VARCHAR(100) NOT NULL");
        echo "✅ Added departure_city column<br>";
    }
    
    if (!in_array('arrival_city', $columns)) {
        $conn->exec("ALTER TABLE routes ADD COLUMN arrival_city VARCHAR(100) NOT NULL");
        echo "✅ Added arrival_city column<br>";
    }
    
    if (!in_array('departure_time', $columns)) {
        $conn->exec("ALTER TABLE routes ADD COLUMN departure_time TIME");
        echo "✅ Added departure_time column<br>";
    }
    
    if (!in_array('arrival_time', $columns)) {
        $conn->exec("ALTER TABLE routes ADD COLUMN arrival_time TIME");
        echo "✅ Added arrival_time column<br>";
    }
    
    if (!in_array('price', $columns)) {
        $conn->exec("ALTER TABLE routes ADD COLUMN price DECIMAL(10,2) DEFAULT 0");
        echo "✅ Added price column<br>";
    }
    
    if (!in_array('distance_km', $columns)) {
        $conn->exec("ALTER TABLE routes ADD COLUMN distance_km INT");
        echo "✅ Added distance_km column<br>";
    }
    
    // Insert Ugandan routes
    echo "Inserting Ugandan routes...<br>";
    $conn->exec("TRUNCATE TABLE routes");
    $conn->exec("
        INSERT INTO routes (departure_city, arrival_city, departure_time, arrival_time, distance_km, price) VALUES
        ('Kampala', 'Entebbe', '06:00:00', '07:30:00', 40, 15000),
        ('Kampala', 'Entebbe', '10:00:00', '11:30:00', 40, 15000),
        ('Kampala', 'Entebbe', '14:00:00', '15:30:00', 40, 15000),
        ('Kampala', 'Entebbe', '18:00:00', '19:30:00', 40, 15000),
        ('Kampala', 'Jinja', '07:00:00', '09:30:00', 85, 20000),
        ('Kampala', 'Jinja', '12:00:00', '14:30:00', 85, 20000),
        ('Kampala', 'Jinja', '17:00:00', '19:30:00', 85, 20000),
        ('Kampala', 'Gulu', '06:30:00', '12:30:00', 340, 50000),
        ('Kampala', 'Gulu', '14:00:00', '20:00:00', 340, 50000),
        ('Kampala', 'Mbarara', '07:00:00', '11:00:00', 260, 40000),
        ('Kampala', 'Mbarara', '13:00:00', '17:00:00', 260, 40000),
        ('Kampala', 'Mbarara', '19:00:00', '23:00:00', 260, 40000),
        ('Kampala', 'Kisoro', '05:00:00', '11:00:00', 410, 55000),
        ('Kampala', 'Kisoro', '13:00:00', '19:00:00', 410, 55000),
        ('Kampala', 'Arua', '06:00:00', '14:00:00', 420, 60000),
        ('Kampala', 'Arua', '14:00:00', '22:00:00', 420, 60000),
        ('Kampala', 'Fort Portal', '07:00:00', '12:00:00', 300, 45000),
        ('Kampala', 'Fort Portal', '15:00:00', '20:00:00', 300, 45000),
        ('Kampala', 'Masaka', '06:00:00', '08:30:00', 140, 25000),
        ('Kampala', 'Masaka', '10:00:00', '12:30:00', 140, 25000),
        ('Kampala', 'Masaka', '14:00:00', '16:30:00', 140, 25000),
        ('Kampala', 'Masaka', '18:00:00', '20:30:00', 140, 25000),
        ('Kampala', 'Soroti', '06:00:00', '11:00:00', 300, 45000),
        ('Kampala', 'Soroti', '12:00:00', '17:00:00', 300, 45000),
        ('Entebbe', 'Kampala', '06:00:00', '07:30:00', 40, 15000),
        ('Entebbe', 'Kampala', '10:00:00', '11:30:00', 40, 15000),
        ('Entebbe', 'Kampala', '14:00:00', '15:30:00', 40, 15000),
        ('Entebbe', 'Kampala', '18:00:00', '19:30:00', 40, 15000),
        ('Jinja', 'Kampala', '06:30:00', '09:00:00', 85, 20000),
        ('Jinja', 'Kampala', '12:00:00', '14:30:00', 85, 20000),
        ('Jinja', 'Kampala', '17:30:00', '20:00:00', 85, 20000),
        ('Mbarara', 'Kampala', '06:00:00', '10:00:00', 260, 40000),
        ('Mbarara', 'Kampala', '12:00:00', '16:00:00', 260, 40000),
        ('Mbarara', 'Kampala', '18:00:00', '22:00:00', 260, 40000),
        ('Gulu', 'Kampala', '06:00:00', '12:00:00', 340, 50000),
        ('Gulu', 'Kampala', '14:00:00', '20:00:00', 340, 50000),
        ('Masaka', 'Kampala', '06:00:00', '08:30:00', 140, 25000),
        ('Masaka', 'Kampala', '10:00:00', '12:30:00', 140, 25000),
        ('Masaka', 'Kampala', '14:00:00', '16:30:00', 140, 25000),
        ('Masaka', 'Kampala', '18:00:00', '20:30:00', 140, 25000)
    ");
    echo "✅ Ugandan routes inserted<br>";
    
    echo "<br><strong>✅ Uganda Bus Booking System is ready! 🇺🇬</strong><br>";
    echo "<a href='find-buses.php' class='btn btn-success'>Go to Find Buses</a>";
    
} catch (PDOException $e) {
    echo "<strong>Error:</strong> " . $e->getMessage();
}
?>