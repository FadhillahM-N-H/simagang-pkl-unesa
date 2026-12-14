/* =========================================================
   daftar-mahasiswa.js - Daftar Mahasiswa & Data Laporan Mingguan
   SRS Bab 6.2.8 & 6.2.9 + F-11 & F-12
   ========================================================= */

var mhsState = {
    kataKunci: "",
    status: "",
    dipilih: 0,
    minggu: "",
    statusLap: ""
};

function initDaftarMahasiswa(param) {
    if (param && Number(param) > 0) {
        mhsState.dipilih = Number(param);
    }

    document.getElementById("inputCariMhs").value = mhsState.kataKunci;
    document.getElementById("inputCariMhs").onkeyup = function () {
        mhsState.kataKunci = this.value.toLowerCase();
        tampilkanDaftarMhs();
    };

    document.getElementById("filterMingguMhs").onchange = function () {
        mhsState.minggu = this.value;
        tampilkanLaporanMhs();
    };

    document.getElementById("filterStatusLapMhs").onchange = function () {
        mhsState.statusLap = this.value;
        tampilkanLaporanMhs();
    };

    tampilkanDaftarMhs();
}

function mahasiswaCocok(m) {
    if (mhsState.status === "menunggu" && m.jumlah.menunggu === 0) return false;
    if (mhsState.status === "ditolak" && m.jumlah.ditolak === 0) return false;
    if (mhsState.status === "selesai" && (m.jumlah.menunggu > 0 || m.total_laporan === 0)) return false;

    if (mhsState.kataKunci !== "") {
        var teks = (m.nama + " " + m.nim + " " + m.perusahaan + " " + m.divisi).toLowerCase();
        if (teks.indexOf(mhsState.kataKunci) === -1) return false;
    }
    return true;
}

function tampilkanFilterStatusMhs() {
    var semua = DATA.mahasiswa || [];
    var jml = { "": semua.length, menunggu: 0, selesai: 0, ditolak: 0 };
    for (var i = 0; i < semua.length; i++) {
        if (semua[i].jumlah.menunggu > 0) jml.menunggu++;
        if (semua[i].jumlah.ditolak > 0) jml.ditolak++;
        if (semua[i].jumlah.menunggu === 0 && semua[i].total_laporan > 0) jml.selesai++;
    }

    var daftar = [
        ["", "Semua"],
        ["menunggu", "Menunggu"],
        ["selesai", "Beres"],
        ["ditolak", "Ditolak"]
    ];
    var html = "";
    for (var k = 0; k < daftar.length; k++) {
        var kode = daftar[k][0];
        html += '<button type="button" class="chip' + (mhsState.status === kode ? " aktif" : "") +
            '" onclick="filterStatusMhs(\'' + kode + '\')"><b>' + jml[kode] + "</b>" + daftar[k][1] + "</button>";
    }
    document.getElementById("filterStatusMhs").innerHTML = html;
}

function filterStatusMhs(status) {
    mhsState.status = status;
    tampilkanDaftarMhs();
}

function tampilkanDaftarMhs() {
    var semua = DATA.mahasiswa || [];
    var hasil = [];
    for (var i = 0; i < semua.length; i++) {
        if (mahasiswaCocok(semua[i])) hasil.push(semua[i]);
    }

    var masihAda = false;
    for (var k = 0; k < hasil.length; k++) {
        if (hasil[k].magang_id === mhsState.dipilih) masihAda = true;
    }
    if (!masihAda) mhsState.dipilih = hasil.length ? hasil[0].magang_id : 0;

    var warna = ["biru", "kuning", "hijau", "ungu"];
    var html = "";
    for (var j = 0; j < hasil.length; j++) {
        var m = hasil[j];
        var adaMenunggu = m.jumlah.menunggu > 0;
        html += '<li class="' + (m.magang_id === mhsState.dipilih ? "dipilih" : "") + '" onclick="pilihMhs(' + m.magang_id + ')">' +
            '<span class="inisial ikon ' + warna[j % 4] + '">' + inisialNama(m.nama) + "</span>" +
            (adaMenunggu
                ? '<span class="badge lap-menunggu" style="float:right;margin-top:6px">' + m.jumlah.menunggu + " menunggu</span>"
                : '<span class="titik ' + (m.status_magang === "berjalan" ? "aktif" : "nonaktif") + '"></span>') +
            '<div class="nama-inisial"><span class="nama-utama">' + amankan(m.nama) + "</span>" +
            '<span class="sub">' + amankan(m.nim) + " &middot; " + amankan(m.perusahaan) + "</span></div>" +
            "</li>";
    }
    if (html === "") {
        html = '<li class="kosong-daftar"><i class="fa-regular fa-face-frown"></i> Tidak ada mahasiswa bimbingan yang cocok.</li>';
    }
    document.getElementById("daftarMhs").innerHTML = html;
    document.getElementById("infoJumlahMhs").innerHTML = hasil.length + " dari " + semua.length + " mahasiswa";

    tampilkanFilterStatusMhs();
    tampilkanDetailMhs();
}

function pilihMhs(magangId) {
    mhsState.dipilih = magangId;
    mhsState.minggu = "";
    mhsState.statusLap = "";
    tampilkanDaftarMhs();

    if (window.innerWidth <= 1100) {
        document.getElementById("detailMahasiswa").scrollIntoView({ behavior: "smooth", block: "start" });
    }
}

function tampilkanDetailMhs() {
    var panel = document.getElementById("detailMahasiswa");
    var panelLap = document.getElementById("panelLaporanMhs");
    var m = cariMagangById(mhsState.dipilih);

    if (!m) {
        panel.innerHTML = '<div class="detail-kosong"><img src="../assets/img/ilustrasi-dashboard.svg" alt="">' +
            "<p>Belum ada mahasiswa bimbingan yang ditugaskan kepada Anda.</p></div>";
        panelLap.style.display = "none";
        return;
    }

    var badgeNilai = m.nilai
        ? badgeStatus("Nilai: " + m.nilai.akhir.toFixed(2), "aktif")
        : badgeStatus("Belum dinilai", "netral");

    panel.innerHTML =
        '<div class="detail-banner"></div>' +
        '<div class="detail-isi">' +
        '<span class="avatar-besar ikon biru">' + inisialNama(m.nama) + "</span>" +
        '<div class="detail-kepala">' +
        '<div class="detail-nama"><h2>' + amankan(m.nama) + "</h2>" +
        '<span class="badge role-mahasiswa">' + amankan(m.nim) + "</span> " +
        (m.status_magang === "berjalan" ? badgeStatus("Magang Berjalan", "aktif") : badgeStatus("Selesai", "netral")) +
        "</div>" +
        '<div class="detail-status"><span class="sub">Penilaian Pembimbing</span>' + badgeNilai + "</div>" +
        "</div>" +

        '<ul class="detail-info">' +
        "<li><span>Tempat Magang</span>" + amankan(m.perusahaan) + " (" + amankan(m.divisi) + ")</li>" +
        "<li><span>Periode Magang</span>" + amankan(m.periode) + "</li>" +
        "<li><span>Email</span>" + amankan(m.email) + "</li>" +
        "<li><span>No HP</span>" + amankan(m.no_hp || "-") + "</li>" +
        "<li><span>Rentang Magang</span>" + formatTanggal(m.tanggal_mulai) + " &ndash; " + formatTanggal(m.tanggal_selesai) + "</li>" +
        "<li><span>Dosen Pembimbing</span>" + amankan(m.nama_dosen) + "</li>" +
        "</ul>" +

        '<div class="detail-aksi">' +
        '<a href="#input-nilai/' + m.magang_id + '" class="btn link-ajax" data-halaman="input-nilai/' + m.magang_id + '">' +
        '<i class="fa-solid fa-star"></i> ' + (m.nilai ? "Lihat / Edit Nilai" : "Input Nilai Pembimbing") + "</a>" +
        "</div>" +
        "</div>";

    panelLap.style.display = "block";
    isiFilterMingguMhs(m);
    tampilkanLaporanMhs();
    pasangLinkAjax();
}

function isiFilterMingguMhs(m) {
    var sel = document.getElementById("filterMingguMhs");
    var html = '<option value="">Semua Minggu (' + m.minggu.length + ")</option>";
    for (var i = 0; i < m.minggu.length; i++) {
        var g = m.minggu[i];
        html += '<option value="' + g.minggu_ke + '">Minggu ke-' + g.minggu_ke + "</option>";
    }
    sel.innerHTML = html;
    sel.value = mhsState.minggu;
    document.getElementById("filterStatusLapMhs").value = mhsState.statusLap;
}

function tampilkanLaporanMhs() {
    var m = cariMagangById(mhsState.dipilih);
    if (!m) return;

    var wadah = document.getElementById("daftarMingguMhs");
    var mingguFilter = mhsState.minggu;
    var statusFilter = mhsState.statusLap;

    var daftarMinggu = m.minggu.slice().reverse();
    var html = "";

    for (var i = 0; i < daftarMinggu.length; i++) {
        var g = daftarMinggu[i];
        if (mingguFilter !== "" && String(g.minggu_ke) !== String(mingguFilter)) continue;

        var baris = "";
        for (var j = 0; j < g.laporan.length; j++) {
            var l = g.laporan[j];
            if (statusFilter !== "" && l.status !== statusFilter) continue;

            var tombolAksi = l.status === "menunggu"
                ? '<a href="#detail-laporan/' + l.id + '" class="btn btn-kecil link-ajax" data-halaman="detail-laporan/' + l.id + '"><i class="fa-solid fa-check-to-slot"></i> Approve / Tinjau</a>'
                : '<a href="#detail-laporan/' + l.id + '" class="btn btn-sekunder btn-kecil link-ajax" data-halaman="detail-laporan/' + l.id + '"><i class="fa-regular fa-eye"></i> Lihat</a>';

            var infoLampiran = l.lampiran
                ? '<span class="sub"><i class="fa-solid fa-paperclip"></i> ' + amankan(l.lampiran.nama_file) + "</span>"
                : '<span class="sub">Tanpa lampiran</span>';

            baris += "<tr>" +
                "<td>" + formatTanggal(l.tanggal) + "</td>" +
                '<td><span class="nama-utama">' + amankan(l.judul) + "</span>" + infoLampiran + "</td>" +
                "<td>" + badgeLaporan(l.status) + "</td>" +
                "<td>" + tombolAksi + "</td>" +
                "</tr>";
        }

        if (baris !== "") {
            html += '<div class="minggu-blok">' +
                '<div class="minggu-blok-kepala">' +
                "<h3>Minggu ke-" + g.minggu_ke + "</h3>" +
                '<span class="sub">' + formatTanggal(g.dari) + " &ndash; " + formatTanggal(g.sampai) + "</span>" +
                "</div>" +
                '<div class="tabel-wrap"><table class="tabel">' +
                "<thead><tr><th>Tanggal</th><th>Judul Laporan</th><th>Status</th><th>Aksi</th></tr></thead>" +
                "<tbody>" + baris + "</tbody>" +
                "</table></div></div>";
        }
    }

    wadah.innerHTML = html || '<p class="kosong">Belum ada laporan harian yang sesuai filter.</p>';
    pasangLinkAjax();
}
