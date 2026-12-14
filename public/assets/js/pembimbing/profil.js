/* =========================================================
   profil.js - Profil & Ubah Password Pembimbing Magang (F-04, SRS 6.2.4)
   ========================================================= */

var FIELD_PROFIL = ["nama", "nomor_induk", "no_hp"];
var FIELD_PASSWORD = ["password_lama", "password_baru", "konfirmasi_password"];

function initProfil() {
    renderKartuProfil();
    isiFormProfil();

    pasangPenghapusSalah(FIELD_PROFIL);
    pasangPenghapusSalah(FIELD_PASSWORD);

    $(".lihat-password").on("click", function () {
        var input = document.getElementById($(this).data("target"));
        if (input.type === "password") {
            input.type = "text";
            this.innerHTML = '<i class="fa-regular fa-eye-slash"></i>';
        } else {
            input.type = "password";
            this.innerHTML = '<i class="fa-regular fa-eye"></i>';
        }
    });

    document.getElementById("formProfil").onsubmit = function (e) {
        e.preventDefault();
        if (validasiFormProfil()) kirimFormProfil();
    };

    document.getElementById("formPassword").onsubmit = function (e) {
        e.preventDefault();
        if (validasiFormPassword()) kirimFormPassword();
    };
}

function renderKartuProfil() {
    var p = DATA.profil;
    if (!p) return;

    document.getElementById("kartuProfilRingkas").innerHTML =
        '<div class="detail-banner"></div>' +
        '<div class="detail-isi">' +
        '<span class="avatar-besar ikon kuning">' + inisialNama(p.nama) + "</span>" +
        '<div class="detail-kepala">' +
        '<div class="detail-nama"><h2>' + amankan(p.nama) + "</h2>" + badgeRole(p.role) + "</div>" +
        "</div>" +
        '<ul class="detail-info">' +
        "<li><span>Email</span>" + amankan(p.email) + "</li>" +
        "<li><span>ID Pegawai</span>" + amankan(p.nomor_induk || "-") + "</li>" +
        "<li><span>No HP</span>" + amankan(p.no_hp || "-") + "</li>" +
        "<li><span>Mahasiswa Bimbingan</span>" + ((DATA.ringkasan && DATA.ringkasan.mahasiswa) || 0) + " mahasiswa</li>" +
        "</ul>" +
        "</div>";
}

function isiFormProfil() {
    var p = DATA.profil;
    if (!p) return;
    document.getElementById("nama").value = p.nama || "";
    document.getElementById("emailProfil").value = p.email || "";
    document.getElementById("nomor_induk").value = p.nomor_induk || "";
    document.getElementById("no_hp").value = p.no_hp || "";
}

function validasiFormProfil() {
    var salah = 0;
    for (var i = 0; i < FIELD_PROFIL.length; i++) hapusSalah(FIELD_PROFIL[i]);

    var nama = $.trim(document.getElementById("nama").value);
    var nomorInduk = $.trim(document.getElementById("nomor_induk").value);
    var noHp = $.trim(document.getElementById("no_hp").value);

    if (nama === "") {
        tandaiSalah("nama", "Nama wajib diisi."); salah++;
    } else if (nama.length < 3) {
        tandaiSalah("nama", "Nama minimal 3 karakter."); salah++;
    } else if (!/^[A-Za-z .,']+$/.test(nama)) {
        tandaiSalah("nama", "Nama hanya boleh berisi huruf, spasi, titik, koma, atau tanda petik."); salah++;
    }

    if (nomorInduk.length > 30) {
        tandaiSalah("nomor_induk", "ID Pegawai maksimal 30 karakter."); salah++;
    }

    if (noHp === "") {
        tandaiSalah("no_hp", "No HP wajib diisi."); salah++;
    } else if (!/^[0-9]+$/.test(noHp)) {
        tandaiSalah("no_hp", "No HP hanya boleh berisi angka."); salah++;
    } else if (noHp.substring(0, 2) !== "08" || noHp.length < 10 || noHp.length > 13) {
        tandaiSalah("no_hp", "No HP harus diawali 08 dan terdiri dari 10-13 digit."); salah++;
    }

    tampilkanRingkasanSalah("ringkasanSalahProfil", salah);
    return salah === 0;
}

function kirimFormProfil() {
    var form = document.getElementById("formProfil");
    var btn = document.getElementById("btnSimpanProfil");
    btn.disabled = true;
    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Menyimpan...';

    $.post(form.action, $(form).serialize())
        .done(function (hasil) {
            tampilkanToast('<i class="fa-solid fa-circle-check"></i> ' + amankan(hasil.pesan), "sukses");
            muatData(function () {
                if ($("#kartuProfilRingkas").length) {
                    renderKartuProfil();
                    isiFormProfil();
                }
            });
        })
        .fail(function (xhr) {
            tampilkanErrorServer(xhr, FIELD_PROFIL, "ringkasanSalahProfil", "#formProfil");
        })
        .always(function () {
            btn.disabled = false;
            btn.innerHTML = '<i class="fa-solid fa-floppy-disk"></i> Simpan Profil';
        });
}

function validasiFormPassword() {
    var salah = 0;
    for (var i = 0; i < FIELD_PASSWORD.length; i++) hapusSalah(FIELD_PASSWORD[i]);

    var lama = document.getElementById("password_lama").value;
    var baru = document.getElementById("password_baru").value;
    var konf = document.getElementById("konfirmasi_password").value;

    if (lama === "") {
        tandaiSalah("password_lama", "Password lama wajib diisi."); salah++;
    }
    if (baru === "") {
        tandaiSalah("password_baru", "Password baru wajib diisi."); salah++;
    } else if (baru.length < 8) {
        tandaiSalah("password_baru", "Password baru minimal 8 karakter."); salah++;
    } else if (!/[A-Za-z]/.test(baru) || !/[0-9]/.test(baru)) {
        tandaiSalah("password_baru", "Password baru harus mengandung huruf dan angka."); salah++;
    } else if (lama !== "" && baru === lama) {
        tandaiSalah("password_baru", "Password baru tidak boleh sama dengan password lama."); salah++;
    }

    if (konf === "") {
        tandaiSalah("konfirmasi_password", "Ketik ulang password baru."); salah++;
    } else if (konf !== baru) {
        tandaiSalah("konfirmasi_password", "Konfirmasi password tidak sama."); salah++;
    }

    tampilkanRingkasanSalah("ringkasanSalahPassword", salah);
    return salah === 0;
}

function kirimFormPassword() {
    var form = document.getElementById("formPassword");
    var btn = document.getElementById("btnSimpanPassword");
    btn.disabled = true;
    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Memproses...';

    $.post(form.action, $(form).serialize())
        .done(function (hasil) {
            form.reset();
            tampilkanRingkasanSalah("ringkasanSalahPassword", 0);
            tampilkanToast('<i class="fa-solid fa-circle-check"></i> ' + amankan(hasil.pesan), "sukses");
        })
        .fail(function (xhr) {
            tampilkanErrorServer(xhr, FIELD_PASSWORD, "ringkasanSalahPassword", "#formPassword");
        })
        .always(function () {
            btn.disabled = false;
            btn.innerHTML = '<i class="fa-solid fa-key"></i> Ubah Password';
        });
}
