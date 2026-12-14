/* =========================================================
   notifikasi.js - Daftar Notifikasi Pembimbing Magang (F-03)
   ========================================================= */

function initNotifikasi() {
    document.getElementById("btnBacaSemuaNotif").onclick = function () {
        if (!DATA.unread_notif) {
            tampilkanToast("Semua notifikasi sudah dibaca.", "info");
            return;
        }
        $.post("../api/pembimbing/notifikasi-baca.php", {})
            .done(function (hasil) {
                tampilkanToast('<i class="fa-solid fa-circle-check"></i> ' + amankan(hasil.pesan), "sukses");
                muatData(function () {
                    if ($("#daftarNotifikasi").length) renderNotifikasi();
                });
            })
            .fail(function (xhr) {
                if (!cekSesi(xhr)) tampilkanToast(pesanGagal(xhr), "gagal");
            });
    };

    renderNotifikasi();
}

function ikonNotif(tipe) {
    if (tipe.indexOf("nilai") !== -1) return ["fa-star", "ungu"];
    if (tipe.indexOf("ditolak") !== -1) return ["fa-circle-xmark", "kuning"];
    if (tipe.indexOf("disetujui") !== -1 || tipe.indexOf("divalidasi") !== -1) return ["fa-circle-check", "hijau"];
    return ["fa-bell", "biru"];
}

function renderNotifikasi() {
    var daftar = DATA.notifikasi || [];
    var unread = DATA.unread_notif || 0;

    document.getElementById("infoNotif").textContent = unread
        ? unread + " notifikasi belum dibaca dari total " + daftar.length + " notifikasi."
        : "Tidak ada notifikasi baru (" + daftar.length + " total notifikasi).";

    var html = "";
    for (var i = 0; i < daftar.length; i++) {
        var n = daftar[i];
        var ikon = ikonNotif(n.tipe || "");
        html += '<li class="' + (n.is_read ? "" : "belum-dibaca") + '" onclick="bukaNotif(' + n.id + ')">' +
            '<span class="ikon ' + ikon[1] + '"><i class="fa-solid ' + ikon[0] + '"></i></span>' +
            '<div class="notif-isi">' +
            '<div class="notif-kepala"><strong>' + amankan(n.judul) + "</strong>" +
            '<span class="sub">' + formatWaktu(n.created_at) + "</span></div>" +
            "<p>" + amankan(n.pesan) + "</p>" +
            "</div></li>";
    }

    document.getElementById("daftarNotifikasi").innerHTML = html ||
        '<li class="kosong" style="cursor:default"><i class="fa-regular fa-bell-slash"></i> Belum ada notifikasi.</li>';
}

function bukaNotif(id) {
    var daftar = DATA.notifikasi || [];
    var target = null;
    for (var i = 0; i < daftar.length; i++) {
        if (daftar[i].id === id) {
            target = daftar[i];
            break;
        }
    }
    if (!target) return;

    function navigasi() {
        if (target.tautan && target.tautan.charAt(0) === "#") {
            bukaHalaman(target.tautan);
        }
    }

    if (target.is_read) {
        navigasi();
        return;
    }

    $.post("../api/pembimbing/notifikasi-baca.php", { id: id })
        .done(function () {
            muatData(function () {
                if ($("#daftarNotifikasi").length) renderNotifikasi();
                navigasi();
            });
        });
}
