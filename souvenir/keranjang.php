<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once "products.php";

$products = load_products();

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Tambah produk
if (isset($_GET['add'])) {

    $id = $_GET['add'];

    if (isset($products[$id])) {

        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]++;
        } else {
            $_SESSION['cart'][$id] = 1;
        }
    }

    header("Location: keranjang.php");
    exit;
}

// Tambah jumlah
if (isset($_GET['plus'])) {

    $id = $_GET['plus'];

    if (isset($_SESSION['cart'][$id])) {

        if ($_SESSION['cart'][$id] < $products[$id]['stock']) {
            $_SESSION['cart'][$id]++;
        }
    }

    header("Location: keranjang.php");
    exit;
}

// Kurangi jumlah
if (isset($_GET['minus'])) {

    $id = $_GET['minus'];

    if (isset($_SESSION['cart'][$id])) {

        $_SESSION['cart'][$id]--;

        if ($_SESSION['cart'][$id] <= 0) {
            unset($_SESSION['cart'][$id]);
        }
    }

    header("Location: keranjang.php");
    exit;
}

// Hapus produk
if (isset($_GET['hapus'])) {

    unset($_SESSION['cart'][$_GET['hapus']]);

    header("Location: keranjang.php");
    exit;
}

$total = 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Keranjang Belanja</title>

<style>

body{
    font-family:Arial;
    background:#f5f5f5;
    margin:30px;
}

table{
    width:100%;
    border-collapse:collapse;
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

a{
    text-decoration:none;
    padding:5px 10px;
}

.btn{
    background:#0d6efd;
    color:white;
    border-radius:5px;
}

.btn-danger{
    background:red;
    color:white;
    border-radius:5px;
}

.checkout{
    display:inline-block;
    margin-top:20px;
    padding:12px 20px;
    background:green;
    color:white;
    border-radius:5px;
}

</style>

</head>
<body>

<h2>Keranjang Belanja</h2>

<?php if(empty($_SESSION['cart'])){ ?>

<p>Keranjang masih kosong.</p>

<a href="index.php" class="btn">
Belanja Sekarang
</a>

<?php } else { ?>

<table>

<tr>

<th>Produk</th>
<th>Harga</th>
<th>Jumlah</th>
<th>Subtotal</th>
<th>Aksi</th>

</tr>

<?php

foreach($_SESSION['cart'] as $id=>$qty){

$product = $products[$id];

$subtotal = $product['price'] * $qty;

$total += $subtotal;

?>

<tr>

<td><?= htmlspecialchars($product['name']); ?></td>

<td>
Rp <?= number_format($product['price'],0,',','.'); ?>
</td>

<td>

<a href="?minus=<?= $id ?>">➖</a>

<?= $qty ?>

<a href="?plus=<?= $id ?>">➕</a>

</td>

<td>

Rp <?= number_format($subtotal,0,',','.'); ?>

</td>

<td>

<a
class="btn-danger"
href="?hapus=<?= $id ?>"
onclick="return confirm('Hapus produk?')">

Hapus

</a>

</td>

</tr>

<?php } ?>

<tr>

<th colspan="3">

Total

</th>

<th>

Rp <?= number_format($total,0,',','.'); ?>

</th>

<th></th>

</tr>

</table>

<br>

<a href="checkout.php" class="checkout">

Checkout

</a>

<a href="index.php" class="btn">

Lanjut Belanja

</a>

<?php } ?>

</body>
</html>