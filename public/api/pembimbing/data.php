<?php
declare(strict_types=1);

/** GET: seluruh data modul pembimbing (mahasiswa bimbingan, laporan, nilai) milik pembimbing yang login. */

require __DIR__ . '/../../../bootstrap.php';

use App\Core\Auth;
use App\Core\Response;
use App\Services\PembimbingService;

$pembimbing = Auth::wajibRole('pembimbing', 'api');

$data = PembimbingService::data((int) $pembimbing['id']);
$data['pembimbing'] = ['id' => (int) $pembimbing['id'], 'nama' => $pembimbing['nama']];

Response::json($data);
