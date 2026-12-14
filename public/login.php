<?php
declare(strict_types=1);

require __DIR__ . '/../bootstrap.php';

use App\Core\Auth;
use App\Core\Session;
use App\Core\Url;

if ($akun = Auth::user()) {
    Url::redirect(Auth::beranda($akun['role']));
}

$pesan = '';
$email = '';

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $email = trim((string) ($_POST['email'] ?? ''));
    if (!Session::csrfValid($_POST['csrf'] ?? null)) {
        $pesan = 'Sesi formulir sudah habis. Muat ulang halaman lalu coba lagi.';
    } elseif ($email === '' || ($_POST['password'] ?? '') === '') {
        $pesan = 'Email dan password wajib diisi.';
    } else {
        $pesan = Auth::login($email, (string) $_POST['password']) ?? '';
        if ($pesan === '') {
            Url::redirect(Auth::beranda(Auth::user()['role']));
        }
    }
}
$h = fn(string $t): string => htmlspecialchars($t, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | SiMagang - Sistem Monitoring PKL</title>
    <link rel="icon" type="image/svg+xml" href="assets/img/logo-ikon-navy.svg">
    <link rel="stylesheet" href="assets/vendor/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="assets/css/admin.css">
    <link rel="stylesheet" href="assets/css/depan.css">
</head>
<body class="halaman-depan">
    <main class="tengah">
        <section class="kartu kartu-form kartu-login">
            <div class="login-merek">
                <img src="assets/img/logo-ikon-navy.svg" alt="Logo SiMagang" width="52" height="52">
                <div>
                    <strong>SiMagang</strong>
                    <small>Sistem Monitoring PKL UNESA</small>
                </div>
            </div>

            <div class="kartu-judul">
                <h2><i class="fa-solid fa-right-to-bracket"></i> Masuk</h2>
                <p>Gunakan akun yang dibuat oleh admin prodi.</p>
            </div>

            <?php if ($pesan !== ''): ?>
                <div class="ringkasan-salah" style="display:block" role="alert"><i class="fa-solid fa-circle-exclamation"></i> <?= $h($pesan) ?></div>
            <?php endif; ?>

            <form action="login.php" method="post" novalidate>
                <input type="hidden" name="csrf" value="<?= $h(Session::csrfToken()) ?>">

                <div class="form-baris">
                <div class="form-grup penuh">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" maxlength="100" value="<?= $h($email) ?>" placeholder="nama@domain.com" autocomplete="username" autofocus>
                </div>

                <div class="form-grup penuh">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" maxlength="64" placeholder="Password" autocomplete="current-password">
                </div>
                </div>

                <button type="submit" class="btn btn-penuh"><i class="fa-solid fa-right-to-bracket"></i> Masuk</button>
            </form>

            <p class="login-kembali"><a href="index.php"><i class="fa-solid fa-arrow-left"></i> Kembali ke beranda</a></p>
        </section>
    </main>
</body>
</html>
