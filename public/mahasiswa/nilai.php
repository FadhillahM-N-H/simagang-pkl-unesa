<?php
declare(strict_types=1);

require __DIR__ . '/../../bootstrap.php';

use App\Core\Auth;

$mahasiswa = Auth::wajibRole('mahasiswa');
$judulHalaman = 'Nilai PKL';
$menuAktif = 'nilai';
$scriptHalaman = 'nilai.js';

require __DIR__ . '/../../templates/mahasiswa-atas.php';
?>
<div class="baris-nilai">
    <div class="kartu kartu-nilai"><p>Nilai Pembimbing Magang</p><strong id="n-pembimbing">-</strong></div>
    <div class="kartu kartu-nilai"><p>Nilai Dosen</p><strong id="n-dosen">-</strong></div>
    <div class="kartu kartu-nilai"><p>Nilai Akhir</p><strong id="n-akhir">-</strong></div>
</div>
<div id="info-nilai"></div>
<div class="kolom-2">
    <section class="kartu">
        <div class="kartu-judul"><h2>Detail Nilai Pembimbing</h2></div>
        <div class="tabel-wrap"><table class="tabel">
            <thead><tr><th>Komponen</th><th>Nilai</th><th>Keterangan</th></tr></thead>
            <tbody id="detail-pembimbing"></tbody>
        </table></div>
        <div id="cat-pembimbing"></div>
    </section>
</div>
<div class="kolom-2 kanan">
    <section class="kartu">
        <div class="kartu-judul"><h2>Detail Nilai Dosen</h2></div>
        <div class="tabel-wrap"><table class="tabel">
            <thead><tr><th>Komponen</th><th>Nilai</th><th>Keterangan</th></tr></thead>
            <tbody id="detail-dosen"></tbody>
        </table></div>
        <div id="cat-dosen"></div>
    </section>
</div>
<div class="clearfloat"></div>
<?php
require __DIR__ . '/../../templates/mahasiswa-bawah.php';
