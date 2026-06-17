-- ═══════════════════════════════════════
--  WATCH-SHOP — COMPLETE DATABASE
--  XAMPP / phpMyAdmin-д ажиллах файл
-- ═══════════════════════════════════════

-- 1. Database үүсгэх (байхгүй бол)
CREATE DATABASE IF NOT EXISTS watch_shop
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

-- 2. Ашиглах database сонгох
USE watch_shop;

-- ══════════════════
--  TABLES
-- ══════════════════

CREATE TABLE IF NOT EXISTS users (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  username   VARCHAR(100)  NOT NULL UNIQUE,
  email      VARCHAR(255)  NOT NULL DEFAULT '',
  password   VARCHAR(255)  NOT NULL,
  role       VARCHAR(20)   NOT NULL DEFAULT 'customer',
  created_at TIMESTAMP     DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS categories (
  id   INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS products (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  name        VARCHAR(255)  NOT NULL,
  brand       VARCHAR(150),
  price       DECIMAL(10,2) NOT NULL DEFAULT 0,
  description TEXT,
  image       VARCHAR(255)  DEFAULT 'placeholder.png',
  category    VARCHAR(100),
  stock       INT           NOT NULL DEFAULT 0,
  created_at  TIMESTAMP     DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS orders (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  customer_name VARCHAR(255),
  email         VARCHAR(255),
  address       TEXT,
  total_price   DECIMAL(12,2) DEFAULT 0,
  status        VARCHAR(50)   DEFAULT 'pending',
  order_date    DATETIME      DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS order_items (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  order_id   INT NOT NULL,
  product_id INT NOT NULL,
  quantity   INT NOT NULL DEFAULT 1,
  price      DECIMAL(10,2) NOT NULL DEFAULT 0,
  FOREIGN KEY (order_id)   REFERENCES orders(id)   ON DELETE CASCADE,
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS password_resets (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  email      VARCHAR(255) NOT NULL,
  token      VARCHAR(64)  NOT NULL,
  expires_at DATETIME     NOT NULL,
  created_at TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS contact_messages (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  name       VARCHAR(255) NOT NULL,
  email      VARCHAR(255) NOT NULL,
  message    TEXT         NOT NULL,
  created_at TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS announcements (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  title      VARCHAR(255) NOT NULL DEFAULT '',
  body       TEXT         NOT NULL,
  link_text  VARCHAR(100) NOT NULL DEFAULT '',
  link_url   VARCHAR(255) NOT NULL DEFAULT '',
  is_active  TINYINT(1)   NOT NULL DEFAULT 1,
  updated_at TIMESTAMP    DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS hero_slides (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  slide_num   INT NOT NULL DEFAULT 1,
  video_file  VARCHAR(255) NOT NULL DEFAULT '',
  poster_file VARCHAR(255) NOT NULL DEFAULT '',
  is_active   TINYINT(1)  NOT NULL DEFAULT 0,
  updated_at  TIMESTAMP   DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ══════════════════
--  SAMPLE DATA
-- ══════════════════

INSERT IGNORE INTO categories (name)
VALUES ('luxury'), ('sport'), ('classic'), ('dress'), ('dive');

INSERT IGNORE INTO products (name, brand, price, description, image, category, stock) VALUES
('Aurum Chrono',     'Aurum',  2490.00, 'Sapphire crystal, Swiss movement, 40mm polished case.', '', 'luxury',  10),
('VeloSport Pilot',  'Velo',    495.00, 'Lightweight sport watch with chronograph and rubber strap.', '', 'sport', 25),
('Heritage Classic', 'Maison', 1299.00, 'Timeless dress watch with leather strap and guilloche dial.', '', 'classic', 15);

-- Hero slides (3 хоосон слайд)
INSERT IGNORE INTO hero_slides (slide_num, video_file, poster_file, is_active) VALUES
(1, '', '', 0),
(2, '', '', 0),
(3, '', '', 0);

-- Мэдэгдэл
INSERT IGNORE INTO announcements (id, title, body, link_text, link_url, is_active) VALUES (
  1,
  'LuxHorloge-д тавтай морилно уу',
  'Дэлхийн хамгийн шилдэг тансаг цагнуудын цуглуулгыг бид танд санал болгож байна.',
  'Цуглуулга үзэх',
  '/watch/collection.php',
  1
);

-- ══════════════════
--  ADMIN ХЭРЭГЛЭГЧ
--  Нэвтрэх нэр : admin
--  Нууц үг     : Admin@1234
-- ══════════════════

INSERT IGNORE INTO users (username, email, password, role) VALUES (
  'admin',
  'admin@luxhorloge.mn',
  '$2y$10$s2SnwfotcbjHdzR05hICc.RstmuqQIKn4LT5oYK8kZVTf9HtsiUK2',
  'admin'
);
