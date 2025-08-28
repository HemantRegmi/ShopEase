<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'e-commerce');

// Create connection
try {
    $conn = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    // If database doesn't exist, create it
    if ($e->getCode() == 1049) {
        $conn = new PDO("mysql:host=" . DB_HOST, DB_USER, DB_PASS);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // Create database
        $sql = "CREATE DATABASE " . DB_NAME . " CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
        $conn->exec($sql);
        
        // Select the database
        $conn->exec("USE " . DB_NAME);
        
        // Create tables
        createTables($conn);
        
        // Insert sample data
        insertSampleData($conn);
    } else {
        die("Connection failed: " . $e->getMessage());
    }
}

function createTables($conn) {
    // Users table
    $sql = "CREATE TABLE users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) UNIQUE NOT NULL,
        email VARCHAR(100) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        first_name VARCHAR(50) NOT NULL,
        last_name VARCHAR(50) NOT NULL,
        phone VARCHAR(20),
        address TEXT,
        city VARCHAR(50),
        state VARCHAR(50),
        zip_code VARCHAR(20),
        country VARCHAR(50) DEFAULT 'USA',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )";
    $conn->exec($sql);

    // Categories table
    $sql = "CREATE TABLE categories (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        description TEXT,
        icon VARCHAR(100),
        image VARCHAR(255),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $conn->exec($sql);

    // Products table
    $sql = "CREATE TABLE products (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        description TEXT,
        price DECIMAL(10,2) NOT NULL,
        old_price DECIMAL(10,2),
        category_id INT,
        image VARCHAR(255),
        stock_quantity INT DEFAULT 0,
        sku VARCHAR(100) UNIQUE,
        featured BOOLEAN DEFAULT FALSE,
        status ENUM('active', 'inactive') DEFAULT 'active',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
    )";
    $conn->exec($sql);

    // Orders table
    $sql = "CREATE TABLE orders (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT,
        order_number VARCHAR(50) UNIQUE NOT NULL,
        total_amount DECIMAL(10,2) NOT NULL,
        status ENUM('pending', 'processing', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
        payment_status ENUM('pending', 'paid', 'failed', 'refunded') DEFAULT 'pending',
        payment_method VARCHAR(50),
        shipping_address TEXT,
        billing_address TEXT,
        notes TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
    )";
    $conn->exec($sql);

    // Order items table
    $sql = "CREATE TABLE order_items (
        id INT AUTO_INCREMENT PRIMARY KEY,
        order_id INT NOT NULL,
        product_id INT,
        product_name VARCHAR(255) NOT NULL,
        quantity INT NOT NULL,
        price DECIMAL(10,2) NOT NULL,
        FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
        FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
    )";
    $conn->exec($sql);

    // Wishlist table
    $sql = "CREATE TABLE wishlist (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        product_id INT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
        UNIQUE KEY unique_wishlist (user_id, product_id)
    )";
    $conn->exec($sql);

    // Product reviews table
    $sql = "CREATE TABLE product_reviews (
        id INT AUTO_INCREMENT PRIMARY KEY,
        product_id INT NOT NULL,
        user_id INT,
        rating INT NOT NULL CHECK (rating >= 1 AND rating <= 5),
        comment TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
    )";
    $conn->exec($sql);

    // Admin users table
    $sql = "CREATE TABLE admin_users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) UNIQUE NOT NULL,
        email VARCHAR(100) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        role ENUM('admin', 'moderator') DEFAULT 'admin',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $conn->exec($sql);
}

function insertSampleData($conn) {
    // Insert categories
    $categories = [
        ['Electronics', 'Latest gadgets and electronic devices', 'fas fa-laptop'],
        ['Fashion', 'Trendy clothing and accessories', 'fas fa-tshirt'],
        ['Home & Garden', 'Everything for your home and garden', 'fas fa-home'],
        ['Sports', 'Sports equipment and fitness gear', 'fas fa-dumbbell'],
        ['Books', 'Books, magazines, and educational materials', 'fas fa-book'],
        ['Toys', 'Toys and games for all ages', 'fas fa-gamepad']
    ];

    $stmt = $conn->prepare("INSERT INTO categories (name, description, icon) VALUES (?, ?, ?)");
    foreach ($categories as $category) {
        $stmt->execute($category);
    }

    // Insert sample products (32 items)
    $products = [
        // Electronics (category_id = 1) – 8 items
        ['Smartphone Alpha', 'High-performance smartphone with dual cameras', 699.99, 749.99, 1, 'assets/images/products/smartphone-1.jpg', 60, 'ELEC-SP-ALPHA', 1],
        ['Smartphone Beta', 'Sleek design with long-lasting battery', 649.99, 699.99, 1, 'assets/images/products/smartphone-2.jpg', 55, 'ELEC-SP-BETA', 0],
        ['Laptop Breeze 14"', 'Lightweight 14-inch laptop for work and study', 999.99, 1099.99, 1, 'assets/images/products/laptop-1.jpg', 40, 'ELEC-LAP-BRZ14', 1],
        ['Laptop Storm 15"', 'Powerful 15-inch laptop with discrete graphics', 1299.99, 1399.99, 1, 'assets/images/products/laptop-2.jpg', 35, 'ELEC-LAP-STM15', 0],
        ['Smartwatch Pro', 'Fitness tracking and notifications on the go', 249.99, 299.99, 1, 'assets/images/products/smartwatch-1.jpg', 120, 'ELEC-SW-PRO', 0],
        ['Smartwatch Lite', 'Affordable smartwatch with essential features', 149.99, 179.99, 1, 'assets/images/products/smartwatch-2.jpg', 150, 'ELEC-SW-LITE', 0],
        ['Wireless Headphones X', 'Noise-cancelling over-ear headphones', 199.99, 229.99, 1, 'assets/images/products/headphones-1.jpg', 90, 'ELEC-HP-X', 0],
        ['Wireless Earbuds S', 'Compact true wireless earbuds with case', 99.99, 129.99, 1, 'assets/images/products/headphones-2.jpg', 140, 'ELEC-EB-S', 0],

        // Fashion (category_id = 2) – 8 items
        ['Men\'s Denim Jacket', 'Classic denim jacket for everyday wear', 79.99, 99.99, 2, 'assets/images/products/jacket-1.jpg', 70, 'FASH-JKT-MDEN', 0],
        ['Women\'s Leather Jacket', 'Stylish faux leather jacket', 109.99, 129.99, 2, 'assets/images/products/jacket-2.jpg', 50, 'FASH-JKT-WLEA', 0],
        ['Slim Fit Jeans', 'Comfortable slim fit jeans', 49.99, 69.99, 2, 'assets/images/products/jeans-1.jpg', 200, 'FASH-JNS-SLIM', 0],
        ['Regular Fit Jeans', 'Classic regular fit jeans', 44.99, 59.99, 2, 'assets/images/products/jeans-2.jpg', 220, 'FASH-JNS-REG', 0],
        ['Graphic T-Shirt', 'Soft cotton tee with modern graphic', 19.99, 24.99, 2, 'assets/images/products/tshirt-1.jpg', 300, 'FASH-TS-GRAPH', 0],
        ['Basic T-Shirt', 'Breathable everyday t-shirt', 14.99, 19.99, 2, 'assets/images/products/tshirt-2.jpg', 320, 'FASH-TS-BASIC', 0],
        ['Running Shoes', 'Lightweight running shoes for daily training', 89.99, 109.99, 2, 'assets/images/products/shoes-1.jpg', 150, 'FASH-SHO-RUN', 0],
        ['Summer Dress', 'Flowy summer dress with floral print', 39.99, 49.99, 2, 'assets/images/products/dress-1.jpg', 110, 'FASH-DRS-SUM', 0],

        // Home & Garden (category_id = 3) – 8 items
        ['Dining Chair', 'Modern dining chair with cushioned seat', 59.99, 79.99, 3, 'assets/images/products/chair-1.jpg', 100, 'HOME-CHR-DINE', 0],
        ['Office Chair', 'Ergonomic office chair with lumbar support', 129.99, 159.99, 3, 'assets/images/products/chair-2.jpg', 80, 'HOME-CHR-OFF', 0],
        ['Coffee Table', 'Wooden coffee table with storage shelf', 149.99, 179.99, 3, 'assets/images/products/table-1.jpg', 50, 'HOME-TBL-COFF', 0],
        ['Dining Table', 'Spacious dining table for six', 299.99, 349.99, 3, 'assets/images/products/table-2.jpg', 40, 'HOME-TBL-DINE', 0],
        ['Desk Lamp', 'Adjustable LED desk lamp', 29.99, 39.99, 3, 'assets/images/products/lamp-1.jpg', 180, 'HOME-LMP-DESK', 0],
        ['Floor Lamp', 'Tall floor lamp with fabric shade', 69.99, 89.99, 3, 'assets/images/products/lamp-2.jpg', 120, 'HOME-LMP-FLR', 0],
        ['Indoor Plant', 'Low-maintenance indoor plant', 24.99, 29.99, 3, 'assets/images/products/plant-1.jpg', 140, 'HOME-PLT-IND', 0],
        ['Ceramic Vase', 'Decorative ceramic vase', 17.99, 22.99, 3, 'assets/images/products/vase-1.jpg', 130, 'HOME-VAS-CER', 0],

        // Sports (category_id = 4) – 3 items
        ['Basketball Pro', 'Durable outdoor/indoor basketball', 29.99, 39.99, 4, 'assets/images/products/basketball-1.jpg', 140, 'SPRT-BSK-PRO', 0],
        ['Football Match', 'Official size football', 24.99, 34.99, 4, 'assets/images/products/football-1.jpg', 150, 'SPRT-FB-MATCH', 0],
        ['Tennis Racket', 'Lightweight tennis racket for beginners', 59.99, 79.99, 4, 'assets/images/products/tennis-1.jpg', 90, 'SPRT-TEN-RKT', 0],

        // Books (category_id = 5) – 3 items
        ['Mystery Novel Vol. 1', 'A gripping mystery to keep you hooked', 9.99, 12.99, 5, 'assets/images/products/book-1.jpg', 220, 'BOOK-MYS-01', 0],
        ['Science Fiction Saga', 'Epic sci-fi adventure across galaxies', 11.99, 14.99, 5, 'assets/images/products/book-2.jpg', 210, 'BOOK-SF-01', 0],
        ['The Great Gatsby', 'Classic novel by F. Scott Fitzgerald', 12.99, 15.99, 5, 'assets/images/products/gatsby.jpg', 200, 'BOOK-GAT-01', 0],

        // Toys & Games (category_id = 6) – 2 items
        ['Chess Set', 'Wooden chess set with board', 34.99, 44.99, 6, 'assets/images/products/chess-set.jpg', 70, 'TOY-CHESS-SET', 0],
        ['Outdoor Tent', '2-person camping tent for weekend trips', 89.99, 109.99, 6, 'assets/images/products/tent-1.jpg', 35, 'TOY-TENT-2P', 0]
    ];

    $stmt = $conn->prepare("INSERT INTO products (name, description, price, old_price, category_id, image, stock_quantity, sku, featured) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    foreach ($products as $product) {
        $stmt->execute($product);
    }

    // Insert admin user
    $admin_password = password_hash('admin123', PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO admin_users (username, email, password) VALUES (?, ?, ?)");
    $stmt->execute(['admin', 'admin@shopease.com', $admin_password]);

    echo "Database and sample data created successfully!";
}
?>
