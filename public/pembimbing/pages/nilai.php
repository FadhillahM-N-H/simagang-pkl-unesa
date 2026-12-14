<?php
declare(strict_types=1);

require __DIR__ . '/../../../bootstrap.php';

// Potongan halaman dimuat lewat Ajax: bila sesi habis, balas 401 (bukan halaman login).
App\Core\Auth::wajibRole('pembimbing', 'fragmen');
?>
<!-- Data Nilai Mahasiswa (SRS 7.2.12): NIM, nama, program studi, nilai pembimbing, aksi input nilai -->

<section class="kartu">
    <div class="alat-tabel">
        <div class="cari">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" id="inputCari" placeholder="Cari nama atau NIM..." aria-label="Cari nama atau NIM">
        </div>
        <div class="filter-chip" id="filterNilai"></div>
    </div>
    <p class="info-jumlah" id="infoJumlah"></p>

    <div class="tabel-wrap">
        <table class="tabel">
            <thead>
                <tr><th>NIM</th><th>Nama Mahasiswa</th><th>Program Studi</th><th>Nilai Pembimbing</th><th>Aksi</th></tr>
            </thead>
            <tbody id="tabelNilai"></tbody>
        </table>
    </div>
</section>
