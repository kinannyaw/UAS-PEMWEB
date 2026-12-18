<?php
// Memastikan user sudah login dan memuat koneksi database
require_once '../pemeriksaan/cek_autentikasi.php';
require_once '../konfigurasi/basis_data.php';
/** @var mysqli $conn */

// Membatasi akses hanya untuk peran mahasiswa
if ($_SESSION['peran'] !== 'mahasiswa') {
    header('Location: ../media/dasbor.php');
    exit;
}

// Mengambil ID mahasiswa yang sedang login
$id_pengguna = $_SESSION['id_pengguna'];

// Mengambil semua data pengajuan milik mahasiswa ini, diurutkan dari yang paling baru dibuat
$query = "SELECT * FROM pengajuan WHERE id_pengguna = ? ORDER BY dibuat_pada DESC";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, 'i', $id_pengguna);
mysqli_stmt_execute($stmt);
$hasil = mysqli_stmt_get_result($stmt);

// Memanggil template tampilan atas dan navigasi
include '../komponen/kepala.php';
include '../komponen/navigasi.php';
?>

<main class="container">
    <div class="header-halaman">
        <div>
            <h1>Pengajuan Saya</h1>
            <p class="subtitle">Daftar pengajuan prestasi yang telah Anda ajukan.</p>
            <small class="breadcrumb">Beranda &gt; Pengajuan Saya</small>
        </div>
        <!-- Tombol untuk membuka form tambah pengajuan baru -->
        <a href="tambah_pengajuan.php" class="tombol tombol-biru">+ Ajukan Prestasi</a>
    </div>

    <!-- Menampilkan pesan notifikasi jika ada parameter ?pesan=... di URL -->
    <?php if (isset($_GET['pesan'])): ?>
        <div class="alert"><?= htmlspecialchars($_GET['pesan']) ?></div>
    <?php endif; ?>

    <div class="kartu-tabel">
        <h2>Daftar Pengajuan Prestasi</h2>
        <table class="tabel">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul Prestasi</th>
                    <th>Kategori</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($hasil) > 0): ?>
                    <?php $no = 1; while ($row = mysqli_fetch_assoc($hasil)): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($row['judul']) ?></td>
                            <td><span class="badge-kategori"><?= htmlspecialchars($row['kategori']) ?></span></td>
                            <td><?= date('d M Y', strtotime($row['tanggal_kegiatan'])) ?></td>
                            <td>
                                <?php if ($row['status'] === 'terbit'): ?>
                                    <span class="badge status-terbit">✓ Terbit</span>
                                <?php elseif ($row['status'] === 'tolak'): ?>
                                    <span class="badge status-tolak">✕ Tolak</span>
                                <?php else: ?>
                                    <span class="badge status-terkirim">Terkirim</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <!-- Tombol untuk melihat detail lengkap -->
                                <a href="detail_pengajuan.php?id=<?= $row['id_pengajuan'] ?>" class="tombol tombol-biru tombol-kecil">Detail</a>
                                <!-- Tombol Ubah & Hapus hanya muncul jika status belum 'terbit' -->
                                <?php if ($row['status'] !== 'terbit'): ?>
                                    <a href="ubah_pengajuan.php?id=<?= $row['id_pengajuan'] ?>" class="tombol tombol-kecil">Ubah</a>
                                    <!-- onclick confirm memunculkan popup konfirmasi sebelum menghapus -->
                                    <a href="../aksi/hapus_pengajuan.php?id=<?= $row['id_pengajuan'] ?>" class="tombol tombol-merah tombol-kecil" onclick="return confirm('Yakin ingin menghapus pengajuan ini?')">Hapus</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="6" class="text-center">Belum ada data pengajuan.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>

<?php include '../komponen/kaki.php'; ?>