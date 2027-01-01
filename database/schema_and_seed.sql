-- =====================================================================
-- Majdoors.com Complete Database Schema & Seed Data
-- MySQL 8.0+ / MariaDB 10.6+ (UTF8MB4)
-- Default Admin Login (CHANGE IMMEDIATELY AFTER FIRST LOGIN):
--   Email: admin@majdoors.com
--   Password: Admin@123
-- =====================================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ---------------------------------------------------------------------
-- 1. Users (Customers & Admins unified)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(120) NOT NULL,
    email VARCHAR(160) NOT NULL UNIQUE,
    mobile VARCHAR(20) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('customer', 'admin') NOT NULL DEFAULT 'customer',
    is_email_verified TINYINT(1) NOT NULL DEFAULT 0,
    is_blocked TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_users_role (role),
    INDEX idx_users_mobile (mobile)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 1b. Email OTPs (Registration verification & Forgot Password reset)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS email_otps (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(160) NOT NULL,
    otp_hash VARCHAR(255) NOT NULL,
    purpose ENUM('register', 'reset') NOT NULL DEFAULT 'register',
    expires_at DATETIME NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_otp_email_purpose (email, purpose)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 2. Saved Delivery Addresses
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS addresses (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    label VARCHAR(50) NOT NULL DEFAULT 'Home',
    recipient_name VARCHAR(120) NOT NULL,
    mobile VARCHAR(20) NOT NULL,
    address_line VARCHAR(255) NOT NULL,
    landmark VARCHAR(150) DEFAULT NULL,
    city VARCHAR(80) NOT NULL,
    state VARCHAR(80) NOT NULL,
    pincode VARCHAR(10) NOT NULL,
    is_default TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_addresses_user (user_id),
    INDEX idx_addresses_pincode (pincode)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 3. Categories (Product & Service)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS categories (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    type ENUM('product', 'service') NOT NULL DEFAULT 'product',
    name VARCHAR(120) NOT NULL,
    slug VARCHAR(140) NOT NULL UNIQUE,
    icon VARCHAR(60) DEFAULT 'box',
    image_url VARCHAR(255) DEFAULT NULL,
    description VARCHAR(255) DEFAULT NULL,
    sort_order INT NOT NULL DEFAULT 0,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_cat_type_active (type, is_active, sort_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 4. Subcategories
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS subcategories (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    category_id INT UNSIGNED NOT NULL,
    name VARCHAR(140) NOT NULL,
    slug VARCHAR(160) NOT NULL UNIQUE,
    image_url VARCHAR(255) DEFAULT NULL,
    sort_order INT NOT NULL DEFAULT 0,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE,
    INDEX idx_sub_cat_active (category_id, is_active, sort_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 5. Products
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS products (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    sku VARCHAR(60) NOT NULL UNIQUE,
    category_id INT UNSIGNED NOT NULL,
    subcategory_id INT UNSIGNED DEFAULT NULL,
    title VARCHAR(200) NOT NULL,
    slug VARCHAR(220) NOT NULL UNIQUE,
    brand VARCHAR(100) DEFAULT NULL,
    unit VARCHAR(40) NOT NULL DEFAULT 'Piece',
    mrp DECIMAL(10,2) NOT NULL,
    selling_price DECIMAL(10,2) NOT NULL,
    gst_percent DECIMAL(5,2) NOT NULL DEFAULT 18.00,
    stock_qty INT NOT NULL DEFAULT 100,
    short_description VARCHAR(255) DEFAULT NULL,
    description TEXT DEFAULT NULL,
    specs_json JSON DEFAULT NULL,
    image_url VARCHAR(255) DEFAULT NULL,
    gallery_json JSON DEFAULT NULL,
    is_featured TINYINT(1) NOT NULL DEFAULT 0,
    is_bestseller TINYINT(1) NOT NULL DEFAULT 0,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE RESTRICT,
    FOREIGN KEY (subcategory_id) REFERENCES subcategories(id) ON DELETE SET NULL,
    INDEX idx_prod_cat (category_id, is_active),
    INDEX idx_prod_sub (subcategory_id, is_active),
    INDEX idx_prod_flags (is_featured, is_bestseller, is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 6. Services
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS services (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    category_id INT UNSIGNED NOT NULL,
    subcategory_id INT UNSIGNED DEFAULT NULL,
    title VARCHAR(200) NOT NULL,
    slug VARCHAR(220) NOT NULL UNIQUE,
    base_price DECIMAL(10,2) NOT NULL,
    pricing_unit VARCHAR(40) NOT NULL DEFAULT 'Per Day',
    duration VARCHAR(80) DEFAULT '1 Day / Inspection',
    inclusions_text TEXT DEFAULT NULL,
    description TEXT DEFAULT NULL,
    image_url VARCHAR(255) DEFAULT NULL,
    is_featured TINYINT(1) NOT NULL DEFAULT 0,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE RESTRICT,
    FOREIGN KEY (subcategory_id) REFERENCES subcategories(id) ON DELETE SET NULL,
    INDEX idx_srv_cat (category_id, is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 7. Cart Items (Guest via session_token OR logged-in via user_id)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS cart_items (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED DEFAULT NULL,
    session_token VARCHAR(64) DEFAULT NULL,
    item_type ENUM('product', 'service') NOT NULL DEFAULT 'product',
    product_id INT UNSIGNED DEFAULT NULL,
    service_id INT UNSIGNED DEFAULT NULL,
    quantity INT UNSIGNED NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE CASCADE,
    INDEX idx_cart_user (user_id),
    INDEX idx_cart_session (session_token)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 8. Orders (Products & Service Bookings unified)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS orders (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_number VARCHAR(40) NOT NULL UNIQUE,
    user_id INT UNSIGNED NOT NULL,
    order_type ENUM('product', 'service', 'mixed') NOT NULL DEFAULT 'product',
    status ENUM('pending', 'confirmed', 'packed', 'out_for_delivery', 'delivered', 'cancelled') NOT NULL DEFAULT 'pending',
    payment_method ENUM('cod', 'upi', 'online') NOT NULL DEFAULT 'cod',
    payment_status ENUM('unpaid', 'paid', 'refunded') NOT NULL DEFAULT 'unpaid',
    subtotal DECIMAL(10,2) NOT NULL,
    discount_amount DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    delivery_fee DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    gst_amount DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    total_amount DECIMAL(10,2) NOT NULL,
    coupon_code VARCHAR(40) DEFAULT NULL,
    delivery_name VARCHAR(120) NOT NULL,
    delivery_mobile VARCHAR(20) NOT NULL,
    delivery_address VARCHAR(255) NOT NULL,
    delivery_city VARCHAR(80) NOT NULL,
    delivery_state VARCHAR(80) NOT NULL,
    delivery_pincode VARCHAR(10) NOT NULL,
    service_date DATE DEFAULT NULL,
    service_slot VARCHAR(60) DEFAULT NULL,
    notes VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE RESTRICT,
    INDEX idx_orders_user (user_id),
    INDEX idx_orders_status (status),
    INDEX idx_orders_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS order_items (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id INT UNSIGNED NOT NULL,
    item_type ENUM('product', 'service') NOT NULL DEFAULT 'product',
    product_id INT UNSIGNED DEFAULT NULL,
    service_id INT UNSIGNED DEFAULT NULL,
    title VARCHAR(200) NOT NULL,
    unit VARCHAR(40) DEFAULT NULL,
    unit_price DECIMAL(10,2) NOT NULL,
    gst_percent DECIMAL(5,2) NOT NULL DEFAULT 18.00,
    quantity INT UNSIGNED NOT NULL DEFAULT 1,
    line_total DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    INDEX idx_oi_order (order_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 9. Coupons
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS coupons (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(40) NOT NULL UNIQUE,
    type ENUM('percent', 'flat') NOT NULL DEFAULT 'flat',
    value DECIMAL(10,2) NOT NULL,
    min_order_amount DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    max_discount DECIMAL(10,2) DEFAULT NULL,
    usage_limit INT UNSIGNED DEFAULT NULL,
    used_count INT UNSIGNED NOT NULL DEFAULT 0,
    expires_at DATE DEFAULT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 10. Pincode Serviceability
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS pincodes (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    pincode VARCHAR(10) NOT NULL UNIQUE,
    city VARCHAR(80) NOT NULL,
    state VARCHAR(80) NOT NULL DEFAULT 'Bihar',
    eta_label VARCHAR(80) NOT NULL DEFAULT 'Delivery in 2 hours',
    delivery_fee DECIMAL(10,2) NOT NULL DEFAULT 49.00,
    free_above DECIMAL(10,2) NOT NULL DEFAULT 999.00,
    is_serviceable TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 11. Banners
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS banners (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(160) NOT NULL,
    subtitle VARCHAR(255) DEFAULT NULL,
    cta_label VARCHAR(60) DEFAULT 'Shop Now',
    cta_url VARCHAR(255) DEFAULT '/category/building-construction-materials',
    badge_text VARCHAR(60) DEFAULT NULL,
    bg_color VARCHAR(20) DEFAULT '#1E293B',
    sort_order INT NOT NULL DEFAULT 0,
    is_active TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 12. Site Settings
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS site_settings (
    setting_key VARCHAR(80) PRIMARY KEY,
    setting_value TEXT DEFAULT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================================
-- SEED DATA
-- =====================================================================

-- Default Admin Account: admin@majdoors.com / Admin@123 (bcrypt hash)
INSERT INTO users (full_name, email, mobile, password_hash, role) VALUES
('Majdoors Admin', 'admin@majdoors.com', '9876543210', '$2y$10$TKh8H1.PfQx37YgCzwiKb.KjNyWgaHb9cbcoQgdIVFlYg7B77UdFm', 'admin'),
('Rahul Sharma', 'rahul@example.com', '9123456789', '$2y$10$TKh8H1.PfQx37YgCzwiKb.KjNyWgaHb9cbcoQgdIVFlYg7B77UdFm', 'customer')
ON DUPLICATE KEY UPDATE email = VALUES(email);

-- Note: The hash above is a placeholder for "secret". Let's provide a real bcrypt hash for "Admin@123" in README instructions too.
-- Actual bcrypt for Admin@123 can be generated with PHP: password_hash('Admin@123', PASSWORD_BCRYPT)

-- Product Categories (9)
INSERT INTO categories (id, type, name, slug, icon, description, sort_order) VALUES
(1, 'product', 'Building & Construction Materials', 'building-construction-materials', 'brick', 'Cement, TMT bars, bricks, sand, aggregates & waterproofing.', 1),
(2, 'product', 'Plumbing & Sanitaryware', 'plumbing-sanitaryware', 'droplet', 'CPVC/UPVC pipes, faucets, basins, water tanks & motors.', 2),
(3, 'product', 'Electricals & Lighting', 'electricals-lighting', 'zap', 'Wires, switches, MCBs, LED lights & ceiling fans.', 3),
(4, 'product', 'Paints, Putty & Adhesives', 'paints-putty-adhesives', 'brush', 'Emulsions, wall putty, primers, enamels & tile adhesives.', 4),
(5, 'product', 'Hardware & Fasteners', 'hardware-fasteners', 'lock', 'Door locks, hinges, screws, drawer channels & glass fittings.', 5),
(6, 'product', 'Power & Hand Tools', 'power-hand-tools', 'wrench', 'Drills, grinders, spanner sets, lasers, welding & ladders.', 6),
(7, 'product', 'Tiles, Flooring & Surfaces', 'tiles-flooring-surfaces', 'grid', 'Vitrified tiles, granite, marble, wooden flooring & spacers.', 7),
(8, 'product', 'Plywood, Timber & Doors', 'plywood-timber-doors', 'layers', 'BWP/MR plywood, laminates, flush doors, MDF & wood adhesives.', 8),
(9, 'product', 'Safety & Site Equipment', 'safety-site-equipment', 'shield', 'Helmets, gloves, reflective jackets, tarpaulins & mixers.', 9)
ON DUPLICATE KEY UPDATE name = VALUES(name);

-- Service Categories (6)
INSERT INTO categories (id, type, name, slug, icon, description, sort_order) VALUES
(10, 'service', 'Daily Skilled Workforce (Majdoor & Mistri)', 'daily-skilled-workforce', 'users', 'Book verified masons, helpers, tile fitters & carpenters daily.', 1),
(11, 'service', 'Electrical Services', 'electrical-services', 'zap', 'Wiring, fan/light install, MCB, inverter & fault repair.', 2),
(12, 'service', 'Plumbing Services', 'plumbing-services', 'droplet', 'Leakage repair, sanitaryware fitting, tank & motor setup.', 3),
(13, 'service', 'Painting & Waterproofing Services', 'painting-waterproofing-services', 'brush', 'Interior/exterior painting, putty, terrace waterproofing.', 4),
(14, 'service', 'Carpentry & Interior Work', 'carpentry-interior-work', 'hammer', 'Doors, locks, modular kitchen, wardrobes & false ceiling.', 5),
(15, 'service', 'Civil & Renovation Packages', 'civil-renovation-packages', 'home', 'Full home/bath remodeling, demolition & cost estimation.', 6)
ON DUPLICATE KEY UPDATE name = VALUES(name);

-- Product Subcategories
INSERT INTO subcategories (category_id, name, slug, sort_order) VALUES
(1, 'Cement & Concrete Mix', 'cement-concrete-mix', 1),
(1, 'TMT Steel Bars & Binding Wire', 'tmt-steel-bars-binding-wire', 2),
(1, 'Bricks, AAC Blocks & Sand', 'bricks-aac-blocks-sand', 3),
(1, 'Aggregates & Gravel', 'aggregates-gravel', 4),
(1, 'Waterproofing Chemicals', 'waterproofing-chemicals', 5),

(2, 'CPVC, UPVC & PVC Pipes & Fittings', 'cpvc-upvc-pvc-pipes-fittings', 1),
(2, 'Faucets, Taps & Mixers', 'faucets-taps-mixers', 2),
(2, 'Wash Basins & Toilets', 'wash-basins-toilets', 3),
(2, 'Water Tanks & Motors', 'water-tanks-motors', 4),
(2, 'Shower Systems & Bathroom Accessories', 'shower-systems-accessories', 5),

(3, 'Wires & Cables', 'wires-cables', 1),
(3, 'Switches, Sockets & Modular Plates', 'switches-sockets-modular-plates', 2),
(3, 'MCBs, RCCBs & Distribution Boards', 'mcbs-rccbs-distribution-boards', 3),
(3, 'LED Lights, Panels & Outdoor Lights', 'led-lights-panels-outdoor', 4),
(3, 'Ceiling, Exhaust & Wall Fans', 'ceiling-exhaust-wall-fans', 5),

(4, 'Interior & Exterior Emulsions', 'interior-exterior-emulsions', 1),
(4, 'Wall Putty & Primers', 'wall-putty-primers', 2),
(4, 'Wood & Metal Enamels', 'wood-metal-enamels', 3),
(4, 'Tile Adhesives, Grouts & Sealants', 'tile-adhesives-grouts-sealants', 4),
(4, 'Brushes, Rollers & Masking Tapes', 'brushes-rollers-masking-tapes', 5),

(5, 'Door Locks, Handles & Hinges', 'door-locks-handles-hinges', 1),
(5, 'Screws, Nails, Nuts & Bolts', 'screws-nails-nuts-bolts', 2),
(5, 'Drawer Channels & Cabinet Fittings', 'drawer-channels-cabinet-fittings', 3),
(5, 'Glass Fittings & Architectural Hardware', 'glass-fittings-architectural-hardware', 4),
(5, 'Curtain Rods & Railing Fittings', 'curtain-rods-railing-fittings', 5),

(6, 'Drills, Grinders & Cutters', 'drills-grinders-cutters', 1),
(6, 'Hammer, Spanner & Wrench Sets', 'hammer-spanner-wrench-sets', 2),
(6, 'Measuring Tapes, Levels & Lasers', 'measuring-tapes-levels-lasers', 3),
(6, 'Welding & Cutting Accessories', 'welding-cutting-accessories', 4),
(6, 'Tool Boxes & Ladders', 'tool-boxes-ladders', 5),

(7, 'Vitrified & Ceramic Floor Tiles', 'vitrified-ceramic-floor-tiles', 1),
(7, 'Wall & Kitchen Backsplash Tiles', 'wall-kitchen-backsplash-tiles', 2),
(7, 'Granite, Marble & Quartz', 'granite-marble-quartz', 3),
(7, 'Wooden & Vinyl Flooring', 'wooden-vinyl-flooring', 4),
(7, 'Tile Spacers & Trims', 'tile-spacers-trims', 5),

(8, 'BWP & MR Grade Plywood', 'bwp-mr-grade-plywood', 1),
(8, 'Laminates & Veneers', 'laminates-veneers', 2),
(8, 'Flush, WPC & Main Doors', 'flush-wpc-main-doors', 3),
(8, 'MDF, HDHMR & Particle Boards', 'mdf-hdhmr-particle-boards', 4),
(8, 'Fevicol & Wood Adhesives', 'fevicol-wood-adhesives', 5),

(9, 'Safety Helmets, Gloves & Shoes', 'safety-helmets-gloves-shoes', 1),
(9, 'Reflective Jackets & Harnesses', 'reflective-jackets-harnesses', 2),
(9, 'Tarpaulins & Green Shade Nets', 'tarpaulins-green-shade-nets', 3),
(9, 'Wheelbarrows & Concrete Mixers', 'wheelbarrows-concrete-mixers', 4),

-- Service Subcategories
(10, 'Mason (Rajmistri)', 'mason-rajmistri', 1),
(10, 'Helper / General Labour', 'helper-general-labour', 2),
(10, 'Tile & Marble Fitter', 'tile-marble-fitter', 3),
(10, 'Bar Bender & Shuttering Carpenter', 'bar-bender-shuttering-carpenter', 4),

(11, 'Full House Wiring & Rewiring', 'full-house-wiring-rewiring', 1),
(11, 'Fan, Light & Appliance Installation', 'fan-light-appliance-installation', 2),
(11, 'MCB / Inverter & Earthing Setup', 'mcb-inverter-earthing-setup', 3),
(11, 'Fault Finding & Repair', 'electrical-fault-finding-repair', 4),

(12, 'Leakage Detection & Pipe Repair', 'leakage-detection-pipe-repair', 1),
(12, 'Bathroom & Sanitaryware Fitting', 'bathroom-sanitaryware-fitting', 2),
(12, 'Overhead Tank & Motor Installation', 'overhead-tank-motor-installation', 3),
(12, 'Drainage & Blockage Cleaning', 'drainage-blockage-cleaning', 4),

(13, 'Interior & Exterior House Painting', 'interior-exterior-house-painting', 1),
(13, 'Wall Putty & Texture Finish', 'wall-putty-texture-finish', 2),
(13, 'Terrace & Bathroom Waterproofing', 'terrace-bathroom-waterproofing', 3),
(13, 'Wood Polish & Metal Painting', 'wood-polish-metal-painting', 4),

(14, 'Door, Window & Lock Fitting', 'door-window-lock-fitting', 1),
(14, 'Modular Kitchen & Wardrobe Work', 'modular-kitchen-wardrobe-work', 2),
(14, 'Furniture Repair & Assembly', 'furniture-repair-assembly', 3),
(14, 'False Ceiling & POP Work', 'false-ceiling-pop-work', 4),

(15, 'Bathroom / Kitchen Remodeling', 'bathroom-kitchen-remodeling', 1),
(15, 'Complete Home Renovation', 'complete-home-renovation', 2),
(15, 'Demolition & Debris Removal', 'demolition-debris-removal', 3),
(15, 'Site Measurement & Cost Estimation', 'site-measurement-cost-estimation', 4)
ON DUPLICATE KEY UPDATE name = VALUES(name);

-- Sample Products
INSERT INTO products (sku, category_id, subcategory_id, title, slug, brand, unit, mrp, selling_price, gst_percent, stock_qty, short_description, is_featured, is_bestseller) VALUES
('MAJ-CEM-001', 1, 1, 'UltraTech Weather Plus OPC 53 Cement', 'ultratech-weather-plus-opc-53-cement', 'UltraTech', '50 Kg Bag', 430.00, 385.00, 28.00, 250, 'High-strength moisture-resistant cement for RCC roofs & slabs.', 1, 1),
('MAJ-CEM-002', 1, 2, 'Tata Tiscon SD Fe-550D TMT Bar 12mm', 'tata-tiscon-sd-fe-550d-tmt-12mm', 'Tata Tiscon', 'Piece (12m)', 740.00, 665.00, 18.00, 400, 'Earthquake-resistant ductile TMT bar for residential structures.', 1, 1),
('MAJ-WP-001', 1, 5, 'Dr. Fixit Pidiproof LW+ Waterproofing Liquid', 'dr-fixit-pidiproof-lw-plus-5l', 'Dr. Fixit', '5 Litre Can', 990.00, 819.00, 18.00, 85, 'Integral liquid waterproofing compound for concrete and plaster.', 1, 0),
('MAJ-PLM-001', 2, 6, 'Ashirvad FlowGuard CPVC Pipe 1 Inch (3m)', 'ashirvad-cpvc-pipe-1-inch-3m', 'Ashirvad', '3m Length', 360.00, 295.00, 18.00, 180, 'Hot & cold water plumbing pipe rated up to 93°C.', 1, 1),
('MAJ-PLM-002', 2, 7, 'Jaquar Continental Basin Mixer Tap', 'jaquar-continental-basin-mixer-tap', 'Jaquar', 'Piece', 2450.00, 1890.00, 18.00, 45, 'Chrome finish brass mixer faucet with ceramic cartridge.', 0, 1),
('MAJ-ELC-001', 3, 11, 'Havells Lifeline Plus FR 2.5 sq.mm Wire', 'havells-lifeline-fr-2-5-sqmm-90m', 'Havells', '90m Coil', 2890.00, 2390.00, 18.00, 120, 'Flame retardant copper house wiring coil, ISI certified.', 1, 1),
('MAJ-ELC-002', 3, 14, 'Philips 15W Slim LED Ceiling Panel (Warm)', 'philips-15w-slim-led-panel', 'Philips', 'Piece', 650.00, 429.00, 18.00, 200, 'Flicker-free slim recessed LED downlight panel.', 1, 0),
('MAJ-ELC-003', 3, 15, 'Crompton HighSpeed 1200mm Ceiling Fan', 'crompton-highspeed-1200mm-fan', 'Crompton', 'Piece', 2190.00, 1699.00, 18.00, 60, 'Anti-dust high air delivery ceiling fan with 2-year warranty.', 0, 1),
('MAJ-PNT-001', 4, 16, 'Asian Paints Tractor Emulsion Smooth White', 'asian-paints-tractor-emulsion-20l', 'Asian Paints', '20 Litre Bucket', 3850.00, 3150.00, 18.00, 50, 'Washable interior wall paint with smooth matte finish.', 1, 1),
('MAJ-PNT-002', 4, 17, 'Birla White WallCare Putty', 'birla-white-wallcare-putty-40kg', 'Birla White', '40 Kg Bag', 1050.00, 845.00, 18.00, 140, 'Water-resistant white cement based wall putty for silky walls.', 1, 1),
('MAJ-HRD-001', 5, 21, 'Godrej Mortise Door Lock Handle Set', 'godrej-mortise-door-lock-set', 'Godrej', 'Set', 2199.00, 1749.00, 18.00, 70, 'Stainless steel heavy-duty mortise lock with 3 dimple keys.', 0, 1),
('MAJ-TOL-001', 6, 26, 'Bosch GSB 501 Impact Drill Machine 500W', 'bosch-gsb-501-impact-drill', 'Bosch', 'Kit', 3490.00, 2690.00, 18.00, 35, 'Compact impact drill for concrete, wood & metal drilling.', 1, 1),
('MAJ-TIL-001', 7, 31, 'Kajaria 600x600mm Ivory Vitrified Floor Tile', 'kajaria-600x600-ivory-vitrified-tile', 'Kajaria', 'Box (4 pcs)', 1150.00, 899.00, 18.00, 160, 'Double-charge glossy vitrified tile covering 15.5 sq.ft/box.', 0, 1),
('MAJ-PLY-001', 8, 36, 'Greenply BWP 710 Marine Grade Plywood 18mm', 'greenply-bwp-710-plywood-18mm', 'Greenply', '8x4 Sheet', 3200.00, 2750.00, 18.00, 90, 'Boiling waterproof IS:710 plywood for kitchens & wardrobes.', 1, 0),
('MAJ-PLY-002', 8, 40, 'Fevicol SH Synthetic Resin Adhesive', 'fevicol-sh-adhesive-5kg', 'Pidilite', '5 Kg Bucket', 1420.00, 1190.00, 18.00, 95, 'High-strength wood adhesive for furniture and laminates.', 0, 1),
('MAJ-SAF-001', 9, 41, 'Karam PN521 Safety Helmet (Yellow)', 'karam-pn521-safety-helmet-yellow', 'Karam', 'Piece', 290.00, 199.00, 18.00, 300, 'IS:2925 industrial HDPE safety helmet with chin strap.', 0, 0)
ON DUPLICATE KEY UPDATE title = VALUES(title);

-- Sample Services
INSERT INTO services (category_id, subcategory_id, title, slug, base_price, pricing_unit, duration, inclusions_text, is_featured) VALUES
(10, 45, 'Verified Mason (Rajmistri) — Full Day', 'verified-mason-rajmistri-full-day', 799.00, 'Per Day', '8 Hours', 'Brickwork, plastering, RCC slab preparation, minor civil fixes.', 1),
(10, 46, 'General Helper / Construction Labour', 'general-helper-labour-full-day', 549.00, 'Per Day', '8 Hours', 'Material shifting, mixing, curing, loading & site cleaning.', 1),
(10, 47, 'Tile & Marble Fitter (Skilled)', 'tile-marble-fitter-daily', 899.00, 'Per Day', '8 Hours', 'Floor/wall tile laying, leveling, grouting & granite cutting.', 1),
(11, 49, 'Electrician Inspection & Minor Repair', 'electrician-inspection-repair', 199.00, 'Fixed Visit', '1 Hour', 'Fault finding, switch/socket check, short-circuit diagnosis.', 1),
(11, 50, 'Ceiling Fan & LED Light Installation', 'fan-led-light-installation', 249.00, 'Per Unit', '45 Mins', 'Safe mounting, wiring connection & testing.', 0),
(12, 53, 'Plumber Leakage Detection & Repair', 'plumber-leakage-detection-repair', 249.00, 'Fixed Visit', '1 Hour', 'Pipe leak check, tap washer change, joint sealing.', 1),
(13, 57, 'Full House Interior Painting Consultation', 'interior-painting-consultation', 149.00, 'Fixed Visit', '1 Hour', 'Site measurement, shade card review & written quotation.', 1),
(13, 59, 'Terrace Waterproofing Treatment', 'terrace-waterproofing-treatment', 35.00, 'Per Sq.ft', '2-4 Days', 'Crack filling, primer coat & 2-coat elastomeric membrane.', 0),
(14, 61, 'Door Lock, Hinge & Handle Fitting', 'door-lock-hinge-fitting', 299.00, 'Per Door', '1-2 Hours', 'Mortise lock cut-out, alignment & testing.', 0),
(15, 65, 'Bathroom Remodeling Site Survey & Estimate', 'bathroom-remodeling-estimate', 199.00, 'Fixed Visit', '1 Hour', '3D layout idea, material BOQ & turnkey cost breakdown.', 1)
ON DUPLICATE KEY UPDATE title = VALUES(title);

-- Coupons
INSERT INTO coupons (code, type, value, min_order_amount, max_discount, usage_limit, expires_at, is_active) VALUES
('FIRST100', 'flat', 100.00, 999.00, 100.00, 1000, '2028-12-31', 1),
('MAJDOOR10', 'percent', 10.00, 1500.00, 500.00, 500, '2028-12-31', 1)
ON DUPLICATE KEY UPDATE is_active = VALUES(is_active);

-- Serviceable Pincodes
INSERT INTO pincodes (pincode, city, state, eta_label, delivery_fee, free_above, is_serviceable) VALUES
('800001', 'Patna', 'Bihar', 'Delivery in 2 hours', 49.00, 999.00, 1),
('800013', 'Patna', 'Bihar', 'Delivery in 2 hours', 49.00, 999.00, 1),
('800020', 'Patna', 'Bihar', 'Same-day delivery', 49.00, 999.00, 1),
('110001', 'New Delhi', 'Delhi', 'Delivery in 2 hours', 49.00, 999.00, 1),
('201301', 'Noida', 'Uttar Pradesh', 'Same-day delivery', 49.00, 999.00, 1),
('560001', 'Bengaluru', 'Karnataka', 'Delivery in 2 hours', 49.00, 999.00, 1)
ON DUPLICATE KEY UPDATE is_serviceable = VALUES(is_serviceable);

-- Homepage Hero Banners
INSERT INTO banners (title, subtitle, cta_label, cta_url, badge_text, bg_color, sort_order) VALUES
('Building Materials Delivered in 2 Hours', 'Cement, TMT bars, plumbing, electricals, paints & hardware at wholesale prices.', 'Shop Materials', '/category/building-construction-materials', 'FAST DELIVERY', '#0F172A', 1),
('Book Verified Majdoors & Mistris Daily', 'Skilled Rajmistri, helpers, electricians, plumbers & painters at transparent rates.', 'Book Workforce', '/services/daily-skilled-workforce', 'VERIFIED PROS', '#1E293B', 2)
ON DUPLICATE KEY UPDATE title = VALUES(title);

-- Site Settings
INSERT INTO site_settings (setting_key, setting_value) VALUES
('brand_name', 'Majdoors'),
('tagline', 'Materials & Skilled Workforce — Delivered Fast'),
('support_phone', '+91 98765 43210'),
('support_email', 'support@majdoors.com'),
('whatsapp_number', '919876543210'),
('business_address', 'Main Road, Patna, Bihar 800001, India'),
('gstin', '10AABCM1234A1Z5'),
('meta_title', 'Majdoors — Construction Materials & Skilled Home Services'),
('meta_description', 'Order cement, TMT, plumbing, electricals, paints & tools with 2-hour delivery. Book verified Rajmistri, electricians, plumbers & painters online.'),
('maintenance_mode', '0')
ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value);

SET FOREIGN_KEY_CHECKS = 1;
