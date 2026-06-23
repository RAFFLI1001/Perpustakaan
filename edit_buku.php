<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: index.php');
    exit();
}

require 'koneksi.php';

if (!isset($_GET['id'])) {
    header('Location: dashboard.php');
    exit();
}

$id = $_GET['id'];
$buku = $conn->query("SELECT * FROM buku WHERE id=$id")->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul = $_POST['judul'];
    $pengarang = $_POST['pengarang'];
    $tahun_terbit = $_POST['tahun_terbit'];
    $gambar = $buku['gambar']; 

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
                
                if ($gambar && file_exists($gambar)) {
                    unlink($gambar);
                }
                $gambar = $targetFile;
            } else {
                $error = "Gagal mengupload gambar baru.";
            }
        } else {
            $error = "Tipe file tidak didukung.";
        }
    }

    if (!isset($error)) {
        $stmt = $conn->prepare("UPDATE buku SET judul=?, pengarang=?, tahun_terbit=?, gambar=? WHERE id=?");
        $stmt->bind_param("ssisi", $judul, $pengarang, $tahun_terbit, $gambar, $id);
        
        if ($stmt->execute()) {
            header('Location: dashboard.php');
            exit();
        } else {
            $error = "Gagal mengupdate buku: " . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Edit Buku</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <h1>Edit Buku</h1>
    <?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
    <form method="POST" action="" enctype="multipart/form-data" class="form-box">
        <label>Judul Buku:</label><br>
        <input type="text" name="judul" value="<?= htmlspecialchars($buku['judul']); ?>" required><br>

        <label>Pengarang:</label><br>
        <input type="text" name="pengarang" value="<?= htmlspecialchars($buku['pengarang']); ?>" required><br>

        <label>Tahun Terbit:</label><br>
        <input type="number" name="tahun_terbit" value="<?= $buku['tahun_terbit']; ?>" required><br>

        <label>Gambar Saat Ini:</label><br>
        <?php if ($buku['gambar']): ?>
            <img src="<?= $buku['gambar']; ?>" alt="Gambar Buku" style="width: 120px;"><br>
        <?php else: ?>
            <em>Belum ada gambar</em><br>
        <?php endif; ?>

        <label>Upload Gambar Baru (opsional):</label><br>
        <input type="file" name="gambar" accept="image/*"><br><br>

        <button type="submit">Update</button>
    </form>
</body>
</html>
