<div class="main-panel">
    <div class="content-wrapper">
        <div class="page-header">
            <h3 class="page-title">
                <span class="page-title-icon bg-gradient-dark text-white me-2">
                    <i class="mdi mdi-home"></i>
                </span> Edit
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
                                    $query = "SELECT id, nama_lengkap, tempat_lahir, tanggal_lahir, jenis_kelamin, kewarganegaraan, penambahan_datang_dari, penambahan_tanggal, pengurangan_pindah_ke, pengurangan_tanggal_pindah, pengurangan_meninggal_tanggal FROM mutasi WHERE id=?";
                                    $stmt = mysqli_prepare($koneksi, $query);

                                    if ($stmt) {
                                        mysqli_stmt_bind_param($stmt, "i", $id);
                                        mysqli_stmt_execute($stmt);
                                        mysqli_stmt_store_result($stmt);

                                        if (mysqli_stmt_num_rows($stmt) > 0) {
                                            // Ikat hasil ke variabel
                                            mysqli_stmt_bind_result($stmt, $id, $nama_lengkap, $tempat_lahir, $tanggal_lahir, $jenis_kelamin, $kewarganegaraan, $penambahan_datang_dari, $penambahan_tanggal, $pengurangan_pindah_ke, $pengurangan_tanggal_pindah, $pengurangan_meninggal_tanggal);

                                            // Ambil data
                                            mysqli_stmt_fetch($stmt);
                                    ?>
                                            <form method="post" action="?q=mutasi-data-edit-proses"
                                                enctype="multipart/form-data">
                                                <input type="hidden" name="id" value="<?php echo $id; ?>">

                                                <div class="form-group">
                                                    <label>Nama Lengkap</label>
                                                    <input type="text" class="form-control" name="nama_lengkap"
                                                        value="<?php echo $nama_lengkap; ?>">
                                                </div>
                                                <div class="form-group">
                                                    <label>Tempat Lahir</label>
                                                    <input type="text" class="form-control" name="tempat_lahir"
                                                        value="<?php echo $tempat_lahir; ?>">
                                                </div>
                                                <div class="form-group">
                                                    <label>Tanggal Lahir</label>
                                                    <input type="date" class="form-control" name="tanggal_lahir"
                                                        value="<?php echo $tanggal_lahir; ?>">
                                                </div>
                                                <div class="form-group">
                                                    <label>Jenis Kelamin</label>
                                                    <input type="text" class="form-control" name="jenis_kelamin"
                                                        value="<?php echo $jenis_kelamin; ?>">
                                                </div>
                                                <div class="form-group">
                                                    <label>Kewarganegaraan</label>
                                                    <input type="text" class="form-control" name="kewarganegaraan"
                                                        value="<?php echo $kewarganegaraan; ?>">
                                                </div>
                                                <div class="form-group">
                                                    <label>Penambahan Datang Dari</label>
                                                    <input type="text" class="form-control" name="penambahan_datang_dari"
                                                        value="<?php echo $penambahan_datang_dari; ?>">
                                                </div>
                                                <div class="form-group">
                                                    <label>Penambahan Tanggal</label>
                                                    <input type="date" class="form-control" name="penambahan_tanggal"
                                                        value="<?php echo $penambahan_tanggal; ?>">
                                                </div>
                                                <div class="form-group">
                                                    <label>Pengurangan Pindah Ke</label>
                                                    <input type="text" class="form-control" name="pengurangan_pindah_ke"
                                                        value="<?php echo $pengurangan_pindah_ke; ?>">
                                                </div>
                                                <div class="form-group">
                                                    <label>Pengurangan Tanggal Pindah</label>
                                                    <input type="date" class="form-control" name="pengurangan_tanggal_pindah"
                                                        value="<?php echo $pengurangan_tanggal_pindah; ?>">
                                                </div>
                                                <div class="form-group">
                                                    <label>Pengurangan Meninggal Tanggal</label>
                                                    <input type="date" class="form-control" name="pengurangan_meninggal_tanggal"
                                                        value="<?php echo $pengurangan_meninggal_tanggal; ?>">
                                                </div>
                                                <div class="form-group">
                                                    <button type="submit" class="btn btn-primary">Simpan</button>
                                                    <a href="?q=mutasi" class="btn btn-secondary">Batal</a>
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