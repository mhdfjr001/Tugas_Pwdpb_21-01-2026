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

if (isset($_POST['simpan'])) {
    $nama   = $_POST['nama'];
    $kode   = $_POST['kode'];
    $kelas  = $_POST['kelas'];
    $jumlah = $_POST['jumlah'];

    $namaPesawat = $harga[$kode]['nama'];
    $hargaTiket  = $harga[$kode][$kelas];
    $totalBayar  = $hargaTiket * $jumlah;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pemesanan Tiket</title>
</head>
<body>

<h3>PEMESANAN TIKET ONLINE JAKARTA - MALAYSIA</h3>
<hr>

<form method="post">
<table>
<tr>
    <td>Nama</td>
    <td>:</td>
    <td><input type="text" name="nama" required></td>
</tr>

<tr>
    <td>Pilih Kode Pesawat</td>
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
    <td>Pilih Kelas</td>
    <td>:</td>
    <td>
        <input type="radio" name="kelas" value="Eksekutif" required> Eksekutif
        <input type="radio" name="kelas" value="Bisnis"> Bisnis
        <input type="radio" name="kelas" value="Ekonomi"> Ekonomi
    </td>
</tr>

<tr>
    <td>Jumlah Tiket</td>
    <td>:</td>
    <td><input type="number" name="jumlah" min="1" required></td>
</tr>

<tr>
    <td colspan="3">
        <button type="submit" name="simpan">SIMPAN</button>
        <button type="reset">BATAL</button>
    </td>
</tr>
</table>
</form>

<?php if (isset($_POST['simpan'])) { ?>
<hr>
<pre>
========================================
PEMESANAN TIKET ONLINE JAKARTA - MALAYSIA
========================================
Nama         : <?= $nama ?>
Nama Pesawat : <?= $namaPesawat ?>
Kelas        : <?= $kelas ?>
Harga Tiket  : <?= $hargaTiket ?>
Jumlah Tiket : <?= $jumlah ?>
----------------------------------------
Total Bayar  : <?= $totalBayar ?>
========================================
</pre>
<?php } ?>

</body>
</html>
