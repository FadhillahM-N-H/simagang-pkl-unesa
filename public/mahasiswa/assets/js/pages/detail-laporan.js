/* Halaman Detail Laporan (F-08, F-09): isi laporan dan komentar pembimbing/dosen */
$(function () {
    muatDataMahasiswa(function () {
        var id = parseInt(new URLSearchParams(window.location.search).get('id'), 10);
        var r = reportsData.find(function (x) { return x.id === id; });
        if (!r) {
            $('#detail-isi').removeClass('memuat').html(
                '<p class="kosong">Laporan tidak ditemukan. <a href="riwayat-laporan.php">Kembali ke riwayat</a></p>'
            );
            return;
        }

        $('#d-judul').text(r.judul);

        var komentar = '';
        if (r.feedback && r.feedback.length > 0) {
            komentar = r.feedback.map(function (fb) {
                var cls = r.status === 'ditolak' ? 'catatan bahaya' : 'catatan';
                var judulKomentar = r.status === 'ditolak'
                    ? 'Alasan penolakan (' + esc(fb.nama_user) + ')'
                    : 'Komentar ' + esc(fb.role_user) + ' (' + esc(fb.nama_user) + ')';
                return '<div class="' + cls + '"><b>' + judulKomentar + '</b>' + esc(fb.komentar) + '</div>';
            }).join('');
        } else {
            var pesanKosong = r.status === 'draft'
                ? 'Draft belum dikirim ke pembimbing.'
                : 'Belum ada komentar. Laporan menunggu pemeriksaan pembimbing.';
            komentar = '<div class="catatan"><b>Komentar pembimbing</b>' + pesanKosong + '</div>';
        }

        var aksi = ['draft', 'ditolak'].indexOf(r.status) !== -1
            ? '<a class="btn" href="form-laporan.php?edit=' + r.id + '"><i class="fa-solid fa-pen"></i> Edit Laporan</a>'
            : '<p class="teks-kecil" style="margin:0"><i class="fa-solid fa-lock"></i> Laporan ini terkunci dan tidak dapat diubah.</p>';

        var lampiranHtml = 'Tidak ada lampiran';
        if (r.lampiran && r.lampiran.nama_file) {
            var ukuran = formatUkuran(r.lampiran.ukuran);
            lampiranHtml = '<a href="../api/mahasiswa/lampiran-unduh.php?id=' + r.lampiran.id + '" target="_blank" rel="noopener">' +
                '<i class="fa-solid fa-paperclip"></i> ' + esc(r.lampiran.nama_file) + '</a>' +
                (ukuran ? ' (' + esc(ukuran) + ')' : '');
        }

        $('#detail-isi').removeClass('memuat').html(
            '<ul class="detail-info">' +
            '<li><span>Tanggal kegiatan</span>' + fmtTgl(r.tanggal) + '</li>' +
            '<li><span>Minggu ke</span>Minggu ' + r.minggu_ke + '</li>' +
            '<li><span>Status</span>' + getBadgeHtml(r.status) + '</li>' +
            '<li><span>Lampiran</span>' + lampiranHtml + '</li>' +
            '</ul>' +
            '<p class="sub-judul">Deskripsi pekerjaan</p><p class="detail-teks">' + esc(r.deskripsi) + '</p>' +
            '<p class="sub-judul">Kendala</p><p class="detail-teks">' + esc(r.kendala || '-') + '</p>' +
            komentar +
            '<div class="detail-aksi">' + aksi + '</div>'
        );
    });
});
