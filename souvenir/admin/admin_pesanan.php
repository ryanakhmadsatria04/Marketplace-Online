<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (
    !isset($_SESSION['user']) ||
    ($_SESSION['user']['role'] != "admin" &&
     $_SESSION['user']['role'] != "owner")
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

/* =========================
   UPDATE STATUS
========================= */

if(isset($_POST['update'])){

    $id = $_POST['id'];

    $status = $_POST['status'];

    foreach($orders as &$order){

        if($order['id']==$id){

            $order['status']=$status;

            break;

        }

    }

    file_put_contents(
        $file,
        json_encode($orders,JSON_PRETTY_PRINT)
    );

    header("Location: admin_pesanan.php");

    exit;

}

/* =========================
   HAPUS PESANAN
========================= */

if(isset($_GET['hapus'])){

    $id=$_GET['hapus'];

    foreach($orders as $k=>$order){

        if($order['id']==$id){

            unset($orders[$k]);

        }

    }

    $orders=array_values($orders);

    file_put_contents(
        $file,
        json_encode($orders,JSON_PRETTY_PRINT)
    );

    header("Location: admin_pesanan.php");

    exit;

}

/* =========================
   HITUNG TOTAL PENDAPATAN
========================= */

$totalPendapatan=0;

foreach($orders as $o){

    if($o['status']=="Selesai"){

        $totalPendapatan+=$o['total'];

    }

}

?>

<!DOCTYPE html>

<html lang="id">

<head>

<meta charset="UTF-8">

<title>Kelola Pesanan</title>

<style>

body{

font-family:Arial;

background:#f5f5f5;

margin:30px;

}

.container{

width:95%;

margin:auto;

}

.card{

background:white;

padding:20px;

margin-bottom:25px;

border-radius:10px;

box-shadow:0 0 10px rgba(0,0,0,.1);

}

table{

width:100%;

border-collapse:collapse;

margin-top:15px;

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

button{

padding:8px 15px;

background:#198754;

border:none;

color:white;

cursor:pointer;

border-radius:5px;

}

select{

padding:8px;

}

.hapus{

background:#dc3545;

color:white;

padding:8px 15px;

text-decoration:none;

border-radius:5px;

margin-left:10px;

}

.total{

background:#198754;

color:white;

padding:15px;

border-radius:10px;

font-size:20px;

margin-bottom:20px;

}

</style>

</head>

<body>

<div class="container">

<h2>Kelola Pesanan</h2>

<div class="total">

Total Pendapatan :
<b>

Rp <?= number_format($totalPendapatan,0,',','.'); ?>

</b>

</div>
<?php

if(count($orders)==0){

    echo "<div class='card'><h3>Belum ada pesanan.</h3></div>";

}else{

foreach($orders as $order){

?>

<div class="card">

<h3>ID Pesanan : <?= $order['id']; ?></h3>

<p>

<b>Tanggal :</b>

<?= $order['tanggal']; ?>

</p>

<p>

<b>Nama Pelanggan :</b>

<?= htmlspecialchars($order['nama']); ?>

</p>

<p>

<b>Username :</b>

<?= htmlspecialchars($order['username']); ?>

</p>

<table>

<tr>

<th>Produk</th>

<th>Harga</th>

<th>Jumlah</th>

<th>Subtotal</th>

</tr>

<?php foreach($order['items'] as $item){ ?>

<tr>

<td>

<?= htmlspecialchars($item['name']); ?>

</td>

<td>

Rp <?= number_format($item['price'],0,',','.'); ?>

</td>

<td>

<?= $item['qty']; ?>

</td>

<td>

Rp <?= number_format($item['subtotal'],0,',','.'); ?>

</td>

</tr>

<?php } ?>

<tr>

<th colspan="3">

TOTAL

</th>

<th>

Rp <?= number_format($order['total'],0,',','.'); ?>

</th>

</tr>

</table>

<br>

<form method="POST">

<input
type="hidden"
name="id"
value="<?= $order['id']; ?>">

<label>Status Pesanan :</label>

<select name="status">

<option value="Menunggu Pembayaran"
<?= $order['status']=="Menunggu Pembayaran"?"selected":""; ?>>

Menunggu Pembayaran

</option>

<option value="Diproses"
<?= $order['status']=="Diproses"?"selected":""; ?>>

Diproses

</option>

<option value="Selesai"
<?= $order['status']=="Selesai"?"selected":""; ?>>

Selesai

</option>

<option value="Dibatalkan"
<?= $order['status']=="Dibatalkan"?"selected":""; ?>>

Dibatalkan

</option>

</select>

<button
type="submit"
name="update">

Update Status

</button>

<a
class="hapus"
href="?hapus=<?= $order['id']; ?>"
onclick="return confirm('Yakin ingin menghapus pesanan ini?')">

Hapus

</a>

</form>

</div>

<?php

}

}

?>

<br>

<a
href="admin.php"
style="
padding:10px 20px;
background:#0d6efd;
color:white;
text-decoration:none;
border-radius:5px;
">

← Kembali ke Dashboard

</a>

</div>

</body>

</html>