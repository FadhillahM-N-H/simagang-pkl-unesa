/* =========================================================
   detail-laporan.js - Detail & Approve/Tolak Laporan Mahasiswa
   SRS Bab 6.2.10 & 6.2.11 + F-13 & F-14
   ========================================================= */

var FIELD_VERIFIKASI = ["statusVerifikasi", "komentarVerifikasi"];

function initDetailLaporan(param) {
    var laporanId = Number(param || 0);
    var ketemu = cariLaporanById(laporanId);

    document.getElementById("btnKembaliLaporan").onclick = function () {
        if (ketemu) {
            bukaHalaman("daftar-mahasiswa/" + ketemu.mahasiswa.magang_id);
        } else {
            bukaHalaman("daftar-mahasiswa");
        }
    };

    if (!ketemu) {
        document.getElementById("kontenDetailLaporan").innerHTML =
            '<div class="kartu pesan-error"><h2>Laporan tidak ditemukan</h2>' +
            "<p>Laporan yang Anda cari tidak tersedia atau bukan milik mahasiswa bimbingan Anda.</p></div>";
        return;
    }

    var m = ketemu.mahasiswa;
    var l = ketemu.laporan;

    // Navigasi cepat ke laporan menunggu berikutnya (jika ada)
    var tungguLain = null;
    var antrean = DATA.menunggu_list || [];
    for (var a = 0; a < antrean.length; a++) {
        if (Number(antrean[a].id) !== Number(l.id)) {
            tungguLain = antrean[a];
            break;
        }
    }
    document.getElementById("navAntarLaporan").innerHTML = tungguLain
        ? '<a href="#detail-laporan/' + tungguLain.id + '" class="btn btn-kuning btn-kecil link-ajax" data-halaman="detail-laporan/' + tungguLain.id + '">' +
          'Laporan Menunggu Berikutnya <i class="fa-solid fa-arrow-right"></i></a>'
        : "";

    renderDetailLaporan(m, l);
}

function renderLampiranHtml(lampiran) {
    if (!lampiran) {
        return '<p class="teks-kecil" style="margin:0">Mahasiswa tidak menyertakan lampiran pada laporan ini.</p>';
    }
    var url = "../api/pembimbing/lampiran-unduh.php?id=" + lampiran.id;
    var nama = amankan(lampiran.nama_file);
    var ext = lampiran.nama_file.split(".").pop().toLowerCase();
    var isImg = ext === "jpg" || ext === "jpeg" || ext === "png";

    var html = '<div class="lampiran-box">' +
        '<div class="lampiran-baris">' +
        '<div class="lampiran-info">' +
        '<strong><i class="fa-solid fa-file-arrow-down"></i> ' + nama + "</strong>" +
        '<span class="sub">' + amankan(lampiran.tipe_file) + " &middot; " + formatUkuranFile(lampiran.ukuran) + "</span>" +
        "</div>" +
        '<div class="lampiran-aksi">' +
        '<a href="' + url + '" target="_blank" rel="noopener" class="btn btn-sekunder btn-kecil">' +
        '<i class="fa-solid fa-up-right-from-square"></i> Buka / Unduh</a>' +
        "</div>" +
        "</div>";

    if (isImg) {
        html += '<div class="lampiran-preview"><img src="' + url + '" alt="Lampiran ' + nama + '"></div>';
    }
    html += "</div>";
    return html;
}

function renderFeedbackList(feedback) {
    if (!feedback || !feedback.length) {
        return '<p class="teks-kecil" style="margin:0 0 14px 0">Belum ada komentar pada laporan ini.</p>';
    }
    var html = '<ul class="feedback-list">';
    for (var i = 0; i < feedback.length; i++) {
        var f = feedback[i];
        html += '<li class="feedback-item">' +
            '<div class="feedback-kepala">' +
            "<strong>" + amankan(f.nama_user) + "</strong>" +
            badgeRole(f.role_user) +
            '<span class="sub">' + formatWaktu(f.created_at) + "</span>" +
            "</div>" +
            "<p>" + amankan(f.komentar) + "</p>" +
            "</li>";
    }
    html += "</ul>";
    return html;
}

function renderPanelVerifikasi(l) {
    if (l.status === "menunggu") {
        return '<section class="kartu kartu-form form-tempel">' +
            '<div class="kartu-judul">' +
            '<h2><i class="fa-solid fa-clipboard-check"></i> Form Approve Laporan</h2>' +
            "<p>Setujui atau tolak laporan ini. Alasan wajib diisi bila laporan ditolak.</p>" +
            "</div>" +
            '<div class="ringkasan-salah" id="ringkasanSalahVerifikasi"></div>' +
            '<form id="formVerifikasiLaporan" action="../api/pembimbing/laporan-verifikasi.php" method="post" novalidate>' +
            '<input type="hidden" name="laporan_id" value="' + l.id + '">' +
            '<div class="form-baris">' +
            '<div class="form-grup penuh" id="grup-statusVerifikasi">' +
            '<label for="statusVerifikasi">Keputusan Verifikasi <span class="wajib">*</span></label>' +
            '<select id="statusVerifikasi" name="status">' +
            '<option value="">-- Pilih keputusan --</option>' +
            '<option value="disetujui">Setujui (Approve)</option>' +
            '<option value="ditolak">Tolak (Minta Revisi)</option>' +
            "</select>" +
            '<span class="pesan-salah"></span>' +
            "</div>" +
            "</div>" +
            '<div class="form-baris">' +
            '<div class="form-grup penuh" id="grup-komentarVerifikasi">' +
            '<label for="komentarVerifikasi" id="labelKomentarVerif">Komentar (opsional)</label>' +
            '<textarea id="komentarVerifikasi" name="komentar" rows="4" maxlength="1000" placeholder="Tulis catatan atau alasan penolakan..."></textarea>' +
            '<span class="petunjuk" id="petunjukKomentarVerif">Komentar wajib diisi jika memilih Tolak.</span>' +
            '<span class="pesan-salah"></span>' +
            "</div>" +
            "</div>" +
            '<div class="aksi-form">' +
            '<button type="reset" class="btn btn-sekunder" id="btnResetVerif">Reset</button>' +
            '<button type="submit" class="btn" id="btnSimpanVerif"><i class="fa-solid fa-check"></i> Simpan Keputusan</button>' +
            "</div>" +
            "</form></section>";
    }

    var infoTeks = {
        disetujui: { cls: "disetujui", judul: "Laporan Sudah Disetujui", ket: "Diverifikasi pada " + formatWaktu(l.diverifikasi_at) + ". Menunggu validasi mingguan dosen." },
        ditolak:   { cls: "ditolak",   judul: "Laporan Ditolak",         ket: "Ditolak pada " + formatWaktu(l.diverifikasi_at) + ". Menunggu mahasiswa memperbaiki dan mengirim ulang." },
        divalidasi:{ cls: "divalidasi",judul: "Laporan Sudah Divalidasi",ket: "Disetujui pada " + formatWaktu(l.diverifikasi_at) + " dan divalidasi dosen pada " + formatWaktu(l.divalidasi_at) + "." }
    };
    var info = infoTeks[l.status] || { cls: "disetujui", judul: labelStatusLaporan(l.status), ket: "" };

    return '<section class="kartu form-tempel">' +
        '<div class="kartu-judul"><h2><i class="fa-solid fa-shield-check"></i> Status Verifikasi</h2></div>' +
        '<div class="status-verifikasi-box ' + info.cls + '">' +
        "<strong>" + amankan(info.judul) + "</strong>" +
        '<p style="margin:6px 0 0 0">' + amankan(info.ket) + "</p>" +
        "</div>" +
        '<p class="teks-kecil" style="margin:0">Laporan yang telah disetujui atau divalidasi terkunci dan tidak dapat diubah lagi oleh mahasiswa.</p>' +
        "</section>";
}

function renderDetailLaporan(m, l) {
    var html =
        '<div class="detail-lap-kiri">' +
        '<section class="kartu">' +
        '<div class="meta-laporan">' +
        '<div class="meta-laporan-kiri">' +
        '<strong style="font-size:16px;color:#001460">' + amankan(m.nama) + "</strong>" +
        '<span class="sub">' + amankan(m.nim) + " &middot; " + amankan(m.perusahaan) + " (" + amankan(m.divisi) + ")</span>" +
        "</div>" +
        '<div class="meta-laporan-kanan">' +
        badgeLaporan(l.status) +
        '<span class="sub" style="margin-top:4px">Minggu ke-' + l.minggu_ke + " &middot; " + formatTanggal(l.tanggal) + "</span>" +
        "</div>" +
        "</div>" +

        '<div class="blok-teks-laporan">' +
        "<h3>Judul Kegiatan</h3>" +
        '<p style="font-weight:600;color:#001460">' + amankan(l.judul) + "</p>" +
        "</div>" +

        '<div class="blok-teks-laporan">' +
        "<h3>Deskripsi Kegiatan</h3>" +
        "<p>" + amankan(l.deskripsi) + "</p>" +
        "</div>" +

        (l.kendala ? '<div class="blok-teks-laporan kotak-kendala"><h3>Kendala yang Dihadapi</h3><p>' + amankan(l.kendala) + "</p></div>" : "") +

        '<div class="blok-teks-laporan" style="margin-bottom:0">' +
        "<h3>Lampiran Pendukung</h3>" +
        renderLampiranHtml(l.lampiran) +
        "</div>" +
        "</section>" +

        '<section class="kartu kartu-form">' +
        '<div class="kartu-judul"><h2><i class="fa-regular fa-comments"></i> Komentar &amp; Feedback</h2></div>' +
        renderFeedbackList(l.feedback) +
        '<form id="formKomentarLaporan" action="../api/pembimbing/komentar-simpan.php" method="post" novalidate>' +
        '<input type="hidden" name="laporan_id" value="' + l.id + '">' +
        '<div class="form-baris"><div class="form-grup penuh" id="grup-komentarTambahan">' +
        '<label for="komentarTambahan">Tambah Komentar</label>' +
        '<textarea id="komentarTambahan" name="komentar" rows="3" maxlength="1000" placeholder="Tulis komentar tambahan untuk mahasiswa..."></textarea>' +
        '<span class="pesan-salah"></span>' +
        "</div></div>" +
        '<div class="aksi-form">' +
        '<button type="submit" class="btn btn-sekunder" id="btnKirimKomentar"><i class="fa-regular fa-paper-plane"></i> Kirim Komentar</button>' +
        "</div>" +
        "</form>" +
        "</section>" +
        "</div>" +

        '<div class="detail-lap-kanan">' +
        renderPanelVerifikasi(l) +
        "</div>" +
        '<br class="clearfloat">';

    document.getElementById("kontenDetailLaporan").innerHTML = html;
    pasangEventDetailLaporan(l.id);
}

function pasangEventDetailLaporan(laporanId) {
    var formVerif = document.getElementById("formVerifikasiLaporan");
    if (formVerif) {
        pasangPenghapusSalah(FIELD_VERIFIKASI);

        document.getElementById("statusVerifikasi").onchange = function () {
            hapusSalah("statusVerifikasi");
            hapusSalah("komentarVerifikasi");
            var label = document.getElementById("labelKomentarVerif");
            if (this.value === "ditolak") {
                label.innerHTML = 'Alasan Penolakan <span class="wajib">*</span>';
            } else {
                label.innerHTML = "Komentar (opsional)";
            }
        };

        document.getElementById("btnResetVerif").onclick = function () {
            hapusSalah("statusVerifikasi");
            hapusSalah("komentarVerifikasi");
            tampilkanRingkasanSalah("ringkasanSalahVerifikasi", 0);
            document.getElementById("labelKomentarVerif").innerHTML = "Komentar (opsional)";
        };

        formVerif.onsubmit = function (e) {
            e.preventDefault();
            hapusSalah("statusVerifikasi");
            hapusSalah("komentarVerifikasi");

            var status = document.getElementById("statusVerifikasi").value;
            var komentar = $.trim(document.getElementById("komentarVerifikasi").value);
            var salah = 0;

            if (!status) {
                tandaiSalah("statusVerifikasi", "Pilih keputusan verifikasi terlebih dahulu.");
                salah++;
            }
            if (status === "ditolak" && komentar === "") {
                tandaiSalah("komentarVerifikasi", "Alasan penolakan wajib diisi saat menolak laporan.");
                salah++;
            } else if (komentar.length > 1000) {
                tandaiSalah("komentarVerifikasi", "Komentar maksimal 1000 karakter.");
                salah++;
            }

            tampilkanRingkasanSalah("ringkasanSalahVerifikasi", salah);
            if (salah > 0) return;

            var btn = document.getElementById("btnSimpanVerif");
            btn.disabled = true;
            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Menyimpan...';

            $.post("../api/pembimbing/laporan-verifikasi.php", $(formVerif).serialize())
                .done(function (hasil) {
                    tampilkanToast('<i class="fa-solid fa-circle-check"></i> ' + amankan(hasil.pesan), "sukses");
                    muatData(function () {
                        if ($("#kontenDetailLaporan").length) initDetailLaporan(laporanId);
                    });
                })
                .fail(function (xhr) {
                    if (cekSesi(xhr)) return;
                    var errors = xhr.responseJSON && xhr.responseJSON.errors;
                    if (xhr.status === 422 && errors) {
                        if (errors.status) tandaiSalah("statusVerifikasi", errors.status);
                        if (errors.komentar) tandaiSalah("komentarVerifikasi", errors.komentar);
                        tampilkanRingkasanSalah("ringkasanSalahVerifikasi", Object.keys(errors).length);
                    }
                    tampilkanToast('<i class="fa-solid fa-circle-exclamation"></i> ' + amankan(pesanGagal(xhr)), "gagal");
                    btn.disabled = false;
                    btn.innerHTML = '<i class="fa-solid fa-check"></i> Simpan Keputusan';
                });
        };
    }

    var formKomentar = document.getElementById("formKomentarLaporan");
    if (formKomentar) {
        pasangPenghapusSalah(["komentarTambahan"]);
        formKomentar.onsubmit = function (e) {
            e.preventDefault();
            hapusSalah("komentarTambahan");
            var isi = $.trim(document.getElementById("komentarTambahan").value);
            if (isi === "") {
                tandaiSalah("komentarTambahan", "Komentar tidak boleh kosong.");
                return;
            }
            if (isi.length > 1000) {
                tandaiSalah("komentarTambahan", "Komentar maksimal 1000 karakter.");
                return;
            }

            var btn = document.getElementById("btnKirimKomentar");
            btn.disabled = true;
            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Mengirim...';

            $.post("../api/pembimbing/komentar-simpan.php", $(formKomentar).serialize())
                .done(function (hasil) {
                    tampilkanToast('<i class="fa-solid fa-circle-check"></i> ' + amankan(hasil.pesan), "sukses");
                    muatData(function () {
                        if ($("#kontenDetailLaporan").length) initDetailLaporan(laporanId);
                    });
                })
                .fail(function (xhr) {
                    if (cekSesi(xhr)) return;
                    var errors = xhr.responseJSON && xhr.responseJSON.errors;
                    if (errors && errors.komentar) tandaiSalah("komentarTambahan", errors.komentar);
                    tampilkanToast('<i class="fa-solid fa-circle-exclamation"></i> ' + amankan(pesanGagal(xhr)), "gagal");
                    btn.disabled = false;
                    btn.innerHTML = '<i class="fa-regular fa-paper-plane"></i> Kirim Komentar';
                });
        };
    }
}
