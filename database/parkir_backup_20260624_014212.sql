-- MySQL dump 10.13  Distrib 8.0.30, for Win64 (x86_64)
--
-- Host: localhost    Database: parkir
-- ------------------------------------------------------
-- Server version	8.0.30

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
-- Table structure for table `kendaraan`
--

DROP TABLE IF EXISTS `kendaraan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `kendaraan` (
  `kendaraan_id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `nopol` varchar(9) NOT NULL,
  `tipe_kendaraan` varchar(20) NOT NULL,
  `merek` varchar(35) NOT NULL,
  `model` varchar(35) NOT NULL,
  `warna` varchar(35) NOT NULL,
  `kontak` varchar(13) NOT NULL,
  PRIMARY KEY (`kendaraan_id`),
  UNIQUE KEY `user_id` (`user_id`),
  CONSTRAINT `fk_kendaraan_user` FOREIGN KEY (`user_id`) REFERENCES `user` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `kendaraan`
--

LOCK TABLES `kendaraan` WRITE;
/*!40000 ALTER TABLE `kendaraan` DISABLE KEYS */;
INSERT INTO `kendaraan` VALUES (4,8,'2123','Motor','inova','matic','mera','09391148392'),(5,10,'112233','Motor','MioM3','Motor','Hitam','087814660438'),(6,13,'DD12345B','Motor','MioM3','Motor','Hitam','087814660438'),(7,14,'DD12388B','Mobil','Pajro','Motor','Hitam','0854355662342'),(8,15,'dp212','Motor','MioM3','Motor','HITAM','087814660232'),(9,16,'dp212','Motor','MioM3','Motor','HITAM','087814660232'),(10,17,'dd010203D','Motor','mio3','standar','hitam','0878145503424'),(11,18,'dd0102032','Motor','mio32','standar','hitam','0878145507564'),(12,19,'dp1234','Motor','MioM3','Motor','HITAM','087814664432'),(13,20,'dp12345','Motor','MioM3','Motor','HITAM','08781463332'),(14,21,'dp123456','Motor','MioM3','Motor','HITAM','087481463332'),(15,22,'dp12321','Motor','MioM3','Motor','HITAM','0833281463332'),(16,23,'dp12354','Motor','MioM3','Motor','HITAM','0835428146333'),(17,24,'dd1122','Motor','MioM3','nijax7','HITAM','087814660438'),(18,27,'DP1122dd','Motor','Scoopy','Matic','putih','0881234567432'),(19,28,'DP1122ddd','Motor','Scoopy','Matic','putih','0881234563423'),(20,29,'DP114334','Motor','Scoopy','Matic','putih','0881234563423'),(21,30,'DP112233','Motor','Scoopy','Matic','putih','0881234223423'),(22,31,'DP33221','Motor','Scoopy','Matic','putih','0891234223423'),(23,32,'dp1234dd','Motor','Scoopy','Matic','putih','0881234567896'),(24,33,'DD123PM','Mobil','inova','Matic','Hitam','088123564729'),(25,36,'dd1234','Motor','Scoopy','Matic','putih','0881234567835');
/*!40000 ALTER TABLE `kendaraan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `parkir`
--

DROP TABLE IF EXISTS `parkir`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `parkir` (
  `id_parkir` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `kendaraan_id` int NOT NULL,
  `nopol` varchar(9) NOT NULL,
  `mulai_parkir` datetime NOT NULL,
  `selesai_parkir` datetime DEFAULT NULL,
  `status` enum('parkir','selesai') DEFAULT 'parkir',
  PRIMARY KEY (`id_parkir`),
  UNIQUE KEY `user_id` (`user_id`),
  UNIQUE KEY `kendaraan_id` (`kendaraan_id`),
  CONSTRAINT `fk_parkir_user` FOREIGN KEY (`user_id`) REFERENCES `user` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=32 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `parkir`
--

LOCK TABLES `parkir` WRITE;
/*!40000 ALTER TABLE `parkir` DISABLE KEYS */;
INSERT INTO `parkir` VALUES (12,1,0,'','2024-11-20 09:25:49',NULL,'parkir'),(13,7,3,'dd2456xao','2024-11-28 14:24:29',NULL,'parkir'),(14,8,4,'212','2025-03-13 15:28:36',NULL,'parkir'),(15,13,6,'DD12345B','2025-04-09 19:03:19',NULL,'parkir'),(16,17,10,'dd010203D','2026-05-14 12:05:56',NULL,'parkir'),(17,18,11,'dd0102032','2026-05-14 12:28:29',NULL,'parkir'),(18,16,9,'dp212','2026-05-30 23:46:17',NULL,'parkir'),(22,23,16,'dp12354','2026-05-31 01:37:23',NULL,'parkir'),(23,24,17,'dd1122','2026-06-01 16:56:39','2026-06-01 16:56:39','selesai'),(24,27,18,'DP1122dd','2026-06-09 14:30:18','2026-06-09 14:30:18','selesai'),(25,28,19,'DP1122ddd','2026-06-09 14:40:37','2026-06-09 14:40:37','selesai'),(26,29,20,'DP114334','2026-06-09 15:00:48',NULL,'parkir'),(27,30,21,'DP112233','2026-06-09 15:17:43','2026-06-09 15:17:43','selesai'),(28,31,22,'DP33221','2026-06-09 15:34:14','2026-06-09 15:37:06','selesai'),(29,32,23,'dp1234dd','2026-06-09 15:41:12','2026-06-09 15:43:00','selesai'),(30,33,24,'DD123PM','2026-06-23 10:31:04','2026-06-23 10:32:59','selesai'),(31,36,25,'dd1234','2026-06-23 18:57:29','2026-06-23 19:00:13','selesai');
/*!40000 ALTER TABLE `parkir` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user`
--

DROP TABLE IF EXISTS `user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user` (
  `user_id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` enum('admin','user') NOT NULL,
  PRIMARY KEY (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=37 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user`
--

LOCK TABLES `user` WRITE;
/*!40000 ALTER TABLE `user` DISABLE KEYS */;
INSERT INTO `user` VALUES (1,'admin','$2y$10$I41rQIY/EVG/esiSte6FfeRFusqEdA1KwMAeQybWhy0n/cGqw6ueq','admin'),(2,'rafli','$2y$10$6FqYcmJXFLBRJIBPLVSY6uRSeW4f9jhexp.lHaRWXwjA1/mHxn0e.','user'),(5,'tes','$2y$10$ZhHWZI2Zz2.KKV3uXb9/J..Dkxljb7tHXypAmfvBcyU3iz4WgxISS','user'),(6,'dd','$2y$10$gcfHzCjrmsonpBhDALKRTOzBkdGyBoXFD.oAYKSRjeufOjppdtqdW','user'),(7,'tes2','$2y$10$kItsbD5AW/m2RUsp7gkRv.2AsTC.YZbp9gnbFzZkh09sjAPhfC1H6','user'),(8,'fauzil','$2y$10$WFwvcTpnRPZrlRaD47awlOrQFAx614aeMsq0qqiEu55pEiXG8dE8e','user'),(9,'admin1','$2y$10$xZ4w7/w80ZlI6BCMPnMUNOj9cLkqCxbP7GOOaH2zS9VMIR.XWxwmy','admin'),(10,'fauzil1','$2y$10$XRWtB/2v2Ik0xuAk2PFPGum1GyYDSQCqD02eV6QbUuFiaNHxKug3K','user'),(13,'emir','$2y$10$syPad6jbuwUT1eHipygnt.T.TtFTi9t6ZBXHzbdak58WLSo.QAzf6','user'),(14,'irfan01','$2y$10$XdMTE2SpRPRDpavtJBoGWunIBGsrx9kIobODTIxWPPyDtqoxudJkm','user'),(15,'fmuh6055@gmail.com','$2y$10$iE7cGslBiC7qPY.rDbDlheMVAI.l1Ywbk6DnnE6yr0CADfN4NSCP6','user'),(16,'ww','$2y$10$W/ilzihzsXoXrEWUNH6WtuodgbrxzsgVjhZ0Kltq5ZwyalaHJwJRi','user'),(17,'oci9','$2y$10$r8SmKvI0t7gvGI1bqtYl/.8bsCxFWJEsnPeH66asccX2GWioPaLHS','user'),(18,'11','$2y$10$mFyGfqrr1aJnyPx1nCyrje531nKNaiqIJBbtgHqbwkvrhEYKsvcJi','user'),(19,'banta','$2y$10$q5imHrsbpkQuxypR9E5bTuSkGqVN9sz86/0.HY7NnafAFDJso1XBq','user'),(20,'kon','$2y$10$QM9j6caJnkNvYZ/4g5Eogu94p5A04uMoimUwwaeUOzMsld0zCN62u','user'),(21,'dsa','$2y$10$G3G8qmdVWIHgltMIqdWA2ed97kr09GPQ9Q6q0GWcm56iOI2fMsZ2C','user'),(22,'oci','$2y$10$kH947CajWrvr4U7cNdZOdO8rbKwL0X0dfThcetdrlViaBoXJzLmDq','user'),(23,'bb','$2y$10$ghBO9WaB.UjLDen0FkCLeuFs1H43d46h8FrPKx9HwRca2xh0fVVeC','user'),(24,'gg','$2y$10$L1Y3nNGAKX6Lh0dXiTyKMewEZz22s78IBc0OKYp1K71fG6OWIXmoS','user'),(26,'adminp','$2y$10$I6PkiVyFDf2KHvRWLMKEfOkZdPH2uGfxsJ592dRBMoQHmjYbLYKxK','admin'),(27,'user123','$2y$10$uXl17XiJmSns2ywIBdU0hOdjMEHE0ywGfeNsVG.55royTU4hDdAha','user'),(28,'coba','$2y$10$PB.STgrlRfpi0QckvIhgaunVUYPBDut9yu2f34zvJROs4qgqHfqjC','user'),(29,'tes1','$2y$10$LowtqGtcw3KWH0eqYGBZfuqANudhcMeGfLWkA7Bd2dgQxnSgRnsju','user'),(30,'coba2','$2y$10$jwrG5eAf4kSOU5JbNzK3O.V11fVRJ95gNt5DmLiABxtizJAxm6sMu','user'),(31,'fa','$2y$10$UChNqaXyMwp2tUa.jS051.kavDgBj41uck5d9DSzjdn13kSC0Dsvi','user'),(32,'ad','$2y$10$bxTeklxT/fj1oHhEaLXRde8N/15BmMov0dAeV9SV9ROXfo9hrwrnO','user'),(33,'ade','$2y$10$tZacH3l/XUrVFUIDW.yKRuz5SEf/o6aXNoWaf.GXd748QB1cLo66i','user'),(34,'alex','$2y$10$9Up0E0Ioh2pvilwTTKn3c.GEFHDEL.2pr9K1ua2yRITR9tbauzjO2','admin'),(35,'ale1','$2y$10$5tywLvT3i0EXRSTRs9chZeFE.mQEP1DT/JheypyN/dLfNZmmwIIX6','user'),(36,'abc','$2y$10$WOp0HOUGF8U8WrNIaHty.u.CGbiVFYSWD6fr7FG/WLmDT1nQ7/Rtm','user');
/*!40000 ALTER TABLE `user` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-06-24  1:42:12
