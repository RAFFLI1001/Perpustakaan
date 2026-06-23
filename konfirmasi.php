<?php
require 'koneksi.php';

if (!isset($_GET['id']) || !isset($_GET['aksi'])) {
    header('Location: peminjaman_admin.php');
    exit();
}

$id = $_GET['id'];
$aksi = $_GET['aksi'];

$status = ($aksi === 'terima') ? 'disetujui' : 'ditolak';

$conn->query("UPDATE peminjaman SET status='$status' WHERE id=$id");

header('Location: peminjaman_admin.php');
exit();
?>
