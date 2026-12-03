<!--Nama: Nayla Afifah Aprilia
Kelas: TI 2D
NIM: 250302118 -->

<?php
require_once "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: data.php");
    exit;
}

// Mengambil data dari form
$no_anggota_lama = trim($_POST['no_anggota_lama']);
$no_anggota      = trim($_POST['no_anggota']);
$nama_lengkap    = trim($_POST['nama_lengkap']);
$email           = trim($_POST['email']);
$no_hp           = trim($_POST['no_hp']);
$jenis_anggota   = trim($_POST['jenis_anggota']);
$alamat          = trim($_POST['alamat']);

// Jika nomor anggota diubah, pastikan tidak bentrok dengan anggota lain
if ($no_anggota !== $no_anggota_lama) {
    $cek_sql  = "SELECT no_anggota FROM anggota WHERE no_anggota = ?";
    $cek_stmt = mysqli_prepare($koneksi, $cek_sql);
    mysqli_stmt_bind_param($cek_stmt, "s", $no_anggota);
    mysqli_stmt_execute($cek_stmt);
    mysqli_stmt_store_result($cek_stmt);

    if (mysqli_stmt_num_rows($cek_stmt) > 0) {
        mysqli_stmt_close($cek_stmt);
        die("Gagal update: Nomor anggota sudah digunakan oleh anggota lain.");
    }
    mysqli_stmt_close($cek_stmt);
}

// Query untuk mengupdate data anggota
$query = "UPDATE anggota SET
            no_anggota = ?,
            nama_lengkap = ?,
            email = ?,
            no_hp = ?,
            jenis_anggota = ?,
            alamat = ?
          WHERE no_anggota = ?";

$stmt = mysqli_prepare($koneksi, $query);

mysqli_stmt_bind_param(
    $stmt,
    "sssssss",
    $no_anggota,
    $nama_lengkap,
    $email,
    $no_hp,
    $jenis_anggota,
    $alamat,
    $no_anggota_lama
);

// Menjalankan proses update
if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    header("Location: data.php");
    exit;
} else {
    $error = mysqli_stmt_error($stmt);
    mysqli_stmt_close($stmt);
    die("Gagal mengupdate data: " . $error);
}
?>