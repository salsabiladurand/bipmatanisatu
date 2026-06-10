<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$page = isset($_GET['q']) ? $_GET['q'] : 'beranda';
$path = '';

switch ($page) {
    case 'beranda':
        $path = './pages/beranda/beranda.php';
        break;

    case 'data-arsip':
        $path = './pages/data-arsip/data-arsip.php';
        break;

    case 'data_user':
        $path = './pages/data_user/data_user.php';
        break;

    case 'gantipas':
        $path = './pages/gantipas/gantipas.php';
        break;

    case 'logout':
        $path = './pages/logout/logout.php';
        break;

    default:
        $path = './pages/beranda/beranda.php';
        break;
}

// Cek apakah file ada sebelum di-include
if (file_exists($path)) {
    include $path;
} else {
    echo "<h2>Halaman tidak ditemukan: $page</h2>";
}
