<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Travel Nusantara</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<!-- Google Font -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>
body {
  font-family: 'Poppins', sans-serif;
  scroll-behavior: smooth;
}

/* NAVBAR */
.navbar {
  transition: .4s;
}
.navbar.scrolled {
  background: #000 !important;
  box-shadow: 0 10px 30px rgba(0,0,0,.2);
}

/* HERO */
.hero {
  min-height: 100vh;
  background:
    linear-gradient(120deg, rgba(0,0,0,.75), rgba(0,0,0,.4)),
    url('https://images.unsplash.com/photo-1500530855697-b586d89ba3ee');
  background-size: cover;
  background-position: center;
  color: white;
  display: flex;
  align-items: center;
}

/* BUTTON */
.btn-main {
  background: linear-gradient(45deg, #0d6efd, #6610f2);
  border: none;
  color: #fff;
}
.btn-main:hover {
  opacity: .9;
}

/* CARD */
.card {
  border-radius: 18px;
  transition: .3s ease;
}
.card:hover {
  transform: translateY(-10px);
  box-shadow: 0 20px 50px rgba(0,0,0,.15);
}

/* PRICE */
.price {
  font-size: 2rem;
  font-weight: 700;
}

/* BADGE */
.badge-top {
  position: absolute;
  top: 15px;
  right: 15px;
}

/* FOOTER */
footer {
  background: #000;
}
</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
  <div class="container">
    <a class="navbar-brand fw-bold" href="#">Travel Nusantara</a>
    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="#paket">Paket</a></li>
        <li class="nav-item"><a class="nav-link" href="#kontak">Kontak</a></li>
      </ul>
      <a href="#paket" class="btn btn-main ms-lg-3">Booking</a>
    </div>
  </div>
</nav>

<!-- HERO -->
<section id="home" class="hero text-center">
  <div class="container">
    <h1 class="display-4 fw-bold">Jelajahi Keindahan Nusantara</h1>
    <p class="lead text-white-50 mb-4">
      Paket liburan praktis, harga jelas, tanpa ribet
    </p>
    <a href="#paket" class="btn btn-main btn-lg px-5">Mulai Liburan</a>
  </div>
</section>

<!-- PAKET -->
<section id="paket" class="py-5 bg-light">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="fw-bold">Paket Wisata</h2>
      <p class="text-muted">Dirancang untuk semua kebutuhan traveler</p>
    </div>

    <div class="row g-4">

      <!-- HEMAT -->
      <div class="col-md-4">
        <div class="card h-100 position-relative">
          <div class="card-body text-center">
            <i class="bi bi-backpack fs-1 text-success"></i>
            <h4 class="fw-bold mt-3">Paket Hemat</h4>
            <p class="price text-success">Rp 400K</p>
            <ul class="list-unstyled text-muted small">
              <li>✔ 1–2 destinasi</li>
              <li>✔ Transport lokal</li>
              <li>✔ Guide standar</li>
              <li>✖ Hotel</li>
            </ul>
            <a href="pesan.php?paket=hemat" class="btn btn-outline-success w-100 mt-3">
              Pilih Paket
            </a>
          </div>
        </div>
      </div>

      <!-- FAVORIT -->
      <div class="col-md-4">
        <div class="card h-100 position-relative border-primary">
          <span class="badge bg-primary badge-top">RECOMMENDED</span>
          <div class="card-body text-center">
            <i class="bi bi-star-fill fs-1 text-primary"></i>
            <h4 class="fw-bold mt-3">Paket Favorit</h4>
            <p class="price text-primary">Rp 650K</p>
            <ul class="list-unstyled small">
              <li>✔ 3–4 destinasi</li>
              <li>✔ Transport & tiket</li>
              <li>✔ Guide profesional</li>
              <li>✔ Dokumentasi</li>
            </ul>
            <a href="pesan.php?paket=favorit" class="btn btn-main w-100 mt-3">
              Pilih Paket
            </a>
          </div>
        </div>
      </div>

      <!-- PREMIUM -->
      <div class="col-md-4">
        <div class="card h-100 position-relative">
          <div class="card-body text-center">
            <i class="bi bi-gem fs-1 text-warning"></i>
            <h4 class="fw-bold mt-3">Paket Premium</h4>
            <p class="price text-warning">Rp 900K</p>
            <ul class="list-unstyled text-muted small">
              <li>✔ 5+ destinasi</li>
              <li>✔ Hotel & transport</li>
              <li>✔ Guide VIP</li>
              <li>✔ Makan & dokumentasi</li>
            </ul>
            <a href="pesan.php?paket=premium" class="btn btn-outline-dark w-100 mt-3">
              Pilih Paket
            </a>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- KONTAK -->
<section id="kontak" class="py-5">
  <div class="container text-center">
    <h3 class="fw-bold">Hubungi Kami</h3>
    <p class="text-muted">Siap bantu liburan impianmu</p>
    <p class="fw-semibold">📞 08xxxxxxxxxx | ✉ travel@nusantara.com</p>
  </div>
</section>

<!-- FOOTER -->
<footer class="text-white text-center py-4">
  <small>© 2026 Travel Nusantara. All Rights Reserved.</small>
</footer>

<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
  window.addEventListener('scroll', function () {
    const nav = document.querySelector('.navbar');
    nav.classList.toggle('scrolled', window.scrollY > 50);
  });
</script>

</body>
</html>
