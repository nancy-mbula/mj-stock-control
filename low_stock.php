<?php
session_start();
include 'db.php';

/* ONLY ADMIN ACCESS */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

/* LOW STOCK QUERY */
$stmt = $pdo->query("
    SELECT *
    FROM products
    WHERE quantity <= 5
    ORDER BY quantity ASC
");

$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Low Stock Alerts</title>

    <style>

        body {
            font-family: Arial;
            margin: 0;
            background: #f4f6f9;
        }

        .topbar {
            background: #1f2a40;
            color: white;
            padding: 15px;
            display: flex;
            justify-content: space-between;
        }

        .container {
            width: 90%;
            margin: 20px auto;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: center;
        }

        th {
            background: #2196F3;
            color: white;
        }

        .low {
            color: orange;
            font-weight: bold;
        }

        .critical {
            color: red;
            font-weight: bold;
        }

        .ok {
            color: green;
            font-weight: bold;
        }

        a {
            text-decoration: none;
            color: blue;
        }

        .btn {
            padding: 6px 10px;
            border-radius: 5px;
            background: green;
            color: white;
        }

    </style>
</head>

<body>

<div class="topbar">
    <h2>⚠ Low Stock Alerts</h2>
    <a href="admin_dashboard.php" style="color:white;">Back</a>
</div>

<div class="container">

    <div class="card">

        <h3>Products Running Low</h3>

        <?php if (!empty($products)): ?>

            <table>

                <tr>
                    <th>Product</th>
                    <th>Stock</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>

                <?php foreach ($products as $p): ?>

                    <tr>

                        <td>
                            <?php echo htmlspecialchars($p['name']); ?>
                        </td>

                        <td>
                            <?php echo $p['quantity']; ?>
                        </td>

                        <td>

                            <?php if ($p['quantity'] == 0): ?>
                                <span class="critical">Out of Stock</span>

                            <?php elseif ($p['quantity'] <= 2): ?>
                                <span class="critical">Critical</span>

                            <?php else: ?>
                                <span class="low">Low Stock</span>
                            <?php endif; ?>

                        </td>

                        <td>
                            <a class="btn" href="products.php">Add Stock</a>
                        </td>

                    </tr>

                <?php endforeach; ?>

            </table>

        <?php else: ?>

            <p style="color:green; text-align:center;">
                🎉 No low stock items. Everything is fine!
            </p>

        <?php endif; ?>

    </div>

</div>

</body>
</html>