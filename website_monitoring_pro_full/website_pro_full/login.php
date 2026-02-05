<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = $_POST['username'];
    $pass = $_POST['password'];
    if ($user === 'rumahorange' && $pass === 'zak1601') {
        $_SESSION['login'] = true;
        header('Location: dashboard.php');
        exit;
    } else {
        $error = "❌ Username atau password salah";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login | Rumah Orange</title>

<style>
    * {
        box-sizing: border-box;
        font-family: 'Segoe UI', sans-serif;
    }

    body {
        margin: 0;
        height: 100vh;
        background: linear-gradient(135deg, #4CAF50, #A5D6A7);
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .login-box {
        background: rgba(255, 255, 255, 0.96);
        width: 380px;
        padding: 35px;
        border-radius: 18px;
        box-shadow: 0 12px 35px rgba(0,0,0,0.25);
        text-align: center;
    }

    .logo {
        width: 150px;
        margin-bottom: 10px;
    }

    .login-box h2 {
        color: #2E7D32;
        margin-bottom: 20px;
    }

    .login-box input {
        width: 100%;
        padding: 12px;
        margin: 10px 0;
        border-radius: 8px;
        border: 1px solid #ccc;
        font-size: 15px;
    }

    .login-box input:focus {
        outline: none;
        border-color: #4CAF50;
        box-shadow: 0 0 6px #81C784;
    }

    .login-box button {
        width: 100%;
        padding: 12px;
        background: #4CAF50;
        border: none;
        color: white;
        font-size: 16px;
        border-radius: 8px;
        cursor: pointer;
        margin-top: 10px;
        transition: 0.3s;
    }

    .login-box button:hover {
        background: #388E3C;
    }

    .error {
        color: #D32F2F;
        font-size: 14px;
        margin-bottom: 10px;
    }

    .footer-text {
        margin-top: 15px;
        font-size: 12px;
        color: #666;
    }
</style>
</head>

<body>

<div class="login-box">

    <!-- LOGO RUMAH ORANGE -->
    <img src="images/logo-rumahorange.jpg" alt="Rumah Orange" class="logo">

    <h2>Smart Garden Login</h2>

    <?php if (!empty($error)) : ?>
        <div class="error"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Masuk</button>
    </form>

    <div class="footer-text">
        Monitoring Suhu Tanah, Penyiraman & Pemupukan Otomatis 🌱
    </div>

</div>

</body>
</html>
