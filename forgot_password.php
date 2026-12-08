<?php
include 'db.php';
session_start();
$error_message = "";
$success_message = "";
$step = 1; // Step 1: Enter Username

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["username"])) {
        // Step 1: Check if the username exists
        $username = $_POST['username'];

        $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            // Proceed to Step 2: Show Reset Password Form
            $_SESSION['reset_username'] = $username;
            $step = 2;
        } else {
            $error_message = "No account found with this username.";
        }
        $stmt->close();
    } elseif (isset($_POST["password"])) {
        // Step 2: Reset Password
        if (!isset($_SESSION['reset_username'])) {
            header("Location: forgot_password.php"); // If session is lost, restart
            exit;
        }

        if ($_POST["password"] !== ($_POST["confirm_password"] ?? '')) {
            $error_message = "Passwords do not match.";
            $step = 2;
        } else {
            $new_password = password_hash($_POST["password"], PASSWORD_DEFAULT);
            $username = $_SESSION['reset_username'];

            $stmt = $conn->prepare("UPDATE users SET password = ? WHERE username = ?");
            $stmt->bind_param("ss", $new_password, $username);
            if ($stmt->execute()) {
                $success_message = "Your password has been reset successfully.";
                unset($_SESSION['reset_username']); // Clear session after reset
                $step = 1;
            } else {
                $error_message = "Error resetting password. Try again.";
            }
            $stmt->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password</title>
    <link rel="stylesheet" href="css/app.css">
</head>
<body class="auth">
    <div class="auth-card">
        <div class="auth-brand">
            <div class="auth-mark">IN</div>
            <div class="auth-name">INOFST</div>
            <div class="auth-sub">Inventory of Stacks</div>
        </div>
        <h1>Forgot Password</h1>

        <?php if ($error_message): ?>
            <p class="banner banner-error"><?= $error_message ?></p>
        <?php endif; ?>
        <?php if ($success_message): ?>
            <p class="banner banner-success"><?= $success_message ?></p>
        <?php endif; ?>

        <?php if ($step == 1): ?>
            <form method="POST">
                <div class="field">
                    <label for="username">Username</label>
                    <input type="text" name="username" id="username" placeholder="Enter your username" required>
                </div>
                <button type="submit" class="btn btn-block">Proceed</button>
            </form>
        <?php elseif ($step == 2): ?>
            <form method="POST">
                <div class="field">
                    <label for="password">New password</label>
                    <input type="password" name="password" id="password" placeholder="Enter new password" required>
                </div>
                <div class="field">
                    <label for="confirm_password">Confirm new password</label>
                    <input type="password" name="confirm_password" id="confirm_password" placeholder="Repeat new password" required>
                </div>
                <button type="submit" class="btn btn-block">Reset Password</button>
            </form>
        <?php endif; ?>

        <div class="auth-links">
            <p><a href="index.php">Back to Login</a></p>
        </div>
    </div>
</body>
</html>
