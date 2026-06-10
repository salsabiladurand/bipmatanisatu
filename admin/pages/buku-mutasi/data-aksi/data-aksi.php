<?php
include '../conf/conf.php'; // Pastikan file konfigurasi sudah benar

// Mendapatkan data dari form
$nama_lengkap = $_POST['nama_lengkap'] ?? '';
$tempat_lahir = $_POST['tempat_lahir'] ?? '';
$tanggal_lahir = $_POST['tanggal_lahir'] ?? '';
$jenis_kelamin = $_POST['jenis_kelamin'] ?? '';
$kewarganegaraan = $_POST['kewarganegaraan'] ?? '';
$penambahan_datang_dari = $_POST['penambahan_datang_dari'] ?? '';
$penambahan_tanggal = empty($_POST['penambahan_tanggal']) ? null : $_POST['penambahan_tanggal'];
$pengurangan_pindah_ke = $_POST['pengurangan_pindah_ke'] ?? '';
$pengurangan_tanggal_pindah = empty($_POST['pengurangan_tanggal_pindah']) ? null : $_POST['pengurangan_tanggal_pindah'];
$pengurangan_meninggal_tanggal = empty($_POST['pengurangan_meninggal_tanggal']) ? null : $_POST['pengurangan_meninggal_tanggal'];
$keterangan = $_POST['keterangan'] ?? '';

// Validasi data (contoh sederhana)
if (empty($nama_lengkap) || empty($tempat_lahir) || empty($tanggal_lahir) || empty($jenis_kelamin) || empty($kewarganegaraan)) {
    echo '<script>';
    echo 'Swal.fire({
        title: "Gagal",
        text: "Data utama tidak boleh kosong!",
        icon: "error",
        confirmButtonColor: "#dc3545"
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = "?q=buku-mutasi&alert=gagal";
        }
    });';
    echo '</script>';
    exit();
}

// Query untuk memasukkan data ke dalam tabel mutasi
$query = "INSERT INTO mutasi 
          (nama_lengkap, tempat_lahir, tanggal_lahir, jenis_kelamin, kewarganegaraan, penambahan_datang_dari, penambahan_tanggal, pengurangan_pindah_ke, pengurangan_tanggal_pindah, pengurangan_meninggal_tanggal, keterangan) 
          VALUES 
          (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = mysqli_prepare($koneksi, $query);
if ($stmt === false) {
    die('Query preparation failed: ' . mysqli_error($koneksi));
}

// Bind parameter untuk mencegah SQL Injection
mysqli_stmt_bind_param($stmt, "sssssssssss", 
    $nama_lengkap, $tempat_lahir, $tanggal_lahir, $jenis_kelamin, $kewarganegaraan, 
    $penambahan_datang_dari, $penambahan_tanggal, $pengurangan_pindah_ke, 
    $pengurangan_tanggal_pindah, $pengurangan_meninggal_tanggal, $keterangan
);

// Eksekusi query dan tangani hasilnya
if (mysqli_stmt_execute($stmt)) {
    echo '<script>';
    echo 'Swal.fire({
        title: "Berhasil",
        text: "Data mutasi berhasil ditambahkan.",
        icon: "success",
        confirmButtonColor: "#28a745"
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = "?q=buku-mutasi";
        }
    });';
    echo '</script>';
} else {
    $error = mysqli_stmt_error($stmt);
    echo '<script>';
    echo 'Swal.fire({
        title: "Gagal",
        text: "Gagal menambahkan data mutasi. Error: ' . addslashes($error) . '",
        icon: "error",
        confirmButtonColor: "#dc3545"
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = "?q=buku-mutasi&alert=gagal";
        }
    });';
    echo '</script>';
}

// Tutup statement dan koneksi
mysqli_stmt_close($stmt);
mysqli_close($koneksi);
?>