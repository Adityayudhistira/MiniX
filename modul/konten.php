<style>
    .btn-like {
        background: transparent;
        border: none;
        font-size: 16px;
        padding: 5px 8px;
        cursor: pointer;
        color: #6c757d;
        /* default merah */
        display: inline-flex;
        align-items: center;
    }

    .btn-like.unliked {
        color: #555;
        /* warna gelap kalau belum like */
    }

    .btn-like:hover {
        opacity: 0.7;
    }
</style>

<?php
error_reporting(0);
$stmt = $pdo->query("
  SELECT post.*, user.profile_image 
  FROM post
  JOIN user ON post.username = user.username
  ORDER BY post.created_at DESC
");
$posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Ambil username user login
$username = $_SESSION['user']['username'];
?>

<?php foreach ($posts as $post): ?>

    <?php
    // Hitung total like
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM like_post WHERE id_post=?");
    $stmt->execute([$post['id_post']]);
    $total_likes = $stmt->fetchColumn();

    // Cek apakah user sudah like
    $stmt = $pdo->prepare("SELECT 1 FROM like_post WHERE username=? AND id_post=?");
    $stmt->execute([$username, $post['id_post']]);
    $is_liked = $stmt->rowCount() > 0;

    // Hitung jumlah komentar per post
    $stmt2 = $pdo->prepare("SELECT COUNT(*) FROM komentar WHERE id_post=?");
    $stmt2->execute([$post['id_post']]);
    $total_comments = $stmt2->fetchColumn();

    ?>

    <div class="p-3 border-bottom border-secondary">
        <div class="d-flex mb-2">
            <img src="<?= 'profil/' . basename($post['profile_image']); ?>"
                class="rounded-circle me-2"
                width="40" height="40" alt="user">

            <div>
                <strong>@<?= htmlspecialchars($post['username']); ?></strong>
                <?php
                $created_at = strtotime($post['created_at']);
                $now = time();
                $diff = $now - $created_at;

                if ($diff < 86400) {
                    $time_display = date('H:i', $created_at);
                } elseif ($diff < 604800) {
                    $days = floor($diff / 86400);
                    $time_display = $days . ' day' . ($days > 1 ? 's' : '') . ' ago';
                } else {
                    $time_display = date('d M Y', $created_at);
                }
                ?>
                <span class="text-secondary">· <?= $time_display; ?></span>
            </div>
        </div>

        <p><?= nl2br(htmlspecialchars($post['deskripsi'])); ?></p>

        <?php if (!empty($post['image'])): ?>
            <img src="konten/<?= htmlspecialchars($post['image']); ?>"
                class="img-fluid rounded mb-2 post-image"
                alt="post image">
        <?php endif; ?>

        <div class="d-flex justify-content-between text-secondary small">
            <span class="commentBtn" data-post="<?= $post['id_post'] ?>" style="cursor:pointer;">
                💬 <?= $total_comments ?>
            </span>



            <button class="likeBtn btn-like" data-post="<?= $post['id_post'] ?>">
                ❤️ <span class="likeCount"><?= $total_likes ?></span>
            </button>


            <span>🔁 4</span>
        </div>

        <div id="commentBox-<?= $post['id_post'] ?>" style="display:none; margin-top:10px;">
            <form class="commentForm" data-post="<?= $post['id_post'] ?>">
                <textarea class="form-control mb-2" rows="2" placeholder="Tulis komentar..."></textarea>
                <button class="btn btn-primary btn-sm" type="submit">Kirim</button>
                <button type="button" class="btn btn-secondary btn-sm cancelComment" data-post="<?= $post['id_post'] ?>">
                    Kembali
                </button>
            </form>

            <div class="commentList mt-2">
                <?php
                $stmt = $pdo->prepare("SELECT * FROM komentar WHERE id_post=? ORDER BY created_at ASC");
                $stmt->execute([$post['id_post']]);
                $komens = $stmt->fetchAll(PDO::FETCH_ASSOC);

                foreach ($komens as $komen): ?>
                    <div class="d-flex align-items-start mb-2">
                        <strong>@<?= htmlspecialchars($komen['username']) ?></strong>
                        <span class="ms-2"><?= nl2br(htmlspecialchars($komen['komentar'])) ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

    </div>

<?php endforeach; ?>


<script>
    // like ajax
    document.querySelectorAll('.likeBtn').forEach(button => {
        button.addEventListener('click', function() {

            let id_post = this.dataset.post;
            let likeCount = this.querySelector('.likeCount');

            fetch('modul/like.php', {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/x-www-form-urlencoded"
                    },
                    body: "id_post=" + encodeURIComponent(id_post)
                })
                .then(res => res.text())
                .then(res => {

                    console.log("Server:", res); // debug

                    if (res === "LIKED") {
                        this.classList.remove("btn-outline-danger");
                        this.classList.add("btn-danger");
                        likeCount.textContent = parseInt(likeCount.textContent) + 1;

                    } else if (res === "UNLIKED") {
                        this.classList.remove("btn-danger");
                        this.classList.add("btn-outline-danger");
                        likeCount.textContent = parseInt(likeCount.textContent) - 1;
                    }
                });
        });
    });

    // end like ajax
</script>

<script>
    // 🔵 TOMBOL BUKA KOTAK KOMENTAR
    document.querySelectorAll('.commentBtn').forEach(btn => {
        btn.addEventListener('click', function() {

            let id = this.dataset.post;
            let box = document.getElementById("commentBox-" + id);

            // Tampilkan box komentar
            box.style.display = "block";

            // Scroll halus ke kotak komentar
            box.scrollIntoView({
                behavior: "smooth",
                block: "start"
            });

            // Fokus ke textarea
            box.querySelector('textarea').focus();
        });
    });


    // 🔵 SUBMIT KOMENTAR VIA AJAX (HANYA SEKALI)
    document.querySelectorAll('.commentForm').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();

            let id_post = this.dataset.post;
            let textarea = this.querySelector('textarea');
            let comment = textarea.value.trim();

            if (comment === "") return;

            // Kirim komentar ke server
            fetch("modul/komentar.php", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/x-www-form-urlencoded"
                    },
                    body: "id_post=" + id_post + "&komentar=" + encodeURIComponent(comment)
                })
                .then(res => res.text())
                .then(html => {

                    // Tambahkan komentar baru ke list
                    this.nextElementSibling.innerHTML += html;

                    // Kosongkan textarea
                    textarea.value = "";

                    // Tambah jumlah komentar di tombol
                    let countBtn = document.querySelector('.commentBtn[data-post="' + id_post + '"]');
                    if (countBtn) {
                        let current = parseInt(countBtn.textContent.replace('💬', '').trim());
                        countBtn.textContent = "💬 " + (current + 1);
                    }

                    // Scroll ke postingan yang diberi komentar
                    document.querySelector('#post-' + id_post).scrollIntoView({
                        behavior: 'smooth',
                        block: 'center'
                    });
                });
        });
    });
    // 🔴 TOMBOL BATAL
    document.querySelectorAll('.cancelComment').forEach(btn => {
        btn.addEventListener('click', function() {
            let id = this.dataset.post;
            let box = document.getElementById("commentBox-" + id);

            // Tutup box komentar
            box.style.display = "none";

            // Scroll balik ke post
            document.querySelector('#post-' + id).scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });
        });
    });
</script>