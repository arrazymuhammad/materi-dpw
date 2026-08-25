-- Kedai Kopi Nusantara — Cadangan Database
-- Minggu 12: Mengenal Database & phpMyAdmin: Merancang Tabel Produk
-- Diekspor dari phpMyAdmin (Laragon, MySQL) — Bagian 9
--
-- Cara pakai: buat database kosong bernama `kedai_kopi_nusantara` lewat
-- phpMyAdmin (Bagian 3), lalu Import file ini (tab Import) untuk membangun
-- ulang struktur tabel dan mengisi kembali 5 baris data contoh.

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- --------------------------------------------------------

--
-- Struktur tabel `produk`
--

DROP TABLE IF EXISTS `produk`;
CREATE TABLE `produk` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `nama` VARCHAR(100) NOT NULL,
  `kategori` VARCHAR(50) NOT NULL,
  `harga` INT NOT NULL,
  `stok` INT NOT NULL DEFAULT 0,
  `deskripsi` TEXT NOT NULL,
  `gambar` VARCHAR(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Data untuk tabel `produk`
-- (identik dengan includes/data-produk.php Minggu 11 — sengaja disamakan
-- supaya migrasi ke PDO di Minggu 13 tidak mengubah tampilan katalog)
--

INSERT INTO `produk` (`id`, `nama`, `kategori`, `harga`, `stok`, `deskripsi`, `gambar`) VALUES
(1, 'Kopi Susu Gula Aren', 'Kopi Susu', 18000, 12, 'Espresso, susu segar, gula aren asli.', 'assets/img/kopi-susu-gula-aren.svg'),
(2, 'Es Kopi Kenangan', 'Kopi Susu', 20000, 3, 'Signature blend dengan es batu.', 'assets/img/es-kopi-kenangan.svg'),
(3, 'Americano', 'Kopi Hitam', 15000, 0, 'Espresso murni dengan air panas.', 'assets/img/americano.svg'),
(4, 'Matcha Latte', 'Non-Kopi', 22000, 8, 'Bubuk matcha premium dengan susu.', 'assets/img/matcha-latte.svg'),
(5, 'Roti Bakar Coklat', 'Snack', 12000, 15, 'Roti bakar isi coklat leleh.', 'assets/img/roti-bakar-coklat.svg');

SET FOREIGN_KEY_CHECKS = 1;
