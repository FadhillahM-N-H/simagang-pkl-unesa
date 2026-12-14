<?php
declare(strict_types=1);

/** POST: validasi semua laporan satu minggu (magang_id, minggu_ke). */

require __DIR__ . '/../../../bootstrap.php';

use App\Core\Auth;
use App\Core\Response;
use App\Services\ValidasiService;

$dosen = Auth::wajibRole('dosen', 'api');
Response::wajibPost();

$hasil = ValidasiService::validasiMinggu($dosen['id'], $_POST);

if (isset($hasil['pesan'])) {
    Response::gagal($hasil['pesan'], $hasil['kode']);
}
Response::json(['status' => 'sukses', 'pesan' => $hasil['jumlah'] . ' laporan berhasil divalidasi.']);
