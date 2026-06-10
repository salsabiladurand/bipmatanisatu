<?php
include '../conf/conf.php';

$query = isset($_GET['query']) ? $_GET['query'] : '';
$searchResults = [];

// Menampilkan data tanpa pencarian jika tidak ada query
$penduduk = mysqli_query($koneksi, "SELECT * FROM rekapitulasi_penduduk ORDER BY id DESC");

if (!$penduduk) {
    die(mysqli_error($koneksi)); // Tampilkan pesan kesalahan
}

while ($p = mysqli_fetch_assoc($penduduk)) {
    $searchResults[] = $p;
}

// Fungsi untuk melakukan pencarian sequential search
// Fungsi untuk melakukan pencarian sequential search
function sequentialSearch($array, $query)
{
    $results = [];

    foreach ($array as $item) {
        if (
            strpos(strtolower($item['nama_lengkap']), strtolower($query)) !== false ||
            strpos(strtolower($item['keterangan']), strtolower($query)) !== false
        ) {
            // Menghitung persentase kemiripan
            similar_text(strtolower($item['nama_lengkap']), strtolower($query), $percentName);
            similar_text(strtolower($item['keterangan']), strtolower($query), $percentKeterangan);
            $item['similarity'] = max($percentName, $percentKeterangan);

            $results[] = $item;
        }
    }

    return $results;
}

// Lakukan pencarian sequential search jika ada query
if (!empty($query)) {
    $searchResults = sequentialSearch($searchResults, $query);
}
?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="main-panel">
    <div class="content-wrapper">
        <div class="page-header">
            <h3 class="page-title">
                <span class="page-title-icon bg-gradient-primary text-white me-2">
                    <i class="mdi mdi-home"></i>
                </span> Rekapitulas Penduduk
            </h3>
            <nav aria-label="breadcrumb">
                <ul class="breadcrumb">
                    <li class="breadcrumb-item active" aria-current="page">
                        <!-- <span></span>Overview <i
                            class="mdi mdi-alert-circle-outline icon-sm text-primary align-middle"></i>
                    </li> -->
                </ul>
            </nav>
        </div>
        <div class="container-fluid">
            <div class="panel panel">
                <div class="panel-body">

                    <div class="container-fluid">
                        <div class="panel panel">
                            <div class="panel-body">
                                <div class="pull-right">
                                    <a href="#" class="btn btn-primary" style="margin-bottom: 20px;" data-toggle="modal"
                                        data-target="#tambahPendudukModal">
                                        <i class="fa fa-plus"></i> Tambah
                                    </a>
                                </div>
                                <div class="col-lg-12 grid-margin stretch-card">
                                    <div class="card">
                                        <div class="card-body">
                                            <!-- Form pencarian -->
                                            <form method="get" action="" id="search-form">
                                                <div class="row">
                                                    <div class="col-lg-11">
                                                        <div class="form-group">
                                                            <label>Cari</label>
                                                            <input type="text" class="form-control-cari" name="query"
                                                                value="<?php echo htmlspecialchars($query); ?>"
                                                                placeholder="Kata Kunci">
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-1">
                                                        <br>
                                                        <button type="submit" class="btn-cari">
                                                            <i class="fas fa-search"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </form>
                                            <!-- Tabel data -->
                                            <div class="table-responsive">
                                                <table id="table"
                                                    class="table table-bordered table-striped table-hover table-datatable">
                                                    <thead>
                                                        <tr>
                                                            <th>No</th>
                                                            <th>Nama Dusun</th>
                                                            <th>WNI Awal Laki-laki</th>
                                                            <th>WNI Awal Perempuan</th>
                                                            <th>WNA Awal Laki-laki</th>
                                                            <th>WNA Awal Perempuan</th>
                                                            <th>Jumlah KK Awal</th>
                                                            <th>Jumlah Anggota Awal</th>
                                                            <th>WNI Lahir Laki-laki</th>
                                                            <th>WNI Lahir Perempuan</th>
                                                            <th>WNA Lahir Laki-laki</th>
                                                            <th>WNA Lahir Perempuan</th>
                                                            <th>WNI Datang Laki-laki</th>
                                                            <th>WNI Datang Perempuan</th>
                                                            <th>WNA Datang Laki-laki</th>
                                                            <th>WNA Datang Perempuan</th>
                                                            <th>WNI Meninggal Laki-laki</th>
                                                            <th>WNI Meninggal Perempuan</th>
                                                            <th>WNA Meninggal Laki-laki</th>
                                                            <th>WNA Meninggal Perempuan</th>
                                                            <th>WNI Pindah Laki-laki</th>
                                                            <th>WNI Pindah Perempuan</th>
                                                            <th>WNA Pindah Laki-laki</th>
                                                            <th>WNA Pindah Perempuan</th>
                                                            <th>Jumlah KK Akhir</th>
                                                            <th>Jumlah Anggota Akhir</th>
                                                            <th>Jumlah Jiwa Akhir</th>
                                                            <th>Keterangan</th>
                                                            <th class="text-center" width="10%">OPSI</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php
                                                        // Mengambil hasil pencarian atau data yang akan ditampilkan
                                                        if (!empty($searchResults)) {
                                                            $no = 1;
                                                            foreach ($searchResults as $data) {
                                                        ?>
                                                                <tr>
                                                                    <td><?php echo $no++; ?></td>
                                                                    <td><?php echo htmlspecialchars($data['nama_dusun']); ?>
                                                                    </td>
                                                                    <td><?php echo htmlspecialchars($data['wni_awal_l']); ?>
                                                                    </td>
                                                                    <td><?php echo htmlspecialchars($data['wni_awal_p']); ?>
                                                                    </td>
                                                                    <td><?php echo htmlspecialchars($data['wna_awal_l']); ?>
                                                                    </td>
                                                                    <td><?php echo htmlspecialchars($data['wna_awal_p']); ?>
                                                                    </td>
                                                                    <td><?php echo htmlspecialchars($data['jumlah_kk_awal']); ?>
                                                                    </td>
                                                                    <td><?php echo htmlspecialchars($data['jumlah_anggota_awal']); ?>
                                                                    </td>
                                                                    <td><?php echo htmlspecialchars($data['wni_lahir_l']); ?>
                                                                    </td>
                                                                    <td><?php echo htmlspecialchars($data['wni_lahir_p']); ?>
                                                                    </td>
                                                                    <td><?php echo htmlspecialchars($data['wna_lahir_l']); ?>
                                                                    </td>
                                                                    <td><?php echo htmlspecialchars($data['wna_lahir_p']); ?>
                                                                    </td>
                                                                    <td><?php echo htmlspecialchars($data['wni_datang_l']); ?>
                                                                    </td>
                                                                    <td><?php echo htmlspecialchars($data['wni_datang_p']); ?>
                                                                    </td>
                                                                    <td><?php echo htmlspecialchars($data['wna_datang_l']); ?>
                                                                    </td>
                                                                    <td><?php echo htmlspecialchars($data['wna_datang_p']); ?>
                                                                    </td>
                                                                    <td><?php echo htmlspecialchars($data['wni_meninggal_l']); ?>
                                                                    </td>
                                                                    <td><?php echo htmlspecialchars($data['wni_meninggal_p']); ?>
                                                                    </td>
                                                                    <td><?php echo htmlspecialchars($data['wna_meninggal_l']); ?>
                                                                    </td>
                                                                    <td><?php echo htmlspecialchars($data['wna_meninggal_p']); ?>
                                                                    </td>
                                                                    <td><?php echo htmlspecialchars($data['wni_pindah_l']); ?>
                                                                    </td>
                                                                    <td><?php echo htmlspecialchars($data['wni_pindah_p']); ?>
                                                                    </td>
                                                                    <td><?php echo htmlspecialchars($data['wna_pindah_l']); ?>
                                                                    </td>
                                                                    <td><?php echo htmlspecialchars($data['wna_pindah_p']); ?>
                                                                    </td>
                                                                    <td><?php echo htmlspecialchars($data['jumlah_kk_akhir']); ?>
                                                                    </td>
                                                                    <td><?php echo htmlspecialchars($data['jumlah_anggota_akhir']); ?>
                                                                    </td>
                                                                    <td><?php echo htmlspecialchars($data['jumlah_jiwa_akhir']); ?>
                                                                    </td>
                                                                    <td><?php echo htmlspecialchars($data['keterangan'] ?? '-'); ?>
                                                                    </td>
                                                                    <td class="text-center">
                                                                        <div class="btn-group">
                                                                            <a href="?q=rekapitulasi-penduduk-edit&id=<?php echo $data['id']; ?>"
                                                                                class="btn btn-default"><i
                                                                                    class="fa fa-wrench"></i></a>
                                                                            <a href="#" class="btn btn-default"
                                                                                data-toggle="modal"
                                                                                data-target="#hapusMutasiModal"
                                                                                data-id="<?php echo $data['id']; ?>">
                                                                                <i class="fa fa-trash"></i>
                                                                            </a>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                            <?php
                                                            }
                                                        } else {
                                                            ?>
                                                            <tr>
                                                                <td colspan="26">Tidak ada hasil yang ditemukan untuk
                                                                    '<?php echo htmlspecialchars($query); ?>'</td>
                                                            </tr>
                                                        <?php
                                                        }
                                                        ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <!-- Modal Tambah mutasi -->
        <div class="modal fade" id="tambahPendudukModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
            aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Tambah Data Mutasi</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form action="?q=rekapitulasi-penduduk-aksi" method="POST">
                            <h3>Form Input Data Rekapitulasi</h3>
                            <div class="form-group">
                                <label for="nama_dusun">Nama Dusun/Lingkungan</label>
                                <input type="text" class="form-control" name="nama_dusun" id="nama_dusun" required>
                            </div>

                            <h4>Jumlah Penduduk Awal Bulan</h4>
                            <div class="form-group">
                                <label for="wni_awal_l">WNI Laki-Laki</label>
                                <input type="number" class="form-control" name="wni_awal_l" required>
                            </div>
                            <div class="form-group">
                                <label for="wni_awal_p">WNI Perempuan</label>
                                <input type="number" class="form-control" name="wni_awal_p" required>
                            </div>
                            <div class="form-group">
                                <label for="wna_awal_l">WNA Laki-Laki</label>
                                <input type="number" class="form-control" name="wna_awal_l" required>
                            </div>
                            <div class="form-group">
                                <label for="wna_awal_p">WNA Perempuan</label>
                                <input type="number" class="form-control" name="wna_awal_p" required>
                            </div>
                            <div class="form-group">
                                <label for="jumlah_kk_awal">Jumlah KK Awal</label>
                                <input type="number" class="form-control" name="jumlah_kk_awal" required>
                            </div>
                            <div class="form-group">
                                <label for="jumlah_anggota_awal">Jumlah Anggota Keluarga Awal</label>
                                <input type="number" class="form-control" name="jumlah_anggota_awal" required>
                            </div>

                            <h4>Tambahan Bulan Ini</h4>
                            <!-- Data Lahir -->
                            <div class="form-group">
                                <label for="wni_lahir_l">WNI Lahir Laki-Laki</label>
                                <input type="number" class="form-control" name="wni_lahir_l" required>
                            </div>
                            <div class="form-group">
                                <label for="wni_lahir_p">WNI Lahir Perempuan</label>
                                <input type="number" class="form-control" name="wni_lahir_p" required>
                            </div>
                            <div class="form-group">
                                <label for="wna_lahir_l">WNA Lahir Laki-Laki</label>
                                <input type="number" class="form-control" name="wna_lahir_l" required>
                            </div>
                            <div class="form-group">
                                <label for="wna_lahir_p">WNA Lahir Perempuan</label>
                                <input type="number" class="form-control" name="wna_lahir_p" required>
                            </div>

                            <!-- Data Datang -->
                            <div class="form-group">
                                <label for="wni_datang_l">WNI Datang Laki-Laki</label>
                                <input type="number" class="form-control" name="wni_datang_l" required>
                            </div>
                            <div class="form-group">
                                <label for="wni_datang_p">WNI Datang Perempuan</label>
                                <input type="number" class="form-control" name="wni_datang_p" required>
                            </div>
                            <div class="form-group">
                                <label for="wna_datang_l">WNA Datang Laki-Laki</label>
                                <input type="number" class="form-control" name="wna_datang_l" required>
                            </div>
                            <div class="form-group">
                                <label for="wna_datang_p">WNA Datang Perempuan</label>
                                <input type="number" class="form-control" name="wna_datang_p" required>
                            </div>

                            <h4>Pengurangan Bulan Ini</h4>
                            <!-- Data Meninggal -->
                            <div class="form-group">
                                <label for="wni_meninggal_l">WNI Meninggal Laki-Laki</label>
                                <input type="number" class="form-control" name="wni_meninggal_l" required>
                            </div>
                            <div class="form-group">
                                <label for="wni_meninggal_p">WNI Meninggal Perempuan</label>
                                <input type="number" class="form-control" name="wni_meninggal_p" required>
                            </div>
                            <div class="form-group">
                                <label for="wna_meninggal_l">WNA Meninggal Laki-Laki</label>
                                <input type="number" class="form-control" name="wna_meninggal_l" required>
                            </div>
                            <div class="form-group">
                                <label for="wna_meninggal_p">WNA Meninggal Perempuan</label>
                                <input type="number" class="form-control" name="wna_meninggal_p" required>
                            </div>

                            <!-- Data Pindah -->
                            <div class="form-group">
                                <label for="wni_pindah_l">WNI Pindah Laki-Laki</label>
                                <input type="number" class="form-control" name="wni_pindah_l" required>
                            </div>
                            <div class="form-group">
                                <label for="wni_pindah_p">WNI Pindah Perempuan</label>
                                <input type="number" class="form-control" name="wni_pindah_p" required>
                            </div>
                            <div class="form-group">
                                <label for="wna_pindah_l">WNA Pindah Laki-Laki</label>
                                <input type="number" class="form-control" name="wna_pindah_l" required>
                            </div>
                            <div class="form-group">
                                <label for="wna_pindah_p">WNA Pindah Perempuan</label>
                                <input type="number" class="form-control" name="wna_pindah_p" required>
                            </div>

                            <h4>Jumlah Penduduk Akhir Bulan</h4>
                            <div class="form-group">
                                <label for="jumlah_kk_akhir">Jumlah KK Akhir</label>
                                <input type="number" class="form-control" name="jumlah_kk_akhir" required>
                            </div>
                            <div class="form-group">
                                <label for="jumlah_anggota_akhir">Jumlah Anggota Keluarga Akhir</label>
                                <input type="number" class="form-control" name="jumlah_anggota_akhir" required>
                            </div>
                            <div class="form-group">
                                <label for="jumlah_jiwa_akhir">Jumlah Jiwa Akhir</label>
                                <input type="number" class="form-control" name="jumlah_jiwa_akhir" required>
                            </div>

                            <div class="form-group">
                                <label for="keterangan">Keterangan</label>
                                <textarea class="form-control" name="keterangan"></textarea>
                            </div>

                            <button type="submit" class="btn btn-success">Simpan Data</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>



        <!-- Modal Hapus Penduduk -->
        <div class="modal fade" id="hapusMutasiModal" tabindex="-1" role="dialog"
            aria-labelledby="hapusMutasiPendudukModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="hapusMutasiPendudukModalLabel">Hapus Penduduk</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        Apakah Anda yakin ingin menghapus data ini?
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                        <a id="hapusMutasiPendudukBtn" href="#" class="btn btn-danger">Hapus</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).on('click', '[data-toggle="modal"][data-target="#hapusMutasiModal"]', function() {
        var pendudukId = $(this).data('id');
        $('#hapusMutasiPendudukBtn').attr('href', '?q=rekapitulasi-penduduk-hapus&id=' + pendudukId);
    });

    // Menggunakan SweetAlert untuk memberikan umpan balik yang lebih baik
    function showAlert(type, message) {
        Swal.fire({
            icon: type,
            title: type === 'success' ? 'Sukses' : 'Gagal',
            text: message,
            confirmButtonText: 'OK'
        });
    }

    <?php
    if (isset($_GET['alert'])) {
        if ($_GET['alert'] == 'sukses') {
            echo "showAlert('success', 'Penduduk berhasil ditambahkan atau dihapus.');";
        } else if ($_GET['alert'] == 'gagal') {
            echo "showAlert('error', 'Terjadi kesalahan saat menambahkan atau menghapus penduduk.');";
        }
    }
    ?>
</script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Menangkap formulir pencarian
        var searchForm = document.getElementById('search-form');

        // Menambahkan event listener untuk meng-handle submit form
        searchForm.addEventListener('submit', function(event) {
            event.preventDefault(); // Menghentikan pengiriman formulir biasa

            // Mendapatkan nilai input query
            var queryInput = document.querySelector('input[name="query"]');
            var queryValue = queryInput.value;

            // Lakukan validasi apakah query tidak kosong
            if (queryValue.trim() !== '') {
                // Redirect atau lakukan apa yang dibutuhkan dengan query
                window.location.href = '?q=rekapitulasi_penduduk&query=' + encodeURIComponent(queryValue);
            } else {
                // Tambahkan logika atau tampilkan pesan kesalahan jika diperlukan
                alert('Masukkan kata kunci untuk melakukan pencarian.');
            }
        });
    });
</script>