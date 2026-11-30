<?php
require_once "koneksi.php";
// Nur fahmi hidayat 250102055
// Pastikan tombol update itu Post
if (isset($_POST['update'])) {
    
    // Ambil data dari edit
    $id            = $_POST['id'];
    $no_anggota    = $_POST['no_anggota'];
    $nama_lengkap  = $_POST['nama_lengkap'];
    $email         = $_POST['email'];
    $no_hp         = $_POST['no_hp'];
    $jenis_anggota = $_POST['jenis_anggota'];
    $alamat        = $_POST['alamat'];

    // Perintah update data
    $query = "UPDATE anggota SET 
                no_anggota = ?, 
                nama_lengkap = ?, 
                email = ?, 
                no_hp = ?, 
                jenis_anggota = ?, 
                alamat = ? 
                WHERE id = ?";

    $stmt = mysqli_prepare($koneksi, $query);

    // "ssssssi" artinya: 6 tipe data String (s) berurutan, dan 1 tipe data Integer (i) untuk id di akhir
    mysqli_stmt_bind_param(
        $stmt,"ssssssi", $no_anggota, $nama_lengkap, 
        $email, $no_hp, $jenis_anggota, $alamat, $id
    );

    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        header("Location: data.php");
        exit;
    } else {
        die("Gagal update data" . mysqli_stmt_error($stmt));
    }
}
?>
