<?php
declare(strict_types=1);

require __DIR__ . '/../../../bootstrap.php';

use App\Core\Auth;

Auth::wajibRole('pembimbing', 'fragmen');
?>
<!-- Potongan halaman Notifikasi (SRS Bab 2.1.1 F-03) -->

<section class="kartu">
    <div class="kartu-judul">
        <h2><i class="fa-solid fa-bell"></i> Notifikasi</h2>
        <button type="button" class="btn btn-sekunder btn-kecil" id="btnBacaSemuaNotif">
            <i class="fa-solid fa-check-double"></i> Tandai Semua Dibaca
        </button>
    </div>

    <p class="teks-kecil" id="infoNotif" style="margin:0 0 12px 0"></p>
    <ul class="daftar-notif" id="daftarNotifikasi"></ul>
</section>
