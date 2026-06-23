<?php
require 'koneksi.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (!empty($email) && !empty($password)) {
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $res = $stmt->get_result();

        if ($res->num_rows === 1) {
            $user = $res->fetch_assoc();

            // cek apakah password di database hash atau plaintext
            if (
                password_verify($password, $user['password']) ||
                $password === $user['password'] // fallback jika masih plaintext
            ) {
                $_SESSION['user'] = $user;
                header("Location: user.php");
                exit;
            }
        }
    }

    header("Location: login.php?error=1");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login - Perpustakaan Arten</title>
  <style>
    * { box-sizing: border-box; }
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      margin: 0;
      padding: 0;
      background:url('image/Indonesias National Library_ Jakarta, IDN_.jpg');
      display: flex;
      height: 100vh;
      align-items: center;
      justify-content: center;
    }
    .wrapper {
      display: flex;
      background-color: white;
      border-radius: 12px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.1);
      overflow: hidden;
      max-width: 900px;
      width: 100%;
    }
    .illustration {
      flex: 1;
      background: url('image/Perpustakaan.jpg') no-repeat center;
      background-size: cover;
      min-height: 400px;
    }
    .login-form {
      flex: 1;
      padding: 40px;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }
    .login-form h2 {
      margin-bottom: 8px;
      font-size: 28px;
      color: #2c3e50;
    }
    .login-form p.desc {
      margin-bottom: 24px;
      font-size: 16px;
      color: #555;
    }
    .login-form input[type="email"],
    .login-form input[type="password"] {
      width: 100%;
      padding: 12px;
      margin-bottom: 16px;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 16px;
    }
    .login-form button {
      padding: 12px;
      width: 100%;
      background-color: #3498db;
      color: white;
      border: none;
      border-radius: 8px;
      font-size: 16px;
      font-weight: bold;
      cursor: pointer;
      transition: background-color 0.2s ease;
    }
    .login-form button:hover {
      background-color: #2980b9;
    }
    .login-form p {
      margin-top: 16px;
      text-align: center;
    }
    .login-form a {
      color: #3498db;
      text-decoration: none;
    }
    .error-msg {
      background-color: #f8d7da;
      color: #721c24;
      padding: 10px;
      border-radius: 6px;
      margin-bottom: 16px;
      text-align: center;
    }
    .success-msg {
      background-color: #d4edda;
      color: #155724;
      padding: 10px;
      border-radius: 6px;
      margin-bottom: 16px;
      text-align: center;
    }
    @media (max-width: 768px) {
      .wrapper { flex-direction: column; box-shadow: none; }
      .illustration { height: 200px; }
      .login-form { padding: 24px; }
    }
  </style>
</head>
<body>
<div class="wrapper">
  <div class="illustration"></div>
  <div class="login-form">
    <h2>Welcome Perpustakaan Arten</h2>
    <p class="desc">Silakan login ke akun Anda</p>

    <?php if (isset($_GET['error'])): ?>
      <div class="error-msg">Email atau password salah.</div>
    <?php endif; ?>

    <?php if (isset($_GET['success'])): ?>
      <div class="success-msg">Berhasil daftar! Silakan login.</div>
    <?php endif; ?>

    <form method="POST" action="login.php">
      <input type="email" name="email" placeholder="Email" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit">Masuk</button>
    </form>

    <p>Belum punya akun? <a href="register.php">Daftar Sekarang</a></p>
  </div>
</div>
</body>
</html>
