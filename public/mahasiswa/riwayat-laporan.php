<?php
declare(strict_types=1);

require __DIR__ . '/../../bootstrap.php';

use App\Core\Auth;

$mahasiswa = Auth::wajibRole('mahasiswa');
$judulHalaman = 'Riwayat & Progres';
$menuAktif = 'riwayat';
$scriptHalaman = 'riwayat-laporan.js';

require __DIR__ . '/../../templates/mahasiswa-atas.php';
?>
<section class="kartu">
    <div class="baris-filter">
        <div class="cari"><i class="fa-solid fa-magnifying-glass"></i><input type="text" id="search-input" placeholder="Cari judul atau deskripsi kegiatan..."></div>
        <select id="filter-minggu"><option value="all">Semua Minggu</option></select>
    </div>
    <div id="chip-status"></div>
    <div class="tabel-wrap"><table class="tabel">
        <thead><tr><th>Tanggal</th><th>Judul Kegiatan</th><th>Minggu</th><th>Status</th><th>Lampiran</th><th>Aksi</th></tr></thead>
        <tbody id="table-body"><tr><td colspan="6" class="kosong">Memuat data...</td></tr></tbody>
    </table></div>
</section>
<?php
require __DIR__ . '/../../templates/mahasiswa-bawah.php';
