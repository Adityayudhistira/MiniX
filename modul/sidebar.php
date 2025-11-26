<nav class="col-md-3 col-lg-2 d-md-block bg-dark border-end border-secondary vh-100">
    <div class="p-3">
        <h4 class="text-primary fw-bold mb-4 text-center">MiniX</h4>
        <ul class="nav flex-column">
            <li class="nav-item mb-2"><a href="" class="nav-link text-light"><i class="bi bi-house"></i> Home</a></li>
            <li class="nav-item mb-2"><a href="#" class="nav-link text-light"><i class="bi bi-hash"></i> Explore</a></li>
            <li class="nav-item mb-2"><a href="modul/profile.php" class="nav-link text-light"><i class="bi bi-person"></i> Profile</a></li>
            <li class="nav-item mb-2"><a href="#" class="nav-link text-light"><i class="bi bi-chat"></i> Message</a></li>
        </ul>

        <div class="mt-4">
            <?php if (isset($_SESSION['user'])): ?>
                <!-- Kalau sudah login -->
                <div class="d-flex align-items-center mb-3">
                    <img src="<?= htmlspecialchars($_SESSION['user']['profile_image']); ?>" class="rounded-circle me-2" width="40" height="40" alt="user">
                    <div>
                        <div class="fw-semibold">@<?= htmlspecialchars($_SESSION['user']['username']); ?></div>
                        <small class="text-secondary"><?= htmlspecialchars($_SESSION['user']['email']); ?></small>
                    </div>
                </div>
                <div class="d-grid">
                    <a href="logout.php" class="btn btn-outline-light rounded-pill">Logout</a>
                </div>
            <?php else: ?>
                <!-- Kalau belum login -->
                <div class="d-grid gap-2">
                    <a href="login.php" class="btn btn-outline-light rounded-pill">Login</a>
                    <a href="register.php" class="btn btn-primary rounded-pill">Daftar</a>
                </div>
            <?php endif; ?>
        </div>
    </div>

</nav>