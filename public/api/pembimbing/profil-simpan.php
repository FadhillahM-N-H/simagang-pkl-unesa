<?php
declare(strict_types=1);

/** POST: perbarui profil atau ubah password pembimbing magang. */

require __DIR__ . '/../../../bootstrap.php';

use App\Core\Auth;
use App\Core\Response;
use App\Services\ProfilService;

$pembimbing = Auth::wajibRole('pembimbing', 'api');
Response::wajibPost();

$aksi = $_POST['aksi'] ?? 'profil';

if ($aksi === 'password') {
    $hasil = ProfilService::ubahPassword($pembimbing['id'], $_POST);
    if (isset($hasil['errors'])) {
        Response::gagal('Data password belum benar.', 422, $hasil['errors']);
    }
    Response::json(['status' => 'sukses', 'pesan' => 'Password berhasil diperbarui.']);
}

$hasil = ProfilService::ubahProfil($pembimbing['id'], $_POST);
if (isset($hasil['errors'])) {
    Response::gagal('Data profil belum benar.', 422, $hasil['errors']);
}
Response::json([
    'status' => 'sukses',
    'pesan'  => 'Profil berhasil diperbarui.',
    'data'   => $hasil['user'],
]);
