<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($judulHalaman)) {
    $judulHalaman = 'RAMS - Ruang Kreatif dan Media';
}

// Menentukan lokasi folder aset secara otomatis
if (!isset($jalurAset)) {
    $jalurAset = (
        strpos($_SERVER['SCRIPT_NAME'], '/mahasiswa/') !== false ||
        strpos($_SERVER['SCRIPT_NAME'], '/media/') !== false
    ) ? '..' : '.';
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        <?= htmlspecialchars($judulHalaman, ENT_QUOTES, 'UTF-8') ?>
    </title>

    <link rel="stylesheet"
          href="<?= htmlspecialchars($jalurAset) ?>/aset/css/gaya.css">
          
</head>

<body>

<header class="site-header">
    <div class="header-inner">

        <a href="<?= htmlspecialchars($jalurAset) ?>/index.php"
           class="brand-title">
            RAMS
            <span>Ruang Kreatif &amp; Media</span>
        </a>

    </div>
</header>

<main class="main-content"></main>
