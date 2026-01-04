-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Jan 04, 2026 at 06:49 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `laravel`
--

-- --------------------------------------------------------

--
-- Table structure for table `carts`
--

CREATE TABLE `carts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` varchar(255) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `product_title` varchar(255) DEFAULT NULL,
  `product_id` varchar(255) DEFAULT NULL,
  `price` varchar(255) DEFAULT NULL,
  `quantity` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `carts`
--

INSERT INTO `carts` (`id`, `user_id`, `name`, `email`, `phone`, `address`, `product_title`, `product_id`, `price`, `quantity`, `image`, `created_at`, `updated_at`) VALUES
(2, '4', 'Buyer One', 'buyer1@gmail.com', '+1234567893', '111 Customer Road, Boston, MA 02101', '2024 BMW X5 xDrive40i', '2', '65900', '1', 'car1.jpeg', '2026-01-03 22:46:03', '2026-01-03 22:46:03'),
(3, '4', 'Buyer One', 'buyer1@gmail.com', '+1234567893', '111 Customer Road, Boston, MA 02101', '2023 Tesla Model 3 Performance', '1', '51990', '1', 'car.jpeg', '2026-01-03 22:46:14', '2026-01-03 22:46:14'),
(4, '4', 'Buyer One', 'buyer1@gmail.com', '+1234567893', '111 Customer Road, Boston, MA 02101', 'Premium Cotton T-Shirt Collection', '4', '19.99', '1', 'cloth.jpeg', '2026-01-03 22:46:19', '2026-01-03 22:46:19'),
(5, '4', 'Buyer One', 'buyer1@gmail.com', '+1234567893', '111 Customer Road, Boston, MA 02101', 'Home Office Workstation', '10', '549.99', '1', 'home3.jpeg', '2026-01-03 23:01:34', '2026-01-03 23:01:34');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `category_name`, `created_at`, `updated_at`) VALUES
(1, 'Véhicules', '2026-01-03 22:27:42', '2026-01-03 22:27:42'),
(2, 'Vêtements & Mode', '2026-01-03 22:27:42', '2026-01-03 22:27:42'),
(3, 'Maison & Jardin', '2026-01-03 22:27:42', '2026-01-03 22:27:42'),
(4, 'Électronique', '2026-01-03 22:27:42', '2026-01-03 22:27:42'),
(5, 'Meubles', '2026-01-03 22:27:42', '2026-01-03 22:27:42'),
(6, 'Livres & Médias', '2026-01-03 22:27:42', '2026-01-03 22:27:42'),
(7, 'Sports & Plein air', '2026-01-03 22:27:42', '2026-01-03 22:27:42'),
(8, 'Jouets & Jeux', '2026-01-03 22:27:42', '2026-01-03 22:27:42');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2014_10_12_200000_add_two_factor_columns_to_users_table', 1),
(4, '2019_08_19_000000_create_failed_jobs_table', 1),
(5, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(6, '2023_04_23_203544_create_sessions_table', 1),
(7, '2023_05_01_112737_create_categories_table', 1),
(8, '2023_05_01_125620_create_products_table', 1),
(9, '2023_05_03_185136_create_carts_table', 1),
(10, '2023_05_04_102600_create_orders_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `seller_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `address` text NOT NULL,
  `product_title` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `quantity` int(11) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `tracking_id` varchar(255) NOT NULL,
  `delivery_status` enum('pending','ongoing','completed','cancelled') NOT NULL DEFAULT 'pending',
  `payment_status` enum('pending','paid','cash_on_delivery') NOT NULL DEFAULT 'cash_on_delivery',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `seller_id`, `product_id`, `name`, `email`, `phone`, `address`, `product_title`, `price`, `quantity`, `image`, `tracking_id`, `delivery_status`, `payment_status`, `created_at`, `updated_at`) VALUES
(1, 4, 2, 1, 'Buyer One', 'buyer1@gmail.com', '+1234567893', '111 Customer Road, Boston, MA 02101', '2023 Tesla Model 3 Performance', 51990.00, 1, 'car.jpeg', 'TRKROIOJZUMFW', 'pending', 'cash_on_delivery', '2026-01-01 22:27:42', '2026-01-03 22:27:42'),
(2, 4, 2, 4, 'Buyer One', 'buyer1@gmail.com', '+1234567893', '111 Customer Road, Boston, MA 02101', 'Premium Cotton T-Shirt Collection', 59.97, 3, 'cloth.jpeg', 'TRKYLUMB0QSI3', 'ongoing', 'cash_on_delivery', '2026-01-02 22:27:42', '2026-01-03 22:27:42'),
(3, 5, 3, 7, 'Buyer Two', 'buyer2@gmail.com', '+1234567894', '222 Shopper Lane, Seattle, WA 98101', 'Modern Living Room Furniture Set', 999.99, 1, 'home.jpeg', 'TRKVOJWHSKBVZ', 'completed', 'paid', '2025-12-29 22:27:42', '2026-01-03 22:27:42'),
(4, 5, 3, 9, 'Buyer Two', 'buyer2@gmail.com', '+1234567894', '222 Shopper Lane, Seattle, WA 98101', 'Contemporary Dining Set', 699.99, 1, 'home2.jpeg', 'TRKLYUBYLX76K', 'pending', 'cash_on_delivery', '2026-01-03 16:27:42', '2026-01-03 22:27:42'),
(5, 4, 2, 1, 'Buyer One', 'buyer1@gmail.com', '+1234567893', '111 Customer Road, Boston, MA 02101', '2023 Tesla Model 3 Performance', 103980.00, 2, 'car.jpeg', 'TRK9UAFQCUWWH', 'pending', 'cash_on_delivery', '2026-01-03 22:41:22', '2026-01-03 22:41:22');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `seller_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `category` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `discount_price` decimal(10,2) DEFAULT NULL,
  `quantity` int(11) NOT NULL DEFAULT 0,
  `image` varchar(255) NOT NULL,
  `tags` varchar(255) DEFAULT NULL,
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `seller_id`, `title`, `description`, `category`, `price`, `discount_price`, `quantity`, `image`, `tags`, `status`, `created_at`, `updated_at`) VALUES
(1, 2, 'Tesla Model 3 Performance 2023', 'Tesla Model 3 Performance neuve avec système Autopilot avancé.', 'Véhicules', 54990.00, 51990.00, 0, 'car.jpeg', 'électrique, tesla, voiture, berline, performance, écologique', 'approved', '2026-01-03 22:27:42', '2026-01-04 17:41:36'),
(2, 2, 'BMW X5 xDrive40i 2024', 'SUV de luxe avec sièges en cuir premium et toit panoramique.', 'Véhicules', 68900.00, 65900.00, 1, 'car1.jpeg', 'bmw, suv, luxe, voiture familiale, premium', 'approved', '2026-01-03 22:27:42', '2026-01-04 17:41:36'),
(3, 2, 'Mercedes-Benz Classe C 2023', 'Berline élégante et sophistiquée avec système MBUX avancé.', 'Véhicules', 47500.00, 44500.00, 4, 'car3.jpeg', 'mercedes, berline, luxe, allemand, premium', 'approved', '2026-01-03 22:27:42', '2026-01-04 17:41:36'),
(4, 2, 'Collection de T-shirts en Coton Premium', 'T-shirts 100 % coton biologique disponibles en plusieurs couleurs.', 'Vêtements & Mode', 29.99, 19.99, 149, 'cloth.jpeg', 'tshirt, coton, décontracté, confortable, biologique', 'approved', '2026-01-03 22:27:42', '2026-01-04 17:41:45'),
(5, 2, 'Collection de Robes de Créateur', 'Robes élégantes de créateur pour occasions spéciales.', 'Vêtements & Mode', 149.99, 99.99, 75, 'clothes1.jpeg', 'robe, formel, créateur, élégant, soirée', 'approved', '2026-01-03 22:27:42', '2026-01-04 17:41:45'),
(6, 3, 'Ensemble Chemise & Pantalon Décontracté', 'Tenue décontractée moderne avec tissu de qualité premium.', 'Vêtements & Mode', 89.99, 69.99, 100, 'clothes2.jpeg', 'décontracté, ensemble, chemise, pantalon, confortable', 'approved', '2026-01-03 22:27:42', '2026-01-04 17:41:45'),
(7, 3, 'Ensemble de Salon Moderne', 'Mobilier de salon complet comprenant canapé et accessoires.', 'Maison & Jardin', 1299.99, 999.99, 15, 'home.jpeg', 'meubles, salon, canapé, moderne, décoration', 'approved', '2026-01-03 22:27:42', '2026-01-04 17:41:56'),
(8, 3, 'Ensemble de Chambre de Luxe', 'Mobilier de chambre complet avec lit king-size.', 'Maison & Jardin', 2499.99, 1999.99, 10, 'home1.jpeg', 'chambre, lit, meubles, luxe, matelas', 'approved', '2026-01-03 22:27:42', '2026-01-04 17:41:56'),
(9, 3, 'Ensemble de Salle à Manger Contemporain', 'Table à manger élégante avec 6 chaises en bois massif.', 'Maison & Jardin', 899.99, 699.99, 20, 'home2.jpeg', 'salle à manger, table, chaises, meubles, famille', 'approved', '2026-01-03 22:27:42', '2026-01-04 17:41:56'),
(10, 3, 'Poste de Travail pour Bureau à Domicile', 'Installation complète de bureau avec bureau ergonomique.', 'Maison & Jardin', 699.99, 549.99, 24, 'home1.jpeg', 'bureau, chaise, poste de travail, ergonomique', 'approved', '2026-01-03 22:27:42', '2026-01-04 17:41:56'),
(11, 3, 'Mobilier de Terrasse Extérieure', 'Salon de jardin résistant aux intempéries avec coussins.', 'Maison & Jardin', 1599.99, 1299.99, 12, 'home1.jpeg', 'extérieur, terrasse, jardin, meubles, résistant', 'approved', '2026-01-03 22:27:42', '2026-01-04 17:41:56');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('uH3quatiyVh8B12I9ksUzcFMHXe48ANq1qF2vKJU', 4, '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiS2UxSjVYMGJnV3FnS012b0dQYml2SWlHTkdLWWtQT29ueWlYZjRUNiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzk6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9wcm9kdWN0X2RldGFpbHMvMiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjQ7czoyMToicGFzc3dvcmRfaGFzaF9zYW5jdHVtIjtzOjYwOiIkMnkkMTAkclVYWjVsOWNSRmU1RlFVOXdVa0hiLkZQa2p4R3IuR0ttT1pmTDdlY2l1Z3JYUEV2SHNrZnkiO30=', 1767548944),
('Yxiei5EwH1va2E2vth54z9S0QWoxSJM06qVgd14o', 1, '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiM01ka0F6WUc5UjY3Y3FOMGZQQ085Z1g1WmEzaGhYSW1wV3BPQkFlTCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzM6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC91c2VyL2xvZ291dCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1767548400);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `usertype` varchar(255) NOT NULL DEFAULT '0',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `two_factor_secret` text DEFAULT NULL,
  `two_factor_recovery_codes` text DEFAULT NULL,
  `two_factor_confirmed_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `current_team_id` bigint(20) UNSIGNED DEFAULT NULL,
  `profile_photo_path` varchar(2048) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `address`, `usertype`, `email_verified_at`, `password`, `two_factor_secret`, `two_factor_recovery_codes`, `two_factor_confirmed_at`, `remember_token`, `current_team_id`, `profile_photo_path`, `created_at`, `updated_at`) VALUES
(1, 'Ayoub Mharek', 'softdev.571@gmail.com', '1234567890', 'Admin Office', '2', '2026-01-03 22:27:42', '$2y$10$quLrzu4BEDpxZFNi212Z4e3HV2PJ9KQUJev7ohcg6pIqQ2.0X8bWC', NULL, NULL, NULL, NULL, NULL, NULL, '2026-01-03 22:27:42', '2026-01-03 22:27:42'),
(2, 'Seller One', 'seller1@gmail.com', '+1234567891', '456 Seller Street, Los Angeles, CA 90001', '1', '2026-01-03 22:27:42', '$2y$10$su01gDVpT5bbRU9Wdn0exeIVF9a0ZpfbDJknMSdX/HmtPZui5QiYy', NULL, NULL, NULL, NULL, NULL, NULL, '2026-01-03 22:27:42', '2026-01-03 22:27:42'),
(3, 'Seller Two', 'seller2@gmail.com', '+1234567892', '789 Vendor Avenue, Miami, FL 33101', '1', '2026-01-03 22:27:42', '$2y$10$S6uwI.7m/waZ5SQ0yMOjguQP2QCL4LAzJxH4FI/xO5DywjlYOySD.', NULL, NULL, NULL, NULL, NULL, NULL, '2026-01-03 22:27:42', '2026-01-03 22:27:42'),
(4, 'Buyer One', 'buyer1@gmail.com', '+1234567893', '111 Customer Road, Boston, MA 02101', '0', '2026-01-03 22:27:42', '$2y$10$rUXZ5l9cRFe5FQU9wUkHb.FPkjxGr.GKmOZfL7eciugrXPEvHskfy', NULL, NULL, NULL, NULL, NULL, NULL, '2026-01-03 22:27:42', '2026-01-03 22:27:42'),
(5, 'Buyer Two', 'buyer2@gmail.com', '+1234567894', '222 Shopper Lane, Seattle, WA 98101', '0', '2026-01-03 22:27:42', '$2y$10$mdRAffLKkbskuHc32wFNzukKZ1I/TyXxc84yAAmRJsFut7/GLfjs6', NULL, NULL, NULL, NULL, NULL, NULL, '2026-01-03 22:27:42', '2026-01-03 22:27:42');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `carts`
--
ALTER TABLE `carts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `orders_tracking_id_unique` (`tracking_id`),
  ADD KEY `orders_user_id_foreign` (`user_id`),
  ADD KEY `orders_seller_id_foreign` (`seller_id`),
  ADD KEY `orders_product_id_foreign` (`product_id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `products_seller_id_foreign` (`seller_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `carts`
--
ALTER TABLE `carts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `orders_seller_id_foreign` FOREIGN KEY (`seller_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_seller_id_foreign` FOREIGN KEY (`seller_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
