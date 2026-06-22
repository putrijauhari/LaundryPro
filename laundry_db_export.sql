-- Laundry Management System SQL Export
-- Target: phpMyAdmin / MySQL
-- Database: laundry_db

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";

CREATE DATABASE IF NOT EXISTS `laundry_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `laundry_db`;

DROP TABLE IF EXISTS `payments`;
DROP TABLE IF EXISTS `orders`;
DROP TABLE IF EXISTS `packages`;
DROP TABLE IF EXISTS `users`;
DROP TABLE IF EXISTS `settings`;

CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','user') NOT NULL DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `packages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `price_per_kg` decimal(10,2) NOT NULL DEFAULT 0.00,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `orders` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `package_id` int(11) NOT NULL,
  `weight` decimal(8,2) NOT NULL DEFAULT 0.00,
  `total_price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `status` varchar(30) NOT NULL DEFAULT 'menunggu',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_orders_user_id` (`user_id`),
  KEY `idx_orders_package_id` (`package_id`),
  CONSTRAINT `fk_orders_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_orders_package` FOREIGN KEY (`package_id`) REFERENCES `packages` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `payments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) NOT NULL,
  `transaction_id` varchar(100) DEFAULT NULL,
  `payment_method` varchar(50) DEFAULT NULL,
  `amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `payment_status` varchar(30) NOT NULL DEFAULT 'pending',
  `payment_date` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_payments_order_id` (`order_id`),
  CONSTRAINT `fk_payments_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `app_name` varchar(150) NOT NULL,
  `address` varchar(255) DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `password`, `role`, `created_at`) VALUES
(1, 'Administrator', 'admin@laundrypro.id', '081111111111', '$2y$10$FQ5D3f6pO3VQv2Q4gTq5K.8K2qjM9v0z8c3a1m4S2B9c5vH1xQ7YV2', 'admin', '2026-06-15 09:00:00'),
(2, 'Customer Demo', 'user@laundrypro.id', '082222222222', '$2y$10$8K9x7h4y0V9cWnY7X2d6J.3p3Q1cL6N1bS7pQ9a2D4eF8gH1iJ2K3', 'user', '2026-06-15 09:05:00');

INSERT INTO `packages` (`id`, `name`, `price_per_kg`, `description`, `created_at`) VALUES
(1, 'Reguler', 7000.00, 'Cuci + setrika, selesai 24 jam', '2026-06-15 09:10:00'),
(2, 'Express', 10000.00, 'Proses cepat 6-8 jam', '2026-06-15 09:10:00'),
(3, 'Premium', 14000.00, 'Dry cleaning premium', '2026-06-15 09:10:00');

INSERT INTO `orders` (`id`, `user_id`, `package_id`, `weight`, `total_price`, `status`, `created_at`) VALUES
(1, 2, 2, 4.00, 40000.00, 'diproses', '2026-06-15 09:30:00'),
(2, 2, 1, 6.00, 42000.00, 'selesai', '2026-06-13 13:00:00');

INSERT INTO `payments` (`id`, `order_id`, `transaction_id`, `payment_method`, `amount`, `payment_status`, `payment_date`) VALUES
(1, 1, 'TRX-001', 'QRIS', 40000.00, 'settlement', '2026-06-15 10:00:00'),
(2, 2, 'TRX-002', 'Transfer Bank', 42000.00, 'settlement', '2026-06-13 14:00:00');

INSERT INTO `settings` (`id`, `app_name`, `address`, `phone`, `logo`) VALUES
(1, 'LaundryPro', 'Jl. Merdeka No. 20', '0812-3456-7890', 'logo.png');

ALTER TABLE `users` AUTO_INCREMENT = 3;
ALTER TABLE `packages` AUTO_INCREMENT = 4;
ALTER TABLE `orders` AUTO_INCREMENT = 3;
ALTER TABLE `payments` AUTO_INCREMENT = 3;
ALTER TABLE `settings` AUTO_INCREMENT = 2;

COMMIT;
