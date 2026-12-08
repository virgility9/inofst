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
    <title>Archived</title>
    <link rel="stylesheet" href="css/archive.css">
</head>
<body>
<div class="main-content">
    <!-- Header -->
    <header>
        <div class="header-container">
            <h1>...................ㅤㅤㅤ  Archived Items</h1>
            <nav>
                <ul>
                    <li>
                        <a href="index.php">
                        <button style="cursor: pointer; padding: 8px 16px; border: none; background-color: #ff4d4d; color: white; border-radius: 5px;">Logout</button>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Sidebar + Content -->
    <div style="display: flex;">
        <!-- Sidebar -->
        <div class="sidebar">
            <h2><img src="uploads/kapoy.jpg" alt="Logo" style="width:100%; border-radius:50%;"></h2>
            <ul>
                <li><a href="admin.php">ㅤㅤㅤInventoryㅤㅤㅤ</a></li>
                <li><a href="archive.php">ㅤㅤㅤArchiveㅤㅤㅤ</a></li>
                <li><a href="log_history.php">ㅤㅤㅤUser Logㅤㅤㅤ</a></li>
            </ul>
        </div>

        <!-- Archive Table UI -->
        <main style="flex: 1; padding: 25px;">
            <table class="archive-table">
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
                                <img src="<?= $row['image_path'] ?>" alt="Item Image" style="width: 80px; height: 80px; object-fit: cover; border-radius: 5px;">
                            <?php else: ?>
                                No Image
                            <?php endif; ?>
                        </td>
                        <td><?= $row['item_name'] ?></td>
                        <td><?= $row['item_type'] ?></td>
                        <td><?= $row['quantity'] ?></td>
                        <td>₱<?= number_format($row['price'], 2) ?></td>
                        <td>
                            <?php
                            $date = date_create($row['archived_at']);
                            echo date_format($date, 'F j, Y'); 
                            ?>
                        </td>   
                        <td>
                            <form method="POST" action="" style="display:inline-block;">
                                <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                <button type="submit" name="restore" style="background-color: #007bff;">Restore</button>
                            </form>
                            <form method="POST" action="" style="display:inline-block;">
                                <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                <button type="submit" name="delete" style="background-color: #dc3545;">Delete</button>
                            </form>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </main>
    </div>
</div>
</body>
</html>
