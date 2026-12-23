<?php
session_start();
//kalau sudah login, langsung ke admin
if (isset($_SESSION['username'])) {
    header("location:admin.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | HELAI</title>
    <link rel="icon" href="img/logo.png" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous" />
</head>
<body class="bg-primary-subtle">
    <div class="container min-vh-100 d-flex align-items-center justify-content-center">
        <div class="card shadow border-0 p-4 w-100" style="max-width: 400px;">
            <div class="text-center mb-3">
                <img src="img/logo.png" width="56" alt="">
                <h2 class="h4 fw-bold mt-2">Login Toko HELAI</h2>
            </div>
            <?php if (isset($_GET['error'])) { ?>
                <div class="alert alert-danger py-2" role="alert">Username atau password salah!</div>
            <?php } ?>
            <form action="proses_login.php" method="POST">
                <label for="username" class="form-label">User Name</label>
                <input type="text" id="username" name="username" class="form-control mb-3" autocomplete="username" required autofocus>
                <label for="password" class="form-label">Password</label>
                <input type="password" id="password" name="password" class="form-control mb-4" autocomplete="current-password" required>
                <button type="submit" name="login" class="btn btn-primary w-100">Login</button>
            </form>
            <a href="index.php" class="text-center mt-3">Kembali ke beranda</a>
        </div>
    </div>
</body>
</html>