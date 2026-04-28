-- Matériel Marine - database schema + seed data
-- Create an empty database named materiel_marine first, then run this script in your database tool.

BEGIN;

-- Extensions (optional)
-- CREATE EXTENSION IF NOT EXISTS "uuid-ossp";

DROP TABLE IF EXISTS order_items;
DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
  id            BIGSERIAL PRIMARY KEY,
  name          VARCHAR(120) NOT NULL,
  email         VARCHAR(190) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role          VARCHAR(20)  NOT NULL DEFAULT 'customer',
  created_at    TIMESTAMPTZ  NOT NULL DEFAULT NOW(),
  CONSTRAINT users_role_check CHECK (role IN ('admin','customer'))
);

CREATE TABLE categories (
  id         BIGSERIAL PRIMARY KEY,
  name       VARCHAR(80) NOT NULL UNIQUE,
  created_at TIMESTAMPTZ NOT NULL DEFAULT NOW()
);

CREATE TABLE products (
  id          BIGSERIAL PRIMARY KEY,
  name        VARCHAR(160) NOT NULL,
  description TEXT NOT NULL DEFAULT '',
  price       NUMERIC(12,2) NOT NULL,
  stock       INT NOT NULL DEFAULT 0,
  category    VARCHAR(80) NOT NULL,
  image       VARCHAR(255) NOT NULL DEFAULT 'assets/images/placeholder.svg',
  created_at  TIMESTAMPTZ NOT NULL DEFAULT NOW(),
  updated_at  TIMESTAMPTZ NOT NULL DEFAULT NOW(),
  CONSTRAINT products_price_check CHECK (price >= 0),
  CONSTRAINT products_stock_check CHECK (stock >= 0)
);

CREATE TABLE orders (
  id          BIGSERIAL PRIMARY KEY,
  user_id     BIGINT NOT NULL REFERENCES users(id) ON DELETE CASCADE,
  total_price NUMERIC(12,2) NOT NULL,
  status      VARCHAR(20) NOT NULL DEFAULT 'pending',
  created_at  TIMESTAMPTZ NOT NULL DEFAULT NOW(),
  updated_at  TIMESTAMPTZ NOT NULL DEFAULT NOW(),
  CONSTRAINT orders_total_check CHECK (total_price >= 0),
  CONSTRAINT orders_status_check CHECK (status IN ('pending','shipped','delivered'))
);

CREATE TABLE order_items (
  id         BIGSERIAL PRIMARY KEY,
  order_id   BIGINT NOT NULL REFERENCES orders(id) ON DELETE CASCADE,
  product_id BIGINT NOT NULL REFERENCES products(id) ON DELETE RESTRICT,
  quantity   INT NOT NULL,
  price_each NUMERIC(12,2) NOT NULL,
  CONSTRAINT order_items_qty_check CHECK (quantity > 0),
  CONSTRAINT order_items_price_each_check CHECK (price_each >= 0)
);

CREATE INDEX idx_products_category ON products(category);
CREATE INDEX idx_orders_user_id ON orders(user_id);
CREATE INDEX idx_order_items_order_id ON order_items(order_id);

-- Default admin (local). Password: admin123
-- If this email already exists, this statement upgrades the account to admin.
INSERT INTO users (name, email, password_hash, role) VALUES
(
  'Store Admin',
  'admin@materielmarine.local',
  '$2y$10$FruB2iPGaeIYA/8jN6Ak7uCBZDSBDfcYQ8lEyXLKGpPHBtIulXP6m',
  'admin'
)
ON CONFLICT (email) DO UPDATE
SET role = 'admin',
    password_hash = EXCLUDED.password_hash,
    name = EXCLUDED.name;

-- Seed categories
INSERT INTO categories (name) VALUES
('Safety'),
('Navigation'),
('Fishing'),
('Maintenance')
ON CONFLICT DO NOTHING;

-- Seed products
INSERT INTO products (name, description, price, stock, category, image) VALUES
('Automatic Life Jacket 150N', 'Comfortable automatic inflation life jacket for offshore safety.', 89.99, 25, 'Safety', 'assets/images/products/photos/life-jacket.jpg'),
('LED Navigation Lights Set', 'Red/green bow lights + white stern light, low power draw.', 49.90, 40, 'Navigation', 'assets/images/products/photos/nav-lights.jpg'),
('Marine GPS Chartplotter Mount', 'Universal mount for 5-7 inch chartplotters, corrosion-resistant.', 29.50, 30, 'Navigation', 'assets/images/products/photos/gps-mount.jpg'),
('Saltwater Fishing Tackle Kit', 'Starter kit with hooks, lures, leaders, and swivels.', 24.99, 60, 'Fishing', 'assets/images/products/photos/fishing-kit.jpg'),
('Marine Engine Oil 4L', 'High-performance 4-stroke marine engine oil.', 34.95, 50, 'Maintenance', 'assets/images/products/photos/engine-oil.jpg')
;

COMMIT;

