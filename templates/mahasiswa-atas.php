<?php
/**
 * Bagian atas halaman modul Mahasiswa (head, pembuka layout sidebar/header/konten).
 * Variabel yang dipakai: $judulHalaman (string), $menuAktif (string).
 */
$h = fn(string $t): string => htmlspecialchars($t, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $h($judulHalaman) ?> | SiMagang - Sistem Monitoring PKL</title>
    <link rel="icon" type="image/svg+xml" href="../assets/img/logo-ikon-navy.svg">
    <link rel="stylesheet" href="../assets/vendor/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body data-judul="<?= $h($judulHalaman) ?>" data-menu="<?= $h($menuAktif) ?>">
    <!-- Sidebar, header, dan footer diisi oleh assets/js/app.js -->
    <aside id="sidebar"></aside>
    <div id="overlay"></div>
    <div id="utama">
        <header id="header"></header>
        <main id="konten">
