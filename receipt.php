<?php
include 'db.php';

if (!isset($_GET['sale_id'])) die("No sale to show receipt for.");

$sale_id = (int)$_GET['sale_id'];

// Fetch items for this sale
$stmt = $pdo->prepare("
    SELECT si.*, p.name
    FROM sale_items si
    JOIN products p ON si.product_id = p.id
    WHERE si.sale_id = ?
");
$stmt->execute([$sale_id]);
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (!$items) die("No items found for this sale.");

$total = 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Receipt - MJ Stock Control</title>

    <style>
        body { font-family: 'Courier New', monospace; background: #f4f6f9; margin:0; }

        /* NAV BAR */
        .navbar {
            background:#333;
            padding:10px;
            display:flex;
            justify-content:space-between;
        }

        .navbar a {
            color:white;
            text-decoration:none;
            padding:8px 12px;
            margin-right:10px;
            background:#2196F3;
            border-radius:5px;
        }

        .receipt {
            width: 400px;
            margin: 20px auto;
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .center { text-align: center; }
        h2 { margin: 5px 0; }

        .line { border-top: 1px dashed #000; margin: 10px 0; }

        .row {
            display: flex;
            justify-content: space-between;
            font-size: 14px;
            margin: 5px 0;
        }

        .total { font-weight: bold; font-size: 16px; }

        .footer { text-align: center; margin-top: 15px; font-size: 13px; }

        .print-btn {
            display: block;
            width: 100%;
            margin-top: 15px;
            padding: 10px;
            background: #2196F3;
            color: #fff;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .print-btn:hover { background: #1976d2; }

        @media print {
            .print-btn, .navbar { display: none; }
            body { background: white; }
        }
    </style>
</head>

<body>

<!-- NAVIGATION BAR -->
<div class="navbar">
    <div>
        <a href="index.php">🏠 Home</a>
        <a href="sell.php">🛒 New Sale</a>
    </div>

    <div>
        <button onclick="window.print()" style="
            padding:8px 12px;
            background:#4CAF50;
            color:white;
            border:none;
            border-radius:5px;
            cursor:pointer;
        ">
            🖨️ Print
        </button>
    </div>
</div>

<!-- RECEIPT -->
<div class="receipt">

    <div class="center">
        <h2>MJ STOCK CONTROL</h2>
        <p>Motorcycle Spare Parts</p>
        <small>Tel: 07XXXXXXXX</small>
    </div>

    <div class="line"></div>

    <div class="row">
        <span>Receipt No:</span>
        <span><?= date("YmdHis") ?></span>
    </div>

    <div class="row">
        <span>Date:</span>
        <span><?= date("Y-m-d H:i") ?></span>
    </div>

    <div class="line"></div>

    <?php foreach ($items as $item):
        $subtotal = $item['quantity'] * $item['price'];
        $total += $subtotal;
    ?>
        <div class="row">
            <span><?= htmlspecialchars($item['name']) ?></span>
            <span></span>
        </div>

        <div class="row">
            <span><?= $item['quantity'] ?> x <?= number_format($item['price'],2) ?></span>
            <span>KES <?= number_format($subtotal,2) ?></span>
        </div>
    <?php endforeach; ?>

    <div class="line"></div>

    <div class="row total">
        <span>Total:</span>
        <span>KES <?= number_format($total,2) ?></span>
    </div>

    <div class="line"></div>

    <div class="footer">
        <p>Thank you for your purchase!</p>
        <p>Welcome again 😊</p>
    </div>

    <button class="print-btn" onclick="window.print()">Print Receipt</button>

</div>

</body>
</html>