<?php
session_start();
include 'db.php';

// Reba niba hari Order ID yatanzwe
if (!isset($_GET['order_id'])) {
    die("Fagitire ntibonetse!");
}

$order_id = mysqli_real_escape_string($conn, $_GET['order_id']);

// Fata amakuru ya Order n'ay'umukiriya (User)
$query = "SELECT orders.*, users.username 
          FROM orders 
          JOIN users ON orders.customer_id = users.id 
          WHERE orders.id = '$order_id'";

$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 0) {
    die("Ntabwo fagitire #$order_id iboneka muri sisitemu.");
}

$order = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="rw">
<head>
    <meta charset="UTF-8">
    <title>Fagitire #<?php echo $order_id; ?></title>
   
<link rel="stylesheet" href="css/all.min.css">

    <style>
        body { font-family: 'Helvetica Neue', 'Helvetica', Helvetica, Arial, sans-serif; color: #555; }
        .invoice-box {
            max-width: 800px;
            margin: auto;
            padding: 30px;
            border: 1px solid #eee;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.15);
            font-size: 16px;
            line-height: 24px;
            background: #fff;
        }
        .header { border-bottom: 2px solid #27ae60; padding-bottom: 20px; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; }
        .header h1 { color: #27ae60; margin: 0; }
        .details-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .details-table td { padding: 10px; vertical-align: top; }
        .items-table { width: 100%; border-collapse: collapse; text-align: left; }
        .items-table th { background: #f9f9f9; border-bottom: 1px solid #eee; padding: 10px; }
        .items-table td { border-bottom: 1px solid #eee; padding: 10px; }
        .total { text-align: right; margin-top: 20px; font-size: 20px; font-weight: bold; color: #27ae60; }
        .btn-print { background: #27ae60; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; border: none; cursor: pointer; }
        .no-print { margin-top: 30px; text-align: center; }
        @media print { .no-print { display: none; } .invoice-box { border: none; box-shadow: none; } }
    </style>
</head>
<body>

<div class="invoice-box">
    <div class="header">
        <div>
            <h1><i class="fas fa-file-invoice-dollar"></i> PHARMACY E-SYS</h1>
            <p>Kigali, Rwanda | Tel: +250 788 000 000</p>
        </div>
        <div style="text-align: right;">
            <h3>FAGITIRE #<?php echo $order['id']; ?></h3>
            <p>Itariki: <?php echo date('d/m/Y', strtotime($order['order_date'])); ?></p>
        </div>
    </div>

    <table class="details-table">
        <tr>
            <td>
                <strong>Umukiriya:</strong><br>
                <?php echo strtoupper($order['username']); ?><br>
                ID y'Umukoresha: #<?php echo $order['customer_id']; ?>
            </td>
            <td style="text-align: right;">
                <strong>Status:</strong><br>
                <span style="color: green; font-weight: bold;">
                    <i class="fas fa-check-circle"></i> <?php echo strtoupper($order['status']); ?>
                </span>
            </td>
        </tr>
    </table>

    <table class="items-table">
        <thead>
            <tr>
                <th>Ibisobanuro</th>
                <th style="text-align: right;">Igiciro (RWF)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Kugura imiti yatoranyijwe muri sisitemu</td>
                <td style="text-align: right;"><?php echo number_format($order['total_price'], 2); ?></td>
            </tr>
        </tbody>
    </table>

    <div class="total">
        Yose hamwe: <?php echo number_format($order['total_price'], 2); ?> RWF
    </div>

    <div style="margin-top: 50px; text-align: center; font-size: 12px; color: #999;">
        <p>Iyi fagitire ikozwe na sisitemu, ntisaba umukono. <br> Murakoze kugurira muri Pharmacy yacu!</p>
    </div>

    <div class="no-print">
        <button onclick="window.print()" class="btn-print"><i class="fas fa-print"></i> Sohora Fagitire (PDF)</button>
        <br><br>
        <a href="customer_dashboard.php" style="color: #666; text-decoration: none;"> <i class="fas fa-arrow-left"></i> Subira kuri Dashboard</a>
    </div>
</div>

</body>
</html>
