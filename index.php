<?php
session_start();

if (isset($_SESSION['id_pengguna']) && isset($_SESSION['peran'])) {
    if ($_SESSION['peran'] === 'media') {
        header("Location: media/dasbor.php");
        exit;
    } elseif ($_SESSION['peran'] === 'mahasiswa') {
        header("Location: mahasiswa/dasbor.php");
        exit;
    }
}

header("Location: masuk.php");
exit;