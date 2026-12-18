<?php
// Memastikan halaman hanya dapat dibuka oleh Tim Media.
require_once '../pemeriksaan/cek_media.php';

// Menghubungkan halaman dengan database.
require_once '../konfigurasi/basis_data.php';

// Membuat token form jika belum tersedia di sesi.
if (empty($_SESSION['token_form'])) {
    $_SESSION['token_form'] = bin2hex(random_bytes(32));
}

// Mengambil ID pengajuan jika halaman dibuka dari tombol Detail.
$id_pengajuan = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

// Mengambil daftar pengajuan yang sudah terbit atau masih menunggu publikasi.
$sql = "SELECT p.id_pengajuan, p.judul, p.status, u.nama_lengkap
        FROM pengajuan p
        JOIN pengguna u ON p.id_pengguna = u.id_pengguna
        ORDER BY p.dibuat_pada DESC";
$hasil = mysqli_query($conn, $sql);

// Jika ada ID pada URL, ambil data pengajuan tersebut.
$pilihan = null;
if ($id_pengajuan) {
    $stmt = mysqli_prepare($conn, "SELECT id_pengajuan, judul, status FROM pengajuan WHERE id_pengajuan = ?");
    mysqli_stmt_bind_param($stmt, 'i', $id_pengajuan);
    mysqli_stmt_execute($stmt);
    $pilihan = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}

// Memanggil komponen tampilan.
include '../komponen/kepala.php';
include '../komponen/navigasi.php';
?>

<main class="container">
    <div class="header-halaman">
        <div>
            <h1>Publikasi Prestasi</h1>
            <p class="subtitle">Catat media dan tautan publikasi prestasi mahasiswa.</p>
            <small class="breadcrumb">Beranda &gt; Publikasi</small>
        </div>
    </div>

    <!-- Form pencatatan publikasi. -->
    <div class="kartu-tabel">
        <h2>Tambah Publikasi</h2>

        <?php if ($pilihan && $pilihan['status'] !== 'terkirim'): ?>
            <p class="alert">Pengajuan ini tidak lagi berstatus terkirim sehingga tidak dapat dipublikasikan melalui formulir ini.</p>
        <?php endif; ?>

        <form method="POST" action="../aksi/simpan_publikasi.php">
            <input type="hidden" name="token_form" value="<?= htmlspecialchars($_SESSION['token_form']); ?>">

            <div class="form-group">
                <label for="id_pengajuan">Pilih Pengajuan</label>
                <select name="id_pengajuan" id="id_pengajuan" required>
                    <option value="">-- Pilih pengajuan --</option>
                    <?php
                    // Mengulang daftar pengajuan untuk mengisi pilihan pada dropdown.
                    mysqli_data_seek($hasil, 0);
                    while ($row = mysqli_fetch_assoc($hasil)):
                    ?>
                        <?php if ($row['status'] === 'terkirim'): ?>
                            <option value="<?= (int) $row['id_pengajuan']; ?>"
                                <?= ($id_pengajuan === (int) $row['id_pengajuan']) ? 'selected' : ''; ?>>
                                <?= htmlspecialchars($row['judul'] . ' - ' . $row['nama_lengkap']); ?>
                            </option>
                        <?php endif; ?>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="media_publikasi">Media Publikasi</label>
                <select name="media_publikasi" id="media_publikasi" required>
                    <option value="">-- Pilih media --</option>
                    <option value="instagram">Instagram</option>
                    <option value="situs_web">Situs Web</option>
                    <option value="facebook">Facebook</option>
                    <option value="lainnya">Lainnya</option>
                </select>
            </div>

            <div class="form-group">
                <label for="tautan_publikasi">Tautan Publikasi</label>
                <input type="url" name="tautan_publikasi" id="tautan_publikasi"
                       maxlength="500" placeholder="https://..." required>
            </div>

            <button type="submit" class="tombol tombol-biru">Simpan Publikasi</button>
        </form>
    </div>

    <!-- Daftar pengajuan yang sudah memiliki tautan publikasi. -->
    <div class="kartu-tabel">
        <h2>Daftar Prestasi Terbit</h2>
        <?php
        // Mengambil daftar publikasi beserta judul dan nama penerbit.
        $sql_terbit = "SELECT p.judul, u.nama_lengkap, pb.media_publikasi,
                              pb.tautan_publikasi, pb.diterbitkan_pada
                       FROM publikasi pb
                       JOIN pengajuan p ON pb.id_pengajuan = p.id_pengajuan
                       JOIN pengguna u ON pb.id_penerbit = u.id_pengguna
                       ORDER BY pb.diterbitkan_pada DESC";
        $hasil_terbit = mysqli_query($conn, $sql_terbit);
        ?>
        <table class="tabel">
            <thead>
                <tr>
                    <th>Judul Prestasi</th>
                    <th>Mahasiswa</th>
                    <th>Media</th>
                    <th>Tautan</th>
                    <th>Tanggal Terbit</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($hasil_terbit) > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($hasil_terbit)): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['judul']); ?></td>
                            <td><?= htmlspecialchars($row['nama_lengkap']); ?></td>
                            <td><?= htmlspecialchars(ucwords(str_replace('_', ' ', $row['media_publikasi']))); ?></td>
                            <td>
                                <a href="<?= htmlspecialchars($row['tautan_publikasi']); ?>"
                                   target="_blank" rel="noopener">Buka tautan</a>
                            </td>
                            <td><?= date('d-m-Y', strtotime($row['diterbitkan_pada'])); ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="5" class="text-center">Belum ada publikasi.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>

<?php
// Memanggil footer dari komponen bersama.
include '../komponen/kaki.php';
?>
