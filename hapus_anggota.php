<?php
// Nama: Nayla Afifah Aprilia
// Kelas: TI 2D
// NIM: 250302118

require_once "koneksi.php";

$id = isset($_POST['id']) ? $_POST['id'] : "";

if ($_SERVER["REQUEST_METHOD"] !== "POST" || $id === "") {
    header("Location: data.php");
    exit;
}

$query = "DELETE FROM anggota WHERE no_anggota = ? LIMIT 1";
$stmt = mysqli_prepare($koneksi, $query);

mysqli_stmt_bind_param($stmt, "s", $id);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    header("Location: data.php");
    exit;
} else {
    die("Gagal menghapus data: " . mysqli_stmt_error($stmt));
}
?>