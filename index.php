<?php 
include('db_config.php'); 
session_start(); 
?>
<!DOCTYPE html>
<html lang="rw">
<head>
    <meta charset="UTF-8">
    <title>E-Pharmacy | Gura Imiti</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com">
    <style>
        body { font-family: 'Segoe UI', sans-serif; margin: 0; background: #f4f7f6; }
        nav { background: #2c3e50; padding: 15px 50px; display: flex; justify-content: space-between; color: white; position: sticky; top: 0; z-index: 1000; }
        .medicine-container { padding: 40px; display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 25px; }
        .medicine-card { background: white; padding: 20px; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); text-align: center; transition: 0.3s; }
        .medicine-card:hover { transform: translateY(-5px); }
        .medicine-card img { width: 100%; height: 200px; object-fit: cover; border-radius: 10px; margin-bottom: 15px; }
        .price { color: #27ae60; font-weight: bold; font-size: 1.2rem; }
        .buy-btn { background: #2ecc71; color: white; border: none; padding: 10px 25px; border-radius: 50px; cursor: pointer; font-weight: bold; margin-top: 10px; }
        .buy-btn:hover { background: #27ae60; }
        .out-of-stock { color: #e74c3c; font-weight: bold; }
        .cart-badge { background: #e74c3c; color: white; padding: 2px 8px; border-radius: 50%; font-size: 14px; }
    </style>
</head>
<body>

<nav>
    <div class="logo"><h2><i class="fas fa-prescription-bottle-medical"></i> E-PHARMACY</h2></div>
    <div class="menu">
        <a href="my_orders.php" style="color:white; text-decoration:none; margin-right:20px;">Ibyo natumije</a>
        <a href="cart.php" style="color:white; text-decoration:none;">
            <i class="fas fa-shopping-cart"></i> Agatebo 
            <span id="cart-count" class="cart-badge">
                <?php echo isset($_SESSION['cart']) ? count($_SESSION['cart']) : '0'; ?>
            </span>
        </a>
    </div>
</nav>

<h1 style="text-align:center; margin-top:30px;">Imiti Iboneka ubu</h1>

<div class="medicine-container">
    <?php
    // Kuzana imiti yose iri mu bubiko (Stock > 0)
    $query = "SELECT * FROM medicines WHERE stock_quantity > 0";
    $result = mysqli_query($conn, $query);

    if(mysqli_num_rows($result) > 0) {
        while($row = mysqli_fetch_assoc($result)) {
            // Reba niba ifoto ibaho, bitaba ibyo koresha default
            $image_path = !empty($row['image']) ? "uploads/".$row['image'] : "uploads/default.jpg";
            ?>
            <div class="medicine-card">
                <img src="<?php echo $image_path; ?>" alt="<?php echo $row['name']; ?>">
                <h3><?php echo $row['name']; ?></h3>
                <p class="price"><?php echo number_format($row['price']); ?> FRW</p>
                <p>Muri Stock: <?php echo $row['stock_quantity']; ?></p>
                
                <button class="buy-btn" onclick="addToCart(<?php echo $row['id']; ?>)">
                    <i class="fas fa-cart-plus"></i> Gura
                </button>
            </div>
            <?php
        }
    } else {
        echo "<p style='grid-column: 1/-1; text-align:center;'>Nta miti ihari ubu.</p>";
    }
    ?>
</div>

<script>
function addToCart(medicineId) {
    fetch('add_to_cart.php?id=' + medicineId)
    .then(response => response.text())
    .then(data => {
        document.getElementById('cart-count').innerText = data;
        alert("Umuti wongeye mu gatebo!");
    })
    .catch(err => console.error("Error:", err));
}
</script>

</body>
</html>
