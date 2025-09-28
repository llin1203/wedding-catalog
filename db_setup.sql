-- Database setup for Wedding Catalog
-- Run this SQL script to create the required tables

CREATE TABLE IF NOT EXISTS catalog_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10,2),
    image VARCHAR(255),
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    item_id INT NOT NULL,
    customer_contact VARCHAR(255) NOT NULL,
    book_date DATE NOT NULL,
    order_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    status ENUM('pending', 'confirmed', 'completedd') DEFAULT 'pending',
    FOREIGN KEY (item_id) REFERENCES catalog_items(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert a default admin user (password: admin123 - hashed)
INSERT INTO admins (email, password) VALUES ('admin@example.com', '$2y$10$IXvWS83HZP1D/eL379DgqOChfgYoX2WbbPqR01cZ/oUFcKDkLrvhW');

-- Migration: Change quantity to book_date for existing databases
-- Run this if you have existing data and the quantity column exists
-- ALTER TABLE orders DROP COLUMN quantity;
-- ALTER TABLE orders ADD COLUMN book_date DATE NOT NULL AFTER customer_contact;
