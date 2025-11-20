<?php
// Start a PHP session to store user login status
session_start();

// 1. Include the database connection
require_once '../config/db.php';

$error = ''; // Error message

// 2. Check if the form was submitted
if (isset($_POST['login_btn'])) {
    
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = "Please enter both email and password.";
    } else {
        // 3. Retrieve user data using PREPARED STATEMENT
        // We select all fields, especially the HASHED PASSWORD
        $sql = "SELECT id, name, password, role FROM users WHERE email = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        // 4. Check if user exists
        if ($user) {
            // 5. Verify the password using password_verify()
            // This compares the plain password with the HASHED password from the DB
            if (password_verify($password, $user['password'])) {
                
                // Login SUCCESSFUL!
                // 6. Store user data in the session (for tracking login status)
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_role'] = $user['role']; 
                
                // 7. Redirect the user to the main product page
                header("Location: ../index.php"); 
                exit();
                
            } else {
                // Password incorrect
                $error = "Invalid email or password.";
            }
        } else {
            // Email not found
            $error = "Invalid email or password.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Login</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        form { max-width: 400px; margin: 0 auto; padding: 20px; border: 1px solid #ccc; border-radius: 5px; }
        input[type="email"], input[type="password"] { width: 100%; padding: 10px; margin: 8px 0; display: inline-block; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { background-color: #007bff; color: white; padding: 10px 15px; margin: 8px 0; border: none; border-radius: 4px; cursor: pointer; width: 100%; }
        .message { color: green; margin-top: 10px; }
        .error { color: red; margin-top: 10px; }
    </style>
</head>
<body>

<form action="login.php" method="POST">
    <h2>Login to your Account</h2>
    
    <label for="email">Email:</label>
    <input type="email" id="email" name="email" required>

    <label for="password">Password:</label>
    <input type="password" id="password" name="password" required>

    <button type="submit" name="login_btn">Login</button>

    <p>Don't have an account? <a href="signup.php">Register here</a></p>

    <?php if (!empty($error)): ?>
        <p class="error"><?= $error ?></p>
    <?php endif; ?>
</form>

</body>
</html>