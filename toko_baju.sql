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

-- pengganti tabel article: judul -> nama, isi -> deskripsi, ditambah harga dan ukuran
CREATE TABLE `product` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `nama` VARCHAR(100) NOT NULL,
  `harga` INT(11) NOT NULL DEFAULT 0,
  `ukuran` VARCHAR(100) NOT NULL,
  `deskripsi` TEXT NOT NULL,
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

INSERT INTO `product` (`nama`, `harga`, `ukuran`, `deskripsi`, `gambar`, `tanggal`, `username`) VALUES
('Kaos Katun Polos', 89000, 'S, M, L, XL', 'Kaos putih berbahan katun yang adem, cocok untuk dipakai setiap hari.', 'produk-kaos.jpg', '2026-12-20 10:08:00', 'admin'),
('Kemeja Oxford', 189000, 'S, M, L, XL', 'Kemeja lengan panjang biru muda dengan satu saku dada.', 'produk-kemeja.jpg', '2026-12-20 10:07:00', 'admin'),
('Hoodie Fleece', 249000, 'M, L, XL', 'Hoodie hangat berbahan fleece dengan saku depan yang lebar.', 'produk-hoodie.jpg', '2026-12-20 10:06:00', 'admin'),
('Jaket Denim', 329000, 'M, L, XL', 'Jaket denim dengan jahitan kuning dan dua saku dada.', 'produk-jaket.jpg', '2026-12-20 10:05:00', 'admin'),
('Sweater Garis', 219000, 'S, M, L', 'Sweater rajut motif garis hijau dengan kerah bulat.', 'produk-sweater.jpg', '2026-12-20 10:04:00', 'admin'),
('Celana Jeans Lurus', 279000, '28, 30, 32, 34', 'Celana jeans biru tua dengan potongan lurus.', 'produk-jeans.jpg', '2026-12-20 10:03:00', 'admin'),
('Rok Plisket', 159000, 'S, M, L', 'Rok lipit warna marun yang ringan dan jatuh.', 'produk-rok.jpg', '2026-12-20 10:02:00', 'admin'),
('Dress Polkadot', 239000, 'S, M, L', 'Dress merah motif polkadot tanpa lengan.', 'produk-dress.jpg', '2026-12-20 10:01:00', 'admin');

INSERT INTO `gallery` (`gambar`, `tanggal`, `username`) VALUES
('galeri-1.jpg', '2026-12-20 09:06:00', 'admin'),
('galeri-2.jpg', '2026-12-20 09:05:00', 'admin'),
('galeri-3.jpg', '2026-12-20 09:04:00', 'admin'),
('galeri-4.jpg', '2026-12-20 09:03:00', 'admin'),
('galeri-5.jpg', '2026-12-20 09:02:00', 'admin'),
('galeri-6.jpg', '2026-12-20 09:01:00', 'admin');
