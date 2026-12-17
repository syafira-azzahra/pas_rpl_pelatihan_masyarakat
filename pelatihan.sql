CREATE DATABASE IF NOT EXISTS db_pelatihan_masyarakat CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_pelatihan_masyarakat;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('peserta', 'panitia', 'admin') NOT NULL DEFAULT 'peserta',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS pelatihan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(120) NOT NULL,
    deskripsi TEXT,
    jadwal DATE NOT NULL,
    kuota INT NOT NULL,
    icon ENUM('computer', 'sewing', 'fish') NOT NULL DEFAULT 'computer',
    status ENUM('buka', 'tutup') NOT NULL DEFAULT 'buka',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS pendaftaran (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    pelatihan_id INT NOT NULL,
    status_verifikasi ENUM('Menunggu', 'Diterima', 'Ditolak') NOT NULL DEFAULT 'Menunggu',
    catatan_verifikasi VARCHAR(255) NULL,
    status_kehadiran ENUM('Belum Diisi', 'Hadir', 'Tidak Hadir') NOT NULL DEFAULT 'Belum Diisi',
    status_kelulusan ENUM('Belum Ditetapkan', 'Selesai', 'Tidak Selesai') NOT NULL DEFAULT 'Belum Ditetapkan',
    tanggal_daftar TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_daftar (user_id, pelatihan_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (pelatihan_id) REFERENCES pelatihan(id) ON DELETE CASCADE
);

-- Hash password untuk 'password123'
INSERT INTO users (nama, email, password, role) VALUES
('Administrator Sistem', 'admin@pelatihan.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('Panitia Pelaksana', 'panitia@pelatihan.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'panitia'),
('Budi Santoso', 'peserta@pelatihan.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'peserta')
ON DUPLICATE KEY UPDATE nama = VALUES(nama);

INSERT INTO pelatihan (judul, deskripsi, jadwal, kuota, icon, status) VALUES
('Komputer Dasar', 'Pengenalan perangkat komputer, pengolah kata, dan internet dasar untuk masyarakat umum.', '2026-12-25', 20, 'computer', 'buka'),
('Menjahit Pemula', 'Teknik dasar membuat pola, memotong bahan, dan mengoperasikan mesin jahit.', '2026-12-27', 15, 'sewing', 'buka'),
('Pengolahan Hasil Laut', 'Pelatihan higienis pengolahan hasil perikanan menjadi produk bernilai jual tinggi.', '2026-12-30', 25, 'fish', 'buka');
