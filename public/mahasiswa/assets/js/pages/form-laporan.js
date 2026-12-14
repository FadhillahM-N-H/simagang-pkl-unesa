/* Halaman Form (F-05, F-06, F-07): isi / edit laporan, validasi, simpan Draft atau Kirim ke server */
var MAKS_UKURAN = 5 * 1024 * 1024;
var EKSTENSI_BOLEH = ['jpg', 'jpeg', 'png', 'pdf', 'docx'];

function hariIni() {
    return new Date().toLocaleDateString('sv-SE'); // YYYY-MM-DD
}

function getEditData() {
    var editId = new URLSearchParams(window.location.search).get('edit');
    if (!editId) return null;
    var idNum = parseInt(editId, 10);
    return reportsData.find(function (r) { return r.id === idNum; }) || null;
}

function fillForm(d) {
    if (!d) {
        $('#tanggal').val(hariIni());
        return;
    }
    $('#form-title').text('Edit Laporan Kegiatan PKL');
    $('#report-id').val(d.id);
    $('#tanggal').val(d.tanggal);
    if ($('#minggu_ke option[value="' + d.minggu_ke + '"]').length === 0) {
        $('#minggu_ke').append('<option value="' + d.minggu_ke + '">Minggu Ke-' + d.minggu_ke + '</option>');
    }
    $('#minggu_ke').val(d.minggu_ke);
    $('#judul').val(d.judul);
    $('#deskripsi').val(d.deskripsi);
    $('#kendala').val(d.kendala);
    if (d.lampiran && d.lampiran.nama_file) {
        $('#file-label').text('File saat ini: ' + d.lampiran.nama_file + ' (pilih file baru untuk mengganti)');
    }
}

function salah(sel, pesan) {
    $(sel).closest('.form-grup').addClass('salah').find('.pesan-salah').text(pesan);
}

function validateForm() {
    var valid = true;
    $('.form-grup').removeClass('salah');
    $('.pesan-salah').text('');

    var wajib = {
        '#tanggal': 'Tanggal kegiatan wajib diisi.',
        '#judul': 'Judul kegiatan wajib diisi.',
        '#deskripsi': 'Deskripsi pekerjaan wajib diisi.'
    };
    $.each(wajib, function (sel, pesan) {
        if (!$.trim($(sel).val())) {
            salah(sel, pesan);
            valid = false;
        }
    });

    var judulVal = $.trim($('#judul').val());
    if (judulVal && judulVal.length < 3) {
        salah('#judul', 'Judul kegiatan minimal 3 karakter.');
        valid = false;
    }
    if ($('#tanggal').val() && $('#tanggal').val() > hariIni()) {
        salah('#tanggal', 'Tanggal tidak boleh melebihi hari ini.');
        valid = false;
    }

    var file = $('#lampiran')[0].files[0];
    if (file) {
        var ext = file.name.split('.').pop().toLowerCase();
        if (EKSTENSI_BOLEH.indexOf(ext) === -1) {
            salah('#lampiran', 'Format file harus JPG, PNG, PDF, atau DOCX.');
            valid = false;
        } else if (file.size > MAKS_UKURAN) {
            salah('#lampiran', 'Ukuran file melebihi batas 5 MB.');
            valid = false;
        }
    }
    return valid;
}

function tampilkanErrorServer(errors) {
    var map = {
        tanggal: '#tanggal',
        minggu_ke: '#minggu_ke',
        judul: '#judul',
        deskripsi: '#deskripsi',
        lampiran: '#lampiran'
    };
    $.each(errors, function (kolom, pesan) {
        if (map[kolom]) {
            salah(map[kolom], pesan);
        }
    });
}

$(function () {
    for (var i = 1; i <= 24; i++) {
        $('#minggu_ke').append('<option value="' + i + '">Minggu Ke-' + i + '</option>');
    }

    muatDataMahasiswa(function () {
        if (!profil || !profil.magang) {
            $('#form-alert')
                .text('Anda belum memiliki penugasan magang aktif dari Admin Prodi. Form laporan belum dapat dikirim.')
                .show();
            $('[data-submit]').prop('disabled', true);
            fillForm(null);
            return;
        }

        var editParam = new URLSearchParams(window.location.search).get('edit');
        var edit = getEditData();
        if (editParam && !edit) {
            tampilToast('Laporan tidak ditemukan.', 'gagal');
            setTimeout(function () { window.location.href = 'riwayat-laporan.php'; }, 1200);
            return;
        }
        if (edit && ['draft', 'ditolak'].indexOf(edit.status) === -1) {
            tampilToast('Laporan yang sudah dikirim, disetujui, atau divalidasi terkunci.', 'gagal');
            setTimeout(function () { window.location.href = 'riwayat-laporan.php'; }, 1400);
            return;
        }
        fillForm(edit);
    });

    $('#lampiran').on('change', function () {
        var f = this.files[0];
        if (f) {
            $('#file-label').text(f.name + ' (' + formatUkuran(f.size) + ')');
        }
    });

    $(document).on('click', '[data-submit]', function () {
        var status = $(this).data('submit');
        if (!validateForm()) {
            $('#form-alert').text('Periksa kembali isian yang ditandai merah.').show();
            return;
        }
        $('#form-alert').hide();

        var formEl = document.getElementById('laporan-form');
        var fd = new FormData(formEl);
        fd.append('status', status);
        if (window.MAHASISWA_LOGIN && window.MAHASISWA_LOGIN.csrf) {
            fd.append('csrf', window.MAHASISWA_LOGIN.csrf);
        }

        var $tombol = $('[data-submit]');
        $tombol.prop('disabled', true);

        $.ajax({
            url: '../api/mahasiswa/laporan-simpan.php',
            type: 'POST',
            data: fd,
            processData: false,
            contentType: false
        }).done(function (res) {
            tampilToast(res.pesan || 'Laporan berhasil disimpan.', 'sukses');
            setTimeout(function () { window.location.href = 'riwayat-laporan.php'; }, 1000);
        }).fail(function (xhr) {
            $tombol.prop('disabled', false);
            if (xhr.status === 401) {
                window.location.href = '../login.php';
                return;
            }
            var json = xhr.responseJSON || {};
            if (json.errors) {
                tampilkanErrorServer(json.errors);
            }
            var pesan = pesanGagalApi(xhr);
            $('#form-alert').text(pesan).show();
            tampilToast(pesan, 'gagal');
        });
    });
});
