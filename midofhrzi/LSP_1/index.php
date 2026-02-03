<?php

$travel = [
  "Paket A" => 600000,
  "Paket B" => 700000,
  "Paket C" => 800000
];

$notransaksi = $_POST['notransaksi'] ?? "";
$nama = $_POST['nama'] ?? "";
$tanggal = $_POST['tanggal'] ?? "";

$pilihpaket = $_POST['pilihpaket'] ?? "";
$hargapaket = $travel[$pilihpaket] ?? "";
$jumlahpaket = $_POST['jumlahpaket'] ?? "";
$tambahan = $_POST['tambahan'] ?? "";
$total = $_POST['total-harga'] ?? "";
$pembayaran = $_POST['pembayaran'] ?? "";
$totalharga = 0;
$kembalian = 0;

if (isset($_POST['hitung-total']) || isset($_POST['hitungkembalian'])) {
  $totalharga =
    ($hargapaket * (int)$jumlahpaket) + (int)$tambahan;
}

if (isset($_POST['hitungkembalian'])) {
  $pembayaran = $_POST['pembayaran'];
  $totalharga = ($hargapaket * (int)$jumlahpaket) + (int)$tambahan;
  $kembalian = (int)$pembayaran - (int)$totalharga;
}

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
  <div class="container mt-4">
    <div class="card shadow">
      <div class="card-header text-center fw-bold">
        Transaksi
      </div>
      <div class="card-body">
        <form method="POST">
          <label class="form-label">No Transaksi</label>
          <input type="number" name="notransaksi" class="form-control" value="<?= $notransaksi ?>">

          <label class="form-label">Nama Customer</label>
          <input type="text" name="nama" class="form-control" value="<?= $nama ?>">

          <label class="form-label">Tanggal</label>
          <input type="date" name="tanggal" class="form-control" value="<?= $tanggal ?>">

          <label class="form-label">Pilih Paket</label>
          <select name="pilihpaket" class="form-select" onchange="this.form.submit()">
            <option value="">-Pilih Paket-</option>
            <?php foreach ($travel as $namapaket => $harga): ?>
              <option value="<?= $namapaket ?>"
                <?= ($pilihpaket == $namapaket) ? 'selected' : '' ?>>
                <?= $namapaket ?>
              </option>
            <?php endforeach ?>
          </select>
          </label>

          <label class="form-label">Harga</label>
          <input type="text" name="harga" class="form-control" value="<?= $hargapaket ?>" readonly>

          <label class="form-label">Jumlah Paket</label>
          <input type="text" name="jumlahpaket" class="form-control" value="<?= $jumlahpaket ?>">

          <label class="form-label">Tambahan</label>
          <div class="form-check">
            <input class="form-check-input" type="radio" value="0" name="tambahan" <?= ($tambahan == "0") ? "checked" : "" ?>>
            <label class=" form-check-label">Tidak Ada</label>
          </div>
          <div class="form-check">
            <input class="form-check-input" type="radio" value="50000" name="tambahan" <?= ($tambahan == "50000") ? "checked" : "" ?>>
            <label class=" form-check-label">Fotografer</label>
          </div>
          <div class="form-check">
            <input class="form-check-input" type="radio" value="100000" name="tambahan" <?= ($tambahan == "100000") ? "checked" : "" ?>>
            <label class=" form-check-label">Dron</label>
          </div>

          <div class="mb-3">
            <button type="submit" name="hitung-total" class="btn btn-primary w-100">
              Hitung Total
            </button>
          </div>

          <label class="form-label">Total Harga</label>
          <input type="text" name="total-harga" value="<?= $totalharga; ?>" class="form-control" readonly>

          <label class="form-label">Pembayaran</label>
          <input type="text" name="pembayaran" class="form-control" value="<?= $pembayaran ?>">

          <div class="mb-3">
            <button type="submit" name="hitungkembalian" class="btn btn-primary w-100">
              kembalian
            </button>
          </div>

          <label class="form-label">Kembalian</label>
          <input type="text" name="kembalian" class="form-control" value="<?= $kembalian ?>" readonly>

          <div class="mb-3">
            <button type="submit" name="simpan" class="btn btn-primary w-100">
              Simpan Transaksi
            </button>
          </div>

        </form>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>
