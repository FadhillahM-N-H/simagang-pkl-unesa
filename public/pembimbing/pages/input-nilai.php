<?php
declare(strict_types=1);

require __DIR__ . '/../../../bootstrap.php';

// Potongan halaman dimuat lewat Ajax: bila sesi habis, balas 401 (bukan halaman login).
App\Core\Auth::wajibRole('pembimbing', 'fragmen');
?>
<!-- Input Nilai (SRS 7.2.13): informasi mahasiswa dan form nilai sesuai komponen -->

<div class="akun-kiri">
    <section class="kartu" id="infoMahasiswa"></section>
</div>

<div class="akun-kanan">
    <section class="kartu kartu-form" id="kartuNilai">
        <div class="kartu-judul">
            <h2><i class="fa-solid fa-pen-to-square"></i> Form Nilai Pembimbing</h2>
            <p>Isi nilai 0 sampai 100. Nilai akhir adalah rata-rata keempat komponen.</p>
        </div>

        <form id="formNilai" method="post" novalidate>
            <input type="hidden" name="magang_id" id="magang_id">

            <div class="form-baris">
                <div class="form-grup" id="grup-nilai_disiplin">
                    <label for="nilai_disiplin">Kedisiplinan <span class="wajib">*</span></label>
                    <input type="text" inputmode="decimal" id="nilai_disiplin" name="nilai_disiplin" placeholder="0 - 100" autocomplete="off">
                    <span class="pesan-salah" aria-live="polite"></span>
                </div>
                <div class="form-grup" id="grup-nilai_kerja_sama">
                    <label for="nilai_kerja_sama">Kerja sama <span class="wajib">*</span></label>
                    <input type="text" inputmode="decimal" id="nilai_kerja_sama" name="nilai_kerja_sama" placeholder="0 - 100" autocomplete="off">
                    <span class="pesan-salah" aria-live="polite"></span>
                </div>
                <div class="form-grup" id="grup-nilai_kemampuan_teknis">
                    <label for="nilai_kemampuan_teknis">Kemampuan teknis <span class="wajib">*</span></label>
                    <input type="text" inputmode="decimal" id="nilai_kemampuan_teknis" name="nilai_kemampuan_teknis" placeholder="0 - 100" autocomplete="off">
                    <span class="pesan-salah" aria-live="polite"></span>
                </div>
                <div class="form-grup" id="grup-nilai_inisiatif">
                    <label for="nilai_inisiatif">Inisiatif <span class="wajib">*</span></label>
                    <input type="text" inputmode="decimal" id="nilai_inisiatif" name="nilai_inisiatif" placeholder="0 - 100" autocomplete="off">
                    <span class="pesan-salah" aria-live="polite"></span>
                </div>

                <div class="nilai-akhir">
                    <span>Nilai akhir (rata-rata)</span>
                    <output id="nilaiAkhir">-</output>
                </div>

                <div class="form-grup penuh" id="grup-catatan">
                    <label for="catatan">Catatan penilaian (opsional)</label>
                    <textarea id="catatan" name="catatan" rows="4"></textarea>
                    <span class="pesan-salah" aria-live="polite"></span>
                </div>
            </div>

            <div class="aksi-form">
                <a href="#nilai" class="btn btn-sekunder">Batal</a>
                <button type="button" class="btn btn-sekunder" id="btnReset">Reset</button>
                <button type="submit" class="btn" id="btnSimpan"><i class="fa-solid fa-floppy-disk"></i> Simpan nilai</button>
            </div>
        </form>
    </section>
</div>
<br class="clearfloat">
