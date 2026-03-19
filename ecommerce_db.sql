-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 19, 2026 at 07:16 PM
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
-- Database: `ecommerce_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `session_id` varchar(100) DEFAULT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `shipping_address` text NOT NULL,
  `phone` varchar(20) NOT NULL,
  `payment_method` varchar(50) DEFAULT NULL,
  `order_status` enum('pending','processing','shipped','delivered','cancelled') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `total_amount`, `shipping_address`, `phone`, `payment_method`, `order_status`, `created_at`) VALUES
(1, 3, 81.99, '123 Main Street, Riyadh, Saudi Arabia', '+966 506940518', 'cash', 'delivered', '2026-03-15 12:01:03'),
(11, 3, 27.49, 'ads, das, ads dsa, EG', 'asd', 'cash', 'pending', '2026-03-18 13:22:47'),
(12, 3, 1388.20, 'adsa, ad, asd dsad, EG', 'asd', 'bank', 'cancelled', '2026-03-18 17:38:49'),
(13, 7, 442.99, '123 Main Street, Riyadh, Saudi Arabia', '+966 505069697', 'card', 'delivered', '2026-03-02 16:50:18'),
(14, 7, 309.99, '123 Main Street, Riyadh, Saudi Arabia', '+966 508847330', 'bank', 'cancelled', '2026-03-13 16:50:18'),
(15, 7, 216.99, '123 Main Street, Riyadh, Saudi Arabia', '+966 507611904', 'card', 'shipped', '2026-02-17 16:50:18'),
(16, 8, 291.99, '123 Main Street, Riyadh, Saudi Arabia', '+966 501099730', 'cash', 'delivered', '2026-03-03 17:42:33'),
(17, 8, 58.99, '123 Main Street, Riyadh, Saudi Arabia', '+966 508481303', 'paypal', 'processing', '2026-03-08 17:42:33'),
(18, 8, 394.99, '123 Main Street, Riyadh, Saudi Arabia', '+966 509202976', 'card', 'delivered', '2026-03-13 17:42:33'),
(19, 7, 119.89, 'dasd, ads, ads ads, SA', '0123456789', 'cash', 'pending', '2026-03-18 19:07:49');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `product_name` varchar(200) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `product_name`, `quantity`, `price`, `subtotal`) VALUES
(1, 11, 23, 'Opna Womens Moisture Wicking Shirt', 2, 7.95, 15.90),
(2, 12, 13, 'WD 2TB Elements Portable External Hard Drive', 1, 64.00, 64.00),
(3, 12, 17, 'Acer SB220Q 21.5 Inch Full HD Monitor', 2, 599.00, 1198.00),
(4, 13, 11, 'White Gold Plated Princess Ring', 3, 9.99, 29.97),
(5, 14, 18, 'Samsung 49 Inch Curved Gaming Monitor', 1, 999.99, 999.99),
(6, 14, 5, 'Fjallraven - Foldsack No. 1 Backpack, Fits 15 Laptops', 2, 109.95, 219.90),
(7, 14, 10, 'Solid Gold Petite Micropave', 1, 168.00, 168.00),
(8, 15, 7, 'Mens Cotton Jacket', 1, 55.99, 55.99),
(9, 16, 14, 'SanDisk SSD PLUS 1TB Internal SSD', 3, 109.00, 327.00),
(10, 16, 2, 'هاتف ذكي', 2, 699.99, 1399.98),
(11, 16, 20, 'Lock and Love Womens Faux Leather Jacket', 1, 29.95, 29.95),
(12, 17, 4, 'ساعة ذكية', 1, 199.99, 199.99),
(13, 18, 6, 'Mens Casual Premium Slim Fit T-Shirts', 3, 22.30, 66.90),
(14, 18, 10, 'Solid Gold Petite Micropave', 2, 168.00, 336.00),
(15, 19, 49, 'Elegant Glass Tumbler Set', 2, 50.00, 100.00),
(16, 19, 34, 'Red Nail Polish', 1, 8.99, 8.99);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `category` varchar(50) DEFAULT NULL,
  `stock` int(11) DEFAULT 0,
  `featured` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `description`, `price`, `image`, `category`, `stock`, `featured`, `created_at`) VALUES
(1, 'لابتوب احترافي', 'لابتوب عالي الأداء بمعالج Intel Core i7 وذاكرة 16GB رام', 1299.99, 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=500', 'electronics', 10, 1, '2026-03-16 18:21:53'),
(2, 'هاتف ذكي', 'هاتف بشاشة AMOLED وكاميرا 108 ميجابكسل', 699.99, 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?w=500', 'electronics', 15, 1, '2026-03-16 18:21:53'),
(3, 'سماعات لاسلكية', 'سماعات بلوتوث مع عزل الضوضاء', 89.99, 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=500', 'accessories', 25, 1, '2026-03-16 18:21:53'),
(4, 'ساعة ذكية', 'ساعة رياضية متعددة الوظائف', 199.99, 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=500', 'accessories', 8, 0, '2026-03-16 18:21:53'),
(5, 'Fjallraven - Foldsack No. 1 Backpack, Fits 15 Laptops', 'Your perfect pack for everyday use and walks in the forest. Stash your laptop (up to 15 inches) in the padded sleeve.', 109.95, 'https://fakestoreapi.com/img/81fPKd-2AYL._AC_SL1500_t.png', 'men clothing', 34, 1, '2026-03-16 20:30:33'),
(6, 'Mens Casual Premium Slim Fit T-Shirts', 'Slim-fitting style, contrast raglan long sleeve, three-button henley placket, light weight & soft fabric.', 22.30, 'https://fakestoreapi.com/img/71-3HjGNDUL._AC_SY879._SX._UX._SY._UY_t.png', 'men clothing', 52, 0, '2026-03-16 20:30:33'),
(7, 'Mens Cotton Jacket', 'Great outerwear jackets for Spring/Autumn/Winter suitable for hiking, camping and traveling.', 55.99, 'https://fakestoreapi.com/img/71li-ujtlUL._AC_UX679_t.png', 'men clothing', 27, 1, '2026-03-16 20:30:33'),
(8, 'Mens Casual Slim Fit', 'The color could be slightly different between on the screen and in practice.', 15.99, 'https://fakestoreapi.com/img/71YXzeOuslL._AC_UY879_t.png', 'men clothing', 66, 0, '2026-03-16 20:30:33'),
(9, 'John Hardy Womens Legends Naga Bracelet', 'Inspired by the mythical water dragon that protects the ocean pearl.', 695.00, 'https://fakestoreapi.com/img/71pWzhdJNwL._AC_UL640_QL65_ML3_t.png', 'jewelery', 8, 1, '2026-03-16 20:30:33'),
(10, 'Solid Gold Petite Micropave', 'Satisfaction Guaranteed. Return or exchange any order within 30 days.', 168.00, 'https://fakestoreapi.com/img/61sbMiUnoGL._AC_UL640_QL65_ML3_t.png', 'jewelery', 15, 0, '2026-03-16 20:30:33'),
(11, 'White Gold Plated Princess Ring', 'Classic created wedding engagement solitaire diamond promise ring.', 9.99, 'https://fakestoreapi.com/img/71YAIFU48IL._AC_UL640_QL65_ML3_t.png', 'jewelery', 74, 1, '2026-03-16 20:30:33'),
(12, 'Pierced Owl Rose Gold Plated Earrings', 'Rose gold plated double flared tunnel plug earrings made of stainless steel.', 10.99, 'https://fakestoreapi.com/img/51UDEzMJVpL._AC_UL640_QL65_ML3_t.png', 'jewelery', 41, 0, '2026-03-16 20:30:33'),
(13, 'WD 2TB Elements Portable External Hard Drive', 'USB 3.0 and USB 2.0 compatibility with fast data transfers.', 64.00, 'https://fakestoreapi.com/img/61IBBVJvSDL._AC_SY879_t.png', 'electronics', 23, 1, '2026-03-16 20:30:33'),
(14, 'SanDisk SSD PLUS 1TB Internal SSD', 'Easy upgrade for faster boot up and application load.', 109.00, 'https://fakestoreapi.com/img/61U7T1koQqL._AC_SX679_t.png', 'electronics', 19, 0, '2026-03-16 20:30:33'),
(15, 'Silicon Power 256GB SSD 3D NAND', 'High transfer speeds and improved system performance.', 109.00, 'https://fakestoreapi.com/img/71kWymZ+c+L._AC_SX679_t.png', 'electronics', 36, 1, '2026-03-16 20:30:33'),
(16, 'WD 4TB Gaming Drive for Playstation', 'Expand your PS4 gaming experience with portable storage.', 114.00, 'https://fakestoreapi.com/img/61mtL65D4cL._AC_SX679_t.png', 'electronics', 12, 0, '2026-03-16 20:30:33'),
(17, 'Acer SB220Q 21.5 Inch Full HD Monitor', 'Ultra-thin IPS display with 75Hz refresh rate.', 599.00, 'https://fakestoreapi.com/img/81QpkIctqPL._AC_SX679_t.png', 'electronics', 9, 1, '2026-03-16 20:30:33'),
(18, 'Samsung 49 Inch Curved Gaming Monitor', 'Super ultrawide curved gaming monitor with QLED technology.', 999.99, 'https://fakestoreapi.com/img/81Zt42ioCgL._AC_SX679_t.png', 'electronics', 6, 1, '2026-03-16 20:30:33'),
(19, 'BIYLACLESEN Womens 3-in-1 Snowboard Jacket', 'Detachable liner and adjustable hood for cold weather.', 56.99, 'https://fakestoreapi.com/img/51Y5NI-I5jL._AC_UX679_t.png', 'women clothing', 48, 0, '2026-03-16 20:30:33'),
(20, 'Lock and Love Womens Faux Leather Jacket', 'Stylish faux leather jacket with removable hood.', 29.95, 'https://fakestoreapi.com/img/81XH0e8fefL._AC_UY879_t.png', 'women clothing', 53, 1, '2026-03-16 20:30:33'),
(22, 'MBJ Womens Short Sleeve Boat Neck', 'Lightweight fabric with stretch for comfort.', 9.85, 'https://fakestoreapi.com/img/71z3kpMAYsL._AC_UY879_t.png', 'women clothing', 61, 1, '2026-03-16 20:30:33'),
(23, 'Opna Womens Moisture Wicking Shirt', 'Breathable polyester fabric that keeps moisture away.', 7.95, 'https://fakestoreapi.com/img/51eg55uWmdL._AC_UX679_t.png', 'women clothing', 72, 0, '2026-03-16 20:30:33'),
(24, 'DANVOUY Womens Casual Cotton T-Shirt', 'Casual short sleeve V-neck fashion tee.', 12.99, 'https://fakestoreapi.com/img/61pHAEJ4NML._AC_UX679_t.png', 'women clothing', 58, 1, '2026-03-16 20:30:33'),
(30, 'Essence Mascara Lash Princess', 'The Essence Mascara Lash Princess is a popular mascara known for its volumizing and lengthening effects.', 9.99, 'https://cdn.dummyjson.com/product-images/beauty/essence-mascara-lash-princess/thumbnail.webp', 'beauty', 99, 0, '2026-03-18 18:57:50'),
(31, 'Eyeshadow Palette with Mirror', 'The Eyeshadow Palette with Mirror offers a versatile range of eyeshadow shades.', 19.99, 'https://cdn.dummyjson.com/product-images/beauty/eyeshadow-palette-with-mirror/thumbnail.webp', 'beauty', 34, 0, '2026-03-18 18:57:50'),
(32, 'Powder Canister', 'The Powder Canister is a finely milled setting powder designed to set makeup.', 14.99, 'https://cdn.dummyjson.com/product-images/beauty/powder-canister/thumbnail.webp', 'beauty', 89, 1, '2026-03-18 18:57:50'),
(33, 'Red Lipstick', 'The Red Lipstick is a classic and bold choice for adding a pop of color.', 12.99, 'https://cdn.dummyjson.com/product-images/beauty/red-lipstick/thumbnail.webp', 'beauty', 91, 1, '2026-03-18 18:57:50'),
(34, 'Red Nail Polish', 'The Red Nail Polish offers a rich and glossy red hue.', 8.99, 'https://cdn.dummyjson.com/product-images/beauty/red-nail-polish/thumbnail.webp', 'beauty', 79, 1, '2026-03-18 18:57:50'),
(35, 'Calvin Klein CK One', 'CK One by Calvin Klein is a classic unisex fragrance.', 49.99, 'https://cdn.dummyjson.com/product-images/fragrances/calvin-klein-ck-one/thumbnail.webp', 'fragrances', 29, 1, '2026-03-18 18:57:50'),
(36, 'Chanel Coco Noir Eau De', 'Coco Noir by Chanel is an elegant and mysterious fragrance.', 129.99, 'https://cdn.dummyjson.com/product-images/fragrances/chanel-coco-noir-eau-de/thumbnail.webp', 'fragrances', 58, 1, '2026-03-18 18:57:50'),
(37, 'Dior J\'adore', 'J\'adore by Dior is a luxurious and floral fragrance.', 89.99, 'https://cdn.dummyjson.com/product-images/fragrances/dior-j\'adore/thumbnail.webp', 'fragrances', 98, 0, '2026-03-18 18:57:50'),
(38, 'Dolce Shine Eau de', 'Dolce Shine by Dolce & Gabbana is a vibrant fruity fragrance.', 69.99, 'https://cdn.dummyjson.com/product-images/fragrances/dolce-shine-eau-de/thumbnail.webp', 'fragrances', 4, 0, '2026-03-18 18:57:50'),
(39, 'Gucci Bloom Eau de', 'Gucci Bloom is a floral and captivating fragrance.', 79.99, 'https://cdn.dummyjson.com/product-images/fragrances/gucci-bloom-eau-de/thumbnail.webp', 'fragrances', 91, 0, '2026-03-18 18:57:50'),
(40, 'Classic Red Baseball Cap', 'Elevate your casual wardrobe with this timeless red baseball cap.', 35.00, 'https://i.imgur.com/cBuLvBi.jpeg', 'Clothes', 50, 0, '2026-03-18 19:00:53'),
(41, 'Classic High-Waisted Athletic Shorts', 'Stay comfortable and stylish with high-waisted athletic shorts.', 43.00, 'https://i.imgur.com/eGOUveI.jpeg', 'Clothes', 30, 0, '2026-03-18 19:00:53'),
(42, 'Classic Heather Gray Hoodie', 'Stay cozy with this soft and durable hoodie.', 69.00, 'https://i.imgur.com/cHddUCu.jpeg', 'Clothes', 25, 1, '2026-03-18 19:00:53'),
(43, 'Classic Black Baseball Cap', 'Timeless black baseball cap with adjustable strap.', 58.00, 'https://i.imgur.com/KeqG6r4.jpeg', 'Clothes', 40, 1, '2026-03-18 19:00:53'),
(44, 'Classic Comfort Fit Joggers', 'Comfortable joggers with elastic waistband and pockets.', 25.00, 'https://i.imgur.com/ZKGofuB.jpeg', 'Clothes', 60, 0, '2026-03-18 19:00:53'),
(45, 'Sleek White & Orange Wireless Gaming Controller', 'Wireless controller designed for precision and comfort.', 69.00, 'https://i.imgur.com/ZANVnHE.jpeg', 'Electronics', 15, 1, '2026-03-18 19:00:53'),
(46, 'Sleek Comfort-Fit Over-Ear Headphones', 'Comfortable headphones with immersive sound.', 28.00, 'https://i.imgur.com/SolkFEB.jpeg', 'Electronics', 35, 0, '2026-03-18 19:00:53'),
(47, 'Modern Ergonomic Office Chair', 'Ergonomic chair with adjustable height and comfort.', 71.00, 'https://i.imgur.com/3dU0m72.jpeg', 'Furniture', 20, 1, '2026-03-18 19:00:53'),
(48, 'Futuristic Holographic Soccer Cleats', 'Lightweight soccer cleats with holographic finish.', 39.00, 'https://i.imgur.com/qNOjJje.jpeg', 'Shoes', 45, 0, '2026-03-18 19:00:53'),
(49, 'Elegant Glass Tumbler Set 123', 'Modern glass tumbler set for everyday use. dsadsa', 50.00, 'https://i.imgur.com/TF0pXdL.jpg', 'electronics', 55, 0, '2026-03-18 19:00:53');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `role` enum('admin','customer') DEFAULT 'customer',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `phone`, `address`, `role`, `created_at`) VALUES
(3, 'Mohamed', 'test@gamil.com', '$2y$10$DrvNxvzGrv8Ct6Ir7sdqo.o..MquwA.ICUY3PLtHkPCXkaEsdR.iK', '010338793885', 'يسشي', 'customer', '2026-03-18 10:11:17'),
(4, 'Mohamed', 'testa@gamil.com', '$2y$10$keNHh7ifnjGmMP1S37.PN..We2cgobAoL8pZw1H/1x4iq4VCpOC9C', '', '', 'customer', '2026-03-18 11:52:43'),
(7, 'Admin', 'admin@mystore.com', '$2y$10$bc6bR9c4gHkm9K6ZNpwwO.PJWnf0pe4u/csMljrtOSo0ufKVCwJWy', NULL, NULL, 'admin', '2026-03-18 17:46:04'),
(8, 'Mohamed', 'test123@gamil.com', '$2y$10$f4kM6Eef4vUUX0R447C0Aug4dplbIJiKBCKCLpg4u1d7xoga.zRG2', '01033879385', 'asdads', 'admin', '2026-03-18 18:41:04'),
(9, 'Mohamed', 'test123123@gamil.com', '$2y$10$lsQhwxRv9QWks01ZlHUQF.ixGY4MiJXHrupfgjhWdt9Zf0qcq.j.C', NULL, NULL, 'customer', '2026-03-19 14:29:11');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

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
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=50;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
