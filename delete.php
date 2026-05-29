<?php
include 'db.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$product_id = $_GET['id'];

// Fetch product info
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$product_id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    echo "Product not found!";
    exit;
}

// Handle deletion confirmation
if (isset($_POST['confirm'])) {
    $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
    $stmt->execute([$product_id]);
    header("Location: index.php");
    exit;
} elseif (isset($_POST['cancel'])) {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Delete Product - MJ Stock Control</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container">
    <h1>Delete Product</h1>
    <p>Are you sure you want to delete the product: <strong><?= $product['name'] ?></strong>?</p>

    <form method="POST">
        <button type="submit" name="confirm" class="delete">Yes, Delete</button>
        <button type="submit" name="cancel" class="edit">Cancel</button>
    </form>
</div>
</body>
</html>