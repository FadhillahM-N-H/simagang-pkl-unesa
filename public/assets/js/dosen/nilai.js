/* Input Nilai: validasi jQuery per kolom, nilai akhir otomatis, kirim dengan POST.
   Aturannya sama dengan src/Services/NilaiDosenService.php. */

var FIELD_NILAI = ["magang_id", "nilai_laporan", "nilai_keaktifan", "catatan"];

// tiap aturan mengembalikan pesan salah, atau "" bila benar
var ATURAN_NILAI = {
    magang_id: function (v) { return v ? "" : "Pilih mahasiswa."; },
    nilai_laporan: function (v) { return cekAngkaNilai(v, "Nilai laporan"); },
    nilai_keaktifan: function (v) { return cekAngkaNilai(v, "Nilai keaktifan"); },
    catatan: function (v) { return v.length > 500 ? "Catatan maksimal 500 karakter (sekarang " + v.length + ")." : ""; }
};

function cekAngkaNilai(v, label) {
    if (v === "") return label + " wajib diisi.";
    if (!/^\d{1,3}([.,]\d{1,2})?$/.test(v) || angka(v) > 100) {
        return label + " harus angka 0 sampai 100, maksimal 2 desimal.";
    }
    return "";
}

function angka(v) {
    return parseFloat(v.replace(",", "."));
}

function tandaiKolom(nama, pesan) {
    $("#grup-" + nama).toggleClass("salah", pesan !== "").find(".pesan-salah").text(pesan);
    $("#" + nama).attr("aria-invalid", pesan !== "");
}

function periksaKolom(nama) {
    var pesan = ATURAN_NILAI[nama]($.trim($("#" + nama).val()));
    tandaiKolom(nama, pesan);
    return pesan === "";
}

function hitungNilaiAkhir() {
    var l = $.trim($("#nilai_laporan").val());
    var k = $.trim($("#nilai_keaktifan").val());
    if (cekAngkaNilai(l, "") || cekAngkaNilai(k, "")) {
        $("#nilaiAkhir").text("-");
        return;
    }
    // bobot 60% dan 40%, dihitung dalam per-seratus agar pembulatannya sama dengan server
    var total = Math.round(angka(l) * 100) * 6 + Math.round(angka(k) * 100) * 4;
    $("#nilaiAkhir").text((Math.round(total / 10) / 100).toFixed(2));
}

function mahasiswaTerpilih() {
    var id = Number($("#magang_id").val());
    return $.grep(DATA.mahasiswa, function (m) { return m.magang_id === id; })[0];
}

// isi form dengan nilai tersimpan milik mahasiswa terpilih (kosong bila belum dinilai)
function isiForm() {
    var m = mahasiswaTerpilih();
    var n = m && m.nilai;
    $("#nilai_laporan").val(n ? n.laporan : "");
    $("#nilai_keaktifan").val(n ? n.keaktifan : "");
    $("#catatan").val(n ? n.catatan : "");
    $.each(FIELD_NILAI, function (i, nama) { tandaiKolom(nama, ""); });
    hitungNilaiAkhir();
    tampilkanInfo(m);
}

function tampilkanInfo(m) {
    if (!m) {
        $("#infoRingkas").html('<p class="kosong">Pilih mahasiswa untuk melihat ringkasannya.</p>');
        return;
    }
    var j = m.jumlah;
    var baris = [
        ["NIM", m.nim],
        ["Perusahaan", m.perusahaan],
        ["Divisi", m.divisi],
        ["Periode", m.periode],
        ["Laporan divalidasi", j.divalidasi],
        ["Disetujui, belum divalidasi", j.disetujui],
        ["Menunggu / ditolak / draft", j.menunggu + " / " + j.ditolak + " / " + j.draft],
        ["Nilai pembimbing magang", m.nilai_pembimbing === null ? "Belum diisi" : m.nilai_pembimbing],
        ["Nilai dosen", m.nilai ? m.nilai.akhir : "Belum diisi"]
    ];
    $("#infoRingkas").html('<h2>' + amankan(m.nama) + '</h2><dl class="ringkas">' + $.map(baris, function (b) {
        return '<div><dt>' + b[0] + '</dt><dd>' + amankan(b[1]) + '</dd></div>';
    }).join("") + '</dl>');
}

function isiPilihan() {
    var pilihan = $("#magang_id").val();
    $("#magang_id").html('<option value="">Pilih mahasiswa</option>' + $.map(DATA.mahasiswa, function (m) {
        return '<option value="' + m.magang_id + '">' + amankan(m.nama) + ' (' + amankan(m.nim) + ')</option>';
    }).join("")).val(pilihan || "");
}

function initNilai() {
    isiPilihan();
    isiForm();

    $("#magang_id").on("change", function () {
        isiForm();
        if (this.value) tandaiKolom("magang_id", "");
    });
    // periksa saat meninggalkan kolom; setelah ditandai salah, periksa ulang tiap ketikan
    $("#nilai_laporan, #nilai_keaktifan, #catatan").on("blur", function (e) {
        if (e.relatedTarget && e.relatedTarget.id === "btnReset") return;
        periksaKolom(this.id);
    }).on("input", function () {
        if ($("#grup-" + this.id).hasClass("salah")) periksaKolom(this.id);
        hitungNilaiAkhir();
    });

    $("#btnReset").on("click", isiForm);

    $("#formNilai").on("submit", function (e) {
        e.preventDefault();
        var salah = $.grep(FIELD_NILAI, function (nama) { return !periksaKolom(nama); });
        if (salah.length) {
            $("#" + salah[0]).trigger("focus");
            return;   // tidak ada request bila masih ada yang salah
        }

        var data = $(this).serialize();
        var $tombol = $("#btnSimpan, #btnReset, #magang_id").prop("disabled", true);
        $.post("../api/dosen/nilai-simpan.php", data)
            .done(function (hasil) {
                tampilkanToast(hasil.pesan);
                muatData().done(function () {
                    if (!$("#formNilai").length) return;
                    isiPilihan();
                    isiForm();
                });
            })
            .fail(function (xhr) {
                if (cekSesi(xhr)) return;
                var errors = xhr.responseJSON && xhr.responseJSON.errors;
                $.each(errors || {}, tandaiKolom);
                tampilkanToast(pesanGagal(xhr), "gagal");
            })
            .always(function () { $tombol.prop("disabled", false); });
    });
}
