<?php
include 'db.php';
session_start();

$error_message = '';
$success_message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $gender = $_POST['gender'];
    $bday = $_POST['bday'];

    $recaptcha_secret = "6LeDJgorAAAAAGaguPbNgKrKVfRyvmpU_TmIu7Gu";
    $recaptcha_response = $_POST['g-recaptcha-response'];
    $recaptcha_url = "https://www.google.com/recaptcha/api/siteverify?secret=$recaptcha_secret&response=$recaptcha_response";

    $recaptcha_verify = file_get_contents($recaptcha_url);
    $recaptcha_data = json_decode($recaptcha_verify);

    if (!$recaptcha_data->success) {
        $error_message = "CAPTCHA verification failed.";
    } elseif (strpos($username, '@') === false) {
        $error_message = "Username must contain an '@' symbol.";
    } else {
        // Default role: 'user'
        $default_role = 'user';

        $stmt = $conn->prepare("INSERT INTO users (username, password, gender, bday, role) VALUES (?, ?, ?, ?, ?)");
        if ($stmt) {
            $stmt->bind_param("sssss", $username, $password, $gender, $bday, $default_role);

            if ($stmt->execute()) {
                $_SESSION['username'] = $username;

                $logStmt = $conn->prepare("INSERT INTO user_activity (username, activity_type, activity_time) VALUES (?, 'Registered', NOW())");
                $logStmt->bind_param("s", $username);
                $logStmt->execute();
                $logStmt->close();

                $success_message = "✅ Registration complete! You may now log in.";
            } else {
                $error_message = "Error: " . $stmt->error;
            }
            $stmt->close();
        } else {
            $error_message = "Error in SQL preparation: " . $conn->error;
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="css/style2.css">
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <script>
        function generatePassword() {
            const chars = "0123456789";
            let password = "";
            for (let i = 0; i < 4; i++) {
                password += chars.charAt(Math.floor(Math.random() * chars.length));
            }
            document.getElementById("password").value = password;
        }
    </script>
</head>
<body>
    <div class="register-form container">
        <h2>Register</h2>
        <form method="POST">
            <input type="text" name="username" placeholder="Username (must include @)" required>

            <div class="password-container">
                <input type="text" id="password" name="password" placeholder="Password" required>
                <button type="button" onclick="generatePassword()">Generate</button>
            </div>

            <label>Gender:</label>
            <div class="gender-options">
                <input type="radio" name="gender" value="Male" required> Male
                <input type="radio" name="gender" value="Female"> Female
                <input type="radio" name="gender" value="Alugbati"> Alugbati
            </div>

            <input type="date" name="bday" required>

            <div class="g-recaptcha" data-sitekey="6LeDJgorAAAAAA672fCU97hwG8uheieYW6odDevr"></div>

            <button type="submit">Register</button>

            <?php if ($success_message): ?>
                <p class="success-message"><?= $success_message ?></p>
            <?php elseif ($error_message): ?>
                <p class="error-message"><?= $error_message ?></p>
            <?php endif; ?>

        </form>
        <?php if ($error_message): ?>
            <p class="error-message"><?= $error_message ?></p>
        <?php endif; ?>
        <p>Already have an account? <a href="index.php">Log in here</a></p>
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
