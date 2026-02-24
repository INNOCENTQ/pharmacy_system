<?php
session_start();
include 'db.php';

// 1. Genyura niba umukiriya yinjiye (Security)
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];
    
    // 2. Tegura aho ifoto ijya (Folder: uploads)
    $target_dir = "uploads/";
    
    // Niba folder idahari, yikore (Muri Localhost biba byiza kuyikora intoki)
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    // Hindura izina ry'ifoto kugira ngo zidahura (urugero: user1_162534.jpg)
    $file_extension = pathinfo($_FILES["prescription"]["name"], PATHINFO_EXTENSION);
    $new_filename = "user" . $user_id . "_" . time() . "." . $file_extension;
    $target_file = $target_dir . $new_filename;

    $upload_ok = 1;

    // 3. Genyura niba ari ifoto koko
    $check = getimagesize($_FILES["prescription"]["tmp_name"]);
    if ($check === false) {
        header("Location: customer_dashboard.php?error=Iyi file si ifoto!");
        $upload_ok = 0;
    }

    // 4. Genyura ingano (Limit 5MB)
    if ($_FILES["prescription"]["size"] > 5000000) {
        header("Location: customer_dashboard.php?error=Ifoto ni nini cyane!");
        $upload_ok = 0;
    }

    // 5. Kwemerera ama-formats amwe namwe
    $allowed = ["jpg", "png", "jpeg", "pdf"];
    if (!in_array(strtolower($file_extension), $allowed)) {
        header("Location: customer_dashboard.php?error=Ubwoko bwa file ntubwemewe (JPG, PNG, PDF gusa)!");
        $upload_ok = 0;
    }

    // 6. Niba byose ari sawa, bika ifoto n'amakuru muri Database
    if ($upload_ok == 1) {
        if (move_uploaded_file($_FILES["prescription"]["tmp_name"], $target_file)) {
            
            // Bika izina ry'ifoto muri Table ya prescriptions
            $sql = "INSERT INTO prescriptions (customer_id, prescription_image, status) VALUES ('$user_id', '$new_filename', 'pending')";
            
            if (mysqli_query($conn, $sql)) {
                header("Location: customer_dashboard.php?msg=Urupapuro rwoherejwe neza! Tegereza umuganga arwemeze.");
            } else {
                header("Location: customer_dashboard.php?error=Habaye ikibazo mu kubika muri Database");
            }
        } else {
            header("Location: customer_dashboard.php?error=Ifoto yanze kujya muri Folder");
        }
    }
}
?>
