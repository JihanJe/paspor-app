USE paspor_db;

-- Tabel pendaftar
CREATE TABLE pendaftar (
    id INT PRIMARY KEY AUTO_INCREMENT,
    no_daftar VARCHAR(20) UNIQUE,
    nama_pemohon VARCHAR(100) NOT NULL,
    tanggal_daftar DATE NOT NULL,
    hari_daftar VARCHAR(20),
    jam_daftar TIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel daftar_ulang
CREATE TABLE daftar_ulang (
    id INT PRIMARY KEY AUTO_INCREMENT,
    no_daftar VARCHAR(20),
    ktp ENUM('ada', 'tidak') DEFAULT 'tidak',
    kk ENUM('ada', 'tidak') DEFAULT 'tidak',
    ijazah_akta ENUM('ada', 'tidak') DEFAULT 'tidak',
    hari_ulang VARCHAR(20),
    tanggal_ulang DATE,
    keterangan ENUM('OK', 'tidak') DEFAULT 'tidak',
    no_antrian VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (no_daftar) REFERENCES pendaftar(no_daftar) ON DELETE CASCADE
);

-- Tabel pengurusan
CREATE TABLE pengurusan (
    id INT PRIMARY KEY AUTO_INCREMENT,
    no_daftar VARCHAR(20),
    no_antrian VARCHAR(20),
    nama_pemohon VARCHAR(100),
    berkas ENUM('lengkap', 'tidak lengkap') DEFAULT 'tidak lengkap',
    status ENUM('diterima', 'ditolak', 'proses') DEFAULT 'proses',
    keterangan ENUM('OK', 'tidak') DEFAULT 'tidak',
    pembayaran DECIMAL(10,2) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (no_daftar) REFERENCES pendaftar(no_daftar) ON DELETE CASCADE
);