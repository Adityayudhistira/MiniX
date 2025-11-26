<?php

try {
  // Ambil user selain yang sedang login (jika pakai session)
  $me = $_SESSION['user']['username'];

  $stmt = $pdo->prepare("
    SELECT 
        u.username,
        (SELECT 1 FROM follow f 
         WHERE f.follower = :me AND f.following = u.username LIMIT 1)
        AS is_following
    FROM user u
    WHERE u.username != :me
    ORDER BY RAND()
    LIMIT 5
");
  $stmt->execute(['me' => $me]);

  $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
  echo "<p class='text-danger'>Error: " . $e->getMessage() . "</p>";
}
?>

<aside class="col-lg-4 d-none d-lg-block p-3">
  <div class="mb-3">
    <input type="text" class="form-control bg-dark text-light border-secondary" placeholder="Cari di MiniX...">
  </div>

  <div class="card bg-dark border-secondary text-light">
    <div class="card-header border-secondary">Rekomendasi Akun</div>

    <ul class="list-group list-group-flush">

      <?php foreach ($users as $u): ?>
        <li class="list-group-item bg-dark text-light border-secondary d-flex justify-content-between align-items-center">
          <span>@<?= htmlspecialchars($u['username']) ?></span>

          <?php if (!empty($u['is_following'])): ?>
            <form action="modul/unfollow.php" method="POST">
              <input type="hidden" name="username" value="<?= $u['username'] ?>">
              <button class="btn btn-light btn-sm rounded-pill">Unfollow</button>
            </form>
          <?php else: ?>
            <form action="modul/follow.php" method="POST">
              <input type="hidden" name="username" value="<?= $u['username'] ?>">
              <button class="btn btn-outline-light btn-sm rounded-pill">Follow</button>
            </form>
          <?php endif; ?>
        </li>
      <?php endforeach; ?>

    </ul>
  </div>
</aside>