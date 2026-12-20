<?php
session_start();

if (isset($_SESSION['id_pengguna'])) {
    header("Location: index.php");
    exit;
}

$pesan_error = $_SESSION['error'] ?? '';
$pesan_sukses = $_SESSION['sukses'] ?? '';
unset($_SESSION['error'], $_SESSION['sukses']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - RAMS</title>
    <link rel="stylesheet" href="aset/css/gaya.css">
</head>
<body>
<div style="width: 100%; max-width: 460px; margin: 36px auto; padding: 30px 32px; background: #ffffff; border: 1px solid #e1e6ef; border-radius: 12px; box-shadow: 0 4px 12px rgba(15, 23, 42, 0.06);">
        <h2 style="text-align: center; color: #1d2b53; margin-bottom: 6px;">RAMS</h2>
        <p style="text-align: center; color: #697386; font-size: 14px; margin-bottom: 20px;">Daftar Akun Mahasiswa Baru</p>

        <?php if ($pesan_error !== ''): ?>
            <div class="alert alert-error">
                <?= htmlspecialchars($pesan_error, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <?php if ($pesan_sukses !== ''): ?>
            <div class="alert alert-sukses">
                <?= htmlspecialchars($pesan_sukses, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <form action="proses_daftar.php" method="POST" autocomplete="off">
            <div class="grup-form">
                <label for="nama_lengkap">Nama Lengkap</label>
                <input type="text" id="nama_lengkap" name="nama_lengkap" placeholder="Masukkan nama lengkap" autocomplete="off" required>
            </div>

            <div class="grup-form">
                <label for="nomor_identitas">NIM / Nomor Identitas</label>
                <input type="text" id="nomor_identitas" name="nomor_identitas" placeholder="Masukkan NIM" autocomplete="off" required>
            </div>

            <div class="grup-form">
                <label for="surel">Email (Surel)</label>
                <input type="email" id="surel" name="surel" placeholder="Masukkan email" autocomplete="off" required>
            </div>

            <div class="grup-form">
                <label for="kata_sandi">Kata Sandi</label>
                <input type="password" id="kata_sandi" name="kata_sandi" placeholder="Masukkan kata sandi" autocomplete="new-password" required>
            </div>

            <div class="grup-form">
                <label for="konfirmasi_sandi">Konfirmasi Kata Sandi</label>
                <input type="password" id="konfirmasi_sandi" name="konfirmasi_sandi" placeholder="Ulangi kata sandi" autocomplete="new-password" required>
            </div>

            <button type="submit" class="tombol tombol-biru" style="width: 100%; margin-top: 6px;">Daftar Sekarang</button>
        </form>

        <p style="text-align: center; font-size: 14px; color: #697386; margin-top: 18px;">
            Sudah punya akun? <a href="masuk.php" style="color: #2c58e8; font-weight: 700;">Masuk di sini</a>
        </p>
    </div>
</body>
</html>
