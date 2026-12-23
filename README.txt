WEB TOKO PAKAIAN "HELAI" - KELOMPOK 1
Dibuat dari template pweb_4309
=========================================
1. Copy folder HELAI ke C:\xampp\htdocs\
2. Start Apache & MySQL di XAMPP
3. phpMyAdmin > Import > pilih toko_baju.sql > Go
4. Buka http://localhost/HELAI/
5. Login admin: username admin, password 123

Yang perlu diisi sendiri (index.php):
- $anggota : nama, NIM, dan foto anggota kelompok (foto disimpan di folder img/)
- $jadwal  : jam buka toko

Perubahan dari template:
- article (judul, isi)  -> product (nama, harga, ukuran, deskripsi)
- schedule kuliah       -> jam buka toko
- index1.php            -> index.php
- foto profil & ganti password sudah berfungsi
- ditambah pencarian product (jQuery AJAX)

Gambar maksimal 500KB, format JPG/PNG/GIF.
