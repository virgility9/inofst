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

    // file_get_contents() fails on XAMPP when PHP cannot open HTTPS URLs,
    // so verify through cURL instead and handle a failed request gracefully.
    $ch = curl_init($recaptcha_url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    $recaptcha_verify = curl_exec($ch);
    curl_close($ch);
    $recaptcha_data = $recaptcha_verify ? json_decode($recaptcha_verify) : null;

    if (!$recaptcha_data) {
        $error_message = "Could not reach the CAPTCHA server. Please try again.";
    } elseif (!$recaptcha_data->success) {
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
                $_SESSION['user_id'] = $stmt->insert_id;
                $_SESSION['username'] = $username;

                $logStmt = $conn->prepare("INSERT INTO user_activity (username, activity_type, activity_time) VALUES (?, 'Registered', NOW())");
                $logStmt->bind_param("s", $username);
                $logStmt->execute();
                $logStmt->close();

                $success_message = "Registration complete! You may now log in.";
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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="css/app.css">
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
<body class="auth">
    <div class="auth-card">
        <div class="auth-brand">
            <div class="auth-mark">IN</div>
            <div class="auth-name">INOFST</div>
            <div class="auth-sub">Inventory of Stacks</div>
        </div>
        <h1>Register</h1>
        <form method="POST">
            <div class="field">
                <label for="username">Username</label>
                <input type="text" name="username" id="username" placeholder="you@example.com" required>
            </div>

            <div class="field">
                <label for="password">Password</label>
                <div class="password-wrap">
                    <input type="text" id="password" name="password" placeholder="Password" required>
                </div>
                <button type="button" class="btn btn-outline btn-sm" style="margin-top: 8px;" onclick="generatePassword()">Generate</button>
            </div>

            <div class="field">
                <label>Gender</label>
                <div class="radio-row">
                    <label><input type="radio" name="gender" value="Male" required> Male</label>
                    <label><input type="radio" name="gender" value="Female"> Female</label>
                    <label><input type="radio" name="gender" value="Alugbati"> Alugbati</label>
                </div>
            </div>

            <div class="field">
                <label for="bday">Birthday</label>
                <input type="date" name="bday" id="bday" required>
            </div>

            <div class="field">
                <div class="g-recaptcha" data-sitekey="6LeDJgorAAAAAA672fCU97hwG8uheieYW6odDevr"></div>
            </div>

            <button type="submit" class="btn btn-block">Register</button>

            <?php if ($success_message): ?>
                <p class="banner banner-success"><?= $success_message ?></p>
            <?php elseif ($error_message): ?>
                <p class="banner banner-error"><?= $error_message ?></p>
            <?php endif; ?>
        </form>
        <div class="auth-links">
            <p>Already have an account? <a href="index.php">Log in here</a></p>
        </div>
    </div>
</body>
</html>
