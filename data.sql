CREATE TABLE anggota (
    id INT PRIMARY KEY AUTO_INCREMENT NOT NULL,
    no_anggota VARCHAR(15) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    no_hp VARCHAR(15) NOT NULL,
    jenis_anggota VARCHAR(30) NOT NULL,
    alamat TEXT NOT NULL
);
