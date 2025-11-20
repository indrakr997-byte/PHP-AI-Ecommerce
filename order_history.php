<?php
include 'includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$error = '';
$orders = [];

// 1. Fetch all orders for the logged-in user
try {
    $sql = "SELECT id, total_amount, status, order_date FROM orders WHERE user_id = ? ORDER BY order_date DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$user_id]);
    $orders = $stmt->fetchAll();
} catch (PDOException $e) {
    $error = "Could not load order history.";
}

// Check if a new order was just placed
if (isset($_GET['order_id'])) {
    $message = "Order #" . $_GET['order_id'] . " placed successfully! Thank you for shopping with us.";
}
?>

<h2 style="text-align: center; margin-bottom: 30px;">My Orders (Order History)</h2>

<?php if ($message): ?><p style="color: green; text-align: center; font-weight: bold;"><?= $message ?></p><?php endif; ?>
<?php if ($error): ?><p style="color: red; text-align: center;"><?= $error ?></p><?php endif; ?>


<div style="max-width: 800px; margin: 0 auto;">
    <?php if (count($orders) > 0): ?>
        <?php foreach ($orders as $order): ?>
            <div style="border: 1px solid #ccc; padding: 15px; margin-bottom: 15px; background: white; border-radius: 5px;">
                <h4 style="margin: 0 0 10px 0;">Order ID: #<?= $order['id'] ?></h4>
                <p style="font-size: 1.1em; font-weight: bold; color: #3498db;">Total: ₹<?= number_format($order['total_amount'], 2) ?></p>
                <p>Status: <span style="color: 
                    <?php 
                        if ($order['status'] == 'Delivered') echo 'green'; 
                        elseif ($order['status'] == 'Shipped') echo 'orange'; 
                        else echo 'red'; 
                    ?>; font-weight: bold;"><?= $order['status'] ?></span>
                </p>
                <p>Date: <?= date('F j, Y, g:i a', strtotime($order['order_date'])) ?></p>
                
                <a href="#" style="color: #333; text-decoration: underline;">View Order Details</a>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p style="text-align: center; padding: 50px;">You have no past orders.</p>
    <?php endif; ?>
</div>

<?php 
include 'includes/footer.php'; 
?>
