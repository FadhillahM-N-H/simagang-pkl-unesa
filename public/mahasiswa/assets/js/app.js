/* Script bersama semua halaman: membangun sidebar, header, footer, toast.
   Menu hanya ditulis di sini, jadi anggota tim cukup mengubah satu tempat. */
var MENU = [
    { k: 'dashboard', h: 'dashboard.html',        i: 'fa-house',            t: 'Dashboard' },
    { k: 'form',      h: 'form-laporan.html',     i: 'fa-pen-to-square',    t: 'Input Laporan Harian' },
    { k: 'riwayat',   h: 'riwayat-laporan.html',  i: 'fa-clock-rotate-left', t: 'Riwayat & Progres' },
    { k: 'nilai',     h: 'nilai.html',            i: 'fa-award',            t: 'Nilai PKL' }
];

var toastTimer;
function tampilToast(teks, jenis) {
    $('#toast').attr('class', (jenis || 'info') + ' tampil').text(teks);
    clearTimeout(toastTimer);
    toastTimer = setTimeout(function () { $('#toast').removeClass('tampil'); }, 3200);
}

$(function () {
    var aktif = $('body').data('menu');
    var judul = $('body').data('judul');
    var inisial = profil.nama.split(' ').slice(0, 2).map(function (k) { return k[0]; }).join('');

    $('#sidebar').html(
        '<div class="brand"><a href="dashboard.html"><img src="assets/img/simagang-logo-putih.png" alt="SiMagang"></a></div>' +
        '<p class="menu-judul">Menu Mahasiswa</p><ul class="menu">' +
        MENU.map(function (m) {
            return '<li><a href="' + m.h + '"' + (m.k === aktif ? ' class="aktif"' : '') + '><i class="fa-solid ' + m.i + '"></i> ' + m.t + '</a></li>';
        }).join('') + '</ul>' +
        '<div class="sidebar-bawah"><button class="btn-sidebar" id="btnKeluar"><i class="fa-solid fa-right-from-bracket"></i> Keluar</button></div>'
    );

    $('#header').html(
        '<button id="btnMenu" aria-label="Menu"><i class="fa-solid fa-bars"></i></button>' +
        '<h1 id="judulHalaman">' + judul + '</h1>' +
        '<div class="profil"><span class="avatar">' + inisial + '</span>' +
        '<div class="profil-teks"><strong>' + esc(profil.nama) + '</strong><small>Mahasiswa · NIM ' + profil.nim + '</small></div></div>' +
        '<div class="clearfloat"></div>'
    );

    $('#footer').html('&copy; 2026 SiMagang UNESA · Program Studi D4 Manajemen Informatika');

    function tutup() { $('#sidebar').removeClass('terbuka'); $('#overlay').removeClass('tampil'); }
    $(document).on('click', '#btnMenu', function () { $('#sidebar').toggleClass('terbuka'); $('#overlay').toggleClass('tampil'); });
    $('#overlay').on('click', tutup);
    $(document).on('click', '#btnKeluar', function () {
        tampilToast('Fitur keluar aktif setelah halaman login terhubung ke server.', 'info');
    });
});
