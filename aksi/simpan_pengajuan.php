<?php
// Wajib login dan load koneksi database
require_once '../pemeriksaan/cek_autentikasi.php';
require_once '../konfigurasi/basis_data.php';
/** @var mysqli $conn */

// Memastikan file ini hanya bisa diakses lewat pengiriman form (POST) oleh mahasiswa
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || $_SESSION['peran'] !== 'mahasiswa') {
    header('Location: ../mahasiswa/pengajuan.php');
    exit;
}

// Mengambil ID pengguna dari session dan seluruh input form dari $_POST
// trim() menghapus spasi berlebih di awal dan akhir teks
$id_pengguna      = $_SESSION['id_pengguna'];
$kategori         = trim($_POST['kategori'] ?? '');
$subkategori      = trim($_POST['subkategori'] ?? '');
$judul            = trim($_POST['judul'] ?? '');
$nama_kegiatan    = trim($_POST['nama_kegiatan'] ?? '');
$penyelenggara    = trim($_POST['penyelenggara'] ?? '');
$tanggal_kegiatan = trim($_POST['tanggal_kegiatan'] ?? '');
$lokasi           = trim($_POST['lokasi'] ?? '');
$tingkat_kegiatan = trim($_POST['tingkat_kegiatan'] ?? '');
$capaian          = trim($_POST['capaian'] ?? '');
$deskripsi        = trim($_POST['deskripsi'] ?? '');
$tautan_bukti     = trim($_POST['tautan_bukti'] ?? '');
// Status awal setiap pengajuan baru selalu 'terkirim'
$status           = 'terkirim';

// Query INSERT untuk menyimpan baris baru ke tabel pengajuan
// NOW() otomatis mengisi waktu saat ini untuk dibuat_pada dan diubah_pada
$query = "INSERT INTO pengajuan 
          (id_pengguna, kategori, subkategori, judul, nama_kegiatan, penyelenggara, tanggal_kegiatan, lokasi, tingkat_kegiatan, capaian, deskripsi, tautan_bukti, status, dibuat_pada, diubah_pada)
          VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())";

// Menyiapkan statement dan mengikat 13 parameter (1 integer 'i', 12 string 's')
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param(
    $stmt,
    'issssssssssss',
    $id_pengguna, $kategori, $subkategori, $judul, $nama_kegiatan,
    $penyelenggara, $tanggal_kegiatan, $lokasi, $tingkat_kegiatan,
    $capaian, $deskripsi, $tautan_bukti, $status
);

// Eksekusi query; jika berhasil arahkan ke daftar pengajuan, jika gagal kembali ke form tambah
if (mysqli_stmt_execute($stmt)) {
    header('Location: ../mahasiswa/pengajuan.php?pesan=Pengajuan berhasil dikirim');
} else {
    header('Location: ../mahasiswa/tambah_pengajuan.php?pesan=Gagal menyimpan pengajuan');
}
exit;