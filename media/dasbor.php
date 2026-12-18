<?php
// Memeriksa login dan memastikan pengguna yang masuk adalah Tim Media.
require_once __DIR__ . '/../pemeriksaan/cek_media.php';

// Menghubungkan halaman dengan database RAMS.
require_once __DIR__ . '/../konfigurasi/basis_data.php';

// Menghitung jumlah seluruh pengajuan dan jumlah berdasarkan status.
$query_statistik = "SELECT
    COUNT(*) AS total,
    SUM(status = 'terkirim') AS terkirim,
    SUM(status = 'tolak') AS tolak,
    SUM(status = 'terbit') AS terbit
    FROM pengajuan";

// Menjalankan query statistik.
$hasil_statistik = mysqli_query($conn, $query_statistik);

// Mengubah hasil query menjadi array agar mudah ditampilkan.
$statistik = mysqli_fetch_assoc($hasil_statistik);

// Mengambil lima pengajuan terbaru untuk ditampilkan di dasbor.
$query_terbaru = "SELECT p.id_pengajuan, p.judul, p.kategori,
                         p.tanggal_kegiatan, p.status, u.nama_lengkap
                  FROM pengajuan p
                  JOIN pengguna u ON p.id_pengguna = u.id_pengguna
                  ORDER BY p.dibuat_pada DESC
                  LIMIT 5";

// Menjalankan query pengajuan terbaru.
$hasil_terbaru = mysqli_query($conn, $query_terbaru);

// Memanggil header dan navigasi yang sudah dibuat Anggota 2.
include '../komponen/kepala.php';
include '../komponen/navigasi.php';
?>

<main class="container">
    <!-- Judul dan keterangan halaman dasbor Tim Media. -->
    <div class="header-halaman">
        <div>
            <h1>Dasbor Tim Media</h1>
            <p class="subtitle">Ringkasan pengajuan prestasi mahasiswa.</p>
            <small class="breadcrumb">Beranda &gt; Dasbor</small>
        </div>
        <a href="pengajuan.php" class="tombol tombol-biru">Lihat Pengajuan</a>
    </div>

    <!-- Empat kartu untuk menampilkan ringkasan status pengajuan. -->
    <div class="grid-kartu">
        <div class="kartu kartu-biru">
            <h3>Total Pengajuan</h3>
            <p class="angka"><?= (int) ($statistik['total'] ?? 0); ?></p>
            <small>Semua pengajuan mahasiswa</small>
        </div>

        <div class="kartu kartu-kuning">
            <h3>Terkirim</h3>
            <p class="angka"><?= (int) ($statistik['terkirim'] ?? 0); ?></p>
            <small>Menunggu pemeriksaan</small>
        </div>

        <div class="kartu kartu-merah">
            <h3>Ditolak</h3>
            <p class="angka"><?= (int) ($statistik['tolak'] ?? 0); ?></p>
            <small>Perlu diperbaiki mahasiswa</small>
        </div>

        <div class="kartu kartu-hijau">
            <h3>Terbit</h3>
            <p class="angka"><?= (int) ($statistik['terbit'] ?? 0); ?></p>
            <small>Sudah dipublikasikan</small>
        </div>
    </div>

    <!-- Tabel lima pengajuan terbaru. -->
    <div class="kartu-tabel">
        <div class="header-tabel">
            <h2>Pengajuan Terbaru</h2>
            <a href="pengajuan.php" class="tombol tombol-outline">Lihat Semua</a>
        </div>

        <table class="tabel">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Mahasiswa</th>
                    <th>Judul Prestasi</th>
                    <th>Kategori</th>
                    <th>Tanggal Kegiatan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($hasil_terbaru) > 0): ?>
                    <?php $no = 1; ?>
                    <?php while ($row = mysqli_fetch_assoc($hasil_terbaru)): ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= htmlspecialchars($row['nama_lengkap']); ?></td>
                            <td><?= htmlspecialchars($row['judul']); ?></td>
                            <td><?= htmlspecialchars(ucfirst($row['kategori'])); ?></td>
                            <td><?= date('d-m-Y', strtotime($row['tanggal_kegiatan'])); ?></td>
                            <td><?= htmlspecialchars(ucfirst($row['status'])); ?></td>
                            <td>
                                <a class="tombol tombol-biru tombol-kecil"
                                   href="detail_pengajuan.php?id=<?= (int) $row['id_pengajuan']; ?>">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center">Belum ada pengajuan.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>

<?php
// Menutup tampilan dengan komponen footer yang sudah disediakan Anggota 2.
include '../komponen/kaki.php';
?>
