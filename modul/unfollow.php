<?php
session_start();
require_once '../lib/koneksi.php';

$me = $_SESSION['user']['username'];
$target = $_POST['username'];

$stmt = $pdo->prepare("DELETE FROM follow WHERE follower = ? AND following = ?");
$stmt->execute([$me, $target]);

header("Location: ../index.php");
exit;
