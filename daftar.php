<?php
session_start();

// Jika sudah login, langsung arahkan ke dasbor sesuai peran
if (isset($_SESSION['id_pengguna']) && isset($_SESSION['peran'])) {
    if ($_SESSION['peran'] === 'media') {
        header('Location: media/dasbor.php');
        exit;
    }
    header('Location: mahasiswa/dasbor.php');
    exit;
}

$pesan_error = $_SESSION['error'] ?? ($_GET['error'] ?? '');
unset($_SESSION['error']);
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
    <main class="container" style="max-width: 480px; margin-top: 40px; margin-bottom: 40px;">
        <div class="header-halaman" style="text-align: center;">
            <h1 class="brand-title">RAMS</h1>
            <p class="subtitle">Daftar Akun Mahasiswa Baru</p>
        </div>

        <div class="kartu-form">
            <?php if (!empty($pesan_error)): ?>
                <div class="alert alert-error">
                    <?= htmlspecialchars($pesan_error, ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php endif; ?>

            <form action="proses_daftar.php" method="POST">
                <div class="grup-form">
                    <label for="nama_lengkap">Nama Lengkap</label>
                    <input type="text" id="nama_lengkap" name="nama_lengkap" placeholder="Masukkan nama lengkap" required>
                </div>

                <div class="grup-form">
                    <label for="surel">Email (Surel)</label>
                    <input type="email" id="surel" name="surel" placeholder="contoh@rams.ac.id" required>
                </div>

                <div class="grup-form">
                    <label for="kata_sandi">Kata Sandi</label>
                    <input type="password" id="kata_sandi" name="kata_sandi" placeholder="Minimal 6 karakter" required>
                </div>

                <button type="submit" class="tombol tombol-biru" style="width: 100%; margin-top: 6px;">
                    Daftar Sekarang
                </button>
            </form>

            <p class="text-center" style="margin-top: 18px; padding: 0; font-size: 14px;">
                Sudah punya akun?
                <a href="masuk.php" style="font-weight: 700; text-decoration: underline;">Masuk di sini</a>
            </p>
        </div>
    </main>
</body>
</html>
