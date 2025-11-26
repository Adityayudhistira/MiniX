<?php
session_start();
require '../lib/koneksi.php';


if (!isset($_SESSION['user'])) {
    exit("NO_LOGIN");
}

$username = $_SESSION['user']['username'];
$id_post = $_POST['id_post'];
$komentar = trim($_POST['komentar']);

if ($komentar == "") exit;

// Insert komentar
$stmt = $pdo->prepare("INSERT INTO komentar(username, id_post, komentar) VALUES (?, ?, ?)");
$stmt->execute([$username, $id_post, $komentar]);

// Return HTML komentar baru
echo '
<div class="d-flex align-items-start mb-2">
    <strong>@' . htmlspecialchars($username) . '</strong>
    <span class="ms-2">' . nl2br(htmlspecialchars($komentar)) . '</span>
</div>';
