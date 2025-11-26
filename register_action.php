<?php
session_start();
require_once 'lib/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Upload foto
    $imageName = 'default.png';
    if (!empty($_FILES['profile_image']['name'])) {
        $targetDir = "profil/";
        if (!is_dir($targetDir)) mkdir($targetDir);

        $imageName = time() . '_' . basename($_FILES['profile_image']['name']);
        $targetFile = $targetDir . $imageName;
        $imageType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

        $allowedTypes = ['jpg', 'jpeg', 'png', 'webp'];
        if (in_array($imageType, $allowedTypes)) {
            move_uploaded_file($_FILES['profile_image']['tmp_name'], $targetFile);
        } else {
            $_SESSION['error'] = "Format gambar tidak valid.";
            header("Location: register.php");
            exit;
        }
    }

    // Simpan ke DB
    try {
        $stmt = $pdo->prepare("INSERT INTO user (username, email, password, profile_image) VALUES (?, ?, ?, ?)");
        $stmt->execute([$username, $email, $password, $imageName]);

        // Auto login
        $_SESSION['user'] = [
            'username' => $user['username'],
            'email' => $user['email'],
            'profile_image' => 'profil/' . $user['profile_image'],
            'created_at' => $user['created_at']
        ];

        header("Location: login.php");
        exit;
    } catch (PDOException $e) {
        if (str_contains($e->getMessage(), 'Duplicate')) {
            $_SESSION['error'] = "Username atau email sudah digunakan.";
        } else {
            $_SESSION['error'] = "Terjadi kesalahan.";
        }
        header("Location: register.php");
        exit;
    }
}
