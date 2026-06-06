-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: shipping_db
-- ------------------------------------------------------
-- Server version	10.4.32-MariaDB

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

--
-- Table structure for table `carrier_services`
--

DROP TABLE IF EXISTS `carrier_services`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `carrier_services` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `carrier_id` int(11) NOT NULL,
  `service_code` varchar(50) NOT NULL,
  `service_name` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `carrier_id` (`carrier_id`),
  CONSTRAINT `carrier_services_ibfk_1` FOREIGN KEY (`carrier_id`) REFERENCES `carriers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `carrier_services`
--

LOCK TABLES `carrier_services` WRITE;
/*!40000 ALTER TABLE `carrier_services` DISABLE KEYS */;
INSERT INTO `carrier_services` VALUES (1,1,'GHN_FAST','Giao hàng nhanh'),(2,1,'GHN_STANDARD','Giao hàng tiêu chuẩn'),(3,2,'GHTK_FAST','Giao hàng tiết kiệm nhanh'),(4,3,'VNPOST_EMS','Chuyển phát nhanh EMS');
/*!40000 ALTER TABLE `carrier_services` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `carriers`
--

DROP TABLE IF EXISTS `carriers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `carriers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `code` varchar(50) NOT NULL,
  `name` varchar(255) NOT NULL,
  `status` enum('ACTIVE','INACTIVE') DEFAULT 'ACTIVE',
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `carriers`
--

LOCK TABLES `carriers` WRITE;
/*!40000 ALTER TABLE `carriers` DISABLE KEYS */;
INSERT INTO `carriers` VALUES (1,'GHN','Giao Hàng Nhanh','ACTIVE'),(2,'GHTK','Giao Hàng Tiết Kiệm','ACTIVE'),(3,'VNPOST','Vietnam Post','ACTIVE'),(4,'NMT','THANG','ACTIVE');
/*!40000 ALTER TABLE `carriers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `contacts`
--

DROP TABLE IF EXISTS `contacts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `contacts` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `contacts`
--

LOCK TABLES `contacts` WRITE;
/*!40000 ALTER TABLE `contacts` DISABLE KEYS */;
/*!40000 ALTER TABLE `contacts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `shipments`
--

DROP TABLE IF EXISTS `shipments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `shipments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `carrier_service_id` int(11) NOT NULL,
  `type` enum('DELIVERY','RETURN','EXCHANGE') NOT NULL,
  `reference_code` varchar(50) DEFAULT NULL,
  `tracking_code` varchar(100) DEFAULT NULL,
  `sender_name` varchar(255) DEFAULT NULL,
  `receiver_name` varchar(255) DEFAULT NULL,
  `status` enum('PENDING','PICKED_UP','IN_TRANSIT','DELIVERED','CANCELLED') DEFAULT 'PENDING',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `tracking_code` (`tracking_code`),
  KEY `user_id` (`user_id`),
  KEY `carrier_service_id` (`carrier_service_id`),
  CONSTRAINT `shipments_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `shipments_ibfk_2` FOREIGN KEY (`carrier_service_id`) REFERENCES `carrier_services` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `shipments`
--

LOCK TABLES `shipments` WRITE;
/*!40000 ALTER TABLE `shipments` DISABLE KEYS */;
INSERT INTO `shipments` VALUES (1,1,1,'DELIVERY','REF001','TRK1001','Nguyễn Văn A','Trần Văn B','PENDING','2026-04-29 17:28:22'),(2,1,2,'DELIVERY','REF002','TRK1002','Lê Văn C','Phạm Văn D','IN_TRANSIT','2026-04-29 17:28:22'),(4,1,1,'DELIVERY','ABCDEf','TRK1777483895','123','456','PENDING','2026-04-29 17:31:35'),(7,5,1,'DELIVERY','a','TRK1778301152','ta','ma','CANCELLED','2026-05-09 04:32:32'),(8,5,1,'DELIVERY','REF999','TRK1779210715','Test Sender','Test Receiver','PENDING','2026-05-19 17:11:55');
/*!40000 ALTER TABLE `shipments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tracking_logs`
--

DROP TABLE IF EXISTS `tracking_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tracking_logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `shipment_id` int(11) NOT NULL,
  `status_update` varchar(100) NOT NULL,
  `location` varchar(255) DEFAULT NULL,
  `logged_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `shipment_id` (`shipment_id`),
  CONSTRAINT `tracking_logs_ibfk_1` FOREIGN KEY (`shipment_id`) REFERENCES `shipments` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tracking_logs`
--

LOCK TABLES `tracking_logs` WRITE;
/*!40000 ALTER TABLE `tracking_logs` DISABLE KEYS */;
INSERT INTO `tracking_logs` VALUES (1,1,'Đã tạo đơn','Hà Nội','2026-04-29 17:28:33'),(2,1,'Đã lấy hàng','Hà Nội','2026-04-29 17:28:33'),(3,1,'Đang giao','Hà Nội','2026-04-29 17:28:33'),(4,2,'Đã tạo đơn','Hà Nội','2026-04-29 17:28:33'),(5,2,'Đang vận chuyển','Đà Nẵng','2026-04-29 17:28:33'),(8,4,'Đã giao','','2026-04-29 17:41:11'),(10,4,'Đã giao','hn','2026-05-09 04:28:37');
/*!40000 ALTER TABLE `tracking_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `role` enum('USER','ADMIN') DEFAULT 'USER',
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `status` enum('ACTIVE','LOCKED') DEFAULT 'ACTIVE',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'thang','$2y$10$tqUiJhvV8yxQ8Lq1t0J7.uiammnv8GMgT5D9CoRiIWFxdpe/.VpJi','Minh Thắng','2026-04-29 03:27:25','USER',NULL,NULL,'ACTIVE'),(2,'bao','$2y$10$yd9Nxd.9HuRrpOxK0gl7hOP35bnu4vLbHfs/AQTaICBXGAcb76vSq','Minh Thắng','2026-05-01 10:12:25','USER',NULL,NULL,'ACTIVE'),(3,'thang1','$2y$10$ZHNIacnj8Eszmg1qICsnge7wwMUEb8OJ8XjFu70mxB9G18ZOL.5XG','Minh','2026-05-08 18:40:06','USER','','','ACTIVE'),(4,'thang2','$2y$10$55bY67Zn0HPY9I5IOHAIkuGw6ulDWB4XBrTZIdgWLS4uagQIgB62W','Minh','2026-05-08 18:43:59','USER','minhthang597259@gmail.com','0869798458','ACTIVE'),(5,'admin','$2y$10$tqUiJhvV8yxQ8Lq1t0J7.uiammnv8GMgT5D9CoRiIWFxdpe/.VpJi','Quản trị viên','2026-05-08 21:39:03','ADMIN',NULL,NULL,'ACTIVE');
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

-- Dump completed on 2026-06-06 13:24:02
