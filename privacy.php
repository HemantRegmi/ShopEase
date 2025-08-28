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
    <title>Privacy Policy - ShopEase</title>
    <meta name="description" content="Learn about how ShopEase protects your privacy and handles your personal information.">
    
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

    <!-- Privacy Policy Section -->
    <section class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="text-center mb-5">
                        <h1 class="display-4 fw-bold text-primary mb-3">
                            <i class="fas fa-shield-alt me-3"></i>Privacy Policy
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
                                <h3 class="text-primary">1. Introduction</h3>
                                <p>
                                    At ShopEase ("we," "our," or "us"), we are committed to protecting your privacy and ensuring 
                                    the security of your personal information. This Privacy Policy explains how we collect, use, 
                                    disclose, and safeguard your information when you visit our website and use our services.
                                </p>
                                <p>
                                    By using our website, you consent to the data practices described in this policy. If you do 
                                    not agree with our policies and practices, please do not use our website.
                                </p>
                            </div>

                            <div class="mb-4">
                                <h3 class="text-primary">2. Information We Collect</h3>
                                <h5>Personal Information</h5>
                                <p>We may collect the following personal information:</p>
                                <ul>
                                    <li>Name and contact information (email address, phone number)</li>
                                    <li>Billing and shipping addresses</li>
                                    <li>Payment information (processed securely through our payment partners)</li>
                                    <li>Account credentials and preferences</li>
                                    <li>Order history and purchase behavior</li>
                                </ul>

                                <h5>Automatically Collected Information</h5>
                                <p>When you visit our website, we automatically collect:</p>
                                <ul>
                                    <li>IP address and device information</li>
                                    <li>Browser type and version</li>
                                    <li>Operating system</li>
                                    <li>Pages visited and time spent on each page</li>
                                    <li>Referring website information</li>
                                    <li>Cookies and similar tracking technologies</li>
                                </ul>
                            </div>

                            <div class="mb-4">
                                <h3 class="text-primary">3. How We Use Your Information</h3>
                                <p>We use the collected information for the following purposes:</p>
                                <ul>
                                    <li><strong>Order Processing:</strong> To process and fulfill your orders</li>
                                    <li><strong>Customer Service:</strong> To provide support and respond to inquiries</li>
                                    <li><strong>Account Management:</strong> To manage your account and preferences</li>
                                    <li><strong>Communication:</strong> To send order confirmations, updates, and marketing materials (with your consent)</li>
                                    <li><strong>Website Improvement:</strong> To analyze usage patterns and improve our website</li>
                                    <li><strong>Security:</strong> To protect against fraud and unauthorized access</li>
                                    <li><strong>Legal Compliance:</strong> To comply with applicable laws and regulations</li>
                                </ul>
                            </div>

                            <div class="mb-4">
                                <h3 class="text-primary">4. Information Sharing and Disclosure</h3>
                                <p>We do not sell, trade, or rent your personal information to third parties. We may share your information in the following circumstances:</p>
                                <ul>
                                    <li><strong>Service Providers:</strong> With trusted third-party service providers who assist us in operating our website and providing services</li>
                                    <li><strong>Payment Processors:</strong> With payment processors to complete transactions</li>
                                    <li><strong>Legal Requirements:</strong> When required by law or to protect our rights and safety</li>
                                    <li><strong>Business Transfers:</strong> In connection with a merger, acquisition, or sale of assets</li>
                                    <li><strong>Consent:</strong> With your explicit consent for specific purposes</li>
                                </ul>
                            </div>

                            <div class="mb-4">
                                <h3 class="text-primary">5. Data Security</h3>
                                <p>We implement appropriate technical and organizational measures to protect your personal information:</p>
                                <ul>
                                    <li>SSL encryption for data transmission</li>
                                    <li>Secure servers and databases</li>
                                    <li>Regular security assessments and updates</li>
                                    <li>Access controls and authentication</li>
                                    <li>Employee training on data protection</li>
                                </ul>
                                <p>
                                    However, no method of transmission over the internet or electronic storage is 100% secure. 
                                    While we strive to protect your information, we cannot guarantee absolute security.
                                </p>
                            </div>

                            <div class="mb-4">
                                <h3 class="text-primary">6. Cookies and Tracking Technologies</h3>
                                <p>We use cookies and similar technologies to:</p>
                                <ul>
                                    <li>Remember your preferences and settings</li>
                                    <li>Analyze website traffic and usage patterns</li>
                                    <li>Provide personalized content and advertisements</li>
                                    <li>Improve website functionality and user experience</li>
                                </ul>
                                <p>
                                    You can control cookie settings through your browser preferences. However, disabling cookies 
                                    may affect the functionality of our website.
                                </p>
                            </div>

                            <div class="mb-4">
                                <h3 class="text-primary">7. Your Rights and Choices</h3>
                                <p>You have the following rights regarding your personal information:</p>
                                <ul>
                                    <li><strong>Access:</strong> Request access to your personal information</li>
                                    <li><strong>Correction:</strong> Request correction of inaccurate information</li>
                                    <li><strong>Deletion:</strong> Request deletion of your personal information</li>
                                    <li><strong>Portability:</strong> Request a copy of your data in a portable format</li>
                                    <li><strong>Opt-out:</strong> Unsubscribe from marketing communications</li>
                                    <li><strong>Restriction:</strong> Request restriction of processing</li>
                                </ul>
                                <p>To exercise these rights, please contact us using the information provided below.</p>
                            </div>

                            <div class="mb-4">
                                <h3 class="text-primary">8. Data Retention</h3>
                                <p>
                                    We retain your personal information for as long as necessary to fulfill the purposes outlined 
                                    in this policy, unless a longer retention period is required or permitted by law. 
                                    We will delete or anonymize your information when it is no longer needed.
                                </p>
                            </div>

                            <div class="mb-4">
                                <h3 class="text-primary">9. Children's Privacy</h3>
                                <p>
                                    Our website is not intended for children under the age of 13. We do not knowingly collect 
                                    personal information from children under 13. If you are a parent or guardian and believe 
                                    your child has provided us with personal information, please contact us immediately.
                                </p>
                            </div>

                            <div class="mb-4">
                                <h3 class="text-primary">10. International Data Transfers</h3>
                                <p>
                                    Your information may be transferred to and processed in countries other than your own. 
                                    We ensure that such transfers comply with applicable data protection laws and implement 
                                    appropriate safeguards to protect your information.
                                </p>
                            </div>

                            <div class="mb-4">
                                <h3 class="text-primary">11. Changes to This Policy</h3>
                                <p>
                                    We may update this Privacy Policy from time to time. We will notify you of any changes by 
                                    posting the new policy on this page and updating the "Last updated" date. We encourage 
                                    you to review this policy periodically.
                                </p>
                            </div>

                            <div class="mb-4">
                                <h3 class="text-primary">12. Contact Us</h3>
                                <p>If you have any questions about this Privacy Policy or our data practices, please contact us:</p>
                                <div class="row">
                                    <div class="col-md-6">
                                        <p><strong>Email:</strong><br>privacy@shopease.com</p>
                                    </div>
                                    <div class="col-md-6">
                                        <p><strong>Phone:</strong><br>+977 9866717332</p>
                                    </div>
                                </div>
                                <p><strong>Address:</strong><br>Hattiban, Lalitpur<br>Nepal</p>
                            </div>

                            <div class="alert alert-info">
                                <h5><i class="fas fa-info-circle me-2"></i>Your Privacy Matters</h5>
                                <p class="mb-0">
                                    We are committed to protecting your privacy and being transparent about how we handle your information. 
                                    If you have any concerns or questions, please don't hesitate to reach out to us.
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
