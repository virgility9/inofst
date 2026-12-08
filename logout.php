<?php
session_start();
include 'db.php';

if (isset($_SESSION['username'])) {
    $username = $_SESSION['username'];
    $activity = 'Logged out';

    $sql = "INSERT INTO user_activity (username, activity_type, activity_time) VALUES (?, ?, NOW())";
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param("ss", $username, $activity);
        $stmt->execute();
        $stmt->close();
    }
}

// Destroy session fully
session_unset();
session_destroy();

// Expire the session cookie
setcookie(session_name(), '', time() - 3600, '/');

header("Location: index.php");
exit;
?>
