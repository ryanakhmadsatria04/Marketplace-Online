<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Akun tetap Admin & Owner
$fixedUsers = [
    'admin' => [
        'password' => 'admin123',
        'role' => 'admin',
        'name' => 'Admin'
    ],
    'owner' => [
        'password' => 'owner123',
        'role' => 'owner',
        'name' => 'Owner'
    ]
];

// File users.json
$file = "users.json";

if (!file_exists($file)) {
    file_put_contents($file, "[]");
}

$users = json_decode(file_get_contents($file), true);

if (!is_array($users)) {
    $users = [];
}

$error = "";
$success = "";

// ================= REGISTER =================
if (isset($_POST['register'])) {

    $nama = trim($_POST['nama']);
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if ($nama == "" || $username == "" || $password == "") {
        $error = "Semua data harus diisi.";
    } else {

        // Username admin & owner tidak boleh dipakai
        if (isset($fixedUsers[$username])) {
            $error = "Username sudah digunakan.";
        }

        // Cek username pelanggan
        foreach ($users as $user) {
            if ($user['username'] == $username) {
                $error = "Username sudah digunakan.";
                break;
            }
        }

        if ($error == "") {

            $users[] = [
                "nama" => $nama,
                "username" => $username,
                "password" => password_hash($password, PASSWORD_DEFAULT),
                "role" => "pelanggan"
            ];

            file_put_contents($file, json_encode($users, JSON_PRETTY_PRINT));

            $success = "Registrasi berhasil. Silakan login.";
        }
    }
}

// ================= LOGIN =================
if (isset($_POST['login'])) {

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Login Admin & Owner
    if (isset($fixedUsers[$username])) {

        if ($fixedUsers[$username]['password'] === $password) {

            $_SESSION['user'] = [
                "nama" => $fixedUsers[$username]['name'],
                "username" => $username,
                "role" => $fixedUsers[$username]['role']
            ];

            header("Location: admin/admin.php");
            exit;
        }
    }

    // Login Pelanggan
    foreach ($users as $user) {

        if (
            $user['username'] == $username &&
            password_verify($password, $user['password'])
        ) {

            $_SESSION['user'] = [
                "nama" => $user['nama'],
                "username" => $user['username'],
                "role" => "pelanggan"
            ];

            header("Location: index.php");
            exit;
        }
    }

    $error = "Username atau Password salah.";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login Souvenir</title>

<style>
body{
    font-family:Arial;
    background:#f2f2f2;
}

.container{
    width:400px;
    margin:40px auto;
    background:#fff;
    padding:20px;
    border-radius:10px;
    box-shadow:0 0 10px rgba(0,0,0,.2);
}

input{
    width:100%;
    padding:10px;
    margin:8px 0;
    box-sizing:border-box;
}

button{
    width:100%;
    padding:10px;
    background:#0d6efd;
    color:white;
    border:none;
    cursor:pointer;
}

button:hover{
    background:#0b5ed7;
}

.error{
    color:red;
    text-align:center;
}

.success{
    color:green;
    text-align:center;
}

hr{
    margin:25px 0;
}
</style>

</head>
<body>

<div class="container">

<h2 align="center">LOGIN</h2>

<?php if($error!=""){ ?>
<p class="error"><?= $error ?></p>
<?php } ?>

<?php if($success!=""){ ?>
<p class="success"><?= $success ?></p>
<?php } ?>

<form method="POST">

<input
type="text"
name="username"
placeholder="Username"
required>

<input
type="password"
name="password"
placeholder="Password"
required>

<button type="submit" name="login">
Login
</button>

</form>

<hr>

<h2 align="center">REGISTER</h2>

<form method="POST">

<input
type="text"
name="nama"
placeholder="Nama Lengkap"
required>

<input
type="text"
name="username"
placeholder="Username"
required>

<input
type="password"
name="password"
placeholder="Password"
required>

<button type="submit" name="register">
Daftar
</button>

</form>

</div>

</body>
</html>