<?php
$peranPengguna = $_SESSION['peran'] ?? 'tamu';
$halamanAktif = basename($_SERVER['PHP_SELF'] ?? '');
$jalurDasar = $jalurAset ?? '.';

function tautanNav($href, $label, $halamanAktif) {
    $target = basename(parse_url($href, PHP_URL_PATH));

    $kelasAktif = ($target === $halamanAktif)
        ? ' active'
        : '';

    return '<a href="' .
        htmlspecialchars($href, ENT_QUOTES, 'UTF-8') .
        '" class="nav-link' . $kelasAktif . '">' .
        htmlspecialchars($label, ENT_QUOTES, 'UTF-8') .
        '</a>';
}
?>

<nav class="nav-bar" aria-label="Navigasi utama">

    <?= tautanNav(
        $jalurDasar . '/index.php',
        'Beranda',
        $halamanAktif
    ) ?>

    <?php if ($peranPengguna === 'mahasiswa'): ?>

        <?= tautanNav(
            $jalurDasar . '/mahasiswa/dasbor.php',
            'Dasbor',
            $halamanAktif
        ) ?>

        <?= tautanNav(
            $jalurDasar . '/mahasiswa/pengajuan.php',
            'Pengajuan Saya',
            $halamanAktif
        ) ?>

        <?= tautanNav(
            $jalurDasar . '/mahasiswa/tambah_pengajuan.php',
            'Buat Pengajuan',
            $halamanAktif
        ) ?>

    <?php elseif ($peranPengguna === 'media'): ?>

        <?= tautanNav(
            $jalurDasar . '/media/dasbor.php',
            'Dasbor Media',
            $halamanAktif
        ) ?>

        <?= tautanNav(
            $jalurDasar . '/media/pengajuan.php',
            'Kelola Pengajuan',
            $halamanAktif
        ) ?>

        <?= tautanNav(
            $jalurDasar . '/media/publikasi.php',
            'Publikasi',
            $halamanAktif
        ) ?>

        <?= tautanNav(
            $jalurDasar . '/media/pengguna.php',
            'Pengguna',
            $halamanAktif
        ) ?>

        <?= tautanNav(
            $jalurDasar . '/media/laporan.php',
            'Laporan',
            $halamanAktif
        ) ?>

    <?php endif; ?>

    <?php if ($peranPengguna !== 'tamu'): ?>

        <?= tautanNav(
            $jalurDasar . '/keluar.php',
            'Keluar',
            $halamanAktif
        ) ?>

    <?php else: ?>

        <?= tautanNav(
            $jalurDasar . '/masuk.php',
            'Masuk',
            $halamanAktif
        ) ?>

        <?= tautanNav(
            $jalurDasar . '/daftar.php',
            'Daftar',
            $halamanAktif
        ) ?>

    <?php endif; ?>

</nav>
</main>
