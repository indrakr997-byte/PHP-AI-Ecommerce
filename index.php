<?php
// 1. Include the Header (which handles session_start and db connection)
include 'includes/header.php';

// --- Product Listing Logic ---

// Base query to fetch all products
$sql = "SELECT id, name, price, image, category FROM products";
$params = [];
$where_clauses = [];

// 2. Handle Search Query
if (isset($_GET['search']) && !empty(trim($_GET['search']))) {
    $searchTerm = '%' . trim($_GET['search']) . '%';
    $where_clauses[] = "(name LIKE ? OR description LIKE ? OR category LIKE ?)";
    $params[] = $searchTerm;
    $params[] = $searchTerm;
    $params[] = $searchTerm;
}

// Construct the final SQL query
if (!empty($where_clauses)) {
    $sql .= " WHERE " . implode(' AND ', $where_clauses);
}

// 3. Execute the query using PREPARED STATEMENT
try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $products = $stmt->fetchAll();
} catch (PDOException $e) {
    echo "<p class='error'>Error fetching products: " . $e->getMessage() . "</p>";
    $products = [];
}

?>


<h2 class="text-center mb-4">
    <?php echo empty($_GET['search']) ? "All Products" : "Search Results"; ?>
</h2>

<div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4 justify-content-center">
    <?php if (count($products) > 0): ?>
        <?php foreach ($products as $product): ?>
            <div class="col d-flex justify-content-center">
                <div class="card product-card h-100" style="width: 18rem;"> 
                    <img src="<?= htmlspecialchars($product['image'] ?? 'images/placeholder.jpg') ?>" 
                         class="card-img-top p-3" 
                         alt="<?= htmlspecialchars($product['name']) ?>" 
                         style="height: 180px; object-fit: contain;">
                    
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title"><?= htmlspecialchars($product['name']) ?></h5>
                        <p class="card-text text-muted mb-1">Category: <?= htmlspecialchars($product['category']) ?></p>
                        <p class="card-text fw-bold text-danger fs-5 mt-auto">₹<?= number_format($product['price'], 2) ?></p>
                        
                        <a href="product_detail.php?id=<?= $product['id'] ?>" class="btn btn-dark mt-2">View Details</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p class="text-center w-100">No products found. Please add products via the Admin panel.</p>
    <?php endif; ?>
</div>

<?php 
// Include the Footer
include 'includes/footer.php'; 
?>

