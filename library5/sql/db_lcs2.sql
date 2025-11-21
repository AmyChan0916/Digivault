-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Linux (x86_64)
--
-- Host: localhost    Database: db_lcs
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
-- Table structure for table `acc`
--

DROP TABLE IF EXISTS `acc`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `acc` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `firstname` varchar(100) DEFAULT NULL,
  `lastname` varchar(100) DEFAULT NULL,
  `middlename` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `telephone` varchar(100) DEFAULT NULL,
  `username` varchar(255) DEFAULT '',
  `number` bigint(20) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=45 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `acc`
--

LOCK TABLES `acc` WRITE;
/*!40000 ALTER TABLE `acc` DISABLE KEYS */;
INSERT INTO `acc` VALUES (1,NULL,NULL,NULL,NULL,NULL,'juan',123456789101,'123456',2),(26,NULL,NULL,NULL,NULL,NULL,'Ari',111111111111,'aa',NULL),(27,'Arianne ','Romero ','','aDOLFer@gmail.com','243242343242423','Amy Chan',321312312312,'adwadwadwa',NULL),(28,'Adolfo','Romero ','N/A','arianne.romero@lpctvhs.ph.education','0939473663','Arianne',232142134124,'aaaa',NULL),(29,'Arianne ','Romero ','Ambatucode','arianne.romero@lpctvhs.ph.education','0939473663','Arianne Romero',123456789112,'aa',NULL),(30,'Arianne ','Romero ','Ambatucode','arianne.romero@lpctvhs.ph.education','0939473663','Arianne Romero',123456789112,'aaa',NULL),(31,'Arianne ','Romero ','Elia','arianne.romero@lpctvhs.ph.education','09086552184','Amy Chan',123456789101,'AA',NULL),(32,'Arianne ','Gitler','Ambatucode','aDOLFer@gmail.com','09086552184','AmyRose_0916',123456789112,'aa',NULL),(33,'Adolfo','Gitler','Elia','aDOLFer@gmail.com','09086552184','Ari',123456789101,'aa',NULL),(34,'Arianne ','Romero ','Ambatucode','group3tesla@gmail.com','09086552184','Arianne Romero',986986969698,'aa',NULL),(35,'Arianne ','Romero ','Ambatucode','group3tesla@gmail.com','09086552184','Arianne Romero',986986969698,'aa',NULL),(36,'Arianne ','Romero ','Ambatucode','group3tesla@gmail.com','09086552184','Arianne Romero',986986969698,'aa',NULL),(37,'Arianne ','Romero ','Ambatucode','group3tesla@gmail.com','09086552184','Arianne Romero',986986969698,'aa',NULL),(38,'Arianne ','Romero ','Ambatucode','group3tesla@gmail.com','09086552184','Arianne Romero',986986969698,'aa',NULL),(39,'Dexter','Morgan','','morgan@gmail.com','1231231312','dexter',111111111111,'1',2),(40,'Arianne ','Romero','B','naomiromero@gmail.com','099999999999','Arianne',111111111111,'aa',2),(41,'a','a','a','a@gmail.coim','111111111111111','a',111111111111,'a',2),(42,'Jethro','a','a','a@gmil.com','111111111111111','a',NULL,'1111111111',2),(43,'c','c','c','c@gmail.com','1111111','c',NULL,'c',2),(44,'admin','admin','admin','admin@gmail.com','911','admin',NULL,'admin',1);
/*!40000 ALTER TABLE `acc` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `admin`
--

DROP TABLE IF EXISTS `admin`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `admin` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) DEFAULT NULL,
  `teacher` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `admin`
--

LOCK TABLES `admin` WRITE;
/*!40000 ALTER TABLE `admin` DISABLE KEYS */;
INSERT INTO `admin` VALUES (20,'Lea','1231231','123',NULL);
/*!40000 ALTER TABLE `admin` ENABLE KEYS */;
UNLOCK TABLES;

DROP TABLE IF EXISTS roles;

/*140101 SET @saved_cs_client = @@character_set_client */;

/*140101 SET character_set_client = utf8 */;

--
-- Dumping routines for database 'db_lcs'

-- ----------------------------
-- Table structure for `roles`
-- ----------------------------
DROP TABLE IF EXISTS `roles`;
CREATE TABLE `roles` (
  `role_id` int(11) NOT NULL AUTO_INCREMENT,
  `role` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`role_id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ----------------------------
-- Records of roles
-- ----------------------------
INSERT INTO `roles` VALUES ('1', 'Teacher');
INSERT INTO `roles` VALUES ('2', 'Student');

/*140101 SET @saved_cs_client = @@character_set_client */;

/*140101 SET character_set_client = utf8 */;

--
-- Dumping routines for database 'db_lcs'


--
-- Table structure for table `borrowed_books`
--

DROP TABLE IF EXISTS `borrowed_books`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `borrowed_books` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `book_title` varchar(255) DEFAULT '',
  `borrow_date` date DEFAULT NULL,
  `due_date` date DEFAULT NULL,
  `return_date` date DEFAULT NULL,
  `status` varchar(50) DEFAULT 'Borrowed',
  PRIMARY KEY (`id`),
  KEY `book_id` (`book_id`),
  CONSTRAINT `borrowed_books_ibfk_1` FOREIGN KEY (`book_id`) REFERENCES `library` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `borrowed_books`
... (65 lines left)