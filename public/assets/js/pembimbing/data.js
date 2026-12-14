/* =========================================================
   data.js - Modul Pembimbing Magang
   Lapisan data & fungsi bantu bersama di sisi browser.
   ========================================================= */

var URL_DATA = "../api/pembimbing/data.php";

var DATA = {
    profil: null,
    ringkasan: {},
    periode: [],
    menunggu_list: [],
    terbaru: [],
    mahasiswa: [],
    notifikasi: [],
    unread_notif: 0
};

var NAMA_BULAN = ["Jan", "Feb", "Mar", "Apr", "Mei", "Jun", "Jul", "Agu", "Sep", "Okt", "Nov", "Des"];
var NAMA_HARI = ["Minggu", "Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu"];
var NAMA_BULAN_PANJANG = ["Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli",
    "Agustus", "September", "Oktober", "November", "Desember"];

function muatData(selesai) {
    return $.getJSON(URL_DATA).done(function (hasil) {
        DATA = hasil;
        perbaruiBadgeNavigasi();
        if (typeof selesai === "function") selesai();
    }).fail(function (xhr) {
        if (xhr.status === 401) {
            location.href = "../login.php";
            return;
        }
        $("#konten").html(
            '<div class="kartu pesan-error"><h2><i class="fa-solid fa-triangle-exclamation"></i> Data gagal dimuat</h2>' +
            '<p>' + amankan(pesanGagal(xhr)) + "</p></div>"
        );
    });
}

function perbaruiBadgeNavigasi() {
    var jmlMenunggu = DATA.ringkasan ? (DATA.ringkasan.menunggu || 0) : 0;
    var jmlNotif = DATA.unread_notif || 0;

    var elMenunggu = document.getElementById("badgeMenungguSidebar");
    if (elMenunggu) {
        elMenunggu.textContent = jmlMenunggu;
        elMenunggu.style.display = jmlMenunggu > 0 ? "inline-block" : "none";
    }

    var elNotif = document.getElementById("badgeNotifSidebar");
    if (elNotif) {
        elNotif.textContent = jmlNotif;
        elNotif.style.display = jmlNotif > 0 ? "inline-block" : "none";
    }

    var elTitik = document.getElementById("titikNotifHeader");
    if (elTitik) {
        elTitik.textContent = jmlNotif > 99 ? "99+" : jmlNotif;
        elTitik.style.display = jmlNotif > 0 ? "inline-block" : "none";
    }

    if (DATA.profil) {
        var hn = document.getElementById("headerNamaPembimbing");
        var he = document.getElementById("headerEmailPembimbing");
        if (hn) hn.textContent = DATA.profil.nama;
        if (he) he.textContent = DATA.profil.email;
    }
}

function cariMagangById(id) {
    var daftar = DATA.mahasiswa || [];
    for (var i = 0; i < daftar.length; i++) {
        if (Number(daftar[i].magang_id) === Number(id)) return daftar[i];
    }
    return null;
}

function cariLaporanById(id) {
    var daftar = DATA.mahasiswa || [];
    for (var i = 0; i < daftar.length; i++) {
        var m = daftar[i];
        for (var g = 0; g < m.minggu.length; g++) {
            var laps = m.minggu[g].laporan;
            for (var k = 0; k < laps.length; k++) {
                if (Number(laps[k].id) === Number(id)) {
                    return { mahasiswa: m, minggu: m.minggu[g], laporan: laps[k] };
                }
            }
        }
    }
    return null;
}

function pesanGagal(xhr) {
    if (xhr && xhr.responseJSON && xhr.responseJSON.pesan) return xhr.responseJSON.pesan;
    if (xhr && xhr.status === 0) return "Gagal terhubung ke server. Pastikan Apache dan MySQL berjalan.";
    return "Terjadi kesalahan di server (kode " + (xhr ? xhr.status : "?") + ").";
}

function cekSesi(xhr) {
    if (xhr && xhr.status === 401) {
        location.href = "../login.php";
        return true;
    }
    return false;
}

function amankan(teks) {
    return String(teks === undefined || teks === null ? "" : teks)
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;")
        .replace(/'/g, "&#39;");
}

function formatTanggal(teks) {
    if (!teks) return "-";
    var bagian = teks.substring(0, 10).split("-");
    return parseInt(bagian[2], 10) + " " + NAMA_BULAN[parseInt(bagian[1], 10) - 1] + " " + bagian[0];
}

function formatWaktu(teks) {
    if (!teks) return "-";
    return formatTanggal(teks) + (teks.length >= 16 ? ", " + teks.substring(11, 16) : "");
}

function formatUkuranFile(bytes) {
    if (!bytes) return "0 B";
    if (bytes < 1024) return bytes + " B";
    if (bytes < 1048576) return (bytes / 1024).toFixed(1) + " KB";
    return (bytes / 1048576).toFixed(2) + " MB";
}

function inisialNama(nama) {
    var kata = String(nama || "?").replace(/^(Dr|Prof|Ir)\.\s*/i, "").split(/[\s,]+/);
    var hasil = kata[0].charAt(0);
    if (kata.length > 1 && /^[A-Za-z]/.test(kata[1])) hasil += kata[1].charAt(0);
    return hasil.toUpperCase();
}

function labelStatusLaporan(status) {
    var peta = {
        menunggu: "Menunggu",
        disetujui: "Disetujui",
        ditolak: "Ditolak",
        divalidasi: "Divalidasi"
    };
    return peta[status] || status;
}

function badgeLaporan(status) {
    return '<span class="badge lap-' + amankan(status) + '">' + amankan(labelStatusLaporan(status)) + "</span>";
}

function badgeRole(role) {
    var label = { mahasiswa: "Mahasiswa", pembimbing: "Pembimbing Magang", dosen: "Dosen", admin: "Admin" };
    return '<span class="badge role-' + amankan(role) + '">' + amankan(label[role] || role) + "</span>";
}

function badgeStatus(teks, jenis) {
    return '<span class="badge status-' + jenis + '">' + amankan(teks) + "</span>";
}

var timerToast = null;
function tampilkanToast(pesan, jenis) {
    var toast = document.getElementById("toast");
    toast.className = "tampil " + (jenis || "sukses");
    toast.innerHTML = pesan;
    clearTimeout(timerToast);
    timerToast = setTimeout(function () {
        toast.className = "";
    }, 3500);
}

/* ---------- Fungsi bantu validasi form ---------- */
function tandaiSalah(namaField, pesan) {
    var grup = document.getElementById("grup-" + namaField);
    if (!grup) return;
    grup.className = grup.className.replace(" salah", "") + " salah";
    var ps = grup.querySelector(".pesan-salah");
    if (ps) ps.innerHTML = '<i class="fa-solid fa-circle-exclamation"></i> ' + amankan(pesan);
}

function hapusSalah(namaField) {
    var grup = document.getElementById("grup-" + namaField);
    if (!grup) return;
    grup.className = grup.className.replace(" salah", "");
    var ps = grup.querySelector(".pesan-salah");
    if (ps) ps.innerHTML = "";
}

function pasangPenghapusSalah(daftarField) {
    for (var i = 0; i < daftarField.length; i++) {
        (function (nama) {
            var el = document.getElementById(nama);
            if (!el) return;
            el.oninput = function () { hapusSalah(nama); };
            el.onchange = function () { hapusSalah(nama); };
        })(daftarField[i]);
    }
}

function tampilkanRingkasanSalah(idKotak, jumlah) {
    var kotak = document.getElementById(idKotak);
    if (!kotak) return;
    if (jumlah > 0) {
        kotak.innerHTML = '<i class="fa-solid fa-triangle-exclamation"></i> Ada <b>' + jumlah +
            "</b> isian yang belum benar. Periksa kolom yang ditandai merah.";
        kotak.style.display = "block";
    } else {
        kotak.style.display = "none";
    }
}

function tampilkanErrorServer(xhr, daftarField, idRingkasan, selForm) {
    if (cekSesi(xhr)) return;
    var errors = xhr.responseJSON && xhr.responseJSON.errors;
    if (xhr.status === 422 && errors) {
        var jumlah = 0;
        for (var i = 0; i < daftarField.length; i++) {
            if (errors[daftarField[i]]) {
                tandaiSalah(daftarField[i], errors[daftarField[i]]);
                jumlah++;
            }
        }
        tampilkanRingkasanSalah(idRingkasan, jumlah);
        var pertama = document.querySelector((selForm || ".kartu-form") + " .salah input, " + (selForm || ".kartu-form") + " .salah select, " + (selForm || ".kartu-form") + " .salah textarea");
        if (pertama) pertama.focus();
        tampilkanToast('<i class="fa-solid fa-circle-exclamation"></i> ' + amankan(pesanGagal(xhr)), "gagal");
        return;
    }
    tampilkanToast('<i class="fa-solid fa-plug-circle-xmark"></i> ' + amankan(pesanGagal(xhr)), "gagal");
}
