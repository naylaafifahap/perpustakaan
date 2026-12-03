<!--Nama: Nayla Afifah Aprilia
Kelas: TI 2D
NIM: 250302118 -->

<?php
require_once "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: form_anggota.php");
    exit;
}

$no_anggota = isset($_POST['no_anggota']) ? trim($_POST['no_anggota']) : "";
$nama_lengkap = isset($_POST['nama_lengkap']) ? trim($_POST['nama_lengkap']) : "";
$email = isset($_POST['email']) ? trim($_POST['email']) : "";
$no_hp = isset($_POST['no_hp']) ? trim($_POST['no_hp']) : "";
$jenis_anggota = isset($_POST['jenis_anggota']) ? trim($_POST['jenis_anggota']) : "";
$alamat = isset($_POST['alamat']) ? trim($_POST['alamat']) : "";


$errors = [];

// VALIDASI NOMOR ANGGOTA
if (empty($no_anggota)) {
    $errors[] = "Nomor anggota wajib diisi.";
} elseif (!ctype_digit($no_anggota)) {
    $errors[] = "Nomor anggota hanya boleh berisi angka.";
} elseif (strlen($no_anggota) > 15) {
    $errors[] = "Nomor anggota maksimal 15 digit.";
} else {

// CEK APAKAH NOMOR ANGGOTA SUDAH TERDAFTAR
    $cek_sql  = "SELECT no_anggota FROM anggota WHERE no_anggota = ?";
    $cek_stmt = mysqli_prepare($koneksi, $cek_sql);
    mysqli_stmt_bind_param($cek_stmt, "s", $no_anggota);
    mysqli_stmt_execute($cek_stmt);
    mysqli_stmt_store_result($cek_stmt);

    if (mysqli_stmt_num_rows($cek_stmt) > 0) {
        $errors[] = "Nomor anggota sudah terdaftar, gunakan nomor lain.";
    }
    mysqli_stmt_close($cek_stmt);
}

// VALIDASI NAMA LENGKAP
if (empty($nama_lengkap)) {
    $errors[] = "Nama lengkap wajib diisi.";
} elseif (strlen($nama_lengkap) > 100) {
    $errors[] = "Nama lengkap maksimal 100 karakter.";
}

// VALIDASI EMAIL
if (empty($email)) {
    $esrrors[] = "Email wajib diisi.";
} elseif (strlen($email) > 100) {
    $errors[] = "Email maksimal 100 karakter.";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Format email tidak valid.";
}

// VALIDASI NOMOR HP
if (empty($no_hp)) {
    $errors[] = "Nomor HP wajib diisi.";
} elseif (!ctype_digit($no_hp)) {
    $errors[] = "Nomor HP hanya boleh berisi angka.";
} elseif (strlen($no_hp) < 10 || strlen($no_hp) > 13) {
    $errors[] = "Nomor HP harus terdiri dari 10 sampai 13 digit.";
}

// VALIDASI JENIS ANGGOTA
if (empty($jenis_anggota)) {
    $errors[] = "Jenis anggota wajib dipilih.";
} elseif (!in_array($jenis_anggota, [
    "Mahasiswa",
    "Dosen",
    "Tenaga Kependidikan"
])) {
    $errors[] = "Jenis anggota tidak valid.";
}

// VALIDASI ALAMAT
if (empty($alamat)) {
    $errors[] = "Alamat wajib diisi.";
}

if (!empty($errors)) {

    $pesan = implode(" ", $errors);

    header("Location: form_anggota.php?status=gagal&pesan=" . urlencode($pesan));
    exit;
}

$sql = "INSERT INTO anggota
        (no_anggota, nama_lengkap, email, no_hp, jenis_anggota, alamat)
        VALUES (?, ?, ?, ?, ?, ?)";

$stmt = mysqli_prepare($koneksi, $sql);

if (!$stmt) {
    $pesan = "Gagal menyiapkan query: " . mysqli_error($koneksi);

    header("Location: form_anggota.php?status=gagal&pesan=" . urlencode($pesan));
    exit;
}

mysqli_stmt_bind_param(
    $stmt,
    "ssssss",
    $no_anggota,
    $nama_lengkap,
    $email,
    $no_hp,
    $jenis_anggota,
    $alamat
);

if (mysqli_stmt_execute($stmt)) {

    mysqli_stmt_close($stmt);

    header("Location: form_anggota.php?status=berhasil");
    exit;

} else {

    $pesan = "Gagal menyimpan data: " . mysqli_stmt_error($stmt);

    mysqli_stmt_close($stmt);

    header("Location: form_anggota.php?status=gagal&pesan=" . urlencode($pesan));
    exit;
}
?>