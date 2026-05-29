<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

/* TOTAL PRODUCTS */
$stmt = $pdo->query("SELECT COUNT(*) AS total_products FROM products");
$totalProducts = $stmt->fetch(PDO::FETCH_ASSOC)['total_products'];

/* TOTAL SALES */
$stmt = $pdo->query("SELECT COUNT(*) AS total_sales FROM sale_items");
$totalSales = $stmt->fetch(PDO::FETCH_ASSOC)['total_sales'];

/* TOTAL REVENUE */
$stmt = $pdo->query("
    SELECT SUM(quantity * price) AS total_revenue
    FROM sale_items
");

$totalRevenue = $stmt->fetch(PDO::FETCH_ASSOC)['total_revenue'];

if (!$totalRevenue) {
    $totalRevenue = 0;
}

/* LOW STOCK ITEMS */
$stmt = $pdo->query("
    SELECT COUNT(*) AS low_stock
    FROM products
    WHERE quantity <= 5
");

$lowStock = $stmt->fetch(PDO::FETCH_ASSOC)['low_stock'];

?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>

    <style>

        body {
            margin: 0;
            font-family: Arial;
            background: #f4f6f9;
        }

        /* TOP BAR */
        .topbar {
            background: #1f2a40;
            color: white;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .topbar h2 {
            margin: 0;
            font-size: 20px;
        }

        .topbar a {
            color: white;
            text-decoration: none;
            margin-left: 10px;
            padding: 8px 12px;
            border-radius: 5px;
            background: #2196F3;
        }

        .topbar a:hover {
            background: #1769aa;
        }

        /* MAIN */
        .container {
            padding: 30px;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .box {
            color: white;
            padding: 25px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }

        .blue {
            background: #2196F3;
        }

        .green {
            background: #4CAF50;
        }

        .orange {
            background: #ff9800;
        }

        .red {
            background: #f44336;
        }

        .box h3 {
            margin: 0;
            font-size: 30px;
        }

        .box p {
            margin-top: 10px;
            font-size: 16px;
        }

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .menu-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }

        .menu-card a {
            text-decoration: none;
            color: #333;
            font-size: 18px;
            font-weight: bold;
        }

        .menu-card:hover {
            transform: scale(1.03);
            transition: 0.3s;
        }

    </style>
</head>

<body>

<div class="topbar">

    <h2>📊 Admin Dashboard</h2>

    <div>
        Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?>

        <a href="index.php">System</a>
        <a href="sell.php">Sell</a>
        <a href="logout.php">Logout</a>
    </div>

</div>

<div class="container">

    <div class="card">
        <h2>MJ Stock Control Overview</h2>
        <p>Manage products, sales, reports and inventory operations.</p>
    </div>

    <!-- STATISTICS -->
    <div class="grid">

        <div class="box blue">
            <h3><?php echo $totalProducts; ?></h3>
            <p>Total Products</p>
        </div>

        <div class="box green">
            <h3><?php echo $totalSales; ?></h3>
            <p>Total Sales</p>
        </div>

        <div class="box orange">
            <h3>KES <?php echo number_format($totalRevenue, 2); ?></h3>
            <p>Total Revenue</p>
        </div>

        <div class="box red">
            <h3><?php echo $lowStock; ?></h3>
            <p>Low Stock Items</p>
        </div>

    </div>

    <!-- QUICK ACTIONS -->
    <div class="menu-grid">

        <div class="menu-card">
            <a href="products.php">
                📦 <br><br>
                Manage Products
            </a>
        </div>

        <div class="menu-card">
            <a href="sell.php">
                🛒 <br><br>
                Sales Control
            </a>
        </div>

        <div class="menu-card">
            <a href="sales_history.php">
                📋 <br><br>
                Sales History
            </a>
        </div>

        <div class="menu-card">
            <a href="reports.php">
                📊 <br><br>
                Reports
            </a>
        </div>

        <div class="menu-card">
            <a href="users.php">
                👥 <br><br>
                User Management
            </a>
        </div>

        <div class="menu-card">
            <a href="low_stock.php">
                ⚠ <br><br>
                Low Stock Alerts
            </a>
        </div>

    </div>

</div>

</body>
</html>