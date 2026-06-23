<?php
require 'koneksi.php';

$judul = $_POST['judul'];
$pengarang = $_POST['pengarang'];
$tahun = $_POST['tahun_terbit'];
$gambar = null;

if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
    $targetDir = "uploads/";
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0755, true);
    }

    $namaFile = uniqid() . '_' . basename($_FILES["gambar"]["name"]);
    $targetFile = $targetDir . $namaFile;

    if (move_uploaded_file($_FILES["gambar"]["tmp_name"], $targetFile)) {
        $gambar = $targetFile;
    }
}

$query = $conn->prepare("INSERT INTO buku (judul, pengarang, tahun_terbit, gambar) VALUES (?, ?, ?, ?)");
$query->bind_param("ssis", $judul, $pengarang, $tahun, $gambar);
$query->execute();

header("Location: dashboard_admin.php");
exit();
