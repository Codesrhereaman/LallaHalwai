-- ============================================================
-- Lalla Halwai – Complete Database Setup
-- Run once: mysql -u root -p < setup.sql
-- ============================================================

CREATE DATABASE IF NOT EXISTS lalla_halwai CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE lalla_halwai;

-- ── USERS ──────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS users (
  id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name       VARCHAR(120)  NOT NULL,
  email      VARCHAR(180)  NOT NULL UNIQUE,
  phone      VARCHAR(15)   NOT NULL,
  password   VARCHAR(255)  NOT NULL,
  role       ENUM('user','admin') NOT NULL DEFAULT 'user',
  is_active  TINYINT(1)    NOT NULL DEFAULT 1,
  created_at TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_email (email),
  INDEX idx_role  (role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Default admin (password: Admin@1234)
INSERT IGNORE INTO users (name, email, phone, password, role) VALUES
  ('Admin', 'admin@lallahalwai.com', '9876543210',
   '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- ── OTP VERIFICATION ───────────────────────────────────────
CREATE TABLE IF NOT EXISTS otp_verification (
  id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  email      VARCHAR(180)  NOT NULL,
  otp_code   VARCHAR(10)   NOT NULL,
  attempt    INT           NOT NULL DEFAULT 0,
  created_at TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  expires_at TIMESTAMP     NOT NULL,
  verified   TINYINT(1)    NOT NULL DEFAULT 0,
  INDEX idx_email (email),
  INDEX idx_expires (expires_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ── PRODUCTS ───────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS products (
  id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name        VARCHAR(200)   NOT NULL,
  cat         VARCHAR(60)    NOT NULL,
  emoji       VARCHAR(10)    NOT NULL DEFAULT '🍬',
  price       DECIMAL(10,2)  NOT NULL,
  old_price   DECIMAL(10,2)  NULL,
  rating      TINYINT        NOT NULL DEFAULT 4,
  reviews     INT            NOT NULL DEFAULT 0,
  weight      VARCHAR(20)    NOT NULL DEFAULT '500g',
  badge       VARCHAR(20)    NULL,
  description TEXT           NULL,
  stock       INT            NOT NULL DEFAULT 100,
  is_active   TINYINT(1)     NOT NULL DEFAULT 1,
  created_at  TIMESTAMP      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at  TIMESTAMP      NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_cat      (cat),
  INDEX idx_active   (is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed products
INSERT IGNORE INTO products (id, name, cat, emoji, price, old_price, rating, reviews, weight, badge, description) VALUES
(1,  'Kaju Katli',          'kaju',    '🥜', 880, 1050, 5, 2341, '500g', 'bestseller', 'Melt-in-mouth cashew fudge made with pure kaju and silver vark.'),
(2,  'Besan Laddu',         'laddu',   '🟡', 560, NULL, 4, 1280, '500g', 'hot',        'Classic gram flour laddus roasted in pure ghee with cardamom.'),
(3,  'Milk Burfi',          'burfi',   '🍫', 640, 780,  4, 980,  '500g', 'new',        'Soft milk fudge with a hint of rose and pistachios on top.'),
(4,  'Kaju Pista Roll',     'kaju',    '🌀', 960, NULL, 5, 654,  '500g', 'premium',    'Premium cashew-pistachio roll wrapped in silver leaf.'),
(5,  'Boondi Laddu',        'laddu',   '🔶', 480, NULL, 4, 2100, '500g', 'bestseller', 'Traditional temple-style boondi laddu in pure ghee.'),
(6,  'Chocolate Burfi',     'burfi',   '🍫', 720, 900,  4, 430,  '500g', 'new',        'Rich dark chocolate fudge with Indian mithai twist.'),
(7,  'Namkeen Mix',         'namkeen', '🥨', 340, NULL, 4, 1890, '500g', 'hot',        'Premium blend of sev, chivda, peanuts and dried fruits.'),
(8,  'Atta Laddu',          'laddu',   '🟤', 520, NULL, 5, 760,  '500g', 'bestseller', 'Wholesome whole-wheat laddus with jaggery and ghee.'),
(9,  'Soan Papdi',          'mix',     '✨', 380, 420,  4, 3200, '250g', NULL,         'Flaky, melt-in-mouth traditional soan papdi with cardamom.'),
(10, 'Mathri',              'namkeen', '🪙', 280, NULL, 4, 540,  '250g', NULL,         'Crispy, flaky mathri seasoned with ajwain and black pepper.'),
(11, 'Nankhatai Cookies',   'cookies', '🍪', 320, NULL, 4, 890,  '250g', 'new',        'Classic Indian shortbread cookies with cardamom and ghee.'),
(12, 'Coconut Laddu',       'laddu',   '🥥', 440, NULL, 4, 670,  '500g', NULL,         'Fresh coconut laddus with condensed milk and cardamom.');

-- ── COUPONS ────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS coupons (
  id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  code         VARCHAR(30)   NOT NULL UNIQUE,
  type         ENUM('percent','flat') NOT NULL DEFAULT 'percent',
  value        DECIMAL(10,2) NOT NULL,
  min_order    DECIMAL(10,2) NOT NULL DEFAULT 0,
  max_discount DECIMAL(10,2) NULL,
  uses_limit   INT           NULL,
  uses_count   INT           NOT NULL DEFAULT 0,
  valid_from   DATE          NULL,
  valid_till   DATE          NULL,
  is_active    TINYINT(1)    NOT NULL DEFAULT 1,
  created_at   TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_code   (code),
  INDEX idx_active (is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO coupons (code, type, value, min_order, max_discount, uses_limit, valid_from, valid_till) VALUES
('HOLI25',    'percent', 25, 499,  200,  500,  '2026-03-01', '2026-04-15'),
('WELCOME10', 'percent', 10, 0,    NULL, NULL, NULL,          NULL),
('FLAT100',   'flat',    100, 599, NULL, 200,  NULL,          '2026-12-31');

-- ── ORDERS ─────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS orders (
  id                  INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  order_number        VARCHAR(20)    NOT NULL UNIQUE,
  user_id             INT UNSIGNED   NULL,
  customer_name       VARCHAR(120)   NOT NULL,
  customer_phone      VARCHAR(15)    NOT NULL,
  customer_email      VARCHAR(180)   NULL,
  address             TEXT           NOT NULL,
  city                VARCHAR(80)    NULL,
  pincode             VARCHAR(10)    NULL,
  items               JSON           NOT NULL,
  subtotal            DECIMAL(10,2)  NOT NULL DEFAULT 0,
  discount            DECIMAL(10,2)  NOT NULL DEFAULT 0,
  delivery            DECIMAL(10,2)  NOT NULL DEFAULT 0,
  total               DECIMAL(10,2)  NOT NULL DEFAULT 0,
  coupon_code         VARCHAR(30)    NULL,
  payment_method      ENUM('cod','razorpay') NOT NULL DEFAULT 'cod',
  payment_status      ENUM('pending','paid','failed','refunded') NOT NULL DEFAULT 'pending',
  razorpay_order_id   VARCHAR(100)   NULL,
  razorpay_payment_id VARCHAR(100)   NULL,
  status              ENUM('placed','confirmed','processing','shipped','delivered','cancelled') NOT NULL DEFAULT 'placed',
  notes               TEXT           NULL,
  created_at          TIMESTAMP      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at          TIMESTAMP      NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_order_number  (order_number),
  INDEX idx_user          (user_id),
  INDEX idx_status        (status),
  INDEX idx_created       (created_at),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ── ORDER ITEMS (denormalised for history preservation) ────
CREATE TABLE IF NOT EXISTS order_items (
  id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  order_id   INT UNSIGNED  NOT NULL,
  product_id INT UNSIGNED  NULL,
  name       VARCHAR(200)  NOT NULL,
  emoji      VARCHAR(10)   NOT NULL DEFAULT '🍬',
  price      DECIMAL(10,2) NOT NULL,
  qty        INT           NOT NULL DEFAULT 1,
  subtotal   DECIMAL(10,2) NOT NULL,
  INDEX idx_order   (order_id),
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ── CART ITEMS ─────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS cart_items (
  id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id    INT UNSIGNED NOT NULL,
  product_id INT UNSIGNED NOT NULL,
  qty        INT          NOT NULL DEFAULT 1,
  created_at TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_user_product (user_id, product_id),
  FOREIGN KEY (user_id)    REFERENCES users(id)    ON DELETE CASCADE,
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ── NEWSLETTER ─────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS newsletter (
  id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  email      VARCHAR(180) NOT NULL UNIQUE,
  created_at TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- Done! Default admin: admin@lallahalwai.com / Admin@1234
-- ============================================================