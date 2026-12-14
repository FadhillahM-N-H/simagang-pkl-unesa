<?php
declare(strict_types=1);

require __DIR__ . '/../../../bootstrap.php';

// Potongan halaman dimuat lewat Ajax: bila sesi habis, balas 401 (bukan halaman login).
App\Core\Auth::wajibRole('pembimbing', 'fragmen');
?>
<!-- Laporan Mahasiswa (SRS 7.2.10): isi laporan, lampiran, status, dan komentar -->

<section class="kartu" id="isiLaporan"></section>
