<?php
declare(strict_types=1);

require __DIR__ . '/../../bootstrap.php';

use App\Core\Auth;
use App\Core\Session;

$admin = Auth::wajibRole('admin');
$h = fn(string $t): string => htmlspecialchars($t, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <!-- viewport: wajib agar tampilan responsive di HP -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | SiMagang - Sistem Monitoring PKL</title>
    <link rel="icon" type="image/svg+xml" href="../assets/img/logo-ikon-navy.svg">

    <!-- Ikon Font Awesome 6.5.2 (versi yang sama dengan link CDN di materi CSS),
         disimpan lokal di folder vendor/ agar tetap tampil tanpa internet -->
    <link rel="stylesheet" href="../assets/vendor/fontawesome/css/all.min.css">

    <!-- External Style Sheet (font Poppins juga dimuat dari sini) -->
    <link rel="stylesheet" type="text/css" href="../assets/css/admin.css">
</head>
<body>

    <!-- ========== SIDEBAR / NAVIGASI ========== -->
    <aside id="sidebar">
        <div class="brand">
            <img src="../assets/img/logo-ikon-putih.svg" alt="Logo SiMagang" width="44" height="44">
            <div>
                <strong>SiMagang</strong>
                <small>Sistem Monitoring PKL</small>
            </div>
        </div>

        <p class="menu-judul">Menu Admin</p>
        <nav>
            <!-- href tetap diisi alamat halaman, tetapi kliknya ditangani Ajax di js/main.js -->
            <ul class="menu">
                <li><a href="pages/dashboard.php" class="menu-link" data-halaman="dashboard">
                    <i class="fa-solid fa-house"></i> Dashboard</a></li>
                <li><a href="pages/kelola-akun.php" class="menu-link" data-halaman="kelola-akun">
                    <i class="fa-solid fa-users-gear"></i> Kelola Akun</a></li>
                <li><a href="pages/periode-assignment.php" class="menu-link" data-halaman="periode-assignment">
                    <i class="fa-solid fa-calendar-check"></i> Periode &amp; Assignment</a></li>
            </ul>
        </nav>

        <div class="sidebar-bawah">
            <form action="../logout.php" method="post" id="formKeluar">
                <input type="hidden" name="csrf" value="<?= $h(Session::csrfToken()) ?>">
                <button type="submit" id="btnKeluar" class="btn-sidebar">
                    <i class="fa-solid fa-right-from-bracket"></i> Keluar
                </button>
            </form>
        </div>
    </aside>

    <!-- lapisan gelap di belakang sidebar saat dibuka di HP -->
    <div id="overlay"></div>

    <!-- ========== AREA UTAMA ========== -->
    <div id="utama">
        <header id="header">
            <button type="button" id="btnMenu" aria-label="Buka menu"><i class="fa-solid fa-bars"></i></button>
            <h1 id="judulHalaman">Dashboard</h1>
            <div class="profil">
                <img src="../assets/img/avatar-admin.svg" alt="Foto profil admin" width="38" height="38">
                <div class="profil-teks">
                    <strong><?= $h($admin['nama']) ?></strong>
                    <small><?= $h($admin['email']) ?></small>
                </div>
            </div>
        </header>

        <!-- Konten halaman dimuat ke sini menggunakan Ajax -->
        <main id="konten">
            <p class="memuat"><i class="fa-solid fa-spinner fa-spin"></i> Memuat halaman...</p>
        </main>

        <footer id="footer">
            <p>&copy; 2026 SiMagang &middot; Kelompok 10 Pemrograman Web 2025A &middot; Modul Admin oleh Fadhillah Muhammad Nur Hafiz</p>
        </footer>
    </div>

    <!-- Notifikasi kecil (toast) -->
    <div id="toast"></div>

    <!-- Data akun yang sedang login untuk JavaScript: id (tidak boleh menonaktifkan diri sendiri) dan token CSRF untuk POST -->
    <script>
        window.ADMIN_LOGIN = <?= json_encode(['id' => $admin['id'], 'nama' => $admin['nama'], 'csrf' => Session::csrfToken()], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    </script>

    <!-- Library jQuery (lokal) lalu script modul -->
    <script src="../assets/js/jquery-3.7.1.min.js"></script>
    <script src="../assets/js/admin/data.js"></script>
    <script src="../assets/js/admin/dashboard.js"></script>
    <script src="../assets/js/admin/kelola-akun.js"></script>
    <script src="../assets/js/admin/tambah-akun.js"></script>
    <script src="../assets/js/admin/periode-assignment.js"></script>
    <script src="../assets/js/admin/main.js"></script>
</body>
</html>
