<?php
// Start the session
session_start();

// Set error reporting for development
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Define base path for includes
define('BASE_PATH', __DIR__);

// Helper function for safe htmlspecialchars
function safeHtml($value) {
    if ($value === null || $value === '') {
        return '';
    }
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

// Check if user is logged in with proper null checks
$isLoggedIn = isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
$userName = 'Guest';

// Safely get user name
if ($isLoggedIn && isset($_SESSION['user_name'])) {
    $userName = $_SESSION['user_name'];
} elseif (isset($_SESSION['user_name'])) {
    $userName = $_SESSION['user_name'];
}

// Get flash messages with proper null checks
$successMessage = isset($_SESSION['success_message']) ? $_SESSION['success_message'] : null;
$errorMessage = isset($_SESSION['error_message']) ? $_SESSION['error_message'] : null;

// Clear messages after retrieving
if (isset($_SESSION['success_message'])) {
    unset($_SESSION['success_message']);
}
if (isset($_SESSION['error_message'])) {
    unset($_SESSION['error_message']);
}

// Sample featured buses data
$featuredBuses = [
    [
        'id' => 1,
        'name' => 'Global Coaches',
        'from' => 'Kampala',
        'to' => 'Mbarara',
        'departure' => '07:00 AM',
        'price' => 35000,
        'type' => 'AC Standard',
        'rating' => 4.5,
        'image' => '🚌'
    ],
    [
        'id' => 2,
        'name' => 'YY Coaches',
        'from' => 'Kampala',
        'to' => 'Lira',
        'departure' => '07:30 AM',
        'price' => 38000,
        'type' => 'AC Standard',
        'rating' => 4.3,
        'image' => '🚍'
    ],
    [
        'id' => 3,
        'name' => 'Global Coaches',
        'from' => 'Kampala',
        'to' => 'Nairobi',
        'departure' => '06:30 AM',
        'price' => 115000,
        'type' => 'AC Luxury',
        'rating' => 4.8,
        'image' => '🌟'
    ],
    [
        'id' => 4,
        'name' => 'Link Bus Services',
        'from' => 'Kampala',
        'to' => 'Fort Portal',
        'departure' => '07:15 AM',
        'price' => 32000,
        'type' => 'Standard',
        'rating' => 4.1,
        'image' => '🔄'
    ]
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bus Booking System - Home</title>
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
            min-height: 100vh;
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

        /* Hero Section */
        .hero {
            background: linear-gradient(135deg, #e67e22, #f39c12);
            color: white;
            padding: 50px 40px;
            border-radius: 16px;
            margin: 20px 0 30px;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            right: -50px;
            top: -50px;
            width: 300px;
            height: 300px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
        }

        .hero h1 {
            font-size: 36px;
            margin-bottom: 10px;
        }

        .hero p {
            font-size: 18px;
            opacity: 0.95;
            max-width: 600px;
        }

        .hero .search-box {
            margin-top: 20px;
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .hero .search-box input {
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            flex: 1;
            min-width: 200px;
        }

        .hero .search-box input:focus {
            outline: none;
        }

        .hero .search-box button {
            padding: 12px 30px;
            background: #2c3e50;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s;
        }

        .hero .search-box button:hover {
            background: #1a252f;
        }

        /* Featured Section */
        .section-title {
            font-size: 24px;
            color: #2c3e50;
            margin: 30px 0 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .section-title i {
            color: #e67e22;
        }

        .featured-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .bus-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
            transition: all 0.3s;
            border: 1px solid #ecf0f1;
        }

        .bus-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }

        .bus-card .icon {
            font-size: 40px;
            margin-bottom: 10px;
        }

        .bus-card .name {
            font-size: 18px;
            font-weight: 600;
            color: #2c3e50;
        }

        .bus-card .route {
            color: #7f8c8d;
            font-size: 14px;
            margin: 5px 0;
        }

        .bus-card .route i {
            color: #e67e22;
        }

        .bus-card .details {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 10px;
            padding-top: 10px;
            border-top: 1px solid #ecf0f1;
        }

        .bus-card .price {
            font-size: 20px;
            font-weight: 700;
            color: #2c3e50;
        }

        .bus-card .price small {
            font-size: 12px;
            font-weight: 400;
            color: #7f8c8d;
        }

        .bus-card .btn-book {
            padding: 6px 16px;
            background: #e67e22;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: background 0.3s;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
        }

        .bus-card .btn-book:hover {
            background: #d35400;
        }

        .bus-card .rating {
            color: #f39c12;
            font-size: 14px;
        }

        .bus-card .type {
            font-size: 12px;
            color: #7f8c8d;
            background: #f8f9fa;
            padding: 2px 10px;
            border-radius: 12px;
        }

        /* Features Section */
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin: 30px 0;
        }

        .feature-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
            transition: transform 0.3s;
        }

        .feature-card:hover {
            transform: translateY(-3px);
        }

        .feature-card .icon {
            font-size: 40px;
            margin-bottom: 10px;
        }

        .feature-card h3 {
            color: #2c3e50;
            font-size: 16px;
            margin-bottom: 5px;
        }

        .feature-card p {
            color: #7f8c8d;
            font-size: 14px;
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

            .hero {
                padding: 30px 20px;
            }

            .hero h1 {
                font-size: 28px;
            }

            .hero .search-box {
                flex-direction: column;
            }

            .hero .search-box input {
                width: 100%;
            }

            .featured-grid {
                grid-template-columns: 1fr 1fr;
            }

            .features-grid {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 480px) {
            .featured-grid {
                grid-template-columns: 1fr;
            }

            .features-grid {
                grid-template-columns: 1fr;
            }

            .hero h1 {
                font-size: 24px;
            }

            .container {
                padding: 10px;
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
                <a href="/bus-booking-system/index.php" class="active"><i class="fas fa-home"></i> Home</a>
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

        <!-- Hero Section -->
        <div class="hero">
            <h1>🚌 Book Your Bus Ticket Online</h1>
            <p>Travel across Uganda with comfort and ease. Book your tickets with Global, YY, and other trusted operators.</p>
            <div class="search-box">
                <input type="text" placeholder="From (e.g., Kampala)" id="heroFrom">
                <input type="text" placeholder="To (e.g., Mbarara)" id="heroTo">
                <button onclick="quickSearch()"><i class="fas fa-search"></i> Search</button>
            </div>
        </div>

        <!-- Featured Buses -->
        <div class="section-title">
            <i class="fas fa-star"></i> Featured Routes
        </div>
        <div class="featured-grid">
            <?php foreach ($featuredBuses as $bus): ?>
                <div class="bus-card">
                    <div class="icon"><?php echo $bus['image']; ?></div>
                    <div class="name"><?php echo safeHtml($bus['name']); ?></div>
                    <div class="route">
                        <i class="fas fa-arrow-right"></i>
                        <?php echo safeHtml($bus['from']); ?> → <?php echo safeHtml($bus['to']); ?>
                    </div>
                    <div style="margin: 8px 0; display: flex; gap: 8px; align-items: center;">
                        <span class="type"><?php echo safeHtml($bus['type']); ?></span>
                        <span class="rating"><i class="fas fa-star"></i> <?php echo $bus['rating']; ?></span>
                    </div>
                    <div class="details">
                        <div>
                            <div class="price">UGX <?php echo number_format($bus['price']); ?></div>
                            <div style="font-size: 12px; color: #7f8c8d;"><?php echo $bus['departure']; ?></div>
                        </div>
                        <a href="/bus-booking-system/booking.php?bus_id=<?php echo $bus['id']; ?>" class="btn-book">
                            <i class="fas fa-ticket-alt"></i> Book
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Features -->
        <div class="section-title">
            <i class="fas fa-crown"></i> Why Choose Us
        </div>
        <div class="features-grid">
            <div class="feature-card">
                <div class="icon">🔒</div>
                <h3>Secure Booking</h3>
                <p>Your payments and data are protected with industry-standard security</p>
            </div>
            <div class="feature-card">
                <div class="icon">💺</div>
                <h3>Best Seats</h3>
                <p>Choose your preferred seats with real-time availability updates</p>
            </div>
            <div class="feature-card">
                <div class="icon">💰</div>
                <h3>Best Prices</h3>
                <p>Get the best deals and exclusive offers on your bus tickets</p>
            </div>
            <div class="feature-card">
                <div class="icon">📱</div>
                <h3>Mobile Friendly</h3>
                <p>Book your tickets anytime, anywhere on any device</p>
            </div>
            <div class="feature-card">
                <div class="icon">⏰</div>
                <h3>24/7 Support</h3>
                <p>Our support team is always available to help you</p>
            </div>
            <div class="feature-card">
                <div class="icon">🎫</div>
                <h3>Instant Confirmation</h3>
                <p>Get your ticket instantly via email and SMS</p>
            </div>
        </div>

        <!-- Quick Stats -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 15px; margin: 30px 0; text-align: center;">
            <div style="background: white; padding: 20px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.06);">
                <div style="font-size: 32px; font-weight: 700; color: #e67e22;">50+</div>
                <div style="color: #7f8c8d;">Daily Routes</div>
            </div>
            <div style="background: white; padding: 20px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.06);">
                <div style="font-size: 32px; font-weight: 700; color: #27ae60;">10K+</div>
                <div style="color: #7f8c8d;">Happy Customers</div>
            </div>
            <div style="background: white; padding: 20px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.06);">
                <div style="font-size: 32px; font-weight: 700; color: #3498db;">98%</div>
                <div style="color: #7f8c8d;">Satisfaction Rate</div>
            </div>
            <div style="background: white; padding: 20px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.06);">
                <div style="font-size: 32px; font-weight: 700; color: #9b59b6;">15+</div>
                <div style="color: #7f8c8d;">Bus Operators</div>
            </div>
        </div>
    </div>

    <footer>
        <div class="container">
            <div class="footer-content">
                <div>
                    <h4>🚌 Bus Booking</h4>
                    <p>Your trusted platform for bus ticket booking across Uganda. Book with Global, YY, and more.</p>
                </div>
                <div>
                    <h4>Quick Links</h4>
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

        // Quick search function
        function quickSearch() {
            const from = document.getElementById('heroFrom').value;
            const to = document.getElementById('heroTo').value;
            
            if (from && to) {
                window.location.href = '/bus-booking-system/search.php?from=' + encodeURIComponent(from) + '&to=' + encodeURIComponent(to);
            } else {
                alert('Please enter both departure and destination cities.');
            }
        }

        // Enter key support for search
        document.addEventListener('DOMContentLoaded', function() {
            const inputs = document.querySelectorAll('#heroFrom, #heroTo');
            inputs.forEach(input => {
                input.addEventListener('keypress', function(e) {
                    if (e.key === 'Enter') {
                        quickSearch();
                    }
                });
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

        // Close mobile menu on link click
        document.querySelectorAll('#navLinks a').forEach(link => {
            link.addEventListener('click', () => {
                document.getElementById('navLinks').classList.remove('open');
            });
        });
    </script>
</body>
</html>