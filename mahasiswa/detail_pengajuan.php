<?php
// Wajib login dan load koneksi database
require_once '../pemeriksaan/cek_autentikasi.php';
require_once '../konfigurasi/basis_data.php';
/** @var mysqli $conn */

// Hanya mahasiswa yang boleh mengakses halaman ini
if ($_SESSION['peran'] !== 'mahasiswa') {
    header('Location: ../media/dasbor.php');
    exit;
}

// Mengambil ID pengajuan dari URL dan ID pengguna dari session
$id_pengajuan = intval($_GET['id'] ?? 0);
$id_pengguna = $_SESSION['id_pengguna'];

// Mengambil detail lengkap pengajuan (dibatasi agar hanya bisa melihat milik sendiri)
$query = "SELECT * FROM pengajuan WHERE id_pengajuan = ? AND id_pengguna = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, 'ii', $id_pengajuan, $id_pengguna);
mysqli_stmt_execute($stmt);
$data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

// Jika pengajuan tidak ada atau bukan miliknya, kembalikan ke halaman daftar
if (!$data) {
    header('Location: pengajuan.php?pesan=Data tidak ditemukan');
    exit;
}

// Mengambil riwayat verifikasi (misal catatan penolakan dari Tim Media)
$q_verif = "SELECT * FROM riwayat_verifikasi WHERE id_pengajuan = ? ORDER BY diperiksa_pada DESC";
$s_verif = mysqli_prepare($conn, $q_verif);
mysqli_stmt_bind_param($s_verif, 'i', $id_pengajuan);
mysqli_stmt_execute($s_verif);
$riwayat = mysqli_stmt_get_result($s_verif);

// Mengambil data publikasi dari tabel publikasi jika pengajuan sudah diterbitkan
$q_pub = "SELECT * FROM publikasi WHERE id_pengajuan = ? LIMIT 1";
$s_pub = mysqli_prepare($conn, $q_pub);
mysqli_stmt_bind_param($s_pub, 'i', $id_pengajuan);
mysqli_stmt_execute($s_pub);
$publikasi = mysqli_fetch_assoc(mysqli_stmt_get_result($s_pub));

include '../komponen/kepala.php';
include '../komponen/navigasi.php';
?>

<main class="container">
    <div class="header-halaman">
        <div>
            <h1>Detail Pengajuan</h1>
            <small class="breadcrumb">Beranda &gt; Pengajuan Saya &gt; Detail</small>
        </div>
    </div>

    <!-- Menampilkan seluruh rincian pengajuan -->
    <div class="kartu-detail">
        <p><strong>Judul Prestasi:</strong> <?= htmlspecialchars($data['judul']) ?></p>
        <p><strong>Status:</strong> 
            <?php if ($data['status'] === 'terbit'): ?>
                <span class="badge status-terbit">✓ Terbit</span>
            <?php elseif ($data['status'] === 'tolak'): ?>
                <span class="badge status-tolak">✕ Tolak</span>
            <?php else: ?>
                <span class="badge status-terkirim">Terkirim</span>
            <?php endif; ?>
        </p>
        <p><strong>Kategori:</strong> <?= htmlspecialchars($data['kategori']) ?> (<?= htmlspecialchars($data['subkategori']) ?>)</p>
        <p><strong>Nama Kegiatan:</strong> <?= htmlspecialchars($data['nama_kegiatan']) ?></p>
        <!-- '?:' '-' artinya jika nilainya kosong, tampilkan tanda strip '-' -->
        <p><strong>Penyelenggara:</strong> <?= htmlspecialchars($data['penyelenggara']) ?: '-' ?></p>
        <p><strong>Tanggal Kegiatan:</strong> <?= date('d M Y', strtotime($data['tanggal_kegiatan'])) ?></p>
        <p><strong>Tingkat:</strong> <?= htmlspecialchars($data['tingkat_kegiatan']) ?: '-' ?></p>
        <p><strong>Lokasi:</strong> <?= htmlspecialchars($data['lokasi']) ?: '-' ?></p>
        <p><strong>Capaian:</strong> <?= htmlspecialchars($data['capaian']) ?: '-' ?></p>
        <!-- nl2br mengubah baris baru (Enter) menjadi tag <br> agar rapi di HTML -->
        <p><strong>Deskripsi:</strong><br><?= nl2br(htmlspecialchars($data['deskripsi'])) ?: '-' ?></p>
        <!-- target="_blank" membuka link bukti di tab baru -->
        <p><strong>Tautan Bukti:</strong> <a href="<?= htmlspecialchars($data['tautan_bukti']) ?>" target="_blank" rel="noopener">Lihat Bukti</a></p>
    </div>

    <!-- Blok ini hanya muncul jika data publikasi sudah ada di tabel publikasi -->
    <?php if ($publikasi): ?>
        <div class="kartu-detail">
            <h2>Informasi Publikasi</h2>
            <p><strong>Media Publikasi:</strong> <?= htmlspecialchars($publikasi['media_publikasi']) ?></p>
            <p><strong>Tautan Publikasi:</strong> <a href="<?= htmlspecialchars($publikasi['tautan_publikasi']) ?>" target="_blank" rel="noopener">Buka Publikasi</a></p>
            <p><strong>Diterbitkan pada:</strong> <?= date('d M Y, H:i', strtotime($publikasi['diterbitkan_pada'])) ?></p>
        </div>
    <?php endif; ?>

    <!-- Tabel riwayat verifikasi oleh Tim Media -->
    <div class="kartu-tabel">
        <h2>Riwayat Verifikasi</h2>
        <table class="tabel">
            <thead>
                <tr>
                    <th>Keputusan</th>
                    <th>Catatan</th>
                    <th>Diperiksa Pada</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($riwayat) > 0): ?>
                    <?php while ($r = mysqli_fetch_assoc($riwayat)): ?>
                        <tr>
                            <td><?= htmlspecialchars(ucfirst($r['keputusan'])) ?></td>
                            <td><?= htmlspecialchars($r['catatan']) ?></td>
                            <td><?= date('d M Y, H:i', strtotime($r['diperiksa_pada'])) ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="3" class="text-center">Belum ada riwayat verifikasi.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="aksi-form">
        <!-- Tombol edit hanya muncul jika status belum terbit -->
        <?php if ($data['status'] !== 'terbit'): ?>
            <a href="ubah_pengajuan.php?id=<?= $data['id_pengajuan'] ?>" class="tombol tombol-biru">Ubah / Perbaiki</a>
        <?php endif; ?>
        <a href="pengajuan.php" class="tombol">Kembali ke Pengajuan Saya</a>
    </div>
</main>

<?php include '../komponen/kaki.php'; ?>