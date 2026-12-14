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

    <header class="navbar">
        <div class="navbar-isi">
            <a href="#beranda" class="navbar-merek">
                <img src="../assets/img/logo-ikon-putih.svg" alt="" width="36" height="36">
                <span>SiMagang</span>
            </a>
            <button type="button" id="btnHamburger" aria-label="Buka menu" aria-expanded="false" aria-controls="menuDosen">
                <i class="fa-solid fa-bars"></i>
            </button>
            <nav id="menuDosen" class="navbar-menu">
                <ul>
                    <li><a href="#beranda" data-halaman="beranda">Beranda</a></li>
                    <li><a href="#mahasiswa" data-halaman="mahasiswa">Daftar Mahasiswa</a></li>
                    <li><a href="#nilai" data-halaman="nilai">Input Nilai</a></li>
                </ul>
                <div class="navbar-akun">
                    <span><?= $h($dosen['nama']) ?></span>
                    <form action="../logout.php" method="post">
                        <input type="hidden" name="csrf" value="<?= $h(Session::csrfToken()) ?>">
                        <button type="submit"><i class="fa-solid fa-right-from-bracket"></i> Keluar</button>
                    </form>
                </div>
            </nav>
        </div>
    </header>

    <main id="konten"></main>

    <footer class="kaki">&copy; 2026 SiMagang &middot; Modul Dosen oleh Rafif Edyna Zada Ramadhan</footer>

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
