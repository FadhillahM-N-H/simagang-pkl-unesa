/* Lapisan data modul Mahasiswa: mengambil data dari server (MySQL via public/api/mahasiswa/data.php). */
var profil = null;
var reportsData = [];
var nilaiData = { pembimbing: null, dosen: null };

function pesanGagalApi(xhr) {
    if (xhr && xhr.responseJSON && xhr.responseJSON.pesan) {
        return xhr.responseJSON.pesan;
    }
    if (xhr && xhr.status === 0) {
        return 'Gagal terhubung ke server. Pastikan Apache dan MySQL berjalan.';
    }
    return 'Terjadi kesalahan di server (kode ' + (xhr ? xhr.status : '?') + ').';
}

function muatDataMahasiswa(selesai) {
    $.getJSON('../api/mahasiswa/data.php').done(function (hasil) {
        profil = hasil.profil || null;
        reportsData = hasil.reports || [];
        nilaiData = hasil.nilai || { pembimbing: null, dosen: null };
        if (typeof selesai === 'function') {
            selesai();
        }
    }).fail(function (xhr) {
        if (xhr.status === 401) {
            location.href = '../login.php';
            return;
        }
        $('#konten').html(
            '<div class="kartu pesan-error"><h2><i class="fa-solid fa-triangle-exclamation"></i> Data gagal dimuat</h2>' +
            '<p>' + esc(pesanGagalApi(xhr)) + '</p></div>'
        );
    });
}
