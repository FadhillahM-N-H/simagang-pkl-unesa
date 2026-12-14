<?php
declare(strict_types=1);

require __DIR__ . '/../../../bootstrap.php';

// Potongan halaman dimuat lewat Ajax: bila sesi habis, balas 401.
App\Core\Auth::wajibRole('dosen', 'fragmen');
?>
<h1 class="judul-halaman">Daftar Mahasiswa</h1>

<div class="dua-kolom">
    <section class="kartu">
        <div class="cari">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" id="cariMahasiswa" placeholder="Cari nama atau NIM" aria-label="Cari nama atau NIM">
        </div>
        <select id="filterLaporan" aria-label="Filter status laporan">
            <option value="">Semua status laporan</option>
            <option value="menunggu">Ada yang menunggu</option>
            <option value="disetujui">Ada yang disetujui</option>
            <option value="ditolak">Ada yang ditolak</option>
            <option value="divalidasi">Ada yang divalidasi</option>
            <option value="draft">Ada yang draft</option>
        </select>
        <p class="info-jumlah" id="infoMahasiswa"></p>
        <ul class="daftar-mahasiswa" id="daftarMahasiswa"></ul>
    </section>

    <section id="rincian"></section>
</div>
