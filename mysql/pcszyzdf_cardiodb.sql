-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 21, 2025 at 07:09 PM
-- Server version: 8.0.43-cll-lve
-- PHP Version: 8.4.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `pcszyzdf_cardiodb`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_broadcasts`
--

CREATE TABLE `admin_broadcasts` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `subject` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `recipient_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `recipient_criteria` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  `sent_count` int NOT NULL DEFAULT '0',
  `failed_count` int NOT NULL DEFAULT '0',
  `sent_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ;

--
-- Dumping data for table `admin_broadcasts`
--

INSERT INTO `admin_broadcasts` (`id`, `user_id`, `subject`, `message`, `recipient_type`, `recipient_criteria`, `sent_count`, `failed_count`, `sent_at`, `created_at`, `updated_at`) VALUES
(2, 2, 'Hello sir', 'hello sir <b> Welcome </b>', 'user', '{\"user_id\":\"1\"}', 1, 0, '2025-12-17 05:55:05', '2025-12-17 05:55:04', '2025-12-17 05:55:05'),
(3, 2, 'Welcome to CardioDB – Complete Your Profile & Join the Cardiac Community', '<body style=\"font-family: Arial, Helvetica, sans-serif; color:#333; line-height:1.5;\">\r\n\r\n  <p>Dear <strong>[Name]</strong>,</p>\r\n\r\n  <p>\r\n    Welcome to <strong>CardioDB</strong> — a dedicated professional network for the cardiovascular and thoracic care community.\r\n  </p>\r\n\r\n  <p>\r\n    To get the most benefit from the platform, we strongly encourage you to:\r\n  </p>\r\n\r\n  <ul>\r\n    <li>Complete your professional profile</li>\r\n    <li>Upload a clear profile picture</li>\r\n  </ul>\r\n\r\n  <p>\r\n    <strong>Complete profiles rank higher</strong> in search results and are more easily discovered by patients and fellow professionals.\r\n  </p>\r\n\r\n  <p>\r\n    <strong>Why CardioDB?</strong><br>\r\n    • Connect with cardiac professionals and institutions<br>\r\n    • Share knowledge through the CardioDB Library<br>\r\n    • Increase your visibility to patients seeking care<br>\r\n    • Be part of a focused cardiovascular ecosystem\r\n  </p>\r\n\r\n  <p>\r\n    Visit your dashboard to complete your profile and start exploring.\r\n  </p>\r\n\r\n  <p>\r\n    Warm regards,<br>\r\n    <strong>CardioDB Admin Team</strong><br>\r\n    <a href=\"https://cardiodb.mikro.pk\">cardiodb.mikro.pk</a>\r\n  </p>\r\n\r\n</body', 'user', '{\"user_id\":\"1\"}', 1, 0, '2025-12-17 08:41:23', '2025-12-17 08:41:23', '2025-12-17 08:41:23'),
(5, 2, 'New on CardioDB: Secure Patient Leads & Inquiries', '<!DOCTYPE html>\r\n<html>\r\n<head>\r\n  <meta charset=\"UTF-8\">\r\n  <title>New Feature: Secure Leads Generation</title>\r\n</head>\r\n<body style=\"font-family: Arial, Helvetica, sans-serif; color:#333; line-height:1.6;\">\r\n\r\n    <p>\r\n    We are pleased to introduce a new feature on <strong>CardioDB</strong> designed to help you\r\n    <strong>connect with genuine patients while keeping your contact information secure</strong>.\r\n  </p>\r\n\r\n  <h3 style=\"color:#0b5ed7;\">🔐 Secure Leads Generation</h3>\r\n\r\n  <p>\r\n    To protect your privacy, your personal contact details are <strong>not visible</strong> to\r\n    non-logged-in users (patients or general visitors).\r\n  </p>\r\n\r\n  <p>\r\n    Instead, patients can use the <strong>“Contact This Professional”</strong> form available on\r\n    your profile.\r\n  </p>\r\n\r\n  <p>\r\n    When a patient submits an inquiry:\r\n  </p>\r\n\r\n  <ul>\r\n    <li>The query is sent directly to your <strong>registered email address</strong></li>\r\n    <li>The inquiry appears in the <strong>“Leads”</strong> section of your CardioDB dashboard</li>\r\n  </ul>\r\n\r\n  <h3 style=\"color:#0b5ed7;\">📊 Manage Your Leads</h3>\r\n\r\n  <ul>\r\n    <li>View and track patient inquiries</li>\r\n    <li>Manage and organize potential patient leads</li>\r\n    <li>Reply directly to inquiries via email</li>\r\n    <li>Maintain a secure record of communications</li>\r\n  </ul>\r\n\r\n  <h3 style=\"color:#0b5ed7;\">🎯 Why This Is Valuable</h3>\r\n\r\n  <ul>\r\n    <li>Receive genuine patient inquiries</li>\r\n    <li>Protect your privacy and contact details</li>\r\n    <li>Improve patient–doctor trust</li>\r\n    <li>Convert online searches into real clinic visits</li>\r\n  </ul>\r\n\r\n  <p>\r\n    We encourage you to complete your profile, keep your information up to date,\r\n    and regularly check the <strong>Leads</strong> section in your dashboard.\r\n  </p>\r\n\r\n  <p>\r\n    This feature is now <strong>live and available</strong> to all CardioDB members.\r\n  </p>\r\n\r\n  <p>\r\n    Warm regards,<br>\r\n    <strong>CardioDB Administration Team</strong><br>\r\n    <a href=\"https://cardiodb.mikro.pk\">https://cardiodb.mikro.pk</a>\r\n  </p>\r\n\r\n</body>\r\n</html>', 'all', NULL, 27, 21, '2025-12-18 21:07:49', '2025-12-18 21:07:47', '2025-12-18 21:07:49'),
(6, 2, 'Please Re-Upload profile picture', 'Dear Sir,\r\nWe feel sorry about missing your profile picture, which was accidently deleted during system update. You are requested to login and upload your profile picture again, to make your profile look more elegant and profesiional', 'user', '{\"user_id\":\"38\"}', 1, 0, '2025-12-18 21:14:24', '2025-12-18 21:14:24', '2025-12-18 21:14:24');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('cardiodb-cache-0286dd552c9bea9a69ecb3759e7b94777635514b', 'i:1;', 1765978326),
('cardiodb-cache-0286dd552c9bea9a69ecb3759e7b94777635514b:timer', 'i:1765978326;', 1765978326),
('cardiodb-cache-0a57cb53ba59c46fc4b692527a38a87c78d84028', 'i:1;', 1765813025),
('cardiodb-cache-0a57cb53ba59c46fc4b692527a38a87c78d84028:timer', 'i:1765813025;', 1765813025),
('cardiodb-cache-22d200f8670dbdb3e253a90eee5098477c95c23d', 'i:1;', 1765819906),
('cardiodb-cache-22d200f8670dbdb3e253a90eee5098477c95c23d:timer', 'i:1765819906;', 1765819906),
('cardiodb-cache-2a459380709e2fe4ac2dae5733c73225ff6cfee1', 'i:1;', 1766325305),
('cardiodb-cache-2a459380709e2fe4ac2dae5733c73225ff6cfee1:timer', 'i:1766325305;', 1766325305),
('cardiodb-cache-2e01e17467891f7c933dbaa00e1459d23db3fe4f', 'i:1;', 1766016926),
('cardiodb-cache-2e01e17467891f7c933dbaa00e1459d23db3fe4f:timer', 'i:1766016926;', 1766016926),
('cardiodb-cache-511a418e72591eb7e33f703f04c3fa16df6c90bd', 'i:1;', 1766289609),
('cardiodb-cache-511a418e72591eb7e33f703f04c3fa16df6c90bd:timer', 'i:1766289609;', 1766289609),
('cardiodb-cache-54ceb91256e8190e474aa752a6e0650a2df5ba37', 'i:2;', 1766208038),
('cardiodb-cache-54ceb91256e8190e474aa752a6e0650a2df5ba37:timer', 'i:1766208038;', 1766208038),
('cardiodb-cache-5a5b0f9b7d3f8fc84c3cef8fd8efaaa6c70d75ab', 'i:1;', 1766210835),
('cardiodb-cache-5a5b0f9b7d3f8fc84c3cef8fd8efaaa6c70d75ab:timer', 'i:1766210835;', 1766210835),
('cardiodb-cache-5b384ce32d8cdef02bc3a139d4cac0a22bb029e8', 'i:1;', 1765950737),
('cardiodb-cache-5b384ce32d8cdef02bc3a139d4cac0a22bb029e8:timer', 'i:1765950737;', 1765950737),
('cardiodb-cache-632667547e7cd3e0466547863e1207a8c0c0c549', 'i:1;', 1765861619),
('cardiodb-cache-632667547e7cd3e0466547863e1207a8c0c0c549:timer', 'i:1765861619;', 1765861619),
('cardiodb-cache-64e095fe763fc62418378753f9402623bea9e227', 'i:1;', 1765990677),
('cardiodb-cache-64e095fe763fc62418378753f9402623bea9e227:timer', 'i:1765990677;', 1765990677),
('cardiodb-cache-667be543b02294b7624119adc3a725473df39885', 'i:2;', 1766210056),
('cardiodb-cache-667be543b02294b7624119adc3a725473df39885:timer', 'i:1766210056;', 1766210056),
('cardiodb-cache-6c1e671f9af5b46d9c1a52067bdf0e53685674f7', 'i:1;', 1766221333),
('cardiodb-cache-6c1e671f9af5b46d9c1a52067bdf0e53685674f7:timer', 'i:1766221333;', 1766221333),
('cardiodb-cache-761f22b2c1593d0bb87e0b606f990ba4974706de', 'i:1;', 1766061565),
('cardiodb-cache-761f22b2c1593d0bb87e0b606f990ba4974706de:timer', 'i:1766061565;', 1766061565),
('cardiodb-cache-7719a1c782a1ba91c031a682a0a2f8658209adbf', 'i:1;', 1765819389),
('cardiodb-cache-7719a1c782a1ba91c031a682a0a2f8658209adbf:timer', 'i:1765819389;', 1765819389),
('cardiodb-cache-887309d048beef83ad3eabf2a79a64a389ab1c9f', 'i:1;', 1765811589),
('cardiodb-cache-887309d048beef83ad3eabf2a79a64a389ab1c9f:timer', 'i:1765811589;', 1765811589),
('cardiodb-cache-8effee409c625e1a2d8f5033631840e6ce1dcb64', 'i:1;', 1766147419),
('cardiodb-cache-8effee409c625e1a2d8f5033631840e6ce1dcb64:timer', 'i:1766147419;', 1766147419),
('cardiodb-cache-9109c85a45b703f87f1413a405549a2cea9ab556', 'i:1;', 1766209776),
('cardiodb-cache-9109c85a45b703f87f1413a405549a2cea9ab556:timer', 'i:1766209776;', 1766209776),
('cardiodb-cache-92cfceb39d57d914ed8b14d0e37643de0797ae56', 'i:1;', 1765977878),
('cardiodb-cache-92cfceb39d57d914ed8b14d0e37643de0797ae56:timer', 'i:1765977878;', 1765977878),
('cardiodb-cache-972a67c48192728a34979d9a35164c1295401b71', 'i:1;', 1765892823),
('cardiodb-cache-972a67c48192728a34979d9a35164c1295401b71:timer', 'i:1765892823;', 1765892823),
('cardiodb-cache-98fbc42faedc02492397cb5962ea3a3ffc0a9243', 'i:1;', 1765979308),
('cardiodb-cache-98fbc42faedc02492397cb5962ea3a3ffc0a9243:timer', 'i:1765979308;', 1765979308),
('cardiodb-cache-admin@cardiodb.tesr|101.53.234.21', 'i:1;', 1766141260),
('cardiodb-cache-admin@cardiodb.tesr|101.53.234.21:timer', 'i:1766141260;', 1766141260),
('cardiodb-cache-af3e133428b9e25c55bc59fe534248e6a0c0f17b', 'i:1;', 1765964755),
('cardiodb-cache-af3e133428b9e25c55bc59fe534248e6a0c0f17b:timer', 'i:1765964755;', 1765964755),
('cardiodb-cache-b46c726114c07cb5943c009ff9b5f969422ffb78', 'i:1;', 1766325672),
('cardiodb-cache-b46c726114c07cb5943c009ff9b5f969422ffb78:timer', 'i:1766325672;', 1766325672),
('cardiodb-cache-b6692ea5df920cad691c20319a6fffd7a4a766b8', 'i:1;', 1765854415),
('cardiodb-cache-b6692ea5df920cad691c20319a6fffd7a4a766b8:timer', 'i:1765854415;', 1765854415),
('cardiodb-cache-b7eb6c689c037217079766fdb77c3bac3e51cb4c', 'i:1;', 1766116747),
('cardiodb-cache-b7eb6c689c037217079766fdb77c3bac3e51cb4c:timer', 'i:1766116747;', 1766116747),
('cardiodb-cache-bc33ea4e26e5e1af1408321416956113a4658763', 'i:1;', 1765811695),
('cardiodb-cache-bc33ea4e26e5e1af1408321416956113a4658763:timer', 'i:1765811695;', 1765811695),
('cardiodb-cache-ca3512f4dfa95a03169c5a670a4c91a19b3077b4', 'i:1;', 1765952256),
('cardiodb-cache-ca3512f4dfa95a03169c5a670a4c91a19b3077b4:timer', 'i:1765952256;', 1765952256),
('cardiodb-cache-cb4e5208b4cd87268b208e49452ed6e89a68e0b8', 'i:1;', 1765824677),
('cardiodb-cache-cb4e5208b4cd87268b208e49452ed6e89a68e0b8:timer', 'i:1765824677;', 1765824677),
('cardiodb-cache-cb7a1d775e800fd1ee4049f7dca9e041eb9ba083', 'i:1;', 1765946616),
('cardiodb-cache-cb7a1d775e800fd1ee4049f7dca9e041eb9ba083:timer', 'i:1765946616;', 1765946616),
('cardiodb-cache-contact-form:116.71.15.34', 'i:1;', 1766207893),
('cardiodb-cache-contact-form:116.71.15.34:timer', 'i:1766207893;', 1766207893),
('cardiodb-cache-contact-form:182.190.195.61', 'i:1;', 1765820243),
('cardiodb-cache-contact-form:182.190.195.61:timer', 'i:1765820243;', 1765820243),
('cardiodb-cache-dr.mukhdoom@gmail.com|116.71.15.34', 'i:1;', 1766205656),
('cardiodb-cache-dr.mukhdoom@gmail.com|116.71.15.34:timer', 'i:1766205656;', 1766205656),
('cardiodb-cache-e1822db470e60d090affd0956d743cb0e7cdf113', 'i:1;', 1766115097),
('cardiodb-cache-e1822db470e60d090affd0956d743cb0e7cdf113:timer', 'i:1766115097;', 1766115097),
('cardiodb-cache-f1f836cb4ea6efb2a0b1b99f41ad8b103eff4b59', 'i:1;', 1765888215),
('cardiodb-cache-f1f836cb4ea6efb2a0b1b99f41ad8b103eff4b59:timer', 'i:1765888215;', 1765888215),
('cardiodb-cache-f6e1126cedebf23e1463aee73f9df08783640400', 'i:2;', 1765811339),
('cardiodb-cache-f6e1126cedebf23e1463aee73f9df08783640400:timer', 'i:1765811339;', 1765811339),
('cardiodb-cache-fb644351560d8296fe6da332236b1f8d61b2828a', 'i:1;', 1765979461),
('cardiodb-cache-fb644351560d8296fe6da332236b1f8d61b2828a:timer', 'i:1765979461;', 1765979461),
('cardiodb-cache-fc074d501302eb2b93e2554793fcaf50b3bf7291', 'i:1;', 1765946359),
('cardiodb-cache-fc074d501302eb2b93e2554793fcaf50b3bf7291:timer', 'i:1765946359;', 1765946359),
('cardiodb-cache-fe2ef495a1152561572949784c16bf23abb28057', 'i:1;', 1765979646),
('cardiodb-cache-fe2ef495a1152561572949784c16bf23abb28057:timer', 'i:1765979646;', 1765979646),
('cardiodb-cache-rehmansarwar@yahoo.com|182.189.247.246', 'i:1;', 1766209810),
('cardiodb-cache-rehmansarwar@yahoo.com|182.189.247.246:timer', 'i:1766209810;', 1766209810),
('cardiodb-cache-spatie.permission.cache', 'a:3:{s:5:\"alias\";a:4:{s:1:\"a\";s:2:\"id\";s:1:\"b\";s:4:\"name\";s:1:\"c\";s:10:\"guard_name\";s:1:\"r\";s:5:\"roles\";}s:11:\"permissions\";a:20:{i:0;a:4:{s:1:\"a\";i:1;s:1:\"b\";s:10:\"view users\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:1;a:4:{s:1:\"a\";i:2;s:1:\"b\";s:10:\"edit users\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:2;a:4:{s:1:\"a\";i:3;s:1:\"b\";s:12:\"delete users\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:3;a:4:{s:1:\"a\";i:4;s:1:\"b\";s:18:\"view verifications\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:4;a:4:{s:1:\"a\";i:5;s:1:\"b\";s:20:\"manage verifications\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:5;a:4:{s:1:\"a\";i:6;s:1:\"b\";s:12:\"view clinics\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:6;a:4:{s:1:\"a\";i:7;s:1:\"b\";s:14:\"manage clinics\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:7;a:4:{s:1:\"a\";i:8;s:1:\"b\";s:16:\"view specialties\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:8;a:4:{s:1:\"a\";i:9;s:1:\"b\";s:18:\"manage specialties\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:9;a:4:{s:1:\"a\";i:10;s:1:\"b\";s:10:\"view posts\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:10;a:4:{s:1:\"a\";i:11;s:1:\"b\";s:12:\"manage posts\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:11;a:4:{s:1:\"a\";i:12;s:1:\"b\";s:16:\"view connections\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:12;a:4:{s:1:\"a\";i:13;s:1:\"b\";s:18:\"manage connections\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:13;a:4:{s:1:\"a\";i:14;s:1:\"b\";s:24:\"send connection requests\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:14;a:4:{s:1:\"a\";i:15;s:1:\"b\";s:22:\"manage own connections\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:15;a:4:{s:1:\"a\";i:16;s:1:\"b\";s:12:\"create posts\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:16;a:4:{s:1:\"a\";i:17;s:1:\"b\";s:14:\"edit own posts\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:17;a:4:{s:1:\"a\";i:18;s:1:\"b\";s:16:\"delete own posts\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:18;a:4:{s:1:\"a\";i:19;s:1:\"b\";s:14:\"react to posts\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:19;a:4:{s:1:\"a\";i:20;s:1:\"b\";s:16:\"comment on posts\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}}s:5:\"roles\";a:2:{i:0;a:3:{s:1:\"a\";i:1;s:1:\"b\";s:5:\"admin\";s:1:\"c\";s:3:\"web\";}i:1;a:3:{s:1:\"a\";i:2;s:1:\"b\";s:4:\"user\";s:1:\"c\";s:3:\"web\";}}}', 1766374113),
('cardiodb-cache-srgilani9@hotmail.com|104.28.143.163', 'i:2;', 1765978085),
('cardiodb-cache-srgilani9@hotmail.com|104.28.143.163:timer', 'i:1765978085;', 1765978085),
('laravel-cache-356a192b7913b04c54574d18c28d46e6395428ab', 'i:1;', 1765704468),
('laravel-cache-356a192b7913b04c54574d18c28d46e6395428ab:timer', 'i:1765704468;', 1765704468),
('laravel-cache-4d134bc072212ace2df385dae143139da74ec0ef', 'i:1;', 1765733426),
('laravel-cache-4d134bc072212ace2df385dae143139da74ec0ef:timer', 'i:1765733426;', 1765733426),
('laravel-cache-contact-form:101.53.234.21', 'i:1;', 1765731914),
('laravel-cache-contact-form:101.53.234.21:timer', 'i:1765731914;', 1765731914),
('laravel-cache-contact-form:127.0.0.1', 'i:1;', 1765730811),
('laravel-cache-contact-form:127.0.0.1:timer', 'i:1765730811;', 1765730811),
('laravel-cache-spatie.permission.cache', 'a:3:{s:5:\"alias\";a:4:{s:1:\"a\";s:2:\"id\";s:1:\"b\";s:4:\"name\";s:1:\"c\";s:10:\"guard_name\";s:1:\"r\";s:5:\"roles\";}s:11:\"permissions\";a:20:{i:0;a:4:{s:1:\"a\";i:1;s:1:\"b\";s:10:\"view users\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:1;a:4:{s:1:\"a\";i:2;s:1:\"b\";s:10:\"edit users\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:2;a:4:{s:1:\"a\";i:3;s:1:\"b\";s:12:\"delete users\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:3;a:4:{s:1:\"a\";i:4;s:1:\"b\";s:18:\"view verifications\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:4;a:4:{s:1:\"a\";i:5;s:1:\"b\";s:20:\"manage verifications\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:5;a:4:{s:1:\"a\";i:6;s:1:\"b\";s:12:\"view clinics\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:6;a:4:{s:1:\"a\";i:7;s:1:\"b\";s:14:\"manage clinics\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:7;a:4:{s:1:\"a\";i:8;s:1:\"b\";s:16:\"view specialties\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:8;a:4:{s:1:\"a\";i:9;s:1:\"b\";s:18:\"manage specialties\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:9;a:4:{s:1:\"a\";i:10;s:1:\"b\";s:10:\"view posts\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:10;a:4:{s:1:\"a\";i:11;s:1:\"b\";s:12:\"manage posts\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:11;a:4:{s:1:\"a\";i:12;s:1:\"b\";s:16:\"view connections\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:12;a:4:{s:1:\"a\";i:13;s:1:\"b\";s:18:\"manage connections\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:13;a:4:{s:1:\"a\";i:14;s:1:\"b\";s:24:\"send connection requests\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:14;a:4:{s:1:\"a\";i:15;s:1:\"b\";s:22:\"manage own connections\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:15;a:4:{s:1:\"a\";i:16;s:1:\"b\";s:12:\"create posts\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:16;a:4:{s:1:\"a\";i:17;s:1:\"b\";s:14:\"edit own posts\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:17;a:4:{s:1:\"a\";i:18;s:1:\"b\";s:16:\"delete own posts\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:18;a:4:{s:1:\"a\";i:19;s:1:\"b\";s:14:\"react to posts\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:19;a:4:{s:1:\"a\";i:20;s:1:\"b\";s:16:\"comment on posts\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}}s:5:\"roles\";a:2:{i:0;a:3:{s:1:\"a\";i:1;s:1:\"b\";s:5:\"admin\";s:1:\"c\";s:3:\"web\";}i:1;a:3:{s:1:\"a\";i:2;s:1:\"b\";s:4:\"user\";s:1:\"c\";s:3:\"web\";}}}', 1765795524);

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint UNSIGNED NOT NULL,
  `parent_id` bigint UNSIGNED DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `icon` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort_order` int NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `parent_id`, `name`, `slug`, `description`, `icon`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, NULL, 'General Cardiology', 'general-cardiology', 'Comprehensive resources on general cardiology including ischemic heart disease and heart failure', 'heart', 1, 1, '2025-12-14 11:15:42', '2025-12-14 11:15:42'),
(2, 1, 'Ischemic Heart Disease', 'ischemic-heart-disease', 'Resources on coronary artery disease, angina, and acute coronary syndromes', NULL, 1, 1, '2025-12-14 11:15:42', '2025-12-14 11:15:42'),
(3, 2, 'Stable Angina & ACS', 'stable-angina-acs', 'Management of stable angina and acute coronary syndromes', NULL, 1, 1, '2025-12-14 11:15:42', '2025-12-14 11:15:42'),
(4, 2, 'STEMI/NSTEMI Management', 'stemi-nstemi-management', 'Acute MI diagnosis and treatment protocols', NULL, 2, 1, '2025-12-14 11:15:42', '2025-12-14 11:15:42'),
(5, 1, 'Heart Failure & Cardiomyopathy', 'heart-failure-cardiomyopathy', 'Heart failure management and cardiomyopathy resources', NULL, 2, 1, '2025-12-14 11:15:42', '2025-12-14 11:15:42'),
(6, 5, 'Acute & Chronic Heart Failure', 'acute-chronic-heart-failure', 'Management strategies for acute and chronic HF', NULL, 1, 1, '2025-12-14 11:15:42', '2025-12-14 11:15:42'),
(7, 5, 'Advanced Heart Failure & Transplant', 'advanced-heart-failure-transplant', 'Advanced HF therapies, VAD, and heart transplantation', NULL, 2, 1, '2025-12-14 11:15:42', '2025-12-14 11:15:42'),
(8, NULL, 'Interventional Cardiology', 'interventional-cardiology', 'Resources on coronary and structural heart interventions', 'stethoscope', 2, 1, '2025-12-14 11:15:42', '2025-12-14 11:15:42'),
(9, 8, 'Coronary Interventions', 'coronary-interventions', 'PCI, stenting, and complex coronary procedures', NULL, 1, 1, '2025-12-14 11:15:42', '2025-12-14 11:15:42'),
(10, 9, 'PCI, Stenting & Complex Lesions', 'pci-stenting-complex-lesions', 'Percutaneous coronary interventions and complex cases', NULL, 1, 1, '2025-12-14 11:15:42', '2025-12-14 11:15:42'),
(11, 8, 'Structural Interventions', 'structural-interventions', 'TAVR, valve repairs, and structural heart procedures', NULL, 2, 1, '2025-12-14 11:15:42', '2025-12-14 11:15:42'),
(12, 11, 'TAVR, MitraClip & Septal Closures', 'tavr-mitraclip-septal-closures', 'Transcatheter valve therapies and defect closures', NULL, 1, 1, '2025-12-14 11:15:42', '2025-12-14 11:15:42'),
(13, NULL, 'Cardiac Surgery', 'cardiac-surgery', 'Surgical techniques and perioperative care in cardiac surgery', 'user-md', 3, 1, '2025-12-14 11:15:42', '2025-12-14 11:15:42'),
(14, 13, 'CABG & Coronary Surgery', 'cabg-coronary-surgery', 'Coronary artery bypass grafting and related procedures', NULL, 1, 1, '2025-12-14 11:15:42', '2025-12-14 11:15:42'),
(15, 13, 'Valve & Aortic Surgery', 'valve-aortic-surgery', 'Valve repair/replacement and aortic surgery', NULL, 2, 1, '2025-12-14 11:15:42', '2025-12-14 11:15:42'),
(16, NULL, 'Electrophysiology', 'electrophysiology', 'Cardiac arrhythmias, ablation procedures, and device therapy', 'heartbeat', 4, 1, '2025-12-14 11:15:42', '2025-12-14 11:15:42'),
(17, 16, 'Arrhythmias & Ablation', 'arrhythmias-ablation', 'Diagnosis and ablation of cardiac arrhythmias', NULL, 1, 1, '2025-12-14 11:15:43', '2025-12-14 11:15:43'),
(18, 17, 'AFib, VT & SVT Management', 'afib-vt-svt-management', 'Management of atrial and ventricular arrhythmias', NULL, 1, 1, '2025-12-14 11:15:43', '2025-12-14 11:15:43'),
(19, 16, 'Cardiac Devices', 'cardiac-devices', 'Implantable cardiac devices and programming', NULL, 2, 1, '2025-12-14 11:15:43', '2025-12-14 11:15:43'),
(20, 19, 'Pacemakers, ICDs & CRT', 'pacemakers-icds-crt', 'Device implantation, programming, and follow-up', NULL, 1, 1, '2025-12-14 11:15:43', '2025-12-14 11:15:43'),
(21, NULL, 'Cardiac Imaging', 'cardiac-imaging', 'Diagnostic imaging modalities in cardiovascular medicine', 'image', 5, 1, '2025-12-14 11:15:43', '2025-12-14 11:15:43'),
(22, 21, 'Echocardiography', 'echocardiography', 'Transthoracic, transesophageal, and stress echocardiography', NULL, 1, 1, '2025-12-14 11:15:43', '2025-12-14 11:15:43'),
(23, 21, 'Advanced Imaging (CT, MRI, Nuclear)', 'advanced-imaging-ct-mri-nuclear', 'Cardiac CT, MRI, and nuclear cardiology imaging', NULL, 2, 1, '2025-12-14 11:15:43', '2025-12-14 11:15:43'),
(24, NULL, 'Pediatric & Congenital', 'pediatric-congenital', 'Congenital heart disease and pediatric cardiology', 'child', 6, 1, '2025-12-14 11:15:43', '2025-12-14 11:15:43'),
(25, 24, 'Congenital Heart Disease', 'congenital-heart-disease', 'Diagnosis and management of congenital cardiac defects', NULL, 1, 1, '2025-12-14 11:15:43', '2025-12-14 11:15:43'),
(26, 24, 'Pediatric Cardiac Surgery', 'pediatric-cardiac-surgery', 'Surgical correction of congenital heart defects', NULL, 2, 1, '2025-12-14 11:15:43', '2025-12-14 11:15:43'),
(27, NULL, 'Cardiac Anesthesia & Critical Care', 'cardiac-anesthesia-critical-care', 'Perioperative anesthesia and intensive care for cardiac patients', 'hospital', 7, 1, '2025-12-14 11:15:43', '2025-12-14 11:15:43'),
(28, 27, 'Cardiac Anesthesia', 'cardiac-anesthesia', 'Anesthetic management for cardiac procedures', NULL, 1, 1, '2025-12-14 11:15:43', '2025-12-14 11:15:43'),
(29, 27, 'ICU & Perioperative Care', 'icu-perioperative-care', 'Critical care and perioperative management', NULL, 2, 1, '2025-12-14 11:15:43', '2025-12-14 11:15:43'),
(30, NULL, 'Guidelines & Protocols', 'guidelines-protocols', 'Clinical practice guidelines and management protocols', 'file-medical', 8, 1, '2025-12-14 11:15:43', '2025-12-14 11:15:43'),
(31, 30, 'Clinical Guidelines', 'clinical-guidelines', 'ACC/AHA, ESC, and other international guidelines', NULL, 1, 1, '2025-12-14 11:15:43', '2025-12-14 11:15:43'),
(32, 30, 'Management Protocols', 'management-protocols', 'Emergency, ICU, and perioperative protocols', NULL, 2, 1, '2025-12-14 11:15:43', '2025-12-14 11:15:43');

-- --------------------------------------------------------

--
-- Table structure for table `category_document`
--

CREATE TABLE `category_document` (
  `id` bigint UNSIGNED NOT NULL,
  `category_id` bigint UNSIGNED NOT NULL,
  `document_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `category_document`
--

INSERT INTO `category_document` (`id`, `category_id`, `document_id`, `created_at`, `updated_at`) VALUES
(1, 1, 1, '2025-12-14 11:18:05', '2025-12-14 11:18:05'),
(2, 32, 2, '2025-12-14 12:06:31', '2025-12-14 12:06:31'),
(3, 14, 3, '2025-12-15 09:56:49', '2025-12-15 09:56:49'),
(4, 13, 4, '2025-12-15 21:49:28', '2025-12-15 21:49:28'),
(5, 1, 5, '2025-12-15 21:52:47', '2025-12-15 21:52:47'),
(6, 2, 6, '2025-12-17 08:35:42', '2025-12-17 08:35:42'),
(7, 9, 6, '2025-12-17 08:35:42', '2025-12-17 08:35:42'),
(8, 14, 6, '2025-12-17 08:35:42', '2025-12-17 08:35:42'),
(9, 5, 7, '2025-12-18 21:51:33', '2025-12-18 21:51:33'),
(10, 13, 8, '2025-12-19 01:08:20', '2025-12-19 01:08:20'),
(11, 13, 9, '2025-12-19 01:12:11', '2025-12-19 01:12:11'),
(12, 1, 10, '2025-12-19 05:54:34', '2025-12-19 05:54:34'),
(13, 13, 11, '2025-12-20 04:16:19', '2025-12-20 04:16:19'),
(14, 2, 12, '2025-12-20 04:21:23', '2025-12-20 04:21:23'),
(15, 8, 12, '2025-12-20 04:21:23', '2025-12-20 04:21:23'),
(16, 14, 12, '2025-12-20 04:21:23', '2025-12-20 04:21:23'),
(17, 14, 13, '2025-12-20 22:41:05', '2025-12-20 22:41:05');

-- --------------------------------------------------------

--
-- Table structure for table `clinics`
--

CREATE TABLE `clinics` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `facility_type` enum('hospital','clinic','diagnostic_center','imaging_center','laboratory','rehabilitation_center','physiotherapy_center','biomedical_engineering','biomedical_sales','medical_supplies','other') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'clinic',
  `address` text COLLATE utf8mb4_unicode_ci,
  `city` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `state` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country_id` bigint UNSIGNED DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `picture` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `about` text COLLATE utf8mb4_unicode_ci,
  `specialization_focus` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `equipment_list` text COLLATE utf8mb4_unicode_ci COMMENT 'JSON array of equipment',
  `operating_hours` text COLLATE utf8mb4_unicode_ci COMMENT 'JSON object of operating hours',
  `accreditation` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Certifications: ISO, NABH, JCI, etc.',
  `home_service_available` tinyint(1) NOT NULL DEFAULT '0',
  `online_reports` tinyint(1) NOT NULL DEFAULT '0',
  `emergency_services` tinyint(1) NOT NULL DEFAULT '0',
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  `view_count` bigint UNSIGNED NOT NULL DEFAULT '0',
  `ranking_score` decimal(8,2) NOT NULL DEFAULT '0.00' COMMENT 'Overall ranking score',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `clinics`
--

INSERT INTO `clinics` (`id`, `name`, `facility_type`, `address`, `city`, `state`, `country_id`, `is_active`, `picture`, `phone`, `about`, `specialization_focus`, `equipment_list`, `operating_hours`, `accreditation`, `home_service_available`, `online_reports`, `emergency_services`, `latitude`, `longitude`, `view_count`, `ranking_score`, `created_at`, `updated_at`) VALUES
(1, 'National Institute of Cardiovascular Diseases NICVD', 'hospital', 'Rafiqui (H.J.) Shaheed Road', 'Karachi', 'Sindh', 1, 1, 'clinics/clinic_69461b79cb4eb_1766202233.jpg', '+92 21 99201309', 'Leading cardiac care hospital in Pakistan offering comprehensive cardiovascular services including emergency care, interventional procedures, and cardiac surgery.', 'Comprehensive cardiac care, interventional cardiology, cardiac surgery', '[\"Cath Lab\",\"CT Scanner\",\"MRI\",\"Echocardiography\",\"Holter Monitor\"]', NULL, 'ISO 9001:2015 Certified', 0, 1, 1, NULL, NULL, 6, 74.60, '2025-12-14 04:49:57', '2025-12-19 22:43:53'),
(2, 'Armed Forces Institute of Cardiology', 'hospital', 'Military Hospital Rd, Rawalpindi, 46000', 'Rawalpindi', 'Punjab', 1, 1, 'clinics/clinic_694619ec2cc48_1766201836.jpg', '(051) 9271002', 'The Armed Forces Institute of Cardiology also known as the National Institute of Heart Diseases or NIHD is a government and military cardiac hospital located in Rawalpindi Cantonment, Punjab, Pakistan. This 800-bed cardiac health care institute is a major institute and hospital in Pakistan', 'Cardiac surgery, electrophysiology, interventional cardiology', '[\"Advanced Cath Lab\",\"Cardiac MRI\",\"Nuclear Cardiology\",\"3D Echo\"]', NULL, 'JCI Accredited, CPSP, UHS, PMDC', 0, 1, 1, 33.59683030, 73.04542460, 9, 79.90, '2025-12-14 04:49:57', '2025-12-19 22:37:16'),
(3, 'Punjab Institute of Cardiology', 'hospital', 'Jail Road', 'Lahore', 'Punjab', 1, 1, 'clinics/clinic_69461c3b72337_1766202427.jpg', '+92 42 99231274', 'One of the largest cardiac care centers in South Asia providing comprehensive diagnostic, interventional, and surgical services.', 'CABG, valve surgery, pediatric cardiology, interventional procedures', '[\"Multiple Cath Labs\",\"Cardiac CT\",\"TEE\",\"IVUS\",\"FFR\"]', NULL, 'ISO Certified, HEC Recognized', 0, 1, 1, 31.53821190, 74.33356590, 7, 86.70, '2025-12-14 04:49:57', '2025-12-19 22:47:32'),
(4, 'Chughtai Lab Head Office', 'laboratory', '7Jail road, Gulberg', 'Lahore', 'Punjab', 1, 1, 'clinics/clinic_69461a353f0ef_1766201909.jpg', '0311 1456789', 'Advanced cardiac diagnostic center offering comprehensive cardiovascular testing and imaging services with online report delivery.', 'Cardiac biomarkers, lipid profile, ECG, stress testing', '[\"ECG\",\"Holter Monitor\",\"Stress Test\",\"Cardiac Biomarker Lab\"]', NULL, 'CAP Accredited', 1, 1, 0, 31.53503380, 74.34348340, 0, 0.00, '2025-12-14 04:49:57', '2025-12-19 22:38:29'),
(5, 'IDC lab & Diagnostic Center Jail Road', 'diagnostic_center', 'Plot 9 B Jail Rd, Shadman II Shadman 2 Shadman, Lahore, 54000', 'Lahore', 'Punjab', 1, 1, 'clinics/clinic_69461b4e0e6e2_1766202190.jpg', '0311 1000432', 'Multi-specialty diagnostic center with dedicated cardiology wing offering advanced cardiac testing and monitoring.', 'Cardiac diagnostics, blood tests, ECG monitoring', '[\"12-Lead ECG\",\"24-Hour Holter\",\"Event Recorder\",\"Cardiac Lab\"]', NULL, 'ISO 15189:2012', 1, 1, 0, 31.53771750, 74.33687570, 6, 51.10, '2025-12-14 04:49:57', '2025-12-19 22:43:10'),
(6, 'The Aga Khan University Hospital (AKUH)', 'hospital', 'National Stadium Rd, Aga Khan University Hospital, Karachi, 74800', 'Karachi', 'Sindh', 1, 1, 'clinics/clinic_69461bede70e4_1766202349.jpg', '(021) 111 911 911', 'The Aga Khan University Hospital is a private hospital in Karachi, Pakistan. Established in 1985, it is the primary teaching hospital of the Aga Khan University\'s Faculty of Health Sciences. The hospital provides secondary and tertiary care, including diagnosis of disease and team management of patient care', 'Cardiac CT, cardiac MRI, nuclear imaging, 3D/4D echo', '[\"256-Slice CT Scanner\",\"3T Cardiac MRI\",\"SPECT\\/PET Scanner\",\"3D Echo\"]', NULL, NULL, 0, 1, 0, 24.89200570, 67.07471540, 0, 0.00, '2025-12-14 04:49:57', '2025-12-19 22:45:49'),
(7, 'Gambat Institute of Medical Sciences', 'hospital', 'Department of Cardiac Surgery | Gambat', 'Gambat', 'Sindh', 1, 1, 'clinics/clinic_69461b2104351_1766202145.jpg', NULL, 'Specialized cardiac imaging center providing comprehensive non-invasive cardiac imaging services.', 'CT coronary angiography, stress echo, cardiac MRI', '[\"CT Angiography\",\"Cardiac MRI\",\"Stress Echo\",\"Holter Monitoring\"]', NULL, 'CPSP,UHS,PMDC', 0, 1, 1, 27.34537330, 68.54006140, 1, 63.10, '2025-12-14 04:49:57', '2025-12-19 22:42:25'),
(8, 'Rehman Medical Institute - RMI', 'hospital', 'Rehman Medical Institute, 5-B Street Number 2, Phase 5 Hayatabad, Peshawar, 25000', 'Peshawar', 'Khyber Pakhtunkhwa', 1, 1, 'clinics/clinic_69461bd9912fd_1766202329.jpg', '(091) 5838666', 'Outpatient cardiology clinic providing consultations, ECG, echocardiography, and cardiac follow-up care.', 'Preventive cardiology, hypertension management, lipid disorders', '[\"ECG\",\"2D Echo\",\"Holter Monitor\"]', NULL, NULL, 0, 1, 0, 33.99220490, 71.43590670, 1, 39.60, '2025-12-14 04:49:57', '2025-12-19 22:45:29'),
(15, 'Chaudary Pervaiz Elahi Institute of Cardiology', 'hospital', 'GT Road Wazirabad', 'Wazirabad', 'Punjab', 1, 1, 'clinics/clinic_69459985d6b21_1766168965.jpg', '(055) 6609104', 'The Wazirabad Institute of Cardiology (WIC) is a specialized cardiac care center in Wazirabad, Punjab, Pakistan, established as a sub-campus of the Punjab Institute of Cardiology (PIC), aiming to provide advanced heart treatments with modern technology and medical professionals, functioning 24/7, and known for its essential services in the region, although its development has seen phased expansions over the years.', 'CABG, valve surgery, pediatric cardiology, interventional procedures', NULL, NULL, 'CPSP,UHS,PMDC', 0, 0, 1, 32.41026600, 74.12023940, 12, 76.20, '2025-12-15 09:44:06', '2025-12-21 01:08:49'),
(16, 'Faisalabad Institute of Cardiology', 'hospital', NULL, 'Faisalabad', 'Punjab', 1, 1, 'clinics/clinic_69461a588bdf1_1766201944.jpg', '(041) 9201527', NULL, NULL, NULL, NULL, NULL, 0, 0, 0, 31.42205230, 73.08710610, 5, 50.50, '2025-12-15 12:20:19', '2025-12-19 22:39:04'),
(17, 'Chaudary Pervaiz Elahi Institute of Cardiology', 'hospital', 'ابدالی روڈ, Chowk Dera Ada, 60000', 'Multan', 'Punjab', 1, 1, 'clinics/clinic_69461a1b2f48f_1766201883.jpg', '(061) 9201045', 'Multan Institute of Cardiology, is a hospital located in Multan city in Pakistan. It was established by Chaudhry Pervaiz Elahi, the former chief minister of Punjab province, in 2005', NULL, NULL, NULL, 'CPSP,UHS,PMDC', 0, 0, 0, 30.19233740, 71.45070980, 6, 65.60, '2025-12-15 12:24:54', '2025-12-19 22:38:03'),
(18, 'Rawalpindi Institute of Cardiology', 'hospital', 'Rawal Rd, Chaklala Cantt., Rawalpindi, 46000', 'Rawalpindi', 'Punjab', 1, 1, 'clinics/clinic_69461bbed07f7_1766202302.jpg', '(051) 9281111', 'Rawalpindi Institute of Cardiology is a non-profit tertiary level cardiac hospital located on Rawal Road in Rawalpindi, of the Punjab province of Pakistan. Established in 2012, RIC has nearly 50 departments which provide health facilities to several parts of the country.', NULL, NULL, NULL, 'CPSP,UHS,PMDC', 0, 0, 1, 33.61561510, 73.08148870, 7, 59.20, '2025-12-15 12:28:18', '2025-12-19 22:45:02'),
(19, 'Rehmatul-lil-Alameen Institute of Cardiology (RAIC)', 'hospital', 'Main Multan chungi, Multan Rd, Kakazai, Lahore', 'Lahore', 'Punjab', 1, 1, 'clinics/clinic_6946683ac2207_1766221882.jpg', '(042) 99330101', 'We offer state-of-the-art tertiary care and the most advanced cardiovascular facility across Punjab. Our paperless, fully automated hospital provides all heart-related services, including open heart surgery and minimally invasive cardiac surgery.', 'CABG, valve surgery, interventional procedures', NULL, NULL, NULL, 0, 0, 1, 31.49709990, 74.26199930, 1, 37.10, '2025-12-20 04:11:22', '2025-12-20 04:26:27'),
(20, 'Medical Equipments services & ultrasound Repairing', 'biomedical_engineering', '6, Sutlej Block Satluj Block Allama Iqbal Town, Lahore, 54000', 'Lahore', 'Punjab', 1, 1, 'clinics/clinic_69466dc8e0284_1766223304.jpg', '0303 4005412', 'We Deal in Bio Medical Equipments Sales and Services New/ Refurbished Hospital Furniture . Surgical Equipments.Lab Equipments.disposables items .we are Service provider of Medical Equipments . We have Repairing Lab . We work with honestly\"', 'ultrasound', NULL, NULL, NULL, 0, 0, 0, 31.45684380, 74.06516510, 0, 0.00, '2025-12-20 04:35:04', '2025-12-20 04:35:04'),
(21, 'Bahria International Hospital Lahore', 'hospital', 'Takbeer Block Sector B Bahria Town, Lahore, 55150', 'Lahore', 'Punjab', 1, 1, 'clinics/clinic_69476ede2b5c2_1766289118.jpg', '(042) 111 296 297', 'Bahria International Hospital Lahore a subsidiary of Bahria Town comprises of an extensive range of medical specialties, advanced diagnostic technology and outstanding services which has positioned it as a leading comprehensive healthcare provider in the region.\r\nThe hospital’s architecture creates a natural nurturing and healing environment and is a perfect setting in which patients receive personal care and access to the most advanced health care services. Featuring the very latest technology, we are easily accessible and more affordable than any other private healthcare facility in the country. Trained physicians and staff members are available round the clock, ready to manage medical/surgical emergencies.\r\nOur clinical staff are world-class, our facilities state-of-the-art and our Quality of Care standards are the benchmark in private treatment in Pakistan', 'Cardiology, Cardiac Surgery', NULL, NULL, NULL, 0, 0, 0, 31.38789140, 74.03526260, 1, 38.10, '2025-12-20 22:49:11', '2025-12-20 23:04:15'),
(22, 'Evercare Hospital, Lahore', 'hospital', 'D1 Commercial، NECHS Block D 1 Nespak Housing Scheme, Lahore', 'Lahore', 'Punjab', 1, 1, 'clinics/clinic_6947798b632aa_1766291851.jpg', '(042) 111 227 333', 'Evercare Hospital Lahore is a multi-specialty, 270 bed modern hospital with high-quality and affordable clinical, diagnostic and treatment services.', NULL, NULL, NULL, NULL, 0, 0, 1, 31.43722430, 74.28101440, 0, 0.00, '2025-12-20 23:37:31', '2025-12-20 23:37:31'),
(23, 'Saleem Memorial Hospital', 'hospital', 'Plot 20 Mohlanwal Road, opposite Green Forts 2, Satluj Block Green Forts 2, Lahore, 53710', 'Lahore', 'Punjab', 1, 1, 'clinics/clinic_69477ab10ae75_1766292145.jpg', '(042) 34509999', 'Saleem Memorial Hospital is a premier 350-bed, multi-specialty facility in Lahore. As a not-for-profit organization, it provides a full spectrum of high-quality medical services, from Radiation Oncology to Cardiac Care, ensuring comprehensive and compassionate care under one roof for all patients.', NULL, NULL, NULL, NULL, 0, 0, 0, 31.43629560, 74.19258460, 0, 0.00, '2025-12-20 23:42:25', '2025-12-20 23:42:25'),
(24, 'The Children\'s Hospital Lahore', 'hospital', 'Kasur Rd, Nishtar Town, Lahore, 54000', 'Lahore', 'Punjab', 1, 1, 'clinics/clinic_69477e12beb2d_1766293010.jpg', '(042) 99230907', 'Children\'s Hospital and Institute of Child Health, established in May 1995, is a public children\'s hospital located on Ferozepur Road, Lahore, Punjab, Pakistan. The institution comes under Punjab Health Department.', 'Paediatric Cardiac Surgery, Paediatric Cardiology', NULL, NULL, 'CPSP,UHS,PMDC', 0, 0, 1, 31.47984910, 74.34299450, 0, 0.00, '2025-12-20 23:56:50', '2025-12-20 23:56:50'),
(25, 'Hameed Latif Hospital', 'hospital', '14 New Lahore – Kasur Rd, Abu Bakar Block Garden Town, Lahore', 'Lahore', 'Punjab', 1, 1, 'clinics/clinic_69477f8b06228_1766293387.jpg', '(042) 111 000 043', NULL, NULL, NULL, NULL, NULL, 0, 0, 0, 31.51210930, 74.32827590, 4, 21.90, '2025-12-21 00:03:07', '2025-12-21 05:52:05'),
(26, 'Avicenna Medical College & Hospital', 'hospital', '206 Sikandar Block\r\nAllama Iqbal Town', 'Lahore', 'Punjab', 1, 1, 'clinics/clinic_69478466a2dc4_1766294630.jpg', NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, 31.43415930, 74.46798070, 4, 23.30, '2025-12-21 00:23:50', '2025-12-21 05:51:46');

-- --------------------------------------------------------

--
-- Table structure for table `clinic_photos`
--

CREATE TABLE `clinic_photos` (
  `id` bigint UNSIGNED NOT NULL,
  `clinic_id` bigint UNSIGNED NOT NULL,
  `photo_path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `caption` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `order` int NOT NULL DEFAULT '0',
  `is_primary` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `clinic_photos`
--

INSERT INTO `clinic_photos` (`id`, `clinic_id`, `photo_path`, `caption`, `order`, `is_primary`, `created_at`, `updated_at`) VALUES
(4, 3, 'clinics/gallery/gallery_69461cd1ced50_1766202577.jpg', NULL, 4, 1, '2025-12-19 22:49:37', '2025-12-19 22:55:41'),
(5, 3, 'clinics/gallery/gallery_69461cd1dce8a_1766202577.jpg', NULL, 5, 0, '2025-12-19 22:49:37', '2025-12-19 22:49:37');

-- --------------------------------------------------------

--
-- Table structure for table `clinic_service`
--

CREATE TABLE `clinic_service` (
  `id` bigint UNSIGNED NOT NULL,
  `clinic_id` bigint UNSIGNED NOT NULL,
  `service_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `clinic_service`
--

INSERT INTO `clinic_service` (`id`, `clinic_id`, `service_id`, `created_at`, `updated_at`) VALUES
(1, 3, 1, '2025-12-14 05:15:24', '2025-12-14 05:15:24'),
(2, 3, 2, '2025-12-14 05:15:24', '2025-12-14 05:15:24'),
(3, 15, 1, '2025-12-15 09:44:06', '2025-12-15 09:44:06'),
(4, 15, 2, '2025-12-15 09:44:06', '2025-12-15 09:44:06'),
(5, 15, 3, '2025-12-15 09:44:06', '2025-12-15 09:44:06'),
(6, 15, 4, '2025-12-15 09:44:06', '2025-12-15 09:44:06'),
(7, 15, 5, '2025-12-15 09:44:06', '2025-12-15 09:44:06'),
(9, 15, 7, '2025-12-15 09:44:06', '2025-12-15 09:44:06'),
(11, 15, 9, '2025-12-15 09:44:06', '2025-12-15 09:44:06'),
(12, 15, 10, '2025-12-15 09:44:06', '2025-12-15 09:44:06'),
(13, 15, 11, '2025-12-15 09:44:06', '2025-12-15 09:44:06'),
(14, 15, 12, '2025-12-15 09:44:06', '2025-12-15 09:44:06'),
(15, 16, 1, '2025-12-15 12:20:19', '2025-12-15 12:20:19'),
(16, 16, 2, '2025-12-15 12:20:19', '2025-12-15 12:20:19'),
(17, 16, 3, '2025-12-15 12:20:19', '2025-12-15 12:20:19'),
(18, 16, 4, '2025-12-15 12:20:19', '2025-12-15 12:20:19'),
(19, 16, 5, '2025-12-15 12:20:19', '2025-12-15 12:20:19'),
(21, 16, 7, '2025-12-15 12:20:19', '2025-12-15 12:20:19'),
(23, 16, 9, '2025-12-15 12:20:19', '2025-12-15 12:20:19'),
(24, 16, 10, '2025-12-15 12:20:19', '2025-12-15 12:20:19'),
(25, 16, 11, '2025-12-15 12:20:19', '2025-12-15 12:20:19'),
(26, 16, 12, '2025-12-15 12:20:19', '2025-12-15 12:20:19'),
(27, 17, 1, '2025-12-15 12:24:54', '2025-12-15 12:24:54'),
(28, 17, 2, '2025-12-15 12:24:54', '2025-12-15 12:24:54'),
(29, 17, 3, '2025-12-15 12:24:54', '2025-12-15 12:24:54'),
(30, 17, 4, '2025-12-15 12:24:54', '2025-12-15 12:24:54'),
(31, 17, 5, '2025-12-15 12:24:54', '2025-12-15 12:24:54'),
(33, 17, 7, '2025-12-15 12:24:54', '2025-12-15 12:24:54'),
(35, 17, 9, '2025-12-15 12:24:54', '2025-12-15 12:24:54'),
(36, 17, 10, '2025-12-15 12:24:54', '2025-12-15 12:24:54'),
(37, 17, 11, '2025-12-15 12:24:54', '2025-12-15 12:24:54'),
(38, 17, 12, '2025-12-15 12:24:54', '2025-12-15 12:24:54'),
(39, 18, 1, '2025-12-15 12:30:33', '2025-12-15 12:30:33'),
(40, 18, 2, '2025-12-15 12:30:33', '2025-12-15 12:30:33'),
(41, 18, 3, '2025-12-15 12:30:33', '2025-12-15 12:30:33'),
(42, 18, 7, '2025-12-15 12:30:33', '2025-12-15 12:30:33'),
(43, 18, 11, '2025-12-15 12:30:33', '2025-12-15 12:30:33'),
(44, 2, 1, '2025-12-15 12:34:57', '2025-12-15 12:34:57'),
(45, 2, 2, '2025-12-15 12:34:57', '2025-12-15 12:34:57'),
(46, 2, 3, '2025-12-15 12:34:57', '2025-12-15 12:34:57'),
(47, 2, 4, '2025-12-15 12:34:57', '2025-12-15 12:34:57'),
(48, 2, 5, '2025-12-15 12:34:57', '2025-12-15 12:34:57'),
(49, 2, 7, '2025-12-15 12:34:57', '2025-12-15 12:34:57'),
(50, 2, 9, '2025-12-15 12:34:57', '2025-12-15 12:34:57'),
(51, 2, 11, '2025-12-15 12:34:57', '2025-12-15 12:34:57'),
(52, 1, 1, '2025-12-15 12:39:12', '2025-12-15 12:39:12'),
(53, 1, 2, '2025-12-15 12:39:12', '2025-12-15 12:39:12'),
(54, 1, 4, '2025-12-15 12:39:12', '2025-12-15 12:39:12'),
(55, 1, 5, '2025-12-15 12:39:12', '2025-12-15 12:39:12'),
(56, 1, 7, '2025-12-15 12:39:12', '2025-12-15 12:39:12'),
(57, 1, 11, '2025-12-15 12:39:12', '2025-12-15 12:39:12'),
(58, 6, 1, '2025-12-15 12:49:13', '2025-12-15 12:49:13'),
(59, 6, 2, '2025-12-15 12:49:13', '2025-12-15 12:49:13'),
(60, 6, 4, '2025-12-15 12:49:13', '2025-12-15 12:49:13'),
(61, 6, 7, '2025-12-15 12:49:13', '2025-12-15 12:49:13'),
(62, 6, 11, '2025-12-15 12:49:13', '2025-12-15 12:49:13'),
(63, 8, 1, '2025-12-15 12:59:58', '2025-12-15 12:59:58'),
(64, 8, 2, '2025-12-15 12:59:58', '2025-12-15 12:59:58'),
(65, 8, 4, '2025-12-15 12:59:58', '2025-12-15 12:59:58'),
(66, 5, 12, '2025-12-15 13:04:00', '2025-12-15 13:04:00'),
(67, 15, 21, '2025-12-15 13:07:24', '2025-12-15 13:07:24'),
(68, 5, 22, '2025-12-15 13:07:43', '2025-12-15 13:07:43'),
(69, 5, 21, '2025-12-15 13:07:43', '2025-12-15 13:07:43'),
(70, 3, 3, '2025-12-15 13:08:15', '2025-12-15 13:08:15'),
(71, 3, 4, '2025-12-15 13:08:15', '2025-12-15 13:08:15'),
(72, 3, 5, '2025-12-15 13:08:15', '2025-12-15 13:08:15'),
(73, 3, 7, '2025-12-15 13:08:15', '2025-12-15 13:08:15'),
(74, 3, 9, '2025-12-15 13:08:15', '2025-12-15 13:08:15'),
(75, 3, 22, '2025-12-15 13:08:15', '2025-12-15 13:08:15'),
(76, 3, 21, '2025-12-15 13:08:15', '2025-12-15 13:08:15'),
(77, 3, 10, '2025-12-15 13:08:15', '2025-12-15 13:08:15'),
(78, 3, 11, '2025-12-15 13:08:15', '2025-12-15 13:08:15'),
(79, 3, 12, '2025-12-15 13:08:15', '2025-12-15 13:08:15'),
(80, 7, 1, '2025-12-18 01:25:43', '2025-12-18 01:25:43'),
(81, 7, 2, '2025-12-18 01:25:43', '2025-12-18 01:25:43'),
(82, 7, 4, '2025-12-18 01:25:43', '2025-12-18 01:25:43'),
(83, 19, 1, '2025-12-20 04:11:22', '2025-12-20 04:11:22'),
(84, 19, 2, '2025-12-20 04:11:22', '2025-12-20 04:11:22'),
(85, 19, 4, '2025-12-20 04:11:22', '2025-12-20 04:11:22'),
(86, 19, 5, '2025-12-20 04:11:22', '2025-12-20 04:11:22'),
(87, 20, 18, '2025-12-20 04:35:04', '2025-12-20 04:35:04'),
(88, 21, 1, '2025-12-20 22:49:11', '2025-12-20 22:49:11'),
(89, 21, 2, '2025-12-20 22:49:11', '2025-12-20 22:49:11'),
(90, 21, 4, '2025-12-20 22:49:11', '2025-12-20 22:49:11'),
(91, 21, 7, '2025-12-20 22:49:11', '2025-12-20 22:49:11'),
(92, 22, 1, '2025-12-20 23:37:31', '2025-12-20 23:37:31'),
(93, 22, 5, '2025-12-20 23:37:31', '2025-12-20 23:37:31'),
(94, 22, 7, '2025-12-20 23:37:31', '2025-12-20 23:37:31'),
(95, 22, 22, '2025-12-20 23:37:31', '2025-12-20 23:37:31'),
(96, 22, 12, '2025-12-20 23:37:31', '2025-12-20 23:37:31'),
(97, 23, 1, '2025-12-20 23:42:25', '2025-12-20 23:42:25'),
(98, 23, 2, '2025-12-20 23:42:25', '2025-12-20 23:42:25'),
(99, 24, 1, '2025-12-20 23:56:50', '2025-12-20 23:56:50'),
(100, 24, 2, '2025-12-20 23:56:50', '2025-12-20 23:56:50'),
(101, 25, 1, '2025-12-21 00:03:07', '2025-12-21 00:03:07'),
(102, 25, 2, '2025-12-21 00:03:07', '2025-12-21 00:03:07'),
(103, 25, 4, '2025-12-21 00:03:07', '2025-12-21 00:03:07'),
(104, 26, 1, '2025-12-21 00:23:50', '2025-12-21 00:23:50'),
(105, 26, 2, '2025-12-21 00:23:50', '2025-12-21 00:23:50');

-- --------------------------------------------------------

--
-- Table structure for table `clinic_user`
--

CREATE TABLE `clinic_user` (
  `id` bigint UNSIGNED NOT NULL,
  `clinic_id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `clinic_user`
--

INSERT INTO `clinic_user` (`id`, `clinic_id`, `user_id`, `role`, `created_at`, `updated_at`) VALUES
(7, 4, 6, NULL, '2025-12-14 05:20:18', '2025-12-14 05:20:18'),
(13, 7, 8, NULL, '2025-12-14 05:20:18', '2025-12-14 05:20:18'),
(16, 7, 10, NULL, '2025-12-14 05:20:19', '2025-12-14 05:20:19'),
(27, 3, 16, NULL, '2025-12-14 05:20:21', '2025-12-14 05:20:21'),
(30, 2, 18, NULL, '2025-12-14 05:20:21', '2025-12-14 05:20:21'),
(40, 5, 3, NULL, '2025-12-14 05:21:25', '2025-12-14 05:21:25'),
(41, 6, 3, NULL, '2025-12-14 05:21:25', '2025-12-14 05:21:25'),
(43, 6, 4, NULL, '2025-12-14 05:21:25', '2025-12-14 05:21:25'),
(48, 6, 6, NULL, '2025-12-14 05:21:25', '2025-12-14 05:21:25'),
(49, 8, 6, NULL, '2025-12-14 05:21:25', '2025-12-14 05:21:25'),
(51, 2, 8, NULL, '2025-12-14 05:21:26', '2025-12-14 05:21:26'),
(56, 6, 12, NULL, '2025-12-14 05:21:27', '2025-12-14 05:21:27'),
(58, 1, 14, NULL, '2025-12-14 05:21:28', '2025-12-14 05:21:28'),
(60, 5, 15, NULL, '2025-12-14 05:21:28', '2025-12-14 05:21:28'),
(65, 6, 18, NULL, '2025-12-14 05:21:29', '2025-12-14 05:21:29'),
(66, 1, 19, NULL, '2025-12-14 05:21:29', '2025-12-14 05:21:29'),
(69, 2, 21, NULL, '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(70, 6, 21, NULL, '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(73, 15, 1, NULL, '2025-12-15 09:53:29', '2025-12-15 09:53:29'),
(74, 8, 22, NULL, '2025-12-15 21:36:21', '2025-12-15 21:36:21'),
(75, 15, 43, NULL, '2025-12-17 08:34:53', '2025-12-17 08:34:53'),
(76, 19, 38, NULL, '2025-12-20 16:21:10', '2025-12-20 16:21:10'),
(77, 21, 62, NULL, '2025-12-20 23:02:23', '2025-12-20 23:02:23'),
(78, 3, 62, NULL, '2025-12-20 23:02:23', '2025-12-20 23:02:23'),
(79, 3, 63, NULL, '2025-12-21 00:57:12', '2025-12-21 00:57:12');

-- --------------------------------------------------------

--
-- Table structure for table `connections`
--

CREATE TABLE `connections` (
  `id` bigint UNSIGNED NOT NULL,
  `requester_id` bigint UNSIGNED NOT NULL,
  `recipient_id` bigint UNSIGNED NOT NULL,
  `status` enum('pending','accepted','declined','blocked') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `accepted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `connections`
--

INSERT INTO `connections` (`id`, `requester_id`, `recipient_id`, `status`, `accepted_at`, `created_at`, `updated_at`) VALUES
(1, 3, 11, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(2, 3, 21, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(3, 3, 6, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(4, 3, 10, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(5, 3, 22, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(6, 3, 14, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(7, 3, 20, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(8, 3, 8, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(9, 4, 3, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(10, 4, 9, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(11, 4, 10, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(12, 4, 18, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(13, 4, 21, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(14, 4, 20, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(15, 4, 5, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(16, 4, 14, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(17, 5, 22, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(18, 5, 16, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(19, 5, 9, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(20, 5, 10, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(21, 5, 7, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(22, 5, 21, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(23, 6, 11, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(24, 6, 19, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(25, 6, 8, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(26, 7, 22, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(27, 7, 11, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(28, 7, 12, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(29, 7, 17, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(30, 8, 20, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(31, 8, 19, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(32, 8, 4, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(33, 8, 18, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(34, 8, 7, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(35, 8, 12, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(36, 9, 17, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(37, 9, 16, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(38, 9, 21, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(39, 10, 11, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(40, 10, 21, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(41, 10, 6, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(42, 10, 7, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(43, 10, 12, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(44, 11, 5, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(45, 11, 22, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(46, 11, 21, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(47, 11, 4, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(48, 12, 15, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(49, 12, 11, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(50, 12, 9, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(51, 12, 6, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(52, 12, 21, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(53, 13, 4, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(54, 13, 18, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(55, 13, 6, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(56, 13, 10, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(57, 13, 7, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(58, 13, 21, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(59, 13, 20, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(60, 13, 9, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(61, 14, 13, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(62, 14, 12, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(63, 15, 22, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(64, 15, 16, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(65, 15, 8, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(66, 15, 4, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(67, 15, 20, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(68, 16, 13, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(69, 16, 22, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(70, 16, 6, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(71, 16, 8, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(72, 16, 17, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(73, 16, 14, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(74, 16, 10, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(75, 16, 12, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(76, 17, 5, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(77, 17, 21, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(78, 17, 13, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(79, 17, 11, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(80, 17, 20, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(81, 18, 7, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(82, 18, 20, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(83, 18, 10, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(84, 18, 22, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(85, 18, 11, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(86, 18, 6, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(87, 18, 3, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(88, 19, 4, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(89, 19, 7, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(90, 19, 13, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(91, 19, 22, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(92, 19, 20, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(93, 19, 9, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(94, 20, 14, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(95, 20, 7, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(96, 20, 12, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(97, 20, 16, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(98, 21, 15, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(99, 21, 14, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(100, 21, 22, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(101, 21, 18, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(102, 22, 9, 'accepted', '2025-12-14 05:21:30', '2025-12-14 05:21:30', '2025-12-14 05:21:30'),
(103, 1, 3, 'accepted', '2025-12-14 05:32:25', '2025-12-14 05:29:46', '2025-12-14 05:32:25'),
(104, 2, 24, 'pending', NULL, '2025-12-14 12:39:15', '2025-12-14 12:39:15'),
(105, 1, 24, 'pending', NULL, '2025-12-14 20:44:37', '2025-12-14 20:44:37'),
(106, 29, 1, 'accepted', '2025-12-15 21:39:29', '2025-12-15 12:27:37', '2025-12-15 21:39:29'),
(107, 29, 24, 'pending', NULL, '2025-12-15 12:27:43', '2025-12-15 12:27:43'),
(108, 29, 26, 'pending', NULL, '2025-12-15 12:27:48', '2025-12-15 12:27:48'),
(109, 29, 13, 'pending', NULL, '2025-12-15 12:28:15', '2025-12-15 12:28:15'),
(110, 32, 13, 'pending', NULL, '2025-12-15 13:51:13', '2025-12-15 13:51:13'),
(111, 32, 24, 'pending', NULL, '2025-12-15 13:51:19', '2025-12-15 13:51:19'),
(112, 33, 24, 'pending', NULL, '2025-12-15 22:06:39', '2025-12-15 22:06:39'),
(113, 33, 1, 'accepted', '2025-12-16 21:07:32', '2025-12-15 22:06:46', '2025-12-16 21:07:32'),
(114, 34, 1, 'accepted', '2025-12-16 21:07:27', '2025-12-16 07:27:27', '2025-12-16 21:07:27'),
(115, 34, 30, 'pending', NULL, '2025-12-16 07:27:35', '2025-12-16 07:27:35'),
(116, 2, 28, 'pending', NULL, '2025-12-16 21:06:13', '2025-12-16 21:06:13'),
(117, 41, 1, 'accepted', '2025-12-17 08:31:30', '2025-12-17 08:20:13', '2025-12-17 08:31:30'),
(118, 41, 25, 'pending', NULL, '2025-12-17 08:20:17', '2025-12-17 08:20:17'),
(119, 41, 29, 'pending', NULL, '2025-12-17 08:20:24', '2025-12-17 08:20:24'),
(120, 42, 1, 'accepted', '2025-12-17 08:31:27', '2025-12-17 08:24:01', '2025-12-17 08:31:27'),
(121, 42, 24, 'pending', NULL, '2025-12-17 08:24:05', '2025-12-17 08:24:05'),
(122, 42, 25, 'pending', NULL, '2025-12-17 08:24:08', '2025-12-17 08:24:08'),
(123, 42, 26, 'pending', NULL, '2025-12-17 08:24:10', '2025-12-17 08:24:10'),
(124, 42, 27, 'pending', NULL, '2025-12-17 08:24:13', '2025-12-17 08:24:13'),
(125, 42, 28, 'pending', NULL, '2025-12-17 08:24:14', '2025-12-17 08:24:14'),
(126, 42, 29, 'pending', NULL, '2025-12-17 08:24:17', '2025-12-17 08:24:17'),
(127, 42, 30, 'pending', NULL, '2025-12-17 08:24:20', '2025-12-17 08:24:20'),
(128, 42, 31, 'pending', NULL, '2025-12-17 08:24:22', '2025-12-17 08:24:22'),
(129, 42, 32, 'pending', NULL, '2025-12-17 08:24:25', '2025-12-17 08:24:25'),
(130, 42, 35, 'pending', NULL, '2025-12-17 08:24:26', '2025-12-17 08:24:26'),
(131, 42, 36, 'pending', NULL, '2025-12-17 08:24:29', '2025-12-17 08:24:29'),
(132, 42, 3, 'accepted', '2025-12-19 05:55:50', '2025-12-17 08:24:35', '2025-12-19 05:55:50'),
(133, 42, 6, 'pending', NULL, '2025-12-17 08:24:43', '2025-12-17 08:24:43'),
(134, 42, 16, 'pending', NULL, '2025-12-17 08:24:57', '2025-12-17 08:24:57'),
(135, 42, 4, 'pending', NULL, '2025-12-17 08:25:12', '2025-12-17 08:25:12'),
(136, 42, 10, 'pending', NULL, '2025-12-17 08:25:23', '2025-12-17 08:25:23'),
(137, 42, 11, 'pending', NULL, '2025-12-17 08:25:30', '2025-12-17 08:25:30'),
(138, 1, 43, 'pending', NULL, '2025-12-17 11:48:48', '2025-12-17 11:48:48'),
(139, 58, 38, 'accepted', '2025-12-20 00:59:54', '2025-12-20 00:51:58', '2025-12-20 00:59:54'),
(140, 38, 56, 'accepted', '2025-12-20 02:43:54', '2025-12-20 01:00:21', '2025-12-20 02:43:54'),
(141, 38, 59, 'pending', NULL, '2025-12-20 01:09:56', '2025-12-20 01:09:56'),
(142, 60, 38, 'accepted', '2025-12-20 02:26:03', '2025-12-20 02:11:23', '2025-12-20 02:26:03'),
(143, 60, 32, 'pending', NULL, '2025-12-20 02:11:29', '2025-12-20 02:11:29'),
(144, 56, 59, 'pending', NULL, '2025-12-20 02:40:13', '2025-12-20 02:40:13'),
(145, 56, 60, 'pending', NULL, '2025-12-20 02:44:52', '2025-12-20 02:44:52'),
(146, 56, 32, 'pending', NULL, '2025-12-20 02:45:17', '2025-12-20 02:45:17'),
(147, 56, 58, 'pending', NULL, '2025-12-20 02:45:30', '2025-12-20 02:45:30'),
(148, 56, 33, 'pending', NULL, '2025-12-20 02:45:44', '2025-12-20 02:45:44');

-- --------------------------------------------------------

--
-- Table structure for table `countries`
--

CREATE TABLE `countries` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` varchar(3) COLLATE utf8mb4_unicode_ci NOT NULL,
  `iso2` varchar(2) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone_code` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `countries`
--

INSERT INTO `countries` (`id`, `name`, `code`, `iso2`, `phone_code`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Pakistan', 'PAK', 'PK', '+92', 1, '2025-12-14 04:16:17', '2025-12-14 04:16:17'),
(2, 'India', 'IND', 'IN', '+91', 1, '2025-12-14 04:16:17', '2025-12-14 04:16:17'),
(3, 'Bangladesh', 'BGD', 'BD', '+880', 1, '2025-12-14 04:16:17', '2025-12-14 04:16:17'),
(4, 'Sri Lanka', 'LKA', 'LK', '+94', 1, '2025-12-14 04:16:17', '2025-12-14 04:16:17'),
(5, 'Nepal', 'NPL', 'NP', '+977', 1, '2025-12-14 04:16:17', '2025-12-14 04:16:17'),
(6, 'Afghanistan', 'AFG', 'AF', '+93', 1, '2025-12-14 04:16:17', '2025-12-14 04:16:17'),
(7, 'United Arab Emirates', 'ARE', 'AE', '+971', 1, '2025-12-14 04:16:17', '2025-12-14 04:16:17'),
(8, 'Saudi Arabia', 'SAU', 'SA', '+966', 1, '2025-12-14 04:16:17', '2025-12-14 04:16:17'),
(9, 'Qatar', 'QAT', 'QA', '+974', 1, '2025-12-14 04:16:17', '2025-12-14 04:16:17'),
(10, 'Kuwait', 'KWT', 'KW', '+965', 1, '2025-12-14 04:16:17', '2025-12-14 04:16:17'),
(11, 'Bahrain', 'BHR', 'BH', '+973', 1, '2025-12-14 04:16:17', '2025-12-14 04:16:17'),
(12, 'Oman', 'OMN', 'OM', '+968', 1, '2025-12-14 04:16:17', '2025-12-14 04:16:17'),
(13, 'Jordan', 'JOR', 'JO', '+962', 1, '2025-12-14 04:16:17', '2025-12-14 04:16:17'),
(14, 'Lebanon', 'LBN', 'LB', '+961', 1, '2025-12-14 04:16:17', '2025-12-14 04:16:17'),
(15, 'Turkey', 'TUR', 'TR', '+90', 1, '2025-12-14 04:16:17', '2025-12-14 04:16:17'),
(16, 'Iran', 'IRN', 'IR', '+98', 1, '2025-12-14 04:16:17', '2025-12-14 04:16:17'),
(17, 'Iraq', 'IRQ', 'IQ', '+964', 1, '2025-12-14 04:16:17', '2025-12-14 04:16:17'),
(18, 'Egypt', 'EGY', 'EG', '+20', 1, '2025-12-14 04:16:17', '2025-12-14 04:16:17'),
(19, 'Malaysia', 'MYS', 'MY', '+60', 1, '2025-12-14 04:16:17', '2025-12-14 04:16:17'),
(20, 'Singapore', 'SGP', 'SG', '+65', 1, '2025-12-14 04:16:17', '2025-12-14 04:16:17'),
(21, 'Thailand', 'THA', 'TH', '+66', 1, '2025-12-14 04:16:17', '2025-12-14 04:16:17'),
(22, 'Indonesia', 'IDN', 'ID', '+62', 1, '2025-12-14 04:16:17', '2025-12-14 04:16:17'),
(23, 'Philippines', 'PHL', 'PH', '+63', 1, '2025-12-14 04:16:17', '2025-12-14 04:16:17'),
(24, 'United States', 'USA', 'US', '+1', 1, '2025-12-14 04:16:17', '2025-12-14 04:16:17'),
(25, 'United Kingdom', 'GBR', 'GB', '+44', 1, '2025-12-14 04:16:17', '2025-12-14 04:16:17'),
(26, 'Canada', 'CAN', 'CA', '+1', 1, '2025-12-14 04:16:17', '2025-12-14 04:16:17'),
(27, 'Australia', 'AUS', 'AU', '+61', 1, '2025-12-14 04:16:17', '2025-12-14 04:16:17'),
(28, 'Germany', 'DEU', 'DE', '+49', 1, '2025-12-14 04:16:17', '2025-12-14 04:16:17'),
(29, 'France', 'FRA', 'FR', '+33', 1, '2025-12-14 04:16:17', '2025-12-14 04:16:17'),
(30, 'Switzerland', 'CHE', 'CH', '+41', 1, '2025-12-14 04:16:17', '2025-12-14 04:16:17'),
(31, 'Netherlands', 'NLD', 'NL', '+31', 1, '2025-12-14 04:16:17', '2025-12-14 04:16:17'),
(32, 'South Africa', 'ZAF', 'ZA', '+27', 1, '2025-12-14 04:16:17', '2025-12-14 04:16:17'),
(33, 'Kenya', 'KEN', 'KE', '+254', 1, '2025-12-14 04:16:17', '2025-12-14 04:16:17'),
(34, 'Nigeria', 'NGA', 'NG', '+234', 1, '2025-12-14 04:16:17', '2025-12-14 04:16:17'),
(35, 'New Zealand', 'NZL', 'NZ', '+64', 1, '2025-12-14 04:16:17', '2025-12-14 04:16:17');

-- --------------------------------------------------------

--
-- Table structure for table `documents`
--

CREATE TABLE `documents` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `file_path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `thumbnail_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `file_type` enum('article','book','poster','presentation','video','other') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'other',
  `mime_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_size` bigint NOT NULL,
  `download_count` int NOT NULL DEFAULT '0',
  `is_approved` tinyint(1) NOT NULL DEFAULT '1',
  `is_public` tinyint(1) NOT NULL DEFAULT '1',
  `published_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `documents`
--

INSERT INTO `documents` (`id`, `user_id`, `title`, `slug`, `description`, `file_path`, `file_name`, `thumbnail_path`, `file_type`, `mime_type`, `file_size`, `download_count`, `is_approved`, `is_public`, `published_at`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 'Chest X-Ray Made Easy', 'chest-x-ray-made-easy-deleted-1766124426', 'Chest X-Ray Made Easy', 'library/2025/12/1/1765729085_chest-x-ray-made-easy.pdf', 'Chest X-Ray Made Easy.pdf', NULL, 'book', 'application/pdf', 5845184, 1, 1, 1, '2025-12-14 11:18:05', '2025-12-14 11:18:05', '2025-12-19 01:07:06', '2025-12-19 01:07:06'),
(2, 1, 'Cardiac Drugs', 'cardiac-drugs-deleted-1766124835', NULL, 'library/2025/12/1/1765731985_cardiac-drugs.pdf', 'Cardiac Drugs.pdf', NULL, 'book', 'application/pdf', 14627772, 0, 1, 1, '2025-12-14 12:06:31', '2025-12-14 12:06:31', '2025-12-19 01:13:55', '2025-12-19 01:13:55'),
(3, 1, 'A meta-analysis comparing bilateral internal mammary artery with left internal mammary artery for coronary artery bypass grafting', 'a-meta-analysis-comparing-bilateral-internal-mammary-artery-with-left-internal-mammary-artery-for-coronary-artery-bypass-grafting-deleted-1766124829', 'Background: Increasing evidence continues to demonstrate a survival advantage for bilateral internal\r\nmammary artery (BIMA) over left internal mammary artery (LIMA) for coronary artery bypass grafting (CABG). We performed an updated meta-analysis of published  studies comparing BIMA versus LIMA in CABG operations and assessed differences in long-term survival', 'library/2025/12/1/1765810607_acs-02-04-390.pdf', 'acs-02-04-390.pdf', NULL, 'article', 'application/pdf', 1821130, 0, 1, 1, '2025-12-15 09:56:49', '2025-12-15 09:56:49', '2025-12-19 01:13:49', '2025-12-19 01:13:49'),
(4, 1, 'Core Concepts in Cardiac Surgery', 'core-concepts-in-cardiac-surgery-deleted-1766124822', NULL, 'library/2025/12/1/1765853363_core-concepts-in-cardiac-surgery-compress.pdf', 'core-concepts-in-cardiac-surgery_compress.pdf', NULL, 'book', 'application/pdf', 28994242, 0, 1, 1, '2025-12-15 21:49:28', '2025-12-15 21:49:28', '2025-12-19 01:13:42', '2025-12-19 01:13:42'),
(5, 22, 'What Is the Future of Factor XI Inhibitors?', 'what-is-the-future-of-factor-xi-inhibitors-deleted-1766125087', 'Parenteral and oral factor XI (FXI) inhibitors, the\r\nnext potential generation of anticoagulants, are\r\nundergoing phase-3 evaluation with the hope that\r\nthey will be safer than currently available agents.1 This\r\narticle (1) addresses the unmet needs in anticoagulation therapy; (2) explains why FXI may be more important for thrombosis than for hemostasis; (3) identifies the FXI  nhibitors in advanced stages of development; (4) describes the results of the phase 2 trials; and (5) provides perspective on the opportunities and challenges for this new class of anticoagulants.', 'library/2025/12/22/1765853567_weitz-eikelboom-2022-what-is-the-future-of-factor-xi-inhibitors.pdf', 'weitz-eikelboom-2022-what-is-the-future-of-factor-xi-inhibitors.pdf', NULL, 'article', 'application/pdf', 146105, 0, 1, 1, '2025-12-15 21:52:47', '2025-12-15 21:52:47', '2025-12-19 01:18:07', '2025-12-19 01:18:07'),
(6, 1, 'Percutaneous coronary intervention versus coronary bypass surgery for unprotected left main disease: a meta-analysis of randomized controlled trials', 'percutaneous-coronary-intervention-versus-coronary-bypass-surgery-for-unprotected-left-main-disease-a-meta-analysis-of-randomized-controlled-trials-deleted-1766124816', 'The best option for the treatment of patients with disease of the left main coronary artery is controversial. Traditionally, left main disease (LMD) has been considered an indication for surgery (1). However, last year the publications of the NOBLE and EXCEL trials, which respectively denied and supported the non-inferiority of percutaneous coronary intervention (PCI) compared to coronary artery bypass grafting (CABG) for LMD, have fueled the debate, adding uncertainty with respect to what the optimal strategy of revascularization for the treatment for patients with unprotected LMD should be.\r\nHerein we perform a meta-analysis of the randomized trials that compare the two treatment options. We also evaluate the effect of the evolution in stent types and\r\nSYNTAX (SYNergy between PCI with TAXUS and Cardiac Surgery) score on outcomes.', 'library/2025/12/1/1765978541_acs-07-04-454.pdf', 'acs-07-04-454.pdf', NULL, 'article', 'application/pdf', 926472, 0, 1, 1, '2025-12-17 08:35:42', '2025-12-17 08:35:42', '2025-12-19 01:13:36', '2025-12-19 01:13:36'),
(7, 1, '🫀 Heart Failure: A Comprehensive Clinical Overview', 'heart-failure-a-comprehensive-clinical-overview-deleted-1766125011', 'Heart failure is not a single diagnosis but a complex clinical syndrome resulting from the heart’s inability to fill or pump blood effectively, ultimately leading to reduced cardiac output. This visual summary brings together key concepts that are essential for safe and effective patient care.\r\n\r\n🔹 Pathophysiology\r\n• Left-sided heart failure leads to pulmonary congestion due to blood backing up into the lungs (dyspnea, crackles, pink frothy sputum, fatigue)\r\n• Right-sided heart failure results in systemic venous congestion (peripheral edema, ascites, JVD, hepatomegaly)\r\n\r\n🔹 Common Causes\r\nCardiomyopathy, coronary artery disease, myocardial infarction, hypertension, valvular disease, arrhythmias, infections, congenital heart disease, and substance use.\r\n\r\n🔹 Diagnostics & Monitoring\r\n• BNP levels as a marker of ventricular stretch\r\n• Chest X-ray for congestion and cardiomegaly\r\n• Echocardiogram to assess ejection fraction\r\n• Stress testing and cardiac catheterization when indicated\r\n\r\n🔹 Pharmacologic Management\r\n• ACE inhibitors / ARBs to reduce afterload\r\n• Beta-blockers to decrease cardiac workload\r\n• Diuretics for volume overload management\r\n• Digoxin to improve contractility (with toxicity monitoring)\r\n• Vasodilators and calcium channel blockers when appropriate\r\n\r\n🔹 Nursing Interventions\r\n• Oxygen therapy and high-Fowler’s positioning\r\n• Strict intake & output and daily weights\r\n• Monitoring vital signs, lung sounds, and electrolytes\r\n• Fall precautions due to fluid shifts and antihypertensive therapy\r\n• Patient education on low-sodium diet and fluid restriction\r\n\r\nUnderstanding these core principles allows healthcare professionals to recognize early deterioration, optimize treatment, and improve patient outcomes.', 'library/2025/12/1/1766112693_heartfailure-poster.jpg', 'heartfailure poster.jpg', 'thumbnails/2025/12/7.jpg', 'poster', 'image/jpeg', 191215, 3, 1, 1, '2025-12-18 21:51:33', '2025-12-18 21:51:33', '2025-12-19 01:16:51', '2025-12-19 01:16:51'),
(8, 1, 'Chest X-Ray Made Easy', 'chest-x-ray-made-easy-deleted-1766124802', NULL, 'library/2025/12/1/1766124494_chest-x-ray-made-easy.pdf', 'Chest X-Ray Made Easy.pdf', NULL, 'book', 'application/pdf', 5845184, 0, 1, 1, '2025-12-19 01:08:20', '2025-12-19 01:08:20', '2025-12-19 01:13:22', '2025-12-19 01:13:22'),
(9, 1, 'Chest X-Ray Made Easy', 'chest-x-ray-made-easy-1-deleted-1766124956', NULL, 'library/2025/12/1/1766124726_chest-x-ray-made-easy.pdf', 'Chest X-Ray Made Easy.pdf', 'thumbnails/2025/12/9.jpg', 'book', 'application/pdf', 5845184, 0, 1, 1, '2025-12-19 01:12:11', '2025-12-19 01:12:11', '2025-12-19 01:15:56', '2025-12-19 01:15:56'),
(10, 1, 'Chest X-Ray Made Easy', 'chest-x-ray-made-easy', 'A good book', 'library/2025/12/1/1766141669_chest-x-ray-made-easy.pdf', 'Chest X-Ray Made Easy.pdf', 'thumbnails/2025/12/10.jpg', 'book', 'application/pdf', 5845184, 0, 1, 1, '2025-12-19 05:54:34', '2025-12-19 05:54:34', '2025-12-19 05:54:50', NULL),
(11, 1, 'Key Topics in Cardiac Surgery', 'key-topics-in-cardiac-surgery', 'Key Topics in Cardiac Surgery is a concise yet comprehensive medical textbook designed to cover every essential subject central to contemporary cardiac surgery in a structured and accessible way. Authored by Sunil K. Ohri, Augustine T.M. Tang, and Larry W. Stephenson, the book brings together core principles, surgical techniques, perioperative care, and important clinical considerations that form the backbone of modern practice. Its systematic format makes it especially valuable as a revision and quick-reference aid for postgraduate surgical trainees preparing for certification and fellowship examinations, while also serving as a practical resource for other healthcare professionals involved in the care of cardiac surgical patients. Each topic is presented succinctly with key points and references, helping readers grasp complex concepts efficiently and apply them in clinical settings.', 'library/2025/12/1/1766222177_key-topics-in-cardiac-surgery.pdf', 'Key Topics in Cardiac Surgery.pdf', 'thumbnails/2025/12/11.jpg', 'book', 'application/pdf', 2809270, 0, 1, 1, '2025-12-20 04:16:19', '2025-12-20 04:16:19', '2025-12-20 04:17:08', NULL),
(12, 1, 'A meta-analysis comparing bilateral internal mammary artery with left internal mammary artery for coronary artery bypass grafting', 'a-meta-analysis-comparing-bilateral-internal-mammary-artery-with-left-internal-mammary-artery-for-coronary-artery-bypass-grafting', 'Aaron J. Weiss1,2, Shan Zhao3, David H. Tian2, David P. Taggart4, Tristan D. Yan\r\n\r\nIn an updated meta-analysis, we demonstrate an increase in long-term survival in patients receiving BIMA as a primary grafting strategy over those receiving a LIMA. Although no randomized controlled trials were included in this meta-analysis, the survival benefit seen with a BIMA cannot be overlooked when determining which operation to perform in CABG patients. Until the long-term results of the ART trial are published, we offer best available evidence in favor of BIMA over LIMA for CABG\r\nsurgery', 'library/2025/12/1/1766222481_acs-02-04-390.pdf', 'acs-02-04-390.pdf', 'thumbnails/2025/12/12.jpg', 'article', 'application/pdf', 1821130, 0, 1, 1, '2025-12-20 04:21:23', '2025-12-20 04:21:23', '2025-12-20 04:21:51', NULL),
(13, 1, 'Why is the mammary artery so special and what protects it from atherosclerosis?', 'why-is-the-mammary-artery-so-special-and-what-protects-it-from-atherosclerosis', 'The internal mammary artery (IMA) grafts have been associated with long-term patency and improved survival as compared to saphenous vein grafts (SVGs). Early failure of IMA is attributed to poor surgical technique and less with thrombosis. Similarly, bypass surgery especially with the use of IMA has also been shown to be superior at 1-year as well as over five years compared to percutaneous procedures, including the use of drug-eluting stents for the treatment of coronary artery disease. The superiority of IMAs over SVGs can be attributed to its striking resistance to the development of atherosclerosis. Structurally its endothelial layer shows fewer fenestrations, lower intercellular junction permeability, greater anti-thrombotic molecules such as heparin sulfate and tissue plasminogen activator, and higher endothelial nitric oxide production, which are some of the unique ways that make the IMA impervious to the transfer of lipoproteins, which are responsible for the development of atherosclerosis. A better comprehension of the molecular resistance to the generation of adhesion molecules that are involved in the transfer of inflammatory cells into the arterial wall that also induce smooth muscle cell proliferation is needed. This basic understanding is crucial to championing the use of IMA as the first line of defense for the treatment of coronary artery disease', 'library/2025/12/1/1766288463_acs-02-04-519.pdf', 'acs-02-04-519.pdf', 'thumbnails/2025/12/13.jpg', 'article', 'application/pdf', 2043309, 0, 1, 1, '2025-12-20 22:41:05', '2025-12-20 22:41:05', '2025-12-20 22:41:33', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `leads`
--

CREATE TABLE `leads` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `visitor_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `visitor_email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `visitor_phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `leads`
--

INSERT INTO `leads` (`id`, `user_id`, `visitor_name`, `visitor_email`, `visitor_phone`, `message`, `read_at`, `created_at`, `updated_at`) VALUES
(1, 1, 'Waseem', 'waseem@gmail.com', '03334270453', 'Sir I need an appointment', '2025-12-18 05:31:31', '2025-12-18 05:29:13', '2025-12-18 05:31:31'),
(2, 1, 'Muhammad Amer Iqbal Qureshi', 'ameriqbalqureshi@yahoo.com', '03004270453', 'Sir I need to get CABG in Lahore', '2025-12-18 05:46:29', '2025-12-18 05:45:57', '2025-12-18 05:46:29'),
(3, 1, 'Muhammad Arif', 'ameriqbalqureshi@yahoo.com', '03004270453', 'need consultation', '2025-12-19 03:48:48', '2025-12-18 20:49:35', '2025-12-19 03:48:48'),
(4, 1, 'Osama', 'ameriqbalqureshi@yahoo.com', '1234567', 'Need cons', '2025-12-19 05:43:52', '2025-12-19 05:42:08', '2025-12-19 05:43:52'),
(5, 1, 'Saira', 'cabg120@hotmail.com', '12344', 'Need consultation', '2025-12-20 05:52:08', '2025-12-20 05:50:49', '2025-12-20 05:52:08'),
(6, 1, 'Muneeb', 'muneebamer98@gmail.com', '123456', 'I need consultation', '2025-12-21 01:10:35', '2025-12-21 01:07:32', '2025-12-21 01:10:35');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` bigint UNSIGNED NOT NULL,
  `sender_id` bigint UNSIGNED NOT NULL,
  `receiver_id` bigint UNSIGNED NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `sender_id`, `receiver_id`, `message`, `read_at`, `created_at`, `updated_at`) VALUES
(1, 1, 3, 'welcome to the club', '2025-12-16 21:47:58', '2025-12-16 21:43:33', '2025-12-16 21:47:58'),
(2, 3, 1, 'yes thank you sir', '2025-12-16 21:48:37', '2025-12-16 21:48:12', '2025-12-16 21:48:37'),
(3, 3, 1, 'kindly write a documents', '2025-12-16 21:53:58', '2025-12-16 21:53:43', '2025-12-16 21:53:58'),
(4, 3, 1, 'did you get the message', '2025-12-16 21:58:58', '2025-12-16 21:55:39', '2025-12-16 21:58:58'),
(5, 3, 1, 'Sir is there a job available in your institute', '2025-12-16 22:18:26', '2025-12-16 22:17:14', '2025-12-16 22:18:26'),
(6, 1, 3, 'no', '2025-12-19 05:52:43', '2025-12-16 22:18:33', '2025-12-19 05:52:43'),
(7, 1, 34, 'New instant and personal messaging system implemented', '2025-12-21 01:14:02', '2025-12-16 22:20:17', '2025-12-21 01:14:02'),
(8, 1, 24, 'New instant and personal messaging system implemented', '2025-12-16 23:37:54', '2025-12-16 22:21:25', '2025-12-16 23:37:54'),
(9, 18, 1, 'thankyou for this', '2025-12-16 23:01:31', '2025-12-16 23:00:52', '2025-12-16 23:01:31'),
(10, 1, 10, 'Hello', NULL, '2025-12-17 01:36:04', '2025-12-17 01:36:04'),
(11, 1, 44, 'Aoa, please update your profile', NULL, '2025-12-17 11:50:02', '2025-12-17 11:50:02'),
(12, 1, 3, 'Do we have a good workshop', '2025-12-19 05:52:43', '2025-12-18 01:13:50', '2025-12-19 05:52:43'),
(13, 1, 3, 'can you arrange things', '2025-12-19 05:52:43', '2025-12-19 05:51:44', '2025-12-19 05:52:43'),
(14, 3, 1, 'sure why npt', '2025-12-19 05:53:15', '2025-12-19 05:52:58', '2025-12-19 05:53:15'),
(15, 38, 1, 'Salam\r\nKindly add Ramatul Lil Alameen Institute of Cardiology (RAIC), Lahore also in the healthcare services list. Currently I work there and they do 50 cardiac cases on an average in a month.\r\nI\'ll be obliged.', '2025-12-20 00:17:00', '2025-12-20 00:05:21', '2025-12-20 00:17:00'),
(16, 1, 38, 'Ok. Sure', '2025-12-20 00:17:52', '2025-12-20 00:17:25', '2025-12-20 00:17:52'),
(17, 38, 1, 'thanks a lot', '2025-12-20 04:12:17', '2025-12-20 00:18:12', '2025-12-20 04:12:17'),
(18, 1, 38, 'Its registered now, you can add it to your profile', '2025-12-20 16:20:36', '2025-12-20 04:12:45', '2025-12-20 16:20:36'),
(19, 1, 34, 'Please update your photo', '2025-12-21 01:20:53', '2025-12-21 01:19:48', '2025-12-21 01:20:53'),
(20, 34, 1, 'sure sir', '2025-12-21 01:21:36', '2025-12-21 01:21:07', '2025-12-21 01:21:36');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_12_07_000001_create_profiles_table', 1),
(5, '2025_12_07_000003_create_specialties_table', 1),
(6, '2025_12_07_000005_create_specialty_user_table', 1),
(7, '2025_12_07_000006_add_is_admin_to_users', 1),
(8, '2025_12_07_023831_create_permission_tables', 1),
(9, '2025_12_07_040000_drop_is_admin_from_users', 1),
(10, '2025_12_07_050000_create_profiles_table', 1),
(11, '2025_12_07_060000_add_thumbs_and_verification_to_profiles', 1),
(12, '2025_12_07_070000_add_about_to_profiles', 1),
(13, '2025_12_07_080000_add_is_active_to_users', 1),
(14, '2025_12_07_174541_add_contact_and_social_to_profiles', 1),
(15, '2025_12_08_165925_create_posts_table', 1),
(16, '2025_12_08_165941_create_connections_table', 1),
(17, '2025_12_08_165942_create_post_comments_table', 1),
(18, '2025_12_08_165942_create_post_reactions_table', 1),
(19, '2025_12_08_165943_create_notifications_table', 1),
(20, '2025_12_08_181137_add_video_url_to_posts_table', 1),
(21, '2025_12_10_000001_create_countries_table', 1),
(22, '2025_12_10_000002_add_location_fields_to_profiles_table', 1),
(23, '2025_12_10_000003_create_clinics_table', 1),
(24, '2025_12_10_000004_create_clinic_user_table', 1),
(25, '2025_12_10_182436_add_user_role_to_users_table', 1),
(26, '2025_12_10_183559_create_professional_roles_table', 1),
(27, '2025_12_10_183619_update_user_role_to_reference_professional_roles', 1),
(28, '2025_12_11_023802_add_picture_to_clinics_table', 1),
(29, '2025_12_11_025031_create_services_table', 1),
(30, '2025_12_11_025041_create_clinic_service_table', 1),
(31, '2025_12_11_031529_create_subscription_plans_table', 1),
(32, '2025_12_11_031540_create_subscriptions_table', 1),
(33, '2025_12_12_033322_create_clinic_photos_table', 1),
(34, '2025_12_12_050627_add_about_to_clinics_table', 1),
(35, '2025_12_12_073257_add_ranking_fields_to_profiles_and_clinics', 1),
(36, '2025_12_12_095122_add_facility_type_fields_to_clinics_table', 1),
(37, '2025_12_12_120001_create_categories_table', 1),
(38, '2025_12_12_120002_create_documents_table', 1),
(39, '2025_12_12_120003_create_category_document_table', 1),
(40, '2025_12_12_120004_add_document_limits_to_subscription_plans_table', 1),
(41, '2025_12_13_073505_add_is_active_to_clinics_table', 1),
(42, '2025_12_13_073620_add_ranking_score_to_users_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `model_has_permissions`
--

CREATE TABLE `model_has_permissions` (
  `permission_id` bigint UNSIGNED NOT NULL,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `model_has_roles`
--

CREATE TABLE `model_has_roles` (
  `role_id` bigint UNSIGNED NOT NULL,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `model_has_roles`
--

INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES
(2, 'App\\Models\\User', 1),
(1, 'App\\Models\\User', 2),
(2, 'App\\Models\\User', 3),
(2, 'App\\Models\\User', 4),
(2, 'App\\Models\\User', 5),
(2, 'App\\Models\\User', 6),
(2, 'App\\Models\\User', 7),
(2, 'App\\Models\\User', 8),
(2, 'App\\Models\\User', 9),
(2, 'App\\Models\\User', 10),
(2, 'App\\Models\\User', 11),
(2, 'App\\Models\\User', 12),
(2, 'App\\Models\\User', 13),
(2, 'App\\Models\\User', 14),
(2, 'App\\Models\\User', 15),
(2, 'App\\Models\\User', 16),
(2, 'App\\Models\\User', 17),
(2, 'App\\Models\\User', 18),
(2, 'App\\Models\\User', 19),
(2, 'App\\Models\\User', 20),
(2, 'App\\Models\\User', 21),
(2, 'App\\Models\\User', 22),
(2, 'App\\Models\\User', 24),
(2, 'App\\Models\\User', 25),
(2, 'App\\Models\\User', 26),
(2, 'App\\Models\\User', 27),
(2, 'App\\Models\\User', 28),
(2, 'App\\Models\\User', 29),
(2, 'App\\Models\\User', 30),
(2, 'App\\Models\\User', 31),
(2, 'App\\Models\\User', 32),
(2, 'App\\Models\\User', 33),
(2, 'App\\Models\\User', 34),
(2, 'App\\Models\\User', 35),
(2, 'App\\Models\\User', 36),
(2, 'App\\Models\\User', 37),
(2, 'App\\Models\\User', 38),
(2, 'App\\Models\\User', 39),
(2, 'App\\Models\\User', 40),
(2, 'App\\Models\\User', 41),
(2, 'App\\Models\\User', 42),
(2, 'App\\Models\\User', 43),
(2, 'App\\Models\\User', 44),
(2, 'App\\Models\\User', 45),
(2, 'App\\Models\\User', 46),
(2, 'App\\Models\\User', 47),
(2, 'App\\Models\\User', 48),
(2, 'App\\Models\\User', 49),
(2, 'App\\Models\\User', 50),
(2, 'App\\Models\\User', 51),
(2, 'App\\Models\\User', 52),
(2, 'App\\Models\\User', 53),
(2, 'App\\Models\\User', 54),
(2, 'App\\Models\\User', 55),
(2, 'App\\Models\\User', 56),
(2, 'App\\Models\\User', 58),
(2, 'App\\Models\\User', 59),
(2, 'App\\Models\\User', 60),
(2, 'App\\Models\\User', 61),
(2, 'App\\Models\\User', 62),
(2, 'App\\Models\\User', 63),
(2, 'App\\Models\\User', 65);

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `type`, `message`, `data`, `read_at`, `created_at`, `updated_at`) VALUES
(1, 3, 'connection_request', 'Amer Iqbal sent you a connection request', '{\"requester_id\":1}', '2025-12-19 05:55:59', '2025-12-14 05:29:46', '2025-12-19 05:55:59'),
(2, 1, 'connection_accepted', 'Dr. Ahmed Hassan accepted your connection request', '{\"acceptor_id\":3}', '2025-12-14 05:40:18', '2025-12-14 05:32:25', '2025-12-14 05:40:18'),
(3, 3, 'post_comment', 'Amer Iqbal commented on your post', '{\"post_id\":2,\"comment_id\":64,\"commenter_id\":1}', '2025-12-19 05:55:59', '2025-12-14 05:45:24', '2025-12-19 05:55:59'),
(4, 3, 'post_reaction', 'Amer Iqbal reacted to your post', '{\"post_id\":2,\"reactor_id\":1,\"reaction_type\":\"like\"}', '2025-12-19 05:55:59', '2025-12-14 05:45:32', '2025-12-19 05:55:59'),
(5, 20, 'post_reaction', 'Amer Iqbal reacted to your post', '{\"post_id\":41,\"reactor_id\":1,\"reaction_type\":\"like\"}', NULL, '2025-12-14 05:45:43', '2025-12-14 05:45:43'),
(6, 20, 'post_reaction', 'Imran Khan reacted to your post', '{\"post_id\":41,\"reactor_id\":24,\"reaction_type\":\"like\"}', NULL, '2025-12-14 12:36:56', '2025-12-14 12:36:56'),
(7, 20, 'post_comment', 'Imran Khan commented on your post', '{\"post_id\":41,\"comment_id\":65,\"commenter_id\":24}', NULL, '2025-12-14 12:37:45', '2025-12-14 12:37:45'),
(8, 12, 'post_reaction', 'Imran Khan reacted to your post', '{\"post_id\":13,\"reactor_id\":24,\"reaction_type\":\"like\"}', NULL, '2025-12-14 12:38:00', '2025-12-14 12:38:00'),
(9, 24, 'connection_request', 'Admin User sent you a connection request', '{\"requester_id\":2}', NULL, '2025-12-14 12:39:15', '2025-12-14 12:39:15'),
(10, 8, 'post_reaction', 'Imran Khan reacted to your post', '{\"post_id\":9,\"reactor_id\":24,\"reaction_type\":\"like\"}', NULL, '2025-12-14 12:40:06', '2025-12-14 12:40:06'),
(11, 18, 'post_reaction', 'Imran Khan reacted to your post', '{\"post_id\":39,\"reactor_id\":24,\"reaction_type\":\"like\"}', NULL, '2025-12-14 12:40:19', '2025-12-14 12:40:19'),
(12, 13, 'post_reaction', 'Imran Khan reacted to your post', '{\"post_id\":34,\"reactor_id\":24,\"reaction_type\":\"like\"}', NULL, '2025-12-14 12:40:35', '2025-12-14 12:40:35'),
(13, 1, 'post_reaction', 'Imran Khan reacted to your post', '{\"post_id\":3,\"reactor_id\":24,\"reaction_type\":\"like\"}', '2025-12-15 21:41:05', '2025-12-14 12:42:34', '2025-12-15 21:41:05'),
(14, 7, 'post_reaction', 'Imran Khan reacted to your post', '{\"post_id\":8,\"reactor_id\":24,\"reaction_type\":\"like\"}', NULL, '2025-12-14 12:42:44', '2025-12-14 12:42:44'),
(15, 3, 'post_comment', 'Amer Iqbal commented on your post', '{\"post_id\":1,\"comment_id\":66,\"commenter_id\":1}', '2025-12-19 05:55:59', '2025-12-14 20:42:05', '2025-12-19 05:55:59'),
(16, 24, 'connection_request', 'Amer Iqbal sent you a connection request', '{\"requester_id\":1}', NULL, '2025-12-14 20:44:37', '2025-12-14 20:44:37'),
(17, 1, 'connection_request', 'Zara Shirazi sent you a connection request', '{\"requester_id\":29}', '2025-12-15 21:41:05', '2025-12-15 12:27:37', '2025-12-15 21:41:05'),
(18, 24, 'connection_request', 'Zara Shirazi sent you a connection request', '{\"requester_id\":29}', NULL, '2025-12-15 12:27:43', '2025-12-15 12:27:43'),
(19, 26, 'connection_request', 'Zara Shirazi sent you a connection request', '{\"requester_id\":29}', NULL, '2025-12-15 12:27:48', '2025-12-15 12:27:48'),
(20, 13, 'connection_request', 'Zara Shirazi sent you a connection request', '{\"requester_id\":29}', NULL, '2025-12-15 12:28:15', '2025-12-15 12:28:15'),
(21, 25, 'verification_approved', 'Your verification request has been approved', '{\"notes\":null}', NULL, '2025-12-15 13:11:10', '2025-12-15 13:11:10'),
(22, 29, 'verification_approved', 'Your verification request has been approved', '{\"notes\":null}', NULL, '2025-12-15 13:11:42', '2025-12-15 13:11:42'),
(23, 13, 'connection_request', 'Farial javed sent you a connection request', '{\"requester_id\":32}', NULL, '2025-12-15 13:51:13', '2025-12-15 13:51:13'),
(24, 24, 'connection_request', 'Farial javed sent you a connection request', '{\"requester_id\":32}', NULL, '2025-12-15 13:51:19', '2025-12-15 13:51:19'),
(25, 31, 'verification_approved', 'Your verification request has been approved', '{\"notes\":null}', NULL, '2025-12-15 21:24:00', '2025-12-15 21:24:00'),
(26, 29, 'connection_accepted', 'Amer Iqbal accepted your connection request', '{\"acceptor_id\":1}', NULL, '2025-12-15 21:39:29', '2025-12-15 21:39:29'),
(27, 24, 'connection_request', 'Ahsan Arif sent you a connection request', '{\"requester_id\":33}', NULL, '2025-12-15 22:06:39', '2025-12-15 22:06:39'),
(28, 1, 'connection_request', 'Ahsan Arif sent you a connection request', '{\"requester_id\":33}', '2025-12-16 21:08:14', '2025-12-15 22:06:46', '2025-12-16 21:08:14'),
(29, 1, 'connection_request', 'Muneeb Amer sent you a connection request', '{\"requester_id\":34}', '2025-12-16 21:08:14', '2025-12-16 07:27:27', '2025-12-16 21:08:14'),
(30, 30, 'connection_request', 'Muneeb Amer sent you a connection request', '{\"requester_id\":34}', NULL, '2025-12-16 07:27:35', '2025-12-16 07:27:35'),
(31, 28, 'connection_request', 'Admin User sent you a connection request', '{\"requester_id\":2}', NULL, '2025-12-16 21:06:13', '2025-12-16 21:06:13'),
(32, 34, 'connection_accepted', 'Amer Iqbal accepted your connection request', '{\"acceptor_id\":1}', NULL, '2025-12-16 21:07:27', '2025-12-16 21:07:27'),
(33, 33, 'connection_accepted', 'Amer Iqbal accepted your connection request', '{\"acceptor_id\":1}', NULL, '2025-12-16 21:07:32', '2025-12-16 21:07:32'),
(34, 1, 'connection_request', 'Dr Muhammad Hamid Chaudhary sent you a connection request', '{\"requester_id\":41}', '2025-12-17 08:31:41', '2025-12-17 08:20:13', '2025-12-17 08:31:41'),
(35, 25, 'connection_request', 'Dr Muhammad Hamid Chaudhary sent you a connection request', '{\"requester_id\":41}', NULL, '2025-12-17 08:20:17', '2025-12-17 08:20:17'),
(36, 29, 'connection_request', 'Dr Muhammad Hamid Chaudhary sent you a connection request', '{\"requester_id\":41}', NULL, '2025-12-17 08:20:24', '2025-12-17 08:20:24'),
(37, 1, 'connection_request', 'Noor Ullah sent you a connection request', '{\"requester_id\":42}', '2025-12-17 08:31:41', '2025-12-17 08:24:01', '2025-12-17 08:31:41'),
(38, 24, 'connection_request', 'Noor Ullah sent you a connection request', '{\"requester_id\":42}', NULL, '2025-12-17 08:24:05', '2025-12-17 08:24:05'),
(39, 25, 'connection_request', 'Noor Ullah sent you a connection request', '{\"requester_id\":42}', NULL, '2025-12-17 08:24:08', '2025-12-17 08:24:08'),
(40, 26, 'connection_request', 'Noor Ullah sent you a connection request', '{\"requester_id\":42}', NULL, '2025-12-17 08:24:10', '2025-12-17 08:24:10'),
(41, 27, 'connection_request', 'Noor Ullah sent you a connection request', '{\"requester_id\":42}', NULL, '2025-12-17 08:24:13', '2025-12-17 08:24:13'),
(42, 28, 'connection_request', 'Noor Ullah sent you a connection request', '{\"requester_id\":42}', NULL, '2025-12-17 08:24:14', '2025-12-17 08:24:14'),
(43, 29, 'connection_request', 'Noor Ullah sent you a connection request', '{\"requester_id\":42}', NULL, '2025-12-17 08:24:17', '2025-12-17 08:24:17'),
(44, 30, 'connection_request', 'Noor Ullah sent you a connection request', '{\"requester_id\":42}', NULL, '2025-12-17 08:24:20', '2025-12-17 08:24:20'),
(45, 31, 'connection_request', 'Noor Ullah sent you a connection request', '{\"requester_id\":42}', NULL, '2025-12-17 08:24:22', '2025-12-17 08:24:22'),
(46, 32, 'connection_request', 'Noor Ullah sent you a connection request', '{\"requester_id\":42}', NULL, '2025-12-17 08:24:25', '2025-12-17 08:24:25'),
(47, 35, 'connection_request', 'Noor Ullah sent you a connection request', '{\"requester_id\":42}', NULL, '2025-12-17 08:24:26', '2025-12-17 08:24:26'),
(48, 36, 'connection_request', 'Noor Ullah sent you a connection request', '{\"requester_id\":42}', NULL, '2025-12-17 08:24:29', '2025-12-17 08:24:29'),
(49, 3, 'connection_request', 'Noor Ullah sent you a connection request', '{\"requester_id\":42}', '2025-12-19 05:55:59', '2025-12-17 08:24:35', '2025-12-19 05:55:59'),
(50, 6, 'connection_request', 'Noor Ullah sent you a connection request', '{\"requester_id\":42}', NULL, '2025-12-17 08:24:43', '2025-12-17 08:24:43'),
(51, 16, 'connection_request', 'Noor Ullah sent you a connection request', '{\"requester_id\":42}', NULL, '2025-12-17 08:24:57', '2025-12-17 08:24:57'),
(52, 4, 'connection_request', 'Noor Ullah sent you a connection request', '{\"requester_id\":42}', NULL, '2025-12-17 08:25:12', '2025-12-17 08:25:12'),
(53, 10, 'connection_request', 'Noor Ullah sent you a connection request', '{\"requester_id\":42}', NULL, '2025-12-17 08:25:23', '2025-12-17 08:25:23'),
(54, 11, 'connection_request', 'Noor Ullah sent you a connection request', '{\"requester_id\":42}', NULL, '2025-12-17 08:25:30', '2025-12-17 08:25:30'),
(55, 42, 'connection_accepted', 'Amer Iqbal accepted your connection request', '{\"acceptor_id\":1}', NULL, '2025-12-17 08:31:27', '2025-12-17 08:31:27'),
(56, 41, 'connection_accepted', 'Amer Iqbal accepted your connection request', '{\"acceptor_id\":1}', NULL, '2025-12-17 08:31:30', '2025-12-17 08:31:30'),
(57, 43, 'connection_request', 'Amer Iqbal sent you a connection request', '{\"requester_id\":1}', NULL, '2025-12-17 11:48:48', '2025-12-17 11:48:48'),
(58, 1, 'post_reaction', 'Dr Atif mahmood reacted to your post', '{\"post_id\":52,\"reactor_id\":53,\"reaction_type\":\"like\"}', '2025-12-19 13:27:29', '2025-12-19 05:18:43', '2025-12-19 13:27:29'),
(59, 42, 'connection_accepted', 'Dr. Ahmed Hassan accepted your connection request', '{\"acceptor_id\":3}', NULL, '2025-12-19 05:55:50', '2025-12-19 05:55:50'),
(60, 1, 'post_reaction', 'Dr Rashid Ali Malik reacted to your post', '{\"post_id\":51,\"reactor_id\":54,\"reaction_type\":\"like\"}', '2025-12-19 13:27:29', '2025-12-19 06:17:04', '2025-12-19 13:27:29'),
(61, 38, 'connection_request', 'Muhammad Haseeb Mumtaz sent you a connection request', '{\"requester_id\":58}', '2025-12-20 02:26:45', '2025-12-20 00:51:58', '2025-12-20 02:26:45'),
(62, 58, 'connection_accepted', 'Mukhdoom BahrAli accepted your connection request', '{\"acceptor_id\":38}', NULL, '2025-12-20 00:59:54', '2025-12-20 00:59:54'),
(63, 56, 'connection_request', 'Mukhdoom BahrAli sent you a connection request', '{\"requester_id\":38}', '2025-12-20 02:43:48', '2025-12-20 01:00:21', '2025-12-20 02:43:48'),
(64, 59, 'connection_request', 'Mukhdoom BahrAli sent you a connection request', '{\"requester_id\":38}', NULL, '2025-12-20 01:09:56', '2025-12-20 01:09:56'),
(65, 38, 'connection_request', 'yumna zaheer sent you a connection request', '{\"requester_id\":60}', '2025-12-20 02:26:41', '2025-12-20 02:11:23', '2025-12-20 02:26:41'),
(66, 32, 'connection_request', 'yumna zaheer sent you a connection request', '{\"requester_id\":60}', NULL, '2025-12-20 02:11:29', '2025-12-20 02:11:29'),
(67, 60, 'connection_accepted', 'Mukhdoom BahrAli accepted your connection request', '{\"acceptor_id\":38}', NULL, '2025-12-20 02:26:03', '2025-12-20 02:26:03'),
(68, 59, 'connection_request', 'Dr. Muhammad Anas Tahir sent you a connection request', '{\"requester_id\":56}', NULL, '2025-12-20 02:40:13', '2025-12-20 02:40:13'),
(69, 38, 'connection_accepted', 'Dr. Muhammad Anas Tahir accepted your connection request', '{\"acceptor_id\":56}', '2025-12-20 02:48:51', '2025-12-20 02:43:54', '2025-12-20 02:48:51'),
(70, 60, 'connection_request', 'Dr. Muhammad Anas Tahir sent you a connection request', '{\"requester_id\":56}', NULL, '2025-12-20 02:44:52', '2025-12-20 02:44:52'),
(71, 32, 'connection_request', 'Dr. Muhammad Anas Tahir sent you a connection request', '{\"requester_id\":56}', NULL, '2025-12-20 02:45:17', '2025-12-20 02:45:17'),
(72, 58, 'connection_request', 'Dr. Muhammad Anas Tahir sent you a connection request', '{\"requester_id\":56}', NULL, '2025-12-20 02:45:30', '2025-12-20 02:45:30'),
(73, 33, 'connection_request', 'Dr. Muhammad Anas Tahir sent you a connection request', '{\"requester_id\":56}', NULL, '2025-12-20 02:45:44', '2025-12-20 02:45:44'),
(74, 56, 'verification_approved', 'Your verification request has been approved', '{\"notes\":null}', NULL, '2025-12-20 04:04:44', '2025-12-20 04:04:44'),
(75, 59, 'verification_approved', 'Your verification request has been approved', '{\"notes\":null}', NULL, '2025-12-20 04:04:52', '2025-12-20 04:04:52'),
(76, 60, 'verification_approved', 'Your verification request has been approved', '{\"notes\":null}', NULL, '2025-12-20 04:05:02', '2025-12-20 04:05:02'),
(77, 34, 'verification_approved', 'Your verification request has been approved', '{\"notes\":null}', NULL, '2025-12-21 01:15:41', '2025-12-21 01:15:41');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'view users', 'web', '2025-12-14 04:44:45', '2025-12-14 04:44:45'),
(2, 'edit users', 'web', '2025-12-14 04:44:45', '2025-12-14 04:44:45'),
(3, 'delete users', 'web', '2025-12-14 04:44:45', '2025-12-14 04:44:45'),
(4, 'view verifications', 'web', '2025-12-14 04:44:45', '2025-12-14 04:44:45'),
(5, 'manage verifications', 'web', '2025-12-14 04:44:45', '2025-12-14 04:44:45'),
(6, 'view clinics', 'web', '2025-12-14 04:44:45', '2025-12-14 04:44:45'),
(7, 'manage clinics', 'web', '2025-12-14 04:44:45', '2025-12-14 04:44:45'),
(8, 'view specialties', 'web', '2025-12-14 04:44:45', '2025-12-14 04:44:45'),
(9, 'manage specialties', 'web', '2025-12-14 04:44:45', '2025-12-14 04:44:45'),
(10, 'view posts', 'web', '2025-12-14 04:44:45', '2025-12-14 04:44:45'),
(11, 'manage posts', 'web', '2025-12-14 04:44:45', '2025-12-14 04:44:45'),
(12, 'view connections', 'web', '2025-12-14 04:44:45', '2025-12-14 04:44:45'),
(13, 'manage connections', 'web', '2025-12-14 04:44:45', '2025-12-14 04:44:45'),
(14, 'send connection requests', 'web', '2025-12-14 05:29:28', '2025-12-14 05:29:28'),
(15, 'manage own connections', 'web', '2025-12-14 05:29:28', '2025-12-14 05:29:28'),
(16, 'create posts', 'web', '2025-12-14 05:38:13', '2025-12-14 05:38:13'),
(17, 'edit own posts', 'web', '2025-12-14 05:38:13', '2025-12-14 05:38:13'),
(18, 'delete own posts', 'web', '2025-12-14 05:38:13', '2025-12-14 05:38:13'),
(19, 'react to posts', 'web', '2025-12-14 05:45:10', '2025-12-14 05:45:10'),
(20, 'comment on posts', 'web', '2025-12-14 05:45:10', '2025-12-14 05:45:10');

-- --------------------------------------------------------

--
-- Table structure for table `posts`
--

CREATE TABLE `posts` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `post_type` enum('text','announcement','event','article') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'text',
  `visibility` enum('public','connections') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'public',
  `attachments` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  `event_date` timestamp NULL DEFAULT NULL,
  `event_location` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `video_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ;

--
-- Dumping data for table `posts`
--

INSERT INTO `posts` (`id`, `user_id`, `content`, `post_type`, `visibility`, `attachments`, `event_date`, `event_location`, `video_url`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 3, 'great', 'text', 'public', '[]', NULL, NULL, NULL, '2025-12-14 05:38:27', '2025-12-14 05:38:27', NULL),
(2, 3, 'Interesting case, we did total arterial grafting', 'text', 'connections', '[{\"type\":\"image\",\"path\":\"posts\\/4zRyQgQ5L7txsLZPv7M7l8yr3JPW3XOzJm6K5HCY.jpg\",\"original_name\":\"20131212_141946.jpg\"}]', NULL, NULL, NULL, '2025-12-14 05:39:31', '2025-12-14 05:39:31', NULL),
(3, 1, 'Excited to share that we successfully performed a complex CABG surgery today on a 62-year-old patient with triple vessel disease. The patient is recovering well in ICU. Teamwork makes the dream work! 🏥❤️', 'text', 'public', NULL, NULL, NULL, NULL, '2025-12-06 05:42:06', '2025-12-14 05:42:06', NULL),
(4, 3, 'Just completed a challenging TAVR procedure using the latest transcatheter technology. Minimally invasive cardiac interventions are truly revolutionizing patient care. The future of cardiology is here! 💉', 'text', 'public', NULL, NULL, NULL, NULL, '2025-11-16 05:42:06', '2025-12-14 05:42:06', NULL),
(5, 4, '📢 ANNOUNCEMENT: Our electrophysiology department is now offering advanced 3D mapping-guided ablation for complex arrhythmias. If you have patients with AFib or VT, feel free to refer them to our clinic.', 'announcement', 'public', NULL, NULL, NULL, NULL, '2025-12-06 05:42:06', '2025-12-14 05:42:06', NULL),
(6, 5, 'Attended the International Pediatric Cardiology Conference today. Amazing presentations on latest advances in congenital heart surgery. Knowledge sharing is so important in our field! 📚', 'text', 'connections', NULL, NULL, NULL, NULL, '2025-11-29 05:42:06', '2025-12-14 05:42:06', NULL),
(7, 6, '🎓 EVENT ALERT: Hosting a CME workshop on \"Advanced Echocardiography Techniques\" next month. Topics include: 3D echo, strain imaging, and TEE. Limited seats available!', 'event', 'public', NULL, '2026-01-14 05:42:06', 'Karachi Medical Center, Conference Hall', NULL, '2025-12-02 05:42:06', '2025-12-14 05:42:06', NULL),
(8, 7, 'Today marks my 10th year as a cardiac nurse! Grateful for every patient I\'ve cared for and every life I\'ve helped save. This profession is more than a job - it\'s a calling. 💙', 'text', 'public', NULL, NULL, NULL, NULL, '2025-12-04 05:42:06', '2025-12-14 05:42:06', NULL),
(9, 8, 'New research shows cardiac MRI is superior to CT for detecting myocardial fibrosis. Just published our findings in the latest journal. Link to full paper in comments. #CardiacImaging #Research', 'article', 'public', NULL, NULL, NULL, NULL, '2025-12-10 05:42:06', '2025-12-14 05:42:06', NULL),
(10, 9, 'Performing cardiac anesthesia never gets routine. Every case teaches something new. Today\'s challenging case involved a patient with severe pulmonary hypertension undergoing mitral valve surgery.', 'text', 'connections', NULL, NULL, NULL, NULL, '2025-12-14 05:42:06', '2025-12-14 05:42:06', NULL),
(11, 10, 'Our perfusion team successfully completed 15 CABG cases this week with excellent outcomes. Proud of our team\'s dedication and expertise! 🔬', 'text', 'public', NULL, NULL, NULL, NULL, '2025-11-19 05:42:06', '2025-12-14 05:42:06', NULL),
(12, 11, '📢 IMPORTANT: Starting a new Cardiac Rehabilitation program at our center. Phase II & III rehab programs now available. Exercise is medicine! Contact us for patient referrals.', 'announcement', 'public', NULL, NULL, NULL, NULL, '2025-11-23 05:42:06', '2025-12-14 05:42:06', NULL),
(13, 12, 'Incredible experience presenting at the Middle East Cardiac Surgery Symposium in Dubai. Met brilliant surgeons from around the world. International collaboration is key to advancing our field.', 'text', 'public', NULL, NULL, NULL, NULL, '2025-12-12 05:42:06', '2025-12-14 05:42:06', NULL),
(14, 13, 'Just performed my 500th PCI procedure! Each intervention is a privilege and responsibility. Thank you to all my mentors and colleagues for their guidance throughout my career. 🙏', 'text', 'public', NULL, NULL, NULL, NULL, '2025-11-28 05:42:06', '2025-12-14 05:42:06', NULL),
(15, 14, '🎯 EVENT: Free cardiac screening camp this weekend at City Hospital. We\'re offering ECG, BP monitoring, and cardiac risk assessment for the community. Healthcare is a right, not a privilege!', 'event', 'public', NULL, '2025-12-19 05:42:06', 'City Hospital, Main Auditorium', NULL, '2025-11-26 05:42:06', '2025-12-14 05:42:06', NULL),
(16, 15, 'Echo technicians are the unsung heroes of cardiology! Today we diagnosed a critical aortic stenosis that needed urgent intervention. Early detection saves lives. 🩺', 'text', 'connections', NULL, NULL, NULL, NULL, '2025-11-16 05:42:06', '2025-12-14 05:42:06', NULL),
(17, 16, 'Upgraded our cath lab with the latest imaging equipment. The clarity and precision will significantly improve our interventional outcomes. Technology advancing healthcare! 🔧⚙️', 'announcement', 'public', NULL, NULL, NULL, NULL, '2025-11-17 05:42:06', '2025-12-14 05:42:06', NULL),
(18, 17, 'Nuclear cardiology continues to evolve. PET imaging is now our gold standard for assessing myocardial viability. Fascinating case today - will share details in our next journal club.', 'text', 'connections', NULL, NULL, NULL, NULL, '2025-11-20 05:42:06', '2025-12-14 05:42:06', NULL),
(19, 18, 'Heart failure management is advancing rapidly. New medications and device therapies are giving our patients better quality of life. Never give up on HF patients - there\'s always hope! 💚', 'text', 'public', NULL, NULL, NULL, NULL, '2025-12-08 05:42:06', '2025-12-14 05:42:06', NULL),
(20, 19, 'Life in the cath lab is intense but incredibly rewarding. Today we assisted in a complex chronic total occlusion case. 4 hours of intense focus paid off with complete revascularization! 💪', 'text', 'public', NULL, NULL, NULL, NULL, '2025-11-26 05:42:06', '2025-12-14 05:42:06', NULL),
(21, 20, '📚 ARTICLE: Published new guidelines on preventive cardiology in South Asian population. Focus on early lifestyle intervention and lipid management. Prevention is always better than cure!', 'article', 'public', NULL, NULL, NULL, NULL, '2025-12-11 05:42:06', '2025-12-14 05:42:06', NULL),
(22, 21, 'Working with adult congenital heart disease patients is uniquely challenging and rewarding. These warriors have already been through so much. Honored to be part of their care team! 💙', 'text', 'connections', NULL, NULL, NULL, NULL, '2025-11-29 05:42:06', '2025-12-14 05:42:06', NULL),
(23, 1, 'Excited to share that we successfully performed a complex CABG surgery today on a 62-year-old patient with triple vessel disease. The patient is recovering well in ICU. Teamwork makes the dream work! 🏥❤️', 'text', 'public', NULL, NULL, NULL, NULL, '2025-11-20 05:42:27', '2025-12-14 05:42:27', NULL),
(24, 3, 'Just completed a challenging TAVR procedure using the latest transcatheter technology. Minimally invasive cardiac interventions are truly revolutionizing patient care. The future of cardiology is here! 💉', 'text', 'public', NULL, NULL, NULL, NULL, '2025-11-30 05:42:27', '2025-12-14 05:42:27', NULL),
(25, 4, '📢 ANNOUNCEMENT: Our electrophysiology department is now offering advanced 3D mapping-guided ablation for complex arrhythmias. If you have patients with AFib or VT, feel free to refer them to our clinic.', 'announcement', 'public', NULL, NULL, NULL, NULL, '2025-12-07 05:42:27', '2025-12-14 05:42:27', NULL),
(26, 5, 'Attended the International Pediatric Cardiology Conference today. Amazing presentations on latest advances in congenital heart surgery. Knowledge sharing is so important in our field! 📚', 'text', 'connections', NULL, NULL, NULL, NULL, '2025-12-06 05:42:27', '2025-12-14 05:42:27', NULL),
(27, 6, '🎓 EVENT ALERT: Hosting a CME workshop on \"Advanced Echocardiography Techniques\" next month. Topics include: 3D echo, strain imaging, and TEE. Limited seats available!', 'event', 'public', NULL, '2026-01-14 05:42:27', 'Karachi Medical Center, Conference Hall', NULL, '2025-11-21 05:42:27', '2025-12-14 05:42:27', NULL),
(28, 7, 'Today marks my 10th year as a cardiac nurse! Grateful for every patient I\'ve cared for and every life I\'ve helped save. This profession is more than a job - it\'s a calling. 💙', 'text', 'public', NULL, NULL, NULL, NULL, '2025-11-20 05:42:27', '2025-12-14 05:42:27', NULL),
(29, 8, 'New research shows cardiac MRI is superior to CT for detecting myocardial fibrosis. Just published our findings in the latest journal. Link to full paper in comments. #CardiacImaging #Research', 'article', 'public', NULL, NULL, NULL, NULL, '2025-12-01 05:42:27', '2025-12-14 05:42:27', NULL),
(30, 9, 'Performing cardiac anesthesia never gets routine. Every case teaches something new. Today\'s challenging case involved a patient with severe pulmonary hypertension undergoing mitral valve surgery.', 'text', 'connections', NULL, NULL, NULL, NULL, '2025-11-24 05:42:27', '2025-12-14 05:42:27', NULL),
(31, 10, 'Our perfusion team successfully completed 15 CABG cases this week with excellent outcomes. Proud of our team\'s dedication and expertise! 🔬', 'text', 'public', NULL, NULL, NULL, NULL, '2025-11-15 05:42:27', '2025-12-14 05:42:27', NULL),
(32, 11, '📢 IMPORTANT: Starting a new Cardiac Rehabilitation program at our center. Phase II & III rehab programs now available. Exercise is medicine! Contact us for patient referrals.', 'announcement', 'public', NULL, NULL, NULL, NULL, '2025-11-20 05:42:27', '2025-12-14 05:42:27', NULL),
(33, 12, 'Incredible experience presenting at the Middle East Cardiac Surgery Symposium in Dubai. Met brilliant surgeons from around the world. International collaboration is key to advancing our field.', 'text', 'public', NULL, NULL, NULL, NULL, '2025-12-10 05:42:27', '2025-12-14 05:42:27', NULL),
(34, 13, 'Just performed my 500th PCI procedure! Each intervention is a privilege and responsibility. Thank you to all my mentors and colleagues for their guidance throughout my career. 🙏', 'text', 'public', NULL, NULL, NULL, NULL, '2025-12-08 05:42:27', '2025-12-14 05:42:27', NULL),
(35, 14, '🎯 EVENT: Free cardiac screening camp this weekend at City Hospital. We\'re offering ECG, BP monitoring, and cardiac risk assessment for the community. Healthcare is a right, not a privilege!', 'event', 'public', NULL, '2025-12-19 05:42:27', 'City Hospital, Main Auditorium', NULL, '2025-11-14 05:42:27', '2025-12-14 05:42:27', NULL),
(36, 15, 'Echo technicians are the unsung heroes of cardiology! Today we diagnosed a critical aortic stenosis that needed urgent intervention. Early detection saves lives. 🩺', 'text', 'connections', NULL, NULL, NULL, NULL, '2025-11-25 05:42:27', '2025-12-14 05:42:27', NULL),
(37, 16, 'Upgraded our cath lab with the latest imaging equipment. The clarity and precision will significantly improve our interventional outcomes. Technology advancing healthcare! 🔧⚙️', 'announcement', 'public', NULL, NULL, NULL, NULL, '2025-12-11 05:42:27', '2025-12-14 05:42:27', NULL),
(38, 17, 'Nuclear cardiology continues to evolve. PET imaging is now our gold standard for assessing myocardial viability. Fascinating case today - will share details in our next journal club.', 'text', 'connections', NULL, NULL, NULL, NULL, '2025-11-19 05:42:27', '2025-12-14 05:42:27', NULL),
(39, 18, 'Heart failure management is advancing rapidly. New medications and device therapies are giving our patients better quality of life. Never give up on HF patients - there\'s always hope! 💚', 'text', 'public', NULL, NULL, NULL, NULL, '2025-12-08 05:42:27', '2025-12-14 05:42:27', NULL),
(40, 19, 'Life in the cath lab is intense but incredibly rewarding. Today we assisted in a complex chronic total occlusion case. 4 hours of intense focus paid off with complete revascularization! 💪', 'text', 'public', NULL, NULL, NULL, NULL, '2025-11-20 05:42:27', '2025-12-14 05:42:27', NULL),
(41, 20, '📚 ARTICLE: Published new guidelines on preventive cardiology in South Asian population. Focus on early lifestyle intervention and lipid management. Prevention is always better than cure!', 'article', 'public', NULL, NULL, NULL, NULL, '2025-12-13 05:42:27', '2025-12-14 05:42:27', NULL),
(42, 21, 'Working with adult congenital heart disease patients is uniquely challenging and rewarding. These warriors have already been through so much. Honored to be part of their care team! 💙', 'text', 'connections', NULL, NULL, NULL, NULL, '2025-11-18 05:42:27', '2025-12-14 05:42:27', NULL),
(43, 1, 'You can post Youtube videos:\r\nEnd to side anastamosis', 'text', 'public', '[]', NULL, NULL, 'https://youtu.be/R3-_mnDpoM8?si=ObgVCkmW0W0v_4ec', '2025-12-14 12:08:51', '2025-12-14 12:08:51', NULL),
(44, 1, 'The Atrium: Complications\r\nIn this episode of The Atrium, host Dr. Alice Copperwheat speaks with Dr. Samer Nashef, a consultant cardiac surgeon at Papworth Hospital in Cambridge, about complications in cardiothoracic surgery.', 'text', 'public', '[]', NULL, NULL, 'https://youtu.be/UKOTjx9raSU?si=OCeJGpyDWzbr1M7q', '2025-12-15 09:59:22', '2025-12-15 09:59:44', '2025-12-15 09:59:44'),
(45, 1, 'giants', 'text', 'public', '[]', NULL, NULL, 'https://youtu.be/F1ZYgY1LUG4?si=aYKZrgt5G6OgcrPg', '2025-12-15 10:00:36', '2025-12-15 10:00:36', NULL),
(46, 1, 'Open heart (cardiac) surgery from the anesthesiologist’s side of the drapes', 'text', 'public', '[]', NULL, NULL, 'https://youtu.be/MSlZug_B78I?si=wvXfha10F78m960P', '2025-12-15 10:02:21', '2025-12-15 10:02:21', NULL),
(47, 2, 'Please inform about your hospitals so that they can be added', 'announcement', 'public', '[]', NULL, NULL, NULL, '2025-12-15 10:33:39', '2025-12-15 10:33:39', NULL),
(48, 1, 'Dear members, please complete your profile, and participate in feed. This will enhance your discovery points and made your profile shile higher in listing.', 'text', 'public', '[]', NULL, NULL, NULL, '2025-12-16 21:09:37', '2025-12-16 21:09:37', NULL),
(49, 1, 'We now have imlemented fully functional personal messaging system', 'announcement', 'public', '[{\"type\":\"image\",\"path\":\"posts\\/E2HRydoZUE5JmxY2TIfUpXGTG5OC0SSXhUMWVROb.gif\",\"original_name\":\"Untitled-messages.gif\"}]', NULL, NULL, NULL, '2025-12-16 23:04:23', '2025-12-16 23:04:23', NULL),
(50, 1, 'Recent advances', 'text', 'public', '[{\"type\":\"image\",\"path\":\"posts\\/J28GPCRtAKFudLin4vaGaMpg6vME8GN9E8do3cIx.jpg\",\"original_name\":\"1000329426.jpg\"}]', NULL, NULL, NULL, '2025-12-18 01:10:53', '2025-12-18 01:11:05', '2025-12-18 01:11:05'),
(51, 1, '🚀 We’re excited to introduce Leads Generation on CardioDB — a secure way for patients to connect with cardiovascular professionals.\r\nPatient inquiries are delivered directly to your email and dashboard, while your contact details remain protected. A smarter way to turn online visibility into real clinic visits.\r\n🌐 https://cardiodb.mikro.pk', 'text', 'public', '[{\"type\":\"image\",\"path\":\"posts\\/qmaNTRReM1P5sLR9m8EhyZpeusBveLRClnj8UkXX.png\",\"original_name\":\"ChatGPT Image Dec 17, 2025, 06_07_55 PM.png\"}]', NULL, NULL, NULL, '2025-12-18 21:46:51', '2025-12-18 21:46:51', NULL),
(52, 1, '🫀 Heart Failure: A Comprehensive Clinical Overview\r\n\r\nHeart failure is not a single diagnosis but a complex clinical syndrome resulting from the heart’s inability to fill or pump blood effectively, ultimately leading to reduced cardiac output. This visual summary brings together key concepts that are essential for safe and effective patient care.\r\n\r\n🔹 Pathophysiology\r\n• Left-sided heart failure leads to pulmonary congestion due to blood backing up into the lungs (dyspnea, crackles, pink frothy sputum, fatigue)\r\n• Right-sided heart failure results in systemic venous congestion (peripheral edema, ascites, JVD, hepatomegaly)\r\n\r\n🔹 Common Causes\r\nCardiomyopathy, coronary artery disease, myocardial infarction, hypertension, valvular disease, arrhythmias, infections, congenital heart disease, and substance use.\r\n\r\n🔹 Diagnostics & Monitoring\r\n• BNP levels as a marker of ventricular stretch\r\n• Chest X-ray for congestion and cardiomegaly\r\n• Echocardiogram to assess ejection fraction\r\n• Stress testing and cardiac catheterization when indicated\r\n\r\n🔹 Pharmacologic Management\r\n• ACE inhibitors / ARBs to reduce afterload\r\n• Beta-blockers to decrease cardiac workload\r\n• Diuretics for volume overload management\r\n• Digoxin to improve contractility (with toxicity monitoring)\r\n• Vasodilators and calcium channel blockers when appropriate\r\n\r\n🔹 Nursing Interventions\r\n• Oxygen therapy and high-Fowler’s positioning\r\n• Strict intake & output and daily weights\r\n• Monitoring vital signs, lung sounds, and electrolytes\r\n• Fall precautions due to fluid shifts and antihypertensive therapy\r\n• Patient education on low-sodium diet and fluid restriction\r\n\r\nUnderstanding these core principles allows healthcare professionals to recognize early deterioration, optimize treatment, and improve patient outcomes.', 'article', 'public', '[{\"type\":\"image\",\"path\":\"posts\\/shiBcWXVJBFCok3QiHHc4CV2BwfvFJzFnz0BUWBX.jpg\",\"original_name\":\"heartfailure poster.jpg\"}]', NULL, NULL, NULL, '2025-12-18 21:49:54', '2025-12-18 21:49:54', NULL),
(53, 2, 'We have started new cath lab', 'text', 'public', '[]', NULL, NULL, NULL, '2025-12-21 01:16:52', '2025-12-21 01:16:52', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `post_comments`
--

CREATE TABLE `post_comments` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `post_id` bigint UNSIGNED NOT NULL,
  `parent_id` bigint UNSIGNED DEFAULT NULL,
  `content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `post_comments`
--

INSERT INTO `post_comments` (`id`, `user_id`, `post_id`, `parent_id`, `content`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 23, NULL, 'Impressive work! Keep inspiring us!', '2025-11-21 00:40:27', '2025-12-14 05:42:27', NULL),
(2, 5, 23, NULL, 'Excellent outcome! Well done!', '2025-11-21 01:14:27', '2025-12-14 05:42:27', NULL),
(3, 13, 23, NULL, 'Brilliant work as always!', '2025-11-20 16:27:27', '2025-12-14 05:42:27', NULL),
(4, 15, 23, NULL, 'Great work! Keep it up! 👍', '2025-11-20 12:58:27', '2025-12-14 05:42:27', NULL),
(5, 16, 23, NULL, 'Very informative post. Thank you!', '2025-11-21 03:01:27', '2025-12-14 05:42:27', NULL),
(6, 4, 24, NULL, 'Fantastic achievement! Congratulations!', '2025-11-30 10:49:27', '2025-12-14 05:42:28', NULL),
(7, 7, 24, NULL, 'This is why I love our profession.', '2025-11-30 18:25:27', '2025-12-14 05:42:28', NULL),
(8, 9, 24, NULL, 'Impressive work! Keep inspiring us!', '2025-11-30 18:03:27', '2025-12-14 05:42:28', NULL),
(9, 17, 24, NULL, 'Would love to learn more about this.', '2025-12-01 01:51:27', '2025-12-14 05:42:28', NULL),
(10, 20, 24, NULL, 'Very informative post. Thank you!', '2025-11-30 21:12:27', '2025-12-14 05:42:28', NULL),
(11, 1, 25, NULL, 'Really appreciate this post.', '2025-12-07 17:07:27', '2025-12-14 05:42:28', NULL),
(12, 17, 25, NULL, 'Excellent outcome! Well done!', '2025-12-08 04:17:27', '2025-12-14 05:42:28', NULL),
(13, 13, 26, NULL, 'Excellent outcome! Well done!', '2025-12-06 13:04:27', '2025-12-14 05:42:28', NULL),
(14, 17, 26, NULL, 'This is a game-changer for cardiac care.', '2025-12-07 03:01:27', '2025-12-14 05:42:28', NULL),
(15, 22, 26, NULL, 'Would love to learn more about this.', '2025-12-06 06:36:27', '2025-12-14 05:42:28', NULL),
(16, 9, 27, NULL, 'Looking forward to more updates on this.', '2025-11-21 20:57:27', '2025-12-14 05:42:28', NULL),
(17, 12, 28, NULL, 'Inspiring as always!', '2025-11-20 08:14:27', '2025-12-14 05:42:28', NULL),
(18, 19, 28, NULL, 'This will help so many patients.', '2025-11-20 12:37:27', '2025-12-14 05:42:28', NULL),
(19, 20, 28, NULL, 'Inspiring as always!', '2025-11-20 22:42:27', '2025-12-14 05:42:28', NULL),
(20, 5, 29, NULL, 'Impressive work! Keep inspiring us!', '2025-12-01 19:53:27', '2025-12-14 05:42:28', NULL),
(21, 8, 29, NULL, 'Thank you for sharing your expertise!', '2025-12-02 04:34:27', '2025-12-14 05:42:28', NULL),
(22, 12, 29, NULL, 'Looking forward to more updates on this.', '2025-12-02 04:05:27', '2025-12-14 05:42:28', NULL),
(23, 7, 30, NULL, 'Congratulations on this achievement!', '2025-11-25 01:29:27', '2025-12-14 05:42:28', NULL),
(24, 10, 30, NULL, 'This will help so many patients.', '2025-11-24 06:59:27', '2025-12-14 05:42:28', NULL),
(25, 11, 30, NULL, 'Looking forward to more updates on this.', '2025-11-25 00:59:27', '2025-12-14 05:42:28', NULL),
(26, 17, 30, NULL, 'Very informative post. Thank you!', '2025-11-24 07:22:27', '2025-12-14 05:42:28', NULL),
(27, 22, 30, NULL, 'Count me in for the event!', '2025-11-24 13:06:27', '2025-12-14 05:42:28', NULL),
(28, 7, 31, NULL, 'Very proud of this accomplishment!', '2025-11-15 22:07:27', '2025-12-14 05:42:28', NULL),
(29, 9, 32, NULL, 'Great work! Keep it up! 👍', '2025-11-20 23:24:27', '2025-12-14 05:42:28', NULL),
(30, 11, 32, NULL, 'Congratulations on this achievement!', '2025-11-21 03:16:27', '2025-12-14 05:42:28', NULL),
(31, 18, 32, NULL, 'Fantastic achievement! Congratulations!', '2025-11-20 11:53:27', '2025-12-14 05:42:28', NULL),
(32, 1, 33, NULL, 'Thank you for sharing your expertise!', '2025-12-11 01:27:27', '2025-12-14 05:42:28', NULL),
(33, 3, 33, NULL, 'This will help so many patients.', '2025-12-10 16:22:27', '2025-12-14 05:42:28', NULL),
(34, 17, 33, NULL, 'Excellent outcome! Well done!', '2025-12-10 22:31:27', '2025-12-14 05:42:28', NULL),
(35, 18, 33, NULL, 'This is exactly what our field needs.', '2025-12-11 02:38:27', '2025-12-14 05:42:28', NULL),
(36, 4, 34, NULL, 'Fantastic achievement! Congratulations!', '2025-12-09 03:03:27', '2025-12-14 05:42:28', NULL),
(37, 16, 34, NULL, 'Inspiring as always!', '2025-12-08 13:35:27', '2025-12-14 05:42:28', NULL),
(38, 5, 35, NULL, 'Count me in for the event!', '2025-11-14 13:07:27', '2025-12-14 05:42:28', NULL),
(39, 22, 35, NULL, 'Very informative post. Thank you!', '2025-11-14 20:13:27', '2025-12-14 05:42:28', NULL),
(40, 17, 36, NULL, 'This is exactly what our field needs.', '2025-11-25 06:26:27', '2025-12-14 05:42:28', NULL),
(41, 7, 37, NULL, 'Thank you for your dedication!', '2025-12-11 16:50:27', '2025-12-14 05:42:28', NULL),
(42, 10, 37, NULL, 'Would love to learn more about this.', '2025-12-11 15:42:27', '2025-12-14 05:42:28', NULL),
(43, 14, 37, NULL, 'Congratulations on this achievement!', '2025-12-11 13:19:27', '2025-12-14 05:42:28', NULL),
(44, 19, 37, NULL, 'This will help so many patients.', '2025-12-12 03:22:27', '2025-12-14 05:42:28', NULL),
(45, 13, 38, NULL, 'This is exactly what our field needs.', '2025-11-19 18:57:27', '2025-12-14 05:42:28', NULL),
(46, 17, 38, NULL, 'This is why I love our profession.', '2025-11-19 23:26:27', '2025-12-14 05:42:28', NULL),
(47, 20, 38, NULL, 'Congratulations on this achievement!', '2025-11-19 12:09:27', '2025-12-14 05:42:28', NULL),
(48, 21, 38, NULL, 'Thank you for sharing your expertise!', '2025-11-19 07:52:27', '2025-12-14 05:42:28', NULL),
(49, 8, 39, NULL, 'Really appreciate this post.', '2025-12-08 22:34:27', '2025-12-14 05:42:28', NULL),
(50, 4, 40, NULL, 'Very proud of this accomplishment!', '2025-11-20 05:53:27', '2025-12-14 05:42:28', NULL),
(51, 9, 40, NULL, 'Fantastic achievement! Congratulations!', '2025-11-20 12:27:27', '2025-12-14 05:42:28', NULL),
(52, 12, 40, NULL, 'Count me in for the event!', '2025-11-21 02:39:27', '2025-12-14 05:42:28', NULL),
(53, 13, 40, NULL, 'Very proud of this accomplishment!', '2025-11-20 12:35:27', '2025-12-14 05:42:28', NULL),
(54, 16, 40, NULL, 'Looking forward to more updates on this.', '2025-11-21 02:07:27', '2025-12-14 05:42:28', NULL),
(55, 1, 41, NULL, 'Fantastic achievement! Congratulations!', '2025-12-13 11:44:27', '2025-12-14 05:42:28', NULL),
(56, 5, 41, NULL, 'This is why I love our profession.', '2025-12-13 11:43:27', '2025-12-14 05:42:28', NULL),
(57, 12, 41, NULL, 'Looking forward to more updates on this.', '2025-12-13 19:49:27', '2025-12-14 05:42:28', NULL),
(58, 22, 41, NULL, 'Fantastic achievement! Congratulations!', '2025-12-13 13:53:27', '2025-12-14 05:42:28', NULL),
(59, 1, 42, NULL, 'This is really insightful. Thanks for sharing!', '2025-11-19 01:47:27', '2025-12-14 05:42:28', NULL),
(60, 5, 42, NULL, 'Great work! Keep it up! 👍', '2025-11-18 20:43:27', '2025-12-14 05:42:28', NULL),
(61, 7, 42, NULL, 'Inspiring as always!', '2025-11-18 21:55:27', '2025-12-14 05:42:28', NULL),
(62, 9, 42, NULL, 'Thank you for your dedication!', '2025-11-19 00:35:27', '2025-12-14 05:42:28', NULL),
(63, 13, 42, NULL, 'Thank you for sharing your expertise!', '2025-11-18 12:06:27', '2025-12-14 05:42:28', NULL),
(64, 1, 2, NULL, 'masha Allah', '2025-12-14 05:45:24', '2025-12-14 05:45:24', NULL),
(65, 24, 41, NULL, 'This is such an important matter. needs our utmost consideration.', '2025-12-14 12:37:45', '2025-12-14 12:37:45', NULL),
(66, 1, 1, NULL, 'congratulations', '2025-12-14 20:42:05', '2025-12-14 20:42:05', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `post_reactions`
--

CREATE TABLE `post_reactions` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `post_id` bigint UNSIGNED NOT NULL,
  `reaction_type` enum('like','insightful','helpful','interesting') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'like',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `post_reactions`
--

INSERT INTO `post_reactions` (`id`, `user_id`, `post_id`, `reaction_type`, `created_at`, `updated_at`) VALUES
(1, 3, 23, 'like', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(2, 6, 23, 'interesting', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(3, 9, 23, 'interesting', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(4, 1, 24, 'like', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(5, 10, 24, 'interesting', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(6, 13, 24, 'interesting', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(7, 14, 24, 'interesting', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(8, 15, 24, 'helpful', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(9, 16, 24, 'like', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(10, 20, 24, 'insightful', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(11, 22, 24, 'insightful', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(12, 1, 25, 'helpful', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(13, 7, 25, 'helpful', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(14, 8, 25, 'helpful', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(15, 10, 25, 'interesting', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(16, 12, 25, 'like', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(17, 15, 25, 'like', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(18, 17, 25, 'helpful', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(19, 22, 25, 'interesting', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(20, 4, 26, 'insightful', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(21, 10, 26, 'insightful', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(22, 11, 26, 'like', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(23, 13, 26, 'interesting', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(24, 14, 26, 'insightful', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(25, 16, 26, 'like', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(26, 18, 26, 'insightful', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(27, 19, 26, 'helpful', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(28, 22, 26, 'interesting', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(29, 3, 27, 'helpful', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(30, 12, 27, 'helpful', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(31, 13, 27, 'like', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(32, 16, 27, 'helpful', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(33, 21, 27, 'like', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(34, 1, 28, 'like', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(35, 5, 28, 'like', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(36, 9, 28, 'interesting', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(37, 13, 28, 'insightful', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(38, 16, 28, 'insightful', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(39, 20, 28, 'interesting', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(40, 1, 29, 'helpful', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(41, 7, 29, 'interesting', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(42, 9, 29, 'like', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(43, 12, 29, 'like', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(44, 17, 29, 'helpful', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(45, 20, 29, 'like', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(46, 5, 30, 'insightful', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(47, 11, 30, 'insightful', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(48, 12, 30, 'interesting', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(49, 13, 30, 'like', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(50, 14, 30, 'insightful', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(51, 18, 30, 'like', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(52, 1, 31, 'insightful', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(53, 6, 31, 'insightful', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(54, 22, 31, 'helpful', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(55, 5, 32, 'helpful', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(56, 6, 32, 'insightful', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(57, 8, 32, 'insightful', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(58, 20, 32, 'like', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(59, 22, 32, 'like', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(60, 5, 33, 'insightful', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(61, 6, 33, 'interesting', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(62, 15, 33, 'insightful', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(63, 22, 33, 'interesting', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(64, 14, 34, 'insightful', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(65, 17, 34, 'interesting', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(66, 20, 34, 'helpful', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(67, 22, 34, 'helpful', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(68, 4, 35, 'interesting', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(69, 9, 35, 'helpful', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(70, 11, 35, 'like', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(71, 12, 35, 'insightful', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(72, 13, 35, 'helpful', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(73, 16, 35, 'insightful', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(74, 18, 35, 'helpful', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(75, 19, 35, 'like', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(76, 20, 35, 'like', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(77, 21, 35, 'interesting', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(78, 1, 36, 'helpful', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(79, 3, 36, 'like', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(80, 5, 36, 'insightful', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(81, 7, 36, 'like', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(82, 10, 36, 'like', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(83, 14, 36, 'insightful', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(84, 19, 36, 'insightful', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(85, 20, 36, 'helpful', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(86, 22, 36, 'like', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(87, 1, 37, 'interesting', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(88, 3, 37, 'like', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(89, 6, 37, 'helpful', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(90, 10, 37, 'helpful', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(91, 13, 37, 'helpful', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(92, 17, 37, 'interesting', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(93, 18, 37, 'helpful', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(94, 19, 37, 'insightful', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(95, 20, 37, 'insightful', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(96, 22, 37, 'helpful', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(97, 1, 38, 'like', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(98, 5, 38, 'interesting', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(99, 14, 38, 'like', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(100, 20, 38, 'interesting', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(101, 1, 39, 'interesting', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(102, 9, 39, 'insightful', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(103, 15, 39, 'insightful', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(104, 16, 39, 'like', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(105, 4, 40, 'helpful', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(106, 5, 40, 'insightful', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(107, 8, 40, 'interesting', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(108, 11, 40, 'helpful', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(109, 3, 41, 'insightful', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(110, 4, 41, 'insightful', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(111, 8, 41, 'like', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(112, 11, 41, 'insightful', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(113, 16, 41, 'interesting', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(114, 17, 41, 'interesting', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(115, 18, 41, 'interesting', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(116, 19, 41, 'helpful', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(117, 21, 41, 'interesting', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(118, 1, 42, 'insightful', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(119, 3, 42, 'helpful', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(120, 5, 42, 'helpful', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(121, 9, 42, 'helpful', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(122, 11, 42, 'insightful', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(123, 12, 42, 'insightful', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(124, 18, 42, 'insightful', '2025-12-14 05:42:27', '2025-12-14 05:42:27'),
(125, 1, 2, 'like', '2025-12-14 05:45:32', '2025-12-14 05:45:32'),
(126, 1, 41, 'like', '2025-12-14 05:45:43', '2025-12-14 05:45:43'),
(127, 24, 41, 'like', '2025-12-14 12:36:56', '2025-12-14 12:36:56'),
(128, 24, 13, 'like', '2025-12-14 12:38:00', '2025-12-14 12:38:00'),
(129, 24, 9, 'like', '2025-12-14 12:40:06', '2025-12-14 12:40:06'),
(130, 24, 39, 'like', '2025-12-14 12:40:19', '2025-12-14 12:40:19'),
(131, 24, 34, 'like', '2025-12-14 12:40:35', '2025-12-14 12:40:35'),
(132, 24, 3, 'like', '2025-12-14 12:42:34', '2025-12-14 12:42:34'),
(133, 24, 8, 'like', '2025-12-14 12:42:44', '2025-12-14 12:42:44'),
(134, 53, 52, 'like', '2025-12-19 05:18:43', '2025-12-19 05:18:43'),
(135, 54, 51, 'like', '2025-12-19 06:17:04', '2025-12-19 06:17:04');

-- --------------------------------------------------------

--
-- Table structure for table `professional_roles`
--

CREATE TABLE `professional_roles` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `sort_order` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `professional_roles`
--

INSERT INTO `professional_roles` (`id`, `name`, `slug`, `description`, `is_active`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'Cardiac Surgeon', 'cardiac-surgeon', 'Specialist in surgical treatment of heart conditions', 1, 1, '2025-12-14 04:24:13', '2025-12-14 04:24:13'),
(3, 'Pediatric Cardiac Surgeon', 'pediatric-cardiac-surgeon', 'Specialist in pediatric heart surgery', 1, 3, '2025-12-14 04:24:13', '2025-12-14 04:24:13'),
(4, 'Cardiologist', 'cardiologist', 'Specialist in diagnosis and non-surgical treatment of heart conditions', 1, 4, '2025-12-14 04:24:13', '2025-12-14 04:24:13'),
(5, 'Interventional Cardiologist', 'interventional-cardiologist', 'Specialist in catheter-based cardiac procedures', 1, 5, '2025-12-14 04:24:13', '2025-12-14 04:24:13'),
(6, 'Electrophysiologist', 'electrophysiologist', 'Specialist in heart rhythm disorders', 1, 6, '2025-12-14 04:24:13', '2025-12-14 04:24:13'),
(7, 'Cardiac Anesthesiologist', 'cardiac-anesthesiologist', 'Specialist in anesthesia for cardiac procedures', 1, 7, '2025-12-14 04:24:13', '2025-12-14 04:24:13'),
(8, 'Cardiac Intensivist', 'cardiac-intensivist', 'Specialist in cardiac critical care medicine', 1, 8, '2025-12-14 04:24:13', '2025-12-14 04:24:13'),
(9, 'Vascular Surgeon', 'vascular-surgeon', 'Specialist in vascular and blood vessel surgery', 1, 9, '2025-12-14 04:24:13', '2025-12-14 04:24:13'),
(10, 'Critical Care Nurse (CCU/ICU)', 'critical-care-nurse', 'Specializes in cardiac intensive care', 1, 10, '2025-12-14 04:24:13', '2025-12-14 04:24:13'),
(11, 'Cardiac Scrub Nurse', 'cardiac-scrub-nurse', 'Assists in cardiac surgical procedures', 1, 11, '2025-12-14 04:24:13', '2025-12-14 04:24:13'),
(12, 'Cardiac Catheterization Lab Nurse', 'cath-lab-nurse', 'Specialist nurse in cardiac catheterization lab', 1, 12, '2025-12-14 04:24:13', '2025-12-14 04:24:13'),
(15, 'Cardiac Rehabilitation Nurse', 'cardiac-rehab-nurse', 'Specialist in cardiac rehabilitation programs', 1, 15, '2025-12-14 04:24:13', '2025-12-14 04:24:13'),
(17, 'Perfusionist', 'perfusionist', 'Operates heart-lung machines during cardiac surgery', 1, 17, '2025-12-14 04:24:13', '2025-12-14 04:24:13'),
(19, 'Echocardiography Technician', 'echo-technician', 'Performs cardiac ultrasound examinations', 1, 19, '2025-12-14 04:24:13', '2025-12-14 04:24:13'),
(25, 'CT/MRI Technologist (Cardiac)', 'ct-mri-technologist-cardiac', 'Specialist in cardiac CT and MRI imaging', 1, 25, '2025-12-14 04:24:13', '2025-12-14 04:24:13'),
(26, 'Nuclear Medicine Technologist', 'nuclear-medicine-technologist', 'Specialist in cardiac nuclear imaging', 1, 26, '2025-12-14 04:24:13', '2025-12-14 04:24:13'),
(27, 'Stress Test Technician', 'stress-test-technician', 'Performs cardiac stress testing', 1, 27, '2025-12-14 04:24:13', '2025-12-14 04:24:13'),
(28, 'Holter Monitor Technician', 'holter-monitor-technician', 'Specialist in ambulatory ECG monitoring', 1, 28, '2025-12-14 04:24:13', '2025-12-14 04:24:13'),
(29, 'Cardiac Physiotherapist', 'cardiac-physiotherapist', 'Specialist in cardiac rehabilitation and exercise therapy', 1, 29, '2025-12-14 04:24:13', '2025-12-14 04:24:13'),
(31, 'Cardiac Rehabilitation Specialist', 'cardiac-rehab-specialist', 'Coordinates cardiac rehabilitation programs', 1, 31, '2025-12-14 04:24:13', '2025-12-14 04:24:13'),
(33, 'Biomedical Engineer', 'biomedical-engineer', 'Maintains and repairs cardiac medical equipment', 1, 33, '2025-12-14 04:24:13', '2025-12-14 04:24:13'),
(36, 'Cardiac Device Specialist', 'cardiac-device-specialist', 'Specialist in pacemakers and ICDs', 1, 36, '2025-12-14 04:24:13', '2025-12-14 04:24:13'),
(37, 'Cardiac Pharmacist', 'cardiac-pharmacist', 'Specialist in cardiovascular medications', 1, 37, '2025-12-14 04:24:13', '2025-12-14 04:24:13'),
(38, 'Clinical Nutritionist (Cardiac)', 'clinical-nutritionist-cardiac', 'Specialist in cardiac nutrition management', 1, 38, '2025-12-14 04:24:13', '2025-12-14 04:24:13'),
(40, 'Healthcare Administrator', 'healthcare-administrator', 'Manages cardiac healthcare facilities', 1, 40, '2025-12-14 04:24:13', '2025-12-14 04:24:13'),
(41, 'Medical Representative', 'medical-representative', 'Represents cardiac devices and pharmaceuticals', 1, 41, '2025-12-14 04:24:13', '2025-12-14 04:24:13'),
(42, 'Research Coordinator', 'research-coordinator', 'Coordinates cardiac clinical trials', 1, 42, '2025-12-14 04:24:13', '2025-12-14 04:24:13'),
(43, 'Postgraduate Trainee Cardiac Surgery', 'postgraduate-trainee-cardiac-surgery', 'Cardiac Surgery Trainee', 1, 100, '2025-12-15 21:32:59', '2025-12-15 21:32:59');

-- --------------------------------------------------------

--
-- Table structure for table `profiles`
--

CREATE TABLE `profiles` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `display_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `designation` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `experience_years` smallint UNSIGNED DEFAULT NULL,
  `certifications_text` text COLLATE utf8mb4_unicode_ci,
  `about` longtext COLLATE utf8mb4_unicode_ci,
  `city` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `state` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country_id` bigint UNSIGNED DEFAULT NULL,
  `personal_phone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `business_phone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `linkedin_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `facebook_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `instagram_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `youtube_channel` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `intro_video_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `package_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'free',
  `is_verified` tinyint(1) NOT NULL DEFAULT '0',
  `view_count` bigint UNSIGNED NOT NULL DEFAULT '0',
  `profile_score` decimal(5,2) NOT NULL DEFAULT '0.00' COMMENT 'Profile completeness score 0-100',
  `profile_picture` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `profile_picture_thumb` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `verification_requested_at` timestamp NULL DEFAULT NULL,
  `verification_evidence` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `verification_status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'none',
  `verification_notes` text COLLATE utf8mb4_unicode_ci,
  `visibility_settings` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ;

--
-- Dumping data for table `profiles`
--

INSERT INTO `profiles` (`id`, `user_id`, `display_name`, `designation`, `experience_years`, `certifications_text`, `about`, `city`, `state`, `country_id`, `personal_phone`, `business_phone`, `linkedin_url`, `facebook_url`, `instagram_url`, `youtube_channel`, `intro_video_url`, `package_type`, `is_verified`, `view_count`, `profile_score`, `profile_picture`, `profile_picture_thumb`, `verification_requested_at`, `verification_evidence`, `verification_status`, `verification_notes`, `visibility_settings`, `created_at`, `updated_at`) VALUES
(1, 1, 'Amer Iqbal', 'Associate Professor', 30, 'FCPS', '<p data-start=\"187\" data-end=\"519\">I am a cardiac surgeon with a dedicated focus on the surgical management of <strong>coronary artery disease</strong> and other complex heart conditions. My clinical practice emphasizes evidence-based decision-making, patient safety, and achieving optimal long-term outcomes through meticulous surgical technique and comprehensive perioperative care.</p>\r\n<p data-start=\"521\" data-end=\"813\">Alongside clinical work, I have a strong interest in <strong>medical education</strong>, research, and the use of technology to improve patient understanding and healthcare delivery. I believe in clear communication with patients and families, helping them make informed decisions at every stage of treatment.</p>\r\n<p data-start=\"815\" data-end=\"994\">My goal is not only to perform successful surgery, but also to guide patients through their entire journey&mdash;from diagnosis and preparation to recovery and long-term cardiac health.</p>', 'Lahore', 'Punjab', 1, '+923004270453', '+923004270453', 'https://www.linkedin.com/in/amer-iqbal-6177441b/', 'https://www.facebook.com/amer.i.qureshi', 'https://www.instagram.com/ameriqbalqureshi66/', 'https://www.youtube.com/@mikrotronicsacademy', 'https://youtu.be/Tj1w86bw4EM?si=FNEQm6CjNijVgT6P', 'free', 1, 34, 100.00, 'profiles/main/69476b68e2960_1766288232.jpg', 'profiles/thumbs/69476b68e2960_1766288232.jpg', NULL, NULL, 'none', NULL, NULL, '2025-12-14 04:26:01', '2025-12-21 01:07:32'),
(2, 2, 'Admin User', 'Admin', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'free', 0, 2, 20.00, NULL, NULL, NULL, NULL, 'none', NULL, NULL, '2025-12-14 04:40:30', '2025-12-20 00:00:09'),
(3, 3, 'Dr. Ahmed Hassan', 'Senior Cardiac Surgeon', 15, 'FCPS', '<p>Experienced Cardiac Surgeon with 15 years of clinical experience in cardiovascular medicine.</p>', 'Karachi', 'Sindh', 1, '03004270454', '123456', NULL, NULL, NULL, NULL, NULL, 'free', 0, 4, 90.00, 'profiles/main/694619c13dea4_1766201793.jpg', 'profiles/thumbs/694619c13dea4_1766201793.jpg', NULL, NULL, 'none', NULL, NULL, '2025-12-14 05:20:17', '2025-12-19 22:36:33'),
(4, 4, 'Dr. Fatima Malik', 'Consultant Interventional Cardiologist', 12, NULL, 'Experienced Interventional Cardiologist with 12 years of clinical experience in cardiovascular medicine.', 'Lahore', NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'free', 0, 1, 60.00, NULL, NULL, NULL, NULL, 'none', NULL, NULL, '2025-12-14 05:20:17', '2025-12-16 23:06:16'),
(5, 5, 'Dr. Muhammad Raza', 'Electrophysiology Specialist', 10, NULL, 'Experienced Cardiac Electrophysiologist with 10 years of clinical experience in cardiovascular medicine.', 'Islamabad', NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'free', 0, 0, 75.00, NULL, NULL, NULL, NULL, 'none', NULL, NULL, '2025-12-14 05:20:17', '2025-12-14 05:21:25'),
(6, 6, 'Dr. Ayesha Khan', 'Pediatric Cardiac Surgeon', 8, NULL, 'Experienced Pediatric Cardiac Surgeon with 8 years of clinical experience in cardiovascular medicine.', 'Rawalpindi', NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'free', 0, 1, 60.00, NULL, NULL, NULL, NULL, 'none', NULL, NULL, '2025-12-14 05:20:18', '2025-12-19 05:50:00'),
(7, 7, 'Dr. Imran Ali', 'Senior Cardiologist', 14, NULL, 'Experienced General Cardiologist with 14 years of clinical experience in cardiovascular medicine.', 'Peshawar', NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'free', 0, 0, 91.00, NULL, NULL, NULL, NULL, 'none', NULL, NULL, '2025-12-14 05:20:18', '2025-12-14 05:21:26'),
(8, 8, 'Nurse Sarah Ahmed', 'Head Nurse - CCU', 7, NULL, 'Experienced Cardiac Nurse Specialist with 7 years of clinical experience in cardiovascular medicine.', 'Karachi', NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'free', 0, 4, 60.00, NULL, NULL, NULL, NULL, 'none', NULL, NULL, '2025-12-14 05:20:18', '2025-12-18 01:12:08'),
(9, 9, 'Dr. Zainab Qureshi', 'Consultant Radiologist', 9, NULL, 'Experienced Cardiac Imaging Specialist with 9 years of clinical experience in cardiovascular medicine.', 'Lahore', NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'free', 0, 0, 77.00, NULL, NULL, NULL, NULL, 'none', NULL, NULL, '2025-12-14 05:20:19', '2025-12-14 05:21:26'),
(10, 10, 'Dr. Rashid Mahmood', 'Senior Anesthesiologist', 11, NULL, 'Experienced Cardiac Anesthesiologist with 11 years of clinical experience in cardiovascular medicine.', 'Karachi', NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'free', 0, 4, 60.00, NULL, NULL, NULL, NULL, 'none', NULL, NULL, '2025-12-14 05:20:19', '2025-12-17 01:35:50'),
(11, 11, 'Ali Khan', 'Chief Perfusionist', 6, NULL, 'Experienced Cardiac Perfusionist with 6 years of clinical experience in cardiovascular medicine.', 'Rawalpindi', NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'free', 0, 0, 84.00, NULL, NULL, NULL, NULL, 'none', NULL, NULL, '2025-12-14 05:20:19', '2025-12-14 05:21:27'),
(12, 12, 'Dr. Mehwish Akhtar', 'Rehabilitation Physician', 5, NULL, 'Experienced Cardiac Rehabilitation Specialist with 5 years of clinical experience in cardiovascular medicine.', 'Lahore', NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'free', 0, 0, 73.00, NULL, NULL, NULL, NULL, 'none', NULL, NULL, '2025-12-14 05:20:20', '2025-12-14 05:21:27'),
(13, 13, 'Dr. Khalid Sheikh', 'Head of Cardiac Surgery', 18, NULL, 'Experienced Cardiac Surgeon with 18 years of clinical experience in cardiovascular medicine.', 'Dubai', NULL, 7, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'free', 0, 0, 79.00, NULL, NULL, NULL, NULL, 'none', NULL, NULL, '2025-12-14 05:20:20', '2025-12-14 05:21:27'),
(14, 14, 'Dr. Priya Sharma', 'Director - Interventional Cardiology', 13, NULL, 'Experienced Interventional Cardiologist with 13 years of clinical experience in cardiovascular medicine.', 'New Delhi', NULL, 2, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'free', 0, 0, 70.00, NULL, NULL, NULL, NULL, 'none', NULL, NULL, '2025-12-14 05:20:20', '2025-12-14 05:21:28'),
(15, 15, 'Amir Hussain', 'Senior Physiotherapist', 4, NULL, 'Experienced Cardiac Physiotherapist with 4 years of clinical experience in cardiovascular medicine.', 'Karachi', NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'free', 0, 0, 79.00, NULL, NULL, NULL, NULL, 'none', NULL, NULL, '2025-12-14 05:20:20', '2025-12-14 05:21:28'),
(16, 16, 'Dr. Sana Rehman', 'Lead Echo Technician', 6, NULL, 'Experienced Echocardiography Technician with 6 years of clinical experience in cardiovascular medicine.', 'Islamabad', NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'free', 0, 0, 66.00, NULL, NULL, NULL, NULL, 'none', NULL, NULL, '2025-12-14 05:20:21', '2025-12-14 05:21:28'),
(17, 17, 'Muhammad Farooq', 'Senior Biomedical Engineer', 8, NULL, 'Experienced Biomedical Engineer with 8 years of clinical experience in cardiovascular medicine.', 'Faisalabad', NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'free', 0, 0, 91.00, NULL, NULL, NULL, NULL, 'none', NULL, NULL, '2025-12-14 05:20:21', '2025-12-14 05:21:29'),
(18, 18, 'Dr. Nadia Aziz', 'Consultant Nuclear Medicine', 10, NULL, 'Experienced Nuclear Cardiologist with 10 years of clinical experience in cardiovascular medicine.', 'Lahore', NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'free', 0, 1, 60.00, NULL, NULL, NULL, NULL, 'none', NULL, NULL, '2025-12-14 05:20:21', '2025-12-16 23:00:03'),
(19, 19, 'Dr. Tariq Jameel', 'Director - Heart Failure Program', 16, NULL, 'Experienced Heart Failure Specialist with 16 years of clinical experience in cardiovascular medicine.', 'Karachi', NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'free', 0, 0, 87.00, NULL, NULL, NULL, NULL, 'none', NULL, NULL, '2025-12-14 05:20:22', '2025-12-14 05:21:29'),
(20, 20, 'Nurse Hina Abbas', 'Cath Lab Coordinator', 5, NULL, 'Experienced Cardiac Cath Lab Nurse with 5 years of clinical experience in cardiovascular medicine.', 'Lahore', NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'free', 0, 0, 89.00, NULL, NULL, NULL, NULL, 'none', NULL, NULL, '2025-12-14 05:20:22', '2025-12-14 05:21:29'),
(21, 21, 'Dr. Salman Khan', 'Preventive Cardiology Consultant', 9, NULL, 'Experienced Preventive Cardiologist with 9 years of clinical experience in cardiovascular medicine.', 'Riyadh', NULL, 8, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'free', 0, 0, 89.00, NULL, NULL, NULL, NULL, 'none', NULL, NULL, '2025-12-14 05:20:22', '2025-12-14 05:21:30'),
(22, 22, 'Dr. Maria Ali', 'PG Trainee', 2, 'MBBS', NULL, 'Islamabad', NULL, 1, '0333123456', NULL, NULL, NULL, NULL, NULL, NULL, 'free', 0, 1, 75.00, 'profiles/main/69461989b7091_1766201737.jpg', 'profiles/thumbs/69461989b7091_1766201737.jpg', NULL, NULL, 'none', NULL, NULL, '2025-12-14 05:20:22', '2025-12-19 22:35:37'),
(23, 24, 'Imran Khan', 'Consultant Cardiac Surgery', 10, 'European Board Fellow\r\nFACS', '<p>Adult cardiac surgeon&nbsp;</p>', 'Al Khobar', NULL, 8, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'free', 1, 13, 80.00, 'profiles/main/69460e272a220_1766198823.jpg', 'profiles/thumbs/69460e272a220_1766198823.jpg', NULL, NULL, 'none', NULL, NULL, '2025-12-14 12:28:38', '2025-12-20 00:19:28'),
(24, 25, 'Syed Raffay Ali Gilani', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'free', 1, 3, 25.00, NULL, NULL, '2025-12-15 10:19:25', 'profiles/evidence/sW5HWVBax7nJUViJ598qquvk94WTXQ0cB6M4DJeo.jpg', 'approved', NULL, NULL, '2025-12-15 10:07:51', '2025-12-19 23:59:50'),
(25, 26, 'Munir Hussain', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'free', 1, 1, 25.00, NULL, NULL, NULL, NULL, 'none', NULL, NULL, '2025-12-15 10:11:47', '2025-12-15 20:16:45'),
(26, 27, 'Sajid khan', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'free', 1, 4, 25.00, NULL, NULL, NULL, NULL, 'none', NULL, NULL, '2025-12-15 10:13:34', '2025-12-16 23:06:48'),
(27, 28, 'Faisal Rana', 'Senior Medical Officer', 18, 'D.A', NULL, 'Lahore', 'Punjab', 1, '+923006821855', NULL, NULL, NULL, NULL, NULL, NULL, 'free', 1, 2, 65.00, NULL, NULL, NULL, NULL, 'none', NULL, NULL, '2025-12-15 10:31:36', '2025-12-16 08:13:13'),
(28, 29, 'Zara Shirazi', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'free', 1, 6, 25.00, NULL, NULL, '2025-12-15 12:26:15', 'profiles/evidence/nuCHcgSLZCztK3wB6h78QBk4jGfDNl04Csf6m94M.pdf', 'approved', NULL, NULL, '2025-12-15 12:21:34', '2025-12-20 02:23:22'),
(29, 30, 'ADNAN ALI KHAHRO', 'Assistant Professor', 5, NULL, NULL, 'Karachi', 'Sindh', 1, NULL, NULL, 'https://www.linkedin.com/in/adnan-khahro-380989135', NULL, NULL, NULL, NULL, 'free', 1, 6, 72.50, 'profiles/main/6946194ba1b34_1766201675.jpg', 'profiles/thumbs/6946194ba1b34_1766201675.jpg', NULL, NULL, 'none', NULL, NULL, '2025-12-15 12:30:27', '2025-12-19 22:34:35'),
(30, 31, 'Muhammad Qaiser Aziz Khan', NULL, 10, 'Masters in cardiac surgery', NULL, 'Karachi', 'Sindh', 1, '+923009247229', '+923009247229', NULL, NULL, NULL, NULL, NULL, 'free', 1, 1, 70.00, NULL, NULL, '2025-12-15 13:37:51', 'profiles/evidence/Il1ZKfosZ5rEsUk43OtmSemWGUPoluRc7qrtSctF.jpg', 'approved', NULL, NULL, '2025-12-15 13:19:31', '2025-12-16 08:12:51'),
(31, 32, 'Farial javed', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'free', 1, 1, 25.00, NULL, NULL, NULL, NULL, 'none', NULL, NULL, '2025-12-15 13:49:49', '2025-12-16 08:13:08'),
(32, 33, 'Ahsan Arif', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'free', 0, 0, 0.00, NULL, NULL, NULL, NULL, 'none', NULL, NULL, '2025-12-15 22:04:46', '2025-12-15 22:04:46'),
(33, 34, 'Muneeb Amer', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'free', 1, 2, 25.00, NULL, NULL, '2025-12-21 01:15:01', 'profiles/evidence/Zc3U1wAxvx9yBARRUgcQdyzP4bFy1eVvMzyyZF3U.jpg', 'approved', NULL, NULL, '2025-12-16 07:26:57', '2025-12-21 01:19:18'),
(34, 35, 'Saqib Muhammad Anwar', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'free', 1, 1, 25.00, NULL, NULL, NULL, NULL, 'none', NULL, NULL, '2025-12-16 07:50:35', '2025-12-19 09:46:08'),
(35, 36, 'Dr Riaz ul Haq', 'Assistant Professor, SMBZAN Institute of Cardiology Quetta', 3, NULL, NULL, 'Quetta', 'Balochistan', 1, '+923338395750', NULL, NULL, NULL, NULL, NULL, NULL, 'free', 1, 5, 70.00, NULL, NULL, NULL, NULL, 'none', NULL, NULL, '2025-12-16 23:37:31', '2025-12-20 02:22:21'),
(36, 37, 'Mahwish Mahboob bhutta', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'free', 1, 3, 25.00, NULL, NULL, NULL, NULL, 'none', NULL, NULL, '2025-12-16 23:42:20', '2025-12-18 15:43:16'),
(37, 38, 'Mukhdoom BahrAli', 'Assistant Professor', 2, 'MBBS, MS Cardiac Surgery', NULL, 'Lahore', 'Punjab', 1, '923332512020', '923003373328', 'https://www.linkedin.com/in/mukhdoom-baharali-consultant-heart-surgeon/', 'https://www.facebook.com/SurgicomedOfficial/', NULL, 'https://www.youtube.com/@ConsultantHeartSurgeon', NULL, 'free', 1, 15, 97.50, 'profiles/main/69462c3a2ff80_1766206522.jpg', 'profiles/thumbs/69462c3a2ff80_1766206522.jpg', NULL, NULL, 'none', NULL, NULL, '2025-12-17 00:51:04', '2025-12-21 01:18:24'),
(38, 39, 'Dr Muhammad Yaseen', 'Consultant', 3, 'Fcps', NULL, 'Lahore', 'Punjab', 1, '+923328585339', '+923328585339', NULL, NULL, NULL, NULL, NULL, 'free', 1, 6, 75.00, 'profiles/originals/ReSPCbDFNXat3u4zylZt5ReAu8QSKspnXfsUhCWU.jpg', 'profiles/originals/ReSPCbDFNXat3u4zylZt5ReAu8QSKspnXfsUhCWU.jpg', NULL, NULL, 'none', NULL, NULL, '2025-12-17 01:11:48', '2025-12-20 02:21:30'),
(39, 40, 'Benazeer Mikrani', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'free', 1, 6, 25.00, NULL, NULL, NULL, NULL, 'none', NULL, NULL, '2025-12-17 04:43:55', '2025-12-18 15:43:14'),
(40, 41, 'Dr Muhammad Hamid Chaudhary', 'Senior Registrar', 5, 'Certificate Course in Medical Editing \r\nCertificate in health professions eduction', NULL, 'multan Pakistan', '--- Choose a State ---', 1, '+923346103019', NULL, NULL, NULL, NULL, NULL, NULL, 'free', 1, 5, 85.00, 'profiles/originals/xwFnJIkXzYkyCz1N8DQQoe4jZQi4i2w48NGdnjHM.jpg', 'profiles/originals/xwFnJIkXzYkyCz1N8DQQoe4jZQi4i2w48NGdnjHM.jpg', NULL, NULL, 'none', NULL, NULL, '2025-12-17 08:17:53', '2025-12-19 11:58:06'),
(41, 42, 'Noor Ullah', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'free', 1, 2, 25.00, NULL, NULL, NULL, NULL, 'none', NULL, NULL, '2025-12-17 08:21:31', '2025-12-18 15:43:24'),
(42, 43, 'Muhammad Hussnain Raza', 'Senior Registrar', 7, 'MBBS, MS Cardiac Surgery \r\nCHPE(LUMS)', NULL, 'Wazirabad', 'Punjab', 1, '+923466286088', '00923436036048', NULL, NULL, NULL, NULL, NULL, 'free', 1, 1, 80.00, NULL, NULL, NULL, NULL, 'none', NULL, NULL, '2025-12-17 08:30:36', '2025-12-20 05:53:57'),
(43, 44, 'AYELA QAMAR', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'free', 1, 1, 15.00, NULL, NULL, NULL, NULL, 'none', NULL, NULL, '2025-12-17 08:46:02', '2025-12-18 20:30:34'),
(44, 45, 'AKHLAQ HUSSAIN', NULL, NULL, NULL, NULL, NULL, 'Punjab', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'free', 1, 0, 25.00, NULL, NULL, NULL, NULL, 'none', NULL, NULL, '2025-12-17 08:48:02', '2025-12-18 20:30:04'),
(45, 46, 'Dr Syed Danish Hasan Zaidi', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'free', 1, 1, 25.00, NULL, NULL, NULL, NULL, 'none', NULL, NULL, '2025-12-17 08:51:21', '2025-12-18 23:00:00'),
(46, 47, 'Dr.Asadullah Khan', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'free', 1, 1, 25.00, NULL, NULL, NULL, NULL, 'none', NULL, NULL, '2025-12-17 10:04:20', '2025-12-18 22:59:54'),
(47, 48, 'Nasar Ayub', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'free', 1, 0, 0.00, NULL, NULL, NULL, NULL, 'none', NULL, NULL, '2025-12-17 11:56:28', '2025-12-18 20:28:48'),
(48, 49, 'Asjed Sanaullah', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'free', 1, 0, 0.00, NULL, NULL, NULL, NULL, 'none', NULL, NULL, '2025-12-17 19:14:04', '2025-12-18 20:28:02'),
(49, 50, 'Dr Aqeel Ahmad', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'free', 1, 0, 0.00, NULL, NULL, NULL, NULL, 'none', NULL, NULL, '2025-12-18 22:23:42', '2025-12-18 23:53:05'),
(50, 51, 'Dr. Siham Qureshi', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'free', 1, 0, 0.00, NULL, NULL, NULL, NULL, 'none', NULL, NULL, '2025-12-18 22:57:44', '2025-12-18 23:52:44'),
(51, 52, 'Dr. Faysal Shehzad Roomi', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'free', 1, 1, 25.00, NULL, NULL, NULL, NULL, 'none', NULL, NULL, '2025-12-19 03:16:21', '2025-12-20 00:16:57'),
(52, 53, 'Dr Atif mahmood', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'free', 1, 0, 0.00, NULL, NULL, NULL, NULL, 'none', NULL, NULL, '2025-12-19 05:09:35', '2025-12-19 09:11:19'),
(53, 54, 'Dr Rashid Ali Malik', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'free', 1, 0, 0.00, NULL, NULL, NULL, NULL, 'none', NULL, NULL, '2025-12-19 06:13:04', '2025-12-19 09:11:37'),
(54, 55, 'Dr. Muhammad Amer Naseem', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'free', 1, 0, 0.00, NULL, NULL, NULL, NULL, 'none', NULL, NULL, '2025-12-19 06:49:25', '2025-12-19 09:11:55'),
(55, 56, 'Dr. Muhammad Anas Tahir', 'Post Trainee FCPS', 1, 'MBBS, FCPS Cardiac Surgery', NULL, 'Lahore', 'Punjab', 1, '03326100092', NULL, NULL, 'https://www.facebook.com/SurgicomedOfficial/', NULL, NULL, NULL, 'free', 1, 8, 87.50, 'profiles/main/694653813b968_1766216577.jpg', 'profiles/thumbs/694653813b968_1766216577.jpg', '2025-12-20 01:02:50', 'profiles/evidence/lmg1XjgUihK97TAiSgV33m6SIzU1HjrdocuLaTXg.jpg', 'approved', NULL, NULL, '2025-12-20 00:18:26', '2025-12-21 03:00:44'),
(57, 58, 'Muhammad Haseeb Mumtaz', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'free', 1, 2, 25.00, NULL, NULL, NULL, NULL, 'none', NULL, NULL, '2025-12-20 00:51:07', '2025-12-21 03:00:59'),
(58, 59, 'Waseem Abbas', 'Post Training MS Cardiac Surgery', 1, 'MBBS, MS Cardiac Surgery', NULL, 'Lahore', 'Punjab', 1, '923001285890', '923427918461', NULL, NULL, NULL, NULL, NULL, 'free', 1, 6, 85.00, 'profiles/main/69463d859cd0a_1766210949.jpg', 'profiles/thumbs/69463d859cd0a_1766210949.jpg', '2025-12-20 01:05:23', 'profiles/evidence/vTEuUyeIhlkA8PjX7dZDxLiRLqjVxHpiSKTxBBHP.jpg', 'approved', NULL, NULL, '2025-12-20 01:02:00', '2025-12-21 03:00:59'),
(59, 60, 'yumna zaheer', 'post trainee MS cardiac surgery', 2, 'mbbs', NULL, 'lahore', 'punjab', 1, '+923361402126', NULL, NULL, NULL, NULL, NULL, NULL, 'free', 1, 3, 75.00, NULL, NULL, '2025-12-20 02:28:18', 'profiles/evidence/NIAW9EgX3YjdYaXJoyXA0gQ9PNCL4BH8MInejS8x.jpg', 'approved', NULL, NULL, '2025-12-20 02:10:11', '2025-12-21 03:00:51'),
(60, 61, 'Dr Waqas Hussain', 'Dr', 4, 'MBBS. FCPS Training Completed', NULL, 'Lahore', 'Punjab', 1, '+923334283698', NULL, NULL, NULL, NULL, NULL, NULL, 'free', 1, 3, 85.00, 'profiles/main/694667d9d7d07_1766221785.jpg', 'profiles/thumbs/694667d9d7d07_1766221785.jpg', NULL, NULL, 'none', NULL, NULL, '2025-12-20 04:00:37', '2025-12-21 03:00:58'),
(61, 62, 'Dr. Saira Gull', 'Associate Professor', 20, 'MS (Cardiac Surgery)', NULL, 'Lahore', 'Punjab', 1, '+923004350686', NULL, NULL, NULL, NULL, NULL, NULL, 'free', 1, 3, 90.00, 'profiles/main/6947714f99f33_1766289743.jpg', 'profiles/thumbs/6947714f99f33_1766289743.jpg', NULL, NULL, 'none', NULL, NULL, '2025-12-20 22:55:28', '2025-12-21 03:00:34'),
(62, 63, 'Prof.Dr. Muzaffar Ali Zahidi', 'Professor', 25, 'MBBS, FCPS (Medicine), FCPS (Cardiology)\r\nFACC(USA),FSCAI(USA),CMT (UHS)', '<p class=\"MsoNormal\" style=\"line-height: 115%;\"><strong style=\"mso-bidi-font-weight: normal;\"><u><span lang=\"EN-GB\" style=\"font-size: 11.0pt; line-height: 115%; font-family: \'Arial\',sans-serif;\">CURRENT POSITION:</span></u></strong></p>\r\n<ul>\r\n<li class=\"MsoListParagraphCxSpFirst\" style=\"text-indent: -0.25in;\"><!-- [if !supportLists]--><span style=\"font-family: Wingdings; mso-fareast-font-family: Wingdings; mso-bidi-font-family: Wingdings;\"><span style=\"mso-list: Ignore;\">&Oslash;<span style=\"font: 7.0pt \'Times New Roman\';\">&nbsp; </span></span></span><!--[endif]--><span style=\"font-family: \'Arial\',sans-serif;\">HOD Imaging department ,Cardiology Unit-II &amp; Professor of Cardiology and Senior Consultant Interventional Cardiologist at Punjab Institute of Cardiology, Lahore, Pakistan.</span></li>\r\n<li class=\"MsoListParagraphCxSpMiddle\" style=\"text-indent: -0.25in;\"><!-- [if !supportLists]--><span style=\"font-family: Wingdings; mso-fareast-font-family: Wingdings; mso-bidi-font-family: Wingdings;\"><span style=\"mso-list: Ignore;\">&Oslash;<span style=\"font: 7.0pt \'Times New Roman\';\">&nbsp; </span></span></span><!--[endif]--><span style=\"font-family: \'Arial\',sans-serif;\">More than 22 years of experience in clinical and intervention cardiology</span></li>\r\n<li class=\"MsoListParagraphCxSpMiddle\" style=\"text-indent: -0.25in;\"><!-- [if !supportLists]--><span style=\"font-family: Wingdings; mso-fareast-font-family: Wingdings; mso-bidi-font-family: Wingdings;\"><span style=\"mso-list: Ignore;\">&Oslash;<span style=\"font: 7.0pt \'Times New Roman\';\">&nbsp; </span></span></span><!--[endif]--><span style=\"font-family: \'Arial\',sans-serif;\">Ex. Dean of Interventional Cardiology PIC, Lahore </span></li>\r\n<li class=\"MsoListParagraphCxSpMiddle\" style=\"text-indent: -0.25in;\"><!-- [if !supportLists]--><span style=\"font-family: Wingdings; mso-fareast-font-family: Wingdings; mso-bidi-font-family: Wingdings;\"><span style=\"mso-list: Ignore;\">&Oslash;<span style=\"font: 7.0pt \'Times New Roman\';\">&nbsp; </span></span></span><!--[endif]--><span style=\"font-family: \'Arial\',sans-serif;\"><span style=\"mso-spacerun: yes;\">&nbsp;</span>Director of CME Scientific Programme</span></li>\r\n<li class=\"MsoListParagraphCxSpMiddle\" style=\"text-indent: -0.25in;\"><!-- [if !supportLists]--><span style=\"font-family: Wingdings; mso-fareast-font-family: Wingdings; mso-bidi-font-family: Wingdings;\"><span style=\"mso-list: Ignore;\">&Oslash;<span style=\"font: 7.0pt \'Times New Roman\';\">&nbsp; </span></span></span><!--[endif]--><span style=\"font-family: \'Arial\',sans-serif;\">Ex Director CROP Registry Allama Iqbal Medical College / Jinnah Hospital, Lahore.</span></li>\r\n<li class=\"MsoListParagraphCxSpMiddle\" style=\"text-indent: -0.25in;\"><!-- [if !supportLists]--><span style=\"font-family: Wingdings; mso-fareast-font-family: Wingdings; mso-bidi-font-family: Wingdings;\"><span style=\"mso-list: Ignore;\">&Oslash;<span style=\"font: 7.0pt \'Times New Roman\';\">&nbsp; </span></span></span><!--[endif]--><span style=\"font-family: \'Arial\',sans-serif;\">Ex Coordinator CROP Registry of Punjab Province.</span></li>\r\n<li class=\"MsoListParagraphCxSpMiddle\" style=\"text-indent: -0.25in;\"><!-- [if !supportLists]--><span style=\"font-family: Wingdings; mso-fareast-font-family: Wingdings; mso-bidi-font-family: Wingdings;\"><span style=\"mso-list: Ignore;\">&Oslash;<span style=\"font: 7.0pt \'Times New Roman\';\">&nbsp; </span></span></span><!--[endif]--><span style=\"font-family: \'Arial\',sans-serif;\">Examiner &amp; Supervisor of College of Physician and Surgeon (CPSP) Pakistan for Fellowship in FCPS Cardiology and FCPS (Interventional Cardiology).</span></li>\r\n<li class=\"MsoListParagraphCxSpLast\" style=\"text-indent: -0.25in;\"><!-- [if !supportLists]--><span style=\"font-family: Wingdings; mso-fareast-font-family: Wingdings; mso-bidi-font-family: Wingdings;\"><span style=\"mso-list: Ignore;\">&Oslash;<span style=\"font: 7.0pt \'Times New Roman\';\">&nbsp; </span></span></span><!--[endif]--><span style=\"font-family: \'Arial\',sans-serif;\">Examiner /Supervisor MD Cardiology</span></li>\r\n</ul>\r\n<p class=\"MsoNormal\" style=\"text-align: justify; line-height: 115%; mso-outline-level: 1;\"><strong style=\"mso-bidi-font-weight: normal;\"><u><span lang=\"EN-GB\" style=\"font-size: 11.0pt; line-height: 115%; font-family: \'Arial\',sans-serif;\">SUMMARY OF CAREER ACHIEVEMENTS</span></u></strong></p>\r\n<p class=\"MsoNormal\" style=\"text-align: justify; line-height: 115%; mso-outline-level: 1;\"><strong style=\"mso-bidi-font-weight: normal;\"><u><span lang=\"EN-GB\" style=\"font-size: 11.0pt; line-height: 115%; font-family: \'Arial\',sans-serif;\"><span style=\"text-decoration: none;\">&nbsp;</span></span></u></strong></p>\r\n<p class=\"MsoListParagraphCxSpFirst\" style=\"margin-bottom: 0in; mso-add-space: auto; text-align: justify; text-indent: -.25in; mso-list: l1 level1 lfo2;\"><!-- [if !supportLists]--><span style=\"font-family: Symbol; mso-fareast-font-family: Symbol; mso-bidi-font-family: Symbol;\"><span style=\"mso-list: Ignore;\">&middot;<span style=\"font: 7.0pt \'Times New Roman\';\">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></span></span><!--[endif]--><span style=\"font-family: \'Arial\',sans-serif;\">Perform complex coronary interventions including CTO&rsquo;s, left main stems, bifurcations and primary PCI&rsquo;s, utilizing technologies like FFR,IFR, IVUS, rotablation </span></p>\r\n<p class=\"MsoListParagraphCxSpMiddle\" style=\"margin-bottom: 0in; mso-add-space: auto; text-align: justify; text-indent: -.25in; mso-list: l1 level1 lfo2;\"><!-- [if !supportLists]--><span style=\"font-family: Symbol; mso-fareast-font-family: Symbol; mso-bidi-font-family: Symbol;\"><span style=\"mso-list: Ignore;\">&middot;<span style=\"font: 7.0pt \'Times New Roman\';\">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></span></span><!--[endif]--><span style=\"font-family: \'Arial\',sans-serif;\">Perform peripheral interventions like renal, carotids, PTMC and Peripheral</span></p>\r\n<p class=\"MsoListParagraphCxSpMiddle\" style=\"margin-bottom: 0in; mso-add-space: auto; text-align: justify; text-indent: -.25in; mso-list: l1 level1 lfo2;\"><!-- [if !supportLists]--><span style=\"font-family: Symbol; mso-fareast-font-family: Symbol; mso-bidi-font-family: Symbol;\"><span style=\"mso-list: Ignore;\">&middot;<span style=\"font: 7.0pt \'Times New Roman\';\">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></span></span><!--[endif]--><span style=\"font-family: \'Arial\',sans-serif;\">Gained experience in structural heart interventions like TAVI, MitraClip, LAAO, Impella, OCT</span></p>\r\n<p class=\"MsoListParagraphCxSpMiddle\" style=\"margin-bottom: 0in; mso-add-space: auto; text-indent: -.25in; mso-list: l1 level1 lfo2;\"><!-- [if !supportLists]--><span style=\"font-family: Symbol; mso-fareast-font-family: Symbol; mso-bidi-font-family: Symbol;\"><span style=\"mso-list: Ignore;\">&middot;<span style=\"font: 7.0pt \'Times New Roman\';\">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></span></span><!--[endif]--><span style=\"font-family: \'Arial\',sans-serif;\">Over 20 research publications in the field of interventional cardiology. </span></p>\r\n<p class=\"MsoListParagraphCxSpMiddle\" style=\"margin-bottom: 0in; mso-add-space: auto; text-indent: -.25in; mso-list: l1 level1 lfo2;\"><!-- [if !supportLists]--><span style=\"font-family: Symbol; mso-fareast-font-family: Symbol; mso-bidi-font-family: Symbol;\"><span style=\"mso-list: Ignore;\">&middot;<span style=\"font: 7.0pt \'Times New Roman\';\">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></span></span><!--[endif]--><span style=\"font-family: \'Arial\',sans-serif;\">Presented at interventional forums in USA, France, Singapore and Dubai.</span></p>\r\n<p class=\"MsoListParagraphCxSpMiddle\" style=\"margin-bottom: 0in; mso-add-space: auto; text-indent: -.25in; mso-list: l1 level1 lfo2;\"><!-- [if !supportLists]--><span style=\"font-family: Symbol; mso-fareast-font-family: Symbol; mso-bidi-font-family: Symbol;\"><span style=\"mso-list: Ignore;\">&middot;<span style=\"font: 7.0pt \'Times New Roman\';\">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></span></span><!--[endif]--><span style=\"font-family: \'Arial\',sans-serif;\">Ex Coordinator CROP Registry Punjab Province,Pakistan</span></p>\r\n<p class=\"MsoListParagraphCxSpLast\" style=\"margin-bottom: 0in; mso-add-space: auto; text-indent: -.25in; mso-list: l1 level1 lfo2;\"><!-- [if !supportLists]--><span style=\"font-family: Symbol; mso-fareast-font-family: Symbol; mso-bidi-font-family: Symbol;\"><span style=\"mso-list: Ignore;\">&middot;<span style=\"font: 7.0pt \'Times New Roman\';\">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></span></span><!--[endif]--><span style=\"font-family: \'Arial\',sans-serif;\">Fellowship in Medicine &amp; Cardiology, CPSP</span></p>', 'Lahore', NULL, 1, '+92 300 435 8267', '+92 334 300 7343', NULL, NULL, NULL, NULL, NULL, 'free', 1, 5, 95.00, 'profiles/main/69478c38425a4_1766296632.jpg', 'profiles/thumbs/69478c38425a4_1766296632.jpg', NULL, NULL, 'none', NULL, NULL, '2025-12-21 00:46:28', '2025-12-21 03:01:00'),
(64, 65, 'Muhammad Amer Iqbal Qureshi', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'free', 0, 0, 0.00, NULL, NULL, NULL, NULL, 'none', NULL, NULL, '2025-12-21 08:51:51', '2025-12-21 08:51:51');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'web', '2025-12-14 04:17:49', '2025-12-14 04:17:49'),
(2, 'user', 'web', '2025-12-14 04:17:49', '2025-12-14 04:17:49');

-- --------------------------------------------------------

--
-- Table structure for table `role_has_permissions`
--

CREATE TABLE `role_has_permissions` (
  `permission_id` bigint UNSIGNED NOT NULL,
  `role_id` bigint UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `role_has_permissions`
--

INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES
(1, 1),
(2, 1),
(3, 1),
(4, 1),
(5, 1),
(6, 1),
(7, 1),
(8, 1),
(9, 1),
(10, 1),
(11, 1),
(12, 1),
(13, 1),
(14, 1),
(15, 1),
(16, 1),
(17, 1),
(18, 1),
(19, 1),
(20, 1),
(10, 2),
(12, 2),
(14, 2),
(15, 2),
(16, 2),
(17, 2),
(18, 2),
(19, 2),
(20, 2);

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `sort_order` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `name`, `slug`, `description`, `is_active`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'Cardiac Surgery Services', 'cardiac-surgery-services', 'Open heart surgery, valve surgery, CABG, bypass procedures', 1, 1, '2025-12-14 04:55:16', '2025-12-14 04:55:16'),
(2, 'Interventional Cardiology', 'interventional-cardiology', 'Angiography, angioplasty, stenting, TAVR, structural heart procedures', 1, 2, '2025-12-14 04:55:16', '2025-12-14 04:55:16'),
(3, 'Electrophysiology & Pacing', 'electrophysiology-pacing', 'Pacemaker/ICD implantation, ablation procedures, arrhythmia management', 1, 3, '2025-12-14 04:55:16', '2025-12-14 04:55:16'),
(4, 'Coronary Care Unit (CCU)', 'coronary-care-unit', 'Intensive cardiac monitoring and critical care', 1, 4, '2025-12-14 04:55:16', '2025-12-14 04:55:16'),
(5, 'Emergency Cardiac Services', 'emergency-cardiac-services', '24/7 emergency care, heart attack management, acute care', 1, 5, '2025-12-14 04:55:16', '2025-12-14 04:55:16'),
(7, 'Echocardiography', 'echocardiography', '2D/3D echo, stress echo, TEE services', 1, 7, '2025-12-14 04:55:16', '2025-12-14 04:55:16'),
(9, 'Cardiac Stress Testing', 'cardiac-stress-testing', 'Exercise stress test, treadmill test, pharmacological stress test', 1, 9, '2025-12-14 04:55:16', '2025-12-14 04:55:16'),
(10, 'Holter & Ambulatory Monitoring', 'holter-ambulatory-monitoring', '24-48 hour monitoring, event recording, BP monitoring', 1, 10, '2025-12-14 04:55:16', '2025-12-14 04:55:16'),
(11, 'Cardiac Catheterization Lab', 'cardiac-catheterization-lab', 'Diagnostic catheterization, coronary angiography', 1, 11, '2025-12-14 04:55:16', '2025-12-14 04:55:16'),
(12, 'Cardiac Laboratory Services', 'cardiac-laboratory-services', 'Cardiac enzymes, lipid profiles, biomarker testing', 1, 12, '2025-12-14 04:55:16', '2025-12-14 04:55:16'),
(13, 'Cardiac Rehabilitation', 'cardiac-rehabilitation', 'Exercise programs, lifestyle modification, post-surgery rehabilitation', 1, 13, '2025-12-14 04:55:16', '2025-12-14 04:55:16'),
(14, 'Physiotherapy Services', 'physiotherapy-services', 'Cardiovascular physiotherapy, respiratory therapy', 1, 14, '2025-12-14 04:55:16', '2025-12-14 04:55:16'),
(15, 'Preventive Cardiology', 'preventive-cardiology', 'Risk assessment, screening, health education', 1, 15, '2025-12-14 04:55:16', '2025-12-14 04:55:16'),
(16, 'Heart Failure Management', 'heart-failure-management', 'Outpatient heart failure clinic, chronic care', 1, 16, '2025-12-14 04:55:16', '2025-12-14 04:55:16'),
(17, 'Hypertension & Lipid Clinic', 'hypertension-lipid-clinic', 'Blood pressure management, cholesterol treatment', 1, 17, '2025-12-14 04:55:16', '2025-12-14 04:55:16'),
(18, 'Biomedical Equipment Services', 'biomedical-equipment-services', 'Equipment maintenance, repair, calibration', 1, 18, '2025-12-14 04:55:16', '2025-12-14 04:55:16'),
(19, 'Medical Equipment & Devices', 'medical-equipment-devices', 'Sales and distribution of cardiac equipment', 1, 19, '2025-12-14 04:55:16', '2025-12-14 04:55:16'),
(20, 'Home Healthcare Services', 'home-healthcare-services', 'Home monitoring, telecardiology, sample collection', 1, 20, '2025-12-14 04:55:16', '2025-12-14 04:55:16'),
(21, 'CT Angiography Scan', 'ct-angiography-scan', 'CT Scan of Heart', 1, 10, '2025-12-15 13:06:13', '2025-12-15 13:06:13'),
(22, 'Cardiac MRI', 'cardiac-mri', 'MRI of heart', 1, 10, '2025-12-15 13:06:35', '2025-12-15 13:06:35');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('2AymVJsNLWaLK7EdK5soGn0rlJyKNnPIyBtnJYX2', NULL, '65.21.166.30', 'Python/3.11 aiohttp/3.9.2', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiOFdpdlM4ZlpJcnF3OHlVdkI0QktWOVA0ZmdYV0hUejFpc0k4YWxyMyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjU6Imh0dHBzOi8vY2FyZGlvZGIubWlrcm8ucGsiO3M6NToicm91dGUiO047fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1766322867),
('64Q1l0IO6qaRwtetZ8KshXWiCUamIina159B81dG', NULL, '65.21.166.30', 'Python/3.11 aiohttp/3.9.2', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiOTJQdjFCeHBIWDNsQWxwSGpYeVFrVFFONXJaWE5zNjZNYmZTUk5VZCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjU6Imh0dHBzOi8vY2FyZGlvZGIubWlrcm8ucGsiO3M6NToicm91dGUiO047fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1766321050),
('aKo6HerwUfRHHzifI8dHcPYXdH3JEH07AOqwzbKF', NULL, '104.164.173.75', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/116.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoieFNOYTZmd3pJZ1dOQ3V6U2ZxZ0JBYnEyR21xYXMzQ2x5TVFOSmhFUiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjU6Imh0dHBzOi8vY2FyZGlvZGIubWlrcm8ucGsiO3M6NToicm91dGUiO047fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1766322713),
('bA5jQdtkRCJfAmgHZ1EauEPPH5nWiE45eNif3ZWL', NULL, '69.63.184.18', 'facebookexternalhit/1.1 (+http://www.facebook.com/externalhit_uatext.php)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiSm1EUlIwS2hwbU5vSm53WGVpdVhBR0RPclNDcjRIMmNEWk5OTmZUdSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjU6Imh0dHBzOi8vY2FyZGlvZGIubWlrcm8ucGsiO3M6NToicm91dGUiO047fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1766320302),
('Ibx2TPuO00kvjsMzMcn1B5Bz4WReTYMmujVxmbkW', NULL, '101.53.234.21', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiTEFwZXJPOXZMY1JLRWZKeHkwYW42SDB2cnFEQzdxWjZxZzdEZWFBbiI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjU6Imh0dHBzOi8vY2FyZGlvZGIubWlrcm8ucGsiO3M6NToicm91dGUiO047fX0=', 1766325680),
('JcJTiTgtJ92MxTkZf2jDVE4XXI13SEpi3DVqbI74', NULL, '154.28.229.201', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/117.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoieTNZSXZDWmhDdzkxdDNabmd1N0JQQ3JjN0VrRzh3aFY1cG5WTUZQbyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjU6Imh0dHBzOi8vY2FyZGlvZGIubWlrcm8ucGsiO3M6NToicm91dGUiO047fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1766319944),
('k5MbDVI71Hyz0Ci5FS3foQVsg6LE4o4OxnU70EU3', NULL, '34.221.21.250', 'Mozilla/5.0 (X11; Linux i686; rv:124.0) Gecko/20100101 Firefox/124.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiWEtrZHJ4bVg5Qm5nRkYxT09KdnFYM2hZWktxcFdWQnM1MnBkMXE5QyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjk6Imh0dHBzOi8vd3d3LmNhcmRpb2RiLm1pa3JvLnBrIjtzOjU6InJvdXRlIjtOO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1766322006),
('mOBqFHO1gkaWQsw7x4dDG02nDhqXT7sfB0n7ZAC9', NULL, '103.4.251.169', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/117.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiQzM5TlNEQ1U2SUM4UmZvb1pvRXRRbHZXQzhOcnUzajZHcXpaQ1FBSSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjU6Imh0dHBzOi8vY2FyZGlvZGIubWlrcm8ucGsiO3M6NToicm91dGUiO047fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1766319955),
('mpCBT7T2QbElIYCo6bQdgLeJasxEKGUIr0qq9J6O', NULL, '103.4.251.169', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/117.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiNEd6c2ZpNmdXcmhLanZEelpVTVIzRk9sWUI3T212SVprQ2dvdGdJSyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjU6Imh0dHBzOi8vY2FyZGlvZGIubWlrcm8ucGsiO3M6NToicm91dGUiO047fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1766319943),
('mqJfqCTI2WEZXaI8eUydLDft9K1OwEF8LTefHYry', NULL, '65.21.166.30', 'Python/3.11 aiohttp/3.9.2', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiSDR0Z1dtYkp5ZTVMdnVYbXA2djhaamhMZnlhY25BdzdESXZsNURsciI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjU6Imh0dHBzOi8vY2FyZGlvZGIubWlrcm8ucGsiO3M6NToicm91dGUiO047fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1766324680),
('Qf4NJi1rLAq3sgfgldJHc5naXbY2zz3dyjMpjDaL', NULL, '65.21.166.30', 'Python/3.11 aiohttp/3.9.2', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiMHdTcWRGZjdPSG9FeTRXUFJqaG1WSG9EZlJkb2dta1Fzd295R3lRZSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjU6Imh0dHBzOi8vY2FyZGlvZGIubWlrcm8ucGsiO3M6NToicm91dGUiO047fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1766319248),
('taiQozioSs3NrfHiyCow1NlNPdyrvfIMsu27iER8', NULL, '103.4.251.216', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/117.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiakJ1dGhESmtnbGNaSGRUeURqOTlLWlRJUm1jcjFkaW5RM21ic1hoOSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjU6Imh0dHBzOi8vY2FyZGlvZGIubWlrcm8ucGsiO3M6NToicm91dGUiO047fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1766322731),
('Y7iOVH4spsUxnEiFNn9vh5eKWqeFDoKx8NQyvKgx', NULL, '103.4.251.216', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/117.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZmRMQ1QwamxDZHlTaGdBZDlqS3JjMmZsZWhmdzVRTWROOFNHQ29HVCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjU6Imh0dHBzOi8vY2FyZGlvZGIubWlrcm8ucGsiO3M6NToicm91dGUiO047fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1766322712),
('yJvJhdZGVAbpgEEX6DUu12lJzzZODg2GD2JFB8X7', NULL, '39.34.32.200', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Mobile Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiOGFLM2lnN1F3bVpnR2JEcXZwbFZVQVpDSU5OODMyMG9heERFWDdtYSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjU6Imh0dHBzOi8vY2FyZGlvZGIubWlrcm8ucGsiO3M6NToicm91dGUiO047fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1766326149);

-- --------------------------------------------------------

--
-- Table structure for table `specialties`
--

CREATE TABLE `specialties` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `specialties`
--

INSERT INTO `specialties` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES
(1, 'Coronary Artery Bypass Grafting (CABG)', 'cabg-surgery', '2025-12-14 04:36:44', '2025-12-14 04:36:44'),
(2, 'Valve Surgery (Repair/Replacement)', 'valve-surgery', '2025-12-14 04:36:44', '2025-12-14 04:36:44'),
(3, 'Aortic Surgery', 'aortic-surgery', '2025-12-14 04:36:44', '2025-12-14 04:36:44'),
(4, 'Congenital Heart Surgery', 'congenital-heart-surgery', '2025-12-14 04:36:44', '2025-12-14 04:36:44'),
(5, 'Pediatric Cardiac Surgery', 'pediatric-cardiac-surgery', '2025-12-14 04:36:44', '2025-12-14 04:36:44'),
(6, 'Heart Transplantation', 'heart-transplantation', '2025-12-14 04:36:44', '2025-12-14 04:36:44'),
(7, 'Ventricular Assist Device (VAD) Implantation', 'vad-implantation', '2025-12-14 04:36:44', '2025-12-14 04:36:44'),
(8, 'Minimally Invasive Cardiac Surgery (MICS)', 'minimally-invasive-cardiac-surgery', '2025-12-14 04:36:44', '2025-12-14 04:36:44'),
(9, 'Robotic Cardiac Surgery', 'robotic-cardiac-surgery', '2025-12-14 04:36:44', '2025-12-14 04:36:44'),
(10, 'Thoracic Aortic Surgery', 'thoracic-aortic-surgery', '2025-12-14 04:36:44', '2025-12-14 04:36:44'),
(11, 'Cardiac Tumor Surgery', 'cardiac-tumor-surgery', '2025-12-14 04:36:44', '2025-12-14 04:36:44'),
(12, 'Arrhythmia Surgery (Maze Procedure)', 'arrhythmia-surgery', '2025-12-14 04:36:44', '2025-12-14 04:36:44'),
(13, 'Coronary Angiography', 'coronary-angiography', '2025-12-14 04:36:44', '2025-12-14 04:36:44'),
(14, 'Percutaneous Coronary Intervention (PCI/Angioplasty)', 'pci-angioplasty', '2025-12-14 04:36:44', '2025-12-14 04:36:44'),
(15, 'Transcatheter Aortic Valve Replacement (TAVR)', 'tavr', '2025-12-14 04:36:44', '2025-12-14 04:36:44'),
(16, 'MitraClip/Transcatheter Mitral Valve Repair', 'mitraclip', '2025-12-14 04:36:44', '2025-12-14 04:36:44'),
(17, 'Left Atrial Appendage Closure', 'laa-closure', '2025-12-14 04:36:44', '2025-12-14 04:36:44'),
(18, 'Peripheral Vascular Intervention', 'peripheral-vascular-intervention', '2025-12-14 04:36:44', '2025-12-14 04:36:44'),
(19, 'Carotid Artery Stenting', 'carotid-artery-stenting', '2025-12-14 04:36:44', '2025-12-14 04:36:44'),
(20, 'Structural Heart Interventions', 'structural-heart-interventions', '2025-12-14 04:36:44', '2025-12-14 04:36:44'),
(21, 'Cardiac Electrophysiology', 'cardiac-electrophysiology', '2025-12-14 04:36:44', '2025-12-14 04:36:44'),
(22, 'Ablation Procedures (AFib, VT, SVT)', 'ablation-procedures', '2025-12-14 04:36:44', '2025-12-14 04:36:44'),
(23, 'Pacemaker Implantation', 'pacemaker-implantation', '2025-12-14 04:36:44', '2025-12-14 04:36:44'),
(24, 'ICD Implantation', 'icd-implantation', '2025-12-14 04:36:44', '2025-12-14 04:36:44'),
(25, 'Cardiac Resynchronization Therapy (CRT)', 'crt', '2025-12-14 04:36:44', '2025-12-14 04:36:44'),
(26, 'Loop Recorder Implantation', 'loop-recorder-implantation', '2025-12-14 04:36:44', '2025-12-14 04:36:44'),
(27, 'Echocardiography (TTE/TEE)', 'echocardiography', '2025-12-14 04:36:44', '2025-12-14 04:36:44'),
(28, 'Cardiac CT/CT Angiography', 'cardiac-ct-angiography', '2025-12-14 04:36:44', '2025-12-14 04:36:44'),
(29, 'Cardiac MRI', 'cardiac-mri', '2025-12-14 04:36:44', '2025-12-14 04:36:44'),
(30, 'Nuclear Cardiology/SPECT/PET', 'nuclear-cardiology', '2025-12-14 04:36:44', '2025-12-14 04:36:44'),
(31, 'Stress Echocardiography', 'stress-echocardiography', '2025-12-14 04:36:44', '2025-12-14 04:36:44'),
(32, 'Cardiac Catheterization', 'cardiac-catheterization', '2025-12-14 04:36:44', '2025-12-14 04:36:44'),
(33, 'Intravascular Ultrasound (IVUS)', 'ivus', '2025-12-14 04:36:44', '2025-12-14 04:36:44'),
(34, 'Optical Coherence Tomography (OCT)', 'oct', '2025-12-14 04:36:44', '2025-12-14 04:36:44'),
(35, 'Heart Failure Management', 'heart-failure-management', '2025-12-14 04:36:44', '2025-12-14 04:36:44'),
(36, 'Advanced Heart Failure & Transplant Cardiology', 'advanced-heart-failure-transplant', '2025-12-14 04:36:44', '2025-12-14 04:36:44'),
(37, 'Mechanical Circulatory Support', 'mechanical-circulatory-support', '2025-12-14 04:36:44', '2025-12-14 04:36:44'),
(38, 'Cardiomyopathy Management', 'cardiomyopathy-management', '2025-12-14 04:36:44', '2025-12-14 04:36:44'),
(39, 'Pulmonary Hypertension', 'pulmonary-hypertension', '2025-12-14 04:36:44', '2025-12-14 04:36:44'),
(40, 'Preventive Cardiology', 'preventive-cardiology', '2025-12-14 04:36:44', '2025-12-14 04:36:44'),
(41, 'Cardiac Rehabilitation', 'cardiac-rehabilitation', '2025-12-14 04:36:44', '2025-12-14 04:36:44'),
(42, 'Sports Cardiology', 'sports-cardiology', '2025-12-14 04:36:44', '2025-12-14 04:36:44'),
(43, 'Lipid Management', 'lipid-management', '2025-12-14 04:36:44', '2025-12-14 04:36:44'),
(44, 'Adult Congenital Heart Disease', 'adult-congenital-heart-disease', '2025-12-14 04:36:44', '2025-12-14 04:36:44'),
(45, 'Cardio-Oncology', 'cardio-oncology', '2025-12-14 04:36:44', '2025-12-14 04:36:44'),
(46, 'Women\'s Cardiovascular Health', 'womens-cardiovascular-health', '2025-12-14 04:36:44', '2025-12-14 04:36:44'),
(47, 'Geriatric Cardiology', 'geriatric-cardiology', '2025-12-14 04:36:44', '2025-12-14 04:36:44'),
(48, 'Critical Care Cardiology', 'critical-care-cardiology', '2025-12-14 04:36:44', '2025-12-14 04:36:44');

-- --------------------------------------------------------

--
-- Table structure for table `specialty_user`
--

CREATE TABLE `specialty_user` (
  `id` bigint UNSIGNED NOT NULL,
  `specialty_id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `specialty_user`
--

INSERT INTO `specialty_user` (`id`, `specialty_id`, `user_id`, `created_at`, `updated_at`) VALUES
(1, 3, 1, '2025-12-14 04:38:02', '2025-12-14 04:38:02'),
(2, 1, 1, '2025-12-14 04:38:02', '2025-12-14 04:38:02'),
(3, 2, 1, '2025-12-14 04:38:02', '2025-12-14 04:38:02'),
(4, 1, 3, '2025-12-14 05:20:17', '2025-12-14 05:20:17'),
(5, 2, 3, '2025-12-14 05:20:17', '2025-12-14 05:20:17'),
(6, 8, 3, '2025-12-14 05:20:17', '2025-12-14 05:20:17'),
(7, 13, 4, '2025-12-14 05:20:17', '2025-12-14 05:20:17'),
(8, 14, 4, '2025-12-14 05:20:17', '2025-12-14 05:20:17'),
(9, 15, 4, '2025-12-14 05:20:17', '2025-12-14 05:20:17'),
(10, 21, 5, '2025-12-14 05:20:17', '2025-12-14 05:20:17'),
(11, 22, 5, '2025-12-14 05:20:17', '2025-12-14 05:20:17'),
(12, 23, 5, '2025-12-14 05:20:17', '2025-12-14 05:20:17'),
(13, 4, 6, '2025-12-14 05:20:18', '2025-12-14 05:20:18'),
(14, 5, 6, '2025-12-14 05:20:18', '2025-12-14 05:20:18'),
(15, 8, 6, '2025-12-14 05:20:18', '2025-12-14 05:20:18'),
(16, 27, 7, '2025-12-14 05:20:18', '2025-12-14 05:20:18'),
(17, 31, 7, '2025-12-14 05:20:18', '2025-12-14 05:20:18'),
(18, 35, 7, '2025-12-14 05:20:18', '2025-12-14 05:20:18'),
(19, 35, 8, '2025-12-14 05:20:18', '2025-12-14 05:20:18'),
(20, 41, 8, '2025-12-14 05:20:18', '2025-12-14 05:20:18'),
(21, 27, 9, '2025-12-14 05:20:19', '2025-12-14 05:20:19'),
(22, 28, 9, '2025-12-14 05:20:19', '2025-12-14 05:20:19'),
(23, 29, 9, '2025-12-14 05:20:19', '2025-12-14 05:20:19'),
(24, 1, 10, '2025-12-14 05:20:19', '2025-12-14 05:20:19'),
(25, 2, 10, '2025-12-14 05:20:19', '2025-12-14 05:20:19'),
(26, 1, 11, '2025-12-14 05:20:19', '2025-12-14 05:20:19'),
(27, 6, 11, '2025-12-14 05:20:19', '2025-12-14 05:20:19'),
(28, 40, 12, '2025-12-14 05:20:20', '2025-12-14 05:20:20'),
(29, 41, 12, '2025-12-14 05:20:20', '2025-12-14 05:20:20'),
(30, 42, 12, '2025-12-14 05:20:20', '2025-12-14 05:20:20'),
(31, 2, 13, '2025-12-14 05:20:20', '2025-12-14 05:20:20'),
(32, 3, 13, '2025-12-14 05:20:20', '2025-12-14 05:20:20'),
(33, 10, 13, '2025-12-14 05:20:20', '2025-12-14 05:20:20'),
(34, 14, 14, '2025-12-14 05:20:20', '2025-12-14 05:20:20'),
(35, 16, 14, '2025-12-14 05:20:20', '2025-12-14 05:20:20'),
(36, 20, 14, '2025-12-14 05:20:20', '2025-12-14 05:20:20'),
(37, 41, 15, '2025-12-14 05:20:20', '2025-12-14 05:20:20'),
(38, 27, 16, '2025-12-14 05:20:21', '2025-12-14 05:20:21'),
(39, 31, 16, '2025-12-14 05:20:21', '2025-12-14 05:20:21'),
(40, 30, 18, '2025-12-14 05:20:21', '2025-12-14 05:20:21'),
(41, 35, 19, '2025-12-14 05:20:22', '2025-12-14 05:20:22'),
(42, 36, 19, '2025-12-14 05:20:22', '2025-12-14 05:20:22'),
(43, 37, 19, '2025-12-14 05:20:22', '2025-12-14 05:20:22'),
(44, 13, 20, '2025-12-14 05:20:22', '2025-12-14 05:20:22'),
(45, 14, 20, '2025-12-14 05:20:22', '2025-12-14 05:20:22'),
(46, 40, 21, '2025-12-14 05:20:22', '2025-12-14 05:20:22'),
(47, 43, 21, '2025-12-14 05:20:22', '2025-12-14 05:20:22'),
(50, 44, 3, '2025-12-14 05:34:57', '2025-12-14 05:34:57'),
(51, 3, 24, '2025-12-14 12:32:50', '2025-12-14 12:32:50'),
(52, 11, 24, '2025-12-14 12:32:50', '2025-12-14 12:32:50'),
(53, 1, 24, '2025-12-14 12:32:50', '2025-12-14 12:32:50'),
(54, 35, 24, '2025-12-14 12:32:50', '2025-12-14 12:32:50'),
(55, 2, 24, '2025-12-14 12:32:50', '2025-12-14 12:32:50'),
(56, 44, 30, '2025-12-15 12:44:03', '2025-12-15 12:44:03'),
(57, 3, 30, '2025-12-15 12:44:03', '2025-12-15 12:44:03'),
(58, 11, 30, '2025-12-15 12:44:03', '2025-12-15 12:44:03'),
(59, 1, 30, '2025-12-15 12:44:03', '2025-12-15 12:44:03'),
(60, 2, 30, '2025-12-15 12:44:03', '2025-12-15 12:44:03'),
(61, 44, 31, '2025-12-15 13:41:37', '2025-12-15 13:41:37'),
(62, 3, 31, '2025-12-15 13:41:37', '2025-12-15 13:41:37'),
(63, 11, 31, '2025-12-15 13:41:37', '2025-12-15 13:41:37'),
(64, 4, 31, '2025-12-15 13:41:37', '2025-12-15 13:41:37'),
(65, 1, 31, '2025-12-15 13:41:37', '2025-12-15 13:41:37'),
(66, 20, 31, '2025-12-15 13:41:37', '2025-12-15 13:41:37'),
(67, 2, 31, '2025-12-15 13:41:37', '2025-12-15 13:41:37'),
(68, 3, 22, '2025-12-15 21:36:21', '2025-12-15 21:36:21'),
(69, 1, 22, '2025-12-15 21:36:21', '2025-12-15 21:36:21'),
(70, 4, 36, '2025-12-16 23:42:49', '2025-12-16 23:42:49'),
(71, 1, 36, '2025-12-16 23:42:49', '2025-12-16 23:42:49'),
(72, 8, 36, '2025-12-16 23:42:49', '2025-12-16 23:42:49'),
(73, 5, 36, '2025-12-16 23:42:49', '2025-12-16 23:42:49'),
(74, 2, 36, '2025-12-16 23:42:49', '2025-12-16 23:42:49'),
(75, 44, 38, '2025-12-17 00:54:47', '2025-12-17 00:54:47'),
(76, 3, 38, '2025-12-17 00:54:47', '2025-12-17 00:54:47'),
(77, 11, 38, '2025-12-17 00:54:47', '2025-12-17 00:54:47'),
(78, 1, 38, '2025-12-17 00:54:47', '2025-12-17 00:54:47'),
(79, 8, 38, '2025-12-17 00:54:47', '2025-12-17 00:54:47'),
(80, 18, 38, '2025-12-17 00:54:47', '2025-12-17 00:54:47'),
(81, 2, 38, '2025-12-17 00:54:47', '2025-12-17 00:54:47'),
(82, 3, 43, '2025-12-17 08:33:01', '2025-12-17 08:33:01'),
(83, 4, 43, '2025-12-17 08:33:01', '2025-12-17 08:33:01'),
(84, 1, 43, '2025-12-17 08:33:01', '2025-12-17 08:33:01'),
(85, 27, 43, '2025-12-17 08:33:01', '2025-12-17 08:33:01'),
(86, 35, 43, '2025-12-17 08:33:01', '2025-12-17 08:33:01'),
(87, 43, 43, '2025-12-17 08:33:01', '2025-12-17 08:33:01'),
(88, 37, 43, '2025-12-17 08:33:01', '2025-12-17 08:33:01'),
(89, 2, 43, '2025-12-17 08:33:01', '2025-12-17 08:33:01'),
(90, 13, 45, '2025-12-17 08:56:54', '2025-12-17 08:56:54'),
(91, 1, 45, '2025-12-17 08:56:54', '2025-12-17 08:56:54'),
(92, 47, 45, '2025-12-17 08:56:54', '2025-12-17 08:56:54'),
(93, 43, 45, '2025-12-17 08:56:54', '2025-12-17 08:56:54'),
(94, 44, 41, '2025-12-18 07:40:23', '2025-12-18 07:40:23'),
(95, 3, 41, '2025-12-18 07:40:23', '2025-12-18 07:40:23'),
(96, 1, 41, '2025-12-18 07:40:23', '2025-12-18 07:40:23'),
(97, 2, 41, '2025-12-18 07:40:23', '2025-12-18 07:40:23'),
(98, 44, 35, '2025-12-19 09:46:08', '2025-12-19 09:46:08'),
(99, 36, 35, '2025-12-19 09:46:08', '2025-12-19 09:46:08'),
(100, 3, 35, '2025-12-19 09:46:08', '2025-12-19 09:46:08'),
(101, 12, 35, '2025-12-19 09:46:08', '2025-12-19 09:46:08'),
(102, 41, 35, '2025-12-19 09:46:08', '2025-12-19 09:46:08'),
(103, 25, 35, '2025-12-19 09:46:08', '2025-12-19 09:46:08'),
(104, 11, 35, '2025-12-19 09:46:08', '2025-12-19 09:46:08'),
(105, 45, 35, '2025-12-19 09:46:08', '2025-12-19 09:46:08'),
(106, 38, 35, '2025-12-19 09:46:08', '2025-12-19 09:46:08'),
(107, 4, 35, '2025-12-19 09:46:08', '2025-12-19 09:46:08'),
(108, 1, 35, '2025-12-19 09:46:08', '2025-12-19 09:46:08'),
(109, 48, 35, '2025-12-19 09:46:08', '2025-12-19 09:46:08'),
(110, 47, 35, '2025-12-19 09:46:08', '2025-12-19 09:46:08'),
(111, 35, 35, '2025-12-19 09:46:08', '2025-12-19 09:46:08'),
(112, 6, 35, '2025-12-19 09:46:08', '2025-12-19 09:46:08'),
(113, 24, 35, '2025-12-19 09:46:08', '2025-12-19 09:46:08'),
(114, 17, 35, '2025-12-19 09:46:08', '2025-12-19 09:46:08'),
(115, 43, 35, '2025-12-19 09:46:08', '2025-12-19 09:46:08'),
(116, 37, 35, '2025-12-19 09:46:08', '2025-12-19 09:46:08'),
(117, 16, 35, '2025-12-19 09:46:08', '2025-12-19 09:46:08'),
(118, 23, 35, '2025-12-19 09:46:08', '2025-12-19 09:46:08'),
(119, 5, 35, '2025-12-19 09:46:08', '2025-12-19 09:46:08'),
(120, 39, 35, '2025-12-19 09:46:08', '2025-12-19 09:46:08'),
(121, 10, 35, '2025-12-19 09:46:08', '2025-12-19 09:46:08'),
(122, 2, 35, '2025-12-19 09:46:08', '2025-12-19 09:46:08'),
(123, 7, 35, '2025-12-19 09:46:08', '2025-12-19 09:46:08'),
(124, 1, 59, '2025-12-20 01:03:35', '2025-12-20 01:03:35'),
(125, 44, 60, '2025-12-20 02:16:34', '2025-12-20 02:16:34'),
(126, 41, 60, '2025-12-20 02:16:34', '2025-12-20 02:16:34'),
(127, 11, 60, '2025-12-20 02:16:34', '2025-12-20 02:16:34'),
(128, 38, 60, '2025-12-20 02:16:34', '2025-12-20 02:16:34'),
(129, 1, 60, '2025-12-20 02:16:34', '2025-12-20 02:16:34'),
(130, 17, 60, '2025-12-20 02:16:34', '2025-12-20 02:16:34'),
(131, 43, 60, '2025-12-20 02:16:34', '2025-12-20 02:16:34'),
(132, 37, 60, '2025-12-20 02:16:34', '2025-12-20 02:16:34'),
(133, 18, 60, '2025-12-20 02:16:34', '2025-12-20 02:16:34'),
(134, 44, 56, '2025-12-20 02:42:57', '2025-12-20 02:42:57'),
(135, 41, 56, '2025-12-20 02:42:57', '2025-12-20 02:42:57'),
(136, 1, 56, '2025-12-20 02:42:57', '2025-12-20 02:42:57'),
(137, 37, 56, '2025-12-20 02:42:57', '2025-12-20 02:42:57'),
(138, 2, 56, '2025-12-20 02:42:57', '2025-12-20 02:42:57'),
(139, 44, 61, '2025-12-20 04:09:45', '2025-12-20 04:09:45'),
(140, 3, 61, '2025-12-20 04:09:45', '2025-12-20 04:09:45'),
(141, 11, 61, '2025-12-20 04:09:45', '2025-12-20 04:09:45'),
(142, 4, 61, '2025-12-20 04:09:45', '2025-12-20 04:09:45'),
(143, 1, 61, '2025-12-20 04:09:45', '2025-12-20 04:09:45'),
(144, 6, 61, '2025-12-20 04:09:45', '2025-12-20 04:09:45'),
(145, 9, 61, '2025-12-20 04:09:45', '2025-12-20 04:09:45'),
(146, 10, 61, '2025-12-20 04:09:45', '2025-12-20 04:09:45'),
(147, 2, 61, '2025-12-20 04:09:45', '2025-12-20 04:09:45'),
(148, 3, 62, '2025-12-20 23:02:23', '2025-12-20 23:02:23'),
(149, 11, 62, '2025-12-20 23:02:23', '2025-12-20 23:02:23'),
(150, 1, 62, '2025-12-20 23:02:23', '2025-12-20 23:02:23'),
(151, 2, 62, '2025-12-20 23:02:23', '2025-12-20 23:02:23'),
(152, 13, 63, '2025-12-21 00:57:12', '2025-12-21 00:57:12'),
(153, 27, 63, '2025-12-21 00:57:12', '2025-12-21 00:57:12'),
(154, 35, 63, '2025-12-21 00:57:12', '2025-12-21 00:57:12'),
(155, 14, 63, '2025-12-21 00:57:12', '2025-12-21 00:57:12'),
(156, 40, 63, '2025-12-21 00:57:12', '2025-12-21 00:57:12');

-- --------------------------------------------------------

--
-- Table structure for table `subscriptions`
--

CREATE TABLE `subscriptions` (
  `id` bigint UNSIGNED NOT NULL,
  `subscription_plan_id` bigint UNSIGNED NOT NULL,
  `subscribable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `subscribable_id` bigint UNSIGNED NOT NULL,
  `status` enum('trial','active','cancelled','expired','suspended') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'trial',
  `trial_ends_at` timestamp NULL DEFAULT NULL,
  `starts_at` timestamp NULL DEFAULT NULL,
  `ends_at` timestamp NULL DEFAULT NULL,
  `cancelled_at` timestamp NULL DEFAULT NULL,
  `amount_paid` decimal(10,2) DEFAULT NULL,
  `payment_method` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `transaction_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `last_payment_at` timestamp NULL DEFAULT NULL,
  `next_billing_date` timestamp NULL DEFAULT NULL,
  `auto_renew` tinyint(1) NOT NULL DEFAULT '1',
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `subscriptions`
--

INSERT INTO `subscriptions` (`id`, `subscription_plan_id`, `subscribable_type`, `subscribable_id`, `status`, `trial_ends_at`, `starts_at`, `ends_at`, `cancelled_at`, `amount_paid`, `payment_method`, `transaction_id`, `last_payment_at`, `next_billing_date`, `auto_renew`, `notes`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 4, 'App\\Models\\Clinic', 3, 'active', '2026-01-12 19:00:00', '2025-12-14 05:10:50', NULL, NULL, 200.00, 'bank_transfer', NULL, NULL, '2026-01-12 19:00:00', 1, NULL, '2025-12-14 05:10:50', '2025-12-14 05:10:50', NULL),
(2, 4, 'App\\Models\\Clinic', 15, 'active', '2026-01-13 19:00:00', '2025-12-15 09:44:35', NULL, NULL, NULL, NULL, NULL, NULL, '2026-01-13 19:00:00', 1, NULL, '2025-12-15 09:44:35', '2025-12-15 09:44:35', NULL),
(3, 4, 'App\\Models\\Clinic', 16, 'active', '2026-01-13 19:00:00', '2025-12-15 12:20:42', NULL, NULL, NULL, NULL, NULL, NULL, '2026-01-13 19:00:00', 1, NULL, '2025-12-15 12:20:42', '2025-12-15 12:20:42', NULL),
(4, 4, 'App\\Models\\Clinic', 17, 'active', '2026-01-13 19:00:00', '2025-12-15 12:25:15', NULL, NULL, NULL, NULL, NULL, NULL, '2026-01-13 19:00:00', 1, NULL, '2025-12-15 12:25:15', '2025-12-15 12:25:15', NULL),
(5, 4, 'App\\Models\\Clinic', 18, 'active', '2026-01-13 19:00:00', '2025-12-15 12:28:57', NULL, NULL, NULL, NULL, NULL, NULL, '2026-01-13 19:00:00', 1, NULL, '2025-12-15 12:28:57', '2025-12-15 12:28:57', NULL),
(6, 4, 'App\\Models\\Clinic', 2, 'active', '2026-01-13 19:00:00', '2025-12-15 12:34:33', NULL, NULL, NULL, NULL, NULL, NULL, '2026-01-13 19:00:00', 1, NULL, '2025-12-15 12:34:33', '2025-12-15 12:34:33', NULL),
(7, 4, 'App\\Models\\Clinic', 1, 'active', '2026-01-13 19:00:00', '2025-12-15 12:38:14', NULL, NULL, NULL, NULL, NULL, NULL, '2026-01-13 19:00:00', 1, NULL, '2025-12-15 12:38:14', '2025-12-15 12:38:14', NULL),
(8, 4, 'App\\Models\\Clinic', 7, 'active', '2026-01-13 19:00:00', '2025-12-15 12:45:19', NULL, NULL, NULL, NULL, NULL, NULL, '2026-01-13 19:00:00', 1, NULL, '2025-12-15 12:45:19', '2025-12-15 12:45:19', NULL),
(9, 4, 'App\\Models\\Clinic', 6, 'active', '2026-01-13 19:00:00', '2025-12-15 12:48:21', NULL, NULL, NULL, NULL, NULL, NULL, '2026-01-13 19:00:00', 1, NULL, '2025-12-15 12:48:21', '2025-12-15 12:48:21', NULL),
(10, 1, 'App\\Models\\Clinic', 4, 'active', '2026-01-13 19:00:00', '2025-12-15 12:56:14', NULL, NULL, NULL, NULL, NULL, NULL, '2026-01-13 19:00:00', 1, NULL, '2025-12-15 12:56:14', '2025-12-15 12:56:14', NULL),
(11, 2, 'App\\Models\\Clinic', 8, 'active', '2026-01-13 19:00:00', '2025-12-15 12:59:13', NULL, NULL, NULL, NULL, NULL, NULL, '2026-01-13 19:00:00', 1, NULL, '2025-12-15 12:59:13', '2025-12-15 12:59:13', NULL),
(12, 1, 'App\\Models\\Clinic', 5, 'active', '2026-01-13 19:00:00', '2025-12-15 13:00:51', NULL, NULL, NULL, NULL, NULL, NULL, '2026-01-13 19:00:00', 1, NULL, '2025-12-15 13:00:51', '2025-12-15 13:00:51', NULL),
(13, 2, 'App\\Models\\Clinic', 19, 'active', '2026-01-18 19:00:00', '2025-12-20 04:24:48', NULL, NULL, NULL, NULL, NULL, NULL, '2026-01-18 19:00:00', 1, NULL, '2025-12-20 04:24:48', '2025-12-20 04:24:48', NULL),
(14, 2, 'App\\Models\\Clinic', 21, 'active', '2026-01-19 19:00:00', '2025-12-20 22:52:22', NULL, NULL, NULL, NULL, NULL, NULL, '2026-01-19 19:00:00', 1, NULL, '2025-12-20 22:52:22', '2025-12-20 22:52:22', NULL),
(15, 2, 'App\\Models\\Clinic', 22, 'active', '2026-01-19 19:00:00', '2025-12-20 23:42:58', NULL, NULL, NULL, NULL, NULL, NULL, '2026-01-19 19:00:00', 1, NULL, '2025-12-20 23:42:58', '2025-12-20 23:42:58', NULL),
(16, 2, 'App\\Models\\Clinic', 23, 'active', '2026-01-19 19:00:00', '2025-12-20 23:43:20', NULL, NULL, NULL, NULL, NULL, NULL, '2026-01-19 19:00:00', 1, NULL, '2025-12-20 23:43:20', '2025-12-20 23:43:20', NULL),
(17, 2, 'App\\Models\\Clinic', 24, 'active', '2026-01-19 19:00:00', '2025-12-20 23:57:11', NULL, NULL, NULL, NULL, NULL, NULL, '2026-01-19 19:00:00', 1, NULL, '2025-12-20 23:57:11', '2025-12-20 23:57:11', NULL),
(18, 2, 'App\\Models\\Clinic', 26, 'active', '2026-01-19 19:00:00', '2025-12-21 00:24:03', NULL, NULL, NULL, NULL, NULL, NULL, '2026-01-19 19:00:00', 1, NULL, '2025-12-21 00:24:03', '2025-12-21 00:24:03', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `subscription_plans`
--

CREATE TABLE `subscription_plans` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `entity_type` enum('clinic','business') COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` decimal(10,2) NOT NULL DEFAULT '0.00',
  `annual_price` decimal(10,2) DEFAULT NULL,
  `currency` varchar(3) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'USD',
  `billing_cycle_days` int NOT NULL DEFAULT '30',
  `features` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
  `max_staff` int DEFAULT NULL,
  `max_services` int DEFAULT NULL,
  `max_photos` int DEFAULT NULL,
  `max_documents` int DEFAULT NULL,
  `max_document_size_mb` int NOT NULL DEFAULT '10',
  `featured_listing` tinyint(1) NOT NULL DEFAULT '0',
  `priority_placement` tinyint(1) NOT NULL DEFAULT '0',
  `analytics_access` tinyint(1) NOT NULL DEFAULT '0',
  `social_media_links` tinyint(1) NOT NULL DEFAULT '0',
  `contact_form` tinyint(1) NOT NULL DEFAULT '0',
  `appointment_booking` tinyint(1) NOT NULL DEFAULT '0',
  `verified_badge` tinyint(1) NOT NULL DEFAULT '0',
  `custom_branding` tinyint(1) NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `is_popular` tinyint(1) NOT NULL DEFAULT '0',
  `sort_order` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ;

--
-- Dumping data for table `subscription_plans`
--

INSERT INTO `subscription_plans` (`id`, `name`, `slug`, `description`, `entity_type`, `price`, `annual_price`, `currency`, `billing_cycle_days`, `features`, `max_staff`, `max_services`, `max_photos`, `max_documents`, `max_document_size_mb`, `featured_listing`, `priority_placement`, `analytics_access`, `social_media_links`, `contact_form`, `appointment_booking`, `verified_badge`, `custom_branding`, `is_active`, `is_popular`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'Free', 'free', 'Get started with basic listing visibility for 3 months. Perfect for new healthcare facilities to test the platform.', 'clinic', 0.00, 0.00, 'USD', 90, '[\"Basic listing visibility for 3 months\",\"Up to 2 staff members\",\"Up to 3 services\",\"Basic contact information\",\"1 facility photo\",\"Standard search placement\"]', 2, 3, 1, 0, 0, 0, 0, 0, 0, 1, 0, 0, 0, 1, 0, 1, '2025-12-14 05:08:33', '2025-12-14 05:08:33'),
(2, 'Basic', 'basic', 'Essential features for small clinics and healthcare providers looking to establish online presence.', 'clinic', 29.99, 299.90, 'USD', 30, '[\"Unlimited listing visibility\",\"Up to 5 staff members\",\"Up to 8 services\",\"Full contact information\",\"Up to 5 facility photos\",\"Upload 5 documents (brochures, certificates)\",\"Social media links\",\"Standard contact form\",\"Basic analytics\"]', 5, 8, 5, 5, 10, 0, 0, 1, 1, 1, 0, 0, 0, 1, 0, 2, '2025-12-14 05:08:33', '2025-12-14 05:08:33'),
(3, 'Premium', 'premium', 'Advanced features for growing healthcare facilities with enhanced visibility and professional tools.', 'clinic', 79.99, 799.90, 'USD', 30, '[\"Priority listing placement\",\"Up to 15 staff members\",\"Up to 15 services\",\"Featured listing badge\",\"Up to 20 facility photos\",\"Upload 20 documents\",\"Advanced analytics dashboard\",\"Social media integration\",\"Custom contact form\",\"Appointment booking system\",\"Verified facility badge\",\"Priority customer support\",\"Email notifications\"]', 15, 15, 20, 20, 25, 1, 1, 1, 1, 1, 1, 1, 0, 1, 1, 3, '2025-12-14 05:08:33', '2025-12-14 05:08:33'),
(4, 'Enterprise', 'enterprise', 'Complete solution for large hospitals and healthcare networks with unlimited resources and premium support.', 'clinic', 199.99, 1999.90, 'USD', 30, '[\"Premium placement & visibility\",\"Unlimited staff members\",\"Unlimited services\",\"Featured listing with premium badge\",\"Unlimited facility photos\",\"Unlimited documents\",\"Photo gallery with categories\",\"Comprehensive analytics & reports\",\"Social media integration\",\"Custom contact & appointment forms\",\"Online booking & scheduling\",\"Verified & trusted facility badge\",\"Custom branding (colors & logo)\",\"Dedicated account manager\",\"24\\/7 priority support\",\"API access for integrations\",\"Custom domain support\",\"Marketing campaign support\"]', NULL, NULL, NULL, NULL, 50, 1, 1, 1, 1, 1, 1, 1, 1, 1, 0, 4, '2025-12-14 05:08:33', '2025-12-14 05:08:33');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `professional_role_id` bigint UNSIGNED DEFAULT NULL,
  `ranking_score` decimal(8,2) NOT NULL DEFAULT '0.00' COMMENT 'Overall ranking score based on activity and contributions',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `professional_role_id`, `ranking_score`, `email_verified_at`, `is_active`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Amer Iqbal', 'ameriqbalqureshi@yahoo.com', 1, 0.00, '2025-12-14 04:26:48', 1, '$2y$12$H7mqLV6B4sjZPkl90DRBbOFFu/k5ysscpo5/lQzQCkgZPQ1Gwn/um', NULL, '2025-12-14 04:26:01', '2025-12-17 07:50:29'),
(2, 'Admin User', 'admin@cardiodb.test', 1, 0.00, '2025-12-14 04:40:30', 1, '$2y$12$dVB0aC2YezpSSHmqhIFlI.jGNGJ76uOM/kKwV0TGBTP2J32ZKmwFy', NULL, '2025-12-14 04:40:30', '2025-12-14 04:41:59'),
(3, 'Dr. Ahmed Hassan', 'ahmed.hassan@cardiodb.test', 1, 0.00, '2025-12-14 05:20:17', 1, '$2y$12$rHPW3mLrLK3lCmJbd4vuO.5BTfAovHipSOZhhOVsmd2NoipDFxNTu', NULL, '2025-12-14 05:20:17', '2025-12-14 05:20:17'),
(4, 'Dr. Fatima Malik', 'fatima.malik@cardiodb.test', 5, 0.00, '2025-12-14 05:20:17', 1, '$2y$12$lTxs35SpKY/RcRjRkwgKxe0W9aWoVxTToB6VBefPVU2HlKK6V8lqq', NULL, '2025-12-14 05:20:17', '2025-12-14 05:20:17'),
(5, 'Dr. Muhammad Raza', 'muhammad.raza@cardiodb.test', 6, 0.00, '2025-12-14 05:20:17', 1, '$2y$12$V0C5fNOTHO6aF12LCTiM0u253z7YXRmwudqdGRfPPrciGkPn8s/ca', NULL, '2025-12-14 05:20:17', '2025-12-15 09:38:41'),
(6, 'Dr. Ayesha Khan', 'ayesha.khan@cardiodb.test', 3, 0.00, '2025-12-14 05:20:18', 1, '$2y$12$7Hy7VumCJF8u4X4DK5wtJubUAe9lYT1cfBrucj/N.RAc3mO5T7JxG', NULL, '2025-12-14 05:20:18', '2025-12-14 05:20:18'),
(7, 'Dr. Imran Ali', 'imran.ali@cardiodb.test', 4, 0.00, '2025-12-14 05:20:18', 1, '$2y$12$DlexxEmAZE9.hR0INujLp.IuFlc8u7zEZEr..3J9twuxvgSg/wNNm', NULL, '2025-12-14 05:20:18', '2025-12-15 09:38:05'),
(8, 'Nurse Sarah Ahmed', 'sarah.ahmed@cardiodb.test', 10, 0.00, '2025-12-14 05:20:18', 1, '$2y$12$NwY6kxVI5khRDKNnqruL2upKmEOnZMEeXf5XfD7tCwqagtRVCYO/y', NULL, '2025-12-14 05:20:18', '2025-12-15 09:37:35'),
(9, 'Dr. Zainab Qureshi', 'zainab.qureshi@cardiodb.test', 25, 0.00, '2025-12-14 05:20:19', 1, '$2y$12$sQyD66espHPhU2Cb20wJ9utwSkSn/tPgY/YRDSMVaszs3O4rK2jB2', NULL, '2025-12-14 05:20:19', '2025-12-15 09:37:04'),
(10, 'Dr. Rashid Mahmood', 'rashid.mahmood@cardiodb.test', 7, 0.00, '2025-12-14 05:20:19', 1, '$2y$12$tP0zdOV0ZIGiNS41sjjaDesO6nqAOo2VvsRlmapK4mKz/EkksAVfi', NULL, '2025-12-14 05:20:19', '2025-12-14 05:20:19'),
(11, 'Ali Khan', 'ali.khan@cardiodb.test', 17, 0.00, '2025-12-14 05:20:19', 1, '$2y$12$0i3WwzOixBkql7w2PY9bfeBfDZYw/VbBd7pU4CEFmGZSvcFic96F2', NULL, '2025-12-14 05:20:19', '2025-12-15 09:36:17'),
(12, 'Dr. Mehwish Akhtar', 'mehwish.akhtar@cardiodb.test', 31, 0.00, '2025-12-14 05:20:20', 1, '$2y$12$pqvQZ5okksAnMweoaH0TPe4Wb6Dtp2xnVF.Zy1W3SydD7PZ8Whw36', NULL, '2025-12-14 05:20:20', '2025-12-14 05:20:20'),
(13, 'Dr. Khalid Sheikh', 'khalid.sheikh@cardiodb.test', 1, 0.00, '2025-12-14 05:20:20', 1, '$2y$12$WY1WRh6iMPobIqC03cn3OugxwT51Ig24zauRzBnBu0KiaF5iWT0nW', NULL, '2025-12-14 05:20:20', '2025-12-14 05:20:20'),
(14, 'Dr. Priya Sharma', 'priya.sharma@cardiodb.test', 5, 0.00, '2025-12-14 05:20:20', 1, '$2y$12$JdOSKeoVrqZfH8XBckJqAe0Qaulsb1IHLAPhafSc6QjeBURuqbb.a', NULL, '2025-12-14 05:20:20', '2025-12-14 05:20:20'),
(15, 'Amir Hussain', 'amir.hussain@cardiodb.test', 29, 0.00, '2025-12-14 05:20:20', 1, '$2y$12$7LDmCaa18XibBUFISCh/QerVjfNyVwTs6MksODdn0YxHqZFu1d5tm', NULL, '2025-12-14 05:20:20', '2025-12-14 05:20:20'),
(16, 'Dr. Sana Rehman', 'sana.rehman@cardiodb.test', 19, 0.00, '2025-12-14 05:20:21', 1, '$2y$12$UvVjyjywcvkGT/fQiF4RKeZm6jol4HtdjHWjkEm0U/AkEiuh4R66K', NULL, '2025-12-14 05:20:21', '2025-12-14 05:20:21'),
(17, 'Muhammad Farooq', 'muhammad.farooq@cardiodb.test', 33, 0.00, '2025-12-14 05:20:21', 1, '$2y$12$3Ld5B/9G6m7tmHSunADjU.cmHMx7aUcAmEyKgOQyXh7PxdY9ptYgK', NULL, '2025-12-14 05:20:21', '2025-12-14 05:20:21'),
(18, 'Dr. Nadia Aziz', 'nadia.aziz@cardiodb.test', 26, 0.00, '2025-12-14 05:20:21', 1, '$2y$12$eW9pl9cSQ5EpPg0FqZxFFeXcPtf2ghZGcKZ2ndHvlFF004SSq/OFK', NULL, '2025-12-14 05:20:21', '2025-12-15 09:35:38'),
(19, 'Dr. Tariq Jameel', 'tariq.jameel@cardiodb.test', 40, 0.00, '2025-12-14 05:20:22', 1, '$2y$12$2AAGqoBVACexKJjViWRVpuunSbnmBhMlNKHnuUqeI5Slbjn8J2m0e', NULL, '2025-12-14 05:20:22', '2025-12-15 09:34:37'),
(20, 'Nurse Hina Abbas', 'hina.abbas@cardiodb.test', 10, 0.00, '2025-12-14 05:20:22', 1, '$2y$12$D7QMSVSsyHBr9TAgHHNWhOb1Msnx0jQE6dtnOPsMyIdxatT77DAeW', NULL, '2025-12-14 05:20:22', '2025-12-15 09:32:55'),
(21, 'Dr. Salman Khan', 'salman.khan@cardiodb.test', 4, 0.00, '2025-12-14 05:20:22', 1, '$2y$12$aGVFPZQ7DBxZgou096b1JO5Y.u0vNxqVKONQfhIIhiVrCXqVwtGqS', NULL, '2025-12-14 05:20:22', '2025-12-15 09:32:14'),
(22, 'Dr. Maria Ali', 'maria.ali@cardiodb.test', 43, 0.00, '2025-12-14 05:20:22', 1, '$2y$12$cx0QCetwRwwGmQfSgjpbNuWJjCR1ZOYtQv7Tn2H2h9S6qgdmJ49Yu', NULL, '2025-12-14 05:20:22', '2025-12-15 21:34:04'),
(24, 'Imran Khan', 'cardiac.imran@gmail.com', 1, 0.00, '2025-12-14 12:29:26', 1, '$2y$12$4.hBnr0.pS8j0Vwy6GX0BOGgAUSwG/6zdgucj6EZBC49y7Acb3KPu', NULL, '2025-12-14 12:28:38', '2025-12-14 12:29:26'),
(25, 'Syed Raffay Ali Gilani', 'srgilani9@hotmail.com', 1, 0.00, '2025-12-15 10:08:31', 1, '$2y$12$ZUDf11i135NJxyEzlRlMGeX.JOk6D/ZZZCym.Gl51dE4UK1.8sdwy', NULL, '2025-12-15 10:07:51', '2025-12-15 10:08:31'),
(26, 'Munir Hussain', 'munirh976@gmail.com', 1, 0.00, '2025-12-15 10:12:09', 1, '$2y$12$SlNId1bAQAttWURdfYm/xewsG6wgxu2/qOz3a6bGo4NhMjae.Qr6a', NULL, '2025-12-15 10:11:47', '2025-12-15 10:12:09'),
(27, 'Sajid khan', 'sajidkhan8057@gmail.com', 1, 0.00, '2025-12-15 10:13:55', 1, '$2y$12$vgPAWJR66OATr8LcZVg87.wf3cdWM1IYLJYGJnizjK0O62AzyaWem', NULL, '2025-12-15 10:13:34', '2025-12-15 10:13:55'),
(28, 'Faisal Rana', 'drfaisalrana5050@gmail.com', 7, 0.00, '2025-12-15 10:36:05', 1, '$2y$12$YqHmqvhDY9u4306iB0StdOiA3QbpYZUy4fZ68R/NkNFW7JJTYCygW', NULL, '2025-12-15 10:31:36', '2025-12-15 10:36:05'),
(29, 'Zara Shirazi', 'zaramirza_fd@hotmail.com', 1, 0.00, '2025-12-15 12:22:09', 1, '$2y$12$qc9Lm9UKxxc5tFQTQgpGpeMAwRKtxbpUKS/hxLdM6V1sdZtcfmnXq', NULL, '2025-12-15 12:21:34', '2025-12-15 12:22:09'),
(30, 'ADNAN ALI KHAHRO', 'dr.adnankhahro@gmail.com', 1, 0.00, '2025-12-15 12:30:46', 1, '$2y$12$Vt697NSpnbib/EUd.fB6ROlDkFMJIKSmeTVV3F6jq6rSh/QrK1G4W', NULL, '2025-12-15 12:30:27', '2025-12-15 12:30:46'),
(31, 'Muhammad Qaiser Aziz Khan', 'qaiserazizdr@hotmail.com', 1, 0.00, '2025-12-15 13:20:38', 1, '$2y$12$phjm5riKEsp.xj/4geWosuxVvp2PdiKHb0Xh/Co8UGW/A5mPmL1LG', NULL, '2025-12-15 13:19:31', '2025-12-15 13:20:38'),
(32, 'Farial javed', 'frjrao99@gmail.com', 1, 0.00, '2025-12-15 13:50:17', 1, '$2y$12$TNTRafxhEdfgi860MuoGNO8xFPgNy4ANqE.JJnlmzUon1ZKf6cqii', NULL, '2025-12-15 13:49:49', '2025-12-15 13:50:17'),
(33, 'Ahsan Arif', 'ahsanarifisrar@gmail.com', 1, 0.00, '2025-12-15 22:05:55', 1, '$2y$12$uooQexq3ydVXMEXx/gFf.OLluOuqMFbDZknKO9ruNjFvkz7m6e9dq', NULL, '2025-12-15 22:04:46', '2025-12-15 22:05:55'),
(34, 'Muneeb Amer', 'muneebamer98@gmail.com', 43, 0.00, '2025-12-16 07:27:14', 1, '$2y$12$Wdn0jbqeC5Fy95CA5PQYBeKzxakOtq2YxJYm84gi2SEAHWkrZ18C6', NULL, '2025-12-16 07:26:57', '2025-12-16 07:27:14'),
(35, 'Saqib Muhammad Anwar', 'cardio99999@gmail.com', 1, 0.00, '2025-12-16 08:24:26', 1, '$2y$12$uZ/jA9pLQeJgFot8RapFaOeVosH8A0fyjDwX7TdokuDz5X4kReGVq', NULL, '2025-12-16 07:50:35', '2025-12-16 08:24:26'),
(36, 'Dr Riaz ul Haq', 'riazulhaq87@yahoo.com', 1, 0.00, '2025-12-16 23:38:19', 1, '$2y$12$.nAsd3agGlAAY//QtzJU/.qTCWFqQgEU7pzvuqlDOvY67gOWdeg.2', NULL, '2025-12-16 23:37:31', '2025-12-16 23:38:19'),
(37, 'Mahwish Mahboob bhutta', 'mahwish.mahboob@gmail.com', 3, 0.00, '2025-12-16 23:42:36', 1, '$2y$12$K2Y/cYAG1yjeviZzBuNVDOQvwaIGfvbBHKAJs4lRT/UpEYXI9mAU6', NULL, '2025-12-16 23:42:20', '2025-12-16 23:42:36'),
(38, 'Mukhdoom BahrAli', 'dr.mukhdoom@gmail.com', 1, 0.00, '2025-12-17 00:51:17', 1, '$2y$12$qBMK/K/bl5GygZZtpDAPiu93CTQpum5r0PdE0Ww2T3rFJRTD4XpPe', 'R6Xz93wwYHOonrh95w63ci2m90iQihbyHCqNNypKseCwgMUeKrhYQbSMq6rf', '2025-12-17 00:51:04', '2025-12-19 23:40:57'),
(39, 'Dr Muhammad Yaseen', 'yaseenbuzdar1@gmail.com', 1, 0.00, '2025-12-17 01:16:36', 1, '$2y$12$JgzSOfGWfVYKbvHtQH4k.u7SRD2SA1Ta.UJJ5JN1c0u9U7crUy7iW', NULL, '2025-12-17 01:11:48', '2025-12-17 01:16:36'),
(40, 'Benazeer Mikrani', 'dr.benazeermikrani@gmail.com', 1, 0.00, NULL, 1, '$2y$12$JAGtw7a8UEbDjyuixxHLvuaTUtVZQccatEMyfATzmZWl1CfGGBmcu', NULL, '2025-12-17 04:43:55', '2025-12-17 04:43:55'),
(41, 'Dr Muhammad Hamid Chaudhary', 'dr.hamid632@gmail.com', 1, 0.00, '2025-12-17 08:18:55', 1, '$2y$12$pSesM0QZ2HiFF5cYQrQsKO0rfjMR9Z60.1Gzf3XEq88p0uBc0E8Qa', NULL, '2025-12-17 08:17:53', '2025-12-17 08:18:55'),
(42, 'Noor Ullah', 'noorallah3535@gmail.com', 17, 0.00, '2025-12-17 08:23:38', 1, '$2y$12$IWl/i6FGZU/lFG2F0zSwqO.Iy5Tq3gqYGzvM3FV.QeTPXzajqZCqy', NULL, '2025-12-17 08:21:31', '2025-12-17 08:23:38'),
(43, 'Muhammad Hussnain Raza', 'hussnainrmc@gmail.com', 1, 0.00, '2025-12-17 08:31:06', 1, '$2y$12$VRBTO94iDZttM3YC9QnDfuZJbze6hUzQuTcVRI9s/jpzcmUz.IC/S', NULL, '2025-12-17 08:30:36', '2025-12-17 08:31:06'),
(44, 'AYELA QAMAR', 'aryseala@gmail.com', 1, 0.00, '2025-12-17 08:47:28', 1, '$2y$12$8iPRkeeLnsfDB9.7erIIOO6o6tCnVf8hw1nzzIdffqnQHTS/5D0He', NULL, '2025-12-17 08:46:02', '2025-12-17 08:47:28'),
(45, 'AKHLAQ HUSSAIN', 'dr.akhlaq@hotmail.com', 43, 0.00, '2025-12-17 08:48:55', 1, '$2y$12$1hCXOyvgXV6N5w3lZ8aYou.pRHNUMwV3/Nva7E5HWGGYssvbCCvIe', NULL, '2025-12-17 08:48:02', '2025-12-17 08:56:54'),
(46, 'Dr Syed Danish Hasan Zaidi', 'sdanishhasan@gmail.com', 1, 0.00, '2025-12-17 08:53:06', 1, '$2y$12$jQuq7u2s9wAtjV8BOAh08.GR4nS6eu5WyTBypqemj0EmFsEoddmY.', NULL, '2025-12-17 08:51:21', '2025-12-17 08:53:06'),
(47, 'Dr.Asadullah Khan', 'drasad001@gmail.com', 1, 0.00, NULL, 1, '$2y$12$v9zx01HRJbgRnJGTpKe4reoofM5C5pGSf4WPmjwWaFwUQ85r0vYFe', NULL, '2025-12-17 10:04:20', '2025-12-17 10:04:20'),
(48, 'Nasar Ayub', 'nayub5011@gmail.com', 28, 0.00, '2025-12-17 11:56:57', 1, '$2y$12$kri.TmJzU/O/rc31huGA7OrcavfIMmxauOHIlMSX1d/GmT5vdiSE2', NULL, '2025-12-17 11:56:28', '2025-12-17 11:56:57'),
(49, 'Asjed Sanaullah', 'asjedsanaullah@gmail.com', 17, 0.00, '2025-12-17 19:14:26', 1, '$2y$12$f5YgacuUNIRHkN0YqQVhL.cve4eS8eveVosu3Gpiift7VPyRnkqAe', NULL, '2025-12-17 19:14:03', '2025-12-17 19:14:26'),
(50, 'Dr Aqeel Ahmad', 'aqeel_sipra@yahoo.com', 1, 0.00, '2025-12-18 22:28:56', 1, '$2y$12$T4ZQ.4XsgZZwVLyskCfM3eFz9InMf9ha.XL6aED2M4yYtkg7Lm/W2', NULL, '2025-12-18 22:23:42', '2025-12-18 22:28:56'),
(51, 'Dr. Siham Qureshi', 'siham.qr@hotmail.com', 1, 0.00, '2025-12-18 22:58:07', 1, '$2y$12$4Wc/zdVMBBeJxJSmjtAOi.tfQ6JnIKfgZVp9BB6WQ.pTlvJN9NwjG', NULL, '2025-12-18 22:57:44', '2025-12-18 22:58:07'),
(52, 'Dr. Faysal Shehzad Roomi', 'dr.faysal@gmail.com', 1, 0.00, NULL, 1, '$2y$12$7VNj9088iRap19c.ObCVcOaEiC2FHSyKsfxcaoAkrYkM6kLBRzp4W', NULL, '2025-12-19 03:16:21', '2025-12-19 03:16:21'),
(53, 'Dr Atif mahmood', 'atifmahmood79@gmail.com', 1, 0.00, NULL, 1, '$2y$12$zPtYTO1OFvbn65NqSTp06.HoXMjQUg3NKVHBRYHg1hS0TWWbLPGjm', NULL, '2025-12-19 05:09:35', '2025-12-19 05:09:35'),
(54, 'Dr Rashid Ali Malik', 'dr.rashidali@hotmail.com', 1, 0.00, NULL, 1, '$2y$12$JQrsAHK7NjqFL5JzwahreuOPJt.uhBwmbUFFUOV1TO1A.qZRKboVa', NULL, '2025-12-19 06:13:04', '2025-12-19 06:13:04'),
(55, 'Dr. Muhammad Amer Naseem', 'dramer177@gmail.com', 5, 0.00, '2025-12-19 07:29:19', 1, '$2y$12$qjyqMkzniBLxhRzwgt.2YuootNCN40Q/Mhjq0s8uAVgh7WH5WAlPW', NULL, '2025-12-19 06:49:25', '2025-12-19 07:29:19'),
(56, 'Dr. Muhammad Anas Tahir', 'anastahir009@gmail.com', 1, 0.00, '2025-12-20 00:19:48', 1, '$2y$12$l/3oVU5tq8R4PaiY8/Mhbeitw.eKKE35NJ9QQWvS0PFNZ0X23wMT2', NULL, '2025-12-20 00:18:26', '2025-12-20 00:19:48'),
(58, 'Muhammad Haseeb Mumtaz', 'mhaseeb.mumtaz@gmail.com', 1, 0.00, '2025-12-20 00:53:16', 1, '$2y$12$2jXITeylMy6iwffzketgP.226h.ieaJE1d54DdQw9MDszAFIl7lmy', NULL, '2025-12-20 00:51:07', '2025-12-20 00:53:16'),
(59, 'Waseem Abbas', 'doctorwaseem70@yahoo.com', 1, 0.00, '2025-12-20 01:06:15', 1, '$2y$12$uHk3thDbh6gRMUoTYSpeYuNtcLE297peW4LA2BBzViVayoyZTU4lS', NULL, '2025-12-20 01:02:00', '2025-12-20 01:06:15'),
(60, 'yumna zaheer', 'yumna_zaheer@hotmail.com', 1, 0.00, NULL, 1, '$2y$12$Z7CrQi0aco0N8fgUqTE3auhgdZ2.ieUxXRoKTAiMprfenwOhV9PtG', NULL, '2025-12-20 02:10:11', '2025-12-20 02:10:11'),
(61, 'Dr Waqas Hussain', 'drwaqash@gmail.com', 1, 0.00, '2025-12-20 04:01:13', 1, '$2y$12$1jKlQ18guOuiJK4sBLEMOOCaLYw/JNmWGXTXv8VlDEux9BjRQnLkW', NULL, '2025-12-20 04:00:37', '2025-12-20 04:01:13'),
(62, 'Dr. Saira Gull', 'cabg120@hotmail.com', 1, 0.00, '2025-12-20 22:59:09', 1, '$2y$12$abxG1nTk8Exp7x5NI5TxyeHpNGedKn1CE5lqsDgR2/Qw0eUr7vRR6', NULL, '2025-12-20 22:55:28', '2025-12-20 22:59:09'),
(63, 'Prof.Dr. Muzaffar Ali Zahidi', 'muzcardio@gmail.com', 5, 0.00, NULL, 1, '$2y$12$rI.U3jYueZi.8Yk6qMD4eeRVM7HKPppRwRACs6Zv3p1DLdC1HNttG', NULL, '2025-12-21 00:46:28', '2025-12-21 00:46:28'),
(65, 'Muhammad Amer Iqbal Qureshi', 'iqbal_amer@hotmail.com', 1, 0.00, '2025-12-21 09:00:12', 1, '$2y$12$K2Q2M0nyI2fo7CC9Yk86/utrNBYJrSUJ.AxLWZihW.FAqgXS/.fd2', NULL, '2025-12-21 08:51:51', '2025-12-21 09:00:12');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_broadcasts`
--
ALTER TABLE `admin_broadcasts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `admin_broadcasts_user_id_foreign` (`user_id`);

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
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_slug_unique` (`slug`),
  ADD KEY `categories_parent_id_index` (`parent_id`),
  ADD KEY `categories_slug_index` (`slug`),
  ADD KEY `categories_is_active_sort_order_index` (`is_active`,`sort_order`);

--
-- Indexes for table `category_document`
--
ALTER TABLE `category_document`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `category_document_category_id_document_id_unique` (`category_id`,`document_id`),
  ADD KEY `category_document_category_id_index` (`category_id`),
  ADD KEY `category_document_document_id_index` (`document_id`);

--
-- Indexes for table `clinics`
--
ALTER TABLE `clinics`
  ADD PRIMARY KEY (`id`),
  ADD KEY `clinics_country_id_foreign` (`country_id`),
  ADD KEY `clinics_view_count_index` (`view_count`),
  ADD KEY `clinics_ranking_score_index` (`ranking_score`),
  ADD KEY `clinics_facility_type_index` (`facility_type`);

--
-- Indexes for table `clinic_photos`
--
ALTER TABLE `clinic_photos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `clinic_photos_clinic_id_index` (`clinic_id`),
  ADD KEY `clinic_photos_clinic_id_order_index` (`clinic_id`,`order`);

--
-- Indexes for table `clinic_service`
--
ALTER TABLE `clinic_service`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `clinic_service_clinic_id_service_id_unique` (`clinic_id`,`service_id`),
  ADD KEY `clinic_service_service_id_foreign` (`service_id`);

--
-- Indexes for table `clinic_user`
--
ALTER TABLE `clinic_user`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `clinic_user_clinic_id_user_id_unique` (`clinic_id`,`user_id`),
  ADD KEY `clinic_user_user_id_foreign` (`user_id`);

--
-- Indexes for table `connections`
--
ALTER TABLE `connections`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `connections_requester_id_recipient_id_unique` (`requester_id`,`recipient_id`),
  ADD KEY `connections_recipient_id_status_index` (`recipient_id`,`status`),
  ADD KEY `connections_requester_id_status_index` (`requester_id`,`status`);

--
-- Indexes for table `countries`
--
ALTER TABLE `countries`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `countries_code_unique` (`code`),
  ADD UNIQUE KEY `countries_iso2_unique` (`iso2`);

--
-- Indexes for table `documents`
--
ALTER TABLE `documents`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `documents_slug_unique` (`slug`),
  ADD KEY `documents_user_id_index` (`user_id`),
  ADD KEY `documents_slug_index` (`slug`),
  ADD KEY `documents_is_approved_is_public_index` (`is_approved`,`is_public`),
  ADD KEY `documents_file_type_index` (`file_type`),
  ADD KEY `documents_published_at_index` (`published_at`),
  ADD KEY `documents_download_count_index` (`download_count`);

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
-- Indexes for table `leads`
--
ALTER TABLE `leads`
  ADD PRIMARY KEY (`id`),
  ADD KEY `leads_user_id_foreign` (`user_id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `messages_receiver_id_foreign` (`receiver_id`),
  ADD KEY `messages_sender_id_receiver_id_index` (`sender_id`,`receiver_id`),
  ADD KEY `messages_read_at_index` (`read_at`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  ADD KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  ADD KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `notifications_user_id_read_at_index` (`user_id`,`read_at`),
  ADD KEY `notifications_user_id_created_at_index` (`user_id`,`created_at`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `posts_user_id_created_at_index` (`user_id`,`created_at`),
  ADD KEY `posts_visibility_index` (`visibility`);

--
-- Indexes for table `post_comments`
--
ALTER TABLE `post_comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `post_comments_user_id_foreign` (`user_id`),
  ADD KEY `post_comments_post_id_created_at_index` (`post_id`,`created_at`),
  ADD KEY `post_comments_parent_id_index` (`parent_id`);

--
-- Indexes for table `post_reactions`
--
ALTER TABLE `post_reactions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `post_reactions_user_id_post_id_unique` (`user_id`,`post_id`),
  ADD KEY `post_reactions_post_id_index` (`post_id`);

--
-- Indexes for table `professional_roles`
--
ALTER TABLE `professional_roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `professional_roles_name_unique` (`name`),
  ADD UNIQUE KEY `professional_roles_slug_unique` (`slug`);

--
-- Indexes for table `profiles`
--
ALTER TABLE `profiles`
  ADD PRIMARY KEY (`id`),
  ADD KEY `profiles_user_id_foreign` (`user_id`),
  ADD KEY `profiles_country_id_foreign` (`country_id`),
  ADD KEY `profiles_view_count_index` (`view_count`),
  ADD KEY `profiles_profile_score_index` (`profile_score`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`role_id`),
  ADD KEY `role_has_permissions_role_id_foreign` (`role_id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `services_slug_unique` (`slug`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `specialties`
--
ALTER TABLE `specialties`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `specialties_name_unique` (`name`);

--
-- Indexes for table `specialty_user`
--
ALTER TABLE `specialty_user`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `specialty_user_specialty_id_user_id_unique` (`specialty_id`,`user_id`),
  ADD KEY `specialty_user_user_id_foreign` (`user_id`);

--
-- Indexes for table `subscriptions`
--
ALTER TABLE `subscriptions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `subscriptions_subscription_plan_id_foreign` (`subscription_plan_id`),
  ADD KEY `subscriptions_subscribable_type_subscribable_id_index` (`subscribable_type`,`subscribable_id`),
  ADD KEY `subscriptions_status_index` (`status`),
  ADD KEY `subscriptions_ends_at_index` (`ends_at`);

--
-- Indexes for table `subscription_plans`
--
ALTER TABLE `subscription_plans`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `subscription_plans_slug_unique` (`slug`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD KEY `users_professional_role_id_foreign` (`professional_role_id`),
  ADD KEY `users_ranking_score_index` (`ranking_score`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_broadcasts`
--
ALTER TABLE `admin_broadcasts`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `category_document`
--
ALTER TABLE `category_document`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `clinics`
--
ALTER TABLE `clinics`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `clinic_photos`
--
ALTER TABLE `clinic_photos`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `clinic_service`
--
ALTER TABLE `clinic_service`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=106;

--
-- AUTO_INCREMENT for table `clinic_user`
--
ALTER TABLE `clinic_user`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=80;

--
-- AUTO_INCREMENT for table `connections`
--
ALTER TABLE `connections`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=149;

--
-- AUTO_INCREMENT for table `countries`
--
ALTER TABLE `countries`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `documents`
--
ALTER TABLE `documents`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `leads`
--
ALTER TABLE `leads`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `posts`
--
ALTER TABLE `posts`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `post_comments`
--
ALTER TABLE `post_comments`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=67;

--
-- AUTO_INCREMENT for table `post_reactions`
--
ALTER TABLE `post_reactions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=136;

--
-- AUTO_INCREMENT for table `professional_roles`
--
ALTER TABLE `professional_roles`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT for table `profiles`
--
ALTER TABLE `profiles`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `specialties`
--
ALTER TABLE `specialties`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- AUTO_INCREMENT for table `specialty_user`
--
ALTER TABLE `specialty_user`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=157;

--
-- AUTO_INCREMENT for table `subscriptions`
--
ALTER TABLE `subscriptions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `subscription_plans`
--
ALTER TABLE `subscription_plans`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=66;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `admin_broadcasts`
--
ALTER TABLE `admin_broadcasts`
  ADD CONSTRAINT `admin_broadcasts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `categories`
--
ALTER TABLE `categories`
  ADD CONSTRAINT `categories_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `category_document`
--
ALTER TABLE `category_document`
  ADD CONSTRAINT `category_document_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `category_document_document_id_foreign` FOREIGN KEY (`document_id`) REFERENCES `documents` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `clinics`
--
ALTER TABLE `clinics`
  ADD CONSTRAINT `clinics_country_id_foreign` FOREIGN KEY (`country_id`) REFERENCES `countries` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `clinic_photos`
--
ALTER TABLE `clinic_photos`
  ADD CONSTRAINT `clinic_photos_clinic_id_foreign` FOREIGN KEY (`clinic_id`) REFERENCES `clinics` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `clinic_service`
--
ALTER TABLE `clinic_service`
  ADD CONSTRAINT `clinic_service_clinic_id_foreign` FOREIGN KEY (`clinic_id`) REFERENCES `clinics` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `clinic_service_service_id_foreign` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `clinic_user`
--
ALTER TABLE `clinic_user`
  ADD CONSTRAINT `clinic_user_clinic_id_foreign` FOREIGN KEY (`clinic_id`) REFERENCES `clinics` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `clinic_user_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `connections`
--
ALTER TABLE `connections`
  ADD CONSTRAINT `connections_recipient_id_foreign` FOREIGN KEY (`recipient_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `connections_requester_id_foreign` FOREIGN KEY (`requester_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `documents`
--
ALTER TABLE `documents`
  ADD CONSTRAINT `documents_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `leads`
--
ALTER TABLE `leads`
  ADD CONSTRAINT `leads_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `messages_receiver_id_foreign` FOREIGN KEY (`receiver_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `messages_sender_id_foreign` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `posts`
--
ALTER TABLE `posts`
  ADD CONSTRAINT `posts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `post_comments`
--
ALTER TABLE `post_comments`
  ADD CONSTRAINT `post_comments_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `post_comments` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `post_comments_post_id_foreign` FOREIGN KEY (`post_id`) REFERENCES `posts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `post_comments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `post_reactions`
--
ALTER TABLE `post_reactions`
  ADD CONSTRAINT `post_reactions_post_id_foreign` FOREIGN KEY (`post_id`) REFERENCES `posts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `post_reactions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `profiles`
--
ALTER TABLE `profiles`
  ADD CONSTRAINT `profiles_country_id_foreign` FOREIGN KEY (`country_id`) REFERENCES `countries` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `profiles_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `specialty_user`
--
ALTER TABLE `specialty_user`
  ADD CONSTRAINT `specialty_user_specialty_id_foreign` FOREIGN KEY (`specialty_id`) REFERENCES `specialties` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `specialty_user_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `subscriptions`
--
ALTER TABLE `subscriptions`
  ADD CONSTRAINT `subscriptions_subscription_plan_id_foreign` FOREIGN KEY (`subscription_plan_id`) REFERENCES `subscription_plans` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_professional_role_id_foreign` FOREIGN KEY (`professional_role_id`) REFERENCES `professional_roles` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
