-- Create database
CREATE DATABASE IF NOT EXISTS circuitcity2;
USE circuitcity2;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email (email)
);

-- Products table
CREATE TABLE IF NOT EXISTS products (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(200) NOT NULL,
    brand VARCHAR(50) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    description TEXT,
    image VARCHAR(255) DEFAULT 'default.jpg',
    stock INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_brand (brand),
    INDEX idx_stock (stock)
);

-- Orders table
CREATE TABLE IF NOT EXISTS orders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    status VARCHAR(50) DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_status (status)
);

-- Order items table
CREATE TABLE IF NOT EXISTS order_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    INDEX idx_order_id (order_id)
);

-- Newsletter subscribers
CREATE TABLE IF NOT EXISTS subscribers (
    id INT PRIMARY KEY AUTO_INCREMENT,
    email VARCHAR(100) UNIQUE NOT NULL,
    subscribed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert 100 phone products
INSERT INTO products (name, brand, price, description, image, stock) VALUES
-- Infinix phones (15 products)
('Infinix Note 30 Pro', 'Infinix', 299.99, '6.78" FHD+ Display, 108MP Camera, 5000mAh Battery', 'infinix_note30pro.jpg', 25),
('Infinix Hot 30i', 'Infinix', 149.99, '6.6" HD+ Display, 50MP Camera, 5000mAh Battery', 'infinix_hot30i.jpg', 30),
('Infinix Zero 30', 'Infinix', 399.99, '6.78" AMOLED Display, 108MP OIS Camera, 5000mAh', 'infinix_zero30.jpg', 20),
('Infinix Smart 8', 'Infinix', 99.99, '6.6" Display, 50MP Camera, 5000mAh Battery', 'infinix_smart8.jpg', 40),
('Infinix Hot 40 Pro', 'Infinix', 199.99, '6.78" FHD+ Display, 108MP Camera, 5000mAh', 'infinix_hot40pro.jpg', 35),
('Infinix Note 30', 'Infinix', 249.99, '6.78" FHD+ Display, 64MP Camera, 5000mAh', 'infinix_note30.jpg', 28),
('Infinix Hot 30', 'Infinix', 179.99, '6.78" FHD+ Display, 50MP Camera, 5000mAh', 'infinix_hot30.jpg', 32),
('Infinix Zero 5G', 'Infinix', 349.99, '6.78" FHD+ 120Hz Display, 48MP Camera, 5000mAh', 'infinix_zero5g.jpg', 22),
('Infinix Smart 7', 'Infinix', 89.99, '6.6" Display, 13MP Camera, 5000mAh', 'infinix_smart7.jpg', 45),
('Infinix Hot 20', 'Infinix', 159.99, '6.6" Display, 50MP Camera, 5000mAh', 'infinix_hot20.jpg', 30),
('Infinix Note 12', 'Infinix', 229.99, '6.7" AMOLED Display, 50MP Camera, 5000mAh', 'infinix_note12.jpg', 25),
('Infinix Hot 12', 'Infinix', 139.99, '6.82" Display, 50MP Camera, 5000mAh', 'infinix_hot12.jpg', 38),
('Infinix Zero Ultra', 'Infinix', 449.99, '6.8" AMOLED 120Hz, 200MP Camera, 4500mAh', 'infinix_zeroultra.jpg', 15),
('Infinix Note 11', 'Infinix', 209.99, '6.95" FHD+ Display, 50MP Camera, 5000mAh', 'infinix_note11.jpg', 27),
('Infinix Hot 11S', 'Infinix', 129.99, '6.78" FHD+ Display, 50MP Camera, 5000mAh', 'infinix_hot11s.jpg', 33),

-- Vivo phones (15 products)
('Vivo V29', 'Vivo', 449.99, '6.78" AMOLED Display, 50MP OIS Camera, 4600mAh', 'vivo_v29.jpg', 22),
('Vivo Y27', 'Vivo', 199.99, '6.64" FHD+ Display, 50MP Camera, 5000mAh', 'vivo_y27.jpg', 35),
('Vivo V27', 'Vivo', 399.99, '6.78" AMOLED Display, 50MP OIS Camera, 4600mAh', 'vivo_v27.jpg', 25),
('Vivo Y100', 'Vivo', 299.99, '6.67" AMOLED Display, 50MP Camera, 4500mAh', 'vivo_y100.jpg', 30),
('Vivo Y16', 'Vivo', 149.99, '6.51" HD+ Display, 13MP Camera, 5000mAh', 'vivo_y16.jpg', 40),
('Vivo Y35', 'Vivo', 229.99, '6.58" FHD+ Display, 50MP Camera, 5000mAh', 'vivo_y35.jpg', 32),
('Vivo V25', 'Vivo', 379.99, '6.44" AMOLED Display, 64MP OIS Camera, 4500mAh', 'vivo_v25.jpg', 20),
('Vivo Y22', 'Vivo', 179.99, '6.55" Display, 50MP Camera, 5000mAh', 'vivo_y22.jpg', 38),
('Vivo Y02', 'Vivo', 119.99, '6.51" Display, 8MP Camera, 5000mAh', 'vivo_y02.jpg', 45),
('Vivo Y55', 'Vivo', 259.99, '6.58" FHD+ Display, 50MP Camera, 5000mAh', 'vivo_y55.jpg', 28),
('Vivo V23', 'Vivo', 429.99, '6.44" AMOLED Display, 64MP Camera, 4200mAh', 'vivo_v23.jpg', 18),
('Vivo Y21', 'Vivo', 189.99, '6.51" Display, 13MP Camera, 5000mAh', 'vivo_y21.jpg', 35),
('Vivo Y76', 'Vivo', 319.99, '6.58" FHD+ Display, 50MP Camera, 4100mAh', 'vivo_y76.jpg', 24),
('Vivo Y15', 'Vivo', 159.99, '6.51" Display, 13MP Camera, 5000mAh', 'vivo_y15.jpg', 40),
('Vivo Y33s', 'Vivo', 239.99, '6.58" FHD+ Display, 50MP Camera, 5000mAh', 'vivo_y33s.jpg', 30),

-- Realme phones (17 products)
('Realme 11 Pro+', 'Realme', 449.99, '6.7" AMOLED 120Hz, 200MP Camera, 5000mAh', 'realme_11proplus.jpg', 20),
('Realme 11 Pro', 'Realme', 379.99, '6.7" AMOLED 120Hz, 100MP Camera, 5000mAh', 'realme_11pro.jpg', 25),
('Realme C55', 'Realme', 179.99, '6.72" FHD+ Display, 64MP Camera, 5000mAh', 'realme_c55.jpg', 35),
('Realme C53', 'Realme', 149.99, '6.74" FHD+ Display, 50MP Camera, 5000mAh', 'realme_c53.jpg', 40),
('Realme Narzo 60 Pro', 'Realme', 349.99, '6.7" AMOLED 120Hz, 100MP OIS Camera, 5000mAh', 'realme_narzo60pro.jpg', 22),
('Realme 10', 'Realme', 249.99, '6.4" AMOLED Display, 50MP Camera, 5000mAh', 'realme_10.jpg', 30),
('Realme C35', 'Realme', 169.99, '6.6" FHD+ Display, 50MP Camera, 5000mAh', 'realme_c35.jpg', 38),
('Realme 9 Pro+', 'Realme', 329.99, '6.4" AMOLED 90Hz, 50MP OIS Camera, 4500mAh', 'realme_9proplus.jpg', 24),
('Realme C30', 'Realme', 99.99, '6.5" Display, 8MP Camera, 5000mAh', 'realme_c30.jpg', 50),
('Realme Narzo 50', 'Realme', 199.99, '6.6" FHD+ 120Hz, 50MP Camera, 5000mAh', 'realme_narzo50.jpg', 32),
('Realme 9', 'Realme', 229.99, '6.4" AMOLED Display, 108MP Camera, 5000mAh', 'realme_9.jpg', 28),
('Realme C33', 'Realme', 129.99, '6.5" Display, 50MP Camera, 5000mAh', 'realme_c33.jpg', 42),
('Realme GT Neo 3', 'Realme', 499.99, '6.7" AMOLED 120Hz, 50MP Camera, 5000mAh', 'realme_gtneo3.jpg', 18),
('Realme 8', 'Realme', 209.99, '6.4" AMOLED Display, 64MP Camera, 5000mAh', 'realme_8.jpg', 30),
('Realme C25s', 'Realme', 159.99, '6.5" Display, 48MP Camera, 6000mAh', 'realme_c25s.jpg', 35),
('Realme Narzo 30', 'Realme', 189.99, '6.5" FHD+ 90Hz, 48MP Camera, 5000mAh', 'realme_narzo30.jpg', 33),
('Realme C21', 'Realme', 119.99, '6.5" Display, 13MP Camera, 5000mAh', 'realme_c21.jpg', 45),

-- Oppo phones (17 products)
('Oppo Reno 10 Pro+', 'Oppo', 599.99, '6.74" AMOLED 120Hz, 50MP Camera, 4700mAh', 'oppo_reno10proplus.jpg', 18),
('Oppo Reno 10', 'Oppo', 449.99, '6.7" AMOLED 120Hz, 64MP Camera, 5000mAh', 'oppo_reno10.jpg', 22),
('Oppo A78', 'Oppo', 249.99, '6.43" AMOLED Display, 50MP Camera, 5000mAh', 'oppo_a78.jpg', 30),
('Oppo A58', 'Oppo', 199.99, '6.72" FHD+ Display, 50MP Camera, 5000mAh', 'oppo_a58.jpg', 35),
('Oppo A17', 'Oppo', 149.99, '6.56" HD+ Display, 50MP Camera, 5000mAh', 'oppo_a17.jpg', 40),
('Oppo Reno 8', 'Oppo', 399.99, '6.4" AMOLED 90Hz, 50MP Camera, 4500mAh', 'oppo_reno8.jpg', 25),
('Oppo A77', 'Oppo', 229.99, '6.56" HD+ Display, 50MP Camera, 5000mAh', 'oppo_a77.jpg', 32),
('Oppo F21 Pro', 'Oppo', 329.99, '6.43" AMOLED Display, 64MP Camera, 4500mAh', 'oppo_f21pro.jpg', 24),
('Oppo A57', 'Oppo', 179.99, '6.56" HD+ Display, 13MP Camera, 5000mAh', 'oppo_a57.jpg', 38),
('Oppo A16', 'Oppo', 139.99, '6.52" Display, 13MP Camera, 5000mAh', 'oppo_a16.jpg', 42),
('Oppo Reno 7', 'Oppo', 379.99, '6.4" AMOLED 90Hz, 64MP Camera, 4500mAh', 'oppo_reno7.jpg', 20),
('Oppo A96', 'Oppo', 269.99, '6.59" FHD+ 90Hz, 50MP Camera, 5000mAh', 'oppo_a96.jpg', 28),
('Oppo A76', 'Oppo', 219.99, '6.56" HD+ Display, 13MP Camera, 5000mAh', 'oppo_a76.jpg', 33),
('Oppo F19 Pro', 'Oppo', 299.99, '6.43" AMOLED Display, 48MP Camera, 4310mAh', 'oppo_f19pro.jpg', 22),
('Oppo A54', 'Oppo', 189.99, '6.51" Display, 13MP Camera, 5000mAh', 'oppo_a54.jpg', 35),
('Oppo A15s', 'Oppo', 129.99, '6.52" Display, 13MP Camera, 4230mAh', 'oppo_a15s.jpg', 40),
('Oppo A95', 'Oppo', 279.99, '6.43" AMOLED Display, 48MP Camera, 5000mAh', 'oppo_a95.jpg', 26),

-- Redmi phones (18 products)
('Redmi Note 13 Pro+', 'Redmi', 399.99, '6.67" AMOLED 120Hz, 200MP Camera, 5000mAh', 'redmi_note13proplus.jpg', 25),
('Redmi Note 13 Pro', 'Redmi', 329.99, '6.67" AMOLED 120Hz, 200MP Camera, 5100mAh', 'redmi_note13pro.jpg', 30),
('Redmi Note 13', 'Redmi', 249.99, '6.67" AMOLED 120Hz, 108MP Camera, 5000mAh', 'redmi_note13.jpg', 35),
('Redmi 13C', 'Redmi', 129.99, '6.74" HD+ Display, 50MP Camera, 5000mAh', 'redmi_13c.jpg', 45),
('Redmi 12', 'Redmi', 179.99, '6.79" FHD+ Display, 50MP Camera, 5000mAh', 'redmi_12.jpg', 38),
('Redmi Note 12 Pro', 'Redmi', 299.99, '6.67" AMOLED 120Hz, 50MP OIS Camera, 5000mAh', 'redmi_note12pro.jpg', 28),
('Redmi Note 12', 'Redmi', 229.99, '6.67" AMOLED 120Hz, 48MP Camera, 5000mAh', 'redmi_note12.jpg', 32),
('Redmi 12C', 'Redmi', 109.99, '6.71" HD+ Display, 50MP Camera, 5000mAh', 'redmi_12c.jpg', 48),
('Redmi A2', 'Redmi', 79.99, '6.52" Display, 8MP Camera, 5000mAh', 'redmi_a2.jpg', 55),
('Redmi Note 11', 'Redmi', 209.99, '6.43" AMOLED Display, 50MP Camera, 5000mAh', 'redmi_note11.jpg', 30),
('Redmi 11 Prime', 'Redmi', 169.99, '6.58" FHD+ 90Hz, 50MP Camera, 5000mAh', 'redmi_11prime.jpg', 36),
('Redmi Note 10 Pro', 'Redmi', 279.99, '6.67" AMOLED 120Hz, 108MP Camera, 5020mAh', 'redmi_note10pro.jpg', 25),
('Redmi 10', 'Redmi', 159.99, '6.5" FHD+ 90Hz, 50MP Camera, 5000mAh', 'redmi_10.jpg', 40),
('Redmi Note 11S', 'Redmi', 239.99, '6.43" AMOLED Display, 108MP Camera, 5000mAh', 'redmi_note11s.jpg', 28),
('Redmi 10C', 'Redmi', 139.99, '6.71" Display, 50MP Camera, 5000mAh', 'redmi_10c.jpg', 42),
('Redmi 9', 'Redmi', 149.99, '6.53" FHD+ Display, 13MP Camera, 5000mAh', 'redmi_9.jpg', 38),
('Redmi 10A', 'Redmi', 99.99, '6.53" Display, 13MP Camera, 5000mAh', 'redmi_10a.jpg', 50),
('Redmi Note 10S', 'Redmi', 219.99, '6.43" AMOLED Display, 64MP Camera, 5000mAh', 'redmi_note10s.jpg', 30),

-- Huawei phones (18 products)
('Huawei Nova 11', 'Huawei', 449.99, '6.7" OLED 120Hz, 50MP Camera, 4500mAh', 'huawei_nova11.jpg', 20),
('Huawei Nova Y91', 'Huawei', 249.99, '6.95" Display, 50MP Camera, 7000mAh', 'huawei_novay91.jpg', 28),
('Huawei Nova Y70', 'Huawei', 199.99, '6.75" Display, 48MP Camera, 6000mAh', 'huawei_novay70.jpg', 32),
('Huawei P60 Pro', 'Huawei', 899.99, '6.67" OLED 120Hz, 48MP Camera, 4815mAh', 'huawei_p60pro.jpg', 12),
('Huawei Mate 50', 'Huawei', 799.99, '6.7" OLED 90Hz, 50MP Camera, 4460mAh', 'huawei_mate50.jpg', 15),
('Huawei Nova 10', 'Huawei', 399.99, '6.67" OLED 120Hz, 50MP Camera, 4000mAh', 'huawei_nova10.jpg', 22),
('Huawei Y9a', 'Huawei', 229.99, '6.63" Display, 64MP Camera, 4300mAh', 'huawei_y9a.jpg', 30),
('Huawei Y7a', 'Huawei', 179.99, '6.67" Display, 48MP Camera, 5000mAh', 'huawei_y7a.jpg', 35),
('Huawei Y6p', 'Huawei', 149.99, '6.3" Display, 13MP Camera, 5000mAh', 'huawei_y6p.jpg', 40),
('Huawei P50 Pocket', 'Huawei', 1299.99, '6.9" Foldable OLED, 40MP Camera, 4000mAh', 'huawei_p50pocket.jpg', 8),
('Huawei Nova 9', 'Huawei', 379.99, '6.57" OLED 120Hz, 50MP Camera, 4300mAh', 'huawei_nova9.jpg', 20),
('Huawei Y9s', 'Huawei', 219.99, '6.59" Display, 48MP Camera, 4000mAh', 'huawei_y9s.jpg', 28),
('Huawei P40 Lite', 'Huawei', 299.99, '6.4" Display, 48MP Camera, 4200mAh', 'huawei_p40lite.jpg', 24),
('Huawei Nova 8i', 'Huawei', 329.99, '6.67" Display, 64MP Camera, 4300mAh', 'huawei_nova8i.jpg', 22),
('Huawei Y8p', 'Huawei', 189.99, '6.3" Display, 48MP Camera, 4000mAh', 'huawei_y8p.jpg', 32),
('Huawei Y5p', 'Huawei', 119.99, '5.45" Display, 8MP Camera, 3020mAh', 'huawei_y5p.jpg', 45),
('Huawei Nova 7i', 'Huawei', 279.99, '6.4" Display, 48MP Camera, 4200mAh', 'huawei_nova7i.jpg', 25),
('Huawei Y6s', 'Huawei', 139.99, '6.09" Display, 13MP Camera, 3020mAh', 'huawei_y6s.jpg', 38);
