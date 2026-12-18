
<?php

// ============================================
// RAMS - KOMPONEN HEADER
// ANGGOTA 2 - UI/UX
// ============================================

// Memastikan session aktif
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Informasi pengguna
$nama_pengguna = $_SESSION['nama_lengkap'] ?? 'Pengguna';
$peran_pengguna = $_SESSION['peran'] ?? '';

// Menentukan lokasi halaman
$script_name = $_SERVER['SCRIPT_NAME'] ?? '';

if (
    strpos($script_name, '/mahasiswa/') !== false ||
    strpos($script_name, '/media/') !== false ||
    strpos($script_name, '/aksi/') !== false
) {
    $base_path = '../';
} else {
    $base_path = '';
}

// Judul halaman
$judul_halaman = $judul_halaman ?? 'Dashboard RAMS';

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description" content="RAMS - Recognition and Achievement Management System">

    <title>
        <?= htmlspecialchars($judul_halaman, ENT_QUOTES, 'UTF-8'); ?> | RAMS
    </title>

    <!-- CSS UTAMA -->
    <link rel="stylesheet" href="<?= $base_path; ?>aset/css/style.css">
</head>

<body>

    <!-- HEADER UTAMA -->
    <header class="top-header">

        <div class="header-left">

            <button
                type="button"
                class="menu-toggle"
                id="menuToggle"
                aria-label="Buka navigasi"
                aria-controls="sidebar"
                aria-expanded="false">
                ☰
            </button>

            <a href="<?= $base_path; ?>index.php" class="brand-name">
                RAMS
            </a>

            <span class="brand-description">
                Recognition and Achievement Management System
            </span>

        </div>

        <div class="header-right">

            <?php if (isset($_SESSION['id_pengguna'])): ?>

                <span class="header-role">
                    <?= htmlspecialchars(
                        ucfirst($peran_pengguna),
                        ENT_QUOTES,
                        'UTF-8'
                    ); ?>
                </span>

                <div class="user-profile">
                    <span class="user-avatar">👤</span>

                    <span class="user-name">
                        <?= htmlspecialchars(
                            $nama_pengguna,
                            ENT_QUOTES,
                            'UTF-8'
                        ); ?>
                    </span>
                </div>

            <?php else: ?>

                <a href="<?= $base_path; ?>masuk.php" class="header-login">
                    Masuk
                </a>

            <?php endif; ?>

        </div>

    </header>
</body>
</html>
