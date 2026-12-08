<?php
include 'auth.php';
require_role(ROLE_ADMIN, ROLE_STOCK_MANAGER);
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

if (isset($_POST['delete'])) {
    $id = intval($_POST['id']);
    $stmt = $conn->prepare("UPDATE archive SET status = 'deleted' WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
}

if (isset($_POST['restore'])) {
    $id = intval($_POST['id']);
    $stmt = $conn->prepare("SELECT * FROM archive WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $item = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($item) {
        $stmt = $conn->prepare("INSERT INTO inventory (item_name, item_type, quantity, price, image_path) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssids", $item['item_name'], $item['item_type'], $item['quantity'], $item['price'], $item['image_path']);
        $stmt->execute();
        $stmt->close();

        $stmt = $conn->prepare("DELETE FROM archive WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
    }
}

$result = $conn->query("SELECT * FROM archive WHERE status != 'deleted' ORDER BY archived_at DESC");
$active_nav = 'archive';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Archived</title>
    <link rel="stylesheet" href="css/app.css">
</head>
<body>
<div class="layout">
    <?php include 'sidebar.php'; ?>

    <div class="main">
        <header class="topbar">
            <h1>Archived Items</h1>
            <div class="topbar-user">
                <span class="user-chip"><?= htmlspecialchars(current_username()) ?> <span class="badge badge-role"><?= role_label(current_role()) ?></span></span>
                <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
            </div>
        </header>

        <main class="content">
            <?php if ($result->num_rows === 0): ?>
                <p class="empty">No archived items.</p>
            <?php else: ?>
                <div class="table-wrap">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Image</th>
                                <th>Item Name</th>
                                <th>Type</th>
                                <th>Quantity</th>
                                <th>Price</th>
                                <th>Archived At</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td>
                                        <?php if (!empty($row['image_path'])): ?>
                                            <img src="<?= $row['image_path'] ?>" alt="" class="thumb">
                                        <?php else: ?>
                                            <span class="no-image">No image</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= htmlspecialchars($row['item_name']) ?></td>
                                    <td><?= htmlspecialchars($row['item_type']) ?></td>
                                    <td><?= $row['quantity'] ?></td>
                                    <td>₱<?= number_format($row['price'], 2) ?></td>
                                    <td>
                                        <?php
                                        $date = date_create($row['archived_at']);
                                        echo date_format($date, 'F j, Y');
                                        ?>
                                    </td>
                                    <td>
                                        <div class="action-row">
                                            <form method="POST" action="">
                                                <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                                <button type="submit" name="restore" class="btn btn-info btn-sm">Restore</button>
                                            </form>
                                            <form method="POST" action="" onsubmit="return confirm('Delete this archived item?');">
                                                <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                                <button type="submit" name="delete" class="btn btn-danger btn-sm">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </main>
    </div>
</div>
</body>
</html>
