-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3307
-- Generation Time: Nov 27, 2026 at 07:07 AM
-- Server version: 10.11.16-MariaDB
-- PHP Version: 8.3.36

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `chalkbyte`
--

-- --------------------------------------------------------

--
-- Table structure for table `about_sections`
--

CREATE TABLE `about_sections` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `badge_title` varchar(255) NOT NULL DEFAULT 'About Chalkbyte',
  `heading` varchar(255) NOT NULL DEFAULT 'Next-Generation Educational Platform Designed for Modern Mastery',
  `description` text NOT NULL,
  `secondary_description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `stat_1_number` varchar(255) NOT NULL DEFAULT '15K+',
  `stat_1_label` varchar(255) NOT NULL DEFAULT 'Enrolled Students',
  `stat_2_number` varchar(255) NOT NULL DEFAULT '250+',
  `stat_2_label` varchar(255) NOT NULL DEFAULT 'Expert Courses',
  `stat_3_number` varchar(255) NOT NULL DEFAULT '98%',
  `stat_3_label` varchar(255) NOT NULL DEFAULT 'Success Rate',
  `stat_4_number` varchar(255) NOT NULL DEFAULT '50K+',
  `stat_4_label` varchar(255) NOT NULL DEFAULT 'Learning Hours',
  `highlights` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `about_sections`
--

INSERT INTO `about_sections` (`id`, `badge_title`, `heading`, `description`, `secondary_description`, `image`, `stat_1_number`, `stat_1_label`, `stat_2_number`, `stat_2_label`, `stat_3_number`, `stat_3_label`, `stat_4_number`, `stat_4_label`, `highlights`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'About Us', 'Empowering Learners, Building Better Futures', 'Chalkbyte is a modern online learning platform dedicated to helping students, professionals, and lifelong learners achieve their goals through quality education.', NULL, 'images/about_3d_scene_hd.png', '15,000+', 'Graduated Students', '250+', 'Industry Mentors', '94%', 'Career Placement Rate', '50,000+', 'Guided Hours', '[\"Access 500+ expert-led courses\",\"Learn at your own pace\",\"Track your progress easily\",\"Unlock new career opportunities\"]', 1, '2026-11-08 02:08:51', '2026-11-11 02:20:35');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `contact_enquiries`
--

CREATE TABLE `contact_enquiries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'new',
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `admin_notes` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contact_enquiries`
--

INSERT INTO `contact_enquiries` (`id`, `name`, `email`, `phone`, `subject`, `message`, `status`, `is_read`, `admin_notes`, `ip_address`, `created_at`, `updated_at`) VALUES
(1, 'Jonathan Myers', 'j.myers@techcorp.io', '+1 (555) 789-0123', 'General Inquiry', 'Hello Chalkbyte Team! We are looking to upskill a cohort of 25 junior software engineers in advanced Laravel and cloud architecture. Could you please share corporate pricing and syllabus customization options?', 'new', 0, NULL, NULL, '2026-11-08 12:44:29', '2026-11-08 12:44:29'),
(2, 'Ananya Deshmukh', 'ananya.deshmukh@gmail.com', '+91 98765 43210', 'Course Information', 'Hi, I am an undergraduate computer science student eager to join the upcoming winter cohort. Are there merit-based scholarships available for college students?', 'new', 0, NULL, NULL, '2026-11-08 12:44:29', '2026-11-08 12:44:29'),
(3, 'Alex Morgan', 'alex@domain.com', '+1 (800) 242-5529', 'Admissions', 'I would like to speak with an admissions counselor regarding enrollment for the next term.', 'resolved', 1, 'Contacted via email.', NULL, '2026-11-08 12:44:29', '2026-11-08 12:44:29');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `faqs`
--

CREATE TABLE `faqs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `question` varchar(255) NOT NULL,
  `answer` text NOT NULL,
  `category` varchar(255) DEFAULT 'General',
  `display_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `faqs`
--

INSERT INTO `faqs` (`id`, `question`, `answer`, `category`, `display_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'How does the Chalkbyte learning model work?', 'Chalkbyte delivers a hybrid model combining self-paced video modules, interactive cloud-based labs, weekly live mentor sessions, and capstone team projects. You learn at your own pace with continuous guidance from senior industry practitioners.', 'General', 1, 1, '2026-11-08 12:44:29', '2026-11-08 12:44:29'),
(2, 'Do I receive a verified certificate upon course completion?', 'Yes! Students who successfully complete their courses and assessments receive a verified certificate from Chalkbyte.', 'Certificates', 2, 1, '2026-11-08 12:44:29', '2026-11-11 02:20:35'),
(3, 'Can I access course materials while working a full-time job?', 'Absolutely. Our flexible learning platform allows you to access course materials anytime, anywhere, making it ideal for working professionals.', 'Schedule', 3, 1, '2026-11-08 12:44:29', '2026-11-08 12:44:29'),
(4, 'What prerequisites are required before enrolling?', 'Our foundational tracks require zero prior programming or design experience. For intermediate and advanced cohorts, recommended prerequisites are listed clearly on each syllabus page, alongside complimentary primer lessons.', 'Admissions', 4, 1, '2026-11-08 12:44:29', '2026-11-08 12:44:29'),
(5, 'What kind of mentor support is included?', 'Students receive direct access to industry mentors through weekly 1-on-1 code reviews, weekly group office hours, and our 24/7 student community Discord/Slack channels with dedicated teaching assistants.', 'Mentorship', 5, 1, '2026-11-08 12:44:29', '2026-11-08 12:44:29'),
(6, 'What is the refund and cancellation policy?', 'We offer a 100% no-questions-asked money-back guarantee within the first 14 days of cohort enrollment. If you feel Chalkbyte is not the right fit for your career goals, simply reach out to support for a prompt refund.', 'Billing', 6, 1, '2026-11-08 12:44:29', '2026-11-08 12:44:29');

-- --------------------------------------------------------

--
-- Table structure for table `features`
--

CREATE TABLE `features` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `icon` varchar(255) NOT NULL DEFAULT 'bi-lightning-charge',
  `description` text NOT NULL,
  `display_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `features`
--

INSERT INTO `features` (`id`, `title`, `icon`, `description`, `display_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Expert-Led Courses', 'play', 'Learn directly from seasoned industry practitioners with curriculum built for practical mastery.', 1, 1, '2026-11-08 12:44:29', '2026-11-08 12:44:29'),
(2, 'Flexible Learning', 'bar-chart', 'Study on your own schedule with self-paced modules, recorded archives, and cloud workspaces.', 2, 1, '2026-11-08 12:44:29', '2026-11-08 12:44:29'),
(3, 'Trusted Certification', 'shield-check', 'Earn cryptographically verifiable credentials recognized by high-growth global technology employers.', 3, 1, '2026-11-08 12:44:29', '2026-11-08 12:44:29'),
(4, '24/7 Support', 'headphones', 'Get round-the-clock technical and academic guidance through dedicated mentors and community TAs.', 4, 1, '2026-11-08 12:44:29', '2026-11-08 12:44:29');

-- --------------------------------------------------------

--
-- Table structure for table `hero_banners`
--

CREATE TABLE `hero_banners` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `badge_text` varchar(255) NOT NULL DEFAULT 'Leading LMS & Tech Education Platform',
  `heading` varchar(255) NOT NULL DEFAULT 'Learn Smarter. Build Your Future.',
  `subheading` varchar(255) DEFAULT 'Empowering modern learners with industry-aligned curriculum, interactive live mentors, and career-accelerating certifications.',
  `description` text DEFAULT NULL,
  `primary_btn_text` varchar(255) NOT NULL DEFAULT 'Get Started',
  `primary_btn_url` varchar(255) NOT NULL DEFAULT '#contact',
  `secondary_btn_text` varchar(255) NOT NULL DEFAULT 'Explore More',
  `secondary_btn_url` varchar(255) NOT NULL DEFAULT '#why-us',
  `image` varchar(255) DEFAULT NULL,
  `stat_badge_1_value` varchar(255) NOT NULL DEFAULT '15,000+',
  `stat_badge_1_label` varchar(255) NOT NULL DEFAULT 'Active Learners',
  `stat_badge_2_value` varchar(255) NOT NULL DEFAULT '4.9/5',
  `stat_badge_2_label` varchar(255) NOT NULL DEFAULT 'Student Rating',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `hero_banners`
--

INSERT INTO `hero_banners` (`id`, `badge_text`, `heading`, `subheading`, `description`, `primary_btn_text`, `primary_btn_url`, `secondary_btn_text`, `secondary_btn_url`, `image`, `stat_badge_1_value`, `stat_badge_1_label`, `stat_badge_2_value`, `stat_badge_2_label`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'NEXT-GEN LEARNING PLATFORM', 'Learn Smarter. Build Your Future.', 'Master in-demand skills through modern learning and mentorship.', 'Join over 15,000 ambitious learners elevating their career trajectory. Gain hands-on project experience with personalized guidance from senior engineers and domain leaders.', 'Get Started →', '#contact', 'Discover More →', '#about', 'images/hero_phone_composition_hd.png', '15,000+', 'Active Learners', '4.9 / 5.0', 'Trusted by 15,000+ students & learners', 1, '2026-11-08 02:08:51', '2026-11-08 12:43:32');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2024_01_01_000003_create_plots_table', 1),
(5, '2026_01_01_000001_create_website_settings_table', 1),
(6, '2026_01_01_000002_create_hero_banners_table', 1),
(7, '2026_01_01_000003_create_about_sections_table', 1),
(8, '2026_01_01_000004_create_features_table', 1),
(9, '2026_01_01_000005_create_vision_mission_table', 1),
(10, '2026_01_01_000006_create_testimonials_table', 1),
(11, '2026_01_01_000007_create_faqs_table', 1),
(12, '2026_01_01_000008_create_contact_enquiries_table', 1),
(13, '2026_01_01_000009_add_subtitles_to_vision_mission_table', 2);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `plots`
--

CREATE TABLE `plots` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `plot_no` varchar(255) NOT NULL,
  `phase` varchar(255) DEFAULT NULL,
  `area_sqft` decimal(10,2) DEFAULT NULL,
  `price` decimal(12,2) DEFAULT NULL,
  `status` enum('available','booked','sold') NOT NULL DEFAULT 'available',
  `buyer_name` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `booking_date` date DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `map_coords` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`map_coords`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `plots`
--

INSERT INTO `plots` (`id`, `plot_no`, `phase`, `area_sqft`, `price`, `status`, `buyer_name`, `address`, `booking_date`, `notes`, `map_coords`, `created_at`, `updated_at`) VALUES
(1, '66', 'Phase-1', 1200.00, 2400000.00, 'sold', 'Sunil Verma', '104 Silver Crest, Arera Colony, Bhopal', '2026-01-10', 'Registry completed. Mutation applied.', '{\"type\":\"polygon\",\"raw_points\":[[345,920],[312,827],[358,813],[391,907]],\"points_str\":\"345,920 312,827 358,813 391,907\",\"percent\":[[33.691,93.878],[30.469,84.388],[34.961,82.959],[38.184,92.551]],\"center\":[34.326,88.444],\"x\":30.469,\"y\":82.959,\"width\":7.715,\"height\":10.918}', '2026-11-08 02:08:52', '2026-11-08 02:08:54'),
(2, '39', 'Phase-1', 1200.00, 2400000.00, 'available', NULL, NULL, NULL, NULL, '{\"type\":\"polygon\",\"raw_points\":[[312,827],[280,734],[326,720],[358,813]],\"points_str\":\"312,827 280,734 326,720 358,813\",\"percent\":[[30.469,84.388],[27.344,74.898],[31.836,73.469],[34.961,82.959]],\"center\":[31.152,78.929],\"x\":27.344,\"y\":73.469,\"width\":7.617,\"height\":10.918}', '2026-11-08 02:08:52', '2026-11-08 02:08:52'),
(3, '65', 'Phase-1', 1200.00, 2400000.00, 'available', NULL, NULL, NULL, NULL, '{\"type\":\"polygon\",\"raw_points\":[[391,907],[358,813],[403,800],[437,894]],\"points_str\":\"391,907 358,813 403,800 437,894\",\"percent\":[[38.184,92.551],[34.961,82.959],[39.355,81.633],[42.676,91.224]],\"center\":[38.794,87.092],\"x\":34.961,\"y\":81.633,\"width\":7.715,\"height\":10.918}', '2026-11-08 02:08:52', '2026-11-08 02:08:52'),
(4, '40', 'Phase-1', 1200.00, 2400000.00, 'available', NULL, NULL, NULL, NULL, '{\"type\":\"polygon\",\"raw_points\":[[358,813],[326,720],[371,706],[403,800]],\"points_str\":\"358,813 326,720 371,706 403,800\",\"percent\":[[34.961,82.959],[31.836,73.469],[36.23,72.041],[39.355,81.633]],\"center\":[35.596,77.526],\"x\":31.836,\"y\":72.041,\"width\":7.52,\"height\":10.918}', '2026-11-08 02:08:52', '2026-11-08 02:08:52'),
(5, '64', 'Phase-1', 1200.00, 2400000.00, 'available', NULL, NULL, NULL, NULL, '{\"type\":\"polygon\",\"raw_points\":[[437,894],[403,800],[449,786],[483,880]],\"points_str\":\"437,894 403,800 449,786 483,880\",\"percent\":[[42.676,91.224],[39.355,81.633],[43.848,80.204],[47.168,89.796]],\"center\":[43.262,85.714],\"x\":39.355,\"y\":80.204,\"width\":7.813,\"height\":11.02}', '2026-11-08 02:08:52', '2026-11-08 02:08:52'),
(6, '41', 'Phase-1', 1200.00, 2400000.00, 'available', NULL, NULL, NULL, NULL, '{\"type\":\"polygon\",\"raw_points\":[[403,800],[371,706],[417,691],[449,786]],\"points_str\":\"403,800 371,706 417,691 449,786\",\"percent\":[[39.355,81.633],[36.23,72.041],[40.723,70.51],[43.848,80.204]],\"center\":[40.039,76.097],\"x\":36.23,\"y\":70.51,\"width\":7.617,\"height\":11.122}', '2026-11-08 02:08:52', '2026-11-08 02:08:52'),
(7, '63', 'Phase-1', 1200.00, 2400000.00, 'available', NULL, NULL, NULL, NULL, '{\"type\":\"polygon\",\"raw_points\":[[483,880],[449,786],[495,772],[529,867]],\"points_str\":\"483,880 449,786 495,772 529,867\",\"percent\":[[47.168,89.796],[43.848,80.204],[48.34,78.776],[51.66,88.469]],\"center\":[47.754,84.311],\"x\":43.848,\"y\":78.776,\"width\":7.813,\"height\":11.02}', '2026-11-08 02:08:52', '2026-11-08 02:08:52'),
(8, '42', 'Phase-1', 1200.00, 2400000.00, 'available', NULL, NULL, NULL, NULL, '{\"type\":\"polygon\",\"raw_points\":[[449,786],[417,691],[462,677],[495,772]],\"points_str\":\"449,786 417,691 462,677 495,772\",\"percent\":[[43.848,80.204],[40.723,70.51],[45.117,69.082],[48.34,78.776]],\"center\":[44.507,74.643],\"x\":40.723,\"y\":69.082,\"width\":7.617,\"height\":11.122}', '2026-11-08 02:08:52', '2026-11-08 02:08:52'),
(9, '62', 'Phase-1', 1200.00, 2400000.00, 'available', NULL, NULL, NULL, NULL, '{\"type\":\"polygon\",\"raw_points\":[[529,867],[495,772],[541,758],[575,854]],\"points_str\":\"529,867 495,772 541,758 575,854\",\"percent\":[[51.66,88.469],[48.34,78.776],[52.832,77.347],[56.152,87.143]],\"center\":[52.246,82.934],\"x\":48.34,\"y\":77.347,\"width\":7.813,\"height\":11.122}', '2026-11-08 02:08:52', '2026-11-08 02:08:52'),
(10, '43', 'Phase-1', 1200.00, 2400000.00, 'available', NULL, NULL, NULL, NULL, '{\"type\":\"polygon\",\"raw_points\":[[495,772],[462,677],[508,663],[541,758]],\"points_str\":\"495,772 462,677 508,663 541,758\",\"percent\":[[48.34,78.776],[45.117,69.082],[49.609,67.653],[52.832,77.347]],\"center\":[48.975,73.214],\"x\":45.117,\"y\":67.653,\"width\":7.715,\"height\":11.122}', '2026-11-08 02:08:52', '2026-11-08 02:08:52'),
(11, '61', 'Phase-1', 1200.00, 2400000.00, 'available', NULL, NULL, NULL, NULL, '{\"type\":\"polygon\",\"raw_points\":[[575,854],[541,758],[586,745],[621,841]],\"points_str\":\"575,854 541,758 586,745 621,841\",\"percent\":[[56.152,87.143],[52.832,77.347],[57.227,76.02],[60.645,85.816]],\"center\":[56.714,81.582],\"x\":52.832,\"y\":76.02,\"width\":7.813,\"height\":11.122}', '2026-11-08 02:08:52', '2026-11-08 02:08:52'),
(12, '44', 'Phase-1', 1200.00, 2400000.00, 'available', NULL, NULL, NULL, NULL, '{\"type\":\"polygon\",\"raw_points\":[[541,758],[508,663],[553,649],[586,745]],\"points_str\":\"541,758 508,663 553,649 586,745\",\"percent\":[[52.832,77.347],[49.609,67.653],[54.004,66.224],[57.227,76.02]],\"center\":[53.418,71.811],\"x\":49.609,\"y\":66.224,\"width\":7.617,\"height\":11.122}', '2026-11-08 02:08:52', '2026-11-08 02:08:52'),
(13, '60', 'Phase-1', 1200.00, 2400000.00, 'available', NULL, NULL, NULL, NULL, '{\"type\":\"polygon\",\"raw_points\":[[621,841],[586,745],[632,731],[667,827]],\"points_str\":\"621,841 586,745 632,731 667,827\",\"percent\":[[60.645,85.816],[57.227,76.02],[61.719,74.592],[65.137,84.388]],\"center\":[61.182,80.204],\"x\":57.227,\"y\":74.592,\"width\":7.91,\"height\":11.224}', '2026-11-08 02:08:52', '2026-11-08 02:08:52'),
(14, '45', 'Phase-1', 1200.00, 2400000.00, 'booked', 'Rajesh Sharma', 'Flat 402, Royal Palms, Bhopal, MP', '2026-02-15', 'Advance token received ₹ 2,00,000. Agreement scheduled for next week.', '{\"type\":\"polygon\",\"raw_points\":[[586,745],[553,649],[599,634],[632,731]],\"points_str\":\"586,745 553,649 599,634 632,731\",\"percent\":[[57.227,76.02],[54.004,66.224],[58.496,64.694],[61.719,74.592]],\"center\":[57.861,70.383],\"x\":54.004,\"y\":64.694,\"width\":7.715,\"height\":11.327}', '2026-11-08 02:08:52', '2026-11-08 02:08:54'),
(15, '59', 'Phase-1', 1200.00, 2400000.00, 'available', NULL, NULL, NULL, NULL, '{\"type\":\"polygon\",\"raw_points\":[[667,827],[632,731],[678,717],[712,814]],\"points_str\":\"667,827 632,731 678,717 712,814\",\"percent\":[[65.137,84.388],[61.719,74.592],[66.211,73.163],[69.531,83.061]],\"center\":[65.649,78.801],\"x\":61.719,\"y\":73.163,\"width\":7.813,\"height\":11.224}', '2026-11-08 02:08:52', '2026-11-08 02:08:52'),
(16, '46', 'Phase-1', 1200.00, 2400000.00, 'available', NULL, NULL, NULL, NULL, '{\"type\":\"polygon\",\"raw_points\":[[632,731],[599,634],[645,620],[678,717]],\"points_str\":\"632,731 599,634 645,620 678,717\",\"percent\":[[61.719,74.592],[58.496,64.694],[62.988,63.265],[66.211,73.163]],\"center\":[62.354,68.929],\"x\":58.496,\"y\":63.265,\"width\":7.715,\"height\":11.327}', '2026-11-08 02:08:52', '2026-11-08 02:08:52'),
(17, '58', 'Phase-1', 1200.00, 2400000.00, 'available', NULL, NULL, NULL, NULL, '{\"type\":\"polygon\",\"raw_points\":[[712,814],[678,717],[723,704],[758,801]],\"points_str\":\"712,814 678,717 723,704 758,801\",\"percent\":[[69.531,83.061],[66.211,73.163],[70.605,71.837],[74.023,81.735]],\"center\":[70.093,77.449],\"x\":66.211,\"y\":71.837,\"width\":7.813,\"height\":11.224}', '2026-11-08 02:08:52', '2026-11-08 02:08:52'),
(18, '47', 'Phase-1', 1200.00, 2400000.00, 'available', NULL, NULL, NULL, NULL, '{\"type\":\"polygon\",\"raw_points\":[[678,717],[645,620],[690,606],[723,704]],\"points_str\":\"678,717 645,620 690,606 723,704\",\"percent\":[[66.211,73.163],[62.988,63.265],[67.383,61.837],[70.605,71.837]],\"center\":[66.797,67.526],\"x\":62.988,\"y\":61.837,\"width\":7.617,\"height\":11.327}', '2026-11-08 02:08:52', '2026-11-08 02:08:52'),
(19, '57', 'Phase-1', 1200.00, 2400000.00, 'available', NULL, NULL, NULL, NULL, '{\"type\":\"polygon\",\"raw_points\":[[758,801],[723,704],[769,690],[804,788]],\"points_str\":\"758,801 723,704 769,690 804,788\",\"percent\":[[74.023,81.735],[70.605,71.837],[75.098,70.408],[78.516,80.408]],\"center\":[74.561,76.097],\"x\":70.605,\"y\":70.408,\"width\":7.91,\"height\":11.327}', '2026-11-08 02:08:52', '2026-11-08 02:08:52'),
(20, '48', 'Phase-1', 1200.00, 2400000.00, 'available', NULL, NULL, NULL, NULL, '{\"type\":\"polygon\",\"raw_points\":[[723,704],[690,606],[736,592],[769,690]],\"points_str\":\"723,704 690,606 736,592 769,690\",\"percent\":[[70.605,71.837],[67.383,61.837],[71.875,60.408],[75.098,70.408]],\"center\":[71.24,66.122],\"x\":67.383,\"y\":60.408,\"width\":7.715,\"height\":11.429}', '2026-11-08 02:08:52', '2026-11-08 02:08:52'),
(21, '56', 'Phase-1', 1200.00, 2400000.00, 'available', NULL, NULL, NULL, NULL, '{\"type\":\"polygon\",\"raw_points\":[[804,788],[769,690],[815,676],[850,775]],\"points_str\":\"804,788 769,690 815,676 850,775\",\"percent\":[[78.516,80.408],[75.098,70.408],[79.59,68.98],[83.008,79.082]],\"center\":[79.053,74.719],\"x\":75.098,\"y\":68.98,\"width\":7.91,\"height\":11.429}', '2026-11-08 02:08:52', '2026-11-08 02:08:52'),
(22, '49', 'Phase-1', 1200.00, 2400000.00, 'available', NULL, NULL, NULL, NULL, '{\"type\":\"polygon\",\"raw_points\":[[769,690],[736,592],[781,578],[815,676]],\"points_str\":\"769,690 736,592 781,578 815,676\",\"percent\":[[75.098,70.408],[71.875,60.408],[76.27,58.98],[79.59,68.98]],\"center\":[75.708,64.694],\"x\":71.875,\"y\":58.98,\"width\":7.715,\"height\":11.429}', '2026-11-08 02:08:52', '2026-11-08 02:08:52'),
(23, '55', 'Phase-1', 1200.00, 2400000.00, 'available', NULL, NULL, NULL, NULL, '{\"type\":\"polygon\",\"raw_points\":[[850,775],[815,676],[861,662],[896,761]],\"points_str\":\"850,775 815,676 861,662 896,761\",\"percent\":[[83.008,79.082],[79.59,68.98],[84.082,67.551],[87.5,77.653]],\"center\":[83.545,73.316],\"x\":79.59,\"y\":67.551,\"width\":7.91,\"height\":11.531}', '2026-11-08 02:08:52', '2026-11-08 02:08:52'),
(24, '50', 'Phase-1', 1200.00, 2400000.00, 'available', NULL, NULL, NULL, NULL, '{\"type\":\"polygon\",\"raw_points\":[[815,676],[781,578],[827,563],[861,662]],\"points_str\":\"815,676 781,578 827,563 861,662\",\"percent\":[[79.59,68.98],[76.27,58.98],[80.762,57.449],[84.082,67.551]],\"center\":[80.176,63.24],\"x\":76.27,\"y\":57.449,\"width\":7.813,\"height\":11.531}', '2026-11-08 02:08:52', '2026-11-08 02:08:52'),
(25, '54', 'Phase-1', 1200.00, 2400000.00, 'available', NULL, NULL, NULL, NULL, '{\"type\":\"polygon\",\"raw_points\":[[896,761],[861,662],[906,649],[942,748]],\"points_str\":\"896,761 861,662 906,649 942,748\",\"percent\":[[87.5,77.653],[84.082,67.551],[88.477,66.224],[91.992,76.327]],\"center\":[88.013,71.939],\"x\":84.082,\"y\":66.224,\"width\":7.91,\"height\":11.429}', '2026-11-08 02:08:52', '2026-11-08 02:08:52'),
(26, '51', 'Phase-1', 1200.00, 2400000.00, 'available', NULL, NULL, NULL, NULL, '{\"type\":\"polygon\",\"raw_points\":[[861,662],[827,563],[872,549],[906,649]],\"points_str\":\"861,662 827,563 872,549 906,649\",\"percent\":[[84.082,67.551],[80.762,57.449],[85.156,56.02],[88.477,66.224]],\"center\":[84.619,61.811],\"x\":80.762,\"y\":56.02,\"width\":7.715,\"height\":11.531}', '2026-11-08 02:08:52', '2026-11-08 02:08:52'),
(27, '53', 'Phase-1', 1200.00, 2400000.00, 'available', NULL, NULL, NULL, NULL, '{\"type\":\"polygon\",\"raw_points\":[[942,748],[906,649],[952,635],[988,735]],\"points_str\":\"942,748 906,649 952,635 988,735\",\"percent\":[[91.992,76.327],[88.477,66.224],[92.969,64.796],[96.484,75]],\"center\":[92.48,70.587],\"x\":88.477,\"y\":64.796,\"width\":8.008,\"height\":11.531}', '2026-11-08 02:08:53', '2026-11-08 02:08:53'),
(28, '52', 'Phase-1', 1200.00, 2400000.00, 'available', NULL, NULL, NULL, NULL, '{\"type\":\"polygon\",\"raw_points\":[[906,649],[872,549],[918,535],[952,635]],\"points_str\":\"906,649 872,549 918,535 952,635\",\"percent\":[[88.477,66.224],[85.156,56.02],[89.648,54.592],[92.969,64.796]],\"center\":[89.063,60.408],\"x\":85.156,\"y\":54.592,\"width\":7.813,\"height\":11.633}', '2026-11-08 02:08:53', '2026-11-08 02:08:53'),
(29, '38', 'Phase-2', 1500.00, 3000000.00, 'available', NULL, NULL, NULL, NULL, '{\"type\":\"polygon\",\"raw_points\":[[225,720],[197,644],[245,630],[273,706]],\"points_str\":\"225,720 197,644 245,630 273,706\",\"percent\":[[21.973,73.469],[19.238,65.714],[23.926,64.286],[26.66,72.041]],\"center\":[22.949,68.878],\"x\":19.238,\"y\":64.286,\"width\":7.422,\"height\":9.184}', '2026-11-08 02:08:53', '2026-11-08 02:08:53'),
(30, '33', 'Phase-2', 1500.00, 3000000.00, 'available', NULL, NULL, NULL, NULL, '{\"type\":\"polygon\",\"raw_points\":[[197,644],[170,568],[218,554],[245,630]],\"points_str\":\"197,644 170,568 218,554 245,630\",\"percent\":[[19.238,65.714],[16.602,57.959],[21.289,56.531],[23.926,64.286]],\"center\":[20.264,61.122],\"x\":16.602,\"y\":56.531,\"width\":7.324,\"height\":9.184}', '2026-11-08 02:08:53', '2026-11-08 02:08:53'),
(31, '37', 'Phase-2', 1500.00, 3000000.00, 'available', NULL, NULL, NULL, NULL, '{\"type\":\"polygon\",\"raw_points\":[[273,706],[245,630],[292,616],[320,692]],\"points_str\":\"273,706 245,630 292,616 320,692\",\"percent\":[[26.66,72.041],[23.926,64.286],[28.516,62.857],[31.25,70.612]],\"center\":[27.588,67.449],\"x\":23.926,\"y\":62.857,\"width\":7.324,\"height\":9.184}', '2026-11-08 02:08:53', '2026-11-08 02:08:53'),
(32, '34', 'Phase-2', 1500.00, 3000000.00, 'available', NULL, NULL, NULL, NULL, '{\"type\":\"polygon\",\"raw_points\":[[245,630],[218,554],[265,540],[292,616]],\"points_str\":\"245,630 218,554 265,540 292,616\",\"percent\":[[23.926,64.286],[21.289,56.531],[25.879,55.102],[28.516,62.857]],\"center\":[24.902,59.694],\"x\":21.289,\"y\":55.102,\"width\":7.227,\"height\":9.184}', '2026-11-08 02:08:53', '2026-11-08 02:08:53'),
(33, '36', 'Phase-2', 1500.00, 3000000.00, 'available', NULL, NULL, NULL, NULL, '{\"type\":\"polygon\",\"raw_points\":[[320,692],[292,616],[340,602],[368,678]],\"points_str\":\"320,692 292,616 340,602 368,678\",\"percent\":[[31.25,70.612],[28.516,62.857],[33.203,61.429],[35.938,69.184]],\"center\":[32.227,66.02],\"x\":28.516,\"y\":61.429,\"width\":7.422,\"height\":9.184}', '2026-11-08 02:08:53', '2026-11-08 02:08:53'),
(34, '35', 'Phase-2', 1500.00, 3000000.00, 'available', NULL, NULL, NULL, NULL, '{\"type\":\"polygon\",\"raw_points\":[[292,616],[265,540],[313,526],[340,602]],\"points_str\":\"292,616 265,540 313,526 340,602\",\"percent\":[[28.516,62.857],[25.879,55.102],[30.566,53.673],[33.203,61.429]],\"center\":[29.541,58.265],\"x\":25.879,\"y\":53.673,\"width\":7.324,\"height\":9.184}', '2026-11-08 02:08:53', '2026-11-08 02:08:53'),
(35, '32', 'Phase-2', 1500.00, 3000000.00, 'available', NULL, NULL, NULL, NULL, '{\"type\":\"polygon\",\"raw_points\":[[185,520],[160,440],[205,425],[231,505]],\"points_str\":\"185,520 160,440 205,425 231,505\",\"percent\":[[18.066,53.061],[15.625,44.898],[20.02,43.367],[22.559,51.531]],\"center\":[19.067,48.214],\"x\":15.625,\"y\":43.367,\"width\":6.934,\"height\":9.694}', '2026-11-08 02:08:53', '2026-11-08 02:08:53'),
(36, '13', 'Phase-2', 1500.00, 3000000.00, 'available', NULL, NULL, NULL, NULL, '{\"type\":\"polygon\",\"raw_points\":[[160,440],[136,360],[181,345],[205,425]],\"points_str\":\"160,440 136,360 181,345 205,425\",\"percent\":[[15.625,44.898],[13.281,36.735],[17.676,35.204],[20.02,43.367]],\"center\":[16.65,40.051],\"x\":13.281,\"y\":35.204,\"width\":6.738,\"height\":9.694}', '2026-11-08 02:08:53', '2026-11-08 02:08:53'),
(37, '31', 'Phase-2', 1500.00, 3000000.00, 'available', NULL, NULL, NULL, NULL, '{\"type\":\"polygon\",\"raw_points\":[[231,505],[205,425],[250,410],[276,490]],\"points_str\":\"231,505 205,425 250,410 276,490\",\"percent\":[[22.559,51.531],[20.02,43.367],[24.414,41.837],[26.953,50]],\"center\":[23.486,46.684],\"x\":20.02,\"y\":41.837,\"width\":6.934,\"height\":9.694}', '2026-11-08 02:08:53', '2026-11-08 02:08:53'),
(38, '14', 'Phase-2', 1500.00, 3000000.00, 'available', NULL, NULL, NULL, NULL, '{\"type\":\"polygon\",\"raw_points\":[[205,425],[181,345],[227,330],[250,410]],\"points_str\":\"205,425 181,345 227,330 250,410\",\"percent\":[[20.02,43.367],[17.676,35.204],[22.168,33.673],[24.414,41.837]],\"center\":[21.069,38.52],\"x\":17.676,\"y\":33.673,\"width\":6.738,\"height\":9.694}', '2026-11-08 02:08:53', '2026-11-08 02:08:53'),
(39, '30', 'Phase-2', 1500.00, 3000000.00, 'available', NULL, NULL, NULL, NULL, '{\"type\":\"polygon\",\"raw_points\":[[276,490],[250,410],[296,394],[322,474]],\"points_str\":\"276,490 250,410 296,394 322,474\",\"percent\":[[26.953,50],[24.414,41.837],[28.906,40.204],[31.445,48.367]],\"center\":[27.93,45.102],\"x\":24.414,\"y\":40.204,\"width\":7.031,\"height\":9.796}', '2026-11-08 02:08:53', '2026-11-08 02:08:53'),
(40, '15', 'Phase-2', 1500.00, 3000000.00, 'available', NULL, NULL, NULL, NULL, '{\"type\":\"polygon\",\"raw_points\":[[250,410],[227,330],[272,314],[296,394]],\"points_str\":\"250,410 227,330 272,314 296,394\",\"percent\":[[24.414,41.837],[22.168,33.673],[26.563,32.041],[28.906,40.204]],\"center\":[25.513,36.939],\"x\":22.168,\"y\":32.041,\"width\":6.738,\"height\":9.796}', '2026-11-08 02:08:53', '2026-11-08 02:08:53'),
(41, '29', 'Phase-2', 1500.00, 3000000.00, 'available', NULL, NULL, NULL, NULL, '{\"type\":\"polygon\",\"raw_points\":[[322,474],[296,394],[341,379],[367,459]],\"points_str\":\"322,474 296,394 341,379 367,459\",\"percent\":[[31.445,48.367],[28.906,40.204],[33.301,38.673],[35.84,46.837]],\"center\":[32.373,43.52],\"x\":28.906,\"y\":38.673,\"width\":6.934,\"height\":9.694}', '2026-11-08 02:08:53', '2026-11-08 02:08:53'),
(42, '16', 'Phase-2', 1500.00, 3000000.00, 'booked', 'Amit Patel', 'B-12 Nilgiri Enclave, Hoshangabad Road, Bhopal', '2026-02-28', 'Bank loan in progress via SBI.', '{\"type\":\"polygon\",\"raw_points\":[[296,394],[272,314],[318,299],[341,379]],\"points_str\":\"296,394 272,314 318,299 341,379\",\"percent\":[[28.906,40.204],[26.563,32.041],[31.055,30.51],[33.301,38.673]],\"center\":[29.956,35.357],\"x\":26.563,\"y\":30.51,\"width\":6.738,\"height\":9.694}', '2026-11-08 02:08:53', '2026-11-08 02:08:54'),
(43, '28', 'Phase-2', 1500.00, 3000000.00, 'available', NULL, NULL, NULL, NULL, '{\"type\":\"polygon\",\"raw_points\":[[367,459],[341,379],[386,364],[413,444]],\"points_str\":\"367,459 341,379 386,364 413,444\",\"percent\":[[35.84,46.837],[33.301,38.673],[37.695,37.143],[40.332,45.306]],\"center\":[36.792,41.99],\"x\":33.301,\"y\":37.143,\"width\":7.031,\"height\":9.694}', '2026-11-08 02:08:53', '2026-11-08 02:08:53'),
(44, '17', 'Phase-2', 1500.00, 3000000.00, 'available', NULL, NULL, NULL, NULL, '{\"type\":\"polygon\",\"raw_points\":[[341,379],[318,299],[363,284],[386,364]],\"points_str\":\"341,379 318,299 363,284 386,364\",\"percent\":[[33.301,38.673],[31.055,30.51],[35.449,28.98],[37.695,37.143]],\"center\":[34.375,33.827],\"x\":31.055,\"y\":28.98,\"width\":6.641,\"height\":9.694}', '2026-11-08 02:08:53', '2026-11-08 02:08:53'),
(45, '27', 'Phase-2', 1500.00, 3000000.00, 'available', NULL, NULL, NULL, NULL, '{\"type\":\"polygon\",\"raw_points\":[[413,444],[386,364],[431,349],[458,429]],\"points_str\":\"413,444 386,364 431,349 458,429\",\"percent\":[[40.332,45.306],[37.695,37.143],[42.09,35.612],[44.727,43.776]],\"center\":[41.211,40.459],\"x\":37.695,\"y\":35.612,\"width\":7.031,\"height\":9.694}', '2026-11-08 02:08:53', '2026-11-08 02:08:53'),
(46, '18', 'Phase-2', 1500.00, 3000000.00, 'available', NULL, NULL, NULL, NULL, '{\"type\":\"polygon\",\"raw_points\":[[386,364],[363,284],[408,269],[431,349]],\"points_str\":\"386,364 363,284 408,269 431,349\",\"percent\":[[37.695,37.143],[35.449,28.98],[39.844,27.449],[42.09,35.612]],\"center\":[38.77,32.296],\"x\":35.449,\"y\":27.449,\"width\":6.641,\"height\":9.694}', '2026-11-08 02:08:53', '2026-11-08 02:08:53'),
(47, '26', 'Phase-2', 1500.00, 3000000.00, 'available', NULL, NULL, NULL, NULL, '{\"type\":\"polygon\",\"raw_points\":[[458,429],[431,349],[476,334],[504,414]],\"points_str\":\"458,429 431,349 476,334 504,414\",\"percent\":[[44.727,43.776],[42.09,35.612],[46.484,34.082],[49.219,42.245]],\"center\":[45.63,38.929],\"x\":42.09,\"y\":34.082,\"width\":7.129,\"height\":9.694}', '2026-11-08 02:08:53', '2026-11-08 02:08:53'),
(48, '19', 'Phase-2', 1500.00, 3000000.00, 'available', NULL, NULL, NULL, NULL, '{\"type\":\"polygon\",\"raw_points\":[[431,349],[408,269],[454,254],[476,334]],\"points_str\":\"431,349 408,269 454,254 476,334\",\"percent\":[[42.09,35.612],[39.844,27.449],[44.336,25.918],[46.484,34.082]],\"center\":[43.188,30.765],\"x\":39.844,\"y\":25.918,\"width\":6.641,\"height\":9.694}', '2026-11-08 02:08:53', '2026-11-08 02:08:53'),
(49, '25', 'Phase-2', 1500.00, 3000000.00, 'available', NULL, NULL, NULL, NULL, '{\"type\":\"polygon\",\"raw_points\":[[504,414],[476,334],[522,318],[549,398]],\"points_str\":\"504,414 476,334 522,318 549,398\",\"percent\":[[49.219,42.245],[46.484,34.082],[50.977,32.449],[53.613,40.612]],\"center\":[50.073,37.347],\"x\":46.484,\"y\":32.449,\"width\":7.129,\"height\":9.796}', '2026-11-08 02:08:53', '2026-11-08 02:08:53'),
(50, '20', 'Phase-2', 1500.00, 3000000.00, 'available', NULL, NULL, NULL, NULL, '{\"type\":\"polygon\",\"raw_points\":[[476,334],[454,254],[499,238],[522,318]],\"points_str\":\"476,334 454,254 499,238 522,318\",\"percent\":[[46.484,34.082],[44.336,25.918],[48.73,24.286],[50.977,32.449]],\"center\":[47.632,29.184],\"x\":44.336,\"y\":24.286,\"width\":6.641,\"height\":9.796}', '2026-11-08 02:08:53', '2026-11-08 02:08:53'),
(51, '24', 'Phase-2', 1500.00, 3000000.00, 'available', NULL, NULL, NULL, NULL, '{\"type\":\"polygon\",\"raw_points\":[[549,398],[522,318],[567,303],[595,383]],\"points_str\":\"549,398 522,318 567,303 595,383\",\"percent\":[[53.613,40.612],[50.977,32.449],[55.371,30.918],[58.105,39.082]],\"center\":[54.517,35.765],\"x\":50.977,\"y\":30.918,\"width\":7.129,\"height\":9.694}', '2026-11-08 02:08:53', '2026-11-08 02:08:53'),
(52, '21', 'Phase-2', 1500.00, 3000000.00, 'available', NULL, NULL, NULL, NULL, '{\"type\":\"polygon\",\"raw_points\":[[522,318],[499,238],[545,223],[567,303]],\"points_str\":\"522,318 499,238 545,223 567,303\",\"percent\":[[50.977,32.449],[48.73,24.286],[53.223,22.755],[55.371,30.918]],\"center\":[52.075,27.602],\"x\":48.73,\"y\":22.755,\"width\":6.641,\"height\":9.694}', '2026-11-08 02:08:53', '2026-11-08 02:08:53'),
(53, '23', 'Phase-2', 1500.00, 3000000.00, 'available', NULL, NULL, NULL, NULL, '{\"type\":\"polygon\",\"raw_points\":[[595,383],[567,303],[612,288],[640,368]],\"points_str\":\"595,383 567,303 612,288 640,368\",\"percent\":[[58.105,39.082],[55.371,30.918],[59.766,29.388],[62.5,37.551]],\"center\":[58.936,34.235],\"x\":55.371,\"y\":29.388,\"width\":7.129,\"height\":9.694}', '2026-11-08 02:08:53', '2026-11-08 02:08:53'),
(54, '22', 'Phase-2', 1500.00, 3000000.00, 'available', NULL, NULL, NULL, NULL, '{\"type\":\"polygon\",\"raw_points\":[[567,303],[545,223],[590,208],[612,288]],\"points_str\":\"567,303 545,223 590,208 612,288\",\"percent\":[[55.371,30.918],[53.223,22.755],[57.617,21.224],[59.766,29.388]],\"center\":[56.494,26.071],\"x\":53.223,\"y\":21.224,\"width\":6.543,\"height\":9.694}', '2026-11-08 02:08:53', '2026-11-08 02:08:53'),
(55, 'E-1', 'Phase-3 (Lane)', 800.00, 1600000.00, 'available', NULL, NULL, NULL, NULL, '{\"type\":\"polygon\",\"raw_points\":[[68,330],[88,268],[109,261],[89,323]],\"points_str\":\"68,330 88,268 109,261 89,323\",\"percent\":[[6.641,33.673],[8.594,27.347],[10.645,26.633],[8.691,32.959]],\"center\":[8.643,30.153],\"x\":6.641,\"y\":26.633,\"width\":4.004,\"height\":7.041}', '2026-11-08 02:08:53', '2026-11-08 02:08:53'),
(56, 'E-2', 'Phase-3 (Lane)', 800.00, 1600000.00, 'available', NULL, NULL, NULL, NULL, '{\"type\":\"polygon\",\"raw_points\":[[89,323],[109,261],[130,253],[110,315]],\"points_str\":\"89,323 109,261 130,253 110,315\",\"percent\":[[8.691,32.959],[10.645,26.633],[12.695,25.816],[10.742,32.143]],\"center\":[10.693,29.388],\"x\":8.691,\"y\":25.816,\"width\":4.004,\"height\":7.143}', '2026-11-08 02:08:53', '2026-11-08 02:08:53'),
(57, 'E-3', 'Phase-3 (Lane)', 800.00, 1600000.00, 'available', NULL, NULL, NULL, NULL, '{\"type\":\"polygon\",\"raw_points\":[[110,315],[130,253],[151,246],[131,308]],\"points_str\":\"110,315 130,253 151,246 131,308\",\"percent\":[[10.742,32.143],[12.695,25.816],[14.746,25.102],[12.793,31.429]],\"center\":[12.744,28.622],\"x\":10.742,\"y\":25.102,\"width\":4.004,\"height\":7.041}', '2026-11-08 02:08:53', '2026-11-08 02:08:53'),
(58, 'E-4', 'Phase-3 (Lane)', 800.00, 1600000.00, 'available', NULL, NULL, NULL, NULL, '{\"type\":\"polygon\",\"raw_points\":[[131,308],[151,246],[173,238],[153,300]],\"points_str\":\"131,308 151,246 173,238 153,300\",\"percent\":[[12.793,31.429],[14.746,25.102],[16.895,24.286],[14.941,30.612]],\"center\":[14.844,27.857],\"x\":12.793,\"y\":24.286,\"width\":4.102,\"height\":7.143}', '2026-11-08 02:08:53', '2026-11-08 02:08:53'),
(59, 'E-5', 'Phase-3 (Lane)', 800.00, 1600000.00, 'available', NULL, NULL, NULL, NULL, '{\"type\":\"polygon\",\"raw_points\":[[153,300],[173,238],[194,231],[174,293]],\"points_str\":\"153,300 173,238 194,231 174,293\",\"percent\":[[14.941,30.612],[16.895,24.286],[18.945,23.571],[16.992,29.898]],\"center\":[16.943,27.092],\"x\":14.941,\"y\":23.571,\"width\":4.004,\"height\":7.041}', '2026-11-08 02:08:53', '2026-11-08 02:08:53'),
(60, 'E-6', 'Phase-3 (Lane)', 800.00, 1600000.00, 'available', NULL, NULL, NULL, NULL, '{\"type\":\"polygon\",\"raw_points\":[[174,293],[194,231],[215,223],[195,285]],\"points_str\":\"174,293 194,231 215,223 195,285\",\"percent\":[[16.992,29.898],[18.945,23.571],[20.996,22.755],[19.043,29.082]],\"center\":[18.994,26.327],\"x\":16.992,\"y\":22.755,\"width\":4.004,\"height\":7.143}', '2026-11-08 02:08:53', '2026-11-08 02:08:53'),
(61, 'E-7', 'Phase-3 (Lane)', 800.00, 1600000.00, 'available', NULL, NULL, NULL, NULL, '{\"type\":\"polygon\",\"raw_points\":[[195,285],[215,223],[236,216],[216,278]],\"points_str\":\"195,285 215,223 236,216 216,278\",\"percent\":[[19.043,29.082],[20.996,22.755],[23.047,22.041],[21.094,28.367]],\"center\":[21.045,25.561],\"x\":19.043,\"y\":22.041,\"width\":4.004,\"height\":7.041}', '2026-11-08 02:08:53', '2026-11-08 02:08:53'),
(62, 'L-1', 'Phase-3 (Lane)', 850.00, 1700000.00, 'available', NULL, NULL, NULL, NULL, '{\"type\":\"polygon\",\"raw_points\":[[216,278],[236,216],[262,208],[242,270]],\"points_str\":\"216,278 236,216 262,208 242,270\",\"percent\":[[21.094,28.367],[23.047,22.041],[25.586,21.224],[23.633,27.551]],\"center\":[23.34,24.796],\"x\":21.094,\"y\":21.224,\"width\":4.492,\"height\":7.143}', '2026-11-08 02:08:53', '2026-11-08 02:08:53'),
(63, 'L-2', 'Phase-3 (Lane)', 850.00, 1700000.00, 'available', NULL, NULL, NULL, NULL, '{\"type\":\"polygon\",\"raw_points\":[[242,270],[262,208],[289,199],[269,261]],\"points_str\":\"242,270 262,208 289,199 269,261\",\"percent\":[[23.633,27.551],[25.586,21.224],[28.223,20.306],[26.27,26.633]],\"center\":[25.928,23.929],\"x\":23.633,\"y\":20.306,\"width\":4.59,\"height\":7.245}', '2026-11-08 02:08:53', '2026-11-08 02:08:53'),
(64, 'L-3', 'Phase-3 (Lane)', 850.00, 1700000.00, 'available', NULL, NULL, NULL, NULL, '{\"type\":\"polygon\",\"raw_points\":[[269,261],[289,199],[315,191],[295,253]],\"points_str\":\"269,261 289,199 315,191 295,253\",\"percent\":[[26.27,26.633],[28.223,20.306],[30.762,19.49],[28.809,25.816]],\"center\":[28.516,23.061],\"x\":26.27,\"y\":19.49,\"width\":4.492,\"height\":7.143}', '2026-11-08 02:08:53', '2026-11-08 02:08:53'),
(65, 'L-4', 'Phase-3 (Lane)', 850.00, 1700000.00, 'available', NULL, NULL, NULL, NULL, '{\"type\":\"polygon\",\"raw_points\":[[295,253],[315,191],[342,182],[322,244]],\"points_str\":\"295,253 315,191 342,182 322,244\",\"percent\":[[28.809,25.816],[30.762,19.49],[33.398,18.571],[31.445,24.898]],\"center\":[31.104,22.194],\"x\":28.809,\"y\":18.571,\"width\":4.59,\"height\":7.245}', '2026-11-08 02:08:53', '2026-11-08 02:08:53'),
(66, 'L-5', 'Phase-3 (Lane)', 850.00, 1700000.00, 'available', NULL, NULL, NULL, NULL, '{\"type\":\"polygon\",\"raw_points\":[[322,244],[342,182],[368,174],[348,236]],\"points_str\":\"322,244 342,182 368,174 348,236\",\"percent\":[[31.445,24.898],[33.398,18.571],[35.938,17.755],[33.984,24.082]],\"center\":[33.691,21.327],\"x\":31.445,\"y\":17.755,\"width\":4.492,\"height\":7.143}', '2026-11-08 02:08:53', '2026-11-08 02:08:53'),
(67, '12', 'Phase-3', 1000.00, 2000000.00, 'available', NULL, NULL, NULL, NULL, '{\"type\":\"polygon\",\"raw_points\":[[348,236],[368,174],[409,158],[388,222]],\"points_str\":\"348,236 368,174 409,158 388,222\",\"percent\":[[33.984,24.082],[35.938,17.755],[39.941,16.122],[37.891,22.653]],\"center\":[36.938,20.153],\"x\":33.984,\"y\":16.122,\"width\":5.957,\"height\":7.959}', '2026-11-08 02:08:53', '2026-11-08 02:08:53'),
(68, '11', 'Phase-3', 1000.00, 2000000.00, 'available', NULL, NULL, NULL, NULL, '{\"type\":\"polygon\",\"raw_points\":[[388,222],[409,158],[450,142],[429,209]],\"points_str\":\"388,222 409,158 450,142 429,209\",\"percent\":[[37.891,22.653],[39.941,16.122],[43.945,14.49],[41.895,21.327]],\"center\":[40.918,18.648],\"x\":37.891,\"y\":14.49,\"width\":6.055,\"height\":8.163}', '2026-11-08 02:08:53', '2026-11-08 02:08:53'),
(69, '10', 'Phase-3', 1000.00, 2000000.00, 'available', NULL, NULL, NULL, NULL, '{\"type\":\"polygon\",\"raw_points\":[[429,209],[450,142],[491,126],[469,195]],\"points_str\":\"429,209 450,142 491,126 469,195\",\"percent\":[[41.895,21.327],[43.945,14.49],[47.949,12.857],[45.801,19.898]],\"center\":[44.897,17.143],\"x\":41.895,\"y\":12.857,\"width\":6.055,\"height\":8.469}', '2026-11-08 02:08:53', '2026-11-08 02:08:53'),
(70, '9', 'Phase-3', 1000.00, 2000000.00, 'available', NULL, NULL, NULL, NULL, '{\"type\":\"polygon\",\"raw_points\":[[469,195],[491,126],[531,111],[509,181]],\"points_str\":\"469,195 491,126 531,111 509,181\",\"percent\":[[45.801,19.898],[47.949,12.857],[51.855,11.327],[49.707,18.469]],\"center\":[48.828,15.638],\"x\":45.801,\"y\":11.327,\"width\":6.055,\"height\":8.571}', '2026-11-08 02:08:53', '2026-11-08 02:08:53'),
(71, '8', 'Phase-3', 1000.00, 2000000.00, 'available', NULL, NULL, NULL, NULL, '{\"type\":\"polygon\",\"raw_points\":[[509,181],[531,111],[572,95],[550,168]],\"points_str\":\"509,181 531,111 572,95 550,168\",\"percent\":[[49.707,18.469],[51.855,11.327],[55.859,9.694],[53.711,17.143]],\"center\":[52.783,14.158],\"x\":49.707,\"y\":9.694,\"width\":6.152,\"height\":8.776}', '2026-11-08 02:08:53', '2026-11-08 02:08:53'),
(72, '7', 'Phase-3', 1000.00, 2000000.00, 'available', NULL, NULL, NULL, NULL, '{\"type\":\"polygon\",\"raw_points\":[[550,168],[572,95],[613,79],[590,154]],\"points_str\":\"550,168 572,95 613,79 590,154\",\"percent\":[[53.711,17.143],[55.859,9.694],[59.863,8.061],[57.617,15.714]],\"center\":[56.763,12.653],\"x\":53.711,\"y\":8.061,\"width\":6.152,\"height\":9.082}', '2026-11-08 02:08:53', '2026-11-08 02:08:53'),
(73, '6', 'Phase-3', 1350.00, 2700000.00, 'available', NULL, NULL, NULL, NULL, '{\"type\":\"polygon\",\"raw_points\":[[675,318],[646,228],[706,206],[735,296]],\"points_str\":\"675,318 646,228 706,206 735,296\",\"percent\":[[65.918,32.449],[63.086,23.265],[68.945,21.02],[71.777,30.204]],\"center\":[67.432,26.735],\"x\":63.086,\"y\":21.02,\"width\":8.691,\"height\":11.429}', '2026-11-08 02:08:53', '2026-11-08 02:08:53'),
(74, '5', 'Phase-3', 1350.00, 2700000.00, 'available', NULL, NULL, NULL, NULL, '{\"type\":\"polygon\",\"raw_points\":[[735,296],[706,206],[756,188],[785,278]],\"points_str\":\"735,296 706,206 756,188 785,278\",\"percent\":[[71.777,30.204],[68.945,21.02],[73.828,19.184],[76.66,28.367]],\"center\":[72.803,24.694],\"x\":68.945,\"y\":19.184,\"width\":7.715,\"height\":11.02}', '2026-11-08 02:08:53', '2026-11-08 02:08:53'),
(75, '4', 'Phase-3', 1350.00, 2700000.00, 'available', NULL, NULL, NULL, NULL, '{\"type\":\"polygon\",\"raw_points\":[[785,278],[756,188],[806,170],[835,260]],\"points_str\":\"785,278 756,188 806,170 835,260\",\"percent\":[[76.66,28.367],[73.828,19.184],[78.711,17.347],[81.543,26.531]],\"center\":[77.686,22.857],\"x\":73.828,\"y\":17.347,\"width\":7.715,\"height\":11.02}', '2026-11-08 02:08:53', '2026-11-08 02:08:53'),
(76, '3', 'Phase-3', 1350.00, 2700000.00, 'available', NULL, NULL, NULL, NULL, '{\"type\":\"polygon\",\"raw_points\":[[835,260],[806,170],[846,156],[875,246]],\"points_str\":\"835,260 806,170 846,156 875,246\",\"percent\":[[81.543,26.531],[78.711,17.347],[82.617,15.918],[85.449,25.102]],\"center\":[82.08,21.224],\"x\":78.711,\"y\":15.918,\"width\":6.738,\"height\":10.612}', '2026-11-08 02:08:54', '2026-11-08 02:08:54'),
(77, '2', 'Phase-3', 1100.00, 2200000.00, 'available', NULL, NULL, NULL, NULL, '{\"type\":\"polygon\",\"raw_points\":[[856,198],[842,142],[908,134],[922,190]],\"points_str\":\"856,198 842,142 908,134 922,190\",\"percent\":[[83.594,20.204],[82.227,14.49],[88.672,13.673],[90.039,19.388]],\"center\":[86.133,16.939],\"x\":82.227,\"y\":13.673,\"width\":7.813,\"height\":6.531}', '2026-11-08 02:08:54', '2026-11-08 02:08:54'),
(78, '1', 'Phase-3', 1100.00, 2200000.00, 'available', NULL, NULL, NULL, NULL, '{\"type\":\"polygon\",\"raw_points\":[[875,246],[856,198],[922,190],[941,238]],\"points_str\":\"875,246 856,198 922,190 941,238\",\"percent\":[[85.449,25.102],[83.594,20.204],[90.039,19.388],[91.895,24.286]],\"center\":[87.744,22.245],\"x\":83.594,\"y\":19.388,\"width\":8.301,\"height\":5.714}', '2026-11-08 02:08:54', '2026-11-08 02:08:54'),
(79, '67', 'Phase-3', 1800.00, 3600000.00, 'available', NULL, NULL, NULL, NULL, '{\"type\":\"polygon\",\"raw_points\":[[802,524],[762,408],[828,384],[868,504]],\"points_str\":\"802,524 762,408 828,384 868,504\",\"percent\":[[78.32,53.469],[74.414,41.633],[80.859,39.184],[84.766,51.429]],\"center\":[79.59,46.429],\"x\":74.414,\"y\":39.184,\"width\":10.352,\"height\":14.286}', '2026-11-08 02:08:54', '2026-11-08 02:08:54'),
(80, '68', 'Phase-3', 1950.00, 3900000.00, 'available', NULL, NULL, NULL, NULL, '{\"type\":\"polygon\",\"raw_points\":[[762,408],[720,284],[786,260],[828,384]],\"points_str\":\"762,408 720,284 786,260 828,384\",\"percent\":[[74.414,41.633],[70.313,28.98],[76.758,26.531],[80.859,39.184]],\"center\":[75.586,34.082],\"x\":70.313,\"y\":26.531,\"width\":10.547,\"height\":15.102}', '2026-11-08 02:08:54', '2026-11-08 02:08:54'),
(81, 'CS71', 'Phase-3', 1650.00, 3300000.00, 'available', NULL, NULL, NULL, NULL, '{\"type\":\"polygon\",\"raw_points\":[[868,504],[842,426],[946,404],[968,482]],\"points_str\":\"868,504 842,426 946,404 968,482\",\"percent\":[[84.766,51.429],[82.227,43.469],[92.383,41.224],[94.531,49.184]],\"center\":[88.477,46.327],\"x\":82.227,\"y\":41.224,\"width\":12.305,\"height\":10.204}', '2026-11-08 02:08:54', '2026-11-08 02:08:54'),
(82, 'CS70', 'Phase-3', 1650.00, 3300000.00, 'available', NULL, NULL, NULL, NULL, '{\"type\":\"polygon\",\"raw_points\":[[842,426],[814,348],[928,322],[946,404]],\"points_str\":\"842,426 814,348 928,322 946,404\",\"percent\":[[82.227,43.469],[79.492,35.51],[90.625,32.857],[92.383,41.224]],\"center\":[86.182,38.265],\"x\":79.492,\"y\":32.857,\"width\":12.891,\"height\":10.612}', '2026-11-08 02:08:54', '2026-11-08 02:08:54'),
(83, 'CS69', 'Phase-3', 1750.00, 3500000.00, 'available', NULL, NULL, NULL, NULL, '{\"type\":\"polygon\",\"raw_points\":[[814,348],[784,256],[915,238],[928,322]],\"points_str\":\"814,348 784,256 915,238 928,322\",\"percent\":[[79.492,35.51],[76.563,26.122],[89.355,24.286],[90.625,32.857]],\"center\":[84.009,29.694],\"x\":76.563,\"y\":24.286,\"width\":14.063,\"height\":11.224}', '2026-11-08 02:08:54', '2026-11-08 02:08:54');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('LnuuMBq7KKshT60tlpsmGYXO3iNKkhstjOOnDvwc', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiejN2MHBaQ1R1UDZuQmlCRXVCZDFIQkVCWkZOYjBqcjViU3pJT291diI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1795759558);

-- --------------------------------------------------------

--
-- Table structure for table `testimonials`
--

CREATE TABLE `testimonials` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `student_name` varchar(255) NOT NULL,
  `student_image` varchar(255) DEFAULT NULL,
  `designation` varchar(255) NOT NULL,
  `review` text NOT NULL,
  `rating` tinyint(3) UNSIGNED NOT NULL DEFAULT 5,
  `display_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `testimonials`
--

INSERT INTO `testimonials` (`id`, `student_name`, `student_image`, `designation`, `review`, `rating`, `display_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Aarav Patel', NULL, 'Cloud Solutions Architect • Amazon AWS', 'Chalkbyte completely transformed my career trajectory. The hands-on project labs and 1-on-1 mentor code reviews gave me the exact confidence I needed to land my dream role.', 5, 1, 1, '2026-11-08 02:08:52', '2026-11-08 02:08:52'),
(2, 'Elena Rostova', NULL, 'Full Stack Developer • FinTech Global', 'The curriculum is lightyears ahead of typical online courses. No fluff, just production-grade Laravel, React, and database architecture. Best educational investment I have ever made!', 5, 2, 1, '2026-11-08 02:08:52', '2026-11-08 02:08:52'),
(3, 'Marcus Vance', NULL, 'Lead Product Designer • Stripe Partner', 'What stands out about Chalkbyte is the student-first philosophy. The community is vibrant, mentors respond within minutes, and the progress tracking kept me disciplined.', 5, 3, 1, '2026-11-08 02:08:52', '2026-11-08 02:08:52'),
(4, 'Priya Sharma', NULL, 'Data Science Engineer • HealthTech AI', 'From non-technical background to working on production predictive models within 6 months. Chalkbyte structured the syllabus perfectly with zero cognitive overload.', 5, 4, 1, '2026-11-08 02:08:52', '2026-11-08 02:08:52'),
(5, 'David Kim', NULL, 'DevOps Engineer • CloudScale Systems', 'The live sandbox environments and automated code checks are brilliant. I could practice Kubernetes and CI/CD pipelines right in my browser without setting up expensive infra.', 5, 5, 1, '2026-11-08 02:08:52', '2026-11-08 02:08:52'),
(6, 'Sophia Martinez', NULL, 'Frontend Engineer • Creative Digital', 'The mentorship here is genuinely world-class. My instructor took the time to review my portfolio piece by piece before my interviews. Truly exceptional experience.', 5, 6, 1, '2026-11-08 02:08:52', '2026-11-08 02:08:52');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'admin',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `role`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Demo Admin', 'admin@example.com', 'admin', NULL, '$2y$12$XkKZS6F2VLaTmpF3zriw7.eKrqIByOnKgkwZyA.vVR2DG4E0D.eHu', NULL, '2026-11-08 02:08:49', '2026-11-08 12:44:29'),
(2, 'Chalkbyte Administrator', 'admin@chalkbyte.com', 'admin', NULL, '$2y$12$hndezcitijQogw2Iof3HMOs8GzilHxK2LG8EIL235bAXgCZrcAaDO', 'RWhEPYiArv5Mma0Zh4W8hc8XVEyzXmRNLH3iZCZtddBb0hU3UZY9AoGDj5QD', '2026-11-08 02:08:50', '2026-11-08 12:44:29');

-- --------------------------------------------------------

--
-- Table structure for table `vision_mission`
--

CREATE TABLE `vision_mission` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `badge_title` varchar(255) NOT NULL DEFAULT 'Our Driving Purpose',
  `heading` varchar(255) NOT NULL DEFAULT 'Transforming Education Through Accessibility & Excellence',
  `subheading` varchar(255) DEFAULT NULL,
  `vision_title` varchar(255) NOT NULL DEFAULT 'Our Vision',
  `vision_subtitle` varchar(255) DEFAULT NULL,
  `vision_description` text NOT NULL,
  `vision_image` varchar(255) DEFAULT NULL,
  `vision_points` text DEFAULT NULL,
  `mission_title` varchar(255) NOT NULL DEFAULT 'Our Mission',
  `mission_subtitle` varchar(255) DEFAULT NULL,
  `mission_description` text NOT NULL,
  `mission_image` varchar(255) DEFAULT NULL,
  `mission_points` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `vision_mission`
--

INSERT INTO `vision_mission` (`id`, `badge_title`, `heading`, `subheading`, `vision_title`, `vision_subtitle`, `vision_description`, `vision_image`, `vision_points`, `mission_title`, `mission_subtitle`, `mission_description`, `mission_image`, `mission_points`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'OUR CORE PILLARS', 'Driven by Vision. Powered by Our Mission.', 'Our foundational philosophy centers on bridging skill gaps and enabling transformative career opportunities for all.', 'Our Vision', 'Where we are guiding the future', 'To be the world’s most trusted and transformative educational platform, empowering every learner regardless of geography to unlock economic opportunity through high-impact skills.', 'images/vm_eye_icon_perfect.png', '[\"Global accessibility without geographic barriers\",\"Lifelong upskilling pathways\",\"Fostering diverse tech talent\"]', 'Our Mission', 'How we deliver value every day', 'To deliver rigorous, accessible, and outcome-oriented education by combining top-tier industry practitioners with cutting-edge learning technologies and compassionate student support.', 'images/vm_target_icon_perfect.png', '[\"Curriculum co-created with high-growth employers\",\"Zero-compromise instructional quality and practical rigor\",\"Guaranteed portfolio development with demonstrable code\"]', 1, '2026-11-08 02:08:52', '2026-11-08 12:44:29');

-- --------------------------------------------------------

--
-- Table structure for table `website_settings`
--

CREATE TABLE `website_settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `site_name` varchar(255) NOT NULL DEFAULT 'Chalkbyte',
  `tagline` varchar(255) DEFAULT 'Learn Smarter. Build Your Future.',
  `logo` varchar(255) DEFAULT NULL,
  `favicon` varchar(255) DEFAULT NULL,
  `primary_color` varchar(255) NOT NULL DEFAULT '#1456A0',
  `secondary_color` varchar(255) NOT NULL DEFAULT '#2475D5',
  `email` varchar(255) NOT NULL DEFAULT 'admissions@chalkbyte.com',
  `phone` varchar(255) NOT NULL DEFAULT '+1 (800) 242-5529',
  `address` varchar(255) NOT NULL DEFAULT '750 Tech Boulevard, Suite 500, Innovation District, CA 94043',
  `map_iframe` text DEFAULT NULL,
  `facebook_url` varchar(255) DEFAULT NULL,
  `twitter_url` varchar(255) DEFAULT NULL,
  `linkedin_url` varchar(255) DEFAULT NULL,
  `instagram_url` varchar(255) DEFAULT NULL,
  `youtube_url` varchar(255) DEFAULT NULL,
  `footer_text` text DEFAULT NULL,
  `meta_title` varchar(255) NOT NULL DEFAULT 'Chalkbyte - Modern Learning Management System',
  `meta_description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `website_settings`
--

INSERT INTO `website_settings` (`id`, `site_name`, `tagline`, `logo`, `favicon`, `primary_color`, `secondary_color`, `email`, `phone`, `address`, `map_iframe`, `facebook_url`, `twitter_url`, `linkedin_url`, `instagram_url`, `youtube_url`, `footer_text`, `meta_title`, `meta_description`, `created_at`, `updated_at`) VALUES
(1, 'Chalkbyte', 'Learn Smarter. Build Your Future.', NULL, NULL, '#0866F5', '#1479FF', 'info@chalkbyte.tech', '+1 (800) 242-5529', '2nd floor morey sadan, opp. Bajaj KTM showroom, Nagpur, Maharashtra 440001', NULL, 'https://facebook.com/chalkbyte', 'https://x.com/chalkbyte', 'https://linkedin.com/company/chalkbyte', 'https://instagram.com/chalkbyte_edu', 'https://youtube.com/@chalkbyte', 'Empowering learners with industry-focused education, practical skills, and career-transforming opportunities.', 'Chalkbyte | Learn Smarter. Build Your Future.', 'Join Chalkbyte and develop industry-ready skills with expert mentors, practical projects, flexible learning, and career-focused education.', '2026-11-08 02:08:51', '2026-11-11 02:20:35');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `about_sections`
--
ALTER TABLE `about_sections`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `contact_enquiries`
--
ALTER TABLE `contact_enquiries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `contact_enquiries_is_read_status_index` (`is_read`,`status`),
  ADD KEY `contact_enquiries_created_at_index` (`created_at`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `faqs`
--
ALTER TABLE `faqs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `features`
--
ALTER TABLE `features`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hero_banners`
--
ALTER TABLE `hero_banners`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `plots`
--
ALTER TABLE `plots`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `plots_plot_no_unique` (`plot_no`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `testimonials`
--
ALTER TABLE `testimonials`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `vision_mission`
--
ALTER TABLE `vision_mission`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `website_settings`
--
ALTER TABLE `website_settings`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `about_sections`
--
ALTER TABLE `about_sections`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `contact_enquiries`
--
ALTER TABLE `contact_enquiries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `faqs`
--
ALTER TABLE `faqs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `features`
--
ALTER TABLE `features`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `hero_banners`
--
ALTER TABLE `hero_banners`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `plots`
--
ALTER TABLE `plots`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=84;

--
-- AUTO_INCREMENT for table `testimonials`
--
ALTER TABLE `testimonials`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `vision_mission`
--
ALTER TABLE `vision_mission`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `website_settings`
--
ALTER TABLE `website_settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
