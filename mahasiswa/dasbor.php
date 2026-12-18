<?php
// Memanggil file pengecekan login agar halaman ini tidak bisa dibuka tanpa login
require_once '../pemeriksaan/cek_autentikasi.php';
// Memanggil file koneksi database ($conn)
require_once '../konfigurasi/basis_data.php';
/** @var mysqli $conn */

// Cek apakah yang login benar-benar 'mahasiswa'; jika bukan, arahkan ke dasbor tim media
if ($_SESSION['peran'] !== 'mahasiswa') {
    header('Location: ../media/dasbor.php');
    exit;
}

// Mengambil ID pengguna yang sedang login dari variabel sesi
$id_pengguna = $_SESSION['id_pengguna'];

// Menyiapkan query untuk menghitung total pengajuan berdasarkan masing-masing status
$query_stat = "SELECT 
    COUNT(*) as total,
    SUM(CASE WHEN status = 'terkirim' THEN 1 ELSE 0 END) as terkirim,
    SUM(CASE WHEN status = 'tolak' THEN 1 ELSE 0 END) as tolak,
    SUM(CASE WHEN status = 'terbit' THEN 1 ELSE 0 END) as terbit
    FROM pengajuan WHERE id_pengguna = ?";
// Menggunakan prepared statement agar aman dari SQL Injection
$stmt_stat = mysqli_prepare($conn, $query_stat);
// Memasukkan $id_pengguna ke tanda '?' dengan tipe data integer ('i')
mysqli_stmt_bind_param($stmt_stat, 'i', $id_pengguna);
// Menjalankan query ke database
mysqli_stmt_execute($stmt_stat);
// Mengambil hasil query statistik sebagai array asosiatif
$stat = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt_stat));

// Menyiapkan query untuk mengambil maksimal 5 pengajuan terbaru milik mahasiswa ini
$query_terbaru = "SELECT id_pengajuan, judul, kategori, tanggal_kegiatan, status 
                  FROM pengajuan WHERE id_pengguna = ? 
                  ORDER BY dibuat_pada DESC LIMIT 5";
$stmt_terbaru = mysqli_prepare($conn, $query_terbaru);
mysqli_stmt_bind_param($stmt_terbaru, 'i', $id_pengguna);
mysqli_stmt_execute($stmt_terbaru);
// Menyimpan seluruh baris hasil query ke variabel $terbaru
$terbaru = mysqli_stmt_get_result($stmt_terbaru);

// Memanggil komponen header (kepala) dan sidebar/navbar (navigasi) buatan Anggota 2
include '../komponen/kepala.php';
require_once '../komponen/navigasi.php';
?>

<main class="container">
    <h1>Dashboard Mahasiswa</h1>

    <!-- Banner sapaan dengan nama lengkap pengguna dari session -->
    <div class="banner-sapaan">
        <!-- htmlspecialchars digunakan untuk mencegah serangan XSS -->
        <h2>Selamat Datang, <?= htmlspecialchars($_SESSION['nama_lengkap']) ?>!</h2>
        <p>Ini adalah dashboard RAMS (Recognition and Achievement Management System). Ajukan pengakuan prestasi dan pantau status pengajuan Anda di sini.</p>
    </div>

    <!-- 4 Kartu Statistik; '?? 0' artinya jika data kosong (null), tampilkan angka 0 -->
    <div class="grid-kartu">
        <div class="kartu kartu-biru">
            <h3>Total</h3>
            <p class="angka"><?= $stat['total'] ?? 0 ?></p>
            <small>Total seluruh pengajuan</small>
        </div>
        <div class="kartu kartu-kuning">
            <h3>Terkirim</h3>
            <p class="angka"><?= $stat['terkirim'] ?? 0 ?></p>
            <small>Pengajuan menunggu verifikasi</small>
        </div>
        <div class="kartu kartu-merah">
            <h3>Tolak</h3>
            <p class="angka"><?= $stat['tolak'] ?? 0 ?></p>
            <small>Pengajuan ditolak</small>
        </div>
        <div class="kartu kartu-hijau">
            <h3>Terbit</h3>
            <p class="angka"><?= $stat['terbit'] ?? 0 ?></p>
            <small>Pengajuan telah diterbitkan</small>
        </div>
    </div>

    <!-- Tabel daftar 5 pengajuan terbaru -->
    <div class="kartu-tabel">
        <div class="header-tabel">
            <h2>Pengajuan Terbaru</h2>
            <a href="pengajuan.php" class="tombol tombol-outline">Lihat Semua Pengajuan &gt;</a>
        </div>
        <table class="tabel">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Judul Pengajuan</th>
                    <th>Jenis Prestasi</th>
                    <th>Tanggal Pengajuan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <!-- Cek apakah ada baris data pengajuan (lebih dari 0) -->
                <?php if (mysqli_num_rows($terbaru) > 0): ?>
                    <!-- Perulangan while untuk menampilkan setiap baris data -->
                    <?php $no = 1; while ($row = mysqli_fetch_assoc($terbaru)): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($row['judul']) ?></td>
                            <td><span class="badge-kategori"><?= htmlspecialchars($row['kategori']) ?></span></td>
                            <!-- Mengubah format tanggal database (YYYY-MM-DD) menjadi format rapi (DD Mon YYYY) -->
                            <td><?= date('d M Y', strtotime($row['tanggal_kegiatan'])) ?></td>
                            <td>
                                <!-- Menampilkan warna dan teks badge sesuai status -->
                                <?php if ($row['status'] === 'terbit'): ?>
                                    <span class="badge status-terbit">✓ Terbit</span>
                                <?php elseif ($row['status'] === 'tolak'): ?>
                                    <span class="badge status-tolak">✕ Tolak</span>
                                <?php else: ?>
                                    <span class="badge status-terkirim">Terkirim</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <!-- Tautan ke halaman detail sambil mengirim ID pengajuan lewat URL (?id=...) -->
                                <a href="detail_pengajuan.php?id=<?= $row['id_pengajuan'] ?>" class="tombol tombol-biru tombol-kecil">Lihat</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <!-- Pesan jika belum ada pengajuan sama sekali -->
                    <tr><td colspan="6" class="text-center">Belum ada pengajuan.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>

<?php // Memanggil komponen footer buatan Anggota 2
include '../komponen/kaki.php'; ?>
