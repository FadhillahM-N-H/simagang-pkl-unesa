<?php
declare(strict_types=1);

/** POST: tambah assignment magang (form Tambah Assignment). */

require __DIR__ . '/../../../bootstrap.php';

use App\Core\Auth;
use App\Core\Response;
use App\Services\AssignmentService;

Auth::wajibRole('admin', 'api');
Response::wajibPost();

$hasil = AssignmentService::buat($_POST);

if (isset($hasil['errors'])) {
    Response::gagal('Data assignment belum benar.', 422, $hasil['errors']);
}
Response::json(['status' => 'sukses', 'pesan' => 'Assignment berhasil disimpan.', 'data' => $hasil['magang']], 201);
