<?php
include 'header.php';

$is_edit = false;
$product = ['name' => '', 'description' => '', 'category' => '', 'price' => '', 'stock' => '', 'image' => ''];
$title = "Add New Product";
$message = '';
$error = '';

// Check if we are editing an existing product
if (isset($_GET['id'])) {
    $product_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    if ($product_id) {
        $is_edit = true;
        $title = "Edit Product ID: " . $product_id;
        
        // Fetch existing product data
        $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$product_id]);
        $product = $stmt->fetch();
        
        if (!$product) {
            $error = "Product not found.";
            $is_edit = false;
        }
    }
}

// --- HANDLE FORM SUBMISSION (CREATE or UPDATE) ---
if (isset($_POST['submit_product'])) {
    
    // 1. Sanitize Inputs
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $category = trim($_POST['category']);
    $price = filter_input(INPUT_POST, 'price', FILTER_VALIDATE_FLOAT);
    $stock = filter_input(INPUT_POST, 'stock', FILTER_VALIDATE_INT);
    $current_image = trim($_POST['current_image'] ?? ''); 
    $id_to_update = filter_input(INPUT_POST, 'product_id_hidden', FILTER_VALIDATE_INT);

    // 2. Validate essential fields
    if (empty($name) || empty($description) || empty($category) || $price === false || $stock === false) {
        $error = "Please fill all fields and ensure price/stock are valid numbers.";
    } else {
        
        // 3. Handle Image Upload (Basic PHP file handling)
        $image_path = $current_image; // Default to old image
        
        if (isset($_FILES['new_image']) && $_FILES['new_image']['error'] == 0) {
            $target_dir = "../images/";
            $image_file_type = strtolower(pathinfo($_FILES['new_image']['name'], PATHINFO_EXTENSION));
            $new_filename = uniqid('prod_') . '.' . $image_file_type;
            $target_file = $target_dir . $new_filename;
            
            // Check if file type is allowed
            if (in_array($image_file_type, ['jpg', 'jpeg', 'png', 'gif'])) {
                if (move_uploaded_file($_FILES['new_image']['tmp_name'], $target_file)) {
                    $image_path = 'images/' . $new_filename; // Update image path in DB format
                } else {
                    $error = "Sorry, there was an error uploading your file.";
                }
            } else {
                $error = "Only JPG, JPEG, PNG & GIF files are allowed.";
            }
        }
        
        if (empty($error)) {
            if ($is_edit && $id_to_update) {
                // --- UPDATE LOGIC ---
                $sql = "UPDATE products SET name=?, description=?, category=?, price=?, stock=?, image=? WHERE id=?";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$name, $description, $category, $price, $stock, $image_path, $id_to_update]);
                $message = "Product updated successfully!";
                // Refresh product data after update
                header("Location: products.php?msg=" . urlencode($message));
                exit();
                
            } else {
                // --- CREATE LOGIC ---
                if (empty($image_path) || $image_path == $current_image) {
                     $image_path = 'images/placeholder.jpg'; // Ensure a default image for new products
                }
                
                $sql = "INSERT INTO products (name, description, category, price, stock, image) VALUES (?, ?, ?, ?, ?, ?)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$name, $description, $category, $price, $stock, $image_path]);
                $message = "New product created successfully!";
                
                header("Location: products.php?msg=" . urlencode($message));
                exit();
            }
        }
    }
    
    // If there was an error, re-populate the form data (important for user experience)
    $product = [
        'id' => $id_to_update, 
        'name' => $name, 
        'description' => $description, 
        'category' => $category, 
        'price' => $price, 
        'stock' => $stock, 
        'image' => $image_path
    ];
}

// Ensure $product has values for the form, using defaults if needed
$product = $product ?? ['name' => '', 'description' => '', 'category' => '', 'price' => '', 'stock' => '', 'image' => ''];
?>

<h2 class="mb-4 text-white"><?= $title ?></h2>

<?php if ($message): ?>
    <div class="alert alert-success"><?= $message ?></div>
<?php endif; ?>
<?php if ($error): ?>
    <div class="alert alert-danger"><?= $error ?></div>
<?php endif; ?>

<div class="card card-dark shadow">
    <div class="card-body">
        <form action="product_edit.php" method="POST" enctype="multipart/form-data">
            
            <?php if ($is_edit): ?>
                <input type="hidden" name="product_id_hidden" value="<?= $product['id'] ?>">
            <?php endif; ?>

            <div class="mb-3">
                <label for="name" class="form-label">Product Name</label>
                <input type="text" class="form-control" id="name" name="name" value="<?= htmlspecialchars($product['name']) ?>" required>
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control" id="description" name="description" rows="3" required><?= htmlspecialchars($product['description']) ?></textarea>
            </div>

            <div class="mb-3">
                <label for="category" class="form-label">Category</label>
                <input type="text" class="form-control" id="category" name="category" value="<?= htmlspecialchars($product['category']) ?>" required>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="price" class="form-label">Price (₹)</label>
                    <input type="number" step="0.01" class="form-control" id="price" name="price" value="<?= htmlspecialchars($product['price']) ?>" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="stock" class="form-label">Stock Quantity</label>
                    <input type="number" class="form-control" id="stock" name="stock" value="<?= htmlspecialchars($product['stock']) ?>" required>
                </div>
            </div>

            <div class="mb-3">
                <label for="new_image" class="form-label">Product Image</label>
                <input class="form-control" type="file" id="new_image" name="new_image">
                <input type="hidden" name="current_image" value="<?= htmlspecialchars($product['image'] ?? '') ?>">
                
                <?php if ($is_edit && !empty($product['image'])): ?>
                    <small class="form-text text-muted d-block mt-2">Current Image:</small>
                    <img src="../<?= htmlspecialchars($product['image']) ?>" alt="Current Image" style="width: 100px; height: 100px; object-fit: cover; margin-top: 5px; border: 1px solid #333;">
                <?php endif; ?>
            </div>

            <button type="submit" name="submit_product" class="btn btn-danger w-100 mt-3">
                <?= $is_edit ? 'Update Product' : 'Add Product'; ?>
            </button>
        </form>
    </div>
</div>

<?php 
include 'footer.php'; 
?>