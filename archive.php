<?php
include 'db.php';

if (isset($_POST['delete'])) {
    $id = $_POST['id'];
    $conn->query("UPDATE archive SET status = 'deleted' WHERE id = $id");
}

if (isset($_POST['restore'])) {
    $id = $_POST['id'];
    $item = $conn->query("SELECT * FROM archive WHERE id = $id")->fetch_assoc();

    if ($item) {
        $stmt = $conn->prepare("INSERT INTO inventory (item_name, item_type, quantity, price, image_path) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssids", $item['item_name'], $item['item_type'], $item['quantity'], $item['price'], $item['image_path']);
        $stmt->execute();

        $conn->query("DELETE FROM archive WHERE id = $id");
    }
}

$result = $conn->query("SELECT * FROM archive WHERE status != 'deleted' ORDER BY archived_at DESC");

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
    <aside class="sidebar">
        <div class="sidebar-logo"><img src="uploads/kapoy.jpg" alt="Logo"></div>
        <nav>
            <a href="admin.php">Inventory</a>
            <a href="archive.php" class="active">Archive</a>
            <a href="log_history.php">User Log</a>
        </nav>
    </aside>

    <div class="main">
        <header class="topbar">
            <h1>Archived Items</h1>
            <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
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
                                        <form method="POST" action="" style="display: inline-block;">
                                            <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                            <button type="submit" name="restore" class="btn btn-info btn-sm">Restore</button>
                                        </form>
                                        <form method="POST" action="" style="display: inline-block;">
                                            <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                            <button type="submit" name="delete" class="btn btn-danger btn-sm">Delete</button>
                                        </form>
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
