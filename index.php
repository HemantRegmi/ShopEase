<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

// Get featured products
$featured_products = getFeaturedProducts($conn, 8);

// Get categories for navigation
$categories = getCategories($conn);

// Get cart count
$cart_count = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ShopEase - Your Online Shopping Destination</title>
    <meta name="description" content="Discover amazing products at great prices. Shop electronics, fashion, home & garden, and more.">
    <meta name="keywords" content="ecommerce, online shopping, electronics, fashion, home, garden">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
    
    <!-- Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=GA_MEASUREMENT_ID"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', 'GA_MEASUREMENT_ID');
    </script>
    
    <!-- Facebook Pixel -->
    <script>
        !function(f,b,e,v,n,t,s)
        {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
        n.callMethod.apply(n,arguments):n.queue.push(arguments)};
        if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
        n.queue=[];t=b.createElement(e);t.async=!0;
        t.src=v;s=b.getElementsByTagName(e)[0];
        s.parentNode.insertBefore(t,s)}(window, document,'script',
        'https://connect.facebook.net/en_US/fbevents.js');
        fbq('init', 'YOUR_PIXEL_ID');
        fbq('track', 'PageView');
    </script>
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
                        <a class="nav-link" href="products.php">All Products</a>
                    </li>
                </ul>
                
                <!-- Search Form -->
                <form class="d-flex me-3" action="products.php" method="GET" id="searchForm">
                    <input class="form-control me-2" type="search" name="search" placeholder="Search products..." aria-label="Search">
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

    <!-- Hero Section -->
    <div class="hero-section position-relative overflow-hidden" style="background: linear-gradient(135deg, #007bff 0%, #0056b3 50%, #004085 100%); min-height: 80vh; display: flex; align-items: center;">
        <!-- Background Elements -->
        <div class="position-absolute" style="top: 10%; left: 5%; opacity: 0.1;">
            <i class="fas fa-building fa-4x text-white"></i>
        </div>
        <div class="position-absolute" style="top: 20%; right: 10%; opacity: 0.1;">
            <i class="fas fa-cloud fa-3x text-white"></i>
        </div>
        <div class="position-absolute" style="bottom: 15%; left: 15%; opacity: 0.1;">
            <i class="fas fa-tree fa-3x text-white"></i>
        </div>
        
        <div class="container position-relative">
            <div class="row align-items-center">
                <div class="col-lg-6 text-white">
                    <h1 class="display-3 fw-bold mb-4" style="text-shadow: 2px 2px 4px rgba(0,0,0,0.3);">
                        Welcome to ShopEase
                    </h1>
                    <p class="lead mb-4 fs-5" style="text-shadow: 1px 1px 2px rgba(0,0,0,0.3);">
                        Your preferred online shopping platform. ShopEase offers a seamless, fun and reliable shopping experience to millions of users worldwide.
                    </p>
                    <div class="d-flex gap-3 mb-4">
                        <a href="products.php" class="btn btn-light btn-lg px-4 fw-bold" style="box-shadow: 0 4px 15px rgba(0,0,0,0.2);">
                            <i class="fas fa-shopping-bag me-2"></i>Shop Now
                        </a>
                        <a href="#featured-products" class="btn btn-outline-light btn-lg px-4 fw-bold" style="border-width: 2px;">
                            <i class="fas fa-star me-2"></i>Featured
                        </a>
                    </div>
                    <p class="mb-0 fw-bold">Choose a category or explore our products</p>
                </div>
                <div class="col-lg-6">
                    <div class="row g-3">
                        <!-- Shopping Scene Illustrations -->
                        <div class="col-6">
                            <div class="text-center">
                                <div class="bg-white rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width: 80px; height: 80px; box-shadow: 0 4px 15px rgba(0,0,0,0.2);">
                                    <i class="fas fa-truck fa-2x text-primary"></i>
                                </div>
                                <p class="text-white fw-bold mb-0">Fast Delivery</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="text-center">
                                <div class="bg-white rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width: 80px; height: 80px; box-shadow: 0 4px 15px rgba(0,0,0,0.2);">
                                    <i class="fas fa-laptop fa-2x text-primary"></i>
                                </div>
                                <p class="text-white fw-bold mb-0">Electronics</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="text-center">
                                <div class="bg-white rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width: 80px; height: 80px; box-shadow: 0 4px 15px rgba(0,0,0,0.2);">
                                    <i class="fas fa-tshirt fa-2x text-primary"></i>
                                </div>
                                <p class="text-white fw-bold mb-0">Fashion</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="text-center">
                                <div class="bg-white rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width: 80px; height: 80px; box-shadow: 0 4px 15px rgba(0,0,0,0.2);">
                                    <i class="fas fa-home fa-2x text-primary"></i>
                                </div>
                                <p class="text-white fw-bold mb-0">Home & Garden</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Shopping Cart Illustration -->
                    <div class="text-center mt-4">
                        <div class="bg-white rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 120px; height: 120px; box-shadow: 0 6px 20px rgba(0,0,0,0.3);">
                            <i class="fas fa-shopping-cart fa-3x text-primary"></i>
                        </div>
                        <p class="text-white fw-bold mt-2 mb-0">Secure Shopping</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Floating Elements -->
        <div class="position-absolute" style="top: 30%; right: 5%; animation: float 3s ease-in-out infinite;">
            <div class="bg-white rounded-circle d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; box-shadow: 0 4px 15px rgba(0,0,0,0.2);">
                <i class="fas fa-shield-alt fa-2x text-primary"></i>
            </div>
        </div>
        <div class="position-absolute" style="bottom: 25%; right: 20%; animation: float 3s ease-in-out infinite 1s;">
            <div class="bg-white rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; box-shadow: 0 4px 15px rgba(0,0,0,0.2);">
                <i class="fas fa-heart fa-2x text-primary"></i>
            </div>
        </div>
    </div>

    <style>
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        
        .hero-section {
            position: relative;
        }
        
        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="white" opacity="0.1"/><circle cx="75" cy="75" r="1" fill="white" opacity="0.1"/><circle cx="50" cy="10" r="0.5" fill="white" opacity="0.1"/><circle cx="10" cy="60" r="0.5" fill="white" opacity="0.1"/><circle cx="90" cy="40" r="0.5" fill="white" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
            pointer-events: none;
        }
    </style>

    <!-- Features Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-5">Why Choose ShopEase?</h2>
            <div class="row">
                <div class="col-lg-6 mb-4">
                    <div class="card h-100 feature-card text-center border-0 shadow-sm">
                        <div class="card-body p-4">
                            <div class="feature-icon mb-3">
                                <i class="fas fa-truck text-primary fa-3x"></i>
                            </div>
                            <h4 class="card-title text-primary mb-3">Free Shipping</h4>
                            <p class="card-text text-muted">Enjoy free shipping on all orders over $50. Fast and reliable delivery to your doorstep.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 mb-4">
                    <div class="card h-100 feature-card text-center border-0 shadow-sm">
                        <div class="card-body p-4">
                            <div class="feature-icon mb-3">
                                <i class="fas fa-shield-alt text-success fa-3x"></i>
                            </div>
                            <h4 class="card-title text-success mb-3">Secure Payment</h4>
                            <p class="card-text text-muted">100% secure payment processing. Your financial information is protected with industry-leading security.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Products -->
    <section id="featured-products" class="py-5">
        <div class="container">
            <h2 class="text-center mb-5">Featured Products</h2>
            <div class="row">
                <?php foreach ($featured_products as $product): ?>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="card h-100 product-card">
                        <img src="<?= htmlspecialchars($product['image']) ?>" class="card-img-top" alt="<?= htmlspecialchars($product['name']) ?>">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?= htmlspecialchars($product['name']) ?></h5>
                            <p class="card-text text-muted"><?= htmlspecialchars(substr($product['description'], 0, 100)) ?>...</p>
                            <div class="mt-auto">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="h5 text-primary mb-0">$<?= number_format($product['price'], 2) ?></span>
                                    <?php if ($product['old_price'] > $product['price']): ?>
                                    <span class="text-muted text-decoration-line-through">$<?= number_format($product['old_price'], 2) ?></span>
                                    <?php endif; ?>
                                </div>
                                <div class="d-grid gap-2">
                                    <?php if (isset($_SESSION['user_id'])): ?>
                                    <button class="btn btn-primary btn-sm add-to-cart" data-product-id="<?= $product['id'] ?>">
                                        <i class="fas fa-cart-plus me-1"></i>Add to Cart
                                    </button>
                                    <button class="btn btn-outline-danger btn-sm add-to-wishlist" data-product-id="<?= $product['id'] ?>">
                                        <i class="fas fa-heart me-1"></i>Wishlist
                                    </button>
                                    <?php else: ?>
                                    <a href="login.php?redirect=<?= urlencode('index.php') ?>" class="btn btn-primary btn-sm">
                                        <i class="fas fa-cart-plus me-1"></i> Add to Cart
                                    </a>
                                    <a href="login.php?redirect=<?= urlencode('index.php') ?>" class="btn btn-outline-danger btn-sm">
                                        <i class="fas fa-heart me-1"></i> Wishlist
                                    </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="text-center mt-4">
                <a href="products.php" class="btn btn-outline-primary">View All Products</a>
            </div>
        </div>
    </section>

    <!-- Categories Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-5">Shop by Category</h2>
            <div class="row">
                <?php foreach ($categories as $category): ?>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card category-card text-center">
                        <div class="card-body">
                            <i class="<?= htmlspecialchars($category['icon']) ?> fa-3x text-primary mb-3"></i>
                            <h5 class="card-title"><?= htmlspecialchars($category['name']) ?></h5>
                            <p class="card-text"><?= htmlspecialchars($category['description']) ?></p>
                            <a href="products.php?category=<?= $category['id'] ?>" class="btn btn-primary">Browse <?= htmlspecialchars($category['name']) ?></a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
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
