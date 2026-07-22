<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once "products.php";

// Harus login
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

// Keranjang kosong
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header("Location: keranjang.php");
    exit;
}

$products = load_products();

// File pesanan
$orderFile = "orders.json";

if (!file_exists($orderFile)) {
    file_put_contents($orderFile, "[]");
}

$orders = json_decode(file_get_contents($orderFile), true);

if (!is_array($orders)) {
    $orders = [];
}

$total = 0;
$items = [];

foreach ($_SESSION['cart'] as $id => $qty) {

    if (!isset($products[$id])) {
        continue;
    }

    $product = $products[$id];

    // Cek stok
    if ($qty > $product['stock']) {
        die("Stok produk <b>{$product['name']}</b> tidak mencukupi.");
    }

    $subtotal = $product['price'] * $qty;
    $total += $subtotal;

    $items[] = [
        "id" => $id,
        "name" => $product['name'],
        "price" => $product['price'],
        "qty" => $qty,
        "subtotal" => $subtotal
    ];

    // Kurangi stok
    $products[$id]['stock'] -= $qty;
}

// Simpan perubahan stok
save_products($products);

// Simpan pesanan
$orders[] = [
    "id" => uniqid("ORD"),
    "tanggal" => date("Y-m-d H:i:s"),
    "username" => $_SESSION['user']['username'],
    "nama" => $_SESSION['user']['nama'],
    "items" => $items,
    "total" => $total,
    "status" => "Menunggu Pembayaran"
];

file_put_contents($orderFile, json_encode($orders, JSON_PRETTY_PRINT));

// Kosongkan keranjang
unset($_SESSION['cart']);

// Beralih ke halaman pesanan
header("Location: pelanggan_pesanan.php?success=1");
exit;