<?php
include 'db.php';
session_start();

$error_message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Check for the '@' symbol in the username
    if (strpos($username, '@') === false) {
        $error_message = "Username must contain an '@' symbol.";    
    } else {
        // Prepare and execute the SQL query to get user data
        $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            
            // Verify the password
            if (password_verify($password, $user['password'])) {
                // Store username and role in session
                $_SESSION['username'] = $username;
                $_SESSION['role'] = $user['role']; // Assuming 'role' column exists in the users table

                // Log login activity (only here)
                $logStmt = $conn->prepare("INSERT INTO user_activity (username, activity_type, activity_time) VALUES (?, 'Logged In', NOW())");
                $logStmt->bind_param("s", $username);
                $logStmt->execute();
                $logStmt->close();

                // Redirect based on user role
                if ($user['role'] == 'admin') {
                    header('Location: admin.php');
                } else {
                    header('Location: user.php');
                }
                exit;
            } else {
                $error_message = "Incorrect password.";
            }
        } else {
            $error_message = "No user found.";
        }
        $stmt->close();
    }
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Log In</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="css/style3.css">
    <script>
        function togglePassword() {
            const pw = document.getElementById("password");
            const eye = document.getElementById("eye-icon");
            pw.type = pw.type === "password" ? "text" : "password";
            eye.src = pw.type === "password" ? "eye/eye2.png" : "eye/eye1.png";
        }
    </script>
</head>
<body>
    <div class="login-form container">
        <h2>Log In</h2>
        <form method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <div class="password-container">
                <input type="password" name="password" id="password" placeholder="Password" required>
                <img src="eye/eye2.png" id="eye-icon" onclick="togglePassword()" alt="eye">
            </div>
            <button type="submit">Log In</button>
        </form>
        <?php if ($error_message): ?>
            <p class="error-message"><?= $error_message ?></p>
        <?php endif; ?>
        <p>Don't have an account? <a href="register.php">Register here</a></p>
        <p>Password forgotten? <a href="forgot_password.php">Forgot Password</a></p>
    </div>
</body>
<style>
body {
    background-color: #333;
    font-family: Arial, sans-serif;
    background-image: url("bg/image.png");
    background-size: cover;
    background-position: center;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    margin: 0;
}
</style>
</html>


