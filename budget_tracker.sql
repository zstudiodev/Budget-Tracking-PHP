-- Budget Tracker Database SQL Dump
-- Database: budget_tracker
-- Created: 2025

-- --------------------------------------------------------

-- Create Database
CREATE DATABASE IF NOT EXISTS `budget_tracker`;
USE `budget_tracker`;

-- --------------------------------------------------------

-- Table structure for table `users`
-- Stores user account information

CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

-- Table structure for table `expenses`
-- Stores individual expense records

CREATE TABLE IF NOT EXISTS `expenses` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `item_name` varchar(100) NOT NULL,
  `category` varchar(50) NOT NULL,
  `amount` decimal(10, 2) NOT NULL,
  `expense_date` date NOT NULL,
  `receipt_path` varchar(255),
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `expense_date` (`expense_date`),
  KEY `category` (`category`),
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

-- Table structure for table `budgets`
-- Stores monthly budget limits for each user

CREATE TABLE IF NOT EXISTS `budgets` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `monthly_limit` decimal(10, 2) NOT NULL,
  `month_year` varchar(7) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_month` (`user_id`, `month_year`),
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

-- Sample data for demonstration purposes

-- Insert a sample user (password: password123)
INSERT INTO `users` (`username`, `password`) VALUES
('demouser', '$2y$10$YIjlrDJVJXfq8Z5K7Z5Z.uqKqKqKqKqKqKqKqKqKqKqKqKqKqKqKq');

-- Insert sample expenses
INSERT INTO `expenses` (`user_id`, `item_name`, `category`, `amount`, `expense_date`) VALUES
(1, 'Grocery Shopping', 'Food', 65.50, '2025-11-15'),
(1, 'Gas Fill-up', 'Transportation', 45.00, '2025-11-14'),
(1, 'Movie Tickets', 'Entertainment', 30.00, '2025-11-13'),
(1, 'Electric Bill', 'Utilities', 120.00, '2025-11-10'),
(1, 'Restaurant Dinner', 'Food', 55.75, '2025-11-12');

-- Insert sample budget
INSERT INTO `budgets` (`user_id`, `monthly_limit`, `month_year`) VALUES
(1, 500.00, '2025-11');

-- --------------------------------------------------------

-- Indexes for better query performance

ALTER TABLE `expenses` ADD INDEX `idx_user_date` (`user_id`, `expense_date`);
ALTER TABLE `expenses` ADD INDEX `idx_user_category_date` (`user_id`, `category`, `expense_date`);

-- --------------------------------------------------------
-- End of SQL dump
