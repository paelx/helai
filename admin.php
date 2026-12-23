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
    <html lang="id">

    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <title>HELAI | Admin</title>
        <link rel="icon" href="img/logo.png" />
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" />
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous" />
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
        <style>
            #content {
                min-height: 500px;
            }
        </style>
    </head>

    <body>
        <!-- nav begin -->
        <nav class="navbar navbar-expand-sm bg-body-tertiary sticky-top bg-primary-subtle">
            <div class="container">
                <a class="navbar-brand" href="">HELAI</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav ms-auto mb-2 mb-lg-0 text-dark">
                        <li class="nav-item">
                            <a class="nav-link" href="admin.php?page=dashboard">Dashboard</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="admin.php?page=product">Product</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="admin.php?page=gallery">Gallery</a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle text-primary fw-bold" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <?= e($_SESSION['username']) ?>
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="admin.php?page=foto">Foto Profil</a></li>
                                <li><a class="dropdown-item" href="admin.php?page=password">Ganti Password</a></li>
                                <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
        <!-- nav end -->
        <!-- content begin -->
        <section id="content" class="p-5">
            <div class="container">
                <h4 class="lead display-6 pb-2 border-bottom border-primary-subtle"><?= $halaman[$page] ?></h4>
                <?php include($page . ".php"); ?>
            </div>
        </section>
        <!-- content end -->
        <!-- footer begin -->
        <footer class="text-center p-5 bg-primary-subtle">
            <div>
                <a href="https://www.instagram.com/"><i class="bi bi-instagram h2 p-2 text-dark"></i></a>
                <a href="https://twitter.com/"><i class="bi bi-twitter h2 p-2 text-dark"></i></a>
                </div>
            <div>HELAI, Kelompok 1 &copy; 2026</div>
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