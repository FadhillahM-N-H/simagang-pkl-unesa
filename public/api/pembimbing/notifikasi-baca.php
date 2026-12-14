<?php
declare(strict_types=1);

/** POST: tandai notifikasi pembimbing sudah dibaca. */

require __DIR__ . '/../../../bootstrap.php';

use App\Core\Auth;
use App\Core\Response;
use App\Models\Notifikasi;

$pembimbing = Auth::wajibRole('pembimbing', 'api');
Response::wajibPost();

$id = isset($_POST['id']) ? (int) $_POST['id'] : null;
Notifikasi::tandaiDibaca($pembimbing['id'], $id);

Response::json([
    'status' => 'sukses',
    'pesan'  => $id ? 'Notifikasi ditandai sudah dibaca.' : 'Semua notifikasi ditandai sudah dibaca.',
]);
