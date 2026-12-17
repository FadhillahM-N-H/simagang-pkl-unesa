<?php
declare(strict_types=1);

require __DIR__ . '/../../bootstrap.php';

use App\Core\Auth;
use App\Core\Session;

$dosen = Auth::wajibRole('dosen');
$h = fn(string $t): string => htmlspecialchars($t, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dosen | SiMagang</title>
    <link rel="icon" type="image/svg+xml" href="../assets/img/logo-ikon-navy.svg">
    <link rel="stylesheet" href="../assets/vendor/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="../assets/css/dosen.css">
</head>
<body class="halaman-dosen">

    <aside id="sidebar">
        <div class="brand">
            <img src="../assets/img/logo-ikon-putih.svg" alt="Logo SiMagang" width="44" height="44">
            <div>
                <strong>SiMagang</strong>
                <small>Sistem Monitoring PKL</small>
            </div>
        </div>

        <p class="menu-judul">Menu Dosen</p>
        <nav>
            <ul class="menu">
                <li><a href="#beranda" class="menu-link" data-halaman="beranda">
                    <i class="fa-solid fa-house"></i> Beranda</a></li>
                <li><a href="#mahasiswa" class="menu-link" data-halaman="mahasiswa">
                    <i class="fa-solid fa-user-graduate"></i> Daftar Mahasiswa</a></li>
                <li><a href="#nilai" class="menu-link" data-halaman="nilai">
                    <i class="fa-solid fa-star"></i> Input Nilai</a></li>
            </ul>
        </nav>

        <div class="sidebar-bawah">
            <form action="../logout.php" method="post">
                <input type="hidden" name="csrf" value="<?= $h(Session::csrfToken()) ?>">
                <button type="submit" class="btn-sidebar">
                    <i class="fa-solid fa-right-from-bracket"></i> Keluar
                </button>
            </form>
        </div>
    </aside>

    <div id="overlay"></div>

    <div id="utama">
        <header id="header">
            <button type="button" id="btnMenu" aria-label="Buka menu" aria-expanded="false" aria-controls="sidebar"><i class="fa-solid fa-bars"></i></button>
            <h1 id="judulHalaman">Beranda</h1>
            <div class="profil">
                <img src="../assets/img/avatar-admin.svg" alt="" width="38" height="38">
                <div class="profil-teks">
                    <strong><?= $h($dosen['nama']) ?></strong>
                    <small><?= $h($dosen['email'] ?? '') ?></small>
                </div>
            </div>
        </header>

        <main id="konten"></main>

        <footer id="footer">
            <p>&copy; 2026 SiMagang &middot; Modul Dosen oleh Rafif Edyna Zada Ramadhan</p>
        </footer>
    </div>

    <div id="toast" role="status"></div>

    <script>
        window.DOSEN_LOGIN = <?= json_encode(['nama' => $dosen['nama'], 'csrf' => Session::csrfToken()], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    </script>
    <script src="../assets/js/jquery-3.7.1.min.js"></script>
    <script src="../assets/js/dosen/beranda.js"></script>
    <script src="../assets/js/dosen/mahasiswa.js"></script>
    <script src="../assets/js/dosen/nilai.js"></script>
    <script src="../assets/js/dosen/main.js"></script>
</body>
</html>
