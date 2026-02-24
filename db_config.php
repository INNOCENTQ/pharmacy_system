<?php
// Amakuru yo guhuza na Database ya XAMPP
$servername = "localhost";
$username = "root";
$password = ""; // Muri XAMPP ubusanzwe nta password iba ihari
$dbname = "pharmacy_db";

// Gufungura umuyoboro (Connection)
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Reba niba umuyoboro wafungutse neza
if (!$conn) {
    die("Guhuza na Database byanze: " . mysqli_connect_error());
}
?>
