<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require('db_config.php');
require('languages.php');

// 1. Hitamo ururimi
if(isset($_GET['lang'])) { $_SESSION['lang'] = $_GET['lang']; }
$lang = $_SESSION['lang'] ?? 'rw';
$txt = $languages[$lang];

// 2. Logic: Kwemeza Order & Gabanya Stock
if(isset($_GET['approve_id'])) {
    $id = $_GET['approve_id'];
    $order_q = mysqli_query($conn, "SELECT medicine_name FROM orders WHERE id = '$id'");
    $order_d = mysqli_fetch_assoc($order_q);
    $m_name = $order_d['medicine_name'];
    mysqli_query($conn, "UPDATE medicines SET stock_quantity = stock_quantity - 1 WHERE name = '$m_name' AND stock_quantity > 0");
    mysqli_query($conn, "UPDATE orders SET status = 'Yishuriwe' WHERE id = '$id'");
    header("Location: pharmacist_dashboard.php?view=orders"); exit();
}

// 3. Logic: Gusiba Umuti
if(isset($_GET['delete_med_id'])) {
    $id = $_GET['delete_med_id'];
    mysqli_query($conn, "DELETE FROM medicines WHERE id = '$id'");
    header("Location: pharmacist_dashboard.php?view=stock"); exit();
}

// 4. Logic: Injiza Umuti
if(isset($_POST['add_medicine'])) {
    $n = mysqli_real_escape_string($conn, $_POST['name']);
    $p = $_POST['price']; $q = $_POST['qty'];
    $img = $_FILES['med_image']['name'];
    if(move_uploaded_file($_FILES['med_image']['tmp_name'], "uploads/".$img)) {
        mysqli_query($conn, "INSERT INTO medicines (`name`, `price`, `stock_quantity`, `image`) VALUES ('$n', '$p', '$q', '$img')");
    }
}
?>

<!DOCTYPE html>
<html lang="rw">
<head>
    <meta charset="UTF-8">
    <title>Pharmacy Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com">
    <style>
        body { font-family: 'Segoe UI', sans-serif; margin: 0; display: flex; background: #f4f7f6; }
        .sidebar { width: 260px; background: #2c3e50; color: white; height: 100vh; position: fixed; padding: 20px; box-sizing: border-box; }
        .sidebar a { color: #bdc3c7; text-decoration: none; display: block; padding: 12px; margin-bottom: 5px; border-radius: 8px; }
        .sidebar a:hover, .active { background: #34495e; color: white; }
        .lang-btn { display: inline-block; padding: 5px 10px; border-radius: 4px; color: white; text-decoration: none; font-size: 12px; margin-bottom: 20px; }
        .main-content { margin-left: 260px; padding: 30px; width: 100%; }
        .stats { display: flex; gap: 20px; margin-bottom: 30px; }
        .stat-card { flex: 1; padding: 20px; border-radius: 12px; color: white; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        .card { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; border-bottom: 1px solid #eee; text-align: left; }
        .btn { padding: 6px 12px; border-radius: 5px; text-decoration: none; font-weight: bold; font-size: 13px; }
    </style>
</head>
<body>

<div class="sidebar">
    <div style="text-align:center;">
        <a href="?lang=rw" class="lang-btn" style="background:<?php echo $lang=='rw'?'#2ecc71':'#7f8c8d';?>">RW</a>
        <a href="?lang=en" class="lang-btn" style="background:<?php echo $lang=='en'?'#2ecc71':'#7f8c8d';?>">EN</a>
    </div>
    <h2><i class="fas fa-user-md"></i> <?php echo $txt['dashboard']; ?></h2>
    <a href="?view=stock" class="<?php echo (!isset($_GET['view']) || $_GET['view']=='stock')?'active':'';?>"><i class="fas fa-pills"></i> <?php echo $txt['stock']; ?></a>
    <a href="?view=orders" class="<?php echo ($_GET['view']=='orders')?'active':'';?>"><i class="fas fa-shopping-cart"></i> <?php echo $txt['orders']; ?></a>
    <a href="logout.php" style="color:#e74c3c; margin-top:30px;"><i class="fas fa-sign-out-alt"></i> <?php echo $txt['logout']; ?></a>
</div>

<div class="main-content">
    <div class="stats">
        <div class="stat-card" style="background:#27ae60;">
            <p><?php echo $txt['profit']; ?></p>
            <?php $res=mysqli_query($conn,"SELECT SUM(price) as t FROM orders WHERE status='Yishuriwe'"); $d=mysqli_fetch_assoc($res); echo "<h2>".number_format($d['t']??0)." FRW</h2>"; ?>
        </div>
        <div class="stat-card" style="background:#e67e22;">
            <p><?php echo $txt['total_orders']; ?></p>
            <?php $res=mysqli_query($conn,"SELECT COUNT(*) as c FROM orders"); $d=mysqli_fetch_assoc($res); echo "<h2>".$d['c']."</h2>"; ?>
        </div>
    </div>

    <?php if(isset($_GET['view']) && $_GET['view']=='orders'): ?>
        <div class="card">
            <h3><?php echo $txt['orders']; ?></h3>
            <table>
                <tr><th>Umukiriya</th><th>Umuti</th><th>Status</th><th>Action</th></tr>
                <?php $res=mysqli_query($conn,"SELECT * FROM orders ORDER BY id DESC"); while($r=mysqli_fetch_assoc($res)): ?>
                <tr>
                    <td><?php echo $r['customer_name']; ?></td>
                    <td><?php echo $r['medicine_name']; ?></td>
                    <td><b style="color:<?php echo $r['status']=='Yishuriwe'?'green':'orange';?>"><?php echo $r['status']; ?></b></td>
                    <td><?php if($r['status']!='Yishuriwe'): ?><a href="?approve_id=<?php echo $r['id']; ?>" class="btn" style="background:#27ae60; color:white;"><?php echo $txt['confirm']; ?></a><?php endif; ?></td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
    <?php else: ?>
        <div class="card">
            <h3><?php echo $txt['add_med']; ?></h3>
            <form method="POST" enctype="multipart/form-data">
                <input type="text" name="name" placeholder="<?php echo $txt['name']; ?>" required>
                <input type="number" name="price" placeholder="<?php echo $txt['price']; ?>" required>
                <input type="number" name="qty" placeholder="Stock" required>
                <input type="file" name="med_image" required>
                <button type="submit" name="add_medicine" class="btn" style="background:#3498db; color:white;"><?php echo $txt['save']; ?></button>
            </form>
        </div>
        <div class="card">
            <h3><?php echo $txt['med_list']; ?></h3>
            <table>
                <tr><th>Ifoto</th><th>Izina</th><th>Stock</th><th>Action</th></tr>
                <?php $res=mysqli_query($conn,"SELECT * FROM medicines"); while($m=mysqli_fetch_assoc($res)): ?>
                <tr>
                    <td><img src="uploads/<?php echo $m['image']; ?>" width="40" height="40" style="border-radius:5px;"></td>
                    <td><?php echo $m['name']; ?></td>
                    <td><?php echo $m['stock_quantity']; ?></td>
                    <td><a href="?delete_med_id=<?php echo $m['id']; ?>" class="btn" style="background:#e74c3c; color:white;" onclick="return confirm('Siba?')"><?php echo $txt['delete']; ?></a></td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
    <?php endif; ?>
</div>
</body>
</html>
