<?php
session_start();
require_once "konfigurasi/basis_data.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: masuk.php");
    exit;
}

$surel      = trim($_POST['surel'] ?? '');
$kata_sandi = $_POST['kata_sandi'] ?? '';

if ($surel === '' || $kata_sandi === '') {
    $_SESSION['error'] = "Email dan kata sandi wajib diisi.";
    header("Location: masuk.php");
    exit;
}

$stmt = mysqli_prepare(
    $conn,
    "SELECT id_pengguna, nama_lengkap, kata_sandi, peran FROM pengguna WHERE surel = ? LIMIT 1"
);
mysqli_stmt_bind_param($stmt, "s", $surel);
mysqli_stmt_execute($stmt);
$hasil = mysqli_stmt_get_result($stmt);
$user  = mysqli_fetch_assoc($hasil);
mysqli_stmt_close($stmt);

if ($user && password_verify($kata_sandi, $user['kata_sandi'])) {
    session_regenerate_id(true);

    $_SESSION['id_pengguna']  = $user['id_pengguna'];
    $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
    $_SESSION['peran']        = $user['peran'];

    if ($user['peran'] === 'media') {
        header("Location: media/dasbor.php");
        exit;
    } else {
        header("Location: mahasiswa/dasbor.php");
        exit;
    }
} else {
    $_SESSION['error'] = "Email atau kata sandi salah.";
    header("Location: masuk.php");
    exit;
}