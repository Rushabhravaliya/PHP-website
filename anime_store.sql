-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 15, 2026 at 06:46 PM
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
-- Database: `anime_store`
--

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `category` varchar(50) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `image_url` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `title`, `category`, `price`, `image_url`, `created_at`) VALUES
(1, 'Akatsuki Shell Jacket', 'Outerwear', 24999.00, 'images/anime_jacket.png', '2026-04-08 17:22:13'),
(2, 'Tokyo Street Runners', 'Footwear', 19999.00, 'images/anime_sneakers.png', '2026-04-08 17:22:13'),
(3, 'Shinobi Cargo Pants', 'Bottoms', 14999.00, 'images/anime_pants.png', '2026-04-08 17:22:13'),
(4, 'Shinigami Oversized Tee', 'Tops', 4999.00, 'images/anime_tee.png', '2026-04-08 17:22:13'),
(5, 'Stealth Commuter Pack', 'Accessories', 11999.00, 'images/anime_bag.png', '2026-04-08 17:22:13'),
(6, 'Shadow Graphic Hoodie', 'Outerwear', 2999.00, 'images/anime_hoodie.png', '2026-04-08 17:22:13'),
(7, 'Cyber-Ronin Tech Bomber', 'Outerwear', 35999.00, 'images/anime_jacket.png', '2026-04-08 17:22:13'),
(8, 'Mecha Utility Cargos', 'Bottoms', 16999.00, 'images/anime_pants.png', '2026-04-08 17:22:13'),
(9, 'Neo-Tokyo Heavyweight Tee', 'Tops', 4499.00, 'images/anime_tee.png', '2026-04-08 17:22:13'),
(10, 'Vanguard High-Tops', 'Footwear', 15999.00, 'images/anime_sneakers.png', '2026-04-08 17:22:13'),
(11, 'Tactical Sling Bag V3', 'Accessories', 8999.00, 'images/anime_bag.png', '2026-04-08 17:22:13'),
(12, 'Espada Fleece Pullover', 'Outerwear', 14999.00, 'images/anime_hoodie.png', '2026-04-08 17:22:13');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `fullname`, `email`, `password_hash`, `created_at`) VALUES
(3, 'sukhu', 'sukhu@123', '$2y$10$vQXYnklXxNRguQKQQ7cN5.SU07mluj5syi4N/jsOT0JS3qnrsIwxu', '2026-04-09 04:22:59');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
