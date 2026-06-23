<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: index.php');
    exit();
}

require 'koneksi.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul = $_POST['judul'];
    $pengarang = $_POST['pengarang'];
    $tahun_terbit = $_POST['tahun_terbit'];
    $gambar = null;

    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
        $uploadDir = 'uploads/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $namaFile = uniqid() . '_' . basename($_FILES['gambar']['name']);
        $targetFile = $uploadDir . $namaFile;

        $tipeFile = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
        $tipeValid = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($tipeFile, $tipeValid)) {
            if (move_uploaded_file($_FILES['gambar']['tmp_name'], $targetFile)) {
                $gambar = $targetFile;
            } else {
                $error = "Gagal mengupload gambar.";
            }
        } else {
            $error = "Tipe file tidak didukung. Gunakan JPG, PNG, atau GIF.";
        }
    }

    if (!$error) {
        $stmt = $conn->prepare("INSERT INTO buku (judul, pengarang, tahun_terbit, gambar) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssis", $judul, $pengarang, $tahun_terbit, $gambar);

        if ($stmt->execute()) {
            header('Location: dashboard.php');
            exit();
        } else {
            $error = "Gagal menambahkan buku: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Tambah Buku</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <form method="POST" action="" enctype="multipart/form-data" class="form-box">
        <h2>Tambah Buku</h2>
        <?php if ($error): ?>
            <p style="color: red;"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>
        <label>Judul Buku:</label>
        <input type="text" name="judul" required>

        <label>Pengarang:</label>
        <input type="text" name="pengarang" required>

        <label>Tahun Terbit:</label>
        <input type="number" name="tahun_terbit" required>

        <label>Gambar Buku (optional):</label>
        <input type="file" name="gambar" accept="image/*">

        <button type="submit" style="margin-top: 16px;">Tambah</button>
    </form>
</body>
</html>
