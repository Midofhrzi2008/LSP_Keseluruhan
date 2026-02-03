<?php

// data array multi dimensi untuk rental PS
$pslist = [
  ["Paket PS 3 ", "deskripsi ", 9000, "ps3.jpg"],
  ["Paket PS 4 ", "deskripsi ", 13000, "ps4.jpg"],
  ["Paket PS 5 ", "deskripsi ", 20000, "ps5.jpg"],
];

?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Rental PS</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    .carousel-item img {
      height: 700px;
      object-fit: cover;
    }
  </style>
</head>

<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Rental PS</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link active" href="index.php">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="transaksi.php">Transaksi</a>
        </li>
      </ul>

      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link" href="#">Logout</a>
        </li>
      </ul>
    </div>
  </div>
</nav>
   
    <div class="carousel-item">
      <img src="img/ps5.jpg" class="d-block w-100">
      <div class="carousel-caption">
        <h5>Game Terupdate</h5>
        <p>Banyak pilihan game seru</p>
      </div>
    </div>

    <div class="carousel-item">
      <img src="img/ps3.jpg" class="d-block w-100">
      <div class="carousel-caption">
        <h5>Ruangan Nyaman</h5>
        <p>AC dingin + kursi gaming</p>
      </div>
    </div>

    <div class="carousel-item">
      <img src="img/ps4.jpg" class="d-block w-100">
      <div class="carousel-caption">
        <h5>Harga Terjangkau</h5>
        <p>Main lama makin hemat</p>
      </div>
    </div>

  </div>
</div>

<!-- Produk -->
<section id="produk">
  <div class="container mt-5">
    <h2 class="text-center">Daftar Paket Rental PS</h2>

    <div class="row justify-content-center gap-3 mt-4">
      <?php foreach ($pslist as $index => $tampil) { ?>
        <div class="card" style="width: 18rem;">
          <img src="img/<?= $tampil[3] ?>" class="card-img-top">
          <div class="card-body">
            <h5 class="card-title"><?= $tampil[0] ?></h5>
            <p class="card-text"><?= $tampil[1] ?></p>
            <p class="card-text mt-3">Rp <?= number_format($tampil[2], 0, ',', '.') ?></p>
            <a href="transaksi.php?ps=<?= $index ?>" class="btn btn-primary">
              Sewa Sekarang
            </a>
          </div>
        </div>
      <?php } ?>
    </div>
  </div>
</section>

<footer class="bg-body-tertiary text-center p-4 mt-5">
    <div>
        <h5>Tentang Kami</h5>
        <p>Rentas ps MidoJaya menjamin kenyamanan dan kualitas terbaik dalam setiap sesi bermain PS.</p>
    </div>
    <div>
        <h6>Lokasi</h6>
        <p>Jl. Persada raya, banjarmasin</p>
    </div>
    <div class="mt-2">
        &copy; 2026 Rental PS
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
