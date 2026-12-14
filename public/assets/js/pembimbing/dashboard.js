/* =========================================================
   dashboard.js - Isi halaman Dashboard Pembimbing Magang
   ========================================================= */

function initDashboard() {
    var r = DATA.ringkasan || {};

    tampilkanTanggalSapaan();

    animasiAngka("jmlMahasiswa", r.mahasiswa || 0);
    animasiAngka("jmlLaporanMasuk", r.laporan_masuk || 0);
    animasiAngka("jmlMenunggu", r.menunggu || 0);
    animasiAngka("jmlBelumDinilai", r.belum_dinilai || 0);

    tampilkanKomposisiLaporan();
    tampilkanPeriodeAktif();
    tampilkanTabelMenunggu();
    tampilkanTabelTerbaru();

    $("#konten .tab").on("click", function () {
        $("#konten .tab").removeClass("aktif");
        $("#konten .tab-panel").removeClass("aktif");
        $(this).addClass("aktif");
        document.getElementById($(this).data("panel")).className = "tab-panel aktif";
    });
}

function tampilkanTanggalSapaan() {
    var d = new Date();
    document.getElementById("tanggalHariIni").innerHTML =
        NAMA_HARI[d.getDay()] + ", " + d.getDate() + " " + NAMA_BULAN_PANJANG[d.getMonth()] + " " + d.getFullYear();

    var jam = d.getHours();
    var waktu = jam < 11 ? "pagi" : (jam < 15 ? "siang" : (jam < 18 ? "sore" : "malam"));
    var namaDepan = ((DATA.profil && DATA.profil.nama) || window.PEMBIMBING_LOGIN.nama || "Pembimbing").split(" ")[0];
    document.getElementById("sapaan").innerHTML = "Selamat " + waktu + ", " + amankan(namaDepan) + "!";
}

function tampilkanKomposisiLaporan() {
    var r = DATA.ringkasan || {};
    var total = r.laporan_masuk || 0;
    var daftar = [
        ["menunggu", "Menunggu", r.menunggu || 0],
        ["disetujui", "Disetujui", r.disetujui || 0],
        ["divalidasi", "Divalidasi", r.divalidasi || 0],
        ["ditolak", "Ditolak", r.ditolak || 0]
    ];

    var bar = "";
    var legenda = "";
    for (var i = 0; i < daftar.length; i++) {
        var kode = daftar[i][0];
        var label = daftar[i][1];
        var jml = daftar[i][2];
        var persen = total ? (jml / total * 100) : 0;

        bar += '<span class="warna-' + kode + '" style="width:0%" data-lebar="' + persen.toFixed(1) +
            '%" title="' + label + ": " + jml + ' laporan"></span>';
        legenda += '<li class="warna-' + kode + '"><i class="fa-solid fa-square"></i>' +
            label + " " + jml + "</li>";
    }

    document.getElementById("barStatusLaporan").innerHTML = bar;
    document.getElementById("legendaStatusLaporan").innerHTML = legenda;
    document.getElementById("totalLaporanKomposisi").innerHTML = total + " laporan";

    setTimeout(function () {
        $("#barStatusLaporan span").each(function () {
            this.style.width = $(this).data("lebar");
        });
    }, 100);
}

function tampilkanPeriodeAktif() {
    var periode = DATA.periode || [];
    var hariIni = new Date();
    hariIni.setHours(0, 0, 0, 0);

    var aktif = [];
    for (var i = 0; i < periode.length; i++) {
        if (periode[i].status === "aktif") aktif.push(periode[i]);
    }

    var html = "";
    for (var k = 0; k < aktif.length; k++) {
        var p = aktif[k];
        var mulai = new Date(p.tanggal_mulai + "T00:00:00");
        var selesai = new Date(p.tanggal_selesai + "T00:00:00");
        var totalHari = Math.max(1, Math.round((selesai - mulai) / 86400000));
        var sudahHari = Math.round((hariIni - mulai) / 86400000);
        var sisaHari = Math.round((selesai - hariIni) / 86400000);

        var persen = Math.round(sudahHari / totalHari * 100);
        if (persen < 0) persen = 0;
        if (persen > 100) persen = 100;

        var keterangan;
        if (sudahHari < 0) {
            keterangan = "Belum dimulai &middot; mulai " + (-sudahHari) + " hari lagi";
        } else if (sisaHari < 0) {
            keterangan = "Rentang periode sudah lewat";
        } else {
            keterangan = persen + "% berjalan &middot; sisa " + sisaHari + " hari";
        }

        html += '<div class="kartu kartu-periode' + (aktif.length === 1 ? " tunggal" : "") + '">' +
            '<p class="label-kecil">Periode bimbingan aktif</p>' +
            "<h3>" + amankan(p.nama_periode) + "</h3>" +
            '<p class="rentang">' + formatTanggal(p.tanggal_mulai) + " &ndash; " + formatTanggal(p.tanggal_selesai) +
            " &middot; " + p.peserta + " mahasiswa bimbingan</p>" +
            '<div class="bar-progres"><span style="width:0%" data-lebar="' + persen + '%"></span></div>' +
            '<p class="keterangan">' + keterangan + "</p>" +
            "</div>";
    }

    if (html === "") {
        html = '<div class="kartu kartu-periode tunggal"><p class="label-kecil">Belum ada periode bimbingan aktif.</p></div>';
    }
    document.getElementById("periodeAktif").innerHTML = html;

    setTimeout(function () {
        $("#periodeAktif .bar-progres span").each(function () {
            this.style.width = $(this).data("lebar");
        });
    }, 100);
}

function tampilkanTabelMenunggu() {
    var daftar = DATA.menunggu_list || [];
    var baris = "";
    for (var i = 0; i < daftar.length && i < 8; i++) {
        var r = daftar[i];
        baris += "<tr>" +
            '<td><span class="nama-utama">' + amankan(r.nama) + '</span>' +
            '<span class="sub">' + amankan(r.nim) + " &middot; " + amankan(r.perusahaan) + "</span></td>" +
            '<td><span class="nama-utama">' + amankan(r.judul) + '</span>' +
            '<span class="sub">Minggu ke-' + r.minggu_ke + "</span></td>" +
            "<td>" + formatTanggal(r.tanggal) + "</td>" +
            '<td><a href="#detail-laporan/' + r.id + '" class="btn btn-kecil link-ajax" data-halaman="detail-laporan/' + r.id + '">' +
            '<i class="fa-solid fa-check-to-slot"></i> Tinjau</a></td>' +
            "</tr>";
    }
    document.getElementById("tabelMenunggu").innerHTML = baris ||
        '<tr><td colspan="4" class="kosong"><i class="fa-solid fa-circle-check"></i> Semua laporan yang masuk sudah ditinjau.</td></tr>';
    document.getElementById("jmlMenungguTab").innerHTML = daftar.length;
}

function tampilkanTabelTerbaru() {
    var daftar = DATA.terbaru || [];
    var baris = "";
    for (var i = 0; i < daftar.length && i < 8; i++) {
        var r = daftar[i];
        baris += "<tr>" +
            '<td><span class="nama-utama">' + amankan(r.nama) + '</span>' +
            '<span class="sub">' + amankan(r.nim) + "</span></td>" +
            '<td><span class="nama-utama">' + amankan(r.judul) + '</span>' +
            '<span class="sub">Minggu ke-' + r.minggu_ke + "</span></td>" +
            "<td>" + formatTanggal(r.tanggal) + "</td>" +
            "<td>" + badgeLaporan(r.status) + "</td>" +
            '<td><a href="#detail-laporan/' + r.id + '" class="btn btn-sekunder btn-kecil link-ajax" data-halaman="detail-laporan/' + r.id + '">' +
            '<i class="fa-regular fa-eye"></i> Lihat</a></td>' +
            "</tr>";
    }
    document.getElementById("tabelTerbaru").innerHTML = baris ||
        '<tr><td colspan="5" class="kosong">Belum ada laporan harian dari mahasiswa bimbingan.</td></tr>';
}

function animasiAngka(idElemen, nilaiAkhir) {
    var el = document.getElementById(idElemen);
    if (!el) return;
    if (nilaiAkhir <= 0) {
        el.innerHTML = "0";
        return;
    }
    var langkah = Math.max(1, Math.ceil(nilaiAkhir / 15));
    var sekarang = 0;
    function jalan() {
        el.innerHTML = sekarang;
        if (sekarang < nilaiAkhir) {
            sekarang = Math.min(nilaiAkhir, sekarang + langkah);
            setTimeout(jalan, 35);
        }
    }
    jalan();
}
