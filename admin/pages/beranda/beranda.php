 <!-- partial -->
 <div class="main-panel">
     <div class="content-wrapper">
         <div class="page-header">
             <h3 class="page-title">
                 <span class="page-title-icon bg-gradient-dark text-white me-2">
                     <i class="fa-solid fa-chart-line"></i>
                 </span> Home
             </h3>
             <nav aria-label="breadcrumb">
                 <ul class="breadcrumb">
                     <li class="breadcrumb-item active" aria-current="page">
                         <!--  <span></span>Overview <i
                             class="mdi mdi-alert-circle-outline icon-sm text-primary align-middle"></i>
                     </li> -->
                 </ul>
             </nav>
         </div>
         <div class="row">
             <div class="col-md-6 stretch-card grid-margin">
                 <div class="card card-img-holder text-black">
                     <div class="card-body">
                         <h4 class="font-weight-normal mb-3">Grafik Pendidikan Terakhir <i class="fa-solid fa-chart-pie"></i></h4>
                         <?php
                            include '../conf/conf.php';
                            $pendidikan = [
                                'SD', 'SMP', 'SMA', 'D1', 'D2', 'D3', 'S1', 'S2', 'S3', 'Tidak Sekolah'
                            ];
                            $data_pendidikan = [];
                            foreach ($pendidikan as $p) {
                                $q = mysqli_query($koneksi, "SELECT * FROM penduduk WHERE pendidikan_terakhir='$p'");
                                $data_pendidikan[] = mysqli_num_rows($q);
                            }
                         ?>
                         <canvas id="pendidikanPie" width="400" height="200"></canvas>
                         <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
                         <script>
                         var ctxPie = document.getElementById('pendidikanPie').getContext('2d');
                         var pendidikanPie = new Chart(ctxPie, {
                             type: 'pie',
                             data: {
                                 labels: <?php echo json_encode($pendidikan); ?>,
                                 datasets: [{
                                     label: 'Pendidikan Terakhir',
                                     data: <?php echo json_encode($data_pendidikan); ?>,
                                     backgroundColor: [
                                         '#FF6384', '#36A2EB', '#FFCE56', '#8BC34A', '#FF9800', '#9C27B0', '#00BCD4', '#E91E63', '#607D8B', '#BDBDBD'
                                     ],
                                     borderColor: '#fff',
                                     borderWidth: 2
                                 }]
                             },
                             options: {
                                 responsive: true,
                                 plugins: {
                                     legend: {
                                         position: 'bottom',
                                     },
                                     title: {
                                         display: true,
                                         text: 'Grafik Pendidikan Terakhir Penduduk'
                                     }
                                 }
                             }
                         });
                         </script>
                     </div>
                 </div>
             </div>
             <div class="col-md-6 stretch-card grid-margin">
                 <div class="card card-img-holder text-black">
                     <div class="card-body">
                         <!-- <img src="../assets/images/a2.svg" class="card-img-absolute" alt="chart-image" /> -->
                         <h4 class="font-weight-normal mb-3">Total Penduduk <i class="fa-solid fa-folder-open"></i></h4>
                         <?php
                            include '../conf/conf.php';
                            $jumlah_penduduk = mysqli_query($koneksi, "SELECT * FROM penduduk");
                            $jumlah_laki = mysqli_query($koneksi, "SELECT * FROM penduduk WHERE jenis_kelamin='Laki-laki'");
                            $jumlah_perempuan = mysqli_query($koneksi, "SELECT * FROM penduduk WHERE jenis_kelamin='Perempuan'");
                            $count_laki = mysqli_num_rows($jumlah_laki);
                            $count_perempuan = mysqli_num_rows($jumlah_perempuan);
                         ?>
                         <h2 class="mb-3">Total: <?php echo mysqli_num_rows($jumlah_penduduk); ?> Penduduk</h2>
                         <canvas id="genderChart" width="400" height="200"></canvas>
                         <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
                         <script>
                         var ctx = document.getElementById('genderChart').getContext('2d');
                         var genderChart = new Chart(ctx, {
                             type: 'bar',
                             data: {
                                 labels: ['Laki-laki', 'Perempuan'],
                                 datasets: [{
                                     label: 'Jumlah Penduduk',
                                     data: [<?php echo $count_laki; ?>, <?php echo $count_perempuan; ?>],
                                     backgroundColor: [
                                         'rgba(54, 162, 235, 0.7)',
                                         'rgba(255, 99, 132, 0.7)'
                                     ],
                                     borderColor: [
                                         'rgba(54, 162, 235, 1)',
                                         'rgba(255, 99, 132, 1)'
                                     ],
                                     borderWidth: 1
                                 }]
                             },
                             options: {
                                 scales: {
                                     y: {
                                         beginAtZero: true
                                     }
                                 }
                             }
                         });
                         </script>
                     </div>
                 </div>
             </div>
         </div>
     </div>

     <footer class="footer">
         <div class="container-fluid text-center">
             <span class="text-center">Copyright©Salsabila 2024</span>
         </div>
     </footer>
 </div>