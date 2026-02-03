<?php
$hasil = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $angka1 = $_POST['angka1'];
    $angka2 = $_POST['angka2'];

    if (isset($_POST['tambah'])) {
        $hasil = "Hasil Penjumlahan: " . ($angka1 + $angka2);

    } elseif (isset($_POST['kurang'])) {
        $hasil = "Hasil Pengurangan: " . ($angka1 - $angka2);

    } elseif (isset($_POST['kali'])) {
        $hasil = "Hasil Perkalian: " . ($angka1 * $angka2);

    } elseif (isset($_POST['bagi'])) {
        if ($angka2 != 0) {
            $hasil = "Hasil Pembagian: " . ($angka1 / $angka2);
        } else {
            $hasil = "Error: Pembagian dengan nol tidak diperbolehkan.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kalkulator Sederhana</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
       body {
    font-family: Arial, sans-serif;
    background: #f3f4f6;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
}

.card {
    background: white;
    padding: 20px;
    width: 300px;
    border-radius: 8px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}

h2 {
    text-align: center;
}

input {
    width: 100%;
    padding: 8px;
    margin-top: 5px;
    margin-bottom: 10px;
}

.btn-group {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 8px;
}

button {
    padding: 8px;
    cursor: pointer;
}

.hasil {
    margin-top: 15px;
    padding: 10px;
    background: #e5e7eb;
}
    </style>
</head>
<body>

<div class="card">
    <h2>Kalkulator</h2>

    <form method="POST">
        <label>Angka Pertama</label>
        <input type="number" name="angka1" required>

        <br><br>

        <label>Angka Kedua</label>
        <input type="number" name="angka2" required>

        <div class="btn-group">
            <button type="submit" name="tambah">Tambah</button>
            <button type="submit" name="kurang">Kurang</button>
            <button type="submit" name="kali">Kali</button>
            <button type="submit" name="bagi">Bagi</button>
        </div>
    </form>

    <?php if ($hasil !== ""): ?>
        <div class="hasil">
            <?= $hasil; ?>
        </div>
    <?php endif; ?>
</div>

</body>
</html>
