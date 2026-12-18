<?php
// Wajib login dan load koneksi database
require_once '../pemeriksaan/cek_autentikasi.php';
require_once '../konfigurasi/basis_data.php';
/** @var mysqli $conn */

// Hanya mahasiswa yang boleh mengubah pengajuannya sendiri
if ($_SESSION['peran'] !== 'mahasiswa') {
    header('Location: ../media/dasbor.php');
    exit;
}

// Mengambil ID pengajuan dari URL dan memastikan berupa angka bulat (intval)
$id_pengajuan = intval($_GET['id'] ?? 0);
$id_pengguna = $_SESSION['id_pengguna'];

// Mengambil data lama dari database; harus sesuai ID pengajuan DAN milik mahasiswa yang login
$query = "SELECT * FROM pengajuan WHERE id_pengajuan = ? AND id_pengguna = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, 'ii', $id_pengajuan, $id_pengguna);
mysqli_stmt_execute($stmt);
$data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

// Jika data tidak ditemukan atau status sudah 'terbit', tolak akses dan kembalikan ke daftar
if (!$data || $data['status'] === 'terbit') {
    header('Location: pengajuan.php?pesan=Data tidak ditemukan atau sudah terbit');
    exit;
}

include '../komponen/kepala.php';
include '../komponen/navigasi.php';
?>

<main class="container">
    <div class="header-halaman">
        <div>
            <h1>Ubah Pengajuan</h1>
            <small class="breadcrumb">Beranda &gt; Pengajuan Saya &gt; Ubah</small>
        </div>
    </div>

    <div class="kartu-form">
        <!-- Data perubahan dikirim dengan POST ke aksi/ubah_pengajuan.php -->
        <form action="../aksi/ubah_pengajuan.php" method="POST" class="form-pengajuan">
            <!-- Input tersembunyi (hidden) untuk mengirim ID pengajuan yang sedang diubah -->
            <input type="hidden" name="id_pengajuan" value="<?= $data['id_pengajuan'] ?>">

            <!-- Setiap input diisi nilai lama (value="...") dari $data agar user tinggal mengedit -->
            <div class="grup-form">
                <label for="judul">Judul Prestasi *</label>
                <input type="text" name="judul" id="judul" value="<?= htmlspecialchars($data['judul']) ?>" required>
            </div>

            <div class="grup-form">
                <label for="kategori">Kategori *</label>
                <select name="kategori" id="kategori" required>
                    <!-- Memberi atribut 'selected' otomatis pada pilihan yang sesuai dengan data lama -->
                    <option value="Akademik" <?= $data['kategori'] === 'Akademik' ? 'selected' : '' ?>>Akademik</option>
                    <option value="Non-Akademik" <?= $data['kategori'] === 'Non-Akademik' ? 'selected' : '' ?>>Non-Akademik</option>
                </select>
            </div>

            <div class="grup-form">
                <label for="subkategori">Subkategori *</label>
                <input type="text" name="subkategori" id="subkategori" value="<?= htmlspecialchars($data['subkategori']) ?>" required>
            </div>

            <div class="grup-form">
                <label for="nama_kegiatan">Nama Kegiatan *</label>
                <input type="text" name="nama_kegiatan" id="nama_kegiatan" value="<?= htmlspecialchars($data['nama_kegiatan']) ?>" required>
            </div>

            <div class="grup-form">
                <label for="penyelenggara">Penyelenggara</label>
                <input type="text" name="penyelenggara" id="penyelenggara" value="<?= htmlspecialchars($data['penyelenggara']) ?>">
            </div>

            <div class="grup-form">
                <label for="tanggal_kegiatan">Tanggal Kegiatan *</label>
                <input type="date" name="tanggal_kegiatan" id="tanggal_kegiatan" value="<?= htmlspecialchars($data['tanggal_kegiatan']) ?>" required>
            </div>

            <div class="grup-form">
                <label for="tingkat_kegiatan">Tingkat</label>
                <select name="tingkat_kegiatan" id="tingkat_kegiatan">
                    <!-- Perulangan foreach untuk membuat opsi tingkat dan memilih yang sesuai data lama -->
                    <?php foreach (['Universitas', 'Regional', 'Provinsi', 'Nasional', 'Internasional'] as $tingkat): ?>
                        <option value="<?= $tingkat ?>" <?= $data['tingkat_kegiatan'] === $tingkat ? 'selected' : '' ?>><?= $tingkat ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="grup-form">
                <label for="lokasi">Lokasi (opsional)</label>
                <input type="text" name="lokasi" id="lokasi" value="<?= htmlspecialchars($data['lokasi']) ?>">
            </div>

            <div class="grup-form">
                <label for="capaian">Capaian</label>
                <input type="text" name="capaian" id="capaian" value="<?= htmlspecialchars($data['capaian']) ?>">
            </div>

            <div class="grup-form">
                <label for="deskripsi">Deskripsi</label>
                <textarea name="deskripsi" id="deskripsi" rows="4"><?= htmlspecialchars($data['deskripsi']) ?></textarea>
            </div>

            <div class="grup-form">
                <label for="tautan_bukti">Tautan Bukti Prestasi/Rekognisi *</label>
                <input type="url" name="tautan_bukti" id="tautan_bukti" value="<?= htmlspecialchars($data['tautan_bukti']) ?>" required>
            </div>

            <div class="aksi-form">
                <button type="submit" class="tombol tombol-biru">✓ Simpan Perubahan</button>
                <a href="detail_pengajuan.php?id=<?= $data['id_pengajuan'] ?>" class="tombol">Batal</a>
            </div>
        </form>
    </div>
</main>

<?php include '../komponen/kaki.php'; ?>