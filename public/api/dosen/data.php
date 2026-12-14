<?php
declare(strict_types=1);

/** GET: data Beranda, Daftar Mahasiswa, dan Input Nilai milik dosen yang login. */

require __DIR__ . '/../../../bootstrap.php';

use App\Core\Auth;
use App\Core\Response;
use App\Services\DosenService;

$dosen = Auth::wajibRole('dosen', 'api');

Response::json(DosenService::data($dosen['id']));
