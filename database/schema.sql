-- MySQL Database Schema for KlassicHighdee CMS & Showroom
-- Database name: klassichighdee_db

CREATE DATABASE IF NOT EXISTS `klassichighdee_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `klassichighdee_db`;

-- Drop tables if they exist to allow clean installations
DROP TABLE IF EXISTS `orders`;
DROP TABLE IF EXISTS `shoes`;
DROP TABLE IF EXISTS `admins`;

-- 1. Admins Table
CREATE TABLE `admins` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(100) NOT NULL UNIQUE,
  `password_hash` VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Shoes Table
CREATE TABLE `shoes` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(255) NOT NULL UNIQUE,
  `price` DECIMAL(10,2) NOT NULL,
  `description` TEXT NOT NULL,
  `side_view_img` VARCHAR(255) NOT NULL,
  `top_view_img` VARCHAR(255) DEFAULT NULL,
  `sole_view_img` VARCHAR(255) DEFAULT NULL,
  `status` ENUM('draft', 'published') NOT NULL DEFAULT 'published',
  `type` VARCHAR(100) NOT NULL DEFAULT 'Loafers',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Orders Table
-- Stores customer name, whatsapp number, and target shoe
CREATE TABLE `orders` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `shoe_id` INT NOT NULL,
  `customer_name` VARCHAR(255) NOT NULL,
  `customer_whatsapp` VARCHAR(100) NOT NULL,
  `status` ENUM('pending', 'completed') NOT NULL DEFAULT 'pending',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`shoe_id`) REFERENCES `shoes`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed default administrator
-- Username: admin
-- Password: KlassicAtelier2026!
INSERT INTO `admins` (`username`, `password_hash`) VALUES
('admin', '$2y$12$IASzX50P0Hdlg3QTyWO7Q.u/JJJQ/MTlNGpPSVO/XFDlpgZPF1C2W');
