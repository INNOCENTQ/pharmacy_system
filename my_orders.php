<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require('db_config.php');

// 1. --- LOGIC Y'URURIMI ---
if (isset($_GET['lang'])) { $_SESSION['lang'] = $_GET['lang']; }
$lang = $_SESSION['lang'] ?? 'rw';

$texts = [
    'rw' => [
        'title' => 'Amagura yanjye', 'back' => 'Garuka kuri Dashboard',
        'med' => 'Umuti', 'price' => 'Igiciro', 'date' => 'Itariki', 'status' => 'Imiterere',
        'no_orders' => 'Ntabwo uragura umuti na mwe ubu.', 'pending' => 'Irimo gutunganywa', 'done' => 'Yishuriwe'
    ],
    'en' => [
        'title' => 'My Orders', 'back' => 'Back to Dashboard',
        'med' => 'Medicine', 'price' => 'Price', 'date' => 'Date', 'status' => 'Status',
        'no_orders' => 'You have no orders yet.', 'pending' => 'Pending', 'done' => 'Paid / Delivered'
    ]
];
$t = $texts[$lang];

// 2. --- SECURITY ---
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php"); exit();
}

$user_id = $_SESSION['user_id'];
?>

<!DOCTYPE html>
<html lang="<?php echo $lang; ?>">
<head>
    <meta charset="UTF-8">
    <title><?php echo $t['title']; ?> | E-Pharmacy</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com">
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f7f6; margin: 0; padding: 40px; }
        .container { max-width: 900px; margin: auto; background: white; padding: 30px; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); }
        h2 { color: #2c3e50; border-bottom: 2px solid #2ecc71; padding-bottom: 10px; margin-bottom: 30px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 15px; border-bottom: 1px solid #eee; text-align: left; }
        th { background: #f8f9fa; color: #7f8c8d; font-size: 13px; text-transform: uppercase; }
        .status-badge { padding: 5px 12px; border-radius: 20px; font-size: 12px; font-weight: bold; color: white; }
        .pending { background: #e67e22; } /* Orange */
        .completed { background: #27ae60; } /* Green */
        .back-link { display: inline-block; margin-bottom: 20px; text-decoration: none; color: #3498db; font-weight: bold; }
    </style>
</head>
<body>

<div class="container">
    <a href="customer_dashboard.php" class="back-link"><i class="fas fa-arrow-left"></i> <?php echo $t['back']; ?></a>
    
    <h2><i class="fas fa-receipt"></i> <?php echo $t['title']; ?></h2>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th><?php echo $t['med']; ?></th>
                <th><?php echo $t['price']; ?></th>
                <th><?php echo $t['date']; ?></th>
                <th><?php echo $t['status']; ?></th>
            </tr>
        </thead>
        <tbody>
            <?php
            // 3. Kuzana orders z'uyu muntu gusa
            $query = "SELECT * FROM orders WHERE customer_id = '$user_id' ORDER BY order_date DESC";
            $result = mysqli_query($conn, $query);

            if (mysqli_num_rows($result) > 0) {
                while($row = mysqli_fetch_assoc($result)) {
                    // Reba niba amakuru abaho (isset) kugira ngo Warnings zishire
                    $med_name = $row['medicine_name'] ?? 'Nta muti';
                    $price = isset($row['price']) ? number_format($row['price']) : '0';
                    $status = $row['status'] ?? 'Irimo gutunganywa';
                    $date = isset($row['order_date']) ? date('d M, Y', strtotime($row['order_date'])) : '---';
                    
                    // Hitamo ibara rya Badge
                    $badge_class = ($status == 'Yishuriwe') ? 'completed' : 'pending';
                    $status_text = ($status == 'Yishuriwe') ? $t['done'] : $t['pending'];

                    echo "<tr>
                            <td>#{$row['id']}</td>
                            <td><b>{$med_name}</b></td>
                            <td>{$price} RWF</td>
                            <td>{$date}</td>
                            <td><span class='status-badge {$badge_class}'>{$status_text}</span></td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='5' style='text-align:center; padding:30px; color:#95a5a6;'>{$t['no_orders']}</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

</body>
</html>
