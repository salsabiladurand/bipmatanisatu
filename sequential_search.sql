-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 10, 2025 at 03:24 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sequential_search`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `admin_id` int(11) NOT NULL,
  `admin_nama` varchar(255) NOT NULL,
  `admin_username` varchar(255) NOT NULL,
  `admin_password` varchar(255) NOT NULL,
  `admin_foto` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`admin_id`, `admin_nama`, `admin_username`, `admin_password`, `admin_foto`) VALUES
(1, 'Administrator', 'admin', '$2y$10$PvnP8jQa6TAjX3SV2byPTeLqpf9ZTniO8qX75LV3T44MEXYmsVLc.', '1471275613_Screen Shot 2019-10-11 at 16.26.42.png');

-- --------------------------------------------------------

--
-- Table structure for table `arsip`
--

CREATE TABLE `arsip` (
  `arsip_id` int(11) NOT NULL,
  `arsip_waktu_upload` datetime NOT NULL,
  `arsip_petugas` int(11) NOT NULL,
  `arsip_kode` varchar(255) NOT NULL,
  `arsip_nama` varchar(255) NOT NULL,
  `arsip_jenis` varchar(255) NOT NULL,
  `arsip_kategori` int(11) NOT NULL,
  `arsip_keterangan` text NOT NULL,
  `arsip_file` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `arsip`
--

INSERT INTO `arsip` (`arsip_id`, `arsip_waktu_upload`, `arsip_petugas`, `arsip_kode`, `arsip_nama`, `arsip_jenis`, `arsip_kategori`, `arsip_keterangan`, `arsip_file`) VALUES
(25, '2023-12-03 20:01:34', 4, '322eees', 'test', 'pdf', 11, 'kkkk', '289851481_2.7.1.b SK indikator kinerja.pdf'),
(26, '2024-05-25 09:25:48', 5, '1057/BM-XII-2023', 'ANALISA PENCAPAIAN INDIKATOR', 'pdf', 4, 'ini adalah arsip aktif', '843942882_Keamanan Sistem Jaringan Komputer (Agus Wibowo).pdf');

-- --------------------------------------------------------

--
-- Table structure for table `arsip_keluar`
--

CREATE TABLE `arsip_keluar` (
  `arsip_keluar_id` int(11) NOT NULL,
  `arsip_waktu_upload` datetime NOT NULL,
  `arsip_petugas` int(11) NOT NULL,
  `arsip_kode` varchar(255) NOT NULL,
  `arsip_nama` varchar(255) NOT NULL,
  `arsip_jenis` varchar(255) NOT NULL,
  `arsip_kategori` int(11) NOT NULL,
  `arsip_keterangan` text NOT NULL,
  `arsip_file` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `arsip_keluar`
--

INSERT INTO `arsip_keluar` (`arsip_keluar_id`, `arsip_waktu_upload`, `arsip_petugas`, `arsip_kode`, `arsip_nama`, `arsip_jenis`, `arsip_kategori`, `arsip_keterangan`, `arsip_file`) VALUES
(10, '2023-12-03 20:02:08', 4, '898ccc', 'test keluar', 'pdf', 11, 'okoko', '292569455_2.7.1.a hasil analisis penetapan UKM pengembangan.pdf'),
(11, '2024-05-25 09:33:41', 5, 'cdnka909', 'surat pembukaan', 'pdf', 4, 'ini adalah surat pembukaan', '1731489347_Keamanan Sistem Jaringan Komputer (Agus Wibowo).pdf');

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `kategori_id` int(11) NOT NULL,
  `kategori_nama` varchar(255) NOT NULL,
  `kategori_keterangan` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`kategori_id`, `kategori_nama`, `kategori_keterangan`) VALUES
(1, 'Arsip Dinamis', 'Arsip yang digunakan secara langsung dalam kegiatan pencipta arsip dan disimpan selama jangka waktu tertentu'),
(3, 'Arsip Vital', 'Format arsip untuk surat keputusan\narsip yang keberadaannya merupakan persyaratan dasar bagi kelangsungan operasional pencipta arsip, tidak dapat diperbarui, dan tidak tergantikan apabila rusak atau hilang'),
(4, 'Arsip Aktif', 'Arsip yang frekuensi penggunaannya tinggi dan/atau terus menerus'),
(5, 'Arsip Inaktif', 'Arsip yang frekuensi penggunaannya telah menurun'),
(6, 'Arsip Statis', 'Arsip yang dihasilkan oleh pencipta arsip karena memiliki nilai guna kesejarahan, telah habis retensinya, dan berketerangan dipermanenkan yang telah diverifikasi baik secara langsung maupun tidak langsung oleh Arsip Nasional Republik Indonesia dan/atau lembaga kearsipan'),
(7, 'Arsip Terjaga', 'Arsip negara yang berkaitan dengan keberadaan dan kelangsungan hidup bangsa dan negara yang harus dijaga keutuhan, keamanan, dan keselamatannya'),
(8, 'Arsip Umum', 'Arsip yang tidak termasuk dalam kategori arsip terjaga'),
(10, 'Tidak Berkategori', 'Contoh format surat curiculum vitae untuk kenaikan jabatan');

-- --------------------------------------------------------

--
-- Table structure for table `mutasi`
--

CREATE TABLE `mutasi` (
  `id` int(11) NOT NULL,
  `nama_lengkap` varchar(255) NOT NULL,
  `tempat_lahir` varchar(255) NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `jenis_kelamin` enum('Laki-Laki','Perempuan') NOT NULL,
  `kewarganegaraan` varchar(100) NOT NULL,
  `penambahan_datang_dari` varchar(255) DEFAULT NULL,
  `penambahan_tanggal` date DEFAULT NULL,
  `pengurangan_pindah_ke` varchar(255) DEFAULT NULL,
  `pengurangan_tanggal_pindah` date DEFAULT NULL,
  `pengurangan_meninggal_tanggal` date DEFAULT NULL,
  `keterangan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=armscii8 COLLATE=armscii8_bin;

--
-- Dumping data for table `mutasi`
--

INSERT INTO `mutasi` (`id`, `nama_lengkap`, `tempat_lahir`, `tanggal_lahir`, `jenis_kelamin`, `kewarganegaraan`, `penambahan_datang_dari`, `penambahan_tanggal`, `pengurangan_pindah_ke`, `pengurangan_tanggal_pindah`, `pengurangan_meninggal_tanggal`, `keterangan`) VALUES
(14, 'Rina Suryani', 'Pontianak', '1997-12-18', 'Perempuan', 'Indonesia', 'Samarinda', '2023-11-22', NULL, NULL, NULL, 'Datang untuk menikah'),
(15, 'Andi Putra', 'Manado', '1990-11-11', 'Laki-Laki', 'Indonesia', NULL, NULL, 'Ternate', '2023-10-10', NULL, 'Pindah untuk tugas'),
(16, 'Maria Ulfa', 'Kupang', '1992-03-30', 'Perempuan', 'Indonesia', 'Ambon', '2023-05-01', NULL, NULL, NULL, 'Datang karena studi'),
(17, 'Haris Firmansyah', 'Cirebon', '1986-06-16', 'Laki-Laki', 'Indonesia', NULL, NULL, 'Malang', '2023-07-25', NULL, 'Pindah karena keluarga'),
(18, 'Dewi Cahyani', 'Pekanbaru', '1995-10-10', 'Perempuan', 'Indonesia', 'Banda Aceh', '2023-04-20', NULL, NULL, NULL, 'Datang untuk pekerjaan'),
(19, 'Faisal Akbar', 'Padang', '1988-01-08', 'Laki-Laki', 'Indonesia', NULL, NULL, NULL, NULL, '2023-09-30', 'Meninggal akibat kecelakaan'),
(20, 'Ratna Sarid', 'Medan', '1993-07-28', 'Perempuan', 'Indonesia', 'manado', '2025-01-15', 'Palembang', '2023-02-15', '2025-01-31', 'Pindah mengikuti pasangan'),
(22, 'Yuni Rahmawati', 'Solo', '1999-12-05', 'Perempuan', 'Indonesia', NULL, NULL, NULL, NULL, '2023-08-01', 'Meninggal karena sakit mendadak'),
(23, 'Taufik Hidayat', 'Malang', '1991-09-02', 'Laki-Laki', 'Indonesia', NULL, NULL, 'Surabaya', '2023-11-15', NULL, 'Pindah untuk usaha'),
(24, 'Sinta Ayu', 'Ambon', '1997-01-20', 'Perempuan', 'Indonesia', 'Kendari', '2023-10-05', NULL, NULL, NULL, 'Datang karena pekerjaan'),
(25, 'Andika Pratama', 'Jambi', '1993-02-28', 'Laki-Laki', 'Indonesia', 'Manado', '2025-01-15', 'Pontianak', '2023-05-22', NULL, 'Pindah karena mutasi kerja'),
(34, 'Vikri Lahopang', 'Bajo', '2000-10-26', 'Laki-Laki', 'WNI', '-', NULL, 'Bajo', '2024-04-14', NULL, 'Mutasi Keluar / Pindah Domisili'),
(35, 'Tiatira Hiydi Lahopang', 'Matani', '2000-08-11', 'Perempuan', 'WNI', '', NULL, 'Tatelu', '2024-04-14', NULL, 'Mutasi Keluar / Pindah Domisili'),
(36, 'Susi Susanti Sambang', 'Tomohon', '1990-09-20', 'Perempuan', 'WNI', '', NULL, 'Tomohon', '2024-04-17', NULL, 'Mutasi Keluar / Pindah Domisili'),
(37, 'Suryatin Marjuni', 'Matani', '1985-05-08', 'Perempuan', 'WNI', '', NULL, 'Bajo', '2024-04-17', NULL, 'Mutasi Keluar / Pindah Domisili'),
(38, 'Sri Megawati Alimane', 'Manado', '1999-10-28', 'Perempuan', 'WNI', '', NULL, 'Manado', '2024-04-17', NULL, 'Mutasi Keluar / Pindah Domisili'),
(39, 'Siti Akapu', 'Matani', '1950-09-21', 'Perempuan', 'WNI', '', NULL, '', NULL, '2025-06-27', 'Meninggal Dunia'),
(40, 'Simon Naborang', 'Sangihe', '1955-02-05', 'Laki-Laki', 'WNI', '', NULL, '', NULL, '2025-07-17', 'Meninggal Dunia\r\n'),
(41, 'Saona Lahopang', 'Matani', '1970-12-08', 'Perempuan', 'WNI', '', NULL, '', NULL, '2025-11-05', 'Meninggal Dunia'),
(42, 'Santje Assa', 'Lelema', '1944-01-12', 'Perempuan', 'WNI', '', NULL, '', NULL, '2024-11-27', 'Meninggal Dunia'),
(43, 'Samsudin Rifai', 'Matani', '1982-12-25', 'Laki-Laki', 'WNI', '', NULL, 'Kotamobagu', '2024-05-07', NULL, 'Mutasi Keluar / Pindah Domisili\r\n'),
(44, 'Saira Tahunining', 'Arakan', '1982-08-09', 'Perempuan', 'WNI', '', NULL, '', NULL, '2025-06-24', 'Meninggal Dunia'),
(45, 'Rustam Suratinoyo', 'Tumpaan', '1972-07-22', 'Laki-Laki', 'WNI', '', NULL, 'Jakarta', '2024-05-16', NULL, 'Mutasi Keluar / Pindah Domisili'),
(46, 'Rosmiati Usman', 'Manado', '1996-08-23', 'Perempuan', 'WNI', '', NULL, '', '2024-06-14', NULL, 'Mutasi Keluar / Pindah Domisili'),
(47, 'Rifki Refto Bakari', 'Domisil', '1990-02-05', 'Laki-Laki', 'WNI', '', NULL, 'Kapitu', '2024-06-14', NULL, 'Mutasi Keluar / Pindah Domisili'),
(48, 'Rafli Kaidupan', 'Sapa', '2000-02-16', 'Laki-Laki', 'WNI', '', NULL, 'Sapa Timur', '2024-06-17', NULL, 'Mutasi Keluar / Pindah Domisili'),
(49, 'Putri Nur A. Lakoro', 'Manado', '1999-10-30', 'Perempuan', 'WNI', '', NULL, 'Jakarta', '2024-06-17', NULL, 'Mutasi Keluar / Pindah Domisili'),
(50, 'Putri Lahopang', 'Matani', '2003-02-17', 'Perempuan', 'WNI', '', NULL, 'Bajo', '2024-04-14', NULL, 'Mutasi Keluar / Pindah Domisili'),
(51, 'Pati Inaku', 'Gorontalo', '1967-05-22', 'Laki-Laki', 'WNI', '', NULL, '', NULL, '2024-11-26', 'Meninggal Dunia\r\n'),
(52, 'Nursin Ali', 'Bojo', '1983-06-19', 'Perempuan', 'WNI', '', NULL, 'Tumpaan Baru', '2024-06-28', NULL, 'Mutasi Keluar / Pindah Domisili'),
(53, 'Nursaleha Y. Mainti', 'Tumpaan', '1979-03-23', 'Perempuan', 'WNI', '', NULL, 'Manado', '2024-07-20', NULL, 'Mutasi Keluar / Pindah Domisili'),
(54, 'Nurmiati', 'Manado', '1955-07-06', 'Perempuan', 'WNI', 'Toli-Toli - Sulawesi Tengah', '2024-04-11', '', NULL, NULL, 'Mutasi Masuk'),
(55, 'Nurjana Sahemona', 'Matani', '2004-01-31', 'Perempuan', 'WNI', 'Samarinda', '2024-03-22', '', NULL, NULL, 'Mutasi Masuk'),
(56, 'Nur Ihsan', 'Arungkeke', '2001-01-16', 'Laki-Laki', 'WNI', '', NULL, 'Gorontalo', '2024-05-22', NULL, 'Mutasi Keluar / Pindah Domisili');

-- --------------------------------------------------------

--
-- Table structure for table `penduduk`
--

CREATE TABLE `penduduk` (
  `id` int(11) NOT NULL,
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
  `keterangan` text DEFAULT NULL,
  `foto` varchar(255) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `penduduk`
--

INSERT INTO `penduduk` (`id`, `nama`, `jenis_kelamin`, `status_perkawinan`, `tempat_lahir`, `tanggal_lahir`, `agama`, `pendidikan_terakhir`, `pekerjaan`, `baca_huruf`, `kewarganegaraan`, `alamat_lengkap`, `kedudukan_keluarga`, `nik`, `nomor_kk`, `keterangan`, `foto`) VALUES
(3, 'Gojo Satoru', '', '', 'vsdv sdv', '2024-06-13', '', '', 'vds', '', '', 'vds', '', 'vdsvs', 'vdsvdsv', 'vdsvds', '1384378488_wallpaperflare.com_wallpaper (19).jpg'),
(6, 'Ayu Lestari', 'perempuan', 'Belum Menikah', 'Denpasar', '1995-02-14', 'Hindu', '', 'Karyawan Swasta', 'Ya', 'WNI', 'Jl. Gatot Subroto No. 12, Denpasar', 'Anak', '5102141495001', '5102141495001', NULL, 'ayu.jpg'),
(7, 'Gunawan Setiawan', 'laki-laki', 'Menikah', 'Makassar', '1980-09-05', 'Islam', '', 'Dosen', 'Ya', 'WNI', 'Jl. Pettarani No. 3, Makassar', 'Kepala Keluarga', '7372080509800001', '7372080509800002', NULL, 'gunawan.jpg'),
(8, 'Lina Kartika', 'perempuan', 'Menikah', 'Balikpapan', '1982-11-17', 'Islam', '', 'Ibu Rumah Tangga', 'Ya', 'WNI', 'Jl. Pettarani No. 3, Makassar', 'Istri', '7372081711820002', '7372080509800002', NULL, 'lina.jpg'),
(9, 'Ahmad Santoso', 'laki-laki', 'Menikah', 'Jakarta', '1985-07-12', 'Islam', '', 'Pegawai Negeri Sipil', 'Ya', 'WNI', 'Jl. Merdeka No. 10, Jakarta Pusat', 'Kepala Keluarga', '3175091207850001', '3175091207850002', NULL, 'ahmad.jpg'),
(10, 'Siti Aminah', 'perempuan', 'Menikah', 'Bandung', '1988-03-22', 'Islam', '', 'Ibu Rumah Tangga', 'Ya', 'WNI', 'Jl. Merdeka No. 10, Jakarta Pusat', 'Istri', '3175092203880002', '3175091207850002', NULL, 'siti.jpg'),
(11, 'Budi Pratama', 'laki-laki', 'Belum Menikah', 'Surabaya', '2005-05-15', 'Islam', 'SMP', 'Pelajar', 'Ya', 'WNI', 'Jl. Merdeka No. 10, Jakarta Pusat', 'Anak', '3175091505050003', '3175091207850002', NULL, 'budi.jpg'),
(12, 'Maria Claudia', 'perempuan', 'Janda', 'Yogyakarta', '1975-08-19', 'Kristen', '', 'Wiraswasta', 'Ya', 'WNI', 'Jl. Diponegoro No. 5, Yogyakarta', 'Kepala Keluarga', '3402081908750001', '3402081908750001', NULL, 'maria.jpg'),
(13, 'Hendri Wijaya', 'laki-laki', 'Duda', 'Medan', '1969-11-25', 'Katolik', '', 'Petani', 'Ya', 'WNI', 'Jl. Sudirman No. 8, Medan', 'Kepala Keluarga', '1272082511690001', '1272082511690001', NULL, 'hendri.jpg'),
(14, 'Sudirman', 'laki-laki', 'Duda', 'Medan', '1975-10-25', 'Islam', '', 'Tukang Kayu', 'Ya', 'WNI', 'Jl. Pemuda No. 7, Medan', 'Kepala Keluarga', '1272082510750001', '1272082510750001', NULL, 'sudirman.jpg'),
(15, 'Vera Mariana', 'perempuan', 'Menikah', 'Palembang', '1987-01-09', 'Kristen', '', 'Akuntan', 'Ya', 'WNI', 'Jl. Raya Palembang No. 10, Palembang', 'Istri', '1674010901870002', '1674010901870001', NULL, 'vera.jpg'),
(16, 'Eko Prabowo', 'laki-laki', 'Menikah', 'Surakarta', '1983-06-14', 'Islam', '', 'Supir', 'Ya', 'WNI', 'Jl. Gajah Mada No. 2, Surakarta', 'Kepala Keluarga', '3376011406830001', '3376011406830001', NULL, 'eko.jpg'),
(17, 'Siti Fatimah', 'perempuan', 'Janda', 'Yogyakarta', '1972-01-20', 'Islam', '', 'Pengusaha', 'Ya', 'WNI', 'Jl. Surabaya No. 3, Yogyakarta', 'Kepala Keluarga', '3402082001720001', '3402082001720001', NULL, 'siti_fatimah.jpg'),
(19, 'Irmawati', 'perempuan', 'Belum Menikah', 'Medan', '1998-09-09', 'Islam', '', 'Pelajar', 'Ya', 'WNI', 'Jl. Merdeka No. 4, Medan', 'Anak', '1273090909980001', '1273090909980003', NULL, 'irmawati.jpg'),
(20, 'Yanto Subagio', 'laki-laki', 'Menikah', 'Makassar', '1985-02-02', 'Islam', '', 'Petani', 'Ya', 'WNI', 'Jl. Raya Sudiang No. 12, Makassar', 'Kepala Keluarga', '7372080202850001', '7372080202850001', NULL, 'yanto.jpg'),
(21, 'Mira Chandra', 'perempuan', 'Janda', 'Bandung', '1978-04-04', 'Kristen', '', 'Arsitek', 'Ya', 'WNI', 'Jl. Pahlawan No. 10, Bandung', 'Kepala Keluarga', '3277080404780001', '3277080404780001', NULL, 'mira.jpg'),
(22, 'Bambang Sugianto', 'laki-laki', 'Menikah', 'Jakarta', '1980-12-19', 'Islam', '', 'Pengacara', 'Ya', 'WNI', 'Jl. Thamrin No. 8, Jakarta', 'Kepala Keluarga', '3175091912800001', '3175091912800001', NULL, 'bambang.jpg'),
(23, 'Rina Susanti', 'perempuan', 'Menikah', 'Jakarta', '1983-05-07', 'Islam', '', 'Karyawan Swasta', 'Ya', 'WNI', 'Jl. Thamrin No. 8, Jakarta', 'Istri', '3175090712830002', '3175091912800001', NULL, 'rina.jpg'),
(24, 'Lukas Dwi', 'laki-laki', 'Belum Menikah', 'Medan', '1997-01-21', 'Kristen', '', 'Mahasiswa', 'Ya', 'WNI', 'Jl. Pemuda No. 9, Medan', 'Anak', '1272012101970001', '1272012101970002', NULL, 'lukas.jpg'),
(25, 'Susi Wulandari', 'perempuan', 'Menikah', 'Bali', '1992-06-11', 'Hindu', '', 'Ibu Rumah Tangga', 'Ya', 'WNI', 'Jl. Pantai Kuta No. 3, Bali', 'Istri', '5102111106920002', '5102111106920001', NULL, 'susi.jpg'),
(26, 'Dina Pratiwi', 'perempuan', 'Menikah', 'Solo', '1990-04-30', 'Islam', '', 'Dokter', 'Ya', 'WNI', 'Jl. Yos Sudarso No. 9, Solo', 'Istri', '3374033004900002', '3374033004900001', NULL, 'dina.jpg'),
(27, 'Joko Santoso', 'laki-laki', 'Belum Menikah', 'Semarang', '1992-12-17', 'Islam', '', 'Software Engineer', 'Ya', 'WNI', 'Jl. Merpati No. 11, Semarang', 'Anak', '3372031712920001', '3372031712920003', NULL, 'joko.jpg'),
(28, 'Rita Wulandari', 'perempuan', 'Menikah', 'Makassar', '1980-07-02', 'Kristen', '', 'Wiraswasta', 'Ya', 'WNI', 'Jl. Pantai Losari No. 3, Makassar', 'Istri', '7372080207800002', '7372080207800001', NULL, 'rita.jpg'),
(29, 'Kurniawan Setiawan', 'laki-laki', 'Menikah', 'Bandung', '1977-05-10', 'Islam', '', 'Manager', 'Ya', 'WNI', 'Jl. Taman Kencana No. 5, Bandung', 'Kepala Keluarga', '3277011005770001', '3277011005770001', NULL, 'kurniawan.jpg'),
(35, 'Zulfikar Panji', 'laki-laki', 'Cerai', 'Matani', '1991-06-20', 'Islam', 'SMA/SMK', 'WIRASWASTA', '', '', 'MATANI SATU - JAGA II', 'Kepala Keluarga', '7105122006910001', '7105120203150009', '-', '68074927_l.png'),
(36, 'Zainal Lakoro', 'laki-laki', 'Menikah', 'MATANI', '1975-08-10', 'Islam', 'SMA/SMK', 'Nelayan', '', '', 'Matani Satu Jaga III', 'Kepala Keluarga', '7105121609620001', '7105120809083899', '-', '2002339725_l.png'),
(37, 'Yusuf Usman Hamrudin', 'laki-laki', 'Menikah', 'Matani', '1975-02-28', 'Islam', 'SMA/SMK', 'SWASTA', '', '', 'Matani Satu Jaga IV', 'Kepala Keluarga', '7105121508580002', '7105120803120051', '-', '755727023_l.png'),
(38, 'Wawan Durand', 'laki-laki', 'Belum Menikah', 'Matani', '1992-01-08', 'Islam', 'SMP', 'Belum / Tidak Bekerja', '', '', 'Matani SAtu Jaga II\r\n', 'Famili Lain', '7105124907790001', '7105122905230009', '-', '915954358_l.png'),
(39, 'Wahyuti Panji', 'perempuan', 'Menikah', 'Matani', '1982-03-08', 'Islam', 'Sarjana (S1)', 'Mengurus Rumah Tangga', '', '', 'Matani Satu Jaga II', 'Istri', '7105124107830003', '7105120711230001', '-', '1348127958_p.png'),
(40, 'Timmy Tumiwa', 'laki-laki', 'Menikah', 'Tumpaan', '1982-12-15', 'Islam', 'SMA/SMK', 'Swasta', '', '', 'Matani Satu Jaga I`', 'Kepala Keluarga', '7105121001870002', '7105122402110005', '-', '1184829509_l.png'),
(41, 'Syarif Durand', 'laki-laki', 'Menikah', 'Matani', '1973-12-10', 'Islam', 'SMP', 'Nelayan', '', '', 'Matani Satu Jaga II', 'Kepala Keluarga', '7105120205700001', '7105120809083701', '-', '2132839980_l.png'),
(42, 'Sutty Gobel', 'perempuan', 'Menikah', 'Matani', '1992-10-07', 'Islam', 'SMA/SMK', 'Mengurus Rumah Tangga', '', '', 'Matani Satu Jaga I', 'Istri', '3524045803930005', '7105121506200003', '-', '1235862077_p.png'),
(43, 'Sriyanti Pakaya', 'perempuan', 'Menikah', 'Bitung', '1979-09-20', 'Islam', 'SMA/SMK', 'Mengurus Rumah Tangga', '', '', 'Matani Satu Jaga I', 'Istri', '7105121905990002', '7105120809083804', '-', '1104164224_p.png'),
(44, 'Sri Susanti Humonggio', 'perempuan', 'Menikah', 'Matani', '1979-01-05', 'Islam', 'SMA/SMK', 'Mengurus Rumah Tangga', '', '', 'Matani Satu Jaga III', 'Istri', '7105126708610002', '7105120809083780', '-', '76491870_p.png'),
(45, 'Sigit Mirwan Durand', 'laki-laki', 'Menikah', 'Matani', '1988-09-27', 'Islam', 'SMA/SMK', 'Swasta', '', '', 'Matani Satu Jaga III', 'Kepala Keluarga', '7105125902900001', '7105121403160005', '-', '876701530_l.png'),
(46, 'Sasi Durand', 'perempuan', 'Belum Menikah', 'Matani', '2005-12-20', 'Islam', 'SMA/SMK', 'Belum / Tidak Bekerja', '', '', 'Matani Satu Jaga III', 'Anak', '7105121009530001', '7105120809083829', '-', '656720659_p.png'),
(47, 'Saona  Onu', 'perempuan', 'Menikah', 'Amurang', '1964-10-05', 'Islam', 'SD', 'Mengurus Rumah Tangga', '', '', 'Matani Satu Jaga II', 'Istri', '7105126105040002', '7105126105040002', '-', '1192907234_p.png'),
(48, 'Santi Yohanis', 'perempuan', 'Menikah', 'Matani', '1993-12-04', 'Islam', 'SMA/SMK', 'Mengurus Rumah Tangga', '', '', 'Matani Satu Jaga III', 'Istri', '8204036910010002', '7105122205230003', '-', '175273241_p.png'),
(49, 'Samia Dohali', 'perempuan', 'Menikah', 'Tongkaina', '1981-06-15', 'Islam', 'SMA/SMK', 'Mengurus Rumah Tangga', '', '', 'Matani Satu Jaga III', 'Istri', '7105126508670002', '7105120809083895', '-', '200302755_p.png'),
(50, 'Salsabila Tiara Shella Durand', 'perempuan', 'Belum Menikah', 'Matani', '2002-04-18', 'Islam', 'SMA/SMK', 'Belum / Tidak Bekerja', '', '', 'Matani Satu Jaga II', 'Anak', '7105125804020003', '7105120112090002', '-', '537185159_p.png'),
(51, 'Safria Hamisi', 'perempuan', 'Menikah', 'Matani', '1982-01-01', 'Islam', 'SMA/SMK', 'Mengurus Rumah Tangga', '', '', 'Matani Satu Jaga II', 'Istri', '7171056810990001', '7105122911210005', '-', '1602936196_p.png'),
(52, 'Ruslan R. Samadi', 'laki-laki', 'Menikah', 'Gorontalo', '1992-10-28', 'Islam', 'SMA/SMK', 'Swasta', '', '', 'Matani Satu Jaga IV', 'Kepala Keluarga', '7105122408570003', '7105121208150001', '-', '452482561_l.png'),
(53, 'Ruslan Mudari Durand', 'laki-laki', 'Menikah', 'Matani ', '1982-11-04', 'Islam', 'SMA/SMK', 'Nelayan', '', '', 'Matani Satu Jaga II', 'Kepala Keluarga', '7105122612730001', '\'7105122712120002', '-', '2004618178_l.png'),
(54, 'Ridho Firmansyah Abduroji', 'laki-laki', 'Belum Menikah', 'Matani', '2007-05-01', 'Islam', 'SMA/SMK', 'Belum / Tidak Bekerja', '', '', 'Matani Satu Jaga II', 'Anak', '7105126111040003', '7105120711160002', '-', '991095463_l.png'),
(55, 'Ratna Harikadua', 'perempuan', 'Menikah', 'Amurang', '1984-07-01', 'Islam', 'SD', 'Mengurus Rumah Tangga', '', '', 'Matani Satu Jaga I', 'Istri', '7105127003610001', '7105120801180001', '-', '1442104376_589350446_p.png'),
(56, 'Rangga Reza Mandalika', 'laki-laki', 'Belum Menikah', 'Matani', '2001-06-07', 'Islam', 'Sarjana (S1)', 'Swasta', '', '', 'Matani Satu Jaga I', 'Anak', '7105126009790002', '7105120809083803', '-', '2095152801_l.png'),
(57, 'Rafika Durand', 'perempuan', 'Menikah', 'Matani', '1997-10-27', 'Islam', 'SMA/SMK', 'Mengurus Rumah Tangga', '', '', 'Matani Satu Jaga II', 'Istri', '7105125006030001', '7105120508200003', '-', '1142720961_p.png'),
(58, 'Radina Tahunining', 'perempuan', 'Belum Menikah', 'Matani', '2014-08-28', 'Islam', 'SD', 'Belum / Tidak Bekerja', '', '', 'Matani Satu Jaga III', 'Anak', '7105122908140002', '7105120809083824', '-', '937522772_76491870_p.png'),
(59, 'Onang Mamahe', 'perempuan', 'Cerai', 'Matani', '1943-10-10', 'Islam', 'SMP', 'Belum / Tidak Bekerja', '', '', 'Matani Satu Jaga IV', 'Famili Lain', '7105124702840001', '7105120809083675', '-', '660505246_p.png'),
(60, 'Nurmila Lakoro', 'perempuan', 'Belum Menikah', 'Matani', '2003-09-03', 'Islam', 'Sarjana (S1)', 'Belum / Tidak Bekerja', '', '', 'Matani Satu Jaga III', 'Anak', '7105121008750001', '7105120809083895', '-', '1963218986_p.png'),
(61, 'Nuraia Din Tangka', 'perempuan', 'Cerai', 'Bajo', '1954-07-10', 'Islam', 'SMP', 'Belum / Tidak Bekerja', '', '', 'Matani Satu Jaga II', 'Famili Lain', '7105125005760003', '7105122206230003', '-\r\n', '2144585615_p.png'),
(62, 'Nur Akun', 'perempuan', 'Menikah', 'Matani', '1950-12-22', 'Islam', 'SD', 'Mengurus Rumah Tangga', '', '', 'Matani Satu Jaga II', 'Kepala Keluarga', '7105125205640002', '7105122309220002', '-', '620885338_p.png'),
(63, 'Nirwana Durand', 'perempuan', 'Menikah', 'Matani', '1992-09-19', 'Islam', 'SMA/SMK', 'Mengurus Rumah Tangga', '', '', 'Matani Satu Jaga III', 'Istri', '7105124205660002', '7105121206200001', '-', '1799607541_p.png'),
(64, 'Nazla Nadine Dailer', 'perempuan', 'Belum Menikah', 'Matani', '2006-11-18', 'Islam', 'SMA/SMK', 'Belum / Tidak Bekerja', '', '', 'Matani Satu Jaga IV', 'Anak', '7105125811070002', '7105120809083674', '-', '810048655_p.png'),
(65, 'Nayunda Sriayuni Kastilon', 'perempuan', 'Belum Menikah', 'Matani', '2004-09-29', 'Islam', 'SMA/SMK', 'Swasta', '', '', 'Matani Satu Jaga II', 'Anak', '7105126909040001', '7105120809083918', '-', '749552622_p.png'),
(66, 'Nayla Rhamadany Durand', 'perempuan', 'Menikah', 'Matani', '2003-06-10', 'Islam', 'SMP', 'Mengurus Rumah Tangga', '', '', 'Matani Satu Jaga II', 'Istri', '7105125006030001', '7105120510230001', '-', '2118399285_p.png'),
(67, 'Natalya Gigir', 'perempuan', 'Menikah', 'Bitung', '1986-12-14', 'Kristen', 'SMA/SMK', 'Mengurus Rumah Tangga', '', '', 'Matani Satu Jaga I', 'Istri', '7105125212860001', '7105120809083608', '-', '65322333_589350446_p.png'),
(68, 'Nanda Praditama Dailer', 'laki-laki', 'Belum Menikah', 'Jakarta', '1993-03-19', 'Islam', 'SMA/SMK', 'Swasta', '', '', 'Matani Satu Jaga IV', 'Anak', '7105121903910001', '7105120809083674', '-', '1108733161_620882952_l.png'),
(69, 'Najib Durand', 'laki-laki', 'Menikah', 'Matani', '1975-12-11', 'Islam', 'SMA/SMK', 'Swasta', '', '', 'Matani Satu Jaga I', 'Kepala Keluarga', '7105121112750001', '7105120809083656', '-', '1134603649_68358137_l.png');

-- --------------------------------------------------------

--
-- Table structure for table `petugas`
--

CREATE TABLE `petugas` (
  `petugas_id` int(11) NOT NULL,
  `petugas_nama` varchar(255) NOT NULL,
  `petugas_username` varchar(255) NOT NULL,
  `petugas_password` varchar(255) NOT NULL,
  `petugas_foto` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `petugas`
--

INSERT INTO `petugas` (`petugas_id`, `petugas_nama`, `petugas_username`, `petugas_password`, `petugas_foto`) VALUES
(4, 'Ruslan Durand', 'petugas1', '$2y$10$VwopqN.6mz0pnsOIsP9KpubbQRH30vP3VtS7HQvOyL5Ogq.6afddO', '1029496344_ab67616d0000b2734394d6c9304ca2d805f185a2.jpg'),
(5, 'Santi', 'petugas2', '$2y$10$PvnP8jQa6TAjX3SV2byPTeLqpf9ZTniO8qX75LV3T44MEXYmsVLc.', '326646755_images.jpeg'),
(6, 'Jamilah Suanda', 'petugas3', '$2y$10$PvnP8jQa6TAjX3SV2byPTeLqpf9ZTniO8qX75LV3T44MEXYmsVLc.', ''),
(7, 'Jhon Doe', 'Jhon ', '$2y$10$PvnP8jQa6TAjX3SV2byPTeLqpf9ZTniO8qX75LV3T44MEXYmsVLc.', '1818315888_pngwing.com (5).png');

-- --------------------------------------------------------

--
-- Table structure for table `rekapitulasi_penduduk`
--

CREATE TABLE `rekapitulasi_penduduk` (
  `id` int(11) NOT NULL,
  `nama_dusun` varchar(255) DEFAULT NULL,
  `wni_awal_l` int(11) DEFAULT NULL,
  `wni_awal_p` int(11) DEFAULT NULL,
  `wna_awal_l` int(11) DEFAULT NULL,
  `wna_awal_p` int(11) DEFAULT NULL,
  `jumlah_kk_awal` int(11) DEFAULT NULL,
  `jumlah_anggota_awal` int(11) DEFAULT NULL,
  `wni_lahir_l` int(11) DEFAULT NULL,
  `wni_lahir_p` int(11) DEFAULT NULL,
  `wna_lahir_l` int(11) DEFAULT NULL,
  `wna_lahir_p` int(11) DEFAULT NULL,
  `wni_datang_l` int(11) DEFAULT NULL,
  `wni_datang_p` int(11) DEFAULT NULL,
  `wna_datang_l` int(11) DEFAULT NULL,
  `wna_datang_p` int(11) DEFAULT NULL,
  `wni_meninggal_l` int(11) DEFAULT NULL,
  `wni_meninggal_p` int(11) DEFAULT NULL,
  `wna_meninggal_l` int(11) DEFAULT NULL,
  `wna_meninggal_p` int(11) DEFAULT NULL,
  `wni_pindah_l` int(11) DEFAULT NULL,
  `wni_pindah_p` int(11) DEFAULT NULL,
  `wna_pindah_l` int(11) DEFAULT NULL,
  `wna_pindah_p` int(11) DEFAULT NULL,
  `jumlah_kk_akhir` int(11) DEFAULT NULL,
  `jumlah_anggota_akhir` int(11) DEFAULT NULL,
  `jumlah_jiwa_akhir` int(11) DEFAULT NULL,
  `keterangan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=armscii8 COLLATE=armscii8_bin;

--
-- Dumping data for table `rekapitulasi_penduduk`
--

INSERT INTO `rekapitulasi_penduduk` (`id`, `nama_dusun`, `wni_awal_l`, `wni_awal_p`, `wna_awal_l`, `wna_awal_p`, `jumlah_kk_awal`, `jumlah_anggota_awal`, `wni_lahir_l`, `wni_lahir_p`, `wna_lahir_l`, `wna_lahir_p`, `wni_datang_l`, `wni_datang_p`, `wna_datang_l`, `wna_datang_p`, `wni_meninggal_l`, `wni_meninggal_p`, `wna_meninggal_l`, `wna_meninggal_p`, `wni_pindah_l`, `wni_pindah_p`, `wna_pindah_l`, `wna_pindah_p`, `jumlah_kk_akhir`, `jumlah_anggota_akhir`, `jumlah_jiwa_akhir`, `keterangan`) VALUES
(2, 'Dusun B', 100, 130, 9, 11, 40, 320, 5, 5, 0, 0, 20, 15, 2, 0, 3, 2, 1, 0, 2, 3, 0, 0, 41, 325, 366, 'Jumlah anggota bertambah setelah pemindahan.'),
(3, 'Dusun C', 130, 110, 5, 7, 50, 400, 10, 9, 2, 1, 10, 12, 1, 1, 1, 0, 0, 0, 4, 3, 0, 0, 51, 403, 454, 'Lahir beberapa anggota baru tahun ini.'),
(4, 'Dusun D', 90, 115, 8, 10, 38, 310, 7, 6, 1, 0, 14, 16, 2, 2, 2, 3, 0, 0, 1, 2, 0, 0, 39, 312, 351, 'Peningkatan jumlah warga berkat kedatangan baru.'),
(5, 'Dusun E', 85, 120, 6, 8, 35, 295, 6, 7, 1, 0, 13, 11, 3, 1, 2, 2, 0, 0, 4, 3, 0, 1, 36, 298, 337, 'Ada beberapa pergerakan penduduk tahun ini.'),
(6, 'Dusun F', 95, 140, 7, 9, 42, 332, 5, 8, 0, 0, 18, 15, 4, 3, 1, 1, 0, 0, 2, 3, 1, 1, 43, 335, 378, 'Penduduk stabil meskipun ada beberapa yang pindah.'),
(7, 'Dusun G', 110, 125, 6, 9, 48, 375, 9, 10, 1, 1, 16, 13, 2, 2, 3, 1, 0, 0, 5, 4, 0, 0, 49, 378, 427, 'Lahir dan kedatangan meningkatkan jumlah anggota.'),
(8, 'Dusun H', 105, 100, 10, 5, 44, 335, 8, 5, 2, 0, 12, 9, 1, 1, 2, 3, 0, 1, 3, 2, 1, 0, 45, 338, 380, 'Pindah penduduk cukup banyak tahun ini.'),
(9, 'Dusun I', 115, 130, 6, 7, 46, 365, 7, 8, 1, 0, 20, 18, 3, 1, 3, 2, 0, 0, 4, 5, 0, 1, 47, 367, 414, 'Perpindahan keluar mempengaruhi jumlah jiwa.'),
(10, 'Dusun J', 130, 135, 7, 6, 52, 400, 10, 9, 1, 1, 14, 15, 2, 0, 1, 1, 0, 0, 4, 3, 0, 1, 53, 402, 455, 'Ada kelahiran dan kedatangan yang menguntungkan.'),
(11, 'Dusun K', 120, 110, 8, 10, 43, 355, 9, 7, 0, 1, 11, 10, 4, 3, 2, 2, 0, 1, 5, 3, 1, 0, 44, 356, 399, 'Peningkatan jumlah anggota dipengaruhi oleh kelahiran.'),
(12, 'Dusun L', 100, 120, 9, 8, 41, 330, 6, 7, 1, 0, 19, 14, 3, 1, 3, 1, 0, 0, 3, 4, 0, 1, 42, 331, 373, 'Pindah penduduk terjadi beberapa kali dalam tahun ini.'),
(13, 'Dusun M', 110, 115, 7, 6, 45, 355, 8, 8, 2, 0, 16, 13, 2, 1, 2, 2, 1, 0, 3, 2, 0, 1, 46, 356, 403, 'Keluar dan masuk penduduk seimbang.'),
(14, 'Dusun N', 125, 110, 5, 7, 47, 375, 8, 7, 1, 1, 14, 13, 2, 0, 1, 3, 0, 1, 4, 3, 1, 0, 48, 376, 424, 'Penduduk bertambah meskipun ada beberapa yang meninggal.'),
(15, 'Dusun O', 95, 120, 8, 9, 38, 310, 7, 6, 2, 0, 15, 14, 1, 1, 3, 2, 1, 0, 3, 3, 0, 1, 39, 312, 354, 'Pindah keluar dan datang cukup stabil.'),
(16, 'Dusun P', 130, 140, 6, 10, 50, 400, 9, 10, 1, 1, 18, 15, 3, 2, 2, 3, 0, 0, 5, 4, 1, 0, 51, 401, 454, 'Meninggal dan lahir seimbang.'),
(17, 'Dusun Q', 125, 130, 7, 5, 48, 365, 9, 8, 0, 1, 13, 12, 2, 0, 2, 1, 1, 0, 4, 3, 0, 0, 49, 366, 418, 'Ada penurunan jumlah anggota akibat perpindahan.'),
(18, 'Dusun R', 110, 100, 9, 8, 42, 315, 8, 7, 1, 0, 14, 13, 3, 1, 2, 1, 1, 0, 5, 3, 0, 1, 43, 317, 370, 'Keluarga baru banyak pindah ke luar daerah.'),
(19, 'Dusun S', 115, 105, 10, 9, 44, 340, 7, 8, 1, 1, 18, 14, 2, 2, 3, 3, 1, 0, 4, 3, 1, 0, 45, 341, 384, 'Peningkatan anggota disebabkan oleh kedatangan penduduk baru.'),
(20, 'Dusun T', 105, 95, 6, 7, 39, 310, 7, 6, 0, 0, 17, 15, 4, 2, 2, 1, 1, 0, 4, 2, 0, 1, 40, 312, 352, 'Penduduk stabil dengan sedikit perubahan.'),
(21, 'Dusun U', 95, 100, 5, 7, 37, 290, 6, 7, 1, 0, 13, 14, 2, 0, 1, 2, 0, 1, 3, 3, 0, 1, 38, 291, 330, 'Ada sedikit penurunan jumlah anggota karena meninggal.'),
(22, 'Dusun V', 125, 135, 8, 6, 49, 375, 10, 9, 1, 1, 20, 16, 3, 2, 3, 1, 0, 1, 4, 4, 1, 0, 50, 376, 426, 'Penduduk meningkat karena adanya pendatang baru.'),
(23, 'Dusun A', 500, 450, 20, 30, 120, 1500, 50, 45, 5, 3, 20, 18, 2, 4, 30, 28, 3, 2, 10, 12, 0, 1, 118, 1480, 1600, 'Kondisi stabil'),
(24, 'Dusun B', 400, 380, 10, 20, 100, 1300, 40, 42, 3, 1, 18, 16, 1, 3, 20, 22, 2, 1, 5, 6, 0, 0, 98, 1285, 1380, 'Beberapa penduduk baru datang'),
(25, 'Dusun C', 600, 550, 30, 40, 150, 1800, 70, 60, 4, 2, 25, 20, 3, 2, 40, 35, 2, 3, 15, 18, 1, 0, 145, 1750, 1880, 'Ada yang pindah ke kota'),
(26, 'Dusun D', 700, 600, 25, 35, 160, 1900, 65, 55, 2, 4, 15, 20, 2, 1, 50, 48, 1, 1, 8, 9, 0, 1, 158, 1850, 1950, 'Ada kegiatan musyawarah desa'),
(27, 'Dusun E', 550, 500, 15, 25, 140, 1600, 60, 58, 3, 2, 22, 19, 1, 3, 35, 30, 4, 2, 12, 14, 0, 0, 132, 1580, 1680, 'Pembangunan fasilitas umum sedang berjalan'),
(28, 'Dusun F', 450, 420, 20, 30, 110, 1350, 45, 47, 2, 3, 19, 17, 1, 2, 25, 24, 3, 2, 10, 12, 1, 0, 106, 1300, 1420, 'Sebagian warga pindah keluar desa'),
(29, 'Dusun G', 500, 480, 18, 28, 120, 1500, 52, 49, 4, 3, 21, 22, 0, 1, 30, 29, 2, 1, 9, 11, 0, 1, 118, 1450, 1570, 'Kondisi umum baik'),
(30, 'Dusun H', 600, 550, 30, 40, 150, 1800, 70, 63, 5, 3, 23, 21, 3, 2, 38, 33, 4, 2, 14, 16, 0, 0, 147, 1720, 1830, 'Warga aktif berpartisipasi dalam kegiatan sosial'),
(31, 'Dusun I', 800, 700, 40, 60, 170, 2000, 80, 78, 6, 2, 28, 26, 4, 3, 55, 50, 5, 2, 18, 20, 1, 0, 163, 1950, 2080, 'Peningkatan jumlah penduduk stabil'),
(32, 'Dusun J', 650, 620, 35, 45, 160, 1900, 75, 68, 7, 5, 20, 18, 2, 3, 45, 40, 3, 3, 13, 15, 0, 1, 157, 1850, 1970, 'Kegiatan budaya berjalan lancar'),
(33, 'Dusun K', 550, 530, 20, 30, 130, 1550, 58, 52, 4, 2, 22, 19, 3, 4, 32, 31, 1, 0, 11, 13, 0, 0, 126, 1500, 1600, 'Penduduk banyak yang bertani'),
(34, 'Dusun L', 750, 700, 35, 45, 180, 2100, 78, 75, 6, 3, 25, 22, 2, 1, 50, 48, 4, 3, 14, 16, 1, 0, 170, 2000, 2150, 'Desa berkembang pesat'),
(35, 'Dusun M', 400, 380, 15, 25, 100, 1300, 40, 38, 3, 2, 18, 16, 1, 2, 20, 22, 2, 1, 6, 7, 1, 0, 98, 1250, 1370, 'Beberapa warga berpindah'),
(36, 'Dusun N', 650, 610, 20, 30, 155, 1850, 70, 63, 5, 4, 19, 21, 1, 2, 42, 40, 3, 2, 12, 14, 1, 1, 152, 1800, 1930, 'Warga berperan aktif dalam pembangunan'),
(37, 'Dusun O', 300, 280, 12, 18, 90, 1100, 30, 27, 2, 1, 15, 14, 1, 2, 18, 20, 1, 0, 4, 5, 0, 0, 87, 1080, 1180, 'Desa kecil dan damai'),
(38, 'Dusun P', 450, 420, 22, 28, 110, 1350, 44, 42, 3, 3, 17, 15, 2, 3, 23, 21, 2, 1, 8, 9, 0, 0, 109, 1300, 1420, 'Penduduk baru datang'),
(39, 'Dusun Q', 600, 570, 35, 45, 150, 1800, 72, 65, 4, 2, 21, 19, 1, 2, 37, 34, 3, 3, 13, 14, 0, 1, 145, 1730, 1850, 'Aktivitas warga berjalan baik'),
(40, 'Dusun R', 650, 600, 30, 40, 160, 1900, 77, 72, 5, 3, 24, 22, 2, 2, 49, 46, 4, 2, 16, 18, 1, 0, 158, 1800, 1930, 'Warga semakin banyak'),
(41, 'Dusun S', 700, 650, 35, 45, 170, 2000, 79, 75, 6, 2, 26, 24, 3, 2, 53, 49, 5, 3, 17, 19, 0, 0, 168, 1950, 2080, 'Pembangunan berjalan lancar'),
(42, 'Dusun T', 500, 480, 22, 30, 120, 1500, 55, 52, 4, 3, 20, 18, 1, 2, 28, 26, 2, 1, 9, 10, 0, 0, 116, 1400, 1500, 'Desa berkembang dengan baik');

-- --------------------------------------------------------

--
-- Table structure for table `riwayat`
--

CREATE TABLE `riwayat` (
  `riwayat_id` int(11) NOT NULL,
  `riwayat_waktu` datetime NOT NULL,
  `riwayat_user` int(11) NOT NULL,
  `riwayat_arsip` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `riwayat`
--

INSERT INTO `riwayat` (`riwayat_id`, `riwayat_waktu`, `riwayat_user`, `riwayat_arsip`) VALUES
(25, '2023-12-03 20:02:22', 4, 10),
(26, '2023-12-03 20:02:37', 4, 25),
(27, '2023-12-03 20:03:01', 8, 25),
(28, '2023-12-03 20:13:53', 4, 25),
(29, '2023-12-03 20:16:19', 4, 10),
(30, '2024-05-25 09:35:15', 8, 11),
(31, '2024-05-25 10:02:17', 8, 11),
(32, '2024-05-25 10:04:16', 9, 26),
(33, '2024-05-25 10:04:46', 9, 26);

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `user_id` int(11) NOT NULL,
  `user_nama` varchar(100) NOT NULL,
  `user_username` varchar(100) NOT NULL,
  `user_password` varchar(100) NOT NULL,
  `user_foto` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`user_id`, `user_nama`, `user_username`, `user_password`, `user_foto`) VALUES
(26, 'Ruslan Durand', 'Ruslan', '$2y$10$MMVOrKFwAUgwI5rw9itpi.xAI8aE5/HDaoAvWYbsAkPS3TgQ.dHV2', '1625968539_IMG-20250108-WA0079.jpg'),
(27, 'Timmy', 'petugas2', '$2y$10$c.tHkuh026bUSLEu7heI1e3Dh41IocuDYLEeqP92i.ZcDBFlNm.wS', '769535771_1384378488_wallpaperflare.com_wallpaper (19).jpg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`admin_id`);

--
-- Indexes for table `arsip`
--
ALTER TABLE `arsip`
  ADD PRIMARY KEY (`arsip_id`);

--
-- Indexes for table `arsip_keluar`
--
ALTER TABLE `arsip_keluar`
  ADD PRIMARY KEY (`arsip_keluar_id`);

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`kategori_id`);

--
-- Indexes for table `mutasi`
--
ALTER TABLE `mutasi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `penduduk`
--
ALTER TABLE `penduduk`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `petugas`
--
ALTER TABLE `petugas`
  ADD PRIMARY KEY (`petugas_id`);

--
-- Indexes for table `rekapitulasi_penduduk`
--
ALTER TABLE `rekapitulasi_penduduk`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `riwayat`
--
ALTER TABLE `riwayat`
  ADD PRIMARY KEY (`riwayat_id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `arsip`
--
ALTER TABLE `arsip`
  MODIFY `arsip_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `arsip_keluar`
--
ALTER TABLE `arsip_keluar`
  MODIFY `arsip_keluar_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `kategori_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `mutasi`
--
ALTER TABLE `mutasi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=57;

--
-- AUTO_INCREMENT for table `penduduk`
--
ALTER TABLE `penduduk`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=70;

--
-- AUTO_INCREMENT for table `petugas`
--
ALTER TABLE `petugas`
  MODIFY `petugas_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `rekapitulasi_penduduk`
--
ALTER TABLE `rekapitulasi_penduduk`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `riwayat`
--
ALTER TABLE `riwayat`
  MODIFY `riwayat_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
