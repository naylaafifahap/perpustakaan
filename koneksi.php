<!--Nama: Nayla Afifah Aprilia
Kelas: TI 2D
NIM: 250302118 -->

<?php
// Menghubungkan PHP dengan database MySQL

mysqli_report(MYSQLI_REPORT_OFF);

$host = "localhost";
$username = "root";
$password = "";
$database = "db_perpustakaan10";

// Membuat koneksi ke database
$koneksi = mysqli_connect(
    $host,
    $username,
    $password,
    $database
);

// Memeriksa kesalahan koneksi
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
mysqli_set_charset($koneksi, "utf8mb4");
?>