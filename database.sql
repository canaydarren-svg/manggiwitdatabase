-- ============================================================
--  Mang Inasar – CodeIgniter 3 + MySQL Database
--  Import this in phpMyAdmin
-- ============================================================
CREATE DATABASE IF NOT EXISTS mang_inasar_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE mang_inasar_db;

CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    emoji VARCHAR(10) DEFAULT '🍽️',
    display_order INT DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS menu_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    name VARCHAR(150) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(255),
    is_available TINYINT(1) DEFAULT 1,
    is_featured TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS customers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(150) NOT NULL,
    email VARCHAR(150) UNIQUE,
    phone VARCHAR(30),
    address TEXT,
    password VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(80) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(150),
    email VARCHAR(150),
    role ENUM('admin','staff') DEFAULT 'staff',
    is_active TINYINT(1) DEFAULT 1,
    last_login TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_number VARCHAR(30) UNIQUE NOT NULL,
    customer_id INT,
    customer_name VARCHAR(150),
    customer_phone VARCHAR(30),
    customer_address TEXT,
    delivery_notes TEXT,
    payment_method ENUM('cash','gcash') DEFAULT 'cash',
    gcash_number VARCHAR(30),
    gcash_reference VARCHAR(50),
    subtotal DECIMAL(10,2) NOT NULL DEFAULT 0,
    delivery_fee DECIMAL(10,2) DEFAULT 50.00,
    total_amount DECIMAL(10,2) NOT NULL DEFAULT 0,
    status ENUM('pending','confirmed','preparing','out_for_delivery','delivered','cancelled') DEFAULT 'pending',
    payment_status ENUM('unpaid','paid','refunded') DEFAULT 'unpaid',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    menu_item_id INT NOT NULL,
    item_name VARCHAR(150),
    item_price DECIMAL(10,2),
    quantity INT NOT NULL DEFAULT 1,
    subtotal DECIMAL(10,2),
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (menu_item_id) REFERENCES menu_items(id) ON DELETE RESTRICT
);

CREATE TABLE IF NOT EXISTS payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    payment_method ENUM('cash','gcash') DEFAULT 'cash',
    reference_number VARCHAR(100),
    status ENUM('pending','completed','failed','refunded') DEFAULT 'pending',
    paid_at TIMESTAMP NULL,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) UNIQUE NOT NULL,
    setting_value TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- ── SEED DATA ─────────────────────────────────────────────────

-- Admin account  password = admin123
INSERT INTO users (username, password, full_name, email, role) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 'admin@manginasar.com', 'admin');

-- Settings
INSERT INTO settings (setting_key, setting_value) VALUES
('gcash_number',      '0917 XXX XXXX'),
('gcash_name',        'Mang Inasar'),
('gcash_qr',          ''),
('delivery_fee',      '50.00'),
('restaurant_name',   'Mang Inasar'),
('restaurant_phone',  '+63 912 345 6789'),
('restaurant_address','Your Address Here'),
('restaurant_hours',  '10AM - 9PM Daily');

-- Categories
INSERT INTO categories (name, description, emoji, display_order) VALUES
('Inasal Classics',  'Signature grilled chicken inasal and pork skewers', '🔥', 1),
('Rice Meals',       'Hearty rice meals for any time of day',              '🍚', 2),
('Soups & Sinigang', 'Comforting soups and sour broths',                  '🍲', 3),
('Snacks & Pulutan', 'Crispy bites and share plates',                     '🥩', 4),
('Drinks',           'Refreshing beverages and fruit juices',             '🥤', 5),
('Desserts',         'Sweet endings to your meal',                        '🍮', 6);

-- Menu Items
INSERT INTO menu_items (category_id, name, description, price, is_featured) VALUES
(1,'Chicken Inasal Paa',     'Grilled chicken leg marinated in our secret blend of spices, served with garlic rice and atchara',185.00,1),
(1,'Chicken Inasal Pecho',   'Grilled chicken breast, tender and juicy, perfect with unlimited rice',                           175.00,1),
(1,'BBQ Pork Skewers (3pcs)','Three sticks of succulent pork barbecue grilled to perfection',                                  120.00,0),
(1,'Liempo Inasal',          'Marinated pork belly, slow-grilled for that smoky, charred flavor',                             220.00,1),
(2,'Garlic Fried Rice',      'Fragrant garlic fried rice, a perfect companion to any dish',                                   65.00, 0),
(2,'Pork Adobo Rice Bowl',   'Braised pork adobo served over steamed rice with egg',                                          145.00,0),
(3,'Sinigang na Baboy',      'Classic tamarind-based sour soup with tender pork ribs and fresh vegetables',                  195.00,1),
(3,'Bulalo',                 'Slow-cooked beef shank soup with marrow, corn, and vegetables',                                280.00,1),
(3,'Nilaga',                 'Comforting boiled pork soup with potato and cabbage',                                          175.00,0),
(4,'Crispy Pata',            'Deep-fried pork knuckle, crispy on the outside, tender inside',                               395.00,1),
(4,'Chicharon Bulaklak',     'Crispy deep-fried pork mesentery, a classic Filipino pulutan',                                180.00,0),
(4,'Calamares',              'Lightly battered squid rings, served with garlic aioli',                                      165.00,0),
(5,'Calamansi Juice',        'Fresh-squeezed calamansi with a hint of sweetness',                                           55.00, 0),
(5,'Buko Juice',             'Fresh coconut water straight from young coconuts',                                            65.00, 0),
(5,'Sago at Gulaman',        'Sweet and refreshing brown sugar drink with tapioca and jelly',                               55.00, 0),
(5,'Softdrinks (can)',       'Coke, Sprite, Royal — your choice',                                                           40.00, 0),
(6,'Leche Flan',             'Classic Filipino custard with a golden caramel top',                                          85.00, 0),
(6,'Halo-Halo',              'The ultimate Filipino shaved ice dessert with mixed toppings',                               110.00,1),
(6,'Turon with Langka',      'Crispy banana and jackfruit spring rolls with caramel drizzle',                               65.00, 0);
