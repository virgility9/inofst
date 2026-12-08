<?php
include 'auth.php';
require_role(ROLE_ADMIN);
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
    $id = intval($_POST['id']);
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
    $id = intval($_POST['id']);
    $stmt = $conn->prepare("SELECT image_path FROM inventory WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    if (!empty($row['image_path']) && file_exists($row['image_path'])) {
        unlink($row['image_path']);
    }
    $stmt = $conn->prepare("DELETE FROM inventory WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    $conn->query("ALTER TABLE inventory AUTO_INCREMENT = 1");
    header('Location: admin.php');
    exit;
}

if (isset($_POST['archive'])) {
    $id = intval($_POST['id']);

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

$item_types = ['Food', 'Beverage', 'Sanitary', 'Not Edible'];
$search_value = $_GET['search_query'] ?? '';
$type_value = $_GET['item_type'] ?? '';
$active_nav = 'inventory';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory Management</title>
    <link rel="stylesheet" href="css/app.css">
    <script src="chart.min.js"></script>
</head>
<body>
<div class="layout">
    <?php include 'sidebar.php'; ?>

    <div class="main">
        <header class="topbar">
            <h1>Admin Dashboard</h1>
            <div class="topbar-user">
                <span class="user-chip"><?= htmlspecialchars(current_username()) ?> <span class="badge badge-role"><?= role_label(current_role()) ?></span></span>
                <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
            </div>
        </header>

        <main class="content">
            <div class="toolbar">
                <form method="GET" action="admin.php" class="toolbar" style="margin-bottom: 0;">
                    <input type="text" name="search_query" class="search-input" placeholder="Search items" value="<?= htmlspecialchars($search_value) ?>">
                    <select name="item_type">
                        <option value="">All Types</option>
                        <?php foreach ($item_types as $type): ?>
                            <option value="<?= $type ?>" <?= $type_value === $type ? 'selected' : '' ?>><?= $type ?></option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit" class="btn">Search</button>
                </form>
                <form method="POST" action="reports.php">
                    <button type="submit" name="Export" class="btn btn-info">Export Data</button>
                </form>
            </div>

            <div class="grid-2">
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
                            <input type="number" name="quantity" id="quantity" step="1" required>
                        </div>
                        <div class="field">
                            <label for="price">Price (₱)</label>
                            <input type="number" name="price" id="price" step="0.01" required>
                        </div>
                        <div class="field">
                            <label for="image">Image</label>
                            <input type="file" name="image" id="image" accept="image/*">
                        </div>
                        <button type="submit" name="add" class="btn btn-block">Add Item</button>
                    </form>
                </section>

                <section class="card">
                    <h2>Items by type</h2>
                    <div class="chart-wrap">
                        <canvas id="piechart"></canvas>
                    </div>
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
                                <th>Update</th>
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
                                    <td>
                                        <?= $row['quantity'] ?>
                                        <?php if ($row['quantity'] <= LOW_STOCK_THRESHOLD): ?>
                                            <span class="badge badge-low">Low stock</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>₱<?= number_format($row['price'], 2) ?></td>
                                    <td>
                                        <form method="POST" action="" class="row-form">
                                            <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                            <input type="number" name="quantity" step="1" placeholder="Qty" aria-label="New quantity">
                                            <input type="number" name="price" step="0.01" placeholder="₱" aria-label="New price">
                                            <button type="submit" name="update" class="btn btn-sm">Update</button>
                                        </form>
                                    </td>
                                    <td>
                                        <div class="action-row">
                                            <a href="edit_item.php?id=<?= $row['id'] ?>" class="btn btn-outline btn-sm">Edit</a>
                                            <form method="POST" action="">
                                                <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                                <button type="submit" name="archive" class="btn btn-outline btn-sm">Archive</button>
                                            </form>
                                            <form method="POST" action="" onsubmit="return confirm('Delete this item permanently?');">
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

        <footer class="footer">
            <p>&copy; 2026 Inventory Management. All rights reserved.</p>
        </footer>
    </div>
</div>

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
