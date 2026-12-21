-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               8.0.46 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.1.0.6537
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Dumping database structure for rams_4_c_sgr
CREATE DATABASE IF NOT EXISTS `rams_4_c_sgr` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `rams_4_c_sgr`;

-- Dumping structure for table rams_4_c_sgr.pengajuan
CREATE TABLE IF NOT EXISTS `pengajuan` (
  `id_pengajuan` int NOT NULL AUTO_INCREMENT,
  `id_pengguna` int NOT NULL,
  `kategori` varchar(50) NOT NULL,
  `subkategori` varchar(50) NOT NULL,
  `judul` varchar(150) NOT NULL,
  `nama_kegiatan` varchar(150) NOT NULL,
  `penyelenggara` varchar(150) NOT NULL,
  `tanggal_kegiatan` date NOT NULL,
  `lokasi` varchar(150) NOT NULL,
  `tingkat_kegiatan` varchar(50) NOT NULL,
  `capaian` varchar(100) NOT NULL,
  `deskripsi` text NOT NULL,
  `tautan_bukti` varchar(255) NOT NULL,
  `status` enum('terkirim','tolak','terbit') NOT NULL DEFAULT 'terkirim',
  `dibuat_pada` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `diubah_pada` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_pengajuan`),
  KEY `id_pengguna` (`id_pengguna`),
  CONSTRAINT `pengajuan_ibfk_1` FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id_pengguna`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table rams_4_c_sgr.pengajuan: ~2 rows (approximately)
INSERT INTO `pengajuan` (`id_pengajuan`, `id_pengguna`, `kategori`, `subkategori`, `judul`, `nama_kegiatan`, `penyelenggara`, `tanggal_kegiatan`, `lokasi`, `tingkat_kegiatan`, `capaian`, `deskripsi`, `tautan_bukti`, `status`, `dibuat_pada`, `diubah_pada`) VALUES
	(1, 2, 'Akademik', 'Kompetisi', 'Juara 1 Lomba Matematika Tingkat Internasional', 'Math Olympic', 'Harvard University (AS)', '2026-12-15', 'United State', 'Internasional', 'Juara 1', 'Saya berhasil memenangkan lomba olimpiade matematika tingkat internasional yang diselenggarakan oleh Harvard University (AS) dan meraih peringkat utama 1', 'https://drive.google.com', 'terbit', '2026-12-20 09:13:15', '2026-12-20 09:35:57'),
	(2, 3, 'Non-Akademik', 'Lainnya', 'Juara 1 Tari Tradisional', 'Lomba Seni dan Budaya', 'Universitas Indonesia', '2026-12-01', 'Depok, Indonesia', 'Nasional', 'Juara 1', 'Saya berhasil meraih juara umum 1 dalam perlombaan tari tingkat nasional yang diselenggarakan oleh Universitas Indonesia di Depok', 'https://drive.google.com', 'terbit', '2026-12-20 09:17:46', '2026-12-20 09:33:13');

-- Dumping structure for table rams_4_c_sgr.pengguna
CREATE TABLE IF NOT EXISTS `pengguna` (
  `id_pengguna` int NOT NULL AUTO_INCREMENT,
  `nama_lengkap` varchar(100) NOT NULL,
  `nomor_identitas` varchar(50) DEFAULT NULL,
  `surel` varchar(100) NOT NULL,
  `kata_sandi` varchar(255) NOT NULL,
  `peran` enum('mahasiswa','media') NOT NULL DEFAULT 'mahasiswa',
  `dibuat_pada` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_pengguna`),
  UNIQUE KEY `surel` (`surel`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table rams_4_c_sgr.pengguna: ~2 rows (approximately)
INSERT INTO `pengguna` (`id_pengguna`, `nama_lengkap`, `nomor_identitas`, `surel`, `kata_sandi`, `peran`, `dibuat_pada`) VALUES
	(1, 'Tim Media RAMS', 'MEDIA001', 'media@rams.ac.id', '$2y$10$1m8xA4nuQ84V1ijw5ahzFOetQbpZurKwjvA4TFz7d7POASQ/wXYOK', 'media', '2026-12-18 10:28:12'),
	(2, 'Pariyastini', '12345', 'ayuni07@gmail.com', '$2y$10$X7yml2JY1r5Ve40vzk3WgehV452l01spx8yueWVPhH1ZLPupkOlJi', 'mahasiswa', '2026-12-20 01:34:27'),
	(3, 'Oktavio', '2512345', 'vio@gmail.com', '$2y$10$w16iMQg/SQknU2PexLRVweTsS2U3/L94abpw5Cn8HdkBqYIGpB2ee', 'mahasiswa', '2026-12-20 08:10:29');

-- Dumping structure for table rams_4_c_sgr.publikasi
CREATE TABLE IF NOT EXISTS `publikasi` (
  `id_publikasi` int NOT NULL AUTO_INCREMENT,
  `id_pengajuan` int NOT NULL,
  `id_penerbit` int NOT NULL,
  `media_publikasi` varchar(100) NOT NULL,
  `tautan_publikasi` varchar(255) NOT NULL,
  `diterbitkan_pada` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_publikasi`),
  KEY `id_pengajuan` (`id_pengajuan`),
  KEY `id_penerbit` (`id_penerbit`),
  CONSTRAINT `publikasi_ibfk_1` FOREIGN KEY (`id_pengajuan`) REFERENCES `pengajuan` (`id_pengajuan`) ON DELETE CASCADE,
  CONSTRAINT `publikasi_ibfk_2` FOREIGN KEY (`id_penerbit`) REFERENCES `pengguna` (`id_pengguna`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table rams_4_c_sgr.publikasi: ~2 rows (approximately)
INSERT INTO `publikasi` (`id_publikasi`, `id_pengajuan`, `id_penerbit`, `media_publikasi`, `tautan_publikasi`, `diterbitkan_pada`) VALUES
	(1, 2, 1, 'facebook', 'https://facebook.com', '2026-12-20 09:33:13'),
	(2, 1, 1, 'instagram', 'https://instagram.com', '2026-12-20 09:35:57');

-- Dumping structure for table rams_4_c_sgr.riwayat_verifikasi
CREATE TABLE IF NOT EXISTS `riwayat_verifikasi` (
  `id_verifikasi` int NOT NULL AUTO_INCREMENT,
  `id_pengajuan` int NOT NULL,
  `id_pemeriksa` int NOT NULL,
  `keputusan` enum('tolak','terbit') NOT NULL,
  `catatan` text,
  `diperiksa_pada` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_verifikasi`),
  KEY `id_pengajuan` (`id_pengajuan`),
  KEY `id_pemeriksa` (`id_pemeriksa`),
  CONSTRAINT `riwayat_verifikasi_ibfk_1` FOREIGN KEY (`id_pengajuan`) REFERENCES `pengajuan` (`id_pengajuan`) ON DELETE CASCADE,
  CONSTRAINT `riwayat_verifikasi_ibfk_2` FOREIGN KEY (`id_pemeriksa`) REFERENCES `pengguna` (`id_pengguna`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table rams_4_c_sgr.riwayat_verifikasi: ~2 rows (approximately)
INSERT INTO `riwayat_verifikasi` (`id_verifikasi`, `id_pengajuan`, `id_pemeriksa`, `keputusan`, `catatan`, `diperiksa_pada`) VALUES
	(1, 2, 1, 'terbit', 'Publikasi dicatat melalui facebook', '2026-12-20 09:33:13'),
	(2, 1, 1, 'tolak', 'Bukti kurang jelas, buram.', '2026-12-20 09:34:49'),
	(3, 1, 1, 'terbit', 'Publikasi dicatat melalui instagram', '2026-12-20 09:35:57');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
