/* Halaman Detail Laporan (F-08, F-09): isi laporan dan komentar pembimbing */
$(function () {
    const id = parseInt(new URLSearchParams(window.location.search).get('id'));
    const r = reportsData.find(x => x.id === id);
    if (!r) {
        $('#detail-isi').removeClass('memuat').html('<p class="kosong">Laporan tidak ditemukan. <a href="riwayat-laporan.html">Kembali ke riwayat</a></p>');
        return;
    }
    $('#d-judul').text(r.judul);

    let komentar;
    if (r.status === 'Ditolak') {
        komentar = '<div class="catatan bahaya"><b>Alasan penolakan</b>' + esc(r.komentar_pembimbing || '-') + '</div>';
    } else if (r.komentar_pembimbing) {
        komentar = '<div class="catatan"><b>Komentar pembimbing (' + esc(profil.pembimbing) + ')</b>' + esc(r.komentar_pembimbing) + '</div>';
    } else {
        komentar = '<div class="catatan"><b>Komentar pembimbing</b>' +
            (r.status === 'Draft' ? 'Draft belum dikirim ke pembimbing.' : 'Belum ada komentar. Laporan menunggu pemeriksaan pembimbing.') + '</div>';
    }

    const aksi = ['Draft', 'Ditolak'].includes(r.status)
        ? '<a class="btn" href="form-laporan.html?edit=' + r.id + '"><i class="fa-solid fa-pen"></i> Edit Laporan</a>'
        : '<p class="teks-kecil" style="margin:0"><i class="fa-solid fa-lock"></i> Laporan ini terkunci dan tidak dapat diubah.</p>';

    $('#detail-isi').removeClass('memuat').html(`
        <ul class="detail-info">
            <li><span>Tanggal kegiatan</span>${fmtTgl(r.tanggal)}</li>
            <li><span>Minggu ke</span>Minggu ${r.minggu_ke}</li>
            <li><span>Status</span>${getBadgeHtml(r.status)}</li>
            <li><span>Lampiran</span>${r.file_name ? '<i class="fa-solid fa-paperclip"></i> ' + esc(r.file_name) + ' (' + esc(r.file_size) + ')' : 'Tidak ada lampiran'}</li>
        </ul>
        <p class="sub-judul">Deskripsi pekerjaan</p><p class="detail-teks">${esc(r.deskripsi)}</p>
        <p class="sub-judul">Kendala</p><p class="detail-teks">${esc(r.kendala || '-')}</p>
        ${komentar}
        <div class="detail-aksi">${aksi}</div>`);
});
