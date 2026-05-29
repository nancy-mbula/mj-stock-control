<?php
include 'db.php';
session_start();

/*
IMPORTANT:
Make sure your db.php contains this line:

$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
*/

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// ADD TO CART
if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_POST['product_id'], $_POST['quantity']) &&
    !isset($_POST['complete_sale'])
) {

    $product_id = (int)$_POST['product_id'];
    $quantity = (int)$_POST['quantity'];

    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$product_id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($product && $quantity > 0 && $quantity <= $product['quantity']) {

        if (!isset($_SESSION['cart'][$product_id])) {

            $_SESSION['cart'][$product_id] = [
                'product_id' => $product_id,
                'name'       => $product['name'],
                'price'      => $product['price'],
                'quantity'   => 0
            ];
        }

        $_SESSION['cart'][$product_id]['quantity'] += $quantity;

    } else {

        $error = "Invalid product or quantity!";
    }
}

// COMPLETE SALE
if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_POST['complete_sale']) &&
    !empty($_SESSION['cart'])
) {

    try {

        $pdo->beginTransaction();

        // UNIQUE SALE ID
        $sale_id = time();

        foreach ($_SESSION['cart'] as $item) {

            // CHECK CURRENT STOCK AGAIN
            $check = $pdo->prepare("SELECT quantity FROM products WHERE id = ?");
            $check->execute([$item['product_id']]);
            $currentProduct = $check->fetch(PDO::FETCH_ASSOC);

            if (!$currentProduct || $currentProduct['quantity'] < $item['quantity']) {
                throw new Exception("Insufficient stock for product ID " . $item['product_id']);
            }

            // INSERT INTO SALE_ITEMS
            $stmt = $pdo->prepare("
                INSERT INTO sale_items (
                    sale_id,
                    product_id,
                    quantity,
                    price
                )
                VALUES (?, ?, ?, ?)
            ");

            $result = $stmt->execute([
                $sale_id,
                $item['product_id'],
                $item['quantity'],
                $item['price']
            ]);

            if (!$result) {
                throw new Exception("Failed to insert sale item.");
            }

            // UPDATE PRODUCT STOCK
            $update = $pdo->prepare("
                UPDATE products
                SET quantity = quantity - ?
                WHERE id = ?
            ");

            $update->execute([
                $item['quantity'],
                $item['product_id']
            ]);
        }

        // COMMIT TRANSACTION
        $pdo->commit();

        // CLEAR CART
        $_SESSION['cart'] = [];

        // SUCCESS MESSAGE
        $success = "Sale completed successfully!";

        // OPTIONAL REDIRECT
        header("Location: receipt.php?sale_id=$sale_id");
        exit;

    } catch (Exception $e) {

        $pdo->rollBack();

        $error = "Sale failed: " . $e->getMessage();
    }
}

// FETCH PRODUCTS
$products = $pdo->query("SELECT * FROM products")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sell Products</title>

    <style>

        body {
            font-family: Arial;
            background: #f4f6f9;
            margin: 0;
        }

        /* NAVBAR */
        .navbar {
            background: #333;
            padding: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar a {
            color: white;
            text-decoration: none;
            margin-right: 15px;
            padding: 8px 12px;
            background: #2196F3;
            border-radius: 5px;
        }

        .container {
            width: 800px;
            margin: 20px auto;
            background: #fff;
            padding: 20px;
            border-radius: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: center;
        }

        th {
            background: #2196F3;
            color: white;
        }

        button {
            padding: 8px 12px;
            background: green;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            opacity: 0.9;
        }

        input[type="number"] {
            width: 70px;
            padding: 5px;
        }

        .error {
            color: red;
            text-align: center;
            margin-bottom: 15px;
        }

        .success {
            color: green;
            text-align: center;
            margin-bottom: 15px;
        }

    </style>
</head>

<body>

<!-- NAVIGATION -->
<div class="navbar">

    <div>
        <a href="index.php">🏠 Home</a>
        <a href="sell.php">🛒 Sell</a>
    </div>

</div>

<div class="container">

    <h1>Sell Products</h1>

    <?php if (isset($error)): ?>
        <p class="error"><?= $error ?></p>
    <?php endif; ?>

    <?php if (isset($success)): ?>
        <p class="success"><?= $success ?></p>
    <?php endif; ?>

    <table>

        <tr>
            <th>Product</th>
            <th>Price</th>
            <th>Stock</th>
            <th>Qty</th>
            <th>Add</th>
        </tr>

        <?php foreach ($products as $product): ?>

            <tr>

                <form method="POST">

                    <td><?= htmlspecialchars($product['name']) ?></td>

                    <td>
                        <?= number_format($product['price'], 2) ?>
                    </td>

                    <td>
                        <?= $product['quantity'] ?>
                    </td>

                    <td>
                        <input
                            type="number"
                            name="quantity"
                            min="1"
                            max="<?= $product['quantity'] ?>"
                            required
                        >
                    </td>

                    <td>

                        <input
                            type="hidden"
                            name="product_id"
                            value="<?= $product['id'] ?>"
                        >

                        <button type="submit">
                            Add
                        </button>

                    </td>

                </form>

            </tr>

        <?php endforeach; ?>

    </table>

    <h3>Cart</h3>

    <?php if (!empty($_SESSION['cart'])): ?>

        <ul>

            <?php foreach ($_SESSION['cart'] as $item): ?>

                <li>

                    <?= htmlspecialchars($item['name']) ?>
                    -
                    <?= $item['quantity'] ?>
                    x
                    <?= number_format($item['price'], 2) ?>

                </li>

            <?php endforeach; ?>

        </ul>

        <form method="POST">

            <button
                type="submit"
                name="complete_sale"
                value="1"
            >
                Complete Sale
            </button>

        </form>

    <?php else: ?>

        <p>No items in cart</p>

    <?php endif; ?>

</div>

</body>
</html>