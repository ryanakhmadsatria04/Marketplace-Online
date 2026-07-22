<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (
    !isset($_SESSION['user']) ||
    ($_SESSION['user']['role'] != 'admin' &&
     $_SESSION['user']['role'] != 'owner')
) {
    header("Location: ../login.php");
    exit;
}

$file = "../orders.json";

if (!file_exists($file)) {
    file_put_contents($file, "[]");
}

$orders = json_decode(file_get_contents($file), true);

if (!is_array($orders)) {
    $orders = [];
}

$totalPesanan = count($orders);
$totalPendapatan = 0;

$menunggu = 0;
$diproses = 0;
$selesai = 0;
$dibatalkan = 0;

$produkTerlaris = [];

foreach ($orders as $order) {

    switch ($order['status']) {

        case "Menunggu Pembayaran":
            $menunggu++;
            break;

        case "Diproses":
            $diproses++;
            break;

        case "Selesai":
            $selesai++;
            $totalPendapatan += $order['total'];
            break;

        case "Dibatalkan":
            $dibatalkan++;
            break;
    }

    foreach ($order['items'] as $item) {

        if (!isset($produkTerlaris[$item['name']])) {
            $produkTerlaris[$item['name']] = 0;
        }

        $produkTerlaris[$item['name']] += $item['qty'];
    }
}

arsort($produkTerlaris);
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<title>Laporan Penjualan</title>

<style>

body{
    font-family:Arial;
    background:#f5f5f5;
    margin:30px;
}

h2{
    color:#0d6efd;
}

.card{
    display:inline-block;
    width:220px;
    margin:10px;
    background:white;
    border-radius:10px;
    padding:20px;
    text-align:center;
    box-shadow:0 0 10px rgba(0,0,0,.15);
}

.card h1{
    margin:0;
    color:#0d6efd;
}

table{
    width:100%;
    border-collapse:collapse;
    margin-top:30px;
    background:white;
}

th,td{
    border:1px solid #ddd;
    padding:10px;
    text-align:center;
}

th{
    background:#0d6efd;
    color:white;
}

.btn{

display:inline-block;

margin-top:20px;

padding:10px 20px;

background:#198754;

color:white;

text-decoration:none;

border-radius:5px;

}

</style>

</head>

<body>

<h2>📊 Laporan Penjualan</h2>

<div class="card">

<h1><?= $totalPesanan ?></h1>

<p>Total Pesanan</p>

</div>

<div class="card">

<h1>

Rp <?= number_format($totalPendapatan,0,',','.'); ?>

</h1>

<p>Total Pendapatan</p>

</div>

<div class="card">

<h1><?= $menunggu ?></h1>

<p>Menunggu</p>

</div>

<div class="card">

<h1><?= $diproses ?></h1>

<p>Diproses</p>

</div>

<div class="card">

<h1><?= $selesai ?></h1>

<p>Selesai</p>

</div>

<div class="card">

<h1><?= $dibatalkan ?></h1>

<p>Dibatalkan</p>

</div>

<h2>Produk Terlaris</h2>

<table>

<tr>

<th>No</th>

<th>Nama Produk</th>

<th>Jumlah Terjual</th>

</tr>

<?php

$no=1;

if(count($produkTerlaris)>0){

foreach($produkTerlaris as $produk=>$jumlah){

?>

<tr>

<td><?= $no++; ?></td>

<td><?= htmlspecialchars($produk); ?></td>

<td><?= $jumlah; ?></td>

</tr>

<?php

}

}else{

?>

<tr>

<td colspan="3">

Belum ada penjualan.

</td>

</tr>

<?php } ?>

</table>

<a href="admin.php" class="btn">

← Kembali ke Dashboard

</a>

</body>

</html>