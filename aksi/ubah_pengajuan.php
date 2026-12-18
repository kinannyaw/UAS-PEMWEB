<?php
// Wajib login dan load koneksi database
require_once '../pemeriksaan/cek_autentikasi.php';
require_once '../konfigurasi/basis_data.php';
/** @var mysqli $conn */

// Hanya boleh diakses lewat POST oleh mahasiswa
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || $_SESSION['peran'] !== 'mahasiswa') {
    header('Location: ../mahasiswa/pengajuan.php');
    exit;
}

// Mengambil ID pengajuan, ID pengguna, dan semua data terbaru dari form
$id_pengajuan     = intval($_POST['id_pengajuan'] ?? 0);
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

// Query UPDATE untuk memperbarui data dan mengembalikan status menjadi 'terkirim' agar diperiksa ulang
// Syarat WHERE memastikan hanya pemilik data dan yang belum 'terbit' yang bisa diubah
$query = "UPDATE pengajuan 
          SET kategori = ?, subkategori = ?, judul = ?, nama_kegiatan = ?, penyelenggara = ?,
              tanggal_kegiatan = ?, lokasi = ?, tingkat_kegiatan = ?, capaian = ?, deskripsi = ?,
              tautan_bukti = ?, status = 'terkirim', diubah_pada = NOW()
          WHERE id_pengajuan = ? AND id_pengguna = ? AND status != 'terbit'";

// Mengikat 13 parameter (11 string 's', 2 integer 'i')
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param(
    $stmt,
    'sssssssssssii',
    $kategori, $subkategori, $judul, $nama_kegiatan, $penyelenggara,
    $tanggal_kegiatan, $lokasi, $tingkat_kegiatan, $capaian, $deskripsi,
    $tautan_bukti, $id_pengajuan, $id_pengguna
);

// Eksekusi query dan arahkan kembali ke halaman detail atau form ubah
if (mysqli_stmt_execute($stmt)) {
    header('Location: ../mahasiswa/detail_pengajuan.php?id=' . $id_pengajuan . '&pesan=Pengajuan berhasil diperbarui');
} else {
    header('Location: ../mahasiswa/ubah_pengajuan.php?id=' . $id_pengajuan . '&pesan=Gagal memperbarui pengajuan');
}
exit;