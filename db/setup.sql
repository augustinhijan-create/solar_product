-- Solar E-Commerce Database Setup
-- Create database
CREATE DATABASE IF NOT EXISTS solar_ecommerce;
USE solar_ecommerce;

-- Users table for admin authentication
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Products table
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    image VARCHAR(100) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Orders table
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    address TEXT NOT NULL,
    phone VARCHAR(20) NOT NULL,
    total_amount DECIMAL(10, 2) NOT NULL,
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Order items table
CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Insert default admin user (password: admin123)
INSERT INTO users (username, password) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Insert sample products
INSERT INTO products (name, price, image, description) VALUES
('Premium Solar Panel 400W', 299.99, 'solar-panel', 'High-efficiency monocrystalline solar panel with 25-year warranty. Perfect for residential and commercial installations.'),
('Solar Battery 100Ah LiFePO4', 599.99, 'battery', 'Long-lasting lithium iron phosphate battery for energy storage. Maintenance-free with over 6000 charge cycles.'),
('Pure Sine Wave Inverter 2000W', 399.99, 'inverter', 'Convert DC to AC power with pure sine wave output. Compatible with sensitive electronics and appliances.'),
('Solar Charge Controller MPPT 60A', 149.99, 'controller', 'Maximum Power Point Tracking charge controller for optimal efficiency. Protects batteries from overcharging.'),
('Flexible Solar Panel 100W', 199.99, 'flexible-panel', 'Bendable solar panel perfect for RVs, boats, and curved surfaces. Lightweight and durable construction.'),
('Solar Monitoring System', 89.99, 'monitor', 'Real-time monitoring of your solar system performance. Track energy production and consumption via mobile app.'),
('Portable Solar Generator 500W', 799.99, 'battery', 'All-in-one portable power station with built-in solar panels. Perfect for camping and emergency backup.'),
('Solar Water Heater Controller', 129.99, 'controller', 'Intelligent controller for solar water heating systems. Automatic temperature regulation and pump control.'),
('Bifacial Solar Panel 450W', 349.99, 'solar-panel', 'Double-sided solar panel that captures sunlight from both sides. Up to 30% more energy production.'),
('Solar LED Street Light 100W', 249.99, 'monitor', 'Complete solar street lighting solution with motion sensor. Automatic dusk-to-dawn operation.');

-- Insert sample orders for demonstration
INSERT INTO orders (customer_name, email, address, phone, total_amount, order_date) VALUES
('John Smith', 'john.smith@email.com', '123 Main St, Springfield, IL 62701', '+1-555-0123', 899.98, '2024-01-15 10:30:00'),
('Sarah Johnson', 'sarah.j@email.com', '456 Oak Ave, Denver, CO 80202', '+1-555-0456', 449.98, '2024-01-14 14:22:00'),
('Mike Wilson', 'mike.wilson@email.com', '789 Pine Rd, Austin, TX 73301', '+1-555-0789', 1199.97, '2024-01-13 09:15:00'),
('Emily Davis', 'emily.davis@email.com', '321 Elm St, Portland, OR 97201', '+1-555-0321', 299.99, '2024-01-12 16:45:00'),
('Robert Brown', 'robert.b@email.com', '654 Maple Dr, Phoenix, AZ 85001', '+1-555-0654', 729.98, '2024-01-11 11:20:00');

-- Insert sample order items
INSERT INTO order_items (order_id, product_id, quantity, price) VALUES
-- Order 1: John Smith
(1, 1, 2, 299.99),  -- 2x Premium Solar Panel
(1, 4, 2, 149.99),  -- 2x Charge Controller

-- Order 2: Sarah Johnson  
(2, 3, 1, 399.99),  -- 1x Inverter
(2, 6, 1, 89.99),   -- 1x Monitoring System

-- Order 3: Mike Wilson
(3, 2, 1, 599.99),  -- 1x Battery
(3, 1, 2, 299.99),  -- 2x Premium Solar Panel

-- Order 4: Emily Davis
(4, 1, 1, 299.99),  -- 1x Premium Solar Panel

-- Order 5: Robert Brown
(5, 7, 1, 799.99),  -- 1x Portable Generator
(5, 5, 1, 199.99);  -- 1x Flexible Panel

-- Create indexes for better performance
CREATE INDEX idx_orders_date ON orders(order_date);
CREATE INDEX idx_order_items_order_id ON order_items(order_id);
CREATE INDEX idx_order_items_product_id ON order_items(product_id);
CREATE INDEX idx_products_name ON products(name);