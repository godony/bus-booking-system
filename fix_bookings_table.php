<?php
// fix_bookings_table.php - Run this once to fix the bookings table

require_once 'config/database.php';

echo "<h2>Fixing Bookings Table</h2>";

try {
    // Check if bookings table exists
    $stmt = $conn->query("SHOW TABLES LIKE 'bookings'");
    if ($stmt->rowCount() == 0) {
        echo "Creating bookings table...<br>";
        
        // Create the full bookings table
        $conn->exec("
            CREATE TABLE bookings (
                id INT AUTO_INCREMENT PRIMARY KEY,
                booking_reference VARCHAR(20) UNIQUE NOT NULL,
                user_id INT NOT NULL,
                route_id INT NOT NULL,
                bus_id INT NOT NULL,
                booking_date DATETIME DEFAULT CURRENT_TIMESTAMP,
                travel_date DATE NOT NULL,
                seats_booked INT NOT NULL DEFAULT 1,
                total_amount DECIMAL(10,2) NOT NULL DEFAULT 0,
                status ENUM('pending', 'confirmed', 'completed', 'cancelled') DEFAULT 'pending',
                payment_status ENUM('pending', 'paid', 'failed', 'refunded') DEFAULT 'pending',
                payment_method VARCHAR(50),
                notes TEXT,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
                FOREIGN KEY (route_id) REFERENCES routes(id) ON DELETE CASCADE,
                FOREIGN KEY (bus_id) REFERENCES buses(id) ON DELETE CASCADE,
                INDEX idx_user (user_id),
                INDEX idx_route (route_id),
                INDEX idx_bus (bus_id),
                INDEX idx_status (status),
                INDEX idx_booking_ref (booking_reference),
                INDEX idx_travel_date (travel_date)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
        ");
        
        echo "✅ Bookings table created successfully!<br>";
    } else {
        echo "Bookings table exists. Checking columns...<br>";
        
        // Check and add status column
        $stmt = $conn->query("SHOW COLUMNS FROM bookings LIKE 'status'");
        if ($stmt->rowCount() == 0) {
            $conn->exec("ALTER TABLE bookings ADD COLUMN status ENUM('pending', 'confirmed', 'completed', 'cancelled') DEFAULT 'pending'");
            echo "✅ Added 'status' column<br>";
        } else {
            echo "✓ 'status' column already exists<br>";
        }
        
        // Check and add payment_status column
        $stmt = $conn->query("SHOW COLUMNS FROM bookings LIKE 'payment_status'");
        if ($stmt->rowCount() == 0) {
            $conn->exec("ALTER TABLE bookings ADD COLUMN payment_status ENUM('pending', 'paid', 'failed', 'refunded') DEFAULT 'pending'");
            echo "✅ Added 'payment_status' column<br>";
        } else {
            echo "✓ 'payment_status' column already exists<br>";
        }
        
        // Check and add booking_reference column
        $stmt = $conn->query("SHOW COLUMNS FROM bookings LIKE 'booking_reference'");
        if ($stmt->rowCount() == 0) {
            $conn->exec("ALTER TABLE bookings ADD COLUMN booking_reference VARCHAR(20) UNIQUE");
            echo "✅ Added 'booking_reference' column<br>";
        } else {
            echo "✓ 'booking_reference' column already exists<br>";
        }
        
        // Check and add travel_date column
        $stmt = $conn->query("SHOW COLUMNS FROM bookings LIKE 'travel_date'");
        if ($stmt->rowCount() == 0) {
            $conn->exec("ALTER TABLE bookings ADD COLUMN travel_date DATE");
            echo "✅ Added 'travel_date' column<br>";
        } else {
            echo "✓ 'travel_date' column already exists<br>";
        }
        
        // Check and add seats_booked column
        $stmt = $conn->query("SHOW COLUMNS FROM bookings LIKE 'seats_booked'");
        if ($stmt->rowCount() == 0) {
            $conn->exec("ALTER TABLE bookings ADD COLUMN seats_booked INT DEFAULT 1");
            echo "✅ Added 'seats_booked' column<br>";
        } else {
            echo "✓ 'seats_booked' column already exists<br>";
        }
        
        // Check and add total_amount column
        $stmt = $conn->query("SHOW COLUMNS FROM bookings LIKE 'total_amount'");
        if ($stmt->rowCount() == 0) {
            $conn->exec("ALTER TABLE bookings ADD COLUMN total_amount DECIMAL(10,2) DEFAULT 0");
            echo "✅ Added 'total_amount' column<br>";
        } else {
            echo "✓ 'total_amount' column already exists<br>";
        }
    }
    
    echo "<br><strong>✅ Bookings table is now fixed!</strong><br>";
    echo "<a href='dashboard.php'>Go to Dashboard</a>";
    
} catch (PDOException $e) {
    echo "<strong>Error:</strong> " . $e->getMessage();
}
?>