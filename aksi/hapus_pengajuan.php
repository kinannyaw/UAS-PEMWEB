<?php
// Wajib login dan load koneksi database
require_once '../pemeriksaan/cek_autentikasi.php';
require_once '../konfigurasi/basis_data.php';
/** @var mysqli $conn */

// Hanya mahasiswa yang boleh menghapus pengajuannya sendiri
if ($_SESSION['peran'] !== 'mahasiswa') {
    header('Location: ../media/dasbor.php');
    exit;
}

// Mengambil ID pengajuan dari parameter URL (?id=...) dan ID pengguna dari session
$id_pengajuan = intval($_GET['id'] ?? 0);
$id_pengguna  = $_SESSION['id_pengguna'];

// Query DELETE hanya akan menghapus jika ID cocok, milik pengguna yang login, dan belum 'terbit'
$query = "DELETE FROM pengajuan WHERE id_pengajuan = ? AND id_pengguna = ? AND status != 'terbit'";
$stmt = mysqli_prepare($conn, $query);
// Mengikat 2 parameter bertipe integer ('ii')
mysqli_stmt_bind_param($stmt, 'ii', $id_pengajuan, $id_pengguna);

// Eksekusi penghapusan lalu arahkan kembali ke halaman daftar pengajuan dengan pesan hasil
if (mysqli_stmt_execute($stmt)) {
    header('Location: ../mahasiswa/pengajuan.php?pesan=Pengajuan berhasil dihapus');
} else {
    header('Location: ../mahasiswa/pengajuan.php?pesan=Gagal menghapus pengajuan');
}
exit;