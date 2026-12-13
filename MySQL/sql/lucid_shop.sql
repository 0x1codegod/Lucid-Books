-- Lucid MySQL: one-file setup. Re-running it resets the sample database.
DROP DATABASE IF EXISTS lucid_shop;
CREATE DATABASE lucid_shop CHARACTER SET utf8mb4;
USE lucid_shop;

-- Lucid MySQL sample database: lucid_shop (schema)
-- Written for MySQL [current GA/LTS version]; also runs on MariaDB [current stable] (see the book's Version notes).

CREATE TABLE customers (
  id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  first_name VARCHAR(50)  NOT NULL,
  last_name  VARCHAR(50)  NOT NULL,
  email      VARCHAR(120) NOT NULL,
  city       VARCHAR(50)  NULL,
  created_at TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_customers_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE products (
  id       INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  name     VARCHAR(100)  NOT NULL,
  category VARCHAR(30)   NOT NULL,
  price    DECIMAL(10,2) NOT NULL,
  stock    INT UNSIGNED  NOT NULL DEFAULT 0,
  PRIMARY KEY (id),
  CONSTRAINT chk_products_price CHECK (price >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE orders (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  customer_id INT UNSIGNED NOT NULL,
  ordered_on  DATE         NOT NULL,
  status      VARCHAR(20)  NOT NULL DEFAULT 'pending',
  PRIMARY KEY (id),
  KEY idx_orders_customer (customer_id),
  CONSTRAINT fk_orders_customer FOREIGN KEY (customer_id) REFERENCES customers (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE order_items (
  order_id   INT UNSIGNED  NOT NULL,
  product_id INT UNSIGNED  NOT NULL,
  quantity   INT UNSIGNED  NOT NULL,
  unit_price DECIMAL(10,2) NOT NULL,
  PRIMARY KEY (order_id, product_id),
  KEY idx_items_product (product_id),
  CONSTRAINT fk_items_order   FOREIGN KEY (order_id)   REFERENCES orders (id),
  CONSTRAINT fk_items_product FOREIGN KEY (product_id) REFERENCES products (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Lucid MySQL sample database: lucid_shop (data). All people, emails and shops are fictional.

INSERT INTO customers (id, first_name, last_name, email, city) VALUES
  (1,  'Amaka',   'Obi',     'amaka.obi@example.com',     'Abuja'),
  (2,  'Tunde',   'Bello',   'tunde.bello@example.com',   'Lagos'),
  (3,  'Chidi',   'Eze',     'chidi.eze@example.com',     'Enugu'),
  (4,  'Fatima',  'Yusuf',   'fatima.yusuf@example.com',  'Kano'),
  (5,  'Ngozi',   'Okafor',  'ngozi.okafor@example.com',  'Abuja'),
  (6,  'Emeka',   'Nwosu',   'emeka.nwosu@example.com',   'Port Harcourt'),
  (7,  'Zainab',  'Musa',    'zainab.musa@example.com',   'Kano'),
  (8,  'Seyi',    'Adeyemi', 'seyi.adeyemi@example.com',  'Lagos'),
  (9,  'Ibrahim', 'Sani',    'ibrahim.sani@example.com',  'Abuja'),
  (10, 'Ada',     'Uche',    'ada.uche@example.com',      'Enugu'),
  (11, 'Kelechi', 'Ibe',     'kelechi.ibe@example.com',   NULL);

-- Fixed sign-up time so results never change from run to run.
UPDATE customers SET created_at = '2025-12-01 09:00:00';

INSERT INTO products (id, name, category, price, stock) VALUES
  (1,  'Notebook A5',          'Stationery',  800.00, 120),
  (2,  'Ballpoint Pen',        'Stationery',  150.00, 400),
  (3,  'Desk Lamp',            'Home',       6500.00,  25),
  (4,  'USB Flash Drive 32GB', 'Electronics',4200.00,  60),
  (5,  'Wireless Mouse',       'Electronics',7800.00,  40),
  (6,  'Laptop Stand',         'Electronics',12500.00, 15),
  (7,  'Water Bottle',         'Home',       3000.00,  80),
  (8,  'Backpack',             'Bags',      18500.00,  20),
  (9,  'Highlighter Set',      'Stationery', 1200.00,  90),
  (10, 'Phone Charger',        'Electronics',3500.00,   0),
  (11, 'Coffee Mug',           'Home',       2500.00,  70),
  (12, 'Notebook A4',          'Stationery', 1100.00, 100);

INSERT INTO orders (id, customer_id, ordered_on, status) VALUES
  (1,  1,  '2026-01-05', 'delivered'),
  (2,  2,  '2026-01-12', 'delivered'),
  (3,  1,  '2026-02-03', 'delivered'),
  (4,  3,  '2026-02-14', 'cancelled'),
  (5,  4,  '2026-02-20', 'delivered'),
  (6,  5,  '2026-03-01', 'delivered'),
  (7,  2,  '2026-03-09', 'shipped'),
  (8,  6,  '2026-03-15', 'delivered'),
  (9,  7,  '2026-04-02', 'pending'),
  (10, 8,  '2026-04-11', 'delivered'),
  (11, 1,  '2026-04-20', 'shipped'),
  (12, 9,  '2026-05-04', 'pending'),
  (13, 5,  '2026-05-10', 'delivered'),
  (14, 11, '2026-05-18', 'delivered');

INSERT INTO order_items (order_id, product_id, quantity, unit_price) VALUES
  (1, 1, 3,  800.00), (1, 2, 5, 150.00),
  (2, 4, 1, 4200.00), (2, 5, 1, 7500.00),
  (3, 3, 1, 6500.00),
  (4, 8, 1, 18500.00),
  (5, 7, 2, 3000.00), (5, 11, 2, 2500.00),
  (6, 1, 10, 800.00), (6, 9, 2, 1200.00),
  (7, 6, 1, 12500.00), (7, 5, 1, 7800.00),
  (8, 2, 20, 150.00),
  (9, 10, 2, 3500.00),
  (10, 8, 1, 18500.00), (10, 2, 2, 150.00),
  (11, 4, 2, 4200.00),
  (12, 3, 2, 6500.00), (12, 7, 1, 3000.00),
  (13, 1, 5, 800.00), (13, 2, 10, 150.00),
  (14, 11, 4, 2500.00);
