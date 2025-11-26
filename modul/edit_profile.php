<?php
session_start();
require_once '../lib/koneksi.php';

if (!isset($_SESSION['user'])) {
    header("Location: ../login.php");
    exit;
}

$username = $_SESSION['user']['username'];

// Ambil data user dari DB
$stmt = $pdo->prepare("SELECT * FROM user WHERE username = ?");
$stmt->execute([$username]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>

<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-black text-light">

    <div class="container py-4" style="max-width: 500px;">
        <h3 class="mb-3">Edit Foto Profil</h3>

        <?php
        if (isset($_SESSION['error'])) {
            echo '<div class="alert alert-danger">' . $_SESSION['error'] . '</div>';
            unset($_SESSION['error']);
        }
        if (isset($_SESSION['success'])) {
            echo '<div class="alert alert-success">' . $_SESSION['success'] . '</div>';
            unset($_SESSION['success']);
        }
        ?>

        <form action="update_profile.php" method="POST" enctype="multipart/form-data">

            <div class="mb-3">
                <label class="form-label">Foto Profil Saat Ini</label><br>
                <img src="../<?= $user['profile_image']; ?>" width="100" class="rounded-circle mb-3 border">
                <input type="file" name="profile_image" class="form-control bg-dark text-light" required>
            </div>

            <button class="btn btn-primary w-100 rounded-pill">Simpan Foto</button>
        </form>
    </div>

</body>

</html>