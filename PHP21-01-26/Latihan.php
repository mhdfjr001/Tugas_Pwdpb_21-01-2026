<?php
// data harga tiket
$harga = [
    'GRD' => [
        'nama' => 'Garuda',
        'Eksekutif' => 1500000,
        'Bisnis'    => 900000,
        'Ekonomi'   => 500000
    ],
    'MPT' => [
        'nama' => 'Merpati',
        'Eksekutif' => 1200000,
        'Bisnis'    => 800000,
        'Ekonomi'   => 400000
    ],
    'BTV' => [
        'nama' => 'Batavia',
        'Eksekutif' => 1000000,
        'Bisnis'    => 700000,
        'Ekonomi'   => 300000
    ]
];

// inisialisasi supaya tidak warning
$nama = $namaPesawat = $kelas = '';
$hargaTiket = $jumlah = $totalBayar = 0;

if (isset($_POST['simpan'])) {

    $nama   = $_POST['nama'] ?? '';
    $kode   = $_POST['kode'] ?? '';
    $kelas  = $_POST['kelas'] ?? '';
    $jumlah = (int)($_POST['jumlah'] ?? 0);

    if (isset($harga[$kode])) {
        $namaPesawat = $harga[$kode]['nama'];
        $hargaTiket  = $harga[$kode][$kelas];
        $totalBayar  = $hargaTiket * $jumlah;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Pemesanan Tiket</title>

<style>
body {
    font-family: Arial, sans-serif;
    background: linear-gradient(135deg,#1d2671,#c33764);
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}

.container {
    background:white;
    width:420px;
    padding:25px 30px;
    border-radius:12px;
    box-shadow:0 15px 35px rgba(0,0,0,.3);
}

h3 {
    text-align:center;
    margin-bottom:5px;
}

.subtitle {
    text-align:center;
    font-size:14px;
    color:#666;
    margin-bottom:20px;
}

table {
    width:100%;
}

td {
    padding:6px 0;
}

input[type=text],
input[type=number],
select {
    width:100%;
    padding:8px;
    border-radius:6px;
    border:1px solid #ccc;
}

.radio-group {
    display:flex;
    gap:10px;
}

.buttons {
    text-align:center;
    padding-top:10px;
}

button {
    padding:8px 16px;
    border:none;
    border-radius:6px;
    cursor:pointer;
}

button[name=simpan] {
    background:#1d2671;
    color:white;
}

button[type=reset] {
    background:#ccc;
}

.result-box {
    margin-top:20px;
    background:#f8f9ff;
    border:1px dashed #aaa;
    padding:15px;
    border-radius:10px;
    font-family: monospace;
}
</style>
</head>

<body>

<div class="container">

<h3>✈️ PEMESANAN TIKET</h3>
<div class="subtitle">Jakarta – Malaysia</div>

<form method="post">
<table>

<tr>
<td>Nama</td>
<td>:</td>
<td><input type="text" name="nama" required></td>
</tr>

<tr>
<td>Kode Pesawat</td>
<td>:</td>
<td>
<select name="kode" required>
<option value="">-- Pilih --</option>
<option value="GRD">GRD</option>
<option value="MPT">MPT</option>
<option value="BTV">BTV</option>
</select>
</td>
</tr>

<tr>
<td>Kelas</td>
<td>:</td>
<td class="radio-group">
<label><input type="radio" name="kelas" value="Eksekutif" required> Eksekutif</label>
<label><input type="radio" name="kelas" value="Bisnis"> Bisnis</label>
<label><input type="radio" name="kelas" value="Ekonomi"> Ekonomi</label>
</td>
</tr>

<tr>
<td>Jumlah</td>
<td>:</td>
<td><input type="number" name="jumlah" min="1" required></td>
</tr>

<tr>
<td colspan="3" class="buttons">
<button type="submit" name="simpan">SIMPAN</button>
<button type="reset">BATAL</button>
</td>
</tr>

</table>
</form>

<?php if (isset($_POST['simpan'])) { ?>
<div class="result-box">
========================================<br>
PEMESANAN TIKET ONLINE<br>
========================================<br>
Nama         : <?= $nama ?><br>
Pesawat     : <?= $namaPesawat ?><br>
Kelas        : <?= $kelas ?><br>
Harga Tiket  : <?= number_format($hargaTiket) ?><br>
Jumlah Tiket : <?= $jumlah ?><br>
----------------------------------------<br>
<b>Total Bayar : <?= number_format($totalBayar) ?></b><br>
========================================
</div>
<?php } ?>

</div>

</body>
</html>
