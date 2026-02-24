<?php
session_start();
include 'db.php';

if (isset($_GET['id']) && isset($_GET['action'])) {
    $id = $_GET['id'];
    $action = $_GET['action'];
    $status = ($action == 'approve') ? 'approved' : 'rejected';

    $sql = "UPDATE prescriptions SET status = '$status' WHERE id = $id";
    
    if (mysqli_query($conn, $sql)) {
        header("Location: pharmacist_dashboard.php?msg=Urupapuro rwahinduriwe status!");
    } else {
        echo "Habaye ikibazo: " . mysqli_error($conn);
    }
}
?>
