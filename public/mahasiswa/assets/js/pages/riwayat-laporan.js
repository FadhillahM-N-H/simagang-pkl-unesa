/* Halaman Riwayat (F-08, F-09): tabel, filter status (chip), filter minggu, pencarian */
$(function () {
    const STATUS = ['Draft', 'Menunggu', 'Disetujui', 'Ditolak', 'Divalidasi'];
    const f = { status: 'all', minggu: 'all', q: '' };

    [...new Set(reportsData.map(r => r.minggu_ke))].sort((a, b) => a - b)
        .forEach(w => $('#filter-minggu').append('<option value="' + w + '">Minggu Ke-' + w + '</option>'));

    function render() {
        $('#chip-status').html(['all'].concat(STATUS).map(s => {
            const n = s === 'all' ? reportsData.length : reportsData.filter(r => r.status === s).length;
            return '<button class="chip' + (f.status === s ? ' aktif' : '') + '" data-status="' + s + '">' + (s === 'all' ? 'Semua' : s) + ' <b>' + n + '</b></button>';
        }).join(''));

        const q = f.q.toLowerCase();
        const hasil = reportsData.filter(r =>
            (f.status === 'all' || r.status === f.status) &&
            (f.minggu === 'all' || r.minggu_ke == f.minggu) &&
            (r.judul.toLowerCase().includes(q) || r.deskripsi.toLowerCase().includes(q))
        ).sort((a, b) => b.tanggal.localeCompare(a.tanggal) || b.id - a.id);

        $('#table-body').html(hasil.length ? hasil.map(r => `
            <tr>
                <td style="white-space:nowrap">${fmtTgl(r.tanggal)}</td>
                <td class="kolom-nama"><span class="nama-utama">${esc(r.judul)}</span></td>
                <td>Minggu ${r.minggu_ke}</td>
                <td>${getBadgeHtml(r.status)}</td>
                <td>${r.file_name ? '<i class="fa-solid fa-paperclip"></i> ' + esc(r.file_name) : '-'}</td>
                <td style="white-space:nowrap">
                    <a class="btn btn-sekunder btn-kecil" href="detail-laporan.html?id=${r.id}">Detail</a>
                    ${['Draft', 'Ditolak'].includes(r.status) ? '<a class="btn btn-kuning btn-kecil" href="form-laporan.html?edit=' + r.id + '">Edit</a>' : ''}
                </td>
            </tr>`).join('') : '<tr><td colspan="6" class="kosong">Tidak ada laporan yang cocok.</td></tr>');
    }

    $(document).on('click', '.chip', function () { f.status = $(this).data('status'); render(); });
    $('#filter-minggu').on('change', function () { f.minggu = $(this).val(); render(); });
    $('#search-input').on('input', function () { f.q = $(this).val(); render(); });
    render();
});
