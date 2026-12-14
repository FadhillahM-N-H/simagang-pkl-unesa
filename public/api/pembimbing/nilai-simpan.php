<?php
declare(strict_types=1);

/** POST: simpan atau perbarui nilai pembimbing magang. */

require __DIR__ . '/../../../bootstrap.php';

use App\Core\Auth;
use App\Core\Response;
use App\Services\NilaiPembimbingService;

$pembimbing = Auth::wajibRole('pembimbing', 'api');
Response::wajibPost();

$hasil = NilaiPembimbingService::simpan((int) $pembimbing['id'], $_POST);

if (isset($hasil['errors'])) {
    Response::gagal('Data nilai belum benar.', 422, $hasil['errors']);
}
Response::json(['status' => 'sukses', 'pesan' => 'Nilai tersimpan. Nilai akhir: ' . $hasil['akhir'] . '.']);
