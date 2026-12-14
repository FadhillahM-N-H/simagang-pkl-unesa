/* =========================================================
   nilai.js - Data Nilai Mahasiswa & Form Input Nilai Pembimbing
   SRS Bab 6.2.12 & 6.2.13 + F-15
   ========================================================= */

var FIELD_NILAI = ["magang_id", "nilai_disiplin", "nilai_kerja_sama", "nilai_kemampuan_teknis", "nilai_inisiatif", "catatan"];

function initDataNilai() {
    document.getElementById("cariNilaiMhs").oninput = renderTabelNilai;
    document.getElementById("filterStatusNilai").onchange = renderTabelNilai;
    renderTabelNilai();
}

function renderTabelNilai() {
    var kata = $.trim(document.getElementById("cariNilaiMhs").value).toLowerCase();
    var filter = document.getElementById("filterStatusNilai").value;
    var daftar = DATA.mahasiswa || [];
    var baris = "";

    for (var i = 0; i < daftar.length; i++) {
        var m = daftar[i];
        var cocok = m.nama.toLowerCase().indexOf(kata) !== -1 || m.nim.toLowerCase().indexOf(kata) !== -1;
        if (!cocok) continue;
        if (filter === "belum" && m.nilai !== null) continue;
        if (filter === "sudah" && m.nilai === null) continue;

        var n = m.nilai;
        baris += "<tr>" +
            "<td>" + amankan(m.nim) + "</td>" +
            '<td><span class="nama-utama">' + amankan(m.nama) + "</span>" +
            '<span class="sub">' + amankan(m.perusahaan) + "</span></td>" +
            "<td>" + amankan(m.periode) + "</td>" +
            "<td>" + (n ? n.disiplin.toFixed(2) : "-") + "</td>" +
            "<td>" + (n ? n.kerja_sama.toFixed(2) : "-") + "</td>" +
            "<td>" + (n ? n.kemampuan_teknis.toFixed(2) : "-") + "</td>" +
            "<td>" + (n ? n.inisiatif.toFixed(2) : "-") + "</td>" +
            "<td><strong>" + (n ? n.akhir.toFixed(2) : "-") + "</strong></td>" +
            "<td>" + (n ? badgeStatus("Sudah Dinilai", "aktif") : badgeStatus("Belum Dinilai", "netral")) + "</td>" +
            '<td><a href="#input-nilai/' + m.magang_id + '" class="btn ' + (n ? "btn-sekunder " : "") + 'btn-kecil link-ajax" data-halaman="input-nilai/' + m.magang_id + '">' +
            '<i class="fa-solid fa-pen-to-square"></i> ' + (n ? "Edit Nilai" : "Input Nilai") + "</a></td>" +
            "</tr>";
    }

    document.getElementById("tabelNilaiMhs").innerHTML = baris ||
        '<tr><td colspan="10" class="kosong">Tidak ada data mahasiswa bimbingan yang cocok.</td></tr>';
    pasangLinkAjax();
}

/* =========================================================
   Halaman Input Nilai Pembimbing
   ========================================================= */

function cekAngkaNilai(v, label) {
    if (v === "") return label + " wajib diisi.";
    var num = parseFloat(v.replace(",", "."));
    if (!/^\d{1,3}([.,]\d{1,2})?$/.test(v) || isNaN(num) || num > 100) {
        return label + " harus angka 0 sampai 100, maksimal 2 desimal.";
    }
    return "";
}

function hitungNilaiAkhirPembimbing() {
    var d  = $.trim(document.getElementById("nilai_disiplin").value);
    var ks = $.trim(document.getElementById("nilai_kerja_sama").value);
    var kt = $.trim(document.getElementById("nilai_kemampuan_teknis").value);
    var inis = $.trim(document.getElementById("nilai_inisiatif").value);

    if (cekAngkaNilai(d, "") || cekAngkaNilai(ks, "") || cekAngkaNilai(kt, "") || cekAngkaNilai(inis, "")) {
        document.getElementById("outputNilaiAkhir").textContent = "-";
        return;
    }

    var total = Math.round(parseFloat(d.replace(",", ".")) * 100)
              + Math.round(parseFloat(ks.replace(",", ".")) * 100)
              + Math.round(parseFloat(kt.replace(",", ".")) * 100)
              + Math.round(parseFloat(inis.replace(",", ".")) * 100);
    document.getElementById("outputNilaiAkhir").textContent = (Math.round(total / 4) / 100).toFixed(2);
}

function initInputNilai(param) {
    var daftar = DATA.mahasiswa || [];
    var sel = document.getElementById("magang_id");
    var htmlOpsi = '<option value="">-- Pilih mahasiswa bimbingan --</option>';
    for (var i = 0; i < daftar.length; i++) {
        var m = daftar[i];
        htmlOpsi += '<option value="' + m.magang_id + '">' + amankan(m.nama) + " (" + amankan(m.nim) + ")</option>";
    }
    sel.innerHTML = htmlOpsi;

    if (param && cariMagangById(param)) {
        sel.value = param;
    } else if (daftar.length === 1) {
        sel.value = daftar[0].magang_id;
    }

    pasangPenghapusSalah(FIELD_NILAI);
    isiFormNilai();

    sel.onchange = function () {
        hapusSalah("magang_id");
        isiFormNilai();
    };

    $("#nilai_disiplin, #nilai_kerja_sama, #nilai_kemampuan_teknis, #nilai_inisiatif").on("input", function () {
        hitungNilaiAkhirPembimbing();
    });

    $("#catatan").on("input", perbaruiHitungCatatan);

    document.getElementById("btnResetNilai").onclick = function () {
        isiFormNilai();
    };

    document.getElementById("formNilaiPembimbing").onsubmit = function (e) {
        e.preventDefault();
        if (validasiFormNilai()) {
            kirimNilaiPembimbing();
        }
    };
}

function perbaruiHitungCatatan() {
    var teks = document.getElementById("catatan").value;
    document.getElementById("hitungKarakterCatatan").textContent = teks.length + " / 500 karakter";
}

function isiFormNilai() {
    var id = document.getElementById("magang_id").value;
    var m = id ? cariMagangById(id) : null;
    var n = m ? m.nilai : null;

    document.getElementById("nilai_disiplin").value = n ? n.disiplin : "";
    document.getElementById("nilai_kerja_sama").value = n ? n.kerja_sama : "";
    document.getElementById("nilai_kemampuan_teknis").value = n ? n.kemampuan_teknis : "";
    document.getElementById("nilai_inisiatif").value = n ? n.inisiatif : "";
    document.getElementById("catatan").value = n ? n.catatan : "";

    for (var i = 0; i < FIELD_NILAI.length; i++) hapusSalah(FIELD_NILAI[i]);
    tampilkanRingkasanSalah("ringkasanSalahNilai", 0);
    perbaruiHitungCatatan();
    hitungNilaiAkhirPembimbing();
    tampilkanInfoNilaiMhs(m);
}

function tampilkanInfoNilaiMhs(m) {
    var wadah = document.getElementById("infoNilaiMhs");
    if (!m) {
        wadah.innerHTML = '<div class="detail-kosong"><img src="../assets/img/ilustrasi-dashboard.svg" alt="">' +
            "<p>Pilih mahasiswa untuk melihat profil &amp; progres laporannya.</p></div>";
        return;
    }

    var j = m.jumlah;
    wadah.innerHTML =
        '<div class="detail-banner"></div>' +
        '<div class="detail-isi">' +
        '<span class="avatar-besar ikon biru">' + inisialNama(m.nama) + "</span>" +
        '<div class="detail-kepala">' +
        '<div class="detail-nama"><h2>' + amankan(m.nama) + '</h2><span class="badge role-mahasiswa">' + amankan(m.nim) + "</span></div>" +
        "</div>" +
        '<ul class="detail-info">' +
        "<li><span>Perusahaan</span>" + amankan(m.perusahaan) + "</li>" +
        "<li><span>Divisi</span>" + amankan(m.divisi) + "</li>" +
        "<li><span>Periode</span>" + amankan(m.periode) + "</li>" +
        "<li><span>Status Magang</span>" + (m.status_magang === "berjalan" ? "Berjalan" : "Selesai") + "</li>" +
        "<li><span>Disetujui / Divalidasi</span>" + (j.disetujui + j.divalidasi) + " laporan</li>" +
        "<li><span>Menunggu / Ditolak</span>" + j.menunggu + " / " + j.ditolak + " laporan</li>" +
        "</ul>" +
        (m.nilai
            ? '<div class="kotak-magang"><b>Nilai tersimpan:</b> ' + m.nilai.akhir.toFixed(2) +
              '<span class="sub">Terakhir diperbarui ' + formatWaktu(m.nilai.updated_at) + "</span></div>"
            : '<div class="kotak-magang kosong-magang">Belum pernah dinilai oleh pembimbing.</div>') +
        "</div>";
}

function validasiFormNilai() {
    var salah = 0;
    for (var i = 0; i < FIELD_NILAI.length; i++) hapusSalah(FIELD_NILAI[i]);

    if (!document.getElementById("magang_id").value) {
        tandaiSalah("magang_id", "Pilih mahasiswa bimbingan Anda.");
        salah++;
    }

    var cek = [
        ["nilai_disiplin", "Nilai kedisiplinan"],
        ["nilai_kerja_sama", "Nilai kerja sama"],
        ["nilai_kemampuan_teknis", "Nilai kemampuan teknis"],
        ["nilai_inisiatif", "Nilai inisiatif"]
    ];
    for (var c = 0; c < cek.length; c++) {
        var msg = cekAngkaNilai($.trim(document.getElementById(cek[c][0]).value), cek[c][1]);
        if (msg) {
            tandaiSalah(cek[c][0], msg);
            salah++;
        }
    }

    var cat = $.trim(document.getElementById("catatan").value);
    if (cat.length > 500) {
        tandaiSalah("catatan", "Catatan maksimal 500 karakter.");
        salah++;
    }

    tampilkanRingkasanSalah("ringkasanSalahNilai", salah);
    if (salah > 0) {
        var pertama = document.querySelector("#formNilaiPembimbing .salah input, #formNilaiPembimbing .salah select, #formNilaiPembimbing .salah textarea");
        if (pertama) pertama.focus();
    }
    return salah === 0;
}

function kirimNilaiPembimbing() {
    var form = document.getElementById("formNilaiPembimbing");
    var btn = document.getElementById("btnSimpanNilai");
    var magangIdDipilih = document.getElementById("magang_id").value;

    btn.disabled = true;
    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Menyimpan...';

    $.post(form.action, $(form).serialize())
        .done(function (hasil) {
            tampilkanToast('<i class="fa-solid fa-circle-check"></i> ' + amankan(hasil.pesan), "sukses");
            muatData(function () {
                if ($("#formNilaiPembimbing").length) {
                    document.getElementById("magang_id").value = magangIdDipilih;
                    isiFormNilai();
                }
            });
        })
        .fail(function (xhr) {
            tampilkanErrorServer(xhr, FIELD_NILAI, "ringkasanSalahNilai", "#formNilaiPembimbing");
        })
        .always(function () {
            btn.disabled = false;
            btn.innerHTML = '<i class="fa-solid fa-floppy-disk"></i> Simpan Nilai';
        });
}
