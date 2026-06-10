<?php
session_start();
include '../conf/conf.php';

// Aktifkan menampilkan error sementara (untuk debugging)
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Cek apakah admin sudah login
if (!isset($_SESSION['status']) || $_SESSION['status'] != "admin_login") {
    header("location:../index.php?alert=belum_login");
    exit;
}

// Ambil data admin dari database
$id = $_SESSION['id'];
$saya = mysqli_query($koneksi, "SELECT * FROM admin WHERE admin_id='$id'");

// Cek query error
if (!$saya) {
    die("Query Error: " . mysqli_error($koneksi));
}

$s = mysqli_fetch_assoc($saya);

// Jika data admin tidak ditemukan
if (!$s) {
    echo "<script>
        alert('Data admin tidak ditemukan!');
        window.location.href='../p_login.php';
    </script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Admin - Desa Matani Satu</title>
    <!-- plugins:css -->
    <link rel="stylesheet" href="../assets/vendors/mdi/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="../assets/vendors/css/vendor.bundle.base.css">
    <!-- Layout styles -->
    <link rel="stylesheet" href="../assets/css/andibaru2.css">
    <link rel="stylesheet" href="../assets/css/dashboard1.css">
    <link rel="stylesheet" href="../assets/css/andi1.css">
    <link rel="stylesheet" href="../assets/css/animasix.css">
    <link rel="stylesheet" href="table.css">
    <link rel="shortcut icon" href="../assets/images/Lambang_Kabupaten_Minahasa_Selatan.png" />
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/fontawesome/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>
    <div class="container-scroller">

        <!-- Navbar -->
        <nav class="navbar default-layout-navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row shadow">
            <div class="text-center navbar-brand-wrapper d-flex align-items-center justify-content-center">
                <a href="?q=beranda"><img src="../assets/images/matani.png" width="200" /></a>
                <a class="navbar-brand brand-logo-mini" href="?q=beranda"><img src="../assets/images/logo-mini.png" alt="logo" /></a>
            </div>
            <div class="navbar-menu-wrapper d-flex align-items-stretch">
                <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button"
                    data-toggle="offcanvas">
                    <span class="mdi mdi-menu"></span>
                </button>
            </div>
        </nav>

        <!-- Sidebar -->
        <div class="container-fluid page-body-wrapper">
            <nav class="sidebar sidebar-offcanvas" id="sidebar">
                <ul class="nav">
                    <li class="nav-item nav-profile">
                        <a href="#" class="nav-link">
                            <div class="nav-profile-image">
                                <img src="../assets/images/Lambang_Kabupaten_Minahasa_Selatan.png" alt="profile">
                                <span class="login-status online"></span>
                            </div>
                            <div class="nav-profile-text d-flex flex-column">
                                <span class="font-weight-bold mb-2"><?= htmlspecialchars($s['admin_nama']); ?></span>
                                <span class="warna-user">Admin</span>
                            </div>
                            <i class="mdi mdi-bookmark-check text-success nav-profile-badge"></i>
                        </a>
                    </li>

                    <li class="nav-item"><a class="nav-link" href="?q=beranda"><span class="menu-title">Home</span><i class="menu-icon fa-solid fa-chart-line"></i></a></li>
                    <li class="nav-item"><a class="nav-link" href="?q=data-penduduk"><span class="menu-title">Buku Induk Penduduk</span><i class="fa-solid fa-file-circle-plus menu-icon"></i></a></li>
                    <li class="nav-item"><a class="nav-link" href="?q=buku-mutasi"><span class="menu-title">Buku Mutasi</span><i class="fa-solid fa-file-circle-plus menu-icon"></i></a></li>
                    <li class="nav-item"><a class="nav-link" href="?q=rekapitulasi-penduduk"><span class="menu-title">Rekapitulasi Jumlah Penduduk</span><i class="fa-solid fa-file-circle-plus menu-icon"></i></a></li>

                    <li class="nav-item">
                        <a class="nav-link" data-toggle="collapse" href="#userDropdown" aria-expanded="false" aria-controls="userDropdown">
                            <span class="menu-title">Pengaturan Akun</span>
                            <i class="menu-icon fa-solid fa-user-cog"></i>
                        </a>
                        <div class="collapse" id="userDropdown">
                            <ul class="nav flex-column sub-menu">
                                <li class="nav-item"><a class="nav-link" href="?q=data_user"><i class="fas fa-users"></i>Daftar Pegawai</a></li>
                            </ul>
                        </div>
                    </li>

                    <li class="nav-item"><a class="nav-link" href="?q=gantipas"><span class="menu-title">Ganti Password</span><i class="menu-icon fa-solid fa-wrench"></i></a></li>
                    <li class="nav-item"><a class="nav-link" href="?q=logout"><span class="menu-title">Logout</span><i class="menu-icon fa-solid fa-right-from-bracket"></i></a></li>
                </ul>
            </nav>

            <!-- Content -->
            <?php include 'link.php'; ?>
        </div>
    </div>

    <!-- JS Plugins -->
    <script src="../assets/vendors/js/vendor.bundle.base.js"></script>
    <script src="../assets/vendors/chart.js/Chart.min.js"></script>
    <script src="../assets/js/jquery.cookie.js"></script>
    <script src="../assets/js/off-canvas.js"></script>
    <script src="../assets/js/hoverable-collapse.js"></script>
    <script src="../assets/js/misc.js"></script>
    <script src="../assets/js/dashboard.js"></script>
    <script src="../assets/js/todolist.js"></script>
</body>
</html>
