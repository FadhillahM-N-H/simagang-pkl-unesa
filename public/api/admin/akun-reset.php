<?php
declare(strict_types=1);

/** POST: reset password akun. Password sementara hanya dikirim satu kali di respons ini. */

require __DIR__ . '/../../../bootstrap.php';

use App\Core\Auth;
use App\Core\Response;
use App\Services\AkunService;

Auth::wajibRole('admin', 'api');
Response::wajibPost();

$hasil = AkunService::resetPassword((int) ($_POST['id'] ?? 0));

if (isset($hasil['error'])) {
    Response::gagal($hasil['error'], 422);
}
Response::json(['status' => 'sukses', 'password_sementara' => $hasil['password'], 'data' => $hasil['user']]);
