<?php
mysqli_report(MYSQLI_REPORT_OFF);

// PARAMETER
$host     = "localhost";
$username = "root";
$password = "";
$database = "db_perpus";


// Koneksi
$koneksi = mysqli_connect($host, $username, $password, $database);
    
// PEMERIKSAAN
if (!$koneksi) {
    die("Koneksi gagal: " . htmlspecialchars(mysqli_connect_error()));
}

// Mengatur charset setelah koneksi dipastikan berhasil
mysqli_set_charset($koneksi, "utf8mb4");
?>