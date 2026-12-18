
<?php

// ============================================
// RAMS - KOMPONEN NAVIGASI
// ANGGOTA 2 - UI/UX
// ============================================

// Memastikan session aktif
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Informasi pengguna
$peran = $_SESSION['peran'] ?? '';
$nama_pengguna = $_SESSION['nama_lengkap'] ?? 'Pengguna';

// Halaman yang sedang dibuka
$halaman_sekarang = basename($_SERVER['PHP_SELF'] ?? '');

// Menentukan lokasi folder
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

// ============================================
// MENU MAHASISWA
// ============================================

$menu_mahasiswa = [

    [
        'nama' => 'Beranda',
        'ikon' => '⌂',
        'link' => 'mahasiswa/dasbor.php',
        'file' => 'dasbor.php'
    ],

    [
        'nama' => 'Ajukan Prestasi',
        'ikon' => '＋',
        'link' => 'mahasiswa/tambah_pengajuan.php',
        'file' => 'tambah_pengajuan.php'
    ],

    [
        'nama' => 'Pengajuan Saya',
        'ikon' => '▤',
        'link' => 'mahasiswa/pengajuan.php',
        'file' => 'pengajuan.php'
    ],

    [
        'nama' => 'Riwayat Prestasi',
        'ikon' => '🏆',
        'link' => 'mahasiswa/riwayat_prestasi.php',
        'file' => 'riwayat_prestasi.php'
    ]

];

// ============================================
// MENU TIM MEDIA
// ============================================

$menu_media = [

    [
        'nama' => 'Dashboard',
        'ikon' => '⌂',
        'link' => 'media/dasbor.php',
        'file' => 'dasbor.php'
    ],

    [
        'nama' => 'Daftar Pengajuan',
        'ikon' => '▤',
        'link' => 'media/pengajuan.php',
        'file' => 'pengajuan.php'
    ],

    [
        'nama' => 'Publikasi',
        'ikon' => '▣',
        'link' => 'media/publikasi.php',
        'file' => 'publikasi.php'
    ],

    [
        'nama' => 'Pengguna',
        'ikon' => '♙',
        'link' => 'media/pengguna.php',
        'file' => 'pengguna.php'
    ],

    [
        'nama' => 'Laporan',
        'ikon' => '▥',
        'link' => 'media/laporan.php',
        'file' => 'laporan.php'
    ]

];

// ============================================
// MENENTUKAN MENU BERDASARKAN PERAN
// ============================================

if ($peran === 'mahasiswa') {

    $daftar_menu = $menu_mahasiswa;

} elseif ($peran === 'media') {

    $daftar_menu = $menu_media;

} else {

    $daftar_menu = [];

}

// ============================================
// TAMPILAN SIDEBAR
// ============================================

?>

<div class="dashboard-layout">

    <?php if (!empty($daftar_menu)): ?>

        <aside class="sidebar" id="sidebar">

            <!-- LOGO RAMS -->
            <div class="sidebar-brand">

                <div class="sidebar-logo">
                    RAMS
                </div>

                <p>
                    Recognition and Achievement
                    Management System
                </p>

            </div>

            <!-- INFORMASI PENGGUNA -->
            <div class="sidebar-user">

                <div class="sidebar-avatar">
                    👤
                </div>

                <div class="sidebar-user-info">

                    <strong>
                        <?= htmlspecialchars(
                            $nama_pengguna,
                            ENT_QUOTES,
                            'UTF-8'
                        ); ?>
                    </strong>

                    <small>
                        <?= htmlspecialchars(
                            ucfirst($peran),
                            ENT_QUOTES,
                            'UTF-8'
                        ); ?>
                    </small>

                </div>

            </div>

            <!-- JUDUL MENU -->
            <div class="sidebar-heading">
                MENU <?= htmlspecialchars(
                    strtoupper($peran),
                    ENT_QUOTES,
                    'UTF-8'
                ); ?>
            </div>

            <!-- DAFTAR NAVIGASI -->
            <nav class="sidebar-menu">

                <?php foreach ($daftar_menu as $menu): ?>

                    <?php
                    $aktif = ($halaman_sekarang === $menu['file']);
                    ?>

                    <a
                        href="<?= htmlspecialchars(
                            $base_path . $menu['link'],
                            ENT_QUOTES,
                            'UTF-8'
                        ); ?>"
                        class="sidebar-link <?= $aktif ? 'active' : ''; ?>"
                        <?= $aktif ? 'aria-current="page"' : ''; ?>
                    >

                        <span class="menu-icon">
                            <?= htmlspecialchars(
                                $menu['ikon'],
                                ENT_QUOTES,
                                'UTF-8'
                            ); ?>
                        </span>

                        <span>
                            <?= htmlspecialchars(
                                $menu['nama'],
                                ENT_QUOTES,
                                'UTF-8'
                            ); ?>
                        </span>

                    </a>

                <?php endforeach; ?>

            </nav>

            <!-- MENU BAGIAN BAWAH -->
            <div class="sidebar-bottom">

                <a
                    href="<?= htmlspecialchars(
                        $base_path . 'keluar.php',
                        ENT_QUOTES,
                        'UTF-8'
                    ); ?>"
                    class="sidebar-link logout-link"
                    data-confirm-logout
                >

                    <span class="menu-icon">⇥</span>

                    <span>Keluar</span>

                </a>

            </div>

        </aside>

    <?php endif; ?>

    <!-- AREA KONTEN UTAMA -->
    <main class="main-content">

        <div class="content-wrapper">
