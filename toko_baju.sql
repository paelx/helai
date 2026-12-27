-- Database Toko Pakaian "HELAI" (Kelompok 1)
-- Import lewat phpMyAdmin: tab Import > pilih file ini > Go
-- Perhatian: tabel lama di database toko_baju akan diganti

CREATE DATABASE IF NOT EXISTS `toko_baju` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `toko_baju`;

DROP TABLE IF EXISTS `product`;
DROP TABLE IF EXISTS `gallery`;
DROP TABLE IF EXISTS `user`;

CREATE TABLE `user` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(50) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `foto` VARCHAR(255) NOT NULL DEFAULT '',
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
);

-- pengganti tabel article: judul -> nama, isi -> type, ditambah harga dan ukuran
CREATE TABLE `product` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `nama` VARCHAR(100) NOT NULL,
  `harga` INT(11) NOT NULL DEFAULT 0,
  `type` VARCHAR(100) NOT NULL,
  `ukuran` VARCHAR(100) NOT NULL,
  `gambar` TEXT NOT NULL,
  `tanggal` DATETIME NOT NULL,
  `username` VARCHAR(50) NOT NULL,
  PRIMARY KEY (`id`)
);

CREATE TABLE `gallery` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `gambar` TEXT NOT NULL,
  `tanggal` DATETIME NOT NULL,
  `username` VARCHAR(50) NOT NULL,
  PRIMARY KEY (`id`)
);

-- akun login: username admin, password 123 (disimpan dalam bentuk hash)
INSERT INTO `user` (`username`, `password`, `foto`) VALUES ('admin', '$2y$10$qqNVlw9GtBIY59yOR0.Avupm/1uyDCUIffQihTSUwz93ie29x3AZa', '');

INSERT INTO `product` (`nama`, `harga`, `type`, `ukuran`, `gambar`, `tanggal`, `username`) VALUES
('Jaket Okinawa Beach', 329000, 'Jaket coach, warna hitam', 'S, M, L, XL', 'produk-jaket-okinawa.jpg', '2026-12-27 10:08:00', 'admin'),
('Kaos Golden Ratio', 89000, 'Lengan pendek, warna oranye', 'S, M, L, XL', 'produk-kaos-golden.jpg', '2026-12-27 10:07:00', 'admin'),
('Polo Waffle Zip', 129000, 'Kain waffle, kerah ritsleting', 'S, M, L, XL', 'produk-polo-waffle.jpg', '2026-12-27 10:06:00', 'admin'),
('Kaos Lifework 29', 89000, 'Lengan pendek, warna abu-abu', 'S, M, L, XL', 'produk-kaos-lifework.jpg', '2026-12-27 10:05:00', 'admin'),
('Jaket Naga Phoenix', 329000, 'Jaket berkerah, warna hitam', 'S, M, L, XL', 'produk-jaket-naga.jpg', '2026-12-27 10:04:00', 'admin'),
('Polo Hijau Army', 129000, 'Lengan pendek, dua kancing', 'S, M, L, XL', 'produk-polo-army.jpg', '2026-12-27 10:03:00', 'admin'),
('Kaos TeaLinux', 89000, 'Lengan pendek, warna hitam', 'S, M, L, XL', 'produk-kaos-tealinux.jpg', '2026-12-27 10:02:00', 'admin'),
('Kemeja Denim Hitam', 189000, 'Lengan panjang, satu saku dada', 'S, M, L, XL', 'produk-kemeja-denim.jpg', '2026-12-27 10:01:00', 'admin');

INSERT INTO `gallery` (`gambar`, `tanggal`, `username`) VALUES
('galeri-1.jpg', '2026-12-27 09:04:00', 'admin'),
('galeri-2.jpg', '2026-12-27 09:03:00', 'admin'),
('galeri-3.jpg', '2026-12-27 09:02:00', 'admin'),
('galeri-4.jpg', '2026-12-27 09:01:00', 'admin');
