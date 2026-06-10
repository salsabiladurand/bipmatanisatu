<?php
// Pastikan koneksi ke database telah dibuat sebelumnya
if (!isset($koneksi)) {
    die('Error: Koneksi database tidak ditemukan.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil dan validasi data dari form
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $nama_dusun = isset($_POST['nama_dusun']) ? htmlspecialchars(trim($_POST['nama_dusun']), ENT_QUOTES) : '';
    $wni_awal_l = isset($_POST['wni_awal_l']) ? intval($_POST['wni_awal_l']) : 0;
    $wni_awal_p = isset($_POST['wni_awal_p']) ? intval($_POST['wni_awal_p']) : 0;
    $wna_awal_l = isset($_POST['wna_awal_l']) ? intval($_POST['wna_awal_l']) : 0;
    $wna_awal_p = isset($_POST['wna_awal_p']) ? intval($_POST['wna_awal_p']) : 0;
    $jumlah_kk_awal = isset($_POST['jumlah_kk_awal']) ? intval($_POST['jumlah_kk_awal']) : 0;
    $jumlah_anggota_awal = isset($_POST['jumlah_anggota_awal']) ? intval($_POST['jumlah_anggota_awal']) : 0;
    $jumlah_kk_akhir = isset($_POST['jumlah_kk_akhir']) ? intval($_POST['jumlah_kk_akhir']) : 0;
    $jumlah_anggota_akhir = isset($_POST['jumlah_anggota_akhir']) ? intval($_POST['jumlah_anggota_akhir']) : 0;
    $jumlah_jiwa_akhir = isset($_POST['jumlah_jiwa_akhir']) ? intval($_POST['jumlah_jiwa_akhir']) : 0;
    $keterangan = isset($_POST['keterangan']) ? htmlspecialchars(trim($_POST['keterangan']), ENT_QUOTES) : '';

    // Validasi data wajib
    if (empty($id) || empty($nama_dusun)) {
        die('Error: Data tidak lengkap. Pastikan semua field wajib diisi.');
    }

    // Query untuk memperbarui data
    $query = "UPDATE rekapitulasi_penduduk SET 
        nama_dusun = ?, 
        wni_awal_l = ?, 
        wni_awal_p = ?, 
        wna_awal_l = ?, 
        wna_awal_p = ?, 
        jumlah_kk_awal = ?, 
        jumlah_anggota_awal = ?, 
        jumlah_kk_akhir = ?, 
        jumlah_anggota_akhir = ?, 
        jumlah_jiwa_akhir = ?, 
        keterangan = ? 
        WHERE id = ?";

    // Siapkan query
    $stmt = mysqli_prepare($koneksi, $query);
    if ($stmt) {
        // Bind parameter ke query
        mysqli_stmt_bind_param(
            $stmt, 
            "siiiiiiiiisi", 
            $nama_dusun, 
            $wni_awal_l, 
            $wni_awal_p, 
            $wna_awal_l, 
            $wna_awal_p, 
            $jumlah_kk_awal, 
            $jumlah_anggota_awal, 
            $jumlah_kk_akhir, 
            $jumlah_anggota_akhir, 
            $jumlah_jiwa_akhir, 
            $keterangan, 
            $id
        );

        // Eksekusi query
        if (mysqli_stmt_execute($stmt)) {
            echo "<script>
                Swal.fire({
                    title: 'Berhasil!',
                    text: 'Data berhasil diperbarui!',
                    icon: 'success',
                    confirmButtonText: 'OK'
                }).then(() => {
                    window.location.href='?q=rekapitulasi_penduduk';
                });
            </script>";
        } else {
            echo "<script>
                Swal.fire({
                    title: 'Gagal!',
                    text: 'Gagal memperbarui data: " . mysqli_stmt_error($stmt) . "',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
            </script>";
        }

        // Tutup statement
        mysqli_stmt_close($stmt);
    } else {
        echo "<script>
            Swal.fire({
                title: 'Error!',
                text: 'Gagal menyiapkan query: " . mysqli_error($koneksi) . "',
                icon: 'error',
                confirmButtonText: 'OK'
            });
        </script>";
    }

    // Tutup koneksi
    mysqli_close($koneksi);
} else {
    echo "<script>
        Swal.fire({
            title: 'Error!',
            text: 'Akses tidak diizinkan.',
            icon: 'error',
            confirmButtonText: 'OK'
        });
    </script>";
}
?>