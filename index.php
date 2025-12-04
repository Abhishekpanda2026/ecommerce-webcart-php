<?php
session_start();
include 'config/database.php';
include 'includes/functions.php';

// Get categories for navigation
$categories = getCategories($conn);

// Get active slider images
$sliderImages = getActiveSliderImages($conn);

// Get top deals and new arrivals
$topDeals = getTopDeals($conn, 8);
$newArrivals = getNewArrivals($conn, 8);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ShopEasy - Online Store</title>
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
                        <a class="nav-link active" href="index.php">Home</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="categoriesDropdown" role="button" data-bs-toggle="dropdown">
                            Categories
                        </a>
                        <ul class="dropdown-menu">
                            <?php foreach($categories as $category): ?>
                            <li><a class="dropdown-item" href="category.php?id=<?php echo $category['id']; ?>"><?php echo $category['name']; ?></a></li>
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

    <!-- Hero Section with Improved Slider -->
    <section class="hero-section position-relative">
        <div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel">
            <div class="carousel-indicators">
                <?php foreach($sliderImages as $index => $slide): ?>
                    <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="<?php echo $index; ?>" class="<?php echo $index === 0 ? 'active' : ''; ?>" aria-current="<?php echo $index === 0 ? 'true' : 'false'; ?>" aria-label="Slide <?php echo $index + 1; ?>"></button>
                <?php endforeach; ?>
            </div>
            <div class="carousel-inner">
                <?php foreach($sliderImages as $index => $slide): ?>
                    <div class="carousel-item <?php echo $index === 0 ? 'active' : ''; ?>" data-bs-interval="5000">
                        <div class="hero-overlay"></div>
                        <img src="<?php echo $slide['image_path']; ?>" class="d-block w-100 hero-image" alt="<?php echo $slide['title']; ?>">
                        <div class="carousel-caption d-none d-md-block">
                            <div class="hero-content">
                                <h2 class="display-4 fw-bold mb-3"><?php echo $slide['title']; ?></h2>
                                <p class="lead mb-4"><?php echo $slide['description']; ?></p>
                                <?php if (!empty($slide['link'])): ?>
                                    <a href="<?php echo $slide['link']; ?>" class="btn btn-light btn-lg px-4 py-2">Shop Now</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </section>

    <!-- Featured Categories -->
    <div class="container mb-5">
        <h2 class="text-center mb-4">Shop by Category</h2>
        <div class="row">
            <?php 
            $featured_categories = array_slice($categories, 0, 4);
            foreach($featured_categories as $category): ?>
            <div class="col-md-3 col-sm-6 mb-4">
                <div class="card category-card text-center h-100">
                    <div class="card-body d-flex flex-column">
                        <i class="fas fa-tags fa-3x mb-3 text-primary"></i>
                        <h5 class="card-title"><?php echo $category['name']; ?></h5>
                        <p class="card-text flex-grow-1"><?php echo substr($category['description'], 0, 60) . (strlen($category['description']) > 60 ? '...' : ''); ?></p>
                        <a href="category.php?id=<?php echo $category['id']; ?>" class="btn btn-outline-primary mt-auto">View Products</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Top Deals Section -->
    <div class="container mb-5">
        <h2 class="text-center mb-4">Top Deals</h2>
        <div class="row">
            <?php if (!empty($topDeals)): ?>
                <?php foreach($topDeals as $product): ?>
                <div class="col-md-3 col-sm-6 mb-4">
                    <div class="card product-card h-100">
                        <img src="assets/images/products/<?php echo !empty($product['image']) ? htmlspecialchars($product['image']) : 'placeholder.jpg'; ?>" 
                             class="card-img-top product-image" 
                             alt="<?php echo htmlspecialchars($product['name']); ?>">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?php echo htmlspecialchars($product['name']); ?></h5>
                            <p class="card-text flex-grow-1"><?php echo substr(htmlspecialchars($product['description']), 0, 60) . (strlen($product['description']) > 60 ? '...' : ''); ?></p>
                            <div class="mt-auto">
                                <p class="product-price mb-2"><?php echo formatCurrency($product['price']); ?></p>
                                <a href="product.php?id=<?php echo $product['id']; ?>" class="btn btn-primary w-100">View Product</a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12">
                    <p class="text-center">No deals available at the moment.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- New Arrivals Section -->
    <div class="container mb-5">
        <h2 class="text-center mb-4">New Arrivals</h2>
        <div class="row">
            <?php if (!empty($newArrivals)): ?>
                <?php foreach($newArrivals as $product): ?>
                <div class="col-md-3 col-sm-6 mb-4">
                    <div class="card product-card h-100">
                        <img src="assets/images/products/<?php echo !empty($product['image']) ? htmlspecialchars($product['image']) : 'placeholder.jpg'; ?>" 
                             class="card-img-top product-image" 
                             alt="<?php echo htmlspecialchars($product['name']); ?>">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?php echo htmlspecialchars($product['name']); ?></h5>
                            <p class="card-text flex-grow-1"><?php echo substr(htmlspecialchars($product['description']), 0, 60) . (strlen($product['description']) > 60 ? '...' : ''); ?></p>
                            <div class="mt-auto">
                                <p class="product-price mb-2"><?php echo formatCurrency($product['price']); ?></p>
                                <a href="product.php?id=<?php echo $product['id']; ?>" class="btn btn-primary w-100">View Product</a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12">
                    <p class="text-center">No new arrivals available at the moment.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white py-5">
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