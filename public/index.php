<?php
declare(strict_types=1);

require __DIR__ . '/../bootstrap.php';

use App\Core\Auth;

$akun = Auth::user();
$tujuan = $akun ? Auth::beranda($akun['role']) : null;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SiMagang - Sistem Monitoring PKL UNESA</title>
    <link rel="icon" type="image/svg+xml" href="assets/img/logo-ikon-navy.svg">
    <link rel="stylesheet" href="assets/vendor/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="assets/css/admin.css">
    <link rel="stylesheet" href="assets/css/depan.css">
</head>
<body class="halaman-depan">
    <header class="depan-header">
        <div class="login-merek">
            <img src="assets/img/logo-ikon-navy.svg" alt="Logo SiMagang" width="44" height="44">
            <div>
                <strong>SiMagang</strong>
                <small>Sistem Monitoring PKL</small>
            </div>
        </div>
        <?php if ($tujuan): ?>
            <a class="btn" href="<?= htmlspecialchars(substr($tujuan, 1), ENT_QUOTES) ?>"><i class="fa-solid fa-gauge"></i> Ke Dashboard</a>
        <?php else: ?>
            <a class="btn" href="login.php"><i class="fa-solid fa-right-to-bracket"></i> Login</a>
        <?php endif; ?>
    </header>

    <main class="depan-isi">
        <section class="kartu depan-hero">
            <div>
                <h1>Monitoring Praktik Kerja Lapang dalam satu tempat</h1>
                <p>Mahasiswa mengisi laporan harian, pembimbing magang memeriksanya, dosen memvalidasi per minggu, lalu keduanya memberi nilai akhir. Semua tercatat dengan waktu dan pengguna yang melakukannya.</p>
            </div>
            <img src="assets/img/ilustrasi-dashboard.svg" alt="Ilustrasi dashboard monitoring magang">
        </section>

        <section class="depan-peran">
            <article class="kartu"><i class="fa-solid fa-user-graduate ikon biru"></i><h3>Mahasiswa</h3><p>Isi laporan harian, unggah lampiran, dan lihat status serta nilai.</p></article>
            <article class="kartu"><i class="fa-solid fa-briefcase ikon kuning"></i><h3>Pembimbing Magang</h3><p>Tinjau laporan mingguan, setujui atau tolak, dan beri nilai.</p></article>
            <article class="kartu"><i class="fa-solid fa-chalkboard-user ikon hijau"></i><h3>Dosen</h3><p>Pantau laporan, validasi per minggu, dan beri nilai akhir.</p></article>
            <article class="kartu"><i class="fa-solid fa-users-gear ikon ungu"></i><h3>Admin</h3><p>Kelola akun, periode magang, dan assignment.</p></article>
        </section>
    </main>

    <footer class="depan-footer">
        <p>&copy; 2026 SiMagang &middot; Kelompok 10 Pemrograman Web 2025A &middot; D4 Manajemen Informatika, Fakultas Vokasi, UNESA</p>
    </footer>
</body>
</html>
