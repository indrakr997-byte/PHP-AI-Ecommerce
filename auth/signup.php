<?php
// 1. Include the database connection
require_once '../config/db.php'; // The '../' is important to go up one directory (from auth/ to ecommerce_ai/)

$message = ''; 
$error = '';   

// 2. Check if the form was submitted
if (isset($_POST['register_btn'])) {
    
    // 3. Sanitize and validate inputs
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($name) || empty($email) || empty($password)) {
        $error = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format.";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters long.";
    } else {
        
        // 4. HASH THE PASSWORD (Security is priority!)
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $role = 'user'; // Default role is 'user'

        // 5. Check if email already exists
        $stmt_check = $pdo->prepare("SELECT COUNT(*) FROM users WHERE email = ?");
        $stmt_check->execute([$email]);
        $email_exists = $stmt_check->fetchColumn();

        if ($email_exists) {
            $error = "This email is already registered.";
        } else {
            // 6. Insert user into database
            $sql = "INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            
            try {
                $stmt->execute([$name, $email, $hashed_password, $role]);
                $message = "Registration successful! You can now log in.";
                // Clear the form data
                $_POST = array(); 
            } catch (PDOException $e) {
                $error = "Database error: Could not register user.";
                // In production, log error_log($e->getMessage());
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Registration</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        form { max-width: 400px; margin: 0 auto; padding: 20px; border: 1px solid #ccc; border-radius: 5px; }
        input[type="text"], input[type="email"], input[type="password"] { width: 100%; padding: 10px; margin: 8px 0; display: inline-block; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { background-color: #4CAF50; color: white; padding: 10px 15px; margin: 8px 0; border: none; border-radius: 4px; cursor: pointer; width: 100%; }
        .message { color: green; margin-top: 10px; }
        .error { color: red; margin-top: 10px; }
    </style>
</head>
<body>

<form action="signup.php" method="POST">
    <h2>Create Account</h2>

    <label for="name">Name:</label>
    <input type="text" id="name" name="name" required>

    <label for="email">Email:</label>
    <input type="email" id="email" name="email" required>

    <label for="password">Password:</label>
    <input type="password" id="password" name="password" required>

    <button type="submit" name="register_btn">Register</button>

    <p>Already have an account? <a href="login.php">Login here</a></p>
    
    <?php if (!empty($message)): ?>
        <p class="message"><?= $message ?></p>
    <?php endif; ?>
    <?php if (!empty($error)): ?>
        <p class="error"><?= $error ?></p>
    <?php endif; ?>
</form>

</body>
</html>