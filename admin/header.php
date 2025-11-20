<?php
session_start();
require_once '../config/db.php'; 

// --- SECURITY CHECK ---
// Redirect if not logged in as Admin
if (!isset($_SESSION['admin_id']) || $_SESSION['admin_role'] !== 'admin') {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" 
        rel="stylesheet">
    <style>
        body { background-color: #121212; color: #f4f4f4; }
        .sidebar { height: 100vh; width: 250px; position: fixed; z-index: 1; top: 0; left: 0; background-color: #1f1f1f; padding-top: 20px; box-shadow: 2px 0 5px rgba(0,0,0,0.5); }
        .sidebar a { padding: 15px 15px; text-decoration: none; font-size: 18px; color: #bbb; display: block; border-left: 5px solid transparent; }
        .sidebar a:hover, .sidebar a.active { background-color: #343a40; color: #fff; border-left: 5px solid #e74c3c; }
        .content { margin-left: 250px; padding: 30px; }
        .card-dark { background-color: #222; color: #f4f4f4; border: 1px solid #333; }
        .table-dark { background-color: #1f1f1f; color: #f4f4f4; border-color: #333; }
    </style>
</head>
<body>

<div class="sidebar">
    <h2 class="text-white text-center mb-4">ADMIN CONTROL</h2>
    <a href="dashboard.php" class="<?= (basename($_SERVER['PHP_SELF']) == 'dashboard.php') ? 'active' : ''; ?>">Dashboard</a>
    <a href="products.php" class="<?= (basename($_SERVER['PHP_SELF']) == 'products.php') ? 'active' : ''; ?>">Manage Products</a>
    <a href="orders.php" class="<?= (basename($_SERVER['PHP_SELF']) == 'orders.php') ? 'active' : ''; ?>">Manage Orders</a>
    <a href="../auth/logout.php" class="text-danger">Logout</a>
</div>

<div class="content">