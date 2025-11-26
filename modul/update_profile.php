<?php
session_start();
require_once '../lib/koneksi.php';

if (!isset($_SESSION['user'])) {
    header("Location: ../login.php");
    exit;
}

$username = $_SESSION['user']['username'];

// Ambil data user saat ini
$stmt = $pdo->prepare("SELECT profile_image FROM user WHERE username = ?");
$stmt->execute([$username]);
$currentUser = $stmt->fetch(PDO::FETCH_ASSOC);

$imageName = $currentUser['profile_image'];

// --- Upload Foto Baru ---
if (!empty($_FILES['profile_image']['name'])) {

    $targetDir = "../profil/";
    if (!is_dir($targetDir)) mkdir($targetDir);

    $imageName = time() . '_' . basename($_FILES['profile_image']['name']);
    $targetFile = $targetDir . $imageName;

    move_uploaded_file($_FILES['profile_image']['tmp_name'], $targetFile);
}

try {
    // Update foto saja
    $stmt = $pdo->prepare("
        UPDATE user 
        SET profile_image=? 
        WHERE username=?
    ");
    $stmt->execute([$imageName, $username]);

    $_SESSION['user']['profile_image'] = "profil/" . $imageName;

    $_SESSION['success'] = "Foto profil berhasil diperbarui!";

    // ⬅️ Redirect langsung ke halaman profil
    header("Location: profile.php");
    exit;
} catch (PDOException $e) {
    $_SESSION['error'] = "Gagal menyimpan perubahan: " . $e->getMessage();
    header("Location: edit_profile.php");
    exit;
}
