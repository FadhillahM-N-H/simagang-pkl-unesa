<?php
declare(strict_types=1);

require __DIR__ . '/../../bootstrap.php';

use App\Core\Auth;
use App\Core\Session;

$pembimbing = Auth::wajibRole('pembimbing');
$h = fn(string $t): string => htmlspecialchars($t, ENT_QUOTES, 'UTF-8');

// inisial untuk avatar: huruf pertama dari dua kata awal nama
$kata = preg_split('/\s+/', trim($pembimbing['nama'])) ?: [];
$inisial = strtoupper(mb_substr($kata[0] ?? '?', 0, 1) . (isset($kata[1]) ? mb_substr($kata[1], 0, 1) : ''));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembimbing Magang | SiMagang - Sistem Monitoring PKL</title>
    <link rel="icon" type="image/svg+xml" href="../assets/img/logo-ikon-navy.svg">
    <link rel="stylesheet" href="../assets/vendor/fontawesome/css/all.min.css">
    <!-- Gaya dasar sama dengan modul Admin, pembimbing.css hanya menambah komponen khusus -->
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="../assets/css/pembimbing.css">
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
                <li><a href="#mahasiswa" class="menu-link" data-halaman="mahasiswa">
                    <i class="fa-solid fa-user-graduate"></i> Daftar Mahasiswa</a></li>
                <li><a href="#nilai" class="menu-link" data-halaman="nilai">
                    <i class="fa-solid fa-pen-to-square"></i> Input Nilai</a></li>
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

    <div id="overlay"></div>

    <!-- ========== AREA UTAMA ========== -->
    <div id="utama">
        <header id="header">
            <button type="button" id="btnMenu" aria-label="Buka menu"><i class="fa-solid fa-bars"></i></button>
            <h1 id="judulHalaman">Dashboard</h1>
            <div class="profil">
                <span class="inisial role-pembimbing" aria-hidden="true"><?= $h($inisial) ?></span>
                <div class="profil-teks">
                    <strong><?= $h($pembimbing['nama']) ?></strong>
                    <small><?= $h($pembimbing['email']) ?></small>
                </div>
            </div>
        </header>

        <!-- Halaman (folder pages/) dimuat ke sini dengan Ajax -->
        <main id="konten">
            <p class="memuat"><i class="fa-solid fa-spinner fa-spin"></i> Memuat halaman...</p>
        </main>

        <footer id="footer">
            <p>&copy; 2026 SiMagang &middot; Kelompok 10 Pemrograman Web 2025A &middot; Modul Pembimbing Magang</p>
        </footer>
    </div>

    <div id="toast"></div>

    <script>
        window.PEMBIMBING_LOGIN = <?= json_encode(['id' => $pembimbing['id'], 'nama' => $pembimbing['nama'], 'csrf' => Session::csrfToken()], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    </script>
    <script src="../assets/js/jquery-3.7.1.min.js"></script>
    <script src="../assets/js/pembimbing/data.js"></script>
    <script src="../assets/js/pembimbing/dashboard.js"></script>
    <script src="../assets/js/pembimbing/mahasiswa.js"></script>
    <script src="../assets/js/pembimbing/laporan.js"></script>
    <script src="../assets/js/pembimbing/nilai.js"></script>
    <script src="../assets/js/pembimbing/main.js"></script>
</body>
</html>
