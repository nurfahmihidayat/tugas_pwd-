<?php
require_once 'koneksi.php';
require_once 'auth.php'; //digunakan untuk memanggil file auth.php agar halaman ini hanya bisa diakses oleh user yang sudah login
session_start();

// Nur fahmi hidayat 250102055
// Proses Hapus Data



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
                <li><a href="form_anggota.php">Tambah Data</a></li>
                    </form>
                        <form action="logout.php" method="POST">
                        <button type="submit" name="logout" onclick="return confirm('Yakin ingin logout?')">
                            Logout
                        </button>
                    </form>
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
                        <a href="edit.php?id=<?= htmlspecialchars($baris['id']); ?>">Edit</a>
                        <form action="hapus.php" method="POST" onsubmit="return confirm('Yakin ingin hapus data ini?');"
                            style="display:inline;">
                            <input type="hidden" name="id" value="<?= htmlspecialchars($baris['id']); ?>">
                            <button type="submit">Hapus</button>
                    
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>

</html>