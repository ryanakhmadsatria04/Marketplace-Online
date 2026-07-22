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

require_once "../products.php";

$products = load_products();

/* ===========================
   TAMBAH PRODUK
=========================== */

if (isset($_POST['tambah'])) {

    $image = "";

    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {

        $namaFile = time() . "_" . basename($_FILES['image']['name']);

        move_uploaded_file(
            $_FILES['image']['tmp_name'],
            "../uploads/" . $namaFile
        );

        $image = "uploads/" . $namaFile;
    }

    $products[] = [

        "name" => $_POST['name'],

        "price" => (int)$_POST['price'],

        "stock" => (int)$_POST['stock'],

        "image" => $image

    ];

    save_products($products);

    header("Location: admin_produk.php");
    exit;
}

/* ===========================
   HAPUS PRODUK
=========================== */

if (isset($_GET['hapus'])) {

    $id = $_GET['hapus'];

    if (isset($products[$id])) {

        if (
            !empty($products[$id]['image']) &&
            file_exists("../" . $products[$id]['image'])
        ) {
            unlink("../" . $products[$id]['image']);
        }

        unset($products[$id]);

        $products = array_values($products);

        save_products($products);
    }

    header("Location: admin_produk.php");
    exit;
}

/* ===========================
   UPDATE PRODUK
=========================== */

if (isset($_POST['update'])) {

    $id = $_POST['id'];

    $products[$id]['name'] = $_POST['name'];

    $products[$id]['price'] = (int)$_POST['price'];

    $products[$id]['stock'] = (int)$_POST['stock'];

    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {

        if (
            !empty($products[$id]['image']) &&
            file_exists("../" . $products[$id]['image'])
        ) {
            unlink("../" . $products[$id]['image']);
        }

        $namaFile = time() . "_" . basename($_FILES['image']['name']);

        move_uploaded_file(
            $_FILES['image']['tmp_name'],
            "../uploads/" . $namaFile
        );

        $products[$id]['image'] = "uploads/" . $namaFile;
    }

    save_products($products);

    header("Location: admin_produk.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<title>Kelola Produk</title>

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

h2{

    color:#0d6efd;

}

.form-box{

    background:white;

    padding:20px;

    margin-bottom:30px;

    border-radius:10px;

    box-shadow:0 0 10px rgba(0,0,0,.1);

}

input{

    width:100%;

    padding:10px;

    margin:8px 0;

    box-sizing:border-box;

}

button{

    padding:10px 20px;

    background:#0d6efd;

    color:white;

    border:none;

    cursor:pointer;

    border-radius:5px;

}

button:hover{

    background:#0b5ed7;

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

img{

    border-radius:5px;

}

.hapus{

    background:red;

    color:white;

    padding:8px 15px;

    text-decoration:none;

    border-radius:5px;

}

</style>

</head>

<body>

<div class="container">

<h2>Kelola Produk</h2>

<div class="form-box">

<h3>Tambah Produk</h3>

<form method="POST" enctype="multipart/form-data">

<input
type="text"
name="name"
placeholder="Nama Produk"
required>

<input
type="number"
name="price"
placeholder="Harga"
required>

<input
type="number"
name="stock"
placeholder="Stok"
required>

<input
type="file"
name="image"
accept="image/*"
required>

<button
type="submit"
name="tambah">

Tambah Produk

</button>

</form>

</div>

<table>

<tr>

<th>No</th>

<th>Gambar</th>

<th>Nama</th>

<th>Harga</th>

<th>Stok</th>

<th>Aksi</th>

</tr>
<?php foreach($products as $id => $p){ ?>

<tr>

<form method="POST" enctype="multipart/form-data">

<td><?= $id+1 ?></td>

<td>

<?php if(!empty($p['image'])){ ?>

<img
src="../<?= htmlspecialchars($p['image']); ?>"
width="80">

<br><br>

<?php } ?>

<input
type="file"
name="image"
accept="image/*">

</td>

<td>

<input
type="text"
name="name"
value="<?= htmlspecialchars($p['name']); ?>"
required>

</td>

<td>

<input
type="number"
name="price"
value="<?= $p['price']; ?>"
required>

</td>

<td>

<input
type="number"
name="stock"
value="<?= $p['stock']; ?>"
required>

</td>

<td>

<input
type="hidden"
name="id"
value="<?= $id; ?>">

<button
type="submit"
name="update">

Simpan

</button>

<br><br>

<a
class="hapus"
href="?hapus=<?= $id; ?>"
onclick="return confirm('Yakin ingin menghapus produk ini?')">

Hapus

</a>

</td>

</form>

</tr>

<?php } ?>

</table>

<br><br>

<a
href="admin.php"
style="
padding:10px 20px;
background:#198754;
color:white;
text-decoration:none;
border-radius:5px;
">

← Kembali ke Dashboard

</a>

</div>

</body>

</html>