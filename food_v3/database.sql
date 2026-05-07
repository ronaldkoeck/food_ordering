-- Hotel Food Ordering System Database
-- Created for Meru University of Science and Technology
-- Ronald Koech - CT203/109355/22

CREATE DATABASE IF NOT EXISTS hotel_food_ordering;
USE hotel_food_ordering;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    phone VARCHAR(20),
    password VARCHAR(255) NOT NULL,
    role ENUM('customer','admin') DEFAULT 'customer',
    room_number VARCHAR(20),
    preferred_language VARCHAR(10) DEFAULT 'en',
    profile_image VARCHAR(255) DEFAULT 'default.png',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    is_active TINYINT(1) DEFAULT 1
);

-- Categories table
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    name_sw VARCHAR(100),
    name_fr VARCHAR(100),
    name_de VARCHAR(100),
    name_zh VARCHAR(100),
    description TEXT,
    image VARCHAR(255),
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Menu items table
CREATE TABLE IF NOT EXISTS menu_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT,
    name VARCHAR(150) NOT NULL,
    name_sw VARCHAR(150),
    name_fr VARCHAR(150),
    name_de VARCHAR(150),
    name_zh VARCHAR(150),
    description TEXT,
    description_sw TEXT,
    description_fr TEXT,
    description_de TEXT,
    description_zh TEXT,
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(255) DEFAULT 'default_food.png',
    is_available TINYINT(1) DEFAULT 1,
    preparation_time INT DEFAULT 20,
    calories INT,
    is_featured TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

-- Orders table
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    order_number VARCHAR(20) UNIQUE NOT NULL,
    status ENUM('pending','confirmed','preparing','ready','delivered','cancelled') DEFAULT 'pending',
    total_amount DECIMAL(10,2) NOT NULL,
    delivery_type ENUM('room_service','table','takeaway') DEFAULT 'room_service',
    delivery_location VARCHAR(100),
    payment_method ENUM('cash','mpesa','card','room_charge') DEFAULT 'cash',
    payment_status ENUM('pending','paid','failed') DEFAULT 'pending',
    special_instructions TEXT,
    estimated_time INT DEFAULT 30,
    admin_notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Order items table
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    menu_item_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    unit_price DECIMAL(10,2) NOT NULL,
    subtotal DECIMAL(10,2) NOT NULL,
    special_request TEXT,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (menu_item_id) REFERENCES menu_items(id)
);

-- Notifications table
CREATE TABLE IF NOT EXISTS notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    type ENUM('order','system','promo') DEFAULT 'order',
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Reviews table
CREATE TABLE IF NOT EXISTS reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    menu_item_id INT NOT NULL,
    order_id INT,
    rating INT CHECK (rating BETWEEN 1 AND 5),
    comment TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (menu_item_id) REFERENCES menu_items(id)
);

-- Inventory table
CREATE TABLE IF NOT EXISTS inventory (
    id INT AUTO_INCREMENT PRIMARY KEY,
    item_name VARCHAR(150) NOT NULL,
    quantity DECIMAL(10,2) NOT NULL DEFAULT 0,
    unit VARCHAR(50),
    reorder_level DECIMAL(10,2) DEFAULT 10,
    cost_per_unit DECIMAL(10,2),
    last_updated TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Payments table
CREATE TABLE IF NOT EXISTS payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    payment_method VARCHAR(50),
    transaction_id VARCHAR(100),
    status ENUM('pending','success','failed') DEFAULT 'pending',
    payment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id)
);

-- ===================== SEED DATA =====================

-- Insert admin user (password: admin123)
INSERT INTO users (full_name, email, phone, password, role) VALUES 
('Hotel Admin', 'admin@hotel.com', '+254700000001', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('Ronald Koech', 'ronald@hotel.com', '+254712345678', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'customer');

-- Insert categories
INSERT INTO categories (name, name_sw, name_fr, name_de, name_zh, description) VALUES
('Breakfast', 'Kifungua Kinywa', 'Petit-déjeuner', 'Frühstück', '早餐', 'Start your day right'),
('Lunch', 'Chakula cha Mchana', 'Déjeuner', 'Mittagessen', '午餐', 'Midday meals'),
('Dinner', 'Chakula cha Jioni', 'Dîner', 'Abendessen', '晚餐', 'Evening dining'),
('Beverages', 'Vinywaji', 'Boissons', 'Getränke', '饮料', 'Drinks and refreshments'),
('Snacks', 'Vitafunio', 'Collations', 'Snacks', '小吃', 'Light bites'),
('Desserts', 'Vitamu', 'Desserts', 'Desserts', '甜点', 'Sweet endings');

-- Insert menu items (with real Unsplash food images)
INSERT INTO menu_items (category_id, name, name_sw, name_fr, name_de, name_zh, description, price, image, preparation_time, calories, is_featured) VALUES
(1,'Full English Breakfast','Kifungua Kinywa Kamili','Petit-dejeuner anglais','Englisches Fruhstuck','英式全餐','Eggs, bacon, sausages, toast and baked beans',850.00,'https://images.unsplash.com/photo-1533089860892-a7c6f0a88666?w=600&q=80',20,650,1),
(1,'Pancakes with Maple Syrup','Pancake na Sirupu','Crepes au sirop d erable','Pfannkuchen mit Ahornsirup','枫糖浆煎饼','Fluffy golden pancakes drizzled with maple syrup',600.00,'https://images.unsplash.com/photo-1567620905732-2d1ec7ab7445?w=600&q=80',15,480,1),
(1,'Fruit Salad','Saladi ya Matunda','Salade de fruits','Obstsalat','水果沙拉','Fresh seasonal tropical fruits',350.00,'https://images.unsplash.com/photo-1490474418585-ba9bad8fd0ea?w=600&q=80',5,120,0),
(1,'Omelette','Yai la Kibaskett','Omelette','Omelett','煎蛋卷','Three egg omelette with fresh vegetables and cheese',500.00,'https://images.unsplash.com/photo-1510693206972-df098062cb71?w=600&q=80',10,320,0),
(2,'Grilled Chicken','Kuku wa Kukaanga','Poulet grille','Gegrilltes Hahnchen','烤鸡','Tender grilled chicken breast with herbs and lemon',1200.00,'https://images.unsplash.com/photo-1598515214211-89d3c73ae83b?w=600&q=80',30,420,1),
(2,'Beef Burger','Baga ya Nyama','Burger au boeuf','Rindfleisch-Burger','牛肉汉堡','Juicy beef patty with lettuce, tomato and cheese',950.00,'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=600&q=80',25,580,1),
(2,'Vegetable Pasta','Pasta ya Mboga','Pates aux legumes','Gemuspasta','蔬菜意面','Fresh pasta tossed with seasonal vegetables',750.00,'https://images.unsplash.com/photo-1621996346565-e3dbc646d9a9?w=600&q=80',20,380,0),
(2,'Fish and Chips','Samaki na Chips','Poisson et frites','Fisch und Pommes','炸鱼薯条','Crispy battered fish with golden chips',1100.00,'https://images.unsplash.com/photo-1579952363873-27f3bade9f55?w=600&q=80',25,520,0),
(3,'Nyama Choma','Nyama Choma','Viande grillee','Gegrilltes Fleisch','烤肉','Traditional Kenyan roasted meat with kachumbari',1800.00,'https://images.unsplash.com/photo-1544025162-d76694265947?w=600&q=80',45,680,1),
(3,'Pilau','Pilau','Riz pilaf epice','Pilau-Reis','印度香米饭','Aromatic spiced rice cooked with tender meat',1000.00,'https://images.unsplash.com/photo-1512058564366-18510be2db19?w=600&q=80',35,550,1),
(3,'Ugali with Sukumawiki','Ugali na Sukumawiki','Ugali avec legumes','Ugali mit Gemuse','乌噶利配蔬菜','Traditional Kenyan staple with sauteed collard greens',600.00,'https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=600&q=80',20,380,0),
(3,'Grilled Tilapia','Tilapia ya Kukaanga','Tilapia grille','Gegrillter Tilapia','烤罗非鱼','Fresh whole tilapia grilled with garlic and spices',1400.00,'https://images.unsplash.com/photo-1519708227418-c8fd9a32b7a2?w=600&q=80',35,320,1),
(4,'Fresh Juice','Juisi Safi','Jus frais','Frischer Saft','鲜榨果汁','Freshly squeezed seasonal fruit juice',250.00,'https://images.unsplash.com/photo-1600271886742-f049cd451bba?w=600&q=80',5,80,0),
(4,'Coffee','Kahawa','Cafe','Kaffee','咖啡','Premium Kenyan AA coffee, freshly brewed',200.00,'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=600&q=80',5,5,0),
(4,'Tea','Chai','The','Tee','茶','Authentic Kenyan masala tea with milk',150.00,'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=600&q=80',5,30,0),
(4,'Smoothie','Smoothi','Smoothie','Smoothie','冰沙','Blended tropical fruit smoothie',350.00,'https://images.unsplash.com/photo-1553530666-ba11a7da3888?w=600&q=80',8,150,1),
(5,'Samosa','Samosa','Samosa','Samosa','炸角','Crispy fried pastry stuffed with spiced vegetables',150.00,'https://images.unsplash.com/photo-1601050690597-df0568f70950?w=600&q=80',10,180,0),
(5,'Chips','Chips','Frites','Pommes frites','薯条','Crispy golden potato fries with ketchup',300.00,'https://images.unsplash.com/photo-1630384060421-cb20aad1daaf?w=600&q=80',15,280,0),
(5,'Spring Rolls','Vitafunio vya Spring','Rouleaux de printemps','Fruhlingsrollen','春卷','Crispy vegetable spring rolls with dipping sauce',350.00,'https://images.unsplash.com/photo-1608039829572-78524f79c4c7?w=600&q=80',15,220,0),
(6,'Chocolate Cake','Keki ya Chokoleti','Gateau au chocolat','Schokoladenkuchen','巧克力蛋糕','Rich moist chocolate layer cake with ganache',400.00,'https://images.unsplash.com/photo-1578985545062-69928b1d9587?w=600&q=80',5,450,1),
(6,'Ice Cream','Aiskirimu','Glace','Eis','冰淇淋','3 generous scoops of premium ice cream',350.00,'https://images.unsplash.com/photo-1563805042-7684c019e1cb?w=600&q=80',5,280,0),
(6,'Fruit Tart','Tart ya Matunda','Tarte aux fruits','Obsttarte','水果挞','Fresh fruits on silky pastry cream in a buttery shell',450.00,'https://images.unsplash.com/photo-1462840433880-7352b5de1d16?w=600&q=80',5,320,0);

-- Insert inventory items
INSERT INTO inventory (item_name, quantity, unit, reorder_level, cost_per_unit) VALUES
('Chicken', 50, 'kg', 10, 350),
('Beef', 30, 'kg', 8, 600),
('Rice', 100, 'kg', 20, 120),
('Flour', 80, 'kg', 15, 80),
('Tomatoes', 40, 'kg', 10, 60),
('Cooking Oil', 20, 'liters', 5, 200),
('Milk', 30, 'liters', 8, 80),
('Eggs', 200, 'pieces', 50, 15),
('Tilapia', 25, 'kg', 5, 400),
('Vegetables Mix', 30, 'kg', 10, 50);

-- ===================== UPDATE FOOD IMAGES WITH REAL URLS =====================
UPDATE menu_items SET image = 'https://images.unsplash.com/photo-1533089860892-a7c6f0a88666?w=600&q=80' WHERE name = 'Full English Breakfast';
UPDATE menu_items SET image = 'https://images.unsplash.com/photo-1567620905732-2d1ec7ab7445?w=600&q=80' WHERE name = 'Pancakes with Maple Syrup';
UPDATE menu_items SET image = 'https://images.unsplash.com/photo-1490474418585-ba9bad8fd0ea?w=600&q=80' WHERE name = 'Fruit Salad';
UPDATE menu_items SET image = 'https://images.unsplash.com/photo-1510693206972-df098062cb71?w=600&q=80' WHERE name = 'Omelette';
UPDATE menu_items SET image = 'https://images.unsplash.com/photo-1598515214211-89d3c73ae83b?w=600&q=80' WHERE name = 'Grilled Chicken';
UPDATE menu_items SET image = 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=600&q=80' WHERE name = 'Beef Burger';
UPDATE menu_items SET image = 'https://images.unsplash.com/photo-1621996346565-e3dbc646d9a9?w=600&q=80' WHERE name = 'Vegetable Pasta';
UPDATE menu_items SET image = 'https://images.unsplash.com/photo-1579952363873-27f3bade9f55?w=600&q=80' WHERE name = 'Fish and Chips';
UPDATE menu_items SET image = 'https://images.unsplash.com/photo-1544025162-d76694265947?w=600&q=80' WHERE name = 'Nyama Choma';
UPDATE menu_items SET image = 'https://images.unsplash.com/photo-1512058564366-18510be2db19?w=600&q=80' WHERE name = 'Pilau';
UPDATE menu_items SET image = 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=600&q=80' WHERE name = 'Ugali with Sukumawiki';
UPDATE menu_items SET image = 'https://images.unsplash.com/photo-1519708227418-c8fd9a32b7a2?w=600&q=80' WHERE name = 'Grilled Tilapia';
UPDATE menu_items SET image = 'https://images.unsplash.com/photo-1600271886742-f049cd451bba?w=600&q=80' WHERE name = 'Fresh Juice';
UPDATE menu_items SET image = 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=600&q=80' WHERE name = 'Coffee';
UPDATE menu_items SET image = 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=600&q=80' WHERE name = 'Tea';
UPDATE menu_items SET image = 'https://images.unsplash.com/photo-1553530666-ba11a7da3888?w=600&q=80' WHERE name = 'Smoothie';
UPDATE menu_items SET image = 'https://images.unsplash.com/photo-1601050690597-df0568f70950?w=600&q=80' WHERE name = 'Samosa';
UPDATE menu_items SET image = 'https://images.unsplash.com/photo-1630384060421-cb20aad1daaf?w=600&q=80' WHERE name = 'Chips';
UPDATE menu_items SET image = 'https://images.unsplash.com/photo-1544025162-d76694265947?w=600&q=80' WHERE name = 'Spring Rolls';
UPDATE menu_items SET image = 'https://images.unsplash.com/photo-1578985545062-69928b1d9587?w=600&q=80' WHERE name = 'Chocolate Cake';
UPDATE menu_items SET image = 'https://images.unsplash.com/photo-1563805042-7684c019e1cb?w=600&q=80' WHERE name = 'Ice Cream';
UPDATE menu_items SET image = 'https://images.unsplash.com/photo-1462840433880-7352b5de1d16?w=600&q=80' WHERE name = 'Fruit Tart';
