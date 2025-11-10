
CREATE DATABASE IF NOT EXISTS superbdeal_db;
USE superbdeal_db;

-- SERVICES (added UNIQUE on title+category)
CREATE TABLE IF NOT EXISTS services (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    prices JSON NOT NULL,
    description TEXT NOT NULL,
    features VARCHAR(255),
    duration VARCHAR(50),
    warranty VARCHAR(50),
    category VARCHAR(100) NOT NULL,
    img VARCHAR(100),
    UNIQUE KEY uk_title_category (title, category),
    INDEX idx_category (category)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- TYRES
CREATE TABLE IF NOT EXISTS tyres (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    brand VARCHAR(50) NOT NULL,
    title VARCHAR(100) NOT NULL,
    size VARCHAR(50) NOT NULL,
    pattern VARCHAR(50),
    load_speed VARCHAR(50),
    prices JSON NOT NULL,
    description TEXT NOT NULL,
    features VARCHAR(255),
    warranty VARCHAR(50),
    stock INT NOT NULL DEFAULT 0,
    category VARCHAR(100) NOT NULL DEFAULT 'Premium Tyre Collection',
    img VARCHAR(100),
    INDEX idx_brand (brand)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- USERS
CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(100) NOT NULL,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('customer','staff','manager','admin') NOT NULL DEFAULT 'customer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_username (username),
    INDEX idx_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ORDERS (added index on appointment_date)
CREATE TABLE IF NOT EXISTS orders (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    item_id INT UNSIGNED NOT NULL,
    is_tyre TINYINT(1) NOT NULL,
    quantity INT DEFAULT 1,
    purchase_type VARCHAR(20),
    buy_subtype VARCHAR(20),
    delivery_address TEXT,
    amount DECIMAL(10,2) NOT NULL,
    shipping_fee DECIMAL(10,2) DEFAULT 0.00,
    vehicle_type VARCHAR(50) NOT NULL,
    car_model VARCHAR(100),
    plate_number VARCHAR(20),
    contact_phone VARCHAR(20) NOT NULL,
    notes TEXT,
    appointment_date DATETIME DEFAULT NULL,
    status VARCHAR(20) DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_user_id (user_id),
    INDEX idx_item_id (item_id),
    INDEX idx_appointment_date (appointment_date),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- AUDIT_TRAIL
CREATE TABLE IF NOT EXISTS audit_trail (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    action VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL,
    timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- TRIGGER for audit on order insert (unchanged, flawless)
DELIMITER //
CREATE TRIGGER orders_after_insert
AFTER INSERT ON orders
FOR EACH ROW
BEGIN
    DECLARE user_role VARCHAR(20);
    SELECT role INTO user_role FROM users WHERE id = NEW.user_id;
    INSERT INTO audit_trail (user_id, action, role)
    VALUES (NEW.user_id, CONCAT('Placed order ID: ', NEW.id), user_role);
END //
DELIMITER ;

-- Truncate and re-insert for clean data (standardized img with assets/, prices with ₱ ranges; fixed truncate order)
SET FOREIGN_KEY_CHECKS=0;
TRUNCATE TABLE services;
TRUNCATE TABLE tyres;
TRUNCATE TABLE audit_trail;
TRUNCATE TABLE orders;
TRUNCATE TABLE users;
SET FOREIGN_KEY_CHECKS=1;

-- Users (use proper bcrypt hashes in production; placeholders here)
INSERT INTO users (fullname, username, email, password, role)
VALUES 
('Test User', 'testuser', 'testuser@example.com', '$2y$10$Kj5O7wZ0K6p6f6f6f6f6f.v6f6f6f6f6f6f6f6f6f6f6f6f6f', 'customer'),
('Admin User', 'admin', 'admin@example.com', '$2y$10$Kj5O7wZ0K6p6f6f6f6f6f.v6f6f6f6f6f6f6f6f6f6f6f6f6f', 'admin');

-- Services (all with assets/ img; consistent prices)
INSERT INTO services (title, prices, description, features, duration, warranty, category, img)
VALUES 
('Oil Change', '{"passenger": "₱50–80", "pickup_suv": "₱60–90", "light_truck": "₱70–100"}', 'Basic oil change service.', 'Quick service|High-quality oil', '30 minutes', '3 months', 'Preventive Maintenance', 'assets/oil_change.jpg'),
('Brake Repair', '{"passenger": "₱150–300", "pickup_suv": "₱200–350", "light_truck": "₱250–400"}', 'Repair or replace brakes.', 'Safety check included|Pad replacement', '2 hours', '6 months', 'Brake Services', 'assets/brake_repair.jpg'),
('Brake System Overhaul', '{"passenger": "₱2000–2500", "pickup_suv": "₱2500–3000", "light_truck": "₱3000–3500"}', 'Complete brake inspection and replacement.', 'Pad replacement|Fluid flush|Rotor resurfacing', '3 hours', '6 months', 'Brake Services', 'assets/brake.jpg'),
('Transmission Repair', '{"passenger": "₱3000–4000", "pickup_suv": "₱4000–5000", "light_truck": "₱5000–6000"}', 'Expert transmission diagnostics and fix.', 'Fluid change|Clutch adjustment|Full rebuild if needed', '4-6 hours', '12 months', 'Transmission', 'assets/transmission.jpg'),
('AC System Recharge', '{"passenger": "₱1000–1500", "pickup_suv": "₱1200–1700", "light_truck": "₱1400–1900"}', 'Recharge and repair AC for optimal cooling.', 'Freon refill|Leak check|Compressor test', '1 hour', '3 months', 'AC Services', 'assets/ac.jpg'),
('Suspension Upgrade', '{"passenger": "₱2500–3000", "pickup_suv": "₱3000–3500", "light_truck": "₱3500–4000"}', 'Improve ride quality with new suspension.', 'Shock absorbers|Struts|Alignment', '2 hours', '6 months', 'Suspension', 'assets/suspension.jpg');

-- Tyres (all with assets/ img; consistent prices; increased stock; one per brand as fetched, plus extras if needed)
INSERT INTO tyres (brand, title, size, pattern, load_speed, prices, description, features, warranty, stock, category, img)
VALUES 
('Pirelli', 'P Zero', '225/40R18', 'Asymmetric', '92Y', '{"passenger": "₱10000–12000", "pickup_suv": "₱12000–14000", "light_truck": "₱14000–16000"}', 'High-performance tire designed for sports cars and luxury vehicles, offering superior handling and braking.', 'Ultra high performance|Excellent wet and dry grip|Low noise', '5 years', 20, 'Premium Tyre Collection', 'assets/pirelli_pzero.jpg'),
('Jianxin', 'JX359', '1200R20', 'Radial', '156/153K', '{"passenger": "₱6000–7000", "pickup_suv": "₱7000–8000", "light_truck": "₱8000–9000"}', 'Heavy-duty truck tire suitable for overload conditions, providing durability and long mileage.', 'High load capacity|Wear resistance|Strong traction', '3 years', 20, 'Premium Tyre Collection', 'assets/jianxin_jx359.jpg'),
('Duraturn', 'Mozzo Touring', '205/55R16', 'Symmetric', '91V', '{"passenger": "₱4000–5000", "pickup_suv": "₱5000–6000", "light_truck": "₱6000–7000"}', 'All-season touring tire offering comfort, quiet ride, and good fuel efficiency.', 'Comfortable ride|Low noise|Fuel efficient', '4 years', 20, 'Premium Tyre Collection', 'assets/duraturn_mozzo.jpg'),
('Bridgestone', 'Potenza S001', '245/40R19', 'Asymmetric', '98Y', '{"passenger": "₱11000–13000", "pickup_suv": "₱13000–15000", "light_truck": "₱15000–17000"}', 'Ultra-high performance tire for sports cars, delivering precise handling and high-speed stability.', 'Superior handling|High speed stability|Wet performance', '5 years', 20, 'Premium Tyre Collection', 'assets/bridgestone_potenza.jpg'),
('Michelin', 'Pilot Sport 4', '225/45R17', 'Asymmetric', '91Y', '{"passenger": "₱8000–9000", "pickup_suv": "₱9000–10000", "light_truck": "₱10000–11000"}', 'High-performance summer tyre.', 'Excellent grip|Long-lasting', '5 years', 20, 'Premium Tyre Collection', 'assets/michelin_pilot.jpg'),
('Goodyear', 'Eagle F1', '235/40R18', 'Directional', '95W', '{"passenger": "₱9000–10000", "pickup_suv": "₱10000–11000", "light_truck": "₱11000–12000"}', 'All-season performance tyre.', 'Wet traction|Quiet ride', '4 years', 20, 'Premium Tyre Collection', 'assets/goodyear_eagle.jpg');

-- Add sample orders for testing booked slots (fully booked 2025-10-11 with 5 slots, partial on 2025-10-12 with 2, and one on 2025-10-13)
INSERT INTO orders (user_id, item_id, is_tyre, quantity, purchase_type, amount, vehicle_type, contact_phone, appointment_date, status)
VALUES 
(1, 1, 0, 1, 'service', 50, 'passenger', '09123456789', '2025-10-11 08:00:00', 'pending'),
(1, 1, 0, 1, 'service', 50, 'passenger', '09123456789', '2025-10-11 10:00:00', 'pending'),
(1, 1, 0, 1, 'service', 50, 'passenger', '09123456789', '2025-10-11 13:00:00', 'pending'),
(1, 1, 0, 1, 'service', 50, 'passenger', '09123456789', '2025-10-11 15:00:00', 'pending'),
(1, 1, 0, 1, 'service', 50, 'passenger', '09123456789', '2025-10-11 17:00:00', 'pending'),

(1, 1, 0, 1, 'service', 50, 'passenger', '09123456789', '2025-10-12 08:00:00', 'pending'),
(1, 1, 0, 1, 'service', 50, 'passenger', '09123456789', '2025-10-12 10:00:00', 'pending'),

(1, 1, 0, 1, 'service', 50, 'passenger', '09123456789', '2025-10-13 08:00:00', 'pending');
ALTER TABLE users ADD preferences TEXT DEFAULT '{}';