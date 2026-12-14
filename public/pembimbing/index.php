<?php
declare(strict_types=1);

require __DIR__ . '/../../bootstrap.php';

use App\Core\Auth;
use App\Core\Session;

$pembimbing = Auth::wajibRole('pembimbing');
$h = fn(string $t): string => htmlspecialchars($t, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembimbing Magang | SiMagang - Sistem Monitoring PKL</title>
    <link rel="icon" type="image/svg+xml" href="../assets/img/logo-ikon-navy.svg">
    <link rel="stylesheet" href="../assets/vendor/fontawesome/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="../assets/css/admin.css">
    <link rel="stylesheet" type="text/css" href="../assets/css/pembimbing.css">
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

        <p class="menu-judul">Menu Pembimbing</p>
        <nav>
            <ul class="menu">
                <li><a href="#dashboard" class="menu-link" data-halaman="dashboard">
                    <i class="fa-solid fa-house"></i> Dashboard</a></li>
                <li><a href="#daftar-mahasiswa" class="menu-link" data-halaman="daftar-mahasiswa">
                    <i class="fa-solid fa-user-graduate"></i> Daftar Mahasiswa
                    <span class="menu-badge" id="badgeMenungguSidebar" style="display:none">0</span></a></li>
                <li><a href="#nilai" class="menu-link" data-halaman="nilai">
                    <i class="fa-solid fa-star"></i> Input Nilai</a></li>
                <li><a href="#notifikasi" class="menu-link" data-halaman="notifikasi">
                    <i class="fa-solid fa-bell"></i> Notifikasi
                    <span class="menu-badge" id="badgeNotifSidebar" style="display:none">0</span></a></li>
                <li><a href="#profil" class="menu-link" data-halaman="profil">
                    <i class="fa-solid fa-user-gear"></i> Profil Saya</a></li>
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
            <div class="header-kanan">
                <a href="#notifikasi" class="btn-lonceng link-ajax" data-halaman="notifikasi" aria-label="Notifikasi" title="Notifikasi">
                    <i class="fa-regular fa-bell"></i>
                    <span class="lonceng-titik" id="titikNotifHeader" style="display:none">0</span>
                </a>
                <a href="#profil" class="profil link-ajax" data-halaman="profil" title="Buka Profil Saya">
                    <img src="../assets/img/avatar-admin.svg" alt="Foto profil pembimbing" width="38" height="38">
                    <div class="profil-teks">
                        <strong id="headerNamaPembimbing"><?= $h($pembimbing['nama']) ?></strong>
                        <small id="headerEmailPembimbing"><?= $h($pembimbing['email']) ?></small>
                    </div>
                </a>
            </div>
        </header>

        <!-- Konten halaman dimuat ke sini menggunakan Ajax -->
        <main id="konten">
            <p class="memuat"><i class="fa-solid fa-spinner fa-spin"></i> Memuat halaman...</p>
        </main>

        <footer id="footer">
            <p>&copy; 2026 SiMagang &middot; Kelompok 10 Pemrograman Web 2025A &middot; Modul Pembimbing Magang</p>
        </footer>
    </div>

    <!-- Notifikasi kecil (toast) -->
    <div id="toast" role="status"></div>

    <script>
        window.PEMBIMBING_LOGIN = <?= json_encode([
            'id'    => $pembimbing['id'],
            'nama'  => $pembimbing['nama'],
            'email' => $pembimbing['email'],
            'csrf'  => Session::csrfToken(),
        ], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    </script>

    <script src="../assets/js/jquery-3.7.1.min.js"></script>
    <script src="../assets/js/pembimbing/data.js"></script>
    <script src="../assets/js/pembimbing/dashboard.js"></script>
    <script src="../assets/js/pembimbing/daftar-mahasiswa.js"></script>
    <script src="../assets/js/pembimbing/detail-laporan.js"></script>
    <script src="../assets/js/pembimbing/nilai.js"></script>
    <script src="../assets/js/pembimbing/notifikasi.js"></script>
    <script src="../assets/js/pembimbing/profil.js"></script>
    <script src="../assets/js/pembimbing/main.js"></script>
</body>
</html>
