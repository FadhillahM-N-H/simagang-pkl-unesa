<?php
declare(strict_types=1);

/** POST: aktifkan atau nonaktifkan akun. Parameter: id, aktif (1 atau 0). */

require __DIR__ . '/../../../bootstrap.php';

use App\Core\Auth;
use App\Core\Response;
use App\Services\AkunService;

$admin = Auth::wajibRole('admin', 'api');
Response::wajibPost();

$id = (int) ($_POST['id'] ?? 0);
$aktif = ($_POST['aktif'] ?? '') === '1';

$hasil = AkunService::ubahStatus($admin['id'], $id, $aktif);

if (isset($hasil['error'])) {
    Response::gagal($hasil['error'], 422);
}
Response::json(['status' => 'sukses', 'data' => $hasil['user']]);
