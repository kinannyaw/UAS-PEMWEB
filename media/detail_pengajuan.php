<?php
// Memeriksa sesi login dan hak akses Tim Media.
require_once __DIR__ . '/../pemeriksaan/cek_media.php';

// Menghubungkan halaman dengan database.
require_once __DIR__ . '/../konfigurasi/basis_data.php';

// Mengambil ID pengajuan dari alamat halaman.
$id_pengajuan = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

// Jika ID tidak valid, kembalikan pengguna ke daftar pengajuan.
if (!$id_pengajuan) {
    header('Location: pengajuan.php');
    exit;
}

// Mengambil detail pengajuan beserta identitas mahasiswa.
$sql = "SELECT p.*, u.nama_lengkap, u.nomor_identitas, u.surel
        FROM pengajuan p
        JOIN pengguna u ON p.id_pengguna = u.id_pengguna
        WHERE p.id_pengajuan = ?";

// Menyiapkan dan menjalankan query detail.
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, 'i', $id_pengajuan);
mysqli_stmt_execute($stmt);
$pengajuan = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

// Jika data tidak ditemukan, kembali ke daftar pengajuan.
if (!$pengajuan) {
    header('Location: pengajuan.php');
    exit;
}

// Mengambil riwayat keputusan untuk pengajuan ini.
$sql_riwayat = "SELECT r.*, u.nama_lengkap AS nama_pemeriksa
                FROM riwayat_verifikasi r
                JOIN pengguna u ON r.id_pemeriksa = u.id_pengguna
                WHERE r.id_pengajuan = ?
                ORDER BY r.diperiksa_pada DESC";
$stmt_riwayat = mysqli_prepare($conn, $sql_riwayat);
mysqli_stmt_bind_param($stmt_riwayat, 'i', $id_pengajuan);
mysqli_stmt_execute($stmt_riwayat);
$riwayat = mysqli_stmt_get_result($stmt_riwayat);

// Mengambil data publikasi yang sudah dicatat.
$sql_publikasi = "SELECT * FROM publikasi
                  WHERE id_pengajuan = ?
                  ORDER BY diterbitkan_pada DESC";
$stmt_publikasi = mysqli_prepare($conn, $sql_publikasi);
mysqli_stmt_bind_param($stmt_publikasi, 'i', $id_pengajuan);
mysqli_stmt_execute($stmt_publikasi);
$publikasi = mysqli_stmt_get_result($stmt_publikasi);

// Membuat token sederhana untuk memastikan form berasal dari sesi yang aktif.
if (empty($_SESSION['token_form'])) {
    $_SESSION['token_form'] = bin2hex(random_bytes(32));
}

// Memanggil komponen tampilan.
include '../komponen/kepala.php';
include '../komponen/navigasi.php';
?>

<main class="container">
    <div class="header-halaman">
        <div>
            <h1>Detail Pengajuan</h1>
            <p class="subtitle">Periksa informasi dan riwayat prestasi mahasiswa.</p>
            <small class="breadcrumb">Beranda &gt; Pengajuan &gt; Detail</small>
        </div>
        <a href="pengajuan.php" class="tombol tombol-outline">Kembali</a>
    </div>

    <!-- Menampilkan informasi utama pengajuan. -->
    <div class="kartu-tabel">
        <h2>Informasi Mahasiswa</h2>
        <p><strong>Nama:</strong> <?= htmlspecialchars($pengajuan['nama_lengkap']); ?></p>
        <p><strong>NIM:</strong> <?= htmlspecialchars($pengajuan['nomor_identitas'] ?? '-'); ?></p>
        <p><strong>Email:</strong> <?= htmlspecialchars($pengajuan['surel']); ?></p>

        <h2>Informasi Prestasi</h2>
        <p><strong>Judul:</strong> <?= htmlspecialchars($pengajuan['judul']); ?></p>
        <p><strong>Kategori:</strong> <?= htmlspecialchars(ucfirst($pengajuan['kategori'])); ?></p>
        <p><strong>Subkategori:</strong> <?= htmlspecialchars($pengajuan['subkategori']); ?></p>
        <p><strong>Nama kegiatan:</strong> <?= htmlspecialchars($pengajuan['nama_kegiatan']); ?></p>
        <p><strong>Penyelenggara:</strong> <?= htmlspecialchars($pengajuan['penyelenggara']); ?></p>
        <p><strong>Tanggal kegiatan:</strong> <?= date('d-m-Y', strtotime($pengajuan['tanggal_kegiatan'])); ?></p>
        <p><strong>Lokasi:</strong> <?= htmlspecialchars($pengajuan['lokasi'] ?: '-'); ?></p>
        <p><strong>Tingkat:</strong> <?= htmlspecialchars(ucwords(str_replace('_', ' ', $pengajuan['tingkat_kegiatan']))); ?></p>
        <p><strong>Capaian:</strong> <?= htmlspecialchars($pengajuan['capaian']); ?></p>
        <p><strong>Deskripsi:</strong><br><?= nl2br(htmlspecialchars($pengajuan['deskripsi'])); ?></p>
        <p><strong>Status:</strong> <?= htmlspecialchars(ucfirst($pengajuan['status'])); ?></p>

        <?php if (!empty($pengajuan['tautan_bukti'])): ?>
            <p>
                <strong>Bukti:</strong>
                <a href="<?= htmlspecialchars($pengajuan['tautan_bukti']); ?>" target="_blank" rel="noopener">
                    Buka tautan bukti
                </a>
            </p>
        <?php endif; ?>
    </div>

    <!-- Form penolakan hanya muncul jika status masih terkirim. -->
    <?php if ($pengajuan['status'] === 'terkirim'): ?>
        <div class="kartu-tabel">
            <h2>Tolak Pengajuan</h2>
            <form method="POST" action="../aksi/tolak_pengajuan.php">
                <input type="hidden" name="id_pengajuan" value="<?= (int) $id_pengajuan; ?>">
                <input type="hidden" name="token_form" value="<?= htmlspecialchars($_SESSION['token_form']); ?>">

                <div class="form-group">
                    <label for="catatan">Alasan penolakan</label>
                    <textarea id="catatan" name="catatan" rows="4" required
                              placeholder="Tuliskan alasan penolakan secara jelas"></textarea>
                </div>

                <button type="submit" class="tombol tombol-merah"
                        onclick="return confirm('Yakin ingin menolak pengajuan ini?')">
                    Tolak Pengajuan
                </button>
            </form>
        </div>

        <div class="kartu-tabel">
            <h2>Publikasikan Pengajuan</h2>
            <p>Jika prestasi layak diterbitkan, lanjutkan ke halaman publikasi.</p>
            <a href="publikasi.php?id=<?= (int) $id_pengajuan; ?>" class="tombol tombol-biru">
                Catat Publikasi
            </a>
        </div>
    <?php endif; ?>

    <!-- Menampilkan riwayat pemeriksaan yang tersimpan. -->
    <div class="kartu-tabel">
        <h2>Riwayat Pemeriksaan</h2>
        <?php if (mysqli_num_rows($riwayat) > 0): ?>
            <table class="tabel">
                <thead>
                    <tr>
                        <th>Keputusan</th>
                        <th>Catatan</th>
                        <th>Pemeriksa</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($riwayat)): ?>
                        <tr>
                            <td><?= htmlspecialchars(ucfirst($row['keputusan'])); ?></td>
                            <td><?= htmlspecialchars($row['catatan'] ?? '-'); ?></td>
                            <td><?= htmlspecialchars($row['nama_pemeriksa']); ?></td>
                            <td><?= date('d-m-Y H:i', strtotime($row['diperiksa_pada'])); ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>Belum ada riwayat pemeriksaan.</p>
        <?php endif; ?>
    </div>

    <!-- Menampilkan tautan publikasi jika sudah pernah diterbitkan. -->
    <div class="kartu-tabel">
        <h2>Riwayat Publikasi</h2>
        <?php if (mysqli_num_rows($publikasi) > 0): ?>
            <table class="tabel">
                <thead>
                    <tr>
                        <th>Media</th>
                        <th>Tautan</th>
                        <th>Tanggal Terbit</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($publikasi)): ?>
                        <tr>
                            <td><?= htmlspecialchars(ucwords(str_replace('_', ' ', $row['media_publikasi']))); ?></td>
                            <td>
                                <a href="<?= htmlspecialchars($row['tautan_publikasi']); ?>"
                                   target="_blank" rel="noopener">Lihat publikasi</a>
                            </td>
                            <td><?= date('d-m-Y', strtotime($row['diterbitkan_pada'])); ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>Belum ada publikasi.</p>
        <?php endif; ?>
    </div>
</main>

<?php
// Memanggil footer bersama.
include '../komponen/kaki.php';
?>
