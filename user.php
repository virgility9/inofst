<?php
include 'auth.php';
require_role(ROLE_USER);
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

$upload_dir = 'uploads/';
if (!file_exists($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

if (isset($_POST['add'])) {
    $item_name = $_POST['item_name'];
    $item_type = $_POST['item_type'];
    $quantity = intval($_POST['quantity']);
    $price = floatval($_POST['price']);

    if ($quantity < 0 || $price < 0) {
        echo "<script>alert('Quantity and Price cannot be negative.'); window.location='user.php';</script>";
        exit;
    }

    $image_path = '';
    if (!empty($_FILES['image']['name'])) {
        $image_name = basename($_FILES['image']['name']);
        $image_type = mime_content_type($_FILES['image']['tmp_name']);
        if (strpos($image_type, 'image/') === 0) {
            $target_file = $upload_dir . $image_name;
            if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
                $image_path = $target_file;
            } else {
                echo "<script>alert('Error uploading image!'); window.location='user.php';</script>";
                exit;
            }
        } else {
            echo "<script>alert('Only image files are allowed.'); window.location='user.php';</script>";
            exit;
        }
    }

    $stmt = $conn->prepare("INSERT INTO inventory (item_name, item_type, quantity, price, image_path) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssids", $item_name, $item_type, $quantity, $price, $image_path);
    $stmt->execute();
    $stmt->close();
    header('Location: user.php');
    exit;
}

$where = [];
if (isset($_GET['search']) && $_GET['search'] !== '') {
    $search_query = $conn->real_escape_string($_GET['search']);
    $where[] = "item_name LIKE '%$search_query%'";
}

if (isset($_GET['type']) && $_GET['type'] !== '') {
    $item_type = $conn->real_escape_string($_GET['type']);
    $where[] = "item_type = '$item_type'";
}

$sql = "SELECT * FROM inventory";
if (!empty($where)) {
    $sql .= " WHERE " . implode(" AND ", $where);
}

$result = $conn->query($sql);

$item_types = ['Food', 'Beverage', 'Sanitary', 'Not Edible'];
$search_value = $_GET['search'] ?? '';
$type_value = $_GET['type'] ?? '';
$active_nav = 'inventory';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Inventory</title>
    <link rel="stylesheet" href="css/app.css">
</head>
<body>
<div class="layout">
    <?php include 'sidebar.php'; ?>

    <div class="main">
        <header class="topbar">
            <h1>User Dashboard</h1>
            <div class="topbar-user">
                <span class="user-chip"><?= htmlspecialchars(current_username()) ?> <span class="badge badge-role"><?= role_label(current_role()) ?></span></span>
                <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
            </div>
        </header>

        <main class="content">
            <div class="toolbar">
                <form method="GET" action="user.php" class="toolbar" style="margin-bottom: 0;">
                    <input type="text" name="search" class="search-input" placeholder="Search items" value="<?= htmlspecialchars($search_value) ?>">
                    <select name="type">
                        <option value="">All Types</option>
                        <?php foreach ($item_types as $type): ?>
                            <option value="<?= $type ?>" <?= $type_value === $type ? 'selected' : '' ?>><?= $type ?></option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit" class="btn">Search</button>
                </form>
            </div>

            <div class="grid-2" style="grid-template-columns: 1fr;">
                <section class="card">
                    <h2>Add New Item</h2>
                    <form method="POST" action="" enctype="multipart/form-data">
                        <div class="field">
                            <label for="item_name">Item name</label>
                            <input type="text" name="item_name" id="item_name" required>
                        </div>
                        <div class="field">
                            <label for="item_type">Item type</label>
                            <select name="item_type" id="item_type" required>
                                <option value="" disabled selected>Choose a type</option>
                                <?php foreach ($item_types as $type): ?>
                                    <option value="<?= $type ?>"><?= $type ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="field">
                            <label for="quantity">Quantity</label>
                            <input type="number" name="quantity" id="quantity" placeholder="Quantity" required>
                        </div>
                        <div class="field">
                            <label for="price">Price (₱)</label>
                            <input type="number" name="price" id="price" step="0.01" placeholder="Price (₱)" required>
                        </div>
                        <div class="field">
                            <label for="image">Image</label>
                            <input type="file" name="image" id="image" accept="image/*">
                        </div>
                        <button type="submit" name="add" class="btn btn-block">Add Item</button>
                    </form>
                </section>
            </div>

            <?php if ($result->num_rows === 0): ?>
                <p class="empty">No items found. Add your first item above.</p>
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
                                    <td>
                                        <?= $row['quantity'] ?>
                                        <?php if ($row['quantity'] <= LOW_STOCK_THRESHOLD): ?>
                                            <span class="badge badge-low">Low stock</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>₱<?= number_format($row['price'], 2) ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </main>

        <footer class="footer">
            <p>&copy; 2026 Inventory Management. All rights reserved.</p>
        </footer>
    </div>
</div>
</body>
</html>
