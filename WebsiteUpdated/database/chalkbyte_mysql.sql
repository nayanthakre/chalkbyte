-- =======================================================
-- CHALKBYTE LEARNING MANAGEMENT SYSTEM (LMS)
-- Full MySQL 8 Database Schema & Initial Seed Data
-- =======================================================

SET FOREIGN_KEY_CHECKS = 0;

-- --------------------------------------------------------
-- Table structure for table `users`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL UNIQUE,
  `role` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'admin',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `website_settings`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `website_settings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `site_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Chalkbyte',
  `tagline` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT 'Learn Smarter. Build Your Future.',
  `logo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `favicon` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `primary_color` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '#1456A0',
  `secondary_color` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '#2475D5',
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'admissions@chalkbyte.com',
  `phone` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '+1 (800) 242-5529',
  `address` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '750 Tech Boulevard, Suite 500, Innovation District, CA 94043',
  `map_iframe` text COLLATE utf8mb4_unicode_ci,
  `facebook_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT 'https://facebook.com/chalkbyte',
  `twitter_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT 'https://x.com/chalkbyte',
  `linkedin_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT 'https://linkedin.com/company/chalkbyte',
  `instagram_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT 'https://instagram.com/chalkbyte_edu',
  `youtube_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT 'https://youtube.com/@chalkbyte',
  `footer_text` text COLLATE utf8mb4_unicode_ci,
  `meta_title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Chalkbyte | Learn Smarter. Build Your Future.',
  `meta_description` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `hero_banners`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `hero_banners` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `badge_text` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'NEXT-GEN LEARNING PLATFORM',
  `heading` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Learn Smarter. Build Your Future.',
  `subheading` text COLLATE utf8mb4_unicode_ci,
  `description` text COLLATE utf8mb4_unicode_ci,
  `primary_btn_text` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Get Started',
  `primary_btn_url` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '#contact',
  `secondary_btn_text` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Explore More',
  `secondary_btn_url` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '#why-us',
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `stat_badge_1_value` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '15,000+',
  `stat_badge_1_label` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Active Learners',
  `stat_badge_2_value` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '4.9 / 5.0',
  `stat_badge_2_label` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Student Rating',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `about_sections`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `about_sections` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `badge_title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ABOUT CHALKBYTE',
  `heading` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Pioneering Modern Learning Designed for Practical Mastery',
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `secondary_description` text COLLATE utf8mb4_unicode_ci,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `stat_1_number` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '15,000+',
  `stat_1_label` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Graduated Students',
  `stat_2_number` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '250+',
  `stat_2_label` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Industry Courses',
  `stat_3_number` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '98%',
  `stat_3_label` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Employment Rate',
  `stat_4_number` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '50,000+',
  `stat_4_label` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Guided Hours',
  `highlights` text COLLATE utf8mb4_unicode_ci,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `features`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `features` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `icon` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'bi-cpu',
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `display_order` int NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `vision_mission`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `vision_mission` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `badge_title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'OUR CORE PILLARS',
  `heading` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Driven by Vision. Powered by Our Mission.',
  `vision_title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Our Vision',
  `vision_description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `vision_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `vision_points` text COLLATE utf8mb4_unicode_ci,
  `mission_title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Our Mission',
  `mission_description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `mission_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mission_points` text COLLATE utf8mb4_unicode_ci,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `testimonials`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `testimonials` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `student_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `student_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `designation` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `review` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `rating` tinyint unsigned NOT NULL DEFAULT '5',
  `display_order` int NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `faqs`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `faqs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `question` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `answer` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT 'General',
  `display_order` int NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `contact_enquiries`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `contact_enquiries` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subject` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'new',
  `is_read` tinyint(1) NOT NULL DEFAULT '0',
  `admin_notes` text COLLATE utf8mb4_unicode_ci,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `contact_enquiries_is_read_status_index` (`is_read`,`status`),
  KEY `contact_enquiries_created_at_index` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- SEED DATA
-- --------------------------------------------------------

-- Insert Admin User (password is 'password123')
INSERT INTO `users` (`id`, `name`, `email`, `role`, `password`, `created_at`, `updated_at`)
VALUES
(1, 'Chalkbyte Administrator', 'admin@chalkbyte.com', 'admin', '$2y$12$NqBfWqMvP3sKz8fXwMhTfuQ24q7aB0iM6L/J24wTqO1xW8rG3QpWe', NOW(), NOW())
ON DUPLICATE KEY UPDATE `name`=VALUES(`name`);

-- Insert Settings
INSERT INTO `website_settings` (`id`, `site_name`, `tagline`, `primary_color`, `secondary_color`, `email`, `phone`, `address`, `map_iframe`, `facebook_url`, `twitter_url`, `linkedin_url`, `instagram_url`, `youtube_url`, `footer_text`, `meta_title`, `meta_description`, `created_at`, `updated_at`)
VALUES
(1, 'Chalkbyte', 'Learn Smarter. Build Your Future.', '#1456A0', '#2475D5', 'admissions@chalkbyte.com', '+1 (800) 242-5529', '750 Tech Boulevard, Suite 500, Innovation District, CA 94043', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3168.639304193589!2d-122.08624618469227!3d37.42199997982521!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x808fb7495bec0189%3A0x77c2299d6d37a85!2sMountain%20View%2C%20CA!5e0!3m2!1sen!2sus!4v1680000000000!5m2!1sen!2sus', 'https://facebook.com/chalkbyte', 'https://x.com/chalkbyte', 'https://linkedin.com/company/chalkbyte', 'https://instagram.com/chalkbyte_edu', 'https://youtube.com/@chalkbyte', 'Chalkbyte is a premier cloud-first Learning Management System designed to bridge the gap between academic concepts and real-world technology careers. Empowering learners and institutions worldwide.', 'Chalkbyte | Learn Smarter. Build Your Future.', 'Transform your future with Chalkbyte. Discover career-aligned courses, industry mentors, interactive coding environments, and globally recognized certificates.', NOW(), NOW())
ON DUPLICATE KEY UPDATE `site_name`=VALUES(`site_name`);

-- Insert Hero
INSERT INTO `hero_banners` (`id`, `badge_text`, `heading`, `subheading`, `description`, `primary_btn_text`, `primary_btn_url`, `secondary_btn_text`, `secondary_btn_url`, `stat_badge_1_value`, `stat_badge_1_label`, `stat_badge_2_value`, `stat_badge_2_label`, `is_active`, `created_at`, `updated_at`)
VALUES
(1, 'NEXT-GEN LEARNING PLATFORM', 'Learn Smarter. Build Your Future.', 'Master in-demand tech, business, and creative skills through immersive curriculum, real-time mentorship, and industry-accredited certifications.', 'Join over 15,000 ambitious learners elevating their career trajectory. Gain hands-on project experience with personalized guidance from senior engineers and domain leaders.', 'Get Started', '#contact', 'Explore More', '#why-us', '15,000+', 'Active Learners', '4.9 / 5.0', 'Student Satisfaction', 1, NOW(), NOW())
ON DUPLICATE KEY UPDATE `heading`=VALUES(`heading`);

-- Insert About
INSERT INTO `about_sections` (`id`, `badge_title`, `heading`, `description`, `secondary_description`, `stat_1_number`, `stat_1_label`, `stat_2_number`, `stat_2_label`, `stat_3_number`, `stat_3_label`, `stat_4_number`, `stat_4_label`, `highlights`, `is_active`, `created_at`, `updated_at`)
VALUES
(1, 'ABOUT CHALKBYTE', 'Pioneering Modern Learning Designed for Practical Mastery', 'Founded with the mission to democratize elite technical and vocational education, Chalkbyte unites world-class curriculum designers, active industry practitioners, and AI-assisted pedagogy into one unified learning ecosystem.', 'We believe true education happens when theory meets real-world application. Every Chalkbyte course integrates production-grade code repositories, live sandbox laboratories, collaborative group cohorts, and 1-on-1 portfolio reviews.', '15,000+', 'Graduated Students', '250+', 'Industry Courses', '98%', 'Employment Rate', '50,000+', 'Guided Hours', '["Accredited certifications verified by top tech employers","Direct 1-on-1 code reviews and architectural mentorship","Lifetime access to continuously updated project repositories","Active alumni community across Fortune 500 tech firms"]', 1, NOW(), NOW())
ON DUPLICATE KEY UPDATE `heading`=VALUES(`heading`);

-- Insert Features
INSERT INTO `features` (`id`, `title`, `icon`, `description`, `display_order`, `is_active`, `created_at`, `updated_at`)
VALUES
(1, 'Smart Learning Experience', 'bi-cpu', 'Adaptive learning paths calibrated to your pace with AI-powered personalized quizzes, instant syntax feedback, and diagnostic milestones.', 1, 1, NOW(), NOW()),
(2, 'Expert Educators', 'bi-person-badge', 'Learn directly from senior engineers, data architects, and design directors at market-leading technology companies.', 2, 1, NOW(), NOW()),
(3, 'Quality Learning Resources', 'bi-journal-bookmark', 'Comprehensive code snippets, high-resolution video modules, downloadable architecture blueprints, and production starter kits.', 3, 1, NOW(), NOW()),
(4, 'Student-Centric Approach', 'bi-heart-pulse', 'Dedicated student success advisors, live office hours, mental wellness support, and asynchronous Q&A forums with 15-minute response SLAs.', 4, 1, NOW(), NOW()),
(5, 'Flexible Learning', 'bi-clock-history', 'Study on your schedule with seamless cloud sync across mobile, tablet, and desktop. Learn anytime, anywhere without interrupting your work.', 5, 1, NOW(), NOW()),
(6, 'Progress Tracking', 'bi-graph-up-arrow', 'Real-time skill matrix analytics, milestone badges, velocity charts, and automated portfolio generation to showcase to employers.', 6, 1, NOW(), NOW())
ON DUPLICATE KEY UPDATE `title`=VALUES(`title`);

-- Insert Vision & Mission
INSERT INTO `vision_mission` (`id`, `badge_title`, `heading`, `vision_title`, `vision_description`, `vision_points`, `mission_title`, `mission_description`, `mission_points`, `is_active`, `created_at`, `updated_at`)
VALUES
(1, 'OUR CORE PILLARS', 'Driven by Vision. Powered by Our Mission.', 'Our Vision', 'To be the world’s most trusted and transformative educational platform, empowering every learner regardless of geography to unlock economic opportunity through high-impact skills.', '["Global accessibility without geographic or financial friction","Lifelong upskilling pathways for continuous career agility","Fostering diverse tech talent and inclusive learning cohorts"]', 'Our Mission', 'To deliver rigorous, accessible, and outcome-oriented education by combining top-tier industry practitioners with cutting-edge learning technologies and compassionate student support.', '["Curriculum co-created with high-growth employers","Zero-compromise instructional quality and practical rigor","Guaranteed portfolio development with demonstrable code"]', 1, NOW(), NOW())
ON DUPLICATE KEY UPDATE `heading`=VALUES(`heading`);

-- Insert Testimonials
INSERT INTO `testimonials` (`id`, `student_name`, `student_image`, `designation`, `review`, `rating`, `display_order`, `is_active`, `created_at`, `updated_at`)
VALUES
(1, 'Aarav Patel', NULL, 'Cloud Solutions Architect • Amazon AWS', 'Chalkbyte completely transformed my career trajectory. The hands-on project labs and 1-on-1 mentor code reviews gave me the exact confidence I needed to land my dream role.', 5, 1, 1, NOW(), NOW()),
(2, 'Elena Rostova', NULL, 'Full Stack Developer • FinTech Global', 'The curriculum is lightyears ahead of typical online courses. No fluff, just production-grade Laravel, React, and database architecture. Best educational investment I have ever made!', 5, 2, 1, NOW(), NOW()),
(3, 'Marcus Vance', NULL, 'Lead Product Designer • Stripe Partner', 'What stands out about Chalkbyte is the student-first philosophy. The community is vibrant, mentors respond within minutes, and the progress tracking kept me disciplined.', 5, 3, 1, NOW(), NOW()),
(4, 'Priya Sharma', NULL, 'Data Science Engineer • HealthTech AI', 'From non-technical background to working on production predictive models within 6 months. Chalkbyte structured the syllabus perfectly with zero cognitive overload.', 5, 4, 1, NOW(), NOW()),
(5, 'David Kim', NULL, 'DevOps Engineer • CloudScale Systems', 'The live sandbox environments and automated code checks are brilliant. I could practice Kubernetes and CI/CD pipelines right in my browser without setting up expensive infra.', 5, 5, 1, NOW(), NOW()),
(6, 'Sophia Martinez', NULL, 'Frontend Engineer • Creative Digital', 'The mentorship here is genuinely world-class. My instructor took the time to review my portfolio piece by piece before my interviews. Truly exceptional experience.', 5, 6, 1, NOW(), NOW())
ON DUPLICATE KEY UPDATE `student_name`=VALUES(`student_name`);

-- Insert FAQs
INSERT INTO `faqs` (`id`, `question`, `answer`, `category`, `display_order`, `is_active`, `created_at`, `updated_at`)
VALUES
(1, 'How does the Chalkbyte learning model work?', 'Chalkbyte delivers a hybrid model combining self-paced video modules, interactive cloud-based labs, weekly live mentor sessions, and capstone team projects. You learn at your own pace with continuous guidance from senior industry practitioners.', 'General', 1, 1, NOW(), NOW()),
(2, 'Do I receive a verified certificate upon course completion?', 'Yes! Upon passing all module assessments and successfully submitting your reviewed capstone project, you receive a cryptographically verified digital certificate that can be embedded directly onto LinkedIn or verified by employers.', 'Certificates', 2, 1, NOW(), NOW()),
(3, 'Can I access course materials while working a full-time job?', 'Absolutely. Over 65% of Chalkbyte students balance full-time employment. All live sessions are recorded and archived with transcripts, and our project submission deadlines accommodate working professionals with flexible milestone buffers.', 'Schedule', 3, 1, NOW(), NOW()),
(4, 'What prerequisites are required before enrolling?', 'Our foundational tracks require zero prior programming or design experience. For intermediate and advanced cohorts, recommended prerequisites are listed clearly on each syllabus page, alongside complimentary primer lessons.', 'Admissions', 4, 1, NOW(), NOW()),
(5, 'What kind of mentor support is included?', 'Students receive direct access to industry mentors through weekly 1-on-1 code reviews, weekly group office hours, and our 24/7 student community Discord/Slack channels with dedicated teaching assistants.', 'Mentorship', 5, 1, NOW(), NOW()),
(6, 'What is the refund and cancellation policy?', 'We offer a 100% no-questions-asked money-back guarantee within the first 14 days of cohort enrollment. If you feel Chalkbyte is not the right fit for your career goals, simply reach out to support for a prompt refund.', 'Billing', 6, 1, NOW(), NOW())
ON DUPLICATE KEY UPDATE `question`=VALUES(`question`);

SET FOREIGN_KEY_CHECKS = 1;

