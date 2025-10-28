<?php
session_start();

// ✅ FIXED: make sure this file exists in the SAME folder as signup.php
include __DIR__ . '/db_connect.php';

$error_message = '';
$success_message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $confirm = trim($_POST['confirm']);
    $email = trim($_POST['email']);
    // Validation
    if (empty($username) || empty($password) || empty($confirm)) {
        $error_message = "All fields are required.";
    } elseif ($password !== $confirm) {
        $error_message = "Passwords do not match.";
    } else {
        // Hash password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Check if username already exists
        $check = "SELECT * FROM users WHERE username = '$username'";
        $result = $conn->query($check);

        if ($result && $result->num_rows > 0) {
            $error_message = "Username already exists. Please choose another.";
        } else {
            // ✅ Insert new user into database
            $sql = "INSERT INTO users (username,email, password) VALUES ('$username','$email', '$hashed_password')";

            if ($conn->query($sql) === TRUE) {
                header('Location: login.php');
            } else {
                $error_message = "Database error: " . $conn->error;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signup - Trimly</title>
    <link rel="stylesheet" href="signupstyle.css">
</head>
<body>
<div class="signup-container">
    <h2>Sign Up</h2>
    <?php if ($error_message): ?>
        <div class="error-message"><?php echo $error_message; ?></div>
    <?php elseif ($success_message): ?>
        <div class="success-message"><?php echo $success_message; ?></div>
    <?php endif; ?>

    <form action="signup.php" method="POST">
        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" required>
        </div>
         <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
        </div>
        <div class="form-group">
            <label for="confirm">Confirm Password</label>
            <input type="password" id="confirm" name="confirm" required>
        </div>
        <button type="submit" class="submit-btn">Sign Up</button>
    </form>

    <div class="switch-section">
        Already have an account? <a href="login.php">Login here</a>
    </div>
</div>
</body>
</html>
