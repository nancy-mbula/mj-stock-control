<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

/* =========================
   TOTAL SALES (TODAY)
========================= */
$stmt = $pdo->query("
    SELECT SUM(quantity * price) AS total
    FROM sale_items
    WHERE DATE(sold_at) = CURDATE()
");
$todaySales = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

/* =========================
   TOTAL STOCK
========================= */
$stmt = $pdo->query("SELECT SUM(quantity) AS stock FROM products");
$totalStock = $stmt->fetch(PDO::FETCH_ASSOC)['stock'] ?? 0;

/* =========================
   LOW STOCK ITEMS
========================= */
$stmt = $pdo->query("
    SELECT COUNT(*) AS low_stock
    FROM products
    WHERE quantity <= 5
");
$lowStock = $stmt->fetch(PDO::FETCH_ASSOC)['low_stock'];

/* =========================
   TOP PRODUCTS
========================= */
$stmt = $pdo->query("
    SELECT products.name, SUM(sale_items.quantity) AS total_sold
    FROM sale_items
    JOIN products ON sale_items.product_id = products.id
    GROUP BY sale_items.product_id
    ORDER BY total_sold DESC
    LIMIT 5
");
$topProducts = $stmt->fetchAll(PDO::FETCH_ASSOC);

/* =========================
   SALES LAST 7 DAYS (FOR GRAPH)
========================= */
$stmt = $pdo->query("
    SELECT DATE(sold_at) AS date, SUM(quantity * price) AS total
    FROM sale_items
    WHERE sold_at >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
    GROUP BY DATE(sold_at)
    ORDER BY date ASC
");

$salesData = $stmt->fetchAll(PDO::FETCH_ASSOC);

/* PREPARE GRAPH DATA */
$labels = [];
$values = [];

foreach ($salesData as $row) {
    $labels[] = $row['date'];
    $values[] = (float)$row['total'];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Reports</title>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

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

        .grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }

        .card h2 {
            margin: 0;
            font-size: 28px;
            color: #2196F3;
        }

        .section {
            margin-top: 30px;
            background: white;
            padding: 20px;
            border-radius: 10px;
        }

    </style>
</head>

<body>

<div class="topbar">
    <h2>📊 Reports Dashboard</h2>
    <a href="admin_dashboard.php" style="color:white;">Back</a>
</div>

<div class="container">

    <!-- SUMMARY -->
    <div class="grid">

        <div class="card">
            <h2>KES <?php echo number_format($todaySales,2); ?></h2>
            <p>Today's Sales</p>
        </div>

        <div class="card">
            <h2><?php echo $totalStock; ?></h2>
            <p>Total Stock</p>
        </div>

        <div class="card">
            <h2><?php echo $lowStock; ?></h2>
            <p>Low Stock Items</p>
        </div>

    </div>

    <!-- GRAPH -->
    <div class="section">
        <h3>📈 Sales Last 7 Days</h3>

        <canvas id="salesChart"></canvas>
    </div>

    <!-- TOP PRODUCTS -->
    <div class="section">
        <h3>🔥 Top Selling Products</h3>

        <ul>
            <?php foreach ($topProducts as $p): ?>
                <li>
                    <?php echo htmlspecialchars($p['name']); ?>
                    - <?php echo $p['total_sold']; ?> units
                </li>
            <?php endforeach; ?>
        </ul>
    </div>

</div>

<script>
const ctx = document.getElementById('salesChart');

new Chart(ctx, {
    type: 'line',
    data: {
        labels: <?php echo json_encode($labels); ?>,
        datasets: [{
            label: 'Sales (KES)',
            data: <?php echo json_encode($values); ?>,
            borderColor: 'blue',
            backgroundColor: 'rgba(33,150,243,0.2)',
            tension: 0.3
        }]
    },
    options: {
        responsive: true
    }
});
</script>

</body>
</html>