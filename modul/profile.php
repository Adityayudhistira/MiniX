<?php
session_start();
require_once '../lib/koneksi.php';

// Pastikan user udah login
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

// Ambil username dari session
$username = $_SESSION['user']['username'];

// Hitung jumlah post user
$stmt = $pdo->prepare("SELECT COUNT(*) AS total_posts FROM post WHERE username = ?");
$stmt->execute([$username]);
$total_posts = $stmt->fetch(PDO::FETCH_ASSOC)['total_posts'] ?? 0;


// Hitung Following (orang yang diikuti user)
$stmt = $pdo->prepare("SELECT COUNT(*) FROM follow WHERE follower = ?");
$stmt->execute([$username]);
$total_following = $stmt->fetchColumn();

// Hitung Followers (orang yang mengikuti user)
$stmt = $pdo->prepare("SELECT COUNT(*) FROM follow WHERE following = ?");
$stmt->execute([$username]);
$total_followers = $stmt->fetchColumn();

?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<div class="container-fluid bg-black text-light min-vh-100">

    <!-- Header / Back Button -->
    <div class="d-flex align-items-center gap-3 px-3 py-2 border-bottom border-secondary bg-black sticky-top">
        <a href="../index.php" class="text-light text-decoration-none fs-5">
            <i class="bi bi-arrow-left"></i>
        </a>
        <div>
            <h5 class="mb-0 fw-bold"><?= htmlspecialchars($username); ?></h5>
            <small class="text-secondary"><?= $total_posts ?> posts</small>
        </div>
    </div>

    <!-- Cover -->
    <div class="bg-secondary w-100" style="height: 180px;"></div>

    <!-- Profile Section -->
    <div class="position-relative px-4">
        <!-- Avatar -->
        <div class="position-absolute" style="top: -60px;">
            <img src="../<?= htmlspecialchars($_SESSION['user']['profile_image']); ?>"
                class="rounded-circle border border-4 border-black shadow"
                width="120" height="120" alt="Profile">
        </div>

        <!-- Tombol Edit -->
        <div class="text-end pt-3">
            <a href="edit_profile.php" class="btn btn-outline-light rounded-pill fw-semibold px-3 py-1">
                Edit profile
            </a>
        </div>
    </div>

    <!-- Info User -->
    <div class="mt-5 px-4">
        <div class="d-flex align-items-center gap-2 mb-1">
            <h5 class="fw-bold mb-0"><?= htmlspecialchars($_SESSION['user']['username']); ?></h5>
        </div>
        <p class="text-secondary mb-1">@<?= htmlspecialchars($_SESSION['user']['username']); ?></p>
        <p class="text-secondary small mb-2">
            <i class="bi bi-calendar3 me-1"></i> Joined <?= date('F Y', strtotime($_SESSION['user']['created_at'])); ?>
        </p>

        <div class="d-flex gap-3 small">
            <span><strong><?= $total_following ?></strong> Following</span>
            <span><strong><?= $total_followers ?></strong> Followers</span>
        </div>

    </div>

    <hr class="border-secondary my-3">

    <!-- Posts Section -->
    <div class="px-4">
        <p class="text-secondary mb-0"><?= $total_posts ?> posts</p>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>