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
                // Store user id, username and role in session
                $_SESSION['user_id'] = $user['id'];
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
                } elseif ($user['role'] == 'stock_manager') {
                    header('Location: stock_manager.php');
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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log In</title>
    <link rel="stylesheet" href="css/app.css">
    <script>
        function togglePassword() {
            const pw = document.getElementById("password");
            const eye = document.getElementById("eye-icon");
            pw.type = pw.type === "password" ? "text" : "password";
            eye.src = pw.type === "password" ? "eye/eye2.png" : "eye/eye1.png";
        }
    </script>
</head>
<body class="auth">
    <div class="auth-card">
        <div class="auth-brand">
            <div class="auth-mark">IN</div>
            <div class="auth-name">INOFST</div>
            <div class="auth-sub">Inventory of Stacks</div>
        </div>
        <h1>Log In</h1>
        <form method="POST">
            <div class="field">
                <label for="username">Username</label>
                <input type="text" name="username" id="username" placeholder="you@example.com" required>
            </div>
            <div class="field">
                <label for="password">Password</label>
                <div class="password-wrap">
                    <input type="password" name="password" id="password" placeholder="Your password" required>
                    <button type="button" class="password-toggle" onclick="togglePassword()" aria-label="Show password">
                        <img src="eye/eye2.png" id="eye-icon" alt="">
                    </button>
                </div>
            </div>
            <button type="submit" class="btn btn-block">Log In</button>
        </form>
        <?php if ($error_message): ?>
            <p class="banner banner-error"><?= $error_message ?></p>
        <?php endif; ?>
        <div class="auth-links">
            <p>Don't have an account? <a href="register.php">Register here</a></p>
            <p>Password forgotten? <a href="forgot_password.php">Forgot Password</a></p>
        </div>
    </div>
</body>
</html>
