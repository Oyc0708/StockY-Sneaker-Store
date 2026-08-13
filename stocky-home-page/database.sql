CREATE DATABASE IF NOT EXISTS stocky_home CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE stocky_home;

DROP TABLE IF EXISTS products;
CREATE TABLE products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  brand VARCHAR(100) NOT NULL,
  slug VARCHAR(150) NOT NULL UNIQUE,
  image VARCHAR(255) NOT NULL,
  lowest_price DECIMAL(10,2) NOT NULL DEFAULT 0,
  highest_price DECIMAL(10,2) NOT NULL DEFAULT 0,
  release_date DATE NULL,
  description TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE cart (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT DEFAULT NULL,
  session_id VARCHAR(128) DEFAULT NULL,
  product_id INT NOT NULL,
  size VARCHAR(10) NOT NULL,
  quantity INT NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (product_id) REFERENCES products(id),
  UNIQUE KEY unique_cart_item (user_id, session_id, product_id, size)
);

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE addresses (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  fullname VARCHAR(100) NOT NULL,
  phone VARCHAR(20) NOT NULL,
  line1 VARCHAR(255) NOT NULL,
  line2 VARCHAR(255),
  city VARCHAR(100) NOT NULL,
  state VARCHAR(100) NOT NULL,
  postal VARCHAR(20) NOT NULL,
  country VARCHAR(100) NOT NULL,
  is_default BOOLEAN DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE sizes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL UNIQUE,
  shoe_size VARCHAR(10),
  apparel_size VARCHAR(10),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE favorite_lists (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  name VARCHAR(100) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE portfolio_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  name VARCHAR(150) NOT NULL,
  category ENUM('products','nfts') DEFAULT 'products',
  qty INT DEFAULT 1,
  price DECIMAL(10,2) DEFAULT 0.00,
  note VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS payment_methods (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  brand VARCHAR(30) NOT NULL,       -- e.g. Visa, MasterCard
  last4 CHAR(4) NOT NULL,           -- last 4 digits only
  expiry CHAR(5) NOT NULL,          -- MM/YY
  token VARCHAR(100) NOT NULL,      -- gateway token / placeholder
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX (user_id),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    session_id VARCHAR(255) NULL,
    address_id INT NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    payment_method VARCHAR(50) NOT NULL,
    status ENUM('pending','paid','shipped','completed','cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (address_id) REFERENCES addresses(id) ON DELETE CASCADE
);

CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    size VARCHAR(20) NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

INSERT INTO products (name, brand, slug, image, lowest_price, highest_price, release_date, description)
VALUES
('Nike Air Force 1 Low White', 'Nike', 'nike-air-force-1-low-white', 'images/af1-low-white.jpeg', 120, 220, '2021-05-01', 'Timeless all-white AF1, must-have in every sneaker rotation.'),
('Nike Dunk Low Panda', 'Nike', 'nike-dunk-low-panda', 'images/dunk-panda.webp', 150, 350, '2022-01-10', 'The viral black and white Dunk Low colorway.'),
('Nike Air Max 97 Silver Bullet', 'Nike', 'nike-air-max-97-silver-bullet', 'images/air-max-97.avif', 190, 300, '2021-11-15', 'OG Silver Bullet colorway of the Air Max 97.'),
('Nike Air Jordan 11 Retro Concord', 'Jordan', 'air-jordan-11-retro-concord', 'images/jordan-11-concord.webp', 400, 650, '2018-12-08', 'One of the most iconic Jordan 11s ever released.'),
('Nike Air Jordan 1 Retro Chicago', 'Jordan', 'air-jordan-1-retro-chicago', 'images/jordan-1-chicago.avif', 700, 1200, '2015-05-30', 'Legendary Jordan 1 “Chicago” colorway.'),
('Nike Air Jordan 4 Bred', 'Jordan', 'air-jordan-4-bred', 'images/jordan-4-bred.avif', 550, 900, '2019-05-04', 'Classic Jordan 4 in Black/Red colorway.'),
('Nike SB Dunk Low Travis Scott', 'Nike', 'nike-sb-dunk-low-travis-scott', 'images/travis-scott-sb.avif', 1600, 2200, '2020-02-29', 'Limited collab with Travis Scott.'),
('Adidas Yeezy Boost 350 V2 Zebra', 'Adidas', 'yeezy-boost-350-v2-zebra', 'images/yeezy-zebra.avif', 280, 500, '2020-12-05', 'One of the most popular Yeezy colorways ever released.'),
('Adidas Yeezy 700 Wave Runner', 'Adidas', 'yeezy-700-wave-runner', 'images/yeezy-700.avif', 400, 700, '2017-08-12', 'The OG chunky “dad shoe” that started the trend.'),
('Adidas Samba OG Black White', 'Adidas', 'adidas-samba-og-black-white', 'images/samba-og.avif', 100, 180, '2021-04-15', 'Retro Adidas classic reintroduced to the mainstream.'),
('Adidas Ultra Boost 22 White', 'Adidas', 'adidas-ultraboost-22-white', 'images/ultraboost-22.avif', 180, 250, '2022-03-01', 'Performance running meets casual style.'),
('Jordan 1 Retro High University Blue', 'Jordan', 'air-jordan-1-retro-university-blue', 'images/jordan-1-unc.avif', 450, 750, '2021-03-06', 'UNC-inspired Jordan 1 with premium suede.'),
('Jordan 4 Retro Military Black', 'Jordan', 'air-jordan-4-retro-military-black', 'images/jordan-4-military.avif', 500, 800, '2022-05-21', 'Clean black and white take on the AJ4.'),
('Jordan 6 Retro Carmine', 'Jordan', 'air-jordan-6-retro-carmine', 'images/jordan-6-carmine.avif', 380, 600, '2021-02-13', 'OG “Carmine” colorway of the Jordan 6.'),
('Jordan 5 Retro Grape', 'Jordan', 'air-jordan-5-retro-grape', 'images/jordan-5-grape.avif', 300, 500, '2013-05-04', 'Vibrant purple and teal accents.'),
('Jordan 3 Retro Black Cement', 'Jordan', 'air-jordan-3-retro-black-cement', 'images/jordan-3-black-cement.avif', 450, 700, '2018-02-17', 'Classic Jordan 3 featuring elephant print.'),
('Converse Chuck Taylor 70s High Black', 'Converse', 'converse-chuck-taylor-70s-high-black', 'images/chuck-taylor.jpeg', 85, 120, '2021-06-01', 'Timeless Chuck Taylor high-top.'),
('New Balance 550 White Green', 'New Balance', 'new-balance-550-white-green', 'images/nb-550.avif', 150, 280, '2021-09-01', 'Retro basketball silhouette with clean white/green combo.'),
('New Balance 990v5 Grey', 'New Balance', 'new-balance-990v5-grey', 'images/nb-990.avif', 180, 250, '2019-04-12', 'Premium Made in USA running shoe.'),
('Puma Suede Classic Red', 'Puma', 'puma-suede-classic-red', 'images/puma-suede.jpeg', 70, 120, '2020-09-10', 'Iconic Puma Suede in bold red.');
