<?php
// Product functions
function getProductImagePath(array $product): string {
    $providedPath = isset($product['image']) ? trim($product['image']) : '';

    // If DB path points to a real file, use it
    if ($providedPath !== '' && file_exists($providedPath)) {
        return $providedPath;
    }

    // Try name-based guesses
    $name = isset($product['name']) ? strtolower(trim($product['name'])) : '';
    $slug = preg_replace('/[^a-z0-9]+/i', '-', $name);

    $candidates = [];
    if ($slug) {
        $candidates[] = "assets/images/products/{$slug}.jpg";
        $candidates[] = "assets/images/products/{$slug}-1.jpg";
        $candidates[] = "assets/images/products/" . str_replace('-', '_', $slug) . "-1.jpg";
    }

    // Specific mappings for common catalog items
    $map = [
        'iphone-15-pro' => 'smartphone-1.jpg',
        'samsung-galaxy-s24' => 'smartphone-2.jpg',
        'macbook-air-m2' => 'laptop-1.jpg',
        'macbook-pro-13-inch' => 'laptop-2.jpg',
        'tablet' => 'tablet-1.jpg',
        'smartwatch' => 'smartwatch-1.jpg',
        'headphones' => 'headphones-1.jpg',
        'sony-wh-1000xm4' => 'headphones-1.jpg',
        'gaming-headset' => 'headphones-2.jpg',
        'mountain-bike' => 'bike-1.jpg',
        'road-bike' => 'bike-1.jpg',
        'basketball' => 'basketball-1.jpg',
        'basketball-pro' => 'basketball-2.jpg',
        'football' => 'football-1.jpg',
        'football-pro' => 'football-2.jpg',
        'tennis-racket' => 'tennis-1.jpg',
        'camping-tent' => 'tent-1.jpg',
        'camping-tent-pro' => 'tent-2.jpg',
        'garden-tool-set' => 'garden-tools.jpg',
        'indoor-plant' => 'plant-1.jpg',
        'succulent-plant' => 'plant-2.jpg',
        'table-lamp' => 'lamp-2.jpg',
        'desk-lamp' => 'lamp-1.jpg',
        'office-chair' => 'chair-1.jpg',
        'dining-chair' => 'chair-2.jpg',
        'coffee-table' => 'table-1.jpg',
        'dining-table' => 'table-2.jpg',
        'vase' => 'vase-1.jpg',
        'decorative-vase' => 'vase-2.jpg',
        'chess-set' => 'chess-set.jpg',
        'classic-chess-set' => 'chess-set.jpg',
        'music-cd' => 'cd-1.jpg',
        'movie-dvd' => 'dvd-1.jpg',
        'the-great-gatsby' => 'gatsby.jpg',
        'the-great-gatsby-book' => 'gatsby.jpg',
        'programming-book' => 'book-2.jpg',
        'fiction-novel' => 'book-3.jpg',
        't-shirt' => 'tshirt-1.jpg',
        'men-tshirt' => 'tshirt-1.jpg',
        'women-tshirt' => 'tshirt-2.jpg',
        'jeans' => 'jeans-1.jpg',
        'levi-s-501-jeans' => 'jeans-1.jpg',
        'slim-fit-jeans' => 'jeans-2.jpg',
        'leather-jacket' => 'jacket-1.jpg',
        'winter-jacket' => 'jacket-2.jpg',
        'sneakers' => 'shoes-1.jpg',
        'nike-air-max-270' => 'shoes-1.jpg',
        'adidas-ultraboost' => 'shoes-2.jpg',
        'running-shoes' => 'shoes-2.jpg',
        'smartphone' => 'smartphone-1.jpg',
        'android-smartphone' => 'smartphone-2.jpg',
        'tablet-pro' => 'tablet-1.jpg',
        'laptop' => 'laptop-1.jpg',
        'ultrabook' => 'laptop-2.jpg'
    ];

    if ($slug && isset($map[$slug])) {
        $candidates[] = 'assets/images/products/' . $map[$slug];
    }

    foreach ($candidates as $path) {
        if (file_exists($path)) {
            return $path;
        }
    }

    // Final fallback
    return 'assets/images/products/default.jpg';
}
function getFeaturedProducts($conn, $limit = 8) {
    $stmt = $conn->prepare("SELECT * FROM products WHERE featured = 1 AND status = 'active' ORDER BY created_at DESC LIMIT " . (int)$limit);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getProducts($conn, $category_id = null, $search = null, $page = 1, $per_page = 12) {
    $offset = ($page - 1) * $per_page;
    $where_conditions = ["p.status = 'active'"];
    $params = [];
    
    if ($category_id) {
        $where_conditions[] = "p.category_id = ?";
        $params[] = $category_id;
    }
    
    if ($search) {
        $where_conditions[] = "(p.name LIKE ? OR p.description LIKE ?)";
        $params[] = "%$search%";
        $params[] = "%$search%";
    }
    
    $where_clause = implode(" AND ", $where_conditions);
    $sql = "SELECT p.*, c.name as category_name FROM products p 
            LEFT JOIN categories c ON p.category_id = c.id 
            WHERE $where_clause 
            ORDER BY p.created_at DESC 
            LIMIT " . (int)$per_page . " OFFSET " . (int)$offset;
    
    $stmt = $conn->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getProductById($conn, $id) {
    $stmt = $conn->prepare("SELECT p.*, c.name as category_name FROM products p 
                           LEFT JOIN categories c ON p.category_id = c.id 
                           WHERE p.id = ? AND p.status = 'active'");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function getProductCount($conn, $category_id = null, $search = null) {
    $where_conditions = ["status = 'active'"];
    $params = [];
    
    if ($category_id) {
        $where_conditions[] = "category_id = ?";
        $params[] = $category_id;
    }
    
    if ($search) {
        $where_conditions[] = "(name LIKE ? OR description LIKE ?)";
        $params[] = "%$search%";
        $params[] = "%$search%";
    }
    
    $where_clause = implode(" AND ", $where_conditions);
    $sql = "SELECT COUNT(*) FROM products WHERE $where_clause";
    
    $stmt = $conn->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchColumn();
}

// Category functions
function getCategories($conn) {
    $stmt = $conn->prepare("SELECT * FROM categories ORDER BY name");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getCategoryById($conn, $id) {
    $stmt = $conn->prepare("SELECT * FROM categories WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// User functions
function registerUser($conn, $user_data) {
    $hashed_password = password_hash($user_data['password'], PASSWORD_DEFAULT);
    
    $stmt = $conn->prepare("INSERT INTO users (username, email, password, first_name, last_name, phone) 
                           VALUES (?, ?, ?, ?, ?, ?)");
    return $stmt->execute([
        $user_data['username'],
        $user_data['email'],
        $hashed_password,
        $user_data['first_name'],
        $user_data['last_name'],
        $user_data['phone'] ?? null
    ]);
}

function loginUser($conn, $email, $password) {
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($user && password_verify($password, $user['password'])) {
        return $user;
    }
    return false;
}

function getUserById($conn, $id) {
    $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function updateUserProfile($conn, $user_id, $user_data) {
    $stmt = $conn->prepare("UPDATE users SET first_name = ?, last_name = ?, phone = ?, 
                           address = ?, city = ?, state = ?, zip_code = ?, country = ? 
                           WHERE id = ?");
    return $stmt->execute([
        $user_data['first_name'],
        $user_data['last_name'],
        $user_data['phone'],
        $user_data['address'],
        $user_data['city'],
        $user_data['state'],
        $user_data['zip_code'],
        $user_data['country'],
        $user_id
    ]);
}

// Cart functions
function addToCart($product_id, $quantity = 1) {
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    
    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id] += $quantity;
    } else {
        $_SESSION['cart'][$product_id] = $quantity;
    }
}

function removeFromCart($product_id) {
    if (isset($_SESSION['cart'][$product_id])) {
        unset($_SESSION['cart'][$product_id]);
    }
}

function updateCartQuantity($product_id, $quantity) {
    if ($quantity <= 0) {
        removeFromCart($product_id);
    } else {
        $_SESSION['cart'][$product_id] = $quantity;
    }
}

function getCartItems($conn) {
    if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
        return [];
    }
    
    $product_ids = array_keys($_SESSION['cart']);
    $placeholders = str_repeat('?,', count($product_ids) - 1) . '?';
    
    $stmt = $conn->prepare("SELECT * FROM products WHERE id IN ($placeholders) AND status = 'active'");
    $stmt->execute($product_ids);
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $cart_items = [];
    foreach ($products as $product) {
        $product['quantity'] = $_SESSION['cart'][$product['id']];
        $product['subtotal'] = $product['price'] * $product['quantity'];
        $cart_items[] = $product;
    }
    
    return $cart_items;
}

function getCartTotal($conn) {
    $cart_items = getCartItems($conn);
    $total = 0;
    foreach ($cart_items as $item) {
        $total += $item['subtotal'];
    }
    return $total;
}

// Wishlist functions
function addToWishlist($conn, $user_id, $product_id) {
    try {
        $stmt = $conn->prepare("INSERT INTO wishlist (user_id, product_id) VALUES (?, ?)");
        return $stmt->execute([$user_id, $product_id]);
    } catch (PDOException $e) {
        // Product already in wishlist
        return false;
    }
}

function removeFromWishlist($conn, $user_id, $product_id) {
    $stmt = $conn->prepare("DELETE FROM wishlist WHERE user_id = ? AND product_id = ?");
    return $stmt->execute([$user_id, $product_id]);
}

function getWishlistItems($conn, $user_id) {
    $stmt = $conn->prepare("SELECT p.*, w.created_at as added_date 
                           FROM wishlist w 
                           JOIN products p ON w.product_id = p.id 
                           WHERE w.user_id = ? AND p.status = 'active' 
                           ORDER BY w.created_at DESC");
    $stmt->execute([$user_id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function isInWishlist($conn, $user_id, $product_id) {
    $stmt = $conn->prepare("SELECT COUNT(*) FROM wishlist WHERE user_id = ? AND product_id = ?");
    $stmt->execute([$user_id, $product_id]);
    return $stmt->fetchColumn() > 0;
}

// Order functions
function createOrder($conn, $user_id, $cart_items, $order_data) {
    try {
        $conn->beginTransaction();
        
        // Generate order number
        $order_number = 'ORD-' . date('Ymd') . '-' . strtoupper(uniqid());
        
        // Calculate total
        $total = 0;
        foreach ($cart_items as $item) {
            $total += $item['subtotal'];
        }
        
        // Create order
        $stmt = $conn->prepare("INSERT INTO orders (user_id, order_number, total_amount, payment_method, 
                               shipping_address, billing_address, notes) 
                               VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $user_id,
            $order_number,
            $total,
            $order_data['payment_method'],
            $order_data['shipping_address'],
            $order_data['billing_address'],
            $order_data['notes'] ?? null
        ]);
        
        $order_id = $conn->lastInsertId();
        
        // Create order items
        $stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, product_name, quantity, price) 
                               VALUES (?, ?, ?, ?, ?)");
        foreach ($cart_items as $item) {
            $stmt->execute([
                $order_id,
                $item['id'],
                $item['name'],
                $item['quantity'],
                $item['price']
            ]);
            
            // Update stock
            $new_stock = $item['stock_quantity'] - $item['quantity'];
            $update_stmt = $conn->prepare("UPDATE products SET stock_quantity = ? WHERE id = ?");
            $update_stmt->execute([$new_stock, $item['id']]);
        }
        
        $conn->commit();
        
        // Clear cart from session
        unset($_SESSION['cart']);
        
        return $order_id;
    } catch (Exception $e) {
        $conn->rollback();
        throw $e;
    }
}

function getOrders($conn, $user_id) {
    $stmt = $conn->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
    $stmt->execute([$user_id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getOrderById($conn, $order_id, $user_id = null) {
    $sql = "SELECT * FROM orders WHERE id = ?";
    $params = [$order_id];
    
    if ($user_id) {
        $sql .= " AND user_id = ?";
        $params[] = $user_id;
    }
    
    $stmt = $conn->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}



function getOrderItems($conn, $order_id) {
    $stmt = $conn->prepare("SELECT * FROM order_items WHERE order_id = ?");
    $stmt->execute([$order_id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Review functions
function addProductReview($conn, $product_id, $user_id, $rating, $comment) {
    $stmt = $conn->prepare("INSERT INTO product_reviews (product_id, user_id, rating, comment) VALUES (?, ?, ?, ?)");
    return $stmt->execute([$product_id, $user_id, $rating, $comment]);
}

function getProductReviews($conn, $product_id) {
    $stmt = $conn->prepare("SELECT r.*, u.first_name, u.last_name 
                           FROM product_reviews r 
                           LEFT JOIN users u ON r.user_id = u.id 
                           WHERE r.product_id = ? 
                           ORDER BY r.created_at DESC");
    $stmt->execute([$product_id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getAverageRating($conn, $product_id) {
    $stmt = $conn->prepare("SELECT AVG(rating) FROM product_reviews WHERE product_id = ?");
    $stmt->execute([$product_id]);
    return round($stmt->fetchColumn(), 1);
}

// Utility functions
function formatPrice($price) {
    return '$' . number_format($price, 2);
}

function generatePagination($total_items, $items_per_page, $current_page, $base_url) {
    $total_pages = ceil($total_items / $items_per_page);
    
    if ($total_pages <= 1) {
        return '';
    }
    
    $pagination = '<nav aria-label="Product pagination"><ul class="pagination justify-content-center">';
    
    // Previous button
    if ($current_page > 1) {
        $pagination .= '<li class="page-item"><a class="page-link" href="' . $base_url . '?page=' . ($current_page - 1) . '">Previous</a></li>';
    }
    
    // Page numbers
    for ($i = max(1, $current_page - 2); $i <= min($total_pages, $current_page + 2); $i++) {
        $active = $i == $current_page ? ' active' : '';
        $pagination .= '<li class="page-item' . $active . '"><a class="page-link" href="' . $base_url . '?page=' . $i . '">' . $i . '</a></li>';
    }
    
    // Next button
    if ($current_page < $total_pages) {
        $pagination .= '<li class="page-item"><a class="page-link" href="' . $base_url . '?page=' . ($current_page + 1) . '">Next</a></li>';
    }
    
    $pagination .= '</ul></nav>';
    
    return $pagination;
}

function sanitizeInput($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit();
    }
}

function redirect($url) {
    header('Location: ' . $url);
    exit();
}

// SEO functions
function generateMetaTags($title, $description, $keywords = '') {
    $meta_tags = '<title>' . htmlspecialchars($title) . '</title>' . "\n";
    $meta_tags .= '<meta name="description" content="' . htmlspecialchars($description) . '">' . "\n";
    if ($keywords) {
        $meta_tags .= '<meta name="keywords" content="' . htmlspecialchars($keywords) . '">' . "\n";
    }
    return $meta_tags;
}

// Admin functions
function isAdmin($conn, $user_id) {
    $stmt = $conn->prepare("SELECT COUNT(*) FROM admin_users WHERE id = ?");
    $stmt->execute([$user_id]);
    return $stmt->fetchColumn() > 0;
}

function requireAdmin() {
    if (!isset($_SESSION['user_id']) || !isAdmin($GLOBALS['conn'], $_SESSION['user_id'])) {
        header('Location: login.php');
        exit();
    }
}
?>
