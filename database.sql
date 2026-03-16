CREATE DATABASE IF NOT EXISTS common_ground;
USE common_ground;

-- --------------------------------------------------------
-- Table structure for table `users`
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    role ENUM('admin', 'user') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- --------------------------------------------------------
-- Table structure for table `packages`
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS packages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    cups INT NOT NULL,
    coffee_based VARCHAR(50) NOT NULL,
    non_coffee VARCHAR(50) NOT NULL,
    fruit_soda VARCHAR(50) NOT NULL,
    description TEXT,
    is_available BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- --------------------------------------------------------
-- Table structure for table `menu_items`
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS menu_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category ENUM('coffee_based', 'non_coffee', 'fruit_soda', 'add_ons') NOT NULL,
    name VARCHAR(100) NOT NULL,
    hot_8oz DECIMAL(10, 2) DEFAULT NULL,
    hot_12oz DECIMAL(10, 2) DEFAULT NULL,
    iced_12oz DECIMAL(10, 2) DEFAULT NULL,
    iced_16oz DECIMAL(10, 2) DEFAULT NULL,
    is_available BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- --------------------------------------------------------
-- Table structure for table `orders`
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total_amount DECIMAL(10, 2) NOT NULL,
    status ENUM('pending', 'processing', 'completed', 'cancelled') DEFAULT 'pending',
    address TEXT NOT NULL,
    phone VARCHAR(20) NOT NULL,
    user_viewed BOOLEAN DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- --------------------------------------------------------
-- Table structure for table `order_items`
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    item_name VARCHAR(100) NOT NULL,
    size VARCHAR(20) DEFAULT NULL,
    price DECIMAL(10, 2) NOT NULL,
    quantity INT NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
);

-- --------------------------------------------------------
-- Initial Data
-- --------------------------------------------------------

-- Default Admin (Password: admin123)
INSERT INTO users (username, password, email, role) 
VALUES ('admin', '$2y$10$VWs5Ilmtn3.MaWtg29sZ6eS1ZJ0E7DtsY2FqYv97TzWm158Z/mE9C', 'admin@commonground.com', 'admin');

-- Default Packages
INSERT INTO packages (name, price, cups, coffee_based, non_coffee, fruit_soda, description) VALUES
('Silver', 3499.00, 40, '3 kinds', '2 kinds', '2 kinds', 'Silver Event Package'),
('Gold', 4599.00, 60, '3 kinds', '2 kinds', '2 kinds', 'Gold Event Package'),
('Platinum', 6999.00, 80, '3 kinds', '3 kinds', '2 kinds', 'Platinum Event Package'),
('Prestige', 8000.00, 100, '3 kinds', '3 kinds', '3 kinds', 'Prestige Event Package'),
('Grand', 10500.00, 150, '4 kinds', '3 kinds', '3 kinds', 'Grand Event Package'),
('Diamond', 16000.00, 200, '4 kinds', '3 kinds', '3 kinds', 'Diamond Event Package');

-- Default Menu Items
-- Coffee Based
INSERT INTO menu_items (category, name, hot_8oz, hot_12oz, iced_12oz, iced_16oz) VALUES
('coffee_based', 'Classic Black Coffee', 29, 39, 39, 49),
('coffee_based', 'Mocha', 39, 59, 49, 59),
('coffee_based', 'Salted Caramel', 39, 59, 49, 59),
('coffee_based', 'Spanish Latte', 49, 59, 59, 69),
('coffee_based', 'Iced Latte', 49, 59, 59, 69),
('coffee_based', 'SC Matcha', 59, 69, 69, 79),
('coffee_based', 'Matcha Latte', 59, 69, 69, 79),
('coffee_based', 'Biscoff Latte', 59, 69, 69, 79);

-- Non-Coffee Based
INSERT INTO menu_items (category, name, hot_8oz, hot_12oz, iced_12oz, iced_16oz) VALUES
('non_coffee', 'Milk', 39, 49, 49, 59),
('non_coffee', 'Chocolate', 39, 49, 49, 59),
('non_coffee', 'Matcha', 49, 59, 59, 69),
('non_coffee', 'Milky Choco', 59, 59, 49, 59),
('non_coffee', 'Milky Strawberry', NULL, NULL, 49, 59),
('non_coffee', 'Milky Oreo', NULL, NULL, 59, 69),
('non_coffee', 'Choco Oreo', NULL, NULL, 59, 69),
('non_coffee', 'Matcha Oreo', NULL, NULL, 69, 79),
('non_coffee', 'Matcha Berry', NULL, NULL, 69, 79),
('non_coffee', 'Hazelnut Milk', NULL, NULL, 59, 69);

-- Fruit Soda (16oz only)
INSERT INTO menu_items (category, name, iced_16oz) VALUES
('fruit_soda', 'Blueberry', 39),
('fruit_soda', 'Green Apple', 39),
('fruit_soda', 'Kiwi', 39),
('fruit_soda', 'Lychee', 39),
('fruit_soda', 'Strawberry', 39),
('fruit_soda', 'Mango', 39),
('fruit_soda', 'Honey Peach', 39);

-- Add-ons
INSERT INTO menu_items (category, name, hot_8oz) VALUES
('add_ons', 'Crushed Cookies', 10),
('add_ons', 'Nata', 10),
('add_ons', 'Crushed Biscoff', 18),
('add_ons', 'Syrup Pump', 10);
