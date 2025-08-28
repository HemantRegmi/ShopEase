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

    // Insert sample products
    $products = [
        ['iPhone 15 Pro', 'Latest iPhone with advanced camera system and A17 Pro chip', 999.99, 1099.99, 1, 'assets/images/products/iphone15.jpg', 50, 'IPH15PRO', 1],
        ['Samsung Galaxy S24', 'Premium Android smartphone with AI features', 899.99, 999.99, 1, 'assets/images/products/galaxy-s24.jpg', 45, 'SAMS24', 1],
        ['MacBook Air M2', 'Lightweight laptop with powerful M2 chip', 1199.99, 1299.99, 1, 'assets/images/products/macbook-air.jpg', 30, 'MBAIRM2', 1],
        ['Nike Air Max 270', 'Comfortable running shoes with Air Max technology', 129.99, 149.99, 2, 'assets/images/products/nike-airmax.jpg', 100, 'NIKE270', 0],
        ['Adidas Ultraboost', 'Premium running shoes with Boost technology', 179.99, 199.99, 2, 'assets/images/products/adidas-ultraboost.jpg', 75, 'ADIDASUB', 0],
        ['Levi\'s 501 Jeans', 'Classic straight-fit jeans', 59.99, 79.99, 2, 'assets/images/products/levis-501.jpg', 200, 'LEVIS501', 0],
        ['Coffee Maker', 'Programmable coffee maker with thermal carafe', 89.99, 119.99, 3, 'assets/images/products/coffee-maker.jpg', 60, 'COFFEE01', 0],
        ['Garden Tool Set', 'Complete set of essential garden tools', 49.99, 69.99, 3, 'assets/images/products/garden-tools.jpg', 80, 'GARDEN01', 0],
        ['Yoga Mat', 'Non-slip yoga mat for home workouts', 29.99, 39.99, 4, 'assets/images/products/yoga-mat.jpg', 150, 'YOGA01', 0],
        ['Basketball', 'Official size basketball for indoor/outdoor use', 24.99, 34.99, 4, 'assets/images/products/basketball.jpg', 100, 'BASKET01', 0],
        ['The Great Gatsby', 'Classic novel by F. Scott Fitzgerald', 12.99, 15.99, 5, 'assets/images/products/gatsby.jpg', 200, 'BOOK001', 0],
        ['Chess Set', 'Wooden chess set with board', 34.99, 44.99, 6, 'assets/images/products/chess-set.jpg', 50, 'CHESS01', 0]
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
