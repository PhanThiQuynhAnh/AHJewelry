CREATE DATABASE IF NOT EXISTS ah_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
USE ah_db;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS order_items;
DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE users (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(190) NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('customer', 'admin') NOT NULL DEFAULT 'customer',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_users_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE categories (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(120) NOT NULL,
  slug VARCHAR(150) NOT NULL,
  description VARCHAR(500) NOT NULL DEFAULT '',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_categories_name (name),
  UNIQUE KEY uq_categories_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE products (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  category_id INT UNSIGNED NULL,
  name VARCHAR(180) NOT NULL,
  description TEXT NOT NULL,
  price DECIMAL(12,2) NOT NULL,
  image VARCHAR(1000) NOT NULL DEFAULT '',
  stock INT UNSIGNED NOT NULL DEFAULT 0,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_products_category (category_id),
  KEY idx_products_active (is_active),
  CONSTRAINT fk_products_category FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL,
  CONSTRAINT chk_products_price CHECK (price > 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE orders (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id INT UNSIGNED NOT NULL,
  customer_name VARCHAR(120) NOT NULL,
  phone VARCHAR(20) NOT NULL,
  address VARCHAR(500) NOT NULL,
  note VARCHAR(500) NOT NULL DEFAULT '',
  total DECIMAL(12,2) NOT NULL,
  status ENUM('pending', 'confirmed', 'shipping', 'completed', 'cancelled') NOT NULL DEFAULT 'pending',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_orders_user (user_id),
  KEY idx_orders_status (status),
  CONSTRAINT fk_orders_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE order_items (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  order_id INT UNSIGNED NOT NULL,
  product_id INT UNSIGNED NULL,
  product_name VARCHAR(180) NOT NULL,
  price DECIMAL(12,2) NOT NULL,
  quantity INT UNSIGNED NOT NULL,
  PRIMARY KEY (id),
  KEY idx_order_items_order (order_id),
  CONSTRAINT fk_order_items_order FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
  CONSTRAINT fk_order_items_product FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO categories (name, slug, description) VALUES
('Nhẫn', 'nhan', 'Thiết kế nhẫn thanh lịch, tôn vinh dấu ấn riêng.'),
('Dây chuyền', 'day-chuyen', 'Điểm chạm tinh tế dành cho mọi khoảnh khắc.'),
('Bông tai', 'bong-tai', 'Những thiết kế nhẹ nhàng, rạng rỡ theo cách riêng.'),
('Vòng tay', 'vong-tay', 'Món quà nhỏ lưu giữ những điều quý giá.');

INSERT INTO products (category_id, name, description, price, image, stock, is_active) VALUES
(1, 'Nhẫn Ánh Kim', 'Thiết kế tối giản với sắc vàng ấm áp, dễ dàng kết hợp từ trang phục thường ngày đến những dịp đặc biệt.', 1890000, '/AH/assets/images/products/nhan-anh-kim.jpg', 18, 1),
(2, 'Dây chuyền Nắng Mai', 'Đường nét thanh mảnh lấy cảm hứng từ ánh nắng đầu ngày. Món quà tinh tế cho người bạn yêu thương.', 2450000, '/AH/assets/images/products/day-chuyen-nang-mai.jpg', 12, 1),
(3, 'Bông tai Giọt Sương', 'Dáng giọt sương thanh lịch, tạo điểm nhấn dịu dàng và tự nhiên cho phong cách của bạn.', 1290000, '/AH/assets/images/products/bong-tai-giot-suong.jpg', 24, 1),
(4, 'Vòng tay Dấu Ấn', 'Một đường nét tối giản cùng sắc vàng vượt thời gian, đồng hành cùng những khoảnh khắc đáng nhớ.', 2150000, '/AH/assets/images/products/vong-tay-dau-an.jpg', 15, 1),
(1, 'Nhẫn Vầng Trăng', 'Thiết kế mềm mại mang vẻ đẹp hiện đại, điểm xuyết tinh tế cho đôi tay.', 3200000, '/AH/assets/images/products/nhan-vang-trang.jpg', 9, 1),
(2, 'Dây chuyền Bình Minh', 'Mặt dây chuyền nhỏ nhắn với đường cong thanh thoát, biểu tượng cho khởi đầu tươi sáng.', 2780000, '/AH/assets/images/products/day-chuyen-binh-minh.jpg', 11, 1),
(3, 'Bông tai Nét Chấm Phá', 'Tạo hình duyên dáng với cảm hứng từ những đường nét tự nhiên.', 1680000, '/AH/assets/images/products/bong-tai-net-cham-pha.jpg', 20, 1),
(4, 'Vòng tay Dịu Êm', 'Vẻ đẹp giản dị, dễ đeo mỗi ngày và dễ dàng kết hợp theo phong cách riêng.', 1980000, '/AH/assets/images/products/vong-tay-diu-em.jpg', 14, 1);
