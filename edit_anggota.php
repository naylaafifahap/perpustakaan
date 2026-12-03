<!--Nama: Nayla Afifah Aprilia
Kelas: TI 2D
NIM: 250302118 -->

<?php
require_once "koneksi.php";

$id = isset($_GET['no_anggota']) ? $_GET['no_anggota'] : "";

$query = "SELECT * FROM anggota WHERE no_anggota = ?";
$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, "s", $id); // Diubah dari "i" ke "s"
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$row = mysqli_fetch_assoc($result);

if (!$row) {
    die("Data anggota tidak ditemukan.");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Anggota</title>
</head>
<body>
    <h2>Edit Data Anggota</h2>
    <form action="proses_update.php" method="POST">
        <!-- PERBAIKAN: name diubah menjadi no_anggota_lama -->
        <input type="hidden" name="no_anggota_lama"
            value="<?= htmlspecialchars($row['no_anggota']); ?>">

        <label>Nomor anggota</label><br>
        <input type="text" name="no_anggota" 
            value="<?= htmlspecialchars($row['no_anggota']); ?>"
            maxlength="15" required>
        <br><br>

        <label>Nama Lengkap</label><br>
        <input type="text" name="nama_lengkap"
            value="<?= htmlspecialchars($row['nama_lengkap']); ?>"
            maxlength="100" required>
        <br><br>

        <label>Email</label><br>
        <input type="email" name="email"
            value="<?= htmlspecialchars($row['email']); ?>"
            maxlength="100" required>
        <br><br>

        <label>Nomor HP</label><br>
        <input type="text" name="no_hp"
            value="<?= htmlspecialchars($row['no_hp']); ?>"
            maxlength="13" required>
        <br><br>

        <label>Jenis Anggota</label><br>
        <select name="jenis_anggota" required>
            <option value="Mahasiswa"
                <?= $row['jenis_anggota'] == "Mahasiswa" ? "selected" : ""; ?>>
                Mahasiswa
            </option>
            <option value="Dosen"
                <?= $row['jenis_anggota'] == "Dosen" ? "selected" : ""; ?>>
                Dosen
            </option>
            <option value="Tenaga Kependidikan"
                <?= $row['jenis_anggota'] == "Tenaga Kependidikan" ? "selected" : ""; ?>>
                Tenaga Kependidikan
            </option>
        </select>
        <br><br>

        <label>Alamat</label><br>
        <textarea name="alamat" rows="4" cols="40"
            required><?= htmlspecialchars($row['alamat']); ?></textarea>
        <br><br>

        <button type="submit" name="update">
            Update Data
        </button>

        <a href="data.php">Kembali</a>
    </form>
</body>
</html>