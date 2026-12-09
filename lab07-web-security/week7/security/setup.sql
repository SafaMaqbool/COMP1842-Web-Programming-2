-- Lab 7 security demos: run this in phpMyAdmin (SQL tab) or Import it
CREATE DATABASE IF NOT EXISTS `security_demo` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `security_demo`;

DROP TABLE IF EXISTS `customers`;
CREATE TABLE `customers` (
  `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(50),
  `password` VARCHAR(50),
  `card` VARCHAR(20)
);
INSERT INTO `customers` (`username`, `password`, `card`) VALUES
('ali', 'ali123', '4111 1111 1111 1111'),
('sara', 'qwerty', '5500 0000 0000 0004'),
('tom', 'letmein', '3400 0000 0000 009');

DROP TABLE IF EXISTS `names`;
CREATE TABLE `names` (
  `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100)
);

DROP TABLE IF EXISTS `guestbook`;
CREATE TABLE `guestbook` (
  `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100),
  `message` TEXT
);
INSERT INTO `guestbook` (`name`, `message`) VALUES ('Matt', 'Welcome to the guestbook!');
