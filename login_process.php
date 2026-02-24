<?php
session_start(); // Tangiza session kugirango ubike amakuru y'umukoresha
include 'db.php'; // Huza na database (shimangira ko ufite dosiye ya db.php ihuzwa na database)

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Fata amakuru avuye muri form ya login
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']); // Hano twongeyeho escaping kubera umutekano

    // Shaka umukoresha muri database
    $query = "SELECT * FROM users WHERE username='$username'"; // Gushaka ukoresheje username gusa
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);

        // Kugenzura password (bikwiye gukoresha password hashing mu gusaba byukuri)
        // Uru ni urugero rusanzwe, koresha password_verify() ku password zahashinzwe
        if ($password == $user['password']) {
            // Bika amakuru y'ingenzi muri Session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            // Kohereza umuntu kuri Dashboard bitewe na Role ye
            if ($user['role'] == 'pharmacist') {
                header("Location: pharmacist_dashboard.php");
                exit();
            } else if ($user['role'] == 'customer') {
                header("Location: customer_dashboard.php");
                exit();
            } else {
                // Niba hari indi role nka admin cyangwa indi
                header("Location: index.php"); // Cyangwa urupapuro rwa admin
                exit();
            }
        } else {
            // Niba password itariyo
            header("Location: login.php?error=Ijambo ry'ibanga si ryo!");
            exit();
        }
    } else {
        // Niba username itaboneka
        header("Location: login.php?error=Izina ry'umukoresha si ryo cyangwa ntiribaho!");
        exit();
    }
} else {
    // Niba umuntu ageze kuri iyi dosiye atanyuze kuri form ya POST
    header("Location: login.php");
    exit();
}
?>
