<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: index.php');
    exit();
}

require 'koneksi.php';
$query = $conn->query("SELECT peminjaman.*, buku.judul FROM peminjaman 
                       JOIN buku ON peminjaman.id_buku = buku.id 
                       ORDER BY tanggal_pinjam DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Konfirmasi Peminjaman</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <h1>Konfirmasi Peminjaman Buku</h1>

    <a href="dashboard.php" class="back-button">← Kembali ke Dashboard</a>

    <table>
        <tr>
            <th>Nama Peminjam</th>
            <th>Judul Buku</th>
            <th>Status</th>
            <th>Tanggal Pinjam</th>
            <th>Tanggal Pengembalian</th> 
            <th>Aksi</th>
        </tr>
        <?php while ($row = $query->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($row['nama_peminjam']); ?></td>
            <td><?= htmlspecialchars($row['judul']); ?></td>
            <td><?= htmlspecialchars($row['status']); ?></td>
            <td><?= htmlspecialchars($row['tanggal_pinjam']); ?></td>
            <td>
                <?= !empty($row['tanggal_pengembalian']) ? htmlspecialchars($row['tanggal_pengembalian']) : '<em>-</em>'; ?>
            </td>
            <td>
                <?php if ($row['status'] === 'pending'): ?>
                    <a href="konfirmasi.php?id=<?= $row['id']; ?>&aksi=terima">Terima</a> | 
                    <a href="konfirmasi.php?id=<?= $row['id']; ?>&aksi=tolak">Tolak</a>
                <?php else: ?>
                    -
                <?php endif; ?>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
