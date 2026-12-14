<?php
declare(strict_types=1);

/** POST: simpan atau perbarui laporan harian mahasiswa (Draft atau Kirim). */

require __DIR__ . '/../../../bootstrap.php';

use App\Core\Auth;
use App\Core\Response;
use App\Services\LaporanService;

$akun = Auth::wajibRole('mahasiswa', 'api');
Response::wajibPost();

$file = $_FILES['lampiran'] ?? null;
$hasil = LaporanService::simpan($akun['id'], $_POST, $file);

if (isset($hasil['error'])) {
    Response::gagal($hasil['error'], $hasil['statusCode'] ?? 400);
}
if (isset($hasil['errors'])) {
    Response::gagal('Periksa kembali isian laporan Anda.', 422, $hasil['errors']);
}

$laporan = $hasil['laporan'];
$pesan = $laporan['status'] === 'draft'
    ? 'Laporan disimpan sebagai Draft.'
    : 'Laporan terkirim, menunggu verifikasi pembimbing.';

Response::json([
    'status' => 'sukses',
    'pesan'  => $pesan,
    'data'   => $laporan,
], !empty($hasil['isNew']) ? 201 : 200);
