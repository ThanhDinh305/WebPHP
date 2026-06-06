-- =============================================
-- HỆ THỐNG QUẢN LÝ BÁN HÀNG
-- Database: order_management
-- =============================================

CREATE DATABASE IF NOT EXISTS `order_management`
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE `order_management`;

-- =============================================
-- BẢNG 1: admins - Tài khoản admin
-- =============================================
CREATE TABLE IF NOT EXISTS `admins` (
  `id`         INT AUTO_INCREMENT PRIMARY KEY,
  `name`       VARCHAR(100) NOT NULL,
  `email`      VARCHAR(150) NOT NULL UNIQUE,
  `password`   VARCHAR(255) NOT NULL,
  `avatar`     VARCHAR(255) DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- BẢNG 2: customers - Khách hàng
-- =============================================
CREATE TABLE IF NOT EXISTS `customers` (
  `id`         INT AUTO_INCREMENT PRIMARY KEY,
  `name`       VARCHAR(150) NOT NULL,
  `email`      VARCHAR(150) NOT NULL UNIQUE,
  `phone`      VARCHAR(20)  DEFAULT NULL,
  `address`    TEXT         DEFAULT NULL,
  `created_at` TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- BẢNG 3: products - Sản phẩm
-- =============================================
CREATE TABLE IF NOT EXISTS `products` (
  `id`          INT AUTO_INCREMENT PRIMARY KEY,
  `name`        VARCHAR(200) NOT NULL,
  `description` TEXT         DEFAULT NULL,
  `price`       DECIMAL(15,0) NOT NULL DEFAULT 0,
  `stock`       INT           NOT NULL DEFAULT 0,
  `category`    VARCHAR(100)  DEFAULT NULL,
  `created_at`  TIMESTAMP     DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- BẢNG 4: orders - Đơn hàng
-- =============================================
CREATE TABLE IF NOT EXISTS `orders` (
  `id`          INT AUTO_INCREMENT PRIMARY KEY,
  `customer_id` INT NOT NULL,
  `total`       DECIMAL(15,0) NOT NULL DEFAULT 0,
  `status`      ENUM('pending','processing','shipped','delivered','cancelled')
                NOT NULL DEFAULT 'pending',
  `note`        TEXT DEFAULT NULL,
  `created_at`  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`customer_id`) REFERENCES `customers`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- BẢNG 5: order_items - Chi tiết đơn hàng
-- =============================================
CREATE TABLE IF NOT EXISTS `order_items` (
  `id`         INT AUTO_INCREMENT PRIMARY KEY,
  `order_id`   INT NOT NULL,
  `product_id` INT NOT NULL,
  `quantity`   INT NOT NULL DEFAULT 1,
  `price`      DECIMAL(15,0) NOT NULL DEFAULT 0,
  FOREIGN KEY (`order_id`)   REFERENCES `orders`(`id`)   ON DELETE CASCADE,
  FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- DỮ LIỆU MẪU
-- =============================================

-- Admin mặc định: email=admin@shop.com | password=admin123
INSERT INTO `admins` (`name`, `email`, `password`) VALUES
('Quản Trị Viên', 'admin@shop.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Khách hàng mẫu
INSERT INTO `customers` (`name`, `email`, `phone`, `address`) VALUES
('Nguyễn Văn An',   'an.nguyen@gmail.com',   '0901234567', '123 Lê Lợi, Q1, TP.HCM'),
('Trần Thị Bình',   'binh.tran@gmail.com',   '0912345678', '456 Nguyễn Huệ, Q1, TP.HCM'),
('Lê Hoàng Cường',  'cuong.le@gmail.com',    '0923456789', '789 Trần Hưng Đạo, Q5, TP.HCM'),
('Phạm Thị Dung',   'dung.pham@gmail.com',   '0934567890', '12 Đinh Tiên Hoàng, Bình Thạnh'),
('Hoàng Minh Đức',  'duc.hoang@gmail.com',   '0945678901', '34 Võ Văn Tần, Q3, TP.HCM'),
('Vũ Thị Hoa',      'hoa.vu@gmail.com',      '0956789012', '56 Cách Mạng Tháng 8, Q10'),
('Đặng Quốc Hùng',  'hung.dang@gmail.com',   '0967890123', '78 Bà Huyện Thanh Quan, Q3'),
('Bùi Thị Kim',     'kim.bui@gmail.com',     '0978901234', '90 Pasteur, Q1, TP.HCM');

-- Sản phẩm mẫu
INSERT INTO `products` (`name`, `description`, `price`, `stock`, `category`) VALUES
('iPhone 15 Pro Max',     'Điện thoại Apple flagship 2024, chip A17 Pro',              28990000, 50,  'Điện thoại'),
('Samsung Galaxy S24',    'Điện thoại Samsung cao cấp, AI Camera',                     22990000, 35,  'Điện thoại'),
('MacBook Air M3',        'Laptop Apple chip M3, 15 inch, 16GB RAM',                   32990000, 20,  'Laptop'),
('Dell XPS 15',           'Laptop Dell cao cấp, Intel Core i9, 32GB RAM',              35990000, 15,  'Laptop'),
('iPad Pro 12.9',         'Máy tính bảng Apple, chip M2, 256GB',                       25990000, 30,  'Máy tính bảng'),
('AirPods Pro 2',         'Tai nghe Apple không dây, chống ồn chủ động',                6490000, 100, 'Phụ kiện'),
('Apple Watch Series 9',  'Đồng hồ thông minh Apple, GPS + Cellular',                  11990000, 45,  'Đồng hồ'),
('Logitech MX Keys',      'Bàn phím cơ cao cấp, kết nối đa thiết bị',                  3490000, 60,  'Phụ kiện'),
('Sony WH-1000XM5',       'Tai nghe Sony chống ồn hàng đầu, 30h pin',                  8490000, 40,  'Tai nghe'),
('Samsung 65" QLED 4K',   'TV Samsung 65 inch QLED 4K, 120Hz, Smart TV',              22990000, 10,  'TV');

-- Đơn hàng mẫu (các ngày gần đây)
INSERT INTO `orders` (`customer_id`, `total`, `status`, `created_at`) VALUES
(1, 28990000, 'delivered',   NOW() - INTERVAL 6 DAY),
(2, 22990000, 'delivered',   NOW() - INTERVAL 6 DAY),
(3, 32990000, 'shipped',     NOW() - INTERVAL 5 DAY),
(4,  6490000, 'delivered',   NOW() - INTERVAL 5 DAY),
(5, 11990000, 'processing',  NOW() - INTERVAL 4 DAY),
(6, 25990000, 'delivered',   NOW() - INTERVAL 4 DAY),
(7, 35990000, 'shipped',     NOW() - INTERVAL 3 DAY),
(8,  3490000, 'delivered',   NOW() - INTERVAL 3 DAY),
(1, 17980000, 'processing',  NOW() - INTERVAL 2 DAY),
(2, 22990000, 'pending',     NOW() - INTERVAL 2 DAY),
(3,  8490000, 'pending',     NOW() - INTERVAL 1 DAY),
(4, 28990000, 'pending',     NOW() - INTERVAL 1 DAY),
(5, 11990000, 'pending',     NOW()),
(6,  6490000, 'pending',     NOW());

-- Chi tiết đơn hàng mẫu
INSERT INTO `order_items` (`order_id`, `product_id`, `quantity`, `price`) VALUES
(1,  1, 1, 28990000),
(2,  2, 1, 22990000),
(3,  3, 1, 32990000),
(4,  6, 1,  6490000),
(5,  7, 1, 11990000),
(6,  5, 1, 25990000),
(7,  4, 1, 35990000),
(8,  8, 1,  3490000),
(9,  6, 1,  6490000),
(9,  9, 1,  8490000),
(9,  8, 1,  3000000),
(10, 2, 1, 22990000),
(11, 9, 1,  8490000),
(12, 1, 1, 28990000),
(13, 7, 1, 11990000),
(14, 6, 1,  6490000);
