<?php
session_start();

// Cek apakah sudah login
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}

// Data produk (array)
$produk = [
    ["kode" => "K005", "nama" => "Chitato", "harga" => 3000, "jumlah" => 4],
    ["kode" => "K001", "nama" => "Teh Pucuk", "harga" => 5000, "jumlah" => 5],
    ["kode" => "K003", "nama" => "Sprite", "harga" => 4000, "jumlah" => 5],
    ["kode" => "K002", "nama" => "Sukro", "harga" => 1000, "jumlah" => 10],
];

// Perhitungan total
$total_belanja = 0;
foreach ($produk as $p) {
    $total_belanja += $p['harga'] * $p['jumlah'];
}

// Diskon 10%
$diskon = $total_belanja * 0.10;
// Total bayar
$total_bayar = $total_belanja - $diskon;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Polgan Mart</title>
    <style>
        body { font-family: Arial; background:#f5f5f5; }
        .header { padding:20px; background:white; display:flex; justify-content:space-between; }
        .box { width:80%; margin:auto; background:white; padding:20px; margin-top:20px; border-radius:10px; }
        table { width:100%; border-collapse:collapse; margin-top:10px; }
        th, td { border:1px solid #ccc; padding:8px; text-align:center; }
        th { background:#eee; }
        .logout { background:#d9534f; color:white; padding:8px 12px; text-decoration:none; }
    </style>
</head>
<body>

<div class="header">
    <div>
        <b>Selamat datang, <?= $_SESSION['username']; ?>!</b><br>
        Role: <?= $_SESSION['role']; ?>
    </div>
    <a class="logout" href="logout.php">Logout</a>
</div>

<div class="box">
    <h2>Daftar Pembelian</h2>

    <table>
        <tr>
            <th>Kode</th>
            <th>Nama Barang</th>
            <th>Harga</th>
            <th>Jumlah</th>
            <th>Total</th>
        </tr>

        <?php foreach ($produk as $p): ?>
        <tr>
            <td><?= $p['kode'] ?></td>
            <td><?= $p['nama'] ?></td>
            <td>Rp <?= number_format($p['harga']) ?></td>
            <td><?= $p['jumlah'] ?></td>
            <td>Rp <?= number_format($p['harga'] * $p['jumlah']) ?></td>
        </tr>
        <?php endforeach; ?>

        <tr>
            <th colspan="4">Total Belanja</th>
            <th>Rp <?= number_format($total_belanja) ?></th>
        </tr>

        <tr>
            <th colspan="4">Diskon 10%</th>
            <th>Rp <?= number_format($diskon) ?></th>
        </tr>

        <tr>
            <th colspan="4">Total Bayar</th>
            <th>Rp <?= number_format($total_bayar) ?></th>
        </tr>
    </table>

</div>

</body>
</html>