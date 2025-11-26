<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Buat Akun - MiniX</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background-color: #000;
            color: #fff;
            font-family: "Segoe UI", sans-serif;
        }

        .form-control,
        .form-control:focus {
            background-color: #111;
            color: #fff;
            border-color: #333;
        }

        .btn-primary {
            background-color: #1d9bf0;
            border: none;
        }

        .btn-primary:hover {
            background-color: #0d8ae0;
        }

        .rounded-4 {
            border-radius: 1rem !important;
        }

        .preview-img {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 50%;
        }
    </style>
</head>

<body>
    <div class="container d-flex justify-content-center align-items-center min-vh-100">
        <div class="card bg-dark text-light shadow-lg border-secondary rounded-4 p-4" style="width: 420px;">
            <div class="text-center mb-4">
                <i class="bi bi-twitter text-primary" style="font-size: 2rem;"></i>
                <h4 class="fw-bold mt-2">Buat Akun</h4>
            </div>

            <form action="register_action.php" method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" maxlength="50" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Foto Profil</label>
                    <div class="d-flex align-items-center gap-3">
                        <img id="preview" src="https://i.pravatar.cc/60?u=default" alt="preview" class="preview-img border border-secondary">
                        <input type="file" name="profile_image" class="form-control" accept="image/*" onchange="previewImage(event)">
                    </div>
                </div>

                <div class="d-grid mt-4">
                    <button type="submit" class="btn btn-primary rounded-pill py-2 fw-semibold">Daftar</button>
                </div>

                <p class="text-center text-secondary mt-3 mb-0">
                    Sudah punya akun?
                    <a href="login.php" class="text-info text-decoration-none">Masuk</a>
                </p>
            </form>
        </div>
    </div>

    <script>
        function previewImage(event) {
            const preview = document.getElementById('preview');
            const file = event.target.files[0];
            if (file) {
                preview.src = URL.createObjectURL(file);
            }
        }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>