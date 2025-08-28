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
    <title>About Us - ShopEase</title>
    <meta name="description" content="Learn more about ShopEase - your trusted online shopping destination for quality products at great prices.">
    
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

    <!-- About Us Section -->
    <section class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="text-center mb-5">
                        <h1 class="display-4 fw-bold text-primary mb-3">
                            <i class="fas fa-info-circle me-3"></i>About ShopEase
                        </h1>
                        <p class="lead text-muted">Your trusted online shopping destination for quality products at great prices.</p>
                    </div>
                </div>
            </div>

            <!-- Company Story -->
            <div class="row mb-5">
                <div class="col-lg-6">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body p-4">
                            <h3 class="card-title text-primary mb-3">
                                <i class="fas fa-history me-2"></i>Our Story
                            </h3>
                            <p class="card-text">
                                Founded in 2025, ShopEase was born from a simple vision: to make online shopping effortless, 
                                enjoyable, and accessible to everyone. We started as a small team of passionate individuals 
                                who believed that e-commerce should be about more than just transactions—it should be about 
                                creating meaningful connections with our customers.
                            </p>
                            <p class="card-text">
                                Today, we've grown into a trusted platform serving thousands of customers worldwide, 
                                offering a carefully curated selection of products across multiple categories. Our commitment 
                                to quality, customer service, and innovation remains at the heart of everything we do.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body p-4">
                            <h3 class="card-title text-primary mb-3">
                                <i class="fas fa-bullseye me-2"></i>Our Mission
                            </h3>
                            <p class="card-text">
                                At ShopEase, our mission is to provide an exceptional online shopping experience that 
                                combines convenience, quality, and value. We strive to:
                            </p>
                            <ul class="list-unstyled">
                                <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Offer high-quality products at competitive prices</li>
                                <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Provide exceptional customer service and support</li>
                                <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Create a seamless and secure shopping experience</li>
                                <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Build lasting relationships with our customers</li>
                                <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Continuously innovate and improve our platform</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Values -->
            <div class="row mb-5">
                <div class="col-12">
                    <h2 class="text-center mb-4">Our Core Values</h2>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="text-center">
                        <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                            <i class="fas fa-handshake fa-2x"></i>
                        </div>
                        <h4>Trust</h4>
                        <p class="text-muted">We build trust through transparency, honesty, and reliable service in every interaction.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="text-center">
                        <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                            <i class="fas fa-star fa-2x"></i>
                        </div>
                        <h4>Quality</h4>
                        <p class="text-muted">We are committed to offering only the highest quality products that meet our customers' expectations.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="text-center">
                        <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                            <i class="fas fa-users fa-2x"></i>
                        </div>
                        <h4>Customer First</h4>
                        <p class="text-muted">Our customers are at the center of everything we do, and their satisfaction is our top priority.</p>
                    </div>
                </div>
            </div>

            <!-- Team -->
            <div class="row mb-5">
                <div class="col-12">
                    <h2 class="text-center mb-4">Meet Our Team</h2>
                    <p class="text-center text-muted mb-5">The passionate individuals behind ShopEase</p>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="card text-center shadow-sm">
                        <div class="card-body">
                            <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 100px; height: 100px;">
                                <i class="fas fa-user fa-3x text-primary"></i>
                            </div>
                            <h5 class="card-title">Hemant Regmi</h5>
                            <p class="card-text text-muted">Founder & CEO</p>
                            <p class="card-text small">Visionary leader with 10+ years of e-commerce experience.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="card text-center shadow-sm">
                        <div class="card-body">
                            <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 100px; height: 100px;">
                                <i class="fas fa-user fa-3x text-primary"></i>
                            </div>
                            <h5 class="card-title">Ram Bahadur Khatri</h5>
                            <p class="card-text text-muted">Head of Operations</p>
                            <p class="card-text small">Ensuring smooth operations and exceptional customer service.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="card text-center shadow-sm">
                        <div class="card-body">
                            <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 100px; height: 100px;">
                                <i class="fas fa-user fa-3x text-primary"></i>
                            </div>
                            <h5 class="card-title">Sita Kumari Thapa</h5>
                            <p class="card-text text-muted">Lead Developer</p>
                            <p class="card-text small">Building innovative solutions for seamless shopping experiences.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="card text-center shadow-sm">
                        <div class="card-body">
                            <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 100px; height: 100px;">
                                <i class="fas fa-user fa-3x text-primary"></i>
                            </div>
                            <h5 class="card-title">Hari Ram Shrestha</h5>
                            <p class="card-text text-muted">Customer Success</p>
                            <p class="card-text small">Dedicated to ensuring every customer has an amazing experience.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stats -->
            <div class="row mb-5">
                <div class="col-12">
                    <div class="bg-primary text-white rounded p-4">
                        <div class="row text-center">
                            <div class="col-md-3 mb-3">
                                <h3 class="fw-bold">10,000+</h3>
                                <p class="mb-0">Happy Customers</p>
                            </div>
                            <div class="col-md-3 mb-3">
                                <h3 class="fw-bold">500+</h3>
                                <p class="mb-0">Products</p>
                            </div>
                            <div class="col-md-3 mb-3">
                                <h3 class="fw-bold">24/7</h3>
                                <p class="mb-0">Customer Support</p>
                            </div>
                            <div class="col-md-3 mb-3">
                                <h3 class="fw-bold">99%</h3>
                                <p class="mb-0">Satisfaction Rate</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Call to Action -->
            <div class="row">
                <div class="col-12 text-center">
                    <div class="card shadow-sm">
                        <div class="card-body p-5">
                            <h3 class="mb-3">Ready to Start Shopping?</h3>
                            <p class="text-muted mb-4">Join thousands of satisfied customers and discover amazing products at great prices.</p>
                            <a href="products.php" class="btn btn-primary btn-lg me-3">
                                <i class="fas fa-shopping-cart me-2"></i>Shop Now
                            </a>
                            <a href="contact.php" class="btn btn-outline-primary btn-lg">
                                <i class="fas fa-envelope me-2"></i>Contact Us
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
</body>
</html>
