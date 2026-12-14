<?php
declare(strict_types=1);

require __DIR__ . '/../../../bootstrap.php';

use App\Core\Auth;

Auth::wajibRole('pembimbing', 'fragmen');
?>
<!-- Potongan halaman Input Nilai Pembimbing (SRS Bab 6.2.13) -->

<div class="bar-kembali">
    <a href="#nilai" class="btn btn-sekunder btn-kecil link-ajax" data-halaman="nilai">
        <i class="fa-solid fa-arrow-left"></i> Kembali ke Data Nilai
    </a>
</div>

<!-- ===== Kolom kiri: informasi mahasiswa ===== -->
<div class="pa-kiri">
    <section class="kartu detail-akun form-tempel" id="infoNilaiMhs"></section>
</div>

<!-- ===== Kolom kanan: form komponen penilaian pembimbing ===== -->
<div class="pa-kanan">
    <section class="kartu kartu-form">
        <div class="kartu-judul">
            <h2><i class="fa-solid fa-pen-to-square"></i> Input Nilai Pembimbing Magang</h2>
            <p>Nilai diberikan untuk kinerja mahasiswa selama magang (skala 0 &ndash; 100). Nilai akhir dihitung dari rata-rata keempat komponen.</p>
        </div>

        <div class="ringkasan-salah" id="ringkasanSalahNilai"></div>

        <form id="formNilaiPembimbing" action="../api/pembimbing/nilai-simpan.php" method="post" novalidate>
            <div class="form-baris">
                <div class="form-grup penuh" id="grup-magang_id">
                    <label for="magang_id">Mahasiswa Bimbingan <span class="wajib">*</span></label>
                    <select id="magang_id" name="magang_id"></select>
                    <span class="pesan-salah"></span>
                </div>
            </div>

            <div class="form-baris">
                <div class="form-grup" id="grup-nilai_disiplin">
                    <label for="nilai_disiplin">Nilai Kedisiplinan <span class="wajib">*</span></label>
                    <input type="text" inputmode="decimal" id="nilai_disiplin" name="nilai_disiplin" placeholder="0 - 100" autocomplete="off">
                    <span class="petunjuk">Ketepatan waktu, kehadiran, dan kepatuhan aturan.</span>
                    <span class="pesan-salah"></span>
                </div>

                <div class="form-grup" id="grup-nilai_kerja_sama">
                    <label for="nilai_kerja_sama">Nilai Kerja Sama <span class="wajib">*</span></label>
                    <input type="text" inputmode="decimal" id="nilai_kerja_sama" name="nilai_kerja_sama" placeholder="0 - 100" autocomplete="off">
                    <span class="petunjuk">Komunikasi dan kolaborasi dalam tim kerja.</span>
                    <span class="pesan-salah"></span>
                </div>
            </div>

            <div class="form-baris">
                <div class="form-grup" id="grup-nilai_kemampuan_teknis">
                    <label for="nilai_kemampuan_teknis">Nilai Kemampuan Teknis <span class="wajib">*</span></label>
                    <input type="text" inputmode="decimal" id="nilai_kemampuan_teknis" name="nilai_kemampuan_teknis" placeholder="0 - 100" autocomplete="off">
                    <span class="petunjuk">Penguasaan tugas dan keterampilan kerja lapangan.</span>
                    <span class="pesan-salah"></span>
                </div>

                <div class="form-grup" id="grup-nilai_inisiatif">
                    <label for="nilai_inisiatif">Nilai Inisiatif <span class="wajib">*</span></label>
                    <input type="text" inputmode="decimal" id="nilai_inisiatif" name="nilai_inisiatif" placeholder="0 - 100" autocomplete="off">
                    <span class="petunjuk">Kemauan belajar, proaktif, dan tanggung jawab.</span>
                    <span class="pesan-salah"></span>
                </div>
            </div>

            <div class="kotak-nilai-akhir">
                <div>
                    <strong>Nilai Akhir Pembimbing</strong>
                    <span>Rata-rata 4 komponen penilaian</span>
                </div>
                <output id="outputNilaiAkhir">-</output>
            </div>

            <div class="form-baris">
                <div class="form-grup penuh" id="grup-catatan">
                    <label for="catatan">Catatan Penilaian (opsional)</label>
                    <textarea id="catatan" name="catatan" rows="4" maxlength="500" placeholder="Berikan catatan evaluasi kinerja mahasiswa selama magang..."></textarea>
                    <span class="petunjuk" id="hitungKarakterCatatan">0 / 500 karakter</span>
                    <span class="pesan-salah"></span>
                </div>
            </div>

            <div class="aksi-form">
                <button type="button" class="btn btn-sekunder" id="btnResetNilai">Reset</button>
                <button type="submit" class="btn" id="btnSimpanNilai"><i class="fa-solid fa-floppy-disk"></i> Simpan Nilai</button>
            </div>
        </form>
    </section>
</div>
<br class="clearfloat">
