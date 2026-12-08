<?php
include 'auth.php';
require_role(ROLE_ADMIN);
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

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
    header("Location: log_history.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Activity Log</title>
    <link rel="stylesheet" href="css/app.css">
</head>
<body>
<div class="layout">
    <?php $active_nav = 'logs'; include 'sidebar.php'; ?>

    <div class="main">
        <header class="topbar">
            <h1>User Activity Logs</h1>
            <div class="topbar-user">
                <span class="user-chip"><?= htmlspecialchars(current_username()) ?> <span class="badge badge-role"><?= role_label(current_role()) ?></span></span>
                <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
            </div>
        </header>

        <main class="content">
            <div class="toolbar">
                <form method="POST" onsubmit="return confirmDelete()" class="toolbar" style="margin-bottom: 0;">
                    <button class="btn" type="submit" name="export">Export to Excel</button>
                    <button class="btn btn-danger" type="submit" name="delete_logs">Delete All Logs</button>
                </form>
            </div>

            <?php
            $result = $conn->query("SELECT * FROM user_activity ORDER BY activity_time DESC");
            ?>
            <?php if ($result->num_rows === 0): ?>
                <p class="empty">No activity records found.</p>
            <?php else: ?>
                <div class="table-wrap">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Username</th>
                                <th>Activity</th>
                                <th>Date &amp; Time</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $result->fetch_assoc()):
                                $username = htmlspecialchars($row['username']);
                                $activity = htmlspecialchars($row['activity_type']);
                                $activity_time = htmlspecialchars($row['activity_time']);

                                $badgeClass = '';
                                if ($activity === 'Logged In') {
                                    $badgeClass = 'badge-login';
                                } elseif ($activity === 'Logged out') {
                                    $badgeClass = 'badge-logout';
                                } elseif ($activity === 'Registered') {
                                    $badgeClass = 'badge-registered';
                                }

                                $formattedDate = date('F j, Y g:i A', strtotime($activity_time));
                            ?>
                                <tr>
                                    <td><?= $username ?></td>
                                    <td><span class="badge <?= $badgeClass ?>"><?= $activity ?></span></td>
                                    <td><?= $formattedDate ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </main>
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
