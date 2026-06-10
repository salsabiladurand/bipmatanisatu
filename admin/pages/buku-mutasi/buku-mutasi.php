<?php
include '../conf/conf.php';

$query = isset($_GET['query']) ? $_GET['query'] : '';
$searchResults = [];

// Menampilkan data tanpa pencarian jika tidak ada query
$penduduk = mysqli_query($koneksi, "SELECT * FROM mutasi ORDER BY id DESC");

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

<div class="main-panel">
    <div class="content-wrapper">
        <div class="page-header">
            <h3 class="page-title">
                <span class="page-title-icon bg-gradient-primary text-white me-2">
                    <i class="mdi mdi-home"></i>
                </span> Buku Mutasi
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
                    <div class="pull-right">
                        <a href="#" class="btn btn-primary" style="margin-bottom: 20px;" data-toggle="modal"
                            data-target="#tambahPendudukModal">
                            <i class="fa fa-plus"></i> Tambah
                        </a>
                    </div>
                    <div class="col-lg-12 grid-margin stretch-card">
                        <div class="card">
                            <div class="card-body">
                                <!-- <h4 class="card-title">Bordered table</h4>
                                <p class="card-description"> Add class <code>.table-bordered</code></p> -->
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
                                <div class="table-responsive">
                                    <table id="table"
                                        class="table table-bordered table-striped table-hover table-datatable">
                                        <thead>
                                            <tr>
                                                <th width="1%">No</th>
                                                <th>Nama Lengkap</th>
                                                <th>Tempat Lahir</th>
                                                <th>Tanggal Lahir</th>
                                                <th>Jenis Kelamin</th>
                                                <th>Kewarganegaraan</th>
                                                <th>Datang Dari</th>
                                                <th>Tanggal Penambahan</th>
                                                <th>Pindah Ke</th>
                                                <th>Tanggal Pindah</th>
                                                <th>Tanggal Meninggal</th>
                                                <th>Keterangan</th>
                                                <th>Similarity (%)</th>
                                                <th class="text-center" width="10%">OPSI</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            if (!empty($searchResults)) {
                                                $no = 1;
                                                foreach ($searchResults as $m) {
                                            ?>
                                                    <tr>
                                                        <td><?php echo $no++; ?></td>
                                                        <td><?php echo htmlspecialchars($m['nama_lengkap']); ?></td>
                                                        <td><?php echo htmlspecialchars($m['tempat_lahir']); ?></td>
                                                        <td><?php echo htmlspecialchars($m['tanggal_lahir']); ?></td>
                                                        <td><?php echo htmlspecialchars($m['jenis_kelamin']); ?></td>
                                                        <td><?php echo htmlspecialchars($m['kewarganegaraan']); ?></td>
                                                        <td><?php echo htmlspecialchars($m['penambahan_datang_dari'] ?? '-'); ?>
                                                        </td>
                                                        <td><?php echo htmlspecialchars($m['penambahan_tanggal'] ?? '-'); ?>
                                                        </td>
                                                        <td><?php echo htmlspecialchars($m['pengurangan_pindah_ke'] ?? '-'); ?>
                                                        </td>
                                                        <td><?php echo htmlspecialchars($m['pengurangan_tanggal_pindah'] ?? '-'); ?>
                                                        </td>
                                                        <td><?php echo htmlspecialchars($m['pengurangan_meninggal_tanggal'] ?? '-'); ?>
                                                        </td>
                                                        <td><?php echo htmlspecialchars($m['keterangan'] ?? '-'); ?></td>
                                                        <td><?php echo isset($m['similarity']) ? number_format($m['similarity'], 2) : '0.00'; ?>
                                                        </td>
                                                        <td class="text-center">
                                                            <div class="btn-group">
                                                                <a href="?q=mutasi-data-edit&id=<?php echo $m['id']; ?>"
                                                                    class="btn btn-default"><i class="fa fa-wrench"></i></a>
                                                                <a href="#" class="btn btn-default" data-toggle="modal"
                                                                    data-target="#hapusMutasiModal"
                                                                    data-id="<?php echo $m['id']; ?>">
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
                                                    <td colspan="14">Tidak ada hasil yang ditemukan untuk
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
                        <form method="post" action="?q=mutasi-data-aksi" enctype="multipart/form-data">
                            <!-- Nama Lengkap -->
                            <div class="form-group">
                                <label>Nama Lengkap</label>
                                <input type="text" class="form-control" name="nama_lengkap" required="required"
                                    placeholder="Masukkan nama lengkap">
                            </div>
                            <!-- Tempat Lahir -->
                            <div class="form-group">
                                <label>Tempat Lahir</label>
                                <input type="text" class="form-control" name="tempat_lahir" required="required"
                                    placeholder="Masukkan tempat lahir">
                            </div>
                            <!-- Tanggal Lahir -->
                            <div class="form-group">
                                <label>Tanggal Lahir</label>
                                <input type="date" class="form-control" name="tanggal_lahir" required="required">
                            </div>
                            <!-- Jenis Kelamin -->
                            <div class="form-group">
                                <label>Jenis Kelamin</label>
                                <select class="form-control" name="jenis_kelamin" required="required">
                                    <option value="Laki-Laki">Laki-laki</option>
                                    <option value="Perempuan">Perempuan</option>
                                </select>
                            </div>
                            <!-- Kewarganegaraan -->
                            <div class="form-group">
                                <label>Kewarganegaraan</label>
                                <input type="text" class="form-control" name="kewarganegaraan" required="required"
                                    placeholder="Masukkan kewarganegaraan">
                            </div>
                            <!-- Penambahan: Datang Dari -->
                            <div class="form-group">
                                <label>Penambahan - Datang Dari</label>
                                <input type="text" class="form-control" name="penambahan_datang_dari"
                                    placeholder="Masukkan asal datang">
                            </div>
                            <!-- Penambahan: Tanggal -->
                            <div class="form-group">
                                <label>Penambahan - Tanggal</label>
                                <input type="date" class="form-control" name="penambahan_tanggal">
                            </div>
                            <!-- Pengurangan: Pindah Ke -->
                            <div class="form-group">
                                <label>Pengurangan - Pindah Ke</label>
                                <input type="text" class="form-control" name="pengurangan_pindah_ke"
                                    placeholder="Masukkan tujuan pindah">
                            </div>
                            <!-- Pengurangan: Tanggal Pindah -->
                            <div class="form-group">
                                <label>Pengurangan - Tanggal Pindah</label>
                                <input type="date" class="form-control" name="pengurangan_tanggal_pindah">
                            </div>
                            <!-- Pengurangan: Meninggal Tanggal -->
                            <div class="form-group">
                                <label>Pengurangan - Meninggal Tanggal</label>
                                <input type="date" class="form-control" name="pengurangan_meninggal_tanggal">
                            </div>
                            <!-- Keterangan -->
                            <div class="form-group">
                                <label>Keterangan</label>
                                <textarea class="form-control" name="keterangan"
                                    placeholder="Masukkan keterangan tambahan"></textarea>
                            </div>
                            <!-- Tombol Simpan -->
                            <div class="form-group">
                                <button type="submit" class="btn btn-primary">Simpan</button>
                            </div>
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
                        Apakah Anda yakin ingin menghapus penduduk ini?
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
        $('#hapusMutasiPendudukBtn').attr('href', '?q=mutasi-data-hapus&id=' + pendudukId);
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
                window.location.href = '?q=buku-mutasi&query=' + encodeURIComponent(queryValue);
            } else {
                // Tambahkan logika atau tampilkan pesan kesalahan jika diperlukan
                alert('Masukkan kata kunci untuk melakukan pencarian.');
            }
        });
    });
</script>