CREATE DATABASE IF NOT EXISTS qr_restaurant CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE qr_restaurant;

DROP TABLE IF EXISTS reservations;
DROP TABLE IF EXISTS menu_items;
DROP TABLE IF EXISTS menu_categories;
DROP TABLE IF EXISTS restaurant_tables;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','user') NOT NULL DEFAULT 'user',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE restaurant_tables (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  table_number VARCHAR(20) NOT NULL UNIQUE,
  capacity TINYINT UNSIGNED NOT NULL,
  is_available TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE menu_categories (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL UNIQUE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE menu_items (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  category_id INT UNSIGNED NOT NULL,
  name VARCHAR(120) NOT NULL,
  description TEXT NULL,
  price DECIMAL(10,2) NOT NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (category_id) REFERENCES menu_categories(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE reservations (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  table_id INT UNSIGNED NOT NULL,
  user_id INT UNSIGNED NULL,
  customer_name VARCHAR(100) NOT NULL,
  phone VARCHAR(20) NOT NULL,
  email VARCHAR(150) NULL,
  reservation_date DATE NOT NULL,
  reservation_time TIME NOT NULL,
  guest_count TINYINT UNSIGNED NOT NULL,
  notes TEXT NULL,
  status ENUM('pending','confirmed','cancelled','completed') NOT NULL DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (table_id) REFERENCES restaurant_tables(id),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
  UNIQUE KEY unique_table_slot (table_id,reservation_date,reservation_time)
) ENGINE=InnoDB;

INSERT INTO users (name,email,password,role) VALUES
('Sistem Yöneticisi','admin@restoran.local','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','admin');

INSERT INTO restaurant_tables (table_number,capacity,is_available) VALUES
('Masa 1',2,1),('Masa 2',4,1),('Masa 3',6,1),('Masa 4',8,1);

INSERT INTO menu_categories (name) VALUES ('Başlangıçlar'),('Ana Yemekler'),('İçecekler');
INSERT INTO menu_items (category_id,name,description,price,is_active) VALUES
(1,'Mevsim Çorba','Günün taze çorbası',85.00,1),
(1,'Humus','Nar ekşisi ve lavaş ile',120.00,1),
(2,'Izgara Köfte','Pilav ve mevsim salata ile',240.00,1),
(2,'Mantı','Yoğurt ve tereyağı sosu ile',210.00,1),
(3,'Türk Kahvesi','Geleneksel Türk kahvesi',70.00,1),
(3,'Limonata','Taze sıkılmış limonata',90.00,1);

