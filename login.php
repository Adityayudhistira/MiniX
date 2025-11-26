<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - MiniX</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-dark text-light d-flex align-items-center justify-content-center min-vh-100">

    <div class="card bg-dark border-secondary p-4 shadow-lg" style="width: 400px;">
        <h4 class="text-center mb-4 text-primary fw-bold">Login ke MiniX</h4>

        <?php
        session_start();
        if (isset($_SESSION['error'])) {
            echo '<div class="alert alert-danger">' . $_SESSION['error'] . '</div>';
            unset($_SESSION['error']);
        }
        ?>

        <form action="login_action.php" method="POST">
            <div class="mb-3">
                <label class="form-label text-light">Email atau Username</label>
                <input type="text" name="login_id" class="form-control bg-dark text-light border-secondary" required>
            </div>

            <div class="mb-3">
                <label class="form-label text-light">Password</label>
                <input type="password" name="password" class="form-control bg-dark text-light border-secondary" required>
            </div>

            <div class="d-grid">
                <button type="submit" class="btn btn-primary rounded-pill">Masuk</button>
            </div>

            <p class="mt-3 text-center text-secondary">
                Belum punya akun? <a href="register.php" class="text-info text-decoration-none">Daftar</a>
            </p>
        </form>
    </div>

</body>

</html>