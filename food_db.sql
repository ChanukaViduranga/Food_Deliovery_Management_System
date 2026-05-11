-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 17, 2025 at 01:22 PM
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
-- Database: `food_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `food_id` int(11) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `foods`
--

CREATE TABLE `foods` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `foods`
--

INSERT INTO `foods` (`id`, `name`, `description`, `price`, `image`) VALUES
(1, 'Chicken Fried Rice', 'Tasty fried rice with chicken, egg, and vegetables.', 950.00, 'fried_rice.jpg'),
(2, 'Kottu', 'It is basically diced roti mixed with chopped vegetables, eggs, fish, cheese, and various meats and it is cooked with oil and spices.', 750.00, 'Kottu.jpg'),
(3, 'Lamprais', 'This Sri Lankan cuisine is a flavourful dish eaten with rice. Meat, rice, and sambal chili sauce are wrapped in a banana leaf packet to steam.', 800.00, 'lampris.jpg'),
(4, 'Pol Roti: Coconut Roti\r\n', 'Pol roti is a well-known Sri Lankan flatbread made from wheat flour, scraped coconut, salt and water. It is usually a breakfast meal but can also be found as a snack in tea shops. Pol roti is typically eaten together with lunu miris, a local chili paste, but of course it goes well with any curry too.', 100.00, 'Pol-Roti.jpg'),
(5, 'Turkey', 'They’re so great for a simple lunch or dinner, and they taste like a million bucks. 🙂 Filled with sliced turkey, bacon, cheese, and of course ranch dressing. They’re so delicious and satisfying.', 200.00, 'Turkey.jpg'),
(6, 'Chicken pizza', 'Chicken pizza is a delicious twist on a classic dish, mixing the juicy tenderness of chicken with the savory delight of pizza.', 1600.00, 'Chicken-Pizza.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `total` decimal(10,2) DEFAULT NULL,
  `status` varchar(50) DEFAULT 'Pending',
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `total`, `status`, `created_at`) VALUES
(1, 1, 950.00, 'Pending', '2025-07-27 18:22:48'),
(2, 1, 950.00, 'Pending', '2025-07-27 18:35:00'),
(3, 1, 950.00, 'Pending', '2025-07-27 18:48:29'),
(4, 3, 2850.00, 'Pending', '2025-09-10 17:33:20'),
(5, 3, 2400.00, 'Pending', '2025-09-10 18:00:17'),
(6, 3, 1700.00, 'Pending', '2025-09-10 19:12:06'),
(7, 4, 2500.00, 'Pending', '2025-09-15 22:00:17');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` enum('customer','admin') DEFAULT 'customer'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`) VALUES
(1, 'chanuka viduranga', 'vidu@gmail', '$2y$10$n.YmapAllCzk6VzrM8cS0.mKvLRFOM9qCl8qtFiw3Arx7WGDuRLSC', 'customer'),
(2, 'Anupama', 'Anu@gmail.com', '$2y$10$ZM0.J341jUV5vZfzgO2ww.Vl804TlulZouCZAWLwlOLsnC15h2G.6', 'customer'),
(3, 'cviduranga', 'cvgcvg@gmail.com', '$2y$10$jx2MygB2uE9zq2hhqIkD7.EFtpSZAtkWP8gHit34Pb4E.iOu/mBJ6', 'customer'),
(4, 'Cvg2001vidu', 'Cvg2001vidu@gmail.com', '$2y$10$rCcbW00BiWzbfrozJxUxTuRSQQzrIds6AgLMOp4kj3Eo6nEhgLbqi', 'customer');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `food_id` (`food_id`);

--
-- Indexes for table `foods`
--
ALTER TABLE `foods`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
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
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `foods`
--
ALTER TABLE `foods`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`food_id`) REFERENCES `foods` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
