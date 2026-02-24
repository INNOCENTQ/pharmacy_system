<?php
include('db_config.php');
session_start();

// 1. Iyo ukanze buto, hindura status ako kanya
if(isset($_GET['approve_id'])) {
    $id = $_GET['approve_id'];
    // Twanditse Query yoroheje ititaye ku bindi bintu
    $sql = "UPDATE orders SET status = 'Yishuriwe' WHERE id = '$id'";
    
    if(mysqli_query($conn, $sql)) {
        echo "<script>alert('Byemejwe!'); window.location='manage_orders.php';</script>";
    } else {
        echo "Ikosa rya Database: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Orders</title>
    <style>
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 15px; border: 1px solid #ccc; text-align: left; }
        .confirm-btn { background: green; color: white; padding: 10px; text-decoration: none; border-radius: 5px; font-weight: bold; }
    </style>
</head>
<body>
    <h2><center>Ibyo abakiriya batumije</center></h2>
    <table>
        <tr style="background: #eee;">
            <th>ID</th>
            <th>Izina ry'Umukiriya</th>
            <th>Umuti yaguze</th>
            <th>Status ubu</th>
            <th>Action</th>
        </tr>

        <?php
        // 2. Tuzana orders ZOSE niyo zaba zirimo NULL kugira ngo buto iboneke
        $res = mysqli_query($conn, "SELECT * FROM orders");
        
        while($row = mysqli_fetch_assoc($res)) {
            echo "<tr>";
            echo "<td>" . $row['id'] . "</td>";
            echo "<td>" . ($row['customer_name'] ?? 'No Name') . "</td>";
            echo "<td>" . ($row['medicine_name'] ?? 'No Medicine') . "</td>";
            echo "<td><b>" . ($row['status'] ?: 'Pending') . "</b></td>";
            echo "<td>";
            
            // 3. Buto izagaragara igihe cyose status itari 'Yishuriwe'
            if($row['status'] != 'Yishuriwe') {
                echo "<a href='manage_orders.php?approve_id=" . $row['id'] . "' class='confirm-btn'>CONFIRM NOW</a>";
            } else {
                echo "<span style='color:green;'>Tayari!</span>";
            }
            
            echo "</td>";
            echo "</tr>";
        }
        ?>
    </table>
</body>
</html>
