<?php
session_start();
include 'config/database.php';
include 'includes/functions.php';

// Get all categories for navigation
$categories = getCategories($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - ShopEasy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-shopping-bag"></i> ShopEasy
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
                        <a class="nav-link dropdown-toggle" href="#" id="categoriesDropdown" role="button" data-bs-toggle="dropdown">
                            Categories
                        </a>
                        <ul class="dropdown-menu">
                            <?php foreach($categories as $cat): ?>
                            <li><a class="dropdown-item" href="category.php?id=<?php echo $cat['id']; ?>"><?php echo $cat['name']; ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </li>
                </ul>
                <form class="d-flex me-3" action="search.php" method="GET">
                    <input class="form-control me-2" type="search" name="q" placeholder="Search products..." aria-label="Search">
                    <button class="btn btn-outline-light" type="submit"><i class="fas fa-search"></i></button>
                </form>
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="cart.php">
                            <i class="fas fa-shopping-cart"></i> Cart 
                            <?php if(isset($_SESSION['cart']) && count($_SESSION['cart']) > 0): ?>
                                <span class="badge bg-danger"><?php echo count($_SESSION['cart']); ?></span>
                            <?php endif; ?>
                        </a>
                    </li>
                    <?php if(isset($_SESSION['user_id'])): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user"></i> Account
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="profile.php">My Profile</a></li>
                            <li><a class="dropdown-item" href="orders.php">My Orders</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                        </ul>
                    </li>
                    <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="login.php"><i class="fas fa-sign-in-alt"></i> Login</a>
                    </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="bg-light py-3">
        <div class="container">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">About Us</li>
            </ol>
        </div>
    </nav>

    <!-- About Content -->
    <div class="container mt-4">
        <div class="row">
            <div class="col-12">
                <h1 class="mb-4">About ShopEasy</h1>
                
                <div class="row mb-5">
                    <div class="col-md-6">
                        <h3>Our Story</h3>
                        <p>
                            Founded in 2023, ShopEasy began with a simple mission: to make online shopping easy, 
                            convenient, and enjoyable for everyone. What started as a small team with big dreams 
                            has grown into a trusted platform serving thousands of customers worldwide.
                        </p>
                        <p>
                            We believe that shopping should be more than just a transaction—it should be an experience. 
                            That's why we've carefully curated our product selection and designed our platform to 
                            provide you with the best possible shopping experience.
                        </p>
                    </div>
                    <div class="col-md-6">
                        <h3>Our Mission</h3>
                        <p>
                            Our mission is to empower people to shop smarter by offering:
                        </p>
                        <ul>
                            <li>High-quality products at competitive prices</li>
                            <li>Fast and reliable shipping</li>
                            <li>Exceptional customer service</li>
                            <li>A seamless and secure shopping experience</li>
                            <li>Regular promotions and discounts</li>
                        </ul>
                    </div>
                </div>
                
                <div class="row mb-5">
                    <div class="col-12">
                        <h3>Why Choose ShopEasy?</h3>
                        <div class="row">
                            <div class="col-md-4 mb-4">
                                <div class="card h-100">
                                    <div class="card-body text-center">
                                        <i class="fas fa-shipping-fast fa-3x text-primary mb-3"></i>
                                        <h5 class="card-title">Fast Shipping</h5>
                                        <p class="card-text">Get your products delivered quickly with our express shipping options.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 mb-4">
                                <div class="card h-100">
                                    <div class="card-body text-center">
                                        <i class="fas fa-lock fa-3x text-primary mb-3"></i>
                                        <h5 class="card-title">Secure Payments</h5>
                                        <p class="card-text">Shop with confidence using our secure payment gateways.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 mb-4">
                                <div class="card h-100">
                                    <div class="card-body text-center">
                                        <i class="fas fa-headset fa-3x text-primary mb-3"></i>
                                        <h5 class="card-title">24/7 Support</h5>
                                        <p class="card-text">Our customer service team is always ready to assist you.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-12">
                        <h3>Contact Us</h3>
                        <p>
                            Have questions or feedback? We'd love to hear from you!
                        </p>
                        <div class="row">
                            <div class="col-md-4">
                                <p><i class="fas fa-envelope"></i> support@shopeasy.com</p>
                            </div>
                            <div class="col-md-4">
                                <p><i class="fas fa-phone"></i> +1 (555) 123-4567</p>
                            </div>
                            <div class="col-md-4">
                                <p><i class="fas fa-map-marker-alt"></i> 123 Shopping Street, City</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white py-5 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h5><i class="fas fa-shopping-bag"></i> ShopEasy</h5>
                    <p>Your one-stop destination for all your shopping needs. Quality products at competitive prices.</p>
                </div>
                <div class="col-md-4">
                    <h5>Quick Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="index.php" class="text-white">Home</a></li>
                        <li><a href="products.php" class="text-white">All Products</a></li>
                        <li><a href="about.php" class="text-white">About Us</a></li>
                        <li><a href="contact.php" class="text-white">Contact</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h5>Contact Info</h5>
                    <ul class="list-unstyled">
                        <li><i class="fas fa-envelope"></i> support@shopeasy.com</li>
                        <li><i class="fas fa-phone"></i> 908927829</li>
                        <li><i class="fas fa-map-marker-alt"></i> Oliha, Balasore, Odisha, 756182</li>
                    </ul>
                </div>
            </div>
            <hr>
            <div class="text-center">
                <p>&copy; 2025 ShopEasy. All rights reserved. | <a href="admin/login.php" class="text-white">Admin Panel</a></p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>