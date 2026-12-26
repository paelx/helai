<?php
session_start();

include "koneksi.php";

if (isset($_SESSION['username'])) {
    //semua form admin (POST) wajib membawa token CSRF yang benar
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && !csrf_valid()) {
        http_response_code(403);
        die("Form tidak valid atau sesi sudah berakhir. <a href='admin.php'>Kembali ke admin</a>");
    }

    //halaman yang boleh dibuka lewat admin.php?page=...
    $halaman = ["dashboard" => "Dashboard", "product" => "Product", "gallery" => "Gallery", "foto" => "Foto Profil", "password" => "Ganti Password"];
    $page = $_GET['page'] ?? 'dashboard';
    if (!is_string($page) || !isset($halaman[$page])) {
        $page = 'dashboard';
    }
?>
    <!DOCTYPE html>
    <html lang="id" data-bs-theme="light">

    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <title><?= $halaman[$page] ?> | Admin HELAI</title>
        <link rel="icon" href="img/logo.png" />
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous" />
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" />
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;600&family=Gabarito:wght@700;800&display=swap" />
        <link rel="stylesheet" href="css/style.css" />
        <script src="js/main.js"></script>
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js" defer></script>
    </head>

    <body>
        <!-- nav begin -->
        <header class="sticky-top">
            <nav class="navbar navbar-expand-md navbar-helai" data-bs-theme="dark" aria-label="Menu admin">
                <div class="container">
                    <a class="navbar-brand" href="admin.php"><img src="img/logo.png" width="40" height="40" alt="" />HELAI Admin</a>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Buka menu">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarSupportedContent">
                        <ul class="navbar-nav ms-auto gap-md-2">
                            <?php foreach (["dashboard", "product", "gallery"] as $menu) { ?>
                                <li class="nav-item">
                                    <a class="nav-link <?= ($page == $menu) ? 'active' : '' ?>" <?= ($page == $menu) ? 'aria-current="page"' : '' ?> href="admin.php?page=<?= $menu ?>"><?= $halaman[$menu] ?></a>
                                </li>
                            <?php } ?>
                            <li class="nav-item"><a class="nav-link" href="index.php">Lihat toko</a></li>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <?= e($_SESSION['username']) ?>
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li><a class="dropdown-item" href="admin.php?page=foto">Foto Profil</a></li>
                                    <li><a class="dropdown-item" href="admin.php?page=password">Ganti Password</a></li>
                                    <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                                </ul>
                            </li>
                            <li class="nav-item"><button type="button" class="tombol-tema" id="tombolTema" aria-label="Ganti tema"></button></li>
                        </ul>
                    </div>
                </div>
            </nav>
        </header>
        <!-- nav end -->
        <!-- content begin -->
        <main id="content" class="isi-admin">
            <div class="container">
                <h1><?= $halaman[$page] ?></h1>
                <?php include($page . ".php"); ?>
            </div>
        </main>
        <!-- content end -->
        <!-- footer begin -->
        <footer class="footer-helai py-4">
            <div class="container">HELAI, Kelompok 1 &copy; 2026</div>
        </footer>
        <!-- footer end -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
    </body>

    </html>
<?php
} else {
    header("location:login.php");
}

?>