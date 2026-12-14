/* Halaman Dashboard (F-02): statistik, periode, laporan terbaru, laporan perlu revisi */
$(function () {
    const hitung = s => reportsData.filter(r => r.status === s).length;
    const urut = reportsData.slice().sort((a, b) => b.tanggal.localeCompare(a.tanggal) || b.id - a.id);

    const jam = new Date().getHours();
    const sapa = jam < 11 ? 'Selamat pagi' : jam < 15 ? 'Selamat siang' : jam < 18 ? 'Selamat sore' : 'Selamat malam';
    $('#sapaan').text(sapa + ', ' + profil.nama.split(' ')[0] + '!');
    $('#tanggal-hari').text(new Date().toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' }));

    $('#stat-total').text(reportsData.length);
    $('#stat-menunggu').text(hitung('Menunggu'));
    $('#stat-disetujui').text(hitung('Disetujui'));
    $('#stat-divalidasi').text(hitung('Divalidasi'));

    // kartu periode: persen berjalan dan sisa hari dihitung dari tanggal mulai/selesai
    const mulai = new Date(profil.mulai), selesai = new Date(profil.selesai), now = new Date();
    const persen = Math.max(0, Math.min(100, Math.round((now - mulai) / (selesai - mulai) * 100)));
    const sisa = Math.max(0, Math.ceil((selesai - now) / 86400000));
    $('#p-nama').text(profil.periode);
    $('#p-rentang').text(fmtTgl(profil.mulai) + ' – ' + fmtTgl(profil.selesai));
    $('#p-bar').css('width', persen + '%');
    $('#p-ket').text(persen + '% berjalan · sisa ' + sisa + ' hari');
    $('#t-nama').text(profil.tempat);
    $('#t-divisi').text('Divisi ' + profil.divisi);
    $('#t-ket').text('Pembimbing: ' + profil.pembimbing + ' · Dosen: ' + profil.dosen);

    const baris = r => `
        <tr>
            <td class="kolom-nama"><span class="nama-utama">${esc(r.judul)}</span><span class="sub">${fmtTgl(r.tanggal)} · Minggu ${r.minggu_ke}</span></td>
            <td>${getBadgeHtml(r.status)}</td>
            <td><a class="btn btn-sekunder btn-kecil" href="detail-laporan.html?id=${r.id}">Detail</a></td>
        </tr>`;
    $('#recent-reports').html(urut.length ? urut.slice(0, 5).map(baris).join('') : '<tr><td colspan="3" class="kosong">Belum ada laporan.</td></tr>');

    const revisi = urut.filter(r => r.status === 'Ditolak');
    $('#jml-revisi').text(revisi.length);
    $('#revisi-body').html(revisi.length ? revisi.map(r => `
        <tr>
            <td class="kolom-nama"><span class="nama-utama">${esc(r.judul)}</span><span class="sub">${esc(r.komentar_pembimbing || 'Buka detail untuk melihat alasan penolakan.')}</span></td>
            <td><a class="btn btn-kuning btn-kecil" href="form-laporan.html?edit=${r.id}">Perbaiki</a></td>
        </tr>`).join('') : '<tr><td colspan="2" class="kosong">Tidak ada laporan yang perlu direvisi.</td></tr>');

    $('.tab-menu button').on('click', function () {
        $('.tab-menu button').removeClass('aktif'); $(this).addClass('aktif');
        $('.tab-panel').removeClass('aktif'); $('#tab-' + $(this).data('tab')).addClass('aktif');
    });
});
