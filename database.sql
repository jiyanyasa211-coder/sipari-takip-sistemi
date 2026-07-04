-- Sipariş Takip Sistemi Veritabanı (Order Tracking System)
-- Veritabanı oluşturma
CREATE DATABASE IF NOT EXISTS satis_takip CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE satis_takip;

-- Kullanıcılar (Admin, Kasiyer)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    role ENUM('admin', 'cashier') NOT NULL DEFAULT 'cashier',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Müşteriler
CREATE TABLE customers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    address TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Kuryeler
CREATE TABLE couriers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    status ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Ürünler (Basit Ürün Listesi)
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    category VARCHAR(50),
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Siparişler
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NULL, -- NULL ise gel-al olabilir veya hızlı satış
    courier_id INT NULL,
    user_id INT NOT NULL, -- Siparişi giren kasiyer
    order_type ENUM('delivery', 'pickup') NOT NULL DEFAULT 'delivery',
    status ENUM('pending', 'preparing', 'on_way', 'delivered', 'cancelled') NOT NULL DEFAULT 'pending',
    total_amount DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    note TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    delivered_at TIMESTAMP NULL,
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE SET NULL,
    FOREIGN KEY (courier_id) REFERENCES couriers(id) ON DELETE SET NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE RESTRICT
);

-- Sipariş Kalemleri
CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    unit_price DECIMAL(10,2) NOT NULL,
    subtotal DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE RESTRICT
);

-- Ödemeler
CREATE TABLE payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    payment_method ENUM('cash', 'credit_card') NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    status ENUM('paid', 'unpaid', 'refunded') NOT NULL DEFAULT 'paid',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
);

-- İadeler
CREATE TABLE refunds (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    reason TEXT NOT NULL,
    refund_amount DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
);

-- Adisyon (Dış Sipariş)
CREATE TABLE receipts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    receipt_number VARCHAR(20) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
);

-- DUMMY VERİLER (Örnek Kayıtlar)
-- Şifreler 'password123' (password_hash ile php'de oluşturulmuş varsayılan örnek: $2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi )
INSERT INTO users (username, password, full_name, role) VALUES
('admin', '$2y$10$BHKz5sgveJT5eHPPld.bROcilgw8WH.sOoxzVKn25taRq9smHVAyi', 'Sistem Yöneticisi', 'admin'),
('kasiyer1', '$2y$10$BHKz5sgveJT5eHPPld.bROcilgw8WH.sOoxzVKn25taRq9smHVAyi', 'Ahmet Yılmaz', 'cashier');

INSERT INTO customers (first_name, last_name, phone, address) VALUES
('Ayşe', 'Kaya', '05551112233', 'Atatürk Mah. Cumhuriyet Cad. No:10 D:5 Merkez'),
('Mehmet', 'Demir', '05552223344', 'Bahçelievler Mah. Lale Sok. No:3 Merkez');

INSERT INTO couriers (full_name, phone, status) VALUES
('Ali Kurye', '05441112233', 'active'),
('Veli Kurye', '05442223344', 'active');

INSERT INTO products (name, price, category) VALUES
('Karışık Pizza', 250.00, 'Yemek'),
('Hamburger Menü', 180.00, 'Yemek'),
('Kola (330ml)', 40.00, 'İçecek'),
('Ayran', 25.00, 'İçecek'),
('Patates Kızartması', 60.00, 'Yan Ürün');

-- Örnek Sipariş 1
INSERT INTO orders (customer_id, courier_id, user_id, order_type, status, total_amount, note) VALUES
(1, 1, 2, 'delivery', 'delivered', 290.00, 'Zili çalmayın, bebek uyuyor.');
SET @last_order_1 = LAST_INSERT_ID();

INSERT INTO order_items (order_id, product_id, quantity, unit_price, subtotal) VALUES
(@last_order_1, 1, 1, 250.00, 250.00),
(@last_order_1, 3, 1, 40.00, 40.00);

INSERT INTO payments (order_id, payment_method, amount, status) VALUES
(@last_order_1, 'credit_card', 290.00, 'paid');

-- Örnek Sipariş 2
INSERT INTO orders (customer_id, courier_id, user_id, order_type, status, total_amount) VALUES
(2, NULL, 2, 'pickup', 'pending', 180.00);
SET @last_order_2 = LAST_INSERT_ID();

INSERT INTO order_items (order_id, product_id, quantity, unit_price, subtotal) VALUES
(@last_order_2, 2, 1, 180.00, 180.00);

INSERT INTO payments (order_id, payment_method, amount, status) VALUES
(@last_order_2, 'cash', 180.00, 'unpaid');
