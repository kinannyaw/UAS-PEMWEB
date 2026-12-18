<?php
// Wajib login dan load koneksi database
require_once '../pemeriksaan/cek_autentikasi.php';
require_once '../konfigurasi/basis_data.php';

// Hanya mahasiswa yang boleh membuka form pengajuan
if ($_SESSION['peran'] !== 'mahasiswa') {
    header('Location: ../media/dasbor.php');
    exit;
}

// Memanggil template tampilan atas dan navigasi
include '../komponen/kepala.php';
include '../komponen/navigasi.php';
?>

<main class="container">
    <div class="header-halaman">
        <div>
            <h1>Pengajuan Baru</h1>
            <p class="subtitle">Ajukan prestasi atau pencapaian yang telah Anda raih untuk diverifikasi dan dicatat dalam sistem RAMS.</p>
            <small class="breadcrumb">Beranda &gt; Pengajuan Baru</small>
        </div>
    </div>

    <div class="kartu-form">
        <h2>Form Pengajuan Prestasi</h2>
        <!-- Data form dikirim dengan metode POST ke file aksi/simpan_pengajuan.php -->
        <form action="../aksi/simpan_pengajuan.php" method="POST" class="form-pengajuan">
            <!-- Input judul (wajib diisi karena ada atribut required) -->
            <div class="grup-form">
                <label for="judul">Judul Prestasi *</label>
                <input type="text" name="judul" id="judul" required placeholder="Contoh: Juara 1 Lomba Karya Tulis Ilmiah Nasional">
            </div>

            <!-- Pilihan kategori utama; id="kategori" bisa dipakai oleh JavaScript Anggota 2 -->
            <div class="grup-form">
                <label for="kategori">Kategori *</label>
                <select name="kategori" id="kategori" required>
                    <option value="">-- Pilih Kategori --</option>
                    <option value="Akademik">Akademik</option>
                    <option value="Non-Akademik">Non-Akademik</option>
                </select>
            </div>

            <!-- Pilihan subkategori; id="subkategori" bisa diubah dinamis oleh JavaScript Anggota 2 -->
            <div class="grup-form">
                <label for="subkategori">Subkategori *</label>
                <select name="subkategori" id="subkategori" required>
                    <option value="">Pilih subkategori</option>
                    <option value="Kompetisi">Kompetisi</option>
                    <option value="Kewirausahaan">Kewirausahaan</option>
                    <option value="Seminar">Seminar</option>
                    <option value="Olahraga">Olahraga</option>
                    <option value="Lainnya">Lainnya</option>
                </select>
            </div>

            <!-- Input nama kegiatan (wajib diisi) -->
            <div class="grup-form">
                <label for="nama_kegiatan">Nama Kegiatan *</label>
                <input type="text" name="nama_kegiatan" id="nama_kegiatan" required placeholder="Contoh: Lomba Karya Tulis Ilmiah (LKTI) Nasional 2024">
            </div>

            <!-- Input penyelenggara (opsional) -->
            <div class="grup-form">
                <label for="penyelenggara">Penyelenggara</label>
                <input type="text" name="penyelenggara" id="penyelenggara" placeholder="Contoh: Kementerian Pendidikan, Kebudayaan, Riset, dan Teknologi">
            </div>

            <!-- Input tanggal kegiatan dengan tipe date (muncul kalender otomatis) -->
            <div class="grup-form">
                <label for="tanggal_kegiatan">Tanggal Kegiatan *</label>
                <input type="date" name="tanggal_kegiatan" id="tanggal_kegiatan" required>
            </div>

            <!-- Pilihan tingkat kegiatan -->
            <div class="grup-form">
                <label for="tingkat_kegiatan">Tingkat</label>
                <select name="tingkat_kegiatan" id="tingkat_kegiatan">
                    <option value="">Pilih tingkat</option>
                    <option value="Universitas">Universitas</option>
                    <option value="Regional">Regional</option>
                    <option value="Provinsi">Provinsi</option>
                    <option value="Nasional">Nasional</option>
                    <option value="Internasional">Internasional</option>
                </select>
            </div>

            <!-- Input lokasi kegiatan (opsional) -->
            <div class="grup-form">
                <label for="lokasi">Lokasi (opsional)</label>
                <input type="text" name="lokasi" id="lokasi" placeholder="Contoh: Jakarta, Indonesia">
            </div>

            <!-- Input capaian yang diraih -->
            <div class="grup-form">
                <label for="capaian">Capaian</label>
                <input type="text" name="capaian" id="capaian" placeholder="Contoh: Juara 1 / Finalis / Peserta">
            </div>

            <!-- Input deskripsi panjang menggunakan textarea -->
            <div class="grup-form">
                <label for="deskripsi">Deskripsi</label>
                <textarea name="deskripsi" id="deskripsi" rows="4" placeholder="Jelaskan secara singkat mengenai prestasi, kegiatan, dan peran Anda di dalamnya."></textarea>
            </div>

            <!-- Input link bukti dengan validasi tipe url -->
            <div class="grup-form">
                <label for="tautan_bukti">Tautan Bukti Prestasi/Rekognisi *</label>
                <input type="url" name="tautan_bukti" id="tautan_bukti" required placeholder="Contoh: https://drive.google.com/...">
            </div>

            <!-- Tombol kirim (submit) dan tombol batal kembali ke daftar pengajuan -->
            <div class="aksi-form">
                <button type="submit" class="tombol tombol-biru">✓ Kirim Pengajuan</button>
                <a href="pengajuan.php" class="tombol">Batal</a>
            </div>
        </form>
    </div>
</main>

<?php include '../komponen/kaki.php'; ?>