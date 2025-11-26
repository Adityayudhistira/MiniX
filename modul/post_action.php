<?php
session_start();
require_once '../lib/koneksi.php';

if (!isset($_SESSION['user'])) {
    header("Location: ../login.php");
    exit;
}

$username = $_SESSION['user']['username'];
$deskripsi = trim($_POST['deskripsi']);
$image = null;

// Upload gambar (kalau ada)
// Tambahin validasi file upload & limit size:
if (!empty($_FILES['image']['name'])) {
    $allowedExt = ['jpg', 'jpeg', 'png', 'gif'];
    $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));

    if (in_array($ext, $allowedExt)) {
        $fileName = time() . '_' . basename($_FILES['image']['name']);
        $targetPath = '../konten/' . $fileName;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
            $image = $fileName;
        }
    }
}


// Simpan ke database
$stmt = $pdo->prepare("INSERT INTO post (username, deskripsi, image) VALUES (?, ?, ?)");
$stmt->execute([$username, $deskripsi, $image]);

header("Location: ../index.php");
exit;
