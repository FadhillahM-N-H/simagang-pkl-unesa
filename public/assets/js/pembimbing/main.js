/* =========================================================
   main.js - Modul Pembimbing Magang
   Navigasi menu berbasis Ajax (pola sama dengan modul Admin)
   Mendukung parameter hash: #detail-laporan/12, #input-nilai/3, #daftar-mahasiswa/3
   ========================================================= */

var HALAMAN = {
    "dashboard":        { judul: "Dashboard",              menu: "dashboard",        init: function (param) { initDashboard(param); } },
    "daftar-mahasiswa": { judul: "Daftar Mahasiswa",       menu: "daftar-mahasiswa", init: function (param) { initDaftarMahasiswa(param); } },
    "detail-laporan":   { judul: "Detail & Approve Laporan", menu: "daftar-mahasiswa", init: function (param) { initDetailLaporan(param); } },
    "nilai":            { judul: "Data Nilai Mahasiswa",   menu: "nilai",            init: function (param) { initDataNilai(param); } },
    "input-nilai":      { judul: "Input Nilai Pembimbing", menu: "nilai",            init: function (param) { initInputNilai(param); } },
    "notifikasi":       { judul: "Notifikasi",             menu: "notifikasi",       init: function (param) { initNotifikasi(param); } },
    "profil":           { judul: "Profil Saya",            menu: "profil",           init: function (param) { initProfil(param); } }
};

var hashAktif = "";

function parseHash(hashStr) {
    var bersih = String(hashStr || "").replace(/^#/, "");
    var bagian = bersih.split("/");
    var nama = bagian[0] || "dashboard";
    var param = bagian[1] || "";
    if (!HALAMAN[nama]) {
        nama = "dashboard";
        param = "";
    }
    return { nama: nama, param: param, penuh: param ? (nama + "/" + param) : nama };
}

function bukaHalaman(target) {
    var info = parseHash(target);
    hashAktif = info.penuh;

    $("#konten").html('<p class="memuat"><i class="fa-solid fa-spinner fa-spin"></i> Memuat halaman...</p>');

    $("#konten").load("pages/" + info.nama + ".php", function (respon, status, xhr) {
        if (status === "error") {
            if (xhr.status === 401) {
                location.href = "../login.php";
                return;
            }
            $("#konten").html('<div class="kartu pesan-error"><h2>Halaman gagal dimuat</h2>' +
                "<p>" + amankan(pesanGagal(xhr)) + "</p></div>");
            return;
        }
        HALAMAN[info.nama].init(info.param);
        pasangLinkAjax();
        window.scrollTo(0, 0);
    });

    $(".menu-link").removeClass("aktif");
    $('.menu-link[data-halaman="' + HALAMAN[info.nama].menu + '"]').addClass("aktif");

    document.getElementById("judulHalaman").innerHTML = HALAMAN[info.nama].judul;
    document.title = HALAMAN[info.nama].judul + " | SiMagang Pembimbing";

    if (location.hash !== "#" + info.penuh) {
        location.hash = info.penuh;
    }

    tutupSidebar();
}

function pasangLinkAjax() {
    $("#konten .link-ajax, #header .link-ajax").off("click.ajax").on("click.ajax", function (e) {
        e.preventDefault();
        var tujuan = $(this).data("halaman") || $(this).attr("href");
        bukaHalaman(tujuan);
    });
}

function bukaSidebar() {
    document.getElementById("sidebar").className = "terbuka";
    document.getElementById("overlay").className = "tampil";
}

function tutupSidebar() {
    document.getElementById("sidebar").className = "";
    document.getElementById("overlay").className = "";
}

$(document).ready(function () {
    $.ajaxSetup({ headers: { "X-CSRF-Token": window.PEMBIMBING_LOGIN.csrf } });

    $(".menu-link").on("click", function (e) {
        e.preventDefault();
        bukaHalaman($(this).data("halaman"));
    });

    $("#header .link-ajax").on("click", function (e) {
        e.preventDefault();
        bukaHalaman($(this).data("halaman"));
    });

    window.onhashchange = function () {
        var info = parseHash(location.hash);
        if (info.penuh !== hashAktif) bukaHalaman(info.penuh);
    };

    document.getElementById("btnMenu").onclick = bukaSidebar;
    document.getElementById("overlay").onclick = tutupSidebar;

    muatData(function () {
        bukaHalaman(location.hash || "dashboard");
    });
});
