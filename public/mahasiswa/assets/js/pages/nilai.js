/* Halaman Nilai PKL (F-10): nilai pembimbing, nilai dosen, dan nilai akhir */
$(function () {
    muatDataMahasiswa(function () {
        var KOMPONEN = {
            pembimbing: [
                ['nilai_disiplin', 'Disiplin'],
                ['nilai_kerja_sama', 'Kerja sama'],
                ['nilai_kemampuan_teknis', 'Kemampuan teknis'],
                ['nilai_inisiatif', 'Inisiatif']
            ],
            dosen: [
                ['nilai_laporan', 'Kelengkapan dan kualitas laporan'],
                ['nilai_keaktifan', 'Keaktifan mengisi laporan']
            ]
        };
        var angka = function (n) { return String(+Number(n).toFixed(2)); };

        function isi(kunci, namaPenilai) {
            var d = nilaiData[kunci];
            if (!d) {
                $('#n-' + kunci).addClass('belum').text('Belum dinilai');
                $('#detail-' + kunci).html('<tr><td colspan="3" class="kosong">Nilai dari ' + namaPenilai + ' belum diinput.</td></tr>');
                return null;
            }
            var rows = KOMPONEN[kunci].map(function (item) {
                var kol = item[0], label = item[1];
                return '<tr><td>' + label + '</td><td><b>' + angka(d[kol]) + '</b></td><td>' + predikat(d[kol]) + '</td></tr>';
            }).join('');
            var akhir = d.nilai_akhir != null
                ? d.nilai_akhir
                : KOMPONEN[kunci].reduce(function (t, item) { return t + Number(d[item[0]]); }, 0) / KOMPONEN[kunci].length;

            $('#n-' + kunci).removeClass('belum').text(angka(akhir));
            $('#detail-' + kunci).html(rows + '<tr><td><b>Nilai akhir</b></td><td><b>' + angka(akhir) + '</b></td><td>' + predikat(akhir) + '</td></tr>');
            if (d.catatan) {
                $('#cat-' + kunci).html('<div class="catatan"><b>Catatan</b>' + esc(d.catatan) + '</div>');
            }
            return Number(akhir);
        }

        var p = isi('pembimbing', 'pembimbing magang');
        var d = isi('dosen', 'dosen');

        if (p !== null && d !== null) {
            $('#n-akhir').removeClass('belum').text(angka((p + d) / 2));
        } else {
            $('#n-akhir').addClass('belum').text('Menunggu kedua nilai');
            $('#info-nilai').html('<div class="catatan"><b>Nilai akhir belum tersedia</b>Nilai akhir tampil setelah pembimbing magang dan dosen sama-sama menginput nilai.</div>');
        }
    });
});
