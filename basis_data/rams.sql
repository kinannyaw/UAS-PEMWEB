CREATE DATABASE IF NOT EXISTS rams;
USE rams;

CREATE TABLE IF NOT EXISTS pengguna (
    id_pengguna INT AUTO_INCREMENT PRIMARY KEY,
    nama_lengkap VARCHAR(100) NOT NULL,
    nomor_identitas VARCHAR(50) NULL,
    surel VARCHAR(100) NOT NULL UNIQUE,
    kata_sandi VARCHAR(255) NOT NULL,
    peran ENUM('mahasiswa', 'media') NOT NULL DEFAULT 'mahasiswa',
    dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS pengajuan (
    id_pengajuan INT AUTO_INCREMENT PRIMARY KEY,
    id_pengguna INT NOT NULL,
    kategori VARCHAR(50) NOT NULL,
    subkategori VARCHAR(50) NOT NULL,
    judul VARCHAR(150) NOT NULL,
    nama_kegiatan VARCHAR(150) NOT NULL,
    penyelenggara VARCHAR(150) NOT NULL,
    tanggal_kegiatan DATE NOT NULL,
    lokasi VARCHAR(150) NOT NULL,
    tingkat_kegiatan VARCHAR(50) NOT NULL,
    capaian VARCHAR(100) NOT NULL,
    deskripsi TEXT NOT NULL,
    tautan_bukti VARCHAR(255) NOT NULL,
    status ENUM('terkirim', 'tolak', 'terbit') NOT NULL DEFAULT 'terkirim',
    dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    diubah_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_pengguna) REFERENCES pengguna(id_pengguna) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS riwayat_verifikasi (
    id_verifikasi INT AUTO_INCREMENT PRIMARY KEY,
    id_pengajuan INT NOT NULL,
    id_pemeriksa INT NOT NULL,
    keputusan ENUM('tolak', 'terbit') NOT NULL,
    catatan TEXT NULL,
    diperiksa_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_pengajuan) REFERENCES pengajuan(id_pengajuan) ON DELETE CASCADE,
    FOREIGN KEY (id_pemeriksa) REFERENCES pengguna(id_pengguna) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS publikasi (
    id_publikasi INT AUTO_INCREMENT PRIMARY KEY,
    id_pengajuan INT NOT NULL,
    id_penerbit INT NOT NULL,
    media_publikasi VARCHAR(100) NOT NULL,
    tautan_publikasi VARCHAR(255) NOT NULL,
    diterbitkan_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_pengajuan) REFERENCES pengajuan(id_pengajuan) ON DELETE CASCADE,
    FOREIGN KEY (id_penerbit) REFERENCES pengguna(id_pengguna) ON DELETE CASCADE
);