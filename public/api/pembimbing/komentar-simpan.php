<?php
declare(strict_types=1);

/** POST: tambahkan komentar pembimbing pada laporan mahasiswa bimbingan. */

require __DIR__ . '/../../../bootstrap.php';

use App\Core\Auth;
use App\Core\Response;
use App\Services\VerifikasiLaporanService;

$pembimbing = Auth::wajibRole('pembimbing', 'api');
Response::wajibPost();

$hasil = VerifikasiLaporanService::tambahKomentar($pembimbing['id'], $_POST);

if (isset($hasil['error'])) {
    Response::gagal($hasil['error'], $hasil['kode'] ?? 400);
}
if (isset($hasil['errors'])) {
    Response::gagal('Komentar belum benar.', 422, $hasil['errors']);
}

Response::json([
    'status' => 'sukses',
    'pesan'  => 'Komentar berhasil dikirim.',
]);
