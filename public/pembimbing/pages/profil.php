<?php
declare(strict_types=1);

require __DIR__ . '/../../../bootstrap.php';

use App\Core\Auth;

Auth::wajibRole('pembimbing', 'fragmen');
?>
<!-- Potongan halaman Profil & Ubah Password (SRS Bab 2.1.1 F-04 & 6.2.4) -->

<!-- ===== Kolom kiri: ringkasan profil ===== -->
<div class="akun-kiri">
    <section class="kartu detail-akun" id="kartuProfilRingkas"></section>
</div>

<!-- ===== Kolom kanan: form ubah profil & ubah password ===== -->
<div class="akun-kanan">
    <section class="kartu kartu-form">
        <div class="kartu-judul">
            <h2><i class="fa-solid fa-id-card"></i> Informasi Profil</h2>
            <p>Perbarui data diri pembimbing magang. Email login dikelola oleh admin prodi.</p>
        </div>

        <div class="ringkasan-salah" id="ringkasanSalahProfil"></div>

        <form id="formProfil" action="../api/pembimbing/profil-simpan.php" method="post" novalidate>
            <input type="hidden" name="aksi" value="profil">
            <div class="form-baris">
                <div class="form-grup" id="grup-nama">
                    <label for="nama">Nama Lengkap <span class="wajib">*</span></label>
                    <input type="text" id="nama" name="nama" maxlength="100">
                    <span class="pesan-salah"></span>
                </div>
                <div class="form-grup">
                    <label for="emailProfil">Email</label>
                    <input type="email" id="emailProfil" disabled>
                    <span class="petunjuk">Email tidak dapat diubah secara mandiri.</span>
                </div>
            </div>

            <div class="form-baris">
                <div class="form-grup" id="grup-nomor_induk">
                    <label for="nomor_induk">ID Pegawai (opsional)</label>
                    <input type="text" id="nomor_induk" name="nomor_induk" maxlength="30" placeholder="Contoh: NDS-0412">
                    <span class="pesan-salah"></span>
                </div>
                <div class="form-grup" id="grup-no_hp">
                    <label for="no_hp">No HP <span class="wajib">*</span></label>
                    <input type="tel" id="no_hp" name="no_hp" maxlength="13" placeholder="08xxxxxxxxxx">
                    <span class="pesan-salah"></span>
                </div>
            </div>

            <div class="aksi-form">
                <button type="submit" class="btn" id="btnSimpanProfil"><i class="fa-solid fa-floppy-disk"></i> Simpan Profil</button>
            </div>
        </form>
    </section>

    <section class="kartu kartu-form">
        <div class="kartu-judul">
            <h2><i class="fa-solid fa-lock"></i> Ubah Password</h2>
            <p>Gunakan password minimal 8 karakter yang mengandung huruf dan angka.</p>
        </div>

        <div class="ringkasan-salah" id="ringkasanSalahPassword"></div>

        <form id="formPassword" action="../api/pembimbing/profil-simpan.php" method="post" novalidate>
            <input type="hidden" name="aksi" value="password">
            <div class="form-baris">
                <div class="form-grup penuh" id="grup-password_lama">
                    <label for="password_lama">Password Lama <span class="wajib">*</span></label>
                    <div class="kotak-password">
                        <input type="password" id="password_lama" name="password_lama" maxlength="64" placeholder="Masukkan password saat ini">
                        <button type="button" class="lihat-password" data-target="password_lama" aria-label="Lihat password"><i class="fa-regular fa-eye"></i></button>
                    </div>
                    <span class="pesan-salah"></span>
                </div>
            </div>

            <div class="form-baris">
                <div class="form-grup" id="grup-password_baru">
                    <label for="password_baru">Password Baru <span class="wajib">*</span></label>
                    <div class="kotak-password">
                        <input type="password" id="password_baru" name="password_baru" maxlength="64" placeholder="Minimal 8 karakter">
                        <button type="button" class="lihat-password" data-target="password_baru" aria-label="Lihat password"><i class="fa-regular fa-eye"></i></button>
                    </div>
                    <span class="pesan-salah"></span>
                </div>
                <div class="form-grup" id="grup-konfirmasi_password">
                    <label for="konfirmasi_password">Ulangi Password Baru <span class="wajib">*</span></label>
                    <div class="kotak-password">
                        <input type="password" id="konfirmasi_password" name="konfirmasi_password" maxlength="64" placeholder="Ketik ulang password baru">
                        <button type="button" class="lihat-password" data-target="konfirmasi_password" aria-label="Lihat password"><i class="fa-regular fa-eye"></i></button>
                    </div>
                    <span class="pesan-salah"></span>
                </div>
            </div>

            <div class="aksi-form">
                <button type="submit" class="btn" id="btnSimpanPassword"><i class="fa-solid fa-key"></i> Ubah Password</button>
            </div>
        </form>
    </section>
</div>
<br class="clearfloat">
