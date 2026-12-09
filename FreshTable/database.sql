-- FreshTable Database Schema
-- Run this in phpMyAdmin or MySQL CLI to create the database

CREATE DATABASE IF NOT EXISTS freshtable_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE freshtable_db;

-- Menu Items Table
CREATE TABLE IF NOT EXISTS menu_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    category VARCHAR(100) DEFAULT 'Main Course',
    price DECIMAL(10,2) NOT NULL,
    stock INT DEFAULT 0,
    is_available BOOLEAN DEFAULT 1,
    image_url VARCHAR(500),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Orders Table
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_number VARCHAR(50) NOT NULL UNIQUE,
    customer_name VARCHAR(255) NOT NULL,
    phone VARCHAR(50),
    email VARCHAR(255),
    table_number VARCHAR(10),
    total DECIMAL(10,2) DEFAULT 0,
    status ENUM('pending', 'preparing', 'ready', 'completed', 'cancelled') DEFAULT 'pending',
    is_dine_in BOOLEAN DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Order Items Table
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    item_id INT NOT NULL,
    item_name VARCHAR(255) NOT NULL,
    quantity INT DEFAULT 1,
    unit_price DECIMAL(10,2) DEFAULT 0,
    subtotal DECIMAL(10,2) DEFAULT 0,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (item_id) REFERENCES menu_items(id) ON DELETE CASCADE
);

-- Insert Sample Menu Items
INSERT INTO menu_items (name, description, category, price, stock, is_available) VALUES
('Butter Chicken', 'Tender chicken in creamy tomato gravy with butter and spices', 'Main Course', 350.00, 15, 1),
('Paneer Tikka', 'Grilled paneer with peppers and onions, served with mint chutney', 'Starters', 250.00, 10, 1),
('Garlic Naan', 'Fresh baked naan with garlic butter', 'Starters', 80.00, 30, 1),
('Vegetable Biryani', 'Fragrant basmati rice with mixed vegetables and spices', 'Main Course', 280.00, 12, 1),
('Lahori Chana', 'Spicy chickpea curry with flaky bread', 'Main Course', 220.00, 20, 1),
('Mango Lassi', 'Sweet yogurt drink with mango puree', 'Beverages', 150.00, 25, 1),
('Masala Chai', 'Traditional spiced tea', 'Beverages', 80.00, 40, 1),
('Gulab Jamun', 'Soft milk-based dumplings in sugar syrup', 'Desserts', 180.00, 20, 1),
('Tandoori Chicken', 'Marinated chicken grilled in clay oven', 'Main Course', 320.00, 10, 1),
('Dal Makhani', 'Creamy black lentils slow-cooked with butter', 'Main Course', 260.00, 8, 1);

-- Create Indexes for Performance
CREATE INDEX idx_orders_status ON orders(status);
CREATE INDEX idx_orders_created ON orders(created_at);
CREATE INDEX idx_menu_category ON menu_items(category);
CREATE INDEX idx_staff_stock ON menu_items(stock);