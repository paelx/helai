<?php
session_start();
//kalau sudah login, langsung ke admin
if (isset($_SESSION['username'])) {
    header("location:admin.php");
    exit;
}
$salah = isset($_GET['error']);
?>
<!DOCTYPE html>
<html lang="id" data-bs-theme="light" data-tema-tetap>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | HELAI</title>
    <link rel="icon" href="img/logo.png" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;600&family=Gabarito:wght@700;800&display=swap" />
    <link rel="stylesheet" href="css/style.css" />
    <script src="js/main.js"></script>
</head>

<body class="login-page">
    <main class="login-gantung <?= $salah ? 'login-salah' : '' ?>">
        <!-- gantungan baju, bentuknya mengikuti logo HELAI -->
        <svg viewBox="0 0 400 116" fill="none" stroke="#f2b233" stroke-width="13" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M178 30a22 22 0 1 1 34 18c-8 5-12 9-12 18L26 110M200 66l174 44" />
        </svg>
        <div class="login-kartu">
            <h1>Login Toko HELAI</h1>
            <p class="text-body-secondary">Untuk admin yang mengelola product dan gallery.</p>
            <?php if ($salah) { ?>
                <div class="alert alert-danger py-2" role="alert">Username atau password salah. Coba lagi.</div>
            <?php } ?>
            <form action="proses_login.php" method="POST">
                <label for="username" class="form-label">Username</label>
                <input type="text" id="username" name="username" class="form-control mb-3" autocomplete="username" required autofocus>
                <label for="password" class="form-label">Password</label>
                <div class="d-flex mb-4">
                    <input type="password" id="password" name="password" class="form-control rounded-end-0" autocomplete="current-password" required>
                    <button type="button" class="lihat-password" id="lihatPassword" aria-label="Lihat password"><i class="bi bi-eye" aria-hidden="true"></i></button>
                </div>
                <button type="submit" name="login" class="btn btn-primary btn-lg w-100">Login</button>
            </form>
            <a href="index.php" class="btn btn-link w-100 mt-2">Kembali ke beranda</a>
        </div>
    </main>
</body>

</html>
