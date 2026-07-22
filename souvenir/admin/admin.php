<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user'])) {
    header("Location: ../login.php");
    exit;
}

if ($_SESSION['user']['role'] != "admin" && $_SESSION['user']['role'] != "owner") {
    header("Location: ../index.php");
    exit;
}

require_once "../products.php";

// Produk
$products = load_products();
$totalProduk = count($products);

// Pesanan
$orderFile = "../orders.json";

if (!file_exists($orderFile)) {
    file_put_contents($orderFile, "[]");
}

$orders = json_decode(file_get_contents($orderFile), true);

if (!is_array($orders)) {
    $orders = [];
}

$totalPesanan = count($orders);

$menunggu = 0;
$diproses = 0;
$selesai = 0;
$totalPendapatan = 0;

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
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard Admin</title>

<style>

body{
    margin:0;
    font-family:Arial;
    background:#f4f6f9;
}

.header{
    background:#0d6efd;
    color:white;
    padding:15px;
}

.container{
    width:95%;
    margin:20px auto;
}

.card{
    display:inline-block;
    width:220px;
    margin:10px;
    background:white;
    border-radius:10px;
    padding:20px;
    text-align:center;
    box-shadow:0 3px 8px rgba(0,0,0,.15);
}

.card h1{
    margin:0;
    color:#0d6efd;
}

.card p{
    color:#666;
}

.menu{
    margin:30px 0;
}

.menu a{
    display:inline-block;
    margin-right:10px;
    padding:10px 20px;
    background:#0d6efd;
    color:white;
    text-decoration:none;
    border-radius:5px;
}

</style>

</head>

<body>

<div class="header">

<h2>Dashboard Admin Souvenir Murah Tegal</h2>

<p>
Selamat datang,
<b><?= htmlspecialchars($_SESSION['user']['nama']); ?></b>
</p>

</div>

<div class="container">

<div class="menu">

<a href="admin_produk.php">Kelola Produk</a>

<a href="admin_pesanan.php">Kelola Pesanan</a>

<a href="../index.php">Website</a>

<a href="../logout.php">Logout</a>

</div>

<div class="card">

<h1><?= $totalProduk ?></h1>

<p>Total Produk</p>

</div>

<div class="card">

<h1><?= $totalPesanan ?></h1>

<p>Total Pesanan</p>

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

<h1>

Rp <?= number_format($totalPendapatan,0,',','.'); ?>

</h1>

<p>Pendapatan</p>

</div>

</div>

</body>
</html>