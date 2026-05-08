-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 08, 2026 at 06:55 PM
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
-- Database: `revive_it_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `ai_logs`
--

CREATE TABLE `ai_logs` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `scan_details` text DEFAULT NULL,
  `detected_brand` varchar(100) DEFAULT NULL,
  `confidence_level` decimal(5,2) DEFAULT NULL,
  `scan_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ai_logs`
--

INSERT INTO `ai_logs` (`id`, `product_id`, `scan_details`, `detected_brand`, `confidence_level`, `scan_date`) VALUES
(1, 20, 'Neural scan completed. Hardware node synchronized.', 'GENERIC', 0.95, '2026-05-08 16:09:41');

-- --------------------------------------------------------

--
-- Table structure for table `calls`
--

CREATE TABLE `calls` (
  `id` int(11) NOT NULL,
  `caller_id` int(11) NOT NULL,
  `receiver_id` int(11) NOT NULL,
  `call_type` enum('audio','video') NOT NULL,
  `status` enum('ringing','accepted','declined','missed') DEFAULT 'ringing',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `end_time` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `calls`
--

INSERT INTO `calls` (`id`, `caller_id`, `receiver_id`, `call_type`, `status`, `created_at`, `end_time`) VALUES
(1, 1, 3, 'audio', 'declined', '2026-05-06 11:40:19', NULL),
(2, 1, 3, 'video', 'declined', '2026-05-06 11:41:58', NULL),
(3, 1, 3, 'audio', 'declined', '2026-05-06 13:02:26', NULL),
(4, 1, 3, 'video', 'declined', '2026-05-06 13:02:44', NULL),
(5, 1, 3, 'video', 'declined', '2026-05-06 13:02:48', NULL),
(6, 1, 3, 'audio', 'declined', '2026-05-06 13:32:15', NULL),
(7, 3, 1, 'video', 'declined', '2026-05-06 13:33:32', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `added_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`id`, `user_id`, `product_id`, `added_at`) VALUES
(14, 3, 15, '2026-05-06 10:40:43'),
(15, 3, 16, '2026-05-08 15:58:10'),
(16, 3, 14, '2026-05-08 15:58:33'),
(17, 3, 1, '2026-05-08 16:14:20');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `icon` varchar(50) DEFAULT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `icon`, `description`) VALUES
(1, 'Cyber Tech', 'cpu', NULL),
(2, 'Elite Fashion', 'shirt', NULL),
(3, 'Footwear Architecture', 'footprints', NULL),
(4, 'Timepieces', 'watch', NULL),
(5, 'Artifacts', 'glasses', NULL),
(6, 'Living Nodes', 'home', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `sender_id` int(11) NOT NULL,
  `receiver_id` int(11) NOT NULL,
  `message_type` enum('text','image','audio','call') DEFAULT 'text',
  `message_text` text DEFAULT NULL,
  `file_path` varchar(255) DEFAULT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `sender_id`, `receiver_id`, `message_type`, `message_text`, `file_path`, `is_read`, `created_at`) VALUES
(1, 3, 1, 'text', 'hey', NULL, 1, '2026-05-06 10:48:56'),
(2, 3, 1, 'audio', '', 'voice_1778064545.webm', 1, '2026-05-06 10:49:05'),
(3, 3, 1, 'audio', '', 'voice_1778064873.webm', 1, '2026-05-06 10:54:33'),
(4, 3, 1, 'audio', '', 'voice_1778064885.webm', 1, '2026-05-06 10:54:45'),
(5, 1, 3, 'text', '✨', NULL, 1, '2026-05-06 11:11:31'),
(6, 1, 3, 'audio', '', 'VOICE_69fb21ff95e2e.webm', 1, '2026-05-06 11:11:59'),
(7, 1, 3, 'audio', '', 'VOICE_1778067441.webm', 1, '2026-05-06 11:37:21'),
(8, 1, 3, 'image', '', 'IMG_1778067517_a1667630-2048-4288-8104-dcc72bc02a03.png', 1, '2026-05-06 11:38:37'),
(9, 1, 3, 'image', '', 'IMG_1778071229_a1667630-2048-4288-8104-dcc72bc02a03.png', 1, '2026-05-06 12:40:29'),
(10, 1, 3, 'call', 'Neural Audio Call: Declined', NULL, 1, '2026-05-06 13:02:40'),
(11, 1, 3, 'audio', '', 'VOICE_1778074254.webm', 1, '2026-05-06 13:30:54'),
(12, 1, 3, 'audio', '', 'VOICE_1778074275.webm', 1, '2026-05-06 13:31:15'),
(13, 1, 3, 'image', '', 'IMG_1778074320_a1667630-2048-4288-8104-dcc72bc02a03.png', 1, '2026-05-06 13:32:00'),
(14, 1, 3, 'text', '😂', NULL, 1, '2026-05-06 13:32:11'),
(15, 1, 3, 'call', 'Neural Video Call: Accepted', NULL, 1, '2026-05-06 13:32:44'),
(16, 1, 3, 'call', 'Neural Video Call: Declined', NULL, 1, '2026-05-06 13:32:56'),
(17, 1, 3, 'call', 'Neural Video Call: Accepted', NULL, 1, '2026-05-06 13:33:06'),
(18, 1, 3, 'call', 'Neural Video Call: Declined', NULL, 1, '2026-05-06 13:33:12'),
(19, 1, 3, 'call', 'Neural Audio Call: Declined', NULL, 1, '2026-05-06 13:33:18'),
(20, 1, 3, 'call', 'Neural Audio Call: Declined', NULL, 1, '2026-05-06 13:33:39'),
(21, 3, 1, 'call', 'Neural Video Call: Accepted', NULL, 1, '2026-05-06 13:33:46'),
(22, 3, 1, 'call', 'Neural Video Call: Declined', NULL, 1, '2026-05-06 13:33:51'),
(23, 3, 1, 'text', 'hey', NULL, 1, '2026-05-06 13:35:27'),
(24, 1, 3, 'text', 'hello', NULL, 1, '2026-05-06 13:35:42');

-- --------------------------------------------------------

--
-- Table structure for table `message_reactions`
--

CREATE TABLE `message_reactions` (
  `id` int(11) NOT NULL,
  `message_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `emoji` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `message_reactions`
--

INSERT INTO `message_reactions` (`id`, `message_id`, `user_id`, `emoji`) VALUES
(1, 5, 1, '❤️'),
(3, 4, 1, '❤️'),
(4, 8, 1, '❤️'),
(6, 23, 1, '❤️');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `order_number` varchar(100) NOT NULL,
  `buyer_id` int(11) NOT NULL,
  `seller_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `total_price` decimal(10,2) DEFAULT 0.00,
  `final_price` decimal(12,2) NOT NULL,
  `shipping_address` text DEFAULT NULL,
  `status` enum('Processing','In Transit','Delivered','Cancelled') DEFAULT 'Processing',
  `delivery_eta` varchar(100) DEFAULT 'Pending Merchant Sync',
  `is_seen` tinyint(1) DEFAULT 0,
  `is_seen_buyer` tinyint(1) DEFAULT 0,
  `payment_status` enum('Escrow','Released','Refunded') DEFAULT 'Escrow',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `order_number`, `buyer_id`, `seller_id`, `product_id`, `total_price`, `final_price`, `shipping_address`, `status`, `delivery_eta`, `is_seen`, `is_seen_buyer`, `payment_status`, `created_at`) VALUES
(1, 'REV-69F9D41144A33', 3, 1, 18, 90.77, 90.77, NULL, 'Delivered', 'Node Received', 1, 1, 'Escrow', '2026-05-05 11:27:13'),
(3, 'REV-69FB1407BFB92', 3, 1, 9, 881.36, 881.36, NULL, 'Delivered', 'Node Received', 1, 1, 'Escrow', '2026-05-06 10:12:23'),
(4, 'REV-69FB1AB443C9A', 3, 1, 15, 502.89, 502.89, NULL, 'Cancelled', 'Protocol Aborted', 1, 1, 'Escrow', '2026-05-06 10:40:52'),
(5, 'REV-DIR-8D34EA', 3, 1, 15, 502.89, 0.00, NULL, 'Delivered', 'Node Received', 1, 1, 'Escrow', '2026-05-07 11:23:04');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `seller_id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `sub_category` varchar(100) DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `brand` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `original_price` decimal(12,2) DEFAULT NULL,
  `resale_price` decimal(12,2) NOT NULL,
  `ai_score` decimal(3,1) DEFAULT 0.0,
  `image_path` varchar(255) DEFAULT 'default_product.png',
  `status` enum('Available','Sold','Out of Stock') DEFAULT 'Available',
  `is_featured` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_on_sale` tinyint(1) DEFAULT 0,
  `discount_percentage` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `seller_id`, `category_id`, `sub_category`, `title`, `brand`, `description`, `original_price`, `resale_price`, `ai_score`, `image_path`, `status`, `is_featured`, `created_at`, `is_on_sale`, `discount_percentage`) VALUES
(1, 1, 3, NULL, 'Nike shoes', NULL, NULL, NULL, 100.00, 8.1, 'REV_f264faf4_1777561223.jpg', 'Available', 0, '2026-04-30 15:00:23', 1, 20),
(2, 1, 1, NULL, 'ANORID', NULL, NULL, NULL, 103.69, 9.0, 'REV_d9e10e9d_1777891104.jpg', 'Available', 0, '2026-05-04 10:38:24', 1, 2),
(3, 1, 2, NULL, 'BAG', NULL, NULL, NULL, 153.66, 9.8, 'REV_e740f250_1777891140.jpg', 'Available', 0, '2026-05-04 10:39:00', 0, 0),
(4, 1, 2, NULL, 'COAT', NULL, NULL, NULL, 196.86, 7.9, 'REV_770d0c89_1777891158.jpg', 'Available', 0, '2026-05-04 10:39:18', 0, 0),
(5, 1, 1, NULL, 'CAMERA', NULL, NULL, NULL, 110.28, 8.4, 'REV_26a931de_1777891176.jpg', 'Available', 0, '2026-05-04 10:39:36', 0, 0),
(6, 1, 6, NULL, 'COFFE MAKER', NULL, NULL, NULL, 86.20, 7.5, 'REV_0c3d44a9_1777891197.jpg', 'Available', 0, '2026-05-04 10:39:57', 0, 0),
(7, 1, 5, NULL, 'DENUM BAG', NULL, NULL, NULL, 196.74, 8.7, 'REV_b1099dbf_1777891221.jpg', 'Available', 0, '2026-05-04 10:40:21', 0, 0),
(8, 1, 6, NULL, 'ELECTRIC KATTEL', NULL, NULL, NULL, 149.52, 8.0, 'REV_2430ce57_1777891248.jpg', 'Available', 0, '2026-05-04 10:40:48', 0, 0),
(9, 1, 1, NULL, 'IPHONE', NULL, NULL, NULL, 881.36, 7.6, 'REV_b5c8e7c4_1777891269.jpg', 'Sold', 0, '2026-05-04 10:41:09', 0, 0),
(10, 1, 6, NULL, 'JUICER BLENDER', NULL, NULL, NULL, 81.02, 8.1, 'REV_ba7d8921_1777891288.jpg', 'Available', 0, '2026-05-04 10:41:28', 0, 0),
(11, 1, 5, NULL, 'LAMP', NULL, NULL, NULL, 46.32, 8.2, 'REV_f5207d2a_1777891320.jpg', 'Available', 0, '2026-05-04 10:42:00', 0, 0),
(12, 1, 1, NULL, 'LAPTOP', NULL, NULL, NULL, 498.83, 9.4, 'REV_f7cba7c1_1777891338.jpg', 'Available', 0, '2026-05-04 10:42:18', 0, 0),
(13, 1, 2, NULL, 'SHIRT', NULL, NULL, NULL, 117.43, 8.4, 'REV_7296ce27_1777891369.jpg', 'Available', 0, '2026-05-04 10:42:49', 0, 0),
(14, 1, 6, NULL, 'SOFA', NULL, NULL, NULL, 471.33, 7.5, 'REV_a88d5040_1777891391.jpg', 'Available', 0, '2026-05-04 10:43:11', 0, 0),
(15, 1, 4, NULL, 'SMART WATCH', NULL, NULL, NULL, 502.89, 7.5, 'REV_72982a61_1777891426.jpg', 'Sold', 0, '2026-05-04 10:43:46', 0, 0),
(16, 1, 4, NULL, 'WATCH', NULL, NULL, NULL, 949.49, 8.3, 'REV_0420689e_1777891447.jpg', 'Available', 0, '2026-05-04 10:44:07', 1, 10),
(18, 1, 1, NULL, 'WIRLESS', NULL, '', NULL, 90.77, 9.8, 'REV_1b484ed8_1777891527.jpg', 'Available', 0, '2026-05-04 10:45:27', 1, 10),
(20, 1, 1, NULL, 'WIRLESS EAR PHONES', 'GENERIC', 'Neural verification success. Hardware integrity verified at 9.5/10.', 200.00, 161.50, 9.5, 'REV_69fe0ac5d571f.jpg', 'Available', 0, '2026-05-08 16:09:41', 0, 0);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `user_type` enum('Buyer','Seller','Admin') DEFAULT 'Buyer',
  `interest` enum('Tech','Fashion','Sneakers','Watches','Accessories','Home','All') DEFAULT 'Tech',
  `profile_img` varchar(255) DEFAULT 'default_user.png',
  `bio` text DEFAULT NULL,
  `total_carbon_saved` decimal(12,2) DEFAULT 0.00,
  `total_revenue` decimal(12,2) DEFAULT 0.00,
  `trust_rating` decimal(2,1) DEFAULT 5.0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `wallet_id` varchar(100) DEFAULT NULL,
  `card_brand` varchar(50) DEFAULT 'Neural Card',
  `card_last4` varchar(4) DEFAULT NULL,
  `billing_address` text DEFAULT NULL,
  `payment_method` varchar(50) DEFAULT 'Neural Transfer'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `email`, `password`, `user_type`, `interest`, `profile_img`, `bio`, `total_carbon_saved`, `total_revenue`, `trust_rating`, `created_at`, `wallet_id`, `card_brand`, `card_last4`, `billing_address`, `payment_method`) VALUES
(1, 'Olexa Mart', 'Olexa@example.com', '$2y$10$yWthLKpuQzqTULb1xkYigOpQmhx2T8f4nAwoz1iJ4NCQiqyIUrTDW', 'Seller', 'All', 'neural_avatar_1_1777896674.png', 'Archivist of elite fashion. Curating high-end threads with a digital soul. Every piece is AI-verified for the next generation of icons.', 0.00, 0.00, 5.0, '2026-04-30 10:19:18', '0000 0000 0000 0001', 'Neural Card', NULL, 'water pump', 'Neural Card'),
(2, 'jimmy Aster', 'jimmy@example.com', '$2y$10$rPbfFAdKmLqQn4vkuHmKSO38BbAlkK2eYxL8ubobYpNm4CttdXeF.', 'Buyer', 'All', 'user_1777563797.jpg', NULL, 0.00, 0.00, 5.0, '2026-04-30 15:43:17', NULL, 'Neural Card', NULL, NULL, 'Neural Transfer'),
(3, 'jimmy Aster', 'example@example.com', '$2y$10$hITQ7haY7eeSOnWALuuKAeEST5CWs.1.Z0PzZb9Cb7zQOmCHi8j0K', 'Buyer', 'All', 'user_1777897921.jpg', 'buyer ', 0.00, 0.00, 5.0, '2026-05-04 12:32:01', '0000 0000 0000 0002', 'Neural Card', NULL, 'nothing', 'Neural Card');

-- --------------------------------------------------------

--
-- Table structure for table `watchlist`
--

CREATE TABLE `watchlist` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `watchlist`
--

INSERT INTO `watchlist` (`id`, `user_id`, `product_id`, `created_at`) VALUES
(26, 3, 15, '2026-05-06 10:40:46'),
(27, 3, 16, '2026-05-08 15:58:06'),
(29, 3, 14, '2026-05-08 15:58:43'),
(30, 3, 18, '2026-05-08 16:14:27');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `ai_logs`
--
ALTER TABLE `ai_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `calls`
--
ALTER TABLE `calls`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sender_id` (`sender_id`),
  ADD KEY `receiver_id` (`receiver_id`);

--
-- Indexes for table `message_reactions`
--
ALTER TABLE `message_reactions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_reaction` (`message_id`,`user_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `order_number` (`order_number`),
  ADD KEY `buyer_id` (`buyer_id`),
  ADD KEY `seller_id` (`seller_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `seller_id` (`seller_id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `watchlist`
--
ALTER TABLE `watchlist`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_product` (`user_id`,`product_id`),
  ADD KEY `product_id` (`product_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `ai_logs`
--
ALTER TABLE `ai_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `calls`
--
ALTER TABLE `calls`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `message_reactions`
--
ALTER TABLE `message_reactions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `watchlist`
--
ALTER TABLE `watchlist`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `messages_ibfk_1` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `messages_ibfk_2` FOREIGN KEY (`receiver_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`buyer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`seller_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `orders_ibfk_3` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`seller_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `products_ibfk_2` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`);

--
-- Constraints for table `watchlist`
--
ALTER TABLE `watchlist`
  ADD CONSTRAINT `watchlist_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `watchlist_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
