<?php
// ==========================================
// DATA HARGA KAMAR (ARRAY)
// Array tipe kamar dan harga per malam
$kamars = [
    "Standart" => 150000,
    "Deluxe"   => 250000,
    "Suite"    => 350000
];

// Variabel pesan error
$error = "";

// Variabel total pembayaran
$total = 0;

// ==========================================
// PROSES SAAT TOMBOL HITUNG DIKLIK
// ==========================================
if (isset($_POST['hitung'])) {

    // Ambil data dari form
    $nama         = $_POST['nama'];
    $jk           = $_POST['jk'];
    $no_identitas = $_POST['no_identitas'];
    $kamar        = $_POST['kamar'];
    $durasi       = $_POST['durasi'];

    // Cek apakah breakfast dicentang
    // Jika iya → 80.000, jika tidak → 0
    $breakfast = isset($_POST['breakfast']) ? 80000 : 0;

    // ==========================================
    // VALIDASI NOMOR IDENTITAS
    // ==========================================
    // Harus 16 digit angka
    if (!preg_match('/^[0-9]{16}$/', $no_identitas)) {
        $error = "Nomor identitas harus 16 digit angka!";
    } else {

        // Ambil harga kamar dari array
        $harga = $kamars[$kamar];

        // Hitung total awal (harga x durasi)
        $total = $harga * $durasi;

        // ==========================================
        // DISKON
        // ==========================================
        // Jika menginap lebih dari 3 malam → diskon 10%
        if ($durasi > 3) {
            $total -= 0.1 * $total;
        }

        // Tambahkan biaya breakfast
        $total += $breakfast;
    }
}
?>

<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>WeHotel</title>

<!-- BOOTSTRAP CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
/* Ukuran gambar kamar */
.card-img-top{
    height:200px;
    object-fit:cover;
}
</style>
</head>

<body>

<!-- ========================================== -->
<!-- NAVBAR -->
<!-- ========================================== -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary bg-gradient">
<div class="container">
<a class="=0avbar-brand fw-bold" href="#">WeHotel</a>
<div class="navbar-nav ms-auto">
<a class="nav-link active" href="#">Home</a>
<a class="nav-link" href="#paket">Paket Kamar</a>
<a class="nav-link" href="#pesan">Pesan</a>
<a class="nav-link" href="#tentang">Tentang</a>
</div>
</div>
</nav>

<!-- ========================================== -->
<!-- HERO -->
<!-- ========================================== -->
<section class="bg-light py-5">
<div class="container">
<h1 class="fw-bold">Selamat Datang di WeHotel</h1>
<p>Pilih kamar sesuai kebutuhan dan kenyamanan Anda</p>
<a href="#paket" class="btn btn-primary">Lihat Paket</a>
</div>
</section>

<!-- ========================================== -->
<!-- PAKET KAMAR -->
<!-- ========================================== -->
<section id="paket" class="py-5">
<div class="container">
<h2 class="text-center mb-4">Paket Kamar</h2>

<div class="row">

<div class="col-md-4 mb-4">
<div class="card shadow h-100">
<img src="img/kamar.jpg" class="card-img-top">
<div class="card-body text-center">
<h4>Standart</h4>
<p class="fw-bold">Rp 150.000 / malam</p>
<p>Kamar nyaman untuk 2 orang</p>
</div>
</div>
</div>

<div class="col-md-4 mb-4">
<div class="card shadow h-100">
<img src="img/kamar.jpg" class="card-img-top">
<div class="card-body text-center">
<h4>Deluxe</h4>
<p class="fw-bold">Rp 250.000 / malam</p>
<p>Kamar luas & fasilitas lengkap</p>
</div>
</div>
</div>

<div class="col-md-4 mb-4">
<div class="card shadow h-100">
<img src="img/kamar.jpg" class="card-img-top">
<div class="card-body text-center">
<h4>Suite</h4>
<p class="fw-bold">Rp 350.000 / malam</p>
<p>Kamar premium & eksklusif</p>
</div>
</div>
</div>

</div>
</div>
</section>

<!-- ========================================== -->
<!-- FORM PEMESANAN -->
<!-- ========================================== -->
<section id="pesan" class="bg-primary bg-gradient py-5">
<div class="container">
<div class="row justify-content-center">
<div class="col-md-8">

<div class="card shadow">
<div class="card-header text-center fw-bold">
Form Pemesanan Kamar
</div>

<div class="card-body">

<!-- Tampilkan error jika ada -->
<?php if ($error): ?>
<div class="alert alert-danger"><?= $error ?></div>
<?php endif; ?>

<form method="post">

<div class="mb-3">
<label class="form-label">Nama Lengkap</label>
<input type="text" class="form-control" name="nama" required>
</div>

<div class="mb-3">
<label class="form-label">Jenis Kelamin</label><br>
<input type="radio" name="jk" value="Laki-laki" required> Laki-laki
<input type="radio" name="jk" value="Perempuan"> Perempuan
</div>

<div class="mb-3">
<label class="form-label">No Identitas</label>
<input type="text" class="form-control" name="no_identitas" maxlength="16" required>
</div>

<div class="mb-3">
<label class="form-label">Tipe Kamar</label>
<select class="form-select" name="kamar" id="kamar" onchange="updateHarga()" required>
<option value="">-- Pilih Kamar --</option>
<option value="Standart">Standart</option>
<option value="Deluxe">Deluxe</option>
<option value="Suite">Suite</option>
</select>
</div>

<div class="mb-3">
<label class="form-label">Harga / Malam</label>
<input type="text" class="form-control" id="harga" readonly>
</div>

<div class="mb-3">
<label class="form-label">Durasi Menginap (malam)</label>
<input type="number" class="form-control" name="durasi" required>
</div>

<div class="form-check mb-3">
<input type="checkbox" class="form-check-input" name="breakfast">
<label class="form-check-label">Breakfast (+ Rp80.000)</label>
</div>

<hr>

<div class="mb-3">
<label class="form-label fw-bold">Total Bayar</label>
<input type="text" class="form-control fw-bold text-success"
value="<?= $total ? 'Rp '.number_format($total) : '' ?>" readonly>
</div>

<div class="d-flex gap-2">
<button type="submit" name="hitung" class="btn btn-primary w-50">Hitung</button>
<button type="reset" class="btn btn-danger w-50">Cancel</button>
</div>

</form>
</div>
</div>

</div>
</div>
</div>
</section>

<!-- ========================================== -->
<!-- TENTANG KAMI -->
<!-- ========================================== -->
<section id="tentang" class="py-5 bg-light">
<div class="container">
<h2 class="text-center fw-bold mb-4">Tentang Kami</h2>

<div class="card shadow">
<div class="card-body text-center">
<p>
WeHotel adalah hotel modern dengan pelayanan terbaik dan harga terjangkau.
Cocok untuk bisnis maupun liburan keluarga.
</p>

<p class="fw-bold mt-3">📍 Handil Bakti | 📞 0857-5460-1548</p>
</div>
</div>

</div>
</section>

<!-- ========================================== -->
<!-- JAVASCRIPT -->
<!-- ========================================== -->
<script>
// Menampilkan harga kamar otomatis
function updateHarga() {
    const harga = {
        Standart: 150000,
        Deluxe: 250000,
        Suite: 350000
    };

    let kamar = document.getElementById("kamar").value;

    document.getElementById("harga").value =
        kamar ? "Rp " + harga[kamar].toLocaleString("id-ID") : "";
}
</script>

<!-- BOOTSTRAP JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
