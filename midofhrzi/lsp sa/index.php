<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Traveling Nusantara</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

  <style>
    body {
      font-family: 'Inter', sans-serif;
      background-color: #f8fafc;
    }

    /* NAVBAR */
    .navbar {
      backdrop-filter: blur(6px);
    }

    .navbar-dark .nav-link {
      color: #e5e7eb;
    }

    .navbar-dark .nav-link:hover {
      color: #ffffff;
    }

    /* HERO */
    .hero {
      background:
        linear-gradient(180deg, rgba(15,23,42,.65), rgba(15,23,42,.35)),
        url("https://images.unsplash.com/photo-1501785888041-af3ef285b470?auto=format&fit=crop&w=1600&q=80");
      background-size: cover;
      background-position: center;
      min-height: 80vh;
      display: flex;
      align-items: center;
      color: #fff;
    }

    .hero h1 {
      letter-spacing: -0.02em;
    }

    /* BUTTON */
    .btn-primary {
      background-color: #2563eb;
      border: none;
    }

    .btn-primary:hover {
      background-color: #1e40af;
    }

    /* CARD */
    .card {
      border-radius: 18px;
      transition: .25s ease;
    }

    .card-hover:hover {
      transform: translateY(-6px);
      box-shadow: 0 20px 40px rgba(0,0,0,.08);
    }

    /* BADGE */
    .badge-price {
      border-radius: 999px;
      padding: .45rem .75rem;
      font-weight: 500;
    }

    /* VIDEO */
    .video-wrap {
      border-radius: 20px;
      overflow: hidden;
      box-shadow: 0 18px 40px rgba(0,0,0,.15);
    }

    /* FOOTER */
    footer {
      background: #020617;
    }
  </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
  <div class="container">
    <a class="navbar-brand fw-bold text-white" href="#">Traveling Nusantara</a>

    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="#paket">Paket</a></li>
        <li class="nav-item"><a class="nav-link" href="#video">Video</a></li>
      </ul>
      <a class="btn btn-primary ms-lg-3" href="#paket">Booking</a>
    </div>
  </div>
</nav>

<!-- HERO -->
<section class="hero">
  <div class="container">
    <div class="row">
      <div class="col-lg-7">
        <h1 class="display-5 fw-bold">
          Liburan Nyaman,<br>
          Jelajah Indonesia.
        </h1>
        <p class="lead text-white-50 mt-3 mb-4">
          Paket traveling praktis, harga jelas, itinerary rapi.
          Cocok untuk healing, keluarga, dan pasangan.
        </p>
        <div class="d-flex gap-3">
          <a href="#paket" class="btn btn-primary btn-lg">Lihat Paket</a>
          <a href="#video" class="btn btn-outline-light btn-lg">Lihat Video</a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- PAKET -->
<section id="paket" class="py-5">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="fw-bold">Paket Nusantara</h2>
      <p class="text-muted">Jelajahi keindahan Indonesia dari barat sampai timur</p>
    </div>

    <div class="row g-4">

      <!-- Bali -->
      <div class="col-md-4">
        <div class="card card-hover h-100">
          <img src="https://images.unsplash.com/photo-1528127269322-539801943592?auto=format&fit=crop&w=1200&q=80" class="card-img-top">
          <div class="card-body">
            <div class="d-flex justify-content-between">
              <h5 class="fw-semibold">Paket Bali</h5>
              <span class="badge bg-success badge-price">Rp 600K</span>
            </div>
            <p class="text-muted small mt-2">Pantai, budaya, dan healing.</p>
            <ul class="small text-muted">
              <li>2–3 destinasi</li>
              <li>Guide lokal</li>
              <li>Transport</li>
            </ul>
            <a href="pesan.php?paket=bali" class="btn btn-outline-primary w-100">Pilih Paket</a>
          </div>
        </div>
      </div>

      <!-- Jogja -->
      <div class="col-md-4">
        <div class="card card-hover h-100 border-primary">
          <img src="https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=1200&q=80" class="card-img-top">
          <div class="card-body">
            <div class="d-flex justify-content-between">
              <h5 class="fw-semibold">Paket Yogyakarta</h5>
              <span class="badge bg-primary badge-price">Rp 700K</span>
            </div>
            <p class="text-muted small mt-2">Budaya, sejarah & kuliner.</p>
            <ul class="small text-muted">
              <li>3–4 destinasi</li>
              <li>Tiket masuk</li>
              <li>Guide</li>
            </ul>
            <a href="pesan.php?paket=jogja" class="btn btn-primary w-100">Pilih Paket</a>
          </div>
        </div>
      </div>

      <!-- Labuan Bajo -->
      <div class="col-md-4">
        <div class="card card-hover h-100">
          <img src="https://images.unsplash.com/photo-1469854523086-cc02fe5d8800?auto=format&fit=crop&w=1200&q=80" class="card-img-top">
          <div class="card-body">
            <div class="d-flex justify-content-between">
              <h5 class="fw-semibold">Paket Labuan Bajo</h5>
              <span class="badge bg-warning text-dark badge-price">Rp 800K</span>
            </div>
            <p class="text-muted small mt-2">Pulau eksotis & laut jernih.</p>
            <ul class="small text-muted">
              <li>4–5 destinasi</li>
              <li>Guide premium</li>
              <li>Snorkeling</li>
            </ul>
            <a href="pesan.php?paket=labuanbajo" class="btn btn-outline-primary w-100">Pilih Paket</a>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- VIDEO -->
<section id="video" class="py-5 bg-light">
  <div class="container">
    <div class="row align-items-center g-4">
      <div class="col-lg-6">
        <h3 class="fw-bold">Suasana Perjalanan</h3>
        <p class="text-muted">Lihat vibe dan dokumentasi perjalanan kami.</p>
      </div>
      <div class="col-lg-6">
        <div class="video-wrap">
          <div class="ratio ratio-16x9">
            <iframe src="https://www.youtube.com/embed/Scxs7L0vhZ4" allowfullscreen></iframe>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- FOOTER -->
<footer class="py-4 text-white">
  <div class="container text-center">
    <div class="fw-semibold">Traveling Nusantara</div>
    <small class="text-white-50">
      © <span id="year"></span> Liburan jadi lebih mudah
    </small>
  </div>
</footer>

<script>
  document.getElementById("year").textContent = new Date().getFullYear();
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
