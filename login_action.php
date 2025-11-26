<?php
session_start();
require_once 'lib/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login_id = trim($_POST['login_id']);
    $password = trim($_POST['password']);

    $stmt = $pdo->prepare("SELECT * FROM user WHERE username = ? OR email = ?");
    $stmt->execute([$login_id, $login_id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {

        // Kalau kolom profile_image kosong, pakai avatar random
        // fungsi urlencode = mengubah string jadi format yang aman buat dimasukkan ke URL. 
        if (empty($user['profile_image'])) {
            $profile_image = 'https://i.pravatar.cc/100?u=' . urlencode($user['username']);
        } else {
            // Tambahkan path folder "profil/" di depan
            $profile_image = 'profil/' . $user['profile_image'];
        }

        $_SESSION['user'] = [
            'username' => $user['username'],
            'email' => $user['email'],
            'profile_image' => $profile_image,
            'created_at' => $user['created_at']
        ];


        header("Location: index.php");
        exit;
    } else {
        $_SESSION['error'] = "Username/email atau password salah.";
        header("Location: login.php");
        exit;
    }
}
