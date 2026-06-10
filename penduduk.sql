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

CREATE TABLE IF NOT EXISTS `penduduk` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) NOT NULL,
  `jenis_kelamin` enum('laki-laki','perempuan') NOT NULL,
  `status_perkawinan` enum('Belum Menikah','Menikah','Cerai','Janda','Duda','Lainnya') NOT NULL,
  `tempat_lahir` varchar(255) NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `agama` enum('Islam','Kristen','Katolik','Hindu','Buddha','Konghucu','Kepercayaan lain','Lainnya') NOT NULL,
  `pendidikan_terakhir` enum('SD','SMP','SMA/SMK','Diploma','Sarjana (S1)','Magister (S2)','Doktor (S3)') NOT NULL,
  `pekerjaan` varchar(100) NOT NULL,
  `baca_huruf` varchar(50) NOT NULL,
  `kewarganegaraan` varchar(50) NOT NULL,
  `alamat_lengkap` text NOT NULL,
  `kedudukan_keluarga` enum('Kepala Keluarga','Istri','Suami','Anak','Orang Tua','Famili Lain') NOT NULL,
  `nik` varchar(20) NOT NULL,
  `nomor_kk` varchar(20) NOT NULL,
  `keterangan` text,
  `foto` varchar(255) NOT NULL DEFAULT '',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb3;

INSERT INTO `penduduk` (`id`, `nama`, `jenis_kelamin`, `status_perkawinan`, `tempat_lahir`, `tanggal_lahir`, `agama`, `pendidikan_terakhir`, `pekerjaan`, `baca_huruf`, `kewarganegaraan`, `alamat_lengkap`, `kedudukan_keluarga`, `nik`, `nomor_kk`, `keterangan`, `foto`) VALUES
	(2, 'Sasuke Uchiha', 'laki-laki', 'Belum Menikah', 'Konohagakure', '2024-05-30', 'Islam', 'Doktor (S3)', 'Mahasiswa', '', '', 'Konohagakure', 'Anak', '710512210301001', '111111111111111', 'normal', '515171702_wallpaperflare.com_wallpaper (15).jpg'),
	(3, 'Gojo Satoru', '', '', 'vsdv sdv', '2024-06-13', '', '', 'vds', '', '', 'vds', '', 'vdsvs', 'vdsvdsv', 'vdsvds', '1384378488_wallpaperflare.com_wallpaper (19).jpg'),
	(4, 'Yuta Okkotsu', 'laki-laki', 'Belum Menikah', 'Shibuya', '2024-05-27', 'Hindu', 'Magister (S2)', 'witcher', '', '', 'shibuya', 'Anak', '2222222222222222', '2222222222222222', 'anak ', '560395370_Yuta Okkotsu.jpeg');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
