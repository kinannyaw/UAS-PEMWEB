<?php
// Memastikan hanya Tim Media yang dapat membuka halaman ini.
require_once '../pemeriksaan/cek_media.php';

// Menghubungkan halaman ke database.
require_once '../konfigurasi/basis_data.php';

// Mengambil nilai filter dari URL; nilai kosong berarti semua data ditampilkan.
$cari = trim($_GET['cari'] ?? '');
$status = $_GET['status'] ?? '';
$kategori = $_GET['kategori'] ?? '';
$tingkat = $_GET['tingkat'] ?? '';

// Menyiapkan query dasar untuk menampilkan pengajuan dan nama mahasiswa.
$sql = "SELECT p.id_pengajuan, p.judul, p.kategori, p.tingkat_kegiatan,
               p.tanggal_kegiatan, p.status, u.nama_lengkap
        FROM pengajuan p
        JOIN pengguna u ON p.id_pengguna = u.id_pengguna
        WHERE 1 = 1";

// Menyiapkan array parameter untuk prepared statement.
$parameter = [];
$tipe = '';

// Menambahkan pencarian judul atau nama mahasiswa jika kolom pencarian diisi.
if ($cari !== '') {
    $sql .= " AND (p.judul LIKE ? OR u.nama_lengkap LIKE ?)";
    $kata_cari = '%' . $cari . '%';
    $parameter[] = $kata_cari;
    $parameter[] = $kata_cari;
    $tipe .= 'ss';
}

// Menambahkan filter status jika pengguna memilih status tertentu.
if (in_array($status, ['terkirim', 'tolak', 'terbit'], true)) {
    $sql .= " AND p.status = ?";
    $parameter[] = $status;
    $tipe .= 's';
}

// Menambahkan filter kategori jika kategori dipilih.
if (in_array($kategori, ['akademik', 'nonakademik'], true)) {
    $sql .= " AND p.kategori = ?";
    $parameter[] = $kategori;
    $tipe .= 's';
}

// Menambahkan filter tingkat kegiatan jika tingkat dipilih.
$daftar_tingkat = ['institusi', 'kabupaten_kota', 'provinsi', 'nasional', 'internasional'];
if (in_array($tingkat, $daftar_tingkat, true)) {
    $sql .= " AND p.tingkat_kegiatan = ?";
    $parameter[] = $tingkat;
    $tipe .= 's';
}

// Mengurutkan pengajuan dari yang paling baru.
$sql .= " ORDER BY p.dibuat_pada DESC";

// Menyiapkan query agar masukan pengguna tidak langsung digabung ke SQL.
$stmt = mysqli_prepare($conn, $sql);

// Mengikat seluruh parameter filter ke query.
if ($parameter) {
    mysqli_stmt_bind_param($stmt, $tipe, ...$parameter);
}

// Menjalankan query dan mengambil hasilnya.
mysqli_stmt_execute($stmt);
$hasil = mysqli_stmt_get_result($stmt);

// Memanggil komponen tampilan bersama.
include '../komponen/kepala.php';
include '../komponen/navigasi.php';
?>

<main class="container">
    <div class="header-halaman">
        <div>
            <h1>Daftar Pengajuan</h1>
            <p class="subtitle">Cari dan periksa pengajuan prestasi mahasiswa.</p>
            <small class="breadcrumb">Beranda &gt; Pengajuan</small>
        </div>
    </div>

    <!-- Form filter mengirim pilihan ke halaman ini menggunakan metode GET. -->
    <div class="kartu-tabel">
        <form method="GET" action="pengajuan.php">
            <div class="form-group">
                <label for="cari">Cari judul atau nama mahasiswa</label>
                <input type="text" id="cari" name="cari"
                       value="<?= htmlspecialchars($cari); ?>"
                       placeholder="Masukkan kata kunci">
            </div>

            <div class="form-group">
                <label for="status">Status</label>
                <select id="status" name="status">
                    <option value="">Semua Status</option>
                    <option value="terkirim" <?= $status === 'terkirim' ? 'selected' : ''; ?>>Terkirim</option>
                    <option value="tolak" <?= $status === 'tolak' ? 'selected' : ''; ?>>Tolak</option>
                    <option value="terbit" <?= $status === 'terbit' ? 'selected' : ''; ?>>Terbit</option>
                </select>
            </div>

            <div class="form-group">
                <label for="kategori">Kategori</label>
                <select id="kategori" name="kategori">
                    <option value="">Semua Kategori</option>
                    <option value="akademik" <?= $kategori === 'akademik' ? 'selected' : ''; ?>>Akademik</option>
                    <option value="nonakademik" <?= $kategori === 'nonakademik' ? 'selected' : ''; ?>>Nonakademik</option>
                </select>
            </div>

            <div class="form-group">
                <label for="tingkat">Tingkat Kegiatan</label>
                <select id="tingkat" name="tingkat">
                    <option value="">Semua Tingkat</option>
                    <?php foreach ($daftar_tingkat as $pilihan): ?>
                        <option value="<?= htmlspecialchars($pilihan); ?>"
                            <?= $tingkat === $pilihan ? 'selected' : ''; ?>>
                            <?= htmlspecialchars(ucwords(str_replace('_', ' ', $pilihan))); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <button type="submit" class="tombol tombol-biru">Terapkan Filter</button>
            <a href="pengajuan.php" class="tombol tombol-outline">Reset</a>
        </form>
    </div>

    <!-- Tabel menampilkan data sesuai filter yang dipilih. -->
    <div class="kartu-tabel">
        <h2>Hasil Pengajuan</h2>
        <table class="tabel">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Mahasiswa</th>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Tingkat</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($hasil) > 0): ?>
                    <?php $no = 1; ?>
                    <?php while ($row = mysqli_fetch_assoc($hasil)): ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= htmlspecialchars($row['nama_lengkap']); ?></td>
                            <td><?= htmlspecialchars($row['judul']); ?></td>
                            <td><?= htmlspecialchars(ucfirst($row['kategori'])); ?></td>
                            <td><?= htmlspecialchars(ucwords(str_replace('_', ' ', $row['tingkat_kegiatan']))); ?></td>
                            <td><?= date('d-m-Y', strtotime($row['tanggal_kegiatan'])); ?></td>
                            <td><?= htmlspecialchars(ucfirst($row['status'])); ?></td>
                            <td>
                                <a class="tombol tombol-biru tombol-kecil"
                                   href="detail_pengajuan.php?id=<?= (int) $row['id_pengajuan']; ?>">
                                    Periksa
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" class="text-center">Data pengajuan tidak ditemukan.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>

<?php
// Memanggil footer dari komponen bersama.
include '../komponen/kaki.php';
?>
