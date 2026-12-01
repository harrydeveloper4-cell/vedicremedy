-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jan 14, 2026 at 04:05 PM
-- Server version: 11.4.9-MariaDB-cll-lve-log
-- PHP Version: 8.3.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `stagycpj_vedic_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `name`, `email`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'admin@example.com', '$2y$10$CQ/Nt2s8AHjTMqQBdtP4ru2IqoquzdBZqPTB4BFXHaePGHwC8LzlK', 'HPN5hrH29sbART74YaqlesL0MzjjuBd9v0yoqfbBtyLUVDiZh09AjKc0df2w', '2025-02-25 13:54:20', '2025-02-25 13:54:20');

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `service_id` bigint(20) UNSIGNED NOT NULL,
  `first_name` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `city` varchar(255) DEFAULT NULL,
  `state` varchar(255) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `price` decimal(8,2) NOT NULL,
  `service_type` varchar(255) NOT NULL DEFAULT 'Not Selected',
  `date` date NOT NULL,
  `time_slot` varchar(255) NOT NULL,
  `time` varchar(255) DEFAULT NULL,
  `status` enum('pending','approved','cancelled','assigned') NOT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `payment_status` enum('unpaid','paid') NOT NULL DEFAULT 'unpaid',
  `paid_date` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `user_id`, `service_id`, `first_name`, `last_name`, `email`, `phone`, `city`, `state`, `message`, `price`, `service_type`, `date`, `time_slot`, `time`, `status`, `image_path`, `payment_status`, `paid_date`, `created_at`, `updated_at`, `is_read`) VALUES
(101, 48, 9, 'madison', 'black', 'madisonblake198@gmail.com', '09073767770', 'Newyork', 'NY', 'This is test', 0.00, 'Private meeting', '2025-08-01', '2025-08-01 12:45 PM', NULL, 'approved', NULL, 'paid', NULL, '2025-08-01 16:41:54', '2025-08-01 16:43:51', 1),
(102, 48, 9, 'madison', 'Black', 'madisonblake198@gmail.com', '09073767770', 'Newyork', 'NY', 'This is message', 0.00, 'Private meeting', '2025-08-01', '2025-08-01 1:30 PM', NULL, 'approved', NULL, 'paid', NULL, '2025-08-01 17:27:59', '2025-08-01 17:29:00', 0),
(103, 49, 4, 'Ozzie', 'elie', 'stephenjakes@gmail.com', '+914525878546', 'Brookylin', 'newyork', NULL, 199.99, 'Private meeting', '2025-09-20', '2025-09-20 12:00 PM', NULL, 'approved', NULL, 'paid', NULL, '2025-09-20 19:02:06', '2025-09-20 19:09:08', 1),
(105, 49, 6, 'Abby', 'Akinleye', 'stephenjakes@gmail.com', '+914525878546', 'Ladera Ranch', 'California', NULL, 199.99, 'Private meeting', '2025-09-20', '2025-09-20 12:45 PM', NULL, 'assigned', NULL, 'paid', NULL, '2025-09-20 19:35:37', '2025-10-02 23:49:17', 1),
(106, 61, 5, 'Tina', 'Simpson', 'rayyan@gmail.com', '+1 (316) 986-9329', 'Nihil id nihil offic', 'Ea mollitia in ea er', 'Modi et facilis simi', 0.00, 'Private meeting', '2025-11-06', '2025-11-13 12:15 PM', NULL, 'approved', NULL, 'paid', NULL, '2025-11-06 16:28:06', '2025-11-06 16:31:08', 1),
(108, 62, 4, 'Jeff', 'Williams', 'jeff.williams@americanwebtronics.com', '99999999999', 'Albany', 'NYC', NULL, 0.00, 'Private meeting', '2025-11-06', '2025-11-06 4:00 PM', NULL, 'approved', NULL, 'paid', NULL, '2025-11-06 21:26:44', '2025-11-06 21:27:41', 1),
(109, 49, 4, 'Ryan', 'Scott', 'stephenjakes@gmail.com', '+914525878546', 'Albany', 'NYC', NULL, 99.99, 'Private meeting', '2025-11-06', '2025-11-06 4:45 PM', NULL, 'approved', NULL, 'paid', NULL, '2025-11-06 21:46:36', '2025-11-06 22:02:33', 1),
(111, 49, 4, 'Ryan', 'Scott', 'stephenjakes@gmail.com', '+914525878546', 'Albany', 'NEWYORK', 'test', 99.99, 'Private meeting', '2025-11-21', '2025-11-22, 03:45:00', NULL, 'approved', NULL, 'paid', NULL, '2025-11-21 21:58:05', '2025-11-21 22:13:53', 1),
(112, 65, 9, 'Anda', 'Joe', 'andajoe@gmail.com', '17694033426', 'Caliornia', 'Texas', 'This is free video call', 0.00, 'Private meeting', '2025-12-05', '2025-12-11, 10:45:00', NULL, 'pending', NULL, 'paid', NULL, '2025-12-05 15:29:58', '2025-12-05 15:30:05', 1),
(113, 49, 7, 'Xena', 'Warren', 'stephenjakes@gmail.com', '+914525878546', 'Sint amet omnis ut', 'Ut ipsa impedit to', 'Sint sint quia et et', 199.99, 'Private meeting', '2025-12-19', '2025-12-25, 20:30:00', NULL, 'pending', 'uploads/services/1766171778_hollingsworth-4051.jpg', 'paid', NULL, '2025-12-19 14:16:24', '2025-12-23 02:38:26', 1),
(114, 49, 7, 'Stephen', 'jakes', 'stephenjakes@gmail.com', '+914525878546', 'Est aspernatur ut ve', 'Quibusdam duis bland', 'Proident rerum est', 299.99, 'Private meeting', '2025-12-19', '2025-12-26, 19:45:00', NULL, 'pending', 'uploads/services/1766172203_flora.png', 'paid', NULL, '2025-12-19 14:23:45', '2025-12-23 02:38:26', 1);

-- --------------------------------------------------------

--
-- Table structure for table `booking_assigns`
--

CREATE TABLE `booking_assigns` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `booking_id` bigint(20) UNSIGNED NOT NULL,
  `professional_id` bigint(20) UNSIGNED NOT NULL,
  `status` enum('pending','accepted','rejected') NOT NULL DEFAULT 'pending',
  `meeting_link` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `email_sent` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `booking_assigns`
--

INSERT INTO `booking_assigns` (`id`, `booking_id`, `professional_id`, `status`, `meeting_link`, `created_at`, `updated_at`, `is_read`, `email_sent`) VALUES
(54, 103, 11, 'accepted', 'https://meet.jit.si/Meeting-a801529e-3e4f-43c5-9514-9d0b9a2a9214', '2025-09-20 19:04:43', '2025-09-20 19:09:08', 1, 1),
(56, 106, 11, 'accepted', 'https://meet.jit.si/Meeting-1c3b5c34-e072-4ef8-bebc-60fe7740303e', '2025-11-06 16:30:04', '2025-11-13 12:30:02', 1, 1),
(58, 108, 11, 'accepted', 'https://meet.jit.si/Meeting-74392cc4-e643-4c61-9a21-9aeceb03d434', '2025-11-06 21:27:15', '2025-11-06 21:28:02', 1, 1),
(59, 109, 11, 'accepted', 'https://meet.jit.si/Meeting-0588be60-67c5-40e5-af27-b72446cb0e48', '2025-11-06 21:49:13', '2025-11-06 22:02:20', 1, 1),
(60, 111, 11, 'accepted', 'https://meet.jit.si/Meeting-2be5e72e-925d-4bb0-acde-18f52720439f', '2025-11-21 22:00:41', '2025-11-22 04:00:03', 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contacts`
--

INSERT INTO `contacts` (`id`, `name`, `email`, `phone`, `message`, `created_at`, `updated_at`) VALUES
(1, 'Zia Good', 'nikyxina@mailinator.com', '+1 (807) 904-3366', 'Ut saepe qui quis do', '2025-05-09 12:24:08', '2025-05-09 12:24:08'),
(2, 'Mariam Schmidt', 'vimikuv@mailinator.com', '+1 (605) 294-5487', 'Et facilis numquam m', '2025-05-09 12:26:54', '2025-05-09 12:26:54'),
(5, 'Orson Trevino', 'roveju@mailinator.com', '+1 (592) 215-9944', NULL, '2025-05-09 12:39:40', '2025-05-09 12:39:40'),
(6, 'Amos Aguilar', 'sixifomag@mailinator.com', '+1 (937) 383-6223', 'Et ut quia quas vita', '2025-05-09 18:21:27', '2025-05-09 18:21:27');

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
-- Table structure for table `horoscope_bookings`
--

CREATE TABLE `horoscope_bookings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `service_id` bigint(20) UNSIGNED NOT NULL,
  `zodiac_sign` varchar(255) NOT NULL,
  `time_slot` datetime NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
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
(6, '2014_10_12_000000_create_users_table', 1),
(7, '2014_10_12_100000_create_password_resets_table', 1),
(8, '2019_08_19_000000_create_failed_jobs_table', 1),
(9, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(10, '2025_02_24_200505_create_admins_table', 1),
(11, '2025_02_24_215316_create_password_resets_table', 2),
(12, '2025_02_25_184741_create_professional_accounts_table', 2),
(13, '2025_02_27_225633_create_services_table', 3),
(14, '2025_02_27_225650_create_bookings_table', 3),
(15, '2025_02_27_225658_create_time_slots_table', 3),
(16, '2025_02_28_182259_add_service_type_to_bookings_table', 4),
(17, '2025_02_28_201711_update_bookings_table', 5),
(18, '2025_03_01_003811_add_time_slot_to_bookings_table', 6),
(19, '2025_03_03_200320_create_booking_assigns_table', 7),
(20, '2025_03_03_224155_add_fields_to_users_table', 8),
(21, '2025_03_10_184207_add_meeting_link_to_booking_assigns_table', 9),
(22, '2025_03_12_185402_create_horoscope_bookings_table', 10),
(23, '2025_03_14_194028_add_is_read_to_bookings_table', 11),
(24, '2025_03_19_202737_create_video_conferences_table', 12),
(25, '2025_04_23_182931_create_recordings_table', 13),
(26, '2025_05_09_172053_create_contacts_table', 14),
(27, '2025_07_01_184153_create_packages_table', 15),
(28, '2025_07_29_221517_create_newsletter_subscribers_table', 16),
(29, '2025_07_31_192142_add_email_sent_to_booking_assigns_table', 17),
(30, '2025_11_28_000001_add_role_and_status_to_users_table', 18),
(31, '2025_11_28_000002_create_professional_applications_table', 18),
(32, '2025_11_28_000003_add_status_and_experience_to_professional_accounts', 19),
(33, '2025_11_28_000004_update_professional_applications_table', 20);

-- --------------------------------------------------------

--
-- Table structure for table `newsletter_subscribers`
--

CREATE TABLE `newsletter_subscribers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `email` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `newsletter_subscribers`
--

INSERT INTO `newsletter_subscribers` (`id`, `email`, `created_at`, `updated_at`) VALUES
(4, 'madisonblake198@gmail.com', '2025-07-31 17:40:40', '2025-07-31 17:40:40');

-- --------------------------------------------------------

--
-- Table structure for table `packages`
--

CREATE TABLE `packages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `price` decimal(8,2) NOT NULL,
  `duration` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `packages`
--

INSERT INTO `packages` (`id`, `name`, `description`, `price`, `duration`, `created_at`, `updated_at`) VALUES
(2, 'Introductory VedicRemedy Call', 'Ask anything. Start your path.\r\nThis 30-minute session is where your personal Vedic journey begins.\r\nYou’ll speak directly with our experienced team about the deeper questions, blockages, and patterns and get clear direction on what to do next.\r\n\r\nYou can move forward with either the Self Remedy or Expert Remedy based on what fits best.\r\n\r\nDiscuss real-life challenges, goals, or repeating issues,\r\nFind out which remedies are right for you\r\nOne-on-one private video call', 99.99, 30, '2025-07-01 13:44:50', '2025-11-05 22:01:12'),
(3, 'Self Remedy Package', 'We guide. You take action.\r\nThis is for people ready to do the work themselves, guided by ancient Vedic knowledge.\r\nOur experts will provide remedies based on your specific situation (birth chart, name, energy, etc.). These are simple, clear steps you can follow on your own without needing tools or unhelpful rituals.\r\nAnd yes, it works fast.\r\nWe’ve seen people shift their entire mental state in less than a week.\r\n\r\nRemedies crafted just for you\r\nYou do them at home, your pace\r\nDesigned to resolve challenges directly', 199.99, 30, '2025-07-01 13:45:09', '2025-10-31 23:12:46'),
(4, 'Expert Remedy Package', 'You let go. We do the work.\r\nThis is our most direct, high-impact package.\r\nIt includes a 30-minute call plus 15 minutes of bonus time (limited offer) where our experts personally perform the remedies for you.\r\nYou share what’s going on. We handle the energy clearing, alignment, or correction on our end so you can just receive.\r\nIf you\'re dealing with heavy blocks, spiritual confusion, or situations that won’t shift, this one’s for you.\r\n\r\nWe perform the remedy during the session\r\nWorks for deep-rooted issues or recurring patterns\r\n45-minute call with full practitioner attention', 299.99, 45, '2025-07-01 13:45:24', '2025-10-31 23:14:07'),
(5, 'Free VedicRemedy Call (15 Minutes)', 'Try us out. No pressure. No cost.\r\nIf this is your first time with VedicRemedy, this free 15-minute call is the perfect place to start.\r\nYou’ll meet one of our experts, ask what’s on your mind, and get a feel for how we work.\r\nIt’s not a sales call. It’s a check-in.\r\nAnd yes, we’re confident you’ll feel the shift from just one conversation.\r\n\r\nNo credit card required\r\n1 call per first-time user\r\nAvailable worldwide via video', 0.00, 15, '2025-07-01 13:54:57', '2025-10-31 23:10:55');

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `professional_accounts`
--

CREATE TABLE `professional_accounts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `first_name` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone_number` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `expertise` varchar(255) NOT NULL,
  `experience` varchar(255) DEFAULT NULL,
  `status` enum('pending','active','rejected') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `professional_accounts`
--

INSERT INTO `professional_accounts` (`id`, `first_name`, `last_name`, `email`, `phone_number`, `password`, `expertise`, `experience`, `status`, `created_at`, `updated_at`) VALUES
(4, 'Alma drop', 'Gordon Khan', 'ledydow@mailinator.com', '+1 (427) 841-3252', '$2y$10$6lYO2odJ89XZL6FL3CtP1O2xCvHUKH449Tph8GSCfoKxbMGJYtlSu', 'Quia velit reprehen', NULL, 'pending', '2025-02-25 15:14:52', '2025-02-27 10:48:42'),
(5, 'Roth khan', 'James', 'kisyjic@mailinator.com', '+1 (988) 286-8054', '$2y$10$RP/466M0HTxO.Dd7GVUzsOvr5Ty/ytN8ubQ32beN2ICHbJuspqZva', 'Sit asperiores iust', NULL, 'pending', '2025-02-25 15:15:18', '2025-02-25 18:34:02'),
(6, 'Sybill', 'Holland', 'pyrev@mailinator.com', '+1 (388) 398-9309', '$2y$10$hjdZ9HTuSSMsOOjjoRhTOuJI4dCGFIhgjbntwR9QNSEuKC0/y49CC', 'Obcaecati modi dolor', NULL, 'pending', '2025-02-25 15:15:50', '2025-02-25 15:15:50'),
(8, 'Robbin', 'jack', 'robbinjack@gmail.com', '5717782840', '$2y$10$CFqzzpJoWn7GHkFV.x3hw.ZCg5XcU79/UHG3iI/yh/mvftn70DO5u', 'Tantrik Remedy', NULL, 'pending', '2025-05-21 23:54:54', '2025-05-21 23:54:54'),
(11, 'Alina', 'John', 'alinajohn@outlook.com', '8798472147', '$2y$10$vMULM4D94shPdK0C7uuojugCf9BN6u4fIsCHRJQXoUXjZfzm4Nl6C', 'Face Reading Remedy', NULL, 'pending', '2025-09-16 22:36:39', '2025-09-16 22:36:39'),
(21, 'Anish', '', 'mehra_anish@hotmail.com', '9169326862', '$2y$10$6h1TFuo4VjBP.W21bdL51.zLV//ieMxx698ErL3zGurkhipnccNdG', 'Astrologer', '5', 'pending', '2025-12-05 08:25:45', '2025-12-05 08:25:45');

-- --------------------------------------------------------

--
-- Table structure for table `professional_applications`
--

CREATE TABLE `professional_applications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `professional_account_id` bigint(20) UNSIGNED NOT NULL,
  `profession` varchar(255) NOT NULL,
  `experience` int(11) NOT NULL,
  `documents` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`documents`)),
  `admin_notes` text DEFAULT NULL,
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `reviewed_by` bigint(20) UNSIGNED DEFAULT NULL,
  `reviewed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `professional_applications`
--

INSERT INTO `professional_applications` (`id`, `professional_account_id`, `profession`, `experience`, `documents`, `admin_notes`, `status`, `reviewed_by`, `reviewed_at`, `created_at`, `updated_at`) VALUES
(9, 21, 'Astrologer', 5, '[]', NULL, 'pending', NULL, NULL, '2025-12-05 08:25:45', '2025-12-05 08:25:45');

-- --------------------------------------------------------

--
-- Table structure for table `recordings`
--

CREATE TABLE `recordings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_name` varchar(255) NOT NULL,
  `user_email` varchar(255) NOT NULL,
  `professional_name` varchar(255) NOT NULL,
  `professional_email` varchar(255) NOT NULL,
  `video_path` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `recordings`
--

INSERT INTO `recordings` (`id`, `user_name`, `user_email`, `professional_name`, `professional_email`, `video_path`, `created_at`, `updated_at`) VALUES
(11, 'Douglas L. Bollinger', 'democlientt@gmail.com', 'Rayyan Khan', 'rayyan@example.com', 'recordings/c7nhpCAHq282pzUtl4OdEL7yPrh3XFBnGX8b9ZJM.webm', '2025-07-01 22:44:23', '2025-07-01 22:44:23'),
(12, 'Stephen Jakes', 'stephenjakes@gmail.com', 'Alina John', 'alinajohn@outlook.com', 'recordings/ct93q0zBSUgXn510pKK0RuOktGvhgOBWtgesqKcc.webm', '2025-09-20 19:18:29', '2025-09-20 19:18:29');

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(8,2) NOT NULL,
  `duration` int(11) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `name`, `slug`, `description`, `price`, `duration`, `image`, `created_at`, `updated_at`) VALUES
(4, 'Numerology Remedy', 'numerology-remedy', 'Numbers run your life. We show you how they affect your health, luck, decisions, and relationships, and how to shift that', 50.00, 50, 'services/ft9NHHmnvX65JB5HSIyzKLs7lRNtE2u5PuWzdaxk.png', '2025-02-27 18:29:19', '2025-02-27 19:31:31'),
(5, 'Paranormal Remedy', 'paranormal-remedy', 'You feel drained, anxious, and watched. We don’t dismiss it. Our team handles energy blocks, spiritual disturbances, and unseen forces fast, clean, and with results.', 50.00, 45, 'services/sVqAKeESaUsOVgfCKS6FQvm0I5jwiKKWmFNwa0Y2.png', '2025-02-27 18:29:55', '2025-10-09 22:23:09'),
(6, 'Face Reading Remedy', 'face-reading-remedy', 'Your face says more than you think. We read it to reveal hidden traits, patterns, and karmic challenges holding you back', 60.00, 45, 'services/90gWG3XjmACXO4FKBmE6HpDVrATsAXXgCNNmI0sT.png', '2025-02-27 18:30:36', '2025-02-27 19:31:18'),
(7, 'Palm Reading Remedy', 'palm-reading-remedy', 'It’s all there in your hand. Our experts decode the map written in your lines for life path, love, money, and health', 50.00, 45, 'services/W30nX5T1eJ6BPfye4n3rdzR7Uw0Et2KzV1Ug9o6m.png', '2025-02-27 18:32:16', '2025-02-27 19:31:39'),
(8, 'Horoscope Remedy', 'horoscope-remedy', 'Your chart isn’t a prediction. It’s a blueprint. We use it to guide timing, choices, and remedies based on your real challenges', 50.00, 45, 'services/HQXreKNs6eBhGhFUgNwZ09tJV7kVZQpmpqIUUNWw.png', '2025-02-27 19:27:39', '2025-02-27 19:27:39'),
(9, 'Book Your Free Discovery Call', 'book-your-free-discovery-call', 'Ready to take the next step? Schedule a <strong>FREE Discovery Call</strong> with our expert team to discuss your needs, goals, and how we can help you — no commitment required.', 0.00, 15, 'services/uFtexwsssfbE27nr4AM9qrKUZV0h3ug1LF7qJlt9.png', '2025-07-30 17:03:52', '2025-07-30 17:26:28');

-- --------------------------------------------------------

--
-- Table structure for table `time_slots`
--

CREATE TABLE `time_slots` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `service_id` bigint(20) UNSIGNED NOT NULL,
  `date` date NOT NULL,
  `time` time NOT NULL,
  `status` enum('available','booked') NOT NULL DEFAULT 'available',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `role` enum('user','professional','professional_pending') NOT NULL DEFAULT 'user',
  `status` enum('active','pending','rejected') NOT NULL DEFAULT 'active',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `place_of_birth` varchar(255) DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `time_of_birth` time DEFAULT NULL,
  `is_active` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `role`, `status`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `phone`, `place_of_birth`, `date_of_birth`, `time_of_birth`, `is_active`) VALUES
(8, 'Keith Burns', 'jimyg@mailinator.com', 'user', 'active', NULL, '$2y$10$uegty/RI/8Fk1TD/D6uKq.kl40YGBVWH9nY9pY.Q/QW6akhGL7GTu', NULL, '2025-03-04 13:51:59', '2025-03-04 13:51:59', '+1 (953) 556-1279', 'Id occaecat dolores', '1984-10-17', '04:58:00', 0),
(9, 'Zephr Burgess', 'myfudo@mailinator.com', 'user', 'active', NULL, '$2y$10$jrA2Om31rUmiX5tAYd6sKe2x/9M8m1xtV65j24BqmP6WWpiGA97J2', NULL, '2025-03-04 13:53:47', '2025-03-04 13:53:47', '+1 (319) 897-8626', 'Eos quae nulla quo', '2018-05-26', '02:42:00', 0),
(10, 'Rigel Holt', 'kyxuw@mailinator.com', 'user', 'active', NULL, '$2y$10$CPIVNi5FccF3Fqo0p.Y0COB4PBfKZP/NBe2uF7XpLQUU6/TNLZp06', NULL, '2025-03-04 13:55:47', '2025-03-04 13:55:47', '+1 (606) 934-8472', 'Ad nesciunt exceptu', '1993-05-17', '19:37:00', 0),
(11, 'Barrett Mason', 'pivolynyce@mailinator.com', 'user', 'active', NULL, '$2y$10$yB7l7lF/ttiPsPbXZWSmQOx1SslNcwrhFfc3.7y81URzDVP.ogNUe', NULL, '2025-03-04 14:39:51', '2025-03-04 14:39:51', '+1 (479) 484-4214', 'Laboriosam voluptat', '1972-02-06', '13:16:00', 0),
(12, 'Jacob Mclaughlin', 'mynas@mailinator.com', 'user', 'active', NULL, '$2y$10$Vc7NErPxKvNrGYFhTwZCxeWpwb0rDPQfYXmUWEsSfcsE.iUcyE04u', NULL, '2025-03-04 14:40:34', '2025-03-04 14:40:34', '+1 (767) 574-5881', 'Debitis et error dol', '2006-05-23', '07:10:00', 0),
(13, 'Aline Bullock', 'qukiz@mailinator.com', 'user', 'active', NULL, '$2y$10$WX4HBwzvEer6eBEeMTtm1uSJtquAh1hyi3HNXMU7TMDzueJ8z3B9G', NULL, '2025-03-04 14:43:07', '2025-03-04 14:43:07', '+1 (733) 932-4965', 'Consequatur ex qui o', '2025-01-06', '02:59:00', 0),
(14, 'Porter Buchanan', 'zecavotina@mailinator.com', 'user', 'active', NULL, '$2y$10$Uh5Or7Ajb2VXyjsob4coSug7TcBi81xuPVcWH.AJFjhAuUTFso8Pa', NULL, '2025-03-04 14:49:38', '2025-03-04 14:49:38', '+1 (931) 563-7085', 'Sed laudantium temp', '2018-04-28', '11:43:00', 0),
(15, 'Erica Horton', 'xihid@mailinator.com', 'user', 'active', NULL, '$2y$10$im5GWQQyHDXi..fR.J5S/O0RUpP2zXasnwse/lAQtqWczIoG.inwG', NULL, '2025-03-04 14:54:21', '2025-03-04 14:54:21', '+1 (595) 124-8584', 'Sint exercitation re', '2023-06-16', '07:35:00', 0),
(16, 'Kameko Woodward', 'jofumynip@mailinator.com', 'user', 'active', NULL, '$2y$10$H2LRiLmVMGHcRYNd1jY7me9fdhOg4Kn2EViP9U/wBlPa./Wk6SeE.', NULL, '2025-03-04 14:55:39', '2025-03-04 14:55:39', '+1 (413) 754-8584', 'Illo ipsa aut sed n', '1973-08-26', '21:10:00', 0),
(17, 'Cain Joseph', 'zozyxef@mailinator.com', 'user', 'active', NULL, '$2y$10$rm7ThcQvuTkZqzCBUOpE0.8kJG0gn/4TpMJUGxbMfjBsakW9waGcS', NULL, '2025-03-04 14:56:10', '2025-03-04 14:56:10', '+1 (213) 355-9402', 'Mollitia velit dolo', '1972-12-16', '11:09:00', 0),
(18, 'Callie Gross', 'giselum@mailinator.com', 'user', 'active', NULL, '$2y$10$RXnTA.FZnMM1tqIjif2Vy.0nZO0mCFA7QzFUNggq5/859Qhxjax/e', NULL, '2025-03-04 14:56:51', '2025-03-04 14:56:51', '+1 (901) 702-4409', 'Tempor assumenda eve', '2000-05-07', '09:30:00', 0),
(19, 'Elaine Cash', 'byzul@mailinator.com', 'user', 'active', NULL, '$2y$10$kFrEm3u789qcpZ6Yqby5UOj2yDo8euRDaT9uceKQr17fNcxtOEl0O', NULL, '2025-03-04 15:40:12', '2025-03-04 15:40:12', '+1 (878) 152-1321', 'Quae do qui ex quia', '1989-06-06', '06:26:00', 0),
(20, 'Summer Sosa', 'besesubob@mailinator.com', 'user', 'active', NULL, '$2y$10$EalZ4H463/mLkqfnW5xGku55ArMiz74W/n9G4PXfexDxyT4bUbdN6', NULL, '2025-03-04 15:45:28', '2025-03-04 15:45:28', '+1 (668) 145-8545', 'Perspiciatis totam', '2022-07-03', '19:23:00', 0),
(21, 'Vladimir Mercados', 'gebiluhec@mailinator.com', 'user', 'active', NULL, '$2y$10$2USkd2jGJJ.euTJq3Sf2Yuw0FQ8nqYL5gJnhg77nwNhUO0qyqRzxW', NULL, '2025-03-04 15:55:26', '2025-03-06 13:20:49', '+1 (396) 223-4672', 'Consequatur omnis q', '1983-05-22', '07:34:00', 1),
(23, 'Christen Head', 'kihuhixyjo@mailinator.com', 'user', 'active', NULL, '$2y$10$MeBF34otNctjGw7WTBBlce4Wt0lo6jzcDheelzxutx0dqzDj/2Tde', NULL, '2025-03-04 16:08:55', '2025-03-04 16:08:55', '+1 (608) 811-7326', 'Deserunt obcaecati e', '2009-05-30', '14:44:00', 0),
(24, 'Lara Goff', 'woqa@mailinator.com', 'user', 'active', NULL, '$2y$10$a9l9AK8M6lbwsXvl5zEA3e2q.hEV6dJvLfWZPYPZWS0jt0Y6tQFFe', NULL, '2025-03-04 16:14:29', '2025-03-04 16:14:29', '+1 (816) 515-8495', 'Expedita aute blandi', '2010-02-12', '17:49:00', 0),
(25, 'Oliver Malone', 'faxunoqo@mailinator.com', 'user', 'active', NULL, '$2y$10$3uEjlApP7ZARkVyORulSWO5AvtGYgH4aVih75mqGXMh/tIDm.KVJ.', NULL, '2025-03-04 16:14:45', '2025-03-04 16:14:45', '+1 (777) 478-9871', 'Et aliquam qui in ea', '2007-12-31', '15:33:00', 0),
(26, 'Prescott Barr', 'vimi@mailinator.com', 'user', 'active', NULL, '$2y$10$BmnmTN0euVDFZ4UeoOHYTOq83jCThI.rarPvs0LV4tk0M192jxOc2', NULL, '2025-03-04 16:18:42', '2025-03-04 16:18:42', '+1 (615) 327-7291', 'Quod tempor molestia', '1998-04-08', '01:17:00', 0),
(27, 'Courtney Howard', 'pyjidafo@mailinator.com', 'user', 'active', NULL, '$2y$10$3XdjYg2YIukP3/b5MNTQOu8cXQHRY93DKTXVhzsCGnK8sMOlGffCS', NULL, '2025-03-04 16:20:16', '2025-03-04 16:20:16', '+1 (997) 796-7121', 'Minima aute doloribu', '2002-05-18', '19:54:00', 0),
(28, 'Francis Hogan', 'genixag@mailinator.com', 'user', 'active', NULL, '$2y$10$3FU4OTlvZmCBNUJIDMZrReG5JWDi8hEzBsl9Lt4s9TvztVftVKPje', NULL, '2025-03-04 16:20:56', '2025-03-04 16:20:56', '+1 (534) 185-7813', 'Dicta tempore place', '2013-09-06', '15:05:00', 0),
(29, 'Brent Rowe', 'jyqiwuv@mailinator.com', 'user', 'active', NULL, '$2y$10$S4fDMAVDV4kbZp9ClAlNDOLe356w0e8qlc8e2bSFvc8aaTP6bdFeu', NULL, '2025-03-04 16:22:02', '2025-03-04 16:22:02', '+1 (353) 553-5586', 'Dolore cupidatat pos', '2020-02-08', '23:10:00', 0),
(30, 'Kalia Rocha', 'fyliga@mailinator.com', 'user', 'active', NULL, '$2y$10$0r0UDGj0JzFseP9sJGAXD.MPVmidea7XkZ7BXRYe1eIktSy8.v7Be', NULL, '2025-03-04 16:24:47', '2025-03-04 16:24:47', '+1 (921) 384-5725', 'Laboriosam dolorum', '2009-01-05', '03:14:00', 0),
(31, 'Halee Gross', 'zixemudor@mailinator.com', 'user', 'active', NULL, '$2y$10$Suh3O.xfW1uVC5CaUvyAZuv10Hi3mxXsU695uBZoTNWVSCQv.A1IW', NULL, '2025-03-04 16:25:49', '2025-03-04 16:25:49', '+1 (849) 785-3325', 'Harum odio architect', '2019-12-20', '05:15:00', 0),
(32, 'Justina Stewart', 'mafy@mailinator.com', 'user', 'active', NULL, '$2y$10$T.rz4DYkEveQ1wbDMtnZtuGIgRp4yOExNiaI7w1KaaCkEENaQ33ay', NULL, '2025-03-04 16:46:14', '2025-03-04 16:46:14', '+1 (533) 208-3952', 'Nulla rerum fuga Un', '1985-05-11', '03:41:00', 0),
(33, 'Warren Watson', 'kyhyker@mailinator.com', 'user', 'active', NULL, '$2y$10$vaP70yZ8UemV2no/Kv5TJ.TVmfM.cgz4yb3Hl/r2kT9gZG.sGb1CC', NULL, '2025-03-04 17:12:53', '2025-03-04 17:12:53', '+1 (905) 259-1572', 'Pariatur Et ad cons', '1978-11-04', '12:40:00', 0),
(34, 'Alex', 'Alex@gmail.com', 'user', 'active', NULL, '$2y$10$3l45S0//Ts1yN/uQW/ivNudDj00DkOVEp3w/ryAtdMcJjfYSAdS2m', NULL, '2025-03-10 11:02:17', '2025-03-10 11:02:52', '2112223324', 'Washington', '1998-12-05', '09:02:00', 1),
(35, 'Thor Richmond', 'ravutez@mailinator.com', 'user', 'active', NULL, '$2y$10$oKCP38bJnNRWPK7W8qR88e/6m4V2sLOXg8ag1lhLyfKKNTZrT88j2', NULL, '2025-03-12 17:36:39', '2025-03-12 17:36:39', '+1 (445) 897-3793', 'Qui vero aute esse a', '1992-07-27', '18:32:00', 0),
(36, 'Ivory Snyder', 'jehexuha@mailinator.com', 'user', 'active', NULL, '$2y$10$rRqYFL/n5xy/IG6OME.cbuEX2L/GtDqrouliOZR8BawnvNmJl5w/W', NULL, '2025-03-13 12:23:54', '2025-03-13 12:23:54', '+1 (666) 401-4267', 'Lorem in sit sit ex', '2016-01-07', '14:14:00', 0),
(37, 'Yetta Henson', 'kusuxuvexe@mailinator.com', 'user', 'active', NULL, '$2y$10$qbcwywnMgXw0UboDBaepMuRpG9KZpeivS0NaD.hy0YE2pNn49PpJa', NULL, '2025-03-13 13:50:43', '2025-03-13 13:50:43', '+1 (731) 586-5139', 'Quos ut quae blandit', '2008-06-21', '21:07:00', 0),
(38, 'Adam Curtis', 'naqe@mailinator.com', 'user', 'active', NULL, '$2y$10$lJW18Ury627r9Mgl5QfN6.husCJm1oxjQrXnQJYQU/D4QSKWdI.l.', NULL, '2025-03-13 13:50:56', '2025-03-13 13:51:19', '+1 (141) 203-3317', 'Ut ut sit deserunt c', '1986-04-02', '09:27:00', 1),
(39, 'Carl Bridges', 'veqalevi@mailinator.com', 'user', 'active', NULL, '$2y$10$Fr0cBKY666FuwgH.EStCsucKSYVeDKqI01FUoFq2qcOKVAtrbAzm.', NULL, '2025-04-23 14:55:18', '2025-04-23 14:55:34', '+1 (846) 768-7616', 'Impedit delectus i', '1999-04-04', '00:29:00', 1),
(40, 'Erica Steele', 'zain@gmail.com', 'user', 'active', NULL, '$2y$10$ZvFikIBvL/8o8lBnpX.Xb.MfCFVaV9nWdGQNbhC5fqBOJ6oXnC4Ea', NULL, '2025-05-21 23:50:41', '2025-05-22 00:03:20', '+1 (759) 146-2273', 'Ipsa dolores expedi', '1990-03-30', '05:46:00', 1),
(41, 'Anish', 'mehra_anish@hotmail.com', 'user', 'active', NULL, '$2y$10$E1uZ9UGcEwgdTxn.T7f1r.uPrQuMUhvlKp1Y9FeE.7AcH/urUtm4a', NULL, '2025-05-30 00:48:15', '2025-05-30 00:49:17', '9169326862', 'India', '1976-04-29', '12:53:00', 1),
(43, 'Regina Hayden', 'hafylav@mailinator.com', 'user', 'active', NULL, '$2y$10$zBwCNssiNdJVBhbEM0h0FuFng4PMl67oL5Og5fneVGPJwKcYcocOu', NULL, '2025-06-17 12:36:54', '2025-06-17 12:36:54', '+1 (169) 204-3726', 'Facilis perferendis', '2005-11-27', '00:23:00', 0),
(44, 'Alana Aguirre', 'jurixyqaru@mailinator.com', 'user', 'active', NULL, '$2y$10$NMxgl7cAer.ry1cPJno/eeYPmwELMt4shjxBBKUsWkeXo/U06Y7pS', NULL, '2025-06-17 14:08:57', '2025-06-17 14:08:57', '+1 (629) 662-6846', 'Ut nesciunt veniam', '1995-03-14', '07:56:00', 0),
(45, 'Kristen Winters', 'sanepytu@mailinator.com', 'user', 'active', NULL, '$2y$10$HIeYJGUHHdhjUUNbPV8Mj.7Spf5MxM56WhUc5417xY2etPKJjg4S.', NULL, '2025-06-17 15:13:24', '2025-06-17 15:13:24', '+1 (382) 851-5047', 'Dolores et quo paria', '1977-09-10', '20:01:00', 0),
(46, 'Nehru Contreras', 'dejifiqo@mailinator.com', 'user', 'active', NULL, '$2y$10$pcMmSSOC3kxLSr/PlhbK5OnzQDYa71pHtElcU5LFJsVr7SwoE.bwq', NULL, '2025-07-01 16:25:33', '2025-07-01 16:25:33', '+1 (882) 567-4712', 'Rem pariatur Do sit', '1980-05-11', '15:54:00', 0),
(47, 'Douglas L. Bollinger', 'democlientt@gmail.com', 'user', 'active', NULL, '$2y$10$2NaSg07t0n1OEslWprsU4.v2cyVJsmvuFS5kB1pEwR9tGdgCkFM9C', NULL, '2025-07-01 22:36:26', '2025-07-01 22:36:26', '6508783591', 'New york', '2000-02-06', '16:39:00', 0),
(48, 'Madison', 'madisonblake198@gmail.com', 'user', 'active', NULL, '$2y$10$6gIHOOvwCcG9RLMhB4XNtuLou85eYj5se1wbaBOp8jTvPI1DwQNpm', NULL, '2025-08-01 16:39:30', '2025-08-01 16:39:30', '09073767770', 'Newyork', '2014-01-02', '09:40:00', 0),
(49, 'Stephen Jakes', 'stephenjakes@gmail.com', 'user', 'active', NULL, '$2y$10$XiIQPQMz7IDMd1Dx96QHJ.Y8.JWl7XVr/qUoAPihJziu.4VS6VqAm', NULL, '2025-09-16 22:32:45', '2025-09-16 22:32:45', '+914525878546', 'California', '1995-05-05', '16:33:00', 0),
(57, 'Josiah Luna', 'tjack2922@gmail.com', 'user', 'active', NULL, '$2y$10$p5WjfZ/tWTgbV6llJsBMNeTASIQ/mO198AC1EYlm0l4X1isbCtjaW', NULL, '2025-10-30 23:05:47', '2025-10-30 23:05:47', '+1 (408) 947-3675', 'Laborum Aliquid seq', '2015-11-09', '12:24:00', 0),
(59, 'harrydeveloper4', 'harrydeveloper4@gmail.com', 'user', 'active', NULL, '$2y$10$7fG8Lm5YjklriBCNynhpGuYAn9XAqa908qeZ7dKAklr18NqWsEeeq', NULL, '2025-11-03 17:09:57', '2025-11-03 17:09:57', '17726189759', 'tset', '2025-11-04', '23:09:00', 0),
(61, 'Tana Simpson', 'rayyan@gmail.com', 'user', 'active', NULL, '$2y$10$Bq0d0.C.d2yXKYcmwOtrOuErM2ai4JKYoK6uhgGGNs8FigGIstb32', NULL, '2025-11-06 16:27:04', '2025-11-06 16:27:04', '+1 (316) 986-9329', 'Consequatur volupta', '1983-11-28', '23:38:00', 0),
(62, 'Jeff Williams', 'jeff.williams@americanwebtronics.com', 'user', 'active', NULL, '$2y$10$yUkT.TdNNofBqIfO7wh3cubWSY0U/Dwnqyw5YPE9jPP//b0mQpMSG', NULL, '2025-11-06 21:23:46', '2025-11-06 21:23:46', '99999999999', 'Atlanta', '2000-09-13', '08:00:00', 0),
(64, 'Callum Sullivan', 'cipisixiv@mailinator.com', 'user', 'active', NULL, '$2y$10$C5V/Uxc3uYOvcXqMt8bzQeGm45chbKPpcRPpXu2itRXAvRIOQNdC2', NULL, '2025-12-05 15:12:49', '2025-12-05 15:12:49', '+1 (453) 778-1684', 'Cupiditate mollit no', '1996-03-08', '06:20:00', 0),
(65, 'Anda Joe', 'andajoe@gmail.com', 'user', 'active', NULL, '$2y$10$zlALLn5oJ2FYUgmouwoozeqar/IYS1NmikFjqV7R84JuWOQ18k6/q', NULL, '2025-12-05 15:28:35', '2025-12-05 15:28:35', '17694033426', 'california', '1998-12-12', '12:25:00', 0),
(66, 'Micah Mosley', 'nifixoher@mailinator.com', 'user', 'active', NULL, '$2y$10$bpO6LS54MYjFMb7v9mrJmuOLFGe/bkpcHJ7D.Dv1fzXpF1ufcG82i', NULL, '2025-12-19 15:56:35', '2025-12-19 15:56:35', '+1 (821) 589-2739', 'Doloremque pariatur', '2013-08-01', '00:00:00', 0);

-- --------------------------------------------------------

--
-- Table structure for table `video_conferences`
--

CREATE TABLE `video_conferences` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `description` text NOT NULL,
  `date` date NOT NULL,
  `time` time NOT NULL,
  `duration` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `meeting_link` varchar(255) NOT NULL,
  `status` enum('Active','Inactive') NOT NULL DEFAULT 'Active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `service_id` bigint(20) UNSIGNED NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `video_conferences`
--

INSERT INTO `video_conferences` (`id`, `description`, `date`, `time`, `duration`, `price`, `meeting_link`, `status`, `created_at`, `updated_at`, `service_id`) VALUES
(8, 'Sunt pariatur Fugi', '2025-03-21', '10:35:00', 4, 35.00, 'https://meet.jit.si/palm-reading-remedy-6610', 'Active', '2025-03-20 15:43:05', '2025-03-20 15:43:05', 7),
(9, 'tt', '2025-03-21', '05:58:00', 45, 18.00, 'https://meet.jit.si/tantrik-remedy-5564', 'Active', '2025-03-20 15:58:49', '2025-03-20 16:54:59', 5),
(10, 'Palm Read Remedy', '2025-05-28', '13:22:00', 45, 150.00, 'https://meet.jit.si/palm-reading-remedy-7244', 'Active', '2025-03-24 13:22:48', '2025-03-24 13:22:48', 7),
(11, 'Palm Reading Remedy', '2025-05-30', '16:47:00', 45, 250.00, 'https://meet.jit.si/palm-reading-remedy-8832', 'Active', '2025-03-24 13:47:37', '2025-03-24 13:47:37', 7);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `admins_email_unique` (`email`);

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `bookings_user_id_foreign` (`user_id`),
  ADD KEY `bookings_service_id_foreign` (`service_id`);

--
-- Indexes for table `booking_assigns`
--
ALTER TABLE `booking_assigns`
  ADD PRIMARY KEY (`id`),
  ADD KEY `booking_assigns_booking_id_foreign` (`booking_id`),
  ADD KEY `booking_assigns_professional_id_foreign` (`professional_id`);

--
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `horoscope_bookings`
--
ALTER TABLE `horoscope_bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `horoscope_bookings_user_id_foreign` (`user_id`),
  ADD KEY `horoscope_bookings_service_id_foreign` (`service_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `newsletter_subscribers`
--
ALTER TABLE `newsletter_subscribers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `newsletter_subscribers_email_unique` (`email`);

--
-- Indexes for table `packages`
--
ALTER TABLE `packages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `professional_accounts`
--
ALTER TABLE `professional_accounts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `professional_accounts_email_unique` (`email`);

--
-- Indexes for table `professional_applications`
--
ALTER TABLE `professional_applications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `professional_applications_reviewed_by_foreign` (`reviewed_by`),
  ADD KEY `professional_applications_professional_account_id_foreign` (`professional_account_id`);

--
-- Indexes for table `recordings`
--
ALTER TABLE `recordings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `time_slots`
--
ALTER TABLE `time_slots`
  ADD PRIMARY KEY (`id`),
  ADD KEY `time_slots_service_id_foreign` (`service_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `video_conferences`
--
ALTER TABLE `video_conferences`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `video_conferences_meeting_link_unique` (`meeting_link`),
  ADD KEY `fk_service` (`service_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=115;

--
-- AUTO_INCREMENT for table `booking_assigns`
--
ALTER TABLE `booking_assigns`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=61;

--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `horoscope_bookings`
--
ALTER TABLE `horoscope_bookings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `newsletter_subscribers`
--
ALTER TABLE `newsletter_subscribers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `packages`
--
ALTER TABLE `packages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `professional_accounts`
--
ALTER TABLE `professional_accounts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `professional_applications`
--
ALTER TABLE `professional_applications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `recordings`
--
ALTER TABLE `recordings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `time_slots`
--
ALTER TABLE `time_slots`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=67;

--
-- AUTO_INCREMENT for table `video_conferences`
--
ALTER TABLE `video_conferences`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_service_id_foreign` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `bookings_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `booking_assigns`
--
ALTER TABLE `booking_assigns`
  ADD CONSTRAINT `booking_assigns_booking_id_foreign` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `booking_assigns_professional_id_foreign` FOREIGN KEY (`professional_id`) REFERENCES `professional_accounts` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `horoscope_bookings`
--
ALTER TABLE `horoscope_bookings`
  ADD CONSTRAINT `horoscope_bookings_service_id_foreign` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `horoscope_bookings_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `professional_applications`
--
ALTER TABLE `professional_applications`
  ADD CONSTRAINT `professional_applications_professional_account_id_foreign` FOREIGN KEY (`professional_account_id`) REFERENCES `professional_accounts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `professional_applications_reviewed_by_foreign` FOREIGN KEY (`reviewed_by`) REFERENCES `admins` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `time_slots`
--
ALTER TABLE `time_slots`
  ADD CONSTRAINT `time_slots_service_id_foreign` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `video_conferences`
--
ALTER TABLE `video_conferences`
  ADD CONSTRAINT `fk_service` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
