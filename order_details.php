<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php?redirect=' . urlencode($_SERVER['REQUEST_URI']));
    exit();
}

// Get order ID from URL
$order_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$order_id) {
    header('Location: orders.php');
    exit();
}

// Get user information
$user_id = $_SESSION['user_id'];
$user = getUserById($conn, $user_id);

// Get order details (only for the current user)
$order = getOrderById($conn, $order_id, $user_id);

if (!$order) {
    header('Location: orders.php');
    exit();
}

// Get order items
$order_items = getOrderItems($conn, $order_id);

// Get categories for navigation
$categories = getCategories($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Details - ShopEase</title>
    <meta name="description" content="View detailed information about your order on ShopEase.">
    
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
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="cart.php" title="Shopping Cart">
                            <i class="fas fa-shopping-cart"></i>
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user me-1"></i><?= htmlspecialchars($_SESSION['first_name'] ?? $_SESSION['username']) ?>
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

    <!-- Order Details Section -->
    <section class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h2 class="mb-0">
                            <i class="fas fa-receipt me-2 text-primary"></i>Order Details
                        </h2>
                        <a href="orders.php" class="btn btn-outline-primary">
                            <i class="fas fa-arrow-left me-2"></i>Back to Orders
                        </a>
                    </div>
                    
                    <!-- Order Summary Card -->
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-primary text-white">
                            <div class="row align-items-center">
                                <div class="col-md-6">
                                    <h5 class="mb-0">
                                        <i class="fas fa-shopping-bag me-2"></i>
                                        Order #<?= htmlspecialchars($order['order_number']) ?>
                                    </h5>
                                </div>
                                <div class="col-md-3 text-center">
                                    <span class="badge bg-<?= getStatusColor($order['status']) ?> fs-6">
                                        <?= ucfirst(htmlspecialchars($order['status'])) ?>
                                    </span>
                                </div>
                                <div class="col-md-3 text-end">
                                    <strong class="fs-5">
                                        $<?= number_format($order['total_amount'], 2) ?>
                                    </strong>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h6 class="text-muted mb-2">Order Information</h6>
                                    <p class="mb-1"><strong>Order Date:</strong> <?= date('F j, Y \a\t g:i A', strtotime($order['created_at'])) ?></p>
                                    <p class="mb-1"><strong>Payment Method:</strong> <?= htmlspecialchars($order['payment_method']) ?></p>
                                    <p class="mb-1"><strong>Total Items:</strong> <?= count($order_items) ?> items</p>
                                </div>
                                <div class="col-md-6">
                                    <h6 class="text-muted mb-2">Shipping Information</h6>
                                    <p class="mb-1"><strong>Shipping Address:</strong></p>
                                    <p class="mb-1"><?= nl2br(htmlspecialchars($order['shipping_address'])) ?></p>
                                    <?php if ($order['billing_address']): ?>
                                    <p class="mb-1"><strong>Billing Address:</strong></p>
                                    <p class="mb-1"><?= nl2br(htmlspecialchars($order['billing_address'])) ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <?php if ($order['notes']): ?>
                            <div class="row mt-3">
                                <div class="col-12">
                                    <h6 class="text-muted mb-2">Order Notes</h6>
                                    <p class="mb-0"><?= nl2br(htmlspecialchars($order['notes'])) ?></p>
                                </div>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <!-- Order Items -->
                    <div class="card shadow-sm">
                        <div class="card-header bg-light">
                            <h5 class="mb-0">
                                <i class="fas fa-box me-2"></i>Ordered Items
                            </h5>
                        </div>
                        <div class="card-body p-0">
                            <?php if (empty($order_items)): ?>
                                <div class="text-center py-4">
                                    <p class="text-muted mb-0">No items found for this order.</p>
                                </div>
                            <?php else: ?>
                                <div class="table-responsive">
                                    <table class="table table-hover mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th class="border-0">Product</th>
                                                <th class="border-0 text-center">Quantity</th>
                                                <th class="border-0 text-center">Price</th>
                                                <th class="border-0 text-end">Subtotal</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($order_items as $item): ?>
                                                <tr>
                                                    <td class="border-0">
                                                        <div class="d-flex align-items-center">
                                                            <div class="flex-shrink-0 me-3">
                                                                <?php
                                                                // Resolve product image using the shared resolver
                                                                $image_path = getProductImagePath([
                                                                    'name' => $item['product_name']
                                                                ]);
                                                                ?>
                                                                <img src="<?= $image_path ?>" 
                                                                     alt="<?= htmlspecialchars($item['product_name']) ?>" 
                                                                     class="rounded" 
                                                                     style="width: 60px; height: 60px; object-fit: cover;">
                                                            </div>
                                                            <div class="flex-grow-1">
                                                                <h6 class="mb-1"><?= htmlspecialchars($item['product_name']) ?></h6>
                                                                <small class="text-muted">Product ID: <?= $item['product_id'] ?></small>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="border-0 text-center">
                                                        <span class="badge bg-secondary fs-6"><?= $item['quantity'] ?></span>
                                                    </td>
                                                    <td class="border-0 text-center">
                                                        <strong>$<?= number_format($item['price'], 2) ?></strong>
                                                    </td>
                                                    <td class="border-0 text-end">
                                                        <strong class="text-primary">$<?= number_format($item['price'] * $item['quantity'], 2) ?></strong>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                        <tfoot class="table-light">
                                            <tr>
                                                <td colspan="3" class="text-end"><strong>Total:</strong></td>
                                                <td class="text-end">
                                                    <strong class="text-primary fs-5">$<?= number_format($order['total_amount'], 2) ?></strong>
                                                </td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <!-- Action Buttons -->
                    <div class="text-center mt-4">
                        <a href="orders.php" class="btn btn-outline-secondary me-2">
                            <i class="fas fa-arrow-left me-2"></i>Back to Orders
                        </a>
                        <a href="index.php" class="btn btn-primary">
                            <i class="fas fa-shopping-cart me-2"></i>Continue Shopping
                        </a>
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
</body>
</html>

<?php
// Helper function to get status color
function getStatusColor($status) {
    switch (strtolower($status)) {
        case 'pending':
            return 'warning';
        case 'processing':
            return 'info';
        case 'shipped':
            return 'primary';
        case 'delivered':
            return 'success';
        case 'cancelled':
            return 'danger';
        default:
            return 'secondary';
    }
}
?>
