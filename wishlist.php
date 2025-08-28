<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

// Require login for wishlist
requireLogin();

// Get wishlist items
$wishlist_items = getWishlistItems($conn, $_SESSION['user_id']);

// Get categories for navigation
$categories = getCategories($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Wishlist - ShopEase</title>
    <meta name="description" content="View and manage your saved items in your ShopEase wishlist.">
    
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
                        <a class="nav-link active" href="wishlist.php" title="Wishlist">
                            <i class="fas fa-heart"></i>
                            <?php if (count($wishlist_items) > 0): ?>
                            <span class="badge bg-danger"><?= count($wishlist_items) ?></span>
                            <?php endif; ?>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="cart.php" title="Shopping Cart">
                            <i class="fas fa-shopping-cart"></i>
                            <?php if (isset($_SESSION['cart']) && count($_SESSION['cart']) > 0): ?>
                            <span class="badge bg-danger"><?= count($_SESSION['cart']) ?></span>
                            <?php endif; ?>
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user"></i> Account
                        </a>
                        <ul class="dropdown-menu">
                                                    <li><a class="dropdown-item" href="orders.php">Order History</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Wishlist Section -->
    <section class="py-5">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1>My Wishlist</h1>
                <a href="products.php" class="btn btn-outline-primary">
                    <i class="fas fa-shopping-bag me-2"></i>Continue Shopping
                </a>
            </div>
            
            <?php if (empty($wishlist_items)): ?>
            <!-- Empty Wishlist -->
            <div class="text-center py-5">
                <i class="fas fa-heart fa-3x text-muted mb-3"></i>
                <h3>Your wishlist is empty</h3>
                <p class="text-muted">Start adding products to your wishlist to save them for later.</p>
                <a href="products.php" class="btn btn-primary">Browse Products</a>
            </div>
            <?php else: ?>
            <!-- Wishlist Items -->
            <div class="row">
                <?php foreach ($wishlist_items as $item): ?>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="card h-100 product-card">
                        <img src="<?= htmlspecialchars($item['image']) ?>" class="card-img-top" alt="<?= htmlspecialchars($item['name']) ?>">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?= htmlspecialchars($item['name']) ?></h5>
                            <p class="card-text text-muted"><?= htmlspecialchars(substr($item['description'], 0, 100)) ?>...</p>
                            <div class="mt-auto">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="h5 text-primary mb-0">$<?= number_format($item['price'], 2) ?></span>
                                    <?php if ($item['old_price'] > $item['price']): ?>
                                    <span class="text-muted text-decoration-line-through">$<?= number_format($item['old_price'], 2) ?></span>
                                    <?php endif; ?>
                                </div>
                                <div class="d-grid gap-2">
                                    <a href="product.php?id=<?= $item['id'] ?>" class="btn btn-outline-primary btn-sm">
                                        View Details
                                    </a>
                                    <button class="btn btn-primary btn-sm add-to-cart" data-product-id="<?= $item['id'] ?>">
                                        <i class="fas fa-cart-plus me-1"></i>Add to Cart
                                    </button>
                                    <button class="btn btn-danger btn-sm remove-from-wishlist" data-product-id="<?= $item['id'] ?>">
                                        <i class="fas fa-trash me-1"></i>Remove
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer text-muted">
                            <small>Added on <?= date('M j, Y', strtotime($item['added_date'])) ?></small>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            
            <!-- Wishlist Actions -->
            <div class="row mt-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <h5>Wishlist Actions</h5>
                            <div class="d-flex gap-2">
                                <button class="btn btn-outline-primary" onclick="addAllToCart()">
                                    <i class="fas fa-cart-plus me-2"></i>Add All to Cart
                                </button>
                                <button class="btn btn-outline-danger" onclick="clearWishlist()">
                                    <i class="fas fa-trash me-2"></i>Clear Wishlist
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>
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
    
    <script>
    // Wishlist specific functions
    function addAllToCart() {
        const productIds = Array.from(document.querySelectorAll('.add-to-cart')).map(btn => btn.dataset.productId);
        
        if (productIds.length === 0) {
            showNotification('No products to add to cart', 'warning');
            return;
        }
        
        let addedCount = 0;
        productIds.forEach(productId => {
            addToCart(productId, 1);
            addedCount++;
        });
        
        setTimeout(() => {
            showNotification(`${addedCount} products added to cart!`, 'success');
        }, 1000);
    }
    
    function clearWishlist() {
        if (confirm('Are you sure you want to clear your wishlist? This action cannot be undone.')) {
            fetch('ajax/wishlist.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'action=clear'
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    showNotification(data.message || 'Error clearing wishlist', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('Error clearing wishlist', 'error');
            });
        }
    }
    
    // Remove from wishlist buttons
    document.querySelectorAll('.remove-from-wishlist').forEach(button => {
        button.addEventListener('click', function() {
            const productId = this.dataset.productId;
            const card = this.closest('.col-lg-3');
            
            fetch('ajax/wishlist.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `action=remove&product_id=${productId}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    card.style.animation = 'fadeOut 0.3s ease-out';
                    setTimeout(() => {
                        card.remove();
                        updateWishlistCount(data.wishlist_count);
                        
                        // Check if wishlist is empty
                        if (data.wishlist_count === 0) {
                            location.reload();
                        }
                    }, 300);
                    
                    showNotification('Product removed from wishlist', 'success');
                } else {
                    showNotification(data.message || 'Error removing product', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('Error removing product', 'error');
            });
        });
    });
    </script>
    
    <style>
    @keyframes fadeOut {
        from { opacity: 1; transform: scale(1); }
        to { opacity: 0; transform: scale(0.9); }
    }
    </style>
</body>
</html>
