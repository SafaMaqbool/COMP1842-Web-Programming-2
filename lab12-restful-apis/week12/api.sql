-- Lab 12: database for the REST API
CREATE DATABASE IF NOT EXISTS `API` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `API`;

DROP TABLE IF EXISTS `users`;
CREATE TABLE users (
id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
name VARCHAR(30) NOT NULL,
email VARCHAR(50) NOT NULL,
age INT (3) NOT NULL);

INSERT INTO users (name, email, age) VALUES
('Ali', 'ali@example.com', 21),
('Sara', 'sara@example.com', 23),
('Dave', 'dave@dave.com', 28),
('Ayesha', 'ayesha@example.com', 19);
