/* Daftar Mahasiswa: pencarian, filter status, rincian dan validasi per minggu */

var magangDipilih = null;

function initMahasiswa() {
    $("#cariMahasiswa").on("input", tampilkanDaftar);
    $("#filterLaporan").on("change", tampilkanDaftar);

    $("#daftarMahasiswa").on("click", "button", function () {
        magangDipilih = $(this).data("magang");
        tampilkanDaftar();
        // di HP rincian berada di bawah daftar
        if (window.matchMedia("(max-width: 900px)").matches) {
            document.getElementById("rincian").scrollIntoView();
        }
    });

    $("#rincian").on("click", ".btn-validasi", function () {
        validasiMinggu(this, function () {
            if ($("#rincian").length) tampilkanDaftar();
        });
    });

    tampilkanDaftar();
}

function tampilkanDaftar() {
    var kata = $.trim($("#cariMahasiswa").val()).toLowerCase();
    var status = $("#filterLaporan").val();

    var hasil = $.grep(DATA.mahasiswa, function (m) {
        var cocok = m.nama.toLowerCase().indexOf(kata) > -1 || m.nim.indexOf(kata) > -1;
        return cocok && (!status || m.jumlah[status] > 0);
    });

    // rincian selalu mengikuti daftar yang tampil
    var dipilih = $.grep(hasil, function (m) { return m.magang_id === magangDipilih; })[0] || hasil[0];
    magangDipilih = dipilih ? dipilih.magang_id : null;

    $("#infoMahasiswa").text(hasil.length + " dari " + DATA.mahasiswa.length + " mahasiswa");
    $("#daftarMahasiswa").html($.map(hasil, function (m) {
        var siap = $.grep(m.minggu, function (g) { return g.siap; }).length;
        return '<li><button type="button" data-magang="' + m.magang_id + '"' +
            (m.magang_id === magangDipilih ? ' class="dipilih" aria-current="true"' : '') + '>' +
            '<strong>' + amankan(m.nama) + '</strong><span class="sub">' + amankan(m.nim) + ', ' + amankan(m.periode) + '</span>' +
            (siap ? '<span class="badge lap-disetujui">' + siap + ' minggu siap divalidasi</span>' : '') +
            '</button></li>';
    }).join("") || '<li class="kosong">Tidak ada yang cocok. Ubah kata pencarian atau filternya.</li>');

    tampilkanRincian(dipilih, status);
}

function tampilkanRincian(m, status) {
    if (!m) {
        $("#rincian").empty();
        return;
    }
    var kepala = '<div class="kartu"><h2>' + amankan(m.nama) + '</h2><span class="sub">' +
        amankan(m.perusahaan) + ', ' + amankan(m.divisi) + '</span></div>';

    var minggu = $.map(m.minggu.slice().reverse(), function (g) {
        var keterangan = g.selesai ? "Sudah divalidasi"
            : (g.siap ? "Siap divalidasi" : "Belum bisa divalidasi: masih ada laporan yang belum disetujui");
        return '<article class="kartu"><div class="minggu-kepala"><div><h3>Minggu ke-' + g.minggu_ke + '</h3>' +
            '<span class="sub">' + rentangTanggal(g.dari, g.sampai) + '</span>' +
            '<span class="sub">' + keterangan + '</span></div>' +
            '<button type="button" class="btn btn-validasi" data-magang="' + m.magang_id + '" data-minggu="' + g.minggu_ke +
            '" data-nama="' + amankan(m.nama) + '"' + (g.siap ? '' : ' disabled') + '>Validasi</button></div>' +
            '<ul class="daftar-laporan">' + $.map(g.laporan, function (l) {
                var item = isiLaporan(l);
                return l.status === status ? item.replace("<li>", '<li class="cocok">') : item;
            }).join("") + '</ul></article>';
    }).join("");

    $("#rincian").html(kepala + (minggu || '<div class="kartu kosong">Mahasiswa ini belum mengirim laporan.</div>'));
}
