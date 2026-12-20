<?php
$peranPengguna = $_SESSION['peran'] ?? 'tamu';
$namaPengguna  = $_SESSION['nama_lengkap'] ?? 'Pengguna';
$halamanAktif  = basename($_SERVER['PHP_SELF'] ?? '');
$jalurDasar    = $jalurAset ?? '.';

function tautanNav($href, $label, $halamanAktif) {
    $target = basename(parse_url($href, PHP_URL_PATH));
    $kelasAktif = ($target === $halamanAktif) ? ' active' : '';
    return '<a href="' . htmlspecialchars($href, ENT_QUOTES, 'UTF-8') . '" class="nav-link' . $kelasAktif . '">' .
           htmlspecialchars($label, ENT_QUOTES, 'UTF-8') . '</a>';
}
?>

<nav class="topbar">
    <div class="topbar-inner">
        <!-- Kiri: Brand / Logo -->
        <a href="<?= htmlspecialchars($jalurDasar . ($peranPengguna === 'media' ? '/media/dasbor.php' : ($peranPengguna === 'mahasiswa' ? '/mahasiswa/dasbor.php' : '/index.php')), ENT_QUOTES, 'UTF-8') ?>" class="topbar-brand">
            RAMS
        </a>

        <!-- Tengah: Menu Navigasi -->
        <div class="topbar-menu">
            <?php if ($peranPengguna === 'tamu'): ?>
                <?= tautanNav($jalurDasar . '/index.php', 'Beranda', $halamanAktif) ?>
                <?= tautanNav($jalurDasar . '/masuk.php', 'Masuk', $halamanAktif) ?>
                <?= tautanNav($jalurDasar . '/daftar.php', 'Daftar', $halamanAktif) ?>
            <?php elseif ($peranPengguna === 'mahasiswa'): ?>
                <?= tautanNav($jalurDasar . '/mahasiswa/dasbor.php', 'Dasbor', $halamanAktif) ?>
                <?= tautanNav($jalurDasar . '/mahasiswa/pengajuan.php', 'Pengajuan Saya', $halamanAktif) ?>
                <?= tautanNav($jalurDasar . '/mahasiswa/tambah_pengajuan.php', 'Buat Pengajuan', $halamanAktif) ?>
            <?php elseif ($peranPengguna === 'media'): ?>
                <?= tautanNav($jalurDasar . '/media/dasbor.php', 'Dasbor', $halamanAktif) ?>
                <?= tautanNav($jalurDasar . '/media/pengajuan.php', 'Pengajuan', $halamanAktif) ?>
                <?= tautanNav($jalurDasar . '/media/publikasi.php', 'Publikasi', $halamanAktif) ?>
                <?= tautanNav($jalurDasar . '/media/pengguna.php', 'Pengguna', $halamanAktif) ?>
                <?= tautanNav($jalurDasar . '/media/laporan.php', 'Laporan', $halamanAktif) ?>
            <?php endif; ?>
        </div>

        <!-- Kanan: Avatar / Dropdown Profil & Keluar -->
        <div class="topbar-right">
            <?php if ($peranPengguna !== 'tamu'): ?>
                <div class="profil-wrapper">
                    <button type="button" class="profil-btn" id="btnProfil" aria-label="Menu Profil">
                        <!-- Ikon Badan / User -->
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z"/>
                        </svg>
                    </button>

                    <div class="profil-dropdown" id="dropdownProfil">
                        <div class="profil-info">
                            <strong><?= htmlspecialchars($namaPengguna, ENT_QUOTES, 'UTF-8') ?></strong>
                            <span><?= ucfirst(htmlspecialchars($peranPengguna, ENT_QUOTES, 'UTF-8')) ?></span>
                        </div>
                        <a href="<?= htmlspecialchars($jalurDasar . '/keluar.php', ENT_QUOTES, 'UTF-8') ?>" class="profil-keluar">
                            Keluar
                        </a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</nav>

<?php if ($peranPengguna !== 'tamu'): ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const btnProfil = document.getElementById('btnProfil');
    const dropdown = document.getElementById('dropdownProfil');

    if (btnProfil && dropdown) {
        btnProfil.addEventListener('click', function (e) {
            e.stopPropagation();
            dropdown.classList.toggle('show');
        });

        document.addEventListener('click', function () {
            dropdown.classList.remove('show');
        });
    }
});
</script>
<?php endif; ?>
