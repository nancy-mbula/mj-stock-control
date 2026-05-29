<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $quantity = $_POST['quantity'];
    $price = $_POST['price'];
    $low_stock_threshold = $_POST['low_stock_threshold'];

    $stmt = $pdo->prepare("INSERT INTO products (name, quantity, price, low_stock_threshold) VALUES (?, ?, ?, ?)");
    $stmt->execute([$name, $quantity, $price, $low_stock_threshold]);

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Product - MJ Stock Control</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 400px;
            margin: 60px auto;
            background: #ffffff;
            padding: 25px 30px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        h1 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: 600;
            color: #555;
        }

        input {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
            transition: border 0.3s;
        }

        input:focus {
            border-color: #4CAF50;
            outline: none;
        }

        button {
            width: 100%;
            margin-top: 20px;
            padding: 12px;
            background: #4CAF50;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s;
        }

        button:hover {
            background: #45a049;
        }

        .back-link {
            text-align: center;
            margin-top: 15px;
        }

        .back-link a {
            text-decoration: none;
            color: #4CAF50;
            font-size: 14px;
        }

        .back-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Add New Product</h1>

    <form method="POST">
        <label>Name:</label>
        <input type="text" name="name" placeholder="Enter product name" required>

        <label>Quantity:</label>
        <input type="number" name="quantity" placeholder="Enter quantity" required>

        <label>Price (KSh):</label>
        <input type="number" step="0.01" name="price" placeholder="Enter price" required>

        <label>Low Stock Threshold:</label>
        <input type="number" name="low_stock_threshold" value="5" required>

        <button type="submit">Add Product</button>
    </form>

    <div class="back-link">
        <a href="index.php">← Back to Products</a>
    </div>
</div>

</body>
</html>