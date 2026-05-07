-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               8.0.30 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.1.0.6537
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

-- Dumping structure for table mawirenovation.company_info
CREATE TABLE IF NOT EXISTS `company_info` (
  `id` int NOT NULL AUTO_INCREMENT,
  `company_name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tagline` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `about` text COLLATE utf8mb4_unicode_ci,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `whatsapp` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text COLLATE utf8mb4_unicode_ci,
  `facebook` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `instagram` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `logo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `favicon` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table mawirenovation.company_info: ~0 rows (approximately)
INSERT INTO `company_info` (`id`, `company_name`, `tagline`, `about`, `phone`, `whatsapp`, `email`, `address`, `facebook`, `instagram`, `logo`, `favicon`, `updated_at`) VALUES
	(1, 'Mawi Renovation', 'Profesional Renovation server in Kuala lumpur & Selangor ', 'Kami memiliki pekerja yang mempunyai kemahiran dan berpengalaman dalam bidang Renovation rumah. dapur, bilik air, ruang tamu, pemasangan jubin, siling, partition serta kerja-kerja berkaitan  Contractor, lain mengikut keperluan pelanggan.\nBuat masa ini, perkhidmatan kami lebih memberi tumpuan kepada kerja-kerja Renovation dan penambahbaikan rumah bagi memastikan kediaman pelanggan lebih selesa dan kemas.', '+6282128898929', '+6282128898929', 'mohsyahmulbasilarrosyid@gmail.com', 'Kuala Lumpur, Malaysia', NULL, NULL, NULL, NULL, '2026-02-19 04:52:57');

-- Dumping structure for table mawirenovation.features
CREATE TABLE IF NOT EXISTS `features` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `icon` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT 'fa-check',
  `is_active` tinyint(1) DEFAULT '1',
  `sort_order` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table mawirenovation.features: ~6 rows (approximately)
INSERT INTO `features` (`id`, `title`, `description`, `icon`, `is_active`, `sort_order`, `created_at`, `updated_at`) VALUES
	(1, 'Kami beroperasi 7 hari', 'Kami hanya menggunakan bahan berkualiti premium daripada pembekal yang dipercayai untuk memastikan hasil yang tahan lama.', 'fa-check-circle', 1, 1, '2026-02-09 11:14:16', '2026-02-19 05:02:13'),
	(2, 'Kami datang terus ke rumah anda', 'Pasukan kami terdiri daripada profesional yang mahir dengan tahun pengalaman dalam pembinaan dan renovasi.', 'fa-users', 1, 2, '2026-02-09 11:14:16', '2026-02-19 05:02:25'),
	(3, 'Anda bebas memilih masa temujanji', 'Kami menghormati masa anda dan menyiapkan projek dalam tempoh masa yang disetujui tanpa mengorbankan kualiti.', 'fa-clock', 1, 3, '2026-02-09 11:14:16', '2026-02-19 05:02:34'),
	(4, 'Semua alat ganti adalah 100% genuine\nPekerja yang', 'Harga berpatutan dengan harga telus dan tiada kos tersembunyi.', 'fa-tag', 1, 4, '2026-02-09 11:14:16', '2026-02-19 05:02:40'),
	(5, 'Berpengalaman & terlatih', 'Semua kerja kami dilengkapi dengan perlindungan waranti untuk ketenangan fikiran anda.', 'fa-shield-alt', 1, 5, '2026-02-09 11:14:16', '2026-02-19 05:02:50'),
	(6, 'Pekerja akan kenal pasti masalah dahulu', 'Dapatkan perundingan pakar percuma untuk membincangkan keperluan dan bajet projek anda.', 'fa-comments', 1, 6, '2026-02-09 11:14:16', '2026-02-19 05:02:56');

-- Dumping structure for table mawirenovation.projects
CREATE TABLE IF NOT EXISTS `projects` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `category` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `location` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `before_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `after_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `completion_date` date DEFAULT NULL,
  `is_featured` tinyint(1) DEFAULT '0',
  `is_active` tinyint(1) DEFAULT '1',
  `sort_order` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table mawirenovation.projects: ~3 rows (approximately)
INSERT INTO `projects` (`id`, `title`, `description`, `category`, `location`, `image`, `before_image`, `after_image`, `completion_date`, `is_featured`, `is_active`, `sort_order`, `created_at`, `updated_at`) VALUES
	(1, 'Modern Kitchen Renovation', 'Complete kitchen transformation with modern cabinets, quartz countertops, and premium appliances.', 'Residential', 'Kuala Lumpur', NULL, NULL, NULL, '2025-12-15', 1, 1, 1, '2026-02-09 11:14:16', '2026-02-09 11:14:16'),
	(2, 'Corporate Office Space', 'Office renovation for tech startup including open workspaces and meeting rooms.', 'Commercial', 'Selangor', NULL, NULL, NULL, '2025-11-30', 1, 1, 2, '2026-02-09 11:14:16', '2026-02-09 11:14:16'),
	(3, 'Luxury Bathroom Suite', 'High-end bathroom renovation with premium fixtures and custom tiling.', 'Residential', 'Penang', NULL, NULL, NULL, '2025-10-20', 1, 1, 3, '2026-02-09 11:14:16', '2026-02-09 11:14:16');

-- Dumping structure for table mawirenovation.services
CREATE TABLE IF NOT EXISTS `services` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `icon` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT 'fa-hammer',
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT '1',
  `sort_order` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table mawirenovation.services: ~6 rows (approximately)
INSERT INTO `services` (`id`, `title`, `description`, `icon`, `image`, `is_active`, `sort_order`, `created_at`, `updated_at`) VALUES
	(1, 'SINKI TERSUMBAT', 'Kami sedia membaiki pulih sinki atau saluran yang tersumbat di rumah anda, supaya air dapat mengalir seperti biasa.', 'fa-home', NULL, 1, 1, '2026-02-09 11:14:16', '2026-02-19 04:58:24'),
	(2, 'PAIP BOCOR', 'Membaiki dan mengenal pasti masalah paip bocor. Seperti paip sinki, paip bilik air, paip meter dan sebagainya.', 'fa-building', NULL, 1, 2, '2026-02-09 11:14:16', '2026-02-19 04:58:34'),
	(3, 'MENGECAT RUMAH', 'Khidmat mengecat rumah luar dan dalam untuk kediaman atau pejabat dengan upah yang berpatutan.', 'fa-bolt', NULL, 1, 3, '2026-02-09 11:14:16', '2026-02-19 04:58:36'),
	(4, 'PENDAWAIAN ELEKTRIK', 'Melakukan kerja-kerja pendawaian elektrikal. Seperti memasang kipas, lampu dan membaiki masalah elektrikal lain.', 'fa-faucet', NULL, 1, 4, '2026-02-09 11:14:16', '2026-02-19 04:58:47'),
	(5, 'TILES / JUBIN TANDAS', 'Melakukan kerja-kerja pemasangan tiles / jubin serta mozac tandas.Rekabentuk kami moden dan memenuhi citarasa anda.\n', 'fa-paint-roller', NULL, 1, 5, '2026-02-09 11:14:16', '2026-02-19 04:58:54'),
	(6, 'RENOVATE RUMAH', 'Menjalankan kerja-kerja renovasi rumah kediaman, pejabat, restoran, gerai dan sebagainya.', 'fa-border-all', NULL, 1, 6, '2026-02-09 11:14:16', '2026-02-19 04:59:00'),
	(7, 'CLEANING RUMAH, PEJABAT & KEDAI', 'Khidmat pembersihan dan penyelenggaraan rumah, pejabat, office, kedai atau premis lain', 'fa-hammer', NULL, 1, 7, '2026-02-19 04:59:26', '2026-02-19 04:59:31');

-- Dumping structure for table mawirenovation.testimonials
CREATE TABLE IF NOT EXISTS `testimonials` (
  `id` int NOT NULL AUTO_INCREMENT,
  `client_name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `client_position` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `company` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `testimonial` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `rating` int DEFAULT '5',
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT '1',
  `sort_order` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table mawirenovation.testimonials: ~3 rows (approximately)
INSERT INTO `testimonials` (`id`, `client_name`, `client_position`, `company`, `testimonial`, `rating`, `image`, `is_active`, `sort_order`, `created_at`, `updated_at`) VALUES
	(1, 'Ahmad bin Hassan', 'Property Owner', 'Residential Client', 'MawiRenovation transformed our old kitchen into a modern masterpiece. The team was professional, punctual, and the quality of work exceeded our expectations. Highly recommended!', 5, NULL, 1, 1, '2026-02-09 11:14:16', '2026-02-09 11:14:16'),
	(2, 'Sarah Tan', 'Business Owner', 'Office Renovation', 'We hired MawiRenovation for our office renovation and couldn\'t be happier with the results. They understood our vision perfectly and delivered on time and within budget.', 5, NULL, 1, 2, '2026-02-09 11:14:16', '2026-02-09 11:14:16'),
	(3, 'Mohd Razak', 'Homeowner', 'Home Renovation', 'The bathroom renovation was completed flawlessly. The attention to detail and craftsmanship is outstanding. Great value for money!', 5, NULL, 1, 3, '2026-02-09 11:14:16', '2026-02-09 11:14:16');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
