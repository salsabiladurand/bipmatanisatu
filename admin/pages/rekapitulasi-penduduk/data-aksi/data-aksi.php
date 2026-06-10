<?php
// Menyiapkan query untuk memasukkan data ke tabel rekapitulasi_penduduk
$query = "INSERT INTO rekapitulasi_penduduk 
    (nama_dusun, wni_awal_l, wni_awal_p, wna_awal_l, wna_awal_p, jumlah_kk_awal, jumlah_anggota_awal, 
     wni_lahir_l, wni_lahir_p, wna_lahir_l, wna_lahir_p, wni_datang_l, wni_datang_p, wna_datang_l, 
     wna_datang_p, wni_meninggal_l, wni_meninggal_p, wna_meninggal_l, wna_meninggal_p, wni_pindah_l, 
     wni_pindah_p, wna_pindah_l, wna_pindah_p, jumlah_kk_akhir, jumlah_anggota_akhir, jumlah_jiwa_akhir, keterangan) 
    VALUES 
    (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

// Menyiapkan statement untuk mencegah SQL Injection
$stmt = mysqli_prepare($koneksi, $query);
if ($stmt === false) {
    die('Query preparation failed: ' . mysqli_error($koneksi));
}

// Bind parameter untuk mencegah SQL Injection
mysqli_stmt_bind_param($stmt, "sssssssssssssssssssssssssss", 
    $nama_dusun, $wni_awal_l, $wni_awal_p, $wna_awal_l, $wna_awal_p, $jumlah_kk_awal, $jumlah_anggota_awal, 
    $wni_lahir_l, $wni_lahir_p, $wna_lahir_l, $wna_lahir_p, $wni_datang_l, $wni_datang_p, $wna_datang_l, 
    $wna_datang_p, $wni_meninggal_l, $wni_meninggal_p, $wna_meninggal_l, $wna_meninggal_p, $wni_pindah_l, 
    $wni_pindah_p, $wna_pindah_l, $wna_pindah_p, $jumlah_kk_akhir, $jumlah_anggota_akhir, $jumlah_jiwa_akhir, 
    $keterangan
);

// Mengambil data dari form atau input yang diinginkan
$nama_dusun = $_POST['nama_dusun']; 
$wni_awal_l = $_POST['wni_awal_l'];
$wni_awal_p = $_POST['wni_awal_p'];
$wna_awal_l = $_POST['wna_awal_l'];
$wna_awal_p = $_POST['wna_awal_p'];
$jumlah_kk_awal = $_POST['jumlah_kk_awal'];
$jumlah_anggota_awal = $_POST['jumlah_anggota_awal'];
$wni_lahir_l = $_POST['wni_lahir_l'];
$wni_lahir_p = $_POST['wni_lahir_p'];
$wna_lahir_l = $_POST['wna_lahir_l'];
$wna_lahir_p = $_POST['wna_lahir_p'];
$wni_datang_l = $_POST['wni_datang_l'];
$wni_datang_p = $_POST['wni_datang_p'];
$wna_datang_l = $_POST['wna_datang_l'];
$wna_datang_p = $_POST['wna_datang_p'];
$wni_meninggal_l = $_POST['wni_meninggal_l'];
$wni_meninggal_p = $_POST['wni_meninggal_p'];
$wna_meninggal_l = $_POST['wna_meninggal_l'];
$wna_meninggal_p = $_POST['wna_meninggal_p'];
$wni_pindah_l = $_POST['wni_pindah_l'];
$wni_pindah_p = $_POST['wni_pindah_p'];
$wna_pindah_l = $_POST['wna_pindah_l'];
$wna_pindah_p = $_POST['wna_pindah_p'];
$jumlah_kk_akhir = $_POST['jumlah_kk_akhir'];
$jumlah_anggota_akhir = $_POST['jumlah_anggota_akhir'];
$jumlah_jiwa_akhir = $_POST['jumlah_jiwa_akhir'];
$keterangan = $_POST['keterangan'];

// Eksekusi query dan tangani hasilnya
if (mysqli_stmt_execute($stmt)) {
    echo '<script>';
    echo 'Swal.fire({
        title: "Berhasil",
        text: "Data rekapitulasi penduduk berhasil ditambahkan.",
        icon: "success",
        confirmButtonColor: "#28a745"
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = "?q=rekapitulasi-penduduk";
        }
    });';
    echo '</script>';
} else {
    $error = mysqli_stmt_error($stmt);
    echo '<script>';
    echo 'Swal.fire({
        title: "Gagal",
        text: "Gagal menambahkan data rekapitulasi penduduk. Error: ' . addslashes($error) . '",
        icon: "error",
        confirmButtonColor: "#dc3545"
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = "?q=rekapitulasi-penduduk&alert=gagal";
        }
    });';
    echo '</script>';
}

// Tutup statement dan koneksi
mysqli_stmt_close($stmt);
mysqli_close($koneksi);
?>