
/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
DROP TABLE IF EXISTS `booking_histories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `booking_histories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `booking_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `from_status` varchar(20) DEFAULT NULL,
  `to_status` varchar(20) NOT NULL,
  `note` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `booking_histories_booking_id_foreign` (`booking_id`),
  KEY `booking_histories_user_id_foreign` (`user_id`),
  CONSTRAINT `booking_histories_booking_id_foreign` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE,
  CONSTRAINT `booking_histories_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=61 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `booking_histories` WRITE;
/*!40000 ALTER TABLE `booking_histories` DISABLE KEYS */;
INSERT INTO `booking_histories` VALUES
(1,1,2,NULL,'completed','Data contoh','2026-12-26 07:44:26','2026-12-26 07:44:26'),
(2,2,3,NULL,'completed','Data contoh','2026-12-26 07:44:26','2026-12-26 07:44:26'),
(3,3,4,NULL,'completed','Data contoh','2026-12-26 07:44:27','2026-12-26 07:44:27'),
(4,4,5,NULL,'completed','Data contoh','2026-12-26 07:44:27','2026-12-26 07:44:27'),
(5,5,6,NULL,'completed','Data contoh','2026-12-26 07:44:27','2026-12-26 07:44:27'),
(6,6,7,NULL,'completed','Data contoh','2026-12-26 07:44:27','2026-12-26 07:44:27'),
(7,7,8,NULL,'completed','Data contoh','2026-12-26 07:44:27','2026-12-26 07:44:27'),
(8,8,9,NULL,'completed','Data contoh','2026-12-26 07:44:27','2026-12-26 07:44:27'),
(9,9,2,NULL,'completed','Data contoh','2026-12-26 07:44:27','2026-12-26 07:44:27'),
(10,10,3,NULL,'completed','Data contoh','2026-12-26 07:44:27','2026-12-26 07:44:27'),
(11,11,4,NULL,'completed','Data contoh','2026-12-26 07:44:27','2026-12-26 07:44:27'),
(12,12,5,NULL,'completed','Data contoh','2026-12-26 07:44:27','2026-12-26 07:44:27'),
(13,13,6,NULL,'completed','Data contoh','2026-12-26 07:44:27','2026-12-26 07:44:27'),
(14,14,7,NULL,'completed','Data contoh','2026-12-26 07:44:27','2026-12-26 07:44:27'),
(15,15,8,NULL,'completed','Data contoh','2026-12-26 07:44:27','2026-12-26 07:44:27'),
(16,16,9,NULL,'completed','Data contoh','2026-12-26 07:44:27','2026-12-26 07:44:27'),
(17,17,2,NULL,'completed','Data contoh','2026-12-26 07:44:28','2026-12-26 07:44:28'),
(18,18,3,NULL,'completed','Data contoh','2026-12-26 07:44:28','2026-12-26 07:44:28'),
(19,19,4,NULL,'completed','Data contoh','2026-12-26 07:44:28','2026-12-26 07:44:28'),
(20,20,5,NULL,'completed','Data contoh','2026-12-26 07:44:28','2026-12-26 07:44:28'),
(21,21,6,NULL,'completed','Data contoh','2026-12-26 07:44:28','2026-12-26 07:44:28'),
(22,22,7,NULL,'completed','Data contoh','2026-12-26 07:44:28','2026-12-26 07:44:28'),
(23,23,8,NULL,'completed','Data contoh','2026-12-26 07:44:28','2026-12-26 07:44:28'),
(24,24,9,NULL,'completed','Data contoh','2026-12-26 07:44:28','2026-12-26 07:44:28'),
(25,25,2,NULL,'completed','Data contoh','2026-12-26 07:44:28','2026-12-26 07:44:28'),
(26,26,3,NULL,'completed','Data contoh','2026-12-26 07:44:28','2026-12-26 07:44:28'),
(27,27,4,NULL,'completed','Data contoh','2026-12-26 07:44:28','2026-12-26 07:44:28'),
(28,28,5,NULL,'completed','Data contoh','2026-12-26 07:44:28','2026-12-26 07:44:28'),
(29,29,6,NULL,'completed','Data contoh','2026-12-26 07:44:28','2026-12-26 07:44:28'),
(30,30,7,NULL,'completed','Data contoh','2026-12-26 07:44:28','2026-12-26 07:44:28'),
(31,31,8,NULL,'completed','Data contoh','2026-12-26 07:44:29','2026-12-26 07:44:29'),
(32,32,9,NULL,'completed','Data contoh','2026-12-26 07:44:29','2026-12-26 07:44:29'),
(33,33,2,NULL,'completed','Data contoh','2026-12-26 07:44:29','2026-12-26 07:44:29'),
(34,34,3,NULL,'completed','Data contoh','2026-12-26 07:44:29','2026-12-26 07:44:29'),
(35,35,4,NULL,'completed','Data contoh','2026-12-26 07:44:29','2026-12-26 07:44:29'),
(36,36,5,NULL,'completed','Data contoh','2026-12-26 07:44:29','2026-12-26 07:44:29'),
(37,37,6,NULL,'completed','Data contoh','2026-12-26 07:44:29','2026-12-26 07:44:29'),
(38,38,7,NULL,'completed','Data contoh','2026-12-26 07:44:29','2026-12-26 07:44:29'),
(39,39,8,NULL,'completed','Data contoh','2026-12-26 07:44:29','2026-12-26 07:44:29'),
(40,40,9,NULL,'completed','Data contoh','2026-12-26 07:44:29','2026-12-26 07:44:29'),
(41,41,2,NULL,'completed','Data contoh','2026-12-26 07:44:29','2026-12-26 07:44:29'),
(42,42,3,NULL,'completed','Data contoh','2026-12-26 07:44:29','2026-12-26 07:44:29'),
(43,43,4,NULL,'completed','Data contoh','2026-12-26 07:44:29','2026-12-26 07:44:29'),
(44,44,5,NULL,'completed','Data contoh','2026-12-26 07:44:29','2026-12-26 07:44:29'),
(45,45,6,NULL,'completed','Data contoh','2026-12-26 07:44:29','2026-12-26 07:44:29'),
(46,46,7,NULL,'completed','Data contoh','2026-12-26 07:44:29','2026-12-26 07:44:29'),
(47,47,8,NULL,'completed','Data contoh','2026-12-26 07:44:29','2026-12-26 07:44:29'),
(48,48,9,NULL,'completed','Data contoh','2026-12-26 07:44:30','2026-12-26 07:44:30'),
(49,49,2,NULL,'completed','Data contoh','2026-12-26 07:44:30','2026-12-26 07:44:30'),
(50,50,3,NULL,'completed','Data contoh','2026-12-26 07:44:30','2026-12-26 07:44:30'),
(51,51,4,NULL,'completed','Data contoh','2026-12-26 07:44:30','2026-12-26 07:44:30'),
(52,52,5,NULL,'completed','Data contoh','2026-12-26 07:44:30','2026-12-26 07:44:30'),
(53,53,6,NULL,'completed','Data contoh','2026-12-26 07:44:30','2026-12-26 07:44:30'),
(54,54,7,NULL,'completed','Data contoh','2026-12-26 07:44:30','2026-12-26 07:44:30'),
(55,55,8,NULL,'completed','Data contoh','2026-12-26 07:44:30','2026-12-26 07:44:30'),
(56,56,9,NULL,'completed','Data contoh','2026-12-26 07:44:30','2026-12-26 07:44:30'),
(57,57,2,NULL,'pending','Data contoh','2026-12-26 07:44:30','2026-12-26 07:44:30'),
(58,58,2,NULL,'accepted','Data contoh','2026-12-26 07:44:30','2026-12-26 07:44:30'),
(59,59,2,NULL,'estimated','Data contoh','2026-12-26 07:44:30','2026-12-26 07:44:30'),
(60,60,2,NULL,'approved','Data contoh','2026-12-26 07:44:30','2026-12-26 07:44:30');
/*!40000 ALTER TABLE `booking_histories` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `bookings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bookings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(20) NOT NULL,
  `customer_id` bigint(20) unsigned NOT NULL,
  `business_id` bigint(20) unsigned NOT NULL,
  `service_id` bigint(20) unsigned NOT NULL,
  `scheduled_at` datetime NOT NULL,
  `ends_at` datetime NOT NULL,
  `address` varchar(255) NOT NULL,
  `notes` varchar(500) DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'pending',
  `estimate_amount` int(10) unsigned DEFAULT NULL,
  `estimate_note` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `quantity` smallint(5) unsigned NOT NULL DEFAULT 1,
  `issue` varchar(150) DEFAULT NULL,
  `total_price` int(10) unsigned NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `bookings_code_unique` (`code`),
  KEY `bookings_customer_id_foreign` (`customer_id`),
  KEY `bookings_service_id_foreign` (`service_id`),
  KEY `bookings_business_id_scheduled_at_index` (`business_id`,`scheduled_at`),
  CONSTRAINT `bookings_business_id_foreign` FOREIGN KEY (`business_id`) REFERENCES `businesses` (`id`),
  CONSTRAINT `bookings_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `users` (`id`),
  CONSTRAINT `bookings_service_id_foreign` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=61 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `bookings` WRITE;
/*!40000 ALTER TABLE `bookings` DISABLE KEYS */;
INSERT INTO `bookings` VALUES
(1,'RW-BSWO7QDC',2,1,1,'2026-12-23 09:00:00','2026-12-23 10:00:00','Jl. Contoh No. 10, Surakarta',NULL,'completed',75000,NULL,'2026-12-26 07:44:26','2026-12-26 07:44:26',1,'Perlu dicek di rumah',75000),
(2,'RW-4GD1KUHJ',3,1,2,'2026-12-22 09:00:00','2026-12-22 10:30:00','Jl. Contoh No. 10, Surakarta',NULL,'completed',200000,NULL,'2026-12-26 07:44:26','2026-12-26 07:44:26',1,'Perlu dicek di rumah',200000),
(3,'RW-MMSVRXGT',4,2,4,'2026-12-21 09:00:00','2026-12-21 11:00:00','Jl. Contoh No. 10, Surakarta',NULL,'completed',120000,NULL,'2026-12-26 07:44:27','2026-12-26 07:44:27',1,'Perlu dicek di rumah',120000),
(4,'RW-FLI99AYJ',5,2,5,'2026-12-20 09:00:00','2026-12-20 10:30:00','Jl. Contoh No. 10, Surakarta',NULL,'completed',150000,NULL,'2026-12-26 07:44:27','2026-12-26 07:44:27',1,'Perlu dicek di rumah',150000),
(5,'RW-BHKEGNB6',6,2,6,'2026-12-19 09:00:00','2026-12-19 13:00:00','Jl. Contoh No. 10, Surakarta',NULL,'completed',350000,NULL,'2026-12-26 07:44:27','2026-12-26 07:44:27',1,'Perlu dicek di rumah',350000),
(6,'RW-P5BJDJMX',7,3,7,'2026-12-18 09:00:00','2026-12-18 10:00:00','Jl. Contoh No. 10, Surakarta',NULL,'completed',80000,NULL,'2026-12-26 07:44:27','2026-12-26 07:44:27',1,'Perlu dicek di rumah',80000),
(7,'RW-WDLBD67H',8,3,8,'2026-12-17 09:00:00','2026-12-17 10:00:00','Jl. Contoh No. 10, Surakarta',NULL,'completed',65000,NULL,'2026-12-26 07:44:27','2026-12-26 07:44:27',1,'Perlu dicek di rumah',65000),
(8,'RW-5HA239LM',9,3,9,'2026-12-16 09:00:00','2026-12-16 10:30:00','Jl. Contoh No. 10, Surakarta',NULL,'completed',180000,NULL,'2026-12-26 07:44:27','2026-12-26 07:44:27',1,'Perlu dicek di rumah',180000),
(9,'RW-XDBREDHT',2,3,7,'2026-12-15 09:00:00','2026-12-15 10:00:00','Jl. Contoh No. 10, Surakarta',NULL,'completed',80000,NULL,'2026-12-26 07:44:27','2026-12-26 07:44:27',1,'Perlu dicek di rumah',80000),
(10,'RW-8DJPHMPF',3,4,10,'2026-12-14 09:00:00','2026-12-14 10:00:00','Jl. Contoh No. 10, Surakarta',NULL,'completed',90000,NULL,'2026-12-26 07:44:27','2026-12-26 07:44:27',1,'Perlu dicek di rumah',90000),
(11,'RW-HPJS7XSH',4,4,11,'2026-12-13 09:00:00','2026-12-13 10:30:00','Jl. Contoh No. 10, Surakarta',NULL,'completed',135000,NULL,'2026-12-26 07:44:27','2026-12-26 07:44:27',1,'Perlu dicek di rumah',135000),
(12,'RW-IHUT0UTX',5,4,12,'2026-12-12 09:00:00','2026-12-12 10:30:00','Jl. Contoh No. 10, Surakarta',NULL,'completed',160000,NULL,'2026-12-26 07:44:27','2026-12-26 07:44:27',1,'Perlu dicek di rumah',160000),
(13,'RW-2T41IEHS',6,4,10,'2026-12-11 09:00:00','2026-12-11 10:00:00','Jl. Contoh No. 10, Surakarta',NULL,'completed',90000,NULL,'2026-12-26 07:44:27','2026-12-26 07:44:27',1,'Perlu dicek di rumah',90000),
(14,'RW-JG7HSZCK',7,4,11,'2026-12-10 09:00:00','2026-12-10 10:30:00','Jl. Contoh No. 10, Surakarta',NULL,'completed',135000,NULL,'2026-12-26 07:44:27','2026-12-26 07:44:27',1,'Perlu dicek di rumah',135000),
(15,'RW-BEE1JS3T',8,5,13,'2026-12-09 09:00:00','2026-12-09 11:00:00','Jl. Contoh No. 10, Surakarta',NULL,'completed',175000,NULL,'2026-12-26 07:44:27','2026-12-26 07:44:27',1,'Perlu dicek di rumah',175000),
(16,'RW-27KWGJUY',9,5,14,'2026-12-08 09:00:00','2026-12-08 13:00:00','Jl. Contoh No. 10, Surakarta',NULL,'completed',300000,NULL,'2026-12-26 07:44:27','2026-12-26 07:44:27',1,'Perlu dicek di rumah',300000),
(17,'RW-GQ0RJASL',2,6,16,'2026-12-07 09:00:00','2026-12-07 10:00:00','Jl. Contoh No. 10, Surakarta',NULL,'completed',100000,NULL,'2026-12-26 07:44:28','2026-12-26 07:44:28',1,'Perlu dicek di rumah',100000),
(18,'RW-QYEMQTJY',3,6,17,'2026-12-06 09:00:00','2026-12-06 10:30:00','Jl. Contoh No. 10, Surakarta',NULL,'completed',120000,NULL,'2026-12-26 07:44:28','2026-12-26 07:44:28',1,'Perlu dicek di rumah',120000),
(19,'RW-Z4PU96KT',4,6,18,'2026-12-05 09:00:00','2026-12-05 10:30:00','Jl. Contoh No. 10, Surakarta',NULL,'completed',140000,NULL,'2026-12-26 07:44:28','2026-12-26 07:44:28',1,'Perlu dicek di rumah',140000),
(20,'RW-I2SWNDYB',5,7,19,'2026-12-04 09:00:00','2026-12-04 10:30:00','Jl. Contoh No. 10, Surakarta',NULL,'completed',250000,NULL,'2026-12-26 07:44:28','2026-12-26 07:44:28',1,'Perlu dicek di rumah',250000),
(21,'RW-6M5EQYOI',6,7,20,'2026-12-03 09:00:00','2026-12-03 10:00:00','Jl. Contoh No. 10, Surakarta',NULL,'completed',150000,NULL,'2026-12-26 07:44:28','2026-12-26 07:44:28',1,'Perlu dicek di rumah',150000),
(22,'RW-4UAKBYPV',7,7,19,'2026-12-02 09:00:00','2026-12-02 10:30:00','Jl. Contoh No. 10, Surakarta',NULL,'completed',250000,NULL,'2026-12-26 07:44:28','2026-12-26 07:44:28',1,'Perlu dicek di rumah',250000),
(23,'RW-VGA55X7L',8,7,20,'2026-12-01 09:00:00','2026-12-01 10:00:00','Jl. Contoh No. 10, Surakarta',NULL,'completed',150000,NULL,'2026-12-26 07:44:28','2026-12-26 07:44:28',1,'Perlu dicek di rumah',150000),
(24,'RW-0Z1GNHDY',9,8,21,'2026-11-30 09:00:00','2026-11-30 11:00:00','Jl. Contoh No. 10, Surakarta',NULL,'completed',150000,NULL,'2026-12-26 07:44:28','2026-12-26 07:44:28',1,'Perlu dicek di rumah',150000),
(25,'RW-H5CWVAMS',2,8,22,'2026-11-29 09:00:00','2026-11-29 12:00:00','Jl. Contoh No. 10, Surakarta',NULL,'completed',275000,NULL,'2026-12-26 07:44:28','2026-12-26 07:44:28',1,'Perlu dicek di rumah',275000),
(26,'RW-S0XQLTJ7',3,8,21,'2026-11-28 09:00:00','2026-11-28 11:00:00','Jl. Contoh No. 10, Surakarta',NULL,'completed',150000,NULL,'2026-12-26 07:44:28','2026-12-26 07:44:28',1,'Perlu dicek di rumah',150000),
(27,'RW-QNMBM19Z',4,8,22,'2026-11-27 09:00:00','2026-11-27 12:00:00','Jl. Contoh No. 10, Surakarta',NULL,'completed',275000,NULL,'2026-12-26 07:44:28','2026-12-26 07:44:28',1,'Perlu dicek di rumah',275000),
(28,'RW-0JO53WBZ',5,8,21,'2026-11-26 09:00:00','2026-11-26 11:00:00','Jl. Contoh No. 10, Surakarta',NULL,'completed',150000,NULL,'2026-12-26 07:44:28','2026-12-26 07:44:28',1,'Perlu dicek di rumah',150000),
(29,'RW-SWGVWVLC',6,9,23,'2026-11-25 09:00:00','2026-11-25 09:30:00','Jl. Contoh No. 10, Surakarta',NULL,'completed',35000,NULL,'2026-12-26 07:44:28','2026-12-26 07:44:28',1,'Perlu dicek di rumah',35000),
(30,'RW-LQKKBJND',7,9,24,'2026-11-24 09:00:00','2026-11-24 10:00:00','Jl. Contoh No. 10, Surakarta',NULL,'completed',100000,NULL,'2026-12-26 07:44:28','2026-12-26 07:44:28',1,'Perlu dicek di rumah',100000),
(31,'RW-VOFYTDDF',8,10,25,'2026-11-23 09:00:00','2026-11-23 10:00:00','Jl. Contoh No. 10, Surakarta',NULL,'completed',85000,NULL,'2026-12-26 07:44:29','2026-12-26 07:44:29',1,'Perlu dicek di rumah',85000),
(32,'RW-1P6ZVBIB',9,10,26,'2026-11-22 09:00:00','2026-11-22 09:30:00','Jl. Contoh No. 10, Surakarta',NULL,'completed',40000,NULL,'2026-12-26 07:44:29','2026-12-26 07:44:29',1,'Perlu dicek di rumah',40000),
(33,'RW-QXZ8L6ZA',2,10,25,'2026-11-21 09:00:00','2026-11-21 10:00:00','Jl. Contoh No. 10, Surakarta',NULL,'completed',85000,NULL,'2026-12-26 07:44:29','2026-12-26 07:44:29',1,'Perlu dicek di rumah',85000),
(34,'RW-L5PTWFJ5',3,11,27,'2026-11-20 09:00:00','2026-11-20 23:59:00','Jl. Contoh No. 10, Surakarta',NULL,'completed',250000,NULL,'2026-12-26 07:44:29','2026-12-26 07:44:29',1,NULL,250000),
(35,'RW-AOU7XJ5L',4,11,28,'2026-11-19 09:00:00','2026-11-19 23:59:00','Jl. Contoh No. 10, Surakarta',NULL,'completed',400000,NULL,'2026-12-26 07:44:29','2026-12-26 07:44:29',1,NULL,400000),
(36,'RW-VMBAZJH1',5,11,27,'2026-11-18 09:00:00','2026-11-18 23:59:00','Jl. Contoh No. 10, Surakarta',NULL,'completed',250000,NULL,'2026-12-26 07:44:29','2026-12-26 07:44:29',1,NULL,250000),
(37,'RW-MIUPNUSF',6,11,28,'2026-11-17 09:00:00','2026-11-17 23:59:00','Jl. Contoh No. 10, Surakarta',NULL,'completed',400000,NULL,'2026-12-26 07:44:29','2026-12-26 07:44:29',1,NULL,400000),
(38,'RW-B1AYBHMM',7,12,29,'2026-11-16 09:00:00','2026-11-16 23:59:00','Jl. Contoh No. 10, Surakarta',NULL,'completed',125000,NULL,'2026-12-26 07:44:29','2026-12-26 07:44:29',1,NULL,125000),
(39,'RW-C3G7GEAI',8,12,30,'2026-11-15 09:00:00','2026-11-15 23:59:00','Jl. Contoh No. 10, Surakarta',NULL,'completed',150000,NULL,'2026-12-26 07:44:29','2026-12-26 07:44:29',1,NULL,150000),
(40,'RW-JZHXH345',9,12,29,'2026-11-14 09:00:00','2026-11-14 23:59:00','Jl. Contoh No. 10, Surakarta',NULL,'completed',125000,NULL,'2026-12-26 07:44:29','2026-12-26 07:44:29',1,NULL,125000),
(41,'RW-CR7RJH66',2,12,30,'2026-11-13 09:00:00','2026-11-13 23:59:00','Jl. Contoh No. 10, Surakarta',NULL,'completed',150000,NULL,'2026-12-26 07:44:29','2026-12-26 07:44:29',1,NULL,150000),
(42,'RW-YGYQARIN',3,12,29,'2026-11-12 09:00:00','2026-11-12 23:59:00','Jl. Contoh No. 10, Surakarta',NULL,'completed',125000,NULL,'2026-12-26 07:44:29','2026-12-26 07:44:29',1,NULL,125000),
(43,'RW-XWROFJEQ',4,13,31,'2026-11-11 09:00:00','2026-11-11 23:59:00','Jl. Contoh No. 10, Surakarta',NULL,'completed',600000,NULL,'2026-12-26 07:44:29','2026-12-26 07:44:29',1,NULL,600000),
(44,'RW-JZHHTF40',5,13,32,'2026-11-10 09:00:00','2026-11-10 23:59:00','Jl. Contoh No. 10, Surakarta',NULL,'completed',75000,NULL,'2026-12-26 07:44:29','2026-12-26 07:44:29',1,NULL,75000),
(45,'RW-L6XMOZ3D',6,14,33,'2026-11-09 09:00:00','2026-11-09 10:00:00','Jl. Contoh No. 10, Surakarta',NULL,'completed',60000,NULL,'2026-12-26 07:44:29','2026-12-26 07:44:29',1,NULL,60000),
(46,'RW-AY9KLPZ9',7,14,34,'2026-12-23 09:00:00','2026-12-23 10:00:00','Jl. Contoh No. 10, Surakarta',NULL,'completed',80000,NULL,'2026-12-26 07:44:29','2026-12-26 07:44:29',1,NULL,80000),
(47,'RW-HQXATNWR',8,14,33,'2026-12-22 09:00:00','2026-12-22 10:00:00','Jl. Contoh No. 10, Surakarta',NULL,'completed',60000,NULL,'2026-12-26 07:44:29','2026-12-26 07:44:29',1,NULL,60000),
(48,'RW-XKM5VEXY',9,15,35,'2026-12-21 09:00:00','2026-12-21 10:00:00','Jl. Contoh No. 10, Surakarta',NULL,'completed',50000,NULL,'2026-12-26 07:44:30','2026-12-26 07:44:30',1,NULL,50000),
(49,'RW-YSXESMIB',2,15,36,'2026-12-20 09:00:00','2026-12-20 10:00:00','Jl. Contoh No. 10, Surakarta',NULL,'completed',65000,NULL,'2026-12-26 07:44:30','2026-12-26 07:44:30',1,NULL,65000),
(50,'RW-5K0AR3HY',3,15,35,'2026-12-19 09:00:00','2026-12-19 10:00:00','Jl. Contoh No. 10, Surakarta',NULL,'completed',50000,NULL,'2026-12-26 07:44:30','2026-12-26 07:44:30',1,NULL,50000),
(51,'RW-INYZS7A0',4,15,36,'2026-12-18 09:00:00','2026-12-18 10:00:00','Jl. Contoh No. 10, Surakarta',NULL,'completed',65000,NULL,'2026-12-26 07:44:30','2026-12-26 07:44:30',1,NULL,65000),
(52,'RW-2LL4M5JS',5,16,37,'2026-12-17 09:00:00','2026-12-17 10:00:00','Jl. Contoh No. 10, Surakarta',NULL,'completed',35000,NULL,'2026-12-26 07:44:30','2026-12-26 07:44:30',1,NULL,35000),
(53,'RW-4TDJG0DI',6,16,38,'2026-12-16 09:00:00','2026-12-16 10:00:00','Jl. Contoh No. 10, Surakarta',NULL,'completed',30000,NULL,'2026-12-26 07:44:30','2026-12-26 07:44:30',1,NULL,30000),
(54,'RW-MBPJN1HU',7,16,37,'2026-12-15 09:00:00','2026-12-15 10:00:00','Jl. Contoh No. 10, Surakarta',NULL,'completed',35000,NULL,'2026-12-26 07:44:30','2026-12-26 07:44:30',1,NULL,35000),
(55,'RW-2F5DLUAM',8,16,38,'2026-12-14 09:00:00','2026-12-14 10:00:00','Jl. Contoh No. 10, Surakarta',NULL,'completed',30000,NULL,'2026-12-26 07:44:30','2026-12-26 07:44:30',1,NULL,30000),
(56,'RW-EB9GFKWZ',9,16,37,'2026-12-13 09:00:00','2026-12-13 10:00:00','Jl. Contoh No. 10, Surakarta',NULL,'completed',35000,NULL,'2026-12-26 07:44:30','2026-12-26 07:44:30',1,NULL,35000),
(57,'RW-TZ0MDYZZ',2,1,1,'2026-12-28 09:00:00','2026-12-28 10:00:00','Jl. Contoh No. 10, Surakarta',NULL,'pending',NULL,NULL,'2026-12-26 07:44:30','2026-12-26 07:44:30',1,'Perlu dicek di rumah',75000),
(58,'RW-PBFRTMDS',2,1,2,'2026-12-29 09:00:00','2026-12-29 10:30:00','Jl. Contoh No. 10, Surakarta',NULL,'accepted',NULL,NULL,'2026-12-26 07:44:30','2026-12-26 07:44:30',1,'Perlu dicek di rumah',200000),
(59,'RW-8TLAGP1K',2,1,3,'2026-12-30 09:00:00','2026-12-30 11:00:00','Jl. Contoh No. 10, Surakarta',NULL,'estimated',290000,NULL,'2026-12-26 07:44:30','2026-12-26 07:44:30',1,'Perlu dicek di rumah',275000),
(60,'RW-U9NMSDWI',2,1,1,'2026-12-31 09:00:00','2026-12-31 10:00:00','Jl. Contoh No. 10, Surakarta',NULL,'approved',90000,NULL,'2026-12-26 07:44:30','2026-12-26 07:44:30',1,'Perlu dicek di rumah',75000);
/*!40000 ALTER TABLE `bookings` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `businesses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `businesses` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `city_id` bigint(20) unsigned NOT NULL,
  `district` varchar(40) DEFAULT NULL,
  `category_id` bigint(20) unsigned NOT NULL,
  `name` varchar(100) NOT NULL,
  `slug` varchar(140) NOT NULL,
  `description` text NOT NULL,
  `address` varchar(255) NOT NULL,
  `latitude` decimal(10,7) NOT NULL,
  `longitude` decimal(10,7) NOT NULL,
  `whatsapp` varchar(20) NOT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `open_time` time NOT NULL,
  `close_time` time NOT NULL,
  `open_days` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`open_days`)),
  `status` enum('pending','approved','rejected','suspended') NOT NULL DEFAULT 'pending',
  `is_demo` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `businesses_user_id_unique` (`user_id`),
  UNIQUE KEY `businesses_slug_unique` (`slug`),
  KEY `businesses_city_id_foreign` (`city_id`),
  KEY `businesses_category_id_foreign` (`category_id`),
  KEY `businesses_status_index` (`status`),
  KEY `businesses_district_index` (`district`),
  CONSTRAINT `businesses_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`),
  CONSTRAINT `businesses_city_id_foreign` FOREIGN KEY (`city_id`) REFERENCES `cities` (`id`),
  CONSTRAINT `businesses_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `businesses` WRITE;
/*!40000 ALTER TABLE `businesses` DISABLE KEYS */;
INSERT INTO `businesses` VALUES
(1,10,1,'Laweyan',1,'Sejuk Laweyan','sejuk-laweyan','Melayani kebutuhan Servis AC untuk rumah, kos, dan kantor kecil di Laweyan dan sekitarnya. Estimasi diberikan sebelum pekerjaan dimulai.','Jl. Dr. Radjiman, Laweyan, Surakarta',-7.5705000,110.7962000,'6281200000000',NULL,'07:30:00','19:00:00','[1,2,3,4,5,6,7]','approved',1,'2026-12-26 07:44:26','2026-12-26 07:44:26'),
(2,11,1,'Banjarsari',2,'Resik Banjarsari','resik-banjarsari','Melayani kebutuhan Kebersihan untuk rumah, kos, dan kantor kecil di Banjarsari dan sekitarnya. Estimasi diberikan sebelum pekerjaan dimulai.','Jl. Adi Sucipto, Manahan, Surakarta',-7.5523000,110.7993000,'6281200000000',NULL,'08:00:00','17:00:00','[1,2,3,4,5,6]','approved',1,'2026-12-26 07:44:27','2026-12-26 07:44:27'),
(3,12,1,'Jebres',3,'Terang Jebres','terang-jebres','Melayani kebutuhan Kelistrikan untuk rumah, kos, dan kantor kecil di Jebres dan sekitarnya. Estimasi diberikan sebelum pekerjaan dimulai.','Jl. Ir. Sutami, Jebres, Surakarta',-7.5578000,110.8532000,'6281200000000',NULL,'08:00:00','19:00:00','[1,2,3,4,5,6]','approved',1,'2026-12-26 07:44:27','2026-12-26 07:44:27'),
(4,13,1,'Serengan',4,'Alir Serengan','alir-serengan','Melayani kebutuhan Tukang Pipa untuk rumah, kos, dan kantor kecil di Serengan dan sekitarnya. Estimasi diberikan sebelum pekerjaan dimulai.','Jl. Veteran, Serengan, Surakarta',-7.5797000,110.8178000,'6281200000000',NULL,'07:30:00','17:00:00','[1,2,3,4,5,6]','approved',1,'2026-12-26 07:44:27','2026-12-26 07:44:27'),
(5,14,1,'Pasar Kliwon',5,'Griya Kliwon','griya-kliwon','Melayani kebutuhan Perbaikan Rumah untuk rumah, kos, dan kantor kecil di Pasar Kliwon dan sekitarnya. Estimasi diberikan sebelum pekerjaan dimulai.','Jl. Kapten Mulyadi, Pasar Kliwon, Surakarta',-7.5768000,110.8321000,'6281200000000',NULL,'08:00:00','19:00:00','[1,2,3,4,5,6,7]','approved',1,'2026-12-26 07:44:27','2026-12-26 07:44:27'),
(6,15,1,'Banjarsari',6,'Pintar Manahan','pintar-manahan','Melayani kebutuhan Service Elektronik untuk rumah, kos, dan kantor kecil di Banjarsari dan sekitarnya. Estimasi diberikan sebelum pekerjaan dimulai.','Jl. MT Haryono, Manahan, Surakarta',-7.5551000,110.8089000,'6281200000000',NULL,'08:00:00','17:00:00','[1,2,3,4,5,6]','approved',1,'2026-12-26 07:44:28','2026-12-26 07:44:28'),
(7,16,1,'Jebres',7,'Lega Mojosongo','lega-mojosongo','Melayani kebutuhan Sedot WC untuk rumah, kos, dan kantor kecil di Jebres dan sekitarnya. Estimasi diberikan sebelum pekerjaan dimulai.','Jl. Brigjen Katamso, Mojosongo, Surakarta',-7.5447000,110.8411000,'6281200000000',NULL,'07:30:00','19:00:00','[1,2,3,4,5,6]','approved',1,'2026-12-26 07:44:28','2026-12-26 07:44:28'),
(8,17,1,'Laweyan',8,'Besi Jaya Sondakan','besi-jaya-sondakan','Melayani kebutuhan Tukang Las untuk rumah, kos, dan kantor kecil di Laweyan dan sekitarnya. Estimasi diberikan sebelum pekerjaan dimulai.','Jl. KH Agus Salim, Sondakan, Surakarta',-7.5678000,110.7911000,'6281200000000',NULL,'08:00:00','17:00:00','[1,2,3,4,5,6]','approved',1,'2026-12-26 07:44:28','2026-12-26 07:44:28'),
(9,18,1,'Laweyan',9,'Kunci Kilat Purwosari','kunci-kilat-purwosari','Melayani kebutuhan Duplikat Kunci untuk rumah, kos, dan kantor kecil di Laweyan dan sekitarnya. Estimasi diberikan sebelum pekerjaan dimulai.','Jl. Slamet Riyadi, Purwosari, Surakarta',-7.5631000,110.7971000,'6281200000000',NULL,'08:00:00','19:00:00','[1,2,3,4,5,6,7]','approved',1,'2026-12-26 07:44:28','2026-12-26 07:44:28'),
(10,19,1,'Jebres',10,'Jahit Rapi Kepatihan','jahit-rapi-kepatihan','Melayani kebutuhan Penjahit untuk rumah, kos, dan kantor kecil di Jebres dan sekitarnya. Estimasi diberikan sebelum pekerjaan dimulai.','Jl. Urip Sumoharjo, Kepatihan, Surakarta',-7.5638000,110.8322000,'6281200000000',NULL,'07:30:00','17:00:00','[1,2,3,4,5,6]','approved',1,'2026-12-26 07:44:29','2026-12-26 07:44:29'),
(11,20,1,'Banjarsari',11,'Daya Nusukan','daya-nusukan','Melayani kebutuhan Sewa Genset untuk rumah, kos, dan kantor kecil di Banjarsari dan sekitarnya. Estimasi diberikan sebelum pekerjaan dimulai.','Jl. Kapten Piere Tendean, Nusukan, Surakarta',-7.5456000,110.8218000,'6281200000000',NULL,'08:00:00','19:00:00','[1,2,3,4,5,6]','approved',1,'2026-12-26 07:44:29','2026-12-26 07:44:29'),
(12,21,1,'Laweyan',12,'Bidik Sriwedari','bidik-sriwedari','Melayani kebutuhan Sewa Kamera untuk rumah, kos, dan kantor kecil di Laweyan dan sekitarnya. Estimasi diberikan sebelum pekerjaan dimulai.','Jl. Bhayangkara, Sriwedari, Surakarta',-7.5712000,110.8092000,'6281200000000',NULL,'08:00:00','17:00:00','[1,2,3,4,5,6]','approved',1,'2026-12-26 07:44:29','2026-12-26 07:44:29'),
(13,22,1,'Serengan',13,'Gema Gading','gema-gading','Melayani kebutuhan Sound System untuk rumah, kos, dan kantor kecil di Serengan dan sekitarnya. Estimasi diberikan sebelum pekerjaan dimulai.','Jl. Yos Sudarso, Gading, Surakarta',-7.5812000,110.8232000,'6281200000000',NULL,'07:30:00','19:00:00','[1,2,3,4,5,6,7]','approved',1,'2026-12-26 07:44:29','2026-12-26 07:44:29'),
(14,23,1,'Laweyan',14,'Ruang Belajar Kerten','ruang-belajar-kerten','Melayani kebutuhan Les Privat untuk rumah, kos, dan kantor kecil di Laweyan dan sekitarnya. Estimasi diberikan sebelum pekerjaan dimulai.','Jl. Ahmad Yani, Kerten, Surakarta',-7.5561000,110.7889000,'6281200000000',NULL,'08:00:00','17:00:00','[1,2,3,4,5,6]','approved',1,'2026-12-26 07:44:29','2026-12-26 07:44:29'),
(15,24,1,'Pasar Kliwon',15,'Teman Sepuh Baluwarti','teman-sepuh-baluwarti','Melayani kebutuhan Pendamping Lansia untuk rumah, kos, dan kantor kecil di Pasar Kliwon dan sekitarnya. Estimasi diberikan sebelum pekerjaan dimulai.','Kawasan Baluwarti, Surakarta',-7.5779000,110.8282000,'6281200000000',NULL,'08:00:00','19:00:00','[1,2,3,4,5,6]','approved',1,'2026-12-26 07:44:30','2026-12-26 07:44:30'),
(16,25,1,'Jebres',16,'Sahabat Satwa Gandekan','sahabat-satwa-gandekan','Melayani kebutuhan Pet Sitter untuk rumah, kos, dan kantor kecil di Jebres dan sekitarnya. Estimasi diberikan sebelum pekerjaan dimulai.','Jl. RE Martadinata, Gandekan, Surakarta',-7.5719000,110.8369000,'6281200000000',NULL,'07:30:00','17:00:00','[1,2,3,4,5,6]','approved',1,'2026-12-26 07:44:30','2026-12-26 07:44:30');
/*!40000 ALTER TABLE `businesses` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `categories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(60) NOT NULL,
  `slug` varchar(80) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `booking_type` varchar(10) NOT NULL DEFAULT 'visit',
  PRIMARY KEY (`id`),
  UNIQUE KEY `categories_name_unique` (`name`),
  UNIQUE KEY `categories_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES
(1,'Servis AC','servis-ac','2026-12-26 07:44:24','2026-12-26 07:44:24','visit'),
(2,'Kebersihan','kebersihan','2026-12-26 07:44:24','2026-12-26 07:44:24','visit'),
(3,'Kelistrikan','kelistrikan','2026-12-26 07:44:24','2026-12-26 07:44:24','visit'),
(4,'Tukang Pipa','tukang-pipa','2026-12-26 07:44:24','2026-12-26 07:44:24','visit'),
(5,'Perbaikan Rumah','perbaikan-rumah','2026-12-26 07:44:24','2026-12-26 07:44:24','visit'),
(6,'Service Elektronik','service-elektronik','2026-12-26 07:44:24','2026-12-26 07:44:24','visit'),
(7,'Sedot WC','sedot-wc','2026-12-26 07:44:24','2026-12-26 07:44:24','visit'),
(8,'Tukang Las','tukang-las','2026-12-26 07:44:24','2026-12-26 07:44:24','visit'),
(9,'Duplikat Kunci','duplikat-kunci','2026-12-26 07:44:24','2026-12-26 07:44:24','visit'),
(10,'Penjahit','penjahit','2026-12-26 07:44:24','2026-12-26 07:44:24','visit'),
(11,'Sewa Genset','sewa-genset','2026-12-26 07:44:24','2026-12-26 07:44:24','rental'),
(12,'Sewa Kamera','sewa-kamera','2026-12-26 07:44:24','2026-12-26 07:44:24','rental'),
(13,'Sound System','sound-system','2026-12-26 07:44:24','2026-12-26 07:44:24','rental'),
(14,'Les Privat','les-privat','2026-12-26 07:44:24','2026-12-26 07:44:24','session'),
(15,'Pendamping Lansia','pendamping-lansia','2026-12-26 07:44:24','2026-12-26 07:44:24','session'),
(16,'Pet Sitter','pet-sitter','2026-12-26 07:44:24','2026-12-26 07:44:24','session');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `cities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cities` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(60) NOT NULL,
  `slug` varchar(80) NOT NULL,
  `latitude` decimal(10,7) NOT NULL,
  `longitude` decimal(10,7) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `cities_name_unique` (`name`),
  UNIQUE KEY `cities_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `cities` WRITE;
/*!40000 ALTER TABLE `cities` DISABLE KEYS */;
INSERT INTO `cities` VALUES
(1,'Surakarta','surakarta',-7.5666000,110.8167000,'2026-12-26 07:44:24','2026-12-26 07:44:24');
/*!40000 ALTER TABLE `cities` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `messages` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `business_id` bigint(20) unsigned NOT NULL,
  `customer_id` bigint(20) unsigned NOT NULL,
  `sender_id` bigint(20) unsigned NOT NULL,
  `body` varchar(1000) NOT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `messages_customer_id_foreign` (`customer_id`),
  KEY `messages_sender_id_foreign` (`sender_id`),
  KEY `messages_business_id_customer_id_index` (`business_id`,`customer_id`),
  CONSTRAINT `messages_business_id_foreign` FOREIGN KEY (`business_id`) REFERENCES `businesses` (`id`) ON DELETE CASCADE,
  CONSTRAINT `messages_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `messages_sender_id_foreign` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `messages` WRITE;
/*!40000 ALTER TABLE `messages` DISABLE KEYS */;
/*!40000 ALTER TABLE `messages` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES
(1,'2026_12_23_000000_create_rawat_tables',1),
(2,'2026_12_24_000000_add_district_to_businesses',1),
(3,'2026_12_24_100000_add_booking_types',1),
(4,'2026_12_25_000000_allow_half_star_rating',1),
(5,'2026_12_26_000000_add_chat_and_likes',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `reports`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `reports` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `business_id` bigint(20) unsigned NOT NULL,
  `reason` varchar(500) NOT NULL,
  `status` varchar(10) NOT NULL DEFAULT 'open',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `reports_business_id_foreign` (`business_id`),
  CONSTRAINT `reports_business_id_foreign` FOREIGN KEY (`business_id`) REFERENCES `businesses` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `reports` WRITE;
/*!40000 ALTER TABLE `reports` DISABLE KEYS */;
/*!40000 ALTER TABLE `reports` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `reviews`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `reviews` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `booking_id` bigint(20) unsigned NOT NULL,
  `business_id` bigint(20) unsigned NOT NULL,
  `name` varchar(60) NOT NULL,
  `rating` decimal(2,1) NOT NULL,
  `comment` varchar(600) NOT NULL,
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `ip_hash` varchar(64) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `likes` int(10) unsigned NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `reviews_booking_id_unique` (`booking_id`),
  KEY `reviews_business_id_foreign` (`business_id`),
  CONSTRAINT `reviews_booking_id_foreign` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE,
  CONSTRAINT `reviews_business_id_foreign` FOREIGN KEY (`business_id`) REFERENCES `businesses` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=57 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `reviews` WRITE;
/*!40000 ALTER TABLE `reviews` DISABLE KEYS */;
INSERT INTO `reviews` VALUES
(1,1,1,'Ratna Wulandari',5.0,'Datang sesuai jadwal dan hasil kerjanya rapi. Estimasi jelas sejak awal.','approved','contoh','2026-12-26 07:44:26','2026-12-26 07:44:26',0),
(2,2,1,'Bagus Prasetyo',4.5,'Hasilnya bagus. Saran: kabari kalau teknisi sudah di jalan.','approved','contoh','2026-12-26 07:44:26','2026-12-26 07:44:26',0),
(3,3,2,'Dewi Anggraini',4.0,'Cukup puas, tetapi datangnya agak telat. Semoga jadwalnya lebih tepat.','approved','contoh','2026-12-26 07:44:27','2026-12-26 07:44:27',0),
(4,4,2,'Hendra Saputra',5.0,'Ramah dan sabar menjelaskan. Akan pesan lagi.','approved','contoh','2026-12-26 07:44:27','2026-12-26 07:44:27',0),
(5,5,2,'Sri Lestari',4.5,'Pengerjaan teliti. Saran: rincian biaya dibuat lebih detail.','approved','contoh','2026-12-26 07:44:27','2026-12-26 07:44:27',0),
(6,6,3,'Fajar Nugroho',4.0,'Masalah beres. Area kerja sebaiknya dibersihkan lebih rapi setelahnya.','approved','contoh','2026-12-26 07:44:27','2026-12-26 07:44:27',0),
(7,7,3,'Maya Puspita',5.0,'Datang sesuai jadwal dan hasil kerjanya rapi. Estimasi jelas sejak awal.','approved','contoh','2026-12-26 07:44:27','2026-12-26 07:44:27',0),
(8,8,3,'Agus Santoso',4.5,'Hasilnya bagus. Saran: kabari kalau teknisi sudah di jalan.','approved','contoh','2026-12-26 07:44:27','2026-12-26 07:44:27',0),
(9,9,3,'Ratna Wulandari',4.0,'Cukup puas, tetapi datangnya agak telat. Semoga jadwalnya lebih tepat.','approved','contoh','2026-12-26 07:44:27','2026-12-26 07:44:27',0),
(10,10,4,'Bagus Prasetyo',5.0,'Ramah dan sabar menjelaskan. Akan pesan lagi.','approved','contoh','2026-12-26 07:44:27','2026-12-26 07:44:27',0),
(11,11,4,'Dewi Anggraini',4.5,'Pengerjaan teliti. Saran: rincian biaya dibuat lebih detail.','approved','contoh','2026-12-26 07:44:27','2026-12-26 07:44:27',0),
(12,12,4,'Hendra Saputra',4.0,'Masalah beres. Area kerja sebaiknya dibersihkan lebih rapi setelahnya.','approved','contoh','2026-12-26 07:44:27','2026-12-26 07:44:27',0),
(13,13,4,'Sri Lestari',5.0,'Datang sesuai jadwal dan hasil kerjanya rapi. Estimasi jelas sejak awal.','approved','contoh','2026-12-26 07:44:27','2026-12-26 07:44:27',0),
(14,14,4,'Fajar Nugroho',4.5,'Hasilnya bagus. Saran: kabari kalau teknisi sudah di jalan.','approved','contoh','2026-12-26 07:44:27','2026-12-26 07:44:27',0),
(15,15,5,'Maya Puspita',4.0,'Cukup puas, tetapi datangnya agak telat. Semoga jadwalnya lebih tepat.','approved','contoh','2026-12-26 07:44:27','2026-12-26 07:44:27',0),
(16,16,5,'Agus Santoso',5.0,'Ramah dan sabar menjelaskan. Akan pesan lagi.','approved','contoh','2026-12-26 07:44:27','2026-12-26 07:44:27',0),
(17,17,6,'Ratna Wulandari',4.5,'Pengerjaan teliti. Saran: rincian biaya dibuat lebih detail.','approved','contoh','2026-12-26 07:44:28','2026-12-26 07:44:28',0),
(18,18,6,'Bagus Prasetyo',4.0,'Masalah beres. Area kerja sebaiknya dibersihkan lebih rapi setelahnya.','approved','contoh','2026-12-26 07:44:28','2026-12-26 07:44:28',0),
(19,19,6,'Dewi Anggraini',5.0,'Datang sesuai jadwal dan hasil kerjanya rapi. Estimasi jelas sejak awal.','approved','contoh','2026-12-26 07:44:28','2026-12-26 07:44:28',0),
(20,20,7,'Hendra Saputra',4.5,'Hasilnya bagus. Saran: kabari kalau teknisi sudah di jalan.','approved','contoh','2026-12-26 07:44:28','2026-12-26 07:44:28',0),
(21,21,7,'Sri Lestari',4.0,'Cukup puas, tetapi datangnya agak telat. Semoga jadwalnya lebih tepat.','approved','contoh','2026-12-26 07:44:28','2026-12-26 07:44:28',0),
(22,22,7,'Fajar Nugroho',5.0,'Ramah dan sabar menjelaskan. Akan pesan lagi.','approved','contoh','2026-12-26 07:44:28','2026-12-26 07:44:28',0),
(23,23,7,'Maya Puspita',4.5,'Pengerjaan teliti. Saran: rincian biaya dibuat lebih detail.','approved','contoh','2026-12-26 07:44:28','2026-12-26 07:44:28',0),
(24,24,8,'Agus Santoso',4.0,'Masalah beres. Area kerja sebaiknya dibersihkan lebih rapi setelahnya.','approved','contoh','2026-12-26 07:44:28','2026-12-26 07:44:28',0),
(25,25,8,'Ratna Wulandari',5.0,'Datang sesuai jadwal dan hasil kerjanya rapi. Estimasi jelas sejak awal.','approved','contoh','2026-12-26 07:44:28','2026-12-26 07:44:28',0),
(26,26,8,'Bagus Prasetyo',4.5,'Hasilnya bagus. Saran: kabari kalau teknisi sudah di jalan.','approved','contoh','2026-12-26 07:44:28','2026-12-26 07:44:28',0),
(27,27,8,'Dewi Anggraini',4.0,'Cukup puas, tetapi datangnya agak telat. Semoga jadwalnya lebih tepat.','approved','contoh','2026-12-26 07:44:28','2026-12-26 07:44:28',0),
(28,28,8,'Hendra Saputra',5.0,'Ramah dan sabar menjelaskan. Akan pesan lagi.','approved','contoh','2026-12-26 07:44:28','2026-12-26 07:44:28',0),
(29,29,9,'Sri Lestari',4.5,'Pengerjaan teliti. Saran: rincian biaya dibuat lebih detail.','approved','contoh','2026-12-26 07:44:28','2026-12-26 07:44:28',0),
(30,30,9,'Fajar Nugroho',4.0,'Masalah beres. Area kerja sebaiknya dibersihkan lebih rapi setelahnya.','approved','contoh','2026-12-26 07:44:28','2026-12-26 07:44:28',0),
(31,31,10,'Maya Puspita',5.0,'Datang sesuai jadwal dan hasil kerjanya rapi. Estimasi jelas sejak awal.','approved','contoh','2026-12-26 07:44:29','2026-12-26 07:44:29',0),
(32,32,10,'Agus Santoso',4.5,'Hasilnya bagus. Saran: kabari kalau teknisi sudah di jalan.','approved','contoh','2026-12-26 07:44:29','2026-12-26 07:44:29',0),
(33,33,10,'Ratna Wulandari',4.0,'Cukup puas, tetapi datangnya agak telat. Semoga jadwalnya lebih tepat.','approved','contoh','2026-12-26 07:44:29','2026-12-26 07:44:29',0),
(34,34,11,'Bagus Prasetyo',5.0,'Ramah dan sabar menjelaskan. Akan pesan lagi.','approved','contoh','2026-12-26 07:44:29','2026-12-26 07:44:29',0),
(35,35,11,'Dewi Anggraini',4.5,'Pengerjaan teliti. Saran: rincian biaya dibuat lebih detail.','approved','contoh','2026-12-26 07:44:29','2026-12-26 07:44:29',0),
(36,36,11,'Hendra Saputra',4.0,'Masalah beres. Area kerja sebaiknya dibersihkan lebih rapi setelahnya.','approved','contoh','2026-12-26 07:44:29','2026-12-26 07:44:29',0),
(37,37,11,'Sri Lestari',5.0,'Datang sesuai jadwal dan hasil kerjanya rapi. Estimasi jelas sejak awal.','approved','contoh','2026-12-26 07:44:29','2026-12-26 07:44:29',0),
(38,38,12,'Fajar Nugroho',4.5,'Hasilnya bagus. Saran: kabari kalau teknisi sudah di jalan.','approved','contoh','2026-12-26 07:44:29','2026-12-26 07:44:29',0),
(39,39,12,'Maya Puspita',4.0,'Cukup puas, tetapi datangnya agak telat. Semoga jadwalnya lebih tepat.','approved','contoh','2026-12-26 07:44:29','2026-12-26 07:44:29',0),
(40,40,12,'Agus Santoso',5.0,'Ramah dan sabar menjelaskan. Akan pesan lagi.','approved','contoh','2026-12-26 07:44:29','2026-12-26 07:44:29',0),
(41,41,12,'Ratna Wulandari',4.5,'Pengerjaan teliti. Saran: rincian biaya dibuat lebih detail.','approved','contoh','2026-12-26 07:44:29','2026-12-26 07:44:29',0),
(42,42,12,'Bagus Prasetyo',4.0,'Masalah beres. Area kerja sebaiknya dibersihkan lebih rapi setelahnya.','approved','contoh','2026-12-26 07:44:29','2026-12-26 07:44:29',0),
(43,43,13,'Dewi Anggraini',5.0,'Datang sesuai jadwal dan hasil kerjanya rapi. Estimasi jelas sejak awal.','approved','contoh','2026-12-26 07:44:29','2026-12-26 07:44:29',0),
(44,44,13,'Hendra Saputra',4.5,'Hasilnya bagus. Saran: kabari kalau teknisi sudah di jalan.','approved','contoh','2026-12-26 07:44:29','2026-12-26 07:44:29',0),
(45,45,14,'Sri Lestari',4.0,'Cukup puas, tetapi datangnya agak telat. Semoga jadwalnya lebih tepat.','approved','contoh','2026-12-26 07:44:29','2026-12-26 07:44:29',0),
(46,46,14,'Fajar Nugroho',5.0,'Ramah dan sabar menjelaskan. Akan pesan lagi.','approved','contoh','2026-12-26 07:44:29','2026-12-26 07:44:29',0),
(47,47,14,'Maya Puspita',4.5,'Pengerjaan teliti. Saran: rincian biaya dibuat lebih detail.','approved','contoh','2026-12-26 07:44:29','2026-12-26 07:44:29',0),
(48,48,15,'Agus Santoso',4.0,'Masalah beres. Area kerja sebaiknya dibersihkan lebih rapi setelahnya.','approved','contoh','2026-12-26 07:44:30','2026-12-26 07:44:30',0),
(49,49,15,'Ratna Wulandari',5.0,'Datang sesuai jadwal dan hasil kerjanya rapi. Estimasi jelas sejak awal.','approved','contoh','2026-12-26 07:44:30','2026-12-26 07:44:30',0),
(50,50,15,'Bagus Prasetyo',4.5,'Hasilnya bagus. Saran: kabari kalau teknisi sudah di jalan.','approved','contoh','2026-12-26 07:44:30','2026-12-26 07:44:30',0),
(51,51,15,'Dewi Anggraini',4.0,'Cukup puas, tetapi datangnya agak telat. Semoga jadwalnya lebih tepat.','approved','contoh','2026-12-26 07:44:30','2026-12-26 07:44:30',0),
(52,52,16,'Hendra Saputra',5.0,'Ramah dan sabar menjelaskan. Akan pesan lagi.','approved','contoh','2026-12-26 07:44:30','2026-12-26 07:44:30',0),
(53,53,16,'Sri Lestari',4.5,'Pengerjaan teliti. Saran: rincian biaya dibuat lebih detail.','approved','contoh','2026-12-26 07:44:30','2026-12-26 07:44:30',0),
(54,54,16,'Fajar Nugroho',4.0,'Masalah beres. Area kerja sebaiknya dibersihkan lebih rapi setelahnya.','approved','contoh','2026-12-26 07:44:30','2026-12-26 07:44:30',0),
(55,55,16,'Maya Puspita',5.0,'Datang sesuai jadwal dan hasil kerjanya rapi. Estimasi jelas sejak awal.','approved','contoh','2026-12-26 07:44:30','2026-12-26 07:44:30',0),
(56,56,16,'Agus Santoso',4.5,'Hasilnya bagus. Saran: kabari kalau teknisi sudah di jalan.','approved','contoh','2026-12-26 07:44:30','2026-12-26 07:44:30',0);
/*!40000 ALTER TABLE `reviews` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `services`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `services` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `business_id` bigint(20) unsigned NOT NULL,
  `category_id` bigint(20) unsigned NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` varchar(500) DEFAULT NULL,
  `price` int(10) unsigned NOT NULL,
  `duration_minutes` smallint(5) unsigned NOT NULL DEFAULT 60,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `stock` smallint(5) unsigned NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `services_business_id_foreign` (`business_id`),
  KEY `services_category_id_foreign` (`category_id`),
  CONSTRAINT `services_business_id_foreign` FOREIGN KEY (`business_id`) REFERENCES `businesses` (`id`) ON DELETE CASCADE,
  CONSTRAINT `services_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=39 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `services` WRITE;
/*!40000 ALTER TABLE `services` DISABLE KEYS */;
INSERT INTO `services` VALUES
(1,1,1,'Cuci AC split',NULL,75000,60,1,'2026-12-26 07:44:26','2026-12-26 07:44:26',1),
(2,1,1,'Isi freon',NULL,200000,90,1,'2026-12-26 07:44:26','2026-12-26 07:44:26',1),
(3,1,1,'Bongkar pasang AC',NULL,275000,120,1,'2026-12-26 07:44:26','2026-12-26 07:44:26',1),
(4,2,2,'Bersih rumah harian',NULL,120000,120,1,'2026-12-26 07:44:27','2026-12-26 07:44:27',1),
(5,2,2,'Cuci sofa',NULL,150000,90,1,'2026-12-26 07:44:27','2026-12-26 07:44:27',1),
(6,2,2,'Bersih pasca renovasi',NULL,350000,240,1,'2026-12-26 07:44:27','2026-12-26 07:44:27',1),
(7,3,3,'Cek instalasi listrik',NULL,80000,60,1,'2026-12-26 07:44:27','2026-12-26 07:44:27',1),
(8,3,3,'Pasang titik lampu',NULL,65000,60,1,'2026-12-26 07:44:27','2026-12-26 07:44:27',1),
(9,3,3,'Ganti panel MCB',NULL,180000,90,1,'2026-12-26 07:44:27','2026-12-26 07:44:27',1),
(10,4,4,'Perbaikan pipa bocor',NULL,90000,60,1,'2026-12-26 07:44:27','2026-12-26 07:44:27',1),
(11,4,4,'Kuras toren air',NULL,135000,90,1,'2026-12-26 07:44:27','2026-12-26 07:44:27',1),
(12,4,4,'Pasang pompa air',NULL,160000,90,1,'2026-12-26 07:44:27','2026-12-26 07:44:27',1),
(13,5,5,'Perbaikan atap bocor',NULL,175000,120,1,'2026-12-26 07:44:27','2026-12-26 07:44:27',1),
(14,5,5,'Pengecatan kamar',NULL,300000,240,1,'2026-12-26 07:44:27','2026-12-26 07:44:27',1),
(15,5,5,'Perbaikan pintu dan kusen',NULL,110000,90,1,'2026-12-26 07:44:27','2026-12-26 07:44:27',1),
(16,6,6,'Servis televisi',NULL,100000,60,1,'2026-12-26 07:44:28','2026-12-26 07:44:28',1),
(17,6,6,'Servis mesin cuci',NULL,120000,90,1,'2026-12-26 07:44:28','2026-12-26 07:44:28',1),
(18,6,6,'Servis kulkas',NULL,140000,90,1,'2026-12-26 07:44:28','2026-12-26 07:44:28',1),
(19,7,7,'Sedot WC rumah',NULL,250000,90,1,'2026-12-26 07:44:28','2026-12-26 07:44:28',1),
(20,7,7,'Saluran mampet',NULL,150000,60,1,'2026-12-26 07:44:28','2026-12-26 07:44:28',1),
(21,8,8,'Las pagar',NULL,150000,120,1,'2026-12-26 07:44:28','2026-12-26 07:44:28',1),
(22,8,8,'Pasang teralis',NULL,275000,180,1,'2026-12-26 07:44:28','2026-12-26 07:44:28',1),
(23,9,9,'Duplikat kunci di tempat',NULL,35000,30,1,'2026-12-26 07:44:28','2026-12-26 07:44:28',1),
(24,9,9,'Buka pintu terkunci',NULL,100000,60,1,'2026-12-26 07:44:28','2026-12-26 07:44:28',1),
(25,10,10,'Ukur dan jahit di rumah',NULL,85000,60,1,'2026-12-26 07:44:29','2026-12-26 07:44:29',1),
(26,10,10,'Permak pakaian',NULL,40000,30,1,'2026-12-26 07:44:29','2026-12-26 07:44:29',1),
(27,11,11,'Genset 3.000 watt',NULL,250000,60,1,'2026-12-26 07:44:29','2026-12-26 07:44:29',3),
(28,11,11,'Genset 5.000 watt',NULL,400000,60,1,'2026-12-26 07:44:29','2026-12-26 07:44:29',2),
(29,12,12,'Kamera DSLR + lensa kit',NULL,125000,60,1,'2026-12-26 07:44:29','2026-12-26 07:44:29',5),
(30,12,12,'Lensa tele 70-200mm',NULL,150000,60,1,'2026-12-26 07:44:29','2026-12-26 07:44:29',2),
(31,13,13,'Paket sound acara kecil',NULL,600000,60,1,'2026-12-26 07:44:29','2026-12-26 07:44:29',3),
(32,13,13,'Mic wireless',NULL,75000,60,1,'2026-12-26 07:44:29','2026-12-26 07:44:29',10),
(33,14,14,'Les SD & SMP',NULL,60000,60,1,'2026-12-26 07:44:29','2026-12-26 07:44:29',1),
(34,14,14,'Les bahasa Inggris',NULL,80000,60,1,'2026-12-26 07:44:29','2026-12-26 07:44:29',1),
(35,15,15,'Pendampingan di rumah',NULL,50000,60,1,'2026-12-26 07:44:30','2026-12-26 07:44:30',1),
(36,15,15,'Antar kontrol ke klinik',NULL,65000,60,1,'2026-12-26 07:44:30','2026-12-26 07:44:30',1),
(37,16,16,'Jaga hewan di rumah',NULL,35000,60,1,'2026-12-26 07:44:30','2026-12-26 07:44:30',1),
(38,16,16,'Ajak anjing jalan',NULL,30000,60,1,'2026-12-26 07:44:30','2026-12-26 07:44:30',1);
/*!40000 ALTER TABLE `services` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(120) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('customer','provider','admin') NOT NULL DEFAULT 'customer',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `api_token` varchar(64) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  UNIQUE KEY `users_api_token_unique` (`api_token`),
  KEY `users_role_index` (`role`)
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES
(1,'Admin RAWAT','admin@rawat.test','081200000000','$2y$12$b5Pgn5j7A0RIG99tB9X78ujpYJ1HdDlc.r4qmpHOjUAQYe78r6Fhm','admin',1,NULL,NULL,'2026-12-26 07:44:24','2026-12-26 07:44:24'),
(2,'Ratna Wulandari','customer@rawat.test','081200000000','$2y$12$Xfh8Ukv/VjI5Hp1ZeE1vPuY9kLH2F20jWsf2KbAkdMBKaizesxTKG','customer',1,NULL,NULL,'2026-12-26 07:44:25','2026-12-26 07:44:25'),
(3,'Bagus Prasetyo','bagus.prasetyo@contoh.test','081200000000','$2y$12$JBxpj7aqIPyEuKTop5/drODOdNIUI.gnI6wDo5qsbkiB6ffhwuQya','customer',1,NULL,NULL,'2026-12-26 07:44:25','2026-12-26 07:44:25'),
(4,'Dewi Anggraini','dewi.anggraini@contoh.test','081200000000','$2y$12$eia/iRglebtRjRj1U99fpOBb81UXlNOEANTWV6hG9nxAMg5SJuLKG','customer',1,NULL,NULL,'2026-12-26 07:44:25','2026-12-26 07:44:25'),
(5,'Hendra Saputra','hendra.saputra@contoh.test','081200000000','$2y$12$okEZ.03Md4CooEkLbWNhYe1ALU6rOSD6uLeeD9bDlh5a18ZxTByIK','customer',1,NULL,NULL,'2026-12-26 07:44:25','2026-12-26 07:44:25'),
(6,'Sri Lestari','sri.lestari@contoh.test','081200000000','$2y$12$7jrUKF6g1QnBqbrXOZEygeFujMQvGaSXKDJqD8IU0T7dHz0X9QSoy','customer',1,NULL,NULL,'2026-12-26 07:44:25','2026-12-26 07:44:25'),
(7,'Fajar Nugroho','fajar.nugroho@contoh.test','081200000000','$2y$12$P7ZgY5h4TCsxT9/SqkavpOUowBPXQw6df/KsN3j3Kz98EzcNnBq8G','customer',1,NULL,NULL,'2026-12-26 07:44:26','2026-12-26 07:44:26'),
(8,'Maya Puspita','maya.puspita@contoh.test','081200000000','$2y$12$5SWU7EVb.fo2bg1MwTtW2.9jkImdRJ4h7rJBL1r5mlT7WEpJHvRQq','customer',1,NULL,NULL,'2026-12-26 07:44:26','2026-12-26 07:44:26'),
(9,'Agus Santoso','agus.santoso@contoh.test','081200000000','$2y$12$wy3ngvnVsDA4V04.AvgyQO./UXt.SddXxkdLPqKQCrlbNUZRIIzoO','customer',1,NULL,NULL,'2026-12-26 07:44:26','2026-12-26 07:44:26'),
(10,'Joko Widiyanto','penyedia@rawat.test','081200000000','$2y$12$pFjm745ysH2dsyr4kd2L7.hfSjTeICf32ca4gRUMuD0xa1mC469Qi','provider',1,NULL,NULL,'2026-12-26 07:44:26','2026-12-26 07:44:26'),
(11,'Siti Rahmawati','resik.banjarsari@contoh.test','081200000000','$2y$12$ZkzReZkAhQeaACR0lTRVp./3fPFP0AlD2RLB4SaGh71LWtY16Y/3i','provider',1,NULL,NULL,'2026-12-26 07:44:27','2026-12-26 07:44:27'),
(12,'Budi Hartono','terang.jebres@contoh.test','081200000000','$2y$12$2G0YoM2GX5kEl9ui0cm.gOGZw7/WeDixFUa4A.c3cqMWtKCLCH1XW','provider',1,NULL,NULL,'2026-12-26 07:44:27','2026-12-26 07:44:27'),
(13,'Eko Susilo','alir.serengan@contoh.test','081200000000','$2y$12$hpZqySrhoys4bi.JDw1WIeV0HtUOidQxQ0yMVUCT5fpXJ4jU7Psr2','provider',1,NULL,NULL,'2026-12-26 07:44:27','2026-12-26 07:44:27'),
(14,'Ahmad Fauzi','griya.kliwon@contoh.test','081200000000','$2y$12$dw0xnzo1Qe2bVmjdOhRo4uTEnEPWAkS05YYDDtZESAy2iSUdOOhw.','provider',1,NULL,NULL,'2026-12-26 07:44:27','2026-12-26 07:44:27'),
(15,'Rina Kusuma','pintar.manahan@contoh.test','081200000000','$2y$12$rd0dvF3UPDHv.5ylzgr3DeNJkhfmL28T.H6FDD.FaSIMhPNRoWb9G','provider',1,NULL,NULL,'2026-12-26 07:44:28','2026-12-26 07:44:28'),
(16,'Dodi Firmansyah','lega.mojosongo@contoh.test','081200000000','$2y$12$uNiV5ax6domi76q3t.vwRehPBI0GLKVwSk8hAVg9rJA/kl7MtOrxO','provider',1,NULL,NULL,'2026-12-26 07:44:28','2026-12-26 07:44:28'),
(17,'Lina Marlina','besi.jaya.sondakan@contoh.test','081200000000','$2y$12$HZqjHeGD6vlvJRp/HJgL4ew05OEjjW7FYmr6epgZyFneydco8BQuy','provider',1,NULL,NULL,'2026-12-26 07:44:28','2026-12-26 07:44:28'),
(18,'Yusuf Hidayat','kunci.kilat.purwosari@contoh.test','081200000000','$2y$12$eR.Ycy480cIPfkBzOVIxnuNm.tU6nqGuQVU5afPwPg4T83jYip4.W','provider',1,NULL,NULL,'2026-12-26 07:44:28','2026-12-26 07:44:28'),
(19,'Wahyu Setiawan','jahit.rapi.kepatihan@contoh.test','081200000000','$2y$12$TM9LkunExYt1V1wjkkE7EeFGZt7Fb130hvM4UHik9RY0fPfoGaaxG','provider',1,NULL,NULL,'2026-12-26 07:44:29','2026-12-26 07:44:29'),
(20,'Slamet Riyanto','daya.nusukan@contoh.test','081200000000','$2y$12$C/uJb74vItaDQCoYKPBBJOWR4/L69xX9JQzae99vDIpMcq8VqIY8K','provider',1,NULL,NULL,'2026-12-26 07:44:29','2026-12-26 07:44:29'),
(21,'Nanik Suryani','bidik.sriwedari@contoh.test','081200000000','$2y$12$/ymbTdRKwu6pnnbDvXdd1OqKwixTu2/hQzMRdRGOa46ekVd.T1pBa','provider',1,NULL,NULL,'2026-12-26 07:44:29','2026-12-26 07:44:29'),
(22,'Andi Kurniawan','gema.gading@contoh.test','081200000000','$2y$12$SeACD.v.fLth5IZTxpp0v.Db47N2OYMbNE3JscEKm84n2YuvWuski','provider',1,NULL,NULL,'2026-12-26 07:44:29','2026-12-26 07:44:29'),
(23,'Tri Handayani','ruang.belajar.kerten@contoh.test','081200000000','$2y$12$wV9oKJWgBTgIHaGdCmyhFeGlo915oOa1IbJJkgoqn1TaavILCGsBm','provider',1,NULL,NULL,'2026-12-26 07:44:29','2026-12-26 07:44:29'),
(24,'Rudi Hermawan','teman.sepuh.baluwarti@contoh.test','081200000000','$2y$12$LSVjFksTnBcxkEsP/7G4vu3FW3Nb9QwN2AAjUXVV/SkR3j5.O/CUa','provider',1,NULL,NULL,'2026-12-26 07:44:30','2026-12-26 07:44:30'),
(25,'Imam Syafii','sahabat.satwa.gandekan@contoh.test','081200000000','$2y$12$/ciXf6ib9mCRnFXHacLG4OLxx1T1jplUN8NXKrhMi3X.T4L2cQln2','provider',1,NULL,NULL,'2026-12-26 07:44:30','2026-12-26 07:44:30');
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

