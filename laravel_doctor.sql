-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 15, 2026 at 08:43 AM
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
-- Database: `laravel_doctor`
--

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `doctor_id` bigint(20) UNSIGNED NOT NULL,
  `patient_id` bigint(20) UNSIGNED NOT NULL,
  `scheduled_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `status` enum('scheduled','completed','cancelled') NOT NULL DEFAULT 'scheduled',
  `reason` text DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `blogcategories`
--

CREATE TABLE `blogcategories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `blogcategories`
--

INSERT INTO `blogcategories` (`id`, `name`, `slug`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Health Tips', 'health-tips', 0, '2026-03-16 06:27:47', '2026-03-16 06:27:47'),
(2, 'Medical News', 'medical-news', 0, '2026-03-16 06:27:47', '2026-03-16 06:27:47'),
(3, 'Patient Care', 'patient-care', 0, '2026-03-16 06:27:47', '2026-03-16 06:27:47'),
(4, 'Nutrition & Diet', 'nutrition-diet', 0, '2026-03-16 06:27:47', '2026-03-16 06:27:47'),
(5, 'Mental Health', 'mental-health', 0, '2026-03-16 06:27:47', '2026-03-16 06:27:47'),
(6, 'Disease Awareness', 'disease-awareness', 0, '2026-03-16 06:27:47', '2026-03-16 06:27:47');

-- --------------------------------------------------------

--
-- Table structure for table `blogs`
--

CREATE TABLE `blogs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `blogcat_id` int(11) NOT NULL,
  `popular` tinyint(1) NOT NULL DEFAULT 0,
  `user_id` int(11) DEFAULT NULL,
  `post_title` varchar(255) DEFAULT NULL,
  `post_slug` varchar(255) DEFAULT NULL,
  `post_image` varchar(255) DEFAULT NULL,
  `short_descp` text DEFAULT NULL,
  `long_descp` text DEFAULT NULL,
  `post_tags` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `blogs`
--

INSERT INTO `blogs` (`id`, `blogcat_id`, `popular`, `user_id`, `post_title`, `post_slug`, `post_image`, `short_descp`, `long_descp`, `post_tags`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, '10 Daily Habits for a Healthy Heart', '10-daily-habits-for-a-healthy-heart', 'upload/blog/heart-health.jpg', 'Simple daily habits that can improve your heart health.', 'Maintaining a healthy heart requires consistent lifestyle habits including regular exercise, balanced nutrition, proper sleep, and stress management.', 'heart health,exercise,healthy lifestyle', 0, '2026-03-16 06:27:47', '2026-03-17 06:11:14'),
(2, 4, 0, 1, 'Best Foods for Boosting Your Immunity', 'best-foods-for-boosting-your-immunity', 'upload/blog/immunity-food.jpg', 'Nutrition plays an important role in strengthening the immune system.', 'Foods rich in vitamins C, D, zinc, and antioxidants can significantly enhance your immune defense against infections.', 'nutrition,healthy lifestyle', 1, '2026-03-16 06:27:47', '2026-03-16 06:27:47'),
(3, 6, 1, 1, 'Understanding Diabetes: Symptoms and Prevention', 'understanding-diabetes-symptoms-and-prevention', 'upload/blog/diabetes-awareness.jpg', 'Learn about early signs of diabetes and how to prevent it.', 'Diabetes is a chronic condition affecting millions worldwide. Early detection and lifestyle changes are essential for managing and preventing complications.', 'diabetes,preventive health', 1, '2026-03-16 06:27:47', '2026-03-16 06:27:47'),
(4, 5, 0, 1, 'How Stress Affects Your Mental Health', 'how-stress-affects-your-mental-health', 'upload/blog/stress-health.jpg', 'Chronic stress can lead to mental and physical health problems.', 'Stress management techniques like meditation, exercise, and proper sleep can significantly improve mental well-being.', 'mental wellness,healthy lifestyle', 1, '2026-03-16 06:27:47', '2026-03-16 06:27:47'),
(5, 2, 0, 1, 'Latest Advances in Medical Technology', 'latest-advances-in-medical-technology', 'upload/blog/medical-tech.jpg', 'Modern hospitals are adopting advanced technology for better patient care.', 'From robotic surgery to AI-based diagnostics, medical technology is transforming the healthcare industry.', 'medical news,hospital care', 1, '2026-03-16 06:27:47', '2026-03-16 06:27:47');

-- --------------------------------------------------------

--
-- Table structure for table `blogtags`
--

CREATE TABLE `blogtags` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `blogtags`
--

INSERT INTO `blogtags` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES
(1, 'heart health', 'heart-health', '2026-03-16 06:27:47', '2026-03-16 06:27:47'),
(2, 'covid-19', 'covid-19', '2026-03-16 06:27:47', '2026-03-16 06:27:47'),
(3, 'diabetes', 'diabetes', '2026-03-16 06:27:47', '2026-03-16 06:27:47'),
(4, 'healthy lifestyle', 'healthy-lifestyle', '2026-03-16 06:27:47', '2026-03-16 06:27:47'),
(5, 'nutrition', 'nutrition', '2026-03-16 06:27:47', '2026-03-16 06:27:47'),
(6, 'mental wellness', 'mental-wellness', '2026-03-16 06:27:47', '2026-03-16 06:27:47'),
(7, 'exercise', 'exercise', '2026-03-16 06:27:47', '2026-03-16 06:27:47'),
(8, 'hospital care', 'hospital-care', '2026-03-16 06:27:47', '2026-03-16 06:27:47'),
(9, 'preventive health', 'preventive-health', '2026-03-16 06:27:47', '2026-03-16 06:27:47');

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
('laravel_cache_spatie.permission.cache', 'a:3:{s:5:\"alias\";a:5:{s:1:\"a\";s:2:\"id\";s:1:\"b\";s:4:\"name\";s:1:\"c\";s:10:\"group_name\";s:1:\"d\";s:10:\"guard_name\";s:1:\"r\";s:5:\"roles\";}s:11:\"permissions\";a:120:{i:0;a:5:{s:1:\"a\";i:1;s:1:\"b\";s:9:\"smtp.menu\";s:1:\"c\";s:4:\"smtp\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:1;a:5:{s:1:\"a\";i:2;s:1:\"b\";s:12:\"smtp.setting\";s:1:\"c\";s:4:\"smtp\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:2;a:5:{s:1:\"a\";i:3;s:1:\"b\";s:9:\"site.menu\";s:1:\"c\";s:4:\"site\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:3;a:5:{s:1:\"a\";i:4;s:1:\"b\";s:12:\"site.setting\";s:1:\"c\";s:4:\"site\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:4;a:5:{s:1:\"a\";i:5;s:1:\"b\";s:9:\"role.menu\";s:1:\"c\";s:4:\"role\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:5;a:5:{s:1:\"a\";i:6;s:1:\"b\";s:10:\"role.index\";s:1:\"c\";s:4:\"role\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:6;a:5:{s:1:\"a\";i:7;s:1:\"b\";s:11:\"role.create\";s:1:\"c\";s:4:\"role\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:7;a:5:{s:1:\"a\";i:8;s:1:\"b\";s:9:\"role.edit\";s:1:\"c\";s:4:\"role\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:8;a:5:{s:1:\"a\";i:9;s:1:\"b\";s:11:\"role.delete\";s:1:\"c\";s:4:\"role\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:9;a:5:{s:1:\"a\";i:10;s:1:\"b\";s:16:\"permission.index\";s:1:\"c\";s:4:\"role\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:10;a:5:{s:1:\"a\";i:11;s:1:\"b\";s:17:\"permission.create\";s:1:\"c\";s:4:\"role\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:11;a:5:{s:1:\"a\";i:12;s:1:\"b\";s:15:\"permission.edit\";s:1:\"c\";s:4:\"role\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:12;a:5:{s:1:\"a\";i:13;s:1:\"b\";s:17:\"permission.delete\";s:1:\"c\";s:4:\"role\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:13;a:5:{s:1:\"a\";i:14;s:1:\"b\";s:20:\"add.roles.permission\";s:1:\"c\";s:4:\"role\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:14;a:5:{s:1:\"a\";i:15;s:1:\"b\";s:20:\"all.roles.permission\";s:1:\"c\";s:4:\"role\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:15;a:5:{s:1:\"a\";i:16;s:1:\"b\";s:10:\"admin.menu\";s:1:\"c\";s:5:\"admin\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:16;a:5:{s:1:\"a\";i:17;s:1:\"b\";s:9:\"all.admin\";s:1:\"c\";s:5:\"admin\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:17;a:5:{s:1:\"a\";i:18;s:1:\"b\";s:9:\"add.admin\";s:1:\"c\";s:5:\"admin\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:18;a:5:{s:1:\"a\";i:19;s:1:\"b\";s:9:\"all.users\";s:1:\"c\";s:5:\"admin\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:19;a:5:{s:1:\"a\";i:20;s:1:\"b\";s:17:\"image_preset.menu\";s:1:\"c\";s:12:\"image_preset\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:20;a:5:{s:1:\"a\";i:21;s:1:\"b\";s:18:\"image_preset.index\";s:1:\"c\";s:12:\"image_preset\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:21;a:5:{s:1:\"a\";i:22;s:1:\"b\";s:19:\"image_preset.create\";s:1:\"c\";s:12:\"image_preset\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:22;a:5:{s:1:\"a\";i:23;s:1:\"b\";s:17:\"image_preset.edit\";s:1:\"c\";s:12:\"image_preset\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:23;a:5:{s:1:\"a\";i:24;s:1:\"b\";s:19:\"image_preset.status\";s:1:\"c\";s:12:\"image_preset\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:24;a:5:{s:1:\"a\";i:25;s:1:\"b\";s:19:\"image_preset.delete\";s:1:\"c\";s:12:\"image_preset\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:25;a:5:{s:1:\"a\";i:26;s:1:\"b\";s:11:\"module.menu\";s:1:\"c\";s:6:\"module\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:26;a:5:{s:1:\"a\";i:27;s:1:\"b\";s:12:\"module.index\";s:1:\"c\";s:6:\"module\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:27;a:5:{s:1:\"a\";i:28;s:1:\"b\";s:13:\"module.create\";s:1:\"c\";s:6:\"module\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:28;a:5:{s:1:\"a\";i:29;s:1:\"b\";s:13:\"module.delete\";s:1:\"c\";s:6:\"module\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:29;a:5:{s:1:\"a\";i:30;s:1:\"b\";s:10:\"pages.menu\";s:1:\"c\";s:5:\"pages\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:30;a:5:{s:1:\"a\";i:31;s:1:\"b\";s:12:\"pages.create\";s:1:\"c\";s:5:\"pages\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:31;a:5:{s:1:\"a\";i:32;s:1:\"b\";s:11:\"pages.index\";s:1:\"c\";s:5:\"pages\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:32;a:5:{s:1:\"a\";i:33;s:1:\"b\";s:10:\"pages.edit\";s:1:\"c\";s:5:\"pages\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:33;a:5:{s:1:\"a\";i:34;s:1:\"b\";s:12:\"pages.status\";s:1:\"c\";s:5:\"pages\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:34;a:5:{s:1:\"a\";i:35;s:1:\"b\";s:12:\"pages.delete\";s:1:\"c\";s:5:\"pages\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:35;a:5:{s:1:\"a\";i:36;s:1:\"b\";s:9:\"blog.menu\";s:1:\"c\";s:4:\"post\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:36;a:5:{s:1:\"a\";i:37;s:1:\"b\";s:10:\"blog.index\";s:1:\"c\";s:4:\"post\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:37;a:5:{s:1:\"a\";i:38;s:1:\"b\";s:11:\"blog.create\";s:1:\"c\";s:4:\"post\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:38;a:5:{s:1:\"a\";i:39;s:1:\"b\";s:9:\"blog.edit\";s:1:\"c\";s:4:\"post\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:39;a:5:{s:1:\"a\";i:40;s:1:\"b\";s:11:\"blog.delete\";s:1:\"c\";s:4:\"post\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:40;a:5:{s:1:\"a\";i:41;s:1:\"b\";s:8:\"tag.menu\";s:1:\"c\";s:3:\"tag\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:41;a:5:{s:1:\"a\";i:42;s:1:\"b\";s:9:\"tag.index\";s:1:\"c\";s:3:\"tag\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:42;a:5:{s:1:\"a\";i:43;s:1:\"b\";s:10:\"tag.create\";s:1:\"c\";s:3:\"tag\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:43;a:5:{s:1:\"a\";i:44;s:1:\"b\";s:8:\"tag.edit\";s:1:\"c\";s:3:\"tag\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:44;a:5:{s:1:\"a\";i:45;s:1:\"b\";s:10:\"tag.delete\";s:1:\"c\";s:3:\"tag\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:45;a:5:{s:1:\"a\";i:46;s:1:\"b\";s:10:\"menus.menu\";s:1:\"c\";s:5:\"menus\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:46;a:5:{s:1:\"a\";i:47;s:1:\"b\";s:11:\"menus.index\";s:1:\"c\";s:5:\"menus\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:47;a:5:{s:1:\"a\";i:48;s:1:\"b\";s:12:\"menus.create\";s:1:\"c\";s:5:\"menus\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:48;a:5:{s:1:\"a\";i:49;s:1:\"b\";s:10:\"menus.edit\";s:1:\"c\";s:5:\"menus\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:49;a:5:{s:1:\"a\";i:50;s:1:\"b\";s:12:\"menus.delete\";s:1:\"c\";s:5:\"menus\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:50;a:5:{s:1:\"a\";i:51;s:1:\"b\";s:12:\"menus.status\";s:1:\"c\";s:5:\"menus\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:51;a:5:{s:1:\"a\";i:52;s:1:\"b\";s:14:\"menugroup.menu\";s:1:\"c\";s:9:\"menugroup\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:52;a:5:{s:1:\"a\";i:53;s:1:\"b\";s:15:\"menugroup.index\";s:1:\"c\";s:9:\"menugroup\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:53;a:5:{s:1:\"a\";i:54;s:1:\"b\";s:16:\"menugroup.create\";s:1:\"c\";s:9:\"menugroup\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:54;a:5:{s:1:\"a\";i:55;s:1:\"b\";s:14:\"menugroup.edit\";s:1:\"c\";s:9:\"menugroup\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:55;a:5:{s:1:\"a\";i:56;s:1:\"b\";s:16:\"menugroup.delete\";s:1:\"c\";s:9:\"menugroup\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:56;a:5:{s:1:\"a\";i:57;s:1:\"b\";s:17:\"blogcategory.menu\";s:1:\"c\";s:12:\"blogcategory\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:57;a:5:{s:1:\"a\";i:58;s:1:\"b\";s:19:\"blogcategory.create\";s:1:\"c\";s:12:\"blogcategory\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:58;a:5:{s:1:\"a\";i:59;s:1:\"b\";s:18:\"blogcategory.index\";s:1:\"c\";s:12:\"blogcategory\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:59;a:5:{s:1:\"a\";i:60;s:1:\"b\";s:17:\"blogcategory.edit\";s:1:\"c\";s:12:\"blogcategory\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:60;a:5:{s:1:\"a\";i:61;s:1:\"b\";s:19:\"blogcategory.delete\";s:1:\"c\";s:12:\"blogcategory\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:61;a:5:{s:1:\"a\";i:62;s:1:\"b\";s:19:\"blogcategory.status\";s:1:\"c\";s:12:\"blogcategory\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:62;a:5:{s:1:\"a\";i:63;s:1:\"b\";s:13:\"category.menu\";s:1:\"c\";s:4:\"post\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:63;a:5:{s:1:\"a\";i:64;s:1:\"b\";s:14:\"category.index\";s:1:\"c\";s:4:\"post\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:64;a:5:{s:1:\"a\";i:65;s:1:\"b\";s:15:\"category.create\";s:1:\"c\";s:4:\"post\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:65;a:5:{s:1:\"a\";i:66;s:1:\"b\";s:13:\"category.edit\";s:1:\"c\";s:4:\"post\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:66;a:5:{s:1:\"a\";i:67;s:1:\"b\";s:15:\"category.delete\";s:1:\"c\";s:4:\"post\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:67;a:5:{s:1:\"a\";i:68;s:1:\"b\";s:14:\"megamenu.index\";s:1:\"c\";s:8:\"megamenu\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:68;a:5:{s:1:\"a\";i:69;s:1:\"b\";s:15:\"megamenu.create\";s:1:\"c\";s:8:\"megamenu\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:69;a:5:{s:1:\"a\";i:70;s:1:\"b\";s:13:\"megamenu.edit\";s:1:\"c\";s:8:\"megamenu\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:70;a:5:{s:1:\"a\";i:71;s:1:\"b\";s:15:\"megamenu.delete\";s:1:\"c\";s:8:\"megamenu\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:71;a:5:{s:1:\"a\";i:72;s:1:\"b\";s:15:\"megamenu.status\";s:1:\"c\";s:8:\"megamenu\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:72;a:5:{s:1:\"a\";i:73;s:1:\"b\";s:14:\"locations.menu\";s:1:\"c\";s:9:\"locations\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:73;a:5:{s:1:\"a\";i:74;s:1:\"b\";s:16:\"locations.create\";s:1:\"c\";s:9:\"locations\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:74;a:5:{s:1:\"a\";i:75;s:1:\"b\";s:15:\"locations.index\";s:1:\"c\";s:9:\"locations\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:75;a:5:{s:1:\"a\";i:76;s:1:\"b\";s:14:\"locations.edit\";s:1:\"c\";s:9:\"locations\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:76;a:5:{s:1:\"a\";i:77;s:1:\"b\";s:16:\"locations.status\";s:1:\"c\";s:9:\"locations\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:77;a:5:{s:1:\"a\";i:78;s:1:\"b\";s:16:\"locations.delete\";s:1:\"c\";s:9:\"locations\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:78;a:5:{s:1:\"a\";i:79;s:1:\"b\";s:16:\"specialties.menu\";s:1:\"c\";s:11:\"specialties\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:79;a:5:{s:1:\"a\";i:80;s:1:\"b\";s:18:\"specialties.create\";s:1:\"c\";s:11:\"specialties\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:80;a:5:{s:1:\"a\";i:81;s:1:\"b\";s:17:\"specialties.index\";s:1:\"c\";s:11:\"specialties\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:81;a:5:{s:1:\"a\";i:82;s:1:\"b\";s:16:\"specialties.edit\";s:1:\"c\";s:11:\"specialties\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:82;a:5:{s:1:\"a\";i:83;s:1:\"b\";s:18:\"specialties.status\";s:1:\"c\";s:11:\"specialties\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:83;a:5:{s:1:\"a\";i:84;s:1:\"b\";s:18:\"specialties.delete\";s:1:\"c\";s:11:\"specialties\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:84;a:5:{s:1:\"a\";i:85;s:1:\"b\";s:12:\"doctors.menu\";s:1:\"c\";s:7:\"doctors\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:85;a:5:{s:1:\"a\";i:86;s:1:\"b\";s:14:\"doctors.create\";s:1:\"c\";s:7:\"doctors\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:86;a:5:{s:1:\"a\";i:87;s:1:\"b\";s:13:\"doctors.index\";s:1:\"c\";s:7:\"doctors\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:87;a:5:{s:1:\"a\";i:88;s:1:\"b\";s:12:\"doctors.edit\";s:1:\"c\";s:7:\"doctors\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:88;a:5:{s:1:\"a\";i:89;s:1:\"b\";s:14:\"doctors.status\";s:1:\"c\";s:7:\"doctors\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:89;a:5:{s:1:\"a\";i:90;s:1:\"b\";s:14:\"doctors.delete\";s:1:\"c\";s:7:\"doctors\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:90;a:5:{s:1:\"a\";i:91;s:1:\"b\";s:14:\"hospitals.menu\";s:1:\"c\";s:9:\"hospitals\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:91;a:5:{s:1:\"a\";i:92;s:1:\"b\";s:16:\"hospitals.create\";s:1:\"c\";s:9:\"hospitals\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:92;a:5:{s:1:\"a\";i:93;s:1:\"b\";s:15:\"hospitals.index\";s:1:\"c\";s:9:\"hospitals\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:93;a:5:{s:1:\"a\";i:94;s:1:\"b\";s:14:\"hospitals.edit\";s:1:\"c\";s:9:\"hospitals\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:94;a:5:{s:1:\"a\";i:95;s:1:\"b\";s:16:\"hospitals.status\";s:1:\"c\";s:9:\"hospitals\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:95;a:5:{s:1:\"a\";i:96;s:1:\"b\";s:16:\"hospitals.delete\";s:1:\"c\";s:9:\"hospitals\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:96;a:5:{s:1:\"a\";i:97;s:1:\"b\";s:21:\"doctoreducations.menu\";s:1:\"c\";s:16:\"doctoreducations\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:97;a:5:{s:1:\"a\";i:98;s:1:\"b\";s:23:\"doctoreducations.create\";s:1:\"c\";s:16:\"doctoreducations\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:98;a:5:{s:1:\"a\";i:99;s:1:\"b\";s:22:\"doctoreducations.index\";s:1:\"c\";s:16:\"doctoreducations\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:99;a:5:{s:1:\"a\";i:100;s:1:\"b\";s:21:\"doctoreducations.edit\";s:1:\"c\";s:16:\"doctoreducations\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:100;a:5:{s:1:\"a\";i:101;s:1:\"b\";s:23:\"doctoreducations.status\";s:1:\"c\";s:16:\"doctoreducations\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:101;a:5:{s:1:\"a\";i:102;s:1:\"b\";s:23:\"doctoreducations.delete\";s:1:\"c\";s:16:\"doctoreducations\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:102;a:5:{s:1:\"a\";i:103;s:1:\"b\";s:17:\"appointments.menu\";s:1:\"c\";s:12:\"appointments\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:103;a:5:{s:1:\"a\";i:104;s:1:\"b\";s:19:\"appointments.create\";s:1:\"c\";s:12:\"appointments\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:104;a:5:{s:1:\"a\";i:105;s:1:\"b\";s:18:\"appointments.index\";s:1:\"c\";s:12:\"appointments\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:105;a:5:{s:1:\"a\";i:106;s:1:\"b\";s:17:\"appointments.edit\";s:1:\"c\";s:12:\"appointments\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:106;a:5:{s:1:\"a\";i:107;s:1:\"b\";s:19:\"appointments.status\";s:1:\"c\";s:12:\"appointments\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:107;a:5:{s:1:\"a\";i:108;s:1:\"b\";s:19:\"appointments.delete\";s:1:\"c\";s:12:\"appointments\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:108;a:5:{s:1:\"a\";i:109;s:1:\"b\";s:13:\"services.menu\";s:1:\"c\";s:8:\"services\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:109;a:5:{s:1:\"a\";i:110;s:1:\"b\";s:15:\"services.create\";s:1:\"c\";s:8:\"services\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:110;a:5:{s:1:\"a\";i:111;s:1:\"b\";s:14:\"services.index\";s:1:\"c\";s:8:\"services\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:111;a:5:{s:1:\"a\";i:112;s:1:\"b\";s:13:\"services.edit\";s:1:\"c\";s:8:\"services\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:112;a:5:{s:1:\"a\";i:113;s:1:\"b\";s:15:\"services.status\";s:1:\"c\";s:8:\"services\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:113;a:5:{s:1:\"a\";i:114;s:1:\"b\";s:15:\"services.delete\";s:1:\"c\";s:8:\"services\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:114;a:5:{s:1:\"a\";i:121;s:1:\"b\";s:13:\"facility.menu\";s:1:\"c\";s:8:\"facility\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:115;a:5:{s:1:\"a\";i:122;s:1:\"b\";s:15:\"facility.create\";s:1:\"c\";s:8:\"facility\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:116;a:5:{s:1:\"a\";i:123;s:1:\"b\";s:14:\"facility.index\";s:1:\"c\";s:8:\"facility\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:117;a:5:{s:1:\"a\";i:124;s:1:\"b\";s:13:\"facility.edit\";s:1:\"c\";s:8:\"facility\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:118;a:5:{s:1:\"a\";i:125;s:1:\"b\";s:15:\"facility.status\";s:1:\"c\";s:8:\"facility\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:119;a:5:{s:1:\"a\";i:126;s:1:\"b\";s:15:\"facility.delete\";s:1:\"c\";s:8:\"facility\";s:1:\"d\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}}s:5:\"roles\";a:1:{i:0;a:3:{s:1:\"a\";i:1;s:1:\"b\";s:10:\"SuperAdmin\";s:1:\"d\";s:3:\"web\";}}}', 1776321634);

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
-- Table structure for table `doctors`
--

CREATE TABLE `doctors` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `first_name` varchar(255) NOT NULL,
  `middle_name` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `gender` enum('male','female','other') DEFAULT NULL,
  `hospital_id` bigint(20) UNSIGNED NOT NULL,
  `specialty_ids` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`specialty_ids`)),
  `service_ids` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`service_ids`)),
  `education_ids` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`education_ids`)),
  `consultation_price` decimal(8,2) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `short_description` varchar(255) DEFAULT NULL,
  `text` text DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `rating` decimal(8,2) NOT NULL DEFAULT 0.00,
  `featured` tinyint(1) NOT NULL DEFAULT 0,
  `profile_image` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `doctors`
--

INSERT INTO `doctors` (`id`, `first_name`, `middle_name`, `last_name`, `slug`, `email`, `phone`, `gender`, `hospital_id`, `specialty_ids`, `service_ids`, `education_ids`, `consultation_price`, `address`, `short_description`, `text`, `bio`, `rating`, `featured`, `profile_image`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Rajesh', '', 'Sharma', 'rajesh-sharma', 'rajesh.sharma@example.com', '9876543210', 'male', 1, '[1,2]', '[1,3]', '[1]', 800.00, 'New Delhi, India', 'Senior cardiologist with 15 years of experience.', 'Dr. Rajesh Sharma specializes in treating heart diseases and cardiovascular disorders.', 'MBBS, MD (Cardiology). Practicing cardiology for more than 15 years.', 4.80, 1, '', 0, '2026-03-16 06:38:25', '2026-03-16 06:38:25'),
(2, 'Priya', '', 'Mehta', 'priya-mehta', 'priya.mehta@example.com', '9876543211', 'female', 1, '[3]', '[2]', '[2]', 700.00, 'Mumbai, India', 'Experienced pediatric specialist.', 'Dr. Priya Mehta focuses on child healthcare and pediatric treatments.', 'MBBS, MD (Pediatrics). 10 years experience treating children.', 4.70, 0, '', 0, '2026-03-16 06:38:25', '2026-03-16 06:38:25'),
(3, 'Amit', '', 'Gupta', 'amit-gupta', 'amit.gupta@example.com', '9876543212', 'male', 1, '[4]', '[3]', '[3]', 900.00, 'Lucknow, India', 'Orthopedic surgeon specializing in joint replacement.', 'Dr. Amit Gupta is known for advanced orthopedic surgeries.', 'MBBS, MS (Orthopedics). 12 years of surgical experience.', 4.60, 1, '', 0, '2026-03-16 06:38:25', '2026-03-16 06:38:25');

-- --------------------------------------------------------

--
-- Table structure for table `educations`
--

CREATE TABLE `educations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `doctor_id` bigint(20) UNSIGNED NOT NULL,
  `degree` varchar(255) NOT NULL,
  `institution` varchar(255) NOT NULL,
  `field_of_study` varchar(255) DEFAULT NULL,
  `year_completed` year(4) DEFAULT NULL,
  `text` text DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `educations`
--

INSERT INTO `educations` (`id`, `doctor_id`, `degree`, `institution`, `field_of_study`, `year_completed`, `text`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 'MBBS', 'All India Institute of Medical Sciences (AIIMS)', 'Medicine', '2008', 'Completed undergraduate medical training with distinction.', 1, '2026-03-16 12:30:48', '2026-03-16 12:30:48'),
(2, 1, 'MD', 'Delhi University', 'Cardiology', '2012', 'Specialized training in cardiovascular diseases.', 1, '2026-03-16 12:30:48', '2026-03-16 12:30:48'),
(3, 2, 'MBBS', 'King George Medical University', 'Medicine', '2010', 'Medical education with focus on pediatrics.', 1, '2026-03-16 12:30:48', '2026-03-16 12:30:48'),
(4, 2, 'MD', 'PGIMER Chandigarh', 'Pediatrics', '2014', 'Advanced specialization in child healthcare.', 1, '2026-03-16 12:30:48', '2026-03-16 12:30:48'),
(5, 3, 'MBBS', 'Banaras Hindu University', 'Medicine', '2009', 'Undergraduate medical training.', 1, '2026-03-16 12:30:48', '2026-03-16 12:30:48'),
(6, 3, 'MS', 'Armed Forces Medical College', 'Orthopedics', '2013', 'Specialized training in orthopedic surgery.', 1, '2026-03-16 12:30:48', '2026-03-16 12:30:48');

-- --------------------------------------------------------

--
-- Table structure for table `facilities`
--

CREATE TABLE `facilities` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `icon` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `status` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `facilities`
--

INSERT INTO `facilities` (`id`, `name`, `icon`, `description`, `status`) VALUES
(1, '24x7 Emergency', 'fa fa-ambulance', '24 hours emergency medical services available.', 1),
(2, 'ICU', 'fa fa-heartbeat', 'Advanced intensive care unit facility.', 1),
(3, 'Pharmacy', 'fa fa-medkit', 'In-house pharmacy with all essential medicines.', 1),
(4, 'Laboratory', 'fa fa-flask', 'Fully equipped diagnostic laboratory.', 1),
(5, 'Ambulance', 'fa fa-truck-medical', 'Emergency ambulance service available.', 0),
(6, '24x7 Emergency', 'fa fa-ambulance', '24 hours emergency medical services available.', 1),
(7, 'ICU', 'fa fa-heartbeat', 'Advanced intensive care unit facility.', 1),
(8, 'Pharmacy', 'fa fa-medkit', 'In-house pharmacy with all essential medicines.', 1),
(9, 'Laboratory', 'fa fa-flask', 'Fully equipped diagnostic laboratory.', 1),
(10, 'Ambulance', 'fa fa-truck-medical', 'Emergency ambulance service available.', 0);

-- --------------------------------------------------------

--
-- Table structure for table `hospitals`
--

CREATE TABLE `hospitals` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `location_ids` varchar(255) DEFAULT NULL,
  `doctor_ids` varchar(255) DEFAULT NULL,
  `year_established` year(4) DEFAULT NULL,
  `number_of_beds` int(11) DEFAULT NULL,
  `facilities_ids` text DEFAULT NULL,
  `specialty_ids` varchar(255) DEFAULT NULL,
  `short_description` varchar(255) DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `small_image` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `text` text DEFAULT NULL,
  `rating` decimal(8,2) NOT NULL DEFAULT 0.00,
  `featured` tinyint(1) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `hospitals`
--

INSERT INTO `hospitals` (`id`, `name`, `slug`, `phone`, `email`, `address`, `location_ids`, `doctor_ids`, `year_established`, `number_of_beds`, `facilities_ids`, `specialty_ids`, `short_description`, `logo`, `small_image`, `image`, `text`, `rating`, `featured`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Bernier-Zboncak Hospital', 'bernier-zboncak-hospital-II4S1c', NULL, '', '86018 Kulas Rapids Suite 884\nGildaborough, RI 18413-7399', 'Ahmedabad,Mumbai', NULL, '1985', NULL, '[\"PICU\",\"Ambulance\",\"Pathology\"]', 'Gynecology,Oncology,Urology', NULL, NULL, NULL, NULL, 'Hic atque molestias rerum aliquam fugiat exercitationem. Magnam sint nostrum molestias aut velit. Quaerat doloremque vitae aut excepturi.\n\nMinima quas quia inventore sit placeat et voluptatem. Quia soluta et distinctio voluptatem earum perferendis vero.\n\nInventore cum et tempore quidem alias aut. Voluptatem omnis similique et debitis. Consequatur tempora et earum nihil non sapiente voluptatem. Labore repellendus ut voluptatem itaque.', 4.00, 0, 1, '2025-09-18 00:07:51', '2025-09-18 00:07:51'),
(2, 'Howe, Skiles and Dare Hospital', 'howe-skiles-and-dare-hospital-nVE98j', NULL, '', '215 VonRueden Shoal\nRobertsview, MO 21391-1304', 'Bengaluru', NULL, '2010', 598, '[\"MRI\",\"Dialysis\",\"Blood Bank\"]', 'Orthopedics,Urology,Pediatrics,Neurology', NULL, 'https://via.placeholder.com/200x200.png/0088ff?text=hospital+logo+harum', NULL, NULL, 'Aut incidunt fuga cupiditate. Eos enim eaque ad et. Quam nulla excepturi occaecati ad modi distinctio. Officia id labore quasi sunt et sed quisquam dolorem.\n\nNeque quo aliquam et autem. Unde facilis vel incidunt et atque. Quis non magnam soluta magni.\n\nLaboriosam iusto sunt natus laudantium deleniti nisi earum. Error accusamus quis totam aliquid. Enim illo reiciendis laudantium nihil.', 4.70, 0, 1, '2025-09-18 00:07:51', '2025-09-18 00:07:51'),
(3, 'Zboncak, Yundt and Donnelly Hospital', 'zboncak-yundt-and-donnelly-hospital-TOhf6s', NULL, '', '92279 Howe Turnpike\nKuhicton, DC 79531-3372', 'Chennai,Mumbai,Bengaluru', NULL, NULL, 226, '[\"ICU\",\"Ambulance\",\"MRI\",\"PICU\",\"NICU\"]', 'Gynecology,Gastroenterology,Oncology,Pediatrics,Orthopedics', NULL, NULL, NULL, NULL, 'Atque unde illum in sit hic dicta. Culpa dolores et numquam non blanditiis. Rerum nihil est provident quaerat ea.\n\nEum enim suscipit optio exercitationem. Soluta occaecati debitis ex in voluptate aperiam. Incidunt esse voluptatem praesentium enim expedita harum magni cumque.\n\nOccaecati assumenda in assumenda ex. Iure esse a vel explicabo. Nihil nihil vero doloribus culpa consequatur voluptas. Voluptas libero ipsa explicabo.', 3.40, 1, 1, '2025-09-18 00:07:51', '2025-09-18 00:07:51'),
(4, 'Nitzsche and Sons Hospital', 'nitzsche-and-sons-hospital-g33psZ', NULL, '', '842 Kshlerin Lakes Suite 349\nSouth Jennie, GA 08149-8646', 'Ahmedabad', NULL, NULL, 526, '[\"Blood Bank\",\"PICU\",\"CT Scan\",\"Emergency\",\"Pathology\",\"Dialysis\"]', 'Orthopedics,Urology', NULL, 'https://via.placeholder.com/200x200.png/00bb88?text=hospital+logo+reprehenderit', NULL, NULL, NULL, 3.40, 0, 1, '2025-09-18 00:07:51', '2025-09-18 00:07:51'),
(5, 'Walter-Schaden Hospital', 'walter-schaden-hospital-PeA7M4', '9536154611', '', '23775 Bergnaum Islands Suite 816\nPort Dedric, HI 79282', 'Delhi', NULL, '1998', NULL, '[\"Ambulance\",\"ICU\",\"Blood Bank\"]', 'Orthopedics,Pediatrics,Cardiology,Dermatology', NULL, NULL, NULL, NULL, NULL, 3.40, 0, 1, '2025-09-18 00:07:51', '2025-09-18 00:07:51'),
(6, 'Stamm, Goodwin and Bayer Hospital', 'stamm-goodwin-and-bayer-hospital-kWhBXR', '9352949856', '', NULL, 'Delhi', NULL, NULL, 602, '[\"Pathology\",\"NICU\",\"ICU\"]', 'Pediatrics,Cardiology', NULL, 'https://via.placeholder.com/200x200.png/007744?text=hospital+logo+a', NULL, NULL, 'Asperiores eaque eligendi quo. Omnis dolor consectetur quisquam facere inventore autem. Quia occaecati minus ea sint ipsum consequatur ea.\n\nOmnis ea et ut sint vitae. Est eum dolor minus saepe beatae error illo. Sequi nihil distinctio incidunt aut asperiores. Expedita maxime culpa harum iste quia at.\n\nEst voluptatibus ex suscipit nihil. Id nulla qui suscipit ipsa. Magni tempora natus dolorem alias sint qui.', 3.30, 1, 1, '2025-09-18 00:07:51', '2025-09-18 00:07:51'),
(7, 'Larkin and Sons Hospital', 'larkin-and-sons-hospital-eYeOlj', NULL, '', '688 Heaney Circles\nMedhurstville, KS 53513-7695', 'Surat,Vadodara,Gandhinagar', NULL, NULL, NULL, '[\"NICU\",\"Pharmacy\",\"MRI\"]', 'Gastroenterology,Dermatology,Pediatrics', NULL, 'https://via.placeholder.com/200x200.png/002277?text=hospital+logo+sit', NULL, NULL, NULL, 4.90, 0, 1, '2025-09-18 00:07:51', '2025-09-18 00:07:51'),
(8, 'Boyle and Sons Hospital', 'boyle-and-sons-hospital-uihkjn', '9204513836', '', NULL, 'Gandhinagar,Chennai', NULL, NULL, NULL, '[\"NICU\",\"Dialysis\",\"CT Scan\",\"Pathology\",\"ICU\"]', 'Urology,Cardiology', 'Praesentium ipsam et nisi esse est cumque et non odio iste.', NULL, NULL, NULL, NULL, 3.70, 0, 1, '2025-09-18 00:07:51', '2025-09-18 00:07:51'),
(9, 'Kunde, Crooks and Huel Hospital', 'kunde-crooks-and-huel-hospital-4KzRFD', NULL, '', NULL, 'Gandhinagar,Ahmedabad,Surat', NULL, NULL, 283, '[\"Dialysis\",\"NICU\",\"Pathology\",\"ICU\"]', 'Gynecology,Neurology', 'Suscipit rerum omnis rerum vero aut animi porro quia aut.', NULL, NULL, NULL, NULL, 4.20, 0, 1, '2025-09-18 00:07:51', '2025-09-18 00:07:51'),
(10, 'Parker, Zieme and Kirlin Hospital', 'parker-zieme-and-kirlin-hospital-GqQQgD', '9514345105', '', NULL, 'Chennai,Gandhinagar', NULL, NULL, 209, '[\"MRI\",\"CT Scan\",\"Pharmacy\"]', 'Urology,Oncology,Orthopedics,Pediatrics,ENT', NULL, 'https://via.placeholder.com/200x200.png/00eeaa?text=hospital+logo+quia', NULL, NULL, 'Ipsum et ea officia unde non. Natus modi quia iure maxime incidunt amet. Debitis ab deleniti sit quam eveniet hic cupiditate rem.\n\nRatione mollitia eum minima qui. Quo sequi natus est. Accusamus quo fugit et. Enim ut error esse culpa.\n\nRecusandae delectus in doloremque dignissimos at sed. Quis voluptates hic quidem sit. Eius molestias omnis et reiciendis et quo.', 4.60, 0, 1, '2025-09-18 00:07:51', '2025-09-18 00:07:51'),
(11, 'Schimmel PLC Hospital', 'schimmel-plc-hospital-JIOfty', NULL, '', NULL, 'Vadodara', NULL, '1974', 98, '[\"MRI\",\"Pathology\",\"Blood Bank\",\"Pharmacy\"]', 'Gynecology,Pediatrics,Cardiology,Gastroenterology,ENT', NULL, NULL, NULL, NULL, 'Rerum vel sed corrupti et. Dolor sunt ducimus eum omnis labore qui et.\n\nTempora fugiat et fugit consequatur inventore totam. Exercitationem consectetur ipsum officiis officia. Id quo sit aut omnis.\n\nInventore saepe temporibus non veniam. Dolorum tenetur quod voluptatem.', 4.20, 0, 1, '2025-09-18 00:07:51', '2025-09-18 00:07:51'),
(12, 'Nolan PLC Hospital', 'nolan-plc-hospital-gjHLfa', '9491721719', '', NULL, 'Pune', NULL, '1979', 583, '[\"Blood Bank\",\"ICU\",\"CT Scan\",\"Emergency\",\"PICU\",\"Dialysis\"]', 'Oncology,Orthopedics,Gastroenterology,Gynecology', NULL, NULL, NULL, NULL, NULL, 4.60, 0, 1, '2025-09-18 00:07:51', '2025-09-18 00:07:51'),
(13, 'Boyer, Gulgowski and Langosh Hospital', 'boyer-gulgowski-and-langosh-hospital-18pxf3', '9711551478', '', '669 Holly Road Suite 964\nAgustinastad, SC 13513-3161', 'Surat', NULL, NULL, 275, '[\"NICU\",\"Blood Bank\",\"Pathology\",\"CT Scan\",\"PICU\",\"MRI\",\"Ambulance\"]', 'Pediatrics,Oncology,Gastroenterology,Urology,Cardiology', 'Natus dolores sint temporibus placeat corrupti neque aut et autem explicabo.', 'https://via.placeholder.com/200x200.png/0044cc?text=hospital+logo+voluptatem', NULL, NULL, 'Excepturi maxime eaque animi deserunt. A aut qui nulla rerum mollitia atque.\n\nQuia soluta repudiandae qui dolores nisi in aliquam illo. Nihil animi dolorum magnam rerum et aut fugiat.\n\nEst ullam quis voluptatem. Velit cumque dolorem voluptas et sequi quos vel quod. Voluptatem consequatur enim labore hic cupiditate aliquam vero.', 4.30, 0, 1, '2025-09-18 00:07:51', '2025-09-18 00:07:51'),
(14, 'Koepp and Sons Hospital', 'koepp-and-sons-hospital-hgNxMG', NULL, '', '9810 Tillman Summit\nEinarmouth, AL 60089-1882', 'Delhi,Surat,Bengaluru', NULL, NULL, NULL, '[\"CT Scan\",\"Dialysis\",\"PICU\",\"Pharmacy\",\"Ambulance\"]', 'Neurology,Orthopedics,Gastroenterology', 'Ullam placeat enim modi qui quas ipsum sed provident eaque reiciendis tempore.', NULL, NULL, NULL, 'Minima non vel est sed expedita eaque culpa. Nihil voluptatem fugit vel quas quis ut perspiciatis. Id quas laudantium eveniet saepe ullam nihil.\n\nEt hic qui vero dolorum vero sint illo. Similique inventore quidem et rerum. Voluptatem id quia veniam consequatur tempora.\n\nEst consequuntur totam inventore dolorem non. Incidunt amet reiciendis dolor fugiat rerum. Atque dignissimos aut repudiandae. Cumque qui vero dolorum ipsa saepe quis dolor.', 4.50, 0, 1, '2025-09-18 00:07:51', '2025-09-18 00:07:51'),
(15, 'O\'Hara-Bayer Hospital', 'ohara-bayer-hospital-m0ATOR', '9263229371', '', '9981 Mckayla Track Apt. 859\nAdamsview, AK 47338', 'Bengaluru,Rajkot', NULL, '1971', 511, '[\"Emergency\",\"Pharmacy\",\"MRI\",\"ICU\",\"Blood Bank\",\"Dialysis\",\"PICU\"]', 'ENT,Pediatrics,Gastroenterology,Dermatology,Urology', NULL, 'https://via.placeholder.com/200x200.png/00aaee?text=hospital+logo+minus', NULL, NULL, 'Est dolorem suscipit reiciendis consequuntur. Pariatur molestias accusamus harum enim. Laudantium dolorem magnam error quo quae exercitationem.\n\nNobis sit voluptas officiis deleniti id aut iure. Et ut veniam architecto sit tempora reprehenderit magnam. Sed reiciendis labore eos nesciunt veritatis. Aut dolorum modi sed excepturi quas. Culpa maiores et praesentium et ipsa iure.\n\nSunt animi nostrum a molestiae et sunt. Ea et sit nostrum distinctio est error. Veniam est recusandae odio reiciendis.', 4.70, 0, 0, '2025-09-18 00:07:51', '2025-09-18 00:07:51'),
(16, 'Mann, Schultz and Bahringer Hospital', 'mann-schultz-and-bahringer-hospital-2by9ju', NULL, '', '409 Kreiger Isle\nStehrton, LA 31395-0076', 'Chennai', NULL, NULL, NULL, '[\"CT Scan\",\"Pharmacy\",\"PICU\",\"Ambulance\"]', 'Gastroenterology,Gynecology', 'Ullam in cum maxime aut non sit repellendus libero.', 'https://via.placeholder.com/200x200.png/00ff99?text=hospital+logo+similique', NULL, NULL, NULL, 4.20, 0, 0, '2025-09-18 00:07:51', '2025-09-18 00:07:51'),
(17, 'Weber-Hermiston Hospital', 'weber-hermiston-hospital-wMUvy0', NULL, '', '8277 Rubie Villages Suite 589\nLake Uriel, NV 11064', 'Vadodara', NULL, '2018', 506, '[\"Pathology\",\"NICU\",\"Pharmacy\",\"Emergency\",\"Dialysis\"]', 'Cardiology,Oncology', 'Modi libero et consequatur sequi est porro reprehenderit perferendis et omnis harum.', 'https://via.placeholder.com/200x200.png/00eeaa?text=hospital+logo+natus', NULL, NULL, 'Odit deleniti qui in aliquid blanditiis blanditiis. Culpa fugiat iure animi mollitia reprehenderit ab. Non alias laborum accusamus est veritatis.\n\nSit eligendi voluptas tempora et dolorem quis. Doloribus at minima ut voluptate. Cumque vel aliquid sint. Nemo quia itaque soluta.\n\nAccusamus dolorum quas voluptatem sed. Fugiat quisquam assumenda illo non porro minus. Enim quod sed eligendi sit facilis omnis.', 4.80, 0, 1, '2025-09-18 00:07:51', '2025-09-18 00:07:51'),
(18, 'Padberg, Keebler and Carter Hospital', 'padberg-keebler-and-carter-hospital-FOTSWn', '9556694600', '', NULL, 'Mumbai,Vadodara,Bengaluru', NULL, '2014', 51, '[\"ICU\",\"Pharmacy\",\"CT Scan\"]', 'ENT,Gynecology,Oncology,Gastroenterology,Neurology', 'Quisquam et ipsum quia saepe sequi qui ad id distinctio illo.', NULL, NULL, NULL, NULL, 3.30, 0, 1, '2025-09-18 00:07:51', '2025-09-18 00:07:51'),
(19, 'Bosco Group Hospital', 'bosco-group-hospital-JdBg2n', NULL, '', NULL, 'Vadodara', NULL, '1975', 115, '[\"Emergency\",\"Pharmacy\",\"Ambulance\",\"PICU\"]', 'Gynecology,Gastroenterology,Neurology', NULL, 'https://via.placeholder.com/200x200.png/0000dd?text=hospital+logo+neque', NULL, NULL, NULL, 4.20, 0, 1, '2025-09-18 00:07:51', '2025-09-18 00:07:51'),
(20, 'Lind, Hermiston and Macejkovic Hospital', 'lind-hermiston-and-macejkovic-hospital-1zno1X', '9357051575', '', '7044 Hilbert Rapids Suite 218\nNewtonton, TN 02650', 'Ahmedabad,Mumbai,Delhi', NULL, NULL, 171, '[\"PICU\",\"ICU\",\"MRI\",\"CT Scan\",\"Dialysis\",\"Ambulance\"]', 'Urology,Dermatology,Neurology', NULL, NULL, NULL, NULL, 'Autem necessitatibus est mollitia ullam officiis maiores. Animi quo officiis tenetur tempora doloremque. Error ipsa delectus molestiae. Ullam ratione rerum deleniti in ut laboriosam.\n\nRepudiandae hic at numquam aut id voluptatem deleniti. Optio illo molestiae quisquam omnis ipsum dolore ut. Omnis id repellendus quod. Eius aut nihil delectus optio ea iure quae.\n\nPerferendis et non enim sequi facilis non quis. Sed impedit numquam maxime et. Nulla commodi repudiandae quasi quo eveniet atque voluptatem.', 3.10, 0, 0, '2025-09-18 00:07:51', '2025-09-18 00:07:51'),
(21, 'Nienow-Goodwin Hospital', 'nienow-goodwin-hospital-lhLnot', '9986445609', '', NULL, 'Bengaluru,Gandhinagar', NULL, NULL, NULL, '[\"MRI\",\"Pharmacy\",\"Emergency\",\"Ambulance\"]', 'Urology,Gynecology', NULL, NULL, NULL, NULL, NULL, 3.20, 0, 1, '2025-09-18 00:07:51', '2025-09-18 00:07:51'),
(22, 'Schaden, King and Schneider Hospital', 'schaden-king-and-schneider-hospital-MZYR04', NULL, '', NULL, 'Chennai', NULL, NULL, 334, '[\"Pharmacy\",\"Pathology\",\"CT Scan\",\"ICU\",\"Ambulance\"]', 'Gynecology,Pediatrics,Cardiology', 'Occaecati maiores eos neque ad rem laboriosam quas aut omnis illum officia ea amet quo quos.', 'https://via.placeholder.com/200x200.png/0088ee?text=hospital+logo+excepturi', NULL, NULL, 'Natus in adipisci delectus rerum ullam. Unde animi quibusdam et provident blanditiis. Quia temporibus ab voluptates qui sint nemo fugit.\n\nVeniam quibusdam fuga necessitatibus nihil. Perspiciatis voluptatem deserunt a et. Et quia et vel. Aliquam eveniet delectus vero ullam aut.\n\nUt fugiat similique dicta eius odio doloribus. Reprehenderit et aut ea est facilis rerum sed. Aperiam placeat hic et et aliquam quos. Exercitationem quis ullam excepturi quia impedit illo.', 4.60, 0, 1, '2025-09-18 00:07:51', '2025-09-18 00:07:51'),
(23, 'Howell-Collier Hospital', 'howell-collier-hospital-raLb5v', NULL, '', NULL, 'Delhi,Pune,Surat', NULL, '2013', 793, '[\"Emergency\",\"CT Scan\",\"MRI\",\"NICU\",\"ICU\"]', 'Cardiology,Urology,Oncology,ENT', 'Sunt eum minima veniam aut incidunt quia exercitationem aspernatur quia at deserunt quia odio.', 'https://via.placeholder.com/200x200.png/00ff44?text=hospital+logo+id', NULL, NULL, 'Dolorem qui est et aut eius. Vel consequatur quidem rerum quia eum. Est odio recusandae dolore tempore repellat sed. Provident culpa non nesciunt voluptatem doloribus porro quisquam.\n\nQuam qui officiis sapiente vel veritatis in. Quisquam non voluptatem quia labore ad nobis in quos. Hic et eos iusto velit aut dolor.\n\nDolor architecto eos eum accusamus praesentium dolorum. Architecto inventore facilis et minima. Ex unde fugiat ratione.', 4.30, 0, 1, '2025-09-18 00:07:51', '2025-09-18 00:07:51'),
(24, 'Casper, Johnston and Reynolds Hospital', 'casper-johnston-and-reynolds-hospital-DaX2Br', '9269637158', '', NULL, 'Rajkot,Bengaluru,Pune', NULL, '1990', NULL, '[\"Pharmacy\",\"NICU\",\"Dialysis\"]', 'Gastroenterology,Cardiology', 'Deleniti distinctio mollitia velit numquam praesentium excepturi illo sit.', NULL, NULL, NULL, NULL, 4.20, 1, 1, '2025-09-18 00:07:51', '2025-09-18 00:07:51'),
(25, 'O\'Keefe-Goyette Hospital', 'okeefe-goyette-hospital-sRDOh4', '9589904052', '', '6453 Carolina Row Apt. 698\nEast Bennett, ID 21408', 'Rajkot', NULL, '1996', 418, '[\"MRI\",\"Pharmacy\",\"CT Scan\",\"ICU\"]', 'Neurology,Dermatology', NULL, 'https://via.placeholder.com/200x200.png/008833?text=hospital+logo+est', NULL, NULL, NULL, 4.70, 0, 1, '2025-09-18 00:07:51', '2025-09-18 00:07:51'),
(26, 'Runolfsson LLC Hospital', 'runolfsson-llc-hospital-EEmnwu', NULL, '', '32170 Cara Harbors\nNorth Floydville, LA 61487-8811', 'Pune,Chennai,Gandhinagar', NULL, '1976', NULL, '[\"Ambulance\",\"PICU\",\"ICU\",\"Dialysis\",\"Pathology\",\"CT Scan\",\"MRI\"]', 'Urology,Gastroenterology,Oncology,Dermatology', 'Non et itaque libero deleniti dolore eum ut hic consequuntur blanditiis et sint voluptatem.', 'https://via.placeholder.com/200x200.png/00dd88?text=hospital+logo+ipsam', NULL, NULL, 'Iure aliquid in pariatur asperiores dolorum inventore aut. Hic consequatur perferendis sed voluptas dolore et porro. Ratione amet qui inventore voluptatem quis. Odit quo consequatur aliquid qui at. Repudiandae impedit et consectetur praesentium.\n\nAlias dolorum est et. Et in quo unde dolorem. Sit dignissimos itaque maiores dolorem nemo natus eligendi.\n\nAut praesentium aut id sed id quis consequatur. Omnis eos tenetur nostrum eveniet. Voluptatem vitae delectus voluptatem deserunt. Ducimus qui voluptatem commodi eum quos rem.', 4.20, 0, 1, '2025-09-18 00:07:51', '2025-09-18 00:07:51'),
(27, 'Ernser-Ernser Hospital', 'ernser-ernser-hospital-Nyoo8q', NULL, '', '85225 Beier Ramp Apt. 026\nWest Elliottmouth, WI 75605-2887', 'Ahmedabad,Chennai,Mumbai', NULL, '2020', 549, '[\"Dialysis\",\"MRI\",\"Emergency\"]', 'Neurology,ENT,Orthopedics,Gynecology', NULL, 'https://via.placeholder.com/200x200.png/001144?text=hospital+logo+atque', NULL, NULL, 'Molestiae distinctio possimus autem quo nemo. Modi distinctio ad porro eos doloribus saepe est aperiam. Minima ut voluptatem optio nihil qui.\n\nDolore tenetur perspiciatis eum aut pariatur nemo veritatis. Non ad sit iusto eos perferendis. Laborum et accusamus ullam placeat et magnam.\n\nAssumenda nam voluptas omnis aut eos ducimus. Ipsum et aut cupiditate aut similique dolor quod consequatur. Nesciunt dolor molestiae quia est aut quasi.', 3.00, 0, 1, '2025-09-18 00:07:51', '2025-09-18 00:07:51'),
(28, 'Price PLC Hospital', 'price-plc-hospital-G7q0Uf', NULL, '', '32333 Schmidt Fords\nNew Willy, IN 42703', 'Ahmedabad,Surat,Delhi', NULL, NULL, NULL, '[\"CT Scan\",\"Dialysis\",\"Emergency\",\"MRI\",\"Ambulance\",\"NICU\"]', 'Orthopedics,Gastroenterology,Cardiology', NULL, NULL, NULL, NULL, 'Ut eos minus nostrum suscipit maiores aliquam deleniti laborum. Voluptates totam quae minus ullam veniam explicabo. Dolore possimus facere corrupti vero et perferendis optio. Corrupti rerum est voluptatum corrupti. Accusamus blanditiis voluptatum deserunt.\n\nAliquam ipsa iusto vero magnam quisquam iste est blanditiis. Iure facilis et molestiae vel beatae. Dolorem dolor beatae eum incidunt fuga maxime quia. Nobis illo explicabo voluptatum magni cumque molestiae dolores consequuntur.\n\nAperiam numquam consequatur quia. Et ad eum consequatur fugit nemo placeat. Aut exercitationem aperiam natus quidem animi voluptate.', 4.80, 1, 1, '2025-09-18 00:07:51', '2025-09-18 00:07:51'),
(29, 'McKenzie, Runte and Homenick Hospital', 'mckenzie-runte-and-homenick-hospital-AJurdM', '9610264439', '', NULL, 'Rajkot,Surat,Gandhinagar', NULL, NULL, NULL, '[\"Pathology\",\"Emergency\",\"CT Scan\"]', 'Pediatrics,ENT', 'Laborum qui deleniti qui repellendus dolore praesentium non inventore est recusandae quis sunt deserunt vel laudantium facere.', NULL, NULL, NULL, 'Necessitatibus eum modi corrupti. Cumque ea hic in vero ut. Quas eum ut minima enim eaque ex magnam. Unde iste veritatis non maiores velit aut possimus quo. Vero cumque voluptatem quisquam vitae quod odit eos nisi.\n\nVitae sequi consequuntur repellendus veritatis sint. Placeat autem quisquam doloremque in sit omnis dolor. Eos rerum et laborum esse. Beatae illum cupiditate qui dolorem recusandae dicta vitae.\n\nExercitationem numquam explicabo recusandae. Ullam quasi id omnis. Vel et eius et exercitationem id. Id doloribus porro voluptas facilis.', 4.80, 0, 1, '2025-09-18 00:07:51', '2025-09-18 00:07:51'),
(30, 'Hartmann-Schultz Hospital', 'hartmann-schultz-hospital-gW2zfH', NULL, '', '913 Bogan Village Apt. 699\nNew Charlottefurt, SC 01022', 'Bengaluru,Ahmedabad,Chennai', NULL, NULL, NULL, '[\"Pharmacy\",\"Ambulance\",\"NICU\",\"Blood Bank\",\"Pathology\",\"Emergency\"]', 'Gastroenterology,Urology,Orthopedics,Pediatrics', NULL, 'https://via.placeholder.com/200x200.png/0022aa?text=hospital+logo+sit', NULL, NULL, 'Aut harum dolorum sit dolorem in incidunt id. Reprehenderit explicabo atque quisquam mollitia omnis.\n\nDignissimos non necessitatibus non excepturi minus non reprehenderit et. Tempora non quaerat quam facere et et. Id possimus quod cupiditate et. Natus itaque magni sit fugiat ut non.\n\nFuga rerum ut vel officia cupiditate ut deleniti. Consequatur ex et error. Autem tempora veniam corporis. Maxime eos et atque architecto ex omnis.', 4.50, 0, 1, '2025-09-18 00:07:51', '2025-09-18 00:07:51'),
(31, 'Little Ltd Hospital', 'little-ltd-hospital-AxuKxn', '9435283949', '', '392 Mann Circles Suite 845\nPort Kasandra, AR 40825-9254', 'Ahmedabad,Gandhinagar,Surat', NULL, '1989', 244, '[\"MRI\",\"CT Scan\",\"Pathology\",\"Ambulance\"]', 'Neurology,Dermatology,Gynecology', NULL, NULL, NULL, NULL, NULL, 4.60, 1, 1, '2025-09-18 00:07:51', '2025-09-18 00:07:51'),
(32, 'Kshlerin LLC Hospital', 'kshlerin-llc-hospital-DbO20R', '9777737507', '', '29283 Edison Forge Suite 482\nGreenholtville, GA 12932-9673', 'Delhi,Ahmedabad,Rajkot', NULL, NULL, NULL, '[\"Ambulance\",\"Blood Bank\",\"ICU\",\"MRI\"]', 'Dermatology,Urology,Cardiology,Gynecology', 'Necessitatibus inventore necessitatibus ullam possimus est voluptates tempore laboriosam et nesciunt.', 'https://via.placeholder.com/200x200.png/009922?text=hospital+logo+dolor', NULL, NULL, 'Non quae corrupti sed qui optio. Praesentium cum amet commodi ut. Optio magnam hic omnis autem ex et voluptatibus.\n\nOptio dolorum aspernatur dolore aut quisquam exercitationem. Occaecati nesciunt perspiciatis laboriosam iste non perspiciatis sed.\n\nVoluptas rerum dolor est et facere. Sapiente molestiae repellat vitae error pariatur saepe consequatur perferendis. Blanditiis voluptate recusandae similique cupiditate voluptas est.', 4.70, 0, 1, '2025-09-18 00:07:51', '2025-09-18 00:07:51'),
(33, 'Bayer-Haley Hospital', 'bayer-haley-hospital-KOSxcI', NULL, '', NULL, 'Pune', NULL, '1971', NULL, '[\"CT Scan\",\"PICU\",\"ICU\",\"Dialysis\",\"Ambulance\",\"NICU\"]', 'Neurology,ENT', NULL, NULL, NULL, NULL, 'Ducimus numquam earum dolor. Sed reiciendis quos magnam sed. Quod qui amet ipsa necessitatibus enim debitis saepe. Fuga odit sunt quo autem repellendus doloremque saepe. Officia fuga voluptatibus facere nisi tenetur.\n\nSit fuga fuga est in doloremque illum. Deleniti qui ipsum ut quis magni sunt maxime. Provident voluptas tempora minus quo debitis sit error. Doloremque quis deleniti ex iure esse nobis iusto.\n\nUt harum nesciunt dolores veritatis autem rerum. Dolorem eum ut consequatur quibusdam. Assumenda ducimus vero iure libero at cum aut temporibus. Eligendi enim in ipsam aperiam esse.', 4.00, 0, 1, '2025-09-18 00:07:51', '2025-09-18 00:07:51'),
(34, 'Parker-Oberbrunner Hospital', 'parker-oberbrunner-hospital-X0BJH3', '9754000011', '', NULL, 'Gandhinagar', NULL, NULL, NULL, '[\"Dialysis\",\"PICU\",\"Pharmacy\",\"NICU\",\"Pathology\",\"Emergency\",\"Ambulance\"]', 'Dermatology,Cardiology', NULL, 'https://via.placeholder.com/200x200.png/00eedd?text=hospital+logo+rerum', NULL, NULL, NULL, 3.50, 0, 1, '2025-09-18 00:07:51', '2025-09-18 00:07:51'),
(35, 'Boyle, Wisozk and Rutherford Hospital', 'boyle-wisozk-and-rutherford-hospital-98XDwi', '9367607506', '', NULL, 'Pune,Mumbai', NULL, '2005', 336, '[\"NICU\",\"Emergency\",\"Blood Bank\",\"Pathology\",\"ICU\",\"Dialysis\",\"PICU\"]', 'Urology,Orthopedics,Gastroenterology', 'Dignissimos odit sed eos placeat quia voluptatem enim accusantium nihil voluptatem incidunt.', NULL, NULL, NULL, NULL, 3.60, 0, 1, '2025-09-18 00:07:51', '2025-09-18 00:07:51'),
(36, 'Runolfsson-McGlynn Hospital', 'runolfsson-mcglynn-hospital-rWhOd9', NULL, '', '529 Grant Divide\nKingmouth, KY 10485-4781', 'Ahmedabad,Delhi', NULL, NULL, NULL, '[\"CT Scan\",\"ICU\",\"Pharmacy\",\"Pathology\",\"Emergency\",\"Blood Bank\",\"MRI\"]', 'Neurology,Urology,Dermatology,Gynecology', NULL, 'https://via.placeholder.com/200x200.png/0022aa?text=hospital+logo+sequi', NULL, NULL, 'Asperiores impedit architecto ut. Sed quibusdam velit aspernatur ratione.\n\nAut autem error error dignissimos. Veniam optio necessitatibus omnis. Velit nam possimus nam autem. Id quis aut veritatis sit distinctio sit.\n\nMinima aut quis qui excepturi libero et nihil dolorum. Quis alias aut fugit quod quisquam ut. Officiis rem est omnis quia nam. Est esse quos velit tempore voluptates eligendi.', 4.70, 0, 1, '2025-09-18 00:07:51', '2025-09-18 00:07:51'),
(37, 'Kshlerin, Schinner and Jakubowski Hospital', 'kshlerin-schinner-and-jakubowski-hospital-THieW5', '9001417455', '', NULL, 'Gandhinagar', NULL, NULL, NULL, '[\"Pharmacy\",\"Blood Bank\",\"PICU\"]', 'Orthopedics,ENT,Gynecology,Oncology,Gastroenterology', NULL, NULL, NULL, NULL, NULL, 4.30, 0, 1, '2025-09-18 00:07:51', '2025-09-18 00:07:51'),
(38, 'Koss-Collier Hospital', 'koss-collier-hospital-hytOw5', '9161463621', '', NULL, 'Pune', NULL, '2003', NULL, '[\"ICU\",\"CT Scan\",\"Ambulance\",\"PICU\",\"Emergency\",\"MRI\"]', 'ENT,Urology,Orthopedics,Cardiology', NULL, NULL, NULL, NULL, NULL, 3.50, 0, 0, '2025-09-18 00:07:51', '2025-09-18 00:07:51'),
(39, 'Mann Ltd Hospital', 'mann-ltd-hospital-AZTuuF', '9084898957', '', '19965 Fletcher Manor Apt. 482\nEleazartown, ME 32971-9748', 'Delhi,Pune', NULL, '2010', NULL, '[\"PICU\",\"NICU\",\"Pharmacy\",\"Pathology\",\"Dialysis\"]', 'Pediatrics,Oncology', 'Harum natus dolore modi dolorum qui repudiandae enim aut et quidem ut maxime aut facilis nulla.', 'https://via.placeholder.com/200x200.png/0066ff?text=hospital+logo+fuga', NULL, NULL, NULL, 4.00, 0, 0, '2025-09-18 00:07:51', '2025-09-18 00:07:51'),
(40, 'Legros, Kulas and Yundt Hospital', 'legros-kulas-and-yundt-hospital-YbdE21', '9527772968', '', '82045 Vernice Pass\nSouth Martin, WV 16462-5462', 'Pune,Mumbai,Surat', NULL, NULL, 194, '[\"Pharmacy\",\"Blood Bank\",\"ICU\",\"PICU\",\"NICU\",\"Emergency\"]', 'Gastroenterology,Orthopedics,ENT', 'Culpa explicabo rem qui quo laborum delectus odio expedita sint ea assumenda voluptas.', 'https://via.placeholder.com/200x200.png/006688?text=hospital+logo+temporibus', NULL, NULL, NULL, 4.00, 1, 1, '2025-09-18 00:07:51', '2025-09-18 00:07:51'),
(41, 'Hoeger PLC Hospital', 'hoeger-plc-hospital-qG8mmA', NULL, '', '4178 Adams Walk\nAntonetteville, SD 22673-6084', 'Surat,Vadodara,Rajkot', NULL, '1973', 700, '[\"MRI\",\"PICU\",\"Dialysis\",\"CT Scan\",\"Ambulance\",\"Blood Bank\",\"Pathology\"]', 'Urology,Oncology,ENT,Cardiology', 'Labore expedita vel labore asperiores aut quos corporis.', NULL, NULL, NULL, NULL, 3.70, 0, 0, '2025-09-18 00:07:51', '2025-09-18 00:07:51'),
(42, 'Denesik, Considine and Pollich Hospital', 'denesik-considine-and-pollich-hospital-UtPtHL', '9691115066', '', NULL, 'Rajkot,Chennai,Bengaluru', NULL, '2005', NULL, '[\"Pathology\",\"Dialysis\",\"Pharmacy\",\"Emergency\"]', 'Neurology,Cardiology,ENT,Oncology', NULL, 'https://via.placeholder.com/200x200.png/000099?text=hospital+logo+amet', NULL, NULL, 'Voluptatem sed ab ipsam sapiente pariatur incidunt. Distinctio nam vitae et occaecati molestias veniam ipsam. Sed cupiditate error eum aliquid. Dolorum dolor doloribus minus ut ducimus explicabo fugit.\n\nExpedita vel placeat animi. Facilis quasi atque ad quaerat sed dicta possimus. Repellat non et debitis aut iusto quo enim. Libero nulla distinctio distinctio voluptates voluptas itaque nulla.\n\nMolestiae illum quia ut et id est neque. Quisquam accusamus aut hic repudiandae consequatur eos. Quia minima voluptatem velit. Aut quod nihil rerum est.', 3.00, 0, 1, '2025-09-18 00:07:51', '2025-09-18 00:07:51'),
(43, 'Hauck-Kemmer Hospital', 'hauck-kemmer-hospital-PsQVYp', '9275915532', '', NULL, 'Bengaluru,Chennai,Surat', NULL, '1984', 94, '[\"Emergency\",\"Pathology\",\"Blood Bank\"]', 'Dermatology,Cardiology,ENT', NULL, 'https://via.placeholder.com/200x200.png/0066bb?text=hospital+logo+praesentium', NULL, NULL, NULL, 4.00, 0, 0, '2025-09-18 00:07:51', '2025-09-18 00:07:51'),
(44, 'Kozey Ltd Hospital', 'kozey-ltd-hospital-VUdEHc', '9819964448', '', NULL, 'Mumbai,Surat,Rajkot', NULL, NULL, 764, '[\"Emergency\",\"Blood Bank\",\"Dialysis\",\"CT Scan\"]', 'Oncology,Gynecology,Orthopedics', 'Quo ad esse sapiente voluptatem dolor explicabo sed iusto sequi.', 'https://via.placeholder.com/200x200.png/002233?text=hospital+logo+non', NULL, NULL, 'Fugiat et sint molestias unde qui perferendis. Consequatur ut sapiente unde vel. Quod officia ex atque. Eaque voluptas reiciendis repudiandae numquam quisquam. Porro in reprehenderit accusantium.\n\nAtque quaerat distinctio nisi similique quasi suscipit. Qui est ut animi praesentium ut enim exercitationem omnis. Et pariatur vel et et enim veniam.\n\nEt rerum aut repudiandae dignissimos porro adipisci et numquam. Sed et iste consequuntur eos temporibus. Iusto voluptatibus qui est nesciunt.', 4.70, 1, 1, '2025-09-18 00:07:51', '2025-09-18 00:07:51'),
(45, 'Huels LLC Hospital', 'huels-llc-hospital-4x6dDf', NULL, '', '9492 Cheyanne Summit\nPort Gladys, KY 67746-6490', 'Pune,Gandhinagar,Chennai', NULL, '1992', NULL, '[\"NICU\",\"Ambulance\",\"Pathology\",\"CT Scan\",\"PICU\",\"MRI\"]', 'Gynecology,Cardiology,Oncology', NULL, NULL, NULL, NULL, NULL, 4.40, 0, 1, '2025-09-18 00:07:51', '2025-09-18 00:07:51'),
(46, 'Stroman-Gerhold Hospital', 'stroman-gerhold-hospital-Kq8LpQ', '9121245989', '', '161 Ramona Gateway Suite 237\nLake Dejon, WV 41816', 'Delhi,Ahmedabad', NULL, NULL, 401, '[\"Blood Bank\",\"Pathology\",\"ICU\",\"Emergency\",\"MRI\",\"Dialysis\",\"PICU\"]', 'ENT,Urology,Pediatrics,Oncology,Neurology', 'Possimus sed autem ab tempore explicabo voluptatem ut est quia eum ut.', NULL, NULL, NULL, NULL, 4.40, 1, 1, '2025-09-18 00:07:51', '2025-09-18 00:07:51'),
(47, 'Heller Ltd Hospital', 'heller-ltd-hospital-2ESZii', '9893622897', '', NULL, 'Surat,Ahmedabad', NULL, '1993', NULL, '[\"NICU\",\"Ambulance\",\"ICU\",\"PICU\"]', 'ENT,Cardiology,Orthopedics,Gynecology,Neurology', 'Dignissimos deserunt repellat et nam enim aut vel sapiente magni accusantium autem rem molestias.', NULL, NULL, NULL, 'Dolor architecto qui enim. Eligendi molestiae dolores ipsum aut. Commodi omnis non et itaque sit nihil. Dolorum et voluptatem consequuntur ex ipsa voluptatem.\n\nEst autem esse velit quia nam illo similique. Nesciunt impedit illum repudiandae odit. Qui porro cum omnis necessitatibus ut. Facilis quaerat laudantium porro totam.\n\nTenetur fugiat odit esse ut animi. Aliquam ut quidem magnam. Dolor asperiores ducimus dolor porro non pariatur.', 3.60, 0, 1, '2025-09-18 00:07:51', '2025-09-18 00:07:51'),
(48, 'Schumm Inc Hospital', 'schumm-inc-hospital-4oqPDY', NULL, '', '510 Deanna Landing\nNew Raegan, MN 27209', 'Chennai,Vadodara,Surat', NULL, '2004', NULL, '[\"Emergency\",\"Blood Bank\",\"Dialysis\",\"MRI\",\"CT Scan\",\"Ambulance\"]', 'Cardiology,Neurology,Gynecology,ENT,Pediatrics', NULL, NULL, NULL, NULL, 'Ullam sed nulla dolorem. Harum eos similique molestias beatae voluptatem. Animi nesciunt doloremque est voluptas.\n\nA nesciunt et distinctio odit distinctio corporis distinctio. Occaecati ut aliquid minus tempore at qui eligendi. Sint tempore nobis quia architecto sit quasi quam.\n\nHic rerum quas earum impedit sit consectetur veniam. Sit eum in atque dolor doloribus nobis.', 4.50, 0, 1, '2025-09-18 00:07:51', '2025-09-18 00:07:51'),
(49, 'Zboncak-Ullrich Hospital', 'zboncak-ullrich-hospital-GWfOHA', NULL, '', '71897 Aurore Curve\nSwaniawskiton, NH 62459-9086', 'Mumbai,Pune', NULL, NULL, NULL, '[\"CT Scan\",\"MRI\",\"ICU\"]', 'Gastroenterology,Cardiology,Dermatology,Urology', NULL, 'https://via.placeholder.com/200x200.png/0033ee?text=hospital+logo+occaecati', NULL, NULL, 'Aliquid dolor repudiandae quasi cum occaecati dolor dolores est. Asperiores eaque velit molestiae hic sed sint dignissimos.\n\nEt qui facilis sed pariatur. Tempora deleniti nam quo voluptatem. Sed nihil voluptate officiis vitae tempora doloremque. Error officiis aut et fuga inventore.\n\nPerspiciatis non amet accusantium. Saepe ut quod veritatis repudiandae omnis alias. Tempora dicta officia deleniti nihil dolores facere sit. Corrupti esse consequatur non.', 4.60, 0, 1, '2025-09-18 00:07:51', '2025-09-18 01:09:46'),
(50, 'Weber, Spinka and Waelchi Hospital', 'weber-spinka-and-waelchi-hospital-ocq9vx', NULL, '', NULL, 'Surat,Pune,Delhi', NULL, NULL, 519, '[\"CT Scan\",\"Emergency\",\"Pharmacy\"]', 'Neurology,Oncology', 'Ea rerum nulla doloremque illum quia vel ut optio commodi voluptatem omnis.', NULL, NULL, NULL, 'Praesentium dolorem sint quos et reiciendis debitis. Cupiditate ratione ut quo. Quaerat libero tempore eligendi molestiae. Omnis consequatur odio omnis et dolorem enim.\n\nFugit laudantium accusamus doloribus. Quia commodi incidunt autem rerum dolorum est. Fuga voluptates repellat modi doloribus.\n\nAut nam perspiciatis et ullam. Minima voluptatem laboriosam labore hic ipsum. Dolorem perspiciatis rem aut distinctio est cum veritatis et. Illum eum aliquam laboriosam nobis.', 4.90, 1, 0, '2025-09-18 00:07:51', '2025-09-18 01:09:41'),
(51, 'Ebert, Yundt and Shields Hospital', 'ebert-yundt-and-shields-hospital-7PH9C3', '9820894314', '', '747 Jaclyn Spurs\nNorth Philipland, AK 55649-0833', 'Surat,Pune', NULL, '2004', NULL, '[\"NICU\",\"MRI\",\"ICU\",\"Ambulance\",\"Pharmacy\"]', 'Cardiology,Orthopedics,Gynecology', NULL, 'https://via.placeholder.com/200x200.png/00eeee?text=hospital+logo+et', NULL, NULL, 'Ut laudantium et ab voluptatibus. Corporis similique et perferendis officiis. Beatae rerum aut non.\n\nNumquam pariatur et tempore dicta et laboriosam. Provident aut itaque sit ut vero qui fuga labore. Et ipsam cum sunt earum officia fugiat nam. Veniam aut sapiente unde nam.\n\nAut eius qui et voluptas pariatur. Sunt perspiciatis velit voluptatem non nihil. Iure et distinctio sequi quasi et est. Voluptas labore numquam et sint.', 3.30, 0, 1, '2026-03-16 05:31:27', '2026-03-16 05:31:27'),
(52, 'Christiansen-Bosco Hospital', 'christiansen-bosco-hospital-os2dpq', '9765301610', '', '750 Leuschke Burg Apt. 635\nPurdyside, AK 37783', 'Mumbai', NULL, '1991', NULL, '[\"Pharmacy\",\"ICU\",\"Emergency\"]', 'Neurology,Urology,Dermatology,Gastroenterology,Oncology', NULL, NULL, 'https://via.placeholder.com/200x200.png/006688?text=hospital+small_image+aut', 'https://via.placeholder.com/200x200.png/0011bb?text=hospital+image+esse', NULL, 4.50, 0, 1, '2026-03-16 05:31:27', '2026-03-16 05:31:27'),
(53, 'Emard LLC Hospital', 'emard-llc-hospital-9TnIuk', NULL, '', '90293 Patricia Islands\nBorerton, SC 60297', 'Rajkot,Bengaluru,Gandhinagar', NULL, NULL, 50, '[\"Ambulance\",\"Pharmacy\",\"NICU\"]', 'Cardiology,Gastroenterology,Oncology,Neurology', 'Quae quam minus laboriosam illo tenetur eius sunt aut sit magnam nemo.', NULL, 'https://via.placeholder.com/200x200.png/007766?text=hospital+small_image+et', 'https://via.placeholder.com/200x200.png/00bb55?text=hospital+image+qui', 'Qui rerum rem eveniet voluptas inventore asperiores. Adipisci quos labore qui illo corrupti. Neque velit minima quam soluta.\n\nQui eum illo quia quae. Libero molestiae consequuntur vitae velit quibusdam quas ex quae. Autem quia cum harum minima id facilis ratione sunt. Totam rerum molestiae aut et quos.\n\nSunt labore architecto animi pariatur est velit odio. Veniam officia assumenda nihil nesciunt iure aut molestiae distinctio.', 3.10, 0, 1, '2026-03-16 05:31:27', '2026-03-16 05:31:27'),
(54, 'Wuckert, Gaylord and Ortiz Hospital', 'wuckert-gaylord-and-ortiz-hospital-wN8UoS', '9932493776', '', '829 Schinner Valleys Apt. 997\nTraceyfurt, OR 83781', 'Ahmedabad', NULL, NULL, 570, '[\"Blood Bank\",\"PICU\",\"Pharmacy\",\"Ambulance\",\"MRI\",\"ICU\",\"CT Scan\"]', 'Gynecology,Pediatrics,ENT', NULL, NULL, 'https://via.placeholder.com/200x200.png/005522?text=hospital+small_image+nihil', 'https://via.placeholder.com/200x200.png/00aaee?text=hospital+image+velit', NULL, 3.00, 0, 1, '2026-03-16 05:31:27', '2026-03-16 05:31:27'),
(55, 'Stanton PLC Hospital', 'stanton-plc-hospital-vHANwv', NULL, '', '49761 Chandler Island Apt. 850\nSouth Willowland, FL 87675-6448', 'Ahmedabad,Rajkot', NULL, '2020', NULL, '[\"Blood Bank\",\"MRI\",\"Emergency\",\"PICU\",\"Pathology\"]', 'Gynecology,Oncology', 'Ut laborum alias eum magnam nostrum voluptatibus quis aut.', NULL, 'https://via.placeholder.com/200x200.png/0077cc?text=hospital+small_image+omnis', 'https://via.placeholder.com/200x200.png/00eeee?text=hospital+image+ea', 'Nihil ducimus dolorem sed quod. Libero magnam adipisci nisi repellat aut. Est nihil vel est nisi dolorum quis officia.\n\nVitae cumque explicabo sint non illo quaerat. Laboriosam sit aut laboriosam facilis. Saepe qui voluptatum ipsam tempora. Nihil ut sed voluptatem voluptatem et ut dolor.\n\nDistinctio impedit maiores molestiae expedita aut corrupti. Laboriosam minus veritatis error est rerum laborum voluptatem. Laudantium iste odit impedit ea est. Sequi quas accusantium quasi aliquid. Et atque voluptates nobis non ea.', 4.90, 0, 1, '2026-03-16 05:31:27', '2026-03-16 05:31:27'),
(56, 'Tremblay-Bogan Hospital', 'tremblay-bogan-hospital-Hnr2jm', NULL, '', NULL, 'Vadodara,Rajkot', NULL, '1984', 209, '[\"Pharmacy\",\"CT Scan\",\"Emergency\"]', 'Gynecology,Neurology', NULL, 'https://via.placeholder.com/200x200.png/0022aa?text=hospital+logo+voluptas', 'https://via.placeholder.com/200x200.png/00dd22?text=hospital+small_image+vero', NULL, NULL, 4.90, 0, 1, '2026-03-16 05:31:27', '2026-03-16 05:31:27'),
(57, 'Hagenes, Pfannerstill and Batz Hospital', 'hagenes-pfannerstill-and-batz-hospital-3zAx2g', NULL, '', NULL, 'Ahmedabad,Surat', NULL, NULL, NULL, '[\"NICU\",\"Pathology\",\"ICU\",\"Pharmacy\"]', 'Urology,Gastroenterology,Dermatology', 'Nostrum pariatur doloribus illum omnis fuga quaerat nesciunt cumque deleniti repellendus magni quam corporis.', 'https://via.placeholder.com/200x200.png/006633?text=hospital+logo+iusto', 'https://via.placeholder.com/200x200.png/00bb33?text=hospital+small_image+et', NULL, 'Doloremque vero dolor et nesciunt. Tempora voluptatem similique dolorem facere. Placeat libero dolorem quos sit ea voluptatibus quas qui.\n\nNon exercitationem possimus temporibus corrupti deleniti quisquam voluptatum. Possimus nesciunt eveniet nihil est maxime ea consequatur. Nobis tempore similique quidem repellat. Quam repudiandae laborum fuga et.\n\nNostrum unde veritatis et labore laudantium iusto quia. Laboriosam qui sequi aspernatur ipsum. Nobis molestias architecto asperiores. Voluptatem repellat sunt molestiae. Ut illum vel eum dolores est nulla dolorem magnam.', 3.60, 0, 0, '2026-03-16 05:31:27', '2026-03-16 05:31:27'),
(58, 'Kunde-Weber Hospital', 'kunde-weber-hospital-vpIU6B', NULL, '', NULL, 'Delhi,Gandhinagar,Surat', NULL, NULL, NULL, '[\"ICU\",\"CT Scan\",\"Blood Bank\"]', 'Dermatology,Cardiology,ENT,Urology', 'Rerum incidunt vitae nulla rem ut cum modi officiis sint explicabo enim.', NULL, NULL, 'https://via.placeholder.com/200x200.png/000099?text=hospital+image+autem', NULL, 4.90, 0, 0, '2026-03-16 05:31:27', '2026-03-16 05:31:27'),
(59, 'Harvey-Okuneva Hospital', 'harvey-okuneva-hospital-WAHNzT', '9939361137', '', NULL, 'Chennai,Vadodara,Gandhinagar', NULL, '1983', NULL, '[\"PICU\",\"Pharmacy\",\"ICU\",\"NICU\"]', 'Dermatology,Cardiology,Pediatrics', 'Consequatur repellendus sequi amet enim fugiat sunt dolorem est illo non commodi.', NULL, NULL, 'https://via.placeholder.com/200x200.png/005511?text=hospital+image+voluptatem', 'Temporibus laudantium dolores est et iure iure. Accusantium fugiat quia possimus ut unde qui. Aut accusamus tenetur aliquam quasi.\n\nMinus accusamus vel perspiciatis corporis velit ea ipsa. Consequatur incidunt quibusdam quo est. Assumenda enim sit corrupti sint voluptates delectus beatae. Ut beatae omnis omnis quia. Sit voluptatem adipisci deleniti molestias.\n\nAmet optio nemo sunt voluptatem quia. Doloremque nam natus suscipit consequatur quia. Minima architecto ratione incidunt quasi aliquid cupiditate velit officiis.', 3.90, 0, 1, '2026-03-16 05:31:27', '2026-03-16 05:31:27'),
(60, 'Simonis-Stoltenberg Hospital', 'simonis-stoltenberg-hospital-uzgpct', NULL, '', '998 Rickie Mill\nLehnerland, WI 78484-1691', 'Mumbai', NULL, NULL, NULL, '[\"NICU\",\"ICU\",\"PICU\"]', 'Pediatrics,Urology,Orthopedics,Cardiology', 'Beatae dolorem recusandae quam quia modi animi eligendi.', NULL, 'https://via.placeholder.com/200x200.png/00ddee?text=hospital+small_image+quia', NULL, 'Molestias quis ipsum nisi quia. Accusantium sed nesciunt delectus animi pariatur. Architecto iusto eius rerum omnis. Vel beatae quo architecto ipsum natus nostrum beatae ea.\n\nNon nostrum non ut veniam occaecati blanditiis cumque. Assumenda cupiditate dicta quae quidem ab quo. Modi est sit voluptas ratione voluptatem accusamus. Possimus et accusamus est quam et qui.\n\nLaudantium perspiciatis neque quia quaerat voluptatibus maiores in. Dicta aut qui veniam temporibus nam tempora aliquam. Eos ad cupiditate inventore odit quisquam dolores assumenda.', 3.60, 0, 1, '2026-03-16 05:31:27', '2026-03-16 05:31:27'),
(61, 'Jerde, Klein and Lakin Hospital', 'jerde-klein-and-lakin-hospital-xykN8X', NULL, '', NULL, 'Mumbai,Delhi', NULL, '1971', 199, '[\"CT Scan\",\"MRI\",\"PICU\",\"Pharmacy\",\"ICU\"]', 'Gastroenterology,Dermatology,ENT,Oncology,Urology', 'Unde occaecati vitae qui exercitationem vero et ipsam nobis sed quas.', 'https://via.placeholder.com/200x200.png/00ffdd?text=hospital+logo+at', NULL, NULL, 'Provident facere nesciunt quia nam maxime tenetur eum. Id quaerat atque qui ipsam hic eveniet quibusdam. Eligendi amet quis voluptatum et molestias et. Amet fugit nam exercitationem laudantium.\n\nUt rem aut inventore. Est alias mollitia deserunt cupiditate maiores est sequi. Necessitatibus cum quas delectus debitis sint voluptatibus a.\n\nRem voluptatem inventore ut a asperiores laudantium in. Dolor reiciendis doloribus quia excepturi accusamus. Impedit nihil ea dolore repellendus consequatur. Laboriosam dignissimos veritatis ullam vel possimus perferendis.', 4.50, 1, 1, '2026-03-16 05:31:27', '2026-03-16 05:31:27'),
(62, 'Wunsch, Kuphal and Metz Hospital', 'wunsch-kuphal-and-metz-hospital-2rxzrF', NULL, '', '68507 Pasquale Plains Apt. 742\nFerrychester, VT 28428-1827', 'Bengaluru,Delhi,Surat', NULL, '1976', 183, '[\"MRI\",\"Dialysis\",\"CT Scan\"]', 'Oncology,Orthopedics', NULL, NULL, NULL, NULL, 'Enim repellat cupiditate culpa. Nesciunt cum qui asperiores quasi minus cumque corrupti. Voluptate debitis iure vero qui ipsum omnis. Delectus consequatur corrupti occaecati.\n\nOdio omnis modi dolores fugit excepturi. Aut quas qui nisi sit. Perspiciatis fugiat tenetur sequi non impedit dolorem nisi.\n\nNesciunt corporis optio nihil distinctio soluta. Ea voluptatum exercitationem ad consequuntur similique reiciendis dolor voluptas. Rerum perspiciatis asperiores aut tempore.', 4.60, 0, 1, '2026-03-16 05:31:27', '2026-03-16 05:31:27'),
(63, 'Spinka, Gutkowski and Haag Hospital', 'spinka-gutkowski-and-haag-hospital-Zyhb6T', '9801058474', '', '797 Eddie Springs\nLake Ericka, MT 25021-0830', 'Chennai,Gandhinagar', NULL, NULL, NULL, '[\"Dialysis\",\"CT Scan\",\"Pharmacy\",\"MRI\"]', 'Urology,Orthopedics', NULL, 'https://via.placeholder.com/200x200.png/00ff44?text=hospital+logo+sit', NULL, 'https://via.placeholder.com/200x200.png/008800?text=hospital+image+occaecati', 'Recusandae unde ipsum consequuntur ut. Minima earum qui illum beatae. Corrupti eligendi sit vitae.\n\nRerum sed culpa dignissimos eum. Eaque ut iusto nam quibusdam commodi facilis. Quas cum qui eum ipsa molestias dolore maxime. Ipsa quos non sequi aperiam ut earum est.\n\nVoluptas quaerat asperiores possimus placeat natus et esse. Repellat tempore minima veritatis rerum aspernatur mollitia architecto. Omnis numquam aut voluptate laboriosam aliquid. Quis illo sed qui suscipit pariatur mollitia.', 4.50, 1, 1, '2026-03-16 05:31:27', '2026-03-16 05:31:27'),
(64, 'Labadie Ltd Hospital', 'labadie-ltd-hospital-zKwGZa', '9649546943', '', '33179 Alva Fords\nNitzschechester, ND 71967-0555', 'Mumbai,Bengaluru,Rajkot', NULL, '1986', NULL, '[\"NICU\",\"CT Scan\",\"Pharmacy\"]', 'Pediatrics,Orthopedics,Oncology', 'Perferendis atque aspernatur nisi voluptatem corrupti voluptatem voluptatibus nostrum est quod culpa et occaecati.', NULL, 'https://via.placeholder.com/200x200.png/002222?text=hospital+small_image+ab', 'https://via.placeholder.com/200x200.png/004433?text=hospital+image+corporis', NULL, 5.00, 0, 1, '2026-03-16 05:31:27', '2026-03-16 05:31:27'),
(65, 'Langosh and Sons Hospital', 'langosh-and-sons-hospital-Q8SG4S', '9962360529', '', '1463 Mikel Highway Apt. 357\nSouth Florida, OK 18689', 'Pune', NULL, NULL, NULL, '[\"PICU\",\"Blood Bank\",\"ICU\"]', 'Dermatology,ENT,Neurology,Gastroenterology,Urology', 'Reprehenderit nihil qui ducimus enim eius dolor labore placeat.', NULL, NULL, 'https://via.placeholder.com/200x200.png/0044aa?text=hospital+image+consequatur', 'Omnis vel consequatur repellendus sint. Et aut est est eum minus. Facilis soluta quia autem. Omnis in et iste magnam voluptatibus.\n\nItaque voluptatum asperiores doloribus est dignissimos enim nihil ipsam. Maiores quisquam non non enim. Perspiciatis dolorum autem minus omnis molestias cupiditate iste.\n\nRecusandae in officia soluta. Nesciunt ea officiis vero odit quo dolorem porro. Vel incidunt eius nobis porro iusto. Molestiae qui reiciendis sed dolores sit beatae harum.', 4.50, 0, 1, '2026-03-16 05:31:27', '2026-03-16 05:31:27'),
(66, 'Prohaska PLC Hospital', 'prohaska-plc-hospital-Nk23Kv', NULL, '', '653 Bradtke Spring\nSouth Daynaborough, MS 37824-5221', 'Pune', NULL, NULL, NULL, '[\"NICU\",\"MRI\",\"CT Scan\",\"Blood Bank\",\"Emergency\",\"Pathology\"]', 'Gynecology,Orthopedics,Neurology', 'Vel quis alias sed ut ut id iusto voluptatem.', NULL, 'https://via.placeholder.com/200x200.png/00eecc?text=hospital+small_image+maiores', 'https://via.placeholder.com/200x200.png/007755?text=hospital+image+sunt', 'Dolor est veniam autem. Nisi fugit veritatis voluptas ducimus officiis sit.\n\nVoluptas odio ipsum eligendi dolore rerum exercitationem voluptatem. Aut temporibus et eveniet ea similique vel. Magni optio inventore assumenda eum sed adipisci. Qui et sunt sit. Neque quasi qui fugiat et laborum non veritatis dolor.\n\nEt ea commodi aliquid itaque corporis ut aperiam. Sed corrupti non cum quia. Nostrum laudantium repellendus quia. Quo nulla libero ut eos.', 4.10, 0, 1, '2026-03-16 05:31:27', '2026-03-16 05:31:27'),
(67, 'Denesik Group Hospital', 'denesik-group-hospital-c4DKn9', '9549473726', '', '99188 Howe Course Apt. 822\nCarmellafort, ND 21607', 'Rajkot,Bengaluru', NULL, NULL, 763, '[\"Emergency\",\"MRI\",\"Ambulance\",\"CT Scan\"]', 'Neurology,Orthopedics,Gastroenterology,Urology,Pediatrics', NULL, NULL, 'https://via.placeholder.com/200x200.png/002288?text=hospital+small_image+cum', NULL, NULL, 3.60, 1, 1, '2026-03-16 05:31:27', '2026-03-16 05:31:27'),
(68, 'O\'Keefe, Kuhic and Berge Hospital', 'okeefe-kuhic-and-berge-hospital-LEjUcp', NULL, '', '331 Stoltenberg Branch\nBertrammouth, MD 03888', 'Delhi', NULL, NULL, 67, '[\"Pathology\",\"CT Scan\",\"MRI\",\"PICU\",\"Ambulance\"]', 'Urology,Neurology,Pediatrics,Dermatology', NULL, NULL, NULL, NULL, NULL, 3.70, 1, 1, '2026-03-16 05:31:27', '2026-03-16 05:31:27'),
(69, 'Reilly PLC Hospital', 'reilly-plc-hospital-SYBrxe', '9362367392', '', '25760 Hermiston Lake Apt. 682\nWest Darleneville, AZ 20852', 'Surat,Mumbai,Vadodara', NULL, NULL, NULL, '[\"Emergency\",\"Pathology\",\"MRI\",\"Blood Bank\",\"Ambulance\",\"Pharmacy\"]', 'Neurology,Pediatrics,Cardiology', 'Quidem et et quae saepe id aut consequatur optio nesciunt amet expedita neque et consequatur.', NULL, 'https://via.placeholder.com/200x200.png/0088cc?text=hospital+small_image+voluptatem', NULL, 'Voluptatem occaecati distinctio ipsa at incidunt officia eum. Architecto et non eum explicabo. Sed omnis doloribus fugiat eveniet.\n\nQuo blanditiis et corrupti provident animi dolor doloribus. Esse odit doloremque in est odit iure. Nihil quia qui aliquid quia. Ut sunt laudantium perspiciatis vel.\n\nSit eligendi repellendus corporis qui vero ratione. Ab quia voluptas deserunt facere repellendus cupiditate beatae. Optio ut quae recusandae quia ut dolorum nihil.', 4.00, 0, 1, '2026-03-16 05:31:27', '2026-03-16 05:31:27'),
(70, 'Treutel LLC Hospital', 'treutel-llc-hospital-zDH3BX', '9777814624', '', NULL, 'Delhi,Surat', NULL, '2006', 229, '[\"Ambulance\",\"Pathology\",\"CT Scan\",\"MRI\",\"NICU\"]', 'Urology,ENT,Pediatrics', NULL, 'https://via.placeholder.com/200x200.png/00eedd?text=hospital+logo+similique', 'https://via.placeholder.com/200x200.png/00eecc?text=hospital+small_image+asperiores', 'https://via.placeholder.com/200x200.png/0000bb?text=hospital+image+placeat', NULL, 4.70, 0, 1, '2026-03-16 05:31:27', '2026-03-16 05:31:27'),
(71, 'Jones Inc Hospital', 'jones-inc-hospital-MfumZa', NULL, '', NULL, 'Bengaluru,Chennai,Rajkot', NULL, '1977', 457, '[\"ICU\",\"NICU\",\"Blood Bank\",\"Pharmacy\",\"Emergency\",\"Dialysis\"]', 'Urology,Gastroenterology,Pediatrics,Gynecology,ENT', NULL, NULL, NULL, 'https://via.placeholder.com/200x200.png/001144?text=hospital+image+inventore', 'Rerum tempore id at distinctio qui non consequatur. Voluptas accusantium id saepe non cum nobis est. Saepe fugit in in commodi pariatur quod consectetur.\n\nVoluptatem voluptas provident libero nesciunt minus enim. Vitae neque autem doloremque voluptatem. Magni ut a delectus dolor qui neque. Rem eaque et est corporis quaerat excepturi. Veniam repudiandae exercitationem quis sed sit alias.\n\nQuia consectetur dolor autem deleniti a autem labore velit. Ipsam itaque repellendus laboriosam in odit error.', 3.20, 0, 1, '2026-03-16 05:31:27', '2026-03-16 05:31:27');
INSERT INTO `hospitals` (`id`, `name`, `slug`, `phone`, `email`, `address`, `location_ids`, `doctor_ids`, `year_established`, `number_of_beds`, `facilities_ids`, `specialty_ids`, `short_description`, `logo`, `small_image`, `image`, `text`, `rating`, `featured`, `status`, `created_at`, `updated_at`) VALUES
(72, 'Kerluke-Casper Hospital', 'kerluke-casper-hospital-VKpIxZ', NULL, '', NULL, 'Pune,Delhi', NULL, '1972', NULL, '[\"PICU\",\"Emergency\",\"CT Scan\",\"Pharmacy\",\"MRI\"]', 'Gastroenterology,Neurology', 'Dolores tenetur ullam quasi ut voluptatem rerum qui asperiores quibusdam.', 'https://via.placeholder.com/200x200.png/005588?text=hospital+logo+omnis', NULL, 'https://via.placeholder.com/200x200.png/0077bb?text=hospital+image+eos', 'A explicabo enim qui ea. Repudiandae neque asperiores quas enim ad commodi optio ad.\n\nSunt ratione qui ut et. Nobis sit explicabo asperiores atque quasi temporibus voluptas. Provident excepturi suscipit non dolore qui dicta quasi. Corporis cupiditate nihil dolorum necessitatibus in.\n\nUt tempora et id natus. Sit autem eius omnis quia veritatis animi eum. Doloremque earum vitae eum aliquid et aliquid. Voluptatum minima excepturi facere beatae omnis sequi.', 3.30, 0, 1, '2026-03-16 05:31:27', '2026-03-16 05:31:27'),
(73, 'Graham PLC Hospital', 'graham-plc-hospital-MbNGte', '9289258748', '', NULL, 'Pune,Ahmedabad,Vadodara', NULL, '1978', NULL, '[\"PICU\",\"Blood Bank\",\"ICU\"]', 'Neurology,ENT', NULL, NULL, 'https://via.placeholder.com/200x200.png/0066cc?text=hospital+small_image+dolorum', 'https://via.placeholder.com/200x200.png/00bbaa?text=hospital+image+quo', NULL, 3.30, 1, 0, '2026-03-16 05:31:27', '2026-03-16 05:31:27'),
(74, 'Osinski-Ebert Hospital', 'osinski-ebert-hospital-jyMtqS', '9835553381', '', '891 Joany Spring\nSchultzton, AK 44627', 'Gandhinagar', NULL, '1982', 63, '[\"Pathology\",\"Dialysis\",\"Emergency\"]', 'ENT,Oncology,Dermatology,Orthopedics', NULL, NULL, 'https://via.placeholder.com/200x200.png/00dd44?text=hospital+small_image+nihil', 'https://via.placeholder.com/200x200.png/0033ff?text=hospital+image+repellendus', NULL, 3.30, 0, 1, '2026-03-16 05:31:27', '2026-03-16 05:31:27'),
(75, 'Herzog-Mosciski Hospital', 'herzog-mosciski-hospital-iuFzS7', '9278619693', '', '4038 Glover Forges\nRogahnton, GA 03878', 'Rajkot', NULL, NULL, 133, '[\"Emergency\",\"ICU\",\"Dialysis\",\"CT Scan\",\"Ambulance\"]', 'Dermatology,Oncology,Pediatrics,Cardiology', NULL, 'https://via.placeholder.com/200x200.png/001133?text=hospital+logo+iure', NULL, 'https://via.placeholder.com/200x200.png/003333?text=hospital+image+quis', 'Aut fugit sunt harum maiores excepturi odit quam. Et qui non quo in quis. Aut natus sequi voluptates voluptatem quaerat magnam qui repellat. Aut quaerat a pariatur eligendi.\n\nVel sunt molestiae dolorem aperiam maiores voluptatem sint autem. Sapiente omnis maxime molestiae. Sint architecto est explicabo iure facilis. Tempora repellat vero non perspiciatis cum et.\n\nModi quia est atque illo. Nemo consequuntur consequuntur repellendus vel sint sed. Inventore voluptatem impedit atque qui ipsa ab non. Adipisci quod dolores est ut nostrum.', 3.40, 0, 1, '2026-03-16 05:31:27', '2026-03-16 05:31:27'),
(76, 'Murazik and Sons Hospital', 'murazik-and-sons-hospital-lWz44J', '9540154329', '', '2136 Otis Pine\nCummingsbury, CT 31415', 'Mumbai,Gandhinagar,Chennai', NULL, NULL, 472, '[\"Pharmacy\",\"Blood Bank\",\"Ambulance\",\"Dialysis\",\"MRI\",\"Emergency\"]', 'Pediatrics,Gastroenterology,Orthopedics,Dermatology,Urology', NULL, NULL, 'https://via.placeholder.com/200x200.png/005544?text=hospital+small_image+blanditiis', NULL, 'Quia assumenda quis quibusdam ut omnis quo harum. Velit non minima reiciendis assumenda sed. Et et et doloremque et ullam voluptatem.\n\nTempore neque quos aut dolorum doloribus. Qui ratione nisi praesentium fugit id molestiae quae. Consequatur sed et cum eius velit amet aliquid. Dolore nostrum ut dolore.\n\nSit et nihil corrupti non dolor nesciunt. Inventore omnis laboriosam recusandae aut cumque temporibus autem. Dolorum repudiandae aliquid aut aut sit rerum aut. Est quasi ullam illum amet amet quisquam.', 4.50, 1, 1, '2026-03-16 05:31:27', '2026-03-16 05:31:27'),
(77, 'Stoltenberg PLC Hospital', 'stoltenberg-plc-hospital-ijaiW8', '9534326127', '', NULL, 'Bengaluru,Ahmedabad', NULL, NULL, NULL, '[\"NICU\",\"Dialysis\",\"Pharmacy\",\"ICU\",\"Blood Bank\"]', 'Orthopedics,Urology', 'Et non laborum eos ut hic inventore veritatis veritatis nesciunt soluta et repellat quis dolore molestiae.', 'https://via.placeholder.com/200x200.png/002200?text=hospital+logo+amet', NULL, NULL, 'Et est qui cupiditate minima deserunt illo. Recusandae modi veniam corporis labore vel perferendis molestias. Nisi placeat et id quis repudiandae.\n\nAccusamus quas voluptates nulla ad architecto. Assumenda sunt eum delectus blanditiis tenetur natus et debitis. Ex est ipsa praesentium velit quis ut.\n\nMolestiae sint amet qui. Possimus labore ea vero ducimus. Aut aut quidem sint reiciendis aut excepturi veritatis voluptatem.', 3.50, 1, 0, '2026-03-16 05:31:27', '2026-03-16 05:31:27'),
(78, 'Wyman LLC Hospital', 'wyman-llc-hospital-alS61j', NULL, '', '9346 Wayne Forks\nDanialport, NY 17091-7401', 'Surat,Chennai,Bengaluru', NULL, NULL, 743, '[\"Ambulance\",\"NICU\",\"Blood Bank\"]', 'Cardiology,Pediatrics,Orthopedics,Dermatology,Gastroenterology', 'Enim non temporibus commodi ex ullam consequuntur excepturi fuga quis quisquam officiis voluptas perspiciatis error quo.', 'https://via.placeholder.com/200x200.png/00bb11?text=hospital+logo+ut', 'https://via.placeholder.com/200x200.png/0044ee?text=hospital+small_image+autem', 'https://via.placeholder.com/200x200.png/002222?text=hospital+image+necessitatibus', NULL, 3.10, 0, 1, '2026-03-16 05:31:27', '2026-03-16 05:31:27'),
(79, 'Grant-Conn Hospital', 'grant-conn-hospital-ohqG42', '9335443689', '', NULL, 'Chennai,Mumbai,Rajkot', NULL, '1983', 348, '[\"Pathology\",\"MRI\",\"Ambulance\",\"ICU\",\"Pharmacy\",\"CT Scan\",\"Dialysis\"]', 'Gynecology,Dermatology,Cardiology,Urology', NULL, 'https://via.placeholder.com/200x200.png/007755?text=hospital+logo+voluptatem', 'https://via.placeholder.com/200x200.png/0022ff?text=hospital+small_image+quia', NULL, 'Cupiditate esse aut doloribus consequuntur. Maxime rem sapiente accusamus possimus ab qui. Id ut illo consequuntur sit sapiente. Qui aut error consequatur rem quibusdam.\n\nError odio magnam sint veniam maiores. Qui molestiae dolorum fugiat odio ullam consequatur quasi. Atque molestias qui odit et qui nihil.\n\nEx totam suscipit earum qui ut modi ut. Culpa aut hic aut earum. Sapiente ad sapiente voluptatum vel molestias quasi eos.', 4.90, 0, 1, '2026-03-16 05:31:27', '2026-03-16 05:31:27'),
(80, 'Kris-Kerluke Hospital', 'kris-kerluke-hospital-nYzkSX', '9180828595', '', '9547 Orn Light Suite 784\nHerzogberg, CA 09168-6582', 'Vadodara,Ahmedabad', NULL, NULL, NULL, '[\"Pathology\",\"Emergency\",\"ICU\",\"Dialysis\",\"CT Scan\",\"NICU\"]', 'Urology,Dermatology,Gynecology,Cardiology,Pediatrics', NULL, NULL, NULL, NULL, NULL, 4.80, 0, 0, '2026-03-16 05:31:27', '2026-03-16 05:31:27'),
(81, 'McDermott-Rau Hospital', 'mcdermott-rau-hospital-LfaJ4j', NULL, '', NULL, 'Pune,Delhi,Gandhinagar', NULL, NULL, NULL, '[\"CT Scan\",\"Dialysis\",\"MRI\"]', 'Cardiology,Pediatrics', 'Dolores consequatur est nam et sequi architecto repellat dicta.', 'https://via.placeholder.com/200x200.png/00dd77?text=hospital+logo+blanditiis', NULL, NULL, NULL, 4.30, 0, 1, '2026-03-16 05:31:27', '2026-03-16 05:31:27'),
(82, 'Bailey-Turcotte Hospital', 'bailey-turcotte-hospital-nQ5BRJ', '9295370669', '', '977 Schiller Motorway\nJordaneshire, KS 27913', 'Surat,Vadodara,Pune', NULL, NULL, 314, '[\"Emergency\",\"Dialysis\",\"PICU\"]', 'Urology,Pediatrics,Oncology,Orthopedics', 'Perspiciatis id est doloribus unde amet eos placeat.', NULL, NULL, 'https://via.placeholder.com/200x200.png/00ff11?text=hospital+image+debitis', 'Dicta qui qui voluptatem dolorem. Aut delectus saepe nemo provident aut eius facilis autem. Aspernatur nihil animi autem nam. Delectus autem deserunt quas at.\n\nQui in quos praesentium numquam. Expedita esse vel velit praesentium debitis tempora veritatis sed. Est aperiam laborum suscipit assumenda ullam. Sed quis adipisci voluptatibus.\n\nSed accusamus consectetur quod ut exercitationem. Aliquid est non reprehenderit iure eos sint. Itaque qui quia aut labore et officia.', 4.90, 0, 0, '2026-03-16 05:31:27', '2026-03-16 05:31:27'),
(83, 'Predovic, Daugherty and Predovic Hospital', 'predovic-daugherty-and-predovic-hospital-03GtKg', NULL, '', NULL, 'Rajkot,Bengaluru', NULL, '2022', 451, '[\"CT Scan\",\"Pharmacy\",\"Emergency\",\"ICU\",\"Blood Bank\",\"Ambulance\"]', 'Gastroenterology,ENT', NULL, 'https://via.placeholder.com/200x200.png/00bbff?text=hospital+logo+nostrum', 'https://via.placeholder.com/200x200.png/006655?text=hospital+small_image+alias', NULL, 'Ullam eos voluptatibus a est dolorem dicta dolor. Sequi fuga quaerat doloribus eum neque neque laudantium. Rem fugiat sunt et quo aut quod voluptatem.\n\nNihil expedita autem molestias sapiente. Culpa est ipsum ut tenetur quidem eius.\n\nAut perspiciatis voluptatem in quibusdam. Dicta id autem at ea molestias hic totam eum. Aliquid repellendus nisi et aspernatur. Qui omnis quaerat consequatur esse.', 3.70, 0, 1, '2026-03-16 05:31:27', '2026-03-16 05:31:27'),
(84, 'Stark, Corkery and Marvin Hospital', 'stark-corkery-and-marvin-hospital-gabC5j', NULL, '', NULL, 'Vadodara', NULL, '2007', NULL, '[\"MRI\",\"Pharmacy\",\"Dialysis\",\"Pathology\"]', 'Orthopedics,Gynecology', 'Quia officia minus occaecati qui ut debitis sapiente ut vel necessitatibus beatae expedita.', 'https://via.placeholder.com/200x200.png/00ff66?text=hospital+logo+eligendi', NULL, NULL, NULL, 4.90, 0, 1, '2026-03-16 05:31:27', '2026-03-16 05:31:27'),
(85, 'Hill, Luettgen and Hermann Hospital', 'hill-luettgen-and-hermann-hospital-wuzu8I', '9428886799', '', NULL, 'Ahmedabad', NULL, NULL, NULL, '[\"CT Scan\",\"Emergency\",\"NICU\"]', 'Urology,Pediatrics', 'Omnis et quae deleniti animi reprehenderit id animi alias.', 'https://via.placeholder.com/200x200.png/00dd11?text=hospital+logo+nisi', 'https://via.placeholder.com/200x200.png/00ffcc?text=hospital+small_image+eos', NULL, 'Iure aut voluptatem voluptatem aut. Dolores adipisci molestiae eius vitae vel. Est vel commodi harum tempore eaque.\n\nEligendi et perferendis ut qui cupiditate quas. Dolorum ut vel voluptatem debitis quis quia. Sequi incidunt non ut error error totam quo. Accusamus qui qui libero veritatis.\n\nRatione et quibusdam quae blanditiis. Similique ipsa id et aut facilis ea. Adipisci nesciunt a aut sunt debitis sequi placeat. Assumenda quia aperiam dicta iure.', 4.00, 0, 1, '2026-03-16 05:31:27', '2026-03-16 05:31:27'),
(86, 'Kohler-Ziemann Hospital', 'kohler-ziemann-hospital-49tTHy', NULL, '', NULL, 'Vadodara', NULL, NULL, 267, '[\"CT Scan\",\"ICU\",\"Blood Bank\",\"NICU\",\"Pathology\",\"MRI\",\"Emergency\"]', 'Oncology,Cardiology,Neurology', NULL, NULL, NULL, NULL, NULL, 3.30, 0, 1, '2026-03-16 05:31:27', '2026-03-16 05:31:27'),
(87, 'Koelpin PLC Hospital', 'koelpin-plc-hospital-pTrTT9', NULL, '', NULL, 'Surat', NULL, NULL, NULL, '[\"Dialysis\",\"ICU\",\"MRI\"]', 'Pediatrics,Orthopedics,Gynecology', 'A qui ut cumque delectus et rerum voluptatibus porro necessitatibus commodi nemo quo officiis.', 'https://via.placeholder.com/200x200.png/005555?text=hospital+logo+veritatis', NULL, NULL, 'Maiores eum non corporis. Esse blanditiis ut modi sed dicta. Aut aliquam vel libero ducimus dolor doloremque. Voluptatum corrupti quod inventore asperiores doloremque minus itaque temporibus.\n\nEum est atque non consequatur. Perferendis consectetur quia commodi fugit numquam provident ex adipisci. Vero voluptatem architecto harum voluptatibus.\n\nMinima sint sit facere nostrum consequatur. Unde modi quibusdam qui quia sed.', 4.80, 0, 1, '2026-03-16 05:31:27', '2026-03-16 05:31:27'),
(88, 'Cummerata-Kuvalis Hospital', 'cummerata-kuvalis-hospital-SKi21Z', '9055753393', '', '7123 Raymundo Rest\nMarquesside, WA 33361-6970', 'Mumbai', NULL, '1975', NULL, '[\"Ambulance\",\"Dialysis\",\"Emergency\",\"NICU\",\"CT Scan\",\"MRI\",\"PICU\"]', 'Orthopedics,Urology,Neurology,Oncology', 'Voluptatem hic laboriosam nobis amet explicabo ea fugiat quaerat quia enim recusandae reprehenderit ut.', NULL, NULL, 'https://via.placeholder.com/200x200.png/003322?text=hospital+image+adipisci', 'Dolore ex rerum quaerat id dolorem quidem. Accusamus illo quis explicabo. Distinctio sint a at vel consequuntur. Eveniet necessitatibus corporis dicta debitis veniam.\n\nAd accusamus maxime et aspernatur. Nemo quas dolorem sint ducimus ipsum iste provident. Accusamus suscipit ducimus omnis est. Officia quia et voluptas delectus aspernatur eum eveniet.\n\nCumque delectus ipsum vitae. Laudantium voluptatem corporis quia accusamus dicta. Earum natus qui dignissimos minus.', 4.70, 0, 1, '2026-03-16 05:31:27', '2026-03-16 05:31:27'),
(89, 'Daniel, Kautzer and Kunde Hospital', 'daniel-kautzer-and-kunde-hospital-78nJ9y', NULL, '', NULL, 'Rajkot,Delhi', NULL, NULL, NULL, '[\"Dialysis\",\"Emergency\",\"ICU\",\"Pathology\",\"Pharmacy\"]', 'Neurology,Cardiology,Orthopedics,Oncology,Gastroenterology', 'Ut repudiandae eum et asperiores quo quis ea non eum consequatur sint iste.', 'https://via.placeholder.com/200x200.png/009944?text=hospital+logo+facilis', NULL, 'https://via.placeholder.com/200x200.png/0022dd?text=hospital+image+neque', 'Error dolorem aut consequatur ipsum illum. Quia libero totam voluptatem enim minus illum occaecati. Hic beatae expedita est esse id autem. Tempora repellendus aperiam nulla qui voluptas quis ex veritatis.\n\nEnim facilis quia earum provident magni. Quidem molestias deleniti eius aspernatur. Consequuntur tempora perferendis provident pariatur quis voluptas. Quae qui non iure porro.\n\nAut sint ut nisi nisi consequatur recusandae qui suscipit. A sed et quidem odio qui mollitia. Quo non ut voluptatum consequuntur omnis perferendis voluptas.', 4.00, 0, 1, '2026-03-16 05:31:27', '2026-03-16 05:31:27'),
(90, 'Hirthe Group Hospital', 'hirthe-group-hospital-LqIbhk', NULL, '', NULL, 'Vadodara', NULL, NULL, 555, '[\"ICU\",\"Pathology\",\"Ambulance\",\"Blood Bank\"]', 'Gastroenterology,Pediatrics,Gynecology,Urology,Neurology', NULL, NULL, 'https://via.placeholder.com/200x200.png/00cc77?text=hospital+small_image+aut', NULL, 'Minima reiciendis consectetur quae ex ipsam doloremque. Expedita aliquid dolor itaque et et quasi cumque. Doloremque perferendis doloribus commodi ab inventore quidem architecto. Nam velit eum quidem in dolores repudiandae laudantium.\n\nEst unde sequi illo id sunt sint eaque. Id repellat eum sint et ratione sapiente nulla. Quis optio facere molestiae.\n\nExpedita eos porro nihil non cupiditate quae. Ea quo omnis culpa reprehenderit pariatur ipsum. Saepe voluptatem vitae fuga iure aut. Perspiciatis harum esse iste ut.', 3.40, 0, 0, '2026-03-16 05:31:27', '2026-03-16 05:31:27'),
(91, 'Batz-Rodriguez Hospital', 'batz-rodriguez-hospital-fxu90T', NULL, '', NULL, 'Chennai,Pune', NULL, NULL, 113, '[\"NICU\",\"ICU\",\"MRI\",\"Pathology\"]', 'Urology,Gynecology,Dermatology,Orthopedics', NULL, 'https://via.placeholder.com/200x200.png/00ee66?text=hospital+logo+quam', NULL, NULL, 'Ipsam dolore sunt quis nisi necessitatibus dolorum. Et non temporibus aut quis beatae rerum et. Nostrum similique repellat cumque. Ab in corrupti labore reiciendis eos.\n\nQui ut ex reiciendis eaque sequi tenetur. Veniam et ad dolorem aut. Laboriosam fugit ut similique rerum. Nobis eum voluptatem voluptatibus nobis.\n\nQuis autem possimus aut ipsam sint. Soluta blanditiis numquam dolores velit nostrum. Eos voluptates qui quasi et incidunt incidunt.', 3.80, 0, 1, '2026-03-16 05:31:27', '2026-03-16 05:31:27'),
(92, 'Homenick Ltd Hospital', 'homenick-ltd-hospital-uQinS9', NULL, '', NULL, 'Mumbai,Vadodara,Bengaluru', NULL, '2002', 254, '[\"NICU\",\"PICU\",\"Ambulance\",\"Emergency\",\"Blood Bank\",\"CT Scan\",\"MRI\"]', 'Gastroenterology,Neurology,Gynecology,ENT,Orthopedics', NULL, NULL, NULL, NULL, NULL, 3.00, 0, 1, '2026-03-16 05:31:27', '2026-03-16 05:31:27'),
(93, 'Waelchi LLC Hospital', 'waelchi-llc-hospital-gMfTxO', NULL, '', NULL, 'Vadodara', NULL, NULL, 426, '[\"Blood Bank\",\"MRI\",\"Pathology\",\"PICU\"]', 'ENT,Oncology,Gynecology,Cardiology,Pediatrics', NULL, 'https://via.placeholder.com/200x200.png/00cc11?text=hospital+logo+et', NULL, NULL, 'Velit nostrum possimus perferendis omnis doloribus quaerat. Eos asperiores quis rem porro ullam sapiente harum. Voluptates beatae dolore ut quasi ipsam.\n\nNeque veritatis non id iusto. Non accusantium aut aspernatur voluptatum officiis maxime nulla qui. Perferendis dolorum deserunt repudiandae est. Repellat est ad nulla quo.\n\nOptio omnis vel et laboriosam suscipit mollitia doloremque. Ut laudantium architecto quidem modi ex voluptatum. Perspiciatis quasi qui aut unde. Minima vel quibusdam aut velit dolores.', 3.30, 0, 1, '2026-03-16 05:31:27', '2026-03-16 05:31:27'),
(94, 'Windler Ltd Hospital', 'windler-ltd-hospital-AT0WAa', '9575794703', '', NULL, 'Bengaluru,Ahmedabad', NULL, '1999', 210, '[\"Ambulance\",\"MRI\",\"Dialysis\",\"PICU\"]', 'Neurology,Pediatrics,Oncology', 'Atque ad non dolorem nihil modi ratione magni vel consequatur facere et nisi expedita dolorum voluptas consequatur.', 'https://via.placeholder.com/200x200.png/0088ee?text=hospital+logo+dignissimos', 'https://via.placeholder.com/200x200.png/00ee55?text=hospital+small_image+veritatis', NULL, NULL, 4.60, 0, 1, '2026-03-16 05:31:27', '2026-03-16 05:31:27'),
(95, 'Sipes, Leffler and Denesik Hospital', 'sipes-leffler-and-denesik-hospital-bDopI2', '9319758110', '', NULL, 'Surat', NULL, '1989', NULL, '[\"Blood Bank\",\"PICU\",\"CT Scan\",\"Pathology\",\"Emergency\",\"ICU\",\"NICU\"]', 'Oncology,ENT', NULL, 'https://via.placeholder.com/200x200.png/005522?text=hospital+logo+assumenda', 'https://via.placeholder.com/200x200.png/00ee44?text=hospital+small_image+at', 'https://via.placeholder.com/200x200.png/00aa99?text=hospital+image+explicabo', NULL, 4.20, 0, 0, '2026-03-16 05:31:27', '2026-03-16 05:31:27'),
(96, 'Mayer Group Hospital', 'mayer-group-hospital-T9AAdj', NULL, '', '62408 Torrance Turnpike\nPort Daisybury, UT 19988', 'Delhi,Chennai,Surat', NULL, '1984', 756, '[\"CT Scan\",\"Emergency\",\"NICU\",\"Blood Bank\"]', 'Dermatology,Orthopedics,Urology,Oncology,Cardiology', NULL, 'https://via.placeholder.com/200x200.png/0022ee?text=hospital+logo+velit', 'https://via.placeholder.com/200x200.png/008833?text=hospital+small_image+animi', NULL, NULL, 3.50, 0, 1, '2026-03-16 05:31:27', '2026-03-16 05:31:27'),
(97, 'Boyer-Wisoky Hospital', 'boyer-wisoky-hospital-gBfEes', '9603893339', '', NULL, 'Bengaluru,Delhi', NULL, NULL, NULL, '[\"NICU\",\"Ambulance\",\"Pathology\",\"CT Scan\",\"Pharmacy\",\"Blood Bank\"]', 'ENT,Urology,Pediatrics', NULL, 'https://via.placeholder.com/200x200.png/004422?text=hospital+logo+possimus', 'https://via.placeholder.com/200x200.png/001144?text=hospital+small_image+numquam', NULL, NULL, 3.60, 0, 1, '2026-03-16 05:31:27', '2026-03-16 05:31:27'),
(98, 'Braun Group Hospital', 'braun-group-hospital-LAuKM8', '9744042849', '', '235 Lockman Plain\nWest Leeside, VA 62428', 'Ahmedabad,Gandhinagar', NULL, '1983', NULL, '[\"PICU\",\"CT Scan\",\"Dialysis\",\"Emergency\",\"ICU\"]', 'Urology,Neurology', 'Dicta consequatur ut quia enim tempore voluptatem eos est optio accusantium ullam ducimus.', NULL, NULL, 'https://via.placeholder.com/200x200.png/003344?text=hospital+image+harum', NULL, 4.10, 0, 1, '2026-03-16 05:31:27', '2026-03-16 05:31:27'),
(99, 'Nikolaus-Goodwin Hospital', 'nikolaus-goodwin-hospital-kAUXTK', '9286338789', '', '62297 Damian Ferry Apt. 642\nPort Duncanmouth, NY 37684-1478', 'Chennai', NULL, '1975', 588, '[\"Blood Bank\",\"PICU\",\"ICU\",\"Dialysis\",\"MRI\",\"Pharmacy\"]', 'Urology,Gastroenterology,ENT,Pediatrics', NULL, NULL, NULL, NULL, NULL, 5.00, 1, 1, '2026-03-16 05:31:27', '2026-03-16 05:31:27'),
(100, 'Blick, Gutmann and Mosciski Hospital', 'blick-gutmann-and-mosciski-hospital-DiwMZE', NULL, '', '730 Maudie Park Apt. 628\nSchinnerview, SD 69704-5286', 'Bengaluru,Pune,Rajkot', NULL, NULL, 119, '[\"Pathology\",\"Ambulance\",\"Emergency\",\"Pharmacy\",\"Dialysis\",\"Blood Bank\",\"CT Scan\"]', 'Gastroenterology,Oncology,Urology', NULL, NULL, NULL, 'https://via.placeholder.com/200x200.png/004433?text=hospital+image+tenetur', NULL, 3.10, 0, 1, '2026-03-16 05:31:27', '2026-03-16 05:31:27');

-- --------------------------------------------------------

--
-- Table structure for table `image_presets`
--

CREATE TABLE `image_presets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(25) DEFAULT NULL,
  `width` int(11) NOT NULL,
  `height` int(11) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `image_presets`
--

INSERT INTO `image_presets` (`id`, `name`, `width`, `height`, `status`) VALUES
(1, 'small', 36, 36, 0),
(2, 'avatar', 30, 30, 0),
(3, 'photo', 100, 100, 0),
(4, 'thumb', 130, 100, 0),
(5, 'profile', 370, 250, 0),
(6, 'testimonials', 250, 318, 0),
(7, 'slider', 770, 520, 0),
(8, 'property_listing', 300, 350, 0),
(9, 'agent_avatar', 300, 334, 0),
(10, 'portfolio_image', 347, 200, 0),
(11, 'blog_image_large', 837, 523, 0),
(12, 'blog_image_front', 515, 322, 0),
(13, 'logo', 150, 106, 0),
(14, 'full', 0, 0, 0);

-- --------------------------------------------------------

--
-- Table structure for table `locations`
--

CREATE TABLE `locations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `parent_id` bigint(20) UNSIGNED DEFAULT NULL,
  `text` text DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `locations`
--

INSERT INTO `locations` (`id`, `name`, `slug`, `parent_id`, `text`, `status`, `created_at`, `updated_at`) VALUES
(1, 'India', 'india', NULL, 'Country in South Asia', 0, '2026-03-16 06:38:25', '2026-03-17 06:24:52'),
(2, 'Delhi', 'delhi', 1, 'National Capital Territory of India', 0, '2026-03-16 06:38:25', '2026-03-16 06:38:25'),
(3, 'Uttar Pradesh', 'uttar-pradesh', 1, 'State in northern India', 0, '2026-03-16 06:38:25', '2026-03-16 06:38:25'),
(4, 'Maharashtra', 'maharashtra', 1, 'State in western India', 0, '2026-03-16 06:38:25', '2026-03-16 06:38:25'),
(5, 'New Delhi', 'new-delhi', 2, 'Capital city of India', 0, '2026-03-16 06:38:25', '2026-03-16 06:38:25'),
(6, 'Noida', 'noida', 3, 'City in Uttar Pradesh', 0, '2026-03-16 06:38:25', '2026-03-16 06:38:25'),
(7, 'Lucknow', 'lucknow', 3, 'Capital of Uttar Pradesh', 0, '2026-03-16 06:38:25', '2026-03-16 06:38:25'),
(8, 'Mumbai', 'mumbai', 4, 'Financial capital of India', 0, '2026-03-16 06:38:25', '2026-03-16 06:38:25');

-- --------------------------------------------------------

--
-- Table structure for table `mega_menus`
--

CREATE TABLE `mega_menus` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `menu_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(100) DEFAULT NULL,
  `links` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `menugroups`
--

CREATE TABLE `menugroups` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `menugroups`
--

INSERT INTO `menugroups` (`id`, `title`) VALUES
(1, 'Main Menu'),
(2, 'Footer Menu'),
(3, 'Contact'),
(4, 'Legal');

-- --------------------------------------------------------

--
-- Table structure for table `menus`
--

CREATE TABLE `menus` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `parent_id` tinyint(4) NOT NULL,
  `title` varchar(50) NOT NULL,
  `url` varchar(100) NOT NULL,
  `type` tinyint(4) NOT NULL DEFAULT 0,
  `position` tinyint(4) NOT NULL,
  `group_id` tinyint(4) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `menus`
--

INSERT INTO `menus` (`id`, `parent_id`, `title`, `url`, `type`, `position`, `group_id`, `status`) VALUES
(1, 0, 'About Us', 'about-us', 2, 1, 2, 1),
(2, 0, 'Services', 'services', 2, 2, 2, 0),
(3, 0, 'Industry', 'industry', 2, 3, 2, 1),
(4, 0, 'Portfolio', '#', 2, 5, 2, 1),
(5, 0, 'Blog', 'blogs', 2, 4, 2, 0),
(6, 0, 'Career', 'career', 2, 6, 2, 0),
(7, 0, 'Email', 'https://mastheadtechnologies.com:2096/', 1, 7, 1, 1),
(8, 0, 'Contact Us', 'contact-us', 2, 8, 3, 0),
(9, 0, 'Terms and Conditions', 'terms-and-conditions', 0, 9, 4, 0),
(10, 0, 'Privacy Policy', 'privacy-policy', 0, 10, 4, 0);

-- --------------------------------------------------------

--
-- Table structure for table `metainfos`
--

CREATE TABLE `metainfos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `metable_id` bigint(20) UNSIGNED NOT NULL,
  `metable_type` varchar(255) NOT NULL,
  `meta_description` varchar(255) DEFAULT NULL,
  `meta_keywords` varchar(255) DEFAULT NULL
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
(3, '2023_11_28_131149_create_site_settings_table', 1),
(4, '2023_11_28_131201_create_smtp_settings_table', 1),
(5, '2023_11_28_131225_create_menus_table', 1),
(6, '2023_11_28_131244_create_pages_table', 1),
(7, '2023_11_28_131306_create_modules_table', 1),
(8, '2023_11_28_132524_create_image_presets_table', 1),
(9, '2023_12_05_064558_create_menugroups_table', 1),
(10, '2023_12_05_120341_create_blogcategories_table', 1),
(11, '2023_12_05_120351_create_blogs_table', 1),
(12, '2023_12_05_120456_create_blogtags_table', 1),
(13, '2024_02_15_074005_create_testimonials_table', 1),
(14, '2025_04_16_114251_create_metainfos_table', 1),
(15, '2025_04_17_152736_create_mega_menus_table', 1),
(16, '2025_04_26_072044_create_permission_tables', 1),
(17, '2025_05_24_222344_add_group_name_to_permissions_table', 1),
(18, '2025_07_28_165351_create_locations_table', 1),
(19, '2025_07_28_165351_create_specialties_table', 1),
(20, '2025_07_28_170138_create_doctors_table', 1),
(21, '2025_07_28_170418_create_hospitals_table', 1),
(22, '2025_07_28_172105_create_doctor_educations_table', 1),
(23, '2025_07_28_172154_create_appointments_table', 1),
(25, '2025_08_05_103341_create_services_table', 2),
(26, '2026_03_16_103028_create_facilities_table', 2);

-- --------------------------------------------------------

--
-- Table structure for table `model_has_permissions`
--

CREATE TABLE `model_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `model_has_roles`
--

CREATE TABLE `model_has_roles` (
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `model_has_roles`
--

INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES
(1, 'App\\Models\\User', 1);

-- --------------------------------------------------------

--
-- Table structure for table `modules`
--

CREATE TABLE `modules` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `heading` varchar(255) DEFAULT NULL,
  `link` varchar(255) DEFAULT NULL,
  `small_text` varchar(400) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `text` mediumtext DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pages`
--

CREATE TABLE `pages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(50) NOT NULL,
  `menu_id` varchar(255) DEFAULT NULL,
  `link` varchar(255) DEFAULT NULL,
  `small_text` varchar(400) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `text` mediumtext DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `group_name` varchar(255) DEFAULT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `group_name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'smtp.menu', 'smtp', 'web', '2025-07-31 00:04:09', '2025-07-31 00:04:09'),
(2, 'smtp.setting', 'smtp', 'web', '2025-07-31 00:04:09', '2025-07-31 00:04:09'),
(3, 'site.menu', 'site', 'web', '2025-07-31 00:04:09', '2025-07-31 00:04:09'),
(4, 'site.setting', 'site', 'web', '2025-07-31 00:04:09', '2025-07-31 00:04:09'),
(5, 'role.menu', 'role', 'web', '2025-07-31 00:04:09', '2025-07-31 00:04:09'),
(6, 'role.index', 'role', 'web', '2025-07-31 00:04:09', '2025-07-31 00:04:09'),
(7, 'role.create', 'role', 'web', '2025-07-31 00:04:09', '2025-07-31 00:04:09'),
(8, 'role.edit', 'role', 'web', '2025-07-31 00:04:09', '2025-07-31 00:04:09'),
(9, 'role.delete', 'role', 'web', '2025-07-31 00:04:09', '2025-07-31 00:04:09'),
(10, 'permission.index', 'role', 'web', '2025-07-31 00:04:09', '2025-07-31 00:04:09'),
(11, 'permission.create', 'role', 'web', '2025-07-31 00:04:09', '2025-07-31 00:04:09'),
(12, 'permission.edit', 'role', 'web', '2025-07-31 00:04:09', '2025-07-31 00:04:09'),
(13, 'permission.delete', 'role', 'web', '2025-07-31 00:04:09', '2025-07-31 00:04:09'),
(14, 'add.roles.permission', 'role', 'web', '2025-07-31 00:04:09', '2025-07-31 00:04:09'),
(15, 'all.roles.permission', 'role', 'web', '2025-07-31 00:04:09', '2025-07-31 00:04:09'),
(16, 'admin.menu', 'admin', 'web', '2025-07-31 00:04:09', '2025-07-31 00:04:09'),
(17, 'all.admin', 'admin', 'web', '2025-07-31 00:04:09', '2025-07-31 00:04:09'),
(18, 'add.admin', 'admin', 'web', '2025-07-31 00:04:09', '2025-07-31 00:04:09'),
(19, 'all.users', 'admin', 'web', '2025-07-31 00:04:09', '2025-07-31 00:04:09'),
(20, 'image_preset.menu', 'image_preset', 'web', '2025-07-31 00:04:09', '2025-07-31 00:04:09'),
(21, 'image_preset.index', 'image_preset', 'web', '2025-07-31 00:04:09', '2025-07-31 00:04:09'),
(22, 'image_preset.create', 'image_preset', 'web', '2025-07-31 00:04:09', '2025-07-31 00:04:09'),
(23, 'image_preset.edit', 'image_preset', 'web', '2025-07-31 00:04:09', '2025-07-31 00:04:09'),
(24, 'image_preset.status', 'image_preset', 'web', '2025-07-31 00:04:09', '2025-07-31 00:04:09'),
(25, 'image_preset.delete', 'image_preset', 'web', '2025-07-31 00:04:09', '2025-07-31 00:04:09'),
(26, 'module.menu', 'module', 'web', '2025-07-31 00:04:09', '2025-07-31 00:04:09'),
(27, 'module.index', 'module', 'web', '2025-07-31 00:04:09', '2025-07-31 00:04:09'),
(28, 'module.create', 'module', 'web', '2025-07-31 00:04:09', '2025-07-31 00:04:09'),
(29, 'module.delete', 'module', 'web', '2025-07-31 00:04:09', '2025-07-31 00:04:09'),
(30, 'pages.menu', 'pages', 'web', '2025-07-31 00:04:09', '2025-07-31 00:04:09'),
(31, 'pages.create', 'pages', 'web', '2025-07-31 00:04:09', '2025-07-31 00:04:09'),
(32, 'pages.index', 'pages', 'web', '2025-07-31 00:04:09', '2025-07-31 00:04:09'),
(33, 'pages.edit', 'pages', 'web', '2025-07-31 00:04:09', '2025-07-31 00:04:09'),
(34, 'pages.status', 'pages', 'web', '2025-07-31 00:04:09', '2025-07-31 00:04:09'),
(35, 'pages.delete', 'pages', 'web', '2025-07-31 00:04:09', '2025-07-31 00:04:09'),
(36, 'blog.menu', 'post', 'web', '2025-07-31 00:04:09', '2025-07-31 00:04:09'),
(37, 'blog.index', 'post', 'web', '2025-07-31 00:04:09', '2025-07-31 00:04:09'),
(38, 'blog.create', 'post', 'web', '2025-07-31 00:04:09', '2025-07-31 00:04:09'),
(39, 'blog.edit', 'post', 'web', '2025-07-31 00:04:09', '2025-07-31 00:04:09'),
(40, 'blog.delete', 'post', 'web', '2025-07-31 00:04:09', '2025-07-31 00:04:09'),
(41, 'tag.menu', 'tag', 'web', '2025-07-31 00:04:09', '2025-07-31 00:04:09'),
(42, 'tag.index', 'tag', 'web', '2025-07-31 00:04:09', '2025-07-31 00:04:09'),
(43, 'tag.create', 'tag', 'web', '2025-07-31 00:04:09', '2025-07-31 00:04:09'),
(44, 'tag.edit', 'tag', 'web', '2025-07-31 00:04:09', '2025-07-31 00:04:09'),
(45, 'tag.delete', 'tag', 'web', '2025-07-31 00:04:09', '2025-07-31 00:04:09'),
(46, 'menus.menu', 'menus', 'web', '2025-07-31 00:04:09', '2025-07-31 00:04:09'),
(47, 'menus.index', 'menus', 'web', '2025-07-31 00:04:09', '2025-07-31 00:04:09'),
(48, 'menus.create', 'menus', 'web', '2025-07-31 00:04:09', '2025-07-31 00:04:09'),
(49, 'menus.edit', 'menus', 'web', '2025-07-31 00:04:09', '2025-07-31 00:04:09'),
(50, 'menus.delete', 'menus', 'web', '2025-07-31 00:04:09', '2025-07-31 00:04:09'),
(51, 'menus.status', 'menus', 'web', '2025-07-31 00:04:09', '2025-07-31 00:04:09'),
(52, 'menugroup.menu', 'menugroup', 'web', '2025-07-31 00:04:09', '2025-07-31 00:04:09'),
(53, 'menugroup.index', 'menugroup', 'web', '2025-07-31 00:04:09', '2025-07-31 00:04:09'),
(54, 'menugroup.create', 'menugroup', 'web', '2025-07-31 00:04:09', '2025-07-31 00:04:09'),
(55, 'menugroup.edit', 'menugroup', 'web', '2025-07-31 00:04:09', '2025-07-31 00:04:09'),
(56, 'menugroup.delete', 'menugroup', 'web', '2025-07-31 00:04:09', '2025-07-31 00:04:09'),
(57, 'blogcategory.menu', 'blogcategory', 'web', '2025-07-31 00:04:09', '2025-07-31 00:04:09'),
(58, 'blogcategory.create', 'blogcategory', 'web', '2025-07-31 00:04:09', '2025-07-31 00:04:09'),
(59, 'blogcategory.index', 'blogcategory', 'web', '2025-07-31 00:04:09', '2025-07-31 00:04:09'),
(60, 'blogcategory.edit', 'blogcategory', 'web', '2025-07-31 00:04:09', '2025-07-31 00:04:09'),
(61, 'blogcategory.delete', 'blogcategory', 'web', '2025-07-31 00:04:09', '2025-07-31 00:04:09'),
(62, 'blogcategory.status', 'blogcategory', 'web', '2025-07-31 00:04:09', '2025-07-31 00:04:09'),
(63, 'category.menu', 'post', 'web', '2025-07-31 00:04:09', '2025-07-31 00:04:09'),
(64, 'category.index', 'post', 'web', '2025-07-31 00:04:09', '2025-07-31 00:04:09'),
(65, 'category.create', 'post', 'web', '2025-07-31 00:04:09', '2025-07-31 00:04:09'),
(66, 'category.edit', 'post', 'web', '2025-07-31 00:04:09', '2025-07-31 00:04:09'),
(67, 'category.delete', 'post', 'web', '2025-07-31 00:04:09', '2025-07-31 00:04:09'),
(68, 'megamenu.index', 'megamenu', 'web', '2025-07-31 00:04:09', '2025-07-31 00:04:09'),
(69, 'megamenu.create', 'megamenu', 'web', '2025-07-31 00:04:09', '2025-07-31 00:04:09'),
(70, 'megamenu.edit', 'megamenu', 'web', '2025-07-31 00:04:09', '2025-07-31 00:04:09'),
(71, 'megamenu.delete', 'megamenu', 'web', '2025-07-31 00:04:09', '2025-07-31 00:04:09'),
(72, 'megamenu.status', 'megamenu', 'web', '2025-07-31 00:04:09', '2025-07-31 00:04:09'),
(73, 'locations.menu', 'locations', 'web', '2025-08-03 23:42:18', '2025-08-03 23:42:18'),
(74, 'locations.create', 'locations', 'web', '2025-08-03 23:42:18', '2025-08-03 23:42:18'),
(75, 'locations.index', 'locations', 'web', '2025-08-03 23:42:18', '2025-08-03 23:42:18'),
(76, 'locations.edit', 'locations', 'web', '2025-08-03 23:42:18', '2025-08-03 23:42:18'),
(77, 'locations.status', 'locations', 'web', '2025-08-03 23:42:18', '2025-08-03 23:42:18'),
(78, 'locations.delete', 'locations', 'web', '2025-08-03 23:42:18', '2025-08-03 23:42:18'),
(79, 'specialties.menu', 'specialties', 'web', '2025-08-03 23:42:43', '2025-08-03 23:42:43'),
(80, 'specialties.create', 'specialties', 'web', '2025-08-03 23:42:43', '2025-08-03 23:42:43'),
(81, 'specialties.index', 'specialties', 'web', '2025-08-03 23:42:43', '2025-08-03 23:42:43'),
(82, 'specialties.edit', 'specialties', 'web', '2025-08-03 23:42:43', '2025-08-03 23:42:43'),
(83, 'specialties.status', 'specialties', 'web', '2025-08-03 23:42:43', '2025-08-03 23:42:43'),
(84, 'specialties.delete', 'specialties', 'web', '2025-08-03 23:42:43', '2025-08-03 23:42:43'),
(85, 'doctors.menu', 'doctors', 'web', '2025-08-03 23:43:00', '2025-08-03 23:43:00'),
(86, 'doctors.create', 'doctors', 'web', '2025-08-03 23:43:00', '2025-08-03 23:43:00'),
(87, 'doctors.index', 'doctors', 'web', '2025-08-03 23:43:00', '2025-08-03 23:43:00'),
(88, 'doctors.edit', 'doctors', 'web', '2025-08-03 23:43:00', '2025-08-03 23:43:00'),
(89, 'doctors.status', 'doctors', 'web', '2025-08-03 23:43:00', '2025-08-03 23:43:00'),
(90, 'doctors.delete', 'doctors', 'web', '2025-08-03 23:43:00', '2025-08-03 23:43:00'),
(91, 'hospitals.menu', 'hospitals', 'web', '2025-08-03 23:43:09', '2025-08-03 23:43:09'),
(92, 'hospitals.create', 'hospitals', 'web', '2025-08-03 23:43:09', '2025-08-03 23:43:09'),
(93, 'hospitals.index', 'hospitals', 'web', '2025-08-03 23:43:09', '2025-08-03 23:43:09'),
(94, 'hospitals.edit', 'hospitals', 'web', '2025-08-03 23:43:09', '2025-08-03 23:43:09'),
(95, 'hospitals.status', 'hospitals', 'web', '2025-08-03 23:43:09', '2025-08-03 23:43:09'),
(96, 'hospitals.delete', 'hospitals', 'web', '2025-08-03 23:43:10', '2025-08-03 23:43:10'),
(97, 'doctoreducations.menu', 'doctoreducations', 'web', '2025-08-03 23:45:45', '2025-08-03 23:45:45'),
(98, 'doctoreducations.create', 'doctoreducations', 'web', '2025-08-03 23:45:45', '2025-08-03 23:45:45'),
(99, 'doctoreducations.index', 'doctoreducations', 'web', '2025-08-03 23:45:45', '2025-08-03 23:45:45'),
(100, 'doctoreducations.edit', 'doctoreducations', 'web', '2025-08-03 23:45:45', '2025-08-03 23:45:45'),
(101, 'doctoreducations.status', 'doctoreducations', 'web', '2025-08-03 23:45:45', '2025-08-03 23:45:45'),
(102, 'doctoreducations.delete', 'doctoreducations', 'web', '2025-08-03 23:45:45', '2025-08-03 23:45:45'),
(103, 'appointments.menu', 'appointments', 'web', '2025-08-03 23:46:13', '2025-08-03 23:46:13'),
(104, 'appointments.create', 'appointments', 'web', '2025-08-03 23:46:13', '2025-08-03 23:46:13'),
(105, 'appointments.index', 'appointments', 'web', '2025-08-03 23:46:13', '2025-08-03 23:46:13'),
(106, 'appointments.edit', 'appointments', 'web', '2025-08-03 23:46:13', '2025-08-03 23:46:13'),
(107, 'appointments.status', 'appointments', 'web', '2025-08-03 23:46:13', '2025-08-03 23:46:13'),
(108, 'appointments.delete', 'appointments', 'web', '2025-08-03 23:46:13', '2025-08-03 23:46:13'),
(109, 'services.menu', 'services', 'web', '2025-08-05 05:03:41', '2025-08-05 05:03:41'),
(110, 'services.create', 'services', 'web', '2025-08-05 05:03:41', '2025-08-05 05:03:41'),
(111, 'services.index', 'services', 'web', '2025-08-05 05:03:41', '2025-08-05 05:03:41'),
(112, 'services.edit', 'services', 'web', '2025-08-05 05:03:41', '2025-08-05 05:03:41'),
(113, 'services.status', 'services', 'web', '2025-08-05 05:03:41', '2025-08-05 05:03:41'),
(114, 'services.delete', 'services', 'web', '2025-08-05 05:03:41', '2025-08-05 05:03:41'),
(121, 'facility.menu', 'facility', 'web', '2026-03-16 05:00:29', '2026-03-16 05:00:29'),
(122, 'facility.create', 'facility', 'web', '2026-03-16 05:00:29', '2026-03-16 05:00:29'),
(123, 'facility.index', 'facility', 'web', '2026-03-16 05:00:29', '2026-03-16 05:00:29'),
(124, 'facility.edit', 'facility', 'web', '2026-03-16 05:00:29', '2026-03-16 05:00:29'),
(125, 'facility.status', 'facility', 'web', '2026-03-16 05:00:29', '2026-03-16 05:00:29'),
(126, 'facility.delete', 'facility', 'web', '2026-03-16 05:00:29', '2026-03-16 05:00:29');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'SuperAdmin', 'web', '2025-07-31 00:04:09', '2025-07-31 00:04:09'),
(2, 'Editor', 'web', '2025-07-31 00:04:09', '2025-07-31 00:04:09');

-- --------------------------------------------------------

--
-- Table structure for table `role_has_permissions`
--

CREATE TABLE `role_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL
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
(21, 1),
(22, 1),
(23, 1),
(24, 1),
(25, 1),
(26, 1),
(27, 1),
(28, 1),
(29, 1),
(30, 1),
(31, 1),
(32, 1),
(33, 1),
(34, 1),
(35, 1),
(36, 1),
(37, 1),
(38, 1),
(39, 1),
(40, 1),
(41, 1),
(42, 1),
(43, 1),
(44, 1),
(45, 1),
(46, 1),
(47, 1),
(48, 1),
(49, 1),
(50, 1),
(51, 1),
(52, 1),
(53, 1),
(54, 1),
(55, 1),
(56, 1),
(57, 1),
(58, 1),
(59, 1),
(60, 1),
(61, 1),
(62, 1),
(63, 1),
(64, 1),
(65, 1),
(66, 1),
(67, 1),
(68, 1),
(69, 1),
(70, 1),
(71, 1),
(72, 1),
(73, 1),
(74, 1),
(75, 1),
(76, 1),
(77, 1),
(78, 1),
(79, 1),
(80, 1),
(81, 1),
(82, 1),
(83, 1),
(84, 1),
(85, 1),
(86, 1),
(87, 1),
(88, 1),
(89, 1),
(90, 1),
(91, 1),
(92, 1),
(93, 1),
(94, 1),
(95, 1),
(96, 1),
(97, 1),
(98, 1),
(99, 1),
(100, 1),
(101, 1),
(102, 1),
(103, 1),
(104, 1),
(105, 1),
(106, 1),
(107, 1),
(108, 1),
(109, 1),
(110, 1),
(111, 1),
(112, 1),
(113, 1),
(114, 1),
(121, 1),
(122, 1),
(123, 1),
(124, 1),
(125, 1),
(126, 1);

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `text` text DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `name`, `text`, `status`) VALUES
(1, 'General Consultation', 'Basic medical consultation for diagnosis and treatment advice.', 0),
(2, 'Heart Checkup', 'Complete cardiovascular health examination.', 0),
(3, 'Child Health Checkup', 'Routine health examination for children.', 0),
(4, 'Orthopedic Consultation', 'Diagnosis and treatment for bone and joint problems.', 0),
(5, 'Skin Treatment', 'Medical treatment for skin related diseases.', 0),
(6, 'Diabetes Management', 'Consultation and treatment for diabetes patients.', 0),
(7, 'Blood Pressure Check', 'Monitoring and treatment for hypertension.', 0),
(8, 'Health Screening', 'Comprehensive preventive health checkup.', 0),
(9, 'Vaccination', 'Immunization services for children and adults.', 0),
(10, 'Emergency Care', 'Immediate treatment for urgent medical conditions.', 0);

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
('x1wdL3JL91dWdjnrXhaqMdh5nKaEqmQThbj5swSI', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiSU1PR0d4MlFYTlhyQnVjNE9IY3lmVmhJNHJsb2hkRVcyT2RsaDI3OCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NTA6Imh0dHA6Ly9sYXJhdmVsX2RvY3Rvci50ZXN0L2FkbWluL3Bvc3QvYmxvZ2NhdGVnb3J5IjtzOjU6InJvdXRlIjtzOjE4OiJibG9nY2F0ZWdvcnkuaW5kZXgiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO3M6MjI6IlBIUERFQlVHQkFSX1NUQUNLX0RBVEEiO2E6MDp7fX0=', 1776235310);

-- --------------------------------------------------------

--
-- Table structure for table `site_settings`
--

CREATE TABLE `site_settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `logo` varchar(100) DEFAULT NULL,
  `favicon` varchar(100) DEFAULT NULL,
  `site_title` varchar(20) NOT NULL,
  `app_name` varchar(20) DEFAULT NULL,
  `meta_description` mediumtext DEFAULT NULL,
  `meta_keywords` mediumtext DEFAULT NULL,
  `about` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` varchar(50) DEFAULT NULL,
  `email` varchar(50) DEFAULT NULL,
  `facebook` varchar(50) DEFAULT NULL,
  `twitter` varchar(50) DEFAULT NULL,
  `pinterest` varchar(50) DEFAULT NULL,
  `instagram` varchar(50) DEFAULT NULL,
  `youtube` varchar(50) DEFAULT NULL,
  `copywrite` varchar(100) DEFAULT NULL,
  `pagination` int(11) NOT NULL DEFAULT 6,
  `script` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `site_settings`
--

INSERT INTO `site_settings` (`id`, `logo`, `favicon`, `site_title`, `app_name`, `meta_description`, `meta_keywords`, `about`, `phone`, `address`, `email`, `facebook`, `twitter`, `pinterest`, `instagram`, `youtube`, `copywrite`, `pagination`, `script`, `created_at`, `updated_at`) VALUES
(1, '', '', 'India Health Care', 'India Health Care', '', '', '', '', '', '', '#', '#', '#', '', '', '', 10, '', '2025-07-31 05:34:09', '2025-07-31 05:34:09');

-- --------------------------------------------------------

--
-- Table structure for table `smtp_settings`
--

CREATE TABLE `smtp_settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `mailer` varchar(255) DEFAULT NULL,
  `host` varchar(255) DEFAULT NULL,
  `port` varchar(255) DEFAULT NULL,
  `username` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `encryption` varchar(255) DEFAULT NULL,
  `from_name` varchar(100) DEFAULT NULL,
  `from_email` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `smtp_settings`
--

INSERT INTO `smtp_settings` (`id`, `mailer`, `host`, `port`, `username`, `password`, `encryption`, `from_name`, `from_email`, `created_at`, `updated_at`) VALUES
(1, 'smtp', 'mail.mastheadtechnologies.in', '465', 'support@mastheadtechnologies.in', 'chaman@123#', 'ssl', 'Masthead Technologies', 'support@mastheadtechnologies.in', '2023-07-24 20:34:21', '2024-09-20 06:25:57');

-- --------------------------------------------------------

--
-- Table structure for table `specialties`
--

CREATE TABLE `specialties` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` int(11) NOT NULL DEFAULT 0,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `color` varchar(255) DEFAULT NULL,
  `text` text DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `specialties`
--

INSERT INTO `specialties` (`id`, `category_id`, `name`, `slug`, `icon`, `color`, `text`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 'Cardiology', 'cardiology', 'fa fa-heartbeat', '#ff4d4f', 'Heart and cardiovascular system treatments.', 0, '2026-03-16 06:20:28', '2026-03-16 06:41:12'),
(2, 1, 'Neurology', 'neurology', 'fa fa-brain', '#722ed1', 'Brain and nervous system treatments.', 0, '2026-03-16 06:20:28', '2026-03-16 06:41:17'),
(3, 1, 'Orthopedics', 'orthopedics', 'fa fa-bone', '#13c2c2', 'Bone and joint related treatments.', 0, '2026-03-16 06:20:28', '2026-03-16 06:41:21'),
(4, 1, 'Pediatrics', 'pediatrics', 'fa fa-child', '#52c41a', 'Medical care for infants and children.', 0, '2026-03-16 06:20:28', '2026-03-16 06:41:26'),
(5, 1, 'Dermatology', 'dermatology', 'fa fa-user-md', '#faad14', 'Skin related treatments and care.', 0, '2026-03-16 06:20:28', '2026-03-16 06:43:05'),
(6, 1, 'Gynecology', 'gynecology', 'fa fa-female', '#eb2f96', 'Women health and reproductive system.', 0, '2026-03-16 06:20:28', '2026-03-16 06:43:09');

-- --------------------------------------------------------

--
-- Table structure for table `testimonials`
--

CREATE TABLE `testimonials` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `type` tinyint(4) NOT NULL DEFAULT 0,
  `name` varchar(60) DEFAULT NULL,
  `designation` varchar(60) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `social` varchar(500) DEFAULT NULL,
  `text` mediumtext DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `testimonials`
--

INSERT INTO `testimonials` (`id`, `type`, `name`, `designation`, `image`, `social`, `text`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 'Rahul Sharma', 'Patient', 'upload/testimonials/testimonial1.jpg', 'https://twitter.com/rahulsharma', 'The doctors were extremely professional and the hospital staff was very supportive. Highly recommended.', 1, '2026-03-16 11:50:28', '2026-03-16 11:50:28'),
(2, 1, 'Priya Verma', 'Patient', 'upload/testimonials/testimonial2.jpg', 'https://linkedin.com/in/priyaverma', 'Great facilities and caring staff. My treatment experience was smooth and comfortable.', 1, '2026-03-16 11:50:28', '2026-03-16 11:50:28'),
(3, 1, 'Amit Gupta', 'Business Owner', 'upload/testimonials/testimonial3.jpg', 'https://facebook.com/amitgupta', 'One of the best hospitals with modern equipment and excellent doctors.', 1, '2026-03-16 11:50:28', '2026-03-16 11:50:28'),
(4, 1, 'Sneha Kapoor', 'Teacher', 'upload/testimonials/testimonial4.jpg', 'https://instagram.com/snehakapoor', 'The consultation and treatment were handled with great care. Thank you to the entire team.', 1, '2026-03-16 11:50:28', '2026-03-16 11:50:28');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `username` varchar(255) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `about` text DEFAULT NULL,
  `role` enum('admin','user') NOT NULL DEFAULT 'user',
  `status` tinyint(1) NOT NULL DEFAULT 0,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `username`, `email`, `email_verified_at`, `password`, `photo`, `phone`, `about`, `role`, `status`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'admin', 'admin@gmail.com', NULL, '$2y$12$072a26WN.qdn9k5Dmn8cSO3T18rP1BwqZggbpFqkvLhhLe.GiwcZm', 'upload/user/thumbnail/1830193814201669.jpg', NULL, NULL, 'admin', 0, 'bJV3vmFXjMgxyYmXPkIkFuqfdrA5RSBEjq7XGWGFBFcCScZaAC8TSKT54jAN', '2025-07-31 00:04:08', '2025-07-31 00:04:08'),
(2, 'sumit kumar', 'sumit', 'sumit@gmail.com', NULL, '$2y$12$oNkCjQQRjnM6wJr2h.h6veCZzIonyfvRU5Z8/NG7U9bJxQRhxBayG', '', NULL, NULL, 'admin', 0, NULL, '2025-07-31 00:04:09', '2025-07-31 00:04:09');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `blogcategories`
--
ALTER TABLE `blogcategories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `blogs`
--
ALTER TABLE `blogs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `blogtags`
--
ALTER TABLE `blogtags`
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
-- Indexes for table `doctors`
--
ALTER TABLE `doctors`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `educations`
--
ALTER TABLE `educations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `facilities`
--
ALTER TABLE `facilities`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hospitals`
--
ALTER TABLE `hospitals`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `image_presets`
--
ALTER TABLE `image_presets`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `locations`
--
ALTER TABLE `locations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `mega_menus`
--
ALTER TABLE `mega_menus`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `menugroups`
--
ALTER TABLE `menugroups`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `menus`
--
ALTER TABLE `menus`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `metainfos`
--
ALTER TABLE `metainfos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `metainfos_metable_id_metable_type_index` (`metable_id`,`metable_type`);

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
-- Indexes for table `modules`
--
ALTER TABLE `modules`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pages`
--
ALTER TABLE `pages`
  ADD PRIMARY KEY (`id`);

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
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `site_settings`
--
ALTER TABLE `site_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `smtp_settings`
--
ALTER TABLE `smtp_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `specialties`
--
ALTER TABLE `specialties`
  ADD PRIMARY KEY (`id`);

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
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `blogcategories`
--
ALTER TABLE `blogcategories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `blogs`
--
ALTER TABLE `blogs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `blogtags`
--
ALTER TABLE `blogtags`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `doctors`
--
ALTER TABLE `doctors`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `educations`
--
ALTER TABLE `educations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `facilities`
--
ALTER TABLE `facilities`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `hospitals`
--
ALTER TABLE `hospitals`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=101;

--
-- AUTO_INCREMENT for table `image_presets`
--
ALTER TABLE `image_presets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `locations`
--
ALTER TABLE `locations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `mega_menus`
--
ALTER TABLE `mega_menus`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `menugroups`
--
ALTER TABLE `menugroups`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `menus`
--
ALTER TABLE `menus`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `metainfos`
--
ALTER TABLE `metainfos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `modules`
--
ALTER TABLE `modules`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pages`
--
ALTER TABLE `pages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=127;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `site_settings`
--
ALTER TABLE `site_settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `smtp_settings`
--
ALTER TABLE `smtp_settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `specialties`
--
ALTER TABLE `specialties`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `testimonials`
--
ALTER TABLE `testimonials`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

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
-- Constraints for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
