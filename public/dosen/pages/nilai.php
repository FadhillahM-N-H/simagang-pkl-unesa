<?php
declare(strict_types=1);

require __DIR__ . '/../../../bootstrap.php';

// Potongan halaman dimuat lewat Ajax: bila sesi habis, balas 401.
App\Core\Auth::wajibRole('dosen', 'fragmen');
?>
<h1 class="judul-halaman">Input Nilai</h1>

<div class="dua-kolom terbalik">
    <section class="kartu">
        <form id="formNilai" method="post" novalidate>
            <div class="form-grup penuh" id="grup-magang_id">
                <label for="magang_id">Mahasiswa <span class="wajib">*</span></label>
                <select id="magang_id" name="magang_id"></select>
                <span class="pesan-salah" aria-live="polite"></span>
            </div>
            <div class="form-grup" id="grup-nilai_laporan">
                <label for="nilai_laporan">Nilai laporan (60%) <span class="wajib">*</span></label>
                <input type="text" inputmode="decimal" id="nilai_laporan" name="nilai_laporan" placeholder="0 - 100" autocomplete="off">
                <span class="pesan-salah" aria-live="polite"></span>
            </div>
            <div class="form-grup" id="grup-nilai_keaktifan">
                <label for="nilai_keaktifan">Nilai keaktifan (40%) <span class="wajib">*</span></label>
                <input type="text" inputmode="decimal" id="nilai_keaktifan" name="nilai_keaktifan" placeholder="0 - 100" autocomplete="off">
                <span class="pesan-salah" aria-live="polite"></span>
            </div>
            <div class="nilai-akhir">
                <span>Nilai akhir</span>
                <output id="nilaiAkhir">-</output>
            </div>
            <div class="form-grup penuh" id="grup-catatan">
                <label for="catatan">Catatan (opsional)</label>
                <textarea id="catatan" name="catatan" rows="4"></textarea>
                <span class="pesan-salah" aria-live="polite"></span>
            </div>
            <div class="aksi-form clear">
                <button type="button" class="btn btn-sekunder" id="btnReset">Reset</button>
                <button type="submit" class="btn" id="btnSimpan">Simpan nilai</button>
            </div>
        </form>
    </section>

    <aside class="kartu" id="infoRingkas"></aside>
</div>
