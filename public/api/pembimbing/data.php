<?php
declare(strict_types=1);

/** GET: seluruh data yang dibutuhkan modul Pembimbing Magang. */

require __DIR__ . '/../../../bootstrap.php';

use App\Core\Auth;
use App\Core\Response;
use App\Services\PembimbingService;

$pembimbing = Auth::wajibRole('pembimbing', 'api');

Response::json(PembimbingService::data($pembimbing['id']));
