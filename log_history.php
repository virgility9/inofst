<?php
include 'db.php';

if (isset($_POST['export'])) {
    header("Content-Type: text/csv");
    header("Content-Disposition: attachment; filename=user_activity.csv");

    echo "Username,Activity,Date & Time\n";

    $result = $conn->query("SELECT * FROM user_activity ORDER BY activity_time DESC");
    while ($row = $result->fetch_assoc()) {
        $formattedDate = date('F j, Y g:i A', strtotime($row['activity_time']));
        echo "{$row['username']},{$row['activity_type']},\"$formattedDate\"\n";
    }
    exit;
}

if (isset($_POST['delete_logs'])) {
    $conn->query("DELETE FROM user_activity");
    header("Location: users.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Activity Log</title>
    <link rel="stylesheet" href="css/users.css">
    <style>
        .logout-row td {
            color: red;
            font-weight: bold;
        }
    </style>
</head>
<body>
<div class="main-wrapper">
    <div class="sidebar">
        <h2><img src="uploads/kapoy.jpg" alt="Logo" style="width:100%; border-radius:50%;"></h2>
        <ul>
            <li><a href="admin.php">ㅤㅤㅤInventoryㅤㅤㅤ</a></li>
            <li><a href="archive.php">ㅤㅤㅤArchiveㅤㅤㅤ</a></li>
            <li><a href="log_history.php">ㅤㅤㅤUser Logㅤㅤㅤ</a></li>
        </ul>
    </div>

    <div class="activity-container">
        <h2>User Activity Logs</h2>
        <form method="POST" onsubmit="return confirmDelete()">
            <button class="export-btn" type="submit" name="export">Export to Excel</button>
            <button class="delete-btn" type="submit" name="delete_logs">Delete All Logs</button>
        </form>
        <table class="activity-table">
            <thead>
                <tr>
                    <th>Username</th>
                    <th>Activity</th>
                    <th>Date & Time</th>
                </tr>
            </thead>
            <tbody>
    <?php
    $result = $conn->query("SELECT * FROM user_activity ORDER BY activity_time DESC");
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $username = htmlspecialchars($row['username']);
            $activity = htmlspecialchars($row['activity_type']);
            $activity_time = htmlspecialchars($row['activity_time']);

            // Match the activity types exactly as they are stored in the database
            $rowClass = '';
            if ($activity === 'Logged In') {
                $rowClass = 'login-row';
            } elseif ($activity === 'Logged out') {
                $rowClass = 'logout-row';
            } elseif ($activity === 'Registered') {
                $rowClass = 'registered-row';
            }

            // Format the date
            $formattedDate = date('F j, Y g:i A', strtotime($activity_time));

            echo "<tr class='{$rowClass}'>
        <td>{$username}</td>
        <td>
            <span style='color:" . 
                ($activity === 'Logged In' ? 'green' : 
                ($activity === 'Logged out' ? 'red' : 
                ($activity === 'Registered' ? 'blue' : 'black'))) . 
            "; font-weight: bold;'>
                {$activity}
            </span>
        </td>
        <td>{$formattedDate}</td>
    </tr>";
        }
    } else {
        echo "<tr><td colspan='3'>No activity records found</td></tr>";
    }
    ?>
</tbody>

        </table>
    </div>
</div>

<script>
    function confirmDelete() {
        const deleteButton = event.submitter;
        if (deleteButton.name === 'delete_logs') {
            return confirm("Are you sure you want to delete all user activity logs?");
        }
        return true;
    }
</script>
</body>
</html>
