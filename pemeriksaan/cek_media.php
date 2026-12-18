<?php
require_once __DIR__ . "/cek_autentikasi.php";

if (!isset($_SESSION['peran']) || $_SESSION['peran'] !== 'media') {
    header("Location: ../mahasiswa/dasbor.php");
    exit;
}