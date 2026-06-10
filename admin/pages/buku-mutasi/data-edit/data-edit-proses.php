<?php
// Fungsi untuk memvalidasi format tanggal// Fungsi untuk validasi format tanggal
function validateDate($date, $format = 'Y-m-d') {
    $d = DateTime::createFromFormat($format, $date);
    return $d && $d->format($format) === $date;
}

// Mendapatkan data dari form
$id = $_POST['id'] ?? '';
$nama_lengkap = $_POST['nama_lengkap'] ?? '';
$tempat_lahir = $_POST['tempat_lahir'] ?? '';
$tanggal_lahir = validateDate($_POST['tanggal_lahir']) ? $_POST['tanggal_lahir'] : null;
$jenis_kelamin = $_POST['jenis_kelamin'] ?? '';
$kewarganegaraan = $_POST['kewarganegaraan'] ?? '';
$penambahan_datang_dari = $_POST['penambahan_datang_dari'] ?? '';
$penambahan_tanggal = validateDate($_POST['penambahan_tanggal']) ? $_POST['penambahan_tanggal'] : null;
$pengurangan_pindah_ke = $_POST['pengurangan_pindah_ke'] ?? '';
$pengurangan_tanggal_pindah = validateDate($_POST['pengurangan_tanggal_pindah']) ? $_POST['pengurangan_tanggal_pindah'] : null;
$pengurangan_meninggal_tanggal = validateDate($_POST['pengurangan_meninggal_tanggal']) ? $_POST['pengurangan_meninggal_tanggal'] : null;

// Validasi jika semua input tanggal tidak valid
if (!$tanggal_lahir && !$penambahan_tanggal && !$pengurangan_tanggal_pindah && !$pengurangan_meninggal_tanggal) {
    die('Error: Salah satu tanggal tidak valid.');
}

// Query untuk memperbarui data
$query = "UPDATE mutasi SET 
    nama_lengkap = ?, 
    tempat_lahir = ?, 
    tanggal_lahir = ?, 
    jenis_kelamin = ?, 
    kewarganegaraan = ?, 
    penambahan_datang_dari = ?, 
    penambahan_tanggal = ?, 
    pengurangan_pindah_ke = ?, 
    pengurangan_tanggal_pindah = ?, 
    pengurangan_meninggal_tanggal = ? 
    WHERE id = ?";

$stmt = mysqli_prepare($koneksi, $query);
if (!$stmt) {
    die('Query preparation failed: ' . mysqli_error($koneksi));
}

// Bind parameter
mysqli_stmt_bind_param(
    $stmt, 
    "ssssssssssi", 
    $nama_lengkap, 
    $tempat_lahir, 
    $tanggal_lahir, 
    $jenis_kelamin, 
    $kewarganegaraan, 
    $penambahan_datang_dari, 
    $penambahan_tanggal, 
    $pengurangan_pindah_ke, 
    $pengurangan_tanggal_pindah, 
    $pengurangan_meninggal_tanggal, 
    $id
);

// Eksekusi query
if (mysqli_stmt_execute($stmt)) {
    echo '<script>alert("Data berhasil diperbarui!"); window.location.href="?q=buku-mutasi";</script>';
} else {
    echo 'Gagal memperbarui data: ' . mysqli_stmt_error($stmt);
}

mysqli_stmt_close($stmt);
mysqli_close($koneksi);