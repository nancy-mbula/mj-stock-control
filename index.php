<?php
session_start();
include 'db.php';

/* =========================
   🔐 AUTH PROTECTION
========================= */
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

/* =========================
   OPTIONAL: ADMIN ONLY ACCESS
   (Uncomment if needed)
========================= */
// if ($_SESSION['role'] != 'admin') {
//     header("Location: user_dashboard.php");
//     exit();
// }

/* =========================
   METRICS (UNCHANGED)
========================= */
$totalProducts = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();

$lowStock = $pdo->query("SELECT COUNT(*) FROM products WHERE quantity <= low_stock_threshold")->fetchColumn();

$outOfStock = $pdo->query("SELECT COUNT(*) FROM products WHERE quantity = 0")->fetchColumn();

$stmt = $pdo->query("SELECT COUNT(DISTINCT sale_id) FROM sale_items");
$totalTransactions = $stmt->fetchColumn();

$stmt = $pdo->query("SELECT SUM(quantity * price) FROM sale_items");
$totalSales = $stmt->fetchColumn();
$totalSales = $totalSales ? $totalSales : 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>MJ Stock Control Dashboard</title>

    <style>
        body {
            margin: 0;
            font-family: Arial;
            background: #f4f6f9;
        }

        .sidebar {
            width: 220px;
            height: 100vh;
            background: #1f2a40;
            position: fixed;
            left: 0;
            top: 0;
            padding-top: 20px;
        }

        .sidebar h2 {
            color: white;
            text-align: center;
            margin-bottom: 10px;
        }

        .user-info {
            color: #ccc;
            text-align: center;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .sidebar a {
            display: block;
            color: white;
            padding: 12px 20px;
            text-decoration: none;
        }

        .sidebar a:hover {
            background: #2196F3;
        }

        .main {
            margin-left: 220px;
            padding: 20px;
        }

        .header {
            background: white;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            margin-bottom: 20px;
        }

        .box {
            background: white;
            padding: 15px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }

        .box h3 {
            margin: 0;
            font-size: 22px;
            color: #2196F3;
        }

        .box p {
            margin: 5px 0 0 0;
            font-size: 13px;
            color: #555;
        }

        .table-box {
            background: white;
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border-bottom: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }

        th {
            background: #f0f0f0;
        }
    </style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>MJ STOCK</h2>

    <!-- 👇 Logged-in user -->
    <div class="user-info">
        <?= $_SESSION['name']; ?> <br>
        (<?= $_SESSION['role']; ?>)
    </div>

    <a href="index.php">📊 Dashboard</a>
    <a href="sell.php">🛒 Sell</a>

    <?php if ($_SESSION['role'] == 'admin'): ?>
        <a href="products.php">📦 Products</a>
        <a href="add_product.php">➕ Add Product</a>
        <a href="sales_history.php">🧾 Sales</a>
    <?php endif; ?>

    <a href="logout.php">🚪 Logout</a>
</div>

<!-- MAIN -->
<div class="main">

    <div class="header">
        <h2>Dashboard Overview</h2>
    </div>

    <div class="stats">

        <div class="box">
            <h3><?= $totalProducts ?></h3>
            <p>Products</p>
        </div>

        <div class="box">
            <h3><?= $lowStock ?></h3>
            <p>Low Stock</p>
        </div>

        <div class="box">
            <h3><?= $outOfStock ?></h3>
            <p>Out of Stock</p>
        </div>

        <div class="box">
            <h3>KES <?= number_format($totalSales,2) ?></h3>
            <p>Total Sales</p>
        </div>

    </div>

    <div class="table-box">
        <h3>Quick Summary</h3>

        <table>
            <tr>
                <th>Metric</th>
                <th>Value</th>
            </tr>

            <tr>
                <td>Total Products</td>
                <td><?= $totalProducts ?></td>
            </tr>

            <tr>
                <td>Low Stock Items</td>
                <td><?= $lowStock ?></td>
            </tr>

            <tr>
                <td>Out of Stock</td>
                <td><?= $outOfStock ?></td>
            </tr>

            <tr>
                <td>Total Transactions</td>
                <td><?= $totalTransactions ?></td>
            </tr>

            <tr>
                <td>Total Sales</td>
                <td>KES <?= number_format($totalSales,2) ?></td>
            </tr>

        </table>
    </div>

</div>

</body>
</html>