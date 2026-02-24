<?php
// Huza na database (izina ryayo rigomba kuba pharmacy_db cyangwa iryo wahisemo)
$conn = new mysqli("localhost", "root", "", "pharmacy_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Query yo kuzana amagurisha yose
$sql = "SELECT id, medicine_name, quantity, total_price, sale_date FROM sales ORDER BY sale_date DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="rw">
<head>
    <meta charset="UTF-8">
    <title>Gucunga Amagurisha - Pharmacy</title>
    
<link rel="stylesheet" href="css/all.min.css">

</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Urutonde rw'Amagurisha</h4>
            <a href="add_sale.php" class="btn btn-light btn-sm">Ongeramo Igurisha</a>
        </div>
        <div class="card-body">
            <table class="table table-hover table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Umuti</th>
                        <th>Ingano</th>
                        <th>Igiciro Yose</th>
                        <th>Itariki</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result->num_rows > 0): ?>
                        <?php while($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?= $row['id'] ?></td>
                                <td><?= $row['medicine_name'] ?></td>
                                <td><?= $row['quantity'] ?></td>
                                <td><?= number_format($row['total_price'], 2) ?> RWF</td>
                                <td><?= $row['sale_date'] ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted">Nta magurisha yabonetse.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>
<?php $conn->close(); ?>
