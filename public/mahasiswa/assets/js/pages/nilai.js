/* Halaman Nilai PKL (F-10): nilai pembimbing, nilai dosen, dan nilai akhir */
$(function () {
    const KOMPONEN = {
        pembimbing: [['nilai_disiplin', 'Disiplin'], ['nilai_kerja_sama', 'Kerja sama'], ['nilai_kemampuan_teknis', 'Kemampuan teknis'], ['nilai_inisiatif', 'Inisiatif']],
        dosen: [['nilai_laporan', 'Kelengkapan dan kualitas laporan'], ['nilai_keaktifan', 'Keaktifan mengisi laporan']]
    };
    const angka = n => String(+Number(n).toFixed(2));

    // isi kartu ringkas + tabel rincian; mengembalikan nilai akhir penilai (atau null)
    function isi(kunci, namaPenilai) {
        const d = nilaiData[kunci];
        if (!d) {
            $('#n-' + kunci).addClass('belum').text('Belum dinilai');
            $('#detail-' + kunci).html('<tr><td colspan="3" class="kosong">Nilai dari ' + namaPenilai + ' belum diinput.</td></tr>');
            return null;
        }
        const rows = KOMPONEN[kunci].map(([kol, label]) =>
            '<tr><td>' + label + '</td><td><b>' + angka(d[kol]) + '</b></td><td>' + predikat(d[kol]) + '</td></tr>').join('');
        const akhir = d.nilai_akhir != null ? d.nilai_akhir
            : KOMPONEN[kunci].reduce((t, [kol]) => t + Number(d[kol]), 0) / KOMPONEN[kunci].length;
        $('#n-' + kunci).removeClass('belum').text(angka(akhir));
        $('#detail-' + kunci).html(rows + '<tr><td><b>Nilai akhir</b></td><td><b>' + angka(akhir) + '</b></td><td>' + predikat(akhir) + '</td></tr>');
        if (d.catatan) $('#cat-' + kunci).html('<div class="catatan"><b>Catatan</b>' + esc(d.catatan) + '</div>');
        return Number(akhir);
    }

    const p = isi('pembimbing', 'pembimbing magang');
    const d = isi('dosen', 'dosen');

    if (p !== null && d !== null) {
        $('#n-akhir').removeClass('belum').text(angka((p + d) / 2)); // rata-rata kedua nilai (bobot 50:50, asumsi)
    } else {
        $('#n-akhir').addClass('belum').text('Menunggu kedua nilai');
        $('#info-nilai').html('<div class="catatan"><b>Nilai akhir belum tersedia</b>Nilai akhir tampil setelah pembimbing magang dan dosen sama-sama menginput nilai.</div>');
    }
});
