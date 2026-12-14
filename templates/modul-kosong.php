<?php
/**
 * Halaman sementara untuk modul yang belum dikerjakan.
 * Variabel yang dipakai: $akun (array akun login), $judulModul, $pemilik.
 */
use App\Core\Session;
use App\Core\Url;

$h = fn(string $t): string => htmlspecialchars($t, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $h($judulModul) ?> | SiMagang</title>
    <link rel="icon" type="image/svg+xml" href="<?= $h(Url::to('/assets/img/logo-ikon-navy.svg')) ?>">
    <link rel="stylesheet" href="<?= $h(Url::to('/assets/vendor/fontawesome/css/all.min.css')) ?>">
    <link rel="stylesheet" href="<?= $h(Url::to('/assets/css/admin.css')) ?>">
    <link rel="stylesheet" href="<?= $h(Url::to('/assets/css/depan.css')) ?>">
</head>
<body class="halaman-depan">
    <main class="tengah">
        <section class="kartu kartu-login">
            <div class="kartu-judul">
                <h2><i class="fa-solid fa-person-digging"></i> <?= $h($judulModul) ?></h2>
                <p>Halo, <?= $h($akun['nama']) ?>. Modul ini belum tersedia dan masih dalam pengerjaan (<?= $h($pemilik) ?>).</p>
            </div>
            <form action="<?= $h(Url::to('/logout.php')) ?>" method="post">
                <input type="hidden" name="csrf" value="<?= $h(Session::csrfToken()) ?>">
                <button type="submit" class="btn btn-sekunder btn-penuh"><i class="fa-solid fa-right-from-bracket"></i> Keluar</button>
            </form>
        </section>
    </main>
</body>
</html>
