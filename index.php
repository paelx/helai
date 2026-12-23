<?php
include "koneksi.php";
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>HELAI | Toko Pakaian</title>
  <link rel="icon" href="img/logo.png" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous" />
</head>

<body>
  <!-- nav begin -->
  <nav class="navbar navbar-expand-sm bg-body-tertiary sticky-top">
    <div class="container">
      <a class="navbar-brand" href="#">HELAI</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav ms-auto mb-2 mb-lg-0 text-dark">
          <li class="nav-item">
            <a class="nav-link" href="#">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#product">Product</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#gallery">Gallery</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#schedule">Jam Buka</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#aboutme">About Me</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="login.php" >Login</a>
          </li>
          <button type="button" class="btn btn-dark theme" id="dark" title="dark">
            <i class="bi bi-moon-stars-fill"></i>
          </button>
          <button type="button" class="btn btn-primary theme" id="light" title="light">
            <i class="bi bi-brightness-high"></i>
          </button>
        </ul>
      </div>
    </div>
  </nav>
  <!-- nav end -->
  <!-- hero begin -->
  <section id="hero" class="text-center p-5 bg-primary-subtle text-sm-start">
    <div class="container">
      <div class="d-sm-flex flex-sm-row-reverse align-items-center">
        <img src="img/banner.jpg" class="img-fluid rounded" width="400" alt="Koleksi pakaian HELAI" />
        <div>
          <h1 class="fw-bold display-4">
            Baju Enak Dipakai dari Senin sampai Minggu
          </h1>
          <h4 class="lead display-6">
            Kaos, kemeja, denim, rok, dan dress untuk kuliah, kerja, dan jalan santai
          </h4>
          <h6>
            <span id="tanggal"></span>
            <span id="jam"></span>
          </h6>
        </div>
      </div>
    </div>
  </section>
  <!-- hero end -->
  <!-- product begin -->
  <section id="product" class="text-center p-5">
    <div class="container">
      <h1 class="fw-bold display-4 pb-3">Product</h1>
      <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4 justify-content-center">
        <?php
        $sql = "SELECT * FROM product ORDER BY tanggal DESC";
        $hasil = $conn->query($sql);

        while ($row = $hasil->fetch_assoc()) {
        ?>
          <div class="col">
            <div class="card h-100">
              <?php if ($row["gambar"] != '' && file_exists('img/' . $row["gambar"])) { ?>
                <img src="img/<?= e($row["gambar"]) ?>" class="card-img-top" alt="<?= e($row["nama"]) ?>" />
              <?php } ?>
              <div class="card-body">
                <h5 class="card-title"><?= e($row["nama"]) ?></h5>
                <p class="card-text"><?= nl2br(e($row["deskripsi"])) ?></p>
                <?php foreach (explode(",", $row["ukuran"]) as $ukuran) { ?>
                  <span class="badge text-bg-light border"><?= e(trim($ukuran)) ?></span>
                <?php } ?>
              </div>
              <div class="card-footer">
                <strong><?= rupiah($row["harga"]) ?></strong>
              </div>
            </div>
          </div>
        <?php
        }
        ?>
      </div>
    </div>
  </section>
  <!-- product end -->
  <!-- gallery begin -->
  <section id="gallery" class="text-center p-5 bg-primary-subtle">
    <div class="container">
      <h1 class="fw-bold display-4 pb-3">Gallery</h1>
      <div id="carouselExample" class="carousel slide">
        <div class="carousel-inner">
          <?php
          $sql2 = "SELECT * FROM gallery ORDER BY tanggal DESC";
          $hasil2 = $conn->query($sql2);

          $no2 = 1;
          while ($row2 = $hasil2->fetch_assoc()) {
          ?>
            <div class="carousel-item <?= ($no2 == 1) ? 'active' : '' ?>">
              <img src="img/<?= e($row2['gambar']) ?>" class="d-block w-100" alt="Gallery <?= $no2 ?>" />
            </div>
          <?php
            $no2++;
          }
          ?>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
          <span class="carousel-control-prev-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
          <span class="carousel-control-next-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Next</span>
        </button>
      </div>
    </div>
  </section>
  <!-- gallery end -->
  <!-- schedule begin -->
  <section id="schedule" class="text-center p-5">
    <div class="container">
      <h1 class="fw-bold display-4 pb-3">Jam Buka</h1>
      <div class="row row-cols-1 row-cols-md-4 g-4 justify-content-center">
        <?php
        //jadwal toko, ubah sesuai kebutuhan
        $jadwal = [
          "SENIN" => ["Toko buka<br />09.00-20.00"],
          "SELASA" => ["Toko buka<br />09.00-20.00", "Pengiriman pesanan<br />15.00"],
          "RABU" => ["Toko buka<br />09.00-20.00"],
          "KAMIS" => ["Toko buka<br />09.00-20.00", "Pengiriman pesanan<br />15.00"],
          "JUMAT" => ["Toko buka<br />13.00-20.00"],
          "SABTU" => ["Toko buka<br />09.00-21.00", "Pengiriman pesanan<br />12.00"],
          "MINGGU" => ["Tutup"],
        ];
        foreach ($jadwal as $hari => $daftar) {
        ?>
          <div class="col">
            <div class="card h-100">
              <div class="card-header bg-primary text-white"><?= $hari ?></div>
              <ul class="list-group list-group-flush">
                <?php foreach ($daftar as $isi) { ?>
                  <li class="list-group-item"><?= $isi ?></li>
                <?php } ?>
              </ul>
            </div>
          </div>
        <?php } ?>
      </div>
    </div>
  </section>
  <!-- schedule end -->
  <!-- about me begin -->
  <section id="aboutme" class="text-center p-5 bg-primary-subtle">
    <div class="container">
      <h1 class="fw-bold display-4 pb-3">About Me</h1>
      <div class="row row-cols-1 row-cols-md-3 g-4 justify-content-center">
        <?php
        //GANTI dengan data anggota kelompok 1, foto disimpan di folder img/
        $anggota = [
          ["nama" => "Nama Anggota 1", "nim" => "A11.2025.xxxxx", "foto" => "profile.jpg"],
          ["nama" => "Nama Anggota 2", "nim" => "A11.2025.xxxxx", "foto" => "profile.jpg"],
          ["nama" => "Nama Anggota 3", "nim" => "A11.2025.xxxxx", "foto" => "profile.jpg"],
        ];
        foreach ($anggota as $a) {
        ?>
          <div class="col">
            <img src="img/<?= e($a["foto"]) ?>" class="rounded-circle border shadow mb-3" width="180" height="180" style="object-fit: cover;" alt="<?= e($a["nama"]) ?>" />
            <h3 class="lead"><?= e($a["nim"]) ?></h3>
            <h4 class="fw-bold"><?= e($a["nama"]) ?></h4>
          </div>
        <?php } ?>
      </div>
      <div class="pt-4">
        Program Studi Teknik Informatika<br />
        <a href="https://dinus.ac.id/" class="fw-bold text-decoration-none">Universitas Dian Nuswantoro</a>
      </div>
    </div>
  </section>
  <!-- about me end -->
  <!-- footer begin -->
  <footer id="footer" class="text-center p-5">
    <div>
      <a href="https://www.instagram.com/"><i class="bi bi-instagram h2 p-2"></i></a>
      <a href="https://twitter.com/"><i class="bi bi-twitter h2 p-2"></i></a>
    </div>
    <div>HELAI, Kelompok 1 &copy; 2026</div>
  </footer>
  <!-- footer end -->

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
  <script type="text/javascript">
    window.setTimeout("tampilWaktu()", 1000);

    function tampilWaktu() {
      var waktu = new Date();
      var bulan = waktu.getMonth() + 1;

      setTimeout("tampilWaktu()", 1000);
      document.getElementById("tanggal").innerHTML =
        waktu.getDate() + "/" + bulan + "/" + waktu.getFullYear();
      document.getElementById("jam").innerHTML =
        waktu.getHours() +
        ":" +
        waktu.getMinutes() +
        ":" +
        waktu.getSeconds();
    }
  </script>
  <script type="text/javascript">
    document.getElementById("dark").onclick = function() {
      document.body.style.backgroundColor = "black";

      document
        .getElementById("hero")
        .classList.remove("bg-primary-subtle", "text-black");
      document
        .getElementById("hero")
        .classList.add("bg-secondary", "text-white");

      document
        .getElementById("gallery")
        .classList.remove("bg-primary-subtle", "text-black");
      document
        .getElementById("gallery")
        .classList.add("bg-secondary", "text-white");

      document
        .getElementById("aboutme")
        .classList.remove("bg-primary-subtle", "text-black");
      document
        .getElementById("aboutme")
        .classList.add("bg-secondary", "text-white");

      document.getElementById("footer").classList.remove("text-black");
      document.getElementById("footer").classList.add("text-white");

      document.getElementById("product").classList.remove("text-black");
      document.getElementById("product").classList.add("text-white");

      document.getElementById("schedule").classList.remove("text-black");
      document.getElementById("schedule").classList.add("text-white");

      const collection = document.getElementsByClassName("card");
      for (let i = 0; i < collection.length; i++) {
        collection[i].classList.add("bg-secondary", "text-white");
      }

      const collection2 = document.getElementsByClassName("list-group-item");
      for (let i = 0; i < collection2.length; i++) {
        collection2[i].classList.add("bg-secondary", "text-white");
      }
    };

    document.getElementById("light").onclick = function() {
      document.body.style.backgroundColor = "white";

      document
        .getElementById("hero")
        .classList.remove("bg-secondary", "text-white");
      document
        .getElementById("hero")
        .classList.add("bg-primary-subtle", "text-black");

      document
        .getElementById("gallery")
        .classList.remove("bg-secondary", "text-white");
      document
        .getElementById("gallery")
        .classList.add("bg-primary-subtle", "text-black");

      document
        .getElementById("aboutme")
        .classList.remove("bg-secondary", "text-white");
      document
        .getElementById("aboutme")
        .classList.add("bg-primary-subtle", "text-black");

      document.getElementById("footer").classList.remove("text-white");
      document.getElementById("footer").classList.add("text-black");

      document.getElementById("product").classList.remove("text-white");
      document.getElementById("product").classList.add("text-black");

      document.getElementById("schedule").classList.remove("text-white");
      document.getElementById("schedule").classList.add("text-black");

      const collection = document.getElementsByClassName("card");
      for (let i = 0; i < collection.length; i++) {
        collection[i].classList.remove("bg-secondary", "text-white");
      }

      const collection2 = document.getElementsByClassName("list-group-item");
      for (let i = 0; i < collection2.length; i++) {
        collection2[i].classList.remove("bg-secondary", "text-white");
      }
    };
  </script>
</body>

</html>