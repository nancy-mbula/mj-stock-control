<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

/* DEFAULT DATES (TODAY) */
$from = isset($_GET['from_date']) && !empty($_GET['from_date'])
    ? $_GET['from_date']
    : date('Y-m-d');

$to = isset($_GET['to_date']) && !empty($_GET['to_date'])
    ? $_GET['to_date']
    : date('Y-m-d');

/* SALES QUERY */
$stmt = $pdo->prepare("
    SELECT
        products.name,
        sale_items.quantity,
        sale_items.price,
        (sale_items.quantity * sale_items.price) AS total,
        sale_items.sold_at
    FROM sale_items
    JOIN products ON sale_items.product_id = products.id
    WHERE DATE(sale_items.sold_at) BETWEEN ? AND ?
    ORDER BY sale_items.sold_at DESC
");

$stmt->execute([$from, $to]);
$sales = $stmt->fetchAll(PDO::FETCH_ASSOC);

/* TOTAL REVENUE */
$stmt = $pdo->prepare("
    SELECT SUM(quantity * price) AS total_revenue
    FROM sale_items
    WHERE DATE(sold_at) BETWEEN ? AND ?
");

$stmt->execute([$from, $to]);
$revenue = $stmt->fetch(PDO::FETCH_ASSOC);

$totalRevenue = $revenue['total_revenue'] ?? 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sales History</title>

    <style>

        body {
            margin: 0;
            font-family: Arial;
            background: #f4f6f9;
        }

        .topbar {
            background: #1f2a40;
            color: white;
            padding: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .topbar a {
            color: white;
            text-decoration: none;
            background: #2196F3;
            padding: 8px 12px;
            margin-left: 10px;
            border-radius: 5px;
        }

        .container {
            width: 90%;
            margin: 30px auto;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }

        form {
            margin-bottom: 20px;
            background: white;
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }

        input[type="date"] {
            padding: 8px;
            margin-right: 10px;
        }

        button {
            padding: 8px 12px;
            background: green;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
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

        .revenue {
            font-size: 20px;
            font-weight: bold;
            color: green;
        }

        .no-data {
            text-align: center;
            padding: 20px;
            background: white;
            border-radius: 10px;
        }

    </style>
</head>

<body>

<div class="topbar">
    <h2>📊 Sales History</h2>

    <div>
        <a href="admin_dashboard.php">Dashboard</a>
        <a href="sell.php">Sell</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="container">

    <!-- SEARCH FORM -->
    <form method="GET">

        <label>From:</label>
        <input type="date" name="from_date" value="<?php echo $from; ?>">

        <label>To:</label>
        <input type="date" name="to_date" value="<?php echo $to; ?>">

        <button type="submit">Search</button>

    </form>

    <!-- REVENUE CARD -->
    <div class="card">
        <h3>Total Revenue</h3>
        <p class="revenue">
            KES <?php echo number_format($totalRevenue, 2); ?>
        </p>
    </div>

    <!-- TABLE -->
    <?php if (!empty($sales)): ?>

        <table>

            <tr>
                <th>Product</th>
                <th>Quantity</th>
                <th>Price</th>
                <th>Total</th>
                <th>Date & Time</th>
            </tr>

            <?php foreach ($sales as $sale): ?>

                <tr>

                    <td><?php echo htmlspecialchars($sale['name']); ?></td>
                    <td><?php echo $sale['quantity']; ?></td>
                    <td>KES <?php echo number_format($sale['price'], 2); ?></td>
                    <td>KES <?php echo number_format($sale['total'], 2); ?></td>
                    <td><?php echo $sale['sold_at']; ?></td>

                </tr>

            <?php endforeach; ?>

        </table>

    <?php else: ?>

        <div class="no-data">
            <h3>No sales found for selected period</h3>
        </div>

    <?php endif; ?>

</div>

</body>
</html>