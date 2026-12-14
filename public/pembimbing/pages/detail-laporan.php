<?php
declare(strict_types=1);

require __DIR__ . '/../../../bootstrap.php';

use App\Core\Auth;

Auth::wajibRole('pembimbing', 'fragmen');
?>
<!-- Potongan halaman Detail & Approve Laporan Mahasiswa (SRS Bab 6.2.10 & 6.2.11) -->

<div class="bar-kembali">
    <button type="button" class="btn btn-sekunder btn-kecil" id="btnKembaliLaporan">
        <i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar Mahasiswa
    </button>
    <div id="navAntarLaporan"></div>
</div>

<div id="kontenDetailLaporan"></div>
