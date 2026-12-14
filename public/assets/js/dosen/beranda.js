/* Beranda: hero, kartu statistik, antrean validasi, laporan terbaru */

function initBeranda() {
    tampilkanBeranda();
    $("#antrean").on("click", ".btn-validasi", function () {
        validasiMinggu(this, function () {
            if ($("#antrean").length) tampilkanBeranda();
        });
    });
}

function tampilkanBeranda() {
    var r = DATA.ringkasan;

    $("#heroSapaan").text("Halo, " + window.DOSEN_LOGIN.nama);
    $("#heroJumlah").text(r.siap_divalidasi);
    $("#heroKeterangan").text(DATA.antrean.length
        ? "Terbagi dalam " + DATA.antrean.length + " minggu laporan di antrean bawah."
        : "Belum ada minggu yang seluruh laporannya disetujui.");

    var kartu = [
        ["fa-user-graduate", "biru",   "Mahasiswa bimbingan",           r.mahasiswa],
        ["fa-hourglass-half", "kuning", "Laporan menunggu pembimbing",  r.menunggu],
        ["fa-circle-check",  "hijau",  "Laporan sudah divalidasi",      r.divalidasi],
        ["fa-pen-to-square", "ungu",   "Mahasiswa belum dinilai",       r.belum_dinilai]
    ];
    $("#statistik").html($.map(kartu, function (k) {
        return '<div class="kartu"><div class="ikon ' + k[1] + '"><i class="fa-solid ' + k[0] + '"></i></div>' +
            '<strong>' + k[3] + '</strong><span>' + k[2] + '</span></div>';
    }).join(""));

    var antrean = $.map(DATA.antrean, function (a) {
        return '<li><div class="antrean-baris"><div><strong>' + amankan(a.nama) + '</strong>' +
            '<span class="sub">' + amankan(a.nim) + ', minggu ke-' + a.minggu_ke + ', ' +
            rentangTanggal(a.dari, a.sampai) + '</span></div>' +
            '<button type="button" class="btn btn-validasi" data-magang="' + a.magang_id +
            '" data-minggu="' + a.minggu_ke + '" data-nama="' + amankan(a.nama) + '">Validasi</button></div>' +
            '<details><summary>Baca ' + a.laporan.length + ' laporan</summary><ul class="daftar-laporan">' +
            $.map(a.laporan, isiLaporan).join("") + '</ul></details></li>';
    }).join("");
    $("#antrean").html(antrean || '<li class="kosong">Antrean kosong. Minggu baru muncul setelah pembimbing menyetujui semua laporannya.</li>');

    var baris = $.map(DATA.terbaru, function (t) {
        return '<tr><td class="nama-utama">' + amankan(t.nama) + '</td><td>' + amankan(t.judul) + '</td>' +
            '<td>' + t.minggu + '</td><td>' + badgeLaporan(t.status) + '</td><td>' + formatTanggal(t.waktu) + '</td></tr>';
    }).join("");
    $("#tabelTerbaru").html(baris || '<tr><td colspan="5" class="kosong">Belum ada laporan yang disetujui.</td></tr>');
}
