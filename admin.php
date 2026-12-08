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
    $quantity = intval($_POST['quantity']);
    $price = floatval($_POST['price']);

    if ($quantity < 0 || $price < 0) {
        echo "<script>alert('Quantity and Price cannot be negative.'); window.location='admin.php';</script>";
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
                echo "<script>alert('Error uploading image!'); window.location='admin.php';</script>";
                exit;
            }
        } else {
            echo "<script>alert('Only image files are allowed.'); window.location='admin.php';</script>";
            exit;
        }
    }

    $stmt = $conn->prepare("INSERT INTO inventory (item_name, item_type, quantity, price, image_path) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssids", $item_name, $item_type, $quantity, $price, $image_path);
    $stmt->execute();

    header('Location: admin.php');
    exit;
}

if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $quantity = isset($_POST['quantity']) && $_POST['quantity'] !== '' ? intval($_POST['quantity']) : null;
    $price = isset($_POST['price']) && $_POST['price'] !== '' ? floatval($_POST['price']) : null;

    $fields = [];
    $params = [];
    $types = '';

    if (!is_null($quantity)) {
        if ($quantity < 0) {
            echo "<script>alert('Quantity cannot be negative.'); window.location='admin.php';</script>";
            exit;
        }
        $fields[] = 'quantity = ?';
        $params[] = $quantity;
        $types .= 'i';
    }

    if (!is_null($price)) {
        if ($price < 0) {
            echo "<script>alert('Price cannot be negative.'); window.location='admin.php';</script>";
            exit;
        }
        $fields[] = 'price = ?';
        $params[] = $price;
        $types .= 'd';
    }

    if (empty($fields)) {
        echo "<script>alert('No fields to update.'); window.location='admin.php';</script>";
        exit;
    }

    $params[] = $id;
    $types .= 'i';

    $sql = "UPDATE inventory SET " . implode(", ", $fields) . " WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();

    header('Location: admin.php');
    exit;
}


if (isset($_POST['delete'])) {
    $id = $_POST['id'];
    $result = $conn->query("SELECT image_path FROM inventory WHERE id='$id'");
    $row = $result->fetch_assoc();
    if (!empty($row['image_path']) && file_exists($row['image_path'])) {
        unlink($row['image_path']);
    }
    $conn->query("DELETE FROM inventory WHERE id='$id'");
    $conn->query("ALTER TABLE inventory AUTO_INCREMENT = 1");
    header('Location: inventory.php');
    exit;
}

if (isset($_POST['archive'])) {
    $id = $_POST['id'];

    $item = $conn->query("SELECT * FROM inventory WHERE id = $id")->fetch_assoc();
    if ($item) {
        $stmt = $conn->prepare("INSERT INTO archive (item_name, item_type, quantity, price, image_path) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssids", $item['item_name'], $item['item_type'], $item['quantity'], $item['price'], $item['image_path']);
        $stmt->execute();

        $conn->query("DELETE FROM inventory WHERE id = $id");
    }
}

$where = [];

if (isset($_GET['search_query']) && $_GET['search_query'] !== '') {
    $search_query = $conn->real_escape_string($_GET['search_query']);
    $where[] = "item_name LIKE '%$search_query%'";
}

if (isset($_GET['item_type']) && $_GET['item_type'] !== '') {
    $item_type = $conn->real_escape_string($_GET['item_type']);
    $where[] = "item_type = '$item_type'";
}

$sql = "SELECT * FROM inventory";
if (!empty($where)) {
    $sql .= " WHERE " . implode(" AND ", $where);
}

$result = $conn->query($sql);

$chart_data = [];
$chart_query = $conn->query("SELECT item_type, COUNT(*) as count FROM inventory GROUP BY item_type");
while ($row = $chart_query->fetch_assoc()) {
    $chart_data[] = [$row['item_type'], (int)$row['count']];
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Inventory Management</title>
    <link rel="stylesheet" href="css/inventory.css">
    <script src="chart.min.js"></script>
</head>
<body>
<div class="main-content">
    <header>
        <div class="header-container">
            <h1>Admin Dashboard</h1>
            <nav>
                <ul>
                    <li><a href="logout.php"><button style="cursor:pointer;padding:8px 16px;border:none;background:#ff4d4d;color:white;border-radius:5px;">Logout</button></a></li>
                </ul>
            </nav>
        </div>
    </header>

    <div style="display: flex; align-items: center; margin: 20px 25px;">
        <form method="GET" action="admin.php" style="display: flex; gap: 10px;">
            <input type="text" name="search_query" placeholder="Search" style="padding: 6px;">
            <select name="item_type" style="padding: 6px;">
                <option value="">All Types</option>
                <option value="Food">Food</option>
                <option value="Beverage">Beverage</option>
                <option value="Sanitary">Sanitary</option>
                <option value="Not Edible">Not Edible</option>
            </select>
            <button type="submit" style="background-color: #4CAF50; color: white; padding: 6px 1px; width: 50px;">🔍</button>
        </form>

        <form method="POST" action="reports.php" style="margin-left: 15px;">
            <button type="submit" name="Export" style="background-color: #008CBA; color: white; padding: 6px 14px;">Export Data</button>
        </form>
    </div>

    <div class="sidebar">
        <h2><img src="uploads/kapoy.jpg" alt="Logo" style="width:100%; border-radius:50%;"></h2>
        <ul>
            <li><a href="admin.php">ㅤㅤㅤInventoryㅤㅤㅤ</a></li>
            <li><a href="archive.php">ㅤㅤㅤArchiveㅤㅤㅤ</a></li>
            <li><a href="log_history.php">ㅤㅤㅤUser Logㅤㅤㅤ</a></li>
        </ul>
    </div>

    <main>
        <div class="container">
            <div class="form-pie-container">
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
                        <input type="number" name="quantity" step="1" placeholder="Quantity" required>
                        <input type="number" name="price" step="0.01" placeholder="Price (₱)" required>
                        <input type="file" name="image" accept="image/*">
                        <button type="submit" name="add">Add Item</button>
                    </form>
                </div>

                <div class="piechart-container">
                    <canvas id="piechart" width="400" height="400"></canvas>
                </div>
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
                <p><strong>Price:</strong> ₱<?= number_format($row['price'], 2) ?></p>
            </div>

            <div class="inventory-actions">
                <form method="POST" action="">
                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                    <input type="number" name="quantity" step="1" placeholder="Update Quantity">
                    <input type="number" name="price" step="0.01" placeholder="Update Price (₱)">
                    <button type="submit" name="update">Update</button>
                </form>

                <form method="POST" action="">
                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                    <button type="submit" name="archive">Archive</button>
                </form>
            </div>
        </div>
    <?php endwhile; ?>
</div>

        </div>
    </main>
</div>

<footer>
    <p>&copy; 2024 Inventory Management. All rights reserved.</p>
</footer>

<script>
document.addEventListener("DOMContentLoaded", function() {
    var ctx = document.getElementById('piechart').getContext('2d');
    var data = {
        labels: [<?php foreach ($chart_data as $data) { echo '"' . $data[0] . '",'; } ?>],
        datasets: [{
            label: 'Inventory by Item Type',
            data: [<?php foreach ($chart_data as $data) { echo $data[1] . ','; } ?>],
            backgroundColor: ['#ff6384', '#36a2eb', '#cc65fe', '#ffce56'],
            borderColor: ['#fff', '#fff', '#fff', '#fff'],
            borderWidth: 1
        }]
    };

    var options = {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'top',
            },
            tooltip: {
                callbacks: {
                    label: function(tooltipItem) {
                        return tooltipItem.label + ': ' + tooltipItem.raw + ' items';
                    }
                }
            }
        }
    };

    new Chart(ctx, {
        type: 'pie',
        data: data,
        options: options
    });
});
</script>
</body>
</html>
