<?php
require 'koneksi.php';
session_start();


if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id_buku = intval($_POST['id_buku']);
    $nama_peminjam = trim($_POST['nama_peminjam']);
    $tanggal_kembali = $_POST['tanggal_kembali'];
    $tanggal_pinjam = date('Y-m-d');
    $status = 'pending';

    if ($id_buku && $nama_peminjam && $tanggal_kembali) {
        $stmt = $conn->prepare("INSERT INTO peminjaman (id_buku, nama_peminjam, tanggal_pinjam, tanggal_pengembalian, status) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("issss", $id_buku, $nama_peminjam, $tanggal_pinjam, $tanggal_kembali, $status);

        if ($stmt->execute()) {
            header("Location: user.php?success=1");
            exit;
        } else {
            header("Location: user.php?error=1");
            exit;
        }
    } else {
        header("Location: user.php?error=1");
        exit;
    }
} else {
    header("Location: user.php");
    exit;
}
?>
