<?php
declare(strict_types=1);

/** POST: simpan atau perbarui nilai dosen. */

require __DIR__ . '/../../../bootstrap.php';

use App\Core\Auth;
use App\Core\Response;
use App\Services\NilaiDosenService;

$dosen = Auth::wajibRole('dosen', 'api');
Response::wajibPost();

$hasil = NilaiDosenService::simpan($dosen['id'], $_POST);

if (isset($hasil['errors'])) {
    Response::gagal('Data nilai belum benar.', 422, $hasil['errors']);
}
Response::json(['status' => 'sukses', 'pesan' => 'Nilai tersimpan. Nilai akhir: ' . $hasil['akhir'] . '.']);
