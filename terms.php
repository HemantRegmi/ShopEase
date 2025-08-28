<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

// Get categories for navigation
$categories = getCategories($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Terms of Service - ShopEase</title>
    <meta name="description" content="Read the terms and conditions for using ShopEase's online shopping platform.">
    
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
                    <?php if (isset($_SESSION['user_id'])): ?>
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

    <!-- Terms of Service Section -->
    <section class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="text-center mb-5">
                        <h1 class="display-4 fw-bold text-primary mb-3">
                            <i class="fas fa-file-contract me-3"></i>Terms of Service
                        </h1>
                        <p class="lead text-muted">Last updated: August 25, 2024</p>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <div class="card shadow-sm">
                        <div class="card-body p-4">
                            <div class="mb-4">
                                <h3 class="text-primary">1. Acceptance of Terms</h3>
                                <p>
                                    By accessing and using the ShopEase website ("Service"), you accept and agree to be bound by the 
                                    terms and provision of this agreement. If you do not agree to abide by the above, please do not 
                                    use this service.
                                </p>
                            </div>

                            <div class="mb-4">
                                <h3 class="text-primary">2. Description of Service</h3>
                                <p>
                                    ShopEase provides an online e-commerce platform that allows users to browse, purchase, and 
                                    manage orders for various products. Our service includes:
                                </p>
                                <ul>
                                    <li>Product browsing and search functionality</li>
                                    <li>Online shopping cart and checkout process</li>
                                    <li>User account management</li>
                                    <li>Order tracking and history</li>
                                    <li>Customer support services</li>
                                </ul>
                            </div>

                            <div class="mb-4">
                                <h3 class="text-primary">3. User Accounts</h3>
                                <p>When you create an account with us, you must provide accurate and complete information. You are responsible for:</p>
                                <ul>
                                    <li>Maintaining the security of your account and password</li>
                                    <li>All activities that occur under your account</li>
                                    <li>Notifying us immediately of any unauthorized use</li>
                                    <li>Ensuring your account information is up to date</li>
                                </ul>
                                <p>We reserve the right to terminate accounts that violate these terms or are inactive for extended periods.</p>
                            </div>

                            <div class="mb-4">
                                <h3 class="text-primary">4. Product Information and Pricing</h3>
                                <p>We strive to provide accurate product information, but we do not warrant that:</p>
                                <ul>
                                    <li>Product descriptions are accurate, complete, or current</li>
                                    <li>Prices are error-free</li>
                                    <li>Products will meet your expectations</li>
                                </ul>
                                <p>
                                    We reserve the right to modify prices, discontinue products, or limit quantities at any time. 
                                    Prices are subject to change without notice.
                                </p>
                            </div>

                            <div class="mb-4">
                                <h3 class="text-primary">5. Ordering and Payment</h3>
                                <p>By placing an order, you:</p>
                                <ul>
                                    <li>Confirm that all information provided is accurate</li>
                                    <li>Agree to pay the specified price for the products</li>
                                    <li>Authorize us to process your payment</li>
                                    <li>Acknowledge that orders are subject to acceptance and availability</li>
                                </ul>
                                <p>
                                    We accept various payment methods as indicated during checkout. All payments are processed 
                                    securely through our payment partners.
                                </p>
                            </div>

                            <div class="mb-4">
                                <h3 class="text-primary">6. Shipping and Delivery</h3>
                                <p>Shipping terms include:</p>
                                <ul>
                                    <li>Delivery times are estimates and may vary</li>
                                    <li>Risk of loss transfers to you upon delivery</li>
                                    <li>You are responsible for providing accurate shipping information</li>
                                    <li>Additional charges may apply for international shipping</li>
                                </ul>
                                <p>
                                    We are not liable for delays beyond our control, including weather, customs, or carrier issues.
                                </p>
                            </div>

                            <div class="mb-4">
                                <h3 class="text-primary">7. Returns and Refunds</h3>
                                <p>Our return policy includes:</p>
                                <ul>
                                    <li>30-day return window for most items</li>
                                    <li>Products must be in original condition with packaging</li>
                                    <li>Return shipping costs may apply</li>
                                    <li>Refunds are processed within 5-10 business days</li>
                                    <li>Some items may be non-returnable</li>
                                </ul>
                                <p>Contact our customer service team to initiate a return.</p>
                            </div>

                            <div class="mb-4">
                                <h3 class="text-primary">8. Prohibited Uses</h3>
                                <p>You agree not to use the Service to:</p>
                                <ul>
                                    <li>Violate any applicable laws or regulations</li>
                                    <li>Infringe on intellectual property rights</li>
                                    <li>Transmit harmful, offensive, or inappropriate content</li>
                                    <li>Attempt to gain unauthorized access to our systems</li>
                                    <li>Interfere with the proper functioning of the Service</li>
                                    <li>Use automated systems to access the Service</li>
                                </ul>
                            </div>

                            <div class="mb-4">
                                <h3 class="text-primary">9. Intellectual Property</h3>
                                <p>
                                    The Service and its original content, features, and functionality are owned by ShopEase and 
                                    are protected by international copyright, trademark, patent, trade secret, and other 
                                    intellectual property laws.
                                </p>
                                <p>
                                    You may not reproduce, distribute, modify, or create derivative works without our express 
                                    written consent.
                                </p>
                            </div>

                            <div class="mb-4">
                                <h3 class="text-primary">10. Privacy and Data Protection</h3>
                                <p>
                                    Your privacy is important to us. Please review our Privacy Policy, which also governs your 
                                    use of the Service, to understand our practices regarding the collection and use of your 
                                    personal information.
                                </p>
                            </div>

                            <div class="mb-4">
                                <h3 class="text-primary">11. Disclaimers and Limitations</h3>
                                <p><strong>Service Availability:</strong></p>
                                <ul>
                                    <li>The Service is provided "as is" without warranties of any kind</li>
                                    <li>We do not guarantee uninterrupted or error-free service</li>
                                    <li>We may modify or discontinue the Service at any time</li>
                                </ul>
                                <p><strong>Limitation of Liability:</strong></p>
                                <ul>
                                    <li>We are not liable for indirect, incidental, or consequential damages</li>
                                    <li>Our total liability is limited to the amount you paid for the specific product</li>
                                    <li>Some jurisdictions do not allow liability limitations</li>
                                </ul>
                            </div>

                            <div class="mb-4">
                                <h3 class="text-primary">12. Indemnification</h3>
                                <p>
                                    You agree to indemnify and hold harmless ShopEase, its officers, directors, employees, and 
                                    agents from any claims, damages, or expenses arising from your use of the Service or 
                                    violation of these terms.
                                </p>
                            </div>

                            <div class="mb-4">
                                <h3 class="text-primary">13. Governing Law</h3>
                                <p>
                                    These terms are governed by and construed in accordance with the laws of the United States. 
                                    Any disputes arising from these terms or your use of the Service will be resolved in the 
                                    courts of New York, NY.
                                </p>
                            </div>

                            <div class="mb-4">
                                <h3 class="text-primary">14. Changes to Terms</h3>
                                <p>
                                    We reserve the right to modify these terms at any time. Changes will be effective immediately 
                                    upon posting. Your continued use of the Service after changes constitutes acceptance of the 
                                    new terms.
                                </p>
                            </div>

                            <div class="mb-4">
                                <h3 class="text-primary">15. Severability</h3>
                                <p>
                                    If any provision of these terms is found to be unenforceable or invalid, that provision will 
                                    be limited or eliminated to the minimum extent necessary, and the remaining provisions will 
                                    remain in full force and effect.
                                </p>
                            </div>

                            <div class="mb-4">
                                <h3 class="text-primary">16. Contact Information</h3>
                                <p>If you have questions about these Terms of Service, please contact us:</p>
                                <div class="row">
                                    <div class="col-md-6">
                                        <p><strong>Email:</strong><br>legal@shopease.com</p>
                                    </div>
                                    <div class="col-md-6">
                                        <p><strong>Phone:</strong><br>+977 9866717332</p>
                                    </div>
                                </div>
                                <p><strong>Address:</strong><br>Hattiban, Lalitpur<br>Nepal</p>
                            </div>

                            <div class="alert alert-warning">
                                <h5><i class="fas fa-exclamation-triangle me-2"></i>Important Notice</h5>
                                <p class="mb-0">
                                    By using our website, you acknowledge that you have read, understood, and agree to be bound 
                                    by these Terms of Service. If you do not agree to these terms, please do not use our Service.
                                </p>
                            </div>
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
</body>
</html>
