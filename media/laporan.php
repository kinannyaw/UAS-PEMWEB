<?php
// Memastikan halaman laporan hanya dapat diakses Tim Media.
require_once __DIR__ . '/../pemeriksaan/cek_media.php';

// Menghubungkan halaman ke database.
require_once __DIR__ . '/../konfigurasi/basis_data.php';

// Mengambil rentang tanggal dari filter.
$tanggal_awal = $_GET['tanggal_awal'] ?? '';
$tanggal_akhir = $_GET['tanggal_akhir'] ?? '';

// Memastikan format tanggal sesuai YYYY-MM-DD sebelum digunakan.
if ($tanggal_awal !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal_awal)) {
    $tanggal_awal = '';
}
if ($tanggal_akhir !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal_akhir)) {
    $tanggal_akhir = '';
}

// Menyiapkan kondisi tanggal untuk laporan.
$kondisi = " WHERE 1 = 1";
$parameter = [];
$tipe = '';

// Memfilter pengajuan berdasarkan tanggal awal.
if ($tanggal_awal !== '') {
    $kondisi .= " AND DATE(dibuat_pada) >= ?";
    $parameter[] = $tanggal_awal;
    $tipe .= 's';
}

// Memfilter pengajuan berdasarkan tanggal akhir.
if ($tanggal_akhir !== '') {
    $kondisi .= " AND DATE(dibuat_pada) <= ?";
    $parameter[] = $tanggal_akhir;
    $tipe .= 's';
}

// Menghitung total dan jumlah pengajuan untuk setiap status.
$sql_stat = "SELECT COUNT(*) AS total,
                    SUM(status = 'terkirim') AS terkirim,
                    SUM(status = 'tolak') AS tolak,
                    SUM(status = 'terbit') AS terbit
             FROM pengajuan" . $kondisi;
$stmt_stat = mysqli_prepare($conn, $sql_stat);
if ($parameter) {
    mysqli_stmt_bind_param($stmt_stat, $tipe, ...$parameter);
}
mysqli_stmt_execute($stmt_stat);
$stat = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt_stat));

// Menghitung rekapitulasi berdasarkan kategori.
$sql_kategori = "SELECT kategori, COUNT(*) AS jumlah
                 FROM pengajuan" . $kondisi . "
                 GROUP BY kategori";
$stmt_kategori = mysqli_prepare($conn, $sql_kategori);
if ($parameter) {
    mysqli_stmt_bind_param($stmt_kategori, $tipe, ...$parameter);
}
mysqli_stmt_execute($stmt_kategori);
$rekap_kategori = mysqli_stmt_get_result($stmt_kategori);

// Menghitung rekapitulasi berdasarkan tingkat kegiatan.
$sql_tingkat = "SELECT tingkat_kegiatan, COUNT(*) AS jumlah
                FROM pengajuan" . $kondisi . "
                GROUP BY tingkat_kegiatan
                ORDER BY jumlah DESC";
$stmt_tingkat = mysqli_prepare($conn, $sql_tingkat);
if ($parameter) {
    mysqli_stmt_bind_param($stmt_tingkat, $tipe, ...$parameter);
}
mysqli_stmt_execute($stmt_tingkat);
$rekap_tingkat = mysqli_stmt_get_result($stmt_tingkat);

// Memanggil komponen tampilan bersama.
include '../komponen/kepala.php';
include '../komponen/navigasi.php';
?>

<main class="container">
    <div class="header-halaman">
        <div>
            <h1>Laporan Pengajuan</h1>
            <p class="subtitle">Rekapitulasi prestasi mahasiswa berdasarkan periode.</p>
            <small class="breadcrumb">Beranda &gt; Laporan</small>
        </div>
    </div>

    <!-- Form untuk menentukan periode laporan. -->
    <div class="kartu-tabel">
        <form method="GET" action="laporan.php">
            <div class="form-group">
                <label for="tanggal_awal">Dari tanggal</label>
                <input type="date" id="tanggal_awal" name="tanggal_awal"
                       value="<?= htmlspecialchars($tanggal_awal); ?>">
            </div>

            <div class="form-group">
                <label for="tanggal_akhir">Sampai tanggal</label>
                <input type="date" id="tanggal_akhir" name="tanggal_akhir"
                       value="<?= htmlspecialchars($tanggal_akhir); ?>">
            </div>

            <button type="submit" class="tombol tombol-biru">Tampilkan Laporan</button>
            <a href="laporan.php" class="tombol tombol-outline">Reset</a>
        </form>
    </div>

    <!-- Ringkasan jumlah pengajuan pada periode yang dipilih. -->
    <div class="grid-kartu">
        <div class="kartu kartu-biru">
            <h3>Total</h3>
            <p class="angka"><?= (int) ($stat['total'] ?? 0); ?></p>
        </div>
        <div class="kartu kartu-kuning">
            <h3>Terkirim</h3>
            <p class="angka"><?= (int) ($stat['terkirim'] ?? 0); ?></p>
        </div>
        <div class="kartu kartu-merah">
            <h3>Tolak</h3>
            <p class="angka"><?= (int) ($stat['tolak'] ?? 0); ?></p>
        </div>
        <div class="kartu kartu-hijau">
            <h3>Terbit</h3>
            <p class="angka"><?= (int) ($stat['terbit'] ?? 0); ?></p>
        </div>
    </div>

    <!-- Rekapitulasi pengajuan berdasarkan kategori prestasi. -->
    <div class="kartu-tabel">
        <h2>Rekap Berdasarkan Kategori</h2>
        <table class="tabel">
            <thead><tr><th>Kategori</th><th>Jumlah</th></tr></thead>
            <tbody>
                <?php if (mysqli_num_rows($rekap_kategori) > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($rekap_kategori)): ?>
                        <tr>
                            <td><?= htmlspecialchars(ucfirst($row['kategori'])); ?></td>
                            <td><?= (int) $row['jumlah']; ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="2">Belum ada data.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Rekapitulasi pengajuan berdasarkan tingkat kegiatan. -->
    <div class="kartu-tabel">
        <h2>Rekap Berdasarkan Tingkat</h2>
        <table class="tabel">
            <thead><tr><th>Tingkat Kegiatan</th><th>Jumlah</th></tr></thead>
            <tbody>
                <?php if (mysqli_num_rows($rekap_tingkat) > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($rekap_tingkat)): ?>
                        <tr>
                            <td><?= htmlspecialchars(ucwords(str_replace('_', ' ', $row['tingkat_kegiatan']))); ?></td>
                            <td><?= (int) $row['jumlah']; ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="2">Belum ada data.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>

<?php
// Memanggil footer dari komponen bersama.
include '../komponen/kaki.php';
?>
