/* =========================================================
   main.js - Modul Dosen
   Navbar, navigasi Ajax (berdasarkan #hash), dan fungsi bantu.
   ========================================================= */

var HALAMAN = {
    beranda:   { judul: "Beranda",          init: initBeranda },
    mahasiswa: { judul: "Daftar Mahasiswa", init: initMahasiswa },
    nilai:     { judul: "Input Nilai",      init: initNilai }
};

var DATA = null;      // hasil api/dosen/data.php
var permintaan = 0;   // nomor permintaan terakhir, agar balasan yang terlambat diabaikan

var NAMA_BULAN = ["Jan", "Feb", "Mar", "Apr", "Mei", "Jun", "Jul", "Agu", "Sep", "Okt", "Nov", "Des"];

function amankan(teks) {
    return String(teks === undefined || teks === null ? "" : teks)
        .replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;").replace(/'/g, "&#39;");
}

function formatTanggal(teks) {
    if (!teks) return "-";
    var b = teks.substring(0, 10).split("-");
    return parseInt(b[2], 10) + " " + NAMA_BULAN[parseInt(b[1], 10) - 1] + " " + b[0];
}

function rentangTanggal(dari, sampai) {
    return dari === sampai ? formatTanggal(dari) : formatTanggal(dari) + " - " + formatTanggal(sampai);
}

function badgeLaporan(status) {
    var label = status.charAt(0).toUpperCase() + status.slice(1);
    return '<span class="badge lap-' + status + '">' + label + '</span>';
}

function isiLaporan(l) {
    return '<li><div class="laporan-kepala"><strong>' + amankan(l.judul) + '</strong>' + badgeLaporan(l.status) + '</div>' +
        '<span class="sub">' + formatTanggal(l.tanggal) + '</span>' +
        '<p>' + amankan(l.deskripsi) + '</p>' +
        (l.kendala ? '<p class="kendala"><b>Kendala:</b> ' + amankan(l.kendala) + '</p>' : '') + '</li>';
}

var timerToast = null;
function tampilkanToast(pesan, jenis) {
    $("#toast").attr("class", "tampil " + (jenis || "sukses")).text(pesan);
    clearTimeout(timerToast);
    timerToast = setTimeout(function () { $("#toast").attr("class", ""); }, 3500);
}

function pesanGagal(xhr) {
    if (xhr.responseJSON && xhr.responseJSON.pesan) return xhr.responseJSON.pesan;
    if (xhr.status === 0) return "Gagal terhubung ke server.";
    return "Terjadi kesalahan di server (kode " + xhr.status + ").";
}

// sesi habis: kembali ke halaman login
function cekSesi(xhr) {
    if (xhr.status === 401) {
        location.href = "../login.php";
        return true;
    }
    return false;
}

function muatData() {
    return $.getJSON("../api/dosen/data.php").done(function (hasil) { DATA = hasil; });
}

/* Validasi satu minggu, dipakai Beranda dan Daftar Mahasiswa */
function validasiMinggu(tombol, sesudah) {
    var $t = $(tombol);
    var tanya = "Validasi laporan minggu ke-" + $t.data("minggu") + " milik " + $t.data("nama") +
        "? Tindakan ini tidak bisa dibatalkan.";
    if (!window.confirm(tanya)) return;

    $t.prop("disabled", true);
    $.post("../api/dosen/validasi.php", { magang_id: $t.data("magang"), minggu_ke: $t.data("minggu") })
        .done(function (hasil) { tampilkanToast(hasil.pesan); })
        .fail(function (xhr) {
            if (!cekSesi(xhr)) tampilkanToast(pesanGagal(xhr), "gagal");
        })
        .always(function () {
            muatData().done(sesudah).fail(function (xhr) {
                if (!cekSesi(xhr)) tampilkanToast(pesanGagal(xhr), "gagal");
            });
        });
}

function tutupMenu() {
    $("#menuDosen").removeClass("terbuka");
    $("#btnHamburger").attr({ "aria-expanded": "false", "aria-label": "Buka menu" })
        .find("i").attr("class", "fa-solid fa-bars");
}

function bukaHalaman() {
    var nama = location.hash.replace("#", "");
    if (!HALAMAN.hasOwnProperty(nama)) nama = "beranda";
    var nomor = ++permintaan;

    $(".navbar-menu a").removeClass("aktif").removeAttr("aria-current");
    $('.navbar-menu a[data-halaman="' + nama + '"]').addClass("aktif").attr("aria-current", "page");
    document.title = HALAMAN[nama].judul + " | SiMagang Dosen";
    tutupMenu();
    $("#konten").html('<p class="memuat"><i class="fa-solid fa-spinner fa-spin"></i> Memuat halaman...</p>');

    // potongan halaman dan data diambil bersamaan, ditampilkan setelah keduanya siap
    $.when($.get("pages/" + nama + ".php"), muatData())
        .done(function (halaman) {
            if (nomor !== permintaan) return;
            $("#konten").html(halaman[0]);
            HALAMAN[nama].init();
            window.scrollTo(0, 0);
        })
        .fail(function (xhr) {
            if (nomor !== permintaan || cekSesi(xhr)) return;
            $("#konten").html('<div class="kartu pesan-error"><h2>Halaman gagal dimuat</h2><p>' +
                amankan(pesanGagal(xhr)) + '</p></div>');
        });
}

$(function () {
    $.ajaxSetup({ headers: { "X-CSRF-Token": window.DOSEN_LOGIN.csrf } });

    $("#btnHamburger").on("click", function () {
        var buka = !$("#menuDosen").hasClass("terbuka");
        if (!buka) return tutupMenu();
        $("#menuDosen").addClass("terbuka");
        $(this).attr({ "aria-expanded": "true", "aria-label": "Tutup menu" }).find("i").attr("class", "fa-solid fa-xmark");
    });
    $(".navbar-menu a").on("click", tutupMenu);
    $(document).on("keydown", function (e) { if (e.key === "Escape") tutupMenu(); });
    $(document).on("click", function (e) { if (!$(e.target).closest(".navbar").length) tutupMenu(); });

    $(window).on("hashchange", bukaHalaman);
    bukaHalaman();
});
