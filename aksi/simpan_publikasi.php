<?php
// Memeriksa login dan memastikan proses hanya dilakukan Tim Media.
require_once __DIR__ . '/../pemeriksaan/cek_media.php';

// Menghubungkan proses dengan database.
require_once __DIR__ . '/../konfigurasi/basis_data.php';

// Proses penyimpanan publikasi hanya menerima metode POST.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../media/publikasi.php');
    exit;
}

// Memastikan token form sesuai dengan token pada sesi.
$token = $_POST['token_form'] ?? '';
if (empty($_SESSION['token_form']) || !hash_equals($_SESSION['token_form'], $token)) {
    die('Permintaan tidak valid. Silakan kembali dan coba lagi.');
}

// Mengambil data publikasi dari form.
$id_pengajuan = filter_input(INPUT_POST, 'id_pengajuan', FILTER_VALIDATE_INT);
$media = $_POST['media_publikasi'] ?? '';
$tautan = trim($_POST['tautan_publikasi'] ?? '');

// Menentukan pilihan media yang diperbolehkan oleh database.
$daftar_media = ['instagram', 'situs_web', 'facebook', 'lainnya'];

// Memastikan ID, media, dan URL sudah valid.
if (!$id_pengajuan || !in_array($media, $daftar_media, true) || !filter_var($tautan, FILTER_VALIDATE_URL)) {
    header('Location: ../media/publikasi.php?pesan=data_tidak_valid');
    exit;
}

// Mengambil ID Tim Media yang sedang login.
$id_penerbit = (int) $_SESSION['id_pengguna'];

// Memulai transaksi agar publikasi, riwayat, dan status konsisten.
mysqli_begin_transaction($conn);

try {
    // Mengunci pengajuan dan memeriksa status terkininya.
    $sql_cek = "SELECT status FROM pengajuan WHERE id_pengajuan = ? FOR UPDATE";
    $stmt_cek = mysqli_prepare($conn, $sql_cek);
    mysqli_stmt_bind_param($stmt_cek, 'i', $id_pengajuan);
    mysqli_stmt_execute($stmt_cek);
    $data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt_cek));

    // Publikasi hanya dapat dilakukan pada pengajuan yang masih terkirim.
    if (!$data || $data['status'] !== 'terkirim') {
        throw new Exception('Pengajuan tidak ditemukan atau sudah diproses.');
    }

    // Menyimpan media, tautan, dan petugas yang menerbitkan.
    $sql_publikasi = "INSERT INTO publikasi
                      (id_pengajuan, id_penerbit, media_publikasi, tautan_publikasi)
                      VALUES (?, ?, ?, ?)";
    $stmt_publikasi = mysqli_prepare($conn, $sql_publikasi);
    mysqli_stmt_bind_param($stmt_publikasi, 'iiss', $id_pengajuan, $id_penerbit, $media, $tautan);
    mysqli_stmt_execute($stmt_publikasi);

    // Mengubah status pengajuan menjadi terbit setelah tautan tersimpan.
    $sql_update = "UPDATE pengajuan SET status = 'terbit' WHERE id_pengajuan = ?";
    $stmt_update = mysqli_prepare($conn, $sql_update);
    mysqli_stmt_bind_param($stmt_update, 'i', $id_pengajuan);
    mysqli_stmt_execute($stmt_update);

    // Mencatat keputusan terbit pada tabel riwayat_verifikasi.
    $sql_riwayat = "INSERT INTO riwayat_verifikasi
                    (id_pengajuan, id_pemeriksa, keputusan, catatan)
                    VALUES (?, ?, 'terbit', ?)";
    $catatan = 'Publikasi dicatat melalui ' . $media;
    $stmt_riwayat = mysqli_prepare($conn, $sql_riwayat);
    mysqli_stmt_bind_param($stmt_riwayat, 'iis', $id_pengajuan, $id_penerbit, $catatan);
    mysqli_stmt_execute($stmt_riwayat);

    // Menyimpan seluruh proses jika semua query berhasil.
    mysqli_commit($conn);

    // Mengarahkan Tim Media ke halaman daftar publikasi.
    header('Location: ../media/publikasi.php?pesan=berhasil');
    exit;

} catch (Throwable $e) {
    // Membatalkan seluruh perubahan jika ada proses yang gagal.
    mysqli_rollback($conn);

    // Menampilkan pesan kegagalan.
    die('Publikasi gagal disimpan: ' . htmlspecialchars($e->getMessage()));
}
?>
