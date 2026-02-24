<?php 
session_start();
include 'db.php'; 
?>
<!DOCTYPE html>
<html lang="rw">
<head>
    <meta charset="UTF-8">
    <title>login into Pharmacy</title>
   
    <link rel="stylesheet" href="style.css">
   
<link rel="stylesheet" href="css/all.min.css">

    <style>
        body { 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            height: 100vh; 
            background: #f0f2f5; 
            margin: 0; 
            font-family: 'Segoe UI', Tahoma, sans-serif;
        }
        .login-card { 
            background: white; 
            padding: 40px; 
            border-radius: 15px; 
            box-shadow: 0 10px 25px rgba(0,0,0,0.1); 
            width: 100%; 
            max-width: 350px; 
        }
        .login-card h2 { text-align: center; color: #27ae60; }
        .success-msg { color: #27ae60; background: #eafff5; padding: 10px; border-radius: 5px; text-align: center; font-size: 14px; margin-bottom: 15px; }
        input { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background: #27ae60; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; transition: 0.3s; }
        button:hover { background: #219150; }
    </style>
</head>
<body>

<div class="login-card">
    <h2><i class="fas fa-sign-in-alt"></i>Login</h2>

    
    <?php if(isset($_GET['success'])): ?>
        <div class="success-msg"><?php echo $_GET['success']; ?></div>
    <?php endif; ?>

    <form action="login_process.php" method="POST">
        <label>Username</label>
        <input type="text" name="username" placeholder="enter your name" required>

        <label>Password</label>
        <input type="password" name="password" placeholder="enter your password" required>

        <button type="submit">Login</button>
    </form>

    <p style="text-align: center; margin-top: 20px; font-size: 14px;">
        do you have account? <a href="register.php" style="color: #27ae60; font-weight: bold;">SignUp</a>
    </p>
</div>

</body>
</html>
