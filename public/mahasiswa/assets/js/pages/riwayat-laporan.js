/* Halaman Riwayat (F-08, F-09): tabel, filter status (chip), filter minggu, pencarian */
$(function () {
    muatDataMahasiswa(function () {
        var STATUS = ['draft', 'menunggu', 'disetujui', 'ditolak', 'divalidasi'];
        var f = { status: 'all', minggu: 'all', q: '' };

        var daftarMinggu = [];
        reportsData.forEach(function (r) {
            if (daftarMinggu.indexOf(r.minggu_ke) === -1) {
                daftarMinggu.push(r.minggu_ke);
            }
        });
        daftarMinggu.sort(function (a, b) { return a - b; }).forEach(function (w) {
            $('#filter-minggu').append('<option value="' + w + '">Minggu Ke-' + w + '</option>');
        });

        function render() {
            $('#chip-status').html(['all'].concat(STATUS).map(function (s) {
                var n = s === 'all'
                    ? reportsData.length
                    : reportsData.filter(function (r) { return r.status === s; }).length;
                var label = s === 'all' ? 'Semua' : (STATUS_LABEL[s] || s);
                return '<button type="button" class="chip' + (f.status === s ? ' aktif' : '') + '" data-status="' + s + '">' +
                    esc(label) + ' <b>' + n + '</b></button>';
            }).join(''));

            var q = f.q.toLowerCase();
            var hasil = reportsData.filter(function (r) {
                return (f.status === 'all' || r.status === f.status) &&
                    (f.minggu === 'all' || r.minggu_ke == f.minggu) &&
                    (r.judul.toLowerCase().indexOf(q) !== -1 || r.deskripsi.toLowerCase().indexOf(q) !== -1);
            }).sort(function (a, b) {
                return b.tanggal.localeCompare(a.tanggal) || b.id - a.id;
            });

            $('#table-body').html(hasil.length ? hasil.map(function (r) {
                var lampiranHtml = r.lampiran
                    ? '<a href="../api/mahasiswa/lampiran-unduh.php?id=' + r.lampiran.id + '" target="_blank" rel="noopener">' +
                      '<i class="fa-solid fa-paperclip"></i> ' + esc(r.lampiran.nama_file) + '</a>'
                    : '-';
                var editBtn = ['draft', 'ditolak'].indexOf(r.status) !== -1
                    ? ' <a class="btn btn-kuning btn-kecil" href="form-laporan.php?edit=' + r.id + '">Edit</a>'
                    : '';

                return '<tr>' +
                    '<td style="white-space:nowrap">' + fmtTgl(r.tanggal) + '</td>' +
                    '<td class="kolom-nama"><span class="nama-utama">' + esc(r.judul) + '</span></td>' +
                    '<td>Minggu ' + r.minggu_ke + '</td>' +
                    '<td>' + getBadgeHtml(r.status) + '</td>' +
                    '<td>' + lampiranHtml + '</td>' +
                    '<td style="white-space:nowrap">' +
                    '<a class="btn btn-sekunder btn-kecil" href="detail-laporan.php?id=' + r.id + '">Detail</a>' +
                    editBtn +
                    '</td></tr>';
            }).join('') : '<tr><td colspan="6" class="kosong">Tidak ada laporan yang cocok.</td></tr>');
        }

        $(document).on('click', '.chip', function () {
            f.status = $(this).data('status');
            render();
        });
        $('#filter-minggu').on('change', function () {
            f.minggu = $(this).val();
            render();
        });
        $('#search-input').on('input', function () {
            f.q = $(this).val();
            render();
        });
        render();
    });
});
