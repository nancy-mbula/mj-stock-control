<?php
session_start();
include 'db.php';

if (empty($_SESSION['cart'])) {
    die("Cart is empty");
}

// Create ONE sale (transaction)
$stmt = $pdo->prepare("INSERT INTO sales () VALUES ()");
$stmt->execute();
$sale_id = $pdo->lastInsertId();

foreach ($_SESSION['cart'] as $product_id => $item) {

    // Deduct stock
    $stmt = $pdo->prepare("UPDATE products SET quantity = quantity - ? WHERE id = ?");
    $stmt->execute([$item['quantity'], $product_id]);

    // Save each item in sale_items
    $stmt = $pdo->prepare("
        INSERT INTO sale_items (sale_id, product_id, quantity, price)
        VALUES (?, ?, ?, ?)
    ");
    $stmt->execute([$sale_id, $product_id, $item['quantity'], $item['price']]);
}

// Clear cart
unset($_SESSION['cart']);

header("Location: receipt.php?id=" . $sale_id);
exit;