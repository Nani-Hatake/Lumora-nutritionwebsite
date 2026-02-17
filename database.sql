/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19  Distrib 10.6.22-MariaDB, for debian-linux-gnu (x86_64)
--
-- Host: localhost    Database: react_training
-- ------------------------------------------------------
-- Server version	10.6.22-MariaDB-0ubuntu0.22.04.1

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
-- Table structure for table `loginusers`
--

DROP TABLE IF EXISTS `loginusers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `loginusers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `password` varchar(13) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `loginusers`
--

LOCK TABLES `loginusers` WRITE;
/*!40000 ALTER TABLE `loginusers` DISABLE KEYS */;
/*!40000 ALTER TABLE `loginusers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `signupusers`
--

DROP TABLE IF EXISTS `signupusers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `signupusers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `signupusers`
--

LOCK TABLES `signupusers` WRITE;
/*!40000 ALTER TABLE `signupusers` DISABLE KEYS */;
INSERT INTO `signupusers` VALUES (1,'lelouch','Lelouch@gmail.com','$2y$10$ZK0UfRYQ6dCvGdklOCDnu.g.mclP8TFsdJo3rN9oTZg4U821W8Nei'),(2,'vegeta','vegeta@gmail.com','$2y$10$gZVEWfWUw.qfaq0k6lOduuqEP9ZMBfypm48KLfqpmO5mQ7xaRjN02'),(3,'renuka','renuka@gmail.com','$2y$10$3rJiYX1EDrUKsgae.6SHh.H/SAlciwQxwWtggHFZ3z.TnJNa5IrA2'),(4,'renuka','renuka@gmial.com','$2y$10$6xbXOGoV2VT5b.O7VnWY3Ow/ufBTKFWTJYp0.KGhLYQS96G9mfexK'),(5,'rekha','rekha@gmail.com','$2y$10$Curpi8DWtj.WlkB/scnvb.Q29jnEdQUc4ELzk/RmRCdFj37t08/SG'),(6,'thorfinn','thorfinn@gmail.com','$2y$10$5vlmPiEVXh731mmA0VyDnuFOUUOgu4bbbYdAabM2cNe364ntGW16.'),(7,'renuka123','renuka123@gmail.com','$2y$10$IJoPy3bJWkjD1oSjJLx2FOvvJ986WyBdmeWtrBPhExhHHCFq.tTMO'),(8,'m.re','m.re@gmail.com','$2y$10$588tlab.I.IVfrm6u6COVeG1YspGWDEj5Qz3ZUqHi9dAIKqZhReLC'),(9,'lampourage','lampourage@gmail.com','$2y$10$gSz14dwn1V.Da7C4/cIqCOP4LBSX4pUABxu0/jOdlLNjLCHtpTt8.'),(10,'lelouch3','lelouch3@gmail.com','$2y$10$0OWVCc0EcUDUBILZiDSV1uyK802nkKX.z.ueIm1fyo6ay8M6MC7zK');
/*!40000 ALTER TABLE `signupusers` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-01-08 13:41:17
