<?php
// --- START: PHP Error Reporting for Debugging ---
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
// --- END: PHP Error Reporting for Debugging ---

session_start();
require_once '../config/db.php'; 

$error = '';

if (isset($_POST['login_btn'])) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // 1. Fetch user data, including the 'role'
    $sql = "SELECT id, name, password, role FROM users WHERE email = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        
        // 2. CRUCIAL: Check if the user's role is 'admin'
        if ($user['role'] === 'admin') {
            $_SESSION['admin_id'] = $user['id'];
            $_SESSION['admin_name'] = $user['name'];
            $_SESSION['admin_role'] = $user['role'];
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Access denied. You are not an administrator.";
        }
    } else {
        $error = "Invalid email or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login</title>
    <style>
        /* Simple styling for admin login */
        body { font-family: Arial, sans-serif; background-color: #333; color: #fff; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        form { background: #222; padding: 30px; border-radius: 8px; box-shadow: 0 0 15px rgba(0, 0, 0, 0.5); width: 350px; }
        h2 { text-align: center; color: #fff; }
        input[type="email"], input[type="password"] { width: 100%; padding: 10px; margin: 10px 0; border: none; border-radius: 4px; box-sizing: border-box; background: #444; color: #fff; }
        button { background-color: #e74c3c; color: white; padding: 12px; border: none; border-radius: 4px; cursor: pointer; width: 100%; font-weight: bold; }
        .error { color: #f39c12; margin-top: 15px; text-align: center; }
    </style>
</head>
<body>
<form action="login.php" method="POST">
    <h2>Admin Login</h2>
    
    <label for="email">Email:</label>
    <input type="email" id="email" name="email" required>

    <label for="password">Password:</label>
    <input type="password" id="password" name="password" required>

    <button type="submit" name="login_btn">Log In</button>

    <?php if (!empty($error)): ?>
        <p class="error"><?= $error ?></p>
    <?php endif; ?>
</form>
</body>
</html>