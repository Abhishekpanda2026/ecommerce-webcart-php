<?php
// Function to get all categories
function getCategories($conn) {
    $sql = "SELECT * FROM categories ORDER BY name ASC";
    $result = $conn->query($sql);
    $categories = array();
    
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $categories[] = $row;
        }
    }
    
    return $categories;
}

// Function to get products by category
function getProductsByCategory($conn, $category_id) {
    $sql = "SELECT * FROM products WHERE category_id = ? AND status = 1 ORDER BY created_at DESC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $category_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $products = array();
    
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
    }
    
    return $products;
}

// Function to get all products
function getAllProducts($conn) {
    $sql = "SELECT * FROM products WHERE status = 1 ORDER BY created_at DESC";
    $result = $conn->query($sql);
    $products = array();
    
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
    }
    
    return $products;
}

// Function to get a single product by ID
function getProductById($conn, $product_id) {
    $sql = "SELECT p.*, c.name as category_name FROM products p JOIN categories c ON p.category_id = c.id WHERE p.id = ? AND p.status = 1";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        return $result->fetch_assoc();
    }
    
    return null;
}

// Function to search products
function searchProducts($conn, $query) {
    $sql = "SELECT * FROM products WHERE (name LIKE ? OR description LIKE ?) AND status = 1 ORDER BY name ASC";
    $searchTerm = "%".$query."%";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $searchTerm, $searchTerm);
    $stmt->execute();
    $result = $stmt->get_result();
    $products = array();
    
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
    }
    
    return $products;
}

// Function to format currency
function formatCurrency($amount) {
    return '₹' . number_format($amount * 83, 2); // Convert to INR assuming $1 = ₹83
}

// Function to add item to cart
function addToCart(&$cart, $product_id, $quantity = 1) {
    if (isset($cart[$product_id])) {
        $cart[$product_id]['quantity'] += $quantity;
    } else {
        $cart[$product_id] = array(
            'quantity' => $quantity
        );
    }
}

// Function to remove item from cart
function removeFromCart(&$cart, $product_id) {
    if (isset($cart[$product_id])) {
        unset($cart[$product_id]);
    }
}

// Function to calculate cart total
function calculateCartTotal($conn, $cart) {
    $total = 0;
    foreach ($cart as $product_id => $item) {
        $product = getProductById($conn, $product_id);
        if ($product) {
            $total += $product['price'] * $item['quantity'];
        }
    }
    return $total;
}

// Function to get top deals (featured products)
function getTopDeals($conn, $limit = 8) {
    $sql = "SELECT * FROM products WHERE status = 1 AND is_featured = 1 ORDER BY created_at DESC LIMIT ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $limit);
    $stmt->execute();
    $result = $stmt->get_result();
    $products = array();
    
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
    }
    
    return $products;
}

// Function to get new arrivals
function getNewArrivals($conn, $limit = 8) {
    $sql = "SELECT * FROM products WHERE status = 1 ORDER BY created_at DESC LIMIT ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $limit);
    $stmt->execute();
    $result = $stmt->get_result();
    $products = array();
    
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
    }
    
    return $products;
}

// Function to get products on sale (discounted products)
function getProductsOnSale($conn, $limit = 8) {
    // For now, we'll get featured products as on sale
    // In a real implementation, you might have a separate "is_on_sale" field
    $sql = "SELECT * FROM products WHERE status = 1 AND is_featured = 1 ORDER BY created_at DESC LIMIT ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $limit);
    $stmt->execute();
    $result = $stmt->get_result();
    $products = array();
    
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
    }
    
    return $products;
}

// Function to get active slider images
function getActiveSliderImages($conn) {
    $sql = "SELECT * FROM slider_images WHERE is_active = 1 ORDER BY sort_order ASC";
    $result = $conn->query($sql);
    $sliderImages = array();
    
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $sliderImages[] = $row;
        }
    }
    
    return $sliderImages;
}

// Function to get all slider images
function getAllSliderImages($conn) {
    $sql = "SELECT * FROM slider_images ORDER BY sort_order ASC";
    $result = $conn->query($sql);
    $sliderImages = array();
    
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $sliderImages[] = $row;
        }
    }
    
    return $sliderImages;
}

// Function to get slider image by ID
function getSliderImageById($conn, $id) {
    $sql = "SELECT * FROM slider_images WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        return $result->fetch_assoc();
    }
    
    return null;
}

// Function to add a new slider image
function addSliderImage($conn, $title, $description, $image_path, $link, $sort_order) {
    $sql = "INSERT INTO slider_images (title, description, image_path, link, sort_order) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssi", $title, $description, $image_path, $link, $sort_order);
    
    return $stmt->execute();
}

// Function to update a slider image
function updateSliderImage($conn, $id, $title, $description, $image_path, $link, $sort_order, $is_active) {
    $sql = "UPDATE slider_images SET title = ?, description = ?, image_path = ?, link = ?, sort_order = ?, is_active = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssiii", $title, $description, $image_path, $link, $sort_order, $is_active, $id);
    
    return $stmt->execute();
}

// Function to delete a slider image
function deleteSliderImage($conn, $id) {
    $sql = "DELETE FROM slider_images WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    
    return $stmt->execute();
}

?>