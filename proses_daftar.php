<?php
session_start();
require_once "konfigurasi/basis_data.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: daftar.php");
    exit;
}

$nama_lengkap     = trim($_POST['nama_lengkap'] ?? '');
$nomor_identitas  = trim($_POST['nomor_identitas'] ?? '');
$surel            = trim($_POST['surel'] ?? '');
$kata_sandi       = $_POST['kata_sandi'] ?? '';
$konfirmasi_sandi = $_POST['konfirmasi_sandi'] ?? '';

if ($nama_lengkap === '' || $nomor_identitas === '' || $surel === '' || $kata_sandi === '') {
    $_SESSION['error'] = "Semua kolom wajib diisi.";
    header("Location: daftar.php");
    exit;
}

if (!filter_var($surel, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['error'] = "Format email tidak valid.";
    header("Location: daftar.php");
    exit;
}

if (strlen($kata_sandi) < 6) {
    $_SESSION['error'] = "Kata sandi minimal 6 karakter.";
    header("Location: daftar.php");
    exit;
}

if ($kata_sandi !== $konfirmasi_sandi) {
    $_SESSION['error'] = "Konfirmasi kata sandi tidak cocok.";
    header("Location: daftar.php");
    exit;
}

$cek = mysqli_prepare($conn, "SELECT id_pengguna FROM pengguna WHERE surel = ?");
mysqli_stmt_bind_param($cek, "s", $surel);
mysqli_stmt_execute($cek);
mysqli_stmt_store_result($cek);

if (mysqli_stmt_num_rows($cek) > 0) {
    mysqli_stmt_close($cek);
    $_SESSION['error'] = "Email sudah terdaftar. Silakan gunakan email lain atau masuk.";
    header("Location: daftar.php");
    exit;
}
mysqli_stmt_close($cek);

$hash_sandi = password_hash($kata_sandi, PASSWORD_DEFAULT);
$peran      = "mahasiswa";

$stmt = mysqli_prepare(
    $conn,
    "INSERT INTO pengguna (nama_lengkap, nomor_identitas, surel, kata_sandi, peran) VALUES (?, ?, ?, ?, ?)"
);
mysqli_stmt_bind_param($stmt, "sssss", $nama_lengkap, $nomor_identitas, $surel, $hash_sandi, $peran);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    $_SESSION['sukses'] = "Pendaftaran berhasil! Silakan masuk menggunakan akun Anda.";
    header("Location: masuk.php");
    exit;
} else {
    mysqli_stmt_close($stmt);
    $_SESSION['error'] = "Terjadi kesalahan saat menyimpan data. Silakan coba lagi.";
    header("Location: daftar.php");
    exit;
}
