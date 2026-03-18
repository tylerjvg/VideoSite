-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 07, 2025 at 10:45 PM
-- Server version: 8.0.34
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `its362final`
--

-- --------------------------------------------------------

--
-- Table structure for table `review`
--

CREATE TABLE `review` (
  `review_id` int NOT NULL,
  `user_id` int NOT NULL,
  `video_id` int NOT NULL,
  `rating` int DEFAULT NULL,
  `comments` text
) ;

--
-- Dumping data for table `review`
--

INSERT INTO `review` (`review_id`, `user_id`, `video_id`, `rating`, `comments`) VALUES
(1, 4, 1, 5, 'Good Video'),
(2, 5, 2, 3, 'Okay Video'),
(3, 5, 3, 4, '<script> alert(\"something\")</script>'),
(4, 2, 2, 4, 'Love the editing'),
(5, 3, 1, 4, 'really good'),
(6, 4, 3, 1, 'Needs a lot of work'),
(7, 1, 6, 5, 'Cool Video!'),
(9, 1, 4, 1, 'it sucks'),
(10, 3, 7, 4, 'Good job'),
(11, 2, 8, 2, 'do better :/'),
(12, 5, 9, 5, 'Great video!'),
(13, 6, 10, 5, 'Nice!'),
(14, 1, 10, 4, 'Good gameplay!'),
(16, 1, 9, 5, 'So sick!'),
(17, 1, 5, 5, 'I like it!'),
(22, 3, 11, 4, 'Nice!'),
(23, 3, 4, 4, 'cool!'),
(24, 2, 1, 5, 'classic');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `first_name` varchar(50) DEFAULT NULL,
  `last_name` varchar(50) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `isAdmin` tinyint(1) DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `email`, `first_name`, `last_name`, `password`, `isAdmin`) VALUES
(1, 'tylervg', 'tvangorp@pnw.edu', 'Tyler', 'VanGorp', '$2y$10$L0MYATcA6N7GYubHupPwNu5rgCOCqFNZ7P25iNEXde.YicPItUxBG', 1),
(2, 'jdoe', 'jdoe@gmail.com', 'John', 'Doe', '$2y$10$/.66xe64S7Z4aQAM2VsuH.zQDsSfyiGG7rxLl8dl5DqVXFI58H9nC', 0),
(3, 'janed', 'janed@gmail.com', 'Jane', 'Doe', '$2y$10$Gg4mAcBjKlC1NhDF0F8sR.m1v.7pnydsdoXo2Y6weVlIqT/hIjcHG', 0),
(4, 'awill', 'awill@gmail.com', 'Adam', 'Williams', '$2y$10$C3iWnQj4Ou9sFUXLvwl/He2i5K5Sj9.dz2w6UXzMd0Cda4Uji7k6a', 0),
(5, 'sjohn', 'sjohn@gmail.com', 'Sarah', 'Johnson', '$2y$10$WNf.WRrUdZOERz1bo/aireJcYVRtbKhfp478eS2OGvpk4i3IZ0u3u', 0),
(6, 'admin', 'admin@gmail.com', 'Admin', 'Admin', '$2y$10$hd9vTTf8N5DggwZjg3HO7OR5efOiN1cm.cJFJvPoDXgk0HFqXxWEy', 1),
(7, 'person', 'person@gmail.com', 'person', 'person', '$2y$10$hoaJW9ppM2B/FoyZTwVTAuSYIfUA4Ypet4Xno1fK.ZBV6/1IOYDxa', 1),
(8, 'ljames', 'ljames@gmail.com', 'LeBron', 'James', '$2y$10$C7.Ten7mzu9Db6Dbj0c.deqPWOl.08MdKNwFKZ80NHXEYwcSxc9C6', 0),
(9, 'brandon', 'bc2017103@gmail.com', 'Brandon', 'Cerna', '$2y$10$uu8tDLWo4hUv08oCPJLL1O8yCDjjCFU9nIOGttLhZ9SrE.86BLaKa', 1);

-- --------------------------------------------------------

--
-- Table structure for table `video`
--

CREATE TABLE `video` (
  `video_id` int NOT NULL,
  `user_id` int NOT NULL,
  `url` varchar(255) NOT NULL,
  `category` varchar(45) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `video`
--

INSERT INTO `video` (`video_id`, `user_id`, `url`, `category`) VALUES
(1, 1, 'https://www.youtube.com/embed/dQw4w9WgXcQ', 'Music'),
(2, 1, 'https://www.youtube.com/embed/51jHC7UELaA', 'Review'),
(3, 1, 'https://www.youtube.com/embed/yjuJ4XawNns', 'Gaming'),
(4, 1, 'https://www.youtube.com/embed/T7WP_ZlO6PY', 'Gaming'),
(5, 1, 'https://www.youtube.com/embed/hDstYlgzrIw', 'Review'),
(6, 1, 'https://www.youtube.com/embed/mC9v5FaLt84', 'Music'),
(7, 1, 'https://www.youtube.com/embed/s62XZMm1-Nw', 'Music'),
(8, 1, 'https://www.youtube.com/embed/rbka53RHn2w', 'Music'),
(9, 1, 'https://www.youtube.com/embed/IxszlJppRQI', 'Music'),
(10, 1, 'https://www.youtube.com/embed/FEOxXsGZsMs', 'Gaming'),
(11, 1, 'https://www.youtube.com/embed/6cv46pcSVbE', 'Gaming'),
(12, 1, 'https://www.youtube.com/embed/QUmuoTjzyDc', 'Review'),
(13, 1, 'https://www.youtube.com/embed/H5UecRAOUTQ', 'Review');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `review`
--
ALTER TABLE `review`
  ADD PRIMARY KEY (`review_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `video_id` (`video_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `video`
--
ALTER TABLE `video`
  ADD PRIMARY KEY (`video_id`),
  ADD KEY `user_id` (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `review`
--
ALTER TABLE `review`
  MODIFY `review_id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `video`
--
ALTER TABLE `video`
  MODIFY `video_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `review`
--
ALTER TABLE `review`
  ADD CONSTRAINT `review_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `review_ibfk_2` FOREIGN KEY (`video_id`) REFERENCES `video` (`video_id`);

--
-- Constraints for table `video`
--
ALTER TABLE `video`
  ADD CONSTRAINT `video_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
