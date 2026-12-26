//tema dipasang sebelum halaman digambar, supaya tidak berkedip
var tema = "light";
try {
  tema = localStorage.getItem("tema") === "dark" ? "dark" : "light";
} catch (e) {}
//halaman login selalu terang karena latarnya gambar banner
if (!document.documentElement.hasAttribute("data-tema-tetap")) {
  document.documentElement.setAttribute("data-bs-theme", tema);
}

document.addEventListener("DOMContentLoaded", function () {
  //tombol ganti tema terang / gelap
  var tombolTema = document.getElementById("tombolTema");
  if (tombolTema) {
    var perbaruiTombol = function () {
      var gelap = tema === "dark";
      tombolTema.innerHTML = '<i class="bi ' + (gelap ? "bi-brightness-high" : "bi-moon-stars-fill") + '" aria-hidden="true"></i>';
      tombolTema.setAttribute("aria-label", gelap ? "Ganti ke tema terang" : "Ganti ke tema gelap");
      tombolTema.title = tombolTema.getAttribute("aria-label");
    };
    perbaruiTombol();
    tombolTema.addEventListener("click", function () {
      tema = tema === "dark" ? "light" : "dark";
      document.documentElement.setAttribute("data-bs-theme", tema);
      try {
        localStorage.setItem("tema", tema);
      } catch (e) {}
      perbaruiTombol();
    });
  }

  //tanggal dan jam di hero
  var tanggal = document.getElementById("tanggal");
  var jam = document.getElementById("jam");
  if (tanggal && jam) {
    var tampilWaktu = function () {
      var waktu = new Date();
      tanggal.textContent = waktu.toLocaleDateString("id-ID", { weekday: "long", day: "numeric", month: "long", year: "numeric" });
      jam.textContent = waktu.toLocaleTimeString("id-ID");
    };
    tampilWaktu();
    setInterval(tampilWaktu, 1000);
  }

  //gambar kecil di samping gallery ikut menandai gambar yang sedang tampil
  var carousel = document.getElementById("carouselGallery");
  if (carousel) {
    carousel.addEventListener("slide.bs.carousel", function (e) {
      document.querySelectorAll(".gallery-kecil button").forEach(function (tombol, i) {
        tombol.classList.toggle("active", i === e.to);
        if (i === e.to) {
          tombol.setAttribute("aria-current", "true");
        } else {
          tombol.removeAttribute("aria-current");
        }
      });
    });
  }

  //di HP, menu ditutup lagi setelah link bagian halaman dipilih
  var menu = document.getElementById("navbarSupportedContent");
  if (menu) {
    menu.addEventListener("click", function (e) {
      if (e.target.closest('a[href^="#"]:not([data-bs-toggle])') && menu.classList.contains("show")) {
        bootstrap.Collapse.getOrCreateInstance(menu).hide();
      }
    });
  }

  //tombol lihat / sembunyikan password di halaman login
  var lihat = document.getElementById("lihatPassword");
  if (lihat) {
    lihat.addEventListener("click", function () {
      var input = document.getElementById("password");
      var tampil = input.type === "password";
      input.type = tampil ? "text" : "password";
      lihat.innerHTML = '<i class="bi ' + (tampil ? "bi-eye-slash" : "bi-eye") + '" aria-hidden="true"></i>';
      lihat.setAttribute("aria-label", tampil ? "Sembunyikan password" : "Lihat password");
    });
  }
});
