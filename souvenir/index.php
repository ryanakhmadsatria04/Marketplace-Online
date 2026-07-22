<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/products.php";

$products = load_products();
$productMap = [];

foreach ($products as $product) {
    $productMap[$product['id']] = $product;
}

$products = $productMap;

$isLoggedIn = isset($_SESSION['user']);

$search = isset($_GET['search']) ? trim($_GET['search']) : '';

if ($search != '') {
    $products = array_filter($products, function($product) use ($search){
        return stripos($product['name'], $search) !== false;
    });
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Souvenir Murah Tegal</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<header class="navbar">

    <div class="navbar-left">
        <img src="logo.png" class="navbar-logo">
        <div class="navbar-title">
            SOUVENIR.MURAHTEGAL
        </div>
    </div>

    <nav class="navbar-menu">
        <a href="index.php">Beranda</a>
        <a href="#produk">Produk</a>
        <a href="keranjang.php">Keranjang</a>

        <?php if($isLoggedIn && $_SESSION['user']['role']=="pelanggan"){ ?>
            <a href="pelanggan_pesanan.php">Pesanan Saya</a>
        <?php } ?>
    </nav>

    <div class="navbar-right">

    <?php if($isLoggedIn){ ?>

        <span style="margin-right:10px;">
            Halo,
            <b><?= htmlspecialchars($_SESSION['user']['nama']); ?></b>
        </span>

        <?php if($_SESSION['user']['role']=="admin" || $_SESSION['user']['role']=="owner"){ ?>

            <a href="admin/admin.php" class="btn-outline">
                Dashboard
            </a>

        <?php } ?>

        <a href="logout.php"
        class="btn-outline"
        style="background:#ef4444;color:white;margin-left:8px;">
            Logout
        </a>

    <?php }else{ ?>

        <a href="login.php" class="btn-outline">
            Login / Register
        </a>

    <?php } ?>

    </div>

</header>

<section class="hero">

<div>

<h1 class="hero-title">
Souvenir Murah Tegal
</h1>

<a href="#produk" class="btn-hero">
Lihat Produk
</a>

</div>

<img src="s1.jpeg" class="hero-image" alt="Souvenir">

</section>

<section id="produk" class="section">

<h2 class="section-title">
Produk Terbaru
</h2>

<div class="search-box">

<form method="GET">

<input
type="text"
name="search"
placeholder="Cari produk..."
value="<?= htmlspecialchars($search); ?>">

<button type="submit">
Cari
</button>

<?php if($search!=""){ ?>

<a href="index.php">
Reset
</a>

<?php } ?>

</form>

</div>

<div class="products-grid">

<?php

if(count($products)==0){

echo "<h3>Produk tidak ditemukan.</h3>";

}else{

foreach($products as $id=>$product){

?>

<div class="product-card">

<img
src="<?= htmlspecialchars($product['image']); ?>"
class="product-image">

<h3>

<?= htmlspecialchars($product['name']); ?>

</h3>

<p>

Rp <?= number_format($product['price'],0,',','.'); ?>

</p>

<?php

$stok = isset($product['stock']) ? $product['stock'] : 0;

?>

<p>

Stok :
<?= $stok ?>

</p>

<?php if($stok>0){ ?>

<a href="keranjang.php?add=<?= $product['id']; ?>" class="btn-secondary">
    Tambah ke Keranjang
</a>

<?php }else{ ?>

<button disabled>

Stok Habis

</button>

<?php } ?>

</div>

<?php

}

}

?>

</div>

</section>

</body>
</html>