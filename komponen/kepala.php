<?php
if (!isset($judulHalaman)) {
    $judulHalaman = 'Sistem Publikasi & Pengajuan';
}
if (!isset($jalurAset)) {
    $jalurAset = '.';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($judulHalaman, ENT_QUOTES, 'UTF-8') ?></title>
  <link rel="stylesheet" href="<?= htmlspecialchars($jalurAset, ENT_QUOTES, 'UTF-8') ?>/aset/css/gaya.css">
</head>
<body>
  <header class="site-header">
    <div class="header-inner">
      <a href="<?= htmlspecialchars($jalurAset, ENT_QUOTES, 'UTF-8') ?>/index.php" class="brand-title">
        RUANG KREATIF &amp; MEDIA
      </a>
      <?php include __DIR__ . '/navigasi.php'; ?>
    </div>
  </header>
  <main class="main-content">