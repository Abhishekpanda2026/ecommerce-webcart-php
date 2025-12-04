<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';
require_once 'auth.php';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add_slider'])) {
        // Handle file upload
        $target_dir = "../assets/images/slider/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        
        $target_file = $target_dir . basename($_FILES["image"]["name"]);
        $uploadOk = 1;
        $imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));
        
        // Check if image file is a actual image or fake image
        $check = getimagesize($_FILES["image"]["tmp_name"]);
        if($check !== false) {
            $uploadOk = 1;
        } else {
            $uploadOk = 0;
            $error_message = "File is not an image.";
        }
        
        // Check file size (5MB max)
        if ($_FILES["image"]["size"] > 5000000) {
            $error_message = "Sorry, your file is too large.";
            $uploadOk = 0;
        }
        
        // Allow certain file formats
        if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif" ) {
            $error_message = "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
            $uploadOk = 0;
        }
        
        // Check if $uploadOk is set to 0 by an error
        if ($uploadOk == 0) {
            $error_message = $error_message ?? "Sorry, your file was not uploaded.";
        // if everything is ok, try to upload file
        } else {
            // Generate unique filename
            $new_filename = uniqid() . '.' . $imageFileType;
            $target_file = $target_dir . $new_filename;
            
            if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                // Add to database
                $title = $_POST['title'];
                $description = $_POST['description'];
                $link = $_POST['link'];
                $sort_order = $_POST['sort_order'];
                $image_path = str_replace("../", "", $target_file);
                
                if (addSliderImage($conn, $title, $description, $image_path, $link, $sort_order)) {
                    $success_message = "Slider image added successfully.";
                } else {
                    $error_message = "Error adding slider image to database.";
                }
            } else {
                $error_message = "Sorry, there was an error uploading your file.";
            }
        }
    } elseif (isset($_POST['update_slider'])) {
        $id = $_POST['id'];
        $title = $_POST['title'];
        $description = $_POST['description'];
        $link = $_POST['link'];
        $sort_order = $_POST['sort_order'];
        $is_active = isset($_POST['is_active']) ? 1 : 0;
        
        // Handle file upload if a new image is provided
        $image_path = $_POST['current_image'];
        if (!empty($_FILES["image"]["name"])) {
            $target_dir = "../assets/images/slider/";
            if (!file_exists($target_dir)) {
                mkdir($target_dir, 0777, true);
            }
            
            $target_file = $target_dir . basename($_FILES["image"]["name"]);
            $uploadOk = 1;
            $imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));
            
            // Check if image file is a actual image or fake image
            $check = getimagesize($_FILES["image"]["tmp_name"]);
            if($check !== false) {
                $uploadOk = 1;
            } else {
                $uploadOk = 0;
                $error_message = "File is not an image.";
            }
            
            // Check file size (5MB max)
            if ($_FILES["image"]["size"] > 5000000) {
                $error_message = "Sorry, your file is too large.";
                $uploadOk = 0;
            }
            
            // Allow certain file formats
            if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif" ) {
                $error_message = "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
                $uploadOk = 0;
            }
            
            // Check if $uploadOk is set to 0 by an error
            if ($uploadOk == 0) {
                $error_message = $error_message ?? "Sorry, your file was not uploaded.";
            // if everything is ok, try to upload file
            } else {
                // Generate unique filename
                $new_filename = uniqid() . '.' . $imageFileType;
                $target_file = $target_dir . $new_filename;
                
                if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                    $image_path = str_replace("../", "", $target_file);
                } else {
                    $error_message = "Sorry, there was an error uploading your file.";
                }
            }
        }
        
        if (!isset($error_message)) {
            if (updateSliderImage($conn, $id, $title, $description, $image_path, $link, $sort_order, $is_active)) {
                $success_message = "Slider image updated successfully.";
            } else {
                $error_message = "Error updating slider image.";
            }
        }
    } elseif (isset($_POST['delete_slider'])) {
        $id = $_POST['id'];
        if (deleteSliderImage($conn, $id)) {
            $success_message = "Slider image deleted successfully.";
        } else {
            $error_message = "Error deleting slider image.";
        }
    }
}

// Get all slider images
$sliderImages = getAllSliderImages($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Slider - ShopEasy Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-shopping-bag"></i> ShopEasy Admin
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php"><i class="fas fa-home"></i> Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="products.php"><i class="fas fa-box"></i> Products</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="categories.php"><i class="fas fa-tags"></i> Categories</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="slider.php"><i class="fas fa-images"></i> Slider</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="orders.php"><i class="fas fa-shopping-cart"></i> Orders</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="users.php"><i class="fas fa-users"></i> Users</a>
                    </li>
                </ul>
                <div class="d-flex">
                    <span class="navbar-text me-3">Hello, <?php echo $_SESSION['admin_name']; ?></span>
                    <a href="logout.php" class="btn btn-outline-light btn-sm"><i class="fas fa-sign-out-alt"></i> Logout</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row mt-4">
            <div class="col-12">
                <h2><i class="fas fa-images"></i> Manage Slider Images</h2>
                <p>Upload and manage images for the homepage slider.</p>
                
                <?php if (isset($success_message)): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?php echo $success_message; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <?php if (isset($error_message)): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?php echo $error_message; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Add New Slider Image Form -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-plus-circle"></i> Add New Slider Image</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" enctype="multipart/form-data">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="title" class="form-label">Title</label>
                                        <input type="text" class="form-control" id="title" name="title" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="description" class="form-label">Description</label>
                                        <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                                    </div>
                                    <div class="mb-3">
                                        <label for="link" class="form-label">Link (optional)</label>
                                        <input type="text" class="form-control" id="link" name="link" placeholder="e.g., category.php?id=1">
                                    </div>
                                    <div class="mb-3">
                                        <label for="sort_order" class="form-label">Sort Order</label>
                                        <input type="number" class="form-control" id="sort_order" name="sort_order" value="0" min="0">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="image" class="form-label">Image</label>
                                        <input type="file" class="form-control" id="image" name="image" accept="image/*" required>
                                        <div class="form-text">Recommended size: 1200x500 pixels</div>
                                    </div>
                                    <div class="mb-3">
                                        <img id="preview" src="" alt="Image Preview" class="img-fluid d-none" style="max-height: 200px;">
                                    </div>
                                </div>
                            </div>
                            <button type="submit" name="add_slider" class="btn btn-primary"><i class="fas fa-plus"></i> Add Slider Image</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Slider Images List -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-list"></i> Slider Images</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Image</th>
                                        <th>Title</th>
                                        <th>Description</th>
                                        <th>Link</th>
                                        <th>Sort Order</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($sliderImages)): ?>
                                        <?php foreach ($sliderImages as $slider): ?>
                                        <tr>
                                            <td>
                                                <img src="../<?php echo $slider['image_path']; ?>" alt="<?php echo $slider['title']; ?>" class="img-fluid" style="max-height: 80px;">
                                            </td>
                                            <td><?php echo htmlspecialchars($slider['title']); ?></td>
                                            <td><?php echo htmlspecialchars(substr($slider['description'], 0, 50)) . (strlen($slider['description']) > 50 ? '...' : ''); ?></td>
                                            <td><?php echo !empty($slider['link']) ? htmlspecialchars($slider['link']) : 'None'; ?></td>
                                            <td><?php echo $slider['sort_order']; ?></td>
                                            <td>
                                                <?php if ($slider['is_active']): ?>
                                                    <span class="badge bg-success">Active</span>
                                                <?php else: ?>
                                                    <span class="badge bg-secondary">Inactive</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $slider['id']; ?>">
                                                    <i class="fas fa-edit"></i> Edit
                                                </button>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="7" class="text-center">No slider images found</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Edit Modals -->
    <?php foreach ($sliderImages as $slider): ?>
    <div class="modal fade" id="editModal<?php echo $slider['id']; ?>" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form method="POST" enctype="multipart/form-data">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Slider Image</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="id" value="<?php echo $slider['id']; ?>">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="title<?php echo $slider['id']; ?>" class="form-label">Title</label>
                                    <input type="text" class="form-control" id="title<?php echo $slider['id']; ?>" name="title" value="<?php echo htmlspecialchars($slider['title']); ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label for="description<?php echo $slider['id']; ?>" class="form-label">Description</label>
                                    <textarea class="form-control" id="description<?php echo $slider['id']; ?>" name="description" rows="3"><?php echo htmlspecialchars($slider['description']); ?></textarea>
                                </div>
                                <div class="mb-3">
                                    <label for="link<?php echo $slider['id']; ?>" class="form-label">Link (optional)</label>
                                    <input type="text" class="form-control" id="link<?php echo $slider['id']; ?>" name="link" value="<?php echo htmlspecialchars($slider['link']); ?>" placeholder="e.g., category.php?id=1">
                                </div>
                                <div class="mb-3">
                                    <label for="sort_order<?php echo $slider['id']; ?>" class="form-label">Sort Order</label>
                                    <input type="number" class="form-control" id="sort_order<?php echo $slider['id']; ?>" name="sort_order" value="<?php echo $slider['sort_order']; ?>" min="0">
                                </div>
                                <div class="mb-3 form-check">
                                    <input type="checkbox" class="form-check-input" id="is_active<?php echo $slider['id']; ?>" name="is_active" <?php echo $slider['is_active'] ? 'checked' : ''; ?>>
                                    <label class="form-check-label" for="is_active<?php echo $slider['id']; ?>">Active</label>
                                </div>
                                <input type="hidden" name="current_image" value="<?php echo $slider['image_path']; ?>">
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Current Image</label>
                                    <img src="../<?php echo $slider['image_path']; ?>" alt="<?php echo $slider['title']; ?>" class="img-fluid mb-2" style="max-height: 200px;">
                                </div>
                                <div class="mb-3">
                                    <label for="image<?php echo $slider['id']; ?>" class="form-label">Replace Image (optional)</label>
                                    <input type="file" class="form-control" id="image<?php echo $slider['id']; ?>" name="image" accept="image/*">
                                    <div class="form-text">Leave empty to keep current image</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" name="update_slider" class="btn btn-primary">Save Changes</button>
                        <button type="submit" name="delete_slider" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this slider image?')">Delete</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php endforeach; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Image preview for add form
        document.getElementById('image').addEventListener('change', function(e) {
            const preview = document.getElementById('preview');
            const file = e.target.files[0];
            const reader = new FileReader();
            
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.classList.remove('d-none');
            }
            
            if (file) {
                reader.readAsDataURL(file);
            }
        });
    </script>
    
    <footer class="bg-dark text-white py-4 mt-4">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h5>About Us</h5>
                    <p>ShopEasy is a leading online shopping platform providing a wide range of products at competitive prices.</p>
                </div>
                <div class="col-md-4">
                    <h5>Quick Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="index.php" class="text-white">Home</a></li>
                        <li><a href="products.php" class="text-white">Products</a></li>
                        <li><a href="categories.php" class="text-white">Categories</a></li>
                        <li><a href="slider.php" class="text-white">Slider</a></li>
                        <li><a href="orders.php" class="text-white">Orders</a></li>
                        <li><a href="users.php" class="text-white">Users</a></li>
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
            <div class="text-center">
                <p>&copy; 2025 ShopEasy. All rights reserved.</p>
            </div>
        </div>
    </footer>
</body>
</html>