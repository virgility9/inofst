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
            header("Location: forgotpass.php"); // If session is lost, restart
            exit;
        }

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
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Forgot Password</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Forgot Password</h2>

        <?php if ($error_message) echo "<p class='error-message'>$error_message</p>"; ?>
        <?php if ($success_message) echo "<p class='success-message'>$success_message</p>"; ?>

        <?php if ($step == 1): ?>
            <!-- Step 1: Ask for Username -->
            <form method="POST">
                <input type="text" name="username" placeholder="Enter your username" required>
                <button type="submit">Proceed</button>
            </form>
        <?php elseif ($step == 2): ?>
            <!-- Step 2: Reset Password -->
            <form method="POST">
                <input type="password" name="password" placeholder="Enter new password" required>
                <button type="submit">Reset Password</button>
            </form>
        <?php endif; ?>

        <p><a href="index.php">Back to Login</a></p>
    </div>

    <style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
} 

body {
    font-family: Arial, sans-serif;
    background-image: url(image.png);
    background-size: cover;
    background-position: center;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    background-color: #333;
    margin: 0;
}

.container {
    background-color: #fff;
    padding: 30px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    border-radius: 8px;
    width: 100%;
    max-width: 400px;
    text-align: center;
}

h2 {
    margin-bottom: 20px;
    color: #333;
    font-size: 24px;
}

input[type="text"], input[type="password"] {
    width: 100%;
    padding: 12px;
    margin: 10px 0;
    border: 2px solid #ddd;
    border-radius: 4px;
    transition: border-color 0.3s ease;
    font-size: 16px;
}

input[type="text"]:focus, input[type="password"]:focus {
    border-color: #007BFF;
    outline: none;
}

.error-message {
    color: #ff4d4d;
    background-color: #ffe6e6;
    border: 1px solid #ff4d4d;
    padding: 10px;
    border-radius: 4px;
    margin-top: 10px;
    font-size: 16px;
    text-align: center;
    width: 100%;
}

button {
    width: 100%;
    padding: 12px;
    background-color: #4CAF50;
    color: #fff;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-size: 16px;
    transition: background-color 0.3s ease;
}

button:hover {
    background-color: #f4f800;
}

p {
    display: block;
    margin-block-start: 1em;
    margin-block-end: 1em;
    margin-inline-start: 0px;
    margin-inline-end: 0px;
    unicode-bidi: isolate;
    padding: 10px;
}

a {
    color: #007BFF;
    text-decoration: none;
    transition: color 0.3s ease;
}

a:hover {
    color: #0056b3;
}

</style>

</body>
</html>
