<?php
declare(strict_types=1);

require __DIR__ . '/../../../bootstrap.php';

use App\Core\Auth;

Auth::wajibRole('pembimbing', 'fragmen');
?>
<!-- Potongan halaman Data Nilai Mahasiswa (SRS Bab 6.2.12) -->

<section class="kartu">
    <div class="kartu-judul">
        <h2><i class="fa-solid fa-award"></i> Data Nilai Mahasiswa Bimbingan</h2>
        <div class="filter-nilai-bar">
            <div class="cari cari-inline">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" id="cariNilaiMhs" placeholder="Cari nama atau NIM...">
            </div>
            <select id="filterStatusNilai" aria-label="Filter status nilai">
                <option value="">Semua Status Nilai</option>
                <option value="belum">Belum Dinilai</option>
                <option value="sudah">Sudah Dinilai</option>
            </select>
        </div>
    </div>

    <div class="tabel-wrap">
        <table class="tabel">
            <thead>
                <tr>
                    <th>NIM</th>
                    <th>Nama Mahasiswa</th>
                    <th>Periode</th>
                    <th>Disiplin</th>
                    <th>Kerja Sama</th>
                    <th>Teknis</th>
                    <th>Inisiatif</th>
                    <th>Nilai Akhir</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody id="tabelNilaiMhs"></tbody>
        </table>
    </div>
</section>
