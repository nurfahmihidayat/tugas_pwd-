<?php

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: form_anggota.php");
    exit;
}

// 1. Ambil data dari form
$no     = isset($_POST['no']) ? trim($_POST['no']) : '';
$hp     = isset($_POST['hp']) ? trim($_POST['hp']) : '';
$nama   = isset($_POST['nama']) ? trim($_POST['nama']) : '';
$email  = isset($_POST['email']) ? trim($_POST['email']) : ''; 
$ja     = isset($_POST['ja']) ? trim($_POST['ja']) : '';
$klm    = isset($_POST['klm']) ? trim($_POST['klm']) : '';
$alamat = isset($_POST['alamat']) ? trim($_POST['alamat']) : '';
$daftar = array("Mahasiswa", "Dosen", "Tenaga Kependidikan");

// 2. Membuat validasi
$errors = array(); 

// Nomor anggota
if (empty($no)) {
    $errors[] = "Nomor anggota tidak boleh kosong."; 
} elseif (!ctype_digit($no)) {
    $errors[] = "Nomor anggota harus angka.";
} elseif (strlen($no) > 15) {
    $errors[] = "Nomor anggota maksimal 15 digit.";
}

// Validasi Nama
if (empty($nama)) {
    $errors[] = "Nama lengkap tidak boleh kosong."; 
} elseif (strlen($nama) > 100) { 
    $errors[] = "Nama lengkap maksimal 100 karakter.";
}

// Validasi Email
if (empty($email)) {
    $errors[] = "Email tidak boleh kosong.";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Format email tidak valid.";
} elseif (strlen($email) > 100) {
    $errors[] = "Email maksimal 100 karakter.";
}

// Validasi No HP
if (empty($hp)) {
    $errors[] = "Nomor HP tidak boleh kosong.";
} elseif (!ctype_digit($hp)) {
    $errors[] = "Nomor HP hanya boleh berisi angka.";
} elseif (strlen($hp) < 10 || strlen($hp) > 13) {
    $errors[] = "Nomor HP harus terdiri dari 10 sampai 13 digit.";
}

// Validasi Jenis Anggota
if (empty($ja)) {
    $errors[] = "Jenis anggota wajib dipilih.";
} elseif (!in_array($ja, $daftar, true)) {
    $errors[] = "Jenis anggota tidak valid.";
}

// Validasi Alamat
if (empty($alamat)) {
    $errors[] = "Alamat tidak boleh kosong.";
}

// 3. Simpan ke database jika sesuai
$berhasil = false;
$pesan_db = ""; 

if (empty($errors)) {
    require_once "koneksi.php";

    $sql = "INSERT INTO anggota (no_anggota, nama_lengkap, email, no_hp, jenis_anggota, alamat) "
         . "VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($koneksi, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param(
            $stmt, "ssssss", $no, $nama, $email, $hp, $ja, $alamat
        );

        if (mysqli_stmt_execute($stmt)) {
            $berhasil = true;
        } else {
            $pesan_db = mysqli_stmt_error($stmt);
        }
        mysqli_stmt_close($stmt);
    } else {
        $pesan_db = mysqli_error($koneksi);
    }

    mysqli_close($koneksi);

    if ($berhasil) {
        header("Location: form_anggota.php?status=sukses");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Input</title>
    <style>
    body {
        font-family: Arial, sans-serif;
        margin: 40px;
    }

    h1 {
        color: #1f3864;
    }

    .gagal {
        background: #fdecea;
        border-left: 5px solid #c0392b;
        padding: 10px;
    }
    </style>
</head>

<body>
    <header>
        <?php if (!empty($errors)) { ?>
        <h1>Data Tidak Valid</h1>
        <p class="gagal">Data input gagal. Perbaiki kesalahan dahulu:</p>
        <ul>
            <?php foreach ($errors as $pesan) { ?>
            <li><?php echo htmlspecialchars($pesan); ?></li>
            <?php } ?>
        </ul>
        <?php } else { ?>
        <h1>Data Gagal Disimpan</h1>
        <p class="gagal">Terjadi kesalahan saat menyimpan data ke database.</p>
        <p>Pesan dari MySQL: <?php echo htmlspecialchars($pesan_db); ?></p>
        <?php } ?>

        <p><a href="javascript:history.back()">Kembali dan perbaiki data</a></p>
    </header>

    <p><strong>Data yang dikirim:</strong></p>
    <label>No Anggota: <b><?= htmlspecialchars($no) ?></b></label><br>
    <label>Nama: <b><?= htmlspecialchars($nama) ?></b></label><br>
    <label>Email: <b><?= htmlspecialchars($email) ?></b></label><br>
    <label>No Hp: <b><?= htmlspecialchars($hp) ?></b></label><br>
    <label>Jenis Anggota : <b><?= htmlspecialchars($ja) ?></b></label><br>
    <label>Alamat: <b><?= htmlspecialchars($alamat) ?></b></label><br>

    <br>
    <a href="form_anggota.php">Kembali ke Form</a>
</body>

</html>