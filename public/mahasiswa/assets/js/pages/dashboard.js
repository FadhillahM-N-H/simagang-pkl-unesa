/* Halaman Dashboard (F-02): statistik, periode, laporan terbaru, laporan perlu revisi */
$(function () {
    muatDataMahasiswa(function () {
        var hitung = function (s) {
            return reportsData.filter(function (r) { return r.status === s; }).length;
        };
        var urut = reportsData.slice().sort(function (a, b) {
            return b.tanggal.localeCompare(a.tanggal) || b.id - a.id;
        });

        var jam = new Date().getHours();
        var sapa = jam < 11 ? 'Selamat pagi' : jam < 15 ? 'Selamat siang' : jam < 18 ? 'Selamat sore' : 'Selamat malam';
        var namaDepan = (profil && profil.nama ? profil.nama : 'Mahasiswa').split(' ')[0];
        $('#sapaan').text(sapa + ', ' + namaDepan + '!');
        $('#tanggal-hari').text(new Date().toLocaleDateString('id-ID', {
            weekday: 'long', day: 'numeric', month: 'long', year: 'numeric'
        }));

        $('#stat-total').text(reportsData.length);
        $('#stat-menunggu').text(hitung('menunggu'));
        $('#stat-disetujui').text(hitung('disetujui'));
        $('#stat-divalidasi').text(hitung('divalidasi'));

        var magang = profil ? profil.magang : null;
        if (magang) {
            var mulai = new Date(magang.mulai + 'T00:00:00');
            var selesai = new Date(magang.selesai + 'T00:00:00');
            var now = new Date();
            now.setHours(0, 0, 0, 0);

            var totalHari = Math.max(1, Math.round((selesai - mulai) / 86400000));
            var sudahHari = Math.round((now - mulai) / 86400000);
            var sisaHari = Math.round((selesai - now) / 86400000);
            var persen = Math.max(0, Math.min(100, Math.round((sudahHari / totalHari) * 100)));

            var ketPeriode;
            if (sudahHari < 0) {
                ketPeriode = 'Belum dimulai · mulai ' + (-sudahHari) + ' hari lagi';
            } else if (sisaHari < 0) {
                ketPeriode = 'Periode magang selesai';
            } else {
                ketPeriode = persen + '% berjalan · sisa ' + sisaHari + ' hari';
            }

            $('#p-nama').text(magang.periode);
            $('#p-rentang').text(fmtTgl(magang.mulai) + ' – ' + fmtTgl(magang.selesai));
            $('#p-bar').css('width', persen + '%');
            $('#p-ket').text(ketPeriode);

            $('#t-nama').text(magang.tempat);
            $('#t-divisi').text('Divisi ' + magang.divisi);
            $('#t-ket').text('Pembimbing: ' + magang.pembimbing + ' · Dosen: ' + magang.dosen);
        } else {
            $('#p-nama').text('Belum ada penugasan');
            $('#p-rentang').text('-');
            $('#p-bar').css('width', '0%');
            $('#p-ket').text('Menunggu penugasan periode oleh Admin Prodi.');
            $('#t-nama').text('Belum ditentukan');
            $('#t-divisi').text('-');
            $('#t-ket').text('Hubungi admin prodi untuk penugasan tempat PKL.');
        }

        var baris = function (r) {
            return '<tr>' +
                '<td class="kolom-nama"><span class="nama-utama">' + esc(r.judul) + '</span>' +
                '<span class="sub">' + fmtTgl(r.tanggal) + ' · Minggu ' + r.minggu_ke + '</span></td>' +
                '<td>' + getBadgeHtml(r.status) + '</td>' +
                '<td><a class="btn btn-sekunder btn-kecil" href="detail-laporan.php?id=' + r.id + '">Detail</a></td>' +
                '</tr>';
        };
        $('#recent-reports').html(
            urut.length
                ? urut.slice(0, 5).map(baris).join('')
                : '<tr><td colspan="3" class="kosong">Belum ada laporan.</td></tr>'
        );

        var revisi = urut.filter(function (r) { return r.status === 'ditolak'; });
        $('#jml-revisi').text(revisi.length);
        $('#revisi-body').html(
            revisi.length
                ? revisi.map(function (r) {
                    return '<tr>' +
                        '<td class="kolom-nama"><span class="nama-utama">' + esc(r.judul) + '</span>' +
                        '<span class="sub">' + esc(r.komentar_pembimbing || 'Buka detail untuk melihat alasan penolakan.') + '</span></td>' +
                        '<td><a class="btn btn-kuning btn-kecil" href="form-laporan.php?edit=' + r.id + '">Perbaiki</a></td>' +
                        '</tr>';
                }).join('')
                : '<tr><td colspan="2" class="kosong">Tidak ada laporan yang perlu direvisi.</td></tr>'
        );

        $('.tab-menu button').on('click', function () {
            $('.tab-menu button').removeClass('aktif');
            $(this).addClass('aktif');
            $('.tab-panel').removeClass('aktif');
            $('#tab-' + $(this).data('tab')).addClass('aktif');
        });
    });
});
