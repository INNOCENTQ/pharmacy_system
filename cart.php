<?php
session_start();
include 'db.php';

// 1. Gushyira umuti mu gitebo (Add to Cart)
if (isset($_POST['add_to_cart'])) {
    $med_id = $_POST['med_id'];
    $med_name = $_POST['med_name'];
    $med_price = $_POST['med_price'];

    // Tekura amakuru y'umuti mu buryo bw'urutonde (Array)
    $item_array = array(
        'id'    => $med_id,
        'name'  => $med_name,
        'price' => $med_price,
        'qty'   => 1
    );

    // Niba igitebo gisanzwe kirimo ibintu, reba niba uyu muti urimo
    if (isset($_SESSION['cart'])) {
        $item_ids = array_column($_SESSION['cart'], 'id');
        
        if (!in_array($med_id, $item_ids)) {
            $_SESSION['cart'][] = $item_array;
            header("Location: customer_dashboard.php?msg=Umuti wongeye mu gitebo!");
            exit();
        } else {
            header("Location: customer_dashboard.php?error=Uyu muti usanzwe mu gitebo!");
            exit();
        }
    } else {
        // Niba igitebo cyari cyambaye ubusa, fungura gishya
        $_SESSION['cart'][] = $item_array;
        header("Location: customer_dashboard.php?msg=Umuti wongeye mu gitebo!");
        exit();
    }
}

// 2. Gukura umuti mu gitebo (Remove Item)
if (isset($_GET['action']) && $_GET['action'] == "delete") {
    $id_to_remove = $_GET['id'];
    
    foreach ($_SESSION['cart'] as $key => $value) {
        if ($value['id'] == $id_to_remove) {
            unset($_SESSION['cart'][$key]);
            // Re-index array kugira ngo itagira imyanya isigaye ubusa
            $_SESSION['cart'] = array_values($_SESSION['cart']);
            header("Location: checkout.php?msg=Umuti wekuwe mu gitebo");
            exit();
        }
    }
}

// 3. Toza igitebo cyose (Clear Cart)
if (isset($_GET['action']) && $_GET['action'] == "empty") {
    unset($_SESSION['cart']);
    header("Location: customer_dashboard.php?msg=Igitebo cyakuwemo byose");
    exit();
}
?>
