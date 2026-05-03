-- TechPitesti Shop - Database Setup
-- Run this in phpMyAdmin or MySQL CLI

CREATE DATABASE IF NOT EXISTS techpitesti CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE techpitesti;

-- Products table
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    category VARCHAR(100) DEFAULT 'General',
    image_url VARCHAR(255) DEFAULT '',
    stock INT DEFAULT 100,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Orders table
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(255) NOT NULL,
    customer_email VARCHAR(255) NOT NULL,
    product_name VARCHAR(255) NOT NULL,
    product_id INT,
    price DECIMAL(10,2) NOT NULL,
    status VARCHAR(50) DEFAULT 'pending',
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Messages (contact form)
CREATE TABLE IF NOT EXISTS messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Admin users
CREATE TABLE IF NOT EXISTS admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Default admin: username=admin, password=admin123
INSERT INTO admin_users (username, password_hash)
VALUES ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi')
ON DUPLICATE KEY UPDATE username=username;

-- Sample products
INSERT INTO products (name, description, price, category) VALUES
('Gaming Mouse Redragon M711', 'Mouse gaming cu 12400 DPI, iluminare RGB, 7 butoane programabile. Perfect pentru gaming la Pitești.', 129.99, 'Gaming'),
('Tastatură Mecanică Keychron K2', 'Tastatură mecanică wireless compactă, switch-uri Gateron, compatibilă Windows/Mac.', 399.00, 'Tastaturi'),
('Căști Sony WH-1000XM4', 'Căști wireless cu noise cancelling premium, autonomie 30h. Cel mai bun sunet din Pitești.', 1199.00, 'Audio'),
('SSD Kingston A400 480GB', 'SSD SATA III cu viteze de citire 500MB/s. Upgrade rapid pentru orice PC.', 189.00, 'Stocare'),
('Webcam Logitech C920 HD', 'Webcam Full HD 1080p, perfectă pentru streaming, videoconferințe și cursuri online.', 349.00, 'Periferice'),
('Hub USB-C 7-în-1 Baseus', 'Hub multifuncțional cu HDMI 4K, USB 3.0, SD card, PD 100W. Ideal pentru laptop-uri.', 159.00, 'Accesorii'),
('Monitor LG 27\" IPS 144Hz', 'Monitor gaming IPS 27 inch, 144Hz, 1ms, FreeSync. Calitate premium pentru gaming.', 1499.00, 'Monitoare'),
('Placă Video RTX 4060', 'NVIDIA GeForce RTX 4060 8GB GDDR6. Performanță excelentă pentru gaming 1080p/1440p.', 1799.00, 'Componente');
