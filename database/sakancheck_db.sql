-- MySQL dump 10.13  Distrib 8.0.46, for Linux (x86_64)
--
-- Host: 127.0.0.1    Database: sakancheck_full_db
-- ------------------------------------------------------
-- Server version	8.0.46-0ubuntu0.22.04.5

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
-- Table structure for table `audit_logs`
--

DROP TABLE IF EXISTS `audit_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `audit_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `project_id` tinyint unsigned NOT NULL,
  `actor_user_id` bigint unsigned DEFAULT NULL,
  `entity_type` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `entity_id` bigint unsigned DEFAULT NULL,
  `action` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `old_values` json DEFAULT NULL,
  `new_values` json DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `audit_logs_project_id_entity_type_entity_id_index` (`project_id`,`entity_type`,`entity_id`),
  KEY `audit_logs_actor_user_id_foreign` (`actor_user_id`),
  CONSTRAINT `audit_logs_actor_user_id_foreign` FOREIGN KEY (`actor_user_id`) REFERENCES `users` (`id`),
  CONSTRAINT `audit_logs_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `audit_logs`
--

LOCK TABLES `audit_logs` WRITE;
/*!40000 ALTER TABLE `audit_logs` DISABLE KEYS */;
INSERT INTO `audit_logs` VALUES (1,1,1,'property',1,'admin_approve','{\"status\": \"pending_review\"}','{\"status\": \"published\"}','127.0.0.1','2026-12-02 23:21:01'),(2,1,1,'property',2,'admin_approve','{\"status\": \"pending_review\"}','{\"status\": \"published\"}','127.0.0.1','2026-11-26 23:21:01'),(3,1,1,'booking',1,'admin_confirm','{\"status\": \"owner_approved\"}','{\"status\": \"confirmed\"}','127.0.0.1','2026-12-04 23:21:01'),(4,1,1,'contract',1,'created',NULL,'{\"number\": \"SC-2026-00001\"}','127.0.0.1','2026-12-05 23:21:01'),(5,1,1,'user',8,'admin_active','{\"status\": \"pending\"}','{\"status\": \"active\"}','127.0.0.1','2026-11-18 23:21:01');
/*!40000 ALTER TABLE `audit_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;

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
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000001_create_cache_table',1),(2,'0001_01_01_000002_create_jobs_table',1),(3,'0001_01_01_000003_create_sessions_table',1),(4,'2026_01_01_000000_create_sakancheck_schema',1),(5,'2026_01_01_000001_create_password_reset_tokens_table',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `notifications`
--

DROP TABLE IF EXISTS `notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `notifications` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `project_id` tinyint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `title` varchar(180) COLLATE utf8mb4_unicode_ci NOT NULL,
  `body` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `read_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `notifications_user_id_read_at_index` (`user_id`,`read_at`),
  KEY `notifications_project_id_foreign` (`project_id`),
  CONSTRAINT `notifications_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`),
  CONSTRAINT `notifications_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notifications`
--

LOCK TABLES `notifications` WRITE;
/*!40000 ALTER TABLE `notifications` DISABLE KEYS */;
INSERT INTO `notifications` VALUES (1,1,4,'طلب حجز جديد على «شقة طلابية بالقرب من جامعة المنصورة»','أرسل محمود حسن طلب حجز بانتظار قرارك.',NULL,'2026-12-08 23:21:01'),(2,1,7,'تمت الموافقة على طلب الحجز','وافق المالك على طلبك، وهو الآن بانتظار اعتماد الإدارة.',NULL,'2026-12-08 23:21:01'),(3,1,7,'عقد جديد بانتظار توقيعك','أنشأ المالك العقد SC-2026-00001 لحجز «شقة طلابية بالقرب من جامعة المنصورة».',NULL,'2026-12-08 23:21:01'),(4,1,1,'تقرير معاينة جديد بانتظار المراجعة','الوحدة «غرفة مفروشة في سكن مشترك» جاهزة لقرار الاعتماد.',NULL,'2026-12-08 23:21:01');
/*!40000 ALTER TABLE `notifications` ENABLE KEYS */;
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
-- Table structure for table `project_memberships`
--

DROP TABLE IF EXISTS `project_memberships`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `project_memberships` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `project_id` tinyint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `membership_status` enum('pending','active','suspended','rejected') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `approved_by` bigint unsigned DEFAULT NULL,
  `approved_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `project_memberships_project_id_user_id_unique` (`project_id`,`user_id`),
  KEY `project_memberships_user_id_foreign` (`user_id`),
  KEY `project_memberships_approved_by_foreign` (`approved_by`),
  CONSTRAINT `project_memberships_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`),
  CONSTRAINT `project_memberships_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`),
  CONSTRAINT `project_memberships_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `project_memberships`
--

LOCK TABLES `project_memberships` WRITE;
/*!40000 ALTER TABLE `project_memberships` DISABLE KEYS */;
INSERT INTO `project_memberships` VALUES (1,1,1,'active',NULL,'2026-12-09 01:20:58','2026-12-09 01:20:58'),(2,1,2,'active',NULL,'2026-12-09 01:20:59','2026-12-09 01:20:59'),(3,1,3,'active',NULL,'2026-12-09 01:20:59','2026-12-09 01:20:59'),(4,1,4,'active',NULL,'2026-12-09 01:20:59','2026-12-09 01:20:59'),(5,1,5,'active',NULL,'2026-12-09 01:20:59','2026-12-09 01:20:59'),(6,1,6,'active',NULL,'2026-12-09 01:21:00','2026-12-09 01:21:00'),(7,1,7,'active',NULL,'2026-12-09 01:21:00','2026-12-09 01:21:00'),(8,1,8,'active',NULL,'2026-12-09 01:21:00','2026-12-09 01:21:00'),(9,1,9,'active',NULL,'2026-12-09 01:21:01','2026-12-09 01:21:01');
/*!40000 ALTER TABLE `project_memberships` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `project_user_profiles`
--

DROP TABLE IF EXISTS `project_user_profiles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `project_user_profiles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `project_id` tinyint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `profile_data` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `project_user_profiles_project_id_user_id_unique` (`project_id`,`user_id`),
  KEY `project_user_profiles_user_id_foreign` (`user_id`),
  CONSTRAINT `project_user_profiles_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`),
  CONSTRAINT `project_user_profiles_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `project_user_profiles`
--

LOCK TABLES `project_user_profiles` WRITE;
/*!40000 ALTER TABLE `project_user_profiles` DISABLE KEYS */;
INSERT INTO `project_user_profiles` VALUES (1,1,1,'[]','2026-12-08 23:20:58','2026-12-08 23:20:58'),(2,1,2,'[]','2026-12-08 23:20:59','2026-12-08 23:20:59'),(3,1,3,'[]','2026-12-08 23:20:59','2026-12-08 23:20:59'),(4,1,4,'{\"owner_area\": \"حي الجامعة، المنصورة\", \"owner_units\": 3}','2026-12-08 23:20:59','2026-12-08 23:20:59'),(5,1,5,'{\"owner_area\": \"المشاية، المنصورة\", \"owner_units\": 2}','2026-12-08 23:20:59','2026-12-08 23:20:59'),(6,1,6,'{\"owner_area\": \"توريل، المنصورة\", \"owner_units\": 1}','2026-12-08 23:21:00','2026-12-08 23:21:00'),(7,1,7,'{\"faculty\": \"كلية الهندسة\", \"study_year\": \"السنة الثالثة\", \"university\": \"جامعة المنصورة\", \"housing_type\": \"شقة كاملة\", \"preferred_city\": \"المنصورة\"}','2026-12-08 23:21:00','2026-12-08 23:21:00'),(8,1,8,'{\"faculty\": \"كلية الطب\", \"study_year\": \"السنة الثانية\", \"university\": \"جامعة المنصورة\", \"housing_type\": \"غرفة في شقة مشتركة\", \"preferred_city\": \"المنصورة\"}','2026-12-08 23:21:00','2026-12-08 23:21:00'),(9,1,9,'{\"faculty\": \"كلية التجارة\", \"study_year\": \"السنة الرابعة\", \"university\": \"جامعة طنطا\", \"housing_type\": \"استوديو\", \"preferred_city\": \"طنطا\"}','2026-12-08 23:21:01','2026-12-08 23:21:01');
/*!40000 ALTER TABLE `project_user_profiles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `projects`
--

DROP TABLE IF EXISTS `projects`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `projects` (
  `id` tinyint unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name_ar` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('active','deferred','planned') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `projects_code_unique` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `projects`
--

LOCK TABLES `projects` WRITE;
/*!40000 ALTER TABLE `projects` DISABLE KEYS */;
INSERT INTO `projects` VALUES (1,'sakancheck','سكن تشيك','active','2026-12-09 01:20:58');
/*!40000 ALTER TABLE `projects` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `roles`
--

DROP TABLE IF EXISTS `roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `roles` (
  `id` smallint unsigned NOT NULL AUTO_INCREMENT,
  `project_id` tinyint unsigned NOT NULL,
  `role_code` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role_name_ar` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_project_id_role_code_unique` (`project_id`,`role_code`),
  CONSTRAINT `roles_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `roles`
--

LOCK TABLES `roles` WRITE;
/*!40000 ALTER TABLE `roles` DISABLE KEYS */;
INSERT INTO `roles` VALUES (1,1,'renter','باحث عن سكن'),(2,1,'owner','مالك'),(3,1,'inspector','مفتش'),(4,1,'admin','إدارة');
/*!40000 ALTER TABLE `roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sakan_bookings`
--

DROP TABLE IF EXISTS `sakan_bookings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sakan_bookings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `property_id` bigint unsigned NOT NULL,
  `renter_id` bigint unsigned NOT NULL,
  `booking_start` datetime NOT NULL,
  `booking_end` datetime NOT NULL,
  `booking_status` enum('requested','owner_approved','confirmed','rejected','cancelled','completed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'requested',
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `occupants` tinyint unsigned NOT NULL DEFAULT '1',
  `owner_decision_at` datetime DEFAULT NULL,
  `admin_decision_at` datetime DEFAULT NULL,
  `decided_by` bigint unsigned DEFAULT NULL,
  `rejection_reason` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_sakan_booking_conflict` (`property_id`,`booking_start`,`booking_end`,`booking_status`),
  KEY `sakan_bookings_renter_id_foreign` (`renter_id`),
  KEY `sakan_bookings_decided_by_foreign` (`decided_by`),
  CONSTRAINT `sakan_bookings_decided_by_foreign` FOREIGN KEY (`decided_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `sakan_bookings_property_id_foreign` FOREIGN KEY (`property_id`) REFERENCES `sakan_properties` (`id`),
  CONSTRAINT `sakan_bookings_renter_id_foreign` FOREIGN KEY (`renter_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sakan_bookings`
--

LOCK TABLES `sakan_bookings` WRITE;
/*!40000 ALTER TABLE `sakan_bookings` DISABLE KEYS */;
INSERT INTO `sakan_bookings` VALUES (1,1,7,'2026-12-19 00:00:00','2027-04-09 00:00:00','confirmed','طلب سكن للفصل الدراسي القادم.','2026-12-08 23:21:01',1,'2026-12-03 01:21:01','2026-12-04 01:21:01',1,NULL),(2,2,8,'2026-12-29 00:00:00','2027-03-09 00:00:00','requested','أفضل غرفة قريبة من الجامعة.','2026-12-08 23:21:01',1,NULL,NULL,NULL,NULL),(3,3,9,'2026-12-24 00:00:00','2027-02-09 00:00:00','owner_approved',NULL,'2026-12-08 23:21:01',2,'2026-12-08 01:21:01',NULL,5,NULL);
/*!40000 ALTER TABLE `sakan_bookings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sakan_contracts`
--

DROP TABLE IF EXISTS `sakan_contracts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sakan_contracts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `booking_id` bigint unsigned NOT NULL,
  `contract_number` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `monthly_rent` decimal(12,2) NOT NULL,
  `deposit` decimal(12,2) NOT NULL DEFAULT '0.00',
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `contract_status` enum('draft','pending_signature','active','ended','cancelled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `renter_signed_at` datetime DEFAULT NULL,
  `owner_signed_at` datetime DEFAULT NULL,
  `terms` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `sakan_contracts_booking_id_unique` (`booking_id`),
  UNIQUE KEY `sakan_contracts_contract_number_unique` (`contract_number`),
  CONSTRAINT `sakan_contracts_booking_id_foreign` FOREIGN KEY (`booking_id`) REFERENCES `sakan_bookings` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sakan_contracts`
--

LOCK TABLES `sakan_contracts` WRITE;
/*!40000 ALTER TABLE `sakan_contracts` DISABLE KEYS */;
INSERT INTO `sakan_contracts` VALUES (1,1,'SC-2026-00001',2400.00,2400.00,'2026-12-19','2027-04-09','active','2026-12-05 01:21:01','2026-12-05 01:21:01','يلتزم الطرفان بشروط الحجز المعتمدة من إدارة المنصة، والتأمين يُرد بعد انتهاء العقد بحالة الوحدة.','2026-12-08 23:21:01','2026-12-08 23:21:01');
/*!40000 ALTER TABLE `sakan_contracts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sakan_favorites`
--

DROP TABLE IF EXISTS `sakan_favorites`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sakan_favorites` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `property_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `sakan_favorites_property_id_user_id_unique` (`property_id`,`user_id`),
  KEY `sakan_favorites_user_id_foreign` (`user_id`),
  CONSTRAINT `sakan_favorites_property_id_foreign` FOREIGN KEY (`property_id`) REFERENCES `sakan_properties` (`id`) ON DELETE CASCADE,
  CONSTRAINT `sakan_favorites_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sakan_favorites`
--

LOCK TABLES `sakan_favorites` WRITE;
/*!40000 ALTER TABLE `sakan_favorites` DISABLE KEYS */;
/*!40000 ALTER TABLE `sakan_favorites` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sakan_inspections`
--

DROP TABLE IF EXISTS `sakan_inspections`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sakan_inspections` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `property_id` bigint unsigned NOT NULL,
  `booking_id` bigint unsigned DEFAULT NULL,
  `inspector_id` bigint unsigned DEFAULT NULL,
  `inspection_status` enum('requested','scheduled','in_progress','completed','cancelled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'requested',
  `inspection_date` datetime DEFAULT NULL,
  `score` decimal(5,2) DEFAULT NULL,
  `report` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `electricity_ok` tinyint(1) DEFAULT NULL,
  `plumbing_ok` tinyint(1) DEFAULT NULL,
  `furniture_ok` tinyint(1) DEFAULT NULL,
  `safety_ok` tinyint(1) DEFAULT NULL,
  `completed_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `sakan_inspections_property_id_foreign` (`property_id`),
  KEY `sakan_inspections_booking_id_foreign` (`booking_id`),
  KEY `sakan_inspections_inspector_id_foreign` (`inspector_id`),
  CONSTRAINT `sakan_inspections_booking_id_foreign` FOREIGN KEY (`booking_id`) REFERENCES `sakan_bookings` (`id`),
  CONSTRAINT `sakan_inspections_inspector_id_foreign` FOREIGN KEY (`inspector_id`) REFERENCES `users` (`id`),
  CONSTRAINT `sakan_inspections_property_id_foreign` FOREIGN KEY (`property_id`) REFERENCES `sakan_properties` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sakan_inspections`
--

LOCK TABLES `sakan_inspections` WRITE;
/*!40000 ALTER TABLE `sakan_inspections` DISABLE KEYS */;
INSERT INTO `sakan_inspections` VALUES (1,1,NULL,2,'completed','2026-11-24 01:21:01',88.00,'تم فحص الكهرباء والسباكة والأثاث والتهوية وعناصر الأمان، والوحدة مطابقة لقائمة الفحص.','2026-12-08 23:21:01',1,1,1,1,'2026-11-25 01:21:01'),(2,2,NULL,2,'completed','2026-11-24 01:21:01',88.00,'تم فحص الكهرباء والسباكة والأثاث والتهوية وعناصر الأمان، والوحدة مطابقة لقائمة الفحص.','2026-12-08 23:21:01',1,1,1,1,'2026-11-25 01:21:01'),(3,3,NULL,2,'completed','2026-11-24 01:21:01',88.00,'تم فحص الكهرباء والسباكة والأثاث والتهوية وعناصر الأمان، والوحدة مطابقة لقائمة الفحص.','2026-12-08 23:21:01',1,1,1,1,'2026-11-25 01:21:01'),(4,4,NULL,2,'completed','2026-11-24 01:21:01',88.00,'تم فحص الكهرباء والسباكة والأثاث والتهوية وعناصر الأمان، والوحدة مطابقة لقائمة الفحص.','2026-12-08 23:21:01',1,1,1,1,'2026-11-25 01:21:01'),(5,5,NULL,2,'completed','2026-11-24 01:21:01',88.00,'تم فحص الكهرباء والسباكة والأثاث والتهوية وعناصر الأمان، والوحدة مطابقة لقائمة الفحص.','2026-12-08 23:21:01',1,1,1,1,'2026-11-25 01:21:01'),(6,6,NULL,2,'completed','2026-11-24 01:21:01',88.00,'تم فحص الكهرباء والسباكة والأثاث والتهوية وعناصر الأمان، والوحدة مطابقة لقائمة الفحص.','2026-12-08 23:21:01',1,1,1,1,'2026-11-25 01:21:01'),(7,7,NULL,2,'completed','2026-11-24 01:21:01',88.00,'تم فحص الكهرباء والسباكة والأثاث والتهوية وعناصر الأمان، والوحدة مطابقة لقائمة الفحص.','2026-12-08 23:21:01',1,1,1,1,'2026-11-25 01:21:01');
/*!40000 ALTER TABLE `sakan_inspections` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sakan_payments`
--

DROP TABLE IF EXISTS `sakan_payments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sakan_payments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `contract_id` bigint unsigned NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `method` enum('cash','bank_transfer','wallet') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'cash',
  `payment_status` enum('due','paid','overdue','refunded') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'due',
  `due_date` date NOT NULL,
  `paid_at` datetime DEFAULT NULL,
  `reference` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `sakan_payments_contract_id_foreign` (`contract_id`),
  CONSTRAINT `sakan_payments_contract_id_foreign` FOREIGN KEY (`contract_id`) REFERENCES `sakan_contracts` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sakan_payments`
--

LOCK TABLES `sakan_payments` WRITE;
/*!40000 ALTER TABLE `sakan_payments` DISABLE KEYS */;
INSERT INTO `sakan_payments` VALUES (1,1,2400.00,'bank_transfer','paid','2026-12-08','2026-12-07 01:21:01','TRX-1024','2026-12-08 23:21:01','2026-12-08 23:21:01'),(2,1,2400.00,'cash','due','2026-12-29',NULL,NULL,'2026-12-08 23:21:01','2026-12-08 23:21:01'),(3,1,2400.00,'cash','due','2027-01-28',NULL,NULL,'2026-12-08 23:21:01','2026-12-08 23:21:01');
/*!40000 ALTER TABLE `sakan_payments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sakan_properties`
--

DROP TABLE IF EXISTS `sakan_properties`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sakan_properties` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `owner_id` bigint unsigned NOT NULL,
  `title` varchar(180) COLLATE utf8mb4_unicode_ci NOT NULL,
  `property_type` enum('apartment','room','studio','other') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'apartment',
  `governorate` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `area` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` text COLLATE utf8mb4_unicode_ci,
  `monthly_rent` decimal(12,2) DEFAULT NULL,
  `bedrooms` tinyint unsigned DEFAULT NULL,
  `bathrooms` tinyint unsigned DEFAULT NULL,
  `property_status` enum('draft','pending_review','published','reserved','rented','rejected','archived') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending_review',
  `description` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `capacity` tinyint unsigned NOT NULL DEFAULT '1',
  `services` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `audience` enum('students','female_students','all') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'students',
  `university_id` bigint unsigned DEFAULT NULL,
  `cover_image` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `published_at` datetime DEFAULT NULL,
  `verified_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_sakan_search` (`property_status`,`governorate`,`area`,`monthly_rent`),
  KEY `sakan_properties_owner_id_foreign` (`owner_id`),
  KEY `sakan_properties_university_id_foreign` (`university_id`),
  CONSTRAINT `sakan_properties_owner_id_foreign` FOREIGN KEY (`owner_id`) REFERENCES `users` (`id`),
  CONSTRAINT `sakan_properties_university_id_foreign` FOREIGN KEY (`university_id`) REFERENCES `sakan_universities` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sakan_properties`
--

LOCK TABLES `sakan_properties` WRITE;
/*!40000 ALTER TABLE `sakan_properties` DISABLE KEYS */;
INSERT INTO `sakan_properties` VALUES (1,4,'شقة طلابية بالقرب من جامعة المنصورة','apartment','الدقهلية','حي الجامعة','حي الجامعة، الدقهلية',2400.00,3,1,'published','وحدة سكنية معتمدة من فريق السكن الآمن بعد معاينة ميدانية تشمل الكهرباء والسباكة والأثاث وعناصر الأمان.','2026-12-08 23:21:01',4,'إنترنت، تكييف، مطبخ','students',1,'apt-living.jpg','2026-11-27 01:21:01','2026-11-25 01:21:01'),(2,6,'غرفة مفروشة في سكن مشترك','apartment','الدقهلية','توريل','توريل، الدقهلية',1800.00,2,1,'published','وحدة سكنية معتمدة من فريق السكن الآمن بعد معاينة ميدانية تشمل الكهرباء والسباكة والأثاث وعناصر الأمان.','2026-12-08 23:21:01',3,'إنترنت، غسالة','students',1,'apt-shared-bedroom.jpg','2026-11-27 01:21:01','2026-11-25 01:21:01'),(3,5,'شقة حديثة مفروشة بالكامل','apartment','الدقهلية','المشاية','المشاية، الدقهلية',3200.00,3,2,'published','وحدة سكنية معتمدة من فريق السكن الآمن بعد معاينة ميدانية تشمل الكهرباء والسباكة والأثاث وعناصر الأمان.','2026-12-08 23:21:01',5,'تكييف، إنترنت، مصعد','female_students',1,'apt-bedroom-study.jpg','2026-11-27 01:21:01','2026-11-25 01:21:01'),(4,4,'سكن هادئ قريب من المواصلات','apartment','الدقهلية','جديلة','جديلة، الدقهلية',2100.00,2,1,'published','وحدة سكنية معتمدة من فريق السكن الآمن بعد معاينة ميدانية تشمل الكهرباء والسباكة والأثاث وعناصر الأمان.','2026-12-08 23:21:01',3,'إنترنت، مطبخ','students',1,'apt-kitchen.jpg','2026-11-27 01:21:01','2026-11-25 01:21:01'),(5,5,'استوديو مفروش للطالبات','studio','الدقهلية','طلخا','طلخا، الدقهلية',2600.00,1,1,'published','وحدة سكنية معتمدة من فريق السكن الآمن بعد معاينة ميدانية تشمل الكهرباء والسباكة والأثاث وعناصر الأمان.','2026-12-08 23:21:01',2,'تكييف، إنترنت','female_students',1,'apt-bedroom-study.jpg','2026-11-27 01:21:01','2026-11-25 01:21:01'),(6,6,'شقة قريبة من جامعة طنطا','apartment','الغربية','شارع البحر','شارع البحر، الغربية',1900.00,2,1,'published','وحدة سكنية معتمدة من فريق السكن الآمن بعد معاينة ميدانية تشمل الكهرباء والسباكة والأثاث وعناصر الأمان.','2026-12-08 23:21:01',3,'إنترنت، مطبخ','students',5,'apt-living.jpg','2026-11-27 01:21:01','2026-11-25 01:21:01'),(7,4,'شقة قيد المراجعة بحي الجامعة','apartment','الدقهلية','حي الجامعة','حي الجامعة، الدقهلية',2300.00,2,1,'pending_review','وحدة سكنية معتمدة من فريق السكن الآمن بعد معاينة ميدانية تشمل الكهرباء والسباكة والأثاث وعناصر الأمان.','2026-12-08 23:21:01',3,'إنترنت','students',1,'apt-kitchen.jpg',NULL,NULL),(8,6,'وحدة مرفوضة لعدم اجتياز الفحص','apartment','الدقهلية','المشاية','المشاية، الدقهلية',1500.00,2,1,'rejected','وحدة سكنية معتمدة من فريق السكن الآمن بعد معاينة ميدانية تشمل الكهرباء والسباكة والأثاث وعناصر الأمان.','2026-12-08 23:21:01',3,'غسالة','students',1,'apt-shared-bedroom.jpg',NULL,NULL);
/*!40000 ALTER TABLE `sakan_properties` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sakan_reviews`
--

DROP TABLE IF EXISTS `sakan_reviews`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sakan_reviews` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `property_id` bigint unsigned NOT NULL,
  `renter_id` bigint unsigned NOT NULL,
  `booking_id` bigint unsigned DEFAULT NULL,
  `rating` tinyint unsigned NOT NULL,
  `comment` text COLLATE utf8mb4_unicode_ci,
  `review_status` enum('pending','published','rejected') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `sakan_reviews_property_id_renter_id_unique` (`property_id`,`renter_id`),
  KEY `sakan_reviews_renter_id_foreign` (`renter_id`),
  KEY `sakan_reviews_booking_id_foreign` (`booking_id`),
  CONSTRAINT `sakan_reviews_booking_id_foreign` FOREIGN KEY (`booking_id`) REFERENCES `sakan_bookings` (`id`) ON DELETE SET NULL,
  CONSTRAINT `sakan_reviews_property_id_foreign` FOREIGN KEY (`property_id`) REFERENCES `sakan_properties` (`id`) ON DELETE CASCADE,
  CONSTRAINT `sakan_reviews_renter_id_foreign` FOREIGN KEY (`renter_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sakan_reviews`
--

LOCK TABLES `sakan_reviews` WRITE;
/*!40000 ALTER TABLE `sakan_reviews` DISABLE KEYS */;
INSERT INTO `sakan_reviews` VALUES (1,1,8,NULL,5,'الوحدة مطابقة للوصف والمعاينة، والتعامل مع المالك كان واضحًا.','published','2026-12-08 23:21:01','2026-12-08 23:21:01'),(2,2,9,NULL,4,'قريبة من المواصلات، والإنترنت مستقر.','published','2026-12-08 23:21:01','2026-12-08 23:21:01'),(3,3,7,NULL,5,'سكن هادئ ومناسب للمراجعة.','pending','2026-12-08 23:21:01','2026-12-08 23:21:01');
/*!40000 ALTER TABLE `sakan_reviews` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sakan_universities`
--

DROP TABLE IF EXISTS `sakan_universities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sakan_universities` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name_ar` varchar(160) COLLATE utf8mb4_unicode_ci NOT NULL,
  `city` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `governorate` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `sakan_universities_name_ar_unique` (`name_ar`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sakan_universities`
--

LOCK TABLES `sakan_universities` WRITE;
/*!40000 ALTER TABLE `sakan_universities` DISABLE KEYS */;
INSERT INTO `sakan_universities` VALUES (1,'جامعة المنصورة','المنصورة','الدقهلية','2026-12-08 23:20:58','2026-12-08 23:20:58'),(2,'جامعة القاهرة','الجيزة','الجيزة','2026-12-08 23:20:58','2026-12-08 23:20:58'),(3,'جامعة عين شمس','القاهرة','القاهرة','2026-12-08 23:20:58','2026-12-08 23:20:58'),(4,'جامعة الإسكندرية','الإسكندرية','الإسكندرية','2026-12-08 23:20:58','2026-12-08 23:20:58'),(5,'جامعة طنطا','طنطا','الغربية','2026-12-08 23:20:58','2026-12-08 23:20:58'),(6,'جامعة الزقازيق','الزقازيق','الشرقية','2026-12-08 23:20:58','2026-12-08 23:20:58');
/*!40000 ALTER TABLE `sakan_universities` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sessions`
--

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_roles`
--

DROP TABLE IF EXISTS `user_roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_roles` (
  `user_id` bigint unsigned NOT NULL,
  `role_id` smallint unsigned NOT NULL,
  `assigned_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`user_id`,`role_id`),
  KEY `user_roles_role_id_foreign` (`role_id`),
  CONSTRAINT `user_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`),
  CONSTRAINT `user_roles_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_roles`
--

LOCK TABLES `user_roles` WRITE;
/*!40000 ALTER TABLE `user_roles` DISABLE KEYS */;
INSERT INTO `user_roles` VALUES (1,4,'2026-12-09 01:20:58'),(2,3,'2026-12-09 01:20:59'),(3,3,'2026-12-09 01:20:59'),(4,2,'2026-12-09 01:20:59'),(5,2,'2026-12-09 01:20:59'),(6,2,'2026-12-09 01:21:00'),(7,1,'2026-12-09 01:21:00'),(8,1,'2026-12-09 01:21:00'),(9,1,'2026-12-09 01:21:01');
/*!40000 ALTER TABLE `user_roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `full_name` varchar(180) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(25) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password_hash` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `account_status` enum('pending','active','suspended','rejected') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `email_verified_at` datetime DEFAULT NULL,
  `last_login_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_phone_index` (`phone`),
  KEY `users_account_status_index` (`account_status`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'إدارة السكن الآمن','admin@sakancheck.test','+201000000001','$2y$12$f6mcaWGVgJjRVl.z0RwJz.MKstEmMWtGwFVqMHPUraLr/mjvtdkEq','active','2026-12-09 01:20:58',NULL,'2026-12-08 23:20:58','2026-12-08 23:20:58'),(2,'مفتش المعاينة ١','inspector@sakancheck.test','+201000000002','$2y$12$wokkh3qljKAq.iZwzWqjGuRjDYmxl.DIkiwrD4g6Bc04yE6jGIZOS','active','2026-12-09 01:20:58',NULL,'2026-12-08 23:20:58','2026-12-08 23:20:58'),(3,'مفتش المعاينة ٢','inspector2@sakancheck.test','+201000000003','$2y$12$2oB.WRMw1FVAhOdF5Rt69eO6TaztLD1mS7MJ.wGcRzDThCtepVJ9C','active','2026-12-09 01:20:59',NULL,'2026-12-08 23:20:59','2026-12-08 23:20:59'),(4,'أحمد السيد','owner@sakancheck.test','+201000000004','$2y$12$Fq9cpsbm9vUlWJYcLygMjuIPMEFYpnsC8BuqQsVdbMwqzY7v5SffG','active','2026-12-09 01:20:59',NULL,'2026-12-08 23:20:59','2026-12-08 23:20:59'),(5,'سارة محمود','owner2@sakancheck.test','+201000000005','$2y$12$PmxxSiaCgOuvAtXXjZH4BeBNPkdgRGg9yaPG0SupFgGaJWkuF7XCW','active','2026-12-09 01:20:59',NULL,'2026-12-08 23:20:59','2026-12-08 23:20:59'),(6,'محمد عادل','owner3@sakancheck.test','+201000000006','$2y$12$I3NZUIfWxJOEoYf8IztsrOI46Qgk6PosWp.XTpZ94oUi4y4OM3BNS','active','2026-12-09 01:21:00',NULL,'2026-12-08 23:21:00','2026-12-08 23:21:00'),(7,'محمود حسن','demo@sakancheck.test','+201000000007','$2y$12$GJ4znuKkETXiLYnydlXXtu1lnZqdEsgC1Bp/AL.x2/S5tmILnVB4e','active','2026-12-09 01:21:00',NULL,'2026-12-08 23:21:00','2026-12-08 23:21:00'),(8,'منة الله رمضان','renter2@sakancheck.test','+201000000008','$2y$12$8P4.xMnHoYkghyIEyZBwmuATG0HyyEmwMr8d2A.54bKja9makkEyO','active','2026-12-09 01:21:00',NULL,'2026-12-08 23:21:00','2026-12-08 23:21:00'),(9,'يوسف عاطف','renter3@sakancheck.test','+201000000009','$2y$12$SymUU1jN.lU8xb4VtTupNeDOLzNs3g6FpqQCVZkp7zmNOeDJdWbVe','active','2026-12-09 01:21:01',NULL,'2026-12-08 23:21:01','2026-12-08 23:21:01');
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

-- Dump completed on 2026-12-09  3:21:01
