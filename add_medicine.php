<?php
session_start();
include 'db.php';

if (isset($_POST['save_medicine'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $expiry = $_POST['expiry'];

    $sql = "INSERT INTO medicines (name, price, stock_qty, expiry_date) VALUES ('$name', '$price', '$stock', '$expiry')";
    
    if (mysqli_query($conn, $sql)) {
        header("Location: pharmacist_dashboard.php?msg=medicine added success!");
    } else {
        echo "error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Adding Medicine</title>
    <link rel="stylesheet" href="style.css">
</head>
<body style="display: flex; justify-content: center; align-items: center; height: 100vh;">
    <div class="card" style="width: 400px;">
        <h3>Add New Medicine</h3>
        <form method="POST">
            <input type="text" name="name" placeholder="name of medicine" required>
            <input type="number" name="price" placeholder="amount (RWF)" required>
            <input type="number" name="stock" placeholder="number (Stock)" required>
            <label>Exp Date:</label>
            <input type="date" name="expiry" required>
            <button type="submit" name="save_medicine" class="btn">storeMedic</button>
            <a href="pharmacist_dashboard.php">GoBack</a>
        </form>
    </div>
</body>
</html>
