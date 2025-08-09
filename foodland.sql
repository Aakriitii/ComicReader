-- phpMyAdmin SQL Dump
-- Fixed for complete import without foreign key errors

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";
SET foreign_key_checks = 0;

START TRANSACTION;

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
 /*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
 /*!40101 SET NAMES utf8mb4 */;

CREATE DATABASE IF NOT EXISTS `foodland`;
USE `foodland`;

-- Table: users
CREATE TABLE `users` (
  `id` int(100) NOT NULL,
  `name` varchar(20) NOT NULL,
  `email` varchar(50) NOT NULL,
  `number` varchar(10) NOT NULL,
  `password` varchar(50) NOT NULL,
  `address` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `users` (`id`, `name`, `email`, `number`, `password`, `address`) VALUES
(1, 'Barsha ', 'barsha1@gmail.com', '9812345678', '8cb2237d0679ca88db6464eac60da96345513964', 'kamalbinayak , bhaktapur, '),
(3, 'barsha', 'barsha2@gmail.com', '1234567890', '116c63e64a53fafafa2bc16067ed445e23b8c8bf', 'bhaktapur, bhaktapur, ');

-- Table: products
CREATE TABLE `products` (
  `id` int(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `category` varchar(100) NOT NULL,
  `price` int(10) NOT NULL,
  `image` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `products` (`id`, `name`, `category`, `price`, `image`) VALUES
(2, 'choila', 'fast food', 120, 'choila.jpg'),
(3, 'mango shake', 'drinks', 150, 'Mango_shake_1.jpg'),
(4, 'cheesy cake', 'desserts', 210, 'cake.jpg'),
(6, 'chicken roll', 'main dish', 170, 'chicken-roll.jpg'),
(8, 'Chicken biryani', 'main dish', 405, 'bir.jpg'),
(9, 'Yomari', 'main dish', 70, 'yomari.jpg'),
(10, 'samosa ', 'fast food', 15, 'samosa.jpg'),
(11, 'pasta', 'main dish', 550, 'pasta.jpg'),
(12, 'Chicken Nuggets', 'main dish', 300, 'chicken_nuggets.jpg');

-- Table: admin
CREATE TABLE `admin` (
  `id` int(100) NOT NULL,
  `name` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `admin` (`id`, `name`, `password`) VALUES
(5, 'admin1', '32afd256590a7fcca5593f63eb51b79d10ac1446'),
(8, 'barsha', '8cb2237d0679ca88db6464eac60da96345513964'),
(9, 'admin', 'd033e22ae348aeb5660fc2140aec35850c4da997');

-- Table: cart
CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `pid` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `price` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `image` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Table: orders
CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `number` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `method` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `total_products` varchar(255) NOT NULL,
  `total_price` int(11) NOT NULL,
  `placed_on` date NOT NULL DEFAULT current_timestamp(),
  `payment_status` varchar(255) NOT NULL DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `orders` (`id`, `user_id`, `name`, `number`, `email`, `method`, `address`, `total_products`, `total_price`, `placed_on`, `payment_status`) VALUES
(11, 1, 'Barsha ', '9812345678', 'barsha1@gmail.com', 'cash on delivery', 'sukuldhoka, bhaktapur, ', 'choila (120 x 1) - ', 120, '2024-06-30', 'completed'),
(15, 1, 'Barsha ', '9812345678', 'barsha1@gmail.com', ' esewa ', 'kamalbinayak , bhaktapur, ', 'biryani (405 x 1) - ', 405, '2025-01-20', 'pending'),
(16, 3, 'barsha', '1234567890', 'barsha2@gmail.com', 'cash on delivery', 'bhaktapur, bhaktapur, ', 'choila (120 x 1) - mango shake (150 x 1) - cheesy cake (210 x 1) - samosa  (15 x 1) - ', 495, '2025-08-03', 'pending'),
(17, 1, 'Barsha ', '9812345678', 'barsha1@gmail.com', 'cash on delivery', 'kamalbinayak , bhaktapur, ', 'choila (120 x 1) - ', 120, '2025-08-03', 'pending');

-- Add indexes
ALTER TABLE `admin` ADD PRIMARY KEY (`id`);
ALTER TABLE `cart` ADD PRIMARY KEY (`id`), ADD KEY `user_id` (`user_id`), ADD KEY `pid` (`pid`);
ALTER TABLE `orders` ADD PRIMARY KEY (`id`), ADD KEY `user_id` (`user_id`);
ALTER TABLE `products` ADD PRIMARY KEY (`id`);
ALTER TABLE `users` ADD PRIMARY KEY (`id`);

-- AUTO_INCREMENT
ALTER TABLE `admin` MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
ALTER TABLE `cart` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;
ALTER TABLE `orders` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;
ALTER TABLE `products` MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;
ALTER TABLE `users` MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

-- Foreign keys
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`pid`) REFERENCES `products` (`id`);

ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

COMMIT;
SET foreign_key_checks = 1;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
 /*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
 /*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
