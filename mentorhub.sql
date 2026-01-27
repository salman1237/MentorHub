SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `mentorhub`
--

-- --------------------------------------------------------

--
-- Table structure for table `activities`
--

CREATE TABLE `activities` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `details` text NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `display_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `activities`
--

INSERT INTO `activities` (`id`, `title`, `image_path`, `details`, `is_active`, `display_order`, `created_at`, `updated_at`) VALUES
(1, 'Coding Workshop', NULL, 'Learn modern web development with hands-on coding sessions and expert guidance.', 1, 0, '2025-12-26 11:51:06', '2025-12-26 11:51:06'),
(2, 'Career Counseling', NULL, 'Get personalized career advice and guidance from industry professionals.', 1, 1, '2025-12-26 11:51:06', '2025-12-26 11:51:06');

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `company` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `status` enum('pending','confirmed','completed','cancelled') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`id`, `name`, `email`, `phone`, `company`, `message`, `status`, `created_at`, `updated_at`) VALUES
(1, 'salman ahmed', 'salmanahmed382.jubair@gmail.com', '01879246551', 'Skoder Technologies', 'hello please help me', 'confirmed', '2025-12-26 10:08:07', '2025-12-26 10:13:46'),
(2, 'Test User', 'test@example.com', '+1234567890', 'Test Company Inc', 'This is a test appointment to verify email functionality.', 'pending', '2025-12-26 10:17:01', '2025-12-26 10:17:01'),
(3, 'Gmail Test User', 'salmanaahmed382.jubair@gmail.com', '+8801234567890', 'MentorHub Testing Inc', 'Testing Gmail SMTP integration - this email should arrive in my inbox!', 'pending', '2025-12-26 10:29:46', '2025-12-26 10:29:46'),
(4, 'Gmail Test User', 'salmanaahmed382.jubair@gmail.com', '+8801234567890', 'MentorHub Testing Inc', 'Testing Gmail SMTP integration - this email should arrive in my inbox!', 'pending', '2025-12-26 10:30:27', '2025-12-26 10:30:27'),
(5, 'salman ahmed', '20213654538salman@juniv.edu', '01879246551', 'Skoder Technologies', 'Test Email', 'pending', '2025-12-26 10:34:15', '2025-12-26 10:34:15'),
(6, 'salman ahmed', 'salman.zubair385@gmail.com', '01879246551', 'Skoder Technologies', 'hiiiiii', 'pending', '2025-12-26 10:37:11', '2025-12-26 10:37:11'),
(7, 'Email Fix Test', 'salmanahmed382.jubair@gmail.com', '+8801700000000', 'Final Test Inc', 'Testing after fixing email misspelling - this should work now!', 'confirmed', '2025-12-26 10:45:09', '2025-12-26 10:51:54'),
(8, 'salman ahmed', 'salman.zubair385@gmail.com', '01879246551', 'Skoder Technologies', 'hlwwwwww', 'completed', '2025-12-26 10:45:19', '2025-12-26 10:53:29'),
(9, 'alfee', 'contact@brandtiq.com', '01879246551', 'Skoder Technologies', 'Test email sent', 'confirmed', '2025-12-26 11:16:44', '2025-12-26 11:20:35');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('laravel-cache-admin@portfolio.com|127.0.0.1', 'i:3;', 1766764982),
('laravel-cache-admin@portfolio.com|127.0.0.1:timer', 'i:1766764982;', 1766764982);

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
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `event_date` datetime NOT NULL,
  `venue` varchar(255) NOT NULL,
  `details` text NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `display_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `events`
--

INSERT INTO `events` (`id`, `title`, `image_path`, `event_date`, `venue`, `details`, `is_active`, `display_order`, `created_at`, `updated_at`) VALUES
(1, 'Tech Conference 2025', NULL, '2025-01-15 10:00:00', 'City Convention Center', 'Join us for an exciting technology conference featuring industry leaders and innovative startups.', 1, 0, '2025-12-26 11:51:06', '2025-12-26 11:51:06'),
(2, 'Startup Meetup', NULL, '2025-01-20 18:00:00', 'Innovation Hub', 'Network with fellow entrepreneurs and learn from successful startup founders.', 1, 1, '2025-12-26 11:51:06', '2025-12-26 11:51:06');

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
-- Table structure for table `mentors`
--

CREATE TABLE `mentors` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `designation` varchar(255) NOT NULL,
  `company` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `display_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `mentors`
--

INSERT INTO `mentors` (`id`, `name`, `designation`, `company`, `description`, `image_path`, `display_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'KM Abir', 'Senior Product Manager', 'Skoder Technologies', 'Experienced product manager with 10+ years in tech startups and Fortune 500 companies. Specialized in product strategy, user research, and agile development.', 'mentors/Jc80ueC1HSTYEbZ6dNUqFthfxmU5Uhn83bIdyEsc.jpg', 1, 1, '2025-12-26 09:48:28', '2025-12-26 10:06:01'),
(2, 'Sarah Johnson', 'Lead Software Engineer', 'Microsoft', 'Full-stack developer passionate about clean code and mentoring. Expert in React, Node.js, and cloud architecture.', NULL, 2, 1, '2025-12-26 09:48:28', '2025-12-26 09:48:28'),
(3, 'Michael Chen', 'Startup Founder & CEO', 'TechVenture Inc', 'Serial entrepreneur with 3 successful exits. Helps aspiring founders build and scale their startups.', NULL, 3, 1, '2025-12-26 09:48:28', '2025-12-26 09:48:28'),
(4, 'Emily Davis', 'UX Design Director', 'Apple', 'Award-winning designer focused on creating intuitive and beautiful user experiences. Mentor in design thinking and user research.', NULL, 4, 1, '2025-12-26 09:48:28', '2025-12-26 09:48:28');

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
(4, '2025_12_26_153736_create_mentors_table', 1),
(5, '2025_12_26_153740_create_appointments_table', 1),
(6, '2025_12_26_153743_create_page_contents_table', 1),
(7, '2025_12_26_153750_add_is_admin_to_users_table', 1),
(8, '2025_12_26_174256_create_events_table', 2),
(9, '2025_12_26_174257_create_activities_table', 2),
(10, '2025_12_26_174258_create_news_table', 2),
(11, '2025_12_26_181548_create_services_table', 3);

-- --------------------------------------------------------

--
-- Table structure for table `news`
--

CREATE TABLE `news` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `details` text NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `display_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `news`
--

INSERT INTO `news` (`id`, `title`, `image_path`, `details`, `is_active`, `display_order`, `created_at`, `updated_at`) VALUES
(1, 'New Partnership Announced', NULL, 'MentorHub has partnered with leading tech companies to provide more opportunities for our members.', 1, 0, '2025-12-26 11:51:06', '2025-12-26 11:51:06'),
(2, 'Platform Updates', NULL, 'We have launched new features including Events, Activities, and News sections for better engagement.', 1, 1, '2025-12-26 11:51:06', '2025-12-26 11:51:06');

-- --------------------------------------------------------

--
-- Table structure for table `page_contents`
--

CREATE TABLE `page_contents` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `section_key` varchar(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `page_contents`
--

INSERT INTO `page_contents` (`id`, `section_key`, `title`, `content`, `created_at`, `updated_at`) VALUES
(1, 'hero', 'Find Your Perfect Mentor', 'Connect with industry experts who can guide you on your professional journey. Get personalized mentorship from leaders at top companies.', '2025-12-26 09:48:28', '2025-12-26 09:48:28'),
(2, 'services', 'Our Services', 'We offer one-on-one mentorship sessions, group workshops, career coaching, and startup consultation. Our mentors are carefully selected professionals with proven track records in their fields.', '2025-12-26 09:48:28', '2025-12-26 09:48:28'),
(3, 'about', 'About MentorHub', 'MentorHub is a premier platform connecting aspiring professionals and entrepreneurs with experienced mentors from leading companies. We believe in the power of mentorship to transform careers and build successful businesses.', '2025-12-26 09:48:28', '2025-12-26 09:48:28'),
(4, 'contact', 'Book Your Appointment', 'Ready to start your mentorship journey? Book an appointment with one of our expert mentors today. Fill out the form below and we\'ll get back to you within 24 hours.', '2025-12-26 09:48:28', '2025-12-26 09:48:28');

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
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `description` text NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `display_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `title`, `icon`, `description`, `is_active`, `display_order`, `created_at`, `updated_at`) VALUES
(1, '1-on-1 Mentorship', '🎯', 'Personalized guidance from industry experts', 1, 0, '2025-12-26 12:18:32', '2025-12-26 12:18:32'),
(2, 'Career Coaching', '💼', 'Navigate your career path with confidence', 1, 1, '2025-12-26 12:18:32', '2025-12-26 12:18:32'),
(3, 'Startup Consultation', '🚀', 'Build and scale your startup successfully', 1, 2, '2025-12-26 12:18:32', '2025-12-26 12:18:32'),
(4, 'Workshops', '📚', 'Group learning sessions on trending topics', 1, 3, '2025-12-26 12:18:32', '2025-12-26 12:18:32');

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
('4POEkg432gRCWx4mHv20dB1NcgA0igQJs3zozQrr', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTo2OntzOjY6Il90b2tlbiI7czo0MDoiaXoxV05GYVJLTWVCVWlCS0JPcGdVM1NXWlVNOEJKbVdmamFYcmxGUyI7czozOiJ1cmwiO2E6MDp7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjQzOiJodHRwOi8vMTI3LjAuMC4xOjgwMDAvYWRtaW4vc2VydmljZXMvY3JlYXRlIjtzOjU6InJvdXRlIjtzOjIxOiJhZG1pbi5zZXJ2aWNlcy5jcmVhdGUiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO3M6NDoiYXV0aCI7YToxOntzOjIxOiJwYXNzd29yZF9jb25maXJtZWRfYXQiO2k6MTc2Njg1NDU4OTt9fQ==', 1766854591);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `is_admin` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `is_admin`) VALUES
(1, 'Admin', 'admin@mentorhub.com', NULL, '$2y$12$fOMmNYIl6SEBYyAwt4p8He3mbd7wfxH2RvnGu8.ugHE9IzetvCeuu', 'Y9rb0xvcqV1NghTKW5wMjU15wOib7jG1wKX0McPTTHqNWBh2YyfeDDigG8bJ', '2025-12-26 09:48:28', '2025-12-26 09:48:28', 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activities`
--
ALTER TABLE `activities`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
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
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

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
-- Indexes for table `mentors`
--
ALTER TABLE `mentors`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `news`
--
ALTER TABLE `news`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `page_contents`
--
ALTER TABLE `page_contents`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `page_contents_section_key_unique` (`section_key`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activities`
--
ALTER TABLE `activities`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `mentors`
--
ALTER TABLE `mentors`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `news`
--
ALTER TABLE `news`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `page_contents`
--
ALTER TABLE `page_contents`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
