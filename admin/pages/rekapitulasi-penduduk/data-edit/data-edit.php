<div class="main-panel">
    <div class="content-wrapper">
        <div class="page-header">
            <h3 class="page-title">
                <span class="page-title-icon bg-gradient-dark text-white me-2">
                    <i class="mdi mdi-home"></i>
                </span> Edit Rekapitulasi Penduduk
            </h3>
            <nav aria-label="breadcrumb">
                <ul class="breadcrumb">
                    <li class="breadcrumb-item active" aria-current="page">
                        <span></span>Overview <i
                            class="mdi mdi-alert-circle-outline icon-sm text-primary align-middle"></i>
                    </li>
                </ul>
            </nav>
        </div>
        <div class="row">
            <div class="col-lg-12">
                <div class="panel panel">
                    <div class="panel-body">
                        <div class="col-lg-12 grid-margin stretch-card">
                            <div class="card">
                                <div class="card-body">
                                    <?php
                                    $id = $_GET['id']; // Pastikan parameter 'id' tersedia
                                    $query = "SELECT id, nama_dusun, wni_awal_l, wni_awal_p, wna_awal_l, wna_awal_p, jumlah_kk_awal, jumlah_anggota_awal, jumlah_kk_akhir, jumlah_anggota_akhir, jumlah_jiwa_akhir, keterangan FROM rekapitulasi_penduduk WHERE id=?";
                                    $stmt = mysqli_prepare($koneksi, $query);

                                    if ($stmt) {
                                        mysqli_stmt_bind_param($stmt, "i", $id);
                                        mysqli_stmt_execute($stmt);
                                        mysqli_stmt_store_result($stmt);

                                        if (mysqli_stmt_num_rows($stmt) > 0) {
                                            // Ikat hasil ke variabel
                                            mysqli_stmt_bind_result($stmt, $id, $nama_dusun, $wni_awal_l, $wni_awal_p, $wna_awal_l, $wna_awal_p, $jumlah_kk_awal, $jumlah_anggota_awal, $jumlah_kk_akhir, $jumlah_anggota_akhir, $jumlah_jiwa_akhir, $keterangan);

                                            // Ambil data
                                            mysqli_stmt_fetch($stmt);
                                    ?>
                                    <form method="post" action="?q=rekapitulasi-penduduk-edit-proses"
                                        enctype="multipart/form-data">
                                        <input type="hidden" name="id" value="<?php echo $id; ?>">

                                        <div class="form-group">
                                            <label>Nama Dusun</label>
                                            <input type="text" class="form-control" name="nama_dusun"
                                                value="<?php echo $nama_dusun; ?>">
                                        </div>
                                        <div class="form-group">
                                            <label>WNI Awal Laki-Laki</label>
                                            <input type="number" class="form-control" name="wni_awal_l"
                                                value="<?php echo $wni_awal_l; ?>">
                                        </div>
                                        <div class="form-group">
                                            <label>WNI Awal Perempuan</label>
                                            <input type="number" class="form-control" name="wni_awal_p"
                                                value="<?php echo $wni_awal_p; ?>">
                                        </div>
                                        <div class="form-group">
                                            <label>WNA Awal Laki-Laki</label>
                                            <input type="number" class="form-control" name="wna_awal_l"
                                                value="<?php echo $wna_awal_l; ?>">
                                        </div>
                                        <div class="form-group">
                                            <label>WNA Awal Perempuan</label>
                                            <input type="number" class="form-control" name="wna_awal_p"
                                                value="<?php echo $wna_awal_p; ?>">
                                        </div>
                                        <div class="form-group">
                                            <label>Jumlah KK Awal</label>
                                            <input type="number" class="form-control" name="jumlah_kk_awal"
                                                value="<?php echo $jumlah_kk_awal; ?>">
                                        </div>
                                        <div class="form-group">
                                            <label>Jumlah Anggota Awal</label>
                                            <input type="number" class="form-control" name="jumlah_anggota_awal"
                                                value="<?php echo $jumlah_anggota_awal; ?>">
                                        </div>
                                        <div class="form-group">
                                            <label>Jumlah KK Akhir</label>
                                            <input type="number" class="form-control" name="jumlah_kk_akhir"
                                                value="<?php echo $jumlah_kk_akhir; ?>">
                                        </div>
                                        <div class="form-group">
                                            <label>Jumlah Anggota Akhir</label>
                                            <input type="number" class="form-control" name="jumlah_anggota_akhir"
                                                value="<?php echo $jumlah_anggota_akhir; ?>">
                                        </div>
                                        <div class="form-group">
                                            <label>Jumlah Jiwa Akhir</label>
                                            <input type="number" class="form-control" name="jumlah_jiwa_akhir"
                                                value="<?php echo $jumlah_jiwa_akhir; ?>">
                                        </div>
                                        <div class="form-group">
                                            <label>Keterangan</label>
                                            <textarea class="form-control" name="keterangan"
                                                rows="4"><?php echo $keterangan; ?></textarea>
                                        </div>
                                        <div class="form-group">
                                            <button type="submit" class="btn btn-primary">Simpan</button>
                                            <a href="?q=rekapitulasi" class="btn btn-secondary">Batal</a>
                                        </div>
                                    </form>

                                    <?php
                                        } else {
                                            echo "Data tidak ditemukan.";
                                        }

                                        mysqli_stmt_close($stmt);
                                    } else {
                                        echo "Error: " . mysqli_error($koneksi);
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>