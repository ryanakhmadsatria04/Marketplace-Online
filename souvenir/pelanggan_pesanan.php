<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$file = "orders.json";

if (!file_exists($file)) {
    file_put_contents($file, "[]");
}

$orders = json_decode(file_get_contents($file), true);

if (!is_array($orders)) {
    $orders = [];
}

$username = $_SESSION['user']['username'] ?? '';
$email    = $_SESSION['user']['email'] ?? '';
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Pesanan Saya</title>

<style>

body{
    font-family:Arial;
    background:#f5f5f5;
    margin:30px;
}

.container{
    width:90%;
    margin:auto;
}

.card{
    background:white;
    padding:20px;
    margin-bottom:20px;
    border-radius:10px;
    box-shadow:0 2px 8px rgba(0,0,0,.15);
}

table{
    width:100%;
    border-collapse:collapse;
    margin-top:15px;
}

th,td{
    border:1px solid #ddd;
    padding:10px;
}

th{
    background:#0d6efd;
    color:white;
}

.status{
    display:inline-block;
    padding:5px 12px;
    border-radius:5px;
    color:white;
}

.menunggu{
    background:#ffc107;
    color:black;
}

.diproses{
    background:#0d6efd;
}

.selesai{
    background:#198754;
}

.dibatalkan{
    background:#dc3545;
}

.success{
    background:#d1e7dd;
    color:#0f5132;
    padding:10px;
    border-radius:5px;
    margin-bottom:20px;
}

.btn{
    display:inline-block;
    padding:10px 18px;
    background:#0d6efd;
    color:white;
    text-decoration:none;
    border-radius:5px;
    margin-top:20px;
}

</style>

</head>
<body>

<div class="container">

<h2>Pesanan Saya</h2>

<?php if(isset($_GET['success'])){ ?>
<div class="success">
Pesanan berhasil dibuat.
</div>
<?php } ?>

<?php

$adaPesanan = false;

foreach($orders as $order){

    // Mendukung format lama dan format baru
    $pemilik = "";

    if(isset($order['username'])){
        $pemilik = $order['username'];
    }elseif(isset($order['email'])){
        $pemilik = $order['email'];
    }

    if($pemilik != $username && $pemilik != $email){
        continue;
    }

    $adaPesanan = true;

    $status = $order['status'] ?? "Menunggu";

    $class = "menunggu";

    if($status == "Diproses"){
        $class = "diproses";
    }

    if($status == "Selesai" || $status == "Pembayaran diterima"){
        $class = "selesai";
    }

    if($status == "Dibatalkan" || $status == "Pembayaran ditolak"){
        $class = "dibatalkan";
    }

?>

<div class="card">

<b>ID Pesanan :</b>
<?= htmlspecialchars($order['id']); ?>

<br><br>

<b>Tanggal :</b>
<?= htmlspecialchars($order['tanggal'] ?? $order['created_at'] ?? '-'); ?>

<br><br>

<b>Nama :</b>
<?= htmlspecialchars($order['nama'] ?? $order['pelanggan'] ?? '-'); ?>

<br><br>

<b>Status :</b>

<span class="status <?= $class ?>">

<?= htmlspecialchars($status); ?>

</span>

<table>

<tr>

<th>Produk</th>
<th>Harga</th>
<th>Jumlah</th>
<th>Subtotal</th>

</tr>

<?php foreach($order['items'] as $item){ ?>

<tr>

<td><?= htmlspecialchars($item['name']); ?></td>

<td>
Rp <?= number_format($item['price'],0,',','.'); ?>
</td>

<td><?= $item['qty']; ?></td>

<td>
Rp <?= number_format($item['subtotal'],0,',','.'); ?>
</td>

</tr>

<?php } ?>

<tr>

<th colspan="3">
Total
</th>

<th>
Rp <?= number_format($order['total'],0,',','.'); ?>
</th>

</tr>

</table>

</div>

<?php } ?>

<?php if(!$adaPesanan){ ?>

<p>Belum ada pesanan.</p>

<?php } ?>

<a href="index.php" class="btn">
← Kembali Belanja
</a>

</div>

</body>
</html>