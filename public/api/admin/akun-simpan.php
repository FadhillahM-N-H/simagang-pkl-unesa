<?php
declare(strict_types=1);

/** POST: tambah akun baru (form Tambah Akun). */

require __DIR__ . '/../../../bootstrap.php';

use App\Core\Auth;
use App\Core\Response;
use App\Services\AkunService;

Auth::wajibRole('admin', 'api');
Response::wajibPost();

$hasil = AkunService::buat($_POST);

if (isset($hasil['errors'])) {
    Response::gagal('Data akun belum benar.', 422, $hasil['errors']);
}
Response::json(['status' => 'sukses', 'pesan' => 'Akun berhasil dibuat.', 'data' => $hasil['user']], 201);
