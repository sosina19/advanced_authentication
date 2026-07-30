-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Jul 30, 2026 at 07:55 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `INSA_Authentication`
--

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `failed_attempts` int(11) DEFAULT 0,
  `last_failed_login` datetime DEFAULT NULL,
  `locked_until` datetime DEFAULT NULL,
  `refresh_token` varchar(255) DEFAULT NULL,
  `refresh_expires_at` datetime DEFAULT NULL,
  `login_started_at` datetime DEFAULT NULL,
  `google_id` varchar(255) DEFAULT NULL,
  `profile_picture` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `username`, `email`, `password`, `phone`, `created_at`, `failed_attempts`, `last_failed_login`, `locked_until`, `refresh_token`, `refresh_expires_at`, `login_started_at`, `google_id`, `profile_picture`) VALUES
(1, 'Sosina Yeshidnber', 'sosi_19', 'yeshidnbersosina@gmail.com', '$2y$10$v2ZH90GgpEgoOLv9d4kKCuOFUI7gzy.aSiSIioHH/dHZFwltv/h7m', '0924126490', '2026-07-28 18:29:26', 0, NULL, NULL, '1e7383d090556a885c96617b26294b73a631471877f671799dae4afa939f44da', '2026-08-06 17:48:34', '2026-07-30 17:48:34', NULL, NULL),
(3, 'Sosina Yeshidnber', 'raadsel2827456', 'raadsel2827@gmail.com', '$2y$10$WAeYJ57o4qfDBuAKysQgL.vZVzqh5aMo2SVTMdols0q7jxXLCsxCy', '', '2026-07-29 21:48:54', 0, NULL, NULL, 'b197201dfc6747155d99c19529631dd325d316d91f4ee981acd449d5baf0ddd1', '2026-08-06 17:32:31', '2026-07-30 17:32:31', '117644640215411146175', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `user_sessions`
--

CREATE TABLE `user_sessions` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `refresh_token` varchar(255) NOT NULL,
  `login_time` datetime NOT NULL,
  `last_activity` datetime NOT NULL,
  `expires_at` datetime NOT NULL,
  `ip_address` varchar(45) NOT NULL,
  `user_agent` text NOT NULL,
  `is_active` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_sessions`
--

INSERT INTO `user_sessions` (`id`, `user_id`, `refresh_token`, `login_time`, `last_activity`, `expires_at`, `ip_address`, `user_agent`, `is_active`) VALUES
(1, 1, 'e4716f1f625707c7c8c74b1eb4bd8c2baa915a7ab5b432b8b9c1e4ed5b34ecdc', '2026-07-30 17:24:23', '2026-07-30 17:24:23', '2026-08-06 17:24:23', '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 1),
(2, 1, '2f097ee679212d25f878a7f4128abb4cca817c7710bde0fb70adbfa3deece82e', '2026-07-30 17:26:49', '2026-07-30 17:26:49', '2026-08-06 17:26:49', '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 1),
(3, 1, '68ef09e65ed2e3910bf3b7758b3da9374f1381801979eef89ff7c68fd56488f5', '2026-07-30 17:32:05', '2026-07-30 17:32:05', '2026-08-06 17:32:05', '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 1),
(4, 1, '1e7383d090556a885c96617b26294b73a631471877f671799dae4afa939f44da', '2026-07-30 17:48:34', '2026-07-30 20:48:34', '2026-08-06 17:48:34', '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `user_sessions`
--
ALTER TABLE `user_sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `user_sessions`
--
ALTER TABLE `user_sessions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `user_sessions`
--
ALTER TABLE `user_sessions`
  ADD CONSTRAINT `user_sessions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
