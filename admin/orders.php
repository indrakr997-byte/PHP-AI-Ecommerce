<?php
include 'header.php'; // Includes session_start, db.php, and security check

$message = '';
$error = '';

// --- 1. UPDATE ORDER STATUS LOGIC ---
if (isset($_POST['update_status'])) {
    $order_id = filter_input(INPUT_POST, 'order_id', FILTER_VALIDATE_INT);
    $new_status = trim($_POST['new_status']);

    if ($order_id && in_array($new_status, ['Pending', 'Shipped', 'Delivered', 'Cancelled'])) {
        try {
            $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
            $stmt->execute([$new_status, $order_id]);
            $message = "Order #{$order_id} status updated to: {$new_status}";
            
            // Redirect to prevent form resubmission
            header("Location: orders.php?msg=" . urlencode($message));
            exit();

        } catch (PDOException $e) {
            $error = "Database error: Could not update order status.";
        }
    } else {
        $error = "Invalid order ID or status provided.";
    }
}

// --- 2. FETCH ALL ORDERS LOGIC ---
try {
    $sql = "
        SELECT 
            o.id, 
            o.total_amount, 
            o.status, 
            o.order_date,
            u.name as user_name
        FROM orders o
        JOIN users u ON o.user_id = u.id
        ORDER BY o.order_date DESC
    ";
    $stmt = $pdo->query($sql);
    $orders = $stmt->fetchAll();

} catch (PDOException $e) {
    $error = "Database error: Could not fetch orders list.";
    $orders = [];
}

$status_options = ['Pending', 'Shipped', 'Delivered', 'Cancelled'];
?>

<h2 class="mb-4 text-white">Manage Customer Orders</h2>

<?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-success"><?= htmlspecialchars($_GET['msg']) ?></div>
<?php endif; ?>
<?php if (isset($error)): ?>
    <div class="alert alert-danger"><?= $error ?></div>
<?php endif; ?>

<div class="card card-dark shadow">
    <div class="card-body">
        <?php if (count($orders) > 0): ?>
            <div class="table-responsive">
                <table class="table table-dark table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Date</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $order): ?>
                            <tr>
                                <td><?= $order['id'] ?></td>
                                <td><?= htmlspecialchars($order['user_name']) ?></td>
                                <td><?= date('Y-m-d H:i', strtotime($order['order_date'])) ?></td>
                                <td>₹<?= number_format($order['total_amount'], 2) ?></td>
                                
                                <td>
                                    <span class="badge 
                                        <?php 
                                            if ($order['status'] == 'Delivered') echo 'bg-success'; 
                                            elseif ($order['status'] == 'Shipped') echo 'bg-warning text-dark'; 
                                            else echo 'bg-danger'; 
                                        ?>">
                                        <?= $order['status'] ?>
                                    </span>
                                </td>
                                <td>
                                    <form action="orders.php" method="POST" class="d-flex">
                                        <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                                        <select name="new_status" class="form-select form-select-sm me-2 card-dark text-white border-secondary">
                                            <?php foreach ($status_options as $status): ?>
                                                <option value="<?= $status ?>" <?= ($order['status'] == $status) ? 'selected' : ''; ?>>
                                                    <?= $status ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                        <button type="submit" name="update_status" class="btn btn-sm btn-light">Update</button>
                                    </form>
                                    </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="text-center">No orders have been placed yet.</p>
        <?php endif; ?>
    </div>
</div>

<?php 
include 'footer.php'; 
?>