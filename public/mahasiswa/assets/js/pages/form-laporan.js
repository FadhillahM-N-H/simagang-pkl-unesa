/* Halaman Form (F-05, F-06, F-07): isi / edit laporan, validasi, simpan Draft atau Kirim */
const MAKS_UKURAN = 5 * 1024 * 1024;
const EKSTENSI_BOLEH = ['jpg', 'jpeg', 'png', 'pdf', 'docx'];
const hariIni = () => new Date().toLocaleDateString('sv-SE'); // YYYY-MM-DD

function getEditData() {
    const editId = new URLSearchParams(window.location.search).get('edit');
    return editId ? reportsData.find(r => r.id === parseInt(editId)) : null;
}

function fillForm(d) {
    if (!d) { $('#tanggal').val(hariIni()); return; }
    $('#form-title').text('Edit Laporan Kegiatan PKL');
    $('#report-id').val(d.id);
    $('#tanggal').val(d.tanggal); $('#minggu_ke').val(d.minggu_ke);
    $('#judul').val(d.judul); $('#deskripsi').val(d.deskripsi); $('#kendala').val(d.kendala);
    if (d.file_name) $('#file-label').text('File saat ini: ' + d.file_name + ' (pilih file baru untuk mengganti)');
}

function salah(sel, pesan) {
    $(sel).closest('.form-grup').addClass('salah').find('.pesan-salah').text(pesan);
}

function validateForm() {
    const hasil = { valid: true, fileName: '', fileSize: '' };
    $('.form-grup').removeClass('salah'); $('.pesan-salah').text('');
    const wajib = { '#tanggal': 'Tanggal wajib diisi.', '#judul': 'Judul wajib diisi.', '#deskripsi': 'Deskripsi wajib diisi.' };
    $.each(wajib, function (sel, pesan) {
        if (!$.trim($(sel).val())) { salah(sel, pesan); hasil.valid = false; }
    });
    if ($('#tanggal').val() > hariIni()) { salah('#tanggal', 'Tanggal tidak boleh melebihi hari ini.'); hasil.valid = false; }

    const file = $('#lampiran')[0].files[0];
    if (file) {
        const ext = file.name.split('.').pop().toLowerCase();
        if (!EKSTENSI_BOLEH.includes(ext)) { salah('#lampiran', 'Format file harus JPG, PNG, PDF, atau DOCX.'); hasil.valid = false; }
        else if (file.size > MAKS_UKURAN) { salah('#lampiran', 'Ukuran file melebihi batas 5 MB.'); hasil.valid = false; }
        else { hasil.fileName = file.name; hasil.fileSize = (file.size / 1024 / 1024).toFixed(2) + ' MB'; }
    }
    return hasil;
}

function saveReport(status, fileName, fileSize) {
    const id = $('#report-id').val();
    const data = {
        tanggal: $('#tanggal').val(), minggu_ke: parseInt($('#minggu_ke').val()),
        judul: $.trim($('#judul').val()), deskripsi: $.trim($('#deskripsi').val()),
        kendala: $.trim($('#kendala').val()), status: status
    };
    if (id) {
        const r = reportsData.find(x => x.id === parseInt(id));
        Object.assign(r, data);
        if (fileName) { r.file_name = fileName; r.file_size = fileSize; }
    } else {
        const newId = reportsData.length ? Math.max(...reportsData.map(r => r.id)) + 1 : 1;
        reportsData.push(Object.assign({ id: newId, file_name: fileName || '', file_size: fileSize || '', komentar_pembimbing: '' }, data));
    }
    persistReports();
}

$(function () {
    for (let i = 1; i <= 16; i++) $('#minggu_ke').append('<option value="' + i + '">Minggu Ke-' + i + '</option>');

    const edit = getEditData();
    if (edit && !['Draft', 'Ditolak'].includes(edit.status)) { // F-07: hanya Draft atau Ditolak yang boleh diedit
        tampilToast('Laporan yang sudah disetujui atau divalidasi terkunci.', 'gagal');
        setTimeout(() => { window.location.href = 'riwayat-laporan.html'; }, 1500);
        return;
    }
    fillForm(edit);

    $('#lampiran').on('change', function () {
        const f = this.files[0];
        if (f) $('#file-label').text(f.name + ' (' + (f.size / 1024 / 1024).toFixed(2) + ' MB)');
    });

    $(document).on('click', '[data-submit]', function () {
        const status = $(this).data('submit');
        const v = validateForm();
        if (!v.valid) {
            $('#form-alert').text('Periksa kembali isian yang ditandai merah.').show();
            return;
        }
        $('#form-alert').hide();
        saveReport(status, v.fileName, v.fileSize);
        tampilToast(status === 'Draft' ? 'Laporan disimpan sebagai Draft.' : 'Laporan terkirim, menunggu verifikasi pembimbing.', 'sukses');
        setTimeout(() => { window.location.href = 'riwayat-laporan.html'; }, 1200);
    });
});
