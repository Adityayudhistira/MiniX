<?php
session_start();
require_once '../lib/koneksi.php';

$me = $_SESSION['user']['username'];
$target = $_POST['username'];

// Tidak boleh follow diri sendiri
if ($me === $target) {
    header("Location: ../index.php");
    exit;
}

// Prevent duplicate follow
$stmt = $pdo->prepare("SELECT * FROM follow WHERE follower = ? AND following = ?");
$stmt->execute([$me, $target]);

if (!$stmt->fetch()) {
    $insert = $pdo->prepare("INSERT INTO follow (follower, following) VALUES (?, ?)");
    $insert->execute([$me, $target]);
}

header("Location: ../index.php");
exit;
