<?php
include('db_config.php');
session_start();

// Reba niba umukiriya yinjiye kandi agatebo gafite ibintu
if(isset($_SESSION['user_id']) && !empty($_SESSION['cart'])) {
    
    $customer_id = $_SESSION['user_id'];
    $customer_name = $_SESSION['username']; // Izina ry'uwaguze

    foreach($_SESSION['cart'] as $medicine_id) {
        // 1. Shaka amakuru y'umuti (Izina n'Igiciro) muri Table ya medicines
        $res = mysqli_query($conn, "SELECT name, price FROM medicines WHERE id = '$medicine_id'");
        $med = mysqli_fetch_assoc($res);
        
        $med_name = $med['name'];
        $price = $med['price'];

        // 2. Injiza muri Table ya orders (Hano niho twakosoye amakuru ya NULL)
        $sql = "INSERT INTO orders (customer_id, customer_name, medicine_name, price, status) 
                VALUES ('$customer_id', '$customer_name', '$med_name', '$price', 'Irimo gutunganywa')";
        
        mysqli_query($conn, $sql);
    }

    // 3. Siba agatebo kuko bamaze kugura
    unset($_SESSION['cart']);
    header("Location: my_orders.php?msg=success");
} else {
    echo "Agatebo kanyu karimo ubusa cyangwa ntabwo mwinjiye (Login).";
}
?>
