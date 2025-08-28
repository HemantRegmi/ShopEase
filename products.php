<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

// Get parameters
$category_id = isset($_GET['category']) ? (int)$_GET['category'] : null;
$search = isset($_GET['search']) ? sanitizeInput($_GET['search']) : null;
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$per_page = 12;

// Get products
$products = getProducts($conn, $category_id, $search, $page, $per_page);
$total_products = getProductCount($conn, $category_id, $search);

// Get categories for filter
$categories = getCategories($conn);

// Get current category info
$current_category = null;
if ($category_id) {
    $current_category = getCategoryById($conn, $category_id);
}

// Generate pagination
$pagination = generatePagination($total_products, $per_page, $page, 'products.php' . 
    ($category_id ? "?category=$category_id" : '') . 
    ($search ? ($category_id ? "&search=$search" : "?search=$search") : ''));

// Get cart count
$cart_count = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;

// SEO meta tags
$page_title = 'All Products';
$page_description = 'Browse our complete collection of products. Find the best deals on electronics, fashion, home & garden, and more.';
$page_keywords = 'products, shop, online store, electronics, fashion, home, garden';

if ($current_category) {
    $page_title = $current_category['name'] . ' - Products';
    $page_description = 'Browse ' . $current_category['name'] . ' products. ' . $current_category['description'];
    $page_keywords = strtolower($current_category['name']) . ', products, shop';
}

if ($search) {
    $page_title = 'Search Results for "' . $search . '"';
    $page_description = 'Search results for "' . $search . '". Find the products you\'re looking for.';
    $page_keywords = $search . ', search results, products';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?> - ShopEase</title>
    <meta name="description" content="<?= $page_description ?>">
    <meta name="keywords" content="<?= $page_keywords ?>">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-shopping-cart me-2"></i>ShopEase
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            Categories
                        </a>
                        <ul class="dropdown-menu">
                            <?php foreach ($categories as $category): ?>
                            <li><a class="dropdown-item" href="products.php?category=<?= $category['id'] ?>"><?= htmlspecialchars($category['name']) ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="products.php">All Products</a>
                    </li>
                </ul>
                
                <!-- Search Form -->
                <form class="d-flex me-3" action="products.php" method="GET" id="searchForm">
                    <input class="form-control me-2" type="search" name="search" placeholder="Search products..." 
                           value="<?= htmlspecialchars($search ?? '') ?>" aria-label="Search">
                    <button class="btn btn-outline-light" type="submit">
                        <i class="fas fa-search"></i>
                    </button>
                </form>
                
                <!-- User Menu -->
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="wishlist.php" title="Wishlist">
                            <i class="fas fa-heart"></i>
                            <?php if (isset($_SESSION['wishlist']) && count($_SESSION['wishlist']) > 0): ?>
                            <span class="badge bg-danger"><?= count($_SESSION['wishlist']) ?></span>
                            <?php endif; ?>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="cart.php" title="Shopping Cart">
                            <i class="fas fa-shopping-cart"></i>
                            <?php if ($cart_count > 0): ?>
                            <span class="badge bg-danger"><?= $cart_count ?></span>
                            <?php endif; ?>
                        </a>
                    </li>
                    <?php if (isset($_SESSION['user_id'])): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user"></i> <?= htmlspecialchars($_SESSION['first_name'] ?? ($_SESSION['username'] ?? 'Account')) ?>
                        </a>
                        <ul class="dropdown-menu">
                                                    <li><a class="dropdown-item" href="orders.php">Order History</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                        </ul>
                    </li>
                    <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="login.php">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="register.php">Register</a>
                    </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Page Header -->
    <div class="bg-light py-4">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h1 class="mb-0">
                        <?php if ($current_category): ?>
                            <?= htmlspecialchars($current_category['name']) ?>
                        <?php elseif ($search): ?>
                            Search Results for "<?= htmlspecialchars($search) ?>"
                        <?php else: ?>
                            All Products
                        <?php endif; ?>
                    </h1>
                    <?php if ($current_category): ?>
                    <p class="text-muted mb-0"><?= htmlspecialchars($current_category['description']) ?></p>
                    <?php endif; ?>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="mb-0">Showing <?= count($products) ?> of <?= $total_products ?> products</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Products Section -->
    <section class="py-5">
        <div class="container">
            <div class="row">
                <!-- Filters Sidebar -->
                <div class="col-lg-3 mb-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">Categories</h5>
                        </div>
                        <div class="card-body">
                            <div class="list-group list-group-flush">
                                <a href="products.php" class="list-group-item list-group-item-action <?= !$category_id ? 'active' : '' ?>">
                                    All Categories
                                </a>
                                <?php foreach ($categories as $category): ?>
                                <a href="products.php?category=<?= $category['id'] ?>" 
                                   class="list-group-item list-group-item-action <?= $category_id == $category['id'] ? 'active' : '' ?>">
                                    <i class="<?= htmlspecialchars($category['icon']) ?> me-2"></i>
                                    <?= htmlspecialchars($category['name']) ?>
                                </a>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Products Grid -->
                <div class="col-lg-9">
                    <?php if (empty($products)): ?>
                    <div class="text-center py-5">
                        <i class="fas fa-search fa-3x text-muted mb-3"></i>
                        <h3>No products found</h3>
                        <p class="text-muted">
                            <?php if ($search): ?>
                                No products match your search for "<?= htmlspecialchars($search) ?>".
                            <?php else: ?>
                                No products available in this category.
                            <?php endif; ?>
                        </p>
                        <a href="products.php" class="btn btn-primary">Browse All Products</a>
                    </div>
                    <?php else: ?>
                    <div class="row">
                        <?php foreach ($products as $product): ?>
                        <div class="col-lg-4 col-md-6 mb-4">
                            <div class="card h-100 product-card">
                                <?php $resolvedImage = getProductImagePath($product); ?>
                                <img src="<?= htmlspecialchars($resolvedImage) ?>" class="card-img-top" alt="<?= htmlspecialchars($product['name']) ?>">
                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title"><?= htmlspecialchars($product['name']) ?></h5>
                                    <p class="card-text text-muted small"><?= htmlspecialchars($product['category_name']) ?></p>
                                    <p class="card-text text-muted"><?= htmlspecialchars(substr($product['description'], 0, 100)) ?>...</p>
                                    <div class="mt-auto">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <span class="h5 text-primary mb-0">$<?= number_format($product['price'], 2) ?></span>
                                            <?php if ($product['old_price'] > $product['price']): ?>
                                            <span class="text-muted text-decoration-line-through">$<?= number_format($product['old_price'], 2) ?></span>
                                            <?php endif; ?>
                                        </div>
                                        <div class="d-grid gap-2">
                                            <a href="product.php?id=<?= $product['id'] ?>" class="btn btn-outline-primary btn-sm">
                                                View Details
                                            </a>
                                            <?php if (isset($_SESSION['user_id'])): ?>
                                            <button class="btn btn-primary btn-sm add-to-cart" data-product-id="<?= $product['id'] ?>">
                                                <i class="fas fa-cart-plus me-1"></i>Add to Cart
                                            </button>
                                            <button class="btn btn-outline-danger btn-sm add-to-wishlist" data-product-id="<?= $product['id'] ?>">
                                                <i class="fas fa-heart me-1"></i>Wishlist
                                            </button>
                                            <?php else: ?>
                                            <a href="login.php?redirect=<?= urlencode('products.php' . ($category_id ? '?category=' . $category_id : '') . ($search ? ($category_id ? '&search=' . urlencode($search) : '?search=' . urlencode($search)) : '')) ?>" class="btn btn-primary btn-sm">
                                                <i class="fas fa-cart-plus me-1"></i>Login to Add to Cart
                                            </a>
                                            <a href="login.php?redirect=<?= urlencode('products.php' . ($category_id ? '?category=' . $category_id : '') . ($search ? ($category_id ? '&search=' . urlencode($search) : '?search=' . urlencode($search)) : '')) ?>" class="btn btn-outline-danger btn-sm">
                                                <i class="fas fa-heart me-1"></i>Login for Wishlist
                                            </a>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Pagination -->
                    <?php if ($pagination): ?>
                    <div class="mt-4">
                        <?= $pagination ?>
                    </div>
                    <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h5>ShopEase</h5>
                    <p>Your trusted online shopping destination for quality products at great prices.</p>
                </div>
                <div class="col-md-4">
                    <h5>Quick Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="about.php" class="text-white-50">About Us</a></li>
                        <li><a href="contact.php" class="text-white-50">Contact</a></li>
                        <li><a href="privacy.php" class="text-white-50">Privacy Policy</a></li>
                        <li><a href="terms.php" class="text-white-50">Terms of Service</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h5>Connect With Us</h5>
                    <div class="social-links">
                        <a href="#" class="text-white me-3"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="text-white me-3"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-white me-3"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-white"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
            </div>
            <hr>
            <div class="text-center">
                <p>&copy; 2025 ShopEase. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom JS -->
    <script src="assets/js/main.js"></script>
</body>
</html>
