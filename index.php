<?php
include "koneksi.php";

$product = $conn->query("SELECT * FROM product ORDER BY tanggal DESC")->fetch_all(MYSQLI_ASSOC);

//gallery hanya menampilkan gambar yang filenya memang ada di folder img/
$gallery = [];
$hasil = $conn->query("SELECT * FROM gallery ORDER BY tanggal DESC");
while ($row = $hasil->fetch_assoc()) {
  if ($row["gambar"] != '' && file_exists('img/' . $row["gambar"])) {
    $gallery[] = $row["gambar"];
  }
}

//GANTI dengan data anggota kelompok 1, foto disimpan di folder img/
$anggota = [
  ["nama" => "Dimas Avrian Fachriza", "nim" => "A11.2025.16157", "foto" => "A11.2025.16157.jpg"],
  ["nama" => "Raffael Alvaro Wira K", "nim" => "A11.2025.16229", "foto" => "A11.2025.16229.jpg"],
  ["nama" => "Akmal Muhammad Pridianto", "nim" => "A11.2025.16458", "foto" => "A11.2025.16458.jpg"],
];
?>
<!DOCTYPE html>
<html lang="id" data-bs-theme="light">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>HELAI | Toko Pakaian</title>
  <link rel="icon" href="img/logo.png" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" />
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;600&family=Gabarito:wght@700;800&display=swap" />
  <link rel="stylesheet" href="css/style.css" />
  <script src="js/main.js"></script>
</head>

<body>
  <!-- nav begin -->
  <header class="sticky-top">
    <nav class="navbar navbar-expand-md navbar-helai" data-bs-theme="dark" aria-label="Menu utama">
      <div class="container">
        <a class="navbar-brand" href="#hero"><img src="img/logo.png" width="40" height="40" alt="" />HELAI</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Buka menu">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav ms-auto gap-md-2">
            <li class="nav-item"><a class="nav-link" href="#hero">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="#product">Product</a></li>
            <li class="nav-item"><a class="nav-link" href="#gallery">Gallery</a></li>
            <li class="nav-item"><a class="nav-link" href="#aboutme">About Me</a></li>
            <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
            <li class="nav-item"><button type="button" class="tombol-tema" id="tombolTema" aria-label="Ganti tema"></button></li>
          </ul>
        </div>
      </div>
    </nav>
  </header>
  <!-- nav end -->
  <main>
    <!-- hero begin -->
    <section id="hero" class="hero">
      <div class="hero-gambar">
        <img src="img/banner.jpg" width="1200" height="900" fetchpriority="high" alt="Jaket Okinawa Beach, kaos TeaLinux, jaket naga, polo waffle, dan kemeja denim tergantung di rel" />
      </div>
      <div class="hero-teks">
        <h1>Baju Enak Dipakai dari Senin sampai Minggu</h1>
        <p class="my-3">Kaos, polo, kemeja, dan jaket untuk kuliah dan jalan santai.</p>
        <a href="#product" class="btn btn-primary btn-lg">Lihat semua baju</a>
        <p class="hero-waktu mt-4 mb-0"><span id="tanggal"></span><span id="jam"></span></p>
      </div>
    </section>
    <!-- hero end -->
    <!-- product begin -->
    <section id="product" class="bagian pb-0">
      <div class="container pb-4">
        <h2>Product</h2>
      </div>
      <?php if (count($product) == 0) { ?>
        <p class="container pb-5">Belum ada product. Tambahkan lewat halaman admin, menu Product.</p>
      <?php } ?>
      <div class="etalase">
        <?php foreach ($product as $row) { ?>
          <article class="produk">
            <?php if ($row["gambar"] != '' && file_exists('img/' . $row["gambar"])) { ?>
              <img src="img/<?= e($row["gambar"]) ?>" width="800" height="1000" loading="lazy" alt="<?= e($row["nama"]) ?>" />
            <?php } else { ?>
              <div class="produk-kosong">Belum ada gambar</div>
            <?php } ?>
            <div class="produk-info">
              <h3><?= e($row["nama"]) ?></h3>
              <!-- deskripsi product: harga, type, ukuran -->
              <p class="harga"><?= rupiah($row["harga"]) ?></p>
              <dl>
                <dt>Type</dt>
                <dd><?= e($row["type"]) ?></dd>
                <dt>Ukuran</dt>
                <dd><?= e($row["ukuran"]) ?></dd>
              </dl>
            </div>
          </article>
        <?php } ?>
      </div>
    </section>
    <!-- product end -->
    <!-- gallery begin (gambar product tanpa harga) -->
    <section id="gallery" class="bagian bagian-gallery">
      <div class="container gallery-tata">
        <div>
          <h2 class="mb-4">Gallery</h2>
          <?php if (count($gallery) == 0) { ?>
            <p>Belum ada gambar. Tambahkan lewat halaman admin, menu Gallery.</p>
          <?php } ?>
          <div class="gallery-kecil">
            <?php foreach ($gallery as $i => $gambar) { ?>
              <button type="button" data-bs-target="#carouselGallery" data-bs-slide-to="<?= $i ?>" class="<?= ($i == 0) ? 'active' : '' ?>" <?= ($i == 0) ? 'aria-current="true"' : '' ?> aria-label="Tampilkan gambar <?= $i + 1 ?>">
                <img src="img/<?= e($gambar) ?>" width="120" height="90" loading="lazy" alt="" />
              </button>
            <?php } ?>
          </div>
        </div>
        <?php if (count($gallery) > 0) { ?>
          <div id="carouselGallery" class="carousel slide">
            <div class="carousel-inner">
              <?php foreach ($gallery as $i => $gambar) { ?>
                <div class="carousel-item <?= ($i == 0) ? 'active' : '' ?>">
                  <img src="img/<?= e($gambar) ?>" class="d-block" width="1200" height="900" loading="lazy" alt="Gambar gallery <?= $i + 1 ?>" />
                </div>
              <?php } ?>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselGallery" data-bs-slide="prev">
              <span class="carousel-control-prev-icon" aria-hidden="true"></span>
              <span class="visually-hidden">Gambar sebelumnya</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselGallery" data-bs-slide="next">
              <span class="carousel-control-next-icon" aria-hidden="true"></span>
              <span class="visually-hidden">Gambar berikutnya</span>
            </button>
          </div>
        <?php } ?>
      </div>
    </section>
    <!-- gallery end -->
    <!-- about me begin (anggota kelompok) -->
    <section id="aboutme" class="bagian">
      <div class="container">
        <h2>About Me</h2>
        <p class="mb-5">Kelompok 1, Program Studi Teknik Informatika, <a href="https://dinus.ac.id/">Universitas Dian Nuswantoro</a></p>
        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-4">
          <?php foreach ($anggota as $a) { ?>
            <div class="col">
              <div class="label-baju">
                <img src="img/<?= e($a["foto"]) ?>" width="400" height="400" loading="lazy" alt="Foto <?= e($a["nama"]) ?>" />
                <h3><?= e($a["nama"]) ?></h3>
                <p class="mb-0"><?= e($a["nim"]) ?></p>
              </div>
            </div>
          <?php } ?>
        </div>
      </div>
    </section>
    <!-- about me end -->
  </main>
  <!-- footer begin -->
  <footer class="footer-helai py-4">
    <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
      <span>HELAI, Kelompok 1 &copy; 2026</span>
      <a href="#hero" class="fs-4" aria-label="Kembali ke atas" title="Kembali ke atas"><i class="bi bi-arrow-up" aria-hidden="true"></i></a>
    </div>
  </footer>
  <!-- footer end -->

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
</body>

</html>
