<?php
// Memeriksa login dan memastikan proses hanya dilakukan Tim Media.
require_once __DIR__ . '/../pemeriksaan/cek_media.php';

// Menghubungkan proses dengan database.
require_once __DIR__ . '/../konfigurasi/basis_data.php';

// Proses penolakan hanya menerima data dari form POST.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../media/pengajuan.php');
    exit;
}

// Memastikan token form sesuai dengan token pada sesi.
$token = $_POST['token_form'] ?? '';
if (empty($_SESSION['token_form']) || !hash_equals($_SESSION['token_form'], $token)) {
    die('Permintaan tidak valid. Silakan kembali dan coba lagi.');
}

// Mengambil ID pengajuan dan alasan penolakan dari form.
$id_pengajuan = filter_input(INPUT_POST, 'id_pengajuan', FILTER_VALIDATE_INT);
$catatan = trim($_POST['catatan'] ?? '');

// Memastikan ID valid dan alasan penolakan tidak kosong.
if (!$id_pengajuan || $catatan === '') {
    header('Location: ../media/pengajuan.php?pesan=data_tidak_valid');
    exit;
}

// Mengambil ID Tim Media yang sedang login.
$id_pemeriksa = (int) $_SESSION['id_pengguna'];

// Memulai transaksi agar perubahan status dan riwayat tersimpan bersama.
mysqli_begin_transaction($conn);

try {
    // Mengunci data pengajuan dan memastikan statusnya masih terkirim.
    $sql_cek = "SELECT status FROM pengajuan WHERE id_pengajuan = ? FOR UPDATE";
    $stmt_cek = mysqli_prepare($conn, $sql_cek);
    mysqli_stmt_bind_param($stmt_cek, 'i', $id_pengajuan);
    mysqli_stmt_execute($stmt_cek);
    $data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt_cek));

    // Penolakan hanya boleh dilakukan pada pengajuan yang masih terkirim.
    if (!$data || $data['status'] !== 'terkirim') {
        throw new Exception('Pengajuan tidak ditemukan atau sudah diproses.');
    }

    // Mengubah status pengajuan menjadi tolak.
    $sql_update = "UPDATE pengajuan SET status = 'tolak' WHERE id_pengajuan = ?";
    $stmt_update = mysqli_prepare($conn, $sql_update);
    mysqli_stmt_bind_param($stmt_update, 'i', $id_pengajuan);
    mysqli_stmt_execute($stmt_update);

    // Menyimpan alasan penolakan ke tabel riwayat_verifikasi.
    $sql_riwayat = "INSERT INTO riwayat_verifikasi
                    (id_pengajuan, id_pemeriksa, keputusan, catatan)
                    VALUES (?, ?, 'tolak', ?)";
    $stmt_riwayat = mysqli_prepare($conn, $sql_riwayat);
    mysqli_stmt_bind_param($stmt_riwayat, 'iis', $id_pengajuan, $id_pemeriksa, $catatan);
    mysqli_stmt_execute($stmt_riwayat);

    // Menyimpan seluruh perubahan jika kedua query berhasil.
    mysqli_commit($conn);

    // Mengarahkan Tim Media kembali ke halaman detail.
    header('Location: ../media/detail_pengajuan.php?id=' . $id_pengajuan . '&pesan=berhasil_ditolak');
    exit;

} catch (Throwable $e) {
    // Membatalkan semua perubahan jika salah satu proses gagal.
    mysqli_rollback($conn);

    // Menampilkan pesan kegagalan sederhana.
    die('Penolakan gagal diproses: ' . htmlspecialchars($e->getMessage()));
}
?>
