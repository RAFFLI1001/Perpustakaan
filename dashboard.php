<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: index.php');
    exit();
}

require 'koneksi.php';
$buku = $conn->query("SELECT * FROM buku");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="dashboard-page">
    <div class="toggle-theme">
        <button id="toggleTheme">🌙 Dark Mode</button>
    </div>

    <h1>Dashboard Admin</h1>
    <div class="header-buttons">
        <a href="tambah_buku.php" class="button">Tambah Buku</a> |
        <a href="logout.php" class="button">Logout</a>
        <a href="peminjaman_admin.php" class="button">Konfirmasi Peminjaman</a>
    </div>

    <h2>Daftar Buku</h2>
    <table >
        <tr>
            <th>ID</th>
            <th>Judul</th>
            <th>Pengarang</th>
            <th>Tahun Terbit</th>
            <th>Gambar</th>
            <th>Aksi</th>
        </tr>
        <?php 
        $id = 1;
        while ($row = $buku->fetch_assoc()): ?>
        <tr>
            <td><?= $id++; ?></td>
            <td><?= $row['judul']; ?></td>
            <td><?= $row['pengarang']; ?></td>
            <td><?= $row['tahun_terbit']; ?></td>
            <td>
                <?php if ($row['gambar']): ?>
                    <img src="<?= $row['gambar']; ?>" alt="Gambar Buku" style="width: 80px;">
                <?php else: ?>
                    <em>Belum ada</em>
                <?php endif; ?>
            </td>
            <td>
                <a href="edit_buku.php?id=<?= $row['id']; ?>" class="action-link">Edit</a> |
                <a href="hapus_buku.php?id=<?= $row['id']; ?>" class="action-link" onclick="return confirm('Yakin ingin menghapus buku ini?')">Hapus</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
<script src="js/index.js"></script>
</body>
</html>
