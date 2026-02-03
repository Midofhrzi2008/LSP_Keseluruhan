<?php

// ambil index PS dari URL
$id = $_GET['ps'] ?? 0;

// array paket PS
$pslist = [
    ["PS Reguler 3", "Main PS selama 3 jam", 9000],
    ["PS Reguler 4", "Main PS selama 4 jam", 13000],
    ["PS Reguler 5", "Main PS selama 5 jam", 20000],
];

// array ruangan
$ruang = [
    ["Ruangan Biasa", "Kursi standar", 0],
    ["Ruangan VIP", "Kursi standar", 30000],
    ["Ruangan VVIP", "Kursi gaming", 50000],
];


// ===== PILIHAN ANTI ERROR =====
$pilps = isset($_POST['pilps']) && isset($pslist[$_POST['pilps']])
    ? $_POST['pilps'] : $id;

$pilruang = isset($_POST['pilruang']) && isset($ruang[$_POST['pilruang']])
    ? $_POST['pilruang'] : 0;


// harga
$harga_ps = $pslist[$pilps][2] ?? 0;
$harga_ruang = $ruang[$pilruang][2] ?? 0;


// input
$nama    = $_POST['nama'] ?? '';
$jk      = $_POST['jk'] ?? '';
$nik     = $_POST['nik'] ?? '';
$tanggal = $_POST['tanggal'] ?? '';
$durasi  = $_POST['durasi'] ?? 1;
$snack   = isset($_POST['snack']) ? 20000 : 0;


// diskon
$diskon = ($durasi > 5) ? 0.10 : 0;


// ===== TOTAL AWAL (SEBELUM DISKON) =====
$total_awal = ($harga_ps * $durasi) + $harga_ruang;


// setelah diskon
$total_diskon = $total_awal - ($total_awal * $diskon);

// total akhir
$total_bayar = $total_diskon + $snack;


// tombol cancel
if (isset($_POST['cancel'])) {
    header('Location: index.php');
    exit;
}

?>

<!doctype html>
<html>

<head>
    <title>Transaksi Rental PS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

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

    <div class="container mt-5">
        <div class="card">
            <div class="card-header">Form Transaksi Rental PS</div>
            <div class="card-body">

                <form method="post">

                    <input type="text" class="form-control mb-3" name="nama"
                        placeholder="Nama Penyewa" value="<?= $nama ?>" required>

                    <div class="mb-3">
                        <label>Jenis Kelamin</label><br>
                        <input type="radio" name="jk" value="Laki-laki"
                            <?= ($jk == 'Laki-laki') ? 'checked' : '' ?> required> Laki-laki
                        <input type="radio" name="jk" value="Perempuan"
                            <?= ($jk == 'Perempuan') ? 'checked' : '' ?>> Perempuan
                    </div>

                    <input type="text" class="form-control mb-3" name="nik"
                        placeholder="NIK 16 digit" pattern="\d{16}"
                        value="<?= $nik ?>" required>

                    <label>Paket PS</label>
                    <select class="form-select mb-3" name="pilps" onchange="this.form.submit()">
                        <?php foreach ($pslist as $i => $ps) { ?>
                            <option value="<?= $i ?>" <?= ($i == $pilps) ? 'selected' : '' ?>>
                                <?= $ps[0] ?>
                            </option>
                        <?php } ?>
                    </select>

                    <label>Ruangan</label>
                    <select class="form-select mb-3" name="pilruang" onchange="this.form.submit()">
                        <?php foreach ($ruang as $i => $r) { ?>
                            <option value="<?= $i ?>" <?= ($i == $pilruang) ? 'selected' : '' ?>>
                                <?= $r[0] ?>
                            </option>
                        <?php } ?>
                    </select>

                    <input type="date" class="form-control mb-3"
                        name="tanggal" value="<?= $tanggal ?>" required>

                    <input type="number" class="form-control mb-3"
                        name="durasi" min="1" value="<?= $durasi ?>"
                        placeholder="Durasi sewa (jam)" onchange="this.form.submit()">

                    <?php if ($diskon > 0) { ?>
                        <div class="alert alert-success">
                            Diskon 10% karena > 5 jam 🎉
                        </div>
                    <?php } ?>

                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox"
                            name="snack" <?= $snack ? 'checked' : '' ?>
                            onchange="this.form.submit()">
                        <label>Snack +20.000</label>
                    </div>

                    <!-- TOTAL AWAL -->
                    <input type="text" class="form-control mb-2"
                        value="Total Awal: Rp <?= number_format($total_awal) ?>" readonly>

                    <!-- TOTAL AKHIR -->
                    <input type="text" class="form-control mb-3"
                        value="Total Bayar: Rp <?= number_format($total_bayar) ?>" readonly>

                    <button class="btn btn-primary" name="hitung">Hitung</button>
                    <button class="btn btn-success" name="simpan">Simpan</button>
                    <button class="btn btn-danger" name="cancel">Cancel</button>

                </form>

            </div>
        </div>
    </div>

</body>

</html>