-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Versi server:                 8.0.30 - MySQL Community Server - GPL
-- OS Server:                    Win64
-- HeidiSQL Versi:               11.3.0.6295
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Membuang struktur basisdata untuk db_piscok_lumer
CREATE DATABASE IF NOT EXISTS `db_piscok_lumer` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `db_piscok_lumer`;

-- membuang struktur untuk table db_piscok_lumer.produk
CREATE TABLE IF NOT EXISTS `produk` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama_produk` varchar(100) NOT NULL,
  `kategori` varchar(50) NOT NULL,
  `harga` int NOT NULL,
  `stok` int NOT NULL DEFAULT '0',
  `gambar` varchar(255) DEFAULT NULL,
  `deskripsi` text,
  `label` varchar(30) DEFAULT NULL,
  `alt` varchar(150) DEFAULT NULL,
  `isi` varchar(20) DEFAULT '5 pcs',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Membuang data untuk tabel db_piscok_lumer.produk: ~5 rows (lebih kurang)
/*!40000 ALTER TABLE `produk` DISABLE KEYS */;
INSERT INTO `produk` (`id`, `nama_produk`, `kategori`, `harga`, `stok`, `gambar`, `deskripsi`, `label`, `alt`, `isi`) VALUES
	(1, 'Piscok Coklat Klasik', 'klasik', 10000, 5, 'images/piscok_coklat.jpg', 'Pisang cokelat klasik dengan lapisan cokelat lumer.', 'Terlaris', 'Piscok coklat klasik dengan lapisan cokelat lumer', '5 pcs'),
	(2, 'Piscok Keju', 'gurih', 12000, 2, 'images/piscok_keju.jpg', 'Perpaduan cokelat dan keju yang gurih manis.', 'Favorit', 'Piscok dengan taburan keju parut', '5 pcs'),
	(3, 'Piscok Matcha', 'premium', 15000, 4, 'images/piscok_matcha.jpg', 'Rasa matcha yang creamy dengan manis yang pas.', 'Premium', 'Piscok dengan saus matcha', '5 pcs'),
	(4, 'Piscok Strawberry', 'buah', 14000, 9, 'images/piscok_strawberry.jpg', 'Manis segar strawberry berpadu dengan cokelat lumer.', 'Buah', 'Piscok dengan saus strawberry', '5 pcs'),
	(5, 'Piscok Tiramisu', 'premium', 15000, 0, 'images/piscok_tiramisu.jpg', 'Rasa tiramisu yang creamy dan manis pas.', 'Baru', 'Piscok dengan saus tiramisu', '5 pcs');
/*!40000 ALTER TABLE `produk` ENABLE KEYS */;

/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
