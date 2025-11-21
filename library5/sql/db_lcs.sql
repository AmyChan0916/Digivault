/*
Navicat MySQL Data Transfer

Source Server         : localhost_3306
Source Server Version : 110502
Source Host           : localhost:3306
Source Database       : db_lcs

Target Server Type    : MYSQL
Target Server Version : 110502
File Encoding         : 65001

Date: 2025-10-18 15:07:42
*/

SET FOREIGN_KEY_CHECKS=0;

-- ----------------------------
-- Table structure for `acc`
-- ----------------------------
DROP TABLE IF EXISTS `acc`;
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
) ENGINE=InnoDB AUTO_INCREMENT=39 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

-- ----------------------------
-- Records of acc
-- ----------------------------
INSERT INTO `acc` VALUES ('1', null, null, null, null, null, 'juan', '123456789101', '123456', '2');
INSERT INTO `acc` VALUES ('26', null, null, null, null, null, 'Ari', '111111111111', 'aa', null);
INSERT INTO `acc` VALUES ('27', 'Arianne ', 'Romero ', '', 'aDOLFer@gmail.com', '243242343242423', 'Amy Chan', '321312312312', 'adwadwadwa', null);
INSERT INTO `acc` VALUES ('28', 'Adolfo', 'Romero ', 'N/A', 'arianne.romero@lpctvhs.ph.education', '0939473663', 'Arianne', '232142134124', 'aaaa', null);
INSERT INTO `acc` VALUES ('29', 'Arianne ', 'Romero ', 'Ambatucode', 'arianne.romero@lpctvhs.ph.education', '0939473663', 'Arianne Romero', '123456789112', 'aa', null);
INSERT INTO `acc` VALUES ('30', 'Arianne ', 'Romero ', 'Ambatucode', 'arianne.romero@lpctvhs.ph.education', '0939473663', 'Arianne Romero', '123456789112', 'aaa', null);
INSERT INTO `acc` VALUES ('31', 'Arianne ', 'Romero ', 'Elia', 'arianne.romero@lpctvhs.ph.education', '09086552184', 'Amy Chan', '123456789101', 'AA', null);
INSERT INTO `acc` VALUES ('32', 'Arianne ', 'Gitler', 'Ambatucode', 'aDOLFer@gmail.com', '09086552184', 'AmyRose_0916', '123456789112', 'aa', null);
INSERT INTO `acc` VALUES ('33', 'Adolfo', 'Gitler', 'Elia', 'aDOLFer@gmail.com', '09086552184', 'Ari', '123456789101', 'aa', null);
INSERT INTO `acc` VALUES ('34', 'Arianne ', 'Romero ', 'Ambatucode', 'group3tesla@gmail.com', '09086552184', 'Arianne Romero', '986986969698', 'aa', null);
INSERT INTO `acc` VALUES ('35', 'Arianne ', 'Romero ', 'Ambatucode', 'group3tesla@gmail.com', '09086552184', 'Arianne Romero', '986986969698', 'aa', null);
INSERT INTO `acc` VALUES ('36', 'Arianne ', 'Romero ', 'Ambatucode', 'group3tesla@gmail.com', '09086552184', 'Arianne Romero', '986986969698', 'aa', null);
INSERT INTO `acc` VALUES ('37', 'Arianne ', 'Romero ', 'Ambatucode', 'group3tesla@gmail.com', '09086552184', 'Arianne Romero', '986986969698', 'aa', null);
INSERT INTO `acc` VALUES ('38', 'Arianne ', 'Romero ', 'Ambatucode', 'group3tesla@gmail.com', '09086552184', 'Arianne Romero', '986986969698', 'aa', null);

-- ----------------------------
-- Table structure for `admin`
-- ----------------------------
DROP TABLE IF EXISTS `admin`;
CREATE TABLE `admin` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) DEFAULT NULL,
  `teacher` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

-- ----------------------------
-- Records of admin
-- ----------------------------
INSERT INTO `admin` VALUES ('20', 'Lea', '1231231', '123', null);

-- ----------------------------
-- Table structure for `borrowed_books`
-- ----------------------------
DROP TABLE IF EXISTS `borrowed_books`;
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

-- ----------------------------
-- Records of borrowed_books
-- ----------------------------

-- ----------------------------
-- Table structure for `library`
-- ----------------------------
DROP TABLE IF EXISTS `library`;
CREATE TABLE `library` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `author` varchar(255) NOT NULL,
  `publisher` varchar(255) NOT NULL,
  `isbn` varchar(100) NOT NULL,
  `genre` varchar(100) NOT NULL,
  `availability` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

-- ----------------------------
-- Records of library
-- ----------------------------
INSERT INTO `library` VALUES ('1', 'To Kill a Mockingbird', 'Harper Lee', 'J.B. Lippincott & Co.', '9780061120084', 'Classic Fiction', 'Available');
INSERT INTO `library` VALUES ('2', '1984', 'George Orwell', 'Secker & Warburg', '9780451524935', 'Dystopian', 'Available');
INSERT INTO `library` VALUES ('3', 'The Great Gatsby', 'F. Scott Fitzgerald', 'Charles Scribner\'s Sons', '9780743273565', 'Classic Fiction', 'Borrowed');
INSERT INTO `library` VALUES ('4', 'The Catcher in the Rye', 'J.D. Salinger', 'Little, Brown and Company', '9780316769488', 'Coming-of-Age', 'Available');
INSERT INTO `library` VALUES ('5', 'Harry Potter and The Order of the Phoenix', 'J.K. Rowling', 'Bloomsbury', '9780439358064', 'Fantasy', 'Borrowed');
INSERT INTO `library` VALUES ('6', 'Pride and Prejudice', 'Jane Austen', 'T. Egerton', '9780141439518', 'Romance', 'Available');
INSERT INTO `library` VALUES ('7', 'The Hobbit', 'J.R.R. Tolkien', 'George Allen & Unwin', '9780547928227', 'Fantasy', 'Available');
INSERT INTO `library` VALUES ('8', 'The Lord of the Rings: The Fellowship of the Ring', 'J.R.R. Tolkien', 'George Allen & Unwin', '9780547928210', 'Fantasy', 'Borrowed');
INSERT INTO `library` VALUES ('9', 'The Alchemist', 'Paulo Coelho', 'HarperOne', '9780061122415', 'Adventure', 'Available');
INSERT INTO `library` VALUES ('10', 'The Fault in Our Stars', 'John Green', 'Dutton Books', '9780525478812', 'Young Adult', 'Borrowed');
INSERT INTO `library` VALUES ('11', 'The Hunger Games', 'Suzanne Collins', 'Scholastic Press', '9780439023481', 'Science Fiction', 'Available');
INSERT INTO `library` VALUES ('12', 'Dune', 'Frank Herbert', 'Chilton Books', '9780441172719', 'Science Fiction', 'Available');
INSERT INTO `library` VALUES ('13', 'A Game of Thrones', 'George R.R. Martin', 'Bantam Spectra', '9780553103540', 'Fantasy', 'Borrowed');
INSERT INTO `library` VALUES ('14', 'The Book Thief', 'Markus Zusak', 'Picador', '9780375842207', 'Historical Fiction', 'Available');
INSERT INTO `library` VALUES ('15', 'The Little Prince', 'Antoine de Saint-Exupéry', 'Reynal & Hitchcock', '9780156012195', 'Children\'s Literature', 'Available');
INSERT INTO `library` VALUES ('16', 'It Ends with Us', 'Colleen Hoover', 'Atria Books', '9781501110368', 'Romance', 'Borrowed');
INSERT INTO `library` VALUES ('17', 'Atomic Habits', 'James Clear', 'Avery', '9780735211292', 'Self-Help', 'Available');
INSERT INTO `library` VALUES ('18', 'The Psychology of Money', 'Morgan Housel', 'Harriman House', '9780857197689', 'Finance', 'Available');
INSERT INTO `library` VALUES ('19', 'Rich Dad Poor Dad', 'Robert T. Kiyosaki', 'Warner Books', '9781612680194', 'Finance', 'Available');
INSERT INTO `library` VALUES ('20', 'Think and Grow Rich', 'Napoleon Hill', 'The Ralston Society', '9780449214923', 'Self-Improvement', 'Borrowed');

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


