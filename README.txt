WEB TOKO PAKAIAN "HELAI" - KELOMPOK 1
Dibuat dari template pweb_4309
=========================================
1. Copy folder HELAI ke C:\xampp\htdocs\
2. Start Apache & MySQL di XAMPP
3. phpMyAdmin > Import > pilih toko_baju.sql > Go
4. Buka http://localhost/HELAI/
5. Login admin: username admin, password 123

Atau pakai Docker (tanpa XAMPP):
1. Copy .env.example menjadi .env, lalu isi password database
2. docker compose up -d --build
3. Buka http://localhost:8000
4. Berhenti: docker compose down
   Ulang database dari toko_baju.sql: docker compose down -v, lalu up lagi

Yang perlu diisi sendiri (index.php):
- $anggota : nama, NIM, dan foto anggota kelompok (foto disimpan di folder img/)

Perubahan dari template:
- article (judul, isi)  -> product (nama, harga, type, ukuran)
- gallery               -> gambar product tanpa harga
- schedule              -> dihapus
- about me              -> anggota kelompok
- index1.php            -> index.php
- tampilan baru (css/style.css, js/main.js), termasuk halaman login
- foto profil & ganti password sudah berfungsi
- ditambah pencarian product (jQuery AJAX)

Tampilan memakai Bootstrap, ikon, dan font dari internet, jadi laptop harus online.
Gambar maksimal 500KB, format JPG/PNG/GIF.
