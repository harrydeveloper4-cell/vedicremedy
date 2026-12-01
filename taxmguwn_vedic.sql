-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 01, 2026 at 11:12 AM
-- Server version: 11.4.13-MariaDB-cll-lve-log
-- PHP Version: 8.4.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `vedic`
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
(1, 'Nitin', 'nitin_nmehra@hotmail.com', '$2a$12$ZWYayhe8injAL006TxJuz.2Yx7CV66zmlVDTERGQh4zMAqdsHEBZO', 'zNUBEPuS7pGSkJLHcWyB41greN3le1WwfpKRILrzpOl1cElvAsiEYtUrmhgX', '2025-02-25 13:54:20', '2025-02-25 13:54:20'),
(2, 'Anish', 'mehra_anish@hotmail.com', '$2a$12$6G8QBna/gR7OBaFsc/kJbuLEAlEXdgzpsnNns9MzhDcOuh5.RGNw.', 'IBB9iEjwapHgGCsML4xIuBD53bTjYRl5BwslnLUYw2Vk5XtVw3I0ujpt0AYp', '2026-02-04 08:29:26', '2026-02-04 08:29:26');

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
  `status` varchar(255) DEFAULT 'pending',
  `image_path` varchar(255) DEFAULT NULL,
  `payment_status` enum('unpaid','paid') NOT NULL DEFAULT 'unpaid',
  `paid_date` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `original_booking_date` date DEFAULT NULL,
  `rescheduled_count` int(11) NOT NULL DEFAULT 0,
  `original_date` datetime DEFAULT NULL,
  `is_rescheduled` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `user_id`, `service_id`, `first_name`, `last_name`, `email`, `phone`, `city`, `state`, `message`, `price`, `service_type`, `date`, `time_slot`, `time`, `status`, `image_path`, `payment_status`, `paid_date`, `created_at`, `updated_at`, `is_read`, `original_booking_date`, `rescheduled_count`, `original_date`, `is_rescheduled`) VALUES
(135, 302, 9, 'AM', 'Mehra', 'anish.mehra1@gmail.com', '9169326862', 'Folsom', 'CA', NULL, 0.00, 'Private meeting', '2026-11-29', '2026-12-01, 02:45:00', NULL, 'assigned', 'https://vedicremedy.net/public/services/uFtexwsssfbE27nr4AM9qrKUZV0h3ug1LF7qJlt9.png', 'paid', NULL, '2026-11-29 20:51:49', '2026-11-29 20:53:44', 1, NULL, 0, NULL, 0),
(136, 302, 7, 'AM', 'Mehra', 'anish.mehra1@gmail.com', '9169326862', 'Folsom', 'CA', NULL, 99.99, 'Private meeting', '2026-11-30', '2026-12-01, 04:15:00', NULL, 'pending', 'public/uploads/palm_readings/1796008019_Flyer-01.jpg', 'paid', NULL, '2026-11-30 08:07:38', '2026-11-30 08:07:38', 0, NULL, 0, NULL, 0);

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
(74, 135, 3, 'pending', NULL, '2026-11-29 20:53:44', '2026-11-29 20:53:44', 0, 0);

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
(33, '2025_11_28_000004_update_professional_applications_table', 20),
(34, '2026_01_21_231422_create_reviews_table', 21),
(35, '2026_01_29_190339_add_reschedule_fields_to_bookings_table', 22),
(36, '2026_01_29_191954_modify_status_column_in_bookings_table', 23),
(37, '2026_01_29_230108_add_reschedule_fields_to_bookings_table', 24),
(38, '2026_01_29_233536_create_refund_requests_table', 25);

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
(4, 'madisonblake198@gmail.com', '2025-07-31 17:40:40', '2025-07-31 17:40:40'),
(5, 'rpihhvdz@checkyourform.xyz', '2026-03-13 17:24:48', '2026-03-13 17:24:48'),
(6, 'u.y.usej.ox.a55@gmail.com', '2026-03-17 08:39:39', '2026-03-17 08:39:39'),
(7, 'i.d.u.p.i.h.op.i.r7.0@gmail.com', '2026-03-20 20:41:25', '2026-03-20 20:41:25'),
(8, 'ijaf.unejag5.73@gmail.com', '2026-03-22 03:34:50', '2026-03-22 03:34:50'),
(9, 'kalravinay31@gmail.com', '2026-03-25 01:35:57', '2026-03-25 01:35:57'),
(10, 'e.nirujewa.7.49@gmail.com', '2026-03-26 15:55:03', '2026-03-26 15:55:03'),
(11, 'a.s.u.b.aj.i79.2@gmail.com', '2026-04-01 14:32:42', '2026-04-01 14:32:42'),
(12, 'sev.onup.u.qo1.0@gmail.com', '2026-04-09 11:49:09', '2026-04-09 11:49:09'),
(13, 'xuz.o.y.ifap.e58.4@gmail.com', '2026-04-15 05:06:44', '2026-04-15 05:06:44'),
(14, 'fmssewzx@immenseignite.info', '2026-04-25 03:42:33', '2026-04-25 03:42:33'),
(15, 'williambert683@gmail.com', '2026-05-04 20:02:40', '2026-05-04 20:02:40'),
(16, 'a.pe.to.we.b.a3.9@gmail.com', '2026-05-06 09:46:31', '2026-05-06 09:46:31'),
(17, 'e.qi.wes.us.u827@gmail.com', '2026-05-06 18:16:09', '2026-05-06 18:16:09'),
(18, 'gucelo.bito.ne38@gmail.com', '2026-05-07 06:53:37', '2026-05-07 06:53:37'),
(19, 'y.e.zeya.gob.a.z.7.27@gmail.com', '2026-05-09 13:13:50', '2026-05-09 13:13:50'),
(20, 'z.ud.iwey.o.8.0@gmail.com', '2026-05-09 22:00:59', '2026-05-09 22:00:59'),
(21, 'orewafo.c2.8.1@gmail.com', '2026-05-22 06:41:40', '2026-05-22 06:41:40'),
(22, 'u.b.o.p.u.q.u.dav.i.4.9.2@gmail.com', '2026-05-29 03:59:17', '2026-05-29 03:59:17'),
(23, 'api.g.idej.1.6.9@gmail.com', '2026-05-31 14:19:58', '2026-05-31 14:19:58'),
(24, 'a.x.ax.i.qaxe7.8.8@gmail.com', '2026-08-17 19:30:24', '2026-08-17 19:30:24'),
(25, 'jimmy@genixconnectek.com', '2026-08-17 22:20:27', '2026-08-17 22:20:27'),
(26, 'p.in.ky.ota19.87@gmail.com', '2026-08-17 23:00:44', '2026-08-17 23:00:44'),
(27, 'tapuck14@yahoo.com', '2026-08-18 01:23:45', '2026-08-18 01:23:45'),
(28, 'j.or.g.e.al.ex.fl.o.re.s.2.006@gmail.com', '2026-08-18 01:52:19', '2026-08-18 01:52:19'),
(29, 'e.hp.a.tr.i.c.k.40@gmail.com', '2026-08-18 02:23:30', '2026-08-18 02:23:30'),
(30, 'barry@salinevalleyconcrete.com', '2026-08-18 02:37:55', '2026-08-18 02:37:55'),
(31, 'charlie@selainvestments.com', '2026-08-18 03:32:22', '2026-08-18 03:32:22'),
(32, 'jamjem@hotmail.com', '2026-08-18 04:41:33', '2026-08-18 04:41:33'),
(33, 'rfbetz@comcast.net', '2026-08-18 11:13:39', '2026-08-18 11:13:39'),
(34, 'melissa.cooley@gray.tv', '2026-08-18 13:33:05', '2026-08-18 13:33:05'),
(35, 'rchappelear@bellsouth.net', '2026-08-18 17:53:47', '2026-08-18 17:53:47'),
(36, 'r.peytavi@gmail.com', '2026-08-19 01:16:47', '2026-08-19 01:16:47'),
(37, 'brian@rbatkins.com', '2026-08-19 02:32:09', '2026-08-19 02:32:09'),
(38, 'david.wilson11@btinternet.com', '2026-08-19 03:31:23', '2026-08-19 03:31:23'),
(39, 'g.r.an.t.l.a.m.ber.t.a.t.l@gmail.com', '2026-08-19 03:57:28', '2026-08-19 03:57:28'),
(40, 'rpeyta.vi@gmail.com', '2026-08-19 04:36:17', '2026-08-19 04:36:17'),
(41, 'andrea@villasgc.com', '2026-08-19 05:28:34', '2026-08-19 05:28:34'),
(42, 'pinedamarydelia70@yahoo.com', '2026-08-19 09:30:30', '2026-08-19 09:30:30'),
(43, 'finance@korper.nl', '2026-08-19 12:36:01', '2026-08-19 12:36:01'),
(44, 'huetu@yahoo.com', '2026-08-19 16:36:26', '2026-08-19 16:36:26'),
(45, 'ray.m.ond.r.y.d.ec.k.o.w.n.ha949@gmail.com', '2026-08-19 17:55:08', '2026-08-19 17:55:08'),
(46, 'ornellacapdepon@hotmail.com', '2026-08-19 18:58:56', '2026-08-19 18:58:56'),
(47, 'fountain.ej.t@gmail.com', '2026-08-19 19:32:55', '2026-08-19 19:32:55'),
(48, 'support@korper.nl', '2026-08-19 20:17:28', '2026-08-19 20:17:28'),
(49, 'walk.i.n.g.vult.u.r.e@gmail.com', '2026-08-19 21:47:22', '2026-08-19 21:47:22'),
(50, 'rtabsmith@juno.com', '2026-08-19 22:11:36', '2026-08-19 22:11:36'),
(51, 'xfactor-safety@outlook.com', '2026-08-19 22:38:05', '2026-08-19 22:38:05'),
(52, 'rbravm01@yahoo.com', '2026-08-19 23:44:55', '2026-08-19 23:44:55'),
(53, '26.fe.etv.rs@gmail.com', '2026-08-20 00:43:27', '2026-08-20 00:43:27'),
(54, 'ap@marengofoods.com', '2026-08-20 16:17:09', '2026-08-20 16:17:09'),
(55, 'kevin.sc.h.af.fter@gmail.com', '2026-08-20 17:00:34', '2026-08-20 17:00:34'),
(56, 'viktoria.meretz@gmx.de', '2026-08-20 18:32:19', '2026-08-20 18:32:19'),
(57, 'd_jiang@houseofelectrical.com', '2026-08-20 19:24:14', '2026-08-20 19:24:14'),
(58, 'e.v.fr.y.t@gmail.com', '2026-08-20 19:53:39', '2026-08-20 19:53:39'),
(59, 'tieresia@yahoo.com', '2026-08-20 21:28:21', '2026-08-20 21:28:21'),
(60, 'ebwaltman@cox.net', '2026-08-20 23:50:30', '2026-08-20 23:50:30'),
(61, 'longdistvoyagr@sbcglobal.net', '2026-08-20 23:58:21', '2026-08-20 23:58:21'),
(62, 'sledgeaf@aol.com', '2026-08-21 01:11:47', '2026-08-21 01:11:47'),
(63, 'billcwhitehead@aol.com', '2026-08-21 01:15:36', '2026-08-21 01:15:36'),
(64, 'ndillingham63@gmail.com', '2026-08-21 01:20:12', '2026-08-21 01:20:12'),
(65, 'jlanasa99@gmail.com', '2026-08-21 01:21:05', '2026-08-21 01:21:05'),
(66, 'indiamariejones06@gmail.com', '2026-08-21 01:26:02', '2026-08-21 01:26:02'),
(67, 'ios11emiry@gmail.com', '2026-08-21 01:27:29', '2026-08-21 01:27:29'),
(68, 'beauchainte@comcast.net', '2026-08-21 01:32:37', '2026-08-21 01:32:37'),
(69, 'njanusz07@yahoo.com', '2026-08-21 01:46:10', '2026-08-21 01:46:10'),
(70, 'qodirovahmad810@gmail.com', '2026-08-21 01:54:34', '2026-08-21 01:54:34'),
(71, 'colonr02@sunyjcc.edu', '2026-08-21 02:08:55', '2026-08-21 02:08:55'),
(72, 'lilly@fumobi.com', '2026-08-21 02:16:22', '2026-08-21 02:16:22'),
(73, 'wellscargollc1@gmail.com', '2026-08-21 02:23:47', '2026-08-21 02:23:47'),
(74, 'gmanders287@outlook.com', '2026-08-21 02:30:31', '2026-08-21 02:30:31'),
(75, 'popester69@gmail.com', '2026-08-21 02:30:56', '2026-08-21 02:30:56'),
(76, 't1michel@web.de', '2026-08-21 02:33:51', '2026-08-21 02:33:51'),
(77, 'stepshoellsue@gmail.com', '2026-08-21 02:33:57', '2026-08-21 02:33:57'),
(78, 'joshua_taylor160@eku.edu', '2026-08-21 02:41:20', '2026-08-21 02:41:20'),
(79, 'kolizeyumuzbfm@gmail.com', '2026-08-21 02:50:50', '2026-08-21 02:50:50'),
(80, 'Shanicereidflowers@icloud.com', '2026-08-21 03:00:38', '2026-08-21 03:00:38'),
(81, 'phinotan@gmail.com', '2026-08-21 03:15:45', '2026-08-21 03:15:45'),
(82, 'evagotera@gmail.com', '2026-08-21 03:18:58', '2026-08-21 03:18:58'),
(83, 'BKBUELL@GMAIL.COM', '2026-08-21 03:24:01', '2026-08-21 03:24:01'),
(84, 'howell1105@gmail.com', '2026-08-21 03:39:50', '2026-08-21 03:39:50'),
(85, 'bulent@baharoglu.com', '2026-08-21 05:56:48', '2026-08-21 05:56:48'),
(86, 'alibekgadziev91@gmail.com', '2026-08-21 05:59:07', '2026-08-21 05:59:07'),
(87, 'Vickipc175@gmail.com', '2026-08-21 06:22:04', '2026-08-21 06:22:04'),
(88, 'tommyperry97@hotmail.com', '2026-08-21 06:37:28', '2026-08-21 06:37:28'),
(89, 'sergej1995ser@gmail.com', '2026-08-21 06:41:47', '2026-08-21 06:41:47'),
(90, 'Lfergi87@gmail.com', '2026-08-21 07:03:16', '2026-08-21 07:03:16'),
(91, 'savelevk484@gmail.com', '2026-08-21 07:14:32', '2026-08-21 07:14:32'),
(92, 'sscales327@yahoo.com', '2026-08-21 07:27:24', '2026-08-21 07:27:24'),
(93, 'KATHLEENSALERNO1951@GMAIL.COM', '2026-08-21 07:32:57', '2026-08-21 07:32:57'),
(94, 'jondmarion@gmail.com', '2026-08-21 08:06:22', '2026-08-21 08:06:22'),
(95, 'info@cwm.school', '2026-08-21 08:15:21', '2026-08-21 08:15:21'),
(96, 'tami2829@aol.com', '2026-08-21 08:54:54', '2026-08-21 08:54:54'),
(97, 'friedrichfll@gmail.com', '2026-08-21 09:00:55', '2026-08-21 09:00:55'),
(98, 'nassirkouki8@gmail.com', '2026-08-21 10:13:27', '2026-08-21 10:13:27'),
(99, 'wylhed1218@gmail.com', '2026-08-21 10:37:23', '2026-08-21 10:37:23'),
(100, 'tobias-wenske@web.de', '2026-08-21 10:45:41', '2026-08-21 10:45:41'),
(101, 'adrianpelado23@hotmail.com', '2026-08-21 11:52:07', '2026-08-21 11:52:07'),
(102, 'henk.jooste@jlresolve.co.za', '2026-08-21 12:13:13', '2026-08-21 12:13:13'),
(103, 'Allan@paf.co.za', '2026-08-21 12:13:46', '2026-08-21 12:13:46'),
(104, 'britties00@yahoo.com', '2026-08-21 12:48:19', '2026-08-21 12:48:19'),
(105, 'momnpopwinslow1@outlook.com', '2026-08-21 13:18:32', '2026-08-21 13:18:32'),
(106, 'schdardenburdenhardenbat@outlook.com', '2026-08-21 13:19:38', '2026-08-21 13:19:38'),
(107, 'hokup@gmx.de', '2026-08-21 13:22:00', '2026-08-21 13:22:00'),
(108, 'sangitabafna65@gmail.com', '2026-08-21 13:24:38', '2026-08-21 13:24:38'),
(109, 'christof_kaestel@web.de', '2026-08-21 13:27:17', '2026-08-21 13:27:17'),
(110, 'katyseattle@hotmail.com', '2026-08-21 13:33:49', '2026-08-21 13:33:49'),
(111, 'joycehughes72@gmail.com', '2026-08-21 13:48:43', '2026-08-21 13:48:43'),
(112, 'marypatsergenian@gmail.com', '2026-08-21 13:56:50', '2026-08-21 13:56:50'),
(113, 'douglasbaker64@gmail.com', '2026-08-21 14:08:30', '2026-08-21 14:08:30'),
(114, 'debbie@debbiehassman.com', '2026-08-21 14:22:37', '2026-08-21 14:22:37'),
(115, 'stephicat100@gmail.com', '2026-08-21 14:31:54', '2026-08-21 14:31:54'),
(116, 'valerie110957@googlemail.com', '2026-08-21 14:33:55', '2026-08-21 14:33:55'),
(117, 'michael-hamm@t-online.de', '2026-08-21 14:37:51', '2026-08-21 14:37:51'),
(118, 'Sbethburleson@yahoo.com', '2026-08-21 14:42:09', '2026-08-21 14:42:09'),
(119, 'kyliehoobler@gmail.com', '2026-08-21 14:52:08', '2026-08-21 14:52:08'),
(120, 'graf6h@gmx.com', '2026-08-21 14:52:33', '2026-08-21 14:52:33'),
(121, 'Johnston.rr52@gmail.com', '2026-08-21 15:01:33', '2026-08-21 15:01:33'),
(122, 'crabbitcow1@live.co.uk', '2026-08-21 15:29:08', '2026-08-21 15:29:08'),
(123, 'fusselknulle@t-online.de', '2026-08-21 15:43:54', '2026-08-21 15:43:54'),
(124, 'unicar@muenster.de', '2026-08-21 15:48:57', '2026-08-21 15:48:57'),
(125, 'abhardwaj@crai.com', '2026-08-21 16:00:09', '2026-08-21 16:00:09'),
(126, 'M.ludolf@web.de', '2026-08-21 16:17:49', '2026-08-21 16:17:49'),
(127, 'kmclenan@yahoo.com', '2026-08-21 16:18:13', '2026-08-21 16:18:13'),
(128, 'kimberlymkeller.kk@gmail.com', '2026-08-21 16:21:10', '2026-08-21 16:21:10'),
(129, 'kirbygmack83@gmail.com', '2026-08-21 16:26:21', '2026-08-21 16:26:21'),
(130, 'thiernodiallo497@gmail.com', '2026-08-21 16:34:59', '2026-08-21 16:34:59'),
(131, 'arizaki003@gmail.com', '2026-08-21 16:44:25', '2026-08-21 16:44:25'),
(132, 'santa.wizzy@mail.ru', '2026-08-21 16:48:46', '2026-08-21 16:48:46'),
(133, 'jdavison2423@gmail.com', '2026-08-21 17:01:00', '2026-08-21 17:01:00'),
(134, 'dbiscone@icloud.com', '2026-08-21 17:02:30', '2026-08-21 17:02:30'),
(135, 'jodi2050@comcast.net', '2026-08-21 17:06:35', '2026-08-21 17:06:35'),
(136, 'gouventas_g@hotmail.com', '2026-08-21 17:14:12', '2026-08-21 17:14:12'),
(137, 'jack.laverne43@gmail.com', '2026-08-21 17:25:42', '2026-08-21 17:25:42'),
(138, 'aviladc@gmail.com', '2026-08-21 17:27:53', '2026-08-21 17:27:53'),
(139, 'Sven.altschaffel@gmx.de', '2026-08-21 17:35:19', '2026-08-21 17:35:19'),
(140, 'mademan-kusov@yandex.ru', '2026-08-21 17:39:14', '2026-08-21 17:39:14'),
(141, 'njmanteiga@hotmail.com.ar', '2026-08-21 17:57:41', '2026-08-21 17:57:41'),
(142, 'scttmllr789@gmail.com', '2026-08-21 17:58:50', '2026-08-21 17:58:50'),
(143, 'jamie@thetranscendgrp.com', '2026-08-21 18:11:55', '2026-08-21 18:11:55'),
(144, 'caitlynmeltzer@rocketmail.com', '2026-08-21 18:12:09', '2026-08-21 18:12:09'),
(145, 'hans.raunegger@skymail.de', '2026-08-21 18:20:50', '2026-08-21 18:20:50'),
(146, 'marlon.klappi@gmail.com', '2026-08-21 18:30:56', '2026-08-21 18:30:56'),
(147, 'electladyevamarie@gmail.com', '2026-08-21 18:37:20', '2026-08-21 18:37:20'),
(148, 'maishastrong77@gmail.com', '2026-08-21 18:40:25', '2026-08-21 18:40:25'),
(149, 'oreoteddibear@yahoo.com', '2026-08-21 18:55:01', '2026-08-21 18:55:01'),
(150, 'karla_bischoff@web.de', '2026-08-21 18:55:14', '2026-08-21 18:55:14'),
(151, 'Kcollins@apexdki.com', '2026-08-21 18:58:21', '2026-08-21 18:58:21'),
(152, 'support@zigda.click', '2026-08-21 19:00:58', '2026-08-21 19:00:58'),
(153, 'robert-spiegel@gmx.de', '2026-08-21 19:01:28', '2026-08-21 19:01:28'),
(154, 'margiesipes@yahoo.com', '2026-08-21 19:05:44', '2026-08-21 19:05:44'),
(155, 'jugob3@aol.com', '2026-08-21 19:08:54', '2026-08-21 19:08:54'),
(156, 'coldeyes1981@gmail.com', '2026-08-21 19:13:18', '2026-08-21 19:13:18'),
(157, 'lfae1950@yahoo.com', '2026-08-21 19:21:16', '2026-08-21 19:21:16'),
(158, 'dorisperez@951dpi.com', '2026-08-21 19:33:26', '2026-08-21 19:33:26'),
(159, 'mastyr911@aol.com', '2026-08-21 19:37:50', '2026-08-21 19:37:50'),
(160, 'jorgemojica91@yahoo.com', '2026-08-21 20:03:12', '2026-08-21 20:03:12'),
(161, 'michelleknowstravel@gmail.com', '2026-08-21 20:12:17', '2026-08-21 20:12:17'),
(162, 'notifications@korper.nl', '2026-08-21 20:13:08', '2026-08-21 20:13:08'),
(163, 'to_ja33@gmx.de', '2026-08-21 20:30:32', '2026-08-21 20:30:32'),
(164, 'm.el.i.s.sam.a.h.a.d.eo2@gmail.com', '2026-08-21 20:36:32', '2026-08-21 20:36:32'),
(165, 'meisi@gmx.de', '2026-08-21 20:43:48', '2026-08-21 20:43:48'),
(166, 'angelgurllu@yahoo.com', '2026-08-21 20:59:16', '2026-08-21 20:59:16'),
(167, 'Shellieburger829@gmail.com', '2026-08-21 20:59:31', '2026-08-21 20:59:31'),
(168, 'tinat6@comcast.net', '2026-08-21 21:09:52', '2026-08-21 21:09:52'),
(169, 'uhmqmp616852@gmail.com', '2026-08-21 21:10:33', '2026-08-21 21:10:33'),
(170, 'jun.o.eli.sa.b.e.t.h@gmail.com', '2026-08-21 21:23:18', '2026-08-21 21:23:18'),
(171, '26jrt@loucol.com', '2026-08-21 21:29:48', '2026-08-21 21:29:48'),
(172, '8bitkeksboy@gmail.com', '2026-08-21 21:44:52', '2026-08-21 21:44:52'),
(173, 'mingao0810@yahoo.com', '2026-08-21 21:56:48', '2026-08-21 21:56:48'),
(174, 'thaoho_n@yahoo.com', '2026-08-21 22:06:44', '2026-08-21 22:06:44'),
(175, 'katie21goodson@msn.com', '2026-08-21 22:09:39', '2026-08-21 22:09:39'),
(176, 'iglhautmartina@aol.com', '2026-08-21 22:11:26', '2026-08-21 22:11:26'),
(177, 'natasharzwaelchiwrv88@gmail.com', '2026-08-21 22:17:37', '2026-08-21 22:17:37'),
(178, 'deannaviglias@hotmail.com', '2026-08-21 22:31:40', '2026-08-21 22:31:40'),
(179, 'miaks@aol.com', '2026-08-21 22:40:56', '2026-08-21 22:40:56'),
(180, 'k.atr.ozebo.om@gmail.com', '2026-08-21 22:41:27', '2026-08-21 22:41:27'),
(181, 'guschdlgeil@web.de', '2026-08-21 22:41:41', '2026-08-21 22:41:41'),
(182, 'rebmi19@mail.ru', '2026-08-21 23:02:06', '2026-08-21 23:02:06'),
(183, 'riesbrian36@gmail.com', '2026-08-21 23:05:28', '2026-08-21 23:05:28'),
(184, 'geokarp193@msn.com', '2026-08-21 23:19:16', '2026-08-21 23:19:16'),
(185, 'nelliedaisy@yahoo.com', '2026-08-21 23:21:21', '2026-08-21 23:21:21'),
(186, 'dan_9233@yahoo.com', '2026-08-21 23:24:08', '2026-08-21 23:24:08'),
(187, 'cmbodyshop@aol.com', '2026-08-22 00:20:07', '2026-08-22 00:20:07'),
(188, 'bpiepkorn@hoffman.net', '2026-08-22 00:42:38', '2026-08-22 00:42:38'),
(189, 'camilokerrigan@juno.com', '2026-08-22 01:09:34', '2026-08-22 01:09:34'),
(190, 'jazmin.cotto@icloud.com', '2026-08-22 01:36:16', '2026-08-22 01:36:16'),
(191, 'krotert24@gmail.com', '2026-08-22 02:09:29', '2026-08-22 02:09:29'),
(192, 'airplanemodel78@yahoo.com', '2026-08-22 02:44:02', '2026-08-22 02:44:02'),
(193, 'susan1@hvc.rr.com', '2026-08-22 02:47:48', '2026-08-22 02:47:48'),
(194, 'fallout0501@gmail.com', '2026-08-22 03:01:27', '2026-08-22 03:01:27'),
(195, 'pasiyateach@gmail.com', '2026-08-22 03:17:44', '2026-08-22 03:17:44'),
(196, 'JETSFANFRAN12@HOTMAIL.COM', '2026-08-22 03:50:11', '2026-08-22 03:50:11'),
(197, 'rawa90jalal@gmail.com', '2026-08-22 03:53:17', '2026-08-22 03:53:17'),
(198, 'mburukenya@gmail.com', '2026-08-22 03:58:28', '2026-08-22 03:58:28'),
(199, 'jr.weatherly65@gmail.com', '2026-08-22 04:45:13', '2026-08-22 04:45:13'),
(200, 'rebeccasr@gmail.com', '2026-08-22 05:06:52', '2026-08-22 05:06:52'),
(201, 'wellnesscenter78@gmail.com', '2026-08-22 05:36:07', '2026-08-22 05:36:07'),
(202, 'mom1944x@gmail.com', '2026-08-22 05:52:53', '2026-08-22 05:52:53'),
(203, 'dmake4@icloud.com', '2026-08-22 06:28:08', '2026-08-22 06:28:08'),
(204, 'hamroyevfaruh@gmail.com', '2026-08-22 07:07:13', '2026-08-22 07:07:13'),
(205, 'nurlanartur054@gmail.com', '2026-08-22 08:26:39', '2026-08-22 08:26:39'),
(206, 'uzbarsbass@gmail.com', '2026-08-22 08:38:34', '2026-08-22 08:38:34'),
(207, 'shalimov60@gmail.com', '2026-08-22 08:48:22', '2026-08-22 08:48:22'),
(208, 'nicholelny@yahoo.com', '2026-08-22 10:14:41', '2026-08-22 10:14:41'),
(209, 'kali@simplypropertylawyers.co.uk', '2026-08-22 10:59:19', '2026-08-22 10:59:19'),
(210, 'ann14kayak@me.com', '2026-08-22 12:12:33', '2026-08-22 12:12:33'),
(211, 'mattie_johnson70@yahoo.com', '2026-08-22 12:27:58', '2026-08-22 12:27:58'),
(212, 'bobrigging@outlook.com', '2026-08-22 12:34:46', '2026-08-22 12:34:46'),
(213, 'mutaenioctavio@gmail.com', '2026-08-22 12:38:33', '2026-08-22 12:38:33'),
(214, 'jvazquez135@gmail.com', '2026-08-22 14:03:49', '2026-08-22 14:03:49'),
(215, 'SARAHMW@HOTMAIL.COM', '2026-08-22 14:08:36', '2026-08-22 14:08:36'),
(216, 'w.butz@onlinehome.de', '2026-08-22 14:14:28', '2026-08-22 14:14:28'),
(217, 'Jamobile21@mail.ru', '2026-08-22 14:22:35', '2026-08-22 14:22:35'),
(218, 'hardworkersvadim@gmail.com', '2026-08-22 14:35:13', '2026-08-22 14:35:13'),
(219, 'lindafaye867@gmail.com', '2026-08-22 15:07:37', '2026-08-22 15:07:37'),
(220, 'iabduwaripov@bk.ru', '2026-08-22 15:30:48', '2026-08-22 15:30:48'),
(221, 'janko.eggert@pm.me', '2026-08-22 15:36:02', '2026-08-22 15:36:02'),
(222, 'mariastuffrein@yahoo.de', '2026-08-22 15:37:32', '2026-08-22 15:37:32'),
(223, 's.kallenberger@freenet.de', '2026-08-22 15:40:14', '2026-08-22 15:40:14'),
(224, 'dbenzner@freenet.de', '2026-08-22 15:42:22', '2026-08-22 15:42:22'),
(225, 'mfischerringmann@gmail.com', '2026-08-22 15:59:24', '2026-08-22 15:59:24'),
(226, 'agarlik@yahoo.com', '2026-08-22 16:11:43', '2026-08-22 16:11:43'),
(227, 'greganddebbie@yahoo.com', '2026-08-22 16:37:19', '2026-08-22 16:37:19'),
(228, 'margotott4@web.de', '2026-08-22 16:38:48', '2026-08-22 16:38:48'),
(229, 'matthiasherteux@gmail.com', '2026-08-22 16:39:33', '2026-08-22 16:39:33'),
(230, 'markus.58@web.de', '2026-08-22 16:43:28', '2026-08-22 16:43:28'),
(231, 'tickettm2019@gmail.com', '2026-08-22 18:01:32', '2026-08-22 18:01:32'),
(232, 't.ru.ff.le.hard@gmail.com', '2026-08-22 19:07:27', '2026-08-22 19:07:27'),
(233, 'vi.co.r.a.qom.i.956@gmail.com', '2026-08-23 17:19:35', '2026-08-23 17:19:35'),
(234, 'd.s1.bickfo.r.d@gmail.com', '2026-08-23 20:15:30', '2026-08-23 20:15:30'),
(235, 'madamtaisia@mail.ru', '2026-08-24 03:36:24', '2026-08-24 03:36:24'),
(236, 'TAISIAEVGENII@MAIL.RU', '2026-08-26 08:02:22', '2026-08-26 08:02:22'),
(237, 'den.gra.na26@gmail.com', '2026-09-02 03:45:56', '2026-09-02 03:45:56'),
(238, 'mayalillian9@gmail.com', '2026-09-03 22:01:19', '2026-09-03 22:01:19'),
(239, 'nu.b.i.z.er.a.k.i.4.5@gmail.com', '2026-09-06 19:47:32', '2026-09-06 19:47:32'),
(240, 'i.n.n.ke.e.per.1.5.4@gmail.com', '2026-09-06 23:03:50', '2026-09-06 23:03:50'),
(241, 'theresakim329@hotmail.com', '2026-09-07 02:03:10', '2026-09-07 02:03:10'),
(242, 'hhh.9606.0.7@gmail.com', '2026-09-07 12:06:48', '2026-09-07 12:06:48'),
(243, '4536424@qq.com', '2026-09-07 14:32:06', '2026-09-07 14:32:06'),
(244, 'carla.ainscough@adi.tv', '2026-09-07 15:23:00', '2026-09-07 15:23:00'),
(245, 'jack.tough@kfmhealthcare.co.uk', '2026-09-07 15:37:15', '2026-09-07 15:37:15'),
(246, 'richard.banfield@tructyre.co.uk', '2026-09-07 16:13:33', '2026-09-07 16:13:33'),
(247, 'katie.westlake@gupuds.com', '2026-09-07 18:23:48', '2026-09-07 18:23:48'),
(248, 'amandajo.porter@hotmail.com', '2026-09-07 19:06:25', '2026-09-07 19:06:25'),
(249, 'murrays209@yahoo.com', '2026-09-07 19:53:56', '2026-09-07 19:53:56'),
(250, 'art.istic.dec.k.s1@gmail.com', '2026-09-07 22:20:49', '2026-09-07 22:20:49'),
(251, 'christinastevenson@verizon.net', '2026-09-08 00:30:14', '2026-09-08 00:30:14'),
(252, 'ram.r.budhram@aexp.com', '2026-09-08 02:58:46', '2026-09-08 02:58:46'),
(253, 'norrisa@wcschools.com', '2026-09-08 21:44:24', '2026-09-08 21:44:24'),
(254, 'onebzmama@yahoo.com', '2026-09-08 22:59:44', '2026-09-08 22:59:44'),
(255, 'pearl.liao@sigmatronintl.com', '2026-09-08 23:18:24', '2026-09-08 23:18:24'),
(256, 'shausrath@hotmail.com', '2026-09-09 00:31:02', '2026-09-09 00:31:02'),
(257, 'elliottrogerd@aol.com', '2026-09-09 01:16:59', '2026-09-09 01:16:59'),
(258, 'fil.ks.1.1.2.7@gmail.com', '2026-09-09 05:07:17', '2026-09-09 05:07:17'),
(259, 'jessebasinger@outlook.com', '2026-09-09 06:59:58', '2026-09-09 06:59:58'),
(260, 'ccarswell@spartanlogistics.co', '2026-09-09 18:37:14', '2026-09-09 18:37:14'),
(261, 'i.nk.a.nda.lde.r@gmail.com', '2026-09-09 20:42:19', '2026-09-09 20:42:19'),
(262, 'melilayne@yahoo.com', '2026-09-09 21:07:08', '2026-09-09 21:07:08'),
(263, 'lu.xu.r.y.4.l.es.s.a.p.plia.n.c.e.s@gmail.com', '2026-09-09 22:35:24', '2026-09-09 22:35:24'),
(264, 'nicks@phoenixagrotech.com', '2026-09-09 23:13:30', '2026-09-09 23:13:30'),
(265, 'kbolling@swbell.net', '2026-09-09 23:35:07', '2026-09-09 23:35:07'),
(266, 'jenniferoleary1@hotmail.com', '2026-09-09 23:53:08', '2026-09-09 23:53:08'),
(267, 'e.a.ma.b.i.li.s@gmail.com', '2026-09-10 00:18:45', '2026-09-10 00:18:45'),
(268, 'rober.t.s.bodys.hop.p@gmail.com', '2026-09-10 01:21:19', '2026-09-10 01:21:19'),
(269, 'ab.ra.n.d.enb.urg.19.9@gmail.com', '2026-09-10 09:36:02', '2026-09-10 09:36:02'),
(270, 'btownsendrph@yahoo.com', '2026-09-10 11:21:05', '2026-09-10 11:21:05'),
(271, 'bami@jps.net', '2026-09-10 15:07:24', '2026-09-10 15:07:24'),
(272, 'kweiland57@hotmail.com', '2026-09-10 16:48:55', '2026-09-10 16:48:55'),
(273, 'j.os.add.e.o@gmail.com', '2026-09-10 19:47:20', '2026-09-10 19:47:20'),
(274, 'agoettling@crawfordpackaging.com', '2026-09-10 20:02:56', '2026-09-10 20:02:56'),
(275, 'wkennedy@meridianwaste.com', '2026-09-10 20:31:49', '2026-09-10 20:31:49'),
(276, 'sangriamia@aol.com', '2026-09-10 20:46:40', '2026-09-10 20:46:40'),
(277, 'nedra.steele@fox.com', '2026-09-10 20:52:08', '2026-09-10 20:52:08'),
(278, 'c.ha.pro12.0.9@gmail.com', '2026-09-10 21:55:03', '2026-09-10 21:55:03'),
(279, 'ken.ne.dy.l.aw.67@gmail.com', '2026-09-10 22:31:16', '2026-09-10 22:31:16'),
(280, 'patrick.wiersdorf@web.de', '2026-09-10 23:10:23', '2026-09-10 23:10:23'),
(281, 'hanan-tahat@hotmail.de', '2026-09-10 23:45:21', '2026-09-10 23:45:21'),
(282, 'sled_driver@yahoo.com', '2026-09-11 00:22:41', '2026-09-11 00:22:41'),
(283, 'brightbilljoey@lakelocal.org', '2026-09-11 00:24:16', '2026-09-11 00:24:16'),
(284, 'jason.larkin@att.net', '2026-09-11 00:35:15', '2026-09-11 00:35:15'),
(285, 'sdchern@aol.com', '2026-09-11 01:34:44', '2026-09-11 01:34:44'),
(286, 'ziavidad@hotmail.com', '2026-09-11 02:21:38', '2026-09-11 02:21:38'),
(287, 'armo.r.se.rvice.sll.c0.8@gmail.com', '2026-09-11 03:23:34', '2026-09-11 03:23:34'),
(288, 'senediak.phena@sawinc.org', '2026-09-11 03:44:39', '2026-09-11 03:44:39'),
(289, 'jjenyk1@kent.edu', '2026-09-11 04:59:11', '2026-09-11 04:59:11'),
(290, 'm.has.s.an9.2.0.970@gmail.com', '2026-09-11 05:42:01', '2026-09-11 05:42:01'),
(291, 'm.halbeckluehrsen@house-of-communication.com', '2026-09-11 08:16:26', '2026-09-11 08:16:26'),
(292, 'm.molnar@house-of-communication.com', '2026-09-11 08:26:05', '2026-09-11 08:26:05'),
(293, 'igor.tvaroska@marketup.cz', '2026-09-11 08:40:42', '2026-09-11 08:40:42'),
(294, 'w.y.g.u.y.t.he.s.ir@gmail.com', '2026-09-11 08:57:03', '2026-09-11 08:57:03'),
(295, 'h.tilds@house-of-communication.com', '2026-09-11 09:11:27', '2026-09-11 09:11:27'),
(296, 'r.keilmann@house-of-communication.com', '2026-09-11 09:19:33', '2026-09-11 09:19:33'),
(297, 'jayla.stewart@gtabllc.com', '2026-09-11 09:20:50', '2026-09-11 09:20:50'),
(298, 'michal.barta@marketup.cz', '2026-09-11 09:44:21', '2026-09-11 09:44:21'),
(299, 'd.gonzalezmedina@house-of-communication-external.com', '2026-09-11 09:47:31', '2026-09-11 09:47:31'),
(300, 'k.peschke@house-of-communication.com', '2026-09-11 09:54:47', '2026-09-11 09:54:47'),
(301, 'michal.vrtiska@marketup.cz', '2026-09-11 10:00:06', '2026-09-11 10:00:06'),
(302, 'reelfish52@hotmail.com', '2026-09-11 10:02:13', '2026-09-11 10:02:13'),
(303, 'singhavtar67589@gmail.com', '2026-09-11 15:03:27', '2026-09-11 15:03:27'),
(304, 'b.enalex.dav.ey@gmail.com', '2026-09-11 15:35:45', '2026-09-11 15:35:45'),
(305, 'prettymans@comcast.net', '2026-09-11 16:11:35', '2026-09-11 16:11:35'),
(306, 'tricia_turcotte@nps.gov', '2026-09-11 18:54:05', '2026-09-11 18:54:05'),
(307, 'r.ey.es.c.arr.a.s.coj.av.ier39@gmail.com', '2026-09-11 21:39:15', '2026-09-11 21:39:15'),
(308, 'elisa.bustos@yahoo.com', '2026-09-11 21:48:12', '2026-09-11 21:48:12'),
(309, 'susan.dauber@smartwarehousing.com', '2026-09-11 22:12:55', '2026-09-11 22:12:55'),
(310, 'el.le.th.e.p.er.s.on@gmail.com', '2026-09-12 00:00:55', '2026-09-12 00:00:55'),
(311, 'ramch.os.afe.t.y@gmail.com', '2026-09-12 02:30:09', '2026-09-12 02:30:09'),
(312, 'alevon@hotmail.com', '2026-09-12 03:42:07', '2026-09-12 03:42:07'),
(313, 'kellyhabr@aol.com', '2026-09-13 02:24:27', '2026-09-13 02:24:27'),
(314, 'gf6g5aewq@mozmail.com', '2026-09-13 02:58:15', '2026-09-13 02:58:15'),
(315, 'kel.lyz.ip.p@gmail.com', '2026-09-13 03:53:08', '2026-09-13 03:53:08'),
(316, 's.jg.e.nc.o@gmail.com', '2026-09-13 06:53:59', '2026-09-13 06:53:59'),
(317, 'rick.wright@alliant.com', '2026-09-13 13:25:16', '2026-09-13 13:25:16'),
(318, 'alexanderroberts@gmail.com', '2026-09-13 13:58:49', '2026-09-13 13:58:49'),
(319, 'kopanic66@web.de', '2026-09-13 14:51:08', '2026-09-13 14:51:08'),
(320, 'ifeanyiokonkwor@hotmail.com', '2026-09-13 16:45:32', '2026-09-13 16:45:32'),
(321, 'caspar-voght@gmx.de', '2026-09-13 18:05:44', '2026-09-13 18:05:44'),
(322, 'j.as.o.n.c.l.a.rksk.i@gmail.com', '2026-09-13 19:50:37', '2026-09-13 19:50:37'),
(323, 'effie87463@aol.com', '2026-09-13 20:43:09', '2026-09-13 20:43:09'),
(324, 'ni.mu.veloli.qi99@gmail.com', '2026-09-13 21:40:17', '2026-09-13 21:40:17'),
(325, 'i.zib.iku.hiw776@gmail.com', '2026-09-13 21:40:22', '2026-09-13 21:40:22'),
(326, 'michael.field4@gmail.com', '2026-09-14 15:38:41', '2026-09-14 15:38:41'),
(327, 'swaghma1@students.towson.edu', '2026-09-20 00:29:31', '2026-09-20 00:29:31'),
(328, 'alfredoclementef@gmail.com', '2026-09-20 21:12:51', '2026-09-20 21:12:51'),
(329, 'powersmt@cfl.rr.com', '2026-09-21 04:00:15', '2026-09-21 04:00:15'),
(330, 'a.z.uheye.v5.9.0@gmail.com', '2026-09-21 12:52:02', '2026-09-21 12:52:02'),
(331, 'thebign07@icloud.com', '2026-09-22 16:32:50', '2026-09-22 16:32:50'),
(332, 'i.kuvot.e.50.1@gmail.com', '2026-09-23 03:57:55', '2026-09-23 03:57:55'),
(333, 'reubensusilo18@gmail.com', '2026-09-23 04:23:06', '2026-09-23 04:23:06'),
(334, 'rebeccahardy09@icloud.com', '2026-09-26 21:44:31', '2026-09-26 21:44:31'),
(335, 'lynesseamberpaul.18@gmail.com', '2026-09-27 18:29:02', '2026-09-27 18:29:02'),
(336, 'michael.showes@gmail.com', '2026-09-28 07:16:30', '2026-09-28 07:16:30'),
(337, 'o.z.u.n.i.hi.c.e.6.9@gmail.com', '2026-09-29 23:52:20', '2026-09-29 23:52:20'),
(338, 'c.har.l.e.s.w.a.s.hi.ng.t.o.n3@gmail.com', '2026-09-30 03:44:11', '2026-09-30 03:44:11'),
(339, 'ca.rol.talisse@gmail.com', '2026-09-30 09:02:25', '2026-09-30 09:02:25'),
(340, 'jenn.y.ru.g.h@gmail.com', '2026-09-30 11:51:21', '2026-09-30 11:51:21'),
(341, 'uwe.hurth@ursapharm.de', '2026-09-30 14:23:33', '2026-09-30 14:23:33'),
(342, 'hendrik-morsch@gmx.de', '2026-09-30 15:22:48', '2026-09-30 15:22:48'),
(343, 'w.isamal.as.h.k.ar@gmail.com', '2026-09-30 18:27:50', '2026-09-30 18:27:50'),
(344, 'g.harding-hider@heinloth.com', '2026-09-30 19:00:23', '2026-09-30 19:00:23'),
(345, 'jarrod.jones1@gmail.com', '2026-09-30 20:32:24', '2026-09-30 20:32:24'),
(346, 'momsiphone@aol.com', '2026-09-30 20:34:15', '2026-09-30 20:34:15'),
(347, 'carrie.kavalauskas@jockey.com', '2026-09-30 21:21:43', '2026-09-30 21:21:43'),
(348, 'roaddog409@aol.com', '2026-09-30 21:54:17', '2026-09-30 21:54:17'),
(349, 'admin@thrivewellness.institute', '2026-09-30 22:40:31', '2026-09-30 22:40:31'),
(350, 't.alk.totony.a@gmail.com', '2026-10-01 00:05:02', '2026-10-01 00:05:02'),
(351, 'abdulla_pace@yahoo.com', '2026-10-01 02:52:56', '2026-10-01 02:52:56'),
(352, 'mlabundis@hotmail.com', '2026-10-01 08:53:10', '2026-10-01 08:53:10'),
(353, 'felix.pott@knipex.de', '2026-10-01 13:06:38', '2026-10-01 13:06:38'),
(354, 'mdan97@outlook.de', '2026-10-01 17:59:21', '2026-10-01 17:59:21'),
(355, 'garethb@jones-bros.com', '2026-10-01 19:12:03', '2026-10-01 19:12:03'),
(356, 'j.martinez@ksiautoparts.com', '2026-10-01 22:03:55', '2026-10-01 22:03:55'),
(357, 'robinetthysmith32@hotmail.com', '2026-10-02 00:00:35', '2026-10-02 00:00:35'),
(358, 'r.one.m.a.r.e.s.195.9@gmail.com', '2026-10-02 02:04:57', '2026-10-02 02:04:57'),
(359, 'allison_mcc@outlook.com', '2026-10-02 03:49:14', '2026-10-02 03:49:14'),
(360, 'jenniferjordan@campbellreith.com', '2026-10-02 15:44:45', '2026-10-02 15:44:45'),
(361, 'pennie.doddington@ahmadtea.com', '2026-10-02 16:30:46', '2026-10-02 16:30:46'),
(362, 'speedydee79@yahoo.com', '2026-10-02 17:32:53', '2026-10-02 17:32:53'),
(363, '9196735811@txt.att.net', '2026-10-02 19:06:47', '2026-10-02 19:06:47'),
(364, 'augers-banana2i@icloud.com', '2026-10-02 22:15:07', '2026-10-02 22:15:07'),
(365, 'pruefreda28@hotmail.com', '2026-10-02 23:10:13', '2026-10-02 23:10:13'),
(366, 'terrydills@yahoo.com', '2026-10-03 00:46:14', '2026-10-03 00:46:14'),
(367, 'elwood@organiix.com', '2026-10-03 03:04:11', '2026-10-03 03:04:11'),
(368, 'ta.lkto.t.o.nya@gmail.com', '2026-10-03 14:47:48', '2026-10-03 14:47:48'),
(369, 'brunoenriquegarridodelacalleja@gmail.com', '2026-10-03 16:44:27', '2026-10-03 16:44:27'),
(370, '9297782817@tmomail.net', '2026-10-03 18:04:37', '2026-10-03 18:04:37'),
(371, 'alexander.elderkin@bellaliant.ca', '2026-10-03 21:27:44', '2026-10-03 21:27:44'),
(372, 's.u.s.i.e.e.llis5.3@gmail.com', '2026-10-04 02:11:57', '2026-10-04 02:11:57'),
(373, 'projectunova14@gmail.com', '2026-10-04 04:33:47', '2026-10-04 04:33:47'),
(374, 'madforprada@gmail.com', '2026-10-04 15:47:51', '2026-10-04 15:47:51'),
(375, 'bodensimshawj@hotmail.com', '2026-10-04 18:43:44', '2026-10-04 18:43:44'),
(376, 'martinidtm@yahoo.com', '2026-10-04 19:54:35', '2026-10-04 19:54:35'),
(377, 'rj.s.kyking@gmail.com', '2026-10-04 22:39:57', '2026-10-04 22:39:57'),
(378, 'elztm@aol.com', '2026-10-05 02:45:44', '2026-10-05 02:45:44'),
(379, 'stephanie.mercado@q-perior.com', '2026-10-05 13:22:53', '2026-10-05 13:22:53'),
(380, 'gary@laine.co.uk', '2026-10-05 13:42:30', '2026-10-05 13:42:30'),
(381, 'pascal.minje@winterhalter.de', '2026-10-05 16:04:48', '2026-10-05 16:04:48'),
(382, 'rene.herrmann@eucon.com', '2026-10-05 17:41:54', '2026-10-05 17:41:54'),
(383, 'ssantiago@dc.rr.com', '2026-10-05 21:39:39', '2026-10-05 21:39:39'),
(384, 'j.acob.26.9.3@gmail.com', '2026-10-05 22:39:32', '2026-10-05 22:39:32'),
(385, 'carly.mcdonald@ethanallen.com', '2026-10-05 23:58:33', '2026-10-05 23:58:33'),
(386, '62bjam314@gmail.com', '2026-10-06 01:46:11', '2026-10-06 01:46:11'),
(387, 'jessica.ownby@dss.virginia.gov', '2026-10-06 01:54:52', '2026-10-06 01:54:52'),
(388, 'step.he.nta.yl.o.rit31.0@gmail.com', '2026-10-06 04:30:02', '2026-10-06 04:30:02'),
(389, 'jeff_pringle@hotmail.com', '2026-10-06 11:29:20', '2026-10-06 11:29:20'),
(390, 'marc@monboulengier.be', '2026-10-06 15:10:00', '2026-10-06 15:10:00'),
(391, 'rdsandjs@yahoo.com', '2026-10-06 22:09:49', '2026-10-06 22:09:49'),
(392, 'mandy.faulk@clearesult.com', '2026-10-06 22:49:36', '2026-10-06 22:49:36'),
(393, 'alexus.davis@renu.inc', '2026-10-06 23:29:25', '2026-10-06 23:29:25'),
(394, 'eriks@ipscontractor.com', '2026-10-07 02:23:33', '2026-10-07 02:23:33'),
(395, 'josieb6@shaw.ca', '2026-10-07 03:58:12', '2026-10-07 03:58:12'),
(396, 'robertpinopersonal@gmail.com', '2026-10-07 10:33:34', '2026-10-07 10:33:34'),
(397, 'lprzywara56@gmail.com', '2026-10-08 11:08:38', '2026-10-08 11:08:38'),
(398, 'lubaszkaoliwia@icloud.com', '2026-10-09 13:08:37', '2026-10-09 13:08:37'),
(399, 'mateuszchodz@gmail.com', '2026-10-09 16:56:16', '2026-10-09 16:56:16'),
(400, 'tyler.y.wang@gmail.com', '2026-10-12 13:41:15', '2026-10-12 13:41:15'),
(401, 'levyverbic927740+1c13e9@hotmail.com', '2026-10-12 14:59:28', '2026-10-12 14:59:28'),
(402, 'alexzanderstanifer883075+1c13e9@hotmail.com', '2026-10-12 14:59:53', '2026-10-12 14:59:53'),
(403, 'hello@matthewryan.com.au', '2026-10-13 06:50:24', '2026-10-13 06:50:24'),
(404, 'angel.sanchez640@gmail.com', '2026-10-17 16:50:05', '2026-10-17 16:50:05'),
(405, 'twon744@yahoo.com', '2026-10-19 16:32:08', '2026-10-19 16:32:08');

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

--
-- Dumping data for table `password_resets`
--

INSERT INTO `password_resets` (`email`, `token`, `created_at`) VALUES
('mehra_anish@hotmail.com', '$2y$10$sUuwbPWrN.uZOGD8vWgUxuH2VJIS8wPQCICWksrrpRTOFRWAT34PO', '2026-05-08 22:35:57');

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
  `remember_token` varchar(100) DEFAULT NULL,
  `expertise` varchar(255) NOT NULL,
  `experience` varchar(255) DEFAULT NULL,
  `status` enum('pending','active','rejected') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `professional_accounts`
--

INSERT INTO `professional_accounts` (`id`, `first_name`, `last_name`, `email`, `phone_number`, `password`, `remember_token`, `expertise`, `experience`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Orphicvidya', '', 'orphicvidya@gmail.com', '+1-418-543-8090', '$2a$12$ZWYayhe8injAL006TxJuz.2Yx7CV66zmlVDTERGQh4zMAqdsHEBZO', NULL, 'astrology', '3', 'active', '2026-02-04 08:33:54', '2026-02-04 08:33:54'),
(2, 'Aggarwalvinay', '', 'aggarwalvinay426@gmail.com', '+1-418-543-8090', '$2a$12$ZWYayhe8injAL006TxJuz.2Yx7CV66zmlVDTERGQh4zMAqdsHEBZO', NULL, 'astrology', '3', 'active', '2026-02-04 08:33:54', '2026-02-04 08:33:54'),
(3, 'Arunajain', '', 'arunajain.astro@gmail.com', '+1-418-543-8090', '$2a$12$ZWYayhe8injAL006TxJuz.2Yx7CV66zmlVDTERGQh4zMAqdsHEBZO', NULL, 'astrology', '3', 'active', '2026-02-04 08:33:54', '2026-02-04 08:33:54'),
(4, 'Raman', '', 'raman.billion@gmail.com', '+1-418-543-8090', '$2a$12$ZWYayhe8injAL006TxJuz.2Yx7CV66zmlVDTERGQh4zMAqdsHEBZO', NULL, 'astrology', '3', 'active', '2026-02-04 08:33:54', '2026-02-04 08:33:54'),
(5, 'Jatindernarang', '', 'jatindernarang48@gmail.com', '+1-418-543-8090', '$2a$12$ZWYayhe8injAL006TxJuz.2Yx7CV66zmlVDTERGQh4zMAqdsHEBZO', NULL, 'astrology', '3', 'active', '2026-02-04 08:33:54', '2026-02-04 08:33:54'),
(6, 'Neelamvirmani', '', 'neelamvirmani1965@gmail.com', '+1-418-543-8090', '$2a$12$ZWYayhe8injAL006TxJuz.2Yx7CV66zmlVDTERGQh4zMAqdsHEBZO', NULL, 'astrology', '3', 'active', '2026-02-04 08:33:54', '2026-02-04 08:33:54'),
(7, 'Astroshivani', '', 'astroshivani@gmail.com', '+1-418-543-8090', '$2a$12$ZWYayhe8injAL006TxJuz.2Yx7CV66zmlVDTERGQh4zMAqdsHEBZO', NULL, 'astrology', '3', 'active', '2026-02-04 08:33:54', '2026-02-04 08:33:54'),
(8, 'Milind', '', 'milind2209@gmail.com', '+1-418-543-8090', '$2a$12$ZWYayhe8injAL006TxJuz.2Yx7CV66zmlVDTERGQh4zMAqdsHEBZO', NULL, 'astrology', '3', 'active', '2026-02-04 08:33:54', '2026-02-04 08:33:54'),
(9, 'Navgrahjyotish', '', 'navgrahjyotish@gmail.com', '+1-418-543-8090', '$2a$12$ZWYayhe8injAL006TxJuz.2Yx7CV66zmlVDTERGQh4zMAqdsHEBZO', NULL, 'astrology', '3', 'active', '2026-02-04 08:33:54', '2026-02-04 08:33:54'),
(10, 'Leena', '', 'leena.rustagi@gmail.com', '+1-418-543-8090', '$2a$12$ZWYayhe8injAL006TxJuz.2Yx7CV66zmlVDTERGQh4zMAqdsHEBZO', NULL, 'astrology', '3', 'active', '2026-02-04 08:33:54', '2026-02-04 08:33:54'),
(11, 'Reenugulati', '', 'reenugulati1965@gmailcom', '+1-418-543-8090', '$2a$12$ZWYayhe8injAL006TxJuz.2Yx7CV66zmlVDTERGQh4zMAqdsHEBZO', NULL, 'astrology', '3', 'active', '2026-02-04 08:33:54', '2026-02-04 08:33:54'),
(29, 'Kalravinay', '', 'kalravinay31@gmail.com', '+1-418-543-8090', '$2a$12$ZWYayhe8injAL006TxJuz.2Yx7CV66zmlVDTERGQh4zMAqdsHEBZO', 'HPkyMeWWZIpyBeJjiTB3hqWeRKzsfsBZcF32cKSUU21aV0yaP7QUTYK0O93n', 'astology', '3', 'active', '2026-01-30 21:59:07', '2026-01-30 21:59:35'),
(30, 'Vibhagupta', '', 'vibhagupta1229@gmail.com', '+1-418-543-8090', '$2a$12$ZWYayhe8injAL006TxJuz.2Yx7CV66zmlVDTERGQh4zMAqdsHEBZO', NULL, 'astrology', '3', 'active', '2026-02-04 08:33:54', '2026-02-04 08:33:54'),
(37, 'Astroajvans', '', 'astroajvans@gmail.com', '+123456789', '$2y$10$mgUbYg3WidYtDHTUOXn3D.AVvofQF/kN8/uSu/KTgRkUTE9YEDvcq', NULL, 'Astrologer', '3', 'active', '2026-02-11 01:43:15', '2026-02-11 01:48:51'),
(38, 'Sangeetasarawat', '', 'sangeetasarawat10@gmail.com', '+123456789', '$2y$10$hSv9Re46XhAk.OM96Ksjr.BYO6w0B/X.CzGENaI8KdCyaCou1eYiK', NULL, 'Astrologer', '5', 'active', '2026-02-11 01:44:30', '2026-02-11 01:48:46'),
(39, 'Astroanitarastogi', '', 'astroanitarastogi@gmail.com', '+123456789', '$2y$10$G1ya.JDrPZIYNenqfn0l1OuJBQmLIrCjh16kB3SoOUmTCYrzGLxfK', NULL, 'Astrologer', '3', 'active', '2026-02-11 01:45:52', '2026-02-11 01:48:41'),
(40, 'Sadhnabk', '', 'sadhnabk@gmail.com', '+123456789', '$2y$10$wHCKxt.WJO5C6/q1D2CTUe/rK5u3Ms0O5mfwix7pp7RwheVdHFmgC', NULL, 'Astrologer', '4', 'active', '2026-02-11 01:47:13', '2026-02-11 01:48:36'),
(41, 'Prig', 'Kapil', 'prigkapil@gmail.com', '+123456789', '$2y$10$8r.ElOu22x4TxsvJsAgj/.CKDKiXGiAvpBT9RYUux/TwVUvw/8Gd6', NULL, 'Astrologer', '2', 'active', '2026-02-11 01:48:04', '2026-02-11 01:48:28'),
(290, 'Jujwiiuu', 'Pxcvae', 've.n.avor.u.x358@gmail.com', '2199617345', '$2y$10$i6l/wJzcKwcX/OLnbtNoDeKXDU1MrvGABLAXqcoyFYCoLt0AgThWy', NULL, 'rpXfZfLZjPyqCsEkzgsdMRXI', '9', 'pending', '2026-11-23 23:51:54', '2026-11-23 23:51:54'),
(291, 'Vzmdita', 'Lofkw', 's.pi.es.d.e.e@gmail.com', '7730769166', '$2y$10$1yuXzlNCXeDtafrDsRvWfeemyQB3wYFmTesKbxcbybSKELCcgGYGe', NULL, 'GjmuhQXxAXPCRJiTHwnUPsL', '62', 'pending', '2026-11-24 12:50:06', '2026-11-24 12:50:06'),
(292, 'Yetnycze', 'Yqiitder', 'dorit.schulze@doka.com', '8352875275', '$2y$10$k7zW9fs4Z6e38OSp4.60h.2fU3/QjybNqGLDtJLeNlkwgVK7DsYh6', NULL, 'fgytzsPBOlwczFHAO', '14', 'pending', '2026-11-24 17:37:29', '2026-11-24 17:37:29'),
(293, 'Pgxxusmd', 'Zzsbk', 'vik.r.a.m.u.p.pa.l@gmail.com', '4466306439', '$2y$10$KsUJI3CY/QHMzJnW1KyaX.cLl5ipdVuKhjFkeUQ27KhvGL1RV6nJu', NULL, 'eYFeCyvanWrpanCFzuJYi', '52', 'pending', '2026-11-24 23:33:23', '2026-11-24 23:33:23'),
(294, 'Hhfa', 'Gwkcbj', 'je.anett.ear.ch.u.l.e.ta53@gmail.com', '7132018158', '$2y$10$SWltpgByKgZqH2LfPhKR7e4SgitLqjSyyz1qZL/jc0GeCsPkHinwG', NULL, 'nFbtoLoQzojBotFfsMi', '21', 'pending', '2026-11-25 00:24:28', '2026-11-25 00:24:28'),
(295, 'Esrdr', 'Omhrjqufk', 'e.r.goe.t.z@gmail.com', '4081356923', '$2y$10$deLnYpymZIfuHDoVoBXGB.uoYpUQmC4HwR9YL3pM2L6bhEzrmOHoi', NULL, 'nYcGGnbMlXnZgtmOF', '55', 'pending', '2026-11-25 06:06:53', '2026-11-25 06:06:53'),
(296, 'Ylxqmdv', 'Ryfqb', 'mikew@crawlspaceninja.com', '2098960725', '$2y$10$F/AV47/XpFyghhYBMyvqZu5KRZQkNM255ibuvunA2LjFM6rlnm87K', NULL, 'oQwjdATzXPsiQVNhMNnw', '80', 'pending', '2026-11-25 21:11:20', '2026-11-25 21:11:20'),
(297, 'Hxztrbu', 'Ptrvkb', 'mirkolemm@kabelmail.de', '7955354262', '$2y$10$w4072sdoGgtqutuAuQ1alO789UJaeYhY5BbHDjA4O28Kpo84m3mh.', NULL, 'JxNEVgyjbRnOohPs', '92', 'pending', '2026-11-25 23:34:36', '2026-11-25 23:34:36'),
(298, 'Rmbtxl', 'Cfkcfbj', 'mi.n.k.at.em.ol.de.r@gmail.com', '9874114835', '$2y$10$TkLTbmugwGLczMCK2qhDsexFzfPdhIzSBOGs4Zm/GDCVJsz/DpF4K', NULL, 'yJfbmqMBxGbTveVlK', '59', 'pending', '2026-11-26 01:19:25', '2026-11-26 01:19:25'),
(299, 'Kzkyalc', 'Mlljy', 'terancepeck1@hotmail.ca', '2756808575', '$2y$10$pWAcMZgcaAwImjZThgTNJ.T6Qok6VMnOsoWQPL5fKAIF9wn8uivKq', NULL, 'LsAnCEeJdTIQDRiS', '92', 'pending', '2026-11-26 06:48:08', '2026-11-26 06:48:08'),
(300, 'Toplcp', 'Becejzuds', 'nels.o.nnyland@gmail.com', '2201806828', '$2y$10$F2JrJwyoR8z9FNWhvyMf1ur3Wmp6DpsoGPvWKgDFjDPZbTc14rCJe', NULL, 'LcTuXMrfllkFVEeIUUoof', '69', 'pending', '2026-11-26 09:09:31', '2026-11-26 09:09:31'),
(301, 'Fnmyw', 'Vjceqsw', 'elke.koehnlein@schwaebisch-hall.de', '6392035620', '$2y$10$vX9HKvUqj5tCXycrnaucTuDgblih9rRr2TDosMJU1Jxb407wgQdtO', NULL, 'iAPBksvAHFfhRQaN', '55', 'pending', '2026-11-26 17:34:51', '2026-11-26 17:34:51'),
(302, 'Cjfnbtri', 'Vgitiy', 'floorzandmore@outlook.com', '8417850827', '$2y$10$yIgZxobPFU2MvG0oRfs83eCl.mmNeBwH03X62Nq9uoTR6n.UhnBna', NULL, 'FujhGuxpKgPnztwovu', '30', 'pending', '2026-11-27 02:40:10', '2026-11-27 02:40:10'),
(303, 'Jewjvxu', 'Vnytxqbb', 'romana.schoeser@tyrolit.com', '2687226389', '$2y$10$nqmw1mUNKYANgWz7fi2Ine5woGrexZOgo.kuT2LyFLIHbTIHIUZvu', NULL, 'dQqjKPWganEcASbDzAaSGl', '69', 'pending', '2026-11-27 15:34:45', '2026-11-27 15:34:45'),
(304, 'Gjissna', 'Xxyeltou', 'thomas.burkhardt@fein.de', '7919098921', '$2y$10$s66yTRCdlhMia/K36MguOeVQ6FSJICn5MqNtiLZHt2kN0H2FmEhjO', NULL, 'gQjEspEhtaiNEZEETuOJ', '52', 'pending', '2026-11-27 16:57:40', '2026-11-27 16:57:40'),
(305, 'Nsmbaij', 'Pspldyske', 'elliott.caldwell@hometeamvr.com', '4806899541', '$2y$10$1xORo/gRqUPOsZ7Ch7fI1u20awYHPd04SJpURpdEcN7J/0kDJHLZa', NULL, 'euwDcahWCUrskfpDPINs', '42', 'pending', '2026-11-27 21:03:35', '2026-11-27 21:03:35'),
(306, 'Zjkajqzt', 'Ldkucboy', 'kellie_kono@yahoo.com', '8161022166', '$2y$10$93dE1cOYCqpTQGBGHIS1f.p66xx1zerpvIYcsjdKzO0tIB6Oytxzi', NULL, 'CQukpDytHmKeeUtbhflb', '36', 'pending', '2026-11-27 23:54:02', '2026-11-27 23:54:02'),
(307, 'Zfpzysq', 'Xqeymuuav', 'ben@phillips2025.com', '7720757360', '$2y$10$bkOTK3R9mGUFQ9W3giiZQuHiQ8WyKoWpNBYH5NnZJcXcFQB.KGSZq', NULL, 'eNajkevPUjBkiuIZ', '16', 'pending', '2026-11-28 03:57:01', '2026-11-28 03:57:01'),
(308, 'Zuulvxwz', 'Uuuna', 'dynamiclandscapellc@comcast.net', '2345357210', '$2y$10$Vm58xuxuKqJ4nLa9VkUi3O0p0cdwFUs1T1yXshaWCejfe/.gbzr6y', NULL, 'GJhDMpHULyoORQFClZJRarTQ', '7', 'pending', '2026-11-28 05:21:37', '2026-11-28 05:21:37'),
(309, 'Mqxiq', 'Rmose', 'sierra.renfro@yahoo.com', '6522066470', '$2y$10$WnGpTX78.qo/2d7EYPAE0eD6isAixLpu.eBLWdJHK6qR.f8hKhN.K', NULL, 'eFKODazdNqdBgVilgUlaL', '61', 'pending', '2026-11-28 07:46:32', '2026-11-28 07:46:32'),
(310, 'Cwwvn', 'Gbcecpb', 'jg.kuipers@web.de', '3921702835', '$2y$10$Uj8as7aKKSIOqY8CyeiETOT5uES9ad.FleXDvKmHsBcrFSsJPKEKi', NULL, 'CAvqIuRXFrLDCBrWKTztuzB', '34', 'pending', '2026-11-28 17:31:01', '2026-11-28 17:31:01'),
(311, 'Prvxld', 'Acllmswaf', 'b.rad.yarm.str.o.ng.33@gmail.com', '2733542475', '$2y$10$wNlcuYZn5.VUEpv38qHbouynM6Helsurg9ERS8kmngD.mLHVeMUG.', NULL, 'mCtSlYVlgqoSbSHkrPlPNcEY', '34', 'pending', '2026-11-28 18:24:00', '2026-11-28 18:24:00'),
(312, 'Aiaqe', 'Zimdzrz', 'r.woch@web.de', '2099547504', '$2y$10$9JTkG8t4yi8cVJnpf.jlEu4twG7WTXaH9YS3eLu26pCWxYfkj9Vve', NULL, 'mPOiPTrFSvKchCrqp', '14', 'pending', '2026-11-28 20:40:25', '2026-11-28 20:40:25'),
(313, 'Nsrfp', 'Hkqntxs', 'nw.i.t.tsc.h.e.ck@gmail.com', '7174459499', '$2y$10$yh6s8icJjKWYRTmVTYcHH.OGrEUcSMnOSujpvA604UKLJuMr0YQvW', NULL, 'URulSyYnwlFbmLGov', '69', 'pending', '2026-11-29 05:07:38', '2026-11-29 05:07:38'),
(314, 'Yekkbcff', 'Gzqnot', '5028030380@tmomail.net', '3660255540', '$2y$10$WSFkpSheNKlTBthHljbeG.j.De.J4/9kkEinmun1siTXZfINiaopW', NULL, 'XLCEcLKoyDllNalx', '98', 'pending', '2026-11-29 07:15:54', '2026-11-29 07:15:54'),
(315, 'Zdrfs', 'Oncflex', 'zile.nike.c98@gmail.com', '3194447316', '$2y$10$iZ1LTbLgak2NCYyUZWDuMeN0RLecDOVkpG.rWgZkQqitpfQSZRYBy', NULL, 'cxdIOKxpqsHlAyEvIjZFXEZ', '4', 'pending', '2026-11-30 03:03:44', '2026-11-30 03:03:44'),
(316, 'Sdvbuwtp', 'Iqulynqd', 'lena.stiglbauer@linhardt.com', '3651388134', '$2y$10$66g5q1cceK8VIAx.rvPsYO6qk/aSVBkKMgHuWMhTdb5YgWSOuN/eu', NULL, 'ULTEqIMOvXwLQdrhunLAC', '46', 'pending', '2026-11-30 15:32:41', '2026-11-30 15:32:41'),
(317, 'Ovcfv', 'Dixjwodh', 'michael.elefante@hometeamvr.com', '4823564920', '$2y$10$1YzVYE/Kwmg9mhmXF/RGXOgUoqwVPrtXx3F/J6pfCt/jWZauhKWM.', NULL, 'TRWyDoDXREbnSTJsi', '25', 'pending', '2026-11-30 21:41:07', '2026-11-30 21:41:07'),
(318, 'Kgebqvvm', 'Mamninxg', 'carmen@hometeamvr.com', '3072199311', '$2y$10$nn0VQQK.feFj6.1KaQSovOUQ/H7c1rR6t7mC50l6hwNizla9axslS', NULL, 'vKBpeBhLLeaDdOlTbsDwkb', '16', 'pending', '2026-11-30 22:30:28', '2026-11-30 22:30:28'),
(319, 'Jljve', 'Beaove', 'sheastie@myus.com', '6363554436', '$2y$10$NJxJPYSQ8Z/veJHom5Krku9HZvJGHwnq3V4bAggZSiduK8N8pptSi', NULL, 'pOJGvBeuHenRqDmKvUMGg', '3', 'pending', '2026-11-30 22:52:27', '2026-11-30 22:52:27'),
(320, 'Zelh', 'Rrpbcr', 'teacher0527@sbcglobal.net', '6464076363', '$2y$10$TynVPvsUaToBEQsvmo1E6OsoaNLgGOGlC.zyOQOfe4IiCfzunTt2q', NULL, 'oJhJDPJwAHRsNUjjomsvOC', '72', 'pending', '2026-12-01 01:22:12', '2026-12-01 01:22:12'),
(321, 'Pzmcll', 'Rfvmkpnci', 'ed.po.u.l.l.a.rd@gmail.com', '3116753105', '$2y$10$1qpaXoJzvOYclPJ1AMbE9uIjDKbf5EOyJJEDTiPAXmn53ylAAs99a', NULL, 'UiXebrFWchjNPEoDXrMUGOI', '41', 'pending', '2026-12-01 03:05:55', '2026-12-01 03:05:55'),
(322, 'Dejrb', 'Zhvvrglm', 'barnesperformance@icloud.com', '3445712721', '$2y$10$gmOWifYyVTH4aPs/3iScuuLWSaTTfpJBr9HqoQJHukRxP6tJb8dKO', NULL, 'ZRWMWymZOxCQiMqNaoO', '71', 'pending', '2026-12-01 03:30:30', '2026-12-01 03:30:30'),
(323, 'Yiiwzos', 'Wqmlfh', 's.or.aselo42.6@gmail.com', '8371104670', '$2y$10$PNKkPuYtgTiszhESnjWw4.NFr8Fl1NnIGztQxUW7FZiOCgfUMz3ai', NULL, 'ygutTnqzDUEuhrwyinECU', '96', 'pending', '2026-12-01 07:51:03', '2026-12-01 07:51:03');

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
(17, 29, 'astology', 3, '[]', NULL, 'approved', 1, '2026-01-30 21:59:35', '2026-01-30 21:59:07', '2026-01-30 21:59:35'),
(26, 37, 'Astrologer', 3, '[]', NULL, 'approved', 2, '2026-02-11 01:48:51', '2026-02-11 01:43:15', '2026-02-11 01:48:51'),
(27, 38, 'Astrologer', 5, '[]', NULL, 'approved', 2, '2026-02-11 01:48:46', '2026-02-11 01:44:30', '2026-02-11 01:48:46'),
(28, 39, 'Astrologer', 3, '[]', NULL, 'approved', 2, '2026-02-11 01:48:41', '2026-02-11 01:45:52', '2026-02-11 01:48:41'),
(29, 40, 'Astrologer', 4, '[]', NULL, 'approved', 2, '2026-02-11 01:48:36', '2026-02-11 01:47:13', '2026-02-11 01:48:36'),
(30, 41, 'Astrologer', 2, '[]', NULL, 'approved', 2, '2026-02-11 01:48:28', '2026-02-11 01:48:04', '2026-02-11 01:48:28'),
(271, 290, 'rpXfZfLZjPyqCsEkzgsdMRXI', 9, '[]', NULL, 'pending', NULL, NULL, '2026-11-23 23:51:54', '2026-11-23 23:51:54'),
(272, 291, 'GjmuhQXxAXPCRJiTHwnUPsL', 62, '[]', NULL, 'pending', NULL, NULL, '2026-11-24 12:50:06', '2026-11-24 12:50:06'),
(273, 292, 'fgytzsPBOlwczFHAO', 14, '[]', NULL, 'pending', NULL, NULL, '2026-11-24 17:37:29', '2026-11-24 17:37:29'),
(274, 293, 'eYFeCyvanWrpanCFzuJYi', 52, '[]', NULL, 'pending', NULL, NULL, '2026-11-24 23:33:23', '2026-11-24 23:33:23'),
(275, 294, 'nFbtoLoQzojBotFfsMi', 21, '[]', NULL, 'pending', NULL, NULL, '2026-11-25 00:24:28', '2026-11-25 00:24:28'),
(276, 295, 'nYcGGnbMlXnZgtmOF', 55, '[]', NULL, 'pending', NULL, NULL, '2026-11-25 06:06:53', '2026-11-25 06:06:53'),
(277, 296, 'oQwjdATzXPsiQVNhMNnw', 80, '[]', NULL, 'pending', NULL, NULL, '2026-11-25 21:11:20', '2026-11-25 21:11:20'),
(278, 297, 'JxNEVgyjbRnOohPs', 92, '[]', NULL, 'pending', NULL, NULL, '2026-11-25 23:34:36', '2026-11-25 23:34:36'),
(279, 298, 'yJfbmqMBxGbTveVlK', 59, '[]', NULL, 'pending', NULL, NULL, '2026-11-26 01:19:25', '2026-11-26 01:19:25'),
(280, 299, 'LsAnCEeJdTIQDRiS', 92, '[]', NULL, 'pending', NULL, NULL, '2026-11-26 06:48:08', '2026-11-26 06:48:08'),
(281, 300, 'LcTuXMrfllkFVEeIUUoof', 69, '[]', NULL, 'pending', NULL, NULL, '2026-11-26 09:09:31', '2026-11-26 09:09:31'),
(282, 301, 'iAPBksvAHFfhRQaN', 55, '[]', NULL, 'pending', NULL, NULL, '2026-11-26 17:34:51', '2026-11-26 17:34:51'),
(283, 302, 'FujhGuxpKgPnztwovu', 30, '[]', NULL, 'pending', NULL, NULL, '2026-11-27 02:40:10', '2026-11-27 02:40:10'),
(284, 303, 'dQqjKPWganEcASbDzAaSGl', 69, '[]', NULL, 'pending', NULL, NULL, '2026-11-27 15:34:45', '2026-11-27 15:34:45'),
(285, 304, 'gQjEspEhtaiNEZEETuOJ', 52, '[]', NULL, 'pending', NULL, NULL, '2026-11-27 16:57:40', '2026-11-27 16:57:40'),
(286, 305, 'euwDcahWCUrskfpDPINs', 42, '[]', NULL, 'pending', NULL, NULL, '2026-11-27 21:03:35', '2026-11-27 21:03:35'),
(287, 306, 'CQukpDytHmKeeUtbhflb', 36, '[]', NULL, 'pending', NULL, NULL, '2026-11-27 23:54:02', '2026-11-27 23:54:02'),
(288, 307, 'eNajkevPUjBkiuIZ', 16, '[]', NULL, 'pending', NULL, NULL, '2026-11-28 03:57:01', '2026-11-28 03:57:01'),
(289, 308, 'GJhDMpHULyoORQFClZJRarTQ', 7, '[]', NULL, 'pending', NULL, NULL, '2026-11-28 05:21:37', '2026-11-28 05:21:37'),
(290, 309, 'eFKODazdNqdBgVilgUlaL', 61, '[]', NULL, 'pending', NULL, NULL, '2026-11-28 07:46:32', '2026-11-28 07:46:32'),
(291, 310, 'CAvqIuRXFrLDCBrWKTztuzB', 34, '[]', NULL, 'pending', NULL, NULL, '2026-11-28 17:31:01', '2026-11-28 17:31:01'),
(292, 311, 'mCtSlYVlgqoSbSHkrPlPNcEY', 34, '[]', NULL, 'pending', NULL, NULL, '2026-11-28 18:24:00', '2026-11-28 18:24:00'),
(293, 312, 'mPOiPTrFSvKchCrqp', 14, '[]', NULL, 'pending', NULL, NULL, '2026-11-28 20:40:25', '2026-11-28 20:40:25'),
(294, 313, 'URulSyYnwlFbmLGov', 69, '[]', NULL, 'pending', NULL, NULL, '2026-11-29 05:07:38', '2026-11-29 05:07:38'),
(295, 314, 'XLCEcLKoyDllNalx', 98, '[]', NULL, 'pending', NULL, NULL, '2026-11-29 07:15:54', '2026-11-29 07:15:54'),
(296, 315, 'cxdIOKxpqsHlAyEvIjZFXEZ', 4, '[]', NULL, 'pending', NULL, NULL, '2026-11-30 03:03:44', '2026-11-30 03:03:44'),
(297, 316, 'ULTEqIMOvXwLQdrhunLAC', 46, '[]', NULL, 'pending', NULL, NULL, '2026-11-30 15:32:41', '2026-11-30 15:32:41'),
(298, 317, 'TRWyDoDXREbnSTJsi', 25, '[]', NULL, 'pending', NULL, NULL, '2026-11-30 21:41:07', '2026-11-30 21:41:07'),
(299, 318, 'vKBpeBhLLeaDdOlTbsDwkb', 16, '[]', NULL, 'pending', NULL, NULL, '2026-11-30 22:30:28', '2026-11-30 22:30:28'),
(300, 319, 'pOJGvBeuHenRqDmKvUMGg', 3, '[]', NULL, 'pending', NULL, NULL, '2026-11-30 22:52:27', '2026-11-30 22:52:27'),
(301, 320, 'oJhJDPJwAHRsNUjjomsvOC', 72, '[]', NULL, 'pending', NULL, NULL, '2026-12-01 01:22:12', '2026-12-01 01:22:12'),
(302, 321, 'UiXebrFWchjNPEoDXrMUGOI', 41, '[]', NULL, 'pending', NULL, NULL, '2026-12-01 03:05:55', '2026-12-01 03:05:55'),
(303, 322, 'ZRWMWymZOxCQiMqNaoO', 71, '[]', NULL, 'pending', NULL, NULL, '2026-12-01 03:30:30', '2026-12-01 03:30:30'),
(304, 323, 'ygutTnqzDUEuhrwyinECU', 96, '[]', NULL, 'pending', NULL, NULL, '2026-12-01 07:51:03', '2026-12-01 07:51:03');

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

-- --------------------------------------------------------

--
-- Table structure for table `refund_requests`
--

CREATE TABLE `refund_requests` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `booking_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `amount` decimal(8,2) NOT NULL,
  `reason` text NOT NULL,
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `admin_notes` text DEFAULT NULL,
  `reviewed_by` bigint(20) UNSIGNED DEFAULT NULL,
  `reviewed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `booking_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `rating` int(11) NOT NULL DEFAULT 5,
  `comment` text NOT NULL,
  `is_approved` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `user_id`, `booking_id`, `name`, `email`, `rating`, `comment`, `is_approved`, `created_at`, `updated_at`) VALUES
(2, NULL, NULL, 'aotDaekldWWHMcOOmMoNkyF', 'u.y.usej.ox.a55@gmail.com', 5, 'iHZtHuMURYOSSELVOzbD', 0, '2026-03-17 08:41:07', '2026-03-17 08:41:07'),
(3, NULL, NULL, 'nSeIfguFzOeIsBrmsTUoG', 'i.d.u.p.i.h.op.i.r7.0@gmail.com', 5, 'yhUQWJznhYeKsahCOotCb', 0, '2026-03-20 20:43:13', '2026-03-20 20:43:13'),
(4, NULL, NULL, 'xvRqiPCuzmgOopixfV', 'e.nirujewa.7.49@gmail.com', 5, 'BlqTVrTFyBtqNcPkqM', 0, '2026-03-26 15:56:50', '2026-03-26 15:56:50'),
(5, NULL, NULL, 'BTEObSpmOykYvHQgSXF', 'a.s.u.b.aj.i79.2@gmail.com', 5, 'yWEXaPTuRwexpWOMkJF', 0, '2026-04-01 14:33:48', '2026-04-01 14:33:48'),
(6, NULL, NULL, 'FEVvBDuENxHUGccsUw', 'sev.onup.u.qo1.0@gmail.com', 5, 'uiKwGDqekoMzhwrXVwCFX', 0, '2026-04-09 11:50:33', '2026-04-09 11:50:33'),
(7, NULL, NULL, 'VPPNeKtELkElELUPhKMpmnUd', 'xuz.o.y.ifap.e58.4@gmail.com', 5, 'EGUzBhaXThHaLtnNVYOZt', 0, '2026-04-15 05:07:56', '2026-04-15 05:07:56'),
(8, NULL, NULL, 'VPPNeKtELkElELUPhKMpmnUd', 'xuz.o.y.ifap.e58.4@gmail.com', 5, 'EGUzBhaXThHaLtnNVYOZt', 0, '2026-04-15 05:08:00', '2026-04-15 05:08:00'),
(9, NULL, NULL, 'VPPNeKtELkElELUPhKMpmnUd', 'xuz.o.y.ifap.e58.4@gmail.com', 5, 'EGUzBhaXThHaLtnNVYOZt', 0, '2026-04-15 05:08:05', '2026-04-15 05:08:05'),
(10, NULL, NULL, 'Anya169Mt', '169@kirisbyforum.fun', 5, 'Hello folks! \r\nI came across a 169 interesting page that I think you should take a look at. \r\nThis platform is packed with a lot of useful information that you might find helpful. \r\nIt has everything you could possibly need, so be sure to give it a visit! \r\n<a href=https://thinkcomputers.org/best-gaming-laptops-in-2022/>https://thinkcomputers.org/best-gaming-laptops-in-2022/</a>\r\n \r\nFurthermore don\'t overlook, everyone, — one always can inside this article find responses to your the very complicated questions. The authors attempted — lay out all of the data using an extremely understandable way.', 0, '2026-04-24 13:29:15', '2026-04-24 13:29:15'),
(11, NULL, NULL, 'ZotYehkVwcaTIXNnQwL', 'e.qi.wes.us.u827@gmail.com', 5, 'HkMkcwvqaQGuGOXN', 0, '2026-05-06 18:16:28', '2026-05-06 18:16:28'),
(12, NULL, NULL, 'NwvnqVUymLMbOnQmL', 'gucelo.bito.ne38@gmail.com', 5, 'uYmxavdwZVKSFuZsQSNKJ', 0, '2026-05-07 06:55:03', '2026-05-07 06:55:03'),
(13, NULL, NULL, 'jNCnfdBQdgGYiefhdswvuO', 'y.e.zeya.gob.a.z.7.27@gmail.com', 5, 'GlDHhgNdcrmjHJydQGgfxHq', 0, '2026-05-09 13:14:57', '2026-05-09 13:14:57'),
(14, NULL, NULL, 'jNCnfdBQdgGYiefhdswvuO', 'y.e.zeya.gob.a.z.7.27@gmail.com', 5, 'GlDHhgNdcrmjHJydQGgfxHq', 0, '2026-05-09 13:14:59', '2026-05-09 13:14:59'),
(15, NULL, NULL, 'PVOtwMfuapfITcLKyNZlcf', 'z.ud.iwey.o.8.0@gmail.com', 5, 'iMkfwENkngdQmitOyRKfu', 0, '2026-05-09 22:02:32', '2026-05-09 22:02:32'),
(16, NULL, NULL, 'ykEddFkXaWehhqiRRlwRdXRl', 'u.b.o.p.u.q.u.dav.i.4.9.2@gmail.com', 5, 'lDCXhsjCiDQKoGUm', 0, '2026-05-29 04:00:18', '2026-05-29 04:00:18'),
(17, NULL, NULL, 'ArchieFub', 'jshfbsjgh@gmail.com', 5, 'Если нужны тематические площадки, выбирайте <a href=https://www.olx.ua/d/uk/obyavlenie/progon-hrumerom-dr-50-po-ahrefs-uvelichu-reyting-domena-IDXnHrG.html>базы форумов xrumer</a>, соответствующие вашей нише.', 0, '2026-08-17 12:41:35', '2026-08-17 12:41:35'),
(19, NULL, NULL, 'xXhUijyyXNuRhyomdYbTR', 'jimmy@genixconnectek.com', 5, 'xTOmlEegNCSjMWxpJVvzaGx', 0, '2026-08-17 22:20:39', '2026-08-17 22:20:39'),
(23, NULL, NULL, 'YPzzWsCRDqyjCSKUg', 'e.hp.a.tr.i.c.k.40@gmail.com', 5, 'KYwjBojSpzkVLzpoN', 0, '2026-08-18 02:23:47', '2026-08-18 02:23:47'),
(24, NULL, NULL, 'OIEOOxCOnmIRUAHTVWDm', 'barry@salinevalleyconcrete.com', 5, 'VggkadAMNAWFicUPOZKD', 0, '2026-08-18 02:38:06', '2026-08-18 02:38:06'),
(25, NULL, NULL, 'eythQhdnvuEmTrXku', 'jamjem@hotmail.com', 5, 'VyIbZPXGwFYCKcnouHbXrsI', 0, '2026-08-18 04:41:43', '2026-08-18 04:41:43'),
(27, NULL, NULL, 'BnXGNnxLoBRHPIqTP', 'rchappelear@bellsouth.net', 5, 'ZoFeJZcCwIBQazNvc', 0, '2026-08-18 17:53:53', '2026-08-18 17:53:53'),
(28, NULL, NULL, 'DqdVvqJUvSSHFkJHsmrKD', 'r.peytavi@gmail.com', 5, 'offxSPayZqEMZsoK', 0, '2026-08-19 01:17:05', '2026-08-19 01:17:05'),
(29, NULL, NULL, 'SpVdawpXgrExzqvj', 'david.wilson11@btinternet.com', 5, 'kROFqNfGLAaqKEgjwKXNNP', 0, '2026-08-19 03:31:35', '2026-08-19 03:31:35'),
(30, NULL, NULL, 'NbbphkrYbCRrGRLabkxaUJTW', 'g.r.an.t.l.a.m.ber.t.a.t.l@gmail.com', 5, 'AqAbmczUCvMluWcCMTDD', 0, '2026-08-19 03:57:43', '2026-08-19 03:57:43'),
(31, NULL, NULL, 'ZAwXkBsDQYoGqViuPoV', 'rpeyta.vi@gmail.com', 5, 'nqtwVfoBadWFBMKshV', 0, '2026-08-19 04:36:29', '2026-08-19 04:36:29'),
(33, NULL, NULL, 'ZGYtMFQQXeoijCPjBGD', 'pinedamarydelia70@yahoo.com', 5, 'eIQAwZxyfktPRFpTFFOb', 0, '2026-08-19 09:30:41', '2026-08-19 09:30:41'),
(34, NULL, NULL, 'hILOLWdQnCbtCnXwXbAPesaj', 'finance@korper.nl', 5, 'mkkFrAMfhLvjMYtGHMI', 0, '2026-08-19 12:36:13', '2026-08-19 12:36:13'),
(35, NULL, NULL, 'gENtIQjxCGaKVFuTWlyxPs', 'huetu@yahoo.com', 5, 'NZgyNaqMlVLOOEPIMV', 0, '2026-08-19 16:36:32', '2026-08-19 16:36:32'),
(40, NULL, NULL, 'AFLmsEukqEIdPFSKjqAxAa', 'walk.i.n.g.vult.u.r.e@gmail.com', 5, 'RntCaEmaGcOZbfBzN', 0, '2026-08-19 21:47:34', '2026-08-19 21:47:34'),
(47, NULL, NULL, 'IzjfywxWgfDOfkhqLubv', 'ebwaltman@cox.net', 5, 'UHzesukMSSmAwAcAKLcyN', 0, '2026-08-20 23:50:44', '2026-08-20 23:50:44'),
(49, NULL, NULL, 'MxNLuOVPsRSkDwCTbazty', 'colonr02@sunyjcc.edu', 5, 'RbHWapogOYtjRweZj', 0, '2026-08-21 02:09:13', '2026-08-21 02:09:13'),
(50, NULL, NULL, 'BPLRHXypBvsGoqGocFF', 'schdardenburdenhardenbat@outlook.com', 5, 'tPpFPVUVDFzfQBASwfd', 0, '2026-08-21 13:19:44', '2026-08-21 13:19:44'),
(51, NULL, NULL, 'nYUSGLNnyLqtxAcCcR', 'andrea@villasgc.com', 5, 'qxgpolfEbrYHFlZEqcFfzvI', 0, '2026-08-21 14:24:49', '2026-08-21 14:24:49'),
(52, NULL, NULL, 'xtNaHkVNGYOeQUHG', 'support@korper.nl', 5, 'jlRjtwuSFbArpswJCddaQS', 0, '2026-08-21 15:18:24', '2026-08-21 15:18:24'),
(55, NULL, NULL, 'dGkDECJoVKNPerTd', 'notifications@korper.nl', 5, 'yaHudCtdkqhDOFBDhaMeN', 0, '2026-08-21 20:13:19', '2026-08-21 20:13:19'),
(56, NULL, NULL, 'UMGsTqReASXxpugkkJA', 'm.el.i.s.sam.a.h.a.d.eo2@gmail.com', 5, 'KghWXbIDlyYhWVlyFYkSp', 0, '2026-08-21 20:36:49', '2026-08-21 20:36:49'),
(57, NULL, NULL, 'PaLEPhoBGzIkXIJc', 'jun.o.eli.sa.b.e.t.h@gmail.com', 5, 'dkPnEXewyxIiQHTvarmvYhlA', 0, '2026-08-21 21:23:30', '2026-08-21 21:23:30'),
(58, NULL, NULL, 'StDByUUKQWFkIHtpvvC', 'k.atr.ozebo.om@gmail.com', 5, 'LdALZKeFOyqMABKL', 0, '2026-08-21 22:41:34', '2026-08-21 22:41:34'),
(61, NULL, NULL, 'iOixveBBVzeuFCxGH', 'vi.co.r.a.qom.i.956@gmail.com', 5, 'WwAolPvdtrrtdsyl', 0, '2026-08-23 17:19:52', '2026-08-23 17:19:52'),
(65, NULL, NULL, 'nkDdCAVyphmfREbyV', 'theresakim329@hotmail.com', 5, 'LgibWKjWWWMfCzwdgSr', 0, '2026-09-07 02:03:12', '2026-09-07 02:03:12'),
(66, NULL, NULL, 'zFokbVXTpstGfQSnA', 'hhh.9606.0.7@gmail.com', 5, 'DsYsNtWgHlfoqCqCSu', 0, '2026-09-07 12:06:51', '2026-09-07 12:06:51'),
(71, NULL, NULL, 'qRHXmUsiDDdDoesDZoqqR', 'katie.westlake@gupuds.com', 5, 'GeQTMLFomBCxaGyabKLNyN', 0, '2026-09-07 18:23:53', '2026-09-07 18:23:53'),
(73, NULL, NULL, 'yTaVEaZsARDLRgyIr', 'christinastevenson@verizon.net', 5, 'ogiMpoufjbtbudgJZa', 0, '2026-09-08 00:30:24', '2026-09-08 00:30:24'),
(76, NULL, NULL, 'pmiGmPBuzGfSopHjWt', 'onebzmama@yahoo.com', 5, 'bPbdiwTawVGySfVyabxyUxe', 0, '2026-09-08 22:59:47', '2026-09-08 22:59:47'),
(77, NULL, NULL, 'mMAdrTjqThSZgrvtGgjZMzq', 'pearl.liao@sigmatronintl.com', 5, 'UVuoQVsqAtOdrmLDerOC', 0, '2026-09-08 23:18:29', '2026-09-08 23:18:29'),
(84, NULL, NULL, 'YcasOZhSgtAZHuNKTbRnNX', 'melilayne@yahoo.com', 5, 'PkabweVPHbOtuiOnh', 0, '2026-09-09 21:07:10', '2026-09-09 21:07:10'),
(92, NULL, NULL, 'kAdyTINPGOLcVOeqWwBcxk', 'bami@jps.net', 5, 'dRkXhKmLAwYwhEdVjic', 0, '2026-09-10 15:07:29', '2026-09-10 15:07:29'),
(93, NULL, NULL, 'qIRFSCBpUcWOqgUwuuy', 'kweiland57@hotmail.com', 5, 'EGBVVtbRkOJjSsQLhdJ', 0, '2026-09-10 16:49:34', '2026-09-10 16:49:34'),
(94, NULL, NULL, 'hqRkxsTeuIEHoloXOAyyLgmR', 'j.os.add.e.o@gmail.com', 5, 'zdGQjWdcvACHWRyiRkIz', 0, '2026-09-10 19:47:24', '2026-09-10 19:47:24'),
(97, NULL, NULL, 'UyZQKAadylIFwinPWyKUUSO', 'nedra.steele@fox.com', 5, 'DSrGmtJugwDKwzmQJTKFsBFD', 0, '2026-09-10 20:52:11', '2026-09-10 20:52:11'),
(99, NULL, NULL, 'PJUMmNIuGoMVQRcdfYntzHm', 'ken.ne.dy.l.aw.67@gmail.com', 5, 'XCFuoBdjMsWmbfAGEj', 0, '2026-09-10 22:31:48', '2026-09-10 22:31:48'),
(100, NULL, NULL, 'teMacCFXmeKDgMnDZM', 'patrick.wiersdorf@web.de', 5, 'NXyogVpaLsNyFtcbMPacfFF', 0, '2026-09-10 23:10:35', '2026-09-10 23:10:35'),
(101, NULL, NULL, 'AEAugafVTtItbIUpGf', 'hanan-tahat@hotmail.de', 5, 'wxjSTkBwyVIxojmlnyFunmG', 0, '2026-09-10 23:45:26', '2026-09-10 23:45:26'),
(102, NULL, NULL, 'RSCWmCLOeclLUTTwEYDE', 'sled_driver@yahoo.com', 5, 'sVLKtVyNoKJjbHOIL', 0, '2026-09-11 00:22:43', '2026-09-11 00:22:43'),
(104, NULL, NULL, 'xcNrKDLjObcPyjZBHcGyR', 'sdchern@aol.com', 5, 'tfLlUiTALSFpZFRYn', 0, '2026-09-11 01:34:48', '2026-09-11 01:34:48'),
(108, NULL, NULL, 'iiLWDPElCetogcoFaiv', 'm.molnar@house-of-communication.com', 5, 'niGxexuEUsHhbCtL', 0, '2026-09-11 08:26:11', '2026-09-11 08:26:11'),
(109, NULL, NULL, 'GwXDzYftwJcOJuJxhJc', 'igor.tvaroska@marketup.cz', 5, 'NJALiTmlSpkvRBUUjRW', 0, '2026-09-11 08:40:47', '2026-09-11 08:40:47'),
(113, NULL, NULL, 'ISXUmBGhUfllrsUJzsCl', 'michal.barta@marketup.cz', 5, 'oyaewZvAFbTsajYii', 0, '2026-09-11 09:44:24', '2026-09-11 09:44:24'),
(114, NULL, NULL, 'ArkMbkwvokCKbAIgWGA', 'd.gonzalezmedina@house-of-communication-external.com', 5, 'PyhNiTjCLrsRFAfbNktqYKXL', 0, '2026-09-11 09:47:33', '2026-09-11 09:47:33'),
(115, NULL, NULL, 'HzQwKfvPdqHRKNnYQV', 'k.peschke@house-of-communication.com', 5, 'oCihuGPdbxpQpvYh', 0, '2026-09-11 09:54:53', '2026-09-11 09:54:53'),
(116, NULL, NULL, 'JrYwOlpTqBystgcAsl', 'michal.vrtiska@marketup.cz', 5, 'liHvLaJNJiLhGQNAlm', 0, '2026-09-11 10:00:09', '2026-09-11 10:00:09'),
(120, NULL, NULL, 'oxwmGcaBrvoPlyewVOlcB', 'r.ey.es.c.arr.a.s.coj.av.ier39@gmail.com', 5, 'jnhaDmhUkrQURjKmslrYZn', 0, '2026-09-11 21:39:22', '2026-09-11 21:39:22'),
(121, NULL, NULL, 'OYjHEpyXxQtHrCOxaQL', 'elisa.bustos@yahoo.com', 5, 'skxUjfUzOeWnaZRlArVypNqj', 0, '2026-09-11 21:48:22', '2026-09-11 21:48:22'),
(123, NULL, NULL, 'GdPywxnChPzuOsInQB', 'ramch.os.afe.t.y@gmail.com', 5, 'LZcIUCrUWWAlRGAoKsaGG', 0, '2026-09-12 02:30:20', '2026-09-12 02:30:20'),
(124, NULL, NULL, 'CvUbTwpoPVXqgDIhm', 'alevon@hotmail.com', 5, 'CoNjXNZlteCgplYMMmGMVm', 0, '2026-09-12 03:42:13', '2026-09-12 03:42:13'),
(125, NULL, NULL, 'OjPfpYbBiCkUYKKzNdRxz', 'kellyhabr@aol.com', 5, 'xjUsUeJhCmawpIIch', 0, '2026-09-13 02:24:33', '2026-09-13 02:24:33'),
(126, NULL, NULL, 'TcLmFXEIIDZkqlELnNIrYFQQ', 'gf6g5aewq@mozmail.com', 5, 'nIzfsIvnPWRPiilKgHWtOBg', 0, '2026-09-13 02:58:22', '2026-09-13 02:58:22'),
(129, NULL, NULL, 'GanmOjBLgpWrmeAztcUze', 'norrisa@wcschools.com', 5, 'uKdzKFHeHTkMtLvuTmyDAo', 0, '2026-09-13 11:08:49', '2026-09-13 11:08:49'),
(131, NULL, NULL, 'yEcpnwKWIpsobbcAYROJOed', 'caspar-voght@gmx.de', 5, 'vvyGtpNPdLOEVeshjxsNg', 0, '2026-09-13 18:05:48', '2026-09-13 18:05:48'),
(142, NULL, NULL, 'zvgSlFkVgrylMLDyUF', 'hendrik-morsch@gmx.de', 5, 'qBrZZaRBFgkyoNdZ', 0, '2026-09-30 15:23:04', '2026-09-30 15:23:04'),
(145, NULL, NULL, 'yaLzpXRvCDRjqgzipmaEo', 'carrie.kavalauskas@jockey.com', 5, 'JRkVICfXYHXDDkOsFqVrbR', 0, '2026-09-30 21:21:48', '2026-09-30 21:21:48'),
(150, NULL, NULL, 'vuNlfnpZkbqGsFHZARRiA', 'mlabundis@hotmail.com', 5, 'PHbmvjgCqejtYWGsqQ', 0, '2026-10-01 08:53:18', '2026-10-01 08:53:18'),
(152, NULL, NULL, 'IZCklbfWofYODjLNdIp', 'mdan97@outlook.de', 5, 'dhXLkKLMXFhGaWgRnqxXMLNI', 0, '2026-10-01 17:59:25', '2026-10-01 17:59:25'),
(154, NULL, NULL, 'NDXIMYlMnnRoYyuYQ', 'j.martinez@ksiautoparts.com', 5, 'YldiWxHqSEqxZgXhFbb', 0, '2026-10-01 22:04:02', '2026-10-01 22:04:02'),
(156, NULL, NULL, 'KMIDYyXfvpfXWwGBmlJgx', 'r.one.m.a.r.e.s.195.9@gmail.com', 5, 'ZiHWpXrErxEOCtwySsi', 0, '2026-10-02 02:05:01', '2026-10-02 02:05:01'),
(159, NULL, NULL, 'GmrxsfwPkbMuwUkEJlmECuUn', 'pennie.doddington@ahmadtea.com', 5, 'UiazArIUwjcYVTAYkwRgZnfb', 0, '2026-10-02 16:30:49', '2026-10-02 16:30:49'),
(160, NULL, NULL, 'hHeUBUDpbNjTCWKFNVpViWu', '9196735811@txt.att.net', 5, 'hkGluflagUTRpGfiAUTiuc', 0, '2026-10-02 19:06:54', '2026-10-02 19:06:54'),
(163, NULL, NULL, 'GYXwBUrjcrttdSYIvI', 'terrydills@yahoo.com', 5, 'IdYGmIEdjsMBOpmwZmI', 0, '2026-10-03 00:46:18', '2026-10-03 00:46:18'),
(165, NULL, NULL, 'cQhcPntiYhTHfdhZePiz', 'ta.lkto.t.o.nya@gmail.com', 5, 'lrenqwtrmjTiSqADNpG', 0, '2026-10-03 14:47:55', '2026-10-03 14:47:55'),
(174, NULL, NULL, 'cnnmzYrDTfRGodtkeV', 'pascal.minje@winterhalter.de', 5, 'HAJUPnDgHORFJwdUWFRVlXrd', 0, '2026-10-05 16:04:53', '2026-10-05 16:04:53'),
(177, NULL, NULL, 'CqNmpdkRTlNKnKTiq', 'j.acob.26.9.3@gmail.com', 5, 'dKhvUnqUPoWuifqePAxX', 0, '2026-10-05 22:39:55', '2026-10-05 22:39:55'),
(178, NULL, NULL, 'rrAevWuMoQzfdaDuSOH', 'carly.mcdonald@ethanallen.com', 5, 'syIsFKSZXeMwEnxZK', 0, '2026-10-05 23:58:44', '2026-10-05 23:58:44'),
(180, NULL, NULL, 'yjMubunKqCiuAhuwwdSaWs', 'step.he.nta.yl.o.rit31.0@gmail.com', 5, 'WMHjJwiJxBAdtNYSTMSp', 0, '2026-10-06 04:30:06', '2026-10-06 04:30:06'),
(181, NULL, NULL, 'HGuLsjdCgqMmUVrathTIRDr', 'jeff_pringle@hotmail.com', 5, 'ZDqAPepIuWBxfNKp', 0, '2026-10-06 11:29:28', '2026-10-06 11:29:28'),
(182, NULL, NULL, 'LlDgAhbzqWPwhdMEJt', 'marc@monboulengier.be', 5, 'styGhnvXbRviTmdUB', 0, '2026-10-06 15:10:10', '2026-10-06 15:10:10'),
(183, NULL, NULL, 'yKuRUnNkxunkBlAPX', 'rdsandjs@yahoo.com', 5, 'vRxEesoGGfDNKIxtCWXYmlRP', 0, '2026-10-06 22:09:54', '2026-10-06 22:09:54'),
(184, NULL, NULL, 'SYCPwVkOIGCIVpDp', 'mandy.faulk@clearesult.com', 5, 'zeLtMLiYoHazTdLpMvxsKP', 0, '2026-10-06 22:49:41', '2026-10-06 22:49:41'),
(187, NULL, NULL, 'WIpsjKtheDSJIQkwGIs', 'fanny1205@gmx.de', 5, 'sRsyFtOnUzyTxFiLDBHOye', 0, '2026-10-20 14:19:56', '2026-10-20 14:19:56'),
(190, NULL, NULL, 'cARaifhnfTbWdsxRS', 'ken_mcclung@msn.com', 5, 'KZRUaoHJqxJpmCzFP', 0, '2026-10-21 00:10:07', '2026-10-21 00:10:07'),
(191, NULL, NULL, 'cARaifhnfTbWdsxRS', 'ken_mcclung@msn.com', 5, 'KZRUaoHJqxJpmCzFP', 0, '2026-10-21 00:10:12', '2026-10-21 00:10:12'),
(196, NULL, NULL, 'SuKfamGNDEPfBkZj', 'mztrish1@yahoo.com', 5, 'tlJhTcLDRaCCLDgWuCgG', 0, '2026-10-21 23:30:20', '2026-10-21 23:30:20'),
(198, NULL, NULL, 'RcwFfXgyVTIDxjcMEHl', 'kirsty.parker@knightsplc.com', 5, 'etwbPrXzAeYptViBp', 0, '2026-10-22 12:38:08', '2026-10-22 12:38:08'),
(200, NULL, NULL, 'XagIulzZzTsowATzZVwg', 'mikegouse@outlook.com', 5, 'vKbabbIYgjXQbDUpmhRBxZ', 0, '2026-10-23 01:02:38', '2026-10-23 01:02:38'),
(203, NULL, NULL, 'IFfTwpLfVZDmizLhekHRw', 'hcho.l.m.e.s.8@gmail.com', 5, 'mLJboJYnwxFoOxkRqlbuit', 0, '2026-10-24 04:47:40', '2026-10-24 04:47:40'),
(207, NULL, NULL, 'lqmzLqaGliWDOGlzYxvHWsu', 'charles.houk1483@gmx.net', 5, 'YELreUjRPrpkVjMIy', 0, '2026-10-25 07:15:19', '2026-10-25 07:15:19'),
(209, NULL, NULL, 'NxQZIehngCzeSZsHUK', 'ome.n.u.z.a.gu789@gmail.com', 5, 'LSPYxTVWjuFQrbgWNq', 0, '2026-10-25 19:19:30', '2026-10-25 19:19:30'),
(210, NULL, NULL, 'BLjFTAIqEXaPqPDQB', 'camer.o.n.ke.nne.dy1551@gmail.com', 5, 'HKHYoxNKqSQQgZCz', 0, '2026-10-25 21:14:34', '2026-10-25 21:14:34'),
(213, NULL, NULL, 'SXITjANFPOdreFmHqAxLJqVT', 'bonniebasics@yahoo.com', 5, 'QltNiIZCPsbmmOpS', 0, '2026-10-26 11:20:56', '2026-10-26 11:20:56'),
(214, NULL, NULL, 'isvrIEYSQKvKBsbHoCXzxpdZ', 'mee.t.s.h.a.r.m.a1.1.3.0@gmail.com', 5, 'ZAwBKQMoTzVineXOlFJLDUaY', 0, '2026-10-26 20:03:02', '2026-10-26 20:03:02'),
(215, NULL, NULL, 'AABJXJzSIxzWxdyRo', 'orders.olivitodentistry@bellnet.ca', 5, 'ZKgThUYyydpPAHglQ', 0, '2026-10-26 22:33:32', '2026-10-26 22:33:32'),
(216, NULL, NULL, 'ZhehrRDbgEKEixYhuTYY', 'bruce.delmonico@yale.edu', 5, 'vBOyWEXVpwFzJZcO', 0, '2026-10-26 23:49:33', '2026-10-26 23:49:33'),
(219, NULL, NULL, 'BKccvhhBdBvoDnoJ', 'januszd@bellsouth.net', 5, 'eCVuSTPtlHWrZpxsgOljv', 0, '2026-10-27 02:45:20', '2026-10-27 02:45:20'),
(221, NULL, NULL, 'DVXbboOxAoqemWWSXhj', 'omid.haiati@koester-bau.de', 5, 'NkJNGGtyHtuXcBCwLl', 0, '2026-10-27 13:24:07', '2026-10-27 13:24:07'),
(222, NULL, NULL, 'BePSIBdjTvqHXIujot', 'julia.glock@peri.com', 5, 'gasfbhhsvybiplETwHBdIF', 0, '2026-10-27 15:40:36', '2026-10-27 15:40:36'),
(223, NULL, NULL, 'Robertvus', 'kelp-rare-abroad@duck.com', 5, 'Your thought-provoking blog frequently delights readers by offering detailed analysis and accessible explanations, making it a go-to source for expert opinions on emerging topics, and I would be intrigued to see you examine the relationship between these concepts and forward-thinking developments, such as data science, while utilizing your exceptional talent for uncovering insights to shed light the most important questions of our time, and I value the thoughtful perspectives you regularly provide, and I eagerly anticipate your next post, which will undoubtedly be every bit as informative.  \r\n \r\n<a href=\"https://www.kndcarhire.com/2024/09/26/hello-world/\">kndcarhire.com</a>', 0, '2026-10-27 16:16:48', '2026-10-27 16:16:48'),
(226, NULL, NULL, 'xOXmfWtVtXxxjKtHamHpK', 'julianna.baudo@mtouton.com', 5, 'SJrJbOrNCbzJABJRkNAlzZPg', 0, '2026-10-27 21:49:09', '2026-10-27 21:49:09'),
(227, NULL, NULL, 'nZriXxxTulNwjZHpEFhGcW', 'a.u.ne.ew.ile.y.5.1@gmail.com', 5, 'gTLZVAiUgclQbVEXMrVef', 0, '2026-10-27 23:48:41', '2026-10-27 23:48:41'),
(228, NULL, NULL, 'fILjxolmcTGFTKyVOPaULNTf', 'tighewalker@comcast.net', 5, 'IcBuqNTjyQruaSVMMXBhRyL', 0, '2026-10-28 00:07:58', '2026-10-28 00:07:58'),
(229, NULL, NULL, 'FHkeyOZqlZABhFMWrKisOHOf', 'jacksen98@hotmail.com', 5, 'iyUCjaZjkqUtNvvIHalxuaE', 0, '2026-10-28 02:15:14', '2026-10-28 02:15:14'),
(230, NULL, NULL, 'nrdozypMytJxWDNfEOnJj', 'krzemien2002@yahoo.com', 5, 'UDxqVEiYGJJKlpgGlnt', 0, '2026-10-28 06:38:51', '2026-10-28 06:38:51'),
(232, NULL, NULL, 'KYDYqDbkMCjKpwQK', 'roland.bosch@wolff-mueller.de', 5, 'FIPfAOFyIZqKPbtgg', 0, '2026-10-28 14:37:18', '2026-10-28 14:37:18'),
(235, NULL, NULL, 'zuZpkrGFBHIItNkNIML', 'eclipgirl61@icloud.com', 5, 'xrQMrmvhMGZrJSgzOdR', 0, '2026-10-28 22:05:48', '2026-10-28 22:05:48'),
(237, NULL, NULL, 'MxaZkkMljcieqkrJ', 'sp.e.ci.al.t.y.re.m.oval@gmail.com', 5, 'ImgFqDOcvGavwVdlkNfNoZ', 0, '2026-10-29 14:46:42', '2026-10-29 14:46:42'),
(239, NULL, NULL, 'hrfbVAkOcfIiuhmoBbiEXgYk', 'n.u.ca.la.deruw.6.66@gmail.com', 5, 'tqSJGPZnqYqiptNlpmjVXMjK', 0, '2026-10-30 02:19:51', '2026-10-30 02:19:51'),
(240, 278, NULL, 'Wqdgbghe Yatmy', 've.n.avor.u.x358@gmail.com', 5, 'ErOMTeFlQEZJjrpiT', 0, '2026-11-23 23:51:52', '2026-11-23 23:51:52'),
(241, 279, NULL, 'Bpfj Nhqslo', 's.pi.es.d.e.e@gmail.com', 5, 'JhxLcuVTDVjBAQxJTUs', 0, '2026-11-24 12:50:04', '2026-11-24 12:50:04'),
(242, NULL, NULL, 'YYonyDoLNkiJFhkMHrywJL', 'dorit.schulze@doka.com', 5, 'SMBTsiHJIIjwskcQlaLVr', 0, '2026-11-24 17:37:31', '2026-11-24 17:37:31'),
(243, 281, NULL, 'Qguokitc Xfhppv', 'vik.r.a.m.u.p.pa.l@gmail.com', 5, 'UflEicVYIGEwgNbQJKDrml', 0, '2026-11-24 23:33:29', '2026-11-24 23:33:29'),
(244, 282, NULL, 'Mzde Idjdia', 'je.anett.ear.ch.u.l.e.ta53@gmail.com', 5, 'aYCBMluYqatzMWrnrrU', 0, '2026-11-25 00:24:26', '2026-11-25 00:24:26'),
(245, 283, NULL, 'Nzozhgyf Xjlkhob', 'e.r.goe.t.z@gmail.com', 5, 'iklrNIIIWwWSsbUKT', 0, '2026-11-25 06:07:13', '2026-11-25 06:07:13'),
(246, 284, NULL, 'Iwlrdqcy Vzutsckq', 'mikew@crawlspaceninja.com', 5, 'VKMFcdqtuREeHoWiUPtktAg', 0, '2026-11-25 21:11:17', '2026-11-25 21:11:17'),
(247, 285, NULL, 'Krjslblk Pvwfu', 'mirkolemm@kabelmail.de', 5, 'xJdNnogMKykOMuGtPDzihA', 0, '2026-11-25 23:34:34', '2026-11-25 23:34:34'),
(248, NULL, NULL, 'GJyBhQhXiReZHopXxQeDE', 'mi.n.k.at.em.ol.de.r@gmail.com', 5, 'nsFdvZiOwIMhwxbChZMQEoWJ', 0, '2026-11-26 01:19:11', '2026-11-26 01:19:11'),
(249, 287, NULL, 'Cijdrll Ejuzwc', 'terancepeck1@hotmail.ca', 5, 'hwBBKMrKxtpoPECPnnnbH', 0, '2026-11-26 06:48:07', '2026-11-26 06:48:07'),
(250, 288, NULL, 'Nfui Bxoqgxzxx', 'nels.o.nnyland@gmail.com', 5, 'OHSaxYBRDSPFOpxXPLQFxcd', 0, '2026-11-26 09:09:34', '2026-11-26 09:09:34'),
(251, NULL, NULL, 'CeRhiCESXXGsuJyI', 'elke.koehnlein@schwaebisch-hall.de', 5, 'HmxfEEsFPfZlkmMyIgWSIvZX', 0, '2026-11-26 17:34:46', '2026-11-26 17:34:46'),
(252, 289, NULL, 'Vngys Opfzwp', 'floorzandmore@outlook.com', 5, 'ZtelJuuNLLBUqAvfpQnad', 0, '2026-11-27 02:40:30', '2026-11-27 02:40:30'),
(253, 290, NULL, 'Dntz Zmfkeyl', 'romana.schoeser@tyrolit.com', 5, 'JkXvKLQsdxvPIPRwasY', 0, '2026-11-27 15:34:43', '2026-11-27 15:34:43'),
(254, 291, NULL, 'Kmboxy Zqqnku', 'thomas.burkhardt@fein.de', 5, 'KqGPINpamrIKWFbFxkUy', 0, '2026-11-27 16:57:59', '2026-11-27 16:57:59'),
(255, 292, NULL, 'Mwjetutf Snhnphfd', 'elliott.caldwell@hometeamvr.com', 5, 'RmeNNLnYthRHzEOopwIDr', 0, '2026-11-27 21:03:33', '2026-11-27 21:03:33'),
(256, 293, NULL, 'Sjxvdoyh Aqmzofwy', 'kellie_kono@yahoo.com', 5, 'tgqNxVPFHYZZLpXEsmcVOGhV', 0, '2026-11-27 23:54:00', '2026-11-27 23:54:00'),
(257, 294, NULL, 'Xbgwcz Ufaswdvjc', 'ben@phillips2025.com', 5, 'kESQsHHdeRXHBJSyHyvNTmK', 0, '2026-11-28 03:56:59', '2026-11-28 03:56:59'),
(258, NULL, NULL, 'sHkDIhIogSJFEQEyOZRKVjyF', 'dynamiclandscapellc@comcast.net', 5, 'OnAQfJHjLlFqIJgtGXI', 0, '2026-11-28 05:21:35', '2026-11-28 05:21:35'),
(259, 296, NULL, 'Rcrzw Nwmhtu', 'sierra.renfro@yahoo.com', 5, 'oOSAiXJAamWUzpwSNIUrcz', 0, '2026-11-28 07:46:34', '2026-11-28 07:46:34'),
(260, 297, NULL, 'Ftinbypu Cnjjiif', 'jg.kuipers@web.de', 5, 'IcfxejuHymLccFlKUb', 0, '2026-11-28 17:31:11', '2026-11-28 17:31:11'),
(261, 298, NULL, 'Vtkplfkl Npiwadha', 'b.rad.yarm.str.o.ng.33@gmail.com', 5, 'YXnwDqMcRtZnAeNYDkSgXsIH', 0, '2026-11-28 18:23:57', '2026-11-28 18:23:57'),
(262, NULL, NULL, 'kTOzIrfcvFdLDzSsgGNy', 'r.woch@web.de', 5, 'uWkTvBNrfzEYwaUTkptu', 0, '2026-11-28 20:40:19', '2026-11-28 20:40:19'),
(263, 300, NULL, 'Ueth Zxrju', 'nw.i.t.tsc.h.e.ck@gmail.com', 5, 'nFcRNFbWMSLFJCUgQuol', 0, '2026-11-29 05:07:40', '2026-11-29 05:07:40'),
(264, NULL, NULL, 'KqCrxsCiVWlAaYhdKzgn', '5028030380@tmomail.net', 5, 'rcYRzTSFdmQLTnDCfUAyE', 0, '2026-11-29 07:15:30', '2026-11-29 07:15:30'),
(265, 303, NULL, 'Xtuxopq Azebxc', 'zile.nike.c98@gmail.com', 5, 'mySXalzBleeKoFkIALcFe', 0, '2026-11-30 03:03:54', '2026-11-30 03:03:54'),
(266, 348, NULL, 'Piivlxn Sblfcex', 'lena.stiglbauer@linhardt.com', 5, 'ojvqHDORudhWIENnA', 0, '2026-11-30 15:32:49', '2026-11-30 15:32:49'),
(267, 378, NULL, 'Mugq Rppzmc', 'michael.elefante@hometeamvr.com', 5, 'furgDSeIlLiawFlFBsqEt', 0, '2026-11-30 21:41:10', '2026-11-30 21:41:10'),
(268, 383, NULL, 'Vogyhisp Qfcfz', 'carmen@hometeamvr.com', 5, 'cugDbmxTGDmIMqVjuQHsiUfd', 0, '2026-11-30 22:30:55', '2026-11-30 22:30:55'),
(269, NULL, NULL, 'fMRSdcooIBZwiyuLqVPIRdc', 'sheastie@myus.com', 5, 'ejqurnjTaljnRyWnFgUKjfB', 0, '2026-11-30 22:52:15', '2026-11-30 22:52:15'),
(270, 404, NULL, 'Tvtjse Caxdtijjk', 'teacher0527@sbcglobal.net', 5, 'TADBseUwnxlGHAXFVUy', 0, '2026-12-01 01:22:23', '2026-12-01 01:22:23'),
(271, 419, NULL, 'Erbzbkq Eydptbb', 'ed.po.u.l.l.a.rd@gmail.com', 5, 'uBjtFlSiBqNsnaIV', 0, '2026-12-01 03:06:04', '2026-12-01 03:06:04'),
(272, 421, NULL, 'Vihjyeu Rshebwlxx', 'barnesperformance@icloud.com', 5, 'JjEyooneRwRPjQdqV', 0, '2026-12-01 03:30:26', '2026-12-01 03:30:26'),
(273, NULL, NULL, 'ezIzhHjlCdxxyqYecksUQq', 'winklerph@gci.net', 5, 'XJlwhYoRKTlQWHFSofZVGKr', 0, '2026-12-01 05:15:17', '2026-12-01 05:15:17'),
(274, NULL, NULL, 'XlQWzizGZvhcIIvHeRs', 's.or.aselo42.6@gmail.com', 5, 'LwXwvtAbUoQFDeqFPB', 0, '2026-12-01 07:51:05', '2026-12-01 07:51:05');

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
(278, 'Wqdgbghe Yatmy', 've.n.avor.u.x358@gmail.com', 'user', 'active', NULL, '$2y$10$w2lQZT7axJnVNdlVUI78MuMEwcCCMpeV7RfE7dS5NfOcSxeZ1zBlC', NULL, '2026-11-23 23:51:43', '2026-11-23 23:52:00', '7740575831', '31/05/1970', '1970-05-31', '00:00:00', 0),
(279, 'Bpfj Nhqslo', 's.pi.es.d.e.e@gmail.com', 'user', 'active', NULL, '$2y$10$UZqSy3qmjK6YGL6e0PMCU..ihYkOX307ZTrbzNWXDaGlFuR5OMbA2', NULL, '2026-11-24 12:50:01', '2026-11-24 12:50:10', '9713569819', '31/05/1970', '1970-05-31', '00:00:00', 0),
(280, 'Nzmrw Pybtdmq', 'dorit.schulze@doka.com', 'user', 'active', NULL, '$2y$10$DtnA2IDYQkhOYaXzQaZPTuavNxU1auS7srzRQv1FKYvyorQSiNHYS', NULL, '2026-11-24 17:37:39', '2026-11-24 17:37:39', '3153415955', '31/05/1970', '1970-05-31', '00:00:00', 0),
(281, 'Qguokitc Xfhppv', 'vik.r.a.m.u.p.pa.l@gmail.com', 'user', 'active', NULL, '$2y$10$jknKJ5L8.NGF6H4cJGKm5epCs434KFX8uJYFgTv8h5.tsLnqG5R6m', NULL, '2026-11-24 23:33:20', '2026-11-24 23:33:34', '3164396148', '31/05/1970', '1970-05-31', '00:00:00', 0),
(282, 'Mzde Idjdia', 'je.anett.ear.ch.u.l.e.ta53@gmail.com', 'user', 'active', NULL, '$2y$10$3V/YWZfq.WEiIzmYlAH9sujoDYV83czqONto5ZFMlJ1dwlipiZeH6', NULL, '2026-11-25 00:24:18', '2026-11-25 00:24:30', '7795794078', '31/05/1970', '1970-05-31', '00:00:00', 0),
(283, 'Nzozhgyf Xjlkhob', 'e.r.goe.t.z@gmail.com', 'user', 'active', NULL, '$2y$10$gmENacQJ09WZVw5jg0FE2uWM/mutDSBBjBPB867UTwmbVZ0lhNS7.', NULL, '2026-11-25 06:07:09', '2026-11-25 06:07:09', '2908590616', '31/05/1970', '1970-05-31', '00:00:00', 0),
(284, 'Iwlrdqcy Vzutsckq', 'mikew@crawlspaceninja.com', 'user', 'active', NULL, '$2y$10$tdjHkf3T5zf8p8fYSGT9h.BcSUi8/TQ3CMUvOQmSVTZon3M6bjlMy', NULL, '2026-11-25 21:11:11', '2026-11-25 21:11:30', '3682229363', '31/05/1970', '1970-05-31', '00:00:00', 0),
(285, 'Krjslblk Pvwfu', 'mirkolemm@kabelmail.de', 'user', 'active', NULL, '$2y$10$G6mFkU46szojd8q4/Rj9Sum4Ht/llrwxu9B8.WxCeKNcNVjZowu2m', NULL, '2026-11-25 23:34:31', '2026-11-25 23:34:45', '6810221576', '31/05/1970', '1970-05-31', '00:00:00', 0),
(286, 'Fapmq Myapwd', 'mi.n.k.at.em.ol.de.r@gmail.com', 'user', 'active', NULL, '$2y$10$muCsduzmggNjwihkDi98ieNiOxKThW3ZMcrls7ff8jb0ThXhz0Q4W', NULL, '2026-11-26 01:19:21', '2026-11-26 01:19:21', '2443863422', '31/05/1970', '1970-05-31', '00:00:00', 0),
(287, 'Cijdrll Ejuzwc', 'terancepeck1@hotmail.ca', 'user', 'active', NULL, '$2y$10$.X1n3pmaEvFZL3yeA8ZDDeMAEWjRWTMvzIhQF1pBAO9TZZeWpKS.2', NULL, '2026-11-26 06:48:04', '2026-11-26 06:48:15', '8212754387', '31/05/1970', '1970-05-31', '00:00:00', 0),
(288, 'Nfui Bxoqgxzxx', 'nels.o.nnyland@gmail.com', 'user', 'active', NULL, '$2y$10$XOG4DB/Iu8UR3BzPHEYEI.l4zX2mgCUtM/oIj7.jqzpCIVRTMw1ae', NULL, '2026-11-26 09:09:28', '2026-11-26 09:09:39', '4971617557', '31/05/1970', '1970-05-31', '00:00:00', 0),
(289, 'Vngys Opfzwp', 'floorzandmore@outlook.com', 'user', 'active', NULL, '$2y$10$ON/9UMzOIMTrG78lSY71WuGjcXSiMaGWYSAcIRmeHjqCmFs/mac7K', NULL, '2026-11-27 02:40:23', '2026-11-27 02:40:23', '5777425268', '31/05/1970', '1970-05-31', '00:00:00', 0),
(290, 'Dntz Zmfkeyl', 'romana.schoeser@tyrolit.com', 'user', 'active', NULL, '$2y$10$CtmO07EH3105iTbmTxZawO2kAchBnxzAA.b527cEpL.bf5r9bEnn.', NULL, '2026-11-27 15:34:40', '2026-11-27 15:34:53', '4215607676', '31/05/1970', '1970-05-31', '00:00:00', 0),
(291, 'Kmboxy Zqqnku', 'thomas.burkhardt@fein.de', 'user', 'active', NULL, '$2y$10$Bzy4jH4DCYCw3Y3ErfSfCO9numz1SKmSNIH1gEwNdnjJuYyJPMAsK', NULL, '2026-11-27 16:57:54', '2026-11-27 16:57:54', '8445003129', '31/05/1970', '1970-05-31', '00:00:00', 0),
(292, 'Mwjetutf Snhnphfd', 'elliott.caldwell@hometeamvr.com', 'user', 'active', NULL, '$2y$10$2xbvEROlha21/uys6K8FR.KKmrt3.cMBPpo4Gvpp83vMQ1lMkL7uO', NULL, '2026-11-27 21:03:30', '2026-11-27 21:03:30', '2132540282', '31/05/1970', '1970-05-31', '00:00:00', 0),
(293, 'Sjxvdoyh Aqmzofwy', 'kellie_kono@yahoo.com', 'user', 'active', NULL, '$2y$10$eWI2wTsmymBT5NiB5YwyOOxNUrSlObBftKHcHEdTxKuEWt0ljWXVq', NULL, '2026-11-27 23:53:56', '2026-11-27 23:54:14', '2894929441', '31/05/1970', '1970-05-31', '00:00:00', 0),
(294, 'Xbgwcz Ufaswdvjc', 'ben@phillips2025.com', 'user', 'active', NULL, '$2y$10$SL4TbEcziLrNehNAC6Np1ezbPRdhEqKs5Weqp5zapWFNkwcldHUQO', NULL, '2026-11-28 03:56:56', '2026-11-28 03:57:06', '7484058940', '31/05/1970', '1970-05-31', '00:00:00', 0),
(295, 'Kwyfhcop Kmtheyiz', 'dynamiclandscapellc@comcast.net', 'user', 'active', NULL, '$2y$10$pFCgK6Jf4RcHOAjTONCRVe/OazVHz.lb1WHrRmxHWXa9qcfSrV72W', NULL, '2026-11-28 05:21:59', '2026-11-28 05:21:59', '4943213496', '31/05/1970', '1970-05-31', '00:00:00', 0),
(296, 'Rcrzw Nwmhtu', 'sierra.renfro@yahoo.com', 'user', 'active', NULL, '$2y$10$4GjpSEXgW9UYQYGOH/215OmfK0W52oHLtpnNhifSRvBKw2wEb8a.y', NULL, '2026-11-28 07:46:28', '2026-11-28 07:46:38', '8284694001', '31/05/1970', '1970-05-31', '00:00:00', 0),
(297, 'Ftinbypu Cnjjiif', 'jg.kuipers@web.de', 'user', 'active', NULL, '$2y$10$MkOaOpXWUB/WYOYHgbiUdeJl0YDZNFSq6kFEjsXPq/iLbtU4t6dNi', NULL, '2026-11-28 17:31:08', '2026-11-28 17:31:08', '7353599641', '31/05/1970', '1970-05-31', '00:00:00', 0),
(298, 'Vtkplfkl Npiwadha', 'b.rad.yarm.str.o.ng.33@gmail.com', 'user', 'active', NULL, '$2y$10$3nHtMq7xaVieOY/NxZPEAezFIsPkIchqu0tDhvhX42x/93N9ddf7u', NULL, '2026-11-28 18:23:51', '2026-11-28 18:23:51', '3187579647', '31/05/1970', '1970-05-31', '00:00:00', 0),
(299, 'Cumk Lvpxq', 'r.woch@web.de', 'user', 'active', NULL, '$2y$10$aakyexsc3Q6s7bajI7es2eWPRnLJGTNYUwDen2fFeKNhYR76Ws4hS', NULL, '2026-11-28 20:40:53', '2026-11-28 20:40:53', '3333571275', '31/05/1970', '1970-05-31', '00:00:00', 0),
(300, 'Ueth Zxrju', 'nw.i.t.tsc.h.e.ck@gmail.com', 'user', 'active', NULL, '$2y$10$WTeQFKyIHLAsO2x3eRwhpOKY4/vOZing9VG2lADTp4tN5Q6VKCZB2', NULL, '2026-11-29 05:07:34', '2026-11-29 05:07:34', '3350386618', '31/05/1970', '1970-05-31', '00:00:00', 0),
(301, 'Qbmnxweh Jgbhhywpq', '5028030380@tmomail.net', 'user', 'active', NULL, '$2y$10$4cZomjlJ539ygVgjacKQCe2ehqJK9UKifjIVS5awakDga/NO0B64i', NULL, '2026-11-29 07:15:46', '2026-11-29 07:15:46', '2637705890', '31/05/1970', '1970-05-31', '00:00:00', 0),
(302, 'AM Mehra', 'anish.mehra1@gmail.com', 'user', 'active', NULL, '$2y$10$PepyEq5D5I30FYjyvG26eu9UEUcNtdq4EXCxwDqlAXYDMKfbyAS3u', NULL, '2026-11-29 20:47:53', '2026-11-29 20:47:53', '9169326862', 'Jalandhar', '1976-04-29', '00:53:00', 0),
(303, 'Xtuxopq Azebxc', 'zile.nike.c98@gmail.com', 'user', 'active', NULL, '$2y$10$v5c8W/535eND.R99cmjRCOrzFjFMDSQmbm9S52wMJSwiOTIjzns3u', NULL, '2026-11-30 03:03:51', '2026-11-30 03:03:51', '9317302773', '31/05/1970', '1970-05-31', '00:00:00', 0),
(304, 'TVAJ2tFFpV', 'ddkuzman@aol.com', 'user', 'active', NULL, '$2y$10$ps6LJhA1EC7icDjX6C.LH.nIE5OGybde0.L2JFlPXerXlGwazmfmq', NULL, '2026-11-30 03:39:31', '2026-11-30 03:39:31', '+15128819832', '2fvRnk3OUR', '2008-02-07', '00:00:00', 0),
(305, 'IDinrS8jt9', 'deutschliam622686@yahoo.com', 'user', 'active', NULL, '$2y$10$BOn52SmBKMOg37FRypqVzu5PHfqr02pGYMhNFLJzHHP3uySEe3xB.', NULL, '2026-11-30 03:43:20', '2026-11-30 03:43:20', '+12272508353', 'spzKkYxVpx', '2008-01-05', '00:00:00', 0),
(306, 'q5jkp4PnXE', 'dearionstephany24041992@outlook.com', 'user', 'active', NULL, '$2y$10$6OoTPzTEpBcjy.3h8/8X1emSy67.WAFU.uHgwCS0TG0QxCnX2I7rW', NULL, '2026-11-30 03:49:11', '2026-11-30 03:49:11', '+12717873002', '8uwYQbfXT2', '2008-01-13', '00:00:00', 0),
(307, 'Jd0TXxHFgH', 'ibopamug105@gmail.com', 'user', 'active', NULL, '$2y$10$YeUXF.cFAANSpyL7GVV57e6JRMRKK5OjD6hH.ZpPqX/WNVTgDF0xG', NULL, '2026-11-30 03:52:14', '2026-11-30 03:52:14', '+16381301047', 'j7ujNmHS2m', '2008-02-20', '00:00:00', 0),
(308, 'YYYXYE8jEF', 'keyanflorrie07072002@outlook.com', 'user', 'active', NULL, '$2y$10$tVsTTKfctSuqjf9LDyBRxeYEp2dZXbPLM.d9GQuOL1CKJUudevDhC', NULL, '2026-11-30 03:59:58', '2026-11-30 03:59:58', '+17555457650', 'lEDRVH98N9', '2008-01-05', '00:00:00', 0),
(309, 'HHgb9JGfqa', 'boris100681@web.de', 'user', 'active', NULL, '$2y$10$6Sri/Qs6eTTrfkFkOUl8ieH4K0aZqEZW3GJ/AVuVNjmKw/C9jlYUm', NULL, '2026-11-30 04:01:45', '2026-11-30 04:01:45', '+18332775266', '2nzwBILNTy', '2008-03-28', '00:00:00', 0),
(310, '2oZj30thl9', 'biyanosit197@gmail.com', 'user', 'active', NULL, '$2y$10$6uhoT9BHR6/0VDUUjw.VCewC4KaGn8BErflj9pmyfK15AZBBCIG5S', NULL, '2026-11-30 04:02:38', '2026-11-30 04:02:38', '+15573961367', '0JUUHhPuX0', '2008-12-25', '00:00:00', 0),
(311, 'FASxcICcGk', 'aizenkaydan6447@outlook.com', 'user', 'active', NULL, '$2y$10$B9f5trCJme.POAmNNZeSpeIYO9biEEE.VnQhSmGSO1G8CVFRwYrOS', NULL, '2026-11-30 04:03:56', '2026-11-30 04:03:56', '+18388182814', 'wIfn7Zrw3Y', '2008-05-02', '00:00:00', 0),
(312, 'ZUZFuDH89a', 'zilenikec98@gmail.com', 'user', 'active', NULL, '$2y$10$OlBYt6g1.n2/YiNEB4mxhubV/6U.YQWuCaAnqdoIf590epkFwVpq2', NULL, '2026-11-30 04:05:25', '2026-11-30 04:05:25', '+13465989065', 'TQDbIbRhYw', '2008-02-15', '00:00:00', 0),
(313, '2wgplFmGFi', 'christiane.leis@web.de', 'user', 'active', NULL, '$2y$10$J0Jyl/9zvYGZb.L65snAaOmkugKzsVnI8nPxmHmZLhfnSWhnP..aO', NULL, '2026-11-30 04:08:45', '2026-11-30 04:08:45', '+12333901874', 'wTCQJ2RRI2', '2008-12-08', '00:00:00', 0),
(314, 'cExlhyl976', 'ucasidisode14@gmail.com', 'user', 'active', NULL, '$2y$10$iY14BtI5GqxVTK8kQshuP.G2GHzOwXFQPAAbnmiftjRkk5kNsR97y', NULL, '2026-11-30 04:10:45', '2026-11-30 04:10:45', '+15229297032', 'K7DXzkJ92T', '2008-05-26', '00:00:00', 0),
(315, '9oZBYkYUax', 'berkleeperrie7350@outlook.com', 'user', 'active', NULL, '$2y$10$SpXDO/g2my5Ugd1fgtKcXurEeaOuNc4s4ua53Kg5b5ppDs4EXdeIC', NULL, '2026-11-30 04:11:41', '2026-11-30 04:11:41', '+16331096840', 'kkWaYMwEpi', '2008-02-06', '00:00:00', 0),
(316, 'Cb0QrqdDDF', 'glennie4112122000@outlook.com', 'user', 'active', NULL, '$2y$10$oqZsdeebUGtLeADpfF0TSuHcXhF.kky56h264nxhF8csmdM5oVkzO', NULL, '2026-11-30 04:22:48', '2026-11-30 04:22:48', '+16033841690', 'hnG7x6wNQa', '2008-06-09', '00:00:00', 0),
(317, 'OXSrKEOZnI', 'cherronrico2796@outlook.com', 'user', 'active', NULL, '$2y$10$4ifXgO5wJYUDSCbKnWVxtuhlbRZTehU5IZM12FS2kRNSNMVMuKN9C', NULL, '2026-11-30 06:02:38', '2026-11-30 06:02:38', '+17226049794', 'jNToX4pzt5', '2008-02-03', '00:00:00', 0),
(318, '5NgO8whxeV', 'linkolnsavayah16021993@outlook.com', 'user', 'active', NULL, '$2y$10$kvOiEcVTDRkB9ot4Ug3k0e9EHh6oPdnCbO8XrP00j3Okgbzgt2nO.', NULL, '2026-11-30 06:35:14', '2026-11-30 06:35:14', '+17946083118', 'gXQDwR4eKB', '2008-10-21', '00:00:00', 0),
(319, 'kmVEtWrcNF', 'laurentina.santos444@gmail.com', 'user', 'active', NULL, '$2y$10$1KB0650dgHzabwGOmRqaYeyt8xXiwK570HzOSdxyUB2Etoc7PhMhu', NULL, '2026-11-30 07:27:17', '2026-11-30 07:27:17', '+12174638587', 'iqtkXM7Jwe', '2008-09-13', '00:00:00', 0),
(320, 'CFCAPgFuMX', 'edamutlu36@gmail.com', 'user', 'active', NULL, '$2y$10$qNphcndet2F1.CVNJDCd7.DZ.bsJfgjVvf19W/syBTKPKy4qruq7.', NULL, '2026-11-30 08:21:20', '2026-11-30 08:21:20', '+14651927574', 'pcErGPcNZy', '2008-07-11', '00:00:00', 0),
(321, 'CWyJucHL0o', 'iwebabesorex25@gmail.com', 'user', 'active', NULL, '$2y$10$C3mOQHTdP1QThFr0K6zJGeZNgyr9PIkilmPbKQHQRC8FF.VZXxccG', NULL, '2026-11-30 08:25:26', '2026-11-30 08:25:26', '+16843147719', 'blrdDv6mEZ', '2008-11-14', '00:00:00', 0),
(322, 'HUyLydHNHY', 'mjpayne87@gmail.com', 'user', 'active', NULL, '$2y$10$YHm6IphmqG9nr5Hlsq9S.ueg89X80BWhvtONeQdXSL/IgeT/xRARi', NULL, '2026-11-30 08:26:44', '2026-11-30 08:26:44', '+13543037010', 'bzjUkMOLs2', '2008-06-17', '00:00:00', 0),
(323, 'EJnFhj4OBF', 'kubuxixi834@gmail.com', 'user', 'active', NULL, '$2y$10$OwLth.p1ccfnE4m/m62Hc.GeBnRMPTmp4lll9r8F5wSM2fRlv51Yu', NULL, '2026-11-30 08:41:55', '2026-11-30 08:41:55', '+18142937245', 'EF55LXWt0z', '2008-11-07', '00:00:00', 0),
(324, 'MkEVM0IrJD', 'koqukeyobe50@gmail.com', 'user', 'active', NULL, '$2y$10$bQNmoCRKFDokC0A1Qmcvt.JY8CcEuzC5qh3YFizlN.6Qcb6WGVva2', NULL, '2026-11-30 09:00:27', '2026-11-30 09:00:27', '+14108134065', 'GWvkY0HtG4', '2008-07-15', '00:00:00', 0),
(325, 'jwyrZa5qwO', 'philtyler41@gmail.com', 'user', 'active', NULL, '$2y$10$ETp3u.rxOCwLZnWnw0qlwuyqnQlcqmoO3FYABtnulbAbaLYqSnFN6', NULL, '2026-11-30 09:16:51', '2026-11-30 09:16:51', '+18514423767', 'KRvU0scEzs', '2008-06-25', '00:00:00', 0),
(326, 'oA4oDRb98Q', 'alisonporter729@gmail.com', 'user', 'active', NULL, '$2y$10$/IeW2McndRu4b12DE2n3u..Z9lKJsF9aciPKKyQtYRYgIkGJ02Cm6', NULL, '2026-11-30 09:19:21', '2026-11-30 09:19:21', '+13986142121', 'hK6G6cV2Pq', '2008-04-14', '00:00:00', 0),
(327, 'Pom4PfxyM2', 'jeans1961@gmail.com', 'user', 'active', NULL, '$2y$10$aPs.aYTI4molPUO709FMnuUrJQmIRbTxioeI5k.Wa2lSDXUFdttOi', NULL, '2026-11-30 09:46:38', '2026-11-30 09:46:38', '+14602788188', 'hLh0xoJCLL', '2008-05-13', '00:00:00', 0),
(328, 'Kpynhbd Xffzqcq', 's.we.etpea.col.e@gmail.com', 'user', 'active', NULL, '$2y$10$8iRGehrvyg0sKJtme9TTZeAmC.rs6ps/t7beO8wa/MQSh0eawvZCW', NULL, '2026-11-30 10:17:40', '2026-11-30 10:17:40', '9195241673', '31/05/1970', '1970-05-31', '00:00:00', 0),
(329, 'yQLet87FHH', 'rivers796@gmail.com', 'user', 'active', NULL, '$2y$10$AaFrvnO6YFaEQ5KsIUiHG.u9Q9yqbly3bBRqD469tnwDdtwodLNbi', NULL, '2026-11-30 10:30:24', '2026-11-30 10:30:24', '+15003996199', 'Z1rROL0N4K', '2008-01-07', '00:00:00', 0),
(330, 'BrJ8qRWnyY', 'guylaadalena7395@outlook.com', 'user', 'active', NULL, '$2y$10$bKp5EI.axc2tzFzWbvyuUeTX7vT6LPUxa1bPQ/iRP/nXiGXCS9i0a', NULL, '2026-11-30 10:57:36', '2026-11-30 10:57:36', '+12429513998', 'tLISbhKzTS', '2008-05-15', '00:00:00', 0),
(331, '0RhY1DCqo5', 'btsinn@gmail.com', 'user', 'active', NULL, '$2y$10$0O6uj7Gs6huGYGCeaN7UdOItVOX9zaUpfMD6destq8ZVwjQz1h2W6', NULL, '2026-11-30 11:24:10', '2026-11-30 11:24:10', '+14653483143', 'Epn2iO18Zv', '2008-11-01', '00:00:00', 0),
(332, '5uNPdzEQee', 'philippbudak47@gmail.com', 'user', 'active', NULL, '$2y$10$U8MqtpkhhoEDTO7ipqEfwOUrI3G8qZIkohjRy97t0KtMuEX0IPi66', NULL, '2026-11-30 12:43:12', '2026-11-30 12:43:12', '+17139689017', 'SMVXW55ZIW', '2008-02-27', '00:00:00', 0),
(333, 'tdOFiYdU7N', 'tamd-2@yandex.ru', 'user', 'active', NULL, '$2y$10$GLR9IEjCWqFGZRnDUkVORuvOaiKYoOGhhvHzVa.I1cqhPiXRZbZWS', NULL, '2026-11-30 12:50:54', '2026-11-30 12:50:54', '+18651316237', '814o8ogcxK', '2008-08-15', '00:00:00', 0),
(334, 'SECKJKvJdp', 'acsemones@gmail.com', 'user', 'active', NULL, '$2y$10$wj2D93cEWGV6eHj/tLBqHuDSW22uQIjVPwwymUOj61grJ5xYn6/yW', NULL, '2026-11-30 13:05:35', '2026-11-30 13:05:35', '+17823732346', 'QIlQ0WEIgd', '2008-04-27', '00:00:00', 0),
(335, 'coRw4ft3uo', 'shawandebbra887@outlook.com', 'user', 'active', NULL, '$2y$10$SoOByeAbatpcVTF5D8YeMe3Yahp3vKfB0HPZSyjKZo8jLrIB6Xdhe', NULL, '2026-11-30 13:32:31', '2026-11-30 13:32:31', '+15206885419', 'tmjg9eeenq', '2008-11-02', '00:00:00', 0),
(336, 'dqi9HWcL8Z', 'nquyenn@gmail.com', 'user', 'active', NULL, '$2y$10$x9uu3IRsEBjEYAPimD3qS.HCynTuI/lwzas3aBkAoVSGcZEbCgA92', NULL, '2026-11-30 13:46:50', '2026-11-30 13:46:50', '+14073594747', '8kL0r0Gkeh', '2008-04-04', '00:00:00', 0),
(337, 'BDfCAMUaZN', 'madrigal4luis@gmail.com', 'user', 'active', NULL, '$2y$10$KoC0hqN2zMZr4vF9LDg/T.2nFA7j4/zBdCFrIFhC7aix.Ib7ScfFW', NULL, '2026-11-30 13:59:05', '2026-11-30 13:59:05', '+12413747173', '7SEjn93aF3', '2008-03-17', '00:00:00', 0),
(338, 'i2fmhEeajo', 'pegheuert@gmail.com', 'user', 'active', NULL, '$2y$10$7OmOm6JIy9zE2Xm/ojlpLulKV1McaojzPms9ALjqJpkEg4M5bVg5i', NULL, '2026-11-30 14:04:38', '2026-11-30 14:04:38', '+12364098258', 'bIhkzW6w2S', '2008-03-11', '00:00:00', 0),
(339, 'MF7pXAONj2', 'maren.stumm@posteo.de', 'user', 'active', NULL, '$2y$10$5PJkhXEy1TOvkNgVOj7rpeeFOZGEvbRCuEE4B1VeEuOEuYqPMDeZK', NULL, '2026-11-30 14:26:18', '2026-11-30 14:26:18', '+18207406237', 'GrJAHOc7M1', '2008-06-20', '00:00:00', 0),
(340, 'Uc3dXSW3oc', 'seidel-lossburg@t-online.de', 'user', 'active', NULL, '$2y$10$3XDeZsZI5CbFkvZmukGGP.E4Q7TEC6FuyUHKJjlHkwemMZMUQEs0q', NULL, '2026-11-30 14:36:35', '2026-11-30 14:36:35', '+16435912121', 'sP404joaQe', '2008-05-03', '00:00:00', 0),
(341, 'L4kzad2jvi', 'elcativo.ger@gmail.com', 'user', 'active', NULL, '$2y$10$AyBvohzNJy1Hq9HrngsU9eN0te6tEhNgGbzudkXmHBSBM2pQTbfa2', NULL, '2026-11-30 14:50:56', '2026-11-30 14:50:56', '+17525272035', 'YPgx2MzPgN', '2008-02-20', '00:00:00', 0),
(342, 'UJFfUUXOED', 'twilliams0027@gmail.com', 'user', 'active', NULL, '$2y$10$IWrtdTq8fuvF99vAX0WGmeivPOjCqnqCEYK2MF0Upfo6EACPd7QpK', NULL, '2026-11-30 14:51:44', '2026-11-30 14:51:44', '+18654048981', 'FIZDd4U7ng', '2008-08-17', '00:00:00', 0),
(343, 'R209oUeuU0', 'fbecker8@web.de', 'user', 'active', NULL, '$2y$10$KDkua0A6fDVG9lapeMEi5Of9eFkLPWp9ktViy7fXEN2M1PURmdXDe', NULL, '2026-11-30 15:17:52', '2026-11-30 15:17:52', '+14944746297', 'U5PdYA4Av5', '2008-04-08', '00:00:00', 0),
(344, 'xilUR22CLc', 'nadine.witte.99@gmail.com', 'user', 'active', NULL, '$2y$10$SZdBVxhoFsd541t8OJLIIeDLm5wamERDZrQB2WiCpQZ2eVgQrNb2C', NULL, '2026-11-30 15:18:16', '2026-11-30 15:18:16', '+14975708221', 'eTJPaYFPac', '2008-07-05', '00:00:00', 0),
(345, 'q1KThaEDHv', 'jami.szurek@gmail.com', 'user', 'active', NULL, '$2y$10$hxk2g68/pJ.TuezTJZWwv.xQvBeGzNBHQfZWXMC3Rtnk6ld3Rr9Vm', NULL, '2026-11-30 15:19:07', '2026-11-30 15:19:07', '+17552757573', 'aTBcFGR14b', '2008-12-03', '00:00:00', 0),
(346, 'x3BADhTHRH', 'Castillo1985@hotmail.de', 'user', 'active', NULL, '$2y$10$9oqtaOiyofIOEQRQbefyy.jFQjHRSSvOTS/9hW5xq.oShpK1KwbIG', NULL, '2026-11-30 15:23:25', '2026-11-30 15:23:25', '+14037987912', 'WX7PYPSwpP', '2008-12-23', '00:00:00', 0),
(347, 'Y1Os9t1oXY', 'chr.moellmann@hotmail.de', 'user', 'active', NULL, '$2y$10$KFhwxILsqO8TEUCj.PEnkOM4wKxO4s.x3NPZTh9jONY5fO8DHJZua', NULL, '2026-11-30 15:31:49', '2026-11-30 15:31:49', '+16112943817', '2Sj0LKLBiy', '2008-12-09', '00:00:00', 0),
(348, 'Piivlxn Sblfcex', 'lena.stiglbauer@linhardt.com', 'user', 'active', NULL, '$2y$10$961w1CJo5dZWE6Lz1Nlh5OsTfMbRieNSj2fN3.bBmoWaoubDzJsfm', NULL, '2026-11-30 15:32:46', '2026-11-30 15:32:46', '4997132037', '31/05/1970', '1970-05-31', '00:00:00', 0),
(349, 'SyB6grSkFn', 'emine.sis@hotmail.com', 'user', 'active', NULL, '$2y$10$Vb3cMjwOBC5uHVg7jPPPzO3adP79VR2Om7VHmMTz1tgXfqUfNksvS', NULL, '2026-11-30 15:53:09', '2026-11-30 15:53:09', '+12418702796', 'YmtMmUMsia', '2008-11-23', '00:00:00', 0),
(350, 'rXRRCz0Oha', 'julia.strauss88@googlemail.com', 'user', 'active', NULL, '$2y$10$3a9nlYhuqgvnEzQRiWyZLepOg2Iat8u0FA47StLgoeuyXDm25mDwK', NULL, '2026-11-30 16:09:15', '2026-11-30 16:09:15', '+14646634872', 'GxgvZg5TGz', '2008-06-25', '00:00:00', 0),
(351, 'tcV1fJeJ0A', 'jlynnbryson@gmail.com', 'user', 'active', NULL, '$2y$10$6r58UBcKdzp.yexGgonwO.iDZ58PWgI8zieHIW54R37g15nRAqEaW', NULL, '2026-11-30 16:13:01', '2026-11-30 16:13:01', '+14597989065', '5F4gHvHssG', '2008-04-10', '00:00:00', 0),
(352, 'DVe84vNQXo', 'pojeqaw342@gmail.com', 'user', 'active', NULL, '$2y$10$ym7ohQoGyiNmm68cxSFdUu78mGd38iFeAsyN0h2HxSLUDnQUhuXPm', NULL, '2026-11-30 16:34:30', '2026-11-30 16:34:30', '+17735283824', 'm4ZAGPXGKT', '2008-03-27', '00:00:00', 0),
(353, 'rqTGGgWI2X', 'anjaoemkes@web.de', 'user', 'active', NULL, '$2y$10$K3OFEhRxK.1/Ug1CRa3g/O694AcsApNQ5d.dF9lwIei2W3G/JEbXe', NULL, '2026-11-30 16:36:13', '2026-11-30 16:36:13', '+17209003245', '7f6P6IrzZ4', '2008-11-04', '00:00:00', 0),
(354, '4iYmLgF6rF', 'gargunza@hotmail.com', 'user', 'active', NULL, '$2y$10$rc.lpE3BlL.uKVC.RQbth.XbR.Yw9OVEQrK.3nmC6458G2mESn7h.', NULL, '2026-11-30 16:43:19', '2026-11-30 16:43:19', '+14747218590', 'HNuZA8xdS4', '2008-01-03', '00:00:00', 0),
(355, 'JjNUYui0hF', 'stephanie.wischhof@web.de', 'user', 'active', NULL, '$2y$10$CxxMmNoctDJw6MiokV.rpO1fIZgp0.vPcSik5SVFagpr6j6.AscTu', NULL, '2026-11-30 16:52:16', '2026-11-30 16:52:16', '+12252669158', 'NJ0gV0VtxP', '2008-10-04', '00:00:00', 0),
(356, '1Eo3RTykiT', 'vineeth.annam@gmail.com', 'user', 'active', NULL, '$2y$10$tXnpKBdddhyPFznihx41Nea0Tj5aI0McOr5xO.9Y57CRLOdZVqLQi', NULL, '2026-11-30 16:53:23', '2026-11-30 16:53:23', '+15696895544', 'sf1ZPdmEba', '2008-12-17', '00:00:00', 0),
(357, '6v70EFeQCo', 'svensel77@hotmail.de', 'user', 'active', NULL, '$2y$10$xzduFlVBUjB0xHOOLu4aheZuurk/rtRIDImAWaOA5CDib3LNq12xG', NULL, '2026-11-30 17:02:39', '2026-11-30 17:02:39', '+17026837462', 'oaCSDO9wLw', '2008-10-16', '00:00:00', 0),
(358, 'AY8eLyBeOb', 'Lena.Bendorf@gmx.de', 'user', 'active', NULL, '$2y$10$350OVHLEsXi7pa.uqYFr5.Yy3l63dj1YDifGOtedAD5Itw5ezt3B2', NULL, '2026-11-30 17:03:03', '2026-11-30 17:03:03', '+13878804730', 'vg0tdj36Bb', '2008-08-22', '00:00:00', 0),
(359, 'rrGsr8xTVD', 'mohamad350341@hotmail.com', 'user', 'active', NULL, '$2y$10$RVf5ieMOZzdPK/ZVQUYuZ.2H2Hm6ygpgM9y3ZdPPmFTEWrjDKPQW6', NULL, '2026-11-30 17:19:30', '2026-11-30 17:19:30', '+16104487598', 'KPVi7BHFU6', '2008-01-14', '00:00:00', 0),
(360, 'pi1cTi2njo', 'lamparter132@gmail.com', 'user', 'active', NULL, '$2y$10$ZatykXJXDv1GSEDPFMVDme9J68BP/ym.wPIc6uoZJGkcbplgzXYRC', NULL, '2026-11-30 17:41:44', '2026-11-30 17:41:44', '+17429152389', '6iVtqchXCA', '2008-12-28', '00:00:00', 0),
(361, 'BSasIa5nJp', 'katharinakessler@hotmail.com', 'user', 'active', NULL, '$2y$10$C3qU5iafykjexro1NHSc3uZXpP6hK.Rn9Js2Stkpi8DIA1x/bBHBS', NULL, '2026-11-30 18:38:58', '2026-11-30 18:38:58', '+16865868056', 'zt9dWIIDNE', '2008-12-13', '00:00:00', 0),
(362, 'hokTZm9TId', 'k.cstrachanph@outlook.com', 'user', 'active', NULL, '$2y$10$Rc0nj6zaBUs0xR3R2l81HukiYhm.Y/pRR2rTWO/AiuyWsjM4i6T0S', NULL, '2026-11-30 18:45:07', '2026-11-30 18:45:07', '+16936595079', '7UHDRbwR0F', '2008-05-13', '00:00:00', 0),
(363, 'WTqXC2TE35', 'tucalizejuze46@gmail.com', 'user', 'active', NULL, '$2y$10$fHqdmnc1pfYuxXQI6Ij43uQUR1Xy1Zc4T.kObHx4d/zPEQUfXoC7K', NULL, '2026-11-30 18:54:59', '2026-11-30 18:54:59', '+14833762184', '8QpIGArj1P', '2008-08-22', '00:00:00', 0),
(364, 'sHh54xWpwb', '4-m@gmx.de', 'user', 'active', NULL, '$2y$10$07AThKcDdzAikJ94GlpRwu8lhCJV5R/mjzYsEdwB6weDIEH9eA1Uu', NULL, '2026-11-30 18:55:15', '2026-11-30 18:55:15', '+13061302357', 'dknCUbRYrQ', '2008-08-24', '00:00:00', 0),
(365, '7wLSG1UMgh', 'falk-buss@web.de', 'user', 'active', NULL, '$2y$10$MreI8LdLW6HkM0eSopul4uVu5vSYkH5SSQrf117cdYqQbn15ADa1S', NULL, '2026-11-30 19:10:20', '2026-11-30 19:10:20', '+18855195094', 'j2Ag06pqaQ', '2008-05-16', '00:00:00', 0),
(366, 'kLVkh56JTZ', 'Jessicakp93@googlemail.com', 'user', 'active', NULL, '$2y$10$y/PW7fmWb.ex5Y0QopCJK.XNkeOCGy66HxdvVATsOzr62HvF6dsJi', NULL, '2026-11-30 19:12:13', '2026-11-30 19:12:13', '+18388557171', 'nKbZP1137U', '2008-01-03', '00:00:00', 0),
(367, 'Jpq2djPHol', 'kassymow@googlemail.com', 'user', 'active', NULL, '$2y$10$UY6fkZb9HJ33ZbNL0Hf.LOKkhMRV1CVx7TPhcvgmEI5ALKAer1v9a', NULL, '2026-11-30 19:22:57', '2026-11-30 19:22:57', '+14188274695', 'uhydghKBq5', '2008-10-25', '00:00:00', 0),
(368, 'kUYWmNOo1h', 'eva-maria.martin@web.de', 'user', 'active', NULL, '$2y$10$of6SmxAXYpeQcmhDuVLBZuocAJ5hBVlYQem5dqXqBT2EzAcxI/1c2', NULL, '2026-11-30 19:28:37', '2026-11-30 19:28:37', '+16089389756', '0EnNhjz5rW', '2008-03-09', '00:00:00', 0),
(369, '8fuNZ6zWeo', 'amy.sobelman@gmail.com', 'user', 'active', NULL, '$2y$10$3kxrXWXmkc/7EuOIrWile.CkFHUH83UZJGpNwwgdv6QtVq58Iv0lK', NULL, '2026-11-30 19:56:23', '2026-11-30 19:56:23', '+17313803800', 'S1CNgq6LaX', '2008-09-16', '00:00:00', 0),
(370, 'cSaXbZgu4a', 'lewandro77@gmail.com', 'user', 'active', NULL, '$2y$10$AlOBuykEGlBkocSwF0zPFeK7nkPQGl3Je6jgZ6YnxQbkb/c55h0fC', NULL, '2026-11-30 19:59:21', '2026-11-30 19:59:21', '+15103304567', 'Y7UI4zvSFc', '2008-04-19', '00:00:00', 0),
(371, 'CpkeOBUYGm', 'Protravel_llc@aol.com', 'user', 'active', NULL, '$2y$10$MrS82HNXSUlnq5afkHkNKeHCjFEM5EgBgG.jFmMyl2D4JWdl7K4C.', NULL, '2026-11-30 20:00:19', '2026-11-30 20:00:19', '+12063045639', 'm960XUNrLZ', '2008-11-05', '00:00:00', 0),
(372, 'R7NCrSYVF5', 'eliashoredt@web.de', 'user', 'active', NULL, '$2y$10$M2Z7LkhFGuSPA6fH81MfwurOSktLmXVKspdn92wRgHWNtuh.8ZlZK', NULL, '2026-11-30 20:27:33', '2026-11-30 20:27:33', '+16584618572', 'bRBfidNIfQ', '2008-08-03', '00:00:00', 0),
(373, '9dHP5NiJHj', 'Sgriffin@infinitymetalsystems.com', 'user', 'active', NULL, '$2y$10$dwXOf5LaKea3a9fNEbrRL.2ySKJjdWgGWysViL9BM/8V9NVjBX07K', NULL, '2026-11-30 20:30:42', '2026-11-30 20:30:42', '+17518624610', 'swsvvWOj5o', '2008-11-27', '00:00:00', 0),
(374, '2NCGzDfkje', 'jad.sattouf@gmail.com', 'user', 'active', NULL, '$2y$10$m4rhWDSFnohN2Uh893VZCuM64D638OUnV1ICVPnV.y1BC9xmmK36O', NULL, '2026-11-30 20:31:42', '2026-11-30 20:31:42', '+15253764796', 'XxmBk8OAUe', '2008-07-12', '00:00:00', 0),
(375, 'fVNJWWNOZn', 'Dirk.Schmidt.WWE@email.de', 'user', 'active', NULL, '$2y$10$5iAVtNkmNCMnjMeLcOrDv.JTwGHXkCoPhU5JKanjKrwJbS.O0O4Mi', NULL, '2026-11-30 21:04:26', '2026-11-30 21:04:26', '+13697573820', 'pFITu4eB51', '2008-12-01', '00:00:00', 0),
(376, '00D4GsM0bP', 'Kiarahocke@gmail.com', 'user', 'active', NULL, '$2y$10$0HS3v02tK9p.7Vnb3/fQ2eNfyNeXKb2ztPAPd8.wS0aL6Az3jbp36', NULL, '2026-11-30 21:05:35', '2026-11-30 21:05:35', '+12437482562', 'd8SGWLaoyQ', '2008-09-27', '00:00:00', 0),
(377, '0isp8uMq2C', 'thomas.manhart@freenet.de', 'user', 'active', NULL, '$2y$10$YmIMmLyKvBcwRCIdP.Vzrey/3uugc.mdNSGOhpsLJYlcD/kG8u2ei', NULL, '2026-11-30 21:30:32', '2026-11-30 21:30:32', '+15777052951', 'x0FZxSe40r', '2008-08-17', '00:00:00', 0),
(378, 'Mugq Rppzmc', 'michael.elefante@hometeamvr.com', 'user', 'active', NULL, '$2y$10$IpyT55xFx.AIXR7yldmHX.d4bIbORvGCDlZZDeTI5YI1TNyTFckPy', NULL, '2026-11-30 21:41:04', '2026-11-30 21:41:04', '4142241917', '31/05/1970', '1970-05-31', '00:00:00', 0),
(379, 'T8dYLedIE6', 'epatigotaq544@gmail.com', 'user', 'active', NULL, '$2y$10$.Dm6CXIX58OmxQObjCouKe/ufURuyiTaUl3tZrP7MOJKaOALfm/Ea', NULL, '2026-11-30 21:50:49', '2026-11-30 21:50:49', '+12662119624', 'Nl8UHBM9WX', '2008-12-14', '00:00:00', 0),
(380, 'j2VuAACEMz', 'adasiapressley4774@outlook.com', 'user', 'active', NULL, '$2y$10$zogW1nAslr/f.4OmhvksDuahvI71lwtKhnTnL8uOM8EnsmbZnopby', NULL, '2026-11-30 21:52:58', '2026-11-30 21:52:58', '+18803088290', 'ZznOBd4aB7', '2008-11-26', '00:00:00', 0),
(381, '1XbTy3YbBF', 'tlipps@live.de', 'user', 'active', NULL, '$2y$10$0luSI.Ij5sDt.UezlHPWt.o13Op6K0UGpzhvXyIqw4IaQte/VWmCq', NULL, '2026-11-30 22:13:01', '2026-11-30 22:13:01', '+15138465705', 'XzhESVdQ5V', '2008-09-21', '00:00:00', 0),
(382, 'w3bVvd3GLY', 'ecejabepofi188@gmail.com', 'user', 'active', NULL, '$2y$10$8WbVUEZIQi/r2ZRU.bknDu.bGQE4BOmKnl7y8UnunIrazlogJEJQe', NULL, '2026-11-30 22:29:38', '2026-11-30 22:29:38', '+12464878296', '1B9Y74Leyy', '2008-08-12', '00:00:00', 0),
(383, 'Vogyhisp Qfcfz', 'carmen@hometeamvr.com', 'user', 'active', NULL, '$2y$10$ti4KrBNN7zSRCGqsUPQ/hekeOsnkhlq8JOKsvMA4IC9q2DM9rWz5K', NULL, '2026-11-30 22:30:46', '2026-11-30 22:30:46', '6876259795', '31/05/1970', '1970-05-31', '00:00:00', 0),
(384, 'dYAQOGFVsy', 'claudinepaul942@gmail.com', 'user', 'active', NULL, '$2y$10$QwMZcrTpYjqfnxXE92e3eOSCHx5zkq7.s/OImDHmWlmuD63tKlqyG', NULL, '2026-11-30 22:34:33', '2026-11-30 22:34:33', '+16191972338', 'LtnsAkSZgM', '2008-09-16', '00:00:00', 0),
(385, 'Ap99rc40zL', 'jacobskatharina@web.de', 'user', 'active', NULL, '$2y$10$QL10cNRmuIj9nMDRniAYFuWZLWRhcdzwNSQlGEDGSUIl9UGcMIz.i', NULL, '2026-11-30 22:36:42', '2026-11-30 22:36:42', '+18547205385', 'SaVwLRi92M', '2008-05-21', '00:00:00', 0),
(386, 'GIUrS4QYOg', 'isabell.goebels@gmail.com', 'user', 'active', NULL, '$2y$10$4E.qR5xIrv2Le9WMH3RGbuqFdlEY9F2yFrB5BGYY0FlyfeMRcLoWK', NULL, '2026-11-30 22:44:45', '2026-11-30 22:44:45', '+15279051683', 'ho7dT2nG5D', '2008-02-25', '00:00:00', 0),
(387, 'Noes Qphambci', 'sheastie@myus.com', 'user', 'active', NULL, '$2y$10$znQ/kF7AbH0xI8g6yuJI.OhMFG3qC7VzOA9sd9y2JHtzSu8ejR.Ma', NULL, '2026-11-30 22:52:21', '2026-11-30 22:52:21', '3511155199', '31/05/1970', '1970-05-31', '00:00:00', 0),
(388, 'nuD096XAO1', 'motorradschmiede@gmail.com', 'user', 'active', NULL, '$2y$10$QUqoUC2g5XsmSODJAF4hU.YC1rAK9JD2ktXP1RVquZJo9X6IQfrYG', NULL, '2026-11-30 23:05:20', '2026-11-30 23:05:20', '+16524069504', 'i13j7Phd1j', '2008-02-28', '00:00:00', 0),
(389, 'pmWGtH81IL', 'info@motorrad-isartal.de', 'user', 'active', NULL, '$2y$10$zQ/35G1aM473/H2T4uNwVOURc10uqcQgCtxGfnPXbzWvNGKGHaa.6', NULL, '2026-11-30 23:19:43', '2026-11-30 23:19:43', '+14273338934', 'qTBOURcM3y', '2008-05-22', '00:00:00', 0),
(390, 'iIh9Eb6xb3', 'pohl-68@gmx.de', 'user', 'active', NULL, '$2y$10$JAPxW11hcYmVCkoYycpzp.TOrlfg9ZAcS/m/GzNwJcHsLph6p6RdK', NULL, '2026-11-30 23:22:33', '2026-11-30 23:22:33', '+12059935815', 'I9vljlPsGY', '2008-04-24', '00:00:00', 0),
(391, 'KKAqyP2r4Y', 'dagmarsew@gmx.de', 'user', 'active', NULL, '$2y$10$iUupItNTX149ORKlgd158uDuj2vn8MKE9Sf9PB0uogtj8/XmzJtSK', NULL, '2026-11-30 23:43:18', '2026-11-30 23:43:18', '+18417365965', 'FMkj1PDp69', '2008-08-03', '00:00:00', 0),
(392, 'sS93mKDW1H', 'isabellebauer.br@gmail.com', 'user', 'active', NULL, '$2y$10$8ghi3fljn88W00ArEaSxpuRCa5QCISDNuG.nc9tSKBpHs37fZpba2', NULL, '2026-11-30 23:50:35', '2026-11-30 23:50:35', '+15455701309', 'v0NBpVBeB1', '2008-07-01', '00:00:00', 0),
(393, '431HcAfAcM', 'denis.mendonca@fayman.us', 'user', 'active', NULL, '$2y$10$S2uEyetBwz3VCjUxqNexe.mU9KtS/0G0zoWw7NzNvifVN5Vj18qeG', NULL, '2026-12-01 00:07:06', '2026-12-01 00:07:06', '+16646606913', 'gBjUymeaIz', '2008-12-08', '00:00:00', 0),
(394, 'Ww3woSChgm', 'rosaleajorie3069@outlook.com', 'user', 'active', NULL, '$2y$10$GwqEYqIBNOsWNOpqQSYWGu4IeOKk16z/AETMiBRpfpp3ntkPVa5Nm', NULL, '2026-12-01 00:22:26', '2026-12-01 00:22:26', '+15446487977', 'J0r8C7ABUL', '2008-10-22', '00:00:00', 0),
(395, 'cVoEZLC99I', 'Sagedertanja80@gmail.com', 'user', 'active', NULL, '$2y$10$wpKWz0/uDBPuG90.FP0.OutAbvL2chMjQkdYmdid7rUKB8SVV/F4m', NULL, '2026-12-01 00:27:43', '2026-12-01 00:27:43', '+17301532644', 'PMCiPvXvZ5', '2008-06-13', '00:00:00', 0),
(396, 'rYwiHQcHt8', 'annastewart803607@yahoo.com', 'user', 'active', NULL, '$2y$10$uwJKel1RDBCoqha/2ggEreHhm9C9IF6BpRyCRIvfPeOBO/NyB3/4i', NULL, '2026-12-01 00:29:44', '2026-12-01 00:29:44', '+13748466269', 'jMolBeqvfl', '2008-04-02', '00:00:00', 0),
(397, 'Ag57sYu5z0', 'doro2010@women-at-work.org', 'user', 'active', NULL, '$2y$10$yNFD5OQMNRIM9U8fa/BeJutn5p2h2/l7opqAYdLIadWbk8xp1o1oK', NULL, '2026-12-01 00:37:19', '2026-12-01 00:37:19', '+16989341988', 'ndlQeJcZ7n', '2008-04-20', '00:00:00', 0),
(398, 'Asxtm41YCK', 'angelic.evi@hotmail.es', 'user', 'active', NULL, '$2y$10$FDdYmc3J0akHoISyT7iYl.PaKHpR4OPmCDTpWcvSNOA6r9U9EC93S', NULL, '2026-12-01 00:38:07', '2026-12-01 00:38:07', '+18568637174', '7hpC49zy3g', '2008-06-07', '00:00:00', 0),
(399, 'uLta23VOS9', 'juankconceptos@gmail.com', 'user', 'active', NULL, '$2y$10$OhsCgFoAZ8GmBufkTMl9c.hQ2keATk3riVfM30/5Lnb5H/O5nGD9q', NULL, '2026-12-01 00:45:20', '2026-12-01 00:45:20', '+13134376148', 'SEAH1vO6dX', '2008-01-19', '00:00:00', 0),
(400, 'lXelUb125j', 'Dispatch@legionlogisticsinc.com', 'user', 'active', NULL, '$2y$10$8SAyLbh5IXKSPJ7LpgceqeM2fsc1TstpbdI2.zz3zvpzRdC7/AatK', NULL, '2026-12-01 00:59:19', '2026-12-01 00:59:19', '+17985522354', 'uyxyPMjzQp', '2008-11-26', '00:00:00', 0),
(401, 'H2uJ1ovS8i', 'isabella.mrosek@gmail.com', 'user', 'active', NULL, '$2y$10$o3seJ.rGngY.rE.vdC1N0e1ukWGpqZMqillv/vtAmM7K5A3MQxO32', NULL, '2026-12-01 01:00:31', '2026-12-01 01:00:31', '+13956181799', 'VtryCuf2gv', '2008-05-20', '00:00:00', 0),
(402, 'xh6i0zcWVb', 'erost25@gmail.com', 'user', 'active', NULL, '$2y$10$8DHGeuge./MCFBe9pEhihuqNxRiIOm7b9aWhw4LlQYcpbUhn3HThy', NULL, '2026-12-01 01:01:48', '2026-12-01 01:01:48', '+17633958498', '62b3OxrC8B', '2008-05-12', '00:00:00', 0),
(403, 'HMKeWpBsjY', 'Kanangarageusa@gmail.com', 'user', 'active', NULL, '$2y$10$0cFAS9Y3mM1NI.QxbGTei.7V1tl1ugOo4exV06MdzMThPfyTGq1Su', NULL, '2026-12-01 01:08:29', '2026-12-01 01:08:29', '+16274057516', 'QtzZtfhk7L', '2008-01-22', '00:00:00', 0),
(404, 'Tvtjse Caxdtijjk', 'teacher0527@sbcglobal.net', 'user', 'active', NULL, '$2y$10$wWu7jqOxU2QYXty/eFOpjO9w2EWmqPTfeL6tooPFQ2nEVxzPCw1Ke', NULL, '2026-12-01 01:22:20', '2026-12-01 01:22:20', '3968743548', '31/05/1970', '1970-05-31', '00:00:00', 0),
(405, 'BEx4FW24ld', 'angelsachse@freenet.de', 'user', 'active', NULL, '$2y$10$tuIkGGVYOUbF0QcsW7BBDumzd0ZTnlhkvGmAbtIq3i2NHwCGgz84K', NULL, '2026-12-01 01:33:01', '2026-12-01 01:33:01', '+12381735720', 'Iu4Q8OmDFg', '2008-09-10', '00:00:00', 0),
(406, 'QWcOo6cRAL', 'bennett@openandaffordable.com', 'user', 'active', NULL, '$2y$10$YDkgxyV.vFhKBb/EuAgDk.FWiWBpxpLwnt2Da9ucrpqfomXI4OfaG', NULL, '2026-12-01 01:49:11', '2026-12-01 01:49:11', '+13912374454', 's1bkHJeHU0', '2008-01-14', '00:00:00', 0),
(407, 'hlvRRGBLJz', 'samantarasko2303@icloud.com', 'user', 'active', NULL, '$2y$10$frtNrDzvQaXNxzxOL.7oBut3361EO2p5/Qka7a/Dlcx3WD8WItzde', NULL, '2026-12-01 01:55:39', '2026-12-01 01:55:39', '+18879074626', '7uPSxySTCh', '2008-02-26', '00:00:00', 0),
(408, '5K483Uc4Tb', 'carlos-somoza@msn.com', 'user', 'active', NULL, '$2y$10$VJ4UMQX4pexbaf.6ycS0Q.6Hu8lt00RaPdTJOTDvp.2d9ebkf2CB2', NULL, '2026-12-01 02:15:53', '2026-12-01 02:15:53', '+12524056148', 'VCGdcmQIss', '2008-11-18', '00:00:00', 0),
(409, 'aOxuHewoPl', 'tammeymalvin15052000@outlook.com', 'user', 'active', NULL, '$2y$10$5tKXS2DqnjcXtlzfj65FxOOTi8VUngH9xv.m/ASturQRHm4q/xOra', NULL, '2026-12-01 02:16:13', '2026-12-01 02:16:13', '+13238635344', 'iNWWJQ50DM', '2008-06-16', '00:00:00', 0),
(410, 'UzjssS4JFN', 'ivica-rimac@web.de', 'user', 'active', NULL, '$2y$10$AQfbqWegOBZ86Zdty6oUyeZrsleEb0p/j5nLFeEBrPIV/tA1OOemm', NULL, '2026-12-01 02:19:27', '2026-12-01 02:19:27', '+18676353959', 'jmCCWjPN7h', '2008-09-12', '00:00:00', 0),
(411, 'LxVBhOH5Ie', 'jana.trippler@outlook.de', 'user', 'active', NULL, '$2y$10$bhOI3SUZHWu0PI4ttdlIEuVbqB/l1CuMaXwe3mfnk99X9LL3OYw9q', NULL, '2026-12-01 02:25:08', '2026-12-01 02:25:08', '+16728365033', 'xGK1l21i2l', '2008-11-01', '00:00:00', 0),
(412, '5uu1Ea4OfS', 'gjordy151@gmail.com', 'user', 'active', NULL, '$2y$10$SRdGj.ro6wAXwa4dUqj.F.nAAGAFqdYyEvugqe/9okg7vb1vvvAD.', NULL, '2026-12-01 02:28:44', '2026-12-01 02:28:44', '+18329689105', 'HtWHnJkq4L', '2008-07-27', '00:00:00', 0),
(413, 'M5a0ls3l2x', 'imaluhus813@gmail.com', 'user', 'active', NULL, '$2y$10$EpE4pPzeyDWsbzHqu5igX..lSBH.VDVJX2t/F/qOj6wTzwQ.kkGUO', NULL, '2026-12-01 02:30:42', '2026-12-01 02:30:42', '+15309326396', 'DWmD03Wwlj', '2008-01-04', '00:00:00', 0),
(414, '31MlTvtJRh', 'chriho61@gmx.de', 'user', 'active', NULL, '$2y$10$f.zjC2h2nz2L5nq50cVzt.YGKjdkYsh7ZPjy0ef0/5wNsvUZEmN0e', NULL, '2026-12-01 02:34:02', '2026-12-01 02:34:02', '+16869226859', 'vEsH2R4spG', '2008-09-03', '00:00:00', 0),
(415, 'ZOGZRpP6xt', 'waldi2203@hotmail.com', 'user', 'active', NULL, '$2y$10$FUUA4nOJE53uzvtdwyH5sOSOnCZxycmrI9.vjUvVipWtt7/46WSJa', NULL, '2026-12-01 02:34:14', '2026-12-01 02:34:14', '+12467854506', 'MYauBc9zqo', '2008-01-21', '00:00:00', 0),
(416, 'qmX58UEc75', 'Johanna.hain@gmail.com', 'user', 'active', NULL, '$2y$10$NhgtEi3gJBWmR5Pzd/qyQu5hw471OQ0vq4aK02/M72/cwpbb9cDji', NULL, '2026-12-01 02:46:51', '2026-12-01 02:46:51', '+18196851667', 'mgYtUnWXzH', '2008-08-08', '00:00:00', 0),
(417, '4UqdO8Z85d', 'vuk.jovanovic233@gmail.com', 'user', 'active', NULL, '$2y$10$pb6/0Q69JkWoJcFiTdthluS4ngCLFVX.DDSNaoRIS1Q7gZGptf1Uy', NULL, '2026-12-01 02:53:02', '2026-12-01 02:53:02', '+15651219569', 'MGWrZFsdax', '2008-12-27', '00:00:00', 0),
(418, 'NjiOo94MC0', 'berat.caparlar@hotmail.com', 'user', 'active', NULL, '$2y$10$5DBwQqky/upHMu9xD2C92eoFXtn1oTaoepDc8qffcqltDT4eiwNeO', NULL, '2026-12-01 03:05:38', '2026-12-01 03:05:38', '+15481433124', 'Yr6AuSjZxj', '2008-10-05', '00:00:00', 0),
(419, 'Erbzbkq Eydptbb', 'ed.po.u.l.l.a.rd@gmail.com', 'user', 'active', NULL, '$2y$10$mkbXEnvG0tLinlikoA9bN.pzNjS/93XRURlOAHf1AqowqqYl0D64e', NULL, '2026-12-01 03:05:50', '2026-12-01 03:06:18', '9190351877', '31/05/1970', '1970-05-31', '00:00:00', 0),
(420, 'o2JGOtabWo', 'issi.m@web.de', 'user', 'active', NULL, '$2y$10$QocMSpQ3H6YiigzoH.ZF6egwTVBpUG86embZCMJ81PsG1451VBYXG', NULL, '2026-12-01 03:28:30', '2026-12-01 03:28:30', '+16452035376', '3uR5kP75FP', '2008-07-06', '00:00:00', 0),
(421, 'Vihjyeu Rshebwlxx', 'barnesperformance@icloud.com', 'user', 'active', NULL, '$2y$10$HSvBcJo4czfNq4oxtL72VuzOxmP7WSmfSSftACEPUgViQ6U8dC2Yu', NULL, '2026-12-01 03:30:23', '2026-12-01 03:30:36', '2764102077', '31/05/1970', '1970-05-31', '00:00:00', 0),
(422, 'iEjwrm3LDI', 'jrhump1@aol.com', 'user', 'active', NULL, '$2y$10$GsxFo6nAVsGKrWzmaGjfUOMemkfF4n.hQdQ9rjvY0HaAbbp/8D4EO', NULL, '2026-12-01 03:37:03', '2026-12-01 03:37:03', '+15171256077', '0fqvM27vxN', '2008-08-01', '00:00:00', 0),
(423, 'jtgBGHZX8M', 'sven-eichler@hotmail.de', 'user', 'active', NULL, '$2y$10$gxwym0WE2Jj9npJqztJqG.LBqJ.0o75ymLkjOBdEhOO7Aaou65QZe', NULL, '2026-12-01 03:57:45', '2026-12-01 03:57:45', '+18708426787', '2fviMn9J0G', '2008-01-06', '00:00:00', 0),
(424, '6SD6p7sz3N', 'kexaheva36@gmail.com', 'user', 'active', NULL, '$2y$10$YDRzmj8Hv5FuGlQRpDGNXuza/dXWVZHL1B49dWXSpIO/l0RyNDDNa', NULL, '2026-12-01 04:47:49', '2026-12-01 04:47:49', '+18319009921', 'g6IjKT7Slj', '2008-07-01', '00:00:00', 0),
(425, 'RZnMpU0N4L', 'winklerph@gci.net', 'user', 'active', NULL, '$2y$10$ECnJH78yB5h3aVpc0N8K.eRgKHjnLl2HGK.Csq6jfBMVR6FPlCjmu', NULL, '2026-12-01 05:01:11', '2026-12-01 05:01:11', '+17777891999', 'ZuqT4Is7bu', '2008-11-06', '00:00:00', 0),
(426, 'twfnTyUNSh', 'sharlahowie11072000@outlook.com', 'user', 'active', NULL, '$2y$10$n4Y.kNwQ0P7VbStquU7gVOWJ980Eb7x7XJkAhegpxj7K5dZeKVTRS', NULL, '2026-12-01 05:02:41', '2026-12-01 05:02:41', '+17429203477', 'LdaomOLzT9', '2008-08-23', '00:00:00', 0),
(427, 'o2KQxrFMyw', 'horsttnt@aol.com', 'user', 'active', NULL, '$2y$10$kI/ZV5vuNPTN/FFtA6XDWOTosWD7EtgFmB95HrUao0MmbYHkKv9qW', NULL, '2026-12-01 05:05:46', '2026-12-01 05:05:46', '+14874192232', 'jNSVqpl99k', '2008-09-09', '00:00:00', 0),
(428, 'QoVrOpYxLX', 'jeancharbonnier@hotmail.com', 'user', 'active', NULL, '$2y$10$EIM.aHvQJ5USXoVMp2sPR.uSPKaYfQpzDx.2OLg0tY6k/TOJnRJEO', NULL, '2026-12-01 05:15:37', '2026-12-01 05:15:37', '+15825924588', 'S5FEr1xdUH', '2008-06-23', '00:00:00', 0),
(429, 'zeadwcYXAa', 'FloStoehr@gmx.de', 'user', 'active', NULL, '$2y$10$sMeSZjefUH1h1rCkBnXVSeu56cnkeLsg6oqnIfULIcHQKQsAyNthK', NULL, '2026-12-01 05:43:23', '2026-12-01 05:43:23', '+14055443747', 'uqSUT03qcC', '2008-06-09', '00:00:00', 0),
(430, 'fP5Er3Xgw7', 'nospamlcg@twc.com', 'user', 'active', NULL, '$2y$10$w9xABdMjtRma6/a3TltxjOPxiTA2.YA.7RErBKb0G.KZWTOfSObtG', NULL, '2026-12-01 05:58:50', '2026-12-01 05:58:50', '+16494882827', 'vU0z9Kq7w7', '2008-11-28', '00:00:00', 0),
(431, 'E8Qj277t5R', 'cornelius.poesl@freenet.de', 'user', 'active', NULL, '$2y$10$EEPtvKb8CwVG6jg/n4BIIeTlhhYUDFTwb6NIdHYLM4v1LSzeq3Qf6', NULL, '2026-12-01 06:38:53', '2026-12-01 06:38:53', '+18995828025', 'NScpTOciBl', '2008-06-24', '00:00:00', 0),
(432, 'T7qHAWXHWq', 'SURUDA@COMCAST.NET', 'user', 'active', NULL, '$2y$10$QFCSAKstM.mbHfCCvHyLxu0kI0E9jPwr1V99YqyXKJt6QzT4PyTZO', NULL, '2026-12-01 06:54:33', '2026-12-01 06:54:33', '+16382767973', 'hK2a1t0aXh', '2008-01-25', '00:00:00', 0),
(433, 'v6lg0qhaFS', 'mathayus3602111997@outlook.com', 'user', 'active', NULL, '$2y$10$vVVa0LeRS3Us07RTT1v0IOLXGn2hmeKha6t75hke80/luyBa/211O', NULL, '2026-12-01 07:19:39', '2026-12-01 07:19:39', '+17556998705', '37HYZg5bRU', '2008-10-04', '00:00:00', 0),
(434, 'HlVOmf1XQX', 'WillyTanChengKui1998@hotmail.com', 'user', 'active', NULL, '$2y$10$81fo6syZTp2dhiQl94sOr.riL8FwqPANnPH0tQIc2ouJGsTEw8XlK', NULL, '2026-12-01 08:14:36', '2026-12-01 08:14:36', '+16547895510', 'ynsEnFgq0Z', '2008-10-15', '00:00:00', 0),
(435, 'iguyIc8hxA', 'smorgan@pyklawyers.com', 'user', 'active', NULL, '$2y$10$3g5UiE.kw8inzBacy0gCHeImSzb6opZA7F96/TOqBnt2PcWz8Fofa', NULL, '2026-12-01 09:14:11', '2026-12-01 09:14:11', '+17593442241', 'eB86CdJKIP', '2008-04-16', '00:00:00', 0),
(436, 'QMc5qJrkTe', 'kaylasmith512842@yahoo.com', 'user', 'active', NULL, '$2y$10$EFyMzKw5hWhvrXOE8zi2AO8oOw5xEZLCSkHpjb2.k2yBbQ8j3H5Ha', NULL, '2026-12-01 10:54:24', '2026-12-01 10:54:24', '+13382745332', '9OWmQpxLuX', '2008-07-02', '00:00:00', 0),
(437, 'SAR6P9Ixds', 'ya.nessa2009@hotmail.com', 'user', 'active', NULL, '$2y$10$A.PMeYathtHffHuNKa2fde4PKef5y.BBoQ1YjFEI6hiwugh1sw2HS', NULL, '2026-12-01 11:48:28', '2026-12-01 11:48:28', '+17988822616', 'TVJx6d0NDh', '2008-04-04', '00:00:00', 0),
(438, '2wFfaCuy29', 'Mara.urlaub@web.de', 'user', 'active', NULL, '$2y$10$XxQmA3qrhsIdg6Qu93fxhuknozQPrhgD7XENzT7AJmwVBNdcp3d5G', NULL, '2026-12-01 13:13:18', '2026-12-01 13:13:18', '+13801586246', 'X1IeODUQoQ', '2008-01-08', '00:00:00', 0),
(439, 'Sgfu7fwlFz', 'tobias.leukel@web.de', 'user', 'active', NULL, '$2y$10$8TwHF8HcyvSH1Ti5xasUM.lnwIkC0GGySQB.cUbQ09eamut3ouRhK', NULL, '2026-12-01 13:33:41', '2026-12-01 13:33:41', '+13449326332', 'sunSWIagR1', '2008-01-01', '00:00:00', 0),
(440, 'bDHUpNM8mD', 'mruzic89@web.de', 'user', 'active', NULL, '$2y$10$h4PZZzFj4/0nvCvvJBGYruK8VsCbNO7BVnCMD1knzkDM3.oq8IyBu', NULL, '2026-12-01 13:36:56', '2026-12-01 13:36:56', '+16028722217', 'XSX067fzKt', '2008-07-15', '00:00:00', 0),
(441, '19Vx0lj00B', 'edwinldg@aol.com', 'user', 'active', NULL, '$2y$10$0LqEv/VmrNPpD5B3Grq19euztbVUWTb5vRzePp9OoMuBfF7i80.nW', NULL, '2026-12-01 14:37:15', '2026-12-01 14:37:15', '+16251177919', 'K2sXSlZuXS', '2008-12-09', '00:00:00', 0),
(442, '5krG50FWdZ', 'Olaf.Grunenberg@t-online.de', 'user', 'active', NULL, '$2y$10$HvmhIwSyCPCGZtJ0GkKjSOh3xeAftHR/DKAat8iK5OaSoI9FLXrDW', NULL, '2026-12-01 14:45:54', '2026-12-01 14:45:54', '+15874938289', 'J1nfCN4gs4', '2008-10-09', '00:00:00', 0),
(443, 'PgePS4XHxA', 'anja.nadzeika@web.de', 'user', 'active', NULL, '$2y$10$SRlEsjMGIIxY0wkJ7d./uegGcet28F5tpzxlfwXjjv447iW0OanzK', NULL, '2026-12-01 15:25:01', '2026-12-01 15:25:01', '+15321449962', 'sBwiyJ4E6C', '2008-11-14', '00:00:00', 0),
(444, 'KXOX6WFoCc', 'mvoelskow@gmx.de', 'user', 'active', NULL, '$2y$10$eqVbpxdFYXnaZw1GWjxOkusRmUHqnCw1vj4DnuwCf6/4Wj4OwR6lq', NULL, '2026-12-01 15:51:07', '2026-12-01 15:51:07', '+17702644710', 'T71XF3RaU1', '2008-12-12', '00:00:00', 0),
(445, 'gDtVr4a5G2', 'vanessa.serrano@qwest.net', 'user', 'active', NULL, '$2y$10$.iYqZ7XFlVdsQwrCOWZKQ.MOKyJHu3BOW/jBbetP9wIv0ZoFAaZJ6', NULL, '2026-12-01 16:00:38', '2026-12-01 16:00:38', '+13108065724', 'XEsvtBTSFu', '2008-02-01', '00:00:00', 0),
(446, 'wllb9WFkHR', 'bokskorn88@hotmail.de', 'user', 'active', NULL, '$2y$10$XSeS4bxaFn3.3xQdhuRBc.eor/zv32/9K8ZoNQlsj1KLqZMGC8C6u', NULL, '2026-12-01 16:29:47', '2026-12-01 16:29:47', '+13554299584', '7QneYsvlph', '2008-04-04', '00:00:00', 0),
(447, 'SQc2b8ENsX', 'l-carl4@gmx.de', 'user', 'active', NULL, '$2y$10$FSx9tXx1OE7rreK7wy2tN.omMJ7u7hh3riERuft/IgGYTufKgLCk2', NULL, '2026-12-01 17:05:39', '2026-12-01 17:05:39', '+13181356921', 'kdJqc3GOJa', '2008-01-20', '00:00:00', 0),
(448, 'ESksACFI5x', 'nhazelton@aol.com', 'user', 'active', NULL, '$2y$10$CMIPz3LoTHweF2qvdETvgODj6VPbPtRGsPjkviAdRu.hLrTkrdese', NULL, '2026-12-01 17:21:59', '2026-12-01 17:21:59', '+13612195729', '00fXxlmERr', '2008-03-16', '00:00:00', 0),
(449, 'qunvH35PAx', 'claudiaoehler@gmx.de', 'user', 'active', NULL, '$2y$10$ofH4kLHCBaUjAXYOkdhVVOmcCc5/I/UgzDDoxu09ja/R1Oucc/RlO', NULL, '2026-12-01 17:44:26', '2026-12-01 17:44:26', '+16508037224', 'zJyqHoyeE3', '2008-11-15', '00:00:00', 0),
(450, 'nHl751Wtj8', 'just2019@outlook.de', 'user', 'active', NULL, '$2y$10$s/8dEKQsSqP5VD2sqlW37eWHDio6JNmqTcbbb9fzWCLk4gWoLxnR2', NULL, '2026-12-01 18:37:05', '2026-12-01 18:37:05', '+18532402053', 'OGPM703vv7', '2008-10-24', '00:00:00', 0),
(451, 'E9h3NZLypk', 'douglas_bc@hotmail.ca', 'user', 'active', NULL, '$2y$10$flZKv4NAmEcrvY75k9G1feOo651dWcPtQNkNHlaOWpWQOFup4yMIK', NULL, '2026-12-01 18:52:51', '2026-12-01 18:52:51', '+14181299950', 'xpyZNzGsDv', '2008-08-03', '00:00:00', 0),
(452, '6agMgBMWUN', 'sattler-polsterer@web.de', 'user', 'active', NULL, '$2y$10$7FugPFnlctYJJ/3.kLWAdOJL9S/X8PMzHXAj8q4otTVAwwL4c0As.', NULL, '2026-12-01 18:58:35', '2026-12-01 18:58:35', '+18187936652', 'pAD9WnvSMq', '2008-11-05', '00:00:00', 0),
(453, 'zyV5Txfgf3', 'lgatti85214@hotmail.com', 'user', 'active', NULL, '$2y$10$OFzHH4bdxiMJU6J5EUTKgOYMictKjS7aP/pxs3FwyDz9Z064v99JG', NULL, '2026-12-01 20:02:54', '2026-12-01 20:02:54', '+14075344678', 'vBQD1rUcEN', '2008-10-28', '00:00:00', 0),
(454, 'BoQ683tu3S', 'gkooze@optonline.net', 'user', 'active', NULL, '$2y$10$mB9Ch.4FAzLyvU9CM/RWnOx1TdkIa0PrNz.wBqohzU5k3fRGMw1gG', NULL, '2026-12-01 20:07:30', '2026-12-01 20:07:30', '+13369905432', '1HaVWxSpv2', '2008-11-08', '00:00:00', 0),
(455, 'YWNj2dgcjT', 'manuelahiltmair@web.de', 'user', 'active', NULL, '$2y$10$yOTRHG0cp3IsniIWd4nLs.1P6mPqVwp2lIo3pUh5oy.YN/UrT9yka', NULL, '2026-12-01 20:12:14', '2026-12-01 20:12:14', '+13408341563', 'CVeLe0biYD', '2008-10-22', '00:00:00', 0),
(456, 'Vq2ohPDa7b', 'juergenfriedrich78@gmx.de', 'user', 'active', NULL, '$2y$10$j1ifTjWy/BISPQxei7BWNOYfdZZoWUqMF2yCCpQrJUbqvf8TVVnsG', NULL, '2026-12-01 21:05:28', '2026-12-01 21:05:28', '+14472306452', 'TVG4ghHURt', '2008-05-20', '00:00:00', 0);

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
-- Indexes for table `refund_requests`
--
ALTER TABLE `refund_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `refund_requests_booking_id_foreign` (`booking_id`),
  ADD KEY `refund_requests_user_id_foreign` (`user_id`),
  ADD KEY `refund_requests_reviewed_by_foreign` (`reviewed_by`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `reviews_user_id_foreign` (`user_id`),
  ADD KEY `reviews_booking_id_foreign` (`booking_id`);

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
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=137;

--
-- AUTO_INCREMENT for table `booking_assigns`
--
ALTER TABLE `booking_assigns`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=75;

--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=210;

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
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `newsletter_subscribers`
--
ALTER TABLE `newsletter_subscribers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=406;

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
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=324;

--
-- AUTO_INCREMENT for table `professional_applications`
--
ALTER TABLE `professional_applications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=305;

--
-- AUTO_INCREMENT for table `recordings`
--
ALTER TABLE `recordings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `refund_requests`
--
ALTER TABLE `refund_requests`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=275;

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
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=457;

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
-- Constraints for table `refund_requests`
--
ALTER TABLE `refund_requests`
  ADD CONSTRAINT `refund_requests_booking_id_foreign` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `refund_requests_reviewed_by_foreign` FOREIGN KEY (`reviewed_by`) REFERENCES `admins` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `refund_requests_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_booking_id_foreign` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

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
