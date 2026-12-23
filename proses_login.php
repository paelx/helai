<?php
session_start();
include "koneksi.php";

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

try {
    // query untuk mencari user
    $stmt = $conn->prepare("SELECT * FROM user WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
} catch (mysqli_sql_exception $e) {
    die("Query login gagal: " . $e->getMessage() .
        "<br>Cek tabel 'user' di database 'toko_baju' sudah ada.");
}

//password di database berupa hash, jadi dicek dengan password_verify
if ($user && password_verify($password, $user['password'])) {
    //ganti id session supaya id lama tidak bisa dipakai orang lain
    session_regenerate_id(true);
    $_SESSION['username'] = $user['username'];
    //menuju ke halaman admin
    header("location:admin.php");
} else {
    //kembali ke login dengan pesan error
    header("location:login.php?error=1");
}
?>
