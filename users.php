<?php
include 'auth.php';
require_role(ROLE_ADMIN);
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

$message = '';
$error_message = '';
$allowed_roles = [ROLE_ADMIN, ROLE_STOCK_MANAGER, ROLE_USER];

if (isset($_POST['change_role'])) {
    $id = intval($_POST['id']);
    $new_role = $_POST['role'] ?? '';
    if (!in_array($new_role, $allowed_roles, true)) {
        $error_message = "Invalid role.";
    } elseif ($id === intval($_SESSION['user_id'] ?? 0)) {
        $error_message = "You cannot change your own role.";
    } else {
        $stmt = $conn->prepare("UPDATE users SET role = ? WHERE id = ?");
        $stmt->bind_param("si", $new_role, $id);
        $stmt->execute();
        $stmt->close();
        $message = "Role updated.";
    }
}

if (isset($_POST['delete_user'])) {
    $id = intval($_POST['id']);
    if ($id === intval($_SESSION['user_id'] ?? 0)) {
        $error_message = "You cannot delete your own account.";
    } else {
        $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
        $message = "User deleted.";
    }
}

$result = $conn->query("SELECT id, username, gender, bday, role FROM users ORDER BY username ASC");
$active_nav = 'users';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users</title>
    <link rel="stylesheet" href="css/app.css">
</head>
<body>
<div class="layout">
    <?php include 'sidebar.php'; ?>

    <div class="main">
        <header class="topbar">
            <h1>Users</h1>
            <div class="topbar-user">
                <span class="user-chip"><?= htmlspecialchars(current_username()) ?> <span class="badge badge-role"><?= role_label(current_role()) ?></span></span>
                <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
            </div>
        </header>

        <main class="content">
            <?php if ($message): ?>
                <p class="banner banner-success"><?= $message ?></p>
            <?php endif; ?>
            <?php if ($error_message): ?>
                <p class="banner banner-error"><?= $error_message ?></p>
            <?php endif; ?>

            <?php if ($result->num_rows === 0): ?>
                <p class="empty">No users found.</p>
            <?php else: ?>
                <div class="table-wrap">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Username</th>
                                <th>Gender</th>
                                <th>Birthday</th>
                                <th>Role</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?= htmlspecialchars($row['username']) ?></td>
                                    <td><?= htmlspecialchars($row['gender'] ?? '') ?></td>
                                    <td><?= $row['bday'] ? date('F j, Y', strtotime($row['bday'])) : '' ?></td>
                                    <td><span class="badge badge-role"><?= role_label($row['role']) ?></span></td>
                                    <td>
                                        <div class="action-row">
                                            <form method="POST" action="" class="row-form">
                                                <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                                <select name="role" aria-label="Role for <?= htmlspecialchars($row['username']) ?>">
                                                    <?php foreach ($allowed_roles as $role_option): ?>
                                                        <option value="<?= $role_option ?>" <?= $row['role'] === $role_option ? 'selected' : '' ?>><?= role_label($role_option) ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                                <button type="submit" name="change_role" class="btn btn-sm">Save</button>
                                            </form>
                                            <form method="POST" action="" onsubmit="return confirm('Delete this user?');">
                                                <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                                <button type="submit" name="delete_user" class="btn btn-danger btn-sm">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
            <p class="hint">New accounts register as User. Promote them here to Stock Manager or Admin.</p>
        </main>
    </div>
</div>
</body>
</html>
