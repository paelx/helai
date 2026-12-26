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
('Kaos Summer Space', 89000, 'Lengan pendek, warna hitam', 'S, M, L, XL', 'produk-space.jpg', '2026-12-26 10:08:00', 'admin'),
('Kaos Naga', 89000, 'Lengan pendek, warna hijau army', 'S, M, L, XL', 'produk-naga.jpg', '2026-12-26 10:07:00', 'admin'),
('Kaos California Summer', 89000, 'Lengan pendek, warna navy', 'S, M, L, XL', 'produk-california.jpg', '2026-12-26 10:06:00', 'admin'),
('Kaos Fresh Noodles', 89000, 'Lengan pendek, warna hitam', 'S, M, L, XL', 'produk-mie.jpg', '2026-12-26 10:05:00', 'admin'),
('Kaos Naga Kembar', 89000, 'Lengan pendek, warna hitam', 'S, M, L, XL', 'produk-duel.jpg', '2026-12-26 10:04:00', 'admin'),
('Kaos Bambu Japan', 89000, 'Lengan pendek, warna hitam', 'S, M, L, XL', 'produk-bambu.jpg', '2026-12-26 10:03:00', 'admin'),
('Kaos Greater Than Ever', 89000, 'Lengan pendek, warna hitam', 'S, M, L, XL', 'produk-greater.jpg', '2026-12-26 10:02:00', 'admin'),
('Kaos Harimau Naga', 89000, 'Lengan pendek, warna hitam', 'S, M, L, XL', 'produk-harimau.jpg', '2026-12-26 10:01:00', 'admin');

INSERT INTO `gallery` (`gambar`, `tanggal`, `username`) VALUES
('galeri-1.jpg', '2026-12-26 09:03:00', 'admin'),
('galeri-2.jpg', '2026-12-26 09:02:00', 'admin'),
('galeri-3.jpg', '2026-12-26 09:01:00', 'admin');
