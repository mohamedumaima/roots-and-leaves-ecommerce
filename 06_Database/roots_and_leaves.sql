-- ============================================================================
-- Roots & Leaves – Nursery and Agro Equipment E-Commerce Website
-- Unit 09: Web Design and Development (Task 3 – Criterion P5)
-- Student: M L Umaima (ID: col62825)
-- Database Engine: MySQL-compatible MariaDB (InnoDB, utf8mb4)
-- Description: Complete relational database schema (3NF), foreign key
--              constraints, safe verification views, and fictional demo data.
-- ============================================================================

SET NAMES utf8mb4;
SET time_zone = '+05:30';

CREATE DATABASE IF NOT EXISTS `roots_and_leaves`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `roots_and_leaves`;

-- Drop views and tables in reverse dependency order for clean re-imports
DROP VIEW IF EXISTS `v_order_summary`;
DROP VIEW IF EXISTS `v_users_public`;
DROP TABLE IF EXISTS `order_items`;
DROP TABLE IF EXISTS `orders`;
DROP TABLE IF EXISTS `products`;
DROP TABLE IF EXISTS `categories`;
DROP TABLE IF EXISTS `users`;

-- ============================================================================
-- 1. TABLE: users
-- Stores registered customers and authorised store administrators (UC01, UC02)
-- ============================================================================
CREATE TABLE `users` (
  `user_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `full_name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `phone` VARCHAR(15) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `role` ENUM('customer', 'admin') NOT NULL DEFAULT 'customer',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `uq_users_email` (`email`),
  KEY `idx_users_role` (`role`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 2. TABLE: categories
-- Product taxonomy managed by administrators (UC03, UC09, BR11)
-- ============================================================================
CREATE TABLE `categories` (
  `category_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `category_name` VARCHAR(80) NOT NULL,
  `slug` VARCHAR(80) NOT NULL,
  `description` VARCHAR(255) DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`category_id`),
  UNIQUE KEY `uq_categories_name` (`category_name`),
  UNIQUE KEY `uq_categories_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 3. TABLE: products
-- Nursery plants, seedlings, gardening tools and agro equipment (UC03, UC04, UC08)
-- ON DELETE RESTRICT enforces BR11 (cannot delete a category containing products)
-- ============================================================================
CREATE TABLE `products` (
  `product_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `category_id` INT UNSIGNED NOT NULL,
  `product_name` VARCHAR(120) NOT NULL,
  `description` TEXT DEFAULT NULL,
  `care_guide` TEXT DEFAULT NULL,
  `price` DECIMAL(10,2) NOT NULL,
  `stock_qty` INT NOT NULL DEFAULT 0,
  `icon_emoji` VARCHAR(16) NOT NULL DEFAULT '🌱',
  `image_path` VARCHAR(255) DEFAULT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`product_id`),
  KEY `idx_products_category` (`category_id`),
  KEY `idx_products_active_stock` (`is_active`, `stock_qty`),
  KEY `idx_products_name` (`product_name`),
  CONSTRAINT `fk_products_category`
    FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`)
    ON DELETE RESTRICT
    ON UPDATE CASCADE,
  CONSTRAINT `chk_products_price` CHECK (`price` > 0),
  CONSTRAINT `chk_products_stock` CHECK (`stock_qty` >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 4. TABLE: orders
-- Customer Cash on Delivery (COD) orders (UC06, UC07, UC10, BR05, BR06, BR09)
-- ============================================================================
CREATE TABLE `orders` (
  `order_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `order_ref` VARCHAR(20) NOT NULL,
  `user_id` INT UNSIGNED NOT NULL,
  `recipient_name` VARCHAR(100) NOT NULL,
  `delivery_phone` VARCHAR(15) NOT NULL,
  `delivery_address` VARCHAR(255) NOT NULL,
  `delivery_city` VARCHAR(80) NOT NULL,
  `delivery_notes` VARCHAR(255) DEFAULT NULL,
  `payment_method` VARCHAR(30) NOT NULL DEFAULT 'Cash on Delivery',
  `subtotal` DECIMAL(10,2) NOT NULL,
  `delivery_fee` DECIMAL(10,2) NOT NULL DEFAULT 350.00,
  `grand_total` DECIMAL(10,2) NOT NULL,
  `order_status` ENUM('Pending', 'Processing', 'Dispatched', 'Delivered', 'Cancelled') NOT NULL DEFAULT 'Pending',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`order_id`),
  UNIQUE KEY `uq_orders_ref` (`order_ref`),
  KEY `idx_orders_user` (`user_id`),
  KEY `idx_orders_status` (`order_status`),
  CONSTRAINT `fk_orders_user`
    FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`)
    ON DELETE RESTRICT
    ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 5. TABLE: order_items
-- Line items belonging to an order (UC06, UC07, BR10)
-- ON DELETE RESTRICT on product_id enforces BR10 (ordered products cannot be hard-deleted)
-- ============================================================================
CREATE TABLE `order_items` (
  `order_item_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `order_id` INT UNSIGNED NOT NULL,
  `product_id` INT UNSIGNED NOT NULL,
  `unit_price` DECIMAL(10,2) NOT NULL,
  `quantity` INT UNSIGNED NOT NULL,
  `line_total` DECIMAL(10,2) NOT NULL,
  PRIMARY KEY (`order_item_id`),
  KEY `idx_order_items_order` (`order_id`),
  KEY `idx_order_items_product` (`product_id`),
  CONSTRAINT `fk_order_items_order`
    FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`)
    ON DELETE CASCADE
    ON UPDATE CASCADE,
  CONSTRAINT `fk_order_items_product`
    FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`)
    ON DELETE RESTRICT
    ON UPDATE CASCADE,
  CONSTRAINT `chk_order_items_qty` CHECK (`quantity` >= 1)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 6. SAFE DATABASE VIEWS FOR DEMONSTRATION (Task 3 Video Requirement)
-- Allows verifying persistence in phpMyAdmin WITHOUT exposing password hashes
-- ============================================================================
CREATE VIEW `v_users_public` AS
SELECT
  `user_id`,
  `full_name`,
  `email`,
  `phone`,
  `role`,
  `created_at`
FROM `users`;

CREATE VIEW `v_order_summary` AS
SELECT
  o.`order_id`,
  o.`order_ref`,
  u.`full_name` AS `customer_name`,
  u.`email` AS `customer_email`,
  o.`recipient_name`,
  o.`delivery_city`,
  COUNT(oi.`order_item_id`) AS `distinct_items`,
  SUM(oi.`quantity`) AS `total_units`,
  o.`subtotal`,
  o.`delivery_fee`,
  o.`grand_total`,
  o.`payment_method`,
  o.`order_status`,
  o.`created_at`
FROM `orders` o
INNER JOIN `users` u ON u.`user_id` = o.`user_id`
LEFT JOIN `order_items` oi ON oi.`order_id` = o.`order_id`
GROUP BY
  o.`order_id`, o.`order_ref`, u.`full_name`, u.`email`,
  o.`recipient_name`, o.`delivery_city`, o.`subtotal`,
  o.`delivery_fee`, o.`grand_total`, o.`payment_method`,
  o.`order_status`, o.`created_at`;

-- ============================================================================
-- 7. FICTIONAL DEMONSTRATION DATA
-- Passwords hashed with PHP password_hash(..., PASSWORD_BCRYPT):
--   admin@demo.lk     -> Admin1234
--   customer@demo.lk  -> Demo1234
--   kamal@demo.lk     -> Demo1234
--   sunethra@demo.lk  -> Demo1234
-- ============================================================================

INSERT INTO `users` (`user_id`, `full_name`, `email`, `phone`, `password_hash`, `role`, `created_at`) VALUES
(1, 'Store Administrator', 'admin@demo.lk',    '0771000001', '$2y$12$wXuLqxwoWjHwKmz9JoNV4Oyk7lJasoxyPymZzBn50pHRB4Z957u7O', 'admin',    '2026-11-01 09:00:00'),
(2, 'Nimal Perera',        'customer@demo.lk', '0771234567', '$2y$12$6fq0sGVLkMNu7QsG1Ov0NegaHoDXm91Qo/sySEME311dZYTwrO1Ya', 'customer', '2026-11-02 10:15:00'),
(3, 'Kamal Silva',         'kamal@demo.lk',    '0712345678', '$2y$12$6fq0sGVLkMNu7QsG1Ov0NegaHoDXm91Qo/sySEME311dZYTwrO1Ya', 'customer', '2026-11-05 14:30:00'),
(4, 'Sunethra Bandara',    'sunethra@demo.lk', '0759876543', '$2y$12$6fq0sGVLkMNu7QsG1Ov0NegaHoDXm91Qo/sySEME311dZYTwrO1Ya', 'customer', '2026-11-08 16:45:00');

INSERT INTO `categories` (`category_id`, `category_name`, `slug`, `description`) VALUES
(1, 'Indoor Plants',         'indoor',      'Flowering and foliage potted plants for homes, balconies and offices.'),
(2, 'Seedlings',             'seedlings',   'Nursery-raised vegetable, herb and fruit seedlings ready for transplanting.'),
(3, 'Gardening Tools',       'tools',       'Durable hand tools, shears and digging equipment for daily garden work.'),
(4, 'Watering Kits',         'watering',    'Hoses, watering cans, sprayers and drip irrigation kits.'),
(5, 'Fertilizers',           'fertilizers', 'Organic compost, liquid plant food and soil conditioners.'),
(6, 'Plant Pots & Planters', 'planters',    'Clay, ceramic and coir pots (empty demo category to test BR11 deletion).');

INSERT INTO `products` (`product_id`, `category_id`, `product_name`, `description`, `care_guide`, `price`, `stock_qty`, `icon_emoji`, `image_path`, `is_active`) VALUES
(1,  1, 'Red Hybrid Rose Plant',     'A healthy potted hybrid rose with deep red blooms. Suitable for patios and sunny windows.', 'Water every 2 days. Needs 5-6 hours of sunlight. Use well-drained soil.', 850.00,  12, '🌹', 'images/prod-01-rose.jpg', 1),
(2,  1, 'Money Plant in Clay Pot',   'Easy-care climbing plant in a small clay pot. Ideal for beginners and shaded rooms.', 'Water once a week. Grows in indirect light. Wipe leaves monthly.', 700.00,  20, '🪴', 'images/prod-02-money-plant.jpg', 1),
(3,  2, 'Green Chilli Pack (x5)',    'Pack of five green chilli seedlings, ready to transplant into a garden bed or grow bag.', 'Water daily in dry weather. Full sun. Transplant after 2 weeks.', 300.00,  30, '🌶️', 'images/prod-03-chilli-seedlings.jpg', 1),
(4,  2, 'Tomato Seedling Pack (x4)', 'Four strong tomato seedlings. Stake the plants once they reach 30 cm.', 'Water at the base. Full sun. Feed every 2 weeks.', 350.00,   4, '🍅', 'images/prod-04-tomato-seedlings.jpg', 1),
(5,  3, 'Steel Pruning Shears',      'Hardened steel pruning shears with a comfortable non-slip grip and safety lock.', 'Wipe dry after use and oil the blade monthly.', 1650.00,  0, '✂️', 'images/prod-05-pruning-shears.jpg', 1),
(6,  3, 'Steel Trowel & Fork Set',   'Two-piece hand trowel and fork set for planting and loosening soil.', 'Rinse and dry after use to prevent rust.', 1200.00,  7, '🧰', 'images/prod-06-trowel-fork.jpg', 1),
(7,  4, 'Heavy Duty Hose 15m',       '15 metre reinforced garden hose with adjustable brass spray nozzle and tap connector.', 'Drain after use and keep out of direct sun when stored.', 2400.00,  2, '🚿', 'images/prod-07-garden-hose.jpg', 1),
(8,  4, 'Copper Watering Can',       'Two-litre copper-finish watering can with a long spout for indoor plants.', 'Empty after use. Wipe with a dry cloth.', 1850.00,  9, '🪣', 'images/prod-08-watering-can.jpg', 1),
(9,  5, 'Organic Compost 5kg',       'Rich organic compost made from decomposed garden waste. Improves soil structure and moisture retention.', 'Mix 1 part compost with 3 parts garden soil.', 450.00,  25, '🌱', 'images/prod-09-organic-compost.jpg', 1),
(10, 5, 'Liquid Plant Food 500ml',   'Balanced liquid micronutrient feed for flowering and leafy plants.', 'Dilute 10 ml in 1 litre of water. Apply every 2 weeks.', 520.00,  15, '🧴', 'images/prod-10-liquid-plant-food.jpg', 1),
(11, 1, 'Orchid in Ceramic Pot',     'Tropical flowering dendrobium orchid in a decorative glazed ceramic pot.', 'Water weekly. Bright indirect light. Do not let roots sit in water.', 2100.00,  5, '🌸', 'images/prod-11-orchid-pot.jpg', 1),
(12, 4, 'Drip Irrigation Kit',       'Starter drip irrigation kit for up to 20 potted plants, including tubing, tee joints and adjustable emitters.', 'Flush tubing monthly. Check emitters for blockages.', 3200.00,  6, '💧', 'images/prod-12-drip-irrigation.jpg', 1);

INSERT INTO `orders` (`order_id`, `order_ref`, `user_id`, `recipient_name`, `delivery_phone`, `delivery_address`, `delivery_city`, `delivery_notes`, `payment_method`, `subtotal`, `delivery_fee`, `grand_total`, `order_status`, `created_at`) VALUES
(1, '#RL-000121', 4, 'Sunethra Bandara', '0759876543', '18 Lake Round, Kurunegala',    'Kurunegala', 'Leave at front veranda if raining', 'Cash on Delivery', 1040.00, 350.00, 1390.00, 'Delivered',  '2026-11-09 11:20:00'),
(2, '#RL-000122', 3, 'Kamal Silva',      '0712345678', '105 Galle Road, Dehiwala',     'Dehiwala',   'Call before arrival',               'Cash on Delivery', 2100.00, 350.00, 2450.00, 'Processing', '2026-11-10 15:05:00'),
(3, '#RL-000123', 2, 'Nimal Perera',     '0771234567', '42 Peradeniya Road, Kandy',    'Kandy',      'Gate is green next to pharmacy',    'Cash on Delivery', 3850.00, 350.00, 4200.00, 'Pending',    '2026-11-11 17:40:00');

INSERT INTO `order_items` (`order_item_id`, `order_id`, `product_id`, `unit_price`, `quantity`, `line_total`) VALUES
(1, 1, 10,  520.00, 2, 1040.00),
(2, 2,  6, 1200.00, 1, 1200.00),
(3, 2,  9,  450.00, 2,  900.00),
(4, 3,  1,  850.00, 1,  850.00),
(5, 3,  7, 2400.00, 1, 2400.00),
(6, 3,  3,  300.00, 2,  600.00);
