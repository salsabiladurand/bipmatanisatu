/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

CREATE DATABASE IF NOT EXISTS `sequential_search` /*!40100 DEFAULT CHARACTER SET armscii8 COLLATE armscii8_bin */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `sequential_search`;

CREATE TABLE IF NOT EXISTS `mutasi` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama_lengkap` varchar(255) COLLATE armscii8_bin NOT NULL,
  `tempat_lahir` varchar(255) COLLATE armscii8_bin NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `jenis_kelamin` enum('Laki-Laki','Perempuan') COLLATE armscii8_bin NOT NULL,
  `kewarganegaraan` varchar(100) COLLATE armscii8_bin NOT NULL,
  `penambahan_datang_dari` varchar(255) COLLATE armscii8_bin DEFAULT NULL,
  `penambahan_tanggal` date DEFAULT NULL,
  `pengurangan_pindah_ke` varchar(255) COLLATE armscii8_bin DEFAULT NULL,
  `pengurangan_tanggal_pindah` date DEFAULT NULL,
  `pengurangan_meninggal_tanggal` date DEFAULT NULL,
  `keterangan` text COLLATE armscii8_bin,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=armscii8 COLLATE=armscii8_bin;

INSERT INTO `mutasi` (`id`, `nama_lengkap`, `tempat_lahir`, `tanggal_lahir`, `jenis_kelamin`, `kewarganegaraan`, `penambahan_datang_dari`, `penambahan_tanggal`, `pengurangan_pindah_ke`, `pengurangan_tanggal_pindah`, `pengurangan_meninggal_tanggal`, `keterangan`) VALUES
	(1, 'Ahmad Fauzi', 'Jakarta', '1990-01-15', 'Laki-Laki', 'Indonesia', 'Surabaya', '2023-03-01', NULL, NULL, NULL, 'Datang karena pekerjaan'),
	(2, 'Siti Aisyah', 'Bandung', '1995-06-20', 'Perempuan', 'Indonesia', NULL, NULL, 'Bekasi', '2023-05-15', NULL, 'Pindah mengikuti keluarga'),
	(3, 'Rahmat Hidayat', 'Semarang', '1988-10-10', 'Laki-Laki', 'Indonesia', NULL, NULL, NULL, NULL, '2023-04-10', 'Meninggal karena sakit'),
	(4, 'Nurul Huda', 'Yogyakarta', '1992-09-25', 'Perempuan', 'Indonesia', 'Malang', '2023-01-05', NULL, NULL, NULL, 'Datang untuk studi'),
	(5, 'Budi Santoso', 'Medan', '1985-12-12', 'Laki-Laki', 'Indonesia', NULL, NULL, 'Padang', '2023-02-18', NULL, 'Pindah tugas'),
	(6, 'Lisa Marlina', 'Surabaya', '1998-03-03', 'Perempuan', 'Indonesia', 'Makassar', '2023-07-20', NULL, NULL, NULL, 'Datang untuk menikah'),
	(7, 'Dedi Pratama', 'Makassar', '1987-08-15', 'Laki-Laki', 'Indonesia', NULL, NULL, 'Pontianak', '2023-09-12', NULL, 'Pindah karena pekerjaan'),
	(8, 'Fitri Lestari', 'Malang', '1996-11-05', 'Perempuan', 'Indonesia', NULL, NULL, NULL, NULL, '2023-06-25', 'Meninggal mendadak'),
	(9, 'Hendra Saputra', 'Bogor', '1991-02-17', 'Laki-Laki', 'Indonesia', 'Denpasar', '2023-08-30', NULL, NULL, NULL, 'Datang karena pindah rumah'),
	(10, 'Ayu Permata', 'Denpasar', '2000-04-14', 'Perempuan', 'Indonesia', NULL, NULL, 'Yogyakarta', '2023-12-01', NULL, 'Pindah untuk bekerja'),
	(11, 'Eko Wijaya', 'Banjarmasin', '1989-07-21', 'Laki-Laki', 'Indonesia', 'Palu', '2023-06-01', NULL, NULL, NULL, 'Datang karena pindah keluarga'),
	(12, 'Nina Kartika', 'Palembang', '1994-05-25', 'Perempuan', 'Indonesia', NULL, NULL, 'Bandung', '2023-03-28', NULL, 'Pindah untuk studi'),
	(13, 'Yusuf Maulana', 'Batam', '1983-09-10', 'Laki-Laki', 'Indonesia', NULL, NULL, NULL, NULL, '2023-02-19', 'Meninggal di usia tua'),
	(14, 'Rina Suryani', 'Pontianak', '1997-12-18', 'Perempuan', 'Indonesia', 'Samarinda', '2023-11-22', NULL, NULL, NULL, 'Datang untuk menikah'),
	(15, 'Andi Putra', 'Manado', '1990-11-11', 'Laki-Laki', 'Indonesia', NULL, NULL, 'Ternate', '2023-10-10', NULL, 'Pindah untuk tugas'),
	(16, 'Maria Ulfa', 'Kupang', '1992-03-30', 'Perempuan', 'Indonesia', 'Ambon', '2023-05-01', NULL, NULL, NULL, 'Datang karena studi'),
	(17, 'Haris Firmansyah', 'Cirebon', '1986-06-16', 'Laki-Laki', 'Indonesia', NULL, NULL, 'Malang', '2023-07-25', NULL, 'Pindah karena keluarga'),
	(18, 'Dewi Cahyani', 'Pekanbaru', '1995-10-10', 'Perempuan', 'Indonesia', 'Banda Aceh', '2023-04-20', NULL, NULL, NULL, 'Datang untuk pekerjaan'),
	(19, 'Faisal Akbar', 'Padang', '1988-01-08', 'Laki-Laki', 'Indonesia', NULL, NULL, NULL, NULL, '2023-09-30', 'Meninggal akibat kecelakaan'),
	(20, 'Ratna Sari', 'Medan', '1993-07-27', 'Perempuan', 'Indonesia', NULL, NULL, 'Palembang', '2023-02-15', NULL, 'Pindah mengikuti pasangan'),
	(21, 'Ahmad Rasyid', 'Makassar', '1984-04-15', 'Laki-Laki', 'Indonesia', 'Manokwari', '2023-06-10', NULL, NULL, NULL, 'Datang untuk studi'),
	(22, 'Yuni Rahmawati', 'Solo', '1999-12-05', 'Perempuan', 'Indonesia', NULL, NULL, NULL, NULL, '2023-08-01', 'Meninggal karena sakit mendadak'),
	(23, 'Taufik Hidayat', 'Malang', '1991-09-02', 'Laki-Laki', 'Indonesia', NULL, NULL, 'Surabaya', '2023-11-15', NULL, 'Pindah untuk usaha'),
	(24, 'Sinta Ayu', 'Ambon', '1997-01-20', 'Perempuan', 'Indonesia', 'Kendari', '2023-10-05', NULL, NULL, NULL, 'Datang karena pekerjaan'),
	(25, 'Andika Pratama', 'Jambi', '1993-02-25', 'Laki-Laki', 'Indonesia', NULL, NULL, 'Pontianak', '2023-05-22', NULL, 'Pindah karena mutasi kerja');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
