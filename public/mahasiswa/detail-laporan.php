<?php
declare(strict_types=1);

require __DIR__ . '/../../bootstrap.php';

use App\Core\Auth;

$mahasiswa = Auth::wajibRole('mahasiswa');
$judulHalaman = 'Detail Laporan';
$menuAktif = 'riwayat';
$scriptHalaman = 'detail-laporan.js';

require __DIR__ . '/../../templates/mahasiswa-atas.php';
?>
<section class="kartu">
    <div class="kartu-judul">
        <h2 id="d-judul">Detail Laporan</h2>
        <a href="riwayat-laporan.php" class="btn btn-sekunder btn-kecil"><i class="fa-solid fa-arrow-left"></i> Kembali</a>
    </div>
    <div id="detail-isi" class="memuat">Memuat...</div>
</section>
<?php
require __DIR__ . '/../../templates/mahasiswa-bawah.php';
