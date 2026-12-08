<?php
include 'db.php';
session_start();
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}

$upload_dir = 'uploads/';
if (!file_exists($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

if (isset($_POST['add'])) {
    $item_name = $_POST['item_name'];
    $item_type = $_POST['item_type'];
    $quantity = $_POST['quantity'];
    $price = $_POST['price'];

    if ($quantity < 0 || $price < 0) {
        echo "<script>alert('Quantity and Price cannot be negative.'); window.location='user_inventory.php';</script>";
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
                echo "<script>alert('Error uploading image!'); window.location='user_inventory.php';</script>";
                exit;
            }
        } else {
            echo "<script>alert('Only image files are allowed.'); window.location='user_inventory.php';</script>";
            exit;
        }
    }

    $sql = "INSERT INTO inventory (item_name, item_type, quantity, price, image_path) VALUES ('$item_name', '$item_type', '$quantity', '$price', '$image_path')";
    $conn->query($sql);
    header('Location: user_inventory.php');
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
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Inventory</title>
    <link rel="stylesheet" href="css/inventory.css">
</head>
<body>
<div class="main-content">
    <header>    
        <div class="header-container">
            <h1>User Dashboard</h1>
            <nav>
                <ul>
                    <li>
                        <a href="logout.php">
                            <button style="cursor: pointer; padding: 8px 16px; border: none; background-color: #ff4d4d; color: white; border-radius: 5px;">Logout</button>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </header>

    <div style="display: flex; align-items: center; margin: 20px 25px;">
        <form method="GET" action="user_inventory.php" style="display: flex; gap: 10px;">
            <input type="text" name="search" placeholder="Search" style="padding: 6px;">
            <select name="type" style="padding: 6px;">
                <option value="">All Types</option>
                <option value="Food">Food</option>
                <option value="Beverage">Beverage</option>
                <option value="Sanitary">Sanitary</option>
                <option value="Not Edible">Not Edible</option>
            </select>
            <button type="submit" style="background-color: #4CAF50; color: white; padding: 6px 1px; width: 50px;">🔍</button>
        </form>
    </div>

    <div class="sidebar">
        <h2><img src="uploads/inv.png" alt="Logo" style="width:100%; border-radius:50%;"></h2>
        <ul>
            <li><a href="user.php">ㅤㅤInventoryㅤㅤ</a></li>
        </ul>
    </div>

    <main>
        <div class="container">
            <div class="form-container">
                <form method="POST" action="" enctype="multipart/form-data">
                    <h2>Add New Item</h2>
                    <input type="text" name="item_name" placeholder="Item Name" required>
                    <select name="item_type" required>
                        <option value="" disabled selected>Item Type</option>
                        <option value="Food">Food</option>
                        <option value="Beverage">Beverage</option>
                        <option value="Sanitary">Sanitary</option>
                        <option value="Not Edible">Not Edible</option>
                    </select>
                    <input type="number" name="quantity" placeholder="Quantity" required>
                    <input type="number" name="price" step="0.01" placeholder="Price (₱)" required>
                    <input type="file" name="image" accept="image/*">
                    <button type="submit" name="add">Add Item</button>
                </form>
            </div>

            <div class="inventory-container">
                <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="inventory-item">
                        <div class="inventory-image">
                            <?php if (!empty($row['image_path'])): ?>
                                <img src="<?= $row['image_path'] ?>" alt="Product Image">
                            <?php else: ?>
                                <p>No Image</p>
                            <?php endif; ?>
                        </div>
                        <div class="inventory-details">
                            <h3><?= $row['item_name'] ?></h3>
                            <p><strong>Type:</strong> <?= $row['item_type'] ?></p>
                            <p><strong>Quantity:</strong> <?= $row['quantity'] ?></p>
                            <p><strong>Price:</strong> ₱<?= $row['price'] ?></p>
                        </div>
                        <!-- No edit/delete/archive for users -->
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
    </main>
</div>

<footer>
    <p>&copy; 2024 Inventory Management. All rights reserved.</p>
</footer>
</body>
</html>
