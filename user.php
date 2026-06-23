<?php
require 'koneksi.php';
session_start();

if (!isset($_SESSION['user'])) {
  header("Location: login.php");
  exit;
}

$nama_user = $_SESSION['user']['nama'];
$keyword = isset($_GET['search']) ? trim($_GET['search']) : '';

if ($keyword !== '') {
  $stmt = $conn->prepare("SELECT * FROM buku WHERE judul LIKE ? OR pengarang LIKE ?");
  $like = "%$keyword%";
  $stmt->bind_param("ss", $like, $like);
  $stmt->execute();
  $buku = $stmt->get_result();
} else {
  $buku = $conn->query("SELECT * FROM buku");
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Daftar Buku - User</title>
  <link rel="stylesheet" href="css/user.css">
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background-color: #f8f9fa;
    }

    .user-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 16px 32px;
      background-color: #2c3e50;
      color: white;
    }

    .user-header h1 {
      margin: 0;
      font-size: 24px;
    }

    .user-header .user-info {
      font-size: 16px;
    }

    .search-form {
      margin: 32px auto;
      width: 90%;
      max-width: 600px;
      text-align: center;
    }

    .search-form input[type="text"] {
      width: 72%;
      padding: 14px 20px;
      font-size: 16px;
      border-radius: 30px;
      border: 2px solid #ccc;
      transition: border-color 0.3s ease;
    }

    .search-form input[type="text"]:focus {
      border-color: #3498db;
      outline: none;
    }

    .search-form button {
      padding: 14px 24px;
      font-size: 16px;
      background-color: #3498db;
      color: white;
      border: none;
      border-radius: 30px;
      cursor: pointer;
      margin-left: 8px;
      transition: background-color 0.3s ease;
    }

    .search-form button:hover {
      background-color: #2980b9;
    }

    .buku-container {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 20px;
      padding: 20px;
    }

    .card {
      background-color: white;
      border-radius: 10px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      overflow: hidden;
      width: 260px;
    }

    .card img {
      width: 100%;
      height: 200px;
      object-fit: cover;
    }

    .card-content {
      padding: 16px;
    }

    .card-content h3 {
      margin-bottom: 8px;
    }

    .card-content p {
      margin: 4px 0;
      font-size: 14px;
    }

    .card form {
      padding: 0 16px 16px 16px;
    }

    .card input[type="text"],
    .card input[type="date"] {
      width: 100%;
      padding: 8px;
      margin-top: 4px;
      border-radius: 6px;
      border: 1px solid #ccc;
    }

    .card button {
      width: 100%;
      padding: 10px;
      background-color: #27ae60;
      border: none;
      border-radius: 6px;
      color: white;
      font-weight: bold;
      cursor: pointer;
      margin-top: 8px;
    }

    .footer {
      background-color: #2c3e50;
      color: #ecf0f1;
      margin-top: 60px;
      padding: 40px 20px 20px;
      font-size: 14px;
    }

    .footer-container {
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      max-width: 1200px;
      margin: auto;
      gap: 30px;
    }

    .footer-section {
      flex: 1 1 250px;
    }

    .footer-section h3,
    .footer-section h4 {
      margin-bottom: 12px;
      color: #f1c40f;
    }

    .footer-section p {
      line-height: 1.6;
    }

    .footer-section ul {
      list-style: none;
      padding: 0;
    }

    .footer-section ul li {
      margin-bottom: 8px;
    }

    .footer-section ul li a {
      text-decoration: none;
      color: #ecf0f1;
      transition: color 0.3s ease;
    }

    .footer-section ul li a:hover {
      color: #f1c40f;
    }

    .footer-bottom {
      text-align: center;
      margin-top: 30px;
      border-top: 1px solid #7f8c8d;
      padding-top: 16px;
      color: #bdc3c7;
    }

    .alert {
      padding: 12px;
      text-align: center;
      font-weight: bold;
    }

    .alert-success {
      background-color: #d4edda;
      color: #155724;
    }

    .alert-error {
      background-color: #f8d7da;
      color: #721c24;
    }
  </style>
</head>

<body>

  <header class="user-header">
    <h1>📚 Perpustakaan Arten</h1>
    <div class="user-info">👋 Hai, <?= htmlspecialchars($nama_user); ?> | <a href="logout(user).php"
        style="color:#f1c40f;">Logout</a></div>
  </header>

  <?php if (isset($_GET['success'])): ?>
    <div class="alert alert-success">✅ Pinjam buku berhasil! Silakan menunggu admin untuk konfirmasi.</div>
  <?php elseif (isset($_GET['error'])): ?>
    <div class="alert alert-error">❌ Terjadi kesalahan saat memproses peminjaman.</div>
  <?php endif; ?>

  <div class="search-form">
    <form method="get" action="">
      <input type="text" name="search" placeholder="Cari judul/pengarang..." value="<?= htmlspecialchars($keyword); ?>">
      <button type="submit">Cari</button>
    </form>
  </div>

  <div class="buku-container">
    <?php if ($buku->num_rows === 0): ?>
      <p style="text-align:center;">Buku tidak ditemukan.</p>
    <?php endif; ?>

    <?php while ($row = $buku->fetch_assoc()): ?>
      <div class="card">
        <?php $gambar = !empty($row['gambar']) ? $row['gambar'] : 'uploads/default.png'; ?>
        <img src="<?= htmlspecialchars($gambar); ?>" alt="Gambar Buku">
        <div class="card-content">
          <h3><?= htmlspecialchars($row['judul']); ?></h3>
          <p><strong>Pengarang:</strong> <?= htmlspecialchars($row['pengarang']); ?></p>
          <p><strong>Tahun:</strong> <?= htmlspecialchars($row['tahun_terbit']); ?></p>
        </div>
        <form method="POST" action="pinjam.php">
          <input type="hidden" name="id_buku" value="<?= $row['id']; ?>">

          <label>Nama Peminjam:</label>
          <input type="text" name="nama_peminjam" value="<?= htmlspecialchars($nama_user); ?>" readonly>

          <label>Tanggal Pengembalian:</label>
          <input type="date" name="tanggal_kembali" required>

          <button type="submit">Pinjam Buku</button>
        </form>
      </div>
    <?php endwhile; ?>
  </div>

  <footer class="footer">
    <div class="footer-container">
      <div class="footer-section">
        <h3>Perpustakaan Arten</h3>
        <p>📚 Membuka jendela dunia melalui literasi. Temukan berbagai koleksi buku berkualitas untuk memperkaya
          pengetahuan Anda.</p>
      </div>

      <div class="footer-section">
        <h4>Layanan</h4>
        <ul>
          <li><a href="#">Katalog Buku</a></li>
          <li><a href="#">Peminjaman</a></li>
          <li><a href="#">Pengembalian</a></li>
          <li><a href="#">Bantuan</a></li>
        </ul>
      </div>

      <div class="footer-section">
        <h4>Kontak Kami</h4>
        <p>📍 Jl. Ilmu Pengetahuan No. 10, Kota Buku</p>
        <p>📞 (021) 1234-5678</p>
        <p>✉️ info@perpustakaanarten.com</p>
      </div>
    </div>

    <div class="footer-bottom">
      <p>&copy; <?= date('Y'); ?> Perpustakaan Arten.</p>
    </div>
  </footer>

</body>
</html>
