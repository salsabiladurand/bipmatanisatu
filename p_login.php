<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include 'conf/conf.php';

echo '<pre>DEBUG POST: '; print_r($_POST); echo '</pre>';

$username = isset($_POST['username']) ? trim($_POST['username']) : '';
$password = isset($_POST['password']) ? trim($_POST['password']) : '';
$akses    = isset($_POST['akses']) ? trim($_POST['akses']) : '';


if ($username == "" || $password == "") {
    alert_redirect('error', 'Login Gagal!', 'Username dan password harus diisi!', 'index.php');
}

switch($akses) {
    case 'user':
        $table = 'user';
        $idCol = 'user_id';
        $nameCol = 'user_nama';
        $usernameCol = 'user_username';
        $passwordCol = 'user_password';
        $redirect = 'dashboard.php';
        $session_status = 'user_login';
        break;
    case 'petugas':
        $table = 'petugas';
        $idCol = 'petugas_id';
        $nameCol = 'petugas_nama';
        $usernameCol = 'petugas_username';
        $passwordCol = 'petugas_password';
        $redirect = 'petugas/';
        $session_status = 'petugas_login';
        break;
    case 'admin':
        $table = 'admin';
        $idCol = 'admin_id';
        $nameCol = 'admin_nama';
        $usernameCol = 'admin_username';
        $passwordCol = 'admin_password';
        $redirect = 'admin/index.php';
        $session_status = 'admin_login';
        break;
    default:
        alert_redirect('error', 'Login Gagal!', 'Akses tidak valid!', 'index.php');
}

if (!$koneksi) {
    die("Koneksi ke database gagal. Silakan cek konfigurasi di conf/conf.php");
}
$login = mysqli_query($koneksi, "SELECT * FROM $table WHERE $usernameCol='$username'");
if (!$login) {
    die("Query login gagal: " . mysqli_error($koneksi));
}
echo '<pre>DEBUG QUERY RESULT: '; print_r($login); echo '</pre>';
$data  = mysqli_fetch_assoc($login);
echo '<pre>DEBUG USER DATA: '; print_r($data); echo '</pre>';

if ($data && password_verify($password, $data[$passwordCol])) {
    $_SESSION['id']       = $data[$idCol];
    $_SESSION['nama']     = $data[$nameCol];
    $_SESSION['username'] = $data[$usernameCol];
    $_SESSION['status']   = $session_status;
    alert_redirect('success', 'Berhasil Login!', 'Selamat datang, '.$data[$nameCol].'!', $redirect);
} else {
    alert_redirect('error', 'Login Gagal!', 'Username atau password salah!', 'index.php');
}
$password = isset($_POST['password']) ? trim($_POST['password']) : '';
$akses    = isset($_POST['akses']) ? trim($_POST['akses']) : '';

// Fungsi untuk menampilkan SweetAlert dan redirect
function alert_redirect($icon, $title, $text, $redirect) {
    echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
    <script>
        Swal.fire({
            icon: '$icon',
            title: '$title',
            text: '$text',
            showConfirmButton: false,
            timer: 1500
        }).then(function(){
            window.location.href = '$redirect';
        });
    </script>";
    // Fallback jika JS gagal
    echo "<noscript><div style='padding:20px; color:red; font-weight:bold;'>$title: $text<br>Silakan <a href='$redirect'>klik di sini</a> untuk melanjutkan.</div></noscript>";
    // exit; // sementara dinonaktifkan untuk debug
}

// Validasi input kosong
if ($username == "" || $password == "") {
    alert_redirect('error', 'Login Gagal!', 'Username dan password harus diisi!', 'index.php');
}

// Pilih tabel berdasarkan akses
switch($akses) {
    case 'user':
        $table = 'user';
        $idCol = 'user_id';
        $nameCol = 'user_nama';
        $usernameCol = 'user_username';
        $passwordCol = 'user_password';
        $redirect = 'dashboard.php';
        $session_status = 'user_login';
        break;

    case 'petugas':
        $table = 'petugas';
        $idCol = 'petugas_id';
        $nameCol = 'petugas_nama';
        $usernameCol = 'petugas_username';
        $passwordCol = 'petugas_password';
        $redirect = 'petugas/';
        $session_status = 'petugas_login';
        break;

    case 'admin':
        $table = 'admin';
        $idCol = 'admin_id';
        $nameCol = 'admin_nama';
        $usernameCol = 'admin_username';
        $passwordCol = 'admin_password';
        $redirect = 'admin/index.php';
        $session_status = 'admin_login';
        break;

    default:
        alert_redirect('error', 'Login Gagal!', 'Akses tidak valid!', 'index.php');
}

// Cek koneksi sebelum query
if (!$koneksi) {
    die("Koneksi ke database gagal. Silakan cek konfigurasi di conf/conf.php");
}
// Query login
// Jalankan query login
$login = mysqli_query($koneksi, "SELECT * FROM $table WHERE $usernameCol='$username'");
if (!$login) {
    die("Query login gagal: " . mysqli_error($koneksi));
}
$data  = mysqli_fetch_assoc($login);

// Cek login
if ($data && password_verify($password, $data[$passwordCol])) {
    $_SESSION['id']       = $data[$idCol];
    $_SESSION['nama']     = $data[$nameCol];
    $_SESSION['username'] = $data[$usernameCol];
    $_SESSION['status']   = $session_status;

    alert_redirect('success', 'Berhasil Login!', 'Selamat datang, '.$data[$nameCol].'!', $redirect);

} else {
    alert_redirect('error', 'Login Gagal!', 'Username atau password salah!', 'index.php');
}
