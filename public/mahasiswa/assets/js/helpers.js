/* Fungsi bantu bersama */
function esc(s) {
    return $('<div>').text(s == null ? '' : s).html();
}

function fmtTgl(iso) {
    if (!iso) return '-';
    return new Date(iso + 'T00:00:00').toLocaleDateString('id-ID', {
        day: 'numeric',
        month: 'short',
        year: 'numeric'
    });
}

var STATUS_LABEL = {
    draft: 'Draft',
    menunggu: 'Menunggu Verifikasi',
    disetujui: 'Disetujui',
    ditolak: 'Ditolak',
    divalidasi: 'Divalidasi Dosen'
};

function getBadgeHtml(status) {
    var kunci = String(status || '').toLowerCase();
    return '<span class="badge st-' + esc(kunci) + '">' + esc(STATUS_LABEL[kunci] || status) + '</span>';
}

function predikat(n) {
    return n >= 85 ? 'Sangat Baik' : n >= 75 ? 'Baik' : n >= 65 ? 'Cukup' : 'Kurang';
}

function formatUkuran(bytes) {
    var b = Number(bytes) || 0;
    if (b <= 0) return '';
    if (b >= 1024 * 1024) {
        return (b / (1024 * 1024)).toFixed(2) + ' MB';
    }
    return Math.max(1, Math.round(b / 1024)) + ' KB';
}
