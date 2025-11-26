<?php
session_start();
require '../lib/koneksi.php';

if (!isset($_SESSION['user'])) {
    echo "NO_LOGIN";
    exit;
}

$username = $_SESSION['user']['username'];
$id_post = $_POST['id_post'];


// Cek apakah sudah like?
$stmt = $pdo->prepare("SELECT 1 FROM like_post WHERE username=? AND id_post=?");
$stmt->execute([$username, $id_post]);

if ($stmt->rowCount() > 0) {
    // UNLIKE
    $delete = $pdo->prepare("DELETE FROM like_post WHERE username=? AND id_post=?");
    $delete->execute([$username, $id_post]);
    echo "UNLIKED";
} else {
    // LIKE
    $insert = $pdo->prepare("INSERT INTO like_post(username, id_post) VALUES(?, ?)");
    $insert->execute([$username, $id_post]);
    echo "LIKED";
}
