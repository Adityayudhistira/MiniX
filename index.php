<?php
session_start();
require_once 'lib/koneksi.php';

?>


<!DOCTYPE html>
<html lang="id">
<style>
  .post-image {
    max-height: 400px;
    /* batas tinggi biar ga kebanyakan */
    width: 100%;
    /* tetap full lebar container */
    object-fit: cover;
    /* biar tetap proporsional */
    border-radius: 10px;
  }
</style>

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>MiniX - Medsos</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-dark text-light">

  <div class="container-fluid">
    <div class="row">
      <!-- Sidebar -->
      <?php
      include 'modul/sidebar.php';
      ?>

      <!-- Main Timeline -->
      <main class="col-md-9 col-lg-6 mx-auto p-0 border-start border-end border-secondary" style="min-height: 100vh;">
        <?php
        include 'modul/header.php';

        // isi konten
        include 'modul/konten.php';
        ?>


      </main>

      <!-- Right Sidebar (Opsional) -->
      <?php
        include 'modul/rekomendasi.php';
      ?>
    </div>
  </div>


  <!-- Bootstrap Icons & JS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>