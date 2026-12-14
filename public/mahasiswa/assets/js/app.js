/* Script bersama semua halaman: membangun sidebar, header, footer, toast, dan CSRF Ajax. */
var MENU = [
    { k: 'dashboard', h: 'dashboard.php',       i: 'fa-house',             t: 'Dashboard' },
    { k: 'form',      h: 'form-laporan.php',    i: 'fa-pen-to-square',     t: 'Input Laporan Harian' },
    { k: 'riwayat',   h: 'riwayat-laporan.php', i: 'fa-clock-rotate-left', t: 'Riwayat & Progres' },
    { k: 'nilai',     h: 'nilai.php',           i: 'fa-award',             t: 'Nilai PKL' }
];

var toastTimer;
function tampilToast(teks, jenis) {
    $('#toast').attr('class', (jenis || 'info') + ' tampil').text(teks);
    clearTimeout(toastTimer);
    toastTimer = setTimeout(function () { $('#toast').removeClass('tampil'); }, 3200);
}

$(function () {
    var login = window.MAHASISWA_LOGIN || { nama: 'Mahasiswa', nim: '', csrf: '' };
    var aktif = $('body').data('menu');
    var judul = $('body').data('judul');
    var bagianNama = String(login.nama || 'M').trim().split(/\s+/);
    var inisial = bagianNama.slice(0, 2).map(function (k) { return k.charAt(0).toUpperCase(); }).join('');

    if (login.csrf) {
        $.ajaxSetup({ headers: { 'X-CSRF-Token': login.csrf } });
    }

    $('#sidebar').html(
        '<div class="brand"><a href="dashboard.php" style="display:block;text-decoration:none">' +
        '<img src="assets/img/simagang-logo-putih.png" alt="Logo SiMagang"></a></div>' +
        '<p class="menu-judul">Menu Mahasiswa</p><ul class="menu">' +
        MENU.map(function (m) {
            return '<li><a href="' + m.h + '"' + (m.k === aktif ? ' class="aktif"' : '') + '>' +
                '<i class="fa-solid ' + m.i + '"></i> ' + m.t + '</a></li>';
        }).join('') + '</ul>' +
        '<div class="sidebar-bawah">' +
        '<form action="../logout.php" method="post" id="formKeluar">' +
        '<input type="hidden" name="csrf" value="' + esc(login.csrf) + '">' +
        '<button type="submit" class="btn-sidebar" id="btnKeluar"><i class="fa-solid fa-right-from-bracket"></i> Keluar</button>' +
        '</form></div>'
    );

    var subProfil = login.nim ? 'Mahasiswa &middot; NIM ' + esc(login.nim) : 'Mahasiswa';
    $('#header').html(
        '<button type="button" id="btnMenu" aria-label="Buka menu"><i class="fa-solid fa-bars"></i></button>' +
        '<h1 id="judulHalaman">' + esc(judul) + '</h1>' +
        '<div class="profil"><span class="avatar">' + esc(inisial) + '</span>' +
        '<div class="profil-teks"><strong>' + esc(login.nama) + '</strong><small>' + subProfil + '</small></div></div>' +
        '<div class="clearfloat"></div>'
    );

    $('#footer').html('&copy; 2026 SiMagang UNESA &middot; Program Studi D4 Manajemen Informatika');

    function tutup() {
        $('#sidebar').removeClass('terbuka');
        $('#overlay').removeClass('tampil');
    }
    $(document).on('click', '#btnMenu', function () {
        $('#sidebar').toggleClass('terbuka');
        $('#overlay').toggleClass('tampil');
    });
    $('#overlay').on('click', tutup);
});
