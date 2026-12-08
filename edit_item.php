<?php
include 'auth.php';
require_role(ROLE_ADMIN, ROLE_STOCK_MANAGER);
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

$upload_dir = 'uploads/';
if (!file_exists($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

$id = intval($_GET['id'] ?? $_POST['id'] ?? 0);
$item = null;
if ($id > 0) {
    $stmt = $conn->prepare("SELECT * FROM inventory WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $item = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}
if (!$item) {
    header('Location: ' . dashboard_url());
    exit;
}

$error_message = '';
$item_types = ['Food', 'Beverage', 'Sanitary', 'Not Edible'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $item_name = trim($_POST['item_name']);
    $item_type = $_POST['item_type'];
    $quantity = intval($_POST['quantity']);
    $price = floatval($_POST['price']);

    if ($item_name === '' || !in_array($item_type, $item_types, true)) {
        $error_message = "Enter a valid item name and type.";
    } elseif ($quantity < 0 || $price < 0) {
        $error_message = "Quantity and Price cannot be negative.";
    } else {
        $image_path = $item['image_path'];
        if (!empty($_FILES['image']['name'])) {
            $image_name = basename($_FILES['image']['name']);
            $image_type = mime_content_type($_FILES['image']['tmp_name']);
            if (strpos($image_type, 'image/') === 0) {
                $target_file = $upload_dir . $image_name;
                if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
                    if (!empty($image_path) && $image_path !== $target_file && file_exists($image_path)) {
                        unlink($image_path);
                    }
                    $image_path = $target_file;
                } else {
                    $error_message = "Error uploading image!";
                }
            } else {
                $error_message = "Only image files are allowed.";
            }
        }

        if ($error_message === '') {
            $stmt = $conn->prepare("UPDATE inventory SET item_name = ?, item_type = ?, quantity = ?, price = ?, image_path = ? WHERE id = ?");
            $stmt->bind_param("ssidsi", $item_name, $item_type, $quantity, $price, $image_path, $id);
            $stmt->execute();
            $stmt->close();
            header('Location: ' . dashboard_url());
            exit;
        }
    }

    // Keep the submitted values on the form when validation fails.
    $item = array_merge($item, [
        'item_name' => $_POST['item_name'],
        'item_type' => $_POST['item_type'],
        'quantity' => $_POST['quantity'],
        'price' => $_POST['price'],
    ]);
}

$active_nav = 'inventory';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Item</title>
    <link rel="stylesheet" href="css/app.css">
</head>
<body>
<div class="layout">
    <?php include 'sidebar.php'; ?>

    <div class="main">
        <header class="topbar">
            <h1>Edit Item</h1>
            <div class="topbar-user">
                <span class="user-chip"><?= htmlspecialchars(current_username()) ?> <span class="badge badge-role"><?= role_label(current_role()) ?></span></span>
                <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
            </div>
        </header>

        <main class="content">
            <section class="card card-narrow">
                <h2><?= htmlspecialchars($item['item_name']) ?></h2>
                <?php if ($error_message): ?>
                    <p class="banner banner-error"><?= $error_message ?></p>
                <?php endif; ?>
                <?php if (!empty($item['image_path'])): ?>
                    <img src="<?= $item['image_path'] ?>" alt="" class="edit-thumb">
                <?php endif; ?>
                <form method="POST" action="" enctype="multipart/form-data">
                    <input type="hidden" name="id" value="<?= $item['id'] ?>">
                    <div class="field">
                        <label for="item_name">Item name</label>
                        <input type="text" name="item_name" id="item_name" value="<?= htmlspecialchars($item['item_name']) ?>" required>
                    </div>
                    <div class="field">
                        <label for="item_type">Item type</label>
                        <select name="item_type" id="item_type" required>
                            <?php foreach ($item_types as $type): ?>
                                <option value="<?= $type ?>" <?= $item['item_type'] === $type ? 'selected' : '' ?>><?= $type ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="field">
                        <label for="quantity">Quantity</label>
                        <input type="number" name="quantity" id="quantity" step="1" value="<?= $item['quantity'] ?>" required>
                    </div>
                    <div class="field">
                        <label for="price">Price (₱)</label>
                        <input type="number" name="price" id="price" step="0.01" value="<?= $item['price'] ?>" required>
                    </div>
                    <div class="field">
                        <label for="image">Replace image (optional)</label>
                        <input type="file" name="image" id="image" accept="image/*">
                    </div>
                    <button type="submit" class="btn btn-block">Save Changes</button>
                    <a href="<?= dashboard_url() ?>" class="btn btn-outline btn-block" style="margin-top: 10px;">Cancel</a>
                </form>
            </section>
        </main>
    </div>
</div>
</body>
</html>
