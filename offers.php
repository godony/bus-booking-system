<?php
// Start session
session_start();

// Set error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check if user is logged in
$isLoggedIn = isset($_SESSION['user_id']);
$userName = $isLoggedIn ? $_SESSION['user_name'] : 'Guest';
$userId = $_SESSION['user_id'] ?? 0;

// Sample offers data (in real app, this would come from database)
$offers = [
    [
        'id' => 1,
        'title' => 'Early Bird Discount',
        'description' => 'Book your bus tickets 7 days in advance and get 20% off on all routes. Limited time offer!',
        'code' => 'EARLY20',
        'discount_type' => 'percentage',
        'discount_value' => 20,
        'max_discount' => 50000,
        'min_purchase' => 100000,
        'valid_from' => '2024-06-01',
        'valid_to' => '2024-07-31',
        'image' => '🌅',
        'color' => '#e67e22',
        'category' => 'seasonal',
        'applicable_routes' => ['all'],
        'used_count' => 245,
        'max_uses' => 1000,
        'status' => 'active',
        'terms' => [
            'Valid for bookings made 7+ days in advance',
            'Maximum discount of UGX 50,000',
            'Minimum purchase of UGX 100,000',
            'Cannot be combined with other offers'
        ]
    ],
    [
        'id' => 2,
        'title' => 'Weekend Getaway',
        'description' => 'Travel on weekends (Friday-Sunday) and get 15% off on all routes. Perfect for your weekend adventures!',
        'code' => 'WEEKEND15',
        'discount_type' => 'percentage',
        'discount_value' => 15,
        'max_discount' => 30000,
        'min_purchase' => 50000,
        'valid_from' => '2024-06-01',
        'valid_to' => '2024-12-31',
        'image' => '🎉',
        'color' => '#9b59b6',
        'category' => 'weekly',
        'applicable_routes' => ['all'],
        'used_count' => 120,
        'max_uses' => 500,
        'status' => 'active',
        'terms' => [
            'Valid for travel on Fri, Sat, Sun only',
            'Maximum discount of UGX 30,000',
            'Minimum purchase of UGX 50,000',
            'Must book at least 2 days in advance'
        ]
    ],
    [
        'id' => 3,
        'title' => 'Group Travel Special',
        'description' => 'Book for 5 or more passengers and get 25% off on your total fare. Great for family and group trips!',
        'code' => 'GROUP25',
        'discount_type' => 'percentage',
        'discount_value' => 25,
        'max_discount' => 100000,
        'min_purchase' => 200000,
        'valid_from' => '2024-06-01',
        'valid_to' => '2024-08-31',
        'image' => '👥',
        'color' => '#2ecc71',
        'category' => 'group',
        'applicable_routes' => ['all'],
        'used_count' => 68,
        'max_uses' => 300,
        'status' => 'active',
        'terms' => [
            'Minimum 5 passengers required',
            'Maximum discount of UGX 100,000',
            'Minimum purchase of UGX 200,000',
            'All passengers must travel on same bus'
        ]
    ],
    [
        'id' => 4,
        'title' => 'First Time User Offer',
        'description' => 'New to our platform? Get 10% off on your first booking. Welcome to the family!',
        'code' => 'WELCOME10',
        'discount_type' => 'percentage',
        'discount_value' => 10,
        'max_discount' => 20000,
        'min_purchase' => 30000,
        'valid_from' => '2024-06-01',
        'valid_to' => '2024-12-31',
        'image' => '🎁',
        'color' => '#3498db',
        'category' => 'new_user',
        'applicable_routes' => ['all'],
        'used_count' => 156,
        'max_uses' => 1000,
        'status' => 'active',
        'terms' => [
            'Valid only for first-time users',
            'Maximum discount of UGX 20,000',
            'Minimum purchase of UGX 30,000',
            'One-time use only'
        ]
    ],
    [
        'id' => 5,
        'title' => 'Student Discount',
        'description' => 'Students get 15% off on all routes with valid student ID. Show your ID at boarding.',
        'code' => 'STUDENT15',
        'discount_type' => 'percentage',
        'discount_value' => 15,
        'max_discount' => 25000,
        'min_purchase' => 40000,
        'valid_from' => '2024-06-01',
        'valid_to' => '2024-12-31',
        'image' => '🎓',
        'color' => '#1abc9c',
        'category' => 'special',
        'applicable_routes' => ['all'],
        'used_count' => 89,
        'max_uses' => 500,
        'status' => 'active',
        'terms' => [
            'Valid student ID required',
            'Maximum discount of UGX 25,000',
            'Minimum purchase of UGX 40,000',
            'ID verification at boarding'
        ]
    ],
    [
        'id' => 6,
        'title' => 'Flash Sale: Mbarara Route',
        'description' => 'Special 30% discount on Kampala-Mbarara route. Limited seats available, book now!',
        'code' => 'MBARARA30',
        'discount_type' => 'percentage',
        'discount_value' => 30,
        'max_discount' => 15000,
        'min_purchase' => 35000,
        'valid_from' => '2024-06-15',
        'valid_to' => '2024-06-30',
        'image' => '⚡',
        'color' => '#e74c3c',
        'category' => 'flash_sale',
        'applicable_routes' => ['Kampala → Mbarara', 'Mbarara → Kampala'],
        'used_count' => 45,
        'max_uses' => 100,
        'status' => 'active',
        'terms' => [
            'Valid only on Kampala-Mbarara route',
            'Maximum discount of UGX 15,000',
            'Minimum purchase of UGX 35,000',
            'Limited to 100 uses'
        ]
    ],
    [
        'id' => 7,
        'title' => 'Nairobi Express Deal',
        'description' => 'International travelers get 20% off on Kampala-Nairobi route. Cross-border travel made affordable!',
        'code' => 'NAIROBI20',
        'discount_type' => 'percentage',
        'discount_value' => 20,
        'max_discount' => 60000,
        'min_purchase' => 115000,
        'valid_from' => '2024-06-01',
        'valid_to' => '2024-08-31',
        'image' => '🌍',
        'color' => '#2c3e50',
        'category' => 'international',
        'applicable_routes' => ['Kampala → Nairobi', 'Nairobi → Kampala'],
        'used_count' => 34,
        'max_uses' => 200,
        'status' => 'active',
        'terms' => [
            'Valid on Kampala-Nairobi route',
            'Maximum discount of UGX 60,000',
            'Minimum purchase of UGX 115,000',
            'Passport required for travel'
        ]
    ],
    [
        'id' => 8,
        'title' => 'Loyalty Bonus',
        'description' => 'Exclusive offer for our loyal customers. Book 10 trips and get 50% off on your 11th trip!',
        'code' => 'LOYALTY50',
        'discount_type' => 'percentage',
        'discount_value' => 50,
        'max_discount' => 75000,
        'min_purchase' => 40000,
        'valid_from' => '2024-06-01',
        'valid_to' => '2024-12-31',
        'image' => '💎',
        'color' => '#f39c12',
        'category' => 'loyalty',
        'applicable_routes' => ['all'],
        'used_count' => 12,
        'max_uses' => 100,
        'status' => 'active',
        'terms' => [
            'Valid for customers with 10+ completed trips',
            'Maximum discount of UGX 75,000',
            'Minimum purchase of UGX 40,000',
            'One-time use per customer'
        ]
    ],
    [
        'id' => 9,
        'title' => 'Holiday Special',
        'description' => 'Celebrate the holidays with 25% off on all routes. Book now for the festive season!',
        'code' => 'HOLIDAY25',
        'discount_type' => 'percentage',
        'discount_value' => 25,
        'max_discount' => 45000,
        'min_purchase' => 80000,
        'valid_from' => '2024-12-01',
        'valid_to' => '2025-01-15',
        'image' => '🎄',
        'color' => '#27ae60',
        'category' => 'seasonal',
        'applicable_routes' => ['all'],
        'used_count' => 0,
        'max_uses' => 500,
        'status' => 'upcoming',
        'terms' => [
            'Valid for travel during holiday season',
            'Maximum discount of UGX 45,000',
            'Minimum purchase of UGX 80,000',
            'Book at least 3 days in advance'
        ]
    ],
    [
        'id' => 10,
        'title' => 'Refer a Friend',
        'description' => 'Refer a friend and both get 15% off on your next booking. Share the love of travel!',
        'code' => 'REFER15',
        'discount_type' => 'percentage',
        'discount_value' => 15,
        'max_discount' => 25000,
        'min_purchase' => 30000,
        'valid_from' => '2024-06-01',
        'valid_to' => '2024-12-31',
        'image' => '🤝',
        'color' => '#8e44ad',
        'category' => 'referral',
        'applicable_routes' => ['all'],
        'used_count' => 78,
        'max_uses' => 1000,
        'status' => 'active',
        'terms' => [
            'Both parties must be registered users',
            'Maximum discount of UGX 25,000',
            'Minimum purchase of UGX 30,000',
            'Valid for next booking only'
        ]
    ]
];

// Handle offer redemption
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    
    if ($action === 'redeem_offer') {
        $offerId = isset($_POST['offer_id']) ? intval($_POST['offer_id']) : 0;
        $offerCode = isset($_POST['offer_code']) ? htmlspecialchars(trim($_POST['offer_code'])) : '';
        
        // Validate offer
        $offer = null;
        foreach ($offers as &$o) {
            if ($o['id'] === $offerId || $o['code'] === $offerCode) {
                $offer = &$o;
                break;
            }
        }
        
        if ($offer) {
            $currentDate = date('Y-m-d');
            if ($offer['status'] === 'active' && $offer['valid_from'] <= $currentDate && $offer['valid_to'] >= $currentDate) {
                if ($offer['used_count'] < $offer['max_uses']) {
                    $offer['used_count']++;
                    $_SESSION['success_message'] = '🎉 Offer redeemed successfully! Use code: ' . $offer['code'];
                    
                    // Store in session for checkout
                    $_SESSION['active_offer'] = [
                        'id' => $offer['id'],
                        'code' => $offer['code'],
                        'discount_type' => $offer['discount_type'],
                        'discount_value' => $offer['discount_value'],
                        'max_discount' => $offer['max_discount'],
                        'min_purchase' => $offer['min_purchase']
                    ];
                } else {
                    $_SESSION['error_message'] = 'Sorry, this offer has reached its maximum usage limit.';
                }
            } else {
                $_SESSION['error_message'] = 'This offer is not currently valid.';
            }
        } else {
            $_SESSION['error_message'] = 'Invalid offer code.';
        }
        
        header('Location: offers.php');
        exit;
    }
}

// Get filter parameters
$category = isset($_GET['category']) ? $_GET['category'] : 'all';
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'popular';

// Filter offers
$filteredOffers = $offers;
if ($category !== 'all') {
    $filteredOffers = array_filter($offers, function($offer) use ($category) {
        return $offer['category'] === $category;
    });
}

// Sort offers
if ($sort === 'popular') {
    usort($filteredOffers, function($a, $b) {
        return $b['used_count'] - $a['used_count'];
    });
} elseif ($sort === 'discount') {
    usort($filteredOffers, function($a, $b) {
        return $b['discount_value'] - $a['discount_value'];
    });
} elseif ($sort === 'expiring') {
    usort($filteredOffers, function($a, $b) {
        return strtotime($a['valid_to']) - strtotime($b['valid_to']);
    });
}

// Get statistics
$activeOffers = array_filter($offers, function($o) { 
    return $o['status'] === 'active' && $o['valid_to'] >= date('Y-m-d');
});
$totalActive = count($activeOffers);
$totalSavings = array_reduce($activeOffers, function($carry, $o) {
    return $carry + ($o['used_count'] * $o['discount_value']);
}, 0);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Offers & Promotions - Bus Booking System</title>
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
            max-width: 1300px;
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
            background: #e67e22;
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

        /* Hero Section */
        .hero-section {
            background: linear-gradient(135deg, #e67e22, #f39c12);
            color: white;
            padding: 40px 50px;
            border-radius: 16px;
            margin-bottom: 30px;
            position: relative;
            overflow: hidden;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            right: -50px;
            top: -50px;
            width: 200px;
            height: 200px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
        }

        .hero-section h1 {
            font-size: 36px;
            margin-bottom: 10px;
        }

        .hero-section p {
            font-size: 18px;
            opacity: 0.95;
            max-width: 600px;
        }

        .hero-stats {
            display: flex;
            gap: 40px;
            margin-top: 20px;
        }

        .hero-stats .stat {
            display: flex;
            flex-direction: column;
        }

        .hero-stats .stat .number {
            font-size: 28px;
            font-weight: 700;
        }

        .hero-stats .stat .label {
            font-size: 14px;
            opacity: 0.85;
        }

        /* Filters */
        .filters-section {
            background: white;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .filter-group {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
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
            border-color: #e67e22;
        }

        .filter-btn.active {
            background: #e67e22;
            border-color: #e67e22;
            color: white;
        }

        .sort-select {
            padding: 8px 15px;
            border: 2px solid #e1e5ea;
            border-radius: 20px;
            font-size: 14px;
            background: white;
            cursor: pointer;
            transition: border-color 0.3s;
        }

        .sort-select:focus {
            outline: none;
            border-color: #e67e22;
        }

        /* Offer Cards Grid */
        .offers-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 25px;
        }

        .offer-card {
            background: white;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
            transition: all 0.3s;
            border: 1px solid #ecf0f1;
        }

        .offer-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 30px rgba(0,0,0,0.12);
        }

        .offer-card.upcoming {
            opacity: 0.7;
        }

        .offer-card-header {
            padding: 20px 25px;
            color: white;
            position: relative;
            min-height: 100px;
        }

        .offer-card-header .offer-icon {
            font-size: 48px;
            margin-bottom: 10px;
        }

        .offer-card-header .offer-title {
            font-size: 20px;
            font-weight: 700;
        }

        .offer-card-header .offer-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: rgba(255,255,255,0.25);
            padding: 4px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .offer-card-body {
            padding: 20px 25px;
        }

        .offer-card-body .description {
            color: #4a5568;
            font-size: 14px;
            margin-bottom: 15px;
        }

        .offer-details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin: 15px 0;
        }

        .offer-detail-item {
            background: #f8f9fa;
            padding: 8px 12px;
            border-radius: 8px;
            font-size: 13px;
        }

        .offer-detail-item .label {
            color: #7f8c8d;
            font-size: 11px;
            text-transform: uppercase;
            font-weight: 600;
        }

        .offer-detail-item .value {
            font-weight: 600;
            color: #2c3e50;
        }

        .offer-code-box {
            background: #f8f9fa;
            border: 2px dashed #e1e5ea;
            border-radius: 8px;
            padding: 12px 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 15px 0;
        }

        .offer-code-box .code {
            font-size: 20px;
            font-weight: 700;
            color: #2c3e50;
            letter-spacing: 2px;
        }

        .offer-code-box .copy-btn {
            padding: 6px 15px;
            background: #3498db;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 13px;
            transition: background 0.3s;
        }

        .offer-code-box .copy-btn:hover {
            background: #2980b9;
        }

        .offer-terms {
            font-size: 12px;
            color: #7f8c8d;
            margin: 10px 0;
        }

        .offer-terms li {
            list-style: none;
            padding: 3px 0;
        }

        .offer-terms li::before {
            content: '• ';
            color: #e67e22;
        }

        .offer-card-footer {
            padding: 15px 25px 20px;
            border-top: 1px solid #ecf0f1;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .offer-usage {
            font-size: 13px;
            color: #7f8c8d;
        }

        .offer-usage .progress-bar {
            width: 100px;
            height: 6px;
            background: #ecf0f1;
            border-radius: 3px;
            margin-top: 3px;
            overflow: hidden;
        }

        .offer-usage .progress-bar .fill {
            height: 100%;
            background: #e67e22;
            border-radius: 3px;
            transition: width 0.5s;
        }

        .btn-redeem {
            padding: 10px 25px;
            background: #e67e22;
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            font-size: 14px;
        }

        .btn-redeem:hover {
            background: #d35400;
            transform: translateY(-2px);
        }

        .btn-redeem:disabled {
            background: #95a5a6;
            cursor: not-allowed;
            transform: none;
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
            border-radius: 16px;
            padding: 30px;
            max-width: 450px;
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

        .modal .form-group input {
            width: 100%;
            padding: 10px 12px;
            border: 2px solid #e1e5ea;
            border-radius: 8px;
            font-size: 14px;
            transition: border-color 0.3s;
        }

        .modal .form-group input:focus {
            outline: none;
            border-color: #e67e22;
        }

        .modal .btn-submit {
            width: 100%;
            padding: 12px;
            background: #e67e22;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s;
        }

        .modal .btn-submit:hover {
            background: #d35400;
        }

        /* No Results */
        .no-results {
            text-align: center;
            padding: 60px 20px;
            background: white;
            border-radius: 12px;
            grid-column: 1 / -1;
        }

        .no-results .icon {
            font-size: 60px;
            margin-bottom: 15px;
            opacity: 0.5;
        }

        .no-results h3 {
            color: #2c3e50;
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

            .hero-section {
                padding: 30px 25px;
            }

            .hero-section h1 {
                font-size: 28px;
            }

            .hero-stats {
                gap: 20px;
                flex-wrap: wrap;
            }

            .filters-section {
                flex-direction: column;
                align-items: stretch;
            }

            .filter-group {
                justify-content: center;
            }

            .offers-grid {
                grid-template-columns: 1fr;
            }

            .offer-details {
                grid-template-columns: 1fr;
            }

            .offer-card-footer {
                flex-direction: column;
                gap: 10px;
                align-items: stretch;
            }

            .offer-usage .progress-bar {
                width: 100%;
            }
        }

        @media (max-width: 480px) {
            .offer-card-header .offer-badge {
                position: static;
                display: inline-block;
                margin-top: 8px;
            }

            .offer-code-box {
                flex-direction: column;
                gap: 10px;
                text-align: center;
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
                    <li><a href="offers.php" class="active">Offers</a></li>
                    <?php if ($isLoggedIn): ?>
                        <li><a href="passengers.php">Dashboard</a></li>
                        <li><a href="logout.php">Logout</a></li>
                    <?php else: ?>
                        <li><a href="login.php">Login</a></li>
                        <li><a href="register.php">Register</a></li>
                    <?php endif; ?>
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

        <!-- Hero Section -->
        <div class="hero-section">
            <h1>🎫 Exclusive Offers & Promotions</h1>
            <p>Save big on your bus tickets with our exciting deals. Limited time offers available!</p>
            <div class="hero-stats">
                <div class="stat">
                    <span class="number"><?php echo $totalActive; ?></span>
                    <span class="label">Active Offers</span>
                </div>
                <div class="stat">
                    <span class="number"><?php echo number_format($totalSavings); ?> UGX</span>
                    <span class="label">Total Savings</span>
                </div>
                <div class="stat">
                    <span class="number"><?php echo count($offers); ?></span>
                    <span class="label">Total Promotions</span>
                </div>
            </div>
        </div>

        <!-- Filters -->
        <div class="filters-section">
            <div class="filter-group">
                <a href="offers.php?category=all&sort=<?php echo $sort; ?>" class="filter-btn <?php echo $category === 'all' ? 'active' : ''; ?>">All Offers</a>
                <a href="offers.php?category=seasonal&sort=<?php echo $sort; ?>" class="filter-btn <?php echo $category === 'seasonal' ? 'active' : ''; ?>">🌤 Seasonal</a>
                <a href="offers.php?category=flash_sale&sort=<?php echo $sort; ?>" class="filter-btn <?php echo $category === 'flash_sale' ? 'active' : ''; ?>">⚡ Flash Sale</a>
                <a href="offers.php?category=group&sort=<?php echo $sort; ?>" class="filter-btn <?php echo $category === 'group' ? 'active' : ''; ?>">👥 Group</a>
                <a href="offers.php?category=international&sort=<?php echo $sort; ?>" class="filter-btn <?php echo $category === 'international' ? 'active' : ''; ?>">🌍 International</a>
                <a href="offers.php?category=loyalty&sort=<?php echo $sort; ?>" class="filter-btn <?php echo $category === 'loyalty' ? 'active' : ''; ?>">💎 Loyalty</a>
            </div>
            <div>
                <select class="sort-select" onchange="window.location.href='offers.php?category=<?php echo $category; ?>&sort='+this.value">
                    <option value="popular" <?php echo $sort === 'popular' ? 'selected' : ''; ?>>Most Popular</option>
                    <option value="discount" <?php echo $sort === 'discount' ? 'selected' : ''; ?>>Highest Discount</option>
                    <option value="expiring" <?php echo $sort === 'expiring' ? 'selected' : ''; ?>>Expiring Soon</option>
                </select>
            </div>
        </div>

        <!-- Offers Grid -->
        <div class="offers-grid">
            <?php if (empty($filteredOffers)): ?>
                <div class="no-results">
                    <div class="icon">🔍</div>
                    <h3>No offers found</h3>
                    <p>Try adjusting your filters or check back later for new promotions.</p>
                </div>
            <?php else: ?>
                <?php foreach ($filteredOffers as $offer): ?>
                    <?php 
                    $isActive = $offer['status'] === 'active' && $offer['valid_to'] >= date('Y-m-d');
                    $isUpcoming = $offer['status'] === 'upcoming' || $offer['valid_from'] > date('Y-m-d');
                    $usagePercentage = ($offer['used_count'] / $offer['max_uses']) * 100;
                    $currentDate = date('Y-m-d');
                    ?>
                    <div class="offer-card <?php echo $isUpcoming ? 'upcoming' : ''; ?>">
                        <div class="offer-card-header" style="background: <?php echo $offer['color']; ?>;">
                            <div class="offer-icon"><?php echo $offer['image']; ?></div>
                            <div class="offer-title"><?php echo htmlspecialchars($offer['title']); ?></div>
                            <span class="offer-badge">
                                <?php 
                                if ($isUpcoming) echo 'Upcoming';
                                elseif ($offer['used_count'] >= $offer['max_uses']) echo 'Expired';
                                else echo $offer['category'];
                                ?>
                            </span>
                        </div>
                        
                        <div class="offer-card-body">
                            <p class="description"><?php echo htmlspecialchars($offer['description']); ?></p>
                            
                            <div class="offer-details">
                                <div class="offer-detail-item">
                                    <div class="label">Discount</div>
                                    <div class="value"><?php echo $offer['discount_value']; ?>% Off</div>
                                </div>
                                <div class="offer-detail-item">
                                    <div class="label">Valid Until</div>
                                    <div class="value"><?php echo date('M d, Y', strtotime($offer['valid_to'])); ?></div>
                                </div>
                                <div class="offer-detail-item">
                                    <div class="label">Min. Purchase</div>
                                    <div class="value">UGX <?php echo number_format($offer['min_purchase']); ?></div>
                                </div>
                                <div class="offer-detail-item">
                                    <div class="label">Max. Discount</div>
                                    <div class="value">UGX <?php echo number_format($offer['max_discount']); ?></div>
                                </div>
                            </div>
                            
                            <div class="offer-code-box">
                                <span class="code"><?php echo $offer['code']; ?></span>
                                <button class="copy-btn" onclick="copyCode('<?php echo $offer['code']; ?>')">
                                    <i class="fas fa-copy"></i> Copy
                                </button>
                            </div>
                            
                            <ul class="offer-terms">
                                <?php foreach ($offer['terms'] as $term): ?>
                                    <li><?php echo htmlspecialchars($term); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                        
                        <div class="offer-card-footer">
                            <div class="offer-usage">
                                <div><?php echo $offer['used_count']; ?> / <?php echo $offer['max_uses']; ?> used</div>
                                <div class="progress-bar">
                                    <div class="fill" style="width: <?php echo min($usagePercentage, 100); ?>%;"></div>
                                </div>
                            </div>
                            <?php if ($isActive && $offer['used_count'] < $offer['max_uses']): ?>
                                <button class="btn-redeem" onclick="redeemOffer(<?php echo $offer['id']; ?>, '<?php echo $offer['code']; ?>')">
                                    <i class="fas fa-gift"></i> Redeem
                                </button>
                            <?php elseif ($isUpcoming): ?>
                                <button class="btn-redeem" disabled>
                                    <i class="fas fa-clock"></i> Coming Soon
                                </button>
                            <?php else: ?>
                                <button class="btn-redeem" disabled>
                                    <i class="fas fa-times-circle"></i> Expired
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Redeem Modal -->
    <div class="modal" id="redeemModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>🎁 Redeem Offer</h3>
                <span class="modal-close" onclick="closeModal()">&times;</span>
            </div>
            <form method="POST" action="">
                <input type="hidden" name="action" value="redeem_offer">
                <input type="hidden" name="offer_id" id="modalOfferId">
                <div class="form-group">
                    <label>Offer Code</label>
                    <input type="text" name="offer_code" id="modalOfferCode" readonly>
                </div>
                <div class="form-group">
                    <label>Confirm Redemption</label>
                    <p style="font-size: 14px; color: #4a5568;">By clicking "Redeem Now", you agree to apply this offer to your next booking. This offer can only be used once per transaction.</p>
                </div>
                <button type="submit" class="btn-submit"><i class="fas fa-check-circle"></i> Redeem Now</button>
            </form>
        </div>
    </div>

    <script>
        // Copy offer code
        function copyCode(code) {
            const tempInput = document.createElement('input');
            tempInput.value = code;
            document.body.appendChild(tempInput);
            tempInput.select();
            document.execCommand('copy');
            document.body.removeChild(tempInput);
            
            // Show feedback
            const btn = event.target.closest('.copy-btn');
            const originalText = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => {
                btn.innerHTML = originalText;
            }, 2000);
        }

        // Redeem offer
        function redeemOffer(offerId, offerCode) {
            document.getElementById('modalOfferId').value = offerId;
            document.getElementById('modalOfferCode').value = offerCode;
            document.getElementById('redeemModal').classList.add('active');
        }

        // Close modal
        function closeModal() {
            document.getElementById('redeemModal').classList.remove('active');
        }

        // Close modal on outside click
        window.onclick = function(event) {
            const modal = document.getElementById('redeemModal');
            if (event.target === modal) {
                closeModal();
            }
        }

        // Auto-close alerts after 5 seconds
        setTimeout(() => {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                setTimeout(() => {
                    alert.style.display = 'none';
                }, 5000);
            });
        }, 1000);

        // Track offer usage animation
        document.addEventListener('DOMContentLoaded', function() {
            const progressBars = document.querySelectorAll('.progress-bar .fill');
            progressBars.forEach(bar => {
                const width = bar.style.width;
                bar.style.width = '0%';
                setTimeout(() => {
                    bar.style.width = width;
                }, 300);
            });
        });
    </script>
</body>
</html>