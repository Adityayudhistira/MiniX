<?php
session_start();
require_once '../lib/koneksi.php';

if (!isset($_SESSION['user'])) {
    header("Location: ../login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Buat Postingan - MiniX</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-dark text-light">

    <div class="container py-5" style="max-width: 600px;">
        <div class="card bg-dark border-secondary">
            <div class="card-body">
                <h5 class="mb-4 fw-bold text-primary text-center">Buat Postingan</h5>

                <form action="post_action.php" method="POST" enctype="multipart/form-data">
                    <div class="d-flex align-items-start mb-3">
                        <!-- Avatar -->
                        <img src="../<?= htmlspecialchars($_SESSION['user']['profile_image']); ?>"
                            class="rounded-circle me-3" width="50" height="50" alt="me">

                        <!-- Input konten -->
                        <div class="flex-grow-1">
                            <p class="mb-1 fw-semibold">@<?= htmlspecialchars($_SESSION['user']['username']); ?></p>
                            <textarea name="deskripsi"
                                class="form-control bg-dark text-light border-secondary mb-2"
                                rows="3"
                                placeholder="Apa yang sedang terjadi?"
                                required></textarea>

                            <!-- Upload gambar -->
                            <input type="file" name="image" class="form-control bg-dark text-light border-secondary">
                        </div>
                    </div>

                    <!-- Tombol Post -->
                    <div class="text-end mt-3">
                        <button type="submit" class="btn btn-primary rounded-pill px-4">Post</button>
                        <a href="../index.php" class="btn btn-outline-light rounded-pill px-4">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

</body>

</html>