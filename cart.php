<?php
// Fix 1: Removed duplicate opening PHP tag.
include 'includes/header.php';

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    // Redirect to login page if not logged in
    header("Location: auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$message = '';
$error = '';

// --- 0. REMOVE ITEM LOGIC (Uses GET request) ---
if (isset($_GET['remove_id'])) {
    $remove_id = filter_input(INPUT_GET, 'remove_id', FILTER_VALIDATE_INT);
    
    if ($remove_id) {
        // SECURITY CHECK: Ensure the cart item belongs to the logged-in user
        $stmt_delete = $pdo->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?");
        $stmt_delete->execute([$remove_id, $user_id]);
        $message = "Item removed from cart.";
        
        // Redirect to clean the URL (prevents accidental re-removal)
        header("Location: cart.php");
        exit();
    }
}
// --- END REMOVE ITEM LOGIC ---

// --- 0.5. UPDATE QUANTITY LOGIC (Uses POST request from form) ---
if (isset($_POST['update_cart'])) {
    $cart_item_id = filter_input(INPUT_POST, 'cart_item_id', FILTER_VALIDATE_INT);
    $new_qty = filter_input(INPUT_POST, 'update_qty', FILTER_VALIDATE_INT);

    if ($cart_item_id && $new_qty > 0) {
        // SECURITY CHECK and Update
        $stmt_update = $pdo->prepare("UPDATE cart SET qty = ? WHERE id = ? AND user_id = ?");
        $stmt_update->execute([$new_qty, $cart_item_id, $user_id]);
        $message = "Cart updated successfully!";
        
        // Redirect to clear the POST data
        header("Location: cart.php");
        exit();
    } else {
        $error = "Invalid quantity provided.";
    }
}
// --- END UPDATE QUANTITY LOGIC ---

// --- 1. ADD TO CART LOGIC (Uses POST request from product_detail.php) ---
if (isset($_POST['add_to_cart'])) {
    $product_id = filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT);
    $qty = filter_input(INPUT_POST, 'qty', FILTER_VALIDATE_INT);

    if (!$product_id || !$qty || $qty < 1) {
        $error = "Invalid product or quantity specified.";
    } else {
        // A. Check if the item is already in the cart
        $stmt_check = $pdo->prepare("SELECT id, qty FROM cart WHERE user_id = ? AND product_id = ?");
        $stmt_check->execute([$user_id, $product_id]);
        $cart_item = $stmt_check->fetch();

        if ($cart_item) {
            // B. If item exists, UPDATE the quantity
            $new_qty = $cart_item['qty'] + $qty;
            $stmt_update = $pdo->prepare("UPDATE cart SET qty = ? WHERE id = ?");
            $stmt_update->execute([$new_qty, $cart_item['id']]);
            $message = "Item quantity updated in cart.";
        } else {
            // C. If item doesn't exist, INSERT new row
            $stmt_insert = $pdo->prepare("INSERT INTO cart (user_id, product_id, qty) VALUES (?, ?, ?)");
            $stmt_insert->execute([$user_id, $product_id, $qty]);
            $message = "Product added to cart successfully!";
        }
    }
}
// --- END ADD TO CART LOGIC ---


// --- 2. FETCH CART ITEMS LOGIC (Displays current cart content) ---
// Fetch all products in the user's cart
try {
    $sql_cart = "
        SELECT 
            c.id as cart_item_id, 
            c.qty, 
            p.name, 
            p.price, 
            p.image,
            p.stock
        FROM cart c
        JOIN products p ON c.product_id = p.id
        WHERE c.user_id = ?
    ";
    $stmt_cart = $pdo->prepare($sql_cart);
    $stmt_cart->execute([$user_id]);
    $cart_items = $stmt_cart->fetchAll();
} catch (PDOException $e) {
    $error = "Could not load cart items.";
    $cart_items = [];
}

// Calculate total
$total_amount = 0;
foreach ($cart_items as $item) {
    $total_amount += $item['qty'] * $item['price'];
}

// --- Display HTML ---
?>

<h2 style="text-align: center; margin-bottom: 30px;">Your Shopping Cart</h2>

<?php if ($message): ?><p style="color: green; text-align: center;"><?= $message ?></p><?php endif; ?>
<?php if ($error): ?><p style="color: red; text-align: center;"><?= $error ?></p><?php endif; ?>

<?php if (count($cart_items) > 0): ?>
    <table style="width: 80%; margin: 20px auto; border-collapse: collapse; background: white;">
        <thead>
            <tr style="background: #eee;">
                <th style="padding: 10px; border: 1px solid #ccc; text-align: left;">Product</th>
                <th style="padding: 10px; border: 1px solid #ccc;">Price</th>
                <th style="padding: 10px; border: 1px solid #ccc;">Quantity</th>
                <th style="padding: 10px; border: 1px solid #ccc;">Subtotal</th>
                <th style="padding: 10px; border: 1px solid #ccc;">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($cart_items as $item): ?>
                <tr>
                    <td style="padding: 10px; border: 1px solid #ccc; display: flex; align-items: center;">
                        <img src="<?= htmlspecialchars($item['image'] ?? 'images/placeholder.jpg') ?>" 
                             alt="<?= htmlspecialchars($item['name']) ?>" 
                             style="width: 50px; height: 50px; object-fit: cover; margin-right: 10px;">
                        <?= htmlspecialchars($item['name']) ?>
                    </td>
                    <td style="padding: 10px; border: 1px solid #ccc; text-align: center;">₹<?= number_format($item['price'], 2) ?></td>
                    
                    <td style="padding: 10px; border: 1px solid #ccc; text-align: center;">
                        <form action="cart.php" method="POST" style="display:inline-block;">
                            <input type="hidden" name="cart_item_id" value="<?= $item['cart_item_id'] ?>">
                            <input type="number" name="update_qty" value="<?= $item['qty'] ?>" min="1" max="<?= $item['stock'] ?>" style="width: 50px; padding: 5px; border: 1px solid #ccc;">
                            <button type="submit" name="update_cart" style="background: #2980b9; color: white; border: none; padding: 5px 10px; cursor: pointer;">Update</button>
                        </form>
                    </td>
                    
                    <td style="padding: 10px; border: 1px solid #ccc; text-align: center;">
                        ₹<?= number_format($item['qty'] * $item['price'], 2) ?>
                    </td>
                    <td style="padding: 10px; border: 1px solid #ccc; text-align: center;">
                        <a href="cart.php?remove_id=<?= $item['cart_item_id'] ?>" style="color: red; text-decoration: none;">Remove</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div style="width: 80%; margin: 20px auto; text-align: right; padding: 15px; border-top: 2px solid #333;">
        <h3 style="margin: 0;">Total: ₹<?= number_format($total_amount, 2) ?></h3>
        <a href="checkout.php" style="background-color: #2ecc71; color: white; padding: 12px 25px; text-decoration: none; border-radius: 5px; font-weight: bold; margin-top: 15px; display: inline-block;">
            Proceed to Checkout
        </a>
    </div>

<?php else: ?>
    <p style="text-align: center; padding: 50px; background: white; border-radius: 5px; width: 80%; margin: 40px auto;">
        Your cart is empty. <a href="index.php">Continue Shopping</a>
    </p>
<?php endif; ?>

<?php 
include 'includes/footer.php'; 
?>