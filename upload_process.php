<?php
session_start();
require('db_config.php');

if(isset($_POST['submit_prescription'])) {
    $user_id = $_SESSION['user_id'];
    $username = $_SESSION['username'];
    
    // Gucunga ifoto/file
    $file_name = $_FILES['prescription']['name'];
    $target = "uploads/" . basename($file_name);
    $file_type = strtolower(pathinfo($target, PATHINFO_EXTENSION));

    // Reba niba ari ifoto koko (jpg, png, pdf)
    if($file_type != "jpg" && $file_type != "png" && $file_type != "jpeg" && $file_type != "pdf") {
        echo "<script>alert('Wemerewe gushyiraho amafoto (JPG, PNG) cyangwa PDF gusa!'); window.history.back();</script>";
        exit();
    }

    if(move_uploaded_file($_FILES['prescription']['tmp_name'], $target)) {
        // Injiza muri database
        $sql = "INSERT INTO prescriptions (customer_id, customer_name, file_name) VALUES ('$user_id', '$username', '$file_name')";
        if(mysqli_query($conn, $sql)) {
            echo "<script>alert('Urupapuro rwoherejwe neza! Muganga ararusuzuma vuba.'); window.location='customer_dashboard.php';</script>";
        }
    } else {
        echo "Habaye ikosa mu kohereza ifoto.";
    }
}
?>
