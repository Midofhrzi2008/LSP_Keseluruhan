<?php
// ===============================
// SESSION
// ===============================
session_start();
$page = $_GET['page'] ?? 'home';

if (!isset($_SESSION['pemesanan'])) {
    $_SESSION['pemesanan'] = [];
}

// ===============================
// FUNCTION HARGA MOBIL
// ===============================
function hargaMobil($tipe) {
    if ($tipe == 'Fortuner') return 700000;
    if ($tipe == 'Creta')    return 500000;
    return 600000; // CRV
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Rental Mobil Jaya</title>
<style>
body{
    font-family: Arial, sans-serif;
    background:#f4f7fb;
}
.container{
    max-width:900px;
    margin:20px auto;
    background:#fff;
    padding:20px;
    border-radius:10px;
}
.menu a{
    font-weight:bold;
    margin:0 8px;
    text-decoration:none;
}
table{width:100%}
td,th{padding:8px}
.card{
    border:1px solid #ddd;
    padding:15px;
    margin-top:15px;
    border-radius:8px;
    background:#fafafa;
}
.center{text-align:center}
</style>
</head>

<body>
<div class="container">

<h2 class="center">RENTAL MOBIL JAYA</h2>

<p class="menu center">
    <a href="?page=home">Home</a> |
    <a href="?page=harga">Harga</a> |
    <a href="?page=pesan">Pesan</a>
</p>

<hr>

<?php
// ===============================
// HOME
// ===============================
if ($page == 'home') {
    echo "<p class='center'>Selamat datang di <b>Rental Mobil Jaya</b></p>";
}

// ===============================
// HARGA
// ===============================
elseif ($page == 'harga') {
?>
<table border="1">
<tr><th>Mobil</th><th>Harga / Hari</th></tr>
<tr><td>Fortuner</td><td>Rp 700.000</td></tr>
<tr><td>Creta</td><td>Rp 500.000</td></tr>
<tr><td>CRV</td><td>Rp 600.000</td></tr>
</table>
<?php
}

// ===============================
// PESAN
// ===============================
elseif ($page == 'pesan') {

    if (isset($_POST['simpan'])) {

        $nama    = $_POST['nama'];
        $nik     = $_POST['nik'];
        $jk      = $_POST['jk'];
        $tipe    = $_POST['tipe'];
        $durasi  = (int) $_POST['durasi'];
        $tanggal = $_POST['tanggal'];
        $supir   = isset($_POST['supir']);

        if (strlen($nik) != 16) {
            echo "<script>alert('NIK harus 16 digit');</script>";
        } else {

            // ===== HITUNG MOBIL =====
            $hargaMobil = hargaMobil($tipe);
            $totalMobil = $hargaMobil * $durasi;

            // ===== DISKON =====
            $infoDiskon = "Tidak ada diskon";
            if ($durasi >= 3) {
                $diskon = $totalMobil * 0.1;
                $totalMobil -= $diskon;
                $infoDiskon = "Diskon 10% karena durasi sewa $durasi hari)";
            }

            // ===== SUPIR PER HARI =====
            $biayaSupir = $supir ? 100000 * $durasi : 0;

            // ===== TOTAL =====
            $total = $totalMobil + $biayaSupir;

            $_SESSION['pemesanan'][] = [
                'nama'       => $nama,
                'jk'         => $jk,
                'tipe'       => $tipe,
                'durasi'     => $durasi,
                'tanggal'    => $tanggal,
                'supir'      => $supir,
                'diskon'     => $infoDiskon,
                'total'      => $total
            ];

            header("Location:?page=data");
            exit;
        }
    }
?>

<h3>Form Pemesanan</h3>

<form method="post">
<table>
<tr><td>Nama</td><td><input name="nama" required></td></tr>
<tr><td>NIK</td><td><input name="nik" required></td></tr>

<tr>
<td>Jenis Kelamin</td>
<td>
<input type="radio" name="jk" value="Laki-laki" required> Laki-laki
<input type="radio" name="jk" value="Perempuan"> Perempuan
</td>
</tr>

<tr>
<td>Tipe Mobil</td>
<td>
<select name="tipe">
<option>Fortuner</option>
<option>Creta</option>
<option>CRV</option>
</select>
</td>
</tr>

<tr><td>Durasi (hari)</td><td><input type="number" name="durasi" min="1" value="1"></td></tr>
<tr><td>Tanggal</td><td><input type="date" name="tanggal" value="<?=date('Y-m-d')?>"></td></tr>
<tr><td>Supir</td><td><input type="checkbox" name="supir"> Ya</td></tr>

<tr>
<td colspan="2" class="center">
<button name="simpan">Simpan</button>
</td>
</tr>
</table>
</form>

<?php
}

// ===============================
// DATA
// ===============================
elseif ($page == 'data') {

    if (empty($_SESSION['pemesanan'])) {
        echo "<p>Belum ada data</p>";
    } else {

        $p = end($_SESSION['pemesanan']);

        echo "
        <div class='card'>
            <b>Nama:</b> {$p['nama']}<br>
            <b>Jenis Kelamin:</b> {$p['jk']}<br>
            <b>Mobil:</b> {$p['tipe']}<br>
            <b>Durasi:</b> {$p['durasi']} hari<br>
            <b>Tanggal:</b> {$p['tanggal']}<br>
            <b>Keterangan:</b> {$p['diskon']}<br>
            <b>Total Bayar:</b> Rp ".number_format($p['total'])."
        </div>";
    }
}
?>

</div>
</body>
</html>
