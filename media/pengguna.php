<?php
// Memastikan pengguna yang membuka halaman adalah Tim Media.
require_once __DIR__ . '/../pemeriksaan/cek_media.php';

// Menghubungkan halaman ke database.
require_once __DIR__ . '/../konfigurasi/basis_data.php';

// Mengambil kata kunci dan peran dari filter.
$cari = trim($_GET['cari'] ?? '');
$peran = $_GET['peran'] ?? '';

// Menyiapkan query dasar untuk menampilkan daftar pengguna.
$sql = "SELECT id_pengguna, nama_lengkap, nomor_identitas, surel, peran, dibuat_pada
        FROM pengguna
        WHERE 1 = 1";

// Menyimpan parameter filter.
$parameter = [];
$tipe = '';

// Mencari nama, NIM, atau email jika kata kunci diisi.
if ($cari !== '') {
    $sql .= " AND (nama_lengkap LIKE ? OR nomor_identitas LIKE ? OR surel LIKE ?)";
    $kata_cari = '%' . $cari . '%';
    $parameter[] = $kata_cari;
    $parameter[] = $kata_cari;
    $parameter[] = $kata_cari;
    $tipe .= 'sss';
}

// Menyaring pengguna berdasarkan peran.
if (in_array($peran, ['mahasiswa', 'media'], true)) {
    $sql .= " AND peran = ?";
    $parameter[] = $peran;
    $tipe .= 's';
}

// Mengurutkan pengguna berdasarkan waktu pendaftaran.
$sql .= " ORDER BY dibuat_pada DESC";

// Menyiapkan dan menjalankan query.
$stmt = mysqli_prepare($conn, $sql);
if ($parameter) {
    mysqli_stmt_bind_param($stmt, $tipe, ...$parameter);
}
mysqli_stmt_execute($stmt);
$hasil = mysqli_stmt_get_result($stmt);

// Memanggil komponen tampilan bersama.
include '../komponen/kepala.php';
include '../komponen/navigasi.php';
?>

<main class="container">
    <div class="header-halaman">
        <div>
            <h1>Kelola Pengguna</h1>
            <p class="subtitle">Lihat dan cari akun mahasiswa maupun Tim Media.</p>
            <small class="breadcrumb">Beranda &gt; Pengguna</small>
        </div>
    </div>

    <!-- Form pencarian dan filter peran pengguna. -->
    <div class="kartu-tabel">
        <form method="GET" action="pengguna.php">
            <div class="form-group">
                <label for="cari">Cari pengguna</label>
                <input type="text" id="cari" name="cari"
                       value="<?= htmlspecialchars($cari); ?>"
                       placeholder="Nama, NIM, atau email">
            </div>

            <div class="form-group">
                <label for="peran">Peran</label>
                <select id="peran" name="peran">
                    <option value="">Semua Peran</option>
                    <option value="mahasiswa" <?= $peran === 'mahasiswa' ? 'selected' : ''; ?>>Mahasiswa</option>
                    <option value="media" <?= $peran === 'media' ? 'selected' : ''; ?>>Tim Media</option>
                </select>
            </div>

            <button type="submit" class="tombol tombol-biru">Cari</button>
            <a href="pengguna.php" class="tombol tombol-outline">Reset</a>
        </form>
    </div>

    <!-- Tabel data akun pengguna; kata sandi tidak ditampilkan. -->
    <div class="kartu-tabel">
        <h2>Daftar Pengguna</h2>
        <table class="tabel">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Lengkap</th>
                    <th>NIM</th>
                    <th>Email</th>
                    <th>Peran</th>
                    <th>Tanggal Terdaftar</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($hasil) > 0): ?>
                    <?php $no = 1; ?>
                    <?php while ($row = mysqli_fetch_assoc($hasil)): ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= htmlspecialchars($row['nama_lengkap']); ?></td>
                            <td><?= htmlspecialchars($row['nomor_identitas'] ?: '-'); ?></td>
                            <td><?= htmlspecialchars($row['surel']); ?></td>
                            <td><?= htmlspecialchars(ucfirst($row['peran'])); ?></td>
                            <td><?= date('d-m-Y', strtotime($row['dibuat_pada'])); ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="6" class="text-center">Pengguna tidak ditemukan.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>

<?php
// Memanggil footer bersama.
include '../komponen/kaki.php';
?>
