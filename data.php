<?php
require_once 'koneksi.php';

// Nur fahmi hidayat 250102055
// Proses Hapus Data
if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];
    $stmt = mysqli_prepare($koneksi, "DELETE FROM anggota WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// Ambil seluruh data dari tabel anggota
$query = "SELECT * FROM anggota";
$hasil = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Data Anggota</title>
    <link rel="stylesheet" href="form.css?v=4">
</head>

<body>
    <header class="navbar">
        <h1>Daftar Anggota</h1>
        <nav>
            <ul class="menu">
                <li><a href="#tentang">Tentang</a></li>
                <li><a href="data.php">Lihat data</a></li>
                <li><a href="form_anggota.php">Form</a></li>
            </ul>
        </nav>
    </header>

    <div class="wadah-tabel">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>No Anggota</th>
                    <th>Nama Lengkap</th>
                    <th>Email</th>
                    <th>No HP</th>
                    <th>Jenis Anggota</th>
                    <th>Alamat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($baris = mysqli_fetch_assoc($hasil)) : ?>
                <tr>
                    <td><?= htmlspecialchars($baris['id']); ?></td>
                    <td><?= htmlspecialchars($baris['no_anggota']); ?></td>
                    <td><?= htmlspecialchars($baris['nama_lengkap']); ?></td>
                    <td><?= htmlspecialchars($baris['email']); ?></td>
                    <td><?= htmlspecialchars($baris['no_hp']); ?></td>
                    <td><?= htmlspecialchars($baris['jenis_anggota']); ?></td>
                    <td><?= htmlspecialchars($baris['alamat']); ?></td>
                    <td>
                        <a class="btn-hapus" href="?hapus=<?= $baris['id']; ?>"
                            onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>

</html>