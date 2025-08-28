<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

// Get product ID
$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$product_id) {
    header('Location: products.php');
    exit();
}

// Get product details
$product = getProductById($conn, $product_id);

if (!$product) {
    header('Location: products.php');
    exit();
}

// Get product reviews
$reviews = getProductReviews($conn, $product_id);
$average_rating = getAverageRating($conn, $product_id);

// Get related products
$related_products = getProducts($conn, $product['category_id'], null, 1, 4);

// Get cart count
$cart_count = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;

// Check if product is in wishlist
$in_wishlist = false;
if (isset($_SESSION['user_id'])) {
    $in_wishlist = isInWishlist($conn, $_SESSION['user_id'], $product_id);
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_to_cart'])) {
        // Require login to add to cart
        if (!isset($_SESSION['user_id'])) {
            header('Location: login.php?redirect=product.php?id=' . $product_id);
            exit();
        }
        
        $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
        addToCart($product_id, $quantity);
        header('Location: cart.php');
        exit();
    }
    
    if (isset($_POST['add_review']) && isset($_SESSION['user_id'])) {
        $rating = isset($_POST['rating']) ? (int)$_POST['rating'] : 0;
        $comment = isset($_POST['comment']) ? sanitizeInput($_POST['comment']) : '';
        
        if ($rating >= 1 && $rating <= 5 && !empty($comment)) {
            addProductReview($conn, $product_id, $_SESSION['user_id'], $rating, $comment);
            header('Location: product.php?id=' . $product_id);
            exit();
        }
    }
}

// Get categories for navigation
$categories = getCategories($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($product['name']) ?> - ShopEase</title>
    <meta name="description" content="<?= htmlspecialchars(substr($product['description'], 0, 160)) ?>">
    <meta name="keywords" content="<?= htmlspecialchars($product['name']) ?>, <?= htmlspecialchars($product['category_name']) ?>, shop, online store">
    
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

    <!-- Product Details -->
    <section class="py-5">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item"><a href="products.php">Products</a></li>
                    <li class="breadcrumb-item"><a href="products.php?category=<?= $product['category_id'] ?>"><?= htmlspecialchars($product['category_name']) ?></a></li>
                    <li class="breadcrumb-item active" aria-current="page"><?= htmlspecialchars($product['name']) ?></li>
                </ol>
            </nav>

            <div class="row">
                <!-- Product Image -->
                <div class="col-lg-6 mb-4">
                    <div class="product-image-container">
                        <?php $resolvedImage = getProductImagePath($product); ?>
                        <img src="<?= htmlspecialchars($resolvedImage) ?>" class="img-fluid rounded" alt="<?= htmlspecialchars($product['name']) ?>">
                    </div>
                </div>

                <!-- Product Info -->
                <div class="col-lg-6">
                    <h1 class="mb-3"><?= htmlspecialchars($product['name']) ?></h1>
                    
                    <!-- Rating -->
                    <div class="mb-3">
                        <div class="d-flex align-items-center">
                            <div class="me-2">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <i class="fas fa-star <?= $i <= $average_rating ? 'text-warning' : 'text-muted' ?>"></i>
                                <?php endfor; ?>
                            </div>
                            <span class="text-muted">(<?= count($reviews) ?> reviews)</span>
                        </div>
                    </div>

                    <!-- Price -->
                    <div class="mb-3">
                        <h2 class="text-primary mb-0">$<?= number_format($product['price'], 2) ?></h2>
                        <?php if ($product['old_price'] > $product['price']): ?>
                        <span class="text-muted text-decoration-line-through">$<?= number_format($product['old_price'], 2) ?></span>
                        <span class="badge bg-danger ms-2">Save $<?= number_format($product['old_price'] - $product['price'], 2) ?></span>
                        <?php endif; ?>
                    </div>

                    <!-- Description -->
                    <div class="mb-4">
                        <h5>Description</h5>
                        <p class="text-muted"><?= nl2br(htmlspecialchars($product['description'])) ?></p>
                    </div>

                    <!-- Stock Status -->
                    <div class="mb-4">
                        <?php if ($product['stock_quantity'] > 0): ?>
                        <span class="badge bg-success">In Stock (<?= $product['stock_quantity'] ?> available)</span>
                        <?php else: ?>
                        <span class="badge bg-danger">Out of Stock</span>
                        <?php endif; ?>
                    </div>

                    <!-- Add to Cart Form -->
                    <?php if ($product['stock_quantity'] > 0): ?>
                    <form method="POST" class="mb-4" id="addToCartForm">
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="quantity" class="form-label">Quantity</label>
                                <select class="form-select" id="quantity" name="quantity">
                                    <?php for ($i = 1; $i <= min(10, $product['stock_quantity']); $i++): ?>
                                    <option value="<?= $i ?>"><?= $i ?></option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                        </div>
                        <div class="d-grid gap-2">
                            <?php if (isset($_SESSION['user_id'])): ?>
                            <button type="submit" name="add_to_cart" class="btn btn-primary btn-lg">
                                <i class="fas fa-cart-plus me-2"></i>Add to Cart
                            </button>
                            <button type="button" class="btn btn-outline-danger add-to-wishlist" data-product-id="<?= $product['id'] ?>">
                                <i class="fas fa-heart me-2"></i>
                                <?= $in_wishlist ? 'Remove from Wishlist' : 'Add to Wishlist' ?>
                            </button>
                            <?php else: ?>
                            <a href="login.php?redirect=<?= urlencode('product.php?id=' . $product_id) ?>" class="btn btn-primary btn-lg">
                                <i class="fas fa-cart-plus me-2"></i>Login to Add to Cart
                            </a>
                            <a href="login.php?redirect=<?= urlencode('product.php?id=' . $product_id) ?>" class="btn btn-outline-danger">
                                <i class="fas fa-heart me-2"></i>Login to Add to Wishlist
                            </a>
                            <?php endif; ?>
                        </div>
                    </form>
                    <?php endif; ?>

                    <!-- Product Details -->
                    <div class="card">
                        <div class="card-body">
                            <h6>Product Details</h6>
                            <ul class="list-unstyled">
                                <li><strong>SKU:</strong> <?= htmlspecialchars($product['sku']) ?></li>
                                <li><strong>Category:</strong> <?= htmlspecialchars($product['category_name']) ?></li>
                                <li><strong>Added:</strong> <?= date('M j, Y', strtotime($product['created_at'])) ?></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Reviews Section -->
            <div class="row mt-5">
                <div class="col-12">
                    <h3>Customer Reviews</h3>
                    
                    <?php if (isset($_SESSION['user_id'])): ?>
                    <!-- Add Review Form -->
                    <div class="card mb-4">
                        <div class="card-body">
                            <h5>Write a Review</h5>
                            <form method="POST" id="addReviewForm">
                                <div class="mb-3">
                                    <label for="rating" class="form-label">Rating</label>
                                    <select class="form-select" id="rating" name="rating" required>
                                        <option value="">Select rating</option>
                                        <option value="5">5 stars - Excellent</option>
                                        <option value="4">4 stars - Very Good</option>
                                        <option value="3">3 stars - Good</option>
                                        <option value="2">2 stars - Fair</option>
                                        <option value="1">1 star - Poor</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="comment" class="form-label">Comment</label>
                                    <textarea class="form-control" id="comment" name="comment" rows="3" required placeholder="Share your experience with this product..."></textarea>
                                </div>
                                <button type="submit" name="add_review" class="btn btn-primary">Submit Review</button>
                            </form>
                        </div>
                    </div>
                    <?php else: ?>
                    <div class="alert alert-info">
                        <a href="login.php">Login</a> to write a review for this product.
                    </div>
                    <?php endif; ?>

                    <!-- Reviews List -->
                    <?php if (empty($reviews)): ?>
                    <div class="text-center py-4">
                        <i class="fas fa-comments fa-2x text-muted mb-3"></i>
                        <p class="text-muted">No reviews yet. Be the first to review this product!</p>
                    </div>
                    <?php else: ?>
                    <div class="reviews-list">
                        <?php foreach ($reviews as $review): ?>
                        <div class="card mb-3">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <div>
                                        <h6 class="mb-1">
                                            <?= htmlspecialchars($review['first_name'] . ' ' . $review['last_name']) ?>
                                        </h6>
                                        <div class="mb-2">
                                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                                <i class="fas fa-star <?= $i <= $review['rating'] ? 'text-warning' : 'text-muted' ?>"></i>
                                            <?php endfor; ?>
                                        </div>
                                    </div>
                                    <small class="text-muted"><?= date('M j, Y', strtotime($review['created_at'])) ?></small>
                                </div>
                                <p class="mb-0"><?= nl2br(htmlspecialchars($review['comment'])) ?></p>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Related Products -->
            <?php if (!empty($related_products)): ?>
            <div class="row mt-5">
                <div class="col-12">
                    <h3>Related Products</h3>
                    <div class="row">
                        <?php foreach ($related_products as $related_product): ?>
                        <?php if ($related_product['id'] != $product['id']): ?>
                        <div class="col-lg-3 col-md-6 mb-4">
                            <div class="card h-100 product-card">
                                <?php $relImage = getProductImagePath($related_product); ?>
                                <img src="<?= htmlspecialchars($relImage) ?>" class="card-img-top" alt="<?= htmlspecialchars($related_product['name']) ?>">
                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title"><?= htmlspecialchars($related_product['name']) ?></h5>
                                    <p class="card-text text-muted"><?= htmlspecialchars(substr($related_product['description'], 0, 100)) ?>...</p>
                                    <div class="mt-auto">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <span class="h5 text-primary mb-0">$<?= number_format($related_product['price'], 2) ?></span>
                                            <?php if ($related_product['old_price'] > $related_product['price']): ?>
                                            <span class="text-muted text-decoration-line-through">$<?= number_format($related_product['old_price'], 2) ?></span>
                                            <?php endif; ?>
                                        </div>
                                        <div class="d-grid gap-2">
                                            <a href="product.php?id=<?= $related_product['id'] ?>" class="btn btn-outline-primary btn-sm">View Details</a>
                                            <?php if (isset($_SESSION['user_id'])): ?>
                                            <button class="btn btn-primary btn-sm add-to-cart" data-product-id="<?= $related_product['id'] ?>">
                                                <i class="fas fa-cart-plus me-1"></i>Add to Cart
                                            </button>
                                            <?php else: ?>
                                            <a href="login.php?redirect=<?= urlencode('product.php?id=' . $related_product['id']) ?>" class="btn btn-primary btn-sm">
                                                <i class="fas fa-cart-plus me-1"></i>Login to Add to Cart
                                            </a>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>
                        <?php endforeach; ?>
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
</body>
</html>
