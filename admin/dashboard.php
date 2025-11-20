<?php
// --- START: PHP Error Reporting for Debugging ---
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
// --- END: PHP Error Reporting for Debugging ---

// Includes the header which handles session_start, db connection, and security check
include 'header.php'; 

// Fetch basic analytics data for the dashboard summary
try {
    // Total Orders Count
    $stmt_orders = $pdo->query("SELECT COUNT(*) FROM orders");
    $total_orders = $stmt_orders->fetchColumn();

    // Total Products Count
    $stmt_products = $pdo->query("SELECT COUNT(*) FROM products");
    $total_products = $stmt_products->fetchColumn();

    // Total Revenue (Sum of all total_amount from delivered orders)
    // NOTE: This assumes 'Delivered' is the status for calculated revenue
    $stmt_revenue = $pdo->query("SELECT SUM(total_amount) FROM orders WHERE status = 'Delivered'");
    // Use the null-coalescing operator (?? 0) to handle cases where SUM returns NULL
    $total_revenue = number_format($stmt_revenue->fetchColumn() ?? 0, 2); 

} catch (PDOException $e) {
    $error = "Error fetching dashboard data: " . $e->getMessage();
}

?>

<h2 class="mb-4 text-white">Admin Dashboard</h2>

<div class="welcome card card-dark mb-4 p-4 shadow-sm">
    <h2 class="text-white">Welcome, <?= htmlspecialchars($_SESSION['admin_name']) ?>!</h2>
    <p class="text-muted">This is your control panel for ECOMMERCE-AI.</p>
    <?php if (!empty($error)): ?><p class="alert alert-danger"><?= $error ?></p><?php endif; ?>
</div>

<div class="stats-grid">
    <div class="stat-card card-dark p-4 shadow-sm">
        <h3>Total Orders</h3>
        <p class="fs-1 text-danger"><?= $total_orders ?></p>
    </div>
    <div class="stat-card card-dark p-4 shadow-sm">
        <h3>Total Revenue</h3>
        <p class="fs-1 text-danger">₹<?= $total_revenue ?></p>
    </div>
    <div class="stat-card card-dark p-4 shadow-sm">
        <h3>Total Products</h3>
        <p class="fs-1 text-danger"><?= $total_products ?></p>
    </div>
</div>

<h3 class="mt-5 text-white">Quick Management</h3>
<div class="list-group">
    <a href="products.php" class="list-group-item list-group-item-action card-dark text-white border-secondary">Manage Products (Add/Edit/Delete)</a>
    <a href="orders.php" class="list-group-item list-group-item-action card-dark text-white border-secondary">View & Manage Orders (Update Status)</a>
</div>

<?php 
// Includes the footer which closes the content and HTML tags
include 'footer.php'; 
?>