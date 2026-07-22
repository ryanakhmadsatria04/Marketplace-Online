<?php
session_start();

$file = "users.json";

if (!file_exists($file)) {
    file_put_contents($file, json_encode([], JSON_PRETTY_PRINT));
}

$users = json_decode(file_get_contents($file), true);

if (!is_array($users)) {
    $users = [];
}

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nama = trim($_POST["nama"]);
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);
    $konfirmasi = trim($_POST["konfirmasi"]);

    if ($nama == "" || $email == "" || $password == "" || $konfirmasi == "") {

        $error = "Semua data wajib diisi.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Format email tidak valid.";

    } elseif ($password != $konfirmasi) {

        $error = "Konfirmasi password tidak sama.";

    } else {

        $cek = false;

        foreach ($users as $user) {

            if ($user["email"] == $email) {

                $cek = true;
                break;

            }

        }

        if ($cek) {

            $error = "Email sudah terdaftar.";

        } else {

            $users[] = [

                "id" => count($users) + 1,
                "nama" => $nama,
                "email" => $email,
                "password" => password_hash($password, PASSWORD_DEFAULT),
                "role" => "pelanggan"

            ];

            file_put_contents($file, json_encode($users, JSON_PRETTY_PRINT));

            $_SESSION["success"] = "Registrasi berhasil. Silakan login.";

            header("Location: login.php");
            exit;
        }

    }

}
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<title>Register Pelanggan</title>

<link rel="stylesheet" href="style.css">

</head>

<body class="login-page">

<div class="login-card">

<h2 class="login-title">
DAFTAR PELANGGAN
</h2>

<?php if($error!=""){ ?>

<div class="alert alert-error">

<?php echo $error; ?>

</div>

<?php } ?>

<form method="POST">

<div class="form-group">

<label class="form-label">

Nama Lengkap

</label>

<input

type="text"

name="nama"

class="form-input"

required>

</div>

<div class="form-group">

<label class="form-label">

Email

</label>

<input

type="email"

name="email"

class="form-input"

required>

</div>

<div class="form-group">

<label class="form-label">

Password

</label>

<input

type="password"

name="password"

class="form-input"

required>

</div>

<div class="form-group">

<label class="form-label">

Konfirmasi Password

</label>

<input

type="password"

name="konfirmasi"

class="form-input"

required>

</div>

<button type="submit" class="btn-primary">

DAFTAR

</button>

</form>

<br>

<div style="text-align:center;">

<a href="login.php">

Sudah punya akun? Login

</a>

</div>

</div>

</body>

</html>