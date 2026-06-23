-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 23, 2026 at 05:40 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bus_booking_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--

CREATE TABLE `audit_logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `action` varchar(100) NOT NULL,
  `table_name` varchar(50) DEFAULT NULL,
  `record_id` int(11) DEFAULT NULL,
  `old_data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`old_data`)),
  `new_data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`new_data`)),
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `audit_logs`
--

INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `table_name`, `record_id`, `old_data`, `new_data`, `ip_address`, `user_agent`, `created_at`) VALUES
(1, 5, 'logout', 'users', 5, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:153.0) Gecko/20100101 Firefox/153.0', '2026-06-19 14:45:23'),
(2, 5, 'login_failed', 'users', 5, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-22 08:31:00'),
(3, 5, 'logout', 'users', 5, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-22 14:14:43'),
(4, 5, 'logout', 'users', 5, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-22 14:16:00'),
(5, 5, 'logout', 'users', 5, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-22 16:18:39'),
(6, 5, 'logout', 'users', 5, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-22 18:19:23');

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `booking_reference` varchar(20) NOT NULL,
  `user_id` int(11) NOT NULL,
  `schedule_id` int(11) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `discount_amount` decimal(10,2) DEFAULT 0.00,
  `final_amount` decimal(10,2) NOT NULL,
  `booking_status` enum('pending','confirmed','cancelled','completed','expired') DEFAULT 'pending',
  `payment_status` enum('unpaid','paid','refunded','partial') DEFAULT 'unpaid',
  `payment_method` varchar(50) DEFAULT NULL,
  `transaction_id` varchar(100) DEFAULT NULL,
  `booking_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `cancellation_date` datetime DEFAULT NULL,
  `cancellation_reason` text DEFAULT NULL,
  `cancellation_fee` decimal(10,2) DEFAULT 0.00,
  `special_requests` text DEFAULT NULL,
  `travel_insurance` tinyint(1) DEFAULT 0,
  `insurance_amount` decimal(10,2) DEFAULT 0.00,
  `notified` tinyint(1) DEFAULT 0,
  `reminder_sent` tinyint(1) DEFAULT 0,
  `status` enum('pending','confirmed','completed','cancelled') DEFAULT 'pending',
  `travel_date` date DEFAULT NULL,
  `seats_booked` int(11) DEFAULT 1,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `booking_reference`, `user_id`, `schedule_id`, `total_amount`, `discount_amount`, `final_amount`, `booking_status`, `payment_status`, `payment_method`, `transaction_id`, `booking_date`, `cancellation_date`, `cancellation_reason`, `cancellation_fee`, `special_requests`, `travel_insurance`, `insurance_amount`, `notified`, `reminder_sent`, `status`, `travel_date`, `seats_booked`, `updated_at`) VALUES
(7, 'BK20260614001', 3, 1, 45.00, 0.00, 45.00, 'confirmed', 'paid', NULL, NULL, '2026-06-14 09:04:02', NULL, NULL, 0.00, NULL, 0, 0.00, 0, 0, 'pending', NULL, 1, '2026-06-19 13:46:40'),
(8, 'BK20260614002', 4, 2, 58.00, 5.00, 53.00, 'confirmed', 'paid', NULL, NULL, '2026-06-14 09:04:02', NULL, NULL, 0.00, NULL, 0, 0.00, 0, 0, 'pending', NULL, 1, '2026-06-19 13:46:40'),
(12, 'BK20260614003', 3, 1, 45.00, 0.00, 45.00, 'confirmed', 'paid', NULL, NULL, '2026-06-14 09:14:52', NULL, NULL, 0.00, NULL, 0, 0.00, 0, 0, 'pending', NULL, 1, '2026-06-19 13:46:40'),
(13, 'BK20260614121618001', 3, 1, 45.00, 0.00, 45.00, 'confirmed', 'paid', NULL, NULL, '2026-06-14 09:16:18', NULL, NULL, 0.00, NULL, 0, 0.00, 0, 0, 'pending', NULL, 1, '2026-06-19 13:46:40'),
(14, 'BK20260614121618002', 4, 2, 53.00, 0.00, 53.00, 'confirmed', 'paid', NULL, NULL, '2026-06-14 09:16:18', NULL, NULL, 0.00, NULL, 0, 0.00, 0, 0, 'pending', NULL, 1, '2026-06-19 13:46:40'),
(15, 'BK20260614121824001', 3, 1, 45.00, 0.00, 45.00, 'confirmed', 'paid', NULL, NULL, '2026-06-14 09:18:24', NULL, NULL, 0.00, NULL, 0, 0.00, 0, 0, 'pending', NULL, 1, '2026-06-19 13:46:40'),
(16, 'BK20260614121825002', 4, 2, 53.00, 0.00, 53.00, 'confirmed', 'paid', NULL, NULL, '2026-06-14 09:18:25', NULL, NULL, 0.00, NULL, 0, 0.00, 0, 0, 'pending', NULL, 1, '2026-06-19 13:46:40'),
(19, 'BK20260614122000001', 3, 1, 45.00, 0.00, 45.00, 'confirmed', 'paid', NULL, NULL, '2026-06-14 09:20:00', NULL, NULL, 0.00, NULL, 0, 0.00, 0, 0, 'pending', NULL, 1, '2026-06-19 13:46:40'),
(20, 'BK20260614122000002', 4, 2, 58.00, 5.00, 53.00, 'confirmed', 'paid', NULL, NULL, '2026-06-14 09:20:00', NULL, NULL, 0.00, NULL, 0, 0.00, 0, 0, 'pending', NULL, 1, '2026-06-19 13:46:40');

-- --------------------------------------------------------

--
-- Table structure for table `booking_seats`
--

CREATE TABLE `booking_seats` (
  `id` int(11) NOT NULL,
  `booking_id` int(11) NOT NULL,
  `seat_id` int(11) NOT NULL,
  `passenger_name` varchar(100) NOT NULL,
  `passenger_age` int(11) DEFAULT NULL,
  `passenger_gender` enum('M','F','Other') DEFAULT NULL,
  `passenger_email` varchar(100) DEFAULT NULL,
  `passenger_phone` varchar(20) DEFAULT NULL,
  `id_card_number` varchar(50) DEFAULT NULL,
  `id_card_type` varchar(50) DEFAULT NULL,
  `fare_paid` decimal(10,2) DEFAULT NULL,
  `meal_preference` enum('Vegetarian','Non-Vegetarian','None') DEFAULT 'None',
  `special_assistance` text DEFAULT NULL,
  `checked_in` tinyint(1) DEFAULT 0,
  `checkin_time` datetime DEFAULT NULL,
  `boarding_point` varchar(100) DEFAULT NULL,
  `dropping_point` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `booking_seats`
--

INSERT INTO `booking_seats` (`id`, `booking_id`, `seat_id`, `passenger_name`, `passenger_age`, `passenger_gender`, `passenger_email`, `passenger_phone`, `id_card_number`, `id_card_type`, `fare_paid`, `meal_preference`, `special_assistance`, `checked_in`, `checkin_time`, `boarding_point`, `dropping_point`) VALUES
(6, 12, 1, 'John Doe', 30, 'M', NULL, NULL, NULL, NULL, 45.00, 'None', NULL, 0, NULL, NULL, NULL),
(8, 13, 1, 'John Doe', 30, 'M', NULL, NULL, NULL, NULL, 45.00, 'None', NULL, 0, NULL, NULL, NULL),
(9, 14, 46, 'Jane Smith', 28, 'F', NULL, NULL, NULL, NULL, 53.00, 'None', NULL, 0, NULL, NULL, NULL),
(11, 15, 1, 'John Doe', 30, 'M', NULL, NULL, NULL, NULL, 45.00, 'None', NULL, 0, NULL, NULL, NULL),
(12, 16, 46, 'Jane Smith', 28, 'F', NULL, NULL, NULL, NULL, 53.00, 'None', NULL, 0, NULL, NULL, NULL),
(13, 19, 1, 'John Doe', 30, 'M', NULL, NULL, NULL, NULL, 45.00, 'None', NULL, 0, NULL, NULL, NULL),
(14, 20, 46, 'Jane Smith', 28, 'F', NULL, NULL, NULL, NULL, 53.00, 'None', NULL, 0, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `buses`
--

CREATE TABLE `buses` (
  `id` int(11) NOT NULL,
  `bus_number` varchar(20) NOT NULL,
  `operator_id` int(11) NOT NULL,
  `registration_number` varchar(50) DEFAULT NULL,
  `model` varchar(100) DEFAULT NULL,
  `manufacturer` varchar(100) DEFAULT NULL,
  `year_manufactured` year(4) DEFAULT NULL,
  `total_seats` int(11) DEFAULT 40,
  `bus_type` enum('Standard','AC','Sleeper','Luxury','Double Decker') DEFAULT 'Standard',
  `amenities` text DEFAULT NULL,
  `seat_layout` varchar(20) DEFAULT '2x2',
  `has_wifi` tinyint(1) DEFAULT 0,
  `has_tv` tinyint(1) DEFAULT 0,
  `has_charger` tinyint(1) DEFAULT 0,
  `has_toilet` tinyint(1) DEFAULT 0,
  `has_snacks` tinyint(1) DEFAULT 0,
  `has_ac` tinyint(1) DEFAULT 1,
  `luggage_capacity_kg` int(11) DEFAULT 20,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `bus_name` varchar(100) NOT NULL,
  `capacity` int(11) NOT NULL DEFAULT 40,
  `status` enum('active','maintenance','inactive') DEFAULT 'active',
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `buses`
--

INSERT INTO `buses` (`id`, `bus_number`, `operator_id`, `registration_number`, `model`, `manufacturer`, `year_manufactured`, `total_seats`, `bus_type`, `amenities`, `seat_layout`, `has_wifi`, `has_tv`, `has_charger`, `has_toilet`, `has_snacks`, `has_ac`, `luggage_capacity_kg`, `is_active`, `created_at`, `bus_name`, `capacity`, `status`, `updated_at`) VALUES
(1, 'LK-101', 1, 'ABC-1234', 'Volvo 9400', 'Volvo', '2022', 40, 'Luxury', '{\"wifi\":true,\"tv\":true,\"charger\":true,\"snacks\":true,\"toilet\":true}', '2x2', 1, 1, 1, 1, 1, 1, 20, 1, '2026-06-14 08:56:59', '', 40, 'active', '2026-06-19 12:08:41'),
(2, 'LK-102', 1, 'ABC-1235', 'Scania Touring', 'Scania', '2021', 40, 'AC', '{\"wifi\":true,\"tv\":true,\"charger\":true,\"toilet\":true}', '2x2', 1, 1, 1, 1, 0, 1, 20, 1, '2026-06-14 08:56:59', '', 40, 'active', '2026-06-19 12:08:41'),
(3, 'YY-201', 2, 'XYZ-5678', 'Mercedes Benz', 'Mercedes', '2023', 45, 'Sleeper', '{\"wifi\":true,\"charger\":true,\"toilet\":true,\"bedding\":true}', '2x2', 1, 0, 1, 1, 0, 1, 20, 1, '2026-06-14 08:56:59', '', 40, 'active', '2026-06-19 12:08:41'),
(4, 'YY-202', 2, 'XYZ-5679', 'Ashok Leyland', 'Ashok Leyland', '2020', 45, 'Standard', '{\"tv\":true}', '2x2', 0, 1, 0, 0, 0, 1, 20, 1, '2026-06-14 08:56:59', '', 40, 'active', '2026-06-19 12:08:41'),
(5, 'GL-301', 3, 'DEF-9012', 'Volvo B11R', 'Volvo', '2023', 50, 'Double Decker', '{\"wifi\":true,\"tv\":true,\"charger\":true,\"snacks\":true,\"toilet\":true,\"upper_deck\":true}', '2x2', 1, 1, 1, 1, 1, 1, 20, 1, '2026-06-14 08:56:59', '', 40, 'active', '2026-06-19 12:08:41'),
(6, 'GL-302', 3, 'DEF-9013', 'Setra S417', 'Setra', '2022', 50, 'Luxury', '{\"wifi\":true,\"tv\":true,\"charger\":true,\"snacks\":true}', '2x2', 1, 1, 1, 0, 1, 1, 20, 1, '2026-06-14 08:56:59', '', 40, 'active', '2026-06-19 12:08:41');

-- --------------------------------------------------------

--
-- Table structure for table `bus_companies`
--

CREATE TABLE `bus_companies` (
  `id` int(11) NOT NULL,
  `company_name` varchar(100) NOT NULL,
  `company_code` varchar(20) NOT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `contact_phone` varchar(20) DEFAULT NULL,
  `contact_email` varchar(100) DEFAULT NULL,
  `website` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bus_companies`
--

INSERT INTO `bus_companies` (`id`, `company_name`, `company_code`, `logo`, `contact_phone`, `contact_email`, `website`, `description`, `status`, `created_at`) VALUES
(1, 'Link Bus Services', 'LINK', 'link-bus-logo.png', '+256 414 123456', 'info@linkbus.ug', 'www.linkbus.ug', 'Uganda\'s most reliable bus service connecting all major cities.', 'active', '2026-06-19 14:28:44'),
(2, 'Global Bus Company', 'GLOBAL', 'global-bus-logo.png', '+256 414 234567', 'info@globalbus.ug', 'www.globalbus.ug', 'Comfortable and affordable travel across Uganda and East Africa.', 'active', '2026-06-19 14:28:44'),
(3, 'YY Bus Services', 'YY', 'yy-bus-logo.png', '+256 414 345678', 'info@yybus.ug', 'www.yybus.ug', 'Premium bus service with luxury coaches and excellent customer service.', 'active', '2026-06-19 14:28:44'),
(4, 'Kampala Coach', 'KC', 'kc-logo.png', '+256 414 456789', 'info@kampalacoach.ug', 'www.kampalacoach.ug', 'Leading bus company in Uganda with modern fleet.', 'active', '2026-06-19 14:28:44'),
(5, 'Pearl Express', 'PEARL', 'pearl-logo.png', '+256 414 567890', 'info@pearlbus.ug', 'www.pearlbus.ug', 'Luxury bus travel with unmatched comfort and safety.', 'active', '2026-06-19 14:28:44'),
(6, 'Uganda Bus Service', 'UBS', 'ubs-logo.png', '+256 414 678901', 'info@ubs.ug', 'www.ubs.ug', 'The most trusted name in Ugandan public transport.', 'active', '2026-06-19 14:28:44'),
(7, 'East African Coaches', 'EAC', 'eac-logo.png', '+256 414 789012', 'info@eac.ug', 'www.eac.ug', 'Connecting Uganda with East African community.', 'active', '2026-06-19 14:28:44'),
(8, 'Royal Express', 'ROYAL', 'royal-logo.png', '+256 414 890123', 'info@royalbus.ug', 'www.royalbus.ug', 'Royal treatment for every passenger.', 'active', '2026-06-19 14:28:44'),
(9, 'City Link', 'CITY', 'city-logo.png', '+256 414 901234', 'info@citylink.ug', 'www.citylink.ug', 'City to city connections made easy.', 'active', '2026-06-19 14:28:44'),
(10, 'Trans Uganda', 'TRANS', 'trans-logo.png', '+256 414 012345', 'info@transuganda.ug', 'www.transuganda.ug', 'Transporting Uganda with pride.', 'active', '2026-06-19 14:28:44');

-- --------------------------------------------------------

--
-- Table structure for table `bus_locations`
--

CREATE TABLE `bus_locations` (
  `id` int(11) NOT NULL,
  `schedule_id` int(11) NOT NULL,
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  `speed` decimal(5,2) DEFAULT NULL,
  `heading` decimal(5,2) DEFAULT NULL,
  `last_updated` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `bus_operators`
--

CREATE TABLE `bus_operators` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `slug` varchar(50) NOT NULL,
  `logo_url` varchar(255) DEFAULT NULL,
  `cover_image` varchar(255) DEFAULT NULL,
  `primary_color` varchar(7) DEFAULT '#1a56db',
  `secondary_color` varchar(7) DEFAULT '#10b981',
  `description` text DEFAULT NULL,
  `contact_phone` varchar(20) DEFAULT NULL,
  `contact_email` varchar(100) DEFAULT NULL,
  `website` varchar(100) DEFAULT NULL,
  `rating` decimal(2,1) DEFAULT 4.0,
  `total_reviews` int(11) DEFAULT 0,
  `founded_year` int(11) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bus_operators`
--

INSERT INTO `bus_operators` (`id`, `name`, `slug`, `logo_url`, `cover_image`, `primary_color`, `secondary_color`, `description`, `contact_phone`, `contact_email`, `website`, `rating`, `total_reviews`, `founded_year`, `is_active`, `created_at`) VALUES
(1, 'Link Bus Service', 'link-bus', '/assets/images/link-logo.png', '/assets/images/link-cover.jpg', '#1a56db', '#10b981', 'Premium bus service with 24/7 customer support and luxury fleet.', '1800-LINKBUS', 'support@linkbus.com', NULL, 4.5, 0, 2010, 1, '2026-06-14 08:56:59'),
(2, 'YY Express', 'yy-express', '/assets/images/yy-logo.png', '/assets/images/yy-cover.jpg', '#f59e0b', '#ef4444', 'Fast and reliable express service connecting major cities.', '1800-YYEXPRESS', 'info@yyexpress.com', NULL, 4.2, 0, 2012, 1, '2026-06-14 08:56:59'),
(3, 'Global Travels', 'global-travels', '/assets/images/global-logo.png', '/assets/images/global-cover.jpg', '#8b5cf6', '#ec4899', 'International standard travel experience with premium amenities.', '1800-GLOBAL', 'care@globaltravels.com', NULL, 4.7, 0, 2008, 1, '2026-06-14 08:56:59');

-- --------------------------------------------------------

--
-- Table structure for table `bus_schedules`
--

CREATE TABLE `bus_schedules` (
  `id` int(11) NOT NULL,
  `bus_id` int(11) NOT NULL,
  `route_id` int(11) NOT NULL,
  `departure_date` date NOT NULL,
  `departure_time` time NOT NULL,
  `arrival_time` time NOT NULL,
  `available_seats` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `status` enum('scheduled','cancelled','completed') DEFAULT 'scheduled',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `coupons`
--

CREATE TABLE `coupons` (
  `id` int(11) NOT NULL,
  `code` varchar(50) NOT NULL,
  `description` text DEFAULT NULL,
  `discount_type` enum('percentage','fixed') DEFAULT 'percentage',
  `discount_value` decimal(10,2) NOT NULL,
  `min_purchase` decimal(10,2) DEFAULT 0.00,
  `max_discount` decimal(10,2) DEFAULT NULL,
  `valid_from` datetime NOT NULL,
  `valid_to` datetime NOT NULL,
  `usage_limit` int(11) DEFAULT 1,
  `used_count` int(11) DEFAULT 0,
  `applicable_operators` text DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `coupons`
--

INSERT INTO `coupons` (`id`, `code`, `description`, `discount_type`, `discount_value`, `min_purchase`, `max_discount`, `valid_from`, `valid_to`, `usage_limit`, `used_count`, `applicable_operators`, `is_active`, `created_at`) VALUES
(1, 'WELCOME10', 'Welcome discount for new users', 'percentage', 10.00, 20.00, 20.00, '2026-06-14 00:00:00', '2026-09-12 00:00:00', 1, 0, NULL, 1, '2026-06-14 09:08:19'),
(2, 'FLAT500', 'Flat $5 off on first booking', 'fixed', 5.00, 25.00, 5.00, '2026-06-14 00:00:00', '2026-08-13 00:00:00', 1, 0, NULL, 1, '2026-06-14 09:08:19'),
(3, 'WEEKEND20', '20% off on weekend travel', 'percentage', 20.00, 30.00, 30.00, '2026-06-14 00:00:00', '2026-07-14 00:00:00', 5, 0, NULL, 1, '2026-06-14 09:08:19');

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `message` text NOT NULL,
  `type` enum('booking','payment','cancellation','reminder','promotion','alert') DEFAULT 'booking',
  `is_read` tinyint(1) DEFAULT 0,
  `link` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` int(11) NOT NULL,
  `booking_id` int(11) NOT NULL,
  `payment_reference` varchar(100) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_method` enum('credit_card','debit_card','mobile_money','bank_transfer','cash','wallet') NOT NULL,
  `payment_status` enum('pending','completed','failed','refunded','disputed') DEFAULT 'pending',
  `transaction_reference` varchar(100) DEFAULT NULL,
  `card_type` varchar(20) DEFAULT NULL,
  `card_last4` varchar(4) DEFAULT NULL,
  `card_holder_name` varchar(100) DEFAULT NULL,
  `mobile_provider` varchar(50) DEFAULT NULL,
  `mobile_number` varchar(20) DEFAULT NULL,
  `bank_name` varchar(100) DEFAULT NULL,
  `gateway_response` text DEFAULT NULL,
  `gateway_code` varchar(50) DEFAULT NULL,
  `receipt_url` varchar(255) DEFAULT NULL,
  `refund_amount` decimal(10,2) DEFAULT 0.00,
  `refund_reason` text DEFAULT NULL,
  `refund_date` datetime DEFAULT NULL,
  `payment_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `booking_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `bus_id` int(11) NOT NULL,
  `operator_id` int(11) NOT NULL,
  `rating` int(11) DEFAULT NULL CHECK (`rating` >= 1 and `rating` <= 5),
  `title` varchar(200) DEFAULT NULL,
  `comment` text DEFAULT NULL,
  `punctuality_rating` int(11) DEFAULT NULL,
  `comfort_rating` int(11) DEFAULT NULL,
  `cleanliness_rating` int(11) DEFAULT NULL,
  `staff_behavior_rating` int(11) DEFAULT NULL,
  `value_for_money_rating` int(11) DEFAULT NULL,
  `images` text DEFAULT NULL,
  `is_verified` tinyint(1) DEFAULT 0,
  `is_approved` tinyint(1) DEFAULT 0,
  `admin_response` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `routes`
--

CREATE TABLE `routes` (
  `id` int(11) NOT NULL,
  `origin` varchar(100) NOT NULL,
  `origin_code` varchar(10) DEFAULT NULL,
  `destination` varchar(100) NOT NULL,
  `destination_code` varchar(10) DEFAULT NULL,
  `distance_km` decimal(10,2) DEFAULT NULL,
  `base_fare` decimal(10,2) NOT NULL,
  `estimated_duration_minutes` int(11) DEFAULT NULL,
  `intermediate_stops` text DEFAULT NULL,
  `is_popular` tinyint(1) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `departure_city` varchar(100) NOT NULL,
  `arrival_city` varchar(100) NOT NULL,
  `departure_time` time DEFAULT NULL,
  `arrival_time` time DEFAULT NULL,
  `price` decimal(10,2) DEFAULT 0.00,
  `status` enum('active','inactive') DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `routes`
--

INSERT INTO `routes` (`id`, `origin`, `origin_code`, `destination`, `destination_code`, `distance_km`, `base_fare`, `estimated_duration_minutes`, `intermediate_stops`, `is_popular`, `is_active`, `created_at`, `departure_city`, `arrival_city`, `departure_time`, `arrival_time`, `price`, `status`) VALUES
(1, 'New York', 'NYC', 'Boston', 'BOS', 215.00, 45.00, 240, '[\"Stamford\", \"New Haven\", \"Hartford\"]', 1, 1, '2026-06-14 08:56:59', '', '', NULL, NULL, 0.00, 'active'),
(2, 'New York', 'NYC', 'Philadelphia', 'PHL', 95.00, 29.00, 120, '[\"Newark\", \"Trenton\"]', 1, 1, '2026-06-14 08:56:59', '', '', NULL, NULL, 0.00, 'active'),
(3, 'New York', 'NYC', 'Washington DC', 'WAS', 225.00, 55.00, 270, '[\"Philadelphia\", \"Baltimore\"]', 1, 1, '2026-06-14 08:56:59', '', '', NULL, NULL, 0.00, 'active'),
(4, 'Boston', 'BOS', 'New York', 'NYC', 215.00, 45.00, 240, '[\"Hartford\", \"New Haven\", \"Stamford\"]', 1, 1, '2026-06-14 08:56:59', '', '', NULL, NULL, 0.00, 'active'),
(5, 'Los Angeles', 'LAX', 'San Francisco', 'SFO', 383.00, 65.00, 360, '[\"Santa Barbara\", \"San Jose\"]', 1, 1, '2026-06-14 08:56:59', '', '', NULL, NULL, 0.00, 'active'),
(6, 'Chicago', 'CHI', 'Detroit', 'DTT', 282.00, 50.00, 270, '[\"Gary\", \"Ann Arbor\"]', 0, 1, '2026-06-14 08:56:59', '', '', NULL, NULL, 0.00, 'active'),
(7, 'San Francisco', 'SFO', 'Los Angeles', 'LAX', 383.00, 65.00, 360, '[\"San Jose\", \"Santa Barbara\"]', 1, 1, '2026-06-14 08:56:59', '', '', NULL, NULL, 0.00, 'active'),
(8, 'Miami', 'MIA', 'Orlando', 'ORL', 235.00, 40.00, 210, '[\"Fort Lauderdale\", \"West Palm Beach\"]', 0, 1, '2026-06-14 08:56:59', '', '', NULL, NULL, 0.00, 'active'),
(19, '', NULL, '', NULL, 215.00, 0.00, NULL, NULL, 0, 1, '2026-06-19 14:10:37', 'New York', 'Boston', '08:00:00', '12:00:00', 45.00, 'active');

-- --------------------------------------------------------

--
-- Table structure for table `schedules`
--

CREATE TABLE `schedules` (
  `id` int(11) NOT NULL,
  `bus_id` int(11) NOT NULL,
  `route_id` int(11) NOT NULL,
  `departure_datetime` datetime NOT NULL,
  `arrival_datetime` datetime NOT NULL,
  `driver_name` varchar(100) DEFAULT NULL,
  `driver_phone` varchar(20) DEFAULT NULL,
  `available_seats` int(11) DEFAULT 40,
  `booked_seats` int(11) DEFAULT 0,
  `fare_multiplier` decimal(3,2) DEFAULT 1.00,
  `peak_hour` tinyint(1) DEFAULT 0,
  `holiday_surcharge` decimal(10,2) DEFAULT 0.00,
  `discount_percentage` decimal(5,2) DEFAULT 0.00,
  `status` enum('scheduled','cancelled','completed','delayed') DEFAULT 'scheduled',
  `cancellation_reason` text DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `schedules`
--

INSERT INTO `schedules` (`id`, `bus_id`, `route_id`, `departure_datetime`, `arrival_datetime`, `driver_name`, `driver_phone`, `available_seats`, `booked_seats`, `fare_multiplier`, `peak_hour`, `holiday_surcharge`, `discount_percentage`, `status`, `cancellation_reason`, `notes`, `created_at`, `updated_at`) VALUES
(1, 1, 1, '2026-06-14 06:00:00', '2026-06-14 10:00:00', NULL, NULL, 40, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(2, 2, 1, '2026-06-14 06:00:00', '2026-06-14 10:00:00', NULL, NULL, 40, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(3, 3, 1, '2026-06-14 06:00:00', '2026-06-14 10:00:00', NULL, NULL, 45, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(4, 4, 1, '2026-06-14 06:00:00', '2026-06-14 10:00:00', NULL, NULL, 45, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(5, 5, 1, '2026-06-14 06:00:00', '2026-06-14 10:00:00', NULL, NULL, 50, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(6, 6, 1, '2026-06-14 06:00:00', '2026-06-14 10:00:00', NULL, NULL, 50, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(7, 1, 1, '2026-06-14 09:00:00', '2026-06-14 13:00:00', NULL, NULL, 40, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(8, 2, 1, '2026-06-14 09:00:00', '2026-06-14 13:00:00', NULL, NULL, 40, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(9, 3, 1, '2026-06-14 09:00:00', '2026-06-14 13:00:00', NULL, NULL, 45, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(10, 4, 1, '2026-06-14 09:00:00', '2026-06-14 13:00:00', NULL, NULL, 45, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(11, 5, 1, '2026-06-14 09:00:00', '2026-06-14 13:00:00', NULL, NULL, 50, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(12, 6, 1, '2026-06-14 09:00:00', '2026-06-14 13:00:00', NULL, NULL, 50, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(13, 1, 1, '2026-06-14 12:00:00', '2026-06-14 16:00:00', NULL, NULL, 40, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(14, 2, 1, '2026-06-14 12:00:00', '2026-06-14 16:00:00', NULL, NULL, 40, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(15, 3, 1, '2026-06-14 12:00:00', '2026-06-14 16:00:00', NULL, NULL, 45, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(16, 4, 1, '2026-06-14 12:00:00', '2026-06-14 16:00:00', NULL, NULL, 45, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(17, 5, 1, '2026-06-14 12:00:00', '2026-06-14 16:00:00', NULL, NULL, 50, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(18, 6, 1, '2026-06-14 12:00:00', '2026-06-14 16:00:00', NULL, NULL, 50, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(19, 1, 1, '2026-06-14 15:00:00', '2026-06-14 19:00:00', NULL, NULL, 40, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(20, 2, 1, '2026-06-14 15:00:00', '2026-06-14 19:00:00', NULL, NULL, 40, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(21, 3, 1, '2026-06-14 15:00:00', '2026-06-14 19:00:00', NULL, NULL, 45, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(22, 4, 1, '2026-06-14 15:00:00', '2026-06-14 19:00:00', NULL, NULL, 45, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(23, 5, 1, '2026-06-14 15:00:00', '2026-06-14 19:00:00', NULL, NULL, 50, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(24, 6, 1, '2026-06-14 15:00:00', '2026-06-14 19:00:00', NULL, NULL, 50, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(25, 1, 1, '2026-06-14 18:00:00', '2026-06-14 22:00:00', NULL, NULL, 40, 0, 1.30, 1, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(26, 2, 1, '2026-06-14 18:00:00', '2026-06-14 22:00:00', NULL, NULL, 40, 0, 1.30, 1, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(27, 3, 1, '2026-06-14 18:00:00', '2026-06-14 22:00:00', NULL, NULL, 45, 0, 1.30, 1, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(28, 4, 1, '2026-06-14 18:00:00', '2026-06-14 22:00:00', NULL, NULL, 45, 0, 1.30, 1, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(29, 5, 1, '2026-06-14 18:00:00', '2026-06-14 22:00:00', NULL, NULL, 50, 0, 1.30, 1, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(30, 6, 1, '2026-06-14 18:00:00', '2026-06-14 22:00:00', NULL, NULL, 50, 0, 1.30, 1, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(31, 1, 1, '2026-06-14 21:00:00', '2026-06-15 01:00:00', NULL, NULL, 40, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(32, 2, 1, '2026-06-14 21:00:00', '2026-06-15 01:00:00', NULL, NULL, 40, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(33, 3, 1, '2026-06-14 21:00:00', '2026-06-15 01:00:00', NULL, NULL, 45, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(34, 4, 1, '2026-06-14 21:00:00', '2026-06-15 01:00:00', NULL, NULL, 45, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(35, 5, 1, '2026-06-14 21:00:00', '2026-06-15 01:00:00', NULL, NULL, 50, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(36, 6, 1, '2026-06-14 21:00:00', '2026-06-15 01:00:00', NULL, NULL, 50, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(37, 1, 2, '2026-06-14 06:00:00', '2026-06-14 08:00:00', NULL, NULL, 40, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(38, 2, 2, '2026-06-14 06:00:00', '2026-06-14 08:00:00', NULL, NULL, 40, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(39, 3, 2, '2026-06-14 06:00:00', '2026-06-14 08:00:00', NULL, NULL, 45, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(40, 4, 2, '2026-06-14 06:00:00', '2026-06-14 08:00:00', NULL, NULL, 45, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(41, 5, 2, '2026-06-14 06:00:00', '2026-06-14 08:00:00', NULL, NULL, 50, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(42, 6, 2, '2026-06-14 06:00:00', '2026-06-14 08:00:00', NULL, NULL, 50, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(43, 1, 2, '2026-06-14 09:00:00', '2026-06-14 11:00:00', NULL, NULL, 40, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(44, 2, 2, '2026-06-14 09:00:00', '2026-06-14 11:00:00', NULL, NULL, 40, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(45, 3, 2, '2026-06-14 09:00:00', '2026-06-14 11:00:00', NULL, NULL, 45, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(46, 4, 2, '2026-06-14 09:00:00', '2026-06-14 11:00:00', NULL, NULL, 45, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(47, 5, 2, '2026-06-14 09:00:00', '2026-06-14 11:00:00', NULL, NULL, 50, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(48, 6, 2, '2026-06-14 09:00:00', '2026-06-14 11:00:00', NULL, NULL, 50, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(49, 1, 2, '2026-06-14 12:00:00', '2026-06-14 14:00:00', NULL, NULL, 40, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(50, 2, 2, '2026-06-14 12:00:00', '2026-06-14 14:00:00', NULL, NULL, 40, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(51, 3, 2, '2026-06-14 12:00:00', '2026-06-14 14:00:00', NULL, NULL, 45, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(52, 4, 2, '2026-06-14 12:00:00', '2026-06-14 14:00:00', NULL, NULL, 45, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(53, 5, 2, '2026-06-14 12:00:00', '2026-06-14 14:00:00', NULL, NULL, 50, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(54, 6, 2, '2026-06-14 12:00:00', '2026-06-14 14:00:00', NULL, NULL, 50, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(55, 1, 2, '2026-06-14 15:00:00', '2026-06-14 17:00:00', NULL, NULL, 40, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(56, 2, 2, '2026-06-14 15:00:00', '2026-06-14 17:00:00', NULL, NULL, 40, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(57, 3, 2, '2026-06-14 15:00:00', '2026-06-14 17:00:00', NULL, NULL, 45, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(58, 4, 2, '2026-06-14 15:00:00', '2026-06-14 17:00:00', NULL, NULL, 45, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(59, 5, 2, '2026-06-14 15:00:00', '2026-06-14 17:00:00', NULL, NULL, 50, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(60, 6, 2, '2026-06-14 15:00:00', '2026-06-14 17:00:00', NULL, NULL, 50, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(61, 1, 2, '2026-06-14 18:00:00', '2026-06-14 20:00:00', NULL, NULL, 40, 0, 1.30, 1, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(62, 2, 2, '2026-06-14 18:00:00', '2026-06-14 20:00:00', NULL, NULL, 40, 0, 1.30, 1, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(63, 3, 2, '2026-06-14 18:00:00', '2026-06-14 20:00:00', NULL, NULL, 45, 0, 1.30, 1, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(64, 4, 2, '2026-06-14 18:00:00', '2026-06-14 20:00:00', NULL, NULL, 45, 0, 1.30, 1, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(65, 5, 2, '2026-06-14 18:00:00', '2026-06-14 20:00:00', NULL, NULL, 50, 0, 1.30, 1, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(66, 6, 2, '2026-06-14 18:00:00', '2026-06-14 20:00:00', NULL, NULL, 50, 0, 1.30, 1, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(67, 1, 2, '2026-06-14 21:00:00', '2026-06-14 23:00:00', NULL, NULL, 40, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(68, 2, 2, '2026-06-14 21:00:00', '2026-06-14 23:00:00', NULL, NULL, 40, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(69, 3, 2, '2026-06-14 21:00:00', '2026-06-14 23:00:00', NULL, NULL, 45, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(70, 4, 2, '2026-06-14 21:00:00', '2026-06-14 23:00:00', NULL, NULL, 45, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(71, 5, 2, '2026-06-14 21:00:00', '2026-06-14 23:00:00', NULL, NULL, 50, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(72, 6, 2, '2026-06-14 21:00:00', '2026-06-14 23:00:00', NULL, NULL, 50, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(73, 1, 3, '2026-06-14 06:00:00', '2026-06-14 10:30:00', NULL, NULL, 40, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(74, 2, 3, '2026-06-14 06:00:00', '2026-06-14 10:30:00', NULL, NULL, 40, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(75, 3, 3, '2026-06-14 06:00:00', '2026-06-14 10:30:00', NULL, NULL, 45, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(76, 4, 3, '2026-06-14 06:00:00', '2026-06-14 10:30:00', NULL, NULL, 45, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(77, 5, 3, '2026-06-14 06:00:00', '2026-06-14 10:30:00', NULL, NULL, 50, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(78, 6, 3, '2026-06-14 06:00:00', '2026-06-14 10:30:00', NULL, NULL, 50, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(79, 1, 3, '2026-06-14 09:00:00', '2026-06-14 13:30:00', NULL, NULL, 40, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(80, 2, 3, '2026-06-14 09:00:00', '2026-06-14 13:30:00', NULL, NULL, 40, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(81, 3, 3, '2026-06-14 09:00:00', '2026-06-14 13:30:00', NULL, NULL, 45, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(82, 4, 3, '2026-06-14 09:00:00', '2026-06-14 13:30:00', NULL, NULL, 45, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(83, 5, 3, '2026-06-14 09:00:00', '2026-06-14 13:30:00', NULL, NULL, 50, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(84, 6, 3, '2026-06-14 09:00:00', '2026-06-14 13:30:00', NULL, NULL, 50, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(85, 1, 3, '2026-06-14 12:00:00', '2026-06-14 16:30:00', NULL, NULL, 40, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(86, 2, 3, '2026-06-14 12:00:00', '2026-06-14 16:30:00', NULL, NULL, 40, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(87, 3, 3, '2026-06-14 12:00:00', '2026-06-14 16:30:00', NULL, NULL, 45, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(88, 4, 3, '2026-06-14 12:00:00', '2026-06-14 16:30:00', NULL, NULL, 45, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(89, 5, 3, '2026-06-14 12:00:00', '2026-06-14 16:30:00', NULL, NULL, 50, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(90, 6, 3, '2026-06-14 12:00:00', '2026-06-14 16:30:00', NULL, NULL, 50, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(91, 1, 3, '2026-06-14 15:00:00', '2026-06-14 19:30:00', NULL, NULL, 40, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(92, 2, 3, '2026-06-14 15:00:00', '2026-06-14 19:30:00', NULL, NULL, 40, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(93, 3, 3, '2026-06-14 15:00:00', '2026-06-14 19:30:00', NULL, NULL, 45, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(94, 4, 3, '2026-06-14 15:00:00', '2026-06-14 19:30:00', NULL, NULL, 45, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(95, 5, 3, '2026-06-14 15:00:00', '2026-06-14 19:30:00', NULL, NULL, 50, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(96, 6, 3, '2026-06-14 15:00:00', '2026-06-14 19:30:00', NULL, NULL, 50, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(97, 1, 3, '2026-06-14 18:00:00', '2026-06-14 22:30:00', NULL, NULL, 40, 0, 1.30, 1, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(98, 2, 3, '2026-06-14 18:00:00', '2026-06-14 22:30:00', NULL, NULL, 40, 0, 1.30, 1, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(99, 3, 3, '2026-06-14 18:00:00', '2026-06-14 22:30:00', NULL, NULL, 45, 0, 1.30, 1, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(100, 4, 3, '2026-06-14 18:00:00', '2026-06-14 22:30:00', NULL, NULL, 45, 0, 1.30, 1, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(101, 5, 3, '2026-06-14 18:00:00', '2026-06-14 22:30:00', NULL, NULL, 50, 0, 1.30, 1, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(102, 6, 3, '2026-06-14 18:00:00', '2026-06-14 22:30:00', NULL, NULL, 50, 0, 1.30, 1, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(103, 1, 3, '2026-06-14 21:00:00', '2026-06-15 01:30:00', NULL, NULL, 40, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(104, 2, 3, '2026-06-14 21:00:00', '2026-06-15 01:30:00', NULL, NULL, 40, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(105, 3, 3, '2026-06-14 21:00:00', '2026-06-15 01:30:00', NULL, NULL, 45, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(106, 4, 3, '2026-06-14 21:00:00', '2026-06-15 01:30:00', NULL, NULL, 45, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(107, 5, 3, '2026-06-14 21:00:00', '2026-06-15 01:30:00', NULL, NULL, 50, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(108, 6, 3, '2026-06-14 21:00:00', '2026-06-15 01:30:00', NULL, NULL, 50, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(109, 1, 4, '2026-06-14 06:00:00', '2026-06-14 10:00:00', NULL, NULL, 40, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(110, 2, 4, '2026-06-14 06:00:00', '2026-06-14 10:00:00', NULL, NULL, 40, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(111, 3, 4, '2026-06-14 06:00:00', '2026-06-14 10:00:00', NULL, NULL, 45, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(112, 4, 4, '2026-06-14 06:00:00', '2026-06-14 10:00:00', NULL, NULL, 45, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(113, 5, 4, '2026-06-14 06:00:00', '2026-06-14 10:00:00', NULL, NULL, 50, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(114, 6, 4, '2026-06-14 06:00:00', '2026-06-14 10:00:00', NULL, NULL, 50, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(115, 1, 4, '2026-06-14 09:00:00', '2026-06-14 13:00:00', NULL, NULL, 40, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(116, 2, 4, '2026-06-14 09:00:00', '2026-06-14 13:00:00', NULL, NULL, 40, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(117, 3, 4, '2026-06-14 09:00:00', '2026-06-14 13:00:00', NULL, NULL, 45, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(118, 4, 4, '2026-06-14 09:00:00', '2026-06-14 13:00:00', NULL, NULL, 45, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(119, 5, 4, '2026-06-14 09:00:00', '2026-06-14 13:00:00', NULL, NULL, 50, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(120, 6, 4, '2026-06-14 09:00:00', '2026-06-14 13:00:00', NULL, NULL, 50, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(121, 1, 4, '2026-06-14 12:00:00', '2026-06-14 16:00:00', NULL, NULL, 40, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(122, 2, 4, '2026-06-14 12:00:00', '2026-06-14 16:00:00', NULL, NULL, 40, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(123, 3, 4, '2026-06-14 12:00:00', '2026-06-14 16:00:00', NULL, NULL, 45, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(124, 4, 4, '2026-06-14 12:00:00', '2026-06-14 16:00:00', NULL, NULL, 45, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(125, 5, 4, '2026-06-14 12:00:00', '2026-06-14 16:00:00', NULL, NULL, 50, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(126, 6, 4, '2026-06-14 12:00:00', '2026-06-14 16:00:00', NULL, NULL, 50, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(127, 1, 4, '2026-06-14 15:00:00', '2026-06-14 19:00:00', NULL, NULL, 40, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(128, 2, 4, '2026-06-14 15:00:00', '2026-06-14 19:00:00', NULL, NULL, 40, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(129, 3, 4, '2026-06-14 15:00:00', '2026-06-14 19:00:00', NULL, NULL, 45, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(130, 4, 4, '2026-06-14 15:00:00', '2026-06-14 19:00:00', NULL, NULL, 45, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(131, 5, 4, '2026-06-14 15:00:00', '2026-06-14 19:00:00', NULL, NULL, 50, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(132, 6, 4, '2026-06-14 15:00:00', '2026-06-14 19:00:00', NULL, NULL, 50, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(133, 1, 4, '2026-06-14 18:00:00', '2026-06-14 22:00:00', NULL, NULL, 40, 0, 1.30, 1, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(134, 2, 4, '2026-06-14 18:00:00', '2026-06-14 22:00:00', NULL, NULL, 40, 0, 1.30, 1, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(135, 3, 4, '2026-06-14 18:00:00', '2026-06-14 22:00:00', NULL, NULL, 45, 0, 1.30, 1, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(136, 4, 4, '2026-06-14 18:00:00', '2026-06-14 22:00:00', NULL, NULL, 45, 0, 1.30, 1, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(137, 5, 4, '2026-06-14 18:00:00', '2026-06-14 22:00:00', NULL, NULL, 50, 0, 1.30, 1, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(138, 6, 4, '2026-06-14 18:00:00', '2026-06-14 22:00:00', NULL, NULL, 50, 0, 1.30, 1, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(139, 1, 4, '2026-06-14 21:00:00', '2026-06-15 01:00:00', NULL, NULL, 40, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(140, 2, 4, '2026-06-14 21:00:00', '2026-06-15 01:00:00', NULL, NULL, 40, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(141, 3, 4, '2026-06-14 21:00:00', '2026-06-15 01:00:00', NULL, NULL, 45, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(142, 4, 4, '2026-06-14 21:00:00', '2026-06-15 01:00:00', NULL, NULL, 45, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(143, 5, 4, '2026-06-14 21:00:00', '2026-06-15 01:00:00', NULL, NULL, 50, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(144, 6, 4, '2026-06-14 21:00:00', '2026-06-15 01:00:00', NULL, NULL, 50, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(145, 1, 5, '2026-06-14 06:00:00', '2026-06-14 12:00:00', NULL, NULL, 40, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(146, 2, 5, '2026-06-14 06:00:00', '2026-06-14 12:00:00', NULL, NULL, 40, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(147, 3, 5, '2026-06-14 06:00:00', '2026-06-14 12:00:00', NULL, NULL, 45, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(148, 4, 5, '2026-06-14 06:00:00', '2026-06-14 12:00:00', NULL, NULL, 45, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(149, 5, 5, '2026-06-14 06:00:00', '2026-06-14 12:00:00', NULL, NULL, 50, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(150, 6, 5, '2026-06-14 06:00:00', '2026-06-14 12:00:00', NULL, NULL, 50, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(151, 1, 5, '2026-06-14 09:00:00', '2026-06-14 15:00:00', NULL, NULL, 40, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(152, 2, 5, '2026-06-14 09:00:00', '2026-06-14 15:00:00', NULL, NULL, 40, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(153, 3, 5, '2026-06-14 09:00:00', '2026-06-14 15:00:00', NULL, NULL, 45, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(154, 4, 5, '2026-06-14 09:00:00', '2026-06-14 15:00:00', NULL, NULL, 45, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(155, 5, 5, '2026-06-14 09:00:00', '2026-06-14 15:00:00', NULL, NULL, 50, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(156, 6, 5, '2026-06-14 09:00:00', '2026-06-14 15:00:00', NULL, NULL, 50, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(157, 1, 5, '2026-06-14 12:00:00', '2026-06-14 18:00:00', NULL, NULL, 40, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(158, 2, 5, '2026-06-14 12:00:00', '2026-06-14 18:00:00', NULL, NULL, 40, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(159, 3, 5, '2026-06-14 12:00:00', '2026-06-14 18:00:00', NULL, NULL, 45, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(160, 4, 5, '2026-06-14 12:00:00', '2026-06-14 18:00:00', NULL, NULL, 45, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(161, 5, 5, '2026-06-14 12:00:00', '2026-06-14 18:00:00', NULL, NULL, 50, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(162, 6, 5, '2026-06-14 12:00:00', '2026-06-14 18:00:00', NULL, NULL, 50, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(163, 1, 5, '2026-06-14 15:00:00', '2026-06-14 21:00:00', NULL, NULL, 40, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(164, 2, 5, '2026-06-14 15:00:00', '2026-06-14 21:00:00', NULL, NULL, 40, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(165, 3, 5, '2026-06-14 15:00:00', '2026-06-14 21:00:00', NULL, NULL, 45, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(166, 4, 5, '2026-06-14 15:00:00', '2026-06-14 21:00:00', NULL, NULL, 45, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(167, 5, 5, '2026-06-14 15:00:00', '2026-06-14 21:00:00', NULL, NULL, 50, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(168, 6, 5, '2026-06-14 15:00:00', '2026-06-14 21:00:00', NULL, NULL, 50, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(169, 1, 5, '2026-06-14 18:00:00', '2026-06-15 00:00:00', NULL, NULL, 40, 0, 1.30, 1, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(170, 2, 5, '2026-06-14 18:00:00', '2026-06-15 00:00:00', NULL, NULL, 40, 0, 1.30, 1, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(171, 3, 5, '2026-06-14 18:00:00', '2026-06-15 00:00:00', NULL, NULL, 45, 0, 1.30, 1, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(172, 4, 5, '2026-06-14 18:00:00', '2026-06-15 00:00:00', NULL, NULL, 45, 0, 1.30, 1, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(173, 5, 5, '2026-06-14 18:00:00', '2026-06-15 00:00:00', NULL, NULL, 50, 0, 1.30, 1, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(174, 6, 5, '2026-06-14 18:00:00', '2026-06-15 00:00:00', NULL, NULL, 50, 0, 1.30, 1, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(175, 1, 5, '2026-06-14 21:00:00', '2026-06-15 03:00:00', NULL, NULL, 40, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(176, 2, 5, '2026-06-14 21:00:00', '2026-06-15 03:00:00', NULL, NULL, 40, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(177, 3, 5, '2026-06-14 21:00:00', '2026-06-15 03:00:00', NULL, NULL, 45, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(178, 4, 5, '2026-06-14 21:00:00', '2026-06-15 03:00:00', NULL, NULL, 45, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(179, 5, 5, '2026-06-14 21:00:00', '2026-06-15 03:00:00', NULL, NULL, 50, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(180, 6, 5, '2026-06-14 21:00:00', '2026-06-15 03:00:00', NULL, NULL, 50, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(181, 1, 6, '2026-06-14 06:00:00', '2026-06-14 10:30:00', NULL, NULL, 40, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(182, 2, 6, '2026-06-14 06:00:00', '2026-06-14 10:30:00', NULL, NULL, 40, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(183, 3, 6, '2026-06-14 06:00:00', '2026-06-14 10:30:00', NULL, NULL, 45, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(184, 4, 6, '2026-06-14 06:00:00', '2026-06-14 10:30:00', NULL, NULL, 45, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(185, 5, 6, '2026-06-14 06:00:00', '2026-06-14 10:30:00', NULL, NULL, 50, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(186, 6, 6, '2026-06-14 06:00:00', '2026-06-14 10:30:00', NULL, NULL, 50, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(187, 1, 6, '2026-06-14 09:00:00', '2026-06-14 13:30:00', NULL, NULL, 40, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(188, 2, 6, '2026-06-14 09:00:00', '2026-06-14 13:30:00', NULL, NULL, 40, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(189, 3, 6, '2026-06-14 09:00:00', '2026-06-14 13:30:00', NULL, NULL, 45, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(190, 4, 6, '2026-06-14 09:00:00', '2026-06-14 13:30:00', NULL, NULL, 45, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(191, 5, 6, '2026-06-14 09:00:00', '2026-06-14 13:30:00', NULL, NULL, 50, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(192, 6, 6, '2026-06-14 09:00:00', '2026-06-14 13:30:00', NULL, NULL, 50, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(193, 1, 6, '2026-06-14 12:00:00', '2026-06-14 16:30:00', NULL, NULL, 40, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(194, 2, 6, '2026-06-14 12:00:00', '2026-06-14 16:30:00', NULL, NULL, 40, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(195, 3, 6, '2026-06-14 12:00:00', '2026-06-14 16:30:00', NULL, NULL, 45, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(196, 4, 6, '2026-06-14 12:00:00', '2026-06-14 16:30:00', NULL, NULL, 45, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(197, 5, 6, '2026-06-14 12:00:00', '2026-06-14 16:30:00', NULL, NULL, 50, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(198, 6, 6, '2026-06-14 12:00:00', '2026-06-14 16:30:00', NULL, NULL, 50, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(199, 1, 6, '2026-06-14 15:00:00', '2026-06-14 19:30:00', NULL, NULL, 40, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20'),
(200, 2, 6, '2026-06-14 15:00:00', '2026-06-14 19:30:00', NULL, NULL, 40, 0, 1.00, 0, 0.00, 0.00, 'scheduled', NULL, NULL, '2026-06-14 08:57:20', '2026-06-14 08:57:20');

-- --------------------------------------------------------

--
-- Table structure for table `seats`
--

CREATE TABLE `seats` (
  `id` int(11) NOT NULL,
  `bus_id` int(11) NOT NULL,
  `seat_number` varchar(5) NOT NULL,
  `seat_row` int(11) NOT NULL,
  `seat_column` int(11) NOT NULL,
  `seat_type` enum('Window','Aisle','Middle') DEFAULT 'Window',
  `seat_class` enum('Economy','Business','First') DEFAULT 'Economy',
  `is_accessible` tinyint(1) DEFAULT 0,
  `has_extra_legroom` tinyint(1) DEFAULT 0,
  `near_exit` tinyint(1) DEFAULT 0,
  `price_multiplier` decimal(3,2) DEFAULT 1.00,
  `is_active` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `seats`
--

INSERT INTO `seats` (`id`, `bus_id`, `seat_number`, `seat_row`, `seat_column`, `seat_type`, `seat_class`, `is_accessible`, `has_extra_legroom`, `near_exit`, `price_multiplier`, `is_active`) VALUES
(1, 1, '1A', 1, 1, 'Window', 'Business', 0, 0, 0, 1.50, 1),
(2, 1, '1B', 1, 2, 'Aisle', 'Business', 0, 0, 0, 1.50, 1),
(3, 1, '1C', 1, 3, 'Aisle', 'Business', 0, 0, 0, 1.50, 1),
(4, 1, '1D', 1, 4, 'Window', 'Business', 0, 0, 0, 1.50, 1),
(5, 1, '2A', 2, 1, 'Window', 'Business', 0, 0, 0, 1.50, 1),
(6, 1, '2B', 2, 2, 'Aisle', 'Business', 0, 0, 0, 1.50, 1),
(7, 1, '2C', 2, 3, 'Aisle', 'Business', 0, 0, 0, 1.50, 1),
(8, 1, '2D', 2, 4, 'Window', 'Business', 0, 0, 0, 1.50, 1),
(9, 1, '3A', 3, 1, 'Window', 'Business', 0, 0, 0, 1.50, 1),
(10, 1, '3B', 3, 2, 'Aisle', 'Business', 0, 0, 0, 1.50, 1),
(11, 1, '3C', 3, 3, 'Aisle', 'Business', 0, 0, 0, 1.50, 1),
(12, 1, '3D', 3, 4, 'Window', 'Business', 0, 0, 0, 1.50, 1),
(13, 1, '4A', 4, 1, 'Window', 'Business', 0, 0, 0, 1.50, 1),
(14, 1, '4B', 4, 2, 'Aisle', 'Business', 0, 0, 0, 1.50, 1),
(15, 1, '4C', 4, 3, 'Aisle', 'Business', 0, 0, 0, 1.50, 1),
(16, 1, '4D', 4, 4, 'Window', 'Business', 0, 0, 0, 1.50, 1),
(17, 1, '5A', 5, 1, 'Window', 'Business', 0, 0, 0, 1.50, 1),
(18, 1, '5B', 5, 2, 'Aisle', 'Business', 0, 0, 0, 1.50, 1),
(19, 1, '5C', 5, 3, 'Aisle', 'Business', 0, 0, 0, 1.50, 1),
(20, 1, '5D', 5, 4, 'Window', 'Business', 0, 0, 0, 1.50, 1),
(21, 1, '6A', 6, 1, 'Window', 'Economy', 0, 0, 0, 1.00, 1),
(22, 1, '6B', 6, 2, 'Aisle', 'Economy', 0, 0, 0, 1.00, 1),
(23, 1, '6C', 6, 3, 'Aisle', 'Economy', 0, 0, 0, 1.00, 1),
(24, 1, '6D', 6, 4, 'Window', 'Economy', 0, 0, 0, 1.00, 1),
(25, 1, '7A', 7, 1, 'Window', 'Economy', 0, 0, 0, 1.00, 1),
(26, 1, '7B', 7, 2, 'Aisle', 'Economy', 0, 0, 0, 1.00, 1),
(27, 1, '7C', 7, 3, 'Aisle', 'Economy', 0, 0, 0, 1.00, 1),
(28, 1, '7D', 7, 4, 'Window', 'Economy', 0, 0, 0, 1.00, 1),
(29, 1, '8A', 8, 1, 'Window', 'Economy', 0, 0, 0, 1.00, 1),
(30, 1, '8B', 8, 2, 'Aisle', 'Economy', 0, 0, 0, 1.00, 1),
(31, 1, '8C', 8, 3, 'Aisle', 'Economy', 0, 0, 0, 1.00, 1),
(32, 1, '8D', 8, 4, 'Window', 'Economy', 0, 0, 0, 1.00, 1),
(33, 1, '9A', 9, 1, 'Window', 'Economy', 0, 0, 0, 1.00, 1),
(34, 1, '9B', 9, 2, 'Aisle', 'Economy', 0, 0, 0, 1.00, 1),
(35, 1, '9C', 9, 3, 'Aisle', 'Economy', 0, 0, 0, 1.00, 1),
(36, 1, '9D', 9, 4, 'Window', 'Economy', 0, 0, 0, 1.00, 1),
(37, 1, '10A', 10, 1, 'Window', 'Economy', 0, 0, 0, 1.00, 1),
(38, 1, '10B', 10, 2, 'Aisle', 'Economy', 0, 0, 0, 1.00, 1),
(39, 1, '10C', 10, 3, 'Aisle', 'Economy', 0, 0, 0, 1.00, 1),
(40, 1, '10D', 10, 4, 'Window', 'Economy', 0, 0, 0, 1.00, 1),
(41, 2, '1A', 1, 1, 'Window', 'Business', 0, 0, 0, 1.50, 1),
(42, 2, '1B', 1, 2, 'Aisle', 'Business', 0, 0, 0, 1.50, 1),
(43, 2, '1C', 1, 3, 'Aisle', 'Business', 0, 0, 0, 1.50, 1),
(44, 2, '1D', 1, 4, 'Window', 'Business', 0, 0, 0, 1.50, 1),
(45, 2, '2A', 2, 1, 'Window', 'Business', 0, 0, 0, 1.50, 1),
(46, 2, '2B', 2, 2, 'Aisle', 'Business', 0, 0, 0, 1.50, 1),
(47, 2, '2C', 2, 3, 'Aisle', 'Business', 0, 0, 0, 1.50, 1),
(48, 2, '2D', 2, 4, 'Window', 'Business', 0, 0, 0, 1.50, 1),
(49, 2, '3A', 3, 1, 'Window', 'Business', 0, 0, 0, 1.50, 1),
(50, 2, '3B', 3, 2, 'Aisle', 'Business', 0, 0, 0, 1.50, 1),
(51, 2, '3C', 3, 3, 'Aisle', 'Business', 0, 0, 0, 1.50, 1),
(52, 2, '3D', 3, 4, 'Window', 'Business', 0, 0, 0, 1.50, 1),
(53, 2, '4A', 4, 1, 'Window', 'Business', 0, 0, 0, 1.50, 1),
(54, 2, '4B', 4, 2, 'Aisle', 'Business', 0, 0, 0, 1.50, 1),
(55, 2, '4C', 4, 3, 'Aisle', 'Business', 0, 0, 0, 1.50, 1),
(56, 2, '4D', 4, 4, 'Window', 'Business', 0, 0, 0, 1.50, 1),
(57, 2, '5A', 5, 1, 'Window', 'Business', 0, 0, 0, 1.50, 1),
(58, 2, '5B', 5, 2, 'Aisle', 'Business', 0, 0, 0, 1.50, 1),
(59, 2, '5C', 5, 3, 'Aisle', 'Business', 0, 0, 0, 1.50, 1),
(60, 2, '5D', 5, 4, 'Window', 'Business', 0, 0, 0, 1.50, 1),
(61, 2, '6A', 6, 1, 'Window', 'Economy', 0, 0, 0, 1.00, 1),
(62, 2, '6B', 6, 2, 'Aisle', 'Economy', 0, 0, 0, 1.00, 1),
(63, 2, '6C', 6, 3, 'Aisle', 'Economy', 0, 0, 0, 1.00, 1),
(64, 2, '6D', 6, 4, 'Window', 'Economy', 0, 0, 0, 1.00, 1),
(65, 2, '7A', 7, 1, 'Window', 'Economy', 0, 0, 0, 1.00, 1),
(66, 2, '7B', 7, 2, 'Aisle', 'Economy', 0, 0, 0, 1.00, 1),
(67, 2, '7C', 7, 3, 'Aisle', 'Economy', 0, 0, 0, 1.00, 1),
(68, 2, '7D', 7, 4, 'Window', 'Economy', 0, 0, 0, 1.00, 1),
(69, 2, '8A', 8, 1, 'Window', 'Economy', 0, 0, 0, 1.00, 1),
(70, 2, '8B', 8, 2, 'Aisle', 'Economy', 0, 0, 0, 1.00, 1),
(71, 2, '8C', 8, 3, 'Aisle', 'Economy', 0, 0, 0, 1.00, 1),
(72, 2, '8D', 8, 4, 'Window', 'Economy', 0, 0, 0, 1.00, 1),
(73, 2, '9A', 9, 1, 'Window', 'Economy', 0, 0, 0, 1.00, 1),
(74, 2, '9B', 9, 2, 'Aisle', 'Economy', 0, 0, 0, 1.00, 1),
(75, 2, '9C', 9, 3, 'Aisle', 'Economy', 0, 0, 0, 1.00, 1),
(76, 2, '9D', 9, 4, 'Window', 'Economy', 0, 0, 0, 1.00, 1),
(77, 2, '10A', 10, 1, 'Window', 'Economy', 0, 0, 0, 1.00, 1),
(78, 2, '10B', 10, 2, 'Aisle', 'Economy', 0, 0, 0, 1.00, 1),
(79, 2, '10C', 10, 3, 'Aisle', 'Economy', 0, 0, 0, 1.00, 1),
(80, 2, '10D', 10, 4, 'Window', 'Economy', 0, 0, 0, 1.00, 1),
(81, 3, '1A', 1, 1, 'Window', 'Business', 0, 0, 0, 1.50, 1),
(82, 3, '1B', 1, 2, 'Aisle', 'Business', 0, 0, 0, 1.50, 1),
(83, 3, '1C', 1, 3, 'Aisle', 'Business', 0, 0, 0, 1.50, 1),
(84, 3, '1D', 1, 4, 'Window', 'Business', 0, 0, 0, 1.50, 1),
(85, 3, '2A', 2, 1, 'Window', 'Business', 0, 0, 0, 1.50, 1),
(86, 3, '2B', 2, 2, 'Aisle', 'Business', 0, 0, 0, 1.50, 1),
(87, 3, '2C', 2, 3, 'Aisle', 'Business', 0, 0, 0, 1.50, 1),
(88, 3, '2D', 2, 4, 'Window', 'Business', 0, 0, 0, 1.50, 1),
(89, 3, '3A', 3, 1, 'Window', 'Business', 0, 0, 0, 1.50, 1),
(90, 3, '3B', 3, 2, 'Aisle', 'Business', 0, 0, 0, 1.50, 1),
(91, 3, '3C', 3, 3, 'Aisle', 'Business', 0, 0, 0, 1.50, 1),
(92, 3, '3D', 3, 4, 'Window', 'Business', 0, 0, 0, 1.50, 1),
(93, 3, '4A', 4, 1, 'Window', 'Business', 0, 0, 0, 1.50, 1),
(94, 3, '4B', 4, 2, 'Aisle', 'Business', 0, 0, 0, 1.50, 1),
(95, 3, '4C', 4, 3, 'Aisle', 'Business', 0, 0, 0, 1.50, 1),
(96, 3, '4D', 4, 4, 'Window', 'Business', 0, 0, 0, 1.50, 1),
(97, 3, '5A', 5, 1, 'Window', 'Business', 0, 0, 0, 1.50, 1),
(98, 3, '5B', 5, 2, 'Aisle', 'Business', 0, 0, 0, 1.50, 1),
(99, 3, '5C', 5, 3, 'Aisle', 'Business', 0, 0, 0, 1.50, 1),
(100, 3, '5D', 5, 4, 'Window', 'Business', 0, 0, 0, 1.50, 1),
(101, 3, '6A', 6, 1, 'Window', 'Economy', 0, 0, 0, 1.00, 1),
(102, 3, '6B', 6, 2, 'Aisle', 'Economy', 0, 0, 0, 1.00, 1),
(103, 3, '6C', 6, 3, 'Aisle', 'Economy', 0, 0, 0, 1.00, 1),
(104, 3, '6D', 6, 4, 'Window', 'Economy', 0, 0, 0, 1.00, 1),
(105, 3, '7A', 7, 1, 'Window', 'Economy', 0, 0, 0, 1.00, 1),
(106, 3, '7B', 7, 2, 'Aisle', 'Economy', 0, 0, 0, 1.00, 1),
(107, 3, '7C', 7, 3, 'Aisle', 'Economy', 0, 0, 0, 1.00, 1),
(108, 3, '7D', 7, 4, 'Window', 'Economy', 0, 0, 0, 1.00, 1),
(109, 3, '8A', 8, 1, 'Window', 'Economy', 0, 0, 0, 1.00, 1),
(110, 3, '8B', 8, 2, 'Aisle', 'Economy', 0, 0, 0, 1.00, 1),
(111, 3, '8C', 8, 3, 'Aisle', 'Economy', 0, 0, 0, 1.00, 1),
(112, 3, '8D', 8, 4, 'Window', 'Economy', 0, 0, 0, 1.00, 1),
(113, 3, '9A', 9, 1, 'Window', 'Economy', 0, 0, 0, 1.00, 1),
(114, 3, '9B', 9, 2, 'Aisle', 'Economy', 0, 0, 0, 1.00, 1),
(115, 3, '9C', 9, 3, 'Aisle', 'Economy', 0, 0, 0, 1.00, 1),
(116, 3, '9D', 9, 4, 'Window', 'Economy', 0, 0, 0, 1.00, 1),
(117, 3, '10A', 10, 1, 'Window', 'Economy', 0, 0, 0, 1.00, 1),
(118, 3, '10B', 10, 2, 'Aisle', 'Economy', 0, 0, 0, 1.00, 1),
(119, 3, '10C', 10, 3, 'Aisle', 'Economy', 0, 0, 0, 1.00, 1),
(120, 3, '10D', 10, 4, 'Window', 'Economy', 0, 0, 0, 1.00, 1),
(121, 3, '11A', 11, 1, 'Window', 'Economy', 0, 0, 0, 1.00, 1),
(122, 3, '11B', 11, 2, 'Aisle', 'Economy', 0, 0, 0, 1.00, 1),
(123, 3, '11C', 11, 3, 'Aisle', 'Economy', 0, 0, 0, 1.00, 1),
(124, 3, '11D', 11, 4, 'Window', 'Economy', 0, 0, 0, 1.00, 1),
(125, 3, '12A', 12, 1, 'Window', 'Economy', 0, 0, 0, 1.00, 1),
(126, 4, '1A', 1, 1, 'Window', 'Business', 0, 0, 0, 1.50, 1),
(127, 4, '1B', 1, 2, 'Aisle', 'Business', 0, 0, 0, 1.50, 1),
(128, 4, '1C', 1, 3, 'Aisle', 'Business', 0, 0, 0, 1.50, 1),
(129, 4, '1D', 1, 4, 'Window', 'Business', 0, 0, 0, 1.50, 1),
(130, 4, '2A', 2, 1, 'Window', 'Business', 0, 0, 0, 1.50, 1),
(131, 4, '2B', 2, 2, 'Aisle', 'Business', 0, 0, 0, 1.50, 1),
(132, 4, '2C', 2, 3, 'Aisle', 'Business', 0, 0, 0, 1.50, 1),
(133, 4, '2D', 2, 4, 'Window', 'Business', 0, 0, 0, 1.50, 1),
(134, 4, '3A', 3, 1, 'Window', 'Business', 0, 0, 0, 1.50, 1),
(135, 4, '3B', 3, 2, 'Aisle', 'Business', 0, 0, 0, 1.50, 1),
(136, 4, '3C', 3, 3, 'Aisle', 'Business', 0, 0, 0, 1.50, 1),
(137, 4, '3D', 3, 4, 'Window', 'Business', 0, 0, 0, 1.50, 1),
(138, 4, '4A', 4, 1, 'Window', 'Business', 0, 0, 0, 1.50, 1),
(139, 4, '4B', 4, 2, 'Aisle', 'Business', 0, 0, 0, 1.50, 1),
(140, 4, '4C', 4, 3, 'Aisle', 'Business', 0, 0, 0, 1.50, 1),
(141, 4, '4D', 4, 4, 'Window', 'Business', 0, 0, 0, 1.50, 1),
(142, 4, '5A', 5, 1, 'Window', 'Business', 0, 0, 0, 1.50, 1),
(143, 4, '5B', 5, 2, 'Aisle', 'Business', 0, 0, 0, 1.50, 1),
(144, 4, '5C', 5, 3, 'Aisle', 'Business', 0, 0, 0, 1.50, 1),
(145, 4, '5D', 5, 4, 'Window', 'Business', 0, 0, 0, 1.50, 1),
(146, 4, '6A', 6, 1, 'Window', 'Economy', 0, 0, 0, 1.00, 1),
(147, 4, '6B', 6, 2, 'Aisle', 'Economy', 0, 0, 0, 1.00, 1),
(148, 4, '6C', 6, 3, 'Aisle', 'Economy', 0, 0, 0, 1.00, 1),
(149, 4, '6D', 6, 4, 'Window', 'Economy', 0, 0, 0, 1.00, 1),
(150, 4, '7A', 7, 1, 'Window', 'Economy', 0, 0, 0, 1.00, 1),
(151, 4, '7B', 7, 2, 'Aisle', 'Economy', 0, 0, 0, 1.00, 1),
(152, 4, '7C', 7, 3, 'Aisle', 'Economy', 0, 0, 0, 1.00, 1),
(153, 4, '7D', 7, 4, 'Window', 'Economy', 0, 0, 0, 1.00, 1),
(154, 4, '8A', 8, 1, 'Window', 'Economy', 0, 0, 0, 1.00, 1),
(155, 4, '8B', 8, 2, 'Aisle', 'Economy', 0, 0, 0, 1.00, 1),
(156, 4, '8C', 8, 3, 'Aisle', 'Economy', 0, 0, 0, 1.00, 1),
(157, 4, '8D', 8, 4, 'Window', 'Economy', 0, 0, 0, 1.00, 1),
(158, 4, '9A', 9, 1, 'Window', 'Economy', 0, 0, 0, 1.00, 1),
(159, 4, '9B', 9, 2, 'Aisle', 'Economy', 0, 0, 0, 1.00, 1),
(160, 4, '9C', 9, 3, 'Aisle', 'Economy', 0, 0, 0, 1.00, 1),
(161, 4, '9D', 9, 4, 'Window', 'Economy', 0, 0, 0, 1.00, 1),
(162, 4, '10A', 10, 1, 'Window', 'Economy', 0, 0, 0, 1.00, 1),
(163, 4, '10B', 10, 2, 'Aisle', 'Economy', 0, 0, 0, 1.00, 1),
(164, 4, '10C', 10, 3, 'Aisle', 'Economy', 0, 0, 0, 1.00, 1),
(165, 4, '10D', 10, 4, 'Window', 'Economy', 0, 0, 0, 1.00, 1),
(166, 4, '11A', 11, 1, 'Window', 'Economy', 0, 0, 0, 1.00, 1),
(167, 4, '11B', 11, 2, 'Aisle', 'Economy', 0, 0, 0, 1.00, 1),
(168, 4, '11C', 11, 3, 'Aisle', 'Economy', 0, 0, 0, 1.00, 1),
(169, 4, '11D', 11, 4, 'Window', 'Economy', 0, 0, 0, 1.00, 1),
(170, 4, '12A', 12, 1, 'Window', 'Economy', 0, 0, 0, 1.00, 1),
(171, 5, '1A', 1, 1, 'Window', 'Business', 0, 0, 0, 1.50, 1),
(172, 5, '1B', 1, 2, 'Aisle', 'Business', 0, 0, 0, 1.50, 1),
(173, 5, '1C', 1, 3, 'Aisle', 'Business', 0, 0, 0, 1.50, 1),
(174, 5, '1D', 1, 4, 'Window', 'Business', 0, 0, 0, 1.50, 1),
(175, 5, '2A', 2, 1, 'Window', 'Business', 0, 0, 0, 1.50, 1),
(176, 5, '2B', 2, 2, 'Aisle', 'Business', 0, 0, 0, 1.50, 1),
(177, 5, '2C', 2, 3, 'Aisle', 'Business', 0, 0, 0, 1.50, 1),
(178, 5, '2D', 2, 4, 'Window', 'Business', 0, 0, 0, 1.50, 1),
(179, 5, '3A', 3, 1, 'Window', 'Business', 0, 0, 0, 1.50, 1),
(180, 5, '3B', 3, 2, 'Aisle', 'Business', 0, 0, 0, 1.50, 1),
(181, 5, '3C', 3, 3, 'Aisle', 'Business', 0, 0, 0, 1.50, 1),
(182, 5, '3D', 3, 4, 'Window', 'Business', 0, 0, 0, 1.50, 1),
(183, 5, '4A', 4, 1, 'Window', 'Business', 0, 0, 0, 1.50, 1),
(184, 5, '4B', 4, 2, 'Aisle', 'Business', 0, 0, 0, 1.50, 1),
(185, 5, '4C', 4, 3, 'Aisle', 'Business', 0, 0, 0, 1.50, 1),
(186, 5, '4D', 4, 4, 'Window', 'Business', 0, 0, 0, 1.50, 1),
(187, 5, '5A', 5, 1, 'Window', 'Business', 0, 0, 0, 1.50, 1),
(188, 5, '5B', 5, 2, 'Aisle', 'Business', 0, 0, 0, 1.50, 1),
(189, 5, '5C', 5, 3, 'Aisle', 'Business', 0, 0, 0, 1.50, 1),
(190, 5, '5D', 5, 4, 'Window', 'Business', 0, 0, 0, 1.50, 1),
(191, 5, '6A', 6, 1, 'Window', 'Economy', 0, 0, 0, 1.00, 1),
(192, 5, '6B', 6, 2, 'Aisle', 'Economy', 0, 0, 0, 1.00, 1),
(193, 5, '6C', 6, 3, 'Aisle', 'Economy', 0, 0, 0, 1.00, 1),
(194, 5, '6D', 6, 4, 'Window', 'Economy', 0, 0, 0, 1.00, 1),
(195, 5, '7A', 7, 1, 'Window', 'Economy', 0, 0, 0, 1.00, 1),
(196, 5, '7B', 7, 2, 'Aisle', 'Economy', 0, 0, 0, 1.00, 1),
(197, 5, '7C', 7, 3, 'Aisle', 'Economy', 0, 0, 0, 1.00, 1),
(198, 5, '7D', 7, 4, 'Window', 'Economy', 0, 0, 0, 1.00, 1),
(199, 5, '8A', 8, 1, 'Window', 'Economy', 0, 0, 0, 1.00, 1),
(200, 5, '8B', 8, 2, 'Aisle', 'Economy', 0, 0, 0, 1.00, 1),
(201, 5, '8C', 8, 3, 'Aisle', 'Economy', 0, 0, 0, 1.00, 1),
(202, 5, '8D', 8, 4, 'Window', 'Economy', 0, 0, 0, 1.00, 1),
(203, 5, '9A', 9, 1, 'Window', 'Economy', 0, 0, 0, 1.00, 1),
(204, 5, '9B', 9, 2, 'Aisle', 'Economy', 0, 0, 0, 1.00, 1),
(205, 5, '9C', 9, 3, 'Aisle', 'Economy', 0, 0, 0, 1.00, 1),
(206, 5, '9D', 9, 4, 'Window', 'Economy', 0, 0, 0, 1.00, 1),
(207, 5, '10A', 10, 1, 'Window', 'Economy', 0, 0, 0, 1.00, 1),
(208, 5, '10B', 10, 2, 'Aisle', 'Economy', 0, 0, 0, 1.00, 1),
(209, 5, '10C', 10, 3, 'Aisle', 'Economy', 0, 0, 0, 1.00, 1),
(210, 5, '10D', 10, 4, 'Window', 'Economy', 0, 0, 0, 1.00, 1),
(211, 5, '11A', 11, 1, 'Window', 'Economy', 0, 0, 0, 1.00, 1),
(212, 5, '11B', 11, 2, 'Aisle', 'Economy', 0, 0, 0, 1.00, 1),
(213, 5, '11C', 11, 3, 'Aisle', 'Economy', 0, 0, 0, 1.00, 1),
(214, 5, '11D', 11, 4, 'Window', 'Economy', 0, 0, 0, 1.00, 1),
(215, 5, '12A', 12, 1, 'Window', 'Economy', 0, 0, 0, 1.00, 1),
(216, 5, '12B', 12, 2, 'Aisle', 'Economy', 0, 0, 0, 1.00, 1),
(217, 5, '12C', 12, 3, 'Aisle', 'Economy', 0, 0, 0, 1.00, 1),
(218, 5, '12D', 12, 4, 'Window', 'Economy', 0, 0, 0, 1.00, 1),
(219, 5, '13A', 13, 1, 'Window', 'Economy', 0, 0, 0, 1.00, 1),
(220, 5, '13B', 13, 2, 'Aisle', 'Economy', 0, 0, 0, 1.00, 1),
(221, 6, '1A', 1, 1, 'Window', 'Business', 0, 0, 0, 1.50, 1),
(222, 6, '1B', 1, 2, 'Aisle', 'Business', 0, 0, 0, 1.50, 1),
(223, 6, '1C', 1, 3, 'Aisle', 'Business', 0, 0, 0, 1.50, 1),
(224, 6, '1D', 1, 4, 'Window', 'Business', 0, 0, 0, 1.50, 1),
(225, 6, '2A', 2, 1, 'Window', 'Business', 0, 0, 0, 1.50, 1),
(226, 6, '2B', 2, 2, 'Aisle', 'Business', 0, 0, 0, 1.50, 1),
(227, 6, '2C', 2, 3, 'Aisle', 'Business', 0, 0, 0, 1.50, 1),
(228, 6, '2D', 2, 4, 'Window', 'Business', 0, 0, 0, 1.50, 1),
(229, 6, '3A', 3, 1, 'Window', 'Business', 0, 0, 0, 1.50, 1),
(230, 6, '3B', 3, 2, 'Aisle', 'Business', 0, 0, 0, 1.50, 1),
(231, 6, '3C', 3, 3, 'Aisle', 'Business', 0, 0, 0, 1.50, 1),
(232, 6, '3D', 3, 4, 'Window', 'Business', 0, 0, 0, 1.50, 1),
(233, 6, '4A', 4, 1, 'Window', 'Business', 0, 0, 0, 1.50, 1),
(234, 6, '4B', 4, 2, 'Aisle', 'Business', 0, 0, 0, 1.50, 1),
(235, 6, '4C', 4, 3, 'Aisle', 'Business', 0, 0, 0, 1.50, 1),
(236, 6, '4D', 4, 4, 'Window', 'Business', 0, 0, 0, 1.50, 1),
(237, 6, '5A', 5, 1, 'Window', 'Business', 0, 0, 0, 1.50, 1),
(238, 6, '5B', 5, 2, 'Aisle', 'Business', 0, 0, 0, 1.50, 1),
(239, 6, '5C', 5, 3, 'Aisle', 'Business', 0, 0, 0, 1.50, 1),
(240, 6, '5D', 5, 4, 'Window', 'Business', 0, 0, 0, 1.50, 1),
(241, 6, '6A', 6, 1, 'Window', 'Economy', 0, 0, 0, 1.00, 1),
(242, 6, '6B', 6, 2, 'Aisle', 'Economy', 0, 0, 0, 1.00, 1),
(243, 6, '6C', 6, 3, 'Aisle', 'Economy', 0, 0, 0, 1.00, 1),
(244, 6, '6D', 6, 4, 'Window', 'Economy', 0, 0, 0, 1.00, 1),
(245, 6, '7A', 7, 1, 'Window', 'Economy', 0, 0, 0, 1.00, 1),
(246, 6, '7B', 7, 2, 'Aisle', 'Economy', 0, 0, 0, 1.00, 1),
(247, 6, '7C', 7, 3, 'Aisle', 'Economy', 0, 0, 0, 1.00, 1),
(248, 6, '7D', 7, 4, 'Window', 'Economy', 0, 0, 0, 1.00, 1),
(249, 6, '8A', 8, 1, 'Window', 'Economy', 0, 0, 0, 1.00, 1),
(250, 6, '8B', 8, 2, 'Aisle', 'Economy', 0, 0, 0, 1.00, 1),
(251, 6, '8C', 8, 3, 'Aisle', 'Economy', 0, 0, 0, 1.00, 1),
(252, 6, '8D', 8, 4, 'Window', 'Economy', 0, 0, 0, 1.00, 1),
(253, 6, '9A', 9, 1, 'Window', 'Economy', 0, 0, 0, 1.00, 1),
(254, 6, '9B', 9, 2, 'Aisle', 'Economy', 0, 0, 0, 1.00, 1),
(255, 6, '9C', 9, 3, 'Aisle', 'Economy', 0, 0, 0, 1.00, 1),
(256, 6, '9D', 9, 4, 'Window', 'Economy', 0, 0, 0, 1.00, 1),
(257, 6, '10A', 10, 1, 'Window', 'Economy', 0, 0, 0, 1.00, 1),
(258, 6, '10B', 10, 2, 'Aisle', 'Economy', 0, 0, 0, 1.00, 1),
(259, 6, '10C', 10, 3, 'Aisle', 'Economy', 0, 0, 0, 1.00, 1),
(260, 6, '10D', 10, 4, 'Window', 'Economy', 0, 0, 0, 1.00, 1),
(261, 6, '11A', 11, 1, 'Window', 'Economy', 0, 0, 0, 1.00, 1),
(262, 6, '11B', 11, 2, 'Aisle', 'Economy', 0, 0, 0, 1.00, 1),
(263, 6, '11C', 11, 3, 'Aisle', 'Economy', 0, 0, 0, 1.00, 1),
(264, 6, '11D', 11, 4, 'Window', 'Economy', 0, 0, 0, 1.00, 1),
(265, 6, '12A', 12, 1, 'Window', 'Economy', 0, 0, 0, 1.00, 1),
(266, 6, '12B', 12, 2, 'Aisle', 'Economy', 0, 0, 0, 1.00, 1),
(267, 6, '12C', 12, 3, 'Aisle', 'Economy', 0, 0, 0, 1.00, 1),
(268, 6, '12D', 12, 4, 'Window', 'Economy', 0, 0, 0, 1.00, 1),
(269, 6, '13A', 13, 1, 'Window', 'Economy', 0, 0, 0, 1.00, 1),
(270, 6, '13B', 13, 2, 'Aisle', 'Economy', 0, 0, 0, 1.00, 1);

-- --------------------------------------------------------

--
-- Table structure for table `seat_allocations`
--

CREATE TABLE `seat_allocations` (
  `id` int(11) NOT NULL,
  `booking_id` int(11) NOT NULL,
  `bus_id` int(11) NOT NULL,
  `seat_number` varchar(10) NOT NULL,
  `travel_date` date NOT NULL,
  `status` enum('booked','available','cancelled') DEFAULT 'booked',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `profile_image` varchar(255) DEFAULT 'default-avatar.png',
  `date_of_birth` date DEFAULT NULL,
  `gender` enum('M','F','Other') DEFAULT 'Other',
  `preferred_language` varchar(10) DEFAULT 'en',
  `role` enum('admin','staff','customer') DEFAULT 'customer',
  `is_active` tinyint(1) DEFAULT 1,
  `email_verified` tinyint(1) DEFAULT 0,
  `verification_token` varchar(100) DEFAULT NULL,
  `reset_token` varchar(100) DEFAULT NULL,
  `reset_expires` datetime DEFAULT NULL,
  `last_login` datetime DEFAULT NULL,
  `last_ip` varchar(45) DEFAULT NULL,
  `total_bookings` int(11) DEFAULT 0,
  `total_spent` decimal(10,2) DEFAULT 0.00,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `status` enum('active','inactive','suspended') DEFAULT 'active',
  `loyalty_points` int(11) DEFAULT 0,
  `membership_level` enum('bronze','silver','gold','platinum') DEFAULT 'bronze',
  `remember_token` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password_hash`, `full_name`, `phone`, `profile_image`, `date_of_birth`, `gender`, `preferred_language`, `role`, `is_active`, `email_verified`, `verification_token`, `reset_token`, `reset_expires`, `last_login`, `last_ip`, `total_bookings`, `total_spent`, `created_at`, `updated_at`, `status`, `loyalty_points`, `membership_level`, `remember_token`) VALUES
(1, 'admin', 'admin@bus.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'System Administrator', '+1234567890', 'default-avatar.png', NULL, 'Other', 'en', 'admin', 1, 1, NULL, NULL, NULL, NULL, NULL, 0, 0.00, '2026-06-14 08:56:59', '2026-06-14 08:56:59', 'active', 0, 'bronze', NULL),
(2, 'staff_john', 'staff@bus.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'John Staff', '+1234567891', 'default-avatar.png', NULL, 'Other', 'en', 'staff', 1, 1, NULL, NULL, NULL, NULL, NULL, 0, 0.00, '2026-06-14 08:56:59', '2026-06-14 08:56:59', 'active', 0, 'bronze', NULL),
(3, 'john_doe', 'john@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'John Doe', '+1234567892', 'default-avatar.png', NULL, 'Other', 'en', 'customer', 1, 1, NULL, NULL, NULL, NULL, NULL, 0, 350.00, '2026-06-14 08:56:59', '2026-06-14 08:56:59', 'active', 0, 'bronze', NULL),
(4, 'jane_smith', 'jane@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Jane Smith', '+1234567893', 'default-avatar.png', NULL, 'Other', 'en', 'customer', 1, 1, NULL, NULL, NULL, NULL, NULL, 0, 280.00, '2026-06-14 08:56:59', '2026-06-14 08:56:59', 'active', 0, 'bronze', NULL),
(5, 'joshuak', 'joshuakyangwa10@gmail.com', '$2y$10$t3AS5.6ZrsAqKsEz0qhvUOpsTCBXkmCjL4DPgaH.3XRXgQElSu6Iy', 'Joshua Kyangwa', '0700315312', 'default-avatar.png', NULL, 'Other', 'en', 'customer', 1, 0, NULL, NULL, NULL, '2026-06-22 21:20:38', NULL, 0, 0.00, '2026-06-19 11:35:44', '2026-06-22 18:20:38', 'active', 0, 'bronze', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user_action` (`user_id`,`action`);

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `booking_reference` (`booking_reference`),
  ADD KEY `idx_user` (`user_id`),
  ADD KEY `idx_schedule` (`schedule_id`),
  ADD KEY `idx_reference` (`booking_reference`),
  ADD KEY `idx_status` (`booking_status`),
  ADD KEY `idx_date` (`booking_date`),
  ADD KEY `idx_payment` (`payment_status`),
  ADD KEY `idx_booking_ref` (`booking_reference`),
  ADD KEY `idx_travel_date` (`travel_date`);

--
-- Indexes for table `booking_seats`
--
ALTER TABLE `booking_seats`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_booking_seat` (`booking_id`,`seat_id`),
  ADD KEY `seat_id` (`seat_id`),
  ADD KEY `idx_booking` (`booking_id`),
  ADD KEY `idx_passenger` (`passenger_name`),
  ADD KEY `idx_checkin` (`checked_in`);

--
-- Indexes for table `buses`
--
ALTER TABLE `buses`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `bus_number` (`bus_number`),
  ADD KEY `idx_operator` (`operator_id`),
  ADD KEY `idx_type` (`bus_type`),
  ADD KEY `idx_active` (`is_active`);

--
-- Indexes for table `bus_companies`
--
ALTER TABLE `bus_companies`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `company_code` (`company_code`),
  ADD KEY `idx_company_code` (`company_code`);

--
-- Indexes for table `bus_locations`
--
ALTER TABLE `bus_locations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_schedule` (`schedule_id`),
  ADD KEY `idx_last_updated` (`last_updated`);

--
-- Indexes for table `bus_operators`
--
ALTER TABLE `bus_operators`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `bus_schedules`
--
ALTER TABLE `bus_schedules`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_schedule` (`bus_id`,`route_id`,`departure_date`,`departure_time`),
  ADD KEY `idx_bus` (`bus_id`),
  ADD KEY `idx_route` (`route_id`),
  ADD KEY `idx_date` (`departure_date`),
  ADD KEY `idx_status` (`status`);

--
-- Indexes for table `coupons`
--
ALTER TABLE `coupons`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`),
  ADD KEY `idx_code` (`code`),
  ADD KEY `idx_valid` (`valid_from`,`valid_to`),
  ADD KEY `idx_active` (`is_active`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user_read` (`user_id`,`is_read`),
  ADD KEY `idx_created` (`created_at`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `payment_reference` (`payment_reference`),
  ADD KEY `idx_booking` (`booking_id`),
  ADD KEY `idx_transaction` (`transaction_reference`),
  ADD KEY `idx_payment_reference` (`payment_reference`),
  ADD KEY `idx_status` (`payment_status`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `booking_id` (`booking_id`),
  ADD KEY `idx_user` (`user_id`),
  ADD KEY `idx_bus` (`bus_id`),
  ADD KEY `idx_operator` (`operator_id`),
  ADD KEY `idx_rating` (`rating`),
  ADD KEY `idx_verified` (`is_verified`);

--
-- Indexes for table `routes`
--
ALTER TABLE `routes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_route` (`origin`,`destination`),
  ADD KEY `idx_origin_dest` (`origin`,`destination`),
  ADD KEY `idx_popular` (`is_popular`);

--
-- Indexes for table `schedules`
--
ALTER TABLE `schedules`
  ADD PRIMARY KEY (`id`),
  ADD KEY `bus_id` (`bus_id`),
  ADD KEY `idx_departure` (`departure_datetime`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_route_date` (`route_id`,`departure_datetime`),
  ADD KEY `idx_available_seats` (`available_seats`);

--
-- Indexes for table `seats`
--
ALTER TABLE `seats`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_bus_seat` (`bus_id`,`seat_number`),
  ADD KEY `idx_bus` (`bus_id`),
  ADD KEY `idx_type` (`seat_type`);

--
-- Indexes for table `seat_allocations`
--
ALTER TABLE `seat_allocations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_seat_per_travel` (`bus_id`,`seat_number`,`travel_date`),
  ADD KEY `idx_booking` (`booking_id`),
  ADD KEY `idx_bus_seat_date` (`bus_id`,`seat_number`,`travel_date`),
  ADD KEY `idx_travel_date` (`travel_date`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_email` (`email`),
  ADD KEY `idx_role` (`role`),
  ADD KEY `idx_active` (`is_active`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `booking_seats`
--
ALTER TABLE `booking_seats`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `buses`
--
ALTER TABLE `buses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `bus_companies`
--
ALTER TABLE `bus_companies`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `bus_locations`
--
ALTER TABLE `bus_locations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `bus_operators`
--
ALTER TABLE `bus_operators`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `bus_schedules`
--
ALTER TABLE `bus_schedules`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `coupons`
--
ALTER TABLE `coupons`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `routes`
--
ALTER TABLE `routes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `schedules`
--
ALTER TABLE `schedules`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=201;

--
-- AUTO_INCREMENT for table `seats`
--
ALTER TABLE `seats`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=271;

--
-- AUTO_INCREMENT for table `seat_allocations`
--
ALTER TABLE `seat_allocations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `bookings_ibfk_2` FOREIGN KEY (`schedule_id`) REFERENCES `schedules` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `booking_seats`
--
ALTER TABLE `booking_seats`
  ADD CONSTRAINT `booking_seats_ibfk_1` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `booking_seats_ibfk_2` FOREIGN KEY (`seat_id`) REFERENCES `seats` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `buses`
--
ALTER TABLE `buses`
  ADD CONSTRAINT `buses_ibfk_1` FOREIGN KEY (`operator_id`) REFERENCES `bus_operators` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `bus_locations`
--
ALTER TABLE `bus_locations`
  ADD CONSTRAINT `bus_locations_ibfk_1` FOREIGN KEY (`schedule_id`) REFERENCES `schedules` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `bus_schedules`
--
ALTER TABLE `bus_schedules`
  ADD CONSTRAINT `bus_schedules_ibfk_1` FOREIGN KEY (`bus_id`) REFERENCES `buses` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `bus_schedules_ibfk_2` FOREIGN KEY (`route_id`) REFERENCES `routes` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `reviews_ibfk_3` FOREIGN KEY (`bus_id`) REFERENCES `buses` (`id`),
  ADD CONSTRAINT `reviews_ibfk_4` FOREIGN KEY (`operator_id`) REFERENCES `bus_operators` (`id`);

--
-- Constraints for table `schedules`
--
ALTER TABLE `schedules`
  ADD CONSTRAINT `schedules_ibfk_1` FOREIGN KEY (`bus_id`) REFERENCES `buses` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `schedules_ibfk_2` FOREIGN KEY (`route_id`) REFERENCES `routes` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `seats`
--
ALTER TABLE `seats`
  ADD CONSTRAINT `seats_ibfk_1` FOREIGN KEY (`bus_id`) REFERENCES `buses` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `seat_allocations`
--
ALTER TABLE `seat_allocations`
  ADD CONSTRAINT `seat_allocations_ibfk_1` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `seat_allocations_ibfk_2` FOREIGN KEY (`bus_id`) REFERENCES `buses` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
