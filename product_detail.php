<?php
// Include the header (which starts session and includes db.php)
include 'includes/header.php';

// Check if a Product ID (id) is provided in the URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    // If no ID is provided, redirect back to the home page
    header("Location: index.php");
    exit();
}

$product_id = $_GET['id'];
$product = null;

// Fetch product details using PREPARED STATEMENT
try {
    $sql = "SELECT * FROM products WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$product_id]);
    $product = $stmt->fetch();

} catch (PDOException $e) {
    echo "<p class='error'>Error fetching product details: " . $e->getMessage() . "</p>";
}

// Check if product was found
if (!$product) {
    echo "<p class='error'>Product not found!</p>";
    include 'includes/footer.php';
    exit();
}

// --- Display HTML and Product Details ---
?>

<div style="max-width: 800px; margin: 40px auto; padding: 20px; background: white; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
    <div style="display: flex; gap: 30px;">
        <div style="flex: 1; text-align: center;">
            <img src="<?= htmlspecialchars($product['image'] ?? 'images/placeholder.jpg') ?>" 
                 alt="<?= htmlspecialchars($product['name']) ?>" 
                 style="width: 100%; max-height: 400px; object-fit: contain; border: 1px solid #eee;">
        </div>

        <div style="flex: 1; border-left: 1px solid #eee; padding-left: 30px;">
            <h2><?= htmlspecialchars($product['name']) ?></h2>
            <p style="color: #666; margin-top: -10px;">Category: <?= htmlspecialchars($product['category']) ?></p>
            
            <p class="price" style="font-size: 2em; color: #e74c3c; font-weight: bold;">
                ₹<?= number_format($product['price'], 2) ?>
            </p>
            
            <h3>Description:</h3>
            <p><?= nl2br(htmlspecialchars($product['description'])) ?></p>

            <h3 style="color: #333;">Stock: 
                <?php if ($product['stock'] > 0): ?>
                    <span style="color: green;"><?= $product['stock'] ?> in stock</span>
                <?php else: ?>
                    <span style="color: red;">Out of Stock</span>
                <?php endif; ?>
            </h3>

            <?php if ($product['stock'] > 0): ?>
                <form action="cart.php" method="POST" style="margin-top: 20px;">
                    <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                    <label for="qty" style="display: block; margin-bottom: 5px;">Quantity:</label>
                    <input type="number" name="qty" id="qty" value="1" min="1" max="<?= $product['stock'] ?>" style="width: 60px; padding: 8px; border: 1px solid #ccc;">
                    <button type="submit" name="add_to_cart" 
                            style="background-color: #3498db; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; margin-left: 10px;">
                        Add to Cart
                    </button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php 
// Include the footer
include 'includes/footer.php'; 
?>