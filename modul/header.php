<!-- Post Input -->
<div class="p-3 border-bottom border-secondary">
    <form>
        <div class="d-flex align-items-start">
            <?php if (isset($_SESSION['user'])): ?>
                <!-- Kalau user login -->
                <img src="<?= htmlspecialchars($_SESSION['user']['profile_image']); ?>"
                    class="rounded-circle me-3" width="40" height="40" alt="me">
                <div class="flex-grow-1">
                    <p class="mb-1 fw-semibold">@<?= htmlspecialchars($_SESSION['user']['username']); ?></p>
                    <p class=" bg-dark text-light border-0 p-0 text-secondary">Ada apa hari ini?</p>
                </div>
            <?php else: ?>
                <!-- Kalau belum login -->
                <div class="flex-grow-1 text-center text-secondary">
                    <p class="mb-0">Silahkan <a href="login.php" class="text-info text-decoration-none">Login</a> untuk membuat postingan.</p>
                </div>
            <?php endif; ?>
        </div>

        <?php if (isset($_SESSION['user'])): ?>
            <div class="text-end mt-2">
                <a href="modul/formPost.php" class="btn btn-primary rounded-pill px-4 text-decoration-none text-light">
                    Post
                </a>

            </div>
        <?php endif; ?>
    </form>
</div>