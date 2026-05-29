<?php
include 'db.php';

$search = '';

// Handle search
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search = $_GET['search'];
    $stmt = $pdo->prepare("SELECT * FROM products WHERE name LIKE ?");
    $stmt->execute(["%$search%"]);
} else {
    $stmt = $pdo->query("SELECT * FROM products");
}

$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>MJ Stock Control</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 20px;
        }

        h1 {
            text-align: center;
            color: #333;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .add-btn {
            text-decoration: none;
            padding: 10px 15px;
            background: #4CAF50;
            color: white;
            border-radius: 6px;
        }

        .add-btn:hover {
            background: #45a049;
        }

        /* SEARCH BAR */
        .search-container {
            width: 350px;
        }

        .search-container form {
            display: flex;
            gap: 10px;
        }

        .search-container input {
            flex: 1;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        .search-container input:focus {
            border-color: #4CAF50;
            outline: none;
        }

        .search-container button {
            padding: 10px 15px;
            border: none;
            background: #2196F3;
            color: white;
            border-radius: 6px;
            cursor: pointer;
        }

        .search-container button:hover {
            background: #1976d2;
        }

        .clear-btn {
            margin-left: 10px;
            font-size: 13px;
            text-decoration: none;
            color: #777;
        }

        .clear-btn:hover {
            text-decoration: underline;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            background: white;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            border-radius: 8px;
            overflow: hidden;
        }

        th, td {
            padding: 12px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }

        tr:nth-child(even) {
            background-color: #fafafa;
        }

        a {
            text-decoration: none;
            padding: 6px 10px;
            border-radius: 5px;
            color: white;
            font-size: 13px;
        }

        a.edit { background: #4CAF50; }
        a.delete { background: #f44336; }
        a.sell { background: #2196F3; }

        .low-stock {
            color: red;
            font-weight: bold;
        }

        .out-stock {
            color: gray;
            font-size: 13px;
            font-weight: bold;
        }
    </style>
</head>
<body>

<h1>MJ Stock Control</h1>


<div class="top-bar">
    <!-- ADD BUTTON -->
    <a href="add_product.php" class="add-btn">+ Add Product</a>
    <a href="index.php" class="back-btn">← Back to Dashboard</a>

    <!-- SEARCH BAR -->
    <div class="search-container">
        <form method="GET">
            <input 
                type="text" 
                name="search" 
                placeholder="🔍 Search product..." 
                value="<?= htmlspecialchars($search) ?>"
            >
            <button type="submit">Search</button>
        </form>

        <?php if (!empty($search)): ?>
            <a href="index.php" class="clear-btn">Clear</a>
        <?php endif; ?>
    </div>
</div>

<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Quantity</th>
        <th>Price (KSh)</th>
        <th>Actions</th>
    </tr>

    <?php foreach($products as $product): ?>
    <tr>
        <td><?= $product['id'] ?></td>
        <td><?= htmlspecialchars($product['name']) ?></td>

        <td class="<?= $product['quantity'] <= $product['low_stock_threshold'] ? 'low-stock' : '' ?>">
            <?= $product['quantity'] ?>
            <?php if($product['quantity'] <= $product['low_stock_threshold']): ?>
                ⚠ Low Stock!
            <?php endif; ?>
        </td>

        <td><?= number_format($product['price'], 2) ?></td>

        <td>
            <a href="edit.php?id=<?= $product['id'] ?>" class="edit">Edit</a>
            <a href="delete.php?id=<?= $product['id'] ?>" class="delete" onclick="return confirm('Delete this product?')">Delete</a>

            <?php if ($product['quantity'] > 0): ?>
                <a href="sell.php?id=<?= $product['id'] ?>" class="sell">Sell</a>
            <?php else: ?>
                <span class="out-stock">Out of Stock</span>
            <?php endif; ?>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

</body>
</html>