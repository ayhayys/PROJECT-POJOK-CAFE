-- MySQL dump 10.13  Distrib 8.4.3, for Win64 (x86_64)
--
-- Host: localhost    Database: db_kafe_ramadhan
-- ------------------------------------------------------
-- Server version	8.4.3

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache_locks`
--

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `categories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES (1,'Coffee','2026-06-16 12:20:00','2026-06-16 12:20:00'),(2,'Non Coffee','2026-06-16 12:20:00','2026-06-16 12:20:00'),(4,'Food','2026-10-16 21:19:34','2026-10-16 21:19:34'),(5,'Snack','2026-10-16 21:26:58','2026-10-16 21:26:58');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `failed_jobs`
--

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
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
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `job_batches`
--

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobs`
--

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `menus`
--

DROP TABLE IF EXISTS `menus`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `menus` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `category_id` bigint unsigned NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `showcase_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `is_popular` tinyint(1) NOT NULL DEFAULT '0',
  `sold_out_date` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `menus_category_id_foreign` (`category_id`),
  CONSTRAINT `menus_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `menus`
--

LOCK TABLES `menus` WRITE;
/*!40000 ALTER TABLE `menus` DISABLE KEYS */;
INSERT INTO `menus` VALUES (5,2,'Cookies n Cream','Minuman susu yang dipadukan dengan remahan biskuit sandwich cokelat (seperti Oreo) dan rasa vanila yang manis serta lembut.',15300.00,'/storage/menu/IQIAs0tJSwaHUud3vnZGRxjYiMOafryBVzPJesvQ.jpg','/storage/menu/showcase/cookies-n-cream.png',1,1,NULL,'2026-10-16 21:08:30','2026-12-13 05:56:50'),(6,1,'Americanno','Minuman kopi yang dibuat dengan mencampurkan satu atau dua shot espresso dengan air panas.',8700.00,'/storage/menu/63F6SrUKl5b2hjdFK9CwIwikp6VMNSqJP0uf0KK4.jpg',NULL,1,0,NULL,'2026-10-16 21:11:10','2026-12-13 08:16:57'),(7,1,'Creamy Latte','Kopi berbasis espresso yang dipadukan dengan susu hangat (steamed milk) dan lapisan busa susu tipis (microfoam), namun diracik khusus untuk menghasilkan tekstur yang sangat lembut, kental, dan kaya (creamy).',15300.00,'/storage/menu/j0bP5FOfeG8oJaw96i6IMK2IlTQZWonfabDPLswG.jpg','/storage/menu/showcase/creamy-latte.png',1,1,NULL,'2026-10-16 21:15:33','2026-12-13 07:21:59'),(8,2,'Red Velvet','Perpaduan unik antara vanila, sedikit sentuhan cokelat/kakao (dengan kadar lebih rendah dari cokelat biasa), dan sensasi creamy.',15300.00,'/storage/menu/kyTEFtNGawNQAcAg8Kiz3FSeso53nbwGOb8btqg3.jpg',NULL,1,0,NULL,'2026-10-16 21:18:20','2026-12-13 05:56:50'),(9,4,'Nasi Goreng Telur','Nasi goreng dengan cita rasa yang sempurna dipadukan dengan topping telur ceplok diatasnya.',17700.00,'/storage/menu/FnA8gAF59fB4mPYenxuJQ1kFk7LBYDuwIZTD1C3l.jpg',NULL,1,0,NULL,'2026-10-16 21:22:31','2026-10-16 21:22:31'),(10,4,'Chicken Katsu','Ayam pilihan berbalut panko keemasan. Renyah di luar, lembut berair di dalam. Disajikan dengan saus tonkatsu pekat-manis dan nasi hangat.',19600.00,'/storage/menu/BBJgXWOkgUUmb0uYxDYunAEQUIPctjY9UkmDHr8Y.jpg',NULL,1,0,NULL,'2026-10-16 21:25:31','2026-10-16 21:25:31'),(11,5,'French Fries','Kentang pilihan, dipotong memanjang, digoreng dua tahap hingga keemasan renyah di luar, lembut di dalam. Ditaburi garam laut halus, disajikan hangat dengan saus favorit.',13300.00,'/storage/menu/ZHX6liQ7t7rXsmy0osbuy9ujRmCq5YdOyv77XoFK.jpg',NULL,1,0,NULL,'2026-10-16 21:28:52','2026-10-16 21:28:52'),(12,4,'Dimsum','Bites mungil yang dibungkus tangan dengan teliti kulit tipis, isian ayam dan udang yang juicy, dikukus hingga lembut. Disajikan hangat dengan saus cabai.',14700.00,'/storage/menu/hULsN6sFbKdouWrT0xXeX1u8pmEgOLF2GUedNBS0.jpg',NULL,1,0,NULL,'2026-10-16 21:31:10','2026-12-13 05:07:02'),(15,1,'Palm Sugar Iced Latte','Espresso, susu segar, dan sirup gula aren asli disajikan dingin dengan es batu. Manis legit khas Nusantara, pas untuk berbuka.',16500.00,'/storage/menu/palm-sugar-iced-latte.jpg','/storage/menu/showcase/palm-sugar-iced-latte.png',1,1,NULL,'2026-12-13 05:20:37','2026-12-13 08:11:56'),(16,2,'Iced Matcha Latte','Matcha Jepang yang dikocok halus, dituang di atas susu dingin dan es. Rasa teh hijau yang lembut, sedikit pahit, dan menyegarkan.',17500.00,'/storage/menu/iced-matcha-latte.jpg','/storage/menu/showcase/iced-matcha-latte-no-straw.png',1,1,NULL,'2026-12-13 05:20:37','2026-12-13 06:06:21'),(17,4,'Chicken Teriyaki Rice Bowl','Potongan ayam berbalut saus teriyaki manis-gurih di atas nasi hangat, ditaburi wijen dan daun bawang.',22500.00,'/storage/menu/chicken-teriyaki-rice-bowl.jpg',NULL,1,0,NULL,'2026-12-13 05:20:37','2026-12-13 05:20:37'),(18,4,'Mie Goreng Jawa','Mie goreng bumbu kecap dengan sayuran, telur, dan suwiran ayam, disajikan bersama acar dan kerupuk.',18500.00,'/storage/menu/mie-goreng-jawa.jpg',NULL,1,0,NULL,'2026-12-13 05:20:37','2026-12-13 05:20:37'),(19,5,'Pisang Goreng Gula Aren','Pisang kepok goreng renyah di luar, lembut di dalam, ditaburi gula aren. Teman ngopi paling klasik.',12000.00,'/storage/menu/pisang-goreng-gula-aren.jpg',NULL,1,0,NULL,'2026-12-13 05:20:37','2026-12-13 05:20:37'),(20,5,'Roti Bakar Cokelat','Roti tebal dipanggang dengan mentega, diolesi selai cokelat melimpah. Hangat, manis, dan mengenyangkan.',13500.00,'/storage/menu/roti-bakar-cokelat.jpg',NULL,1,0,NULL,'2026-12-13 05:20:37','2026-12-13 05:20:37'),(21,5,'Churros Saus Cokelat','Churros renyah bertabur gula kayu manis, disajikan dengan saus cokelat hangat untuk dicocol.',15000.00,'/storage/menu/churros-saus-cokelat.jpg',NULL,1,0,NULL,'2026-12-13 05:20:37','2026-12-13 05:20:37');
/*!40000 ALTER TABLE `menus` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_10_16_105209_create_categories_table',1),(5,'2026_10_16_105241_create_menus_table',1),(6,'2026_10_16_105250_create_tables_table',1),(7,'2026_10_16_105300_create_reservations_table',1),(8,'2026_10_16_105307_create_orders_table',1),(9,'2026_10_16_105317_create_order_items_table',1),(10,'2026_10_17_053857_add_serve_date_and_payment_method_to_orders_table',2),(11,'2026_11_26_000000_add_cancelled_status_to_orders_table',3),(12,'2026_12_13_000000_add_is_popular_to_menus_table',4),(13,'2026_12_13_000001_add_showcase_image_to_menus_table',5),(14,'2026_12_13_000002_add_sold_out_date_to_menus_table',6),(15,'2026_12_14_000000_add_payment_proof_to_orders_table',7),(16,'2026_12_14_000001_create_settings_table',7);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order_items`
--

DROP TABLE IF EXISTS `order_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `order_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint unsigned NOT NULL,
  `menu_id` bigint unsigned NOT NULL,
  `quantity` int NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `order_items_order_id_foreign` (`order_id`),
  KEY `order_items_menu_id_foreign` (`menu_id`),
  CONSTRAINT `order_items_menu_id_foreign` FOREIGN KEY (`menu_id`) REFERENCES `menus` (`id`),
  CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=86 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_items`
--

LOCK TABLES `order_items` WRITE;
/*!40000 ALTER TABLE `order_items` DISABLE KEYS */;
INSERT INTO `order_items` VALUES (72,21,8,1,15300.00,'2026-11-25 12:07:45','2026-11-25 12:07:45'),(73,21,7,1,15300.00,'2026-11-25 12:07:45','2026-11-25 12:07:45'),(74,21,6,2,8700.00,'2026-11-25 12:07:45','2026-11-25 12:07:45'),(75,21,11,2,13300.00,'2026-11-25 12:07:45','2026-11-25 12:07:45'),(76,21,10,1,19600.00,'2026-11-25 12:07:45','2026-11-25 12:07:45'),(77,22,7,1,15300.00,'2026-11-25 12:08:11','2026-11-25 12:08:11'),(78,22,5,1,15300.00,'2026-11-25 12:08:11','2026-11-25 12:08:11'),(79,22,9,1,17700.00,'2026-11-25 12:08:11','2026-11-25 12:08:11'),(80,22,10,1,19600.00,'2026-11-25 12:08:11','2026-11-25 12:08:11'),(81,22,12,1,14700.00,'2026-11-25 12:08:11','2026-11-25 12:08:11'),(82,22,11,1,13300.00,'2026-11-25 12:08:11','2026-11-25 12:08:11'),(83,23,16,1,17500.00,'2026-12-13 07:47:59','2026-12-13 07:47:59'),(84,24,7,1,15300.00,'2026-12-13 08:04:52','2026-12-13 08:04:52'),(85,25,6,1,8700.00,'2026-12-13 08:07:36','2026-12-13 08:07:36');
/*!40000 ALTER TABLE `order_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `orders` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `order_number` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `reservation_id` bigint unsigned DEFAULT NULL,
  `serve_date` date DEFAULT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `tax` decimal(10,2) NOT NULL DEFAULT '0.00',
  `total` decimal(10,2) NOT NULL,
  `status` enum('pending','preparing','ready','completed','cancelled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `payment_status` enum('unpaid','awaiting_verification','paid') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'unpaid',
  `payment_method` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'cash',
  `payment_proof` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_proof_uploaded_at` timestamp NULL DEFAULT NULL,
  `payment_rejection_note` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_due_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `orders_order_number_unique` (`order_number`),
  KEY `orders_user_id_foreign` (`user_id`),
  KEY `orders_reservation_id_foreign` (`reservation_id`),
  CONSTRAINT `orders_reservation_id_foreign` FOREIGN KEY (`reservation_id`) REFERENCES `reservations` (`id`),
  CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `orders`
--

LOCK TABLES `orders` WRITE;
/*!40000 ALTER TABLE `orders` DISABLE KEYS */;
INSERT INTO `orders` VALUES (21,'ORD-20261126-YV3B',1,NULL,'2026-11-28',94200.00,0.00,94200.00,'preparing','paid','cash',NULL,NULL,NULL,NULL,'2026-11-25 12:07:45','2026-12-13 07:21:25'),(22,'ORD-20261126-OZXH',1,NULL,'2026-11-28',95900.00,0.00,95900.00,'preparing','paid','cash',NULL,NULL,NULL,NULL,'2026-11-25 12:08:11','2026-12-13 07:21:25'),(23,'ORD-20261213-Q2RE',1,NULL,'2026-12-14',17500.00,0.00,17500.00,'cancelled','unpaid','transfer',NULL,NULL,'Uji coba sistem, abaikan','2026-12-13 08:48:42','2026-12-13 07:47:59','2026-12-13 07:48:45'),(24,'ORD-20261213-5TDR',1,NULL,'2026-12-14',15300.00,0.00,15300.00,'cancelled','paid','transfer',NULL,NULL,NULL,'2026-12-13 09:04:52','2026-12-13 08:04:52','2026-12-13 08:22:45'),(25,'ORD-20261213-6ZKH',1,NULL,'2026-12-13',8700.00,0.00,8700.00,'cancelled','unpaid','transfer',NULL,NULL,NULL,'2026-12-13 08:27:53','2026-12-13 08:07:36','2026-12-13 08:22:53');
/*!40000 ALTER TABLE `orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_reset_tokens`
--

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `reservations`
--

DROP TABLE IF EXISTS `reservations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `reservations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `booking_code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `table_id` bigint unsigned NOT NULL,
  `date` date NOT NULL,
  `time` time NOT NULL,
  `pax` int NOT NULL,
  `status` enum('pending','confirmed','completed','cancelled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `reservations_booking_code_unique` (`booking_code`),
  KEY `reservations_user_id_foreign` (`user_id`),
  KEY `reservations_table_id_foreign` (`table_id`),
  CONSTRAINT `reservations_table_id_foreign` FOREIGN KEY (`table_id`) REFERENCES `tables` (`id`) ON DELETE CASCADE,
  CONSTRAINT `reservations_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reservations`
--

LOCK TABLES `reservations` WRITE;
/*!40000 ALTER TABLE `reservations` DISABLE KEYS */;
/*!40000 ALTER TABLE `reservations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `settings`
--

DROP TABLE IF EXISTS `settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `settings` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `settings`
--

LOCK TABLES `settings` WRITE;
/*!40000 ALTER TABLE `settings` DISABLE KEYS */;
INSERT INTO `settings` VALUES ('bank_account_name','Pojok Cafe','2026-12-13 08:06:57','2026-12-13 08:06:57'),('bank_account_number','1234567890','2026-12-13 08:06:57','2026-12-13 08:06:57'),('bank_name','BCA','2026-12-13 08:06:57','2026-12-13 08:06:57'),('payment_timeout_minutes','5','2026-12-13 08:06:57','2026-12-13 08:06:57');
/*!40000 ALTER TABLE `settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tables`
--

DROP TABLE IF EXISTS `tables`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tables` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `table_number` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `capacity` int NOT NULL,
  `status` enum('available','reserved','occupied') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'available',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tables`
--

LOCK TABLES `tables` WRITE;
/*!40000 ALTER TABLE `tables` DISABLE KEYS */;
INSERT INTO `tables` VALUES (1,'1',2,'available','2026-10-16 15:57:58','2026-10-16 15:57:58'),(2,'2',4,'available','2026-10-17 15:58:53','2026-10-17 15:58:53'),(3,'3',3,'available','2026-10-16 15:59:12','2026-10-16 15:59:12'),(4,'4',6,'available','2026-10-16 15:59:27','2026-10-16 15:59:27'),(5,'5',1,'available','2026-10-17 09:02:05','2026-10-17 09:02:05'),(6,'6',2,'available','2026-10-17 09:02:29','2026-10-17 09:02:29'),(7,'7',1,'available','2026-10-17 09:02:50','2026-10-17 09:02:50'),(8,'8',2,'available','2026-10-17 09:03:09','2026-10-17 09:03:09');
/*!40000 ALTER TABLE `tables` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('customer','cashier','owner') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'customer',
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'customer','customer@example.com','083934739283','customer','$2y$12$YaIjFkW7Yq31vUYR31ceJueU0dXPAbOzx/NNBe0xpFiPvgxGML5Ra','2026-10-16 04:50:26','2026-10-16 04:50:26'),(3,'Owner','owner@pojok-cafe.com','081234567890','owner','$2y$12$iRVH3edxuu8/5sNjMmBrMeuzkuLffrvKvx45Jl8A/dxrA/hFKRaDO','2026-10-16 09:46:26','2026-10-16 09:46:26'),(4,'Cashier','cashier@pojok-cafe.com','089876543210','cashier','$2y$12$kZqopUQyJpUKVLREfwqcX.Km.oBpFWBjdmferBL6TjQ6.gJYwvpc.','2026-10-16 09:46:26','2026-10-16 09:46:26'),(6,'budi','budi@example.com','081287366487','customer','$2y$12$g6cLDAPWM8nQQZN2GGvrV.8eIDedsJLB2RzIGWmtQp1wgTuAY/L7.','2026-10-17 00:28:02','2026-10-17 00:28:02');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-18 14:44:51
