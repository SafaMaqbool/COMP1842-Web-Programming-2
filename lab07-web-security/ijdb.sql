-- Internet Joke Database (ijdb) for COMP1842 (after Lab 3: author table has a password column)
-- Import this in phpMyAdmin: Import > Choose file > Go

CREATE DATABASE IF NOT EXISTS `ijdb` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `ijdb`;

DROP TABLE IF EXISTS `joke`;
DROP TABLE IF EXISTS `author`;

CREATE TABLE `author` (
  `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(255),
  `email` VARCHAR(255),
  `password` VARCHAR(255) NOT NULL
);

CREATE TABLE `joke` (
  `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `joketext` TEXT,
  `jokedate` DATE NOT NULL,
  `authorid` INT
);

INSERT INTO `author` (`id`, `name`, `email`, `password`) VALUES
(1, 'Kevin Yank', 'thatguy@kevinyank.com', ''),
(2, 'Tom Butler', 'tom@r.je', '');

INSERT INTO `joke` (`joketext`, `jokedate`, `authorid`) VALUES
('Why did the chicken cross the road? To get to the other side!', '2026-01-01', 1),
('Knock-knock! Who''s there? Boo! "Boo" who? Don''t cry; it''s only a joke!', '2026-01-02', 1),
('A programmer was found dead in the shower. The instructions read: lather, rinse, repeat.', '2026-01-03', 2),
('!false - it''s funny because it''s true', '2026-01-04', 2);
