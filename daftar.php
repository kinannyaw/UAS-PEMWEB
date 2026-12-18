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
    <div style="max-width: 420px; margin: 50px auto; padding: 24px; border: 1px solid #ddd; border-radius: 8px; font-family: sans-serif;">
        <h2 style="margin-top: 0;">Daftar Akun Mahasiswa</h2>
        <p style="color: #666; font-size: 14px;">Buat akun untuk mengajukan prestasi di RAMS.</p>

        <?php if ($pesan_error): ?>
            <div style="background: #fee2e2; color: #b91c1c; padding: 10px; border-radius: 4px; margin-bottom: 15px; font-size: 14px;">
                <?= htmlspecialchars($pesan_error); ?>
            </div>
        <?php endif; ?>

        <form action="proses_daftar.php" method="POST">
            <div style="margin-bottom: 12px;">
                <label for="nama_lengkap" style="display: block; margin-bottom: 4px;">Nama Lengkap</label>
                <input type="text" id="nama_lengkap" name="nama_lengkap" required style="width: 100%; padding: 8px; box-sizing: border-box;">
            </div>

            <div style="margin-bottom: 12px;">
                <label for="nomor_identitas" style="display: block; margin-bottom: 4px;">NIM</label>
                <input type="text" id="nomor_identitas" name="nomor_identitas" required style="width: 100%; padding: 8px; box-sizing: border-box;">
            </div>

            <div style="margin-bottom: 12px;">
                <label for="surel" style="display: block; margin-bottom: 4px;">Email</label>
                <input type="email" id="surel" name="surel" required style="width: 100%; padding: 8px; box-sizing: border-box;">
            </div>

            <div style="margin-bottom: 12px;">
                <label for="kata_sandi" style="display: block; margin-bottom: 4px;">Kata Sandi</label>
                <input type="password" id="kata_sandi" name="kata_sandi" minlength="6" required style="width: 100%; padding: 8px; box-sizing: border-box;">
            </div>

            <div style="margin-bottom: 16px;">
                <label for="konfirmasi_sandi" style="display: block; margin-bottom: 4px;">Konfirmasi Kata Sandi</label>
                <input type="password" id="konfirmasi_sandi" name="konfirmasi_sandi" minlength="6" required style="width: 100%; padding: 8px; box-sizing: border-box;">
            </div>

            <button type="submit" style="width: 100%; padding: 10px; background: #2563eb; color: white; border: none; border-radius: 4px; cursor: pointer;">
                Daftar Sekarang
            </button>
        </form>

        <p style="text-align: center; margin-top: 16px; font-size: 14px;">
            Sudah punya akun? <a href="masuk.php">Masuk di sini</a>
        </p>
    </div>
</body>
</html>