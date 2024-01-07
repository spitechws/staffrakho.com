-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Sep 29, 2023 at 04:54 AM
-- Server version: 8.0.31
-- PHP Version: 8.2.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `staff_rakho`
--

-- --------------------------------------------------------

--
-- Table structure for table `email_template`
--

DROP TABLE IF EXISTS `email_template`;
CREATE TABLE IF NOT EXISTS `email_template` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `subject` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `body` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `email_template`
--

INSERT INTO `email_template` (`id`, `name`, `subject`, `body`, `created_at`, `updated_at`) VALUES
(1, 'Jobseeker Register Welcome', 'Welcome to StaffRakho Job Seeker Registration!', 'Dear [[NAME]],<br />\r\n<br />\r\nWe are delighted to welcome you to the [[COMPANY_NAME]] job seeker community! Your decision to join us is a significant step toward your career goals, and we are thrilled to be a part of your journey.<br />\r\n<br />\r\nHere at [[COMPANY_NAME]], we are committed to helping talented individuals like you find exciting career opportunities that match your skills, interests, and ambitions. Our mission is to connect you with the right employers and provide you with the tools and resources you need to succeed in your job search.<br />\r\n<br />\r\nTo get started, here are a few things you can do right away:<br />\r\n<br />\r\nComplete Your Profile: Log in to your account and complete your profile. This will help us understand your background, skills, and preferences, allowing us to match you with relevant job opportunities.<br />\r\n<br />\r\nUpload Your Resume: Make sure to upload your most up-to-date resume so that employers can easily review your qualifications.<br />\r\n<br />\r\nSet Job Alerts: Create job alerts based on your desired job criteria. We&#39;ll notify you when new jobs that match your preferences become available.<br />\r\n<br />\r\nBrowse Job Listings: Explore the job listings on our platform to discover exciting career opportunities.<br />\r\n<br />\r\nConnect with Employers: As you apply for jobs, employers may reach out to you directly through our platform. Be sure to check your messages regularly.<br />\r\n<br />\r\nWe are here to support you every step of the way. If you have any questions or need assistance, don&#39;t hesitate to reach out to our customer support team at [[SUPPORT_EMAIL]] or by phone at [[SUPPORT_NUMBER]].<br />\r\n<br />\r\nThank you for choosing [[COMPANY_NAME]] as your partner in your job search. We look forward to helping you achieve your career aspirations!<br />\r\n<br />\r\nBest regards,<br />\r\nStaffRakho', '2023-09-28 23:09:15', '2023-09-28 23:16:28');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
