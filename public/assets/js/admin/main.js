/* =========================================================
   main.js
   Navigasi menu memakai teknik Ajax:
   isi halaman (folder pages/) diambil dari server lalu
   dimasukkan ke <main id="konten"> tanpa memuat ulang index.php.
   ========================================================= */

// Daftar halaman: judul di header dan fungsi yang dijalankan setelah halaman dimuat
var HALAMAN = {
    "dashboard":          { judul: "Dashboard",              menu: "dashboard",          init: function () { initDashboard(); } },
    "kelola-akun":        { judul: "Kelola Akun",            menu: "kelola-akun",        init: function () { initKelolaAkun(); } },
    "tambah-akun":        { judul: "Tambah Akun",            menu: "kelola-akun",        init: function () { initTambahAkun(); } },
    "periode-assignment": { judul: "Periode & Assignment",   menu: "periode-assignment", init: function () { initPeriodeAssignment(); } }
};

var halamanAktif = "";

function bukaHalaman(nama) {
    if (!HALAMAN[nama]) nama = "dashboard";
    halamanAktif = nama;

    $("#konten").html('<p class="memuat"><i class="fa-solid fa-spinner fa-spin"></i> Memuat halaman...</p>');

    // AJAX: ambil pages/<nama>.php lalu tempel ke #konten
    $("#konten").load("pages/" + nama + ".php", function (respon, status, xhr) {
        if (status === "error") {
            if (xhr.status === 401) {          // sesi sudah berakhir
                location.href = "../login.php";
                return;
            }
            $("#konten").html('<div class="kartu pesan-error"><h2>Halaman gagal dimuat</h2>' +
                '<p>' + amankan(pesanGagal(xhr)) + '</p></div>');
            return;
        }
        HALAMAN[nama].init();
        window.scrollTo(0, 0);
    });

    // tandai menu yang sedang aktif
    $(".menu-link").removeClass("aktif");
    $('.menu-link[data-halaman="' + HALAMAN[nama].menu + '"]').addClass("aktif");

    document.getElementById("judulHalaman").innerHTML = HALAMAN[nama].judul;
    document.title = HALAMAN[nama].judul + " | SiMagang Admin";

    // simpan nama halaman di URL (#kelola-akun) agar bisa di-refresh dan tombol Back berfungsi
    if (location.hash !== "#" + nama) {
        location.hash = nama;
    }

    tutupSidebar();
}

/* ---------- Sidebar di layar kecil ---------- */
function bukaSidebar() {
    document.getElementById("sidebar").className = "terbuka";
    document.getElementById("overlay").className = "tampil";
}

function tutupSidebar() {
    document.getElementById("sidebar").className = "";
    document.getElementById("overlay").className = "";
}

/* ---------- Dijalankan setelah dokumen siap ---------- */
$(document).ready(function () {

    // Semua request POST membawa token CSRF dari sesi login
    $.ajaxSetup({ headers: { "X-CSRF-Token": window.ADMIN_LOGIN.csrf } });

    // Klik menu: batalkan pindah halaman biasa, ganti dengan Ajax
    $(".menu-link").on("click", function (e) {
        e.preventDefault();
        bukaHalaman($(this).data("halaman"));
    });

    // Tombol Back/Forward browser
    window.onhashchange = function () {
        var nama = location.hash.replace("#", "");
        if (nama !== halamanAktif) bukaHalaman(nama);
    };

    document.getElementById("btnMenu").onclick = bukaSidebar;
    document.getElementById("overlay").onclick = tutupSidebar;

    // Muat data dulu, setelah itu buka halaman sesuai #hash (default: dashboard)
    muatData(function () {
        bukaHalaman(location.hash.replace("#", "") || "dashboard");
    });
});
