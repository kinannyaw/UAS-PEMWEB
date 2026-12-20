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

// Ambil pesan error atau sukses jika ada (dikirim lewat session atau query string)
$pesan_error  = $_SESSION['error'] ?? ($_GET['error'] ?? '');
$pesan_sukses = $_SESSION['sukses'] ?? ($_GET['sukses'] ?? '');
unset($_SESSION['error'], $_SESSION['sukses']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - RAMS</title>
    <link rel="stylesheet" href="aset/css/gaya.css">
</head>
<body>
    <main class="container" style="max-width: 460px; margin-top: 60px;">
        <div class="header-halaman" style="text-align: center;">
            <h1 class="brand-title">RAMS</h1>
            <p class="subtitle">Masuk ke Ruang Kreatif & Media</p>
        </div>

        <div class="kartu-form">
            <?php if (!empty($pesan_error)): ?>
                <div class="alert alert-error">
                    <?= htmlspecialchars($pesan_error, ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($pesan_sukses)): ?>
                <div class="alert alert-sukses">
                    <?= htmlspecialchars($pesan_sukses, ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php endif; ?>

            <form action="autentikasi.php" method="POST">
                <div class="grup-form">
                    <label for="surel">Email (Surel)</label>
                    <input type="email" id="surel" name="surel" placeholder="contoh@rams.ac.id" required>
                </div>

                <div class="grup-form">
                    <label for="kata_sandi">Kata Sandi</label>
                    <input type="password" id="kata_sandi" name="kata_sandi" placeholder="Masukkan kata sandi" required>
                </div>

                <button type="submit" class="tombol tombol-biru" style="width: 100%; margin-top: 6px;">
                    Masuk
                </button>
            </form>

            <p class="text-center" style="margin-top: 18px; padding: 0; font-size: 14px;">
                Belum punya akun?
                <a href="daftar.php" style="font-weight: 700; text-decoration: underline;">Daftar di sini</a>
            </p>
        </div>
    </main>
</body>
</html>
