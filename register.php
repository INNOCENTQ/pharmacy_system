<?php
include 'db.php'; 

if (isset($_POST['register'])) {
    // Fata amakuru avuye muri form
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password']; // Inama: Uzakoreshe password_hash() mu mushinga mugari
    $role = $_POST['role'];

    // 1. Reba niba izina ryamaze gukoreshwa (Check if username exists)
    $check_query = "SELECT * FROM users WHERE username = '$username'";
    $check_result = mysqli_query($conn, $check_query);

    if (mysqli_num_rows($check_result) > 0) {
        $error = "this name was used more times!";
    } else {
        // 2. Injiza umukoresha mushya muri database
        $sql = "INSERT INTO users (username, password, role) VALUES ('$username', '$password', '$role')";
        
        if (mysqli_query($conn, $sql)) {
            // Niba byakunze, mwohereze kuri Login
            header("Location: login.php?success=account was created!try to enter now.");
            exit();
        } else {
            $error = "registration fails!: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="rw">
<head>
    <meta charset="UTF-8">
    <title>Kwiyandikisha - Pharmacy System</title>
    <link rel="stylesheet" href="style.css">
    
<link rel="stylesheet" href="css/all.min.css">

    <style>
        body { display: flex; justify-content: center; align-items: center; height: 100vh; background: #f0f2f5; margin: 0; }
        .reg-card { background: white; padding: 40px; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); width: 100%; max-width: 400px; }
        .reg-card h2 { text-align: center; color: #27ae60; margin-bottom: 20px; }
        .error-msg { background: #fab1a0; color: #d63031; padding: 10px; border-radius: 5px; margin-bottom: 15px; text-align: center; font-size: 14px; }
    </style>
</head>
<body>

<div class="reg-card">
    <h2><i class="fas fa-user-plus"></i>create account</h2>

    <?php if(isset($error)) { echo "<div class='error-msg'>$error</div>"; } ?>

    <form action="register.php" method="POST">
        <label><i class="fas fa-user"></i>Username</label>
        <input type="text" name="username" placeholder="enter your name" required>

        <label><i class="fas fa-lock"></i>Password</label>
        <input type="password"  name="password" values="password" placeholder="inter your password" required>

        <label><i class="fas fa-briefcase"></i>Role</label>
        <select name="role" required>
            <option value="customer">Patient</option>
            <option value="pharmacist">Pharmacist</option>
        </select>

        <button type="submit" name="register" class="btn" style="width: 100%; margin-top: 20px;">
            submit
        </button>
    </form>

    <p style="text-align: center; margin-top: 15px; font-size: 14px;">
        you already exist? <a href="login.php" style="color: #27ae60; font-weight: bold;">login</a>
    </p>
</div>

</body>
</html>
