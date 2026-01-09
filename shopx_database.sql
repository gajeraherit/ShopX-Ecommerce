-- ShopX E-Commerce Database Schema
-- Created: 2026-01-09
DROP DATABASE IF EXISTS shopx_db;
CREATE DATABASE shopx_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE shopx_db;
-- Users Table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email (email)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
-- Admin Table
CREATE TABLE admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email (email)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
-- Products Table
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    image VARCHAR(255),
    stock INT DEFAULT 0,
    category VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_category (category),
    INDEX idx_price (price)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
-- Orders Table
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total_amount DECIMAL(10, 2) NOT NULL,
    status ENUM(
        'pending',
        'processing',
        'shipped',
        'delivered',
        'cancelled'
    ) DEFAULT 'pending',
    shipping_address TEXT NOT NULL,
    shipping_name VARCHAR(100) NOT NULL,
    shipping_phone VARCHAR(20) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_status (status),
    INDEX idx_created_at (created_at)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
-- Order Items Table
CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    INDEX idx_order_id (order_id),
    INDEX idx_product_id (product_id)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
-- Insert Default Admin
-- Password: admin123 (hashed with PASSWORD_BCRYPT)
INSERT INTO admin (name, email, password)
VALUES (
        'Admin',
        'admin@shopx.com',
        '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'
    );
-- Insert Sample Products
INSERT INTO products (name, description, price, image, stock, category)
VALUES (
        'Premium Laptop',
        'High-performance laptop with 16GB RAM, 512GB SSD, and stunning display. Perfect for professionals and creators.',
        1299.99,
        'laptop.jpg',
        15,
        'Electronics'
    ),
    (
        'Smartphone Pro',
        'Latest flagship smartphone with advanced camera system, 5G connectivity, and all-day battery life.',
        899.99,
        'smartphone.jpg',
        25,
        'Electronics'
    ),
    (
        'Wireless Headphones',
        'Premium noise-cancelling headphones with superior sound quality and 30-hour battery life.',
        249.99,
        'headphones.jpg',
        40,
        'Electronics'
    ),
    (
        'Running Sneakers',
        'Lightweight and comfortable running shoes with advanced cushioning technology.',
        129.99,
        'sneakers.jpg',
        50,
        'Fashion'
    ),
    (
        'Smartwatch Elite',
        'Feature-packed smartwatch with fitness tracking, heart rate monitor, and GPS.',
        349.99,
        'watch.jpg',
        30,
        'Electronics'
    ),
    (
        'Travel Backpack',
        'Durable and spacious backpack with laptop compartment and water-resistant material.',
        79.99,
        'backpack.jpg',
        35,
        'Fashion'
    ),
    (
        'Coffee Maker Deluxe',
        'Programmable coffee maker with thermal carafe and brew strength control.',
        89.99,
        'coffee-maker.jpg',
        20,
        'Home'
    ),
    (
        'LED Desk Lamp',
        'Modern desk lamp with adjustable brightness, USB charging port, and sleek design.',
        45.99,
        'desk-lamp.jpg',
        45,
        'Home'
    ),
    (
        'Indoor Plant Set',
        'Beautiful set of 3 low-maintenance indoor plants to brighten your space.',
        34.99,
        'plant.jpg',
        60,
        'Home'
    ),
    (
        'Polarized Sunglasses',
        'Stylish sunglasses with UV protection and polarized lenses.',
        59.99,
        'sunglasses.jpg',
        55,
        'Accessories'
    ),
    (
        'Leather Wallet',
        'Premium genuine leather wallet with RFID protection and multiple card slots.',
        49.99,
        'wallet.jpg',
        40,
        'Accessories'
    ),
    (
        'Stainless Water Bottle',
        'Insulated water bottle that keeps drinks cold for 24 hours or hot for 12 hours.',
        29.99,
        'water-bottle.jpg',
        70,
        'Accessories'
    );
-- Insert Sample User for Testing
-- Password: user123
INSERT INTO users (name, email, password, phone)
VALUES (
        'John Doe',
        'user@shopx.com',
        '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
        '+1234567890'
    );