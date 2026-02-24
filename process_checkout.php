<?php
session_start();
include 'db.php';

// 1. Genyura niba umukiriya yinjiye kandi niba igitebo kirimo imiti
if (!isset($_SESSION['user_id']) || !isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header("Location: customer_dashboard.php?error=Igitebo cyawe ntikirimo ubusa cyangwa ntiwinjiye!");
    exit();
}

$user_id = $_SESSION['user_id'];
$total_price = 0;

// 2. Bara igiciro cyose hamwe (Total Price)
foreach ($_SESSION['cart'] as $item) {
    $total_price += $item['price'];
}

// 3. Injiza "Order" nshya muri table ya `orders`
$sql_order = "INSERT INTO orders (customer_id, total_price, status) VALUES ('$user_id', '$total_price', 'paid')";

if (mysqli_query($conn, $sql_order)) {
    $order_id = mysqli_insert_id($conn); // Fata ID ya fagitire nshya imaze kubikwa

    // 4. Gabanya stock y'imiti muri table ya `medicines` (Inventory Update)
    foreach ($_SESSION['cart'] as $item) {
        $med_id = $item['id'];
        $update_stock = "UPDATE medicines SET stock_qty = stock_qty - 1 WHERE id = '$med_id'";
        mysqli_query($conn, $update_stock);
    }

    // 5. Toza igitebo (Clear Session Cart) kuko yamaze kwishyura
    unset($_SESSION['cart']);

    // 6. Mwohereze kuri Fagitire ye (Invoice)
    header("Location: invoice.php?order_id=" . $order_id);
    exit();

} else {
    // Niba habayemo ikosa mu kubika muri database
    echo "Habaye ikibazo mu kurangiza igura: " . mysqli_error($conn);
}
?>
