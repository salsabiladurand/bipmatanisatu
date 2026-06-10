

<?php
// Koneksi database untuk localhost/XAMPP
$koneksi = mysqli_connect("localhost", "root", "", "bipmatanisatu");
if (!$koneksi) {
	die("Koneksi database gagal: " . mysqli_connect_error());
}
