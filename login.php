<?php
session_start();
if (isset($_SESSION['user_type'])) {
    if ($_SESSION['user_type'] === 'admin') {
        header("Location: admin/admin_dashboard.php");
    } else {
        header("Location: user/user_dashboard.php");
    }
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Nepal Electricity Authority</title>
    <link rel="stylesheet" href="css/login_style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
</head>
<body>
    <div class="main-container">
        <!-- Logo Section -->
        <div class="logo-container">
            <img src="assets/nealogo3.jpg" alt="Logo" class="logo">
        </div>

        <!-- Login Interface -->
        <div class="login-container">
            <div class="login-box">
                <form action="process_login.php" method="POST" class="login-form">
                    <h2>Welcome Back!</h2>
                    <div class="input-group">
                        <input type="text" name="username" placeholder="Username" required>
                    </div>
                    <div class="input-group">
                        <input type="password" name="password" placeholder="Password" required>
                    </div>
                    <button type="submit" name="login" class="login-btn">Login</button>
                    <p class="register-link">New here? <a href="register.php">Create an account</a></p>
                </form>
            </div>
        </div>
    </div>
</body>

</html>