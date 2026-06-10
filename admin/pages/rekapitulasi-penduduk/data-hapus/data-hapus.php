<?php
include '../conf/conf.php';

$id = mysqli_real_escape_string($koneksi, $_GET['id']);

// Ambil data petugas
$data = mysqli_query($koneksi, "SELECT * FROM rekapitulasi_penduduk WHERE id='$id'");
if ($data && mysqli_num_rows($data) > 0) {
    $d = mysqli_fetch_assoc($data);
    // $foto = $d['petugas_foto'];

    // // Hapus foto jika ada
    // if (!empty($foto) && file_exists("../gambar/petugas/$foto")) {
    //     unlink("../gambar/petugas/$foto");
    // }

    // Hapus data dari database
    $result = mysqli_query($koneksi, "DELETE FROM rekapitulasi_penduduk WHERE id='$id'");
    if ($result) {
        echo '<script>';
        echo 'Swal.fire({
            title: "Berhasil",
            text: "Data berhasil dihapus.",
            icon: "success",
            confirmButtonColor: "#28a745"
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = "?q=rekapitulasi-penduduk&alert=hapus_berhasil";
            }
        });';
        echo '</script>';
    } else {
        $error = mysqli_error($koneksi);
        echo '<script>';
        echo 'Swal.fire({
            title: "Gagal",
            text: "Gagal menghapus data. Error: ' . $error . '",
            icon: "error",
            confirmButtonColor: "#dc3545"
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = "?q=rekapitulasi-penduduk";
            }
        });';
        echo '</script>';
    }
} else {
    echo '<script>';
    echo 'Swal.fire({
        title: "Gagal",
        text: "Data tidak ditemukan.",
        icon: "error",
        confirmButtonColor: "#dc3545"
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = "?q=rakapitulasi-penduduk";
        }
    });';
    echo '</script>';
}
?>