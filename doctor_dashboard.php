<?php
include('db_config.php');
session_start();

// 1. Ububasha: Reba niba ari umuganga koko
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'pharmacist') {
    header("Location: login.php");
    exit();
}

// 2. Logic yo kwinjiza umuti n'ifoto
if(isset($_POST['add_medicine'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $qty = $_POST['qty'];
    
    // Gucunga ifoto
    $image_name = $_FILES['med_image']['name'];
    $target = "uploads/".basename($image_name);
    move_uploaded_file($_FILES['med_image']['tmp_name'], $target);

    $sql = "INSERT INTO medicines (name, price, stock_quantity, image) VALUES ('$name', '$price', '$qty', '$image_name')";
    mysqli_query($conn, $sql);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pharmacist Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com">
    <style>
        body { font-family: sans-serif; display: flex; }
        .sidebar { width: 250px; background: #2c3e50; color: white; height: 100vh; padding: 20px; }
        .main { flex: 1; padding: 30px; background: #f4f7f6; }
        .card { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        input { width: 100%; padding: 10px; margin: 10px 0; }
        .btn { background: #27ae60; color: white; border: none; padding: 10px 20px; cursor: pointer; }
    </style>
</head>
<body>

<div class="sidebar">
    <h2><i class="fas fa-user-md"></i> Pharmacist</h2>
    <hr>
    <p><i class="fas fa-pills"></i> Manage Stock</p>
    <p><i class="fas fa-shopping-cart"></i> <a href="manage_orders.php" style="color:white; text-decoration:none;">View Orders</a></p>
    <p><i class="fas fa-sign-out-alt"></i> <a href="logout.php" style="color:red;">Logout</a></p>
</div>

<div class="main">
    <div class="card">
        <h3><i class="fas fa-plus-circle"></i> Injiza Umuti Mushya</h3>
        <form method="POST" enctype="multipart/form-data">
            <input type="text" name="name" placeholder="Izina ry'umuti" required>
            <input type="number" name="price" placeholder="Igiciro (FRW)" required>
            <input type="number" name="qty" placeholder="Umubare (Quantity)" required>
            <label>Hitamo Ifoto:</label>
            <input type="file" name="med_image" accept="image/*" required>
            <button type="submit" name="add_medicine" class="btn">Bika Umuti</button>
        </form>
    </div>

    <hr>
    <h3>Imiti iri mu bubiko</h3>
    <table border="1" width="100%" style="background:white; text-align:center;">
        <tr>
            <th>Ifoto</th>
            <th>Izina</th>
            <th>Igiciro</th>
            <th>Stock</th>
        </tr>
        <?php
        $res = mysqli_query($conn, "SELECT * FROM medicines");
        while($row = mysqli_fetch_assoc($res)) {
            echo "<tr>
                    <td><img src='uploads/{$row['image']}' width='50'></td>
                    <td>{$row['name']}</td>
                    <td>{$row['price']} FRW</td>
                    <td>{$row['stock_quantity']}</td>
                  </tr>";
        }
        ?>
    </table>
</div>

<div style="background: #fff3cd; border-left: 5px solid #ffecb5; padding: 15px; margin-bottom: 20px;">
    <h4><i class="fas fa-exclamation-triangle"></i> Integuza y'ububiko (Low Stock Alert)</h4>
    <?php
    $low_stock = mysqli_query($conn, "SELECT name, stock_quantity FROM medicines WHERE stock_quantity < 10");
    if(mysqli_num_rows($low_stock) > 0) {
        while($item = mysqli_fetch_assoc($low_stock)) {
            echo "<p style='color: #856404;'>Umuti witwa <b>{$item['name']}</b> ushigaje: <b>{$item['stock_quantity']}</b> gusa!</p>";
        }
    } else {
        echo "<p>Imiti yose irahagije mu bubiko.</p>";
    }
    ?>
</div>


</body>
</html>
