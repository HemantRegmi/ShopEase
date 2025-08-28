<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

// Require login for checkout
requireLogin();

// Get cart items
$cart_items = getCartItems($conn);
$cart_total = getCartTotal($conn);

// Redirect if cart is empty
if (empty($cart_items)) {
    header('Location: cart.php');
    exit();
}

// Get user information
$user = getUserById($conn, $_SESSION['user_id']);

$error = '';
$success = '';

// Handle checkout form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $shipping_address = sanitizeInput($_POST['shipping_address'] ?? '');
    $billing_address = sanitizeInput($_POST['billing_address'] ?? '');
    $payment_method = sanitizeInput($_POST['payment_method'] ?? '');
    $notes = sanitizeInput($_POST['notes'] ?? '');
    
    // Validation
    if (empty($shipping_address) || empty($billing_address) || empty($payment_method)) {
        $error = 'Please fill in all required fields.';
    } else {
        try {
            // Create order
            $order_data = [
                'payment_method' => $payment_method,
                'shipping_address' => $shipping_address,
                'billing_address' => $billing_address,
                'notes' => $notes
            ];
            
            $order_id = createOrder($conn, $_SESSION['user_id'], $cart_items, $order_data);
            
            if ($order_id) {
                $success = 'Order placed successfully! Your order number is: ' . $order_id;
                
                // Redirect to home page after 3 seconds
                header('Refresh: 3; URL=index.php');
            } else {
                $error = 'An error occurred while processing your order. Please try again.';
            }
        } catch (Exception $e) {
            $error = 'An error occurred while processing your order: ' . $e->getMessage();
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
    <title>Checkout - ShopEase</title>
    <meta name="description" content="Complete your purchase securely with our checkout process.">
    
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
                            <?php if (count($cart_items) > 0): ?>
                            <span class="badge bg-danger"><?= count($cart_items) ?></span>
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

    <!-- Checkout Section -->
    <section class="py-5">
        <div class="container">
            <h1 class="mb-4">Checkout</h1>
            
            <?php if ($error): ?>
            <div class="alert alert-danger" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i><?= htmlspecialchars($error) ?>
            </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
            <div class="alert alert-success" role="alert">
                <i class="fas fa-check-circle me-2"></i><?= htmlspecialchars($success) ?>
                <div class="mt-2">
                    <small class="text-muted">
                        <i class="fas fa-clock me-1"></i>Redirecting to home page in 3 seconds...
                    </small>
                </div>
            </div>
            <?php endif; ?>
            
            <div class="row">
                <!-- Checkout Form -->
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-shipping-fast me-2"></i>Shipping & Payment Information
                            </h5>
                        </div>
                        <div class="card-body">
                            <form method="POST" novalidate id="checkoutForm">
                                <!-- Customer Information -->
                                <div class="mb-4">
                                    <h6>Customer Information</h6>
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Name</label>
                                            <input type="text" class="form-control" value="<?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?>" readonly>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Email</label>
                                            <input type="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" readonly>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Shipping Address -->
                                <div class="mb-4">
                                    <h6>Shipping Address *</h6>
                                    <textarea class="form-control" name="shipping_address" rows="3" 
                                              placeholder="Enter your complete shipping address" required><?= htmlspecialchars($_POST['shipping_address'] ?? $user['address'] ?? '') ?></textarea>
                                </div>
                                
                                <!-- Billing Address -->
                                <div class="mb-4">
                                    <h6>Billing Address *</h6>
                                    <textarea class="form-control" name="billing_address" rows="3" 
                                              placeholder="Enter your complete billing address" required><?= htmlspecialchars($_POST['billing_address'] ?? $user['address'] ?? '') ?></textarea>
                                </div>
                                
                                <!-- Payment Method -->
                                <div class="mb-4">
                                    <h6>Payment Method *</h6>
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="radio" name="payment_method" id="credit_card" value="Credit Card" required>
                                        <label class="form-check-label" for="credit_card">
                                            <i class="fas fa-credit-card me-2"></i>Credit Card
                                        </label>
                                    </div>
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="radio" name="payment_method" id="paypal" value="PayPal" required>
                                        <label class="form-check-label" for="paypal">
                                            <i class="fab fa-paypal me-2"></i>PayPal
                                        </label>
                                    </div>
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="radio" name="payment_method" id="bank_transfer" value="Bank Transfer" required>
                                        <label class="form-check-label" for="bank_transfer">
                                            <i class="fas fa-university me-2"></i>Bank Transfer
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="payment_method" id="cash_on_delivery" value="Cash on Delivery" required>
                                        <label class="form-check-label" for="cash_on_delivery">
                                            <i class="fas fa-money-bill-wave me-2"></i>Cash on Delivery
                                        </label>
                                    </div>
                                </div>
                                
                                <!-- Order Notes -->
                                <div class="mb-4">
                                    <h6>Order Notes</h6>
                                    <textarea class="form-control" name="notes" rows="3" 
                                              placeholder="Any special instructions or notes for your order"><?= htmlspecialchars($_POST['notes'] ?? '') ?></textarea>
                                </div>
                                
                                <div class="d-grid">
                                    <button type="submit" class="btn btn-primary btn-lg">
                                        <i class="fas fa-lock me-2"></i>Place Order Securely
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                
                <!-- Order Summary -->
                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-shopping-bag me-2"></i>Order Summary
                            </h5>
                        </div>
                        <div class="card-body">
                            <!-- Order Items -->
                            <div class="mb-3">
                                <?php foreach ($cart_items as $item): ?>
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <div>
                                        <h6 class="mb-0"><?= htmlspecialchars($item['name']) ?></h6>
                                        <small class="text-muted">Qty: <?= $item['quantity'] ?></small>
                                    </div>
                                    <span>$<?= number_format($item['subtotal'], 2) ?></span>
                                </div>
                                <?php endforeach; ?>
                            </div>
                            
                            <hr>
                            
                            <!-- Order Totals -->
                            <div class="mb-3">
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Subtotal:</span>
                                    <span>$<?= number_format($cart_total, 2) ?></span>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Shipping:</span>
                                    <span>Free</span>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Tax:</span>
                                    <span>$<?= number_format($cart_total * 0.08, 2) ?></span>
                                </div>
                                <hr>
                                <div class="d-flex justify-content-between">
                                    <strong>Total:</strong>
                                    <strong>$<?= number_format($cart_total * 1.08, 2) ?></strong>
                                </div>
                            </div>
                            
                            <!-- Security Notice -->
                            <div class="alert alert-info">
                                <i class="fas fa-shield-alt me-2"></i>
                                <small>Your payment information is protected with bank-level security.</small>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Return to Cart -->
                    <div class="card mt-3">
                        <div class="card-body">
                            <a href="cart.php" class="btn btn-outline-primary w-100">
                                <i class="fas fa-arrow-left me-2"></i>Return to Cart
                            </a>
                        </div>
                    </div>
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
    
    <?php if ($success): ?>
    <script>
        // Countdown timer for redirect
        let countdown = 3;
        const countdownElement = document.querySelector('.text-muted');
        
        const timer = setInterval(() => {
            countdown--;
            if (countdown > 0) {
                countdownElement.innerHTML = `<i class="fas fa-clock me-1"></i>Redirecting to home page in ${countdown} seconds...`;
            } else {
                countdownElement.innerHTML = `<i class="fas fa-clock me-1"></i>Redirecting now...`;
                clearInterval(timer);
            }
        }, 1000);
        
        // Add immediate redirect button
        const successAlert = document.querySelector('.alert-success');
        const redirectButton = document.createElement('a');
        redirectButton.href = 'index.php';
        redirectButton.className = 'btn btn-success btn-sm ms-2';
        redirectButton.innerHTML = '<i class="fas fa-home me-1"></i>Go Home Now';
        successAlert.appendChild(redirectButton);
        
        // Update cart count badges to show empty cart
        const cartBadges = document.querySelectorAll('.navbar-nav .nav-link[href="cart.php"] .badge');
        cartBadges.forEach(badge => {
            badge.style.display = 'none';
        });
        
        // Update cart count in navigation
        const cartLink = document.querySelector('.navbar-nav .nav-link[href="cart.php"]');
        if (cartLink) {
            const cartCount = cartLink.querySelector('.badge');
            if (cartCount) {
                cartCount.style.display = 'none';
            }
        }
    </script>
    <?php endif; ?>
</body>
</html>
