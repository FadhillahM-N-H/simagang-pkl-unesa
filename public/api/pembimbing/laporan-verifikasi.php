<?php
declare(strict_types=1);

/** POST: verifikasi (setujui/tolak) laporan harian mahasiswa bimbingan. */

require __DIR__ . '/../../../bootstrap.php';

use App\Core\Auth;
use App\Core\Response;
use App\Services\VerifikasiLaporanService;

$pembimbing = Auth::wajibRole('pembimbing', 'api');
Response::wajibPost();

$hasil = VerifikasiLaporanService::verifikasi($pembimbing['id'], $_POST);

if (isset($hasil['error'])) {
    Response::gagal($hasil['error'], $hasil['kode'] ?? 400);
}
if (isset($hasil['errors'])) {
    Response::gagal('Data verifikasi belum benar.', 422, $hasil['errors']);
}

$label = $hasil['status'] === 'disetujui' ? 'disetujui' : 'ditolak';
Response::json([
    'status' => 'sukses',
    'pesan'  => 'Laporan berhasil ' . $label . '.',
]);
