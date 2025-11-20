<?php
// Includes the header which handles session_start, db connection, and security check
include 'header.php';

$limit = 10; // Products per page
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? $_GET['page'] : 1;
$offset = ($page - 1) * $limit;
$error = ''; // Initialize error variable

// --- 1. DELETE LOGIC (The 'D' in CRUD) ---
if (isset($_GET['delete_id'])) {
    $delete_id = filter_input(INPUT_GET, 'delete_id', FILTER_VALIDATE_INT);
    
    if ($delete_id) {
        try {
            // Delete product from the 'products' table
            $stmt_delete = $pdo->prepare("DELETE FROM products WHERE id = ?");
            $stmt_delete->execute([$delete_id]);
            
            $message = "Product ID " . $delete_id . " deleted successfully!";
            
            // Redirect to the same page with a success message in the URL
            header("Location: products.php?page=" . $page . "&msg=" . urlencode($message));
            exit();

        } catch (PDOException $e) {
            // If deletion fails (e.g., Foreign Key constraint violation: product is in cart/orders)
            $error = "Error: Cannot delete product. It may be linked to existing orders or reviews. Error: " . $e->getMessage();
        }
    }
}
// --- END DELETE LOGIC ---


// --- 2. FETCH PRODUCTS LOGIC (The 'R' in CRUD) ---
try {
    // Fetch total number of products
    $stmt_count = $pdo->query("SELECT COUNT(*) FROM products");
    $total_products = $stmt_count->fetchColumn();
    $total_pages = ceil($total_products / $limit);

    // Fetch products for the current page
    $sql = "SELECT id, name, category, price, stock, image FROM products LIMIT :limit OFFSET :offset";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    $products = $stmt->fetchAll();

} catch (PDOException $e) {
    // If fetching fails
    $error = "Database error fetching list: " . $e->getMessage();
    $products = [];
}
?>

<h2 class="mb-4 text-white">Manage Products</h2>

<div class="mb-3">
    <a href="product_edit.php" class="btn btn-danger">Add New Product</a>
</div>

<?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-success"><?= htmlspecialchars($_GET['msg']) ?></div>
<?php endif; ?>
<?php if (isset($error)): ?>
    <div class="alert alert-danger"><?= $error ?></div>
<?php endif; ?>

<div class="card card-dark shadow">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-dark table-hover align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($products) > 0): ?>
                        <?php foreach ($products as $product): ?>
                            <tr>
                                <td><?= $product['id'] ?></td>
                                <td>
                                    <img src="../<?= htmlspecialchars($product['image'] ?? 'images/placeholder.jpg') ?>" 
                                         alt="<?= $product['name'] ?>" style="width: 50px; height: 50px; object-fit: cover; border-radius: 3px;">
                                </td>
                                <td><?= htmlspecialchars($product['name']) ?></td>
                                <td><?= htmlspecialchars($product['category']) ?></td>
                                <td>₹<?= number_format($product['price'], 2) ?></td>
                                <td><?= $product['stock'] ?></td>
                                <td>
                                    <a href="product_edit.php?id=<?= $product['id'] ?>" class="btn btn-sm btn-light">Edit</a>
                                    <a href="products.php?delete_id=<?= $product['id'] ?>&page=<?= $page ?>" 
                                       onclick="return confirm('Are you sure you want to delete this product?');" 
                                       class="btn btn-sm btn-danger">Delete</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="7" class="text-center">No products found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <nav>
            <ul class="pagination justify-content-center">
                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                    <li class="page-item <?= ($i == $page) ? 'active' : ''; ?>">
                        <a class="page-link <?= ($i == $page) ? 'bg-danger border-danger text-white' : 'text-danger'; ?>" href="products.php?page=<?= $i ?>"><?= $i ?></a>
                    </li>
                <?php endfor; ?>
            </ul>
        </nav>
    </div>
</div>

<?php 
include 'footer.php'; 
?>