/* Fungsi bantu bersama */
function esc(s) { return $('<div>').text(s == null ? '' : s).html(); }

function fmtTgl(iso) {
    return new Date(iso + 'T00:00:00').toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' });
}

var STATUS_LABEL = { Draft: 'Draft', Menunggu: 'Menunggu Verifikasi', Disetujui: 'Disetujui', Ditolak: 'Ditolak', Divalidasi: 'Divalidasi Dosen' };
function getBadgeHtml(status) {
    return '<span class="badge st-' + String(status).toLowerCase() + '">' + esc(STATUS_LABEL[status] || status) + '</span>';
}

function predikat(n) { return n >= 85 ? 'Sangat Baik' : n >= 75 ? 'Baik' : n >= 65 ? 'Cukup' : 'Kurang'; }
