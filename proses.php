<?php
require_once 'koneksi.php'; 

$nama   = isset($_POST['nama']) ? trim($_POST['nama']) : '';
$nim    = isset($_POST['nim']) ? trim($_POST['nim']) : '';
$ps     = isset($_POST['ps']) ? trim($_POST['ps']) : '';
$klm    = isset($_POST['klm']) ? trim($_POST['klm']) : '';
$alamat = isset($_POST['alamat']) ? trim($_POST['alamat']) : '';

if (empty($nama) || empty($nim) || empty($ps) || empty($klm) || empty($alamat)) {

    $pesan = "Gagal: Semua kolom form wajib diisi dan tidak boleh kosong!";

} else {   
    $sql = "INSERT INTO mahasiswa (nama, nim, prodi, jenis_kelamin, alamat) VALUES (?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($koneksi, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "sssss", $nama, $nim, $ps, $klm, $alamat);
        
        if (mysqli_stmt_execute($stmt)) {
            $pesan = "Data berhasil disimpan ke database!";
        } else {
            $pesan = "Gagal menyimpan data: " . mysqli_stmt_error($stmt);
        }
        
        mysqli_stmt_close($stmt);
    } else {
        $pesan = "Gagal menyiapkan query: " . mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Input</title>
</head>

<body>
    <!-- Menampilkan pesan sukses atau error validasi -->
    <h3><?= htmlspecialchars($pesan) ?></h3>

    <p><strong>Data yang dikirim:</strong></p>
    <label>Nama: <b><?= htmlspecialchars($nama) ?></b></label><br>
    <label>NIM: <b><?= htmlspecialchars($nim) ?></b></label><br>
    <label>Program Studi: <b><?= htmlspecialchars($ps) ?></b></label><br>
    <label>Kelamin: <b><?= htmlspecialchars($klm) ?></b></label><br>
    <label>Alamat: <b><?= htmlspecialchars($alamat) ?></b></label><br>

    <br>
    <a href="form.php">Kembali ke Form</a>
</body>

</html>