<?php
$kamars = [
    "Standart" => 150000,
    "Deluxe" => 250000,
    "Suite" => 350000
];

$tipekamar = $_POST['kamar'] ?? '';
$hargakamar = $kamars[$tipekamar] ?? '';
?>


<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
    

        <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid ">
    <a class="navbar-brand" href="#">Hotel Isfi</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="#">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#">Features</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#">Pesan Kamar</a>
        </li>
        <li class="nav-item">
          <a class="nav-link disabled" aria-disabled="true">Tentang Kami</a>
        </li>
      </ul>
    </div>
  </div>
</nav>


    <section class="hero">
        <div class="container py-5">
            <div class="row align-items-center">
                <div class="col-lg-7">
                  <h1>
                    Selamat datang di hotel SMK ISFI BANJARMASIN  
                  </h1>

                  <p> 
                    pilih kamar sesuai dengan kapasitas jumlah kamar
                  </p>
                  <a href="#" class="btn btn-primary">
                    lihat paket kamar </a>

                </div>

                <div class="col-lg-5">
                  <!-- <img src="img/creta.jpg" style="width:100%;" alt=""> -->
            </div>
        </div>

    </section>

    <section class="produk py-5 bg-light">
      <div class="container">
        <div class="row ">
         

        <div class="col-md-4">
          <div class="card " style="width: 18rem;">
            <img src="img/creta.jpg" class="card-img-top" alt="">
            <div class="card-body">
             <h4 class="fw-bold">Standar</h4>

             <p>Rp. 150.000.00</p>
              <p class="card-text">Kamar Standart dengan fasilitas lengkap dan nyaman untuk 2 orang.</p>
            </div>
            <a href="" class="btn btn-primary w-10">pilih kamar</a>
          </div>
        </div>

        <div class="col-md-4">
          <div class="card " style="width: 18rem;">
            <img src="img/creta.jpg" class="card-img-top" alt="">
            <div class="card-body">
             <h4 class="fw-bold">Deluxe</h4>

             <p>Rp. 250.000</p> <!-- deluxe -->
              <p class="card-text">Kamar Standart dengan fasilitas lengkap dan nyaman untuk 2 orang.</p>
            </div>
            <a href="" class="btn btn-primary w-10">pilih kamar</a>
          </div>
        </div>

        <div class="col-md-4">
          <div class="card " style="width: 18rem;">
            <img src="img/creta.jpg" class="card-img-top" alt="">
            <div class="card-body">
             <h4 class="fw-bold">Suite</h4>

             <p>Rp. 350.000</p> <!-- suite -->
              <p class="card-text">Kamar Standart dengan fasilitas lengkap dan nyaman untuk 2 orang.</p>
            </div>
            <a href="" class="btn btn-primary w-100">pilih kamar</a>

          </div>
        </div>


          </div>
        </div>

    </section>


    <section class="pesan-kamar bg-primary py-5">
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-md-8">
            <h2 class="text-center mb-4">Pesan Kamar</h2>

            <form method="post">

            <!-- nama lengkap -->
              <div class="mb-3">
                <label  class="form-label">Nama Lengkap</label>

                <input type="text" class="form-control mb-3" name="nama">

              </div>

              <!-- jenis kelamin -->
              <div class="mb-3">
                <label class="form-label">Jenis Kelamin</label>
                <input type="radio" class="form-check-input" name="jk" value="Laki-laki"> <label>Laki-laki</label>
                <input type="radio" class="form-check-input" name="jk" value="Perempuan"> <label>Perempuan</label>
              </div>

            

              <!-- no identias -->
              <div class="mb-3">
                <label  class="form-label">No Identitas</label>
                <input type="text" class="form-control mb-3" name="no-identitas">
              </div>

             <!-- tipe kamar -->
              <div class="mb-3">
                <label class="form-label">Tipe Kamar</label>
                <select class="form-select" name="kamar" onchange="this.form.submit()">
                  <option value="">-- Pilih Kamar --</option>
                  <?php foreach ($kamars as $kamar => $harga): ?>
                    <option value="<?= $kamar ?>" <?= ($tipekamar == $kamar) ? 'selected' : '' ?>>
                      <?= $kamar ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>
                    
              <!-- harga -->
              <div class="mb-3">
                <label class="form-label">Harga</label>
                <input type="text" class="form-control" value="<?= $hargakamar ?>" readonly>
              </div>

              <!-- tanggal -->
              <div class="mb-3">
                <label  class="form-label">Tanggal Check-in</label>
                <input type="date" class="form-control mb-3" name="checkin">

                <!-- durasi -->
                <label  class="form-label">Durasi Menginap (hari)</label>
                <input type="number" class="form-control mb-3" name="durasi">
              </div>

              <!-- berakfast -->
              <div class="mb-3">
                <label class="form-label">Breakfast</label>
                <input type="checkbox" class="form-check-input" name="breakfast"> 
              </div>

              <!-- total bayar -->


              <button type="submit" class="btn btn-dark w-100">Pesan Sekarang</button>
            </form>
          </div>
        </div>
      </div>
    </section>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>