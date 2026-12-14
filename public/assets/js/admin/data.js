/* =========================================================
   data.js
   Lapisan data di sisi browser.
   Data berasal dari database MySQL lewat API PHP (folder api/admin/).
   Salinannya disimpan di variabel DB agar halaman bisa menyaring
   dan menampilkan tanpa meminta ke server berulang kali.
   Setiap perubahan dikirim ke server (POST), lalu salinan ini
   diperbarui dengan data yang dikembalikan server.
   ========================================================= */

var URL_DATA = "../api/admin/data.php";

// salinan data di memori
var DB = { users: [], periode: [], magang: [] };

// Ambil semua data dari server dengan Ajax, lalu jalankan fungsi selesai
function muatData(selesai) {
    $.getJSON(URL_DATA).done(function (hasil) {
        DB.users   = hasil.users;
        DB.periode = hasil.periode;
        DB.magang  = hasil.magang;
        selesai();
    }).fail(function (xhr) {
        if (xhr.status === 401) {
            location.href = "../login.php";
            return;
        }
        $("#konten").html(
            '<div class="kartu pesan-error"><h2><i class="fa-solid fa-triangle-exclamation"></i> Data gagal dimuat</h2>' +
            '<p>' + amankan(pesanGagal(xhr)) + ' Pastikan MySQL sudah berjalan dan database sudah diimpor ' +
            '(lihat README).</p></div>'
        );
    });
}

function ambilData(nama) {
    return DB[nama];
}

// Ganti (atau tambahkan) satu baris di salinan lokal dengan data terbaru dari server
function gantiData(nama, baris) {
    var data = DB[nama];
    for (var i = 0; i < data.length; i++) {
        if (data[i].id === baris.id) {
            data[i] = baris;
            return;
        }
    }
    data.push(baris);
}

// Pesan kesalahan dari respons server, atau pesan umum bila server tidak terjangkau
function pesanGagal(xhr) {
    if (xhr && xhr.responseJSON && xhr.responseJSON.pesan) return xhr.responseJSON.pesan;
    if (xhr && xhr.status === 0) return "Gagal terhubung ke server. Pastikan Apache dan MySQL (Laragon) berjalan.";
    return "Terjadi kesalahan di server (kode " + (xhr ? xhr.status : "?") + ").";
}

/* ---------------- Fungsi bantu umum ---------------- */

function cariById(nama, id) {
    var data = DB[nama];
    for (var i = 0; i < data.length; i++) {
        if (data[i].id == id) return data[i];
    }
    return null;
}

// Mencegah teks input pengguna terbaca sebagai tag HTML saat ditampilkan dengan innerHTML
function amankan(teks) {
    return String(teks === undefined || teks === null ? "" : teks)
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;")
        .replace(/'/g, "&#39;");
}

var NAMA_BULAN = ["Jan", "Feb", "Mar", "Apr", "Mei", "Jun", "Jul", "Agu", "Sep", "Okt", "Nov", "Des"];

// "2026-08-31" menjadi "31 Agu 2026"
function formatTanggal(teks) {
    if (!teks) return "-";
    var bagian = teks.substring(0, 10).split("-");
    return parseInt(bagian[2], 10) + " " + NAMA_BULAN[parseInt(bagian[1], 10) - 1] + " " + bagian[0];
}

function labelRole(role) {
    var label = { mahasiswa: "Mahasiswa", pembimbing: "Pembimbing Magang", dosen: "Dosen", admin: "Admin" };
    return label[role] || role;
}

function badgeRole(role) {
    return '<span class="badge role-' + role + '">' + labelRole(role) + '</span>';
}

function badgeStatus(teks, jenis) {
    return '<span class="badge status-' + jenis + '">' + teks + '</span>';
}

// Menampilkan notifikasi singkat, hilang otomatis dengan setTimeout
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
