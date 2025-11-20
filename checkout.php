<?php
include 'includes/header.php';

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$message = '';
$error = '';
$cart_items = [];
$total_amount = 0;

// --- 1. FETCH CART ITEMS (Needed for total amount and order placement) ---
try {
    $sql_cart = "
        SELECT 
            c.qty, 
            p.id as product_id,
            p.name, 
            p.price, 
            p.stock
        FROM cart c
        JOIN products p ON c.product_id = p.id
        WHERE c.user_id = ?
    ";
    $stmt_cart = $pdo->prepare($sql_cart);
    $stmt_cart->execute([$user_id]);
    $cart_items = $stmt_cart->fetchAll();
} catch (PDOException $e) {
    $error = "Could not load cart items for checkout.";
}

// Check if the cart is empty
if (empty($cart_items)) {
    echo "<p style='text-align: center; color: red; padding: 50px;'>Your cart is empty. Please add items before checking out.</p>";
    include 'includes/footer.php';
    exit();
}

// Calculate total
foreach ($cart_items as $item) {
    $total_amount += $item['qty'] * $item['price'];
}


// --- 2. PLACE ORDER LOGIC (Triggered when form is submitted) ---
if (isset($_POST['place_order'])) {
    // 2.1. Basic validation (address is required)
    $shipping_address = trim($_POST['shipping_address'] ?? '');

    if (empty($shipping_address)) {
        $error = "Please enter your shipping address.";
    } else {
        // Start a Transaction for atomicity (either everything succeeds or nothing does)
        $pdo->beginTransaction();
        try {
            // A. Insert into ORDERS table (Master record)
            $order_status = 'Pending';
            
            $sql_order = "INSERT INTO orders (user_id, total_amount, status, order_date) VALUES (?, ?, ?, NOW())";
            $stmt_order = $pdo->prepare($sql_order);
            $stmt_order->execute([$user_id, $total_amount, $order_status]);
            
            // Get the ID of the new order
            $order_id = $pdo->lastInsertId();

            // B. Insert into ORDER_ITEMS table (Details)
            $sql_item = "INSERT INTO order_items (order_id, product_id, qty, unit_price) VALUES (?, ?, ?, ?)";
            $stmt_item = $pdo->prepare($sql_item);

            foreach ($cart_items as $item) {
                // Insert item details
                $stmt_item->execute([$order_id, $item['product_id'], $item['qty'], $item['price']]);

                // C. Optional: Update Product Stock (Decrement)
                $sql_stock = "UPDATE products SET stock = stock - ? WHERE id = ?";
                $stmt_stock = $pdo->prepare($sql_stock);
                $stmt_stock->execute([$item['qty'], $item['product_id']]);
            }
            
            // D. Clear the user's CART
            $sql_clear = "DELETE FROM cart WHERE user_id = ?";
            $stmt_clear = $pdo->prepare($sql_clear);
            $stmt_clear->execute([$user_id]);

            // Commit the transaction
            $pdo->commit();
            
            // Success message and redirect
            header("Location: order_history.php?order_id=" . $order_id);
            exit();

        } catch (PDOException $e) {
            // Rollback the transaction on failure
            $pdo->rollBack();
            $error = "Order placement failed due to a database error. Please try again. Error: " . $e->getMessage();
        }
    }
}
?>

<h2 style="text-align: center; margin-bottom: 30px;">Checkout</h2>

<?php if ($error): ?><p style="color: red; text-align: center;"><?= $error ?></p><?php endif; ?>

<div style="max-width: 600px; margin: 0 auto; background: white; padding: 25px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
    
    <h3 style="border-bottom: 1px solid #eee; padding-bottom: 10px;">Order Summary</h3>
    <p style="font-size: 1.5em; font-weight: bold; color: #3498db;">Grand Total: ₹<?= number_format($total_amount, 2) ?></p>

    <h3 style="border-bottom: 1px solid #eee; padding-bottom: 10px; margin-top: 30px;">Shipping Details</h3>
    
    <form action="checkout.php" method="POST">
        
        <label for="address" style="display: block; margin-top: 15px; font-weight: bold;">Delivery Address:</label>
        <textarea id="address" name="shipping_address" rows="5" required 
                  style="width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ccc; border-radius: 4px;" 
                  placeholder="Enter full address, city, and zip code"></textarea>
        
        <label style="display: block; margin-top: 20px; font-weight: bold;">Payment Method:</label>
        <select style="width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ccc; border-radius: 4px;">
            <option>Cash on Delivery (COD)</option>
            <option disabled>Online Payment (Coming Soon)</option>
        </select>

        <button type="submit" name="place_order" 
                style="background-color: #2ecc71; color: white; padding: 15px; border: none; border-radius: 5px; cursor: pointer; width: 100%; margin-top: 30px; font-size: 1.1em;">
            Confirm & Place Order
        </button>
    </form>
</div>

<?php 
include 'includes/footer.php'; 
?>